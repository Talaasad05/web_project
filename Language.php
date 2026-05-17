<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Language - Glow Haven</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --cream:    #faf6f0;
            --beige:    #f0e8dc;
            --brown1:   #3e2c23;
            --brown2:   #6b442c;
            --brown3:   #8a5a3c;
            --brown4:   #c4a882;
            --brown5:   #e8d5bf;
            --white:    #ffffff;
            --text:     #2b1d14;
            --text-light: #7a6356;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ===== HERO ===== */
        .hero {
            position: relative;
            height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
        }

        /* صور الهيرو */
        .hero-img-left {
            position: relative;
            overflow: hidden;
        }

        .hero-img-left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 8s ease;
        }

        .hero-img-left:hover img {
            transform: scale(1.05);
        }

        /* placeholder للصورة */
        .img-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--beige), var(--brown5));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--brown3);
        }

        .img-placeholder i {
            font-size: 48px;
            opacity: 0.4;
        }

        .img-placeholder span {
            font-size: 13px;
            opacity: 0.5;
            letter-spacing: 2px;
        }

        /* النص على اليمين */
        .hero-text {
            background: var(--brown1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px 70px;
            position: relative;
            overflow: hidden;
        }

        .hero-text::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(138,90,60,0.15);
        }

        .hero-text::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(196,168,130,0.1);
        }

        .hero-label {
            font-family: 'Outfit', sans-serif;
            font-size: 11px;
            letter-spacing: 5px;
            color: var(--brown4);
            text-transform: uppercase;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 72px;
            font-weight: 300;
            color: var(--cream);
            line-height: 1.1;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .hero-title em {
            font-style: italic;
            color: var(--brown4);
        }

        .hero-desc {
            font-size: 15px;
            color: rgba(250,246,240,0.6);
            line-height: 1.9;
            max-width: 380px;
            position: relative;
            z-index: 1;
            margin-bottom: 40px;
        }

        .hero-cta {
            display: inline-block;
            padding: 14px 36px;
            border: 1px solid var(--brown4);
            color: var(--brown4);
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 2px;
            border-radius: 40px;
            transition: all 0.4s;
            position: relative;
            z-index: 1;
            width: fit-content;
        }

        .hero-cta:hover {
            background: var(--brown4);
            color: var(--brown1);
        }

        /* ===== GALLERY SECTION ===== */
        .gallery-section {
            padding: 80px 60px;
            background: var(--white);
        }

        .section-label {
            font-size: 11px;
            letter-spacing: 5px;
            color: var(--brown3);
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 48px;
            font-weight: 300;
            color: var(--brown1);
            margin-bottom: 50px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: 300px 300px;
            gap: 16px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--beige), var(--brown5));
            cursor: pointer;
        }

        .gallery-item:first-child {
            grid-row: 1 / 3;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: rgba(62,44,35,0);
            transition: 0.4s;
            display: flex;
            align-items: flex-end;
            padding: 20px;
        }

        .gallery-item:hover .gallery-overlay {
            background: rgba(62,44,35,0.5);
        }

        .gallery-overlay span {
            color: white;
            font-size: 13px;
            letter-spacing: 2px;
            opacity: 0;
            transform: translateY(10px);
            transition: 0.4s;
        }

        .gallery-item:hover .gallery-overlay span {
            opacity: 1;
            transform: translateY(0);
        }

        .gallery-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: var(--brown3);
        }

        .gallery-placeholder i { font-size: 36px; opacity: 0.35; }
        .gallery-placeholder span { font-size: 11px; letter-spacing: 2px; opacity: 0.4; }

        /* ===== MOVING STRIP ===== */
        .moving-strip {
            background: var(--brown1);
            padding: 22px 0;
            overflow: hidden;
            position: relative;
        }

        .strip-track {
            display: flex;
            gap: 0;
            width: max-content;
            animation: scrollStrip 25s linear infinite;
        }

        .moving-strip:hover .strip-track {
            animation-play-state: paused;
        }

        .strip-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 0 40px;
            border-right: 1px solid rgba(196,168,130,0.2);
        }

        .strip-item span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 20px;
            font-style: italic;
            color: var(--brown4);
            white-space: nowrap;
        }

        .strip-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--brown3);
            flex-shrink: 0;
        }

        @keyframes scrollStrip {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        /* ===== FEATURES SECTION ===== */
        .features-section {
            padding: 80px 60px;
            background: var(--beige);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .features-img {
            position: relative;
            height: 700px;
            border-radius: 20px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--brown5), var(--brown4));
        }

        .features-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .features-img .img-badge {
            position: absolute;
            bottom: 25px;
            right: 25px;
            background: var(--brown1);
            color: var(--cream);
            padding: 16px 24px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.6;
        }

        .features-img .img-badge strong {
            display: block;
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            color: var(--brown4);
        }

        .features-list {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .feature-item {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            padding: 24px;
            background: var(--white);
            border-radius: 16px;
            border-left: 3px solid var(--brown3);
            transition: 0.3s;
        }

        .feature-item:hover {
            transform: translateX(8px);
            box-shadow: 0 8px 30px rgba(62,44,35,0.1);
        }

        .feature-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--brown1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--brown4);
            font-size: 18px;
            flex-shrink: 0;
        }

        .feature-text h4 {
            font-size: 15px;
            color: var(--brown1);
            margin-bottom: 6px;
            font-weight: 600;
        }

        .feature-text p {
            font-size: 13px;
            color: var(--text-light);
            line-height: 1.7;
        }

        /* ===== FAQ SECTION ===== */
        .faq-section {
            padding: 100px 60px;
            background: var(--cream);
        }

        .faq-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .faq-header .section-label {
            display: block;
            margin-bottom: 12px;
        }

        .faq-header .section-title {
            margin-bottom: 0;
        }

        .faq-header .section-title em {
            font-style: italic;
            color: var(--brown3);
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .faq-item {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--brown5);
            overflow: hidden;
            transition: 0.3s;
        }

        .faq-item:hover {
            border-color: var(--brown4);
            box-shadow: 0 8px 30px rgba(62,44,35,0.08);
        }

        .faq-item.open {
            border-color: var(--brown3);
        }

        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 28px;
            cursor: pointer;
            gap: 20px;
        }

        .faq-q-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .faq-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            color: var(--brown5);
            font-weight: 300;
            min-width: 36px;
            line-height: 1;
        }

        .faq-item.open .faq-number {
            color: var(--brown3);
        }

        .faq-q-text {
            font-size: 15px;
            font-weight: 500;
            color: var(--brown1);
            line-height: 1.5;
        }

        .faq-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1.5px solid var(--brown5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--brown3);
            font-size: 14px;
            flex-shrink: 0;
            transition: 0.4s;
        }

        .faq-item.open .faq-icon {
            background: var(--brown1);
            border-color: var(--brown1);
            color: var(--brown4);
            transform: rotate(45deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1),
            padding 0.3s ease;
        }

        .faq-item.open .faq-answer {
            max-height: 300px;
        }

        .faq-answer-inner {
            padding: 0 28px 26px 80px;
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.9;
            border-top: 1px solid var(--brown5);
            padding-top: 20px;
        }

        /* ===== CONTACT STRIP ===== */
        .contact-strip {
            background: var(--brown1);
            padding: 70px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
        }

        .contact-strip h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px;
            font-weight: 300;
            color: var(--cream);
        }

        .contact-strip h2 em {
            font-style: italic;
            color: var(--brown4);
        }

        .contact-strip a {
            padding: 16px 42px;
            background: var(--brown4);
            color: var(--brown1);
            text-decoration: none;
            border-radius: 40px;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 1px;
            white-space: nowrap;
            transition: 0.3s;
        }

        .contact-strip a:hover {
            background: var(--cream);
        }

        /* ===== ANIMATIONS ===== */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>

