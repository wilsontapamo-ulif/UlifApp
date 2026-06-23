<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function set_cors_headers()
{
    $allowed = [
        'http://localhost',
        'https://localhost',
        'https://ulif.app',
        'http://ulif.app',
    ];

    $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

    if(in_array($origin, $allowed))
        header('Access-Control-Allow-Origin: ' . $origin);
    else
        header('Access-Control-Allow-Origin: ' . (isset($_SERVER['HTTP_HOST']) ? (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] : '*'));

    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Vary: Origin');

    // Répondre immédiatement aux requêtes OPTIONS (preflight)
    if($_SERVER['REQUEST_METHOD'] === 'OPTIONS')
    {
        http_response_code(200);
        exit();
    }
}