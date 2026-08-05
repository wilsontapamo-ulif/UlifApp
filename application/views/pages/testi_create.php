<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/* Page mobile de création — même template que testi_update en mode create. */
if (!isset($testi_form_mode)) {
    $testi_form_mode = 'create';
}
include __DIR__ . '/testi_update.php';
