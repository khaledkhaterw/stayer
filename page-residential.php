<?php
/**
 * صفحة المشاريع السكنية
 * Template Name: المشاريع السكنية
 */

get_header(); ?>

<main id="primary" class="site-main residential-page">
    <div class="container">
        <!-- رأس الصفحة -->
        <div class="page-header">
            <h1 class="page-title">المشاريع السكنية</h1>
            <p class="page-description">مجموعة مميزة من مشاريعنا السكنية في الفلل والشقق والمنازل العصرية</p>
        </div>

        <!-- وصف القسم -->
        <div class="section-intro">
            <div class="intro-content">
                <h2>تصميمات سكنية فريدة</h2>
                <p>نختص في تفصيل وتركيب الستائر للمنازل والفلل والشقق السكنية بأحدث التصميمات وأجود الخامات. نقدم حلولاً مخصصة تناسب كل مساحة وذوق.</p>
                <div class="intro-features">
                    <div class="feature">
                        <i class="fas fa-home"></i>
                        <span>فلل فاخرة</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-building"></i>
                        <span>شقق سكنية</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-tree"></i>
                        <span>منازل عصرية</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- شبكة الأعمال السكنية -->
        <div class="portfolio-grid">
            <?php
            // أعمال سكنية افتراضية
            $residential_projects = array(
                array(
                    'title' => 'فيلا فاخرة - مكة المكرمة',
                    'location' => 'مكة المكرمة',
                    'description' => 'تفصيل ستائر كلاسيكية فاخرة لفيلا بمساحة 800 متر مربع مع تطريز ذهبي',
                    'features' => ['ستائر كلاسيكية', 'تطريز ذهبي', 'أقمشة حريرية']
                ),
                array(
                    'title' => 'منزل عصري - الرياض',
                    'location' => 'الرياض',
                    'description' => 'ستائر رول عصرية لمنزل بتصميم مودرن وألوان متناسقة',
                    'features' => ['ستائر رول', 'تصميم مودرن', 'ألوان عصرية']
                ),
                array(
                    'title' => 'شقة سكنية - جدة',
                    'location' => 'جدة',
                    'description' => 'ستائر خشبية طبيعية لشقة عائلية مع إطلالة على البحر',
                    'features' => ['ستائر خشبية', 'خشب طبيعي', 'مقاوم للماء']
                ),
                array(
                    'title' => 'فيلا سكنية - الدمام',
                    'location' => 'الدمام',
                    'description' => 'ستائر بلاك أوت لغرف النوم مع عزل حراري ممتاز',
                    'features' => ['ستائر بلاك أوت', 'عزل حراري', 'غرف نوم']
                ),
                array(
                    'title' => 'منزل عائلي - الخبر',
                    'location' => 'الخبر',
                    'description' => 'ستائر ذكية متطورة مع تحكم عبر الهاتف الذكي',
                    'features' => ['ستائر ذكية', 'تحكم عن بعد', 'تطبيق موبايل']
                ),
                array(
                    'title' => 'شقة دوبلكس - الطائف',
                    'location' => 'الطائف',
                    'description' => 'ستائر كلاسيكية وعصرية مدمجة لشقة دوبلكس فاخرة',
                    'features' => ['تصميم مدمج', 'كلاسيكي وعصري', 'دوبلكس']
                )
            );
            
            foreach ($residential_projects as $index => $project) :
            ?>
                <div class="portfolio-item residential" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <div class="placeholder-image">
                                <i class="fas fa-home"></i>
                                <span><?php echo esc_html($project['title']); ?></span>
                            </div>
                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <h3><?php echo esc_html($project['title']); ?></h3>
                                    <p><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($project['location']); ?></p>
                                    <div class="project-features">
                                        <?php foreach ($project['features'] as $feature) : ?>
                                            <span class="feature-tag"><?php echo esc_html($feature); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="portfolio-actions">
                                        <a href="#" class="btn btn-primary">عرض التفاصيل</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-content">
                            <div class="portfolio-meta">
                                <span class="project-type">مشروع سكني</span>
                            </div>
                            <h4 class="portfolio-title"><?php echo esc_html($project['title']); ?></h4>
                            <p class="portfolio-excerpt"><?php echo esc_html($project['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- دعوة للعمل -->
        <div class="cta-section">
            <h2>هل تريد ستائر لمنزلك؟</h2>
            <p>تواصل معنا الآن واحصل على استشارة مجانية وتصميم مخصص لمنزلك</p>
            <div class="cta-buttons">
                <a href="tel:0506080443" class="btn btn-primary btn-large">
                    <i class="fas fa-phone"></i>
                    اتصل الآن
                </a>
                <a href="https://wa.me/966506080443?text=أود الاستفسار عن ستائر منزلية" target="_blank" class="btn btn-whatsapp btn-large">
                    <i class="fab fa-whatsapp"></i>
                    واتساب
                </a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?> 