<?php
/**
 * Show the decrypted value of a config path, such as a payment API key.
 *
 * Run it from the Magento root directory:
 *   php /path/to/get-encrypted-config.php paypal/wpp/api_username
 *   php /path/to/get-encrypted-config.php paypal/wpp/api_username default      (store code)
 *
 * It prints secret values. Do not copy it into pub/ or share the output.
 */

use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$path = $argv[1] ?? null;
$storeCode = $argv[2] ?? null;

if (!$path) {
    fwrite(STDERR, "Usage: php get-encrypted-config.php <config/path> [store_code]\n");
    exit(1);
}

$bootstrapFile = getcwd() . '/app/bootstrap.php';
if (!is_file($bootstrapFile)) {
    fwrite(STDERR, "Run this script from the Magento root directory.\n");
    exit(1);
}

require $bootstrapFile;

$objectManager = Bootstrap::create(BP, $_SERVER)->getObjectManager();
$scopeConfig = $objectManager->get(ScopeConfigInterface::class);

$value = $storeCode
    ? $scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeCode)
    : $scopeConfig->getValue($path);

if ($value === null || $value === '') {
    fwrite(STDERR, "No value found for $path\n");
    exit(1);
}

if (is_array($value)) {
    fwrite(STDERR, "$path is a group. Use the full path of one field.\n");
    exit(1);
}

// Magento decrypts some values itself. A value that is still encrypted looks like "0:3:abc...".
if (preg_match('/^\d+:\d+:/', $value)) {
    $value = $objectManager->get(EncryptorInterface::class)->decrypt($value);
}

echo $value . PHP_EOL;
