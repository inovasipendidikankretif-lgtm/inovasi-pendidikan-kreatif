<?php
/**
 * Inovasi Pendidikan Kreatif Theme Functions
 *
 * @package IPK_Theme
 * @since 1.0.0
 */

declare(strict_types=1);

namespace IPK_Theme;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup Class
 */
class Theme_Setup {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('after_setup_theme', [$this, 'setup_theme']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('init', [$this, 'register_custom_post_types']);
        add_action('init', [$this, 'register_taxonomies']);
        add_action('init', [$this, 'register_menus']);
        add_filter('excerpt_length', [$this, 'custom_excerpt_length'], 999);
        add_action('widgets_init', [$this, 'register_sidebars']);
    }
    
    /**
     * Setup Theme
     */
    public function setup_theme(): void {
        // Load text domain
        load_theme_textdomain('ipk-theme', get_template_directory() . '/languages');
        
        // Add theme support
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('responsive-embeds');
        add_theme_support('editor-styles');
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script'
        ]);
        
        // Add support for Block Styles
        add_theme_support('wp-block-styles');
        
        // Add support for full and wide align images
        add_theme_support('align-wide');
        
        // Add custom image sizes
        add_image_size('ipk-featured', 800, 600, true);
        add_image_size('ipk-thumbnail', 400, 300, true);
        add_image_size('ipk-jurnal', 600, 400, true);
        add_image_size('ipk-buku', 300, 450, true);
        
        // Add editor styles
        add_editor_style('assets/css/editor-style.css');
    }
    
    /**
     * Enqueue Scripts and Styles
     */
    public function enqueue_assets(): void {
        $theme_version = wp_get_theme()->get('Version');
        
        // Google Fonts
        wp_enqueue_style(
            'ipk-google-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap',
            [],
            null
        );
        
        // Font Awesome
        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
            [],
            '6.4.0'
        );
        
        // Custom styles
        wp_enqueue_style(
            'ipk-custom-style',
            get_template_directory_uri() . '/assets/css/custom.css',
            [],
            $theme_version
        );
        
        // Main JavaScript
        wp_enqueue_script(
            'ipk-main-script',
            get_template_directory_uri() . '/assets/js/main.js',
            ['jquery'],
            $theme_version,
            true
        );
        
        // Dark Mode Script
        wp_enqueue_script(
            'ipk-dark-mode',
            get_template_directory_uri() . '/assets/js/dark-mode.js',
            [],
            $theme_version,
            true
        );
        
        // Localize script
        wp_localize_script('ipk-main-script', 'ipkTheme', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ipk-nonce'),
            'themeUrl' => get_template_directory_uri(),
        ]);
    }
    
    /**
     * Register Custom Post Types
     */
    public function register_custom_post_types(): void {
        // Jurnal Post Type
        register_post_type('jurnal', [
            'labels' => [
                'name' => __('Jurnal', 'ipk-theme'),
                'singular_name' => __('Jurnal', 'ipk-theme'),
                'add_new' => __('Tambah Jurnal', 'ipk-theme'),
                'add_new_item' => __('Tambah Jurnal Baru', 'ipk-theme'),
                'edit_item' => __('Edit Jurnal', 'ipk-theme'),
                'view_item' => __('Lihat Jurnal', 'ipk-theme'),
            ],
            'public' => true,
            'has_archive' => true,
            'show_in_rest' => true,
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'author'],
            'menu_icon' => 'dashicons-book-alt',
            'rewrite' => ['slug' => 'jurnal'],
        ]);
        
        // Buku Post Type
        register_post_type('buku', [
            'labels' => [
                'name' => __('Buku', 'ipk-theme'),
                'singular_name' => __('Buku', 'ipk-theme'),
                'add_new' => __('Tambah Buku', 'ipk-theme'),
                'add_new_item' => __('Tambah Buku Baru', 'ipk-theme'),
                'edit_item' => __('Edit Buku', 'ipk-theme'),
                'view_item' => __('Lihat Buku', 'ipk-theme'),
            ],
            'public' => true,
            'has_archive' => true,
            'show_in_rest' => true,
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'author'],
            'menu_icon' => 'dashicons-book',
            'rewrite' => ['slug' => 'katalog-buku'],
        ]);
        
        // Publikasi Post Type
        register_post_type('publikasi', [
            'labels' => [
                'name' => __('Publikasi', 'ipk-theme'),
                'singular_name' => __('Publikasi', 'ipk-theme'),
                'add_new' => __('Tambah Publikasi', 'ipk-theme'),
                'add_new_item' => __('Tambah Publikasi Baru', 'ipk-theme'),
                'edit_item' => __('Edit Publikasi', 'ipk-theme'),
                'view_item' => __('Lihat Publikasi', 'ipk-theme'),
            ],
            'public' => true,
            'has_archive' => true,
            'show_in_rest' => true,
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'author'],
            'menu_icon' => 'dashicons-media-document',
            'rewrite' => ['slug' => 'publikasi'],
        ]);
    }
    
    /**
     * Register Taxonomies
     */
    public function register_taxonomies(): void {
        // Kategori Publikasi
        register_taxonomy('kategori_publikasi', 'publikasi', [
            'labels' => [
                'name' => __('Kategori Publikasi', 'ipk-theme'),
                'singular_name' => __('Kategori', 'ipk-theme'),
            ],
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'kategori-publikasi'],
        ]);
        
        // Tipe Publikasi
        register_taxonomy('tipe_publikasi', 'publikasi', [
            'labels' => [
                'name' => __('Tipe Publikasi', 'ipk-theme'),
                'singular_name' => __('Tipe', 'ipk-theme'),
            ],
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'tipe'],
        ]);
        
        // Kategori Buku
        register_taxonomy('kategori_buku', 'buku', [
            'labels' => [
                'name' => __('Kategori Buku', 'ipk-theme'),
                'singular_name' => __('Kategori', 'ipk-theme'),
            ],
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'kategori-buku'],
        ]);
    }
    
    /**
     * Register Navigation Menus
     */
    public function register_menus(): void {
        register_nav_menus([
            'primary' => __('Primary Menu', 'ipk-theme'),
            'footer-quick' => __('Footer Quick Links', 'ipk-theme'),
            'footer-publikasi' => __('Footer Publikasi', 'ipk-theme'),
        ]);
    }
    
    /**
     * Custom Excerpt Length
     */
    public function custom_excerpt_length(int $length): int {
        return 25;
    }
    
    /**
     * Register Sidebars
     */
    public function register_sidebars(): void {
        register_sidebar([
            'name' => __('Sidebar Blog', 'ipk-theme'),
            'id' => 'sidebar-blog',
            'description' => __('Widget area for blog sidebar', 'ipk-theme'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h3 class="widget-title">',
            'after_title' => '</h3>',
        ]);
    }
}

