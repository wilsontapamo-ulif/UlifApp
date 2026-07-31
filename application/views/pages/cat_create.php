<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/* Page mobile de création — même template que cat_update en mode create. */
if (!isset($cat_form_mode)) {
    $cat_form_mode = 'create';
}
include __DIR__ . '/cat_update.php';