<?php include 'nav.php'; ?>

<!-- ===== HERO ===== -->
<section class="hero">

    <!-- صورة يسار — ضعي صورتك هون -->
    <div class="hero-img-left">
         <img src="images/language-hero.jpg" alt="Glow Haven">
        <div class="img-placeholder">
            <i class="fa-regular fa-image"></i>
            <span>YOUR IMAGE HERE</span>
        </div>
    </div>

    <!-- نص يمين -->
    <div class="hero-text">
        <span class="hero-label">Welcome to Glow Haven</span>
        <h1 class="hero-title">
            Your Skin,<br>
            <em>Your Language</em>
        </h1>
        <p class="hero-desc">
            We believe beauty speaks every language. Discover our collection
            crafted with natural ingredients, designed for every skin type,
            every culture, every glow.
        </p>
        <a href="shop.php" class="hero-cta">EXPLORE THE COLLECTION</a>
    </div>

</section>

<!-- ===== GALLERY ===== -->
<section class="gallery-section fade-up">
    <p class="section-label">Our World</p>
    <h2 class="section-title">Beauty Without Borders</h2>

    <div class="gallery-grid">

        <!-- صورة كبيرة — ضعي صورتك -->
        <div class="gallery-item">
             <img src="images/lang1.jpg">
            <div class="gallery-placeholder">
                <i class="fa-regular fa-image"></i>
                <span>MAIN IMAGE</span>
            </div>
            <div class="gallery-overlay"><span>GLOW COLLECTION</span></div>
        </div>

        <!-- صورة 2 -->
        <div class="gallery-item">
             <img src="images/lang2.jpg">
            <div class="gallery-placeholder">
                <i class="fa-regular fa-image"></i>
                <span>IMAGE 2</span>
            </div>
            <div class="gallery-overlay"><span>SKINCARE</span></div>
        </div>

        <!-- صورة 3 -->
        <div class="gallery-item">
             <img src="images/lang3.jpg">
            <div class="gallery-placeholder">
                <i class="fa-regular fa-image"></i>
                <span>IMAGE 3</span>
            </div>
            <div class="gallery-overlay"><span>NATURAL</span></div>
        </div>

        <!-- صورة 4 -->
        <div class="gallery-item">
             <img src="images/lang4.jpg">
            <div class="gallery-placeholder">
                <i class="fa-regular fa-image"></i>
                <span>IMAGE 4</span>
            </div>
            <div class="gallery-overlay"><span>INGREDIENTS</span></div>
        </div>

        <!-- صورة 5 -->
        <div class="gallery-item">
             <img src="images/lang5.jpg">
            <div class="gallery-placeholder">
                <i class="fa-regular fa-image"></i>
                <span>IMAGE 5</span>
            </div>
            <div class="gallery-overlay"><span>BEAUTY</span></div>
        </div>

    </div>
