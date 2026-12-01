<?php
// travel/about.php
mb_internal_encoding("UTF-8");
$page_title = 'About Us';
include 'includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.5.0/css/flag-icon.min.css">

<header class="hero-slider sub_pages">
    <div class="hero-item active">
            <img src="assets/images/about/about_bg_1.jpg" alt="Hero Image">
    </div>                  
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-title">
            <h1>About Me</h1>
            <p class="hero-subtitle">Wayfarer × Hirotaka = WAYFAHIRO</p>
        </div>
    </div>
</header>

<section class="about-profile" style="overflow-x:hidden;">
    <div class="container scroll-fade">
        <div class="profile-wrapper">
            <div class="profile-image">
                <img src="assets/images/about/about_me.png" alt="Profile">
            </div>
            <div class="profile-bio">
                <h2>Hi, I'm Hirotaka.</h2>
                <p>
                    Wayfarer（旅人）× Hirotaka。 <br>
                    コロナ禍明けのシンガポール一人旅をきっかけに、海外の魅力に憑りつかれた元・インドア派トラベラー。
                </p>
                <p>
                    「百聞は一見に如かず」と言うけれど、その場の空気、匂い、圧倒的なスケール感だけは、実際に足を運ばなければ決して味わえません。
                </p>
                <p>
                    当サイトでは、私が現地で切り取った写真と体験記を通して、リアルな海外の魅力をお届けします。<br>
                    一人旅に憧れている人も、まだその選択肢がない人も。このサイトが、あなたの次の「目的地」を見つけるきっかけになれば嬉しいです。
                </p>
                <img src="https://upload.wikimedia.org/wikipedia/commons/e/e4/Signature_sample.svg" alt="signature" class="signature-img" style="opacity:0.6; width:150px; margin-top:20px;">
            </div>
        </div>
    </div>
</section>

<section class="about-content" style="background:var(--bg-color);">
    
    <div class="content-block">
        <div class="block-image scroll-fade-left">
            <img src="https://source.unsplash.com/800x600/?van,camping" alt="Van Life">
        </div>
        <div class="block-text scroll-fade-right">
            <h3>How It Started</h3>
            <p>
                すべては一枚の地図から始まりました。決められたルートを外れ、ガイドブックに載っていない場所へ行こうと決めたあの日。
                古いバンに荷物を詰め込み、私たちは走り出しました。
            </p>
        </div>
    </div>

    <div class="parallax-break">
        <div class="parallax-bg" style="background-image: url('assets/images/about/about_bg_2.jpg');"></div>
        
        <div class="break-content scroll-fade">
            <blockquote>
                "The journey not the arrival matters."
                <cite>- T.S. Eliot</cite>
            </blockquote>
        </div>
    </div>

    <div class="content-block reverse">
        <div class="block-image scroll-fade-right">
            <img src="https://source.unsplash.com/800x600/?camera,photographer" alt="Photography">
        </div>
        <div class="block-text scroll-fade-left">
            <h3>Our Philosophy</h3>
            <p>
                「撮ることは、見つめること」<br>
                ファインダーを通すと、世界はもっと鮮やかに見えます。朝の光、市場の喧騒、現地の人々の笑顔。
            </p>
        </div>
    </div>

</section>

