<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/* Page mobile de création — même template que citation_update en mode create. */
if (!isset($cit_form_mode)) {
    $cit_form_mode = 'create';
}
include __DIR__ . '/citation_update.php';
