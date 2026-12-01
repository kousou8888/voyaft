// assets/js/scroll-anim.js

document.addEventListener("DOMContentLoaded", function() {
    const targets = document.querySelectorAll('.scroll-reveal');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, {
        root: null,
        rootMargin: "0px",
        threshold: 0.1 // 10%見えたら発火
    });

    targets.forEach(target => {
        observer.observe(target);
    });
});


/* --- Scroll Indicator Fade Out --- */
document.addEventListener('DOMContentLoaded', () => {
    const scrollIndicator = document.querySelector('.scroll-indicator');
    
    if (scrollIndicator) {
        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;
            
            // 50px以上スクロールしたら消す（数値は好みで調整可）
            if (scrollY > 50) {
                scrollIndicator.classList.add('fade-out');
            } else {
                // トップに戻ったら再表示させる
                scrollIndicator.classList.remove('fade-out');
            }
        });
    }
});