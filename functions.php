<?php
// إعداد القالب الأساسي
function enjaz_theme_setup() {
    // دعم القوائم
    add_theme_support('menus');
    add_theme_support('nav-menus');
    
    // تسجيل مواقع القوائم
    register_nav_menus([
        'primary' => __('القائمة الرئيسية', 'enjaz-curtains'),
    ]);
    
    // دعم الصور البارزة والشعار
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'enjaz_theme_setup');

// ربط ملفات CSS و JS
function enjaz_enqueue_scripts() {
    wp_enqueue_style('enjaz-style', get_stylesheet_uri());
    wp_enqueue_style('enjaz-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
    wp_enqueue_script('enjaz-main', get_template_directory_uri() . '/js/main.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'enjaz_enqueue_scripts');