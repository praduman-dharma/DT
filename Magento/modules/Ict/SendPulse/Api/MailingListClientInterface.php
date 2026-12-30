<?php

declare(strict_types=1);

namespace Ict\SendPulse\Api;

use Ict\SendPulse\Model\Api\ApiException;
use Ict\SendPulse\Model\Contact;

/**
 * SendPulse Email service - mailing list (address book) endpoints
 *
 * @see https://sendpulse.com/integrations/api/bulk-email
 */
interface MailingListClientInterface
{
    /**
     * POST /addressbooks/{id}/emails (single opt-in); adds new contacts and updates existing ones
     *
     * @param int $mailingListId
     * @param Contact[] $contacts
     * @param int|null $storeId
     * @return void
     * @throws ApiException
     */
    public function addContacts(int $mailingListId, array $contacts, ?int $storeId = null): void;

    /**
     * POST /addressbooks/{id}/emails/unsubscribe
     *
     * @param int $mailingListId
     * @param string[] $emails
     * @param int|null $storeId
     * @return void
     * @throws ApiException
     */
    public function unsubscribe(int $mailingListId, array $emails, ?int $storeId = null): void;

    /**
     * Remove contacts from the mailing list via DELETE /addressbooks/{id}/emails
     *
     * Unlike unsubscribe, the removed contacts can be added again later.
     *
     * @param int $mailingListId
     * @param string[] $emails
     * @param int|null $storeId
     * @return void
     * @throws ApiException
     */
    public function deleteContacts(int $mailingListId, array $emails, ?int $storeId = null): void;
}
