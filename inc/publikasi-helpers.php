<?php
/**
 * Publikasi Helper Functions
 * 
 * @package IPK_Theme
 */

declare(strict_types=1);

namespace IPK_Theme\Publikasi;

/**
 * Get badge color for publikasi type
 */
function get_badge_color(string $slug): string {
    $colors = [
        'esai' => '#F85606',
        'esai-opini' => '#F85606',
        'critical-review' => '#0F2C59',
        'studi-kasus' => '#2ECC71',
        'case-study' => '#2ECC71',
    ];
    
    return $colors[$slug] ?? '#6C757D';
}

/**
 * Get badge icon for publikasi type
 */
function get_badge_icon(string $slug): string {
    $icons = [
        'esai' => 'fa-pen-fancy',
        'esai-opini' => 'fa-pen-fancy',
        'critical-review' => 'fa-search',
        'studi-kasus' => 'fa-microscope',
        'case-study' => 'fa-microscope',
    ];
    
    return $icons[$slug] ?? 'fa-file-alt';
}

/**
 * Render publikasi badge
 */
function render_publikasi_badge(?int $post_id = null): void {
    $post_id = $post_id ?? get_the_ID();
    $terms = get_the_terms($post_id, 'tipe_publikasi');
    
    if (!$terms || is_wp_error($terms)) {
        return;
    }
    
    $term = $terms[0];
    $color = get_badge_color($term->slug);
    $icon = get_badge_icon($term->slug);
    
    printf(
        '<span class="publikasi-badge" style="background-color: %s;">
            <i class="fas %s"></i> %s
        </span>',
        esc_attr($color),
        esc_attr($icon),
        esc_html($term->name)
    );
}