</section>

<!-- ===== MOVING STRIP ===== -->
<div class="moving-strip">
    <div class="strip-track">
        <!-- نكرر مرتين عشان يكون مستمر -->
        <div class="strip-item"><span>Natural Ingredients</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Cruelty Free</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Worldwide Shipping</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Dermatologist Tested</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>100% Organic</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Skin Friendly</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>No Parabens</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Vegan Formula</span><div class="strip-dot"></div></div>
        <!-- تكرار -->
        <div class="strip-item"><span>Natural Ingredients</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Cruelty Free</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Worldwide Shipping</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Dermatologist Tested</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>100% Organic</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Skin Friendly</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>No Parabens</span><div class="strip-dot"></div></div>
        <div class="strip-item"><span>Vegan Formula</span><div class="strip-dot"></div></div>
    </div>
</div>

<!-- ===== FEATURES ===== -->
<section class="features-section fade-up">

    <!-- صورة — ضعي صورتك -->
    <div class="features-img">
         <img src="images/lang-feature.jpg">
        <div class="img-placeholder" style="height:100%;">
            <i class="fa-regular fa-image"></i>
            <span>YOUR IMAGE HERE</span>
        </div>
        <div class="img-badge">
            <strong>10+</strong>
            Years of Natural Beauty
        </div>
    </div>

    <!-- ليست المميزات -->
    <div class="features-list">
        <div class="feature-item">
            <div class="feature-icon"><i class="fa-solid fa-leaf"></i></div>
            <div class="feature-text">
                <h4>100% Natural Formulas</h4>
                <p>Every product is crafted from carefully sourced natural ingredients,
                    free from harmful chemicals.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fa-solid fa-globe"></i></div>
            <div class="feature-text">
                <h4>Ships Worldwide</h4>
                <p>We deliver to over 50 countries. Beauty has no borders —
                    your glow can start anywhere in the world.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fa-solid fa-shield-heart"></i></div>
            <div class="feature-text">
                <h4>Dermatologist Approved</h4>
                <p>All formulas are tested and approved by certified dermatologists
                    for safe use on all skin types.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fa-solid fa-rotate-left"></i></div>
            <div class="feature-text">
                <h4>30-Day Return Policy</h4>
                <p>Not satisfied? Return any product within 30 days for a full refund,
                    no questions asked.</p>
            </div>
        </div>
    </div>

