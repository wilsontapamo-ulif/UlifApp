<?php
$config_file = __DIR__ . '/application/config/config.php';
$sess_name = 'ci_session'; // valeur par défaut

if(file_exists($config_file)) {
    $content = file_get_contents($config_file);
    if(preg_match("/\\\$config\['sess_cookie_name'\]\s*=\s*'([^']+)'/", $content, $m))
        $sess_name = $m[1];
}

session_name($sess_name);
session_start();

// if(empty($_SESSION['user_id'])) {
//     http_response_code(403);
//     exit('Accès refusé');
// }

$file_id = isset($_GET['id']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['id']) : '';

if(empty($file_id)) {
    http_response_code(400);
    exit('ID manquant');
}

$download_url = 'https://drive.google.com/uc?export=download&id=' . $file_id;

$ch = curl_init($download_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_HEADER, true); // ← récupérer aussi les headers

$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

$body = substr($response, $header_size);

// Afficher le diagnostic en clair
header('Content-Type: text/plain; charset=utf-8');
echo "=== HTTP CODE ===\n";
echo $http_code . "\n\n";
echo "=== CONTENT TYPE ===\n";
echo $content_type . "\n\n";
echo "=== TAILLE BODY ===\n";
echo strlen($body) . " octets\n\n";
echo "=== DEBUT DU BODY ===\n";
echo substr($body, 0, 500) . "\n";