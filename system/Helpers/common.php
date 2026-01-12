<?php

use Config\Config;
use System\Libraries\Flasher;

/**
 * Get the base URL
 * @param string $path (optional)
 * @return string base_url and path
 */
function base_url($path = '') {
    return Config::getBaseUrl() . $path;
}

function app_name() {
    return Config::getSiteName();
}

/**
 * Simple Redirect
 * @param string $path
 */
function redirect($path) {
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Redirect with flasher
 * @param string $path
 * @param string $type flasher type
 * @param string $title flasher title
 * @param string $message flasher message
 */

function go_to($path, $type, $title, $message) {
    Flasher::setFlash($type, $title, $message);
    redirect($path);
}

/**
 * Path to logo
 */
function logo(){
    return base_url() . '/public/assets/img/logo.png';
}

/**
 * Path to media
 * @param string $path: include subfolder and filename.
 */
function get_media($path) {
    return base_url() . '/public/media/' . $path;
}

/**
 * Debugging helper
 */
function dd($data) {
    echo "<pre style='background: #333; color: #fff; padding: 15px; border-radius: 5px;'>";
    print_r($data);
    echo "</pre>";
}

/**
 * Check if application is in setup mode
 * @return bool
 */
function is_setup_mode(){
    return Config::isSetupMode();
}

/**
 * Check if this is an internal url
 */
function is_internal_url($target_url){
    $my_host = parse_url(base_url(), PHP_URL_HOST);
    $target_host = parse_url($target_url, PHP_URL_HOST);
    if(empty($target_host)) {
        return true;
    } else {
        return false;
    }
}

/**
 * To get Geochart Key
 */

function geochartKey() {
    return Config::get_key('Geochart');
}

function trimText($text, $num){
    return implode(' ', array_slice(explode(' ', trim($text)), 0, $num)) . '...';
}