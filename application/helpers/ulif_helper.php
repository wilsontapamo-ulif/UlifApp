<?php defined('BASEPATH') OR exit('No direct script access allowed');

function fix_img_url($url) {
    $wrong = 'https://test.ulif.app/';
    $correct = 'http://ulif.sc2lhng6673.universe.wf/';
    if (strpos($url, $wrong) === 0) {
        return $correct . substr($url, strlen($wrong));
    }
    return $url;
}