// Initialize theme
new Theme_Setup();

/**
 * Custom Meta Boxes for Jurnal
 */
class Jurnal_Meta_Boxes {
    
    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post_jurnal', [$this, 'save_meta_boxes']);
    }
    
    public function add_meta_boxes(): void {
        add_meta_box(
            'jurnal_details',
            __('Detail Jurnal', 'ipk-theme'),
            [$this, 'render_meta_box'],
            'jurnal',
            'normal',
            'high'
        );
    }
    
    public function render_meta_box(\WP_Post $post): void {
        wp_nonce_field('jurnal_meta_box', 'jurnal_meta_box_nonce');
        
        $issn = get_post_meta($post->ID, '_jurnal_issn', true);
        $frekuensi = get_post_meta($post->ID, '_jurnal_frekuensi', true);
        $jumlah_artikel = get_post_meta($post->ID, '_jurnal_jumlah_artikel', true);
        $url = get_post_meta($post->ID, '_jurnal_url', true);
        ?>
        <table class="form-table">
            <tr>
                <th><label for="jurnal_issn">ISSN</label></th>
                <td><input type="text" id="jurnal_issn" name="jurnal_issn" value="<?php echo esc_attr($issn); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="jurnal_frekuensi">Frekuensi Terbit</label></th>
                <td>
                    <select id="jurnal_frekuensi" name="jurnal_frekuensi">
                        <option value="bulanan" <?php selected($frekuensi, 'bulanan'); ?>>Bulanan</option>
                        <option value="triwulan" <?php selected($frekuensi, 'triwulan'); ?>>Triwulan</option>
                        <option value="semesteran" <?php selected($frekuensi, 'semesteran'); ?>>Semesteran</option>
                        <option value="tahunan" <?php selected($frekuensi, 'tahunan'); ?>>Tahunan</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="jurnal_jumlah_artikel">Jumlah Artikel</label></th>
                <td><input type="number" id="jurnal_jumlah_artikel" name="jurnal_jumlah_artikel" value="<?php echo esc_attr($jumlah_artikel); ?>" class="small-text"></td>
            </tr>
            <tr>
                <th><label for="jurnal_url">URL Jurnal</label></th>
                <td><input type="url" id="jurnal_url" name="jurnal_url" value="<?php echo esc_url($url); ?>" class="regular-text"></td>
            </tr>
        </table>
        <?php
    }
    
    public function save_meta_boxes(int $post_id): void {
        if (!isset($_POST['jurnal_meta_box_nonce']) || 
            !wp_verify_nonce($_POST['jurnal_meta_box_nonce'], 'jurnal_meta_box')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        $fields = ['jurnal_issn', 'jurnal_frekuensi', 'jurnal_jumlah_artikel', 'jurnal_url'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}

new Jurnal_Meta_Boxes();

/**
 * Custom Meta Boxes for Buku
 */
class Buku_Meta_Boxes {
    
    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post_buku', [$this, 'save_meta_boxes']);
    }
    
    public function add_meta_boxes(): void {
        add_meta_box(
            'buku_details',
            __('Detail Buku', 'ipk-theme'),
            [$this, 'render_meta_box'],
            'buku',
            'normal',
            'high'
        );
    }
    
    public function render_meta_box(\WP_Post $post): void {
        wp_nonce_field('buku_meta_box', 'buku_meta_box_nonce');
        
        $penulis = get_post_meta($post->ID, '_buku_penulis', true);
        $penerbit = get_post_meta($post->ID, '_buku_penerbit', true);
        $tahun = get_post_meta($post->ID, '_buku_tahun', true);
        $halaman = get_post_meta($post->ID, '_buku_halaman', true);
        $isbn = get_post_meta($post->ID, '_buku_isbn', true);
        ?>
        <table class="form-table">
            <tr>
                <th><label for="buku_penulis">Penulis</label></th>
                <td><input type="text" id="buku_penulis" name="buku_penulis" value="<?php echo esc_attr($penulis); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="buku_penerbit">Penerbit</label></th>
                <td><input type="text" id="buku_penerbit" name="buku_penerbit" value="<?php echo esc_attr($penerbit); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="buku_tahun">Tahun Terbit</label></th>
                <td><input type="number" id="buku_tahun" name="buku_tahun" value="<?php echo esc_attr($tahun); ?>" class="small-text"></td>
            </tr>
            <tr>
                <th><label for="buku_halaman">Jumlah Halaman</label></th>
                <td><input type="number" id="buku_halaman" name="buku_halaman" value="<?php echo esc_attr($halaman); ?>" class="small-text"></td>
            </tr>
            <tr>
                <th><label for="buku_isbn">ISBN</label></th>
                <td><input type="text" id="buku_isbn" name="buku_isbn" value="<?php echo esc_attr($isbn); ?>" class="regular-text"></td>
            </tr>
        </table>
        <?php
    }
    
    public function save_meta_boxes(int $post_id): void {
        if (!isset($_POST['buku_meta_box_nonce']) || 
            !wp_verify_nonce($_POST['buku_meta_box_nonce'], 'buku_meta_box')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        $fields = ['buku_penulis', 'buku_penerbit', 'buku_tahun', 'buku_halaman', 'buku_isbn'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}

new Buku_Meta_Boxes();

/**
 * Helper Functions
 */

/**
 * Get formatted date
 */
function ipk_get_formatted_date(?string $date = null): string {
    $date = $date ?? get_the_date('c');
    return sprintf(
        '<time datetime="%1$s">%2$s</time>',
        esc_attr($date),
        esc_html(get_the_date())
    );
}

/**
 * Get reading time
 */
function ipk_get_reading_time(int $post_id = 0): string {
    $post_id = $post_id ?: get_the_ID();
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // 200 words per minute
    
    return sprintf(
        _n('%s menit baca', '%s menit baca', $reading_time, 'ipk-theme'),
        number_format_i18n($reading_time)
    );
}

/**
 * Get post views
 */
function ipk_get_post_views(int $post_id = 0): int {
    $post_id = $post_id ?: get_the_ID();
    $count = get_post_meta($post_id, '_post_views_count', true);
    return $count ? (int) $count : 0;
}

/**
 * Set post views
 */
function ipk_set_post_views(int $post_id = 0): void {
    $post_id = $post_id ?: get_the_ID();
    $count = ipk_get_post_views($post_id);
    update_post_meta($post_id, '_post_views_count', $count + 1);
}

// Track post views
add_action('wp_head', function(): void {
    if (is_single()) {
        ipk_set_post_views();
    }

// Tambahkan di bagian bawah functions.php sebelum penutup
require_once get_template_directory() . '/inc/publikasi-helpers.php';
});