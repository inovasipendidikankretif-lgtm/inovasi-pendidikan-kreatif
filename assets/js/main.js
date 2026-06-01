/**
 * Theme: Inovasi Pendidikan Kreatif
 * File: assets/js/main.js
 * Description: Main JavaScript functionality for the theme
 * 
 * @package IPK_Theme
 * @since 1.0.0
 */

(function($) {
    'use strict';

    // ========================================
    // DOM READY
    // ========================================
    $(document).ready(function() {
        // Initialize all features
        initStickyHeader();
        initSmoothScroll();
        initLanguageSwitcher();
        initMobileMenu();
        initLazyLoading();
        initSearchToggle();
        initFilterTabs();
        initScrollToTop();
        initLoadMore();
        initFormValidation();
        initAOS();
        initPatternAnimations();
        initSocialShare();
        
        console.log('IPK Theme initialized successfully!');
    });

    // ========================================
    // STICKY HEADER ON SCROLL
    // ========================================
    function initStickyHeader() {
        const header = $('.site-header');
        let lastScroll = 0;

        $(window).on('scroll', function() {
            const currentScroll = $(this).scrollTop();

            if (currentScroll > 100) {
                header.addClass('scrolled');
            } else {
                header.removeClass('scrolled');
            }

            // Optional: Hide header on scroll down, show on scroll up
            // if (currentScroll > lastScroll && currentScroll > 500) {
            //     header.css('transform', 'translateY(-100%)');
            // } else {
            //     header.css('transform', 'translateY(0)');
            // }

            lastScroll = currentScroll;
        });
    }

    // ========================================
    // SMOOTH SCROLL FOR ANCHOR LINKS
    // ========================================
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 1000, 'easeInOutExpo');
            }
        });

        // Fallback for easing if jQuery UI is not loaded
        if (!$.easing.easeInOutExpo) {
            $.easing.easeInOutExpo = function(x, t, b, c, d) {
                if (t === 0) return b;
                if (t === d) return b + c;
                if ((t /= d / 2) < 1) return c / 2 * Math.pow(2, 10 * (t - 1)) + b;
                return c / 2 * (-Math.pow(2, -10 * --t) + 2) + b;
            };
        }
    }

    // ========================================
    // LANGUAGE SWITCHER
    // ========================================
    function initLanguageSwitcher() {
        $('.lang-btn').on('click', function() {
            const lang = $(this).data('lang');
            
            // Remove active class from all buttons
            $('.lang-btn').removeClass('active');
            
            // Add active class to clicked button
            $(this).addClass('active');
            
            // Store preference in localStorage
            localStorage.setItem('preferred-language', lang);
            
            // Here you would implement actual language switching
            // For example, redirect to translated page or use AJAX
            console.log('Language switched to: ' + lang);
            
            // Example: Reload page with language parameter
            // window.location.href = `${window.location.pathname}?lang=${lang}`;
        });

        // Restore saved language preference on page load
        const savedLang = localStorage.getItem('preferred-language') || 'id';
        $(`.lang-btn[data-lang="${savedLang}"]`).addClass('active');
    }

    // ========================================
    // MOBILE MENU TOGGLE
    // ========================================
    function initMobileMenu() {
        // Open mobile menu
        $('.wp-block-navigation__responsive-container-open').on('click', function() {
            $('body').addClass('menu-open');
        });

        // Close mobile menu
        $('.wp-block-navigation__responsive-container-close, .wp-block-navigation__responsive-container-overlay').on('click', function() {
            $('body').removeClass('menu-open');
        });

        // Close menu when clicking on a link
        $('.wp-block-navigation-item a').on('click', function() {
            if ($(window).width() < 782) {
                $('body').removeClass('menu-open');
            }
        });

        // Close menu on ESC key
        $(document).on('keyup', function(e) {
            if (e.key === 'Escape' && $('body').hasClass('menu-open')) {
                $('body').removeClass('menu-open');
            }
        });
    }

    // ========================================
    // LAZY LOADING FOR IMAGES
    // ========================================
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        
                        // Load image
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                        }
                        
                        if (img.dataset.srcset) {
                            img.srcset = img.dataset.srcset;
                        }
                        
                        img.classList.remove('lazy');
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });

            // Observe all lazy images
            document.querySelectorAll('img.lazy').forEach(img => {
                imageObserver.observe(img);
            });
        } else {
            // Fallback for browsers that don't support IntersectionObserver
            $('img.lazy').each(function() {
                const $img = $(this);
                if ($img.data('src')) {
                    $img.attr('src', $img.data('src'));
                }
                $img.removeClass('lazy').addClass('loaded');
            });
        }
    }

    // ========================================
    // SEARCH TOGGLE
    // ========================================
    function initSearchToggle() {
        const searchToggle = $('.search-toggle');
        const searchForm = $('.search-form-wrapper');

        searchToggle.on('click', function(e) {
            e.preventDefault();
            searchForm.toggleClass('active');
            
            if (searchForm.hasClass('active')) {
                searchForm.find('input[type="search"]').focus();
            }
        });

        // Close search on ESC key
        $(document).on('keyup', function(e) {
            if (e.key === 'Escape' && searchForm.hasClass('active')) {
                searchForm.removeClass('active');
            }
        });

        // Close search when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-form-wrapper, .search-toggle').length) {
                searchForm.removeClass('active');
            }
        });
    }

    // ========================================
    // FILTER TABS FOR PUBLIKASI
    // ========================================
    function initFilterTabs() {
        $('.filter-tab').on('click', function(e) {
            e.preventDefault();
            
            const $this = $(this);
            const filter = $this.data('filter');
            
            // Update active tab
            $('.filter-tab').removeClass('active');
            $this.addClass('active');
            
            // Animate filter
            const $items = $('.publikasi-item');
            
            $items.fadeOut(200, function() {
                if (filter === 'all') {
                    $items.fadeIn(400);
                } else {
                    $items.each(function() {
                        const $item = $(this);
                        const itemType = $item.find('.wp-block-post-terms a').text().toLowerCase();
                        
                        if (itemType.includes(filter.replace('-', ' '))) {
                            $item.fadeIn(400);
                        }
                    });
                }
            });

            // Update URL without reload (optional)
            if (history.pushState) {
                const newUrl = filter === 'all' 
                    ? window.location.pathname 
                    : `${window.location.pathname}?filter=${filter}`;
                window.history.pushState({path: newUrl}, '', newUrl);
            }
        });

        // Restore filter from URL on page load
        const urlParams = new URLSearchParams(window.location.search);
        const filterParam = urlParams.get('filter');
        
        if (filterParam) {
            $(`.filter-tab[data-filter="${filterParam}"]`).trigger('click');
        }
    }

    // ========================================
    // SCROLL TO TOP BUTTON
    // ========================================
    function initScrollToTop() {
        // Create scroll to top button if doesn't exist
        if (!$('.scroll-to-top').length) {
            const scrollBtn = $('<button/>', {
                class: 'scroll-to-top',
                html: '<i class="fas fa-arrow-up"></i>',
                'aria-label': 'Scroll to top'
            }).appendTo('body');
        }

        const $scrollBtn = $('.scroll-to-top');

        // Show/hide button based on scroll position
        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 500) {
                $scrollBtn.addClass('show');
            } else {
                $scrollBtn.removeClass('show');
            }
        });

        // Scroll to top on click
        $scrollBtn.on('click', function() {
            $('html, body').animate({ scrollTop: 0 }, 800);
        });
    }

    // ========================================
    // AJAX LOAD MORE POSTS
    // ========================================
    function initLoadMore() {
        $('.load-more-btn').on('click', function(e) {
            e.preventDefault();
            
            const $button = $(this);
            const page = $button.data('page');
            const maxPages = $button.data('max-pages');
            const postType = $button.data('post-type') || 'post';
            
            $button.addClass('loading').prop('disabled', true);
            $button.html('<i class="fas fa-spinner fa-spin"></i> Loading...');
            
            $.ajax({
                url: ipkTheme.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'ipk_load_more_posts',
                    page: page,
                    post_type: postType,
                    nonce: ipkTheme.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('.posts-grid').append(response.data.html);
                        $button.data('page', page + 1);
                        
                        // Hide button if no more posts
                        if (page + 1 >= maxPages) {
                            $button.fadeOut();
                        }
                        
                        // Re-init lazy loading for new images
                        initLazyLoading();
                        
                        // Re-init animations for new items
                        initAOS();
                    } else {
                        alert('Error loading posts. Please try again.');
                    }
                },
                error: function() {
                    alert('Server error. Please try again later.');
                },
                complete: function() {
                    $button.removeClass('loading').prop('disabled', false);
                    $button.html('Load More Posts');
                }
            });
        });
    }

    // ========================================
    // FORM VALIDATION
    // ========================================
    function initFormValidation() {
        $('form.needs-validation').on('submit', function(e) {
            const form = $(this);
            
            if (!form[0].checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            form.addClass('was-validated');
        });

        // Real-time validation
        $('form.needs-validation input, form.needs-validation textarea').on('blur', function() {
            const $input = $(this);
            
            if ($input[0].checkValidity()) {
                $input.removeClass('is-invalid').addClass('is-valid');
            } else {
                $input.removeClass('is-valid').addClass('is-invalid');
            }
        });
    }

    // ========================================
    // ANIMATION ON SCROLL (AOS)
    // ========================================
    function initAOS() {
        const animatedElements = $('.animate-on-scroll');
        
        if (!animatedElements.length) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    // Optional: Unobserve after animation
                    // observer.unobserve(entry.target);
                }
            });
        }, { 
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animatedElements.each(function() {
            observer.observe(this);
        });
    }

    // ========================================
    // PATTERN ANIMATIONS (Enhanced AOS)
    // ========================================
    function initPatternAnimations() {
        const animatedElements = document.querySelectorAll('.animate-on-scroll');
        
        if (!animatedElements.length) return;
        
        const observerOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    // Unobserve after animation to improve performance
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }

    // ========================================
    // SOCIAL SHARE FUNCTIONALITY
    // ========================================
    function initSocialShare() {
        // Facebook Share
        $('.share-btn.facebook').on('click', function(e) {
            e.preventDefault();
            const url = encodeURIComponent(window.location.href);
            const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            window.open(shareUrl, 'facebook-share', 'width=600,height=400');
        });

        // Twitter Share
        $('.share-btn.twitter').on('click', function(e) {
            e.preventDefault();
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            const shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
            window.open(shareUrl, 'twitter-share', 'width=600,height=400');
        });

        // WhatsApp Share
        $('.share-btn.whatsapp').on('click', function(e) {
            e.preventDefault();
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            const shareUrl = `https://wa.me/?text=${title}%20${url}`;
            window.open(shareUrl, 'whatsapp-share');
        });

        // LinkedIn Share
        $('.share-btn.linkedin').on('click', function(e) {
            e.preventDefault();
            const url = encodeURIComponent(window.location.href);
            const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
            window.open(shareUrl, 'linkedin-share', 'width=600,height=400');
        });

        // Copy Link
        $('.share-btn.copy-link').on('click', function(e) {
            e.preventDefault();
            const url = window.location.href;
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(function() {
                    showNotification('Link copied to clipboard!');
                });
            } else {
                // Fallback for older browsers
                const $temp = $('<input>');
                $('body').append($temp);
                $temp.val(url).select();
                document.execCommand('copy');
                $temp.remove();
                showNotification('Link copied to clipboard!');
            }
        });
    }

    // ========================================
    // NOTIFICATION HELPER
    // ========================================
    function showNotification(message, type = 'success', duration = 3000) {
        const $notification = $('<div/>', {
            class: `notification notification-${type}`,
            text: message
        }).appendTo('body');

        // Show notification
        setTimeout(() => {
            $notification.addClass('show');
        }, 100);

        // Hide and remove notification
        setTimeout(() => {
            $notification.removeClass('show');
            setTimeout(() => {
                $notification.remove();
            }, 300);
        }, duration);
    }

    // ========================================
    // READING PROGRESS BAR
    // ========================================
    function initReadingProgress() {
        if (!$('body').hasClass('single-post')) return;

        const $progressBar = $('<div class="reading-progress"><div class="reading-progress-bar"></div></div>');
        $('body').prepend($progressBar);

        $(window).on('scroll', function() {
            const windowHeight = $(window).height();
            const documentHeight = $(document).height();
            const scrollTop = $(window).scrollTop();
            const progress = (scrollTop / (documentHeight - windowHeight)) * 100;

            $('.reading-progress-bar').css('width', progress + '%');
        });
    }

    // Initialize reading progress on single posts
    if ($('body').hasClass('single-post')) {
        initReadingProgress();
    }

    // ========================================
    // IMAGE LIGHTBOX (Simple)
    // ========================================
    function initLightbox() {
        $('.wp-block-image img, .gallery-item img').on('click', function(e) {
            e.preventDefault();
            
            const $img = $(this);
            const src = $img.attr('src');
            const alt = $img.attr('alt') || '';
            
            const $lightbox = $(`
                <div class="lightbox-overlay">
                    <div class="lightbox-content">
                        <img src="${src}" alt="${alt}">
                        <button class="lightbox-close" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `);
            
            $('body').append($lightbox);
            
            setTimeout(() => {
                $lightbox.addClass('show');
            }, 10);
            
            // Close lightbox
            $lightbox.on('click', function(e) {
                if ($(e.target).hasClass('lightbox-overlay') || $(e.target).closest('.lightbox-close').length) {
                    $lightbox.removeClass('show');
                    setTimeout(() => {
                        $lightbox.remove();
                    }, 300);
                }
            });
        });
    }

    // Optional: Initialize lightbox
    // initLightbox();

    // ========================================
    // WINDOW RESIZE HANDLER (Debounced)
    // ========================================
    let resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            // Handle resize events here
            console.log('Window resized');
        }, 250);
    });

    // ========================================
    // PREVENT ORPHAN WORDS (Typography Enhancement)
    // ========================================
    function preventOrphans() {
        $('.wp-block-heading, .wp-block-post-title, h1, h2, h3, h4, h5, h6').each(function() {
            const $heading = $(this);
            const text = $heading.html();
            const words = text.split(' ');
            
            if (words.length > 2) {
                words[words.length - 2] += '&nbsp;' + words[words.length - 1];
                words.pop();
                $heading.html(words.join(' '));
            }
        });
    }

    // Optional: Prevent orphan words
    // preventOrphans();

})(jQuery);

// ========================================
// VANILLA JS (No jQuery Required)
// ========================================

// Service Worker Registration (Optional - for PWA)
if ('serviceWorker' in navigator) {
    // Uncomment to enable service worker
    // navigator.serviceWorker.register('/sw.js').then(function(registration) {
    //     console.log('Service Worker registered with scope:', registration.scope);
    // }).catch(function(error) {
    //     console.log('Service Worker registration failed:', error);
    // });
}

// Console Art (Optional - Theme Branding)
console.log('%c Inovasi Pendidikan Kreatif ', 'background: #0F2C59; color: #F85606; font-size: 20px; font-weight: bold; padding: 10px;');
console.log('%c Sukseskan Dunia Pendidikan ', 'background: #F85606; color: white; font-size: 14px; padding: 5px;');