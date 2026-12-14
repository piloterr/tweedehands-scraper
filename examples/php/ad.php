<?php
// 2dehands Ad API – PHP example (ext-curl)
// Usage: PILOTERR_API_KEY=your-key php ad.php

$params = http_build_query([
    'query' => 'https://www.2dehands.be/v/fietsen-en-brommers/fietsen-heren-herenfietsen/a168270333-mechanische-fiets-stevens-esprit-56',
]);

$ch = curl_init('https://api.piloterr.com/v2/tweedehands/ad?' . $params);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 120,
    CURLOPT_HTTPHEADER => ['x-api-key: ' . getenv('PILOTERR_API_KEY')],
]);

$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200) {
    fwrite(STDERR, "Piloterr error $status: $body\n");
    exit(1);
}

$data = json_decode($body, true);
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), PHP_EOL;
