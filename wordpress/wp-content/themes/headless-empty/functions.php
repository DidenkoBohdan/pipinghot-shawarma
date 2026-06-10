<?php
/**
 * Theme bootstrap for the headless WordPress CMS.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('template_redirect', function (): void {
    if (is_admin() || wp_is_json_request()) {
        return;
    }

    wp_redirect('http://localhost:5173', 302);
    exit;
});
