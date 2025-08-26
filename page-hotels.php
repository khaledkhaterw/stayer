<?php
/**
 * صفحة الفنادق والمنتجعات
 * Template Name: الفنادق والمنتجعات
 */

get_header(); ?>

<main id="primary" class="site-main hotels-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">الفنادق والمنتجعات</h1>
            <p class="page-description">حلول ستائر متطورة للفنادق والمنتجعات السياحية بأحدث التقنيات الذكية</p>
        </div>

        <div class="section-intro">
            <div class="intro-content">
                <h2>تقنية فندقية متطورة</h2>
                <p>نقدم حلول ستائر ذكية ومتطورة للفنادق والمنتجعات السياحية مع أنظمة تحكم مركزية وتقنيات حديثة تضمن الراحة والرفاهية للضيوف.</p>
                <div class="intro-features">
                    <div class="feature">
                        <i class="fas fa-hotel"></i>
                        <span>فنادق خمس نجوم</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-umbrella-beach"></i>
                        <span>منتجعات سياحية</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-mobile-alt"></i>
                        <span>تحكم ذكي</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-grid">
            <?php
            $hotel_projects = array(
                array('title' => 'فندق خمس نجوم - الرياض', 'location' => 'الرياض', 'description' => 'ستائر ذكية متطورة لفندق 5 نجوم مع نظام تحكم مركزي'),
                array('title' => 'منتجع سياحي - أبها', 'location' => 'أبها', 'description' => 'ستائر فاخرة لمنتجع سياحي في الجبال مع إطلالة خلابة'),
                array('title' => 'فندق بوتيك - الطائف', 'location' => 'الطائف', 'description' => 'ستائر عصرية لفندق بوتيك فاخر مع تصميم متميز'),
                array('title' => 'منتجع ساحلي - جدة', 'location' => 'جدة', 'description' => 'ستائر مقاومة للماء لمنتجع على البحر الأحمر'),
                array('title' => 'فندق أعمال - الدمام', 'location' => 'الدمام', 'description' => 'ستائر فاخرة لقاعات المؤتمرات والاجتماعات'),
                array('title' => 'منتجع صحراوي - تبوك', 'location' => 'تبوك', 'description' => 'ستائر عازلة للحرارة لمنتجع في الصحراء')
            );
            
            foreach ($hotel_projects as $index => $project) :
            ?>
                <div class="portfolio-item hotels" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <div class="placeholder-image">
                                <i class="fas fa-hotel"></i>
                                <span><?php echo esc_html($project['title']); ?></span>
                            </div>
                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <h3><?php echo esc_html($project['title']); ?></h3>
                                    <p><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($project['location']); ?></p>
                                    <div class="portfolio-actions">
                                        <a href="#" class="btn btn-primary">عرض التفاصيل</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-content">
                            <div class="portfolio-meta">
                                <span class="project-type">فندق أو منتجع</span>
                            </div>
                            <h4 class="portfolio-title"><?php echo esc_html($project['title']); ?></h4>
                            <p class="portfolio-excerpt"><?php echo esc_html($project['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cta-section">
            <h2>هل تريد ستائر لفندقك أو منتجعك؟</h2>
            <p>تواصل معنا للحصول على حلول فندقية متطورة تناسب ضيوفك</p>
            <div class="cta-buttons">
                <a href="tel:0506080443" class="btn btn-primary btn-large">
                    <i class="fas fa-phone"></i>
                    اتصل الآن
                </a>
                <a href="https://wa.me/966506080443?text=أود الاستفسار عن ستائر فنادق" target="_blank" class="btn btn-whatsapp btn-large">
                    <i class="fab fa-whatsapp"></i>
                    واتساب
                </a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?> 