<?php
declare(strict_types=1);

// Relais de lecture limité aux fichiers Google Drive. Les requêtes Range sont
// transmises afin que les balises audio/vidéo puissent démarrer et se déplacer.
$fileId = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
$resourceKey = isset($_GET['resourcekey']) ? trim((string) $_GET['resourcekey']) : '';

if (!preg_match('/^[A-Za-z0-9_-]{10,}$/', $fileId)) {
    http_response_code(400);
    exit('Identifiant média invalide.');
}
if ($resourceKey !== '' && !preg_match('/^[A-Za-z0-9_-]+$/', $resourceKey)) {
    http_response_code(400);
    exit('Clé média invalide.');
}
if (!function_exists('curl_init')) {
    http_response_code(500);
    exit('Service média indisponible.');
}

$upstreamUrl = 'https://drive.google.com/uc?export=download&confirm=t&id=' . rawurlencode($fileId);
if ($resourceKey !== '') {
    $upstreamUrl .= '&resourcekey=' . rawurlencode($resourceKey);
}

$requestHeaders = array('Accept-Encoding: identity');
if (!empty($_SERVER['HTTP_RANGE']) && preg_match('/^bytes=\d*-\d*(?:,\d*-\d*)*$/', $_SERVER['HTTP_RANGE'])) {
    $requestHeaders[] = 'Range: ' . $_SERVER['HTTP_RANGE'];
}

$responseHeaders = array();
$headersSent = false;
$isHeadRequest = strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET') === 'HEAD';
$allowedResponseHeaders = array(
    'accept-ranges' => 'Accept-Ranges',
    'cache-control' => 'Cache-Control',
    'content-length' => 'Content-Length',
    'content-range' => 'Content-Range',
    'content-type' => 'Content-Type',
    'etag' => 'ETag',
    'last-modified' => 'Last-Modified',
);

$curl = curl_init($upstreamUrl);
curl_setopt_array($curl, array(
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTPHEADER => $requestHeaders,
    CURLOPT_MAXREDIRS => 5,
    CURLOPT_NOBODY => $isHeadRequest,
    CURLOPT_RETURNTRANSFER => false,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_USERAGENT => 'Mozilla/5.0 ULiF Media Reader',
));

curl_setopt($curl, CURLOPT_HEADERFUNCTION, function ($handle, $line) use (&$responseHeaders, $allowedResponseHeaders) {
    $length = strlen($line);
    $trimmed = trim($line);
    if (stripos($trimmed, 'HTTP/') === 0) {
        $responseHeaders = array();
        return $length;
    }
    $separator = strpos($line, ':');
    if ($separator === false) { return $length; }
    $name = strtolower(trim(substr($line, 0, $separator)));
    if (isset($allowedResponseHeaders[$name])) {
        $responseHeaders[$allowedResponseHeaders[$name]] = trim(substr($line, $separator + 1));
    }
    return $length;
});

$sendHeaders = function () use (&$headersSent, &$responseHeaders, $curl) {
    if ($headersSent) { return; }
    $statusCode = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    http_response_code($statusCode >= 200 ? $statusCode : 502);
    foreach ($responseHeaders as $name => $value) {
        header($name . ': ' . $value);
    }
    if (!isset($responseHeaders['Content-Type'])) { header('Content-Type: video/mp4'); }
    header('Content-Disposition: inline');
    header('X-Content-Type-Options: nosniff');
    $headersSent = true;
};

curl_setopt($curl, CURLOPT_WRITEFUNCTION, function ($handle, $chunk) use ($sendHeaders, $isHeadRequest) {
    $sendHeaders();
    if (!$isHeadRequest) {
        echo $chunk;
        flush();
    }
    return strlen($chunk);
});

$success = curl_exec($curl);
if (!$headersSent) { $sendHeaders(); }
if ($success === false && !headers_sent()) {
    http_response_code(502);
}
curl_close($curl);
