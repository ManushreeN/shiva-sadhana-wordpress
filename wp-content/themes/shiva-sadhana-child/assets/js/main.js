/**
 * Shiva Sadhana — Global Navigation, Mobile Drawer, Coupon Copy & Smooth CTA Preselection
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var header = document.getElementById('ss-site-header');
        var mobileToggle = document.getElementById('ss-mobile-toggle');
        var mobileDrawer = document.getElementById('ss-mobile-drawer');
        var mobileClose = document.getElementById('ss-mobile-close');
        var mobileBackdrop = document.getElementById('ss-mobile-backdrop');

        // Sticky header shadow on scroll
        if (header) {
            var onScroll = function () {
                if (window.scrollY > 20) {
                    header.classList.add('is-scrolled');
                } else {
                    header.classList.remove('is-scrolled');
                }
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        // Mobile Drawer
        function openDrawer() {
            if (!mobileDrawer) return;
            mobileDrawer.classList.add('is-open');
            mobileDrawer.setAttribute('aria-hidden', 'false');
            if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            if (mobileClose) mobileClose.focus();
        }

        function closeDrawer() {
            if (!mobileDrawer) return;
            mobileDrawer.classList.remove('is-open');
            mobileDrawer.setAttribute('aria-hidden', 'true');
            if (mobileToggle) {
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileToggle.focus();
            }
            document.body.style.overflow = '';
        }

        if (mobileToggle && mobileDrawer) {
            mobileToggle.addEventListener('click', openDrawer);
        }
        if (mobileClose) {
            mobileClose.addEventListener('click', closeDrawer);
        }
        if (mobileBackdrop) {
            mobileBackdrop.addEventListener('click', closeDrawer);
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && mobileDrawer && mobileDrawer.classList.contains('is-open')) {
                closeDrawer();
            }
        });

        // Promo Bar Coupon Copy CTA
        var promoBtn = document.querySelector('[data-copy-coupon]');
        if (promoBtn) {
            promoBtn.addEventListener('click', function () {
                var code = promoBtn.getAttribute('data-copy-coupon') || 'SHIVA10';
                var statusEl = document.getElementById('ss-promo-copied-msg');

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code).then(function () {
                        if (statusEl) {
                            statusEl.textContent = 'Copied ' + code + '!';
                            setTimeout(function () {
                                statusEl.textContent = '';
                            }, 3000);
                        }
                    });
                } else if (statusEl) {
                    statusEl.textContent = 'Use code: ' + code;
                }
            });
        }

        // Preselect target dropdown / input when clicking card CTAs (Product, Package, Room)
        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-ss-select-target]');
            if (!trigger) return;

            var targetSelector = trigger.getAttribute('data-ss-select-target');
            var value = trigger.getAttribute('data-ss-select-value') || '';
            var targetEl = document.querySelector(targetSelector);

            if (targetEl) {
                targetEl.value = value;
                targetEl.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
})();
