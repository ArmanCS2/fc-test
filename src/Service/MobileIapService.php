<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\Log\Log;

/**
 * In-app purchase server validation (Cafe Bazaar / Myket / Google Play).
 */
class MobileIapService
{
    private string $packageName;

    public function __construct()
    {
        $this->packageName = (string)(Configure::read('Iap.packageName') ?: 'com.NoaGames.ProFC');
    }

    public function validate(string $storeName, string $productId, string $purchaseToken, int $userId): bool
    {
        if ($storeName === 'cafebazaar') {
            return $this->validateBazaar($productId, $purchaseToken, $userId);
        }
        if ($storeName === 'myket') {
            return $this->validateMyket($productId, $purchaseToken, $userId);
        }
        if ($storeName === 'googleplay') {
            return $this->validateGooglePlay($productId, $purchaseToken);
        }

        return false;
    }

    private function validateBazaar(string $productId, string $purchaseToken, int $userId): bool
    {
        $accessToken = $this->bazaarAccessToken();
        if ($accessToken === '') {
            return false;
        }

        $url = sprintf(
            'https://pardakht.cafebazaar.ir/devapi/v2/api/validate/%s/inapp/%s/purchases/%s?access_token=%s',
            rawurlencode($this->packageName),
            rawurlencode($productId),
            rawurlencode($purchaseToken),
            rawurlencode($accessToken)
        );

        $body = $this->httpGet($url);
        $data = json_decode($body, true);
        if (is_array($data) && array_key_exists('kind', $data)) {
            return true;
        }

        Log::debug("validateIAP CafeBazaar userId=$userId purchase_token=$purchaseToken $body");

        return false;
    }

    private function bazaarAccessToken(): string
    {
        $clientId     = (string)Configure::read('Iap.Bazaar.clientId');
        $clientSecret = (string)Configure::read('Iap.Bazaar.clientSecret');
        $refreshToken = (string)Configure::read('Iap.Bazaar.refreshToken');

        $postFields = http_build_query([
            'grant_type'    => 'refresh_token',
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
        ]);

        $ch = curl_init('https://pardakht.cafebazaar.ir/devapi/v2/auth/token/');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $postFields,
            CURLOPT_HTTPHEADER     => [
                'accept: application/json',
                'content-type: application/x-www-form-urlencoded',
            ],
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode((string)$response, true);

        return (string)($data['access_token'] ?? '');
    }

    private function validateMyket(string $productId, string $purchaseToken, int $userId): bool
    {
        $token = (string)Configure::read('Iap.Myket.accessToken');
        $url = sprintf(
            'https://developer.myket.ir/api/applications/%s/purchases/products/%s/tokens/%s',
            rawurlencode($this->packageName),
            rawurlencode($productId),
            rawurlencode($purchaseToken)
        );

        $body = $this->httpGet($url, ['X-Access-Token: ' . $token]);
        $data = json_decode($body, true);
        if (is_array($data) && array_key_exists('kind', $data)) {
            return true;
        }

        Log::debug("validateIAP Myket userId=$userId purchase_token=$purchaseToken $body");

        return false;
    }

    private function validateGooglePlay(string $productId, string $purchaseToken): bool
    {
        $accessToken = $this->googleAccessToken();
        if ($accessToken === '') {
            return false;
        }

        $url = sprintf(
            'https://www.googleapis.com/androidpublisher/v2/applications/%s/purchases/products/%s/tokens/%s?access_token=%s',
            rawurlencode($this->packageName),
            rawurlencode($productId),
            rawurlencode($purchaseToken),
            rawurlencode($accessToken)
        );

        $data = json_decode($this->httpGet($url), true);

        return is_array($data) && array_key_exists('kind', $data);
    }

    private function googleAccessToken(): string
    {
        static $cachedToken = null;
        static $expiresAt = 0;

        if ($cachedToken !== null && time() < $expiresAt) {
            return $cachedToken;
        }

        $client = new Client(['timeout' => 30]);
        $response = $client->post('https://accounts.google.com/o/oauth2/token', [
            'grant_type'    => 'authorization_code',
            'code'          => (string)Configure::read('Iap.Google.refreshToken'),
            'client_id'     => (string)Configure::read('Iap.Google.clientId'),
            'client_secret' => (string)Configure::read('Iap.Google.clientSecret'),
            'redirect_uri'  => (string)Configure::read('Iap.Google.redirectUri'),
        ]);

        if (!$response->isOk()) {
            return '';
        }

        $data = json_decode((string)$response->getBody(), true);
        $cachedToken = (string)($data['access_token'] ?? '');
        $expiresAt = time() + (int)((int)($data['expires_in'] ?? 0) * 0.8);

        return $cachedToken;
    }

    private function httpGet(string $url, array $extraHeaders = []): string
    {
        $headers = array_merge(['accept: application/json'], $extraHeaders);
        $context = stream_context_create([
            'http' => [
                'ignore_errors' => true,
                'header'        => implode("\r\n", $headers),
            ],
        ]);

        return (string)@file_get_contents($url, false, $context);
    }
}
