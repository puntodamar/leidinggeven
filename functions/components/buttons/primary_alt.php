<?php

function primary_alt_button_shortcode($atts, $content = null) {
    $atts = shortcode_atts(
        array(
            'url' => '#',
            'text' => 'Click Me',
            'svg' => '',
        ),
        $atts,
        'primary_alt_button'
    );

    $svg_content = '';

    if (!empty($atts['svg'])) {

        $svg_path = get_template_directory() . '/assets/svg/icons/' . $atts['svg'];

        if (file_exists($svg_path)) {
            $svg_content = file_get_contents($svg_path);
        } else {
            $svg_content = '';
        }
    }

    return '<div class="px-4 py-3 bg-lime-400 inline-flex rounded-lg shadow-[0px_2px_4px_0px_rgba(16,24,40,0.02)] shadow-[0px_14px_32px_-2px_rgba(16,24,40,0.06)] outline outline-[1.50px] outline-offset-[-1.50px] outline-white flex justify-center items-center gap-2">
                ' . $svg_content . '
                <div class="text-white text-base font-semibold font-inter leading-6">' . esc_html($atts['text']) . '</div>
            </div>';
}

add_shortcode('primary_alt_button', 'primary_alt_button_shortcode');