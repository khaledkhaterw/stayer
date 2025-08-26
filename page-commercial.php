<?php
/**
 * صفحة المشاريع التجارية
 * Template Name: المشاريع التجارية
 */

get_header(); ?>

<main id="primary" class="site-main commercial-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">المشاريع التجارية</h1>
            <p class="page-description">حلول ستائر متطورة للمباني التجارية والمكاتب والمراكز التجارية</p>
        </div>

        <div class="section-intro">
            <div class="intro-content">
                <h2>حلول تجارية متطورة</h2>
                <p>نقدم حلول ستائر متخصصة للمباني التجارية والمكاتب والمراكز التجارية بأحدث التقنيات وأعلى معايير الجودة.</p>
                <div class="intro-features">
                    <div class="feature">
                        <i class="fas fa-building"></i>
                        <span>مكاتب إدارية</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-shopping-cart"></i>
                        <span>مراكز تجارية</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-industry"></i>
                        <span>مصانع ومستودعات</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-grid">
            <?php
            $commercial_projects = array(
                array('title' => 'مجمع مكاتب - الرياض', 'location' => 'الرياض', 'description' => 'ستائر بلاك أوت لمجمع مكاتب تجاري كبير مع نظام تحكم مركزي'),
                array('title' => 'مركز تجاري - جدة', 'location' => 'جدة', 'description' => 'ستائر كهربائية لمركز تجاري حديث مع تصميم عصري'),
                array('title' => 'مبنى إداري - الخبر', 'location' => 'الخبر', 'description' => 'ستائر ذكية لمبنى إداري حديث مع تحكم عن بعد'),
                array('title' => 'مستشفى خاص - الدمام', 'location' => 'الدمام', 'description' => 'ستائر طبية مقاومة للبكتيريا لغرف العمليات'),
                array('title' => 'مصنع - الجبيل', 'location' => 'الجبيل', 'description' => 'ستائر صناعية مقاومة للحرارة والمواد الكيميائية'),
                array('title' => 'فندق أعمال - الرياض', 'location' => 'الرياض', 'description' => 'ستائر فاخرة لقاعات المؤتمرات والاجتماعات')
            );
            
            foreach ($commercial_projects as $index => $project) :
            ?>
                <div class="portfolio-item commercial" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <div class="placeholder-image">
                                <i class="fas fa-building"></i>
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
                                <span class="project-type">مشروع تجاري</span>
                            </div>
                            <h4 class="portfolio-title"><?php echo esc_html($project['title']); ?></h4>
                            <p class="portfolio-excerpt"><?php echo esc_html($project['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cta-section">
            <h2>هل تريد ستائر لمشروعك التجاري؟</h2>
            <p>تواصل معنا للحصول على استشارة مجانية وحلول مخصصة لمشروعك</p>
            <div class="cta-buttons">
                <a href="tel:0506080443" class="btn btn-primary btn-large">
                    <i class="fas fa-phone"></i>
                    اتصل الآن
                </a>
                <a href="https://wa.me/966506080443?text=أود الاستفسار عن ستائر تجارية" target="_blank" class="btn btn-whatsapp btn-large">
                    <i class="fab fa-whatsapp"></i>
                    واتساب
                </a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
