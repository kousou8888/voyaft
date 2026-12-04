<?php
// includes/footer.php
$is_home = !empty($is_home_page);
?>
    <footer class="footer <?php echo $is_home ? 'vh-footer' : ''; ?>">
        <div class="container">
            <div class="footer-grid">

                <div class="footer-brand">
                    <h2 class="footer-logo">
                        <a href="index.php">
                            <img src="assets/images/base/logo.png" alt="VOYAFT" style="height: 38px; width: auto;">
                        </a>
                    </h2>
                    <p class="footer-desc">
                        AI × Web Engineering Studio.<br>
                        AIとWeb技術で、ビジネスが自走する仕組みを設計・実装します。
                    </p>
                </div>

                <div class="footer-nav">
                    <h3 class="footer-title">Menu</h3>
                    <ul>
                        <li><a href="index.php#capabilities">Capabilities（できること）</a></li>
                        <li><a href="index.php#lab">Live Demo（体験デモ）</a></li>
                        <li><a href="index.php#ai-workflow">AI Workflow（AI活用）</a></li>
                        <li><a href="about.php">About</a></li>
                    </ul>
                </div>

                <div class="footer-nav">
                    <h3 class="footer-title">Contents</h3>
                    <ul>
                        <li><a href="works.php">Works（事例一覧）</a></li>
                        <li><a href="blog.php">Insights（ブログ）</a></li>
                        <li><a href="demo-chat.php">AI Chat Demo</a></li>
                        <li><a href="contact.php">Contact（無料相談）</a></li>
                    </ul>
                </div>

                <div class="footer-nav external-nav">
                    <h3 class="footer-title">Other Project</h3>
                    <ul>
                        <li>
                            <a href="https://travel.voyaft.com/" target="_blank" rel="noopener" class="travel-link">
                                <i class="fas fa-plane-departure"></i> Travel Blog
                                <span class="sub-text">旅と写真の記録（別サイト）</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> VOYAFT All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <?php if (!$is_home): ?>
        <script src="./assets/js/script.js"></script>
    <?php else: ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // モバイルメニュー開閉
                var hamburger = document.getElementById('hamburger');
                var nav = document.getElementById('nav');
                var header = document.getElementById('siteHeader');

                if (hamburger && nav) {
                    hamburger.addEventListener('click', function() {
                        hamburger.classList.toggle('active');
                        nav.classList.toggle('active');
                    });
                    nav.querySelectorAll('a').forEach(function(link) {
                        link.addEventListener('click', function() {
                            hamburger.classList.remove('active');
                            nav.classList.remove('active');
                        });
                    });
                }

                // スクロール時のヘッダー状態切替
                function onScroll() {
                    if (!header) return;
                    if (window.scrollY > 40) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                }
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();

                // ヒーロー背景スライドショー（Swiper）
                if (document.querySelector('.heroSwiper') && typeof Swiper !== 'undefined') {
                    new Swiper('.heroSwiper', {
                        loop: true,
                        effect: 'fade',
                        autoplay: { delay: 4500, disableOnInteraction: false },
                        speed: 1200
                    });
                }

                // Works カテゴリフィルター
                var filterBtns = document.querySelectorAll('.vh-filter-btn');
                var workCards = document.querySelectorAll('.vh-work-card');
                filterBtns.forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        var target = btn.getAttribute('data-filter');
                        filterBtns.forEach(function(b) { b.classList.remove('active'); });
                        btn.classList.add('active');

                        workCards.forEach(function(card) {
                            var group = card.getAttribute('data-group');
                            if (target === 'all' || group === target) {
                                card.style.display = '';
                            } else {
                                card.style.display = 'none';
                            }
                        });
                    });
                });

                // スクロールフェードイン（IntersectionObserver）
                var revealTargets = document.querySelectorAll('.vh-reveal');
                if ('IntersectionObserver' in window) {
                    var io = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                io.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12 });
                    revealTargets.forEach(function(el) { io.observe(el); });
                } else {
                    revealTargets.forEach(function(el) { el.classList.add('is-visible'); });
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>
