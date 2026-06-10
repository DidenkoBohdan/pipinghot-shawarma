<?php
/**
 * Fallback template for the headless WordPress CMS.
 */

if (!defined('ABSPATH')) {
    exit;
}

header('Content-Type: text/plain; charset=utf-8');
echo 'Headless CMS for Piping Hot Shawarma.';
