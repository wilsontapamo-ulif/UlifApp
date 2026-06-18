<?php defined('BASEPATH') OR exit('No direct script access allowed');

function fix_img_url($url) {
    $url = str_replace('/fr/uploads/', '/uploads/', $url);
    $url = str_replace('https://test.ulif.app/', 'http://ulif.sc2lhng6673.universe.wf/', $url);
    return $url;
}