<section class="visited-section">
    <div class="container scroll-fade">
        <div class="section-head">
            <h2>Travel Log</h2>
            <p>Destinations We've Explored</p>
        </div>

        <div class="ticket-container">
            <div class="ticket-stub">
                <div class="stub-content">
                    <span class="ticket-label">CLASS</span>
                    <span class="ticket-value">ECONOMY</span>
                    <span class="ticket-label" style="margin-top:15px;">PASSENGER</span>
                    <span class="ticket-value">WAYFAHIRO</span>
                </div>
                <div class="barcode"></div>
            </div>
            
            <div class="ticket-body">
                <div class="ticket-header-row">
                    <span class="flight-no">FLIGHT: WFH-2024</span>
                    <span class="gate">GATE: 01</span>
                    <span class="date">DATE: OPEN</span>
                </div>
                
                <h3 class="destination-title">VISITED COUNTRIES</h3>
                
                <ul class="country-list">
                    <li><span class="flag-icon flag-icon-jp"></span> Japan</li>
                    <li><span class="flag-icon flag-icon-th"></span> Thailand</li>
                    <li><span class="flag-icon flag-icon-vn"></span> Vietnam</li>
                    <li><span class="flag-icon flag-icon-tw"></span> Taiwan</li>
                    <li><span class="flag-icon flag-icon-sg"></span> Singapore</li>
                    <li><span class="flag-icon flag-icon-id"></span> Indonesia</li>
                    <!-- <li><span class="flag-icon flag-icon-kh"></span> Cambodia</li> -->
                    <!-- <li><span class="flag-icon flag-icon-in"></span> India</li> -->
                    <!-- <li><span class="flag-icon flag-icon-us"></span> USA</li> -->
                    <!-- <li><span class="flag-icon flag-icon-au"></span> Australia</li> -->
                    <!-- <li><span class="flag-icon flag-icon-fr"></span> France</li> -->
                    <!-- <li><span class="flag-icon flag-icon-it"></span> Italy</li> -->
                    <!-- <li><span class="flag-icon flag-icon-ma"></span> Morocco</li>
                    <li><span class="flag-icon flag-icon-pe"></span> Peru</li>
                    <li><span class="flag-icon flag-icon-mx"></span> Mexico</li> -->
                </ul>
            </div>
        </div>

    </div>
</section>

<div class="parallax-break large">
    <div class="parallax-bg" style="background-image: url('assets/images/about/about_bg_3.jpg');"></div>

    <div class="break-content scroll-fade">
        <h2>Join The Adventure</h2>
        <p>私たちの旅はまだ始まったばかりです。</p>
        <a href="contact.php" class="btn-rust mt-4">CONTACT US</a>
    </div>
</div>

