<?php
// travel/contact.php
$page_title = 'Contact';
include 'includes/header.php';
?>

<!-- <header class="contact-hero">
    <div class="contact-hero-content">
        <h1>Get In Touch</h1>
        <p>Let's plan the next adventure.</p>
    </div>
</header> -->
<header class="hero-slider sub_pages">
    <div class="hero-item active">
            <img src="assets/images/about/about_bg_1.jpg" alt="Hero Image">
    </div>                  
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-title">
            <h1>Get In Touch</h1>
            <p class="hero-subtitle">Let's plan the next adventure.</p>
        </div>
    </div>
</header>

    <section class="contact-section">
        <p class="contact-intro">
            旅に関するご質問、お仕事のご依頼、あるいはただの旅話でも。<br>
            以下のフォームよりお気軽にご連絡ください。
        </p>

        <form action="../send_mail.php" method="post" class="contact-form">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" placeholder="YOUR NAME" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="EMAIL ADDRESS" required>
            </div>
            
            <div class="form-group">
                <label>Message</label>
                <textarea name="message" rows="6" class="form-control" placeholder="HOW CAN WE HELP?" required></textarea>
            </div>
            
            <input type="text" name="honeypot" style="display:none;">
            <input type="hidden" name="source" value="travel_site">

            <button type="submit" class="submit-btn">SEND MESSAGE</button>
        </form>
    </section>

<?php include 'includes/footer.php'; ?>