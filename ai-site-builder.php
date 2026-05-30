<?php

/**
 * Plugin Name: AI Site Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', function () {

    register_rest_route('ai-builder/v1', '/ping', [
        'methods' => 'GET',
        'callback' => function () {
            return [
                'success' => true,
                'message' => 'AI Builder API working'
            ];
        }
    ]);

    register_rest_route('ai-builder/v1', '/create-page', [
        'methods' => 'POST',
        'callback' => 'ai_create_page'
    ]);

});

function ai_create_page($request) {

    $params = $request->get_json_params();

    $page_id = wp_insert_post([
        'post_title' => $params['title'],
        'post_content' => $params['content'],
        'post_status' => 'publish',
        'post_type' => 'page'
    ]);

    return [
        'success' => true,
        'page_id' => $page_id
    ];
}