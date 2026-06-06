<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Campay Configuration
| -------------------------------------------------------------------
| Environment-specific configuration for Campay payment integration
*/

$config['campay_app_id'] = getenv('CAMPAY_APP_ID') ?: '';
$config['campay_app_username'] = getenv('CAMPAY_APP_USERNAME') ?: '';
$config['campay_app_password'] = getenv('CAMPAY_APP_PASSWORD') ?: '';
$config['campay_permanent_access_token'] = getenv('CAMPAY_PERMANENT_ACCESS_TOKEN') ?: '';
$config['campay_webhook_key'] = getenv('CAMPAY_WEBHOOK_KEY') ?: '';
$config['campay_environment'] = getenv('CAMPAY_ENV') ?: 'development';