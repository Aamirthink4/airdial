document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit to ensure Swiper is fully initialized
    // setTimeout(function() {
    //     const swiperEl = document.querySelector('.swiper');
    //     if (!swiperEl || !swiperEl.swiper) {
    //         console.error('Swiper element not found or not initialized');
    //         return;
    //     }

    //     const swiper = swiperEl.swiper;
        
    //     // Initialize autoplay if not already started
    //     if (swiper.autoplay && !swiper.autoplay.running) {
    //         swiper.autoplay.start();
    //     }

    //     // Add hover effect to slides
    //     const slides = document.querySelectorAll('.swiper-slide');
    //     slides.forEach(slide => {
    //         slide.addEventListener('mouseenter', function() {
    //             this.style.transform = 'scale(1.02)';
    //             this.style.transition = 'transform 0.3s ease';
    //             if (swiper.autoplay && swiper.autoplay.running) {
    //                 swiper.autoplay.stop();
    //             }
    //         });
            
    //         slide.addEventListener('mouseleave', function() {
    //             this.style.transform = 'scale(1)';
    //             if (swiper.autoplay && !swiper.autoplay.running) {
    //                 swiper.autoplay.start();
    //             }
    //         });
    //     });

    //     // Handle mouse enter/leave on the main container
    //     swiperEl.addEventListener('mouseenter', () => {
    //         if (swiper.autoplay && swiper.autoplay.running) {
    //             swiper.autoplay.stop();
    //         }
    //     });

    //     swiperEl.addEventListener('mouseleave', () => {
    //         if (swiper.autoplay && !swiper.autoplay.running) {
    //             swiper.autoplay.start();
    //         }
    //     });
    // }, 500); // Short delay to ensure Swiper is initialized
});