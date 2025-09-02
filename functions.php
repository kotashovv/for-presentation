<?php
<?php

namespace ForceStaff;

if (!defined('ABSPATH')) exit;

final class Theme {
    private static $instance = null;
    
    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_constants();
        $this->init_hooks();
        $this->include_dependencies();
    }

    private function define_constants() {
        define('FORCESTAFF_VERSION', '1.0.0');
        define('FORCESTAFF_PATH', get_template_directory());
        define('FORCESTAFF_URI', get_template_directory_uri());
    }

    private function init_hooks() {
        add_action('after_setup_theme', [$this, 'setup_theme']);
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);
        add_action('init', [$this, 'register_menus']);
        add_action('init', [$this, 'register_post_types']);
        add_action('acf/init', [$this, 'register_blocks']);
        add_filter('script_loader_tag', [$this, 'add_module_type'], 10, 3);
        add_filter('upload_mimes', [$this, 'allow_svg_upload']);
        add_action('rest_api_init', [$this, 'register_rest_routes']);
    }

    public function setup_theme() {
        load_theme_textdomain('forcestaff', FORCESTAFF_PATH . '/languages');
        
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
        add_theme_support('custom-logo');
        add_theme_support('woocommerce');
    }

    public function register_assets() {
        // Vendor styles
        wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css');
        wp_enqueue_style('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.css');
        
        // Theme styles
        wp_enqueue_style('forcestaff-main', FORCESTAFF_URI . '/assets/css/main.css', [], FORCESTAFF_VERSION);
        wp_enqueue_style('forcestaff-critical', FORCESTAFF_URI . '/assets/css/critical.css', [], FORCESTAFF_VERSION);
        
        // Vendor scripts
        wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', [], null, true);
        wp_enqueue_script('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.js', [], null, true);
        wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js', [], null, true);
        
        // Theme scripts
        wp_enqueue_script('forcestaff-app', FORCESTAFF_URI . '/assets/js/app.js', ['jquery'], FORCESTAFF_VERSION, true);
        
        wp_localize_script('forcestaff-app', 'forcestaffData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('forcestaff-nonce'),
            'restUrl' => rest_url('forcestaff/v1/'),
        ]);
    }

    public function register_menus() {
        register_nav_menus([
            'header-menu' => __('Header Menu', 'forcestaff'),
            'footer-menu' => __('Footer Menu', 'forcestaff')
        ]);
    }

    public function register_post_types() {
        register_post_type('reviews', [
            'public' => true,
            'labels' => ['name' => __('Reviews', 'forcestaff')],
            'supports' => ['title', 'editor', 'thumbnail'],
            'show_in_rest' => true,
        ]);
    }

    public function register_blocks() {
        if (function_exists('acf_register_block_type')) {
            acf_register_block_type([
                'name' => 'hero',
                'title' => __('Hero Section', 'forcestaff'),
                'render_template' => 'template-parts/blocks/hero.php',
                'category' => 'forcestaff',
                'mode' => 'edit'
            ]);
        }
    }

    public function register_rest_routes() {
        register_rest_route('forcestaff/v1', '/contact', [
            'methods' => 'POST',
            'callback' => [$this, 'handle_contact_form'],
            'permission_callback' => '__return_true'
        ]);
    }

    public function handle_contact_form(\WP_REST_Request $request) {
        $params = $request->get_params();
        
        if (!wp_verify_nonce($params['nonce'], 'forcestaff-nonce')) {
            return new \WP_Error('invalid_nonce', 'Invalid nonce', ['status' => 403]);
        }

        $to = get_option('admin_email');
        $subject = sprintf(__('New contact form submission from %s', 'forcestaff'), get_bloginfo('name'));
        $message = wp_kses_post($params['message']);
        
        $headers = ['Content-Type: text/html; charset=UTF-8'];
        
        $sent = wp_mail($to, $subject, $message, $headers);
        
        return ['success' => $sent];
    }

    public function add_module_type($tag, $handle, $src) {
        if ('forcestaff-app' === $handle) {
            return '<script type="module" src="' . esc_url($src) . '"></script>';
        }
        return $tag;
    }

    public function allow_svg_upload($mimes) {
        $mimes['svg'] = 'image/svg+xml';
        return $mimes;
    }

    private function include_dependencies() {
        require_once FORCESTAFF_PATH . '/inc/helpers.php';
        require_once FORCESTAFF_PATH . '/inc/customizer.php';
        require_once FORCESTAFF_PATH . '/inc/widgets.php';
    }
}

function forcestaff() {
    return Theme::instance();
}

forcestaff();

add_filter('body_class', function($classes) {
    if (is_page_template('land.php')) {
        $classes[] = 'landing-page';
    }
    return $classes;
});

add_action('wp_ajax_load_more_reviews', 'load_more_reviews');
add_action('wp_ajax_nopriv_load_more_reviews', 'load_more_reviews');

function load_more_reviews() {
    check_ajax_referer('forcestaff-nonce', 'nonce');
    
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    
    $reviews = new \WP_Query([
        'post_type' => 'reviews',
        'posts_per_page' => 6,
        'paged' => $page
    ]);
    
    ob_start();
    if ($reviews->have_posts()) {
        while ($reviews->have_posts()) {
            $reviews->the_post();
            get_template_part('template-parts/content', 'review');
        }
    }
    $html = ob_get_clean();
    
    wp_send_json_success([
        'html' => $html,
        'hasMore' => $reviews->max_num_pages > $page
    ]);
}

add_action('wp_head', function() {
    if (is_page_template('land.php')) {
        echo '<link rel="preload" href="' . FORCESTAFF_URI . '/assets/fonts/main-font.woff2" as="font" type="font/woff2" crossorigin>';
    }
}, 1);

if (!function_exists('dd')) {
    function dd($data) {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
        die();
    }
}