</section>

<!-- ===== FAQ ===== -->
<section class="faq-section fade-up">

    <div class="faq-header">
        <span class="section-label">Got Questions?</span>
        <h2 class="section-title">Frequently Asked <em>Questions</em></h2>
    </div>

    <div class="faq-container">

        <div class="faq-item open">
            <div class="faq-question" onclick="toggleFaq(this)">
                <div class="faq-q-left">
                    <span class="faq-number">01</span>
                    <span class="faq-q-text">What skin types are your products suitable for?</span>
                </div>
                <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Our products are carefully formulated to suit all skin types — oily, dry,
                    combination, and normal. Each product page includes a skin type guide to help
                    you choose the perfect match for your skin.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <div class="faq-q-left">
                    <span class="faq-number">02</span>
                    <span class="faq-q-text">Are your products tested on animals?</span>
                </div>
                <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Absolutely not. Glow Haven is 100% cruelty-free. We never test our products
                    on animals, and we only partner with suppliers who share our ethical values.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <div class="faq-q-left">
                    <span class="faq-number">03</span>
                    <span class="faq-q-text">How long does shipping take?</span>
                </div>
                <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Standard shipping takes 3–7 business days within the region.
                    International orders may take 7–14 business days depending on your location.
                    Express shipping options are available at checkout.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <div class="faq-q-left">
                    <span class="faq-number">04</span>
                    <span class="faq-q-text">Can I return a product if it doesn't work for me?</span>
                </div>
                <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Yes! We offer a hassle-free 30-day return policy. If you're not completely
                    satisfied with your purchase, simply contact our support team and we'll
                    arrange a full refund or exchange.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <div class="faq-q-left">
                    <span class="faq-number">05</span>
                    <span class="faq-q-text">Are the ingredients really natural and organic?</span>
                </div>
                <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Yes — we use naturally derived, organic ingredients wherever possible.
                    Our formulas include olive oil, Dead Sea minerals, essential oils, and
                    plant-based extracts. Full ingredient lists are available on every product page.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <div class="faq-q-left">
                    <span class="faq-number">06</span>
                    <span class="faq-q-text">How do I know which product is right for my skin?</span>
                </div>
                <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    We have a Skin Quiz on our website that helps you discover your skin type
                    and recommends the perfect products for your routine. You can also reach out
                    to our skin experts via the contact page for personalized advice.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <div class="faq-q-left">
                    <span class="faq-number">07</span>
                    <span class="faq-q-text">Do you offer discounts or loyalty programs?</span>
                </div>
                <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Yes! Create an account to earn points on every purchase. We also offer
                    exclusive discounts for newsletter subscribers and special seasonal
                    promotions throughout the year.
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ===== CONTACT STRIP ===== -->
<div class="contact-strip fade-up">
    <h2>Still have <em>questions?</em><br>We're here to help.</h2>
    <a href="contactus.php">CONTACT US</a>
</div>

<script>
    // ===== FAQ TOGGLE =====
    function toggleFaq(questionEl) {
        const item = questionEl.closest('.faq-item');
        const isOpen = item.classList.contains('open');

        // إغلاق كل الأسئلة
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));

        // افتح اللي ضغطنا عليه إذا كان مغلق
        if (!isOpen) item.classList.add('open');
    }

    // ===== SCROLL ANIMATIONS =====
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>

</body>
</html>
