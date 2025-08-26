<?php
/**
 * صفحة تواصل معنا
 *
 * Template Name: تواصل معنا
 *
 * توفر هذه الصفحة معلومات عن طرق التواصل مع شركة إنجاز للستائر. تتضمن أقساماً
 * للفروع المختلفة ونموذج تواصل إلكتروني بسيط. تم الاعتماد على متغيرات الثيم
 * لتكوين الألوان والخطوط بما يتماشى مع باقي الصفحات.
 */

get_header(); ?>

<main id="primary" class="site-main contact-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">تواصل معنا</h1>
            <p class="page-description">نحن هنا للإجابة على استفساراتكم وتقديم أفضل الحلول</p>
        </div>
        <div class="contact-grid">
            <!-- بطاقة فرع مكة -->
            <div class="contact-card">
                <h3><i class="fas fa-kaaba"></i> فرع مكة المكرمة</h3>
                <p><?php echo esc_html(get_theme_mod('enjaz_makkah_address', 'طريق الملك عبدالعزيز، مكة المكرمة')); ?></p>
                <p><strong>الهاتف:</strong> <a href="tel:<?php echo esc_attr(get_theme_mod('enjaz_phone','0506080443')); ?>"><?php echo esc_html(get_theme_mod('enjaz_phone','0506080443')); ?></a></p>
                <p><strong>ساعات العمل:</strong> <?php echo esc_html(get_theme_mod('enjaz_working_hours', 'السبت - الخميس: 8ص - 11م')); ?></p>
                <p>
                    <a href="https://wa.me/966<?php echo esc_attr(preg_replace('/[^0-9]/', '', get_theme_mod('enjaz_phone', '0506080443'))); ?>?text=مرحبا، أود الاستفسار عن خدماتكم" target="_blank" class="btn btn-whatsapp btn-small">
                        واتساب مباشر
                    </a>
                </p>
            </div>
            <!-- بطاقة فرع الرياض -->
            <div class="contact-card">
                <h3><i class="fas fa-building"></i> فرع الرياض</h3>
                <p><?php echo esc_html(get_theme_mod('enjaz_riyadh_address', 'شارع العليا، الرياض')); ?></p>
                <p><strong>الهاتف:</strong> <a href="tel:<?php echo esc_attr(get_theme_mod('enjaz_riyadh_phone','0506080443')); ?>"><?php echo esc_html(get_theme_mod('enjaz_riyadh_phone','0506080443')); ?></a></p>
                <p><strong>ساعات العمل:</strong> <?php echo esc_html(get_theme_mod('enjaz_riyadh_hours', 'السبت - الخميس: 8ص - 11م')); ?></p>
                <p>
                    <a href="https://wa.me/966<?php echo esc_attr(preg_replace('/[^0-9]/', '', get_theme_mod('enjaz_riyadh_phone', '0506080443'))); ?>?text=مرحبا، أود الاستفسار عن خدماتكم" target="_blank" class="btn btn-whatsapp btn-small">
                        واتساب مباشر
                    </a>
                </p>
            </div>
            <!-- بطاقة نموذج التواصل الإلكتروني -->
            <div class="contact-card">
                <h3><i class="fas fa-envelope"></i> نموذج التواصل الإلكتروني</h3>
                <p>يمكنكم إرسال طلباتكم واستفساراتكم عبر البريد الإلكتروني وسنرد عليكم في أقرب وقت ممكن:</p>
                <p>
                    <a href="mailto:<?php echo esc_attr(antispambot(get_bloginfo('admin_email'))); ?>">
                        <?php echo esc_html(antispambot(get_bloginfo('admin_email'))); ?>
                    </a>
                </p>
                <p>أو يمكنكم زيارة صفحاتنا عبر وسائل التواصل الاجتماعي والتواصل معنا مباشرة.</p>
            </div>
        </div>
    </div>
</main>

<?php get_footer();