<style>
    html, body {
        width: 100%;
        overflow-x: hidden !important; /* 強制的に横スクロールを禁止 */
    }
    /* --- iOS対応パララックスの核となるスタイル --- */
    
    /* 1. 親要素: 表示領域を制限する (これがないとfixedが他のエリアにはみ出る) */
    .about-hero, .parallax-break {
        position: relative;
        overflow: hidden;
        clip-path: inset(0); /* これがiOSパララックスの魔法のプロパティ */
        display: flex; align-items: center; justify-content: center;
        text-align: center; color: #fff;
    }

    .about-hero { height: 70vh; }
    .parallax-break { height: 50vh; }
    .parallax-break.large { height: 70vh; }

    /* 2. 背景要素: 画面に対して固定する */
    .parallax-bg {
        position: fixed; /* 画面に固定 */
        top: 0; left: 0; width: 100%; height: 100%;
        background-size: cover;
        background-position: center;
        z-index: -1; /* コンテンツの後ろへ */
        will-change: transform; /* パフォーマンス最適化 */
    }

    /* オーバーレイ (暗くするフィルター) */
    .about-hero::after, .parallax-break::after {
        content: ''; position: absolute; top:0; left:0; width:100%; height:100%;
        background: rgba(0,0,0,0.4);
        pointer-events: none; /* クリックを邪魔しない */
        z-index: 0;
    }

    /* コンテンツは背景より前に */
    .about-hero-content, .break-content {
        position: relative; z-index: 1;
    }

    /* --- コンテンツスタイル --- */
    .about-hero h1 { font-size: 4rem; margin-bottom: 20px; text-shadow: 0 4px 10px rgba(0,0,0,0.3); }
    .break-content blockquote { font-family: var(--font-head); font-size: 2.5rem; line-height: 1.4; margin: 0; }
    
    /* Profile & Ticket Styles */
    .about-profile { padding: 100px 5%; background: #fff; }
    .profile-wrapper { display: flex; align-items: center; justify-content: center; gap: 60px; max-width: 1000px; margin: 0 auto; }
    .profile-image img { width: 100%; height: 300px; object-fit: cover; border-radius: 50%; border: 10px solid #f4f1ea; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .profile-image { flex: 0 0 300px; }
    .profile-bio { flex: 1; }
    .profile-bio h2 { font-size: 3rem; margin: 10px 0 30px; line-height: 1; }
    
    .visited-section { padding: 80px 5%; background: #f4f1ea; }
    .ticket-container { max-width: 900px; margin: 0 auto; display: flex; background: #fff; border-radius: 10px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); overflow: hidden; position: relative; }
    .ticket-stub { flex: 0 0 25%; background: var(--accent-dark); color: #fff; padding: 30px; display: flex; flex-direction: column; justify-content: space-between; }
    .ticket-label { display: block; font-family: var(--font-head); font-size: 0.7rem; color: #aaa; letter-spacing: 0.1em; }
    .ticket-value { display: block; font-family: var(--font-head); font-size: 1.2rem; font-weight: bold; }
    .barcode { height: 40px; background: repeating-linear-gradient(90deg, #fff 0, #fff 2px, transparent 2px, transparent 4px); margin-top: 20px; opacity: 0.8; }
    .ticket-body { flex: 1; padding: 40px; background: #fffdf5; }
    .ticket-header-row { display: flex; justify-content: space-between; border-bottom: 2px solid var(--accent-rust); padding-bottom: 15px; margin-bottom: 25px; font-family: var(--font-head); color: #888; font-size: 0.9rem; }
    .destination-title { font-size: 1.5rem; color: var(--accent-dark); margin-bottom: 20px; }
    .country-list { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 15px; }
    .country-list li { font-family: var(--font-head); font-size: 1rem; color: #333; display: flex; align-items: center; gap: 10px; }
    
    .content-block { display: flex; align-items: center; max-width: 1200px; margin: 0 auto; padding: 80px 5%; }
    .content-block.reverse { flex-direction: row-reverse; }
    .block-image { flex: 1; padding: 20px; }
    .block-image img { width: 100%; height: auto; box-shadow: 20px 20px 0 var(--accent-dark); border-radius: 2px; }
    .block-text { flex: 1; padding: 40px; }
    .block-text h3 { font-size: 2rem; margin-bottom: 30px; position: relative; display: inline-block; }
    .block-text h3::after { content: ''; position: absolute; bottom: -10px; left: 0; width: 60px; height: 3px; background: var(--accent-rust); }

    .scroll-fade, .scroll-fade-left, .scroll-fade-right { opacity: 0; transition: all 1s ease; }
    .scroll-fade { transform: translateY(30px); }
    .scroll-fade-left { transform: translateX(-30px); }
    .scroll-fade-right { transform: translateX(30px); }
    .scroll-fade.active, .scroll-fade-left.active, .scroll-fade-right.active { opacity: 1; transform: translate(0); }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .profile-wrapper { flex-direction: column; text-align: center; gap: 30px; }
        .profile-image img { width: 200px; height: 200px; }
        .ticket-container { flex-direction: column; }
        .ticket-stub { flex: auto; border-bottom: 2px dashed #ccc; padding: 20px; }
        .content-block, .content-block.reverse { flex-direction: column; padding: 40px 5%; }
        .about-hero h1 { font-size: 3rem; }
        .break-content blockquote { font-size: 1.8rem; }
        
        /* スマホでもパララックスを有効にするための微調整 */
        section .parallax-bg {
            /* スマホのアドレスバー伸縮対策で高さを少し余裕を持たせる */
            height: 100vh;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const targets = document.querySelectorAll('.scroll-fade, .scroll-fade-left, .scroll-fade-right');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.1 });
        targets.forEach(target => observer.observe(target));
    });
</script>

<?php include 'includes/footer.php'; ?>