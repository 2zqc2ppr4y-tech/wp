// 春光食品官网 - 主要交互脚本

(function() {
    'use strict';

    // ===== 滚动时导航栏阴影 =====
    var header = document.getElementById('cgHeader');
    var toTop  = document.getElementById('cgToTop');

    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            if (header) header.classList.add('scrolled');
        } else {
            if (header) header.classList.remove('scrolled');
        }
        if (window.scrollY > 400) {
            if (toTop) toTop.classList.add('visible');
        } else {
            if (toTop) toTop.classList.remove('visible');
        }
    });

    // ===== 返回顶部 =====
    window.scrollToTop = function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // ===== Banner 轮播 =====
    var bannerTrack = document.getElementById('bannerTrack');
    var bannerDots  = document.querySelectorAll('.banner-dot');
    var bannerSlides = document.querySelectorAll('.banner-slide');
    var currentBanner = 0;
    var bannerTotal = bannerSlides.length;
    var bannerTimer;

    function goToBanner(index) {
        if (bannerTotal === 0) return;
        currentBanner = (index + bannerTotal) % bannerTotal;
        if (bannerTrack) {
            bannerTrack.style.transform = 'translateX(-' + (currentBanner * 100) + '%)';
        }
        bannerDots.forEach(function(d, i) {
            d.classList.toggle('active', i === currentBanner);
        });
    }

    window.bannerPrev = function() {
        clearInterval(bannerTimer);
        goToBanner(currentBanner - 1);
        startBannerAuto();
    };
    window.bannerNext = function() {
        clearInterval(bannerTimer);
        goToBanner(currentBanner + 1);
        startBannerAuto();
    };
    window.goToBannerDot = function(index) {
        clearInterval(bannerTimer);
        goToBanner(index);
        startBannerAuto();
    };

    function startBannerAuto() {
        bannerTimer = setInterval(function() {
            goToBanner(currentBanner + 1);
        }, 4500);
    }

    if (bannerTotal > 0) {
        goToBanner(0);
        startBannerAuto();
    }

    // ===== 产品轮播 =====
    var productTrack = document.getElementById('productTrack');
    var productDots  = document.querySelectorAll('.product-dot');
    var productSlides = document.querySelectorAll('.product-slide');
    var currentProduct = 0;
    var productTotal = productSlides.length;

    function goToProduct(index) {
        if (productTotal === 0) return;
        currentProduct = (index + productTotal) % productTotal;
        if (productTrack) {
            productTrack.style.transform = 'translateX(-' + (currentProduct * 100) + '%)';
        }
        productDots.forEach(function(d, i) {
            d.classList.toggle('active', i === currentProduct);
        });
    }

    window.productPrev = function() { goToProduct(currentProduct - 1); };
    window.productNext = function() { goToProduct(currentProduct + 1); };
    window.goToProductDot = function(index) { goToProduct(index); };

    if (productTotal > 0) { goToProduct(0); }

    // ===== 视频弹窗 =====
    var videoModal = document.getElementById('videoModal');
    var videoEl    = document.getElementById('cgVideo');

    window.openVideo = function() {
        if (videoModal) {
            videoModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    };
    window.closeVideo = function() {
        if (videoModal) {
            videoModal.classList.remove('active');
            document.body.style.overflow = '';
            if (videoEl) { videoEl.pause(); videoEl.currentTime = 0; }
        }
    };

    if (videoModal) {
        videoModal.addEventListener('click', function(e) {
            if (e.target === videoModal) closeVideo();
        });
    }

    // ===== 移动端导航菜单 =====
    var mobileBtn = document.getElementById('mobileMenuBtn');
    var mobileNav = document.getElementById('mobileNav');
    if (mobileBtn && mobileNav) {
        mobileBtn.addEventListener('click', function() {
            mobileNav.classList.toggle('open');
        });
        document.addEventListener('click', function(e) {
            if (!mobileBtn.contains(e.target) && !mobileNav.contains(e.target)) {
                mobileNav.classList.remove('open');
            }
        });
    }

})();
