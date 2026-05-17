let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const textSlides = document.querySelectorAll('.text-slide');
const dots = document.querySelectorAll('.dot');


fetch('navbar.html')
    .then(response => response.text())
    .then(data => {
      document.getElementById('navbar-container').innerHTML = data;
    })
    .catch(error => console.log('Error loading navbar:', error)); 
    
function goToSlide(index) {
    // شيل active من الكل
    slides[currentSlide].classList.remove('active');
    textSlides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');

    // حط active على الجديد
    currentSlide = index;
    slides[currentSlide].classList.add('active');
    textSlides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

// تلقائي كل 4 ثواني
setInterval(() => {
    let next = (currentSlide + 1) % slides.length;
    goToSlide(next);
}, 4000);

function openVideo() {
    document.getElementById('videoModal').classList.add('active');
    document.getElementById('myVideo').play();
}

function closeVideo(e) {
    if (!e || e.target === document.getElementById('videoModal')
        || e.target.classList.contains('close-btn')) {
        document.getElementById('videoModal').classList.remove('active');
        document.getElementById('myVideo').pause();
        document.getElementById('myVideo').currentTime = 0;
    }
}

// ===== COMMENTS SYSTEM =====
let comments = [
    {
        name: "Mohammad Bzoor",
        date: "April 28, 2025",
        text: "Excellent! The user interface is so smooth and easy to navigate."
    }
];
let currentComment = 0;

function renderDots() {
    const dotsContainer = document.getElementById('commentDots');
    dotsContainer.innerHTML = '';
    comments.forEach((_, i) => {
        const dot = document.createElement('span');
        dot.className = 'cdot' + (i === currentComment ? ' active' : '');
        dot.onclick = () => goToComment(i);
        dotsContainer.appendChild(dot);
    });
}

function showComment(index) {
    document.getElementById('authorName').textContent = comments[index].name;
    document.getElementById('commentDate').textContent = comments[index].date;
    document.getElementById('commentText').textContent = comments[index].text;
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

function submitComment() {
    const name = document.querySelector('.comment-form-box input[type="text"]').value.trim();
    const text = document.querySelector('.comment-form-box textarea').value.trim();
    const checked = document.getElementById('privacy').checked;

    if (!name || !text) {
        alert('Please fill in your name and comment.');
        return;
    }
    if (!checked) {
        alert('Please agree to the Privacy Policy.');
        return;
    }

    const today = new Date().toLocaleDateString('en-US', {
        year: 'numeric', month: 'long', day: 'numeric'
    });

    comments.push({ name, date: today, text });
    currentComment = comments.length - 1;
    showComment(currentComment);

    // مسح الفورم
    document.querySelector('.comment-form-box input[type="text"]').value = '';
    document.querySelector('.comment-form-box input[type="email"]').value = '';
    document.querySelector('.comment-form-box textarea').value = '';
    document.getElementById('privacy').checked = false;
}

// تشغيل أول ما تفتح الصفحة
renderDots();