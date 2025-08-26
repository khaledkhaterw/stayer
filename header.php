<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
    <div class="container header-content">
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-link" aria-label="الصفحة الرئيسية">
                <!--
                    تم استبدال الشعار المؤقت بصورة مكسورة بعنصر شعار نصي
                    يستخدم أيقونة لتمثيل الستائر مع خلفية ذهبية. يتم التحكم
                    في الأبعاد والألوان من خلال CSS لإضفاء مظهر عصري ومتناسق.
                -->
                <div class="site-logo">
                    <i class="fas fa-scroll" aria-hidden="true"></i>
                </div>
            </a>
            <div class="site-title-desc">
                <h1 class="site-title">
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <?php bloginfo('name'); ?>
                    </a>
                </h1>
                <p class="site-description"><?php bloginfo('description'); ?></p>
            </div>
        </div>
        <nav class="main-navigation">
            <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'primary-menu',
                ));
            ?>
        </nav>
        <div class="header-cta">
            <a href="<?php echo home_url('/quote'); ?>" class="btn btn-primary btn-large">طلب عرض سعر</a>
        </div>
    </div>
</header>