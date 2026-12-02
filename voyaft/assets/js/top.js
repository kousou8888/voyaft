// assets/js/top.js
document.addEventListener("DOMContentLoaded", (event) => {
    
    // Hero Swiper Initialization (if slideshow is active)
    if (typeof Swiper !== 'undefined' && document.querySelector('.heroSwiper')) {
        const heroSwiper = new Swiper('.heroSwiper', {
            effect: 'fade',
            speed: 2000,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            allowTouchMove: false,
        });
    }
    
    // GSAP Animations
    if (typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Hero Light Mode Animation
        const tl = gsap.timeline({delay: 0.2});
        tl.from(".hl-pre", {y: 20, opacity: 0, duration: 1, ease: "power2.out"})
          .from(".hl-main", {y: 30, opacity: 0, duration: 1.5, ease: "power3.out"}, "-=0.8")
          .from(".hl-desc", {y: 20, opacity: 0, duration: 1, ease: "power2.out"}, "-=1")
          .from(".hl-scroll", {opacity: 0, duration: 1}, "-=0.5");

        // ScrollTrigger for other sections
        gsap.utils.toArray('.section').forEach(section => {
            gsap.fromTo(section, 
                { y: 50, opacity: 0 }, 
                {
                    y: 0, 
                    opacity: 1, 
                    duration: 1, 
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: section,
                        start: "top 80%", 
                        toggleActions: "play none none none"
                    }
                }
            );
        });
    }
});
