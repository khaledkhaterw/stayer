// Header JavaScript - نسخة محسنة ومتكاملة
document.addEventListener('DOMContentLoaded', function () {
    
    // ===============================
    // Header Scroll Effects
    // ===============================
    
    let lastScrollTop = 0;
    const header = document.querySelector('.site-header');
    
    function handleHeaderScroll() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // إضافة كلاس scrolled عند التمرير
        if (scrollTop > 50) {
            header?.classList.add('scrolled');
        } else {
            header?.classList.remove('scrolled');
        }
        
        // إخفاء/إظهار الهيدر عند التمرير (اختياري)
        if (scrollTop > lastScrollTop && scrollTop > 200) {
            // التمرير لأسفل - إخفاء الهيدر
            header?.classList.add('header-hidden');
        } else {
            // التمرير لأعلى - إظهار الهيدر
            header?.classList.remove('header-hidden');
        }
        
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    }
    
    // تطبيق تأثيرات التمرير
    window.addEventListener('scroll', handleHeaderScroll, { passive: true });
    
    // ===============================
    // Mobile Menu System - Integrated
    // ===============================
    
    let mobileMenuInitialized = false;
    
    function initMobileMenu() {
        if (mobileMenuInitialized) return;
        
        console.log('Initializing integrated mobile menu...');
        
        // البحث عن عناصر الهيدر الموجودة
        const header = document.querySelector('.site-header');
        const navigation = document.querySelector('.main-navigation');
        const primaryMenu = document.querySelector('.primary-menu');
        
        if (!header || !navigation || !primaryMenu) {
            console.warn('Header elements not found, creating fallback mobile menu');
            createFallbackMobileMenu();
            return;
        }
        
        // إنشاء زر القائمة المحمولة إذا لم يكن موجوداً
        let menuToggle = document.querySelector('.menu-toggle');
        if (!menuToggle) {
            menuToggle = document.createElement('button');
            menuToggle.className = 'menu-toggle';
            menuToggle.setAttribute('aria-label', 'فتح القائمة');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.innerHTML = `
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            `;
            
            // إضافة الزر بعد site-branding
            const branding = document.querySelector('.site-branding');
            if (branding && branding.parentNode) {
                branding.parentNode.insertBefore(menuToggle, branding.nextSibling);
            } else {
                header.appendChild(menuToggle);
            }
        }
        
        // إنشاء الخلفية المعتمة
        let overlay = document.querySelector('.mobile-nav-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'mobile-nav-overlay';
            document.body.appendChild(overlay);
        }
        
        // إنشاء لوحة القائمة المحمولة
        let mobileNav = document.querySelector('.mobile-nav');
        if (!mobileNav) {
            mobileNav = document.createElement('nav');
            mobileNav.className = 'mobile-nav';
            mobileNav.setAttribute('role', 'navigation');
            mobileNav.setAttribute('aria-label', 'القائمة المحمولة');
            
            // إنشاء محتوى القائمة المحمولة
            const siteTitle = document.querySelector('.site-title')?.textContent || 'القائمة الرئيسية';
            
            mobileNav.innerHTML = `
                <div class="mobile-nav-header">
                    <h2 class="mobile-nav-title">${siteTitle}</h2>
                </div>
                <div class="mobile-nav-menu">
                    <ul></ul>
                </div>
            `;
            
            // نسخ عناصر القائمة الرئيسية
            const mobileMenuList = mobileNav.querySelector('.mobile-nav-menu ul');
            const primaryMenuItems = primaryMenu.querySelectorAll('li');
            
            primaryMenuItems.forEach(item => {
                const link = item.querySelector('a');
                if (link) {
                    const mobileItem = document.createElement('li');
                    const mobileLink = document.createElement('a');
                    mobileLink.href = link.href;
                    mobileLink.textContent = link.textContent;
                    mobileLink.className = link.className;
                    mobileItem.appendChild(mobileLink);
                    mobileMenuList.appendChild(mobileItem);
                }
            });
            
            document.body.appendChild(mobileNav);
        }
        
        // متغيرات الحالة
        let isMenuOpen = false;
        
        // دوال التحكم في القائمة
        function openMobileMenu() {
            isMenuOpen = true;
            menuToggle.classList.add('active');
            mobileNav.classList.add('active');
            overlay.classList.add('active');
            document.body.classList.add('mobile-menu-open');
            menuToggle.setAttribute('aria-expanded', 'true');
            
            // التركيز على أول رابط في القائمة
            const firstLink = mobileNav.querySelector('.mobile-nav-menu a');
            if (firstLink) {
                setTimeout(() => firstLink.focus(), 300);
            }
        }
        
        function closeMobileMenu() {
            isMenuOpen = false;
            menuToggle.classList.remove('active');
            mobileNav.classList.remove('active');
            overlay.classList.remove('active');
            document.body.classList.remove('mobile-menu-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            
            // إعادة التركيز إلى زر القائمة
            menuToggle.focus();
        }
        
        // أحداث القائمة المحمولة
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            if (isMenuOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });
        
        // إغلاق القائمة عند الضغط على الخلفية
        overlay.addEventListener('click', closeMobileMenu);
        
        // إغلاق القائمة عند الضغط على الروابط
        const mobileNavLinks = mobileNav.querySelectorAll('.mobile-nav-menu a');
        mobileNavLinks.forEach(link => {
            link.addEventListener('click', function() {
                // تأخير صغير للسماح بالانتقال
                setTimeout(closeMobileMenu, 100);
            });
        });
        
        // إغلاق القائمة بمفتاح Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && isMenuOpen) {
                closeMobileMenu();
            }
        });
        
        // التعامل مع Tab للتنقل داخل القائمة
        mobileNav.addEventListener('keydown', function(e) {
            if (e.key === 'Tab') {
                const focusableElements = mobileNav.querySelectorAll('a, button');
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];
                
                if (e.shiftKey && document.activeElement === firstElement) {
                    e.preventDefault();
                    lastElement.focus();
                } else if (!e.shiftKey && document.activeElement === lastElement) {
                    e.preventDefault();
                    firstElement.focus();
                }
            }
        });
        
        mobileMenuInitialized = true;
        console.log('Integrated mobile menu initialized successfully');
    }
    
    function createFallbackMobileMenu() {
        // إنشاء قائمة محمولة احتياطية إذا لم توجد عناصر الهيدر
        const fallbackHTML = `
            <button class="mobile-menu-btn" id="fallbackMenuBtn" style="
                position: fixed;
                top: 20px;
                left: 20px;
                width: 50px;
                height: 50px;
                background: var(--primary-color, #D4AF37);
                border: none;
                border-radius: 8px;
                z-index: 999999;
                cursor: pointer;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                transition: all 0.3s ease;
            ">
                <span style="width: 20px; height: 2px; background: white; margin: 2px 0; display: block; transition: all 0.3s ease;"></span>
                <span style="width: 20px; height: 2px; background: white; margin: 2px 0; display: block; transition: all 0.3s ease;"></span>
                <span style="width: 20px; height: 2px; background: white; margin: 2px 0; display: block; transition: all 0.3s ease;"></span>
            </button>
            
            <div class="mobile-backdrop" id="fallbackBackdrop" style="
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100vh;
                background: rgba(0,0,0,0.5);
                z-index: 999998;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            "></div>
            
            <nav class="mobile-nav" id="fallbackNav" style="
                position: fixed;
                top: 0;
                right: -100%;
                width: 80%;
                max-width: 300px;
                height: 100vh;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                z-index: 999999;
                transition: right 0.3s ease;
                box-shadow: -2px 0 20px rgba(0,0,0,0.15);
                overflow-y: auto;
            ">
                <div style="background: linear-gradient(135deg, #D4AF37, #B8941F); padding: 20px; color: white; text-align: center;">
                    <h2 style="margin: 0; font-size: 18px;">القائمة الرئيسية</h2>
                </div>
                <ul style="padding: 20px 0; margin: 0; list-style: none;">
                    <li style="border-bottom: 1px solid rgba(0,0,0,0.1);">
                        <a href="/" style="display: block; padding: 15px 20px; color: #333; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">الرئيسية</a>
                    </li>
                    <li style="border-bottom: 1px solid rgba(0,0,0,0.1);">
                        <a href="/about" style="display: block; padding: 15px 20px; color: #333; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">من نحن</a>
                    </li>
                    <li style="border-bottom: 1px solid rgba(0,0,0,0.1);">
                        <a href="/services" style="display: block; padding: 15px 20px; color: #333; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">خدماتنا</a>
                    </li>
                    <li style="border-bottom: 1px solid rgba(0,0,0,0.1);">
                        <a href="/portfolio" style="display: block; padding: 15px 20px; color: #333; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">أعمالنا</a>
                    </li>
                    <li>
                        <a href="/contact" style="display: block; padding: 15px 20px; color: #333; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">تواصل معنا</a>
                    </li>
                </ul>
            </nav>
        `;
        
        document.body.insertAdjacentHTML('beforeend', fallbackHTML);
        
        // إضافة الأحداث للقائمة الاحتياطية
        const menuBtn = document.getElementById('fallbackMenuBtn');
        const mobileNav = document.getElementById('fallbackNav');
        const backdrop = document.getElementById('fallbackBackdrop');
        
        if (menuBtn && mobileNav && backdrop) {
            let isOpen = false;
            
            menuBtn.addEventListener('click', function() {
                isOpen = !isOpen;
                if (isOpen) {
                    mobileNav.style.right = '0';
                    backdrop.style.opacity = '1';
                    backdrop.style.visibility = 'visible';
                    document.body.style.overflow = 'hidden';
                } else {
                    mobileNav.style.right = '-100%';
                    backdrop.style.opacity = '0';
                    backdrop.style.visibility = 'hidden';
                    document.body.style.overflow = '';
                }
            });
            
            backdrop.addEventListener('click', function() {
                isOpen = false;
                mobileNav.style.right = '-100%';
                backdrop.style.opacity = '0';
                backdrop.style.visibility = 'hidden';
                document.body.style.overflow = '';
            });
            
            // إغلاق عند الضغط على الروابط
            const navLinks = mobileNav.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    setTimeout(() => {
                        isOpen = false;
                        mobileNav.style.right = '-100%';
                        backdrop.style.opacity = '0';
                        backdrop.style.visibility = 'hidden';
                        document.body.style.overflow = '';
                    }, 100);
                });
            });
        }
        
        console.log('Fallback mobile menu created');
    }
    
    function removeMobileMenu() {
        const elementsToRemove = [
            '.mobile-nav-overlay',
            '.mobile-nav',
            '.menu-toggle',
            '#fallbackMenuBtn',
            '#fallbackBackdrop',
            '#fallbackNav'
        ];
        
        elementsToRemove.forEach(selector => {
            const element = document.querySelector(selector);
            if (element) element.remove();
        });
        
        document.body.classList.remove('mobile-menu-open');
        document.body.style.overflow = '';
        mobileMenuInitialized = false;
        console.log('Mobile menu removed');
    }
    
    function checkScreenSize() {
        const isMobile = window.innerWidth <= 768;
        
        if (isMobile && !mobileMenuInitialized) {
            initMobileMenu();
        } else if (!isMobile && mobileMenuInitialized) {
            removeMobileMenu();
        }
    }
    
    // فحص حجم الشاشة عند التحميل
    checkScreenSize();
    
    // فحص حجم الشاشة عند تغيير حجم النافذة
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(checkScreenSize, 250);
    });
    
    // ===============================
    // باقي الوظائف الأصلية
    // ===============================
    
    // زر العودة للأعلى
    const backToTopBtn = document.querySelector('.back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });
        
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
    
    // الأزرار العائمة
    window.addEventListener('scroll', function() {
        const footer = document.querySelector('.site-footer');
        const floatingBtns = document.querySelectorAll('.floating-whatsapp, .floating-call');
        if (!footer || floatingBtns.length === 0) return;
        
        const footerTop = footer.getBoundingClientRect().top + window.scrollY;
        const scrollBottom = window.scrollY + window.innerHeight;
        
        floatingBtns.forEach(btn => {
            if (scrollBottom > footerTop - 100) {
                btn.classList.add('hide-on-footer');
            } else {
                btn.classList.remove('hide-on-footer');
            }
        });
    });
    
    // Lightbox للصور
    const images = document.querySelectorAll('.lightbox-trigger, .portfolio-image img, .gallery img');
    images.forEach(img => {
        img.addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.add('lightbox-open');
        });
    });
    
    const closeBtns = document.querySelectorAll('.lightbox-close, #lightbox');
    closeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.body.classList.remove('lightbox-open');
        });
    });
    
    // Lazy loading للصور
    if (!('loading' in HTMLImageElement.prototype)) {
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => {
            img.src = img.dataset.src;
            img.classList.remove('lazy');
        });
    }
    
    // شريط آراء العملاء
    const testimonialSlider = document.querySelector('.testimonials-slider');
    const prevBtn = document.querySelector('.testimonial-prev');
    const nextBtn = document.querySelector('.testimonial-next');
    
    if (testimonialSlider && prevBtn && nextBtn) {
        const scrollAmount = () => testimonialSlider.clientWidth * 0.8;
        
        prevBtn.addEventListener('click', function() {
            testimonialSlider.scrollBy({ left: -scrollAmount(), behavior: 'smooth' });
        });
        
        nextBtn.addEventListener('click', function() {
            testimonialSlider.scrollBy({ left: scrollAmount(), behavior: 'smooth' });
        });
        
        // نقاط التحكم
        const sliderItems = testimonialSlider.querySelectorAll('.testimonial-item');
        const dotsContainer = document.querySelector('.testimonials-dots');
        
        if (dotsContainer && sliderItems.length > 0) {
            sliderItems.forEach((item, index) => {
                const dot = document.createElement('span');
                dot.classList.add('dot');
                if (index === 0) dot.classList.add('active');
                dot.addEventListener('click', () => {
                    testimonialSlider.scrollTo({ 
                        left: testimonialSlider.clientWidth * 0.8 * index, 
                        behavior: 'smooth' 
                    });
                });
                dotsContainer.appendChild(dot);
            });
            
            testimonialSlider.addEventListener('scroll', () => {
                const scrollLeft = testimonialSlider.scrollLeft;
                const slideWidth = testimonialSlider.clientWidth * 0.8;
                const currentIndex = Math.round(scrollLeft / slideWidth);
                const dots = dotsContainer.querySelectorAll('.dot');
                
                dots.forEach((d, i) => {
                    if (i === currentIndex) {
                        d.classList.add('active');
                    } else {
                        d.classList.remove('active');
                    }
                });
            });
        }
    }
    
    // عداد الأرقام
    const counterElements = document.querySelectorAll('.stat-number, .achievement-number, .portfolio-stats .number');
    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const dataCount = el.getAttribute('data-count');
                const target = dataCount ? parseInt(dataCount, 10) : parseInt(el.textContent.replace(/[^0-9]/g, ''), 10);
                const dataSuffix = el.getAttribute('data-suffix');
                const suffix = dataSuffix !== null ? dataSuffix : el.textContent.replace(/[0-9]/g, '').trim();
                
                if (!target || isNaN(target)) {
                    observer.unobserve(el);
                    return;
                }
                
                let current = 0;
                const step = Math.ceil(target / 60);
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    el.textContent = current + suffix;
                }, 16);
                
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.5 });
    
    counterElements.forEach(el => counterObserver.observe(el));
});

// Fade-in effect on scroll
window.addEventListener('DOMContentLoaded', function() {
    const fadeEls = document.querySelectorAll('.fade-in');
    const onScroll = function() {
        fadeEls.forEach(function(el) {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight - 50) {
                el.classList.add('visible');
            }
        });
    };
    window.addEventListener('scroll', onScroll);
    onScroll();
});

