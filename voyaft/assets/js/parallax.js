// assets/js/parallax.js

document.addEventListener('scroll', function() {
    const scrollY = window.pageYOffset;

    // data-speed 属性を持つ要素すべてに対して処理
    const parallaxElements = document.querySelectorAll('[data-speed]');
    
    parallaxElements.forEach(el => {
        // HTMLで設定した速度を取得（例: 0.1 ならスクロール量の10%だけ動く）
        const speed = el.getAttribute('data-speed');
        
        // Y軸方向にずらす
        el.style.transform = `translateY(${scrollY * speed}px)`;
    });
});