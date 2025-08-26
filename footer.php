<?php
/**
 * ملف الفوتر المخصص
 *
 * يعرض أربعة أعمدة منظمة تتضمن نبذة عن الشركة وروابط مهمة وفروع الشركة ونموذج الاشتراك
 * والنشرات الاجتماعية. بالإضافة إلى شريط سفلي يتضمن حقوق النشر واسم المطور.
 */

?>
<footer id="colophon" class="site-footer" role="contentinfo">
    <!-- القسم الرئيسي للفوتر -->
    <div class="footer-main new-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- عمود: نبذة عن الشركة -->
                <div class="footer-col footer-about" data-aos="fade-up" data-aos-delay="0">
                    <h5>عن الشركة</h5>
                    <p class="about-text">شركة إنجاز للستائر هي شركة سعودية رائدة في مجال تفصيل وتركيب الستائر الفاخرة بجميع أنواعها. نقدم خدماتنا بخبرة تتجاوز 15 سنة مع الحفاظ على أعلى معايير الجودة.</p>
                    <ul class="footer-about-links">
                        <li><a href="<?php echo home_url('/about'); ?>">من نحن</a></li>
                        <li><a href="<?php echo home_url('/services'); ?>">خدماتنا</a></li>
                        <li><a href="<?php echo home_url('/portfolio'); ?>">أعمالنا</a></li>
                        <li><a href="<?php echo home_url('/blog'); ?>">المدونة</a></li>
                    </ul>
                </div>
                <!-- عمود: استكشف -->
                <div class="footer-col footer-explore" data-aos="fade-up" data-aos-delay="100">
                    <h5>روابط مهمة</h5>
                    <ul class="footer-links-list">
                        <li><a href="<?php echo home_url('/quote'); ?>">طلب عرض سعر</a></li>
                        <li><a href="<?php echo home_url('/faq'); ?>">الأسئلة الشائعة</a></li>
                        <li><a href="<?php echo home_url('/privacy-policy'); ?>">سياسة الخصوصية</a></li>
                        <li><a href="<?php echo home_url('/terms-and-conditions'); ?>">شروط الاستخدام</a></li>
                    </ul>
                </div>
                <!-- عمود: فروعنا -->
                <div class="footer-col footer-branches" data-aos="fade-up" data-aos-delay="200">
                    <h5>فروعنا</h5>
                    <ul class="footer-links-list">
                        <li><a href="<?php echo home_url('/contact#makkah'); ?>">مكة المكرمة</a></li>
                        <li><a href="<?php echo home_url('/contact#riyadh'); ?>">الرياض</a></li>
                        <li><a href="<?php echo home_url('/contact#jeddah'); ?>">جدة (قريباً)</a></li>
                    </ul>
                    <h5 class="footer-subheading">أوقات العمل</h5>
                    <p><?php echo esc_html(get_theme_mod('enjaz_working_hours', 'السبت - الخميس: 9ص - 10م')); ?></p>
                    <h5 class="footer-subheading">اتصل بنا</h5>
                    <p class="footer-contact">
                        <a href="tel:<?php echo esc_attr(get_theme_mod('enjaz_phone', '0506080443')); ?>">
                            <?php echo esc_html(get_theme_mod('enjaz_phone', '0506080443')); ?>
                        </a>
                    </p>
                </div>
                <!-- عمود: اشترك وتابعنا -->
                <div class="footer-col footer-subscribe" data-aos="fade-up" data-aos-delay="300">
                    <h5>احصل على عروض حصرية</h5>
                    <p>اشترك في نشرتنا البريدية ليصلك كل جديد من عروض وتصميمات.</p>
                    <form class="newsletter-form" id="footer-newsletter-form" aria-label="نموذج الاشتراك في النشرة الإخبارية">
                        <label for="footer-newsletter-email" class="sr-only">بريدك الإلكتروني</label>
                        <input type="email" id="footer-newsletter-email" name="footer_email" placeholder="أدخل بريدك الإلكتروني" required aria-required="true">
                        <button type="submit" aria-label="اشتراك">
                            <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        </button>
                    </form>
                    <h5 class="footer-subheading">تابعنا</h5>
                    <div class="social-links-footer">
                        <?php if ($facebook_url = get_theme_mod('enjaz_facebook')) : ?>
                            <a href="<?php echo esc_url($facebook_url); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if ($instagram_url = get_theme_mod('enjaz_instagram')) : ?>
                            <a href="<?php echo esc_url($instagram_url); ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if ($twitter_url = get_theme_mod('enjaz_twitter')) : ?>
                            <a href="<?php echo esc_url($twitter_url); ?>" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if ($youtube_url = get_theme_mod('enjaz_youtube')) : ?>
                            <a href="<?php echo esc_url($youtube_url); ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                        <?php if ($snapchat_url = get_theme_mod('enjaz_snapchat')) : ?>
                            <a href="<?php echo esc_url($snapchat_url); ?>" target="_blank" rel="noopener" aria-label="Snapchat"><i class="fab fa-snapchat-ghost"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- القسم السفلي للفوتر -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <p>&copy; <?php echo date('Y'); ?> <strong>شركة إنجاز للستائر</strong>. جميع الحقوق محفوظة.</p>
                    <p class="developer-credit">
                        تصميم وتطوير: <a href="https://khaledkhater.com" target="_blank" rel="author noopener">khaled khater</a>
                    </p>
                </div>
                <div class="footer-legal-links">
                    <a href="<?php echo home_url('/privacy-policy' ); ?>">سياسة الخصوصية</a>
                    <a href="<?php echo home_url('/terms-and-conditions'); ?>">شروط الاستخدام</a>
                    <a href="<?php echo home_url('/sitemap.xml'); ?>">خريطة الموقع</a>
                </div>
            </div>
        </div>
    </div>
</footer>