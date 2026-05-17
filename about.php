<?php
// about.php
session_start();
require_once 'config/db.php';

// =============================================
// AJAX: Submit Comment
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    header('Content-Type: application/json');

    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

    if (empty($name) || empty($comment)) {
        echo json_encode(['status' => 'error', 'message' => 'Name and comment are required.']);
        exit;
    }

    $stmt = mysqli_prepare($conn,
        "INSERT INTO comments (user_id, name, email, comment) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isss", $user_id, $name, $email, $comment);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'status'  => 'success',
            'comment' => [
                'name' => htmlspecialchars($name),
                'date' => date('F d, Y'),
                'text' => htmlspecialchars($comment)
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Could not save comment.']);
    }
    exit;
}

// =============================================
// جلب الكومنتات من الداتابيس
// =============================================
$comments_result = mysqli_query($conn,
    "SELECT name, comment, created_at FROM comments ORDER BY created_at ASC LIMIT 50");

$comments_arr = [];
while ($c = mysqli_fetch_assoc($comments_result)) {
    $comments_arr[] = [
        'name' => htmlspecialchars($c['name']),
        'date' => date('F d, Y', strtotime($c['created_at'])),
        'text' => htmlspecialchars($c['comment'])
    ];
}

// كومنت افتراضي إذا الداتابيس فارغة
if (empty($comments_arr)) {
    $comments_arr[] = [
        'name' => 'Zaina Radwan',
        'date' => 'April 28, 2025',
        'text' => 'Excellent!'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us</title>
  <link rel="stylesheet" href="css/about.css">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
</head>
<body>

<?php include 'nav.php'; ?>

<!-- ===================== HERO ===================== -->
<section class="about-hero">

  <div class="slides-wrapper">
    <div class="slide active"><img src="images/a1.jpg"     alt="Slide 1"></div>
    <div class="slide">        <img src="images/about2.jpg" alt="Slide 2"></div>
    <div class="slide">        <img src="images/about3.jpg" alt="Slide 3"></div>
  </div>

  <div class="about-text-side">
    <div class="text-slide active">
      <h1>About Skin product</h1>
      <p>We offer carefully selected skincare products made from natural ingredients to nourish,
         hydrate, and protect your skin — giving you a healthy, radiant glow every day.</p>
      <a href="shop.php" class="explore-btn">Explore our product</a>
    </div>
    <div class="text-slide">
      <h1>About Hair product</h1>
      <p>Our body care collection uses rich natural oils and butters to deeply moisturize and
         soften your skin, turning your daily routine into a luxurious self-care experience.</p>
      <a href="shop.php" class="explore-btn">Explore our product</a>
    </div>
    <div class="text-slide">
      <h1>About Body product</h1>
      <p>Our hair care range is enriched with natural oils that repair damage, reduce hair loss,
         and promote healthy growth — for stronger, shinier hair every day.</p>
      <a href="shop.php" class="explore-btn">Explore our product</a>
    </div>
  </div>

  <div class="slider-dots">
    <span class="dot active" onclick="goToSlide(0)"></span>
    <span class="dot"        onclick="goToSlide(1)"></span>
    <span class="dot"        onclick="goToSlide(2)"></span>
  </div>

</section>

<!-- ===================== OUR STORY ===================== -->
<section class="story-section">
  <div class="story-img">
    <img src="images/about.jpg" alt="Our Story">
  </div>
  <div class="story-text">
    <h2>Our Story</h2>
    <p>Glow Skin was created to help people take better care of their skin.
       We believe that healthy skin builds confidence and natural beauty.</p>
    <p>Our goal is to provide safe and effective skincare products for skin, hair,
       and body using carefully selected ingredients.</p>
  </div>
</section>

<!-- ===================== BEAUTICIANS ===================== -->
<section class="beauty-section">
  <div class="beauty-img-wrapper">
    <div class="circle-frame">
      <img src="images/girl.jpg" alt="Beauty" class="main-img">
    </div>
    <img src="images/products-small.jpg" alt="Products" class="floating-img">
  </div>
  <div class="beauty-text">
    <span class="subtitle">PURE AND NATURAL</span>
    <h2>Loved Skincare By Most<br>International Beauticians</h2>
    <p>Trusted by international beauticians, our skincare products are carefully crafted to
       deliver real results. Combining natural ingredients with advanced formulas, we help your
       skin look healthier, brighter, and more radiant every day.</p>
  </div>
</section>

<!-- ===================== MOVING STRIP ===================== -->
<div class="moving-strip">
  <div class="strip-track">
    <span>🚚 Fast delivery</span>
    <span>🔒 Secure checkout</span>
    <span>🎧 Customer support</span>
    <span>🔄 Easy returns</span>
    <span>👍 Satisfaction guarantee</span>
    <span>🚚 Fast delivery</span>
    <span>🔒 Secure checkout</span>
    <span>🎧 Customer support</span>
    <span>🔄 Easy returns</span>
    <span>👍 Satisfaction guarantee</span>
  </div>
</div>

<!-- ===================== TEAM ===================== -->
<section class="team-section">
  <div class="team-header">
    <span class="team-subtitle">THE PEOPLE BEHIND THE GLOW</span>
    <h2>Our Team</h2>
  </div>
  <div class="team-grid">
    <div class="team-card">
      <div class="team-img-wrapper">
        <img src="images/team1.jpg" alt="Team Member 1">
        <div class="team-overlay"><p></p></div>
      </div>
      <h3>Sara Ahmed</h3>
      <span>Founder & Skin Expert</span>
    </div>
    <div class="team-card">
      <div class="team-img-wrapper">
        <img src="images/team12.jpg" alt="Team Member 2">
        <div class="team-overlay"><p></p></div>
      </div>
      <h3>Lina Nasser</h3>
      <span>Product Developer</span>
    </div>
  </div>
</section>

<!-- ===================== INGREDIENTS ===================== -->
<section class="ingredients-section">
  <div class="ingredients-text">
    <h2>100% Natural & Organic</h2>
    <p>The ingredients are processed by a method that aims to preserve a healing and nourishing
       effect. It is proven that people with varying skin problems experience an improvement of
       the skin after using the soap for a while.</p>
    <h3>Glow Skin consists of 100% natural ingredients</h3>
    <ul>
      <li>Olive oil first pressed</li>
      <li>Natural ingredients</li>
      <li>Dead Sea minerals</li>
      <li>Herbs with healing and nourishing effects</li>
      <li>Essential oils</li>
      <li>Natural Oils</li>
    </ul>
  </div>
  <div class="video-container">
    <video autoplay muted loop controls>
      <source src="videos/olive.mp4" type="video/mp4">
    </video>
  </div>
</section>

<!-- ===================== COMMENTS ===================== -->
<section class="comments-section">

  <!-- فورم الكومنت -->
  <div class="comment-form-box">
    <h2>LEAVE A COMMENT</h2>
    <div class="form-divider"></div>

    <input type="text"  id="commentName"  placeholder="Your Name">
    <input type="email" id="commentEmail" placeholder="Your Email">
    <textarea id="commentText" placeholder="Your Comment" rows="5"></textarea>

    <div class="privacy-check">
      <input type="checkbox" id="privacy">
      <label for="privacy">
        By using this form, you agree with the storage and handling of your data by this website.
        For further details on handling user data, see our <a href="#">Privacy Policy</a>.
      </label>
    </div>

    <button class="submit-btn" onclick="submitComment()">LEAVE A COMMENT</button>
  </div>

  <!-- عرض الكومنتات -->
  <div class="comments-display">
    <h2>COMMENTS</h2>
    <div class="comments-slider">
      <button class="arrow left-arrow"  onclick="prevComment()">&#8249;</button>
      <div class="comment-card" id="commentCard">
        <div class="comment-author">
          <span class="author-icon">&#128100;</span>
          <strong id="authorName"></strong>
          <span class="comment-date" id="commentDate"></span>
        </div>
        <p id="commentBody"></p>
      </div>
      <button class="arrow right-arrow" onclick="nextComment()">&#8250;</button>
    </div>
    <div class="slider-dots-comments" id="commentDots"></div>
  </div>

</section>

<script>
// =============================================
// Slider — نفس about.js بتاعك بالضبط
// =============================================
let currentSlide = 0;
const slides     = document.querySelectorAll('.slide');
const textSlides = document.querySelectorAll('.text-slide');
const dots       = document.querySelectorAll('.dot');

function goToSlide(index) {
    slides[currentSlide].classList.remove('active');
    textSlides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    currentSlide = index;
    slides[currentSlide].classList.add('active');
    textSlides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

setInterval(() => goToSlide((currentSlide + 1) % slides.length), 4000);

// =============================================
// Comments — محمّلة من الداتابيس عبر PHP
// =============================================
let comments       = <?php echo json_encode($comments_arr); ?>;
let currentComment = 0;

function renderDots() {
    const container = document.getElementById('commentDots');
    container.innerHTML = '';
    comments.forEach((_, i) => {
        const dot     = document.createElement('span');
        dot.className = 'cdot' + (i === currentComment ? ' active' : '');
        dot.onclick   = () => goToComment(i);
        container.appendChild(dot);
    });
}

function showComment(index) {
    document.getElementById('authorName').textContent  = comments[index].name;
    document.getElementById('commentDate').textContent = comments[index].date;
    document.getElementById('commentBody').textContent = comments[index].text;
    renderDots();
}

function nextComment() {
    currentComment = (currentComment + 1) % comments.length;
    showComment(currentComment);
}

function prevComment() {
    currentComment = (currentComment - 1 + comments.length) % comments.length;
    showComment(currentComment);
}

function goToComment(i) {
    currentComment = i;
    showComment(i);
}

async function submitComment() {
    const name    = document.getElementById('commentName').value.trim();
    const email   = document.getElementById('commentEmail').value.trim();
    const text    = document.getElementById('commentText').value.trim();
    const checked = document.getElementById('privacy').checked;

    if (!name || !text)  { alert('Please fill in your name and comment.'); return; }
    if (!checked)        { alert('Please agree to the Privacy Policy.'); return; }

    const body = new URLSearchParams({
        submit_comment: '1',
        name, email, comment: text
    });

    try {
        const res  = await fetch('about.php', { method: 'POST', body });
        const data = await res.json();

        if (data.status === 'success') {
            comments.push(data.comment);
            currentComment = comments.length - 1;
            showComment(currentComment);

            document.getElementById('commentName').value  = '';
            document.getElementById('commentEmail').value = '';
            document.getElementById('commentText').value  = '';
            document.getElementById('privacy').checked    = false;
        } else {
            alert(data.message || 'Could not save comment.');
        }
    } catch (e) {
        alert('Something went wrong, try again.');
    }
}

// تشغيل أول ما تفتح الصفحة
showComment(0);
</script>

</body>
</html>
