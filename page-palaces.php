<?php
/**
 * صفحة القصور والفلل
 * Template Name: القصور والفلل
 */

get_header(); ?>

<main id="primary" class="site-main palaces-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">القصور والفلل الفاخرة</h1>
            <p class="page-description">تصميمات فريدة للقصور والفلل الملكية بأفخر الأقمشة والتطريزات الذهبية</p>
        </div>

        <div class="section-intro">
            <div class="intro-content">
                <h2>فخامة ملكية</h2>
                <p>نختص في تصميم وتفصيل ستائر القصور والفلل الفاخرة بأفخر الأقمشة والتطريزات الذهبية والفضية. نقدم تصاميم فريدة تناسب الفخامة الملكية.</p>
                <div class="intro-features">
                    <div class="feature">
                        <i class="fas fa-crown"></i>
                        <span>قصور ملكية</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-gem"></i>
                        <span>فلل فاخرة</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-star"></i>
                        <span>تطريز ذهبي</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-grid">
            <?php
            $palace_projects = array(
                array('title' => 'قصر ملكي - الرياض', 'location' => 'الرياض', 'description' => 'ستائر مطرزة بالذهب لقصر ملكي فاخر مع أقمشة حريرية مستوردة'),
                array('title' => 'فيلا ساحلية - جدة', 'location' => 'جدة', 'description' => 'ستائر مقاومة للماء لفيلا على البحر مع تصميم عصري فاخر'),
                array('title' => 'قصر ضيافة - الدمام', 'location' => 'الدمام', 'description' => 'ستائر كلاسيكية لقصر ضيافة حكومي مع تطريزات تقليدية'),
                array('title' => 'فيلا جبلية - أبها', 'location' => 'أبها', 'description' => 'ستائر فاخرة لفيلا في الجبال مع إطلالة خلابة'),
                array('title' => 'قصر تراثي - مكة', 'location' => 'مكة المكرمة', 'description' => 'ستائر تراثية لقصر تاريخي مع الحفاظ على الطابع الأصيل'),
                array('title' => 'فيلا صحراوية - تبوك', 'location' => 'تبوك', 'description' => 'ستائر عازلة للحرارة لفيلا في الصحراء')
            );
            
            foreach ($palace_projects as $index => $project) :
            ?>
                <div class="portfolio-item palaces" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <div class="placeholder-image">
                                <i class="fas fa-crown"></i>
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
                                <span class="project-type">قصر فاخر</span>
                            </div>
                            <h4 class="portfolio-title"><?php echo esc_html($project['title']); ?></h4>
                            <p class="portfolio-excerpt"><?php echo esc_html($project['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cta-section">
            <h2>هل تريد ستائر فاخرة لقصرك أو فيلتك؟</h2>
            <p>تواصل معنا للحصول على تصميم ملكي فاخر يناسب مكانتك</p>
            <div class="cta-buttons">
                <a href="tel:0506080443" class="btn btn-primary btn-large">
                    <i class="fas fa-phone"></i>
                    اتصل الآن
                </a>
                <a href="https://wa.me/966506080443?text=أود الاستفسار عن ستائر فاخرة للقصور" target="_blank" class="btn btn-whatsapp btn-large">
                    <i class="fab fa-whatsapp"></i>
                    واتساب
                </a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?> 