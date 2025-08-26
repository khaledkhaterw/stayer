<?php
/**
 * صفحة معرض الأعمال الشامل
 * Template Name: معرض الأعمال
 */

get_header(); ?>

<main id="primary" class="site-main portfolio-page">
    <div class="container">
        <!-- رأس الصفحة -->
        <div class="page-header">
            <h1 class="page-title">معرض أعمالنا المميزة</h1>
            <p class="page-description">مجموعة شاملة من أفضل مشاريعنا التي نفخر بها في جميع أنحاء المملكة العربية السعودية</p>
        </div>

        <!-- فلتر الأعمال -->
        <div class="portfolio-filter">
            <button class="filter-btn active" data-filter="*">جميع الأعمال</button>
            <button class="filter-btn" data-filter=".residential">مشاريع سكنية</button>
            <button class="filter-btn" data-filter=".commercial">مشاريع تجارية</button>
            <button class="filter-btn" data-filter=".palaces">قصور وفلل</button>
            <button class="filter-btn" data-filter=".hotels">فنادق ومنتجعات</button>
        </div>

        <!-- شبكة الأعمال -->
        <div class="portfolio-grid">
            <?php
            // استعلام للأعمال
            $portfolio_query = new WP_Query(array(
                'post_type' => 'portfolio',
                'posts_per_page' => 12,
                'orderby' => 'date',
                'order' => 'DESC'
            ));
            
            if ($portfolio_query->have_posts()) :
                while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
                    $project_type = get_post_meta(get_the_ID(), '_project_type', true);
                    $project_location = get_post_meta(get_the_ID(), '_project_location', true);
                    $project_date = get_post_meta(get_the_ID(), '_project_date', true);
                    $client_name = get_post_meta(get_the_ID(), '_client_name', true);
            ?>
                <div class="portfolio-item <?php echo esc_attr($project_type); ?>" data-aos="fade-up">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else : ?>
                                <div class="placeholder-image">
                                    <i class="fas fa-image"></i>
                                    <span><?php the_title(); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <h3><?php the_title(); ?></h3>
                                    <?php if ($project_location) : ?>
                                        <p><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($project_location); ?></p>
                                    <?php endif; ?>
                                    <?php if ($project_date) : ?>
                                        <p><i class="fas fa-calendar"></i> <?php echo date('Y/m', strtotime($project_date)); ?></p>
                                    <?php endif; ?>
                                    <div class="portfolio-actions">
                                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">عرض التفاصيل</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-content">
                            <div class="portfolio-meta">
                                <span class="project-type"><?php 
                                    $types = array(
                                        'residential' => 'مشروع سكني',
                                        'commercial' => 'مشروع تجاري',
                                        'palaces' => 'قصر فاخر',
                                        'hotels' => 'فندق أو منتجع'
                                    );
                                    echo isset($types[$project_type]) ? $types[$project_type] : 'مشروع مميز';
                                ?></span>
                            </div>
                            <h4 class="portfolio-title"><?php the_title(); ?></h4>
                            <p class="portfolio-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        </div>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                // أعمال افتراضية
                $default_portfolio = array(
                    array('title' => 'فيلا فاخرة - مكة المكرمة', 'type' => 'residential', 'location' => 'مكة المكرمة', 'description' => 'تفصيل ستائر كلاسيكية فاخرة لفيلا بمساحة 800 متر مربع'),
                    array('title' => 'فندق خمس نجوم - الرياض', 'type' => 'hotels', 'location' => 'الرياض', 'description' => 'ستائر ذكية متطورة لفندق 5 نجوم مع نظام تحكم مركزي'),
                    array('title' => 'قصر ملكي - الرياض', 'type' => 'palaces', 'location' => 'الرياض', 'description' => 'ستائر مطرزة بالذهب لقصر ملكي فاخر'),
                    array('title' => 'مجمع مكاتب - الرياض', 'type' => 'commercial', 'location' => 'الرياض', 'description' => 'ستائر بلاك أوت لمجمع مكاتب تجاري كبير'),
                    array('title' => 'منزل عصري - مكة المكرمة', 'type' => 'residential', 'location' => 'مكة المكرمة', 'description' => 'ستائر رول عصرية لمنزل بتصميم مودرن'),
                    array('title' => 'شقة سكنية - مكة المكرمة', 'type' => 'residential', 'location' => 'مكة المكرمة', 'description' => 'ستائر خشبية طبيعية لشقة عائلية'),
                    array('title' => 'مركز تجاري - الرياض', 'type' => 'commercial', 'location' => 'الرياض', 'description' => 'ستائر كهربائية لمركز تجاري حديث'),
                    array('title' => 'فيلا ساحلية - جدة', 'type' => 'palaces', 'location' => 'جدة', 'description' => 'ستائر مقاومة للماء لفيلا على البحر'),
                    array('title' => 'منتجع سياحي - أبها', 'type' => 'hotels', 'location' => 'أبها', 'description' => 'ستائر فاخرة لمنتجع سياحي في الجبال'),
                    array('title' => 'قصر ضيافة - الدمام', 'type' => 'palaces', 'location' => 'الدمام', 'description' => 'ستائر كلاسيكية لقصر ضيافة حكومي'),
                    array('title' => 'مبنى إداري - الخبر', 'type' => 'commercial', 'location' => 'الخبر', 'description' => 'ستائر ذكية لمبنى إداري حديث'),
                    array('title' => 'فندق بوتيك - الطائف', 'type' => 'hotels', 'location' => 'الطائف', 'description' => 'ستائر عصرية لفندق بوتيك فاخر')
                );
                
                foreach ($default_portfolio as $index => $item) :
            ?>
                <div class="portfolio-item <?php echo esc_attr($item['type']); ?>" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <div class="placeholder-image">
                                <i class="fas fa-image"></i>
                                <span><?php echo esc_html($item['title']); ?></span>
                            </div>
                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <h3><?php echo esc_html($item['title']); ?></h3>
                                    <p><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($item['location']); ?></p>
                                    <div class="portfolio-actions">
                                        <a href="#" class="btn btn-primary">عرض التفاصيل</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-content">
                            <div class="portfolio-meta">
                                <span class="project-type"><?php 
                                    $types = array(
                                        'residential' => 'مشروع سكني',
                                        'commercial' => 'مشروع تجاري',
                                        'palaces' => 'قصر فاخر',
                                        'hotels' => 'فندق أو منتجع'
                                    );
                                    echo $types[$item['type']];
                                ?></span>
                            </div>
                            <h4 class="portfolio-title"><?php echo esc_html($item['title']); ?></h4>
                            <p class="portfolio-excerpt"><?php echo esc_html($item['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>

        <!-- إحصائيات -->
        <div class="portfolio-stats">
            <div class="stat">
                <span class="number">500+</span>
                <span class="label">مشروع مكتمل</span>
            </div>
            <div class="stat">
                <span class="number">98%</span>
                <span class="label">نسبة رضا العملاء</span>
            </div>
            <div class="stat">
                <span class="number">10+</span>
                <span class="label">سنوات خبرة</span>
            </div>
            <div class="stat">
                <span class="number">15</span>
                <span class="label">مدينة نخدمها</span>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?> 