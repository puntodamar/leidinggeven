<?php

function leidinggeven_enqueue_styles() {
    wp_enqueue_style('tailwindcss', get_template_directory_uri() . '/dist/css/tailwind.css');
}

function include_php_files_recursively($directory)
{
    foreach (glob($directory . '*.php') as $file) {
        require_once($file);
    }

    foreach (glob($directory . '*/', GLOB_ONLYDIR) as $subdir) {
        include_php_files_recursively($subdir);
    }
}


add_action('wp_enqueue_scripts', 'leidinggeven_enqueue_styles');
include_php_files_recursively(get_template_directory() . '/functions/components/');