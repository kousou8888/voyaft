// assets/js/about-scroll.js

document.addEventListener("DOMContentLoaded", () => {
    
    // 要素取得
    const stickySection = document.querySelector('.concept-scroll-container');
    const axisLine = document.querySelector('.axis-line');
    const centerSymbol = document.querySelector('.center-symbol');
    const cBlocks = document.querySelectorAll('.c-block');
    const nameOrigin = document.querySelector('.concept-name-origin');

    if (!stickySection || !axisLine) return;

    // スクロールイベント
    window.addEventListener('scroll', () => {
        // stickySection全体の位置
        const rect = stickySection.getBoundingClientRect();
        
        // セクション全体の移動可能距離（全体の高さ - 画面の高さ）
        // 例: 300vh - 100vh = 200vh 分スクロールできる
        const scrollableDistance = stickySection.offsetHeight - window.innerHeight;

        // 現在どれだけスクロールしたか
        // rect.top は「画面上端からの距離」なので、
        // これが 0 になった時が開始、マイナスになるほど進んでいる状態
        const scrolled = -rect.top;

        // 進捗率 (0.0 ～ 1.0)
        let progress = 0;
        if (scrollableDistance > 0) {
            progress = scrolled / scrollableDistance;
        }

        // 範囲制限
        if (progress < 0) progress = 0;
        if (progress > 1) progress = 1;

        // --- アニメーション制御 ---

        // 1. 線の長さ (0% -> 100%)
        // 少し早めに伸ばしきる (progress * 1.1)
        let lineLimit = progress * 1.2;
        if (lineLimit > 1) lineLimit = 1;
        axisLine.style.height = `${lineLimit * 100}%`;

        // 2. 中央「Y」の点灯 (開始直後 5% で点灯)
        if (progress > 0.05) {
            centerSymbol.classList.add('active');
        } else {
            centerSymbol.classList.remove('active');
        }

        // 3. 左右テキスト表示 (20% ～)
        if (progress > 0.2) {
            cBlocks.forEach(block => block.classList.add('visible'));
        } else {
            cBlocks.forEach(block => block.classList.remove('visible'));
        }

        // 4. ブランド名表示 (70% ～)
        if (progress > 0.7) {
            nameOrigin.classList.add('visible');
        } else {
            nameOrigin.classList.remove('visible');
        }
    });

    // 下部のテキストハイライト機能
    const highlightTexts = document.querySelectorAll('.highlight-text');
    if (highlightTexts.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { rootMargin: '-20% 0px -20% 0px' }); // 画面中央付近で反応

        highlightTexts.forEach(text => observer.observe(text));
    }
});