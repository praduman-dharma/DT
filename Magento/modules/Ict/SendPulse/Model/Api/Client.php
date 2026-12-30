<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model\Api;

use Ict\SendPulse\Api\EventClientInterface;
use Ict\SendPulse\Api\MailingListClientInterface;
use Ict\SendPulse\Helper\Config;
use Ict\SendPulse\Logger\Logger;
use Magento\Framework\HTTP\Client\Curl;
use Magento\Framework\HTTP\Client\CurlFactory;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * SendPulse REST client authenticated with a static API key (Authorization: Bearer {key})
 */
class Client implements MailingListClientInterface, EventClientInterface
{
    private const API_BASE_URL = 'https://api.sendpulse.com/';
    private const EVENTS_HOST = 'events.sendpulse.com';
    private const TIMEOUT = 15;
    private const CONNECT_TIMEOUT = 5;
    private const MAX_LOGGED_BODY_LENGTH = 500;

    /**
     * @param CurlFactory $curlFactory
     * @param Config $config
     * @param Json $json
     * @param Logger $logger
     */
    public function __construct(
        private readonly CurlFactory $curlFactory,
        private readonly Config $config,
        private readonly Json $json,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritdoc
     */
    public function addContacts(int $mailingListId, array $contacts, ?int $storeId = null): void
    {
        $emails = [];
        foreach ($contacts as $contact) {
            $item = ['email' => $contact->getEmail()];
            if ($contact->getVariables()) {
                $item['variables'] = $contact->getVariables();
            }
            $emails[] = $item;
        }

        $this->request(
            'POST',
            self::API_BASE_URL . sprintf('addressbooks/%d/emails', $mailingListId),
            ['emails' => $emails],
            $storeId,
            'addContacts'
        );
    }

    /**
     * @inheritdoc
     */
    public function unsubscribe(int $mailingListId, array $emails, ?int $storeId = null): void
    {
        $this->request(
            'POST',
            self::API_BASE_URL . sprintf('addressbooks/%d/emails/unsubscribe', $mailingListId),
            ['emails' => array_values($emails)],
            $storeId,
            'unsubscribe'
        );
    }

    /**
     * @inheritdoc
     */
    public function deleteContacts(int $mailingListId, array $emails, ?int $storeId = null): void
    {
        $this->request(
            'DELETE',
            self::API_BASE_URL . sprintf('addressbooks/%d/emails', $mailingListId),
            ['emails' => array_values($emails)],
            $storeId,
            'deleteContacts'
        );
    }

    /**
     * @inheritdoc
     */
    public function sendEvent(string $eventUrl, array $data, ?int $storeId = null): void
    {
        // The API key is sent with the event, so only ever post it to the SendPulse events host
        if (!str_starts_with(strtolower($eventUrl), 'https://' . self::EVENTS_HOST . '/')) {
            throw new ApiException(
                __('SendPulse event URL must start with https://%1/, got "%2".', self::EVENTS_HOST, $eventUrl)
            );
        }

        $this->request('POST', $eventUrl, $data, $storeId, 'sendEvent');
    }

    /**
     * Execute a request and return the decoded JSON body
     *
     * @param string $method GET|POST|DELETE
     * @param string $url
     * @param array|null $payload
     * @param int|null $storeId
     * @param string $operation Label used in log entries
     * @return array
     * @throws ApiException
     */
    private function request(string $method, string $url, ?array $payload, ?int $storeId, string $operation): array
    {
        $apiKey = $this->config->getApiKey($storeId);
        if ($apiKey === '') {
            throw new ApiException(__('SendPulse API key is not configured.'));
        }

        /** @var Curl $curl */
        $curl = $this->curlFactory->create();
        $curl->setTimeout(self::TIMEOUT);
        $curl->setOption(CURLOPT_CONNECTTIMEOUT, self::CONNECT_TIMEOUT);
        $curl->addHeader('Authorization', 'Bearer ' . $apiKey);
        $curl->addHeader('Accept', 'application/json');

        $requestDetails = [
            'method' => $method,
            'url' => $url,
            'headers' => ['Authorization' => 'Bearer ***', 'Accept' => 'application/json'],
        ];
        if ($method !== 'GET') {
            $requestDetails['headers']['Content-Type'] = 'application/json';
            $requestDetails['body'] = $payload ?? [];
        }
        $debug = $this->config->isDebugEnabled($storeId);
        $this->logger->info(
            'API request',
            ['operation' => $operation] + ($debug ? $requestDetails : ['method' => $method, 'url' => $url])
        );

        try {
            if ($method === 'GET') {
                $curl->get($url);
            } else {
                $curl->addHeader('Content-Type', 'application/json');
                if ($method !== 'POST') {
                    // Sent like a POST (JSON body) with the method overridden, e.g. DELETE
                    $curl->setOption(CURLOPT_CUSTOMREQUEST, $method);
                }
                $curl->post($url, $this->json->serialize($payload ?? []));
            }
        } catch (\Exception $e) {
            throw new ApiException(
                __('SendPulse request "%1" failed: %2', $operation, $e->getMessage()),
                0,
                $requestDetails,
                $e
            );
        }

        $status = (int)$curl->getStatus();
        $body = (string)$curl->getBody();
        $decoded = $this->decode($body);
        $requestDetails['response'] = [
            'status' => $status,
            'body' => $decoded ?: $this->toSingleLine($body),
        ];
        $this->logger->info(
            'API response',
            ['operation' => $operation] + ($debug ? $requestDetails['response'] : ['status' => $status])
        );

        if ($status < 200 || $status >= 300) {
            throw new ApiException(
                __(
                    'SendPulse request "%1" returned HTTP %2: %3',
                    $operation,
                    $status,
                    $this->extractErrorMessage($decoded, $body)
                ),
                $status,
                $requestDetails
            );
        }

        if (($decoded['result'] ?? null) === false || !empty($decoded['is_error'])) {
            throw new ApiException(
                __(
                    'SendPulse request "%1" was rejected: %2',
                    $operation,
                    $this->extractErrorMessage($decoded, $body)
                ),
                $status,
                $requestDetails
            );
        }

        return $decoded;
    }

    /**
     * Decode a JSON response body, returning an empty array for empty or non-JSON bodies
     *
     * @param string $body
     * @return array
     */
    private function decode(string $body): array
    {
        if ($body === '') {
            return [];
        }
        try {
            $decoded = $this->json->unserialize($body);
        } catch (\InvalidArgumentException $e) {
            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Human-readable error from a SendPulse error body
     *
     * @param array $decoded
     * @param string $body
     * @return string
     */
    private function extractErrorMessage(array $decoded, string $body): string
    {
        foreach (['message', 'error_description', 'error'] as $key) {
            if (!empty($decoded[$key]) && is_string($decoded[$key])) {
                $message = $decoded[$key];
                if (isset($decoded['error_code'])) {
                    $message .= ' (error_code ' . $decoded['error_code'] . ')';
                }
                return $message;
            }
        }

        return $this->toSingleLine($body) ?: 'empty response';
    }

    /**
     * Non-JSON body (e.g. an HTML error page) as one short line of text for the log
     *
     * @param string $body
     * @return string
     */
    private function toSingleLine(string $body): string
    {
        $text = trim((string)preg_replace('/\s+/u', ' ', strip_tags($body)));

        return mb_substr($text, 0, self::MAX_LOGGED_BODY_LENGTH);
    }
}
