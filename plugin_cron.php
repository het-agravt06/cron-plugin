<?php
/*
Plugin Name: plugin Cron Example
plugin uri:https://example.com
description: My first plugin cron 
version: 0.1.1
author: Het Agravat 
author uri: https://example.com
license: GPL2    
*/

if (!defined('ABSPATH')) {
    exit;
}


add_filter('cron_schedules', function ($schedules) {
    $schedules['every_minute'] = array(
        'interval' => 60,
        'display'  => 'Every Minute'
    );

    return $schedules;
});


register_activation_hook(__FILE__, function () {

    if (!wp_next_scheduled('movie_cron_hook')) {

        wp_schedule_event(
            time(),
            'every_minute',
            'movie_cron_hook'
        );
    }
});


add_action('movie_cron_hook', function () {

    $file = plugin_dir_path(__FILE__) . 'log.txt';

    file_put_contents(
        $file,
        date('Y-m-d H:i:s') . " Cron Executed\n",
        FILE_APPEND
    );
});


register_deactivation_hook(__FILE__, function () {

    $timestamp = wp_next_scheduled('movie_cron_hook');

    if ($timestamp) {

        wp_unschedule_event(
            $timestamp,
            'movie_cron_hook'
        );
    }
});