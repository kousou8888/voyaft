document.addEventListener("DOMContentLoaded", () => {
    const scene = document.querySelector('.carousel-scene');
    const ring = document.getElementById('carouselRing');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    if (!ring) return;

    // --- 1. アイテム複製と配置 ---
    let items = Array.from(ring.querySelectorAll('.carousel-item'));
    const minItems = 12;

    if (items.length > 0) {
        let count = items.length;
        let i = 0;
        while (count < minItems) {
            const original = items[i % items.length];
            const clone = original.cloneNode(true);
            ring.appendChild(clone);
            count++;
            i++;
        }
        items = Array.from(ring.querySelectorAll('.carousel-item'));
    }

    const total = items.length;
    const isMobile = window.innerWidth < 768;
    // CSSと合わせた幅設定
    const cardWidth = isMobile ? 180 : 250; 
    const gap = isMobile ? 15 : 30;

    let radius = Math.round(((cardWidth + gap) * total) / (2 * Math.PI));
    const minRadius = isMobile ? 200 : 300;
    if (radius < minRadius) radius = minRadius;

    items.forEach((item, index) => {
        const angle = (360 / total) * index;
        item.style.transform = `rotateY(${angle}deg) translateZ(${radius}px)`;
    });


    // --- 2. 回転制御 (ドラッグ & 慣性) ---
    let currentAngle = 0;
    let targetAngle = 0;
    let isDragging = false;
    let startX = 0;
    let lastX = 0;

    const sensitivity = 0.5;
    const lerpFactor = 0.1;

    function animate() {
        currentAngle += (targetAngle - currentAngle) * lerpFactor;
        ring.style.transform = `rotateY(${currentAngle}deg)`;
        requestAnimationFrame(animate);
    }
    animate();


    // --- 3. イベントリスナー (PC: Mouse) ---

    scene.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.clientX;
        lastX = e.clientX;
        scene.style.cursor = 'grabbing';
        
        // ★修正ポイント: ブラウザ標準のドラッグ動作をキャンセルし、
        // mouseupイベントが確実に発火するようにする
        e.preventDefault(); 
    });

    window.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        e.preventDefault();
        
        const x = e.clientX;
        const delta = (x - lastX) * sensitivity;
        targetAngle += delta;
        lastX = x;
    });

    // ドラッグ解除処理
    const stopDragging = () => {
        isDragging = false;
        scene.style.cursor = 'grab';
    };

    window.addEventListener('mouseup', stopDragging);
    
    // ★追加: マウスがウィンドウ外に出た場合もドラッグ解除する
    window.addEventListener('mouseleave', stopDragging);


    // --- 4. イベントリスナー (Mobile: Touch) ---

    scene.addEventListener('touchstart', (e) => {
        isDragging = true;
        startX = e.touches[0].clientX;
        lastX = e.touches[0].clientX;
        // スマホでのスクロール干渉を防ぐ場合は e.preventDefault() を検討
    }, { passive: false });

    window.addEventListener('touchmove', (e) => {
        if (!isDragging) return;
        const x = e.touches[0].clientX;
        const delta = (x - lastX) * sensitivity;
        targetAngle += delta;
        lastX = x;
    }, { passive: false });

    window.addEventListener('touchend', () => {
        isDragging = false;
    });


    // --- 5. 矢印ボタン操作 ---
    const stepAngle = 360 / total; 

    prevBtn.addEventListener('click', () => {
        targetAngle += stepAngle;
    });

    nextBtn.addEventListener('click', () => {
        targetAngle -= stepAngle;
    });


    // --- 6. 誤クリック防止 ---
    const links = document.querySelectorAll('.carousel-card-inner');
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            // 少しでもドラッグしていたらクリックを無効化
            if (Math.abs(lastX - startX) > 5) {
                e.preventDefault();
            }
        });
        
        // ★追加: リンク内の画像自体のドラッグを禁止
        const img = link.querySelector('img');
        if(img) {
            img.addEventListener('dragstart', (e) => e.preventDefault());
        }
    });
});