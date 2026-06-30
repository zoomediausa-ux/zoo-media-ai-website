<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <?php wp_head(); ?>
    
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    
    <meta name="description" content="Zoo Media AI delivers AI-powered marketing, media production, and brand solutions for businesses, professionals, and entrepreneurs.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <?php if (is_page_template('page-home.php')) : ?>
    <style>
        /* Critical CSS for above-the-fold content */
        .navbar{position:fixed;top:0;left:0;right:0;z-index:1000;padding:1rem 0;background:rgba(15,23,42,.9);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,.05)}
        .nav-container{display:flex;align-items:center;justify-content:space-between}
        .logo{display:flex;align-items:center;gap:.5rem;font-size:1.25rem;font-weight:800;color:#fff}
        .hero{position:relative;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:8rem 0 4rem;overflow:hidden;background:#0f172a}
        .hero-content{position:relative;z-index:1;text-align:center;max-width:900px}
        .hero-title{font-size:clamp(2.5rem,6vw,4.5rem);font-weight:900;line-height:1.1;color:#fff;margin-bottom:1.5rem}
    </style>
    <?php endif; ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="container nav-container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <span class="logo-icon">🦁</span>
            <span class="logo-text">Zoo Media <span class="logo-ai">AI</span></span>
        </a>
        
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => 'nav-menu',
            'fallback_cb' => false,
            'items_wrap' => '<ul id="navMenu" class="%2$s">%3$s</ul>',
            'link_before' => '',
            'link_after' => ''
        ));
        ?>
        
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>
