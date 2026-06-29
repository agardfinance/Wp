/**
 * TemuShop Theme JavaScript
 *
 * Handles: countdown timer, sticky header, AJAX cart, wishlist toggle,
 * lazy loading, mobile menu, toast notifications, back to top.
 *
 * @package TemuShop
 */

(function($) {
    'use strict';

    // ============================================================
    // UTILITY FUNCTIONS
    // ============================================================

    /**
     * Show a toast notification
     * @param {string} message - Notification message
     * @param {string} type    - 'success' | 'error' | 'info'
     * @param {number} duration - Duration in ms (default 3500)
     */
    function showToast(message, type, duration) {
        type = type || 'info';
        duration = duration || 3500;

        var container = document.getElementById('toastContainer');
        if (!container) return;

        var icons = { success: '✅', error: '❌', info: '📢' };

        var toast = document.createElement('div');
        toast.className = 'toast ' + type;
        toast.innerHTML =
            '<span class="toast-icon">' + (icons[type] || '📢') + '</span>' +
            '<span class="toast-text">' + escapeHtml(message) + '</span>' +
            '<button class="toast-close" aria-label="Close">✕</button>';

        container.appendChild(toast);

        // Trigger animation
        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                toast.classList.add('visible');
            });
        });

        // Close button
        toast.querySelector('.toast-close').addEventListener('click', function() {
            dismissToast(toast);
        });

        // Auto dismiss
        var timeout = setTimeout(function() {
            dismissToast(toast);
        }, duration);

        toast._timeout = timeout;
    }

    function dismissToast(toast) {
        clearTimeout(toast._timeout);
        toast.classList.remove('visible');
        setTimeout(function() {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 350);
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    // ============================================================
    // COUNTDOWN TIMER
    // ============================================================

    function initCountdown() {
        var countdownEl = document.getElementById('flashSaleCountdown');
        if (!countdownEl) return;

        var endTimestamp = parseInt(countdownEl.dataset.end, 10) * 1000;
        if (isNaN(endTimestamp)) return;

        var hoursEl   = document.getElementById('countdown-hours');
        var minsEl    = document.getElementById('countdown-minutes');
        var secsEl    = document.getElementById('countdown-seconds');

        if (!hoursEl || !minsEl || !secsEl) return;

        function updateCountdown() {
            var now       = Date.now();
            var remaining = Math.max(0, endTimestamp - now);

            var totalSecs = Math.floor(remaining / 1000);
            var hours     = Math.floor(totalSecs / 3600);
            var minutes   = Math.floor((totalSecs % 3600) / 60);
            var seconds   = totalSecs % 60;

            hoursEl.textContent = String(hours).padStart(2, '0');
            minsEl.textContent  = String(minutes).padStart(2, '0');
            secsEl.textContent  = String(seconds).padStart(2, '0');

            if (remaining <= 0) {
                clearInterval(countdownInterval);
                // Reload to get new countdown from server
                setTimeout(function() { location.reload(); }, 2000);
            }
        }

        updateCountdown();
        var countdownInterval = setInterval(updateCountdown, 1000);
    }

    // ============================================================
    // STICKY HEADER
    // ============================================================

    function initStickyHeader() {
        var header = document.getElementById('masthead');
        if (!header) return;

        var lastScrollY = 0;

        function onScroll() {
            var scrollY = window.scrollY || window.pageYOffset;

            if (scrollY > 80) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            lastScrollY = scrollY;
        }

        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // ============================================================
    // BACK TO TOP
    // ============================================================

    function initBackToTop() {
        var btn = document.getElementById('backToTop');
        if (!btn) return;

        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        }, { passive: true });

        btn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ============================================================
    // MOBILE MENU
    // ============================================================

    function initMobileMenu() {
        var hamburger = document.getElementById('hamburgerMenu');
        var overlay   = document.getElementById('mobileMenuOverlay');
        var closeBtn  = document.getElementById('mobileMenuClose');

        if (!hamburger || !overlay) return;

        function openMenu() {
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            hamburger.setAttribute('aria-expanded', 'true');
        }

        function closeMenu() {
            overlay.classList.remove('active');
            document.body.style.overflow = '';
            hamburger.setAttribute('aria-expanded', 'false');
        }

        hamburger.addEventListener('click', openMenu);

        if (closeBtn) {
            closeBtn.addEventListener('click', closeMenu);
        }

        // Close on overlay click (outside panel)
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeMenu();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMenu();
            }
        });
    }

    // ============================================================
    // SHOP SIDEBAR (MOBILE)
    // ============================================================

    function initMobileSidebar() {
        var openBtn   = document.getElementById('openSidebarBtn');
        var sidebar   = document.getElementById('shopSidebar');
        var closeBtn  = document.getElementById('sidebarClose');

        if (!openBtn || !sidebar) return;

        openBtn.addEventListener('click', function() {
            sidebar.classList.add('mobile-open');
            document.body.style.overflow = 'hidden';
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                sidebar.classList.remove('mobile-open');
                document.body.style.overflow = '';
            });
        }
    }

    // ============================================================
    // AJAX ADD TO CART
    // ============================================================

    function initAddToCart() {
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.js-add-to-cart');
            if (!btn) return;

            e.preventDefault();

            var productId = btn.dataset.productId;
            if (!productId) return;

            // Loading state
            var originalText = btn.innerHTML;
            btn.classList.add('loading');
            btn.innerHTML = '<span style="display:inline-block; width:14px; height:14px; border:2px solid rgba(255,255,255,0.6); border-top-color:#fff; border-radius:50%; animation:spin 0.6s linear infinite; vertical-align:middle; margin-right:4px;"></span> Adding...';
            btn.disabled = true;

            // Add CSS spinner keyframe once
            if (!document.getElementById('spinKeyframe')) {
                var style = document.createElement('style');
                style.id  = 'spinKeyframe';
                style.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
                document.head.appendChild(style);
            }

            // WooCommerce AJAX add to cart
            $.ajax({
                type: 'POST',
                url: typeof temushopData !== 'undefined' ? temushopData.ajaxUrl : '/wp-admin/admin-ajax.php',
                data: {
                    action:     'woocommerce_add_to_cart',
                    product_id: productId,
                    quantity:   1,
                    nonce:      typeof temushopData !== 'undefined' ? temushopData.nonce : ''
                },
                success: function(response) {
                    // Trigger WooCommerce fragment refresh
                    $(document.body).trigger('wc_fragment_refresh');
                    $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash]);

                    // Update cart count in header
                    updateCartCount();

                    // Show toast
                    var msg = typeof temushopData !== 'undefined'
                        ? temushopData.i18n.addedToCart
                        : 'Added to cart!';
                    showToast('🛒 ' + msg, 'success');
                },
                error: function() {
                    showToast('❌ Could not add to cart. Please try again.', 'error');
                },
                complete: function() {
                    btn.classList.remove('loading');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            });
        });
    }

    /**
     * Update cart count badge via AJAX fragments
     */
    function updateCartCount() {
        $.get(typeof temushopData !== 'undefined' ? temushopData.ajaxUrl : '/wp-admin/admin-ajax.php', {
            action: 'woocommerce_get_refreshed_fragments'
        }, function(data) {
            if (data && data.fragments) {
                $.each(data.fragments, function(key, value) {
                    $(key).replaceWith(value);
                });
            }
        });
    }

    // ============================================================
    // WISHLIST TOGGLE
    // ============================================================

    function initWishlist() {
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.wishlist-btn');
            if (!btn || btn.classList.contains('wishlist-btn-full')) return;

            var productId = btn.dataset.productId;
            if (!productId || typeof temushopData === 'undefined') return;

            // Optimistic UI update
            btn.classList.toggle('active');
            var svg = btn.querySelector('svg');
            if (svg) {
                svg.setAttribute('fill', btn.classList.contains('active') ? 'currentColor' : 'none');
            }

            $.post(temushopData.ajaxUrl, {
                action:     'temushop_toggle_wishlist',
                product_id: productId,
                nonce:      temushopData.wishlistNonce
            }, function(response) {
                if (response.success) {
                    var added = response.data.added;
                    var msg   = added
                        ? temushopData.i18n.addedToWishlist
                        : temushopData.i18n.removedWishlist;
                    showToast('♥ ' + msg, added ? 'success' : 'info', 2500);

                    // Sync all wishlist buttons for same product
                    document.querySelectorAll('.wishlist-btn[data-product-id="' + productId + '"]').forEach(function(b) {
                        b.classList.toggle('active', added);
                        var s = b.querySelector('svg');
                        if (s) s.setAttribute('fill', added ? 'currentColor' : 'none');
                    });
                }
            }).fail(function() {
                // Revert on failure
                btn.classList.toggle('active');
                if (svg) {
                    svg.setAttribute('fill', btn.classList.contains('active') ? 'currentColor' : 'none');
                }
                showToast('Could not update wishlist.', 'error');
            });
        });
    }

    // ============================================================
    // LAZY LOADING (IntersectionObserver)
    // ============================================================

    function initLazyLoading() {
        if (!('IntersectionObserver' in window)) return;

        var lazyImages = document.querySelectorAll('img[loading="lazy"]');

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        delete img.dataset.src;
                    }
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '200px 0px',
            threshold:  0.01
        });

        lazyImages.forEach(function(img) {
            observer.observe(img);
        });
    }

    // ============================================================
    // NEWSLETTER FORM
    // ============================================================

    function initNewsletter() {
        var form = document.getElementById('newsletterForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var emailInput = document.getElementById('newsletterEmail');
            var email = emailInput ? emailInput.value.trim() : '';

            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showToast('Please enter a valid email address.', 'error');
                if (emailInput) emailInput.focus();
                return;
            }

            if (typeof temushopData === 'undefined') {
                showToast('Thank you for subscribing!', 'success');
                form.reset();
                return;
            }

            var submitBtn = form.querySelector('button[type="submit"]');
            var originalText = submitBtn ? submitBtn.textContent : '';
            if (submitBtn) {
                submitBtn.textContent = 'Subscribing...';
                submitBtn.disabled = true;
            }

            $.post(temushopData.ajaxUrl, {
                action: 'temushop_newsletter',
                email:  email,
                nonce:  temushopData.nonce
            }, function(response) {
                if (response.success) {
                    showToast('🎉 ' + (response.data.message || 'Thank you for subscribing!'), 'success', 4000);
                    form.reset();
                } else {
                    showToast(response.data.message || 'Subscription failed.', 'error');
                }
            }).fail(function() {
                showToast('Network error. Please try again.', 'error');
            }).always(function() {
                if (submitBtn) {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            });
        });
    }

    // ============================================================
    // PRICE RANGE SLIDER
    // ============================================================

    function initPriceRange() {
        var slider = document.getElementById('priceRangeMax');
        var maxDisplay = document.getElementById('maxPriceDisplay');
        var maxInput   = document.getElementById('maxPriceInput');

        if (!slider) return;

        slider.addEventListener('input', function() {
            var val = slider.value;
            if (maxDisplay) maxDisplay.value = '$' + val;
            if (maxInput)   maxInput.value   = val;
        });

        // Parse input back to slider
        if (maxDisplay) {
            maxDisplay.addEventListener('change', function() {
                var val = parseInt(maxDisplay.value.replace(/[^0-9]/g, ''), 10) || 0;
                slider.value = Math.min(Math.max(val, parseInt(slider.min, 10)), parseInt(slider.max, 10));
                maxDisplay.value = '$' + slider.value;
                if (maxInput) maxInput.value = slider.value;
            });
        }
    }

    // ============================================================
    // PRODUCT CARD HOVER EFFECTS
    // ============================================================

    function initProductCards() {
        // Category bubbles horizontal scroll via arrow keys
        var categoryScroll = document.querySelector('.categories-scroll');
        if (categoryScroll) {
            categoryScroll.addEventListener('wheel', function(e) {
                if (e.deltaY !== 0) {
                    e.preventDefault();
                    categoryScroll.scrollLeft += e.deltaY * 2;
                }
            }, { passive: false });
        }
    }

    // ============================================================
    // HEADER SEARCH AUTOCOMPLETE (basic)
    // ============================================================

    function initSearchInput() {
        var searchInput = document.getElementById('headerSearchInput');
        if (!searchInput) return;

        var debounceTimer;

        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            var query = searchInput.value.trim();

            if (query.length < 2) return;

            debounceTimer = setTimeout(function() {
                // Basic search suggestion via WP REST API
                // Can be expanded with custom endpoint
            }, 300);
        });
    }

    // ============================================================
    // VARIATION SWATCHES (Archive/Product Loop)
    // ============================================================

    function initVariationSwatches() {
        document.addEventListener('click', function(e) {
            var swatch = e.target.closest('.option-swatch');
            if (!swatch) return;

            var attr = swatch.dataset.attribute;
            if (!attr) return;

            var container = swatch.closest('.product-options');
            if (!container) return;

            container.querySelectorAll('.option-swatch[data-attribute="' + attr + '"]').forEach(function(s) {
                s.classList.remove('active');
            });
            swatch.classList.add('active');

            var label = container.querySelector('#selected-' + attr);
            if (label) label.textContent = swatch.dataset.value;
        });
    }

    // ============================================================
    // SMOOTH SCROLL FOR ANCHOR LINKS
    // ============================================================

    function initSmoothScroll() {
        document.addEventListener('click', function(e) {
            var link = e.target.closest('a[href^="#"]');
            if (!link) return;

            var hash = link.getAttribute('href');
            if (hash === '#') return;

            var target = document.querySelector(hash);
            if (!target) return;

            e.preventDefault();
            var headerHeight = document.getElementById('masthead') ? document.getElementById('masthead').offsetHeight : 0;
            var targetTop    = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 16;

            window.scrollTo({ top: targetTop, behavior: 'smooth' });
        });
    }

    // ============================================================
    // MINI CART REFRESH
    // ============================================================

    function initMiniCartRefresh() {
        $(document.body).on('wc_fragments_refreshed added_to_cart removed_from_cart', function() {
            // WooCommerce will handle fragment updates automatically
            // We just need to ensure our cart count is synced
            var countEl = document.querySelector('.cart-count');
            if (countEl) {
                countEl.style.animation = 'none';
                countEl.offsetHeight; // Reflow
                countEl.style.animation = 'pulse 0.4s ease';
            }
        });
    }

    // ============================================================
    // WINDOW RESIZE HANDLER
    // ============================================================

    function initResizeHandler() {
        var mobileFilterBar = document.getElementById('mobileFilterBar');
        if (!mobileFilterBar) return;

        function checkWidth() {
            if (window.innerWidth <= 768) {
                mobileFilterBar.style.display = 'block';
            } else {
                mobileFilterBar.style.display = 'none';
                // Ensure sidebar is shown on desktop
                var sidebar = document.getElementById('shopSidebar');
                if (sidebar) {
                    sidebar.classList.remove('mobile-open');
                    document.body.style.overflow = '';
                }
            }
        }

        checkWidth();
        window.addEventListener('resize', debounce(checkWidth, 150));
    }

    function debounce(fn, delay) {
        var timer;
        return function() {
            clearTimeout(timer);
            timer = setTimeout(fn, delay);
        };
    }

    // ============================================================
    // GALLERY THUMB INIT (backup for inline script)
    // ============================================================

    function initGallery() {
        var thumbs  = document.querySelectorAll('.gallery-thumb');
        var mainImg = document.getElementById('mainProductImage');

        if (!thumbs.length || !mainImg) return;

        thumbs.forEach(function(thumb) {
            thumb.addEventListener('click', function() {
                thumbs.forEach(function(t) { t.classList.remove('active'); });
                thumb.classList.add('active');
                mainImg.src = thumb.dataset.full;
            });
        });
    }

    // ============================================================
    // CHECKOUT COUPON
    // ============================================================

    function initCheckoutCoupon() {
        var applyBtn = document.getElementById('checkout_apply_coupon');
        var couponInput = document.getElementById('checkout_coupon_code');

        if (!applyBtn || !couponInput) return;

        applyBtn.addEventListener('click', function() {
            var code = couponInput.value.trim();
            if (!code) {
                showToast('Please enter a coupon code.', 'error');
                return;
            }

            $.post(typeof temushopData !== 'undefined' ? temushopData.ajaxUrl : '/wp-admin/admin-ajax.php', {
                action:      'woocommerce_apply_coupon',
                coupon_code: code,
                security:    typeof wc_checkout_params !== 'undefined' ? wc_checkout_params.apply_coupon_nonce : ''
            }, function(response) {
                if (response) {
                    showToast(response, 'success');
                    $(document.body).trigger('update_checkout');
                }
            });
        });
    }

    // ============================================================
    // PRODUCT CARD QUICK VIEW HOVER
    // ============================================================

    function initQuickViewHover() {
        document.querySelectorAll('.product-card').forEach(function(card) {
            var quickView = card.querySelector('.product-quick-view');
            if (!quickView) return;

            card.addEventListener('mouseenter', function() {
                quickView.style.opacity = '1';
                quickView.style.pointerEvents = 'all';
            });

            card.addEventListener('mouseleave', function() {
                quickView.style.opacity = '0';
                quickView.style.pointerEvents = 'none';
            });
        });
    }

    // ============================================================
    // CART QTY CONTROLS (for cart page)
    // ============================================================

    function initCartQtyControls() {
        document.querySelectorAll('.cart-qty-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var action = btn.dataset.action;
                var input  = btn.parentElement.querySelector('.cart-qty-input');
                if (!input) return;

                var val = parseInt(input.value, 10) || 1;
                if (action === 'increase') {
                    var max = parseInt(input.max, 10) || 9999;
                    if (val < max) input.value = val + 1;
                } else if (action === 'decrease') {
                    if (val > 1) input.value = val - 1;
                }
            });
        });
    }

    // ============================================================
    // INITIALIZE ALL MODULES
    // ============================================================

    document.addEventListener('DOMContentLoaded', function() {
        initCountdown();
        initStickyHeader();
        initBackToTop();
        initMobileMenu();
        initMobileSidebar();
        initLazyLoading();
        initNewsletter();
        initPriceRange();
        initProductCards();
        initSearchInput();
        initVariationSwatches();
        initSmoothScroll();
        initResizeHandler();
        initGallery();
        initQuickViewHover();
        initCartQtyControls();

        // jQuery-dependent inits
        if (typeof $ !== 'undefined') {
            initAddToCart();
            initWishlist();
            initMiniCartRefresh();
            initCheckoutCoupon();
        }
    });

    // Also init when WooCommerce updates fragments
    $(document).on('wc_fragments_loaded wc_fragments_refreshed', function() {
        initQuickViewHover();
    });

})(jQuery);
