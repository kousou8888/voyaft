<?php
$page_title = "About - VOYAFT";
include 'includes/header.php';
?>

<style>
    html, body {
        overflow-x: clip; 
    }
    .about-hero {
        background-color: var(--primary-color);
        padding: 150px 20px 80px;
        text-align: center;
    }
    .catchphrase { font-size: 2.5rem; line-height: 1.5; margin: 0; }
    .catchphrase span { color: var(--accent-color); font-weight: bold; }
    .concept-body-section { background-color: var(--bg-color); padding: 80px 20px; }
    .brand-name { color: var(--accent-color); font-size: 3rem; margin: 20px 0; letter-spacing: 0.1em; font-family: 'Montserrat', sans-serif;}
</style>

<main class="about-page">
    <section class="about-hero" id="about-hero-parallax">
        <div class="hero-content">
            <h2 class="catchphrase">
                <span class="line-reveal">まだ見ぬ景色へ、</span><br>
                <span class="line-reveal">確かな海図を引く。</span>
            </h2>
            <p class="sub-catch about-sub-catch">Voyage × Craft / Draft</p>
        </div>
    </section>

    <section class="concept-body-section">
        <div class="container narrow about-narrow-container">
            <p class="highlight-text">
                「Voyage（旅）」に、「Craft（制作）」や「Draft（設計図）」の後半部分「-aft」を掛け合わせた造語、<br>
                それが <strong class="text-accent">VOYAFT（ボヤフト）</strong> です。
            </p>
            <h1 class="brand-name">VOYAFT</h1>
            <p class="highlight-text">
                私自身が旅を愛し、新しい景色や文化に触れるたびに感じるワクワク感。<br>
                新しいビジネスやプロジェクトを立ち上げる時も、それと同じ「未知への船出」の喜びがあります。<br>
            </p>
            <p class="highlight-text mt-20">
                しかし、その航海を安全に、そして確実に目的地へ導くためには、<br>
                ミリ単位の精度が求められる設計図やワイヤーフレームのような、緻密な「海図」が必要です。<br>
            </p>
            <p class="highlight-text mt-40">
                BtoB取引において何より重要なのは、こうした「確かな計画に基づいた信頼感」です。<br>
                VOYAFTは、旅するような高揚感と、プロフェッショナルとしての堅実な技術力を掛け合わせ、<br>
                あなたのビジネスの航路を、最も美しい形で設計・構築します。
            </p>
        </div>
    </section>

    <section class="profile-section about-profile-bg">
        <div class="container">
            <div class="profile-wrapper profile-flex-wrapper">
                
                <div class="profile-img-area concept-img-wrapper profile-img-flex">
                    <div class="concept-deco-tl"></div>
                    <div class="concept-deco-br"></div>
                    <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=800&auto=format&fit=crop" alt="Web Planning" class="grayscale-img">
                </div>

                <div class="profile-text-area profile-text-flex">
                    <span class="job-title text-accent-bold">Web Director / Engineer</span>
                    <h3 class="my-name profile-name">HIROTAKA</h3>
                    
                    <div class="bio-text mb-20">
                        <p>
                            デジタル領域の最前線で、単なるデザインにとどまらない「ビジネスの課題解決」に焦点を当てた設計・構築を行っています。
                        </p>
                    </div>

                    <div class="skill-list">
                        <h4 class="skill-title">Skill Set</h4>
                        <ul class="skill-list">
                            <li class="skill-item">Web Direction</li>
                            <li class="skill-item">HTML / CSS / JS</li>
                            <li class="skill-item">PHP / WordPress</li>
                            <li class="skill-item">HTML Mail</li>
                            <li class="skill-item">AI / DX Consulting</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>