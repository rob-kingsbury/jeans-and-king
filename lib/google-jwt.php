<?php
// Minimal Google service-account JWT auth. No Composer required.
// Returns a bearer access token for Sheets API (read-only).

function jk_b64url(string $bin): string {
    return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
}

function jk_get_google_access_token(string $serviceAccountPath, string $scope = 'https://www.googleapis.com/auth/spreadsheets.readonly'): string {
    if (!is_readable($serviceAccountPath)) {
        throw new RuntimeException("Service account key not readable: $serviceAccountPath");
    }
    $key = json_decode(file_get_contents($serviceAccountPath), true);
    if (!$key || empty($key['client_email']) || empty($key['private_key'])) {
        throw new RuntimeException("Invalid service account JSON");
    }

    $now = time();
    $header = ['alg' => 'RS256', 'typ' => 'JWT'];
    $claims = [
        'iss'   => $key['client_email'],
        'scope' => $scope,
        'aud'   => 'https://oauth2.googleapis.com/token',
        'iat'   => $now,
        'exp'   => $now + 3600,
    ];

    $signingInput = jk_b64url(json_encode($header)) . '.' . jk_b64url(json_encode($claims));
    $signature = '';
    if (!openssl_sign($signingInput, $signature, $key['private_key'], 'sha256WithRSAEncryption')) {
        throw new RuntimeException('openssl_sign failed: ' . openssl_error_string());
    }
    $assertion = $signingInput . '.' . jk_b64url($signature);

    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $assertion,
        ]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    ]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code !== 200) {
        throw new RuntimeException("Token endpoint returned $code: $resp");
    }
    $data = json_decode($resp, true);
    if (empty($data['access_token'])) {
        throw new RuntimeException("No access_token in response: $resp");
    }
    return $data['access_token'];
}

function jk_fetch_sheet_values(string $accessToken, string $sheetId, string $range): array {
    $url = sprintf(
        'https://sheets.googleapis.com/v4/spreadsheets/%s/values/%s',
        rawurlencode($sheetId),
        rawurlencode($range)
    );
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $accessToken],
    ]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code !== 200) {
        throw new RuntimeException("Sheets API returned $code: $resp");
    }
    $data = json_decode($resp, true);
    return $data['values'] ?? [];
}
