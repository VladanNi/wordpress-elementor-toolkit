<?php
/**
 * Plugin Name: Developer Elementor Toolkit
 * Description: Adds a reusable call-to-action widget to Elementor.
 * Version: 0.1.0
 * Requires PHP: 7.4
 * Text Domain: developer-elementor-toolkit
 */
namespace DeveloperToolkit;
defined('ABSPATH') || exit;

add_action('elementor/widgets/register', function ($manager) {
    require_once __DIR__ . '/includes/class-cta-widget.php';
    $manager->register(new CTA_Widget());
});
