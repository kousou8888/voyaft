// assets/js/geometric-bg.js

document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('geometric-bg');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let width, height;
    let particles = [];

    // 設定
    const particleCount = 60; // 点の数（増やすとウジャウジャ感が増します）
    const connectionDistance = 150; // 線を結ぶ距離
    const mouseDistance = 200; // マウスに反応する距離

    // マウス位置
    let mouse = { x: null, y: null };

    // リサイズ対応
    function resize() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    }
    window.addEventListener('resize', resize);
    resize();

    // マウス追従
    window.addEventListener('mousemove', (e) => {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
    });
    window.addEventListener('mouseleave', () => {
        mouse.x = null;
        mouse.y = null;
    });

    // パーティクルクラス
    class Particle {
        constructor() {
            this.x = Math.random() * width;
            this.y = Math.random() * height;
            // 移動速度（ランダム）
            this.vx = (Math.random() - 0.5) * 1.5;
            this.vy = (Math.random() - 0.5) * 1.5;
            // 点の大きさ
            this.size = Math.random() * 2 + 1;
        }

        update() {
            this.x += this.vx;
            this.y += this.vy;

            // 画面端で跳ね返る
            if (this.x < 0 || this.x > width) this.vx *= -1;
            if (this.y < 0 || this.y > height) this.vy *= -1;

            // マウスが近くにあると避ける（インタラクティブ性）
            if (mouse.x != null) {
                let dx = mouse.x - this.x;
                let dy = mouse.y - this.y;
                let distance = Math.sqrt(dx * dx + dy * dy);
                if (distance < mouseDistance) {
                    const forceDirectionX = dx / distance;
                    const forceDirectionY = dy / distance;
                    const force = (mouseDistance - distance) / mouseDistance;
                    // 少し反発させる
                    const directionX = forceDirectionX * force * 2;
                    const directionY = forceDirectionY * force * 2;
                    this.x -= directionX;
                    this.y -= directionY;
                }
            }
        }

        draw() {
            ctx.fillStyle = 'rgba(0, 255, 255, 0.5)'; // 点の色
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    // 初期化
    function init() {
        particles = [];
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }
    }

    // アニメーションループ
    function animate() {
        ctx.clearRect(0, 0, width, height);
        
        // パーティクルの更新と描画
        for (let i = 0; i < particles.length; i++) {
            particles[i].update();
            particles[i].draw();

            // 線を結ぶ処理（ウジャウジャの本体）
            for (let j = i; j < particles.length; j++) {
                let dx = particles[i].x - particles[j].x;
                let dy = particles[i].y - particles[j].y;
                let distance = Math.sqrt(dx * dx + dy * dy);

                if (distance < connectionDistance) {
                    // 距離が近いほど濃く、遠いほど薄く
                    let opacity = 1 - (distance / connectionDistance);
                    ctx.strokeStyle = 'rgba(0, 255, 255, ' + (opacity * 0.15) + ')'; // 線の色（薄く）
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(animate);
    }

    init();
    animate();
});