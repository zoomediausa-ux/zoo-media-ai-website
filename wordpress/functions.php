<?php
/**
 * Zoo Media AI Theme Functions
 *
 * @package ZooMediaAI
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function zoomediai_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'zoomediai'),
        'footer' => __('Footer Menu', 'zoomediai')
    ));
    
    // Set content width
    global $content_width;
    if (!isset($content_width)) {
        $content_width = 1280;
    }
}
add_action('after_setup_theme', 'zoomediai_setup');

/**
 * Enqueue Scripts and Styles
 */
function zoomediai_scripts() {
    // Theme stylesheet
    wp_enqueue_style('zoomediai-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Google Fonts
    wp_enqueue_style('zoomediai-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap', array(), null);
    
    // Theme JavaScript
    wp_enqueue_script('zoomediai-main', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true);
    
    // Pass AJAX URL to JavaScript
    wp_localize_script('zoomediai-main', 'zoomediai_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('zoomediai_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'zoomediai_scripts');

/**
 * Add custom body classes
 */
function zoomediai_body_classes($classes) {
    // Add page slug class
    if (is_page()) {
        $classes[] = 'page-' . sanitize_html_class(get_post_field('post_name'));
    }
    
    return $classes;
}
add_filter('body_class', 'zoomediai_body_classes');

/**
 * Custom excerpt length
 */
function zoomediai_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'zoomediai_excerpt_length', 999);

/**
 * Custom excerpt more
 */
function zoomediai_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'zoomediai_excerpt_more');

/**
 * Disable WordPress default gallery styles
 */
add_filter('use_default_gallery_style', '__return_false');

/**
 * Add async/defer to scripts
 */
function zoomediai_script_loader_tag($tag, $handle) {
    if ('zoomediai-main' === $handle) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'zoomediai_script_loader_tag', 10, 2);

/**
 * Custom login page logo
 */
function zoomediai_login_logo() {
    ?>
    <style type="text/css">
        #login h1 a {
            background-image: none;
            text-indent: 0;
            width: auto;
            height: auto;
            font-size: 24px;
            font-weight: 800;
            color: #6366f1;
            text-decoration: none;
        }
        #login h1 a:before {
            content: "🦁 Zoo Media AI";
        }
        body.login {
            background: #0f172a;
        }
        .login form {
            background: #1e293b;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .login label {
            color: #94a3b8;
        }
        .login input[type="text"],
        .login input[type="password"] {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
        }
        .wp-core-ui .button-primary {
            background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
            border: none;
        }
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'zoomediai_login_logo');

/**
 * Custom admin footer
 */
function zoomediai_admin_footer() {
    echo '<span id="footer-thankyou">Powered by Zoo Media AI</span>';
}
add_filter('admin_footer_text', 'zoomediai_admin_footer');

/**
 * Remove WordPress version from head
 */
remove_action('wp_head', 'wp_generator');

/**
 * Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Security headers
 */
function zoomediai_security_headers() {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
add_action('send_headers', 'zoomediai_security_headers');
