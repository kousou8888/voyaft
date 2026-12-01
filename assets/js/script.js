document.addEventListener('DOMContentLoaded', () => {

    // ==========================================
    // 1. カスタムカーソル (Custom Cursor)
    // ==========================================
    const cursor = document.getElementById("cursor");
    const follower = document.getElementById("cursor-follower");
    
    // カーソルが存在する場合のみ実行
    if (cursor && follower) {
        // マウスの動きに合わせて位置を更新
        document.addEventListener("mousemove", (e) => {
            // 中心に合わせるためのオフセット計算（CSSでtranslateしている場合は座標そのまま）
            cursor.style.left = e.clientX + "px";
            cursor.style.top = e.clientY + "px";
            
            // フォロワー（遅れてついてくる円）
            // CSSの transition で遅延効果を出しています
            follower.style.left = e.clientX + "px";
            follower.style.top = e.clientY + "px";
        });

        // ホバー時にカーソルを大きくする対象の要素
        const hoverTargets = document.querySelectorAll("a, button, .category-card, .swiper-button-next, .swiper-button-prev, input, textarea");

        hoverTargets.forEach((target) => {
            target.addEventListener("mouseenter", () => {
                follower.classList.add("active");
            });
            target.addEventListener("mouseleave", () => {
                follower.classList.remove("active");
            });
        });
    }

    const darkSelectors = '.header, .footer, .dark-bg, .blog-hero, .detail-hero, .blog-filter-section, .post-navigation';
    const darkElements = document.querySelectorAll(darkSelectors);

    darkElements.forEach((el) => {
        el.addEventListener("mouseenter", () => {
            cursor.classList.add("on-dark");
            follower.classList.add("on-dark");
        });
        el.addEventListener("mouseleave", () => {
            cursor.classList.remove("on-dark");
            follower.classList.remove("on-dark");
        });
    });

    // ==========================================
    // 2. ハンバーガーメニュー (Hamburger Menu)
    // ==========================================
    const hamburger = document.getElementById('hamburger');
    const nav = document.getElementById('nav');
    
    if (hamburger && nav) {
        // ハンバーガーボタンクリック
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            nav.classList.toggle('active');
        });

        // メニュー内のリンクをクリックしたら閉じる
        const navLinks = nav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                nav.classList.remove('active');
            });
        });
    }

    // ==========================================
    // 3. スクロール連動アニメーション (Scroll Reveal)
    // ==========================================
    const fadeElements = document.querySelectorAll('.js-fade');
    
    if (fadeElements.length > 0) {
        const observerOptions = {
            root: null,      // ビューポートを基準
            rootMargin: "0px",
            threshold: 0.15  // 15%が見えたら発火
        };

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    obs.unobserve(entry.target); // 一度表示したら監視終了
                }
            });
        }, observerOptions);

        fadeElements.forEach(el => observer.observe(el));
    }

    // ==========================================
    // 4. Works カルーセル (Swiper) 初期化
    // ==========================================
    // ページ内に .mySwiper がある場合のみ実行
    const swiperElements = document.querySelectorAll('.mySwiper');
    
    if (swiperElements.length > 0 && typeof Swiper !== 'undefined') {
        swiperElements.forEach(element => {
            new Swiper(element, {
                // 基本設定
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                speed: 600, // スライド速度

                // ★重要: 非表示状態から表示された時に再計算する設定
                observer: true,
                observeParents: true,

                // ページネーション
                pagination: {
                    el: element.querySelector('.swiper-pagination'),
                    clickable: true,
                },

                // ナビゲーション矢印 (その要素内の矢印を探す)
                navigation: {
                    nextEl: element.querySelector('.swiper-button-next'),
                    prevEl: element.querySelector('.swiper-button-prev'),
                },

                // レスポンシブ
                breakpoints: {
                    768: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    },
                },
            });
        });
    }

    // ==========================================
    // 5. Works カテゴリ切り替え (Tab Switching)
    // ==========================================
    const categoryCards = document.querySelectorAll('.category-card');
    const swipers = document.querySelectorAll('.works-display-area .swiper');

    if (categoryCards.length > 0 && swipers.length > 0) {
        
        // 切り替え関数
        const switchCategory = (targetKey) => {
            // 1. 全てのスワイパーを隠す
            swipers.forEach(sw => {
                sw.classList.add('hidden-swiper');
            });

            // 2. ターゲットのスワイパーだけ表示
            // ID生成ルール: data-target + "-swiper" (例: web-swiper)
            const targetSwiper = document.getElementById(targetKey + '-swiper');
            if (targetSwiper) {
                targetSwiper.classList.remove('hidden-swiper');
            }
        };

        // イベント設定
        categoryCards.forEach(card => {
            const targetKey = card.getAttribute('data-target');

            // PC用: ホバーで切り替え
            card.addEventListener('mouseenter', () => {
                // カードの見た目をアクティブに
                categoryCards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                
                // コンテンツ切り替え
                switchCategory(targetKey);
            });

            // スマホ/タブレット用: クリック（タップ）でも切り替え
            card.addEventListener('click', () => {
                categoryCards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                switchCategory(targetKey);
            });
        });
    }
});