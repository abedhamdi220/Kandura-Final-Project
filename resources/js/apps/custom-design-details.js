// هذا الملف يحتوي على منطق الجافاسكربت الخاص بالسلايدر
// المسار المقترح: resources/js/apps/custom-design-details.js

document.addEventListener('DOMContentLoaded', function() {
    const mainSliderEl = document.getElementById('design-media-slider');
    const thumbnailSliderEl = document.getElementById('design-media-thumbnails');

    if (mainSliderEl && thumbnailSliderEl) {
        const mainSlider = new Splide(mainSliderEl, {
            type: 'fade',
            heightRatio: 0.6,
            pagination: false,
            arrows: true,
            cover: true,
            lazyLoad: 'sequential',
        });

        const thumbnailSlider = new Splide(thumbnailSliderEl, {
            rewind: true,
            fixedWidth: 80,
            fixedHeight: 60,
            isLoop: true,
            gap: 10,
            pagination: false,
            cover: true,
            isNavigation: true,
            focus: 'center',
            arrows: false, 
        });

        mainSlider.sync(thumbnailSlider);
        mainSlider.mount();
        thumbnailSlider.mount();
    }

    if (typeof GLightbox !== 'undefined') {
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
        });
    }
});