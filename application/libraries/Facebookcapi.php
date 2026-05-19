<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Facebookcapi {
    protected $CI;
    private $pixel_id;
    private $access_token;
    private $test_event_code;

    public function __construct() {
        $this->CI =& get_instance();
        // Load configuration keys, falling back to defaults if not set
        $this->pixel_id = $this->CI->config->item('facebook_pixel_id') ?: '983881007353925';
        $this->access_token = $this->CI->config->item('facebook_capi_token') ?: 'EAAPciyUJq3IBRWZCFVxhUEfhJB2nZBMSKXfwGl1U4tuiCAdLf2SYfZBDyFWYZBRZCYaPkJ2BoNmWyuqfxKzZBRHdwoEhegi0fBo1eUx8oOgkxownbNgnqSCRgxWngSOX5aYgTeICpD3iAnn4SIFjZCiZBFUxMD6j8CcKoeoXNZCWvGgTi13S6KTGh9ZAYCYnbk9QZDZD';
        $this->test_event_code = $this->CI->config->item('facebook_test_event_code') ?: 'TEST84929';
    }

    /**
     * Standardize and SHA-256 hash user data according to Facebook guidelines.
     * All data should be trimmed, lowercased, and hashed with SHA-256.
     */
    private function hash_data($value) {
        if (empty($value)) {
            return null;
        }
        return hash('sha256', strtolower(trim($value)));
    }

    /**
     * Clean and format phone number before hashing.
     * Hashing should be done on numbers only (including country code, e.g., 16505551212).
     */
    private function clean_phone($phone) {
        if (empty($phone)) {
            return null;
        }
        // Remove non-digit characters
        $cleaned = preg_replace('/\D/', '', $phone);
        // If it starts with 00, replace with nothing (standard country code syntax is just the numbers)
        if (substr($cleaned, 0, 2) === '00') {
            $cleaned = substr($cleaned, 2);
        }
        return $cleaned;
    }

    /**
     * Send event to Meta Conversions API (CAPI)
     *
     * @param string $event_name The standard event name (e.g. PageView, CompleteRegistration, Purchase, InitiateCheckout)
     * @param array $user_data Associative array of user data (email, phone, first_name, last_name, etc.)
     * @param array $custom_data Custom parameters (value, currency, content_name, etc.)
     * @param string|null $event_id Unique event ID for deduplication with browser pixel
     */
    public function send_event($event_name, $user_data = [], $custom_data = [], $event_id = null) {
        $event_time = time();
        
        $hashed_user_data = [];

        // Hashing personal identifiers for privacy
        if (!empty($user_data['email'])) {
            $hashed_user_data['em'] = [$this->hash_data($user_data['email'])];
        }
        if (!empty($user_data['phone'])) {
            $cleaned_phone = $this->clean_phone($user_data['phone']);
            if ($cleaned_phone) {
                $hashed_user_data['ph'] = [$this->hash_data($cleaned_phone)];
            }
        }
        if (!empty($user_data['first_name'])) {
            $hashed_user_data['fn'] = [$this->hash_data($user_data['first_name'])];
        }
        if (!empty($user_data['last_name'])) {
            $hashed_user_data['ln'] = [$this->hash_data($user_data['last_name'])];
        }

        // Automatic server data
        $hashed_user_data['client_ip_address'] = $this->get_client_ip();
        $hashed_user_data['client_user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $event = [
            'event_name' => $event_name,
            'event_time' => $event_time,
            'action_source' => 'website',
            'event_source_url' => current_url(),
            'user_data' => array_filter($hashed_user_data)
        ];

        if (!empty($custom_data)) {
            $event['custom_data'] = array_filter($custom_data);
        }

        if ($event_id) {
            $event['event_id'] = $event_id;
        }

        $payload = [
            'data' => [$event]
        ];

        // Include test event code if provided
        if (!empty($this->test_event_code)) {
            $payload['test_event_code'] = $this->test_event_code;
        }

        $url = "https://graph.facebook.com/v19.0/{$this->pixel_id}/events?access_token={$this->access_token}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        log_message('info', "Facebook CAPI Event [{$event_name}] sent. HTTP Code: {$http_code}. Response: {$response}");

        return [
            'code' => $http_code,
            'response' => json_decode($response, true)
        ];
    }

    /**
     * Get client's correct IP address considering proxies/Cloudflare
     */
    private function get_client_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        }
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }
}
