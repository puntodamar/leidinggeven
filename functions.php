<?php

function leidinggeven_enqueue_styles() {
    wp_enqueue_style('tailwindcss', get_template_directory_uri() . '/dist/css/tailwind.css');
}
add_action('wp_enqueue_scripts', 'leidinggeven_enqueue_styles');