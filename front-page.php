<?php
/**
 * الصفحة الرئيسية لشركة إنجاز للستائر
 * Template Name: الصفحة الرئيسية
 */

get_header(); ?>

<main id="primary" class="site-main front-page">
    
    <!-- القسم الرئيسي Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <?php if (get_theme_mod('enjaz_hero_image')) : ?>
                <img src="<?php echo esc_url(get_theme_mod('enjaz_hero_image')); ?>" alt="شركة إنجاز للستائر" loading="lazy">
            <?php else : ?>
                <!-- تغيير صورة الهيرو إلى خلفية فاتحة ذات خطوط ذهبية -->
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg-light.png" alt="شركة إنجاز للستائر" loading="lazy">
            <?php endif; ?>
        </div>
        <div class="hero-content">
            <div class="container">
                <div class="hero-text">
                    <h1 class="hero-title">
                        <?php echo get_theme_mod('enjaz_hero_title', 'مرحباً بكم في شركة إنجاز للستائر'); ?>
                    </h1>
                    <p class="hero-subtitle">
                        <?php echo get_theme_mod('enjaz_hero_subtitle', 'رائدون في تفصيل وتركيب جميع أنواع الستائر في المملكة العربية السعودية'); ?><br>
                        <strong>فروعنا في مكة المكرمة والرياض</strong>
                    </p>
                    <div class="hero-features">
                        <div class="hero-feature">
                            <i class="fas fa-award"></i>
                            <span>خبرة أكثر من 10 سنوات</span>
                        </div>
                        <div class="hero-feature">
                            <i class="fas fa-users"></i>
                            <span>أكثر من 5000 عميل راضي</span>
                        </div>
                        <div class="hero-feature">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>فرعان في مكة والرياض</span>
                        </div>
                    </div>
                    <div class="hero-buttons">
                        <a href="tel:0506080443" class="btn btn-primary btn-large hero-cta">
                            <i class="fas fa-phone"></i>
                            اتصل الآن: 0506080443
                        </a>
                        <a href="https://wa.me/966506080443?text=مرحباً، أود الاستفسار عن خدمات شركة إنجاز للستائر" target="_blank" class="btn btn-whatsapp btn-large hero-cta">
                            <i class="fab fa-whatsapp"></i>
                            واتساب فوري
                        </a>
                        <a href="<?php echo home_url('/quote'); ?>" class="btn btn-outline btn-large hero-cta">
                            <i class="fas fa-calculator"></i>
                            طلب عرض سعر مجاني
                        </a>
                        <a href="<?php echo home_url('/portfolio'); ?>" class="btn btn-outline btn-large hero-cta">
                            <i class="fas fa-images"></i>
                            شاهد أعمالنا
                        </a>
                    </div>
                    <!-- قسم الصور الإضافية في الهيرو: يعرض صوراً زخرفية مستوحاة من موقع Decorilla -->
                    
                </div>
            </div>
        </div>
        
        <!-- مؤشرات التمرير -->
        <div class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            
        </div>
    </section>



    <!-- قسم الخدمات -->
    <section class="services-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">خدماتنا المتميزة</h2>
                <p class="section-description">نقدم مجموعة شاملة من خدمات تفصيل الستائر بأعلى معايير الجودة السعودية</p>
                <div class="section-decoration">
                    <span class="decoration-line"></span>
                    <i class="fas fa-star decoration-icon"></i>
                    <span class="decoration-line"></span>
                </div>
            </div>
            
            <div class="services-grid">
                <div class="service-card featured" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-badge">الأكثر طلباً</div>
                    <div class="service-icon">
                        <!-- استبدال الأيقونة بصورة معبرة عن الستائر الكلاسيكية -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services/classical.png" alt="ستائر كلاسيكية" loading="lazy">
                    </div>
                    <h3 class="service-title">الستائر الكلاسيكية</h3>
                    <p class="service-description">تصميمات تقليدية أنيقة مناسبة للطراز السعودي الأصيل بأفخر الأقمشة المستوردة من أوروبا وآسيا</p>
                    <ul class="service-features">
                        <li>أقمشة حريرية فاخرة مستوردة</li>
                        <li>تطريز بالذهب والفضة</li>
                        <li>تصميمات عربية أصيلة وتراثية</li>
                        <li>ضمان 5 سنوات على الجودة</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-label">يبدأ من</span>
                        <span class="price-value">500 ريال</span>
                    </div>
                    <div class="service-actions">
                        <a href="tel:0506080443" class="btn btn-primary">اتصل للاستفسار</a>
                        <a href="<?php echo home_url('/services#classical'); ?>" class="btn btn-outline">تفاصيل أكثر</a>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-icon">
                        <!-- استبدال الأيقونة بصورة معبرة عن الستائر العصرية -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services/modern.png" alt="ستائر عصرية" loading="lazy">
                    </div>
                    <h3 class="service-title">الستائر العصرية</h3>
                    <p class="service-description">تصميمات حديثة ومبتكرة تواكب أحدث صيحات الديكور العالمي مع لمسة سعودية معاصرة</p>
                    <ul class="service-features">
                        <li>تصميمات مينيماليست حديثة</li>
                        <li>ألوان عصرية متنوعة ومتجددة</li>
                        <li>خامات تقنية مبتكرة</li>
                        <li>سهولة في التنظيف والصيانة</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-label">يبدأ من</span>
                        <span class="price-value">350 ريال</span>
                    </div>
                    <div class="service-actions">
                        <a href="https://wa.me/966506080443?text=أود الاستفسار عن الستائر العصرية" target="_blank" class="btn btn-whatsapp">واتساب</a>
                        <a href="<?php echo home_url('/services#modern'); ?>" class="btn btn-outline">تفاصيل أكثر</a>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon">
                        <!-- استبدال الأيقونة بصورة معبرة عن ستائر الرول -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services/roll.png" alt="ستائر رول" loading="lazy">
                    </div>
                    <h3 class="service-title">ستائر رول</h3>
                    <p class="service-description">حل عملي وأنيق للنوافذ بتحكم سهل وتشكيلة واسعة من الألوان والأنماط العصرية</p>
                    <ul class="service-features">
                        <li>تحكم يدوي وكهربائي متطور</li>
                        <li>أقمشة مقاومة للشمس والحرارة</li>
                        <li>سهولة فائقة في التنظيف</li>
                        <li>توفير في الكهرباء والتكييف</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-label">يبدأ من</span>
                        <span class="price-value">200 ريال</span>
                    </div>
                    <div class="service-actions">
                        <a href="tel:0506080443" class="btn btn-primary">اتصل الآن</a>
                        <a href="<?php echo home_url('/services#roll'); ?>" class="btn btn-outline">تفاصيل أكثر</a>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-icon">
                        <!-- استبدال الأيقونة بصورة معبرة عن الستائر الخشبية -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services/wooden.png" alt="ستائر خشبية" loading="lazy">
                    </div>
                    <h3 class="service-title">الستائر الخشبية</h3>
                    <p class="service-description">جمال الطبيعة في منزلك مع ستائر خشبية عالية الجودة من أفضل أنواع الأخشاب الطبيعية</p>
                    <ul class="service-features">
                        <li>خشب طبيعي 100% مستورد</li>
                        <li>مقاوم للرطوبة والحرارة العالية</li>
                        <li>تصميمات كلاسيكية وعصرية</li>
                        <li>صديق للبيئة ومتين</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-label">يبدأ من</span>
                        <span class="price-value">400 ريال</span>
                    </div>
                    <div class="service-actions">
                        <a href="https://wa.me/966506080443?text=أود الاستفسار عن الستائر الخشبية" target="_blank" class="btn btn-whatsapp">واتساب</a>
                        <a href="<?php echo home_url('/services#wooden'); ?>" class="btn btn-outline">تفاصيل أكثر</a>
                    </div>
                </div>

                <div class="service-card popular" data-aos="fade-up" data-aos-delay="500">
                    <div class="service-badge">الأحدث</div>
                    <div class="service-icon">
                        <!-- استبدال الأيقونة بصورة معبرة عن ستائر بلاك آوت -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services/blackout.png" alt="ستائر بلاك أوت" loading="lazy">
                    </div>
                    <h3 class="service-title">ستائر بلاك أوت</h3>
                    <p class="service-description">عتمة كاملة وراحة مثالية للنوم مع عزل حراري ممتاز يوفر في فاتورة الكهرباء</p>
                    <ul class="service-features">
                        <li>حجب 100% من الضوء والأشعة</li>
                        <li>عزل حراري وصوتي فائق</li>
                        <li>توفير كبير في فاتورة الكهرباء</li>
                        <li>مثالي لغرف النوم والسينما المنزلية</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-label">يبدأ من</span>
                        <span class="price-value">300 ريال</span>
                    </div>
                    <div class="service-actions">
                        <a href="tel:0506080443" class="btn btn-primary">اتصل للطلب</a>
                        <a href="<?php echo home_url('/services#blackout'); ?>" class="btn btn-outline">تفاصيل أكثر</a>
                    </div>
                </div>

                <div class="service-card premium" data-aos="fade-up" data-aos-delay="600">
                    <div class="service-badge">تقنية متقدمة</div>
                    <div class="service-icon">
                        <!-- استبدال الأيقونة بصورة معبرة عن الستائر الذكية -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services/smart.png" alt="ستائر ذكية" loading="lazy">
                    </div>
                    <h3 class="service-title">الستائر الذكية</h3>
                    <p class="service-description">تقنية متطورة للتحكم في الستائر عبر الهاتف الذكي مع إمكانيات البرمجة والتوقيت التلقائي</p>
                    <ul class="service-features">
                        <li>تحكم كامل عبر تطبيق الهاتف</li>
                        <li>جدولة زمنية تلقائية ذكية</li>
                        <li>توافق مع أليكسا وجوجل هوم</li>
                        <li>توفير الطاقة والراحة القصوى</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-label">يبدأ من</span>
                        <span class="price-value">800 ريال</span>
                    </div>
                    <div class="service-actions">
                        <a href="https://wa.me/966506080443?text=أود الاستفسار عن الستائر الذكية" target="_blank" class="btn btn-whatsapp">واتساب للاستشارة</a>
                        <a href="<?php echo home_url('/services#smart'); ?>" class="btn btn-outline">تفاصيل أكثر</a>
                    </div>
                </div>
            </div>
            
            <div class="section-cta">
                <a href="<?php echo home_url('/services'); ?>" class="btn btn-primary btn-large">
                    عرض جميع الخدمات
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="cta-note">
                    <i class="fas fa-info-circle"></i>
                    <span>جميع الأسعار تقديرية وتختلف حسب الحجم ونوع القماش</span>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم أعمالنا المميزة -->
    <section class="portfolio-preview">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">أعمالنا المميزة</h2>
                <p class="section-description">مجموعة مختارة من أفضل مشاريعنا التي حازت على رضا العملاء في جميع أنحاء المملكة</p>
                <div class="section-decoration">
                    <span class="decoration-line"></span>
                    <i class="fas fa-images decoration-icon"></i>
                    <span class="decoration-line"></span>
                </div>
            </div>
            
            <!-- فلتر الأعمال -->
            <div class="portfolio-filter">
                <a href="<?php echo home_url('/portfolio'); ?>" class="filter-btn active">جميع الأعمال</a>
                <a href="<?php echo home_url('/residential'); ?>" class="filter-btn">مشاريع سكنية</a>
                <a href="<?php echo home_url('/commercial'); ?>" class="filter-btn">مشاريع تجارية</a>
                <a href="<?php echo home_url('/palaces'); ?>" class="filter-btn">قصور وفلل</a>
                <a href="<?php echo home_url('/hotels'); ?>" class="filter-btn">فنادق ومنتجعات</a>
            </div>
            
            <div class="portfolio-grid">
                <?php
                // استعلام للأعمال (يمكن تعديله لاستخدام المنشورات المخصصة)
                $portfolio_query = new WP_Query(array(
                    'post_type' => 'portfolio',
                    'posts_per_page' => 6,
                    'meta_key' => '_thumbnail_id',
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
                    <div class="portfolio-item <?php echo esc_attr($project_type); ?>" data-aos="zoom-in" data-aos-delay="<?php echo get_the_ID() * 100; ?>">
                        <div class="portfolio-card">
                            <div class="portfolio-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('portfolio-thumb'); ?>
                                <?php else : ?>
                                    <div class="placeholder-image">
                                        <i class="fas fa-image"></i>
                                        <span>صورة العمل</span>
                                    </div>
                                <?php endif; ?>
                                <div class="portfolio-overlay">
                                    <div class="portfolio-info">
                                        <h3 class="portfolio-title"><?php the_title(); ?></h3>
                                        <?php if ($project_location) : ?>
                                            <p class="portfolio-location">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <?php echo esc_html($project_location); ?>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ($project_date) : ?>
                                            <p class="portfolio-date">
                                                <i class="fas fa-calendar"></i>
                                                <?php echo date('Y/m', strtotime($project_date)); ?>
                                            </p>
                                        <?php endif; ?>
                                        <div class="portfolio-actions">
                                            <a href="<?php the_permalink(); ?>" class="portfolio-link" title="عرض التفاصيل">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if (has_post_thumbnail()) : ?>
                                                <a href="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>" class="portfolio-zoom lightbox-trigger" title="تكبير الصورة">
                                                    <i class="fas fa-search-plus"></i>
                                                </a>
                                            <?php endif; ?>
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
                                <p class="portfolio-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    // أعمال افتراضية في حالة عدم وجود محتوى
                    // قائمة أعمال افتراضية تضم 6 مشاريع مميزة. تم استخدام صور
                    // تم توليدها بواسطة الذكاء الاصطناعي لتقريب الشعور بالفخامة والحداثة، وذلك
                    // نظراً لصعوبة تحميل صور حقيقية من الإنترنت في بيئة التطوير الحالية.
                    $default_portfolio = array(
                        array(
                            'title' => 'فيلا فاخرة - مكة المكرمة',
                            'type'  => 'residential',
                            'location' => 'مكة المكرمة',
                            'description' => 'تفصيل ستائر فاخرة ومذهبة لفيلا بمساحة 800 متر مربع',
                            'image' => 'luxury1.jpg'
                        ),
                        array(
                            'title' => 'فندق خمس نجوم - الرياض',
                            'type'  => 'hotels',
                            'location' => 'الرياض',
                            'description' => 'ستائر ذكية متطورة لفندق خمس نجوم مع نظام تحكم مركزي',
                            'image' => 'luxury2.jpg'
                        ),
                        array(
                            'title' => 'قصر ملكي - الرياض',
                            'type'  => 'palaces',
                            'location' => 'الرياض',
                            'description' => 'ستائر مطرزة بخيوط فضية وذهبية لقصر ملكي فاخر',
                            'image' => 'luxury3.jpg'
                        ),
                        array(
                            'title' => 'منزل عصري - مكة المكرمة',
                            'type'  => 'residential',
                            'location' => 'مكة المكرمة',
                            'description' => 'ستائر رول أنيقة لمنزل بتصميم مودرن مع لمسات فضية',
                            'image' => 'luxury4.jpg'
                        ),
                        array(
                            'title' => 'مجمع مكاتب - الرياض',
                            'type'  => 'commercial',
                            'location' => 'الرياض',
                            'description' => 'ستائر بلاك آوت فاخرة لمجمع مكاتب تجاري',
                            'image' => 'luxury5.jpg'
                        ),
                        array(
                            'title' => 'شقة سكنية - مكة المكرمة',
                            'type'  => 'residential',
                            'location' => 'مكة المكرمة',
                            'description' => 'ستائر خشبية طبيعية لشقة عائلية مع تفاصيل فضية',
                            'image' => 'luxury6.jpg'
                        )
                    );
                    
                    foreach ($default_portfolio as $index => $item) :
                ?>
                    <div class="portfolio-item <?php echo esc_attr($item['type']); ?>" data-aos="zoom-in" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                        <div class="portfolio-card">
                                <div class="portfolio-image">
                                    <!-- صورة افتراضية فاخرة مأخوذة من مجلد الأصول -->
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/portfolio/<?php echo esc_attr($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>" loading="lazy">
                                    <div class="portfolio-overlay">
                                        <div class="portfolio-info">
                                            <h3 class="portfolio-title"><?php echo esc_html($item['title']); ?></h3>
                                            <p class="portfolio-location">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <?php echo esc_html($item['location']); ?>
                                            </p>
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
            
            <div class="section-cta">
                <a href="<?php echo home_url('/portfolio'); ?>" class="btn btn-outline btn-large">
                    مشاهدة جميع الأعمال
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="portfolio-stats">
                    <div class="stat">
                        <span class="number">500+</span>
                        <span class="label">مشروع مكتمل</span>
                    </div>
                    <div class="stat">
                        <span class="number">98%</span>
                        <span class="label">نسبة رضا العملاء</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" data-count="6000" data-suffix="+">5000+</div>
                <div class="stat-label">عميل راضي</div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="100" data-suffix="+">20+</div>
                <div class="stat-label">سنوات خبرة</div>
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="3" data-suffix="">2</div>
                <div class="stat-label">فرع في المملكة</div>
                <div class="stat-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="25" data-suffix="">24</div>
                <div class="stat-label">ساعة خدمة واتساب</div>
                <div class="stat-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- قسم الفروع -->
    <section class="branches-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">فروعنا في المملكة</h2>
                <p class="section-description">نخدمكم في أهم مدن المملكة العربية السعودية بنفس المستوى من الجودة والاحتراف</p>
                <div class="section-decoration">
                    <span class="decoration-line"></span>
                    <i class="fas fa-map-marker-alt decoration-icon"></i>
                    <span class="decoration-line"></span>
                </div>
            </div>
            
            <div class="branches-grid">
                <div class="branch-card makkah" data-aos="fade-right">
                    <div class="branch-image">
                        <!--
                            تم استبدال الصورة الأصلية بنسخة مضغوطة أخف لتقليل حجم التحميل وزيادة سرعة
                            الصفحة. تم حفظ النسخة الجديدة بالاسم makkah-branch-opt.jpg داخل مجلد images.
                        -->
                        <!-- استخدم صورة زخرفية جديدة لفرع مكة المكرمة تم إنشاؤها لتصور أفق المدينة بشكل فني -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/makkah-decor.png" alt="تصميم مكة المكرمة" loading="lazy">
                        <div class="branch-overlay">
                            <div class="branch-city">مكة المكرمة</div>
                            <div class="branch-subtitle">المدينة المقدسة</div>
                        </div>
                    </div>
                    <div class="branch-content">
                        <h3 class="branch-title">
                            <i class="fas fa-kaaba"></i>
                            فرع مكة المكرمة
                        </h3>
                        <div class="branch-description">
                            <p>نخدم أهالي مكة المكرمة والمناطق المجاورة بأرقى الخدمات وأجود الأقمشة. فرعنا الرئيسي مجهز بأحدث التقنيات.</p>
                        </div>
                        <div class="branch-info">
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo get_theme_mod('enjaz_makkah_address', 'طريق الملك عبدالعزيز، مكة المكرمة'); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <a href="tel:<?php echo get_theme_mod('enjaz_phone', '0506080443'); ?>">
                                    <?php echo get_theme_mod('enjaz_phone', '0506080443'); ?>
                                </a>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-clock"></i>
                                <span><?php echo get_theme_mod('enjaz_working_hours', 'السبت - الخميس: 8ص - 11م'); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-car"></i>
                                <span>مواقف مجانية متاحة</span>
                            </div>
                        </div>
                        <div class="branch-services">
                            <h4>الخدمات المتاحة:</h4>
                            <div class="services-tags">
                                <span class="service-tag">تفصيل فوري</span>
                                <span class="service-tag">استشارة مجانية</span>
                                <span class="service-tag">معرض أقمشة</span>
                                <span class="service-tag">تركيب منزلي</span>
                            </div>
                        </div>
                        <div class="branch-actions">
                            <a href="tel:0506080443" class="btn btn-primary">اتصل بالفرع</a>
                            <a href="https://wa.me/966506080443?text=أود زيارة فرع مكة المكرمة" target="_blank" class="btn btn-whatsapp">واتساب</a>
                            <a href="#" class="btn btn-outline directions-btn" data-branch="makkah">الاتجاهات</a>
                        </div>
                    </div>
                </div>

                <div class="branch-card riyadh" data-aos="fade-left">
                    <div class="branch-image">
                        <!-- استخدم صورة زخرفية حديثة لفرع الرياض تم إنشاؤها لتظهر أفق المدينة بشكل فني -->
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/riyadh-decor.png" alt="تصميم الرياض" loading="lazy">
                        <div class="branch-overlay">
                            <div class="branch-city">الرياض</div>
                            <div class="branch-subtitle">عاصمة المملكة</div>
                        </div>
                    </div>
                    <div class="branch-content">
                        <h3 class="branch-title">
                            <i class="fas fa-building"></i>
                            فرع الرياض
                        </h3>
                        <div class="branch-description">
                            <p>فرعنا في العاصمة يقدم أحدث التصميمات العالمية مع الحفاظ على الطابع السعودي الأصيل. معرض واسع ومتنوع.</p>
                        </div>
                        <div class="branch-info">
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo get_theme_mod('enjaz_riyadh_address', 'شارع العليا، الرياض'); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <a href="tel:<?php echo get_theme_mod('enjaz_phone', '0506080443'); ?>">
                                    <?php echo get_theme_mod('enjaz_phone', '0506080443'); ?>
                                </a>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-clock"></i>
                                <span><?php echo get_theme_mod('enjaz_working_hours', 'السبت - الخميس: 8ص - 11م'); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-subway"></i>
                                <span>قريب من محطة المترو</span>
                            </div>
                        </div>
                        <div class="branch-services">
                            <h4>الخدمات المتاحة:</h4>
                            <div class="services-tags">
                                <span class="service-tag">ستائر ذكية</span>
                                <span class="service-tag">تصميم 3D</span>
                                <span class="service-tag">توصيل مجاني</span>
                                <span class="service-tag">صيانة سنوية</span>
                            </div>
                        </div>
                        <div class="branch-actions">
                            <a href="tel:0506080443" class="btn btn-primary">اتصل بالفرع</a>
                            <a href="https://wa.me/966506080443?text=أود زيارة فرع الرياض" target="_blank" class="btn btn-whatsapp">واتساب</a>
                            <a href="#" class="btn btn-outline directions-btn" data-branch="riyadh">الاتجاهات</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- خدمات إضافية -->
            <div class="additional-services">
                <h3>خدمات متاحة في جميع الفروع</h3>
                <div class="services-grid-mini">
                    <div class="mini-service">
                        <i class="fas fa-home"></i>
                        <span>زيارة منزلية مجانية</span>
                    </div>
                    <div class="mini-service">
                        <i class="fas fa-tools"></i>
                        <span>تركيب احترافي</span>
                    </div>
                    <div class="mini-service">
                        <i class="fas fa-shield-alt"></i>
                        <span>ضمان شامل</span>
                    </div>
                    <div class="mini-service">
                        <i class="fas fa-headset"></i>
                        <span>دعم فني 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- قسم لماذا تختار شركة إنجاز -->
    <section class="why-choose-us">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">لماذا تختار شركة إنجاز؟</h2>
                <p class="section-description">مميزات وأسباب تجعلنا الخيار الأول لخدمات الستائر في المملكة العربية السعودية</p>
                <div class="section-decoration">
                    <span class="decoration-line"></span>
                    <i class="fas fa-star decoration-icon"></i>
                    <span class="decoration-line"></span>
                </div>
            </div>
            
            <div class="features-grid">
                <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h3 class="feature-title">خبرة سعودية أصيلة</h3>
                    <p class="feature-description">أكثر من 10 سنوات من الخبرة في خدمة العملاء السعوديين وفهم أذواقهم المتميزة والمتطلبات الخاصة بالمناخ السعودي</p>
                    <div class="feature-highlight">منذ عام 2014</div>
                </div>

                <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="feature-title">جودة عالمية مضمونة</h3>
                    <p class="feature-description">نستخدم أفضل الأقمشة المستوردة من أوروبا وآسيا مع شهادات جودة معتمدة لضمان الجودة والمتانة لسنوات طويلة</p>
                    <div class="feature-highlight">شهادة ISO 9001</div>
                </div>

                <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="feature-title">سرعة في التنفيذ</h3>
                    <p class="feature-description">التزام صارم بالمواعيد وسرعة فائقة في تنفيذ المشاريع دون التأثير على الجودة مع فريق عمل مدرب على أعلى مستوى</p>
                    <div class="feature-highlight">تسليم خلال 3-7 أيام</div>
                </div>

                <div class="feature-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="feature-title">أسعار تنافسية وعادلة</h3>
                    <p class="feature-description">أفضل الأسعار في السوق السعودي مع جودة لا تقبل المساومة. نوفر خيارات متنوعة تناسب جميع الميزانيات</p>
                    <div class="feature-highlight">توفير حتى 30%</div>
                </div>

                <div class="feature-item" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 class="feature-title">خدمة شاملة ومتكاملة</h3>
                    <p class="feature-description">من الاستشارة المجانية والقياس الدقيق إلى التفصيل والتركيب والصيانة - نوفر خدمة متكاملة من البداية للنهاية</p>
                    <div class="feature-highlight">خدمة 360 درجة</div>
                </div>

                <div class="feature-item" data-aos="fade-up" data-aos-delay="600">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">ضمان شامل وموثوق</h3>
                    <p class="feature-description">ضمان شامل على جميع أعمالنا لمدة 5 سنوات مع خدمة صيانة مجانية وقطع غيار أصلية متوفرة دائماً</p>
                    <div class="feature-highlight">ضمان 5 سنوات</div>
                </div>
            </div>
            
            <!-- إحصائيات إضافية -->
            <div class="achievements-section">
                <h3>إنجازاتنا في أرقام</h3>
                <div class="achievements-grid">
                    <div class="achievement-item">
                        <div class="achievement-number">5000+</div>
                        <div class="achievement-label">عميل راضي</div>
                    </div>
                    <div class="achievement-item">
                        <div class="achievement-number">500+</div>
                        <div class="achievement-label">مشروع مكتمل</div>
                    </div>
                    <div class="achievement-item">
                        <div class="achievement-number">98%</div>
                        <div class="achievement-label">نسبة رضا العملاء</div>
                    </div>
                    <div class="achievement-item">
                        <div class="achievement-number">2</div>
                        <div class="achievement-label">فرع في المملكة</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم آراء العملاء -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">آراء عملائنا الكرام</h2>
                <p class="section-description">شهادات حقيقية من عملاء شركة إنجاز في جميع أنحاء المملكة العربية السعودية</p>
                <div class="section-decoration">
                    <span class="decoration-line"></span>
                    <i class="fas fa-quote-right decoration-icon"></i>
                    <span class="decoration-line"></span>
                </div>
            </div>
            
            <div class="testimonials-wrapper">
                <!-- زر الانتقال إلى العنصر السابق في التعليقات -->
                <button class="testimonial-prev" aria-label="السابق"><i class="fas fa-chevron-right"></i></button>
                <div class="testimonials-slider">
                <?php
                // استعلام لآراء العملاء
                $testimonials_query = new WP_Query(array(
                    'post_type' => 'testimonial',
                    'posts_per_page' => 5,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ));
                
                if ($testimonials_query->have_posts()) :
                    while ($testimonials_query->have_posts()) : $testimonials_query->the_post();
                        $rating = get_post_meta(get_the_ID(), '_testimonial_rating', true);
                        $client_name = get_the_title();
                        $client_location = get_post_meta(get_the_ID(), '_client_location', true);
                ?>
                    <div class="testimonial-item">
                        <div class="testimonial-content">
                            <div class="testimonial-rating">
                                <?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <i class="fas fa-star<?php echo ($i <= $rating) ? '' : '-o'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <blockquote class="testimonial-text">
                                <?php the_content(); ?>
                            </blockquote>
                            <div class="testimonial-author">
                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="author-image">
                                        <?php the_post_thumbnail('thumbnail'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="author-info">
                                    <h4 class="client-name"><?php echo esc_html($client_name); ?></h4>
                                    <?php if ($client_location) : ?>
                                        <p class="client-location"><?php echo esc_html($client_location); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    // آراء افتراضية
                    $default_testimonials = array(
                        array(
                            'name' => 'الأمير عبدالله السعود',
                            'location' => 'الرياض',
                            'rating' => 5,
                            'text' => 'خدمة ممتازة وجودة عالية. شركة إنجاز نفذت لنا ستائر القصر بمستوى احترافي رائع. الفريق محترف والأسعار مناسبة. أنصح الجميع بالتعامل معهم.'
                        ),
                        array(
                            'name' => 'محمد الحارثي',
                            'location' => 'مكة المكرمة',
                            'rating' => 5,
                            'text' => 'تعاملنا مع شركة إنجاز لتجهيز فندقنا في مكة المكرمة. النتيجة فاقت التوقعات والضيوف معجبون جداً بالستائر الذكية. خدمة ما بعد البيع ممتازة.'
                        ),
                        array(
                            'name' => 'فاطمة العتيبي',
                            'location' => 'الرياض',
                            'rating' => 5,
                            'text' => 'الحمد لله راضين جداً عن الخدمة. الفريق محترف والأسعار مناسبة. التركيب تم في الوقت المحدد والجودة عالية. جزاهم الله خير وبارك فيهم.'
                        ),
                        array(
                            'name' => 'أحمد الغامدي',
                            'location' => 'مكة المكرمة',
                            'rating' => 5,
                            'text' => 'أعجبني التنوع الكبير في الأقمشة والتصميمات. الاستشارة كانت مجانية ومفيدة جداً. الستائر جت بالضبط زي ما طلبت وأحلى كمان.'
                        ),
                        array(
                            'name' => 'سارة المطيري',
                            'location' => 'الرياض', 
                            'rating' => 5,
                            'text' => 'شركة إنجاز الأفضل في السعودية بلا منازع. خدمة راقية وأسعار معقولة. الستائر الذكية اللي ركبوها لي غيرت شكل البيت تماماً. شكراً لكم.'
                        )
                    );
                    
                    foreach ($default_testimonials as $testimonial) :
                ?>
                    <div class="testimonial-item">
                        <div class="testimonial-content">
                            <div class="testimonial-rating">
                                <?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <i class="fas fa-star<?php echo ($i <= $testimonial['rating']) ? '' : '-o'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <blockquote class="testimonial-text">
                                "<?php echo esc_html($testimonial['text']); ?>"
                            </blockquote>
                            <div class="testimonial-author">
                                <div class="author-info">
                                    <h4 class="client-name"><?php echo esc_html($testimonial['name']); ?></h4>
                                    <p class="client-location"><?php echo esc_html($testimonial['location']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
                <!-- زر الانتقال إلى العنصر التالي في التعليقات -->
                <button class="testimonial-next" aria-label="التالي"><i class="fas fa-chevron-left"></i></button>
            </div>
            
            <!-- مؤشرات الشرائح -->
            <div class="testimonials-dots"></div>
            
            <!-- دعوة لإضافة رأي -->
            <div class="add-testimonial-cta">
                <h3>شاركنا رأيك</h3>
                <p>هل تعاملت معنا من قبل؟ نحب أن نسمع رأيك</p>
                <a href="<?php echo home_url('/contact'); ?>" class="btn btn-outline">
                    <i class="fas fa-comment"></i>
                    اترك رأيك
                </a>
            </div>
        </div>
    </section>

    <!-- قسم اتصل بنا النهائي -->
    <section class="contact-cta-section">
        <div class="container">
            <div class="contact-cta-content">
                <div class="cta-text">
                    <h2 class="cta-title">جاهز لتجميل منزلك؟</h2>
                    <p class="cta-description">تواصل معنا اليوم واحصل على استشارة مجانية وعرض سعر مناسب لمشروعك</p>
                    
                    <div class="contact-methods">
                        <div class="contact-method">
                            <i class="fas fa-phone"></i>
                            <div class="method-info">
                                <span class="method-title">اتصل الآن</span>
                                <span class="method-detail"><?php echo get_theme_mod('enjaz_phone', '0506080443'); ?></span>
                            </div>
                        </div>
                        <div class="contact-method">
                            <i class="fab fa-whatsapp"></i>
                            <div class="method-info">
                                <span class="method-title">واتساب</span>
                                <span class="method-detail">متاح 24/7 للاستفسارات</span>
                            </div>
                        </div>
                        <div class="contact-method">
                            <i class="fas fa-home"></i>
                            <div class="method-info">
                                <span class="method-title">زيارة منزلية</span>
                                <span class="method-detail">قياس مجاني واستشارة</span>
                            </div>
                        </div>
                        <div class="contact-method">
                            <i class="fas fa-calculator"></i>
                            <div class="method-info">
                                <span class="method-title">عرض سعر</span>
                                <span class="method-detail">مجاني وبدون التزام</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="tel:0506080443" class="btn btn-primary btn-large cta-button">
                        <i class="fas fa-phone"></i>
                        اتصل الآن
                        <small>للاستفسار الفوري</small>
                    </a>
                    
                    <a href="https://wa.me/966506080443?text=مرحباً، أود الاستفسار عن خدمات شركة إنجاز للستائر" target="_blank" class="btn btn-whatsapp btn-large cta-button">
                        <i class="fab fa-whatsapp"></i>
                        واتساب فوري
                        <small>رد سريع مضمون</small>
                    </a>
                    
                    <a href="<?php echo home_url('/quote'); ?>" class="btn btn-outline btn-large cta-button">
                        <i class="fas fa-calculator"></i>
                        طلب عرض سعر
                        <small>مجاني بدون التزام</small>
                    </a>
                    
                    <a href="<?php echo home_url('/contact'); ?>" class="btn btn-outline btn-large cta-button">
                        <i class="fas fa-envelope"></i>
                        أرسل رسالة
                        <small>سنرد خلال ساعة</small>
                    </a>
                </div>
            </div>
            
            <!-- معلومات سريعة -->
            <div class="quick-info">
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>استجابة فورية</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>ضمان 5 سنوات</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-truck"></i>
                    <span>توصيل مجاني</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-tools"></i>
                    <span>تركيب احترافي</span>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>    
