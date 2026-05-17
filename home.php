<!DOCTYPE html>
<html lang="en">
<head>
      <link rel="stylesheet" href="css/navbar.css">
      <link rel="stylesheet" href="css/home.css">
    <meta charset="UTF-8">
    <title>Glow Haven</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<body>

<?php include 'nav.php'; ?>

<section class="herosection">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Because Your Skin</h1>
            <p class="hero-tagline">Pure Luxury</p>
            <p class="hearo-description">Gentle care, timeless beauty, crafted for you.</p>
            <div class="hero-buttons">
<!--                <button class="btn btn-primary">Take the Skin Quiz</button>-->
                <button class="btn btn-primary" onclick="sqToggle()">Take the Skin Quiz</button>
                <button class="btn btn-secondary" onclick="window.location.href='shop.php'">Shop Now</button>
            </div>
        </div>
        <div class="hero-image">
            <img src="images/hero.png" alt="Luxury Skincare Products">
        </div>
    </div>
</section>

<section class="category">
    <h3>Skin care</h3>
 
    <div class="category-grid">
            <div class="image-column">

    <div class="image-row">

        <div class="img-box">
            <img src="images/m2.jpg" class="main-img">
            <img src="images/m3.jpg" class="hover-img">
        </div>

        <div class="img-box">
            <img src="images/c2.jpg" class="main-img">
            <img src="images/c1.jpg" class="hover-img">
        </div>

    </div>

    <div class="image-row">

        <div class="img-box">
            <img src="images/p2.jpg" class="main-img">
            <img src="images/p4.jpg" class="hover-img">
        </div>

        <div class="img-box">
           <img src="images/s3.jpg" class="main-img">
            <img src="images/s2.jpg" class="hover-img">
        </div>
       
      
    </div>

    </div>
        <!-- العمود الأيمن: فيديو -->
        <div class="video-column">
            <video autoplay muted loop>
                <source src="images/skin.mp4" type="video/mp4">
            </video>
      

        </div>
     

    </div>
        <div class="button-container">
    <button onclick="window.location.href='shop.php'">Go Shop</button>
</div>
    </section>

    <div class="bar-container">
    <div class="animated-bar">
        
    </div>
</div>
  
</div>

<section class="category">
    <h3>Body care</h3>

    <div class="category-grid">
            <div class="image-column">

    <div class="image-row">

        <div class="img-box">
            <img src="images/scrub.jpg" class="main-img">
            <img src="images/shea.jpg" class="hover-img">
        </div>

        <div class="img-box">
            <img src="images/c1.jpg" class="main-img">
            <img src="images/c2.jpg" class="hover-img">
        </div>

    </div>
    
   <div class="image-row">

            <div class="img-box">
            <img src="images/g4.jpg" class="main-img">
            <img src="images/g3.jpg" class="hover-img">
        </div>

        <div class="img-box">
           <img src="images/g5.jpg" class="main-img">
            <img src="images/g6.jpg" class="hover-img">
        </div>

    </div>
    
    </div>
        <!-- العمود الأيمن: فيديو -->
        <div class="video-column">
            <video autoplay muted loop>
                <source src="images/bodyvideo.mp4" type="video/mp4">
            </video>
        </div>
    </div>
       </div>
        <div class="button-container">
    <button onclick="window.location.href='shop.php'">Go Shop</button>
</div>

    </section>


 <div class="bar-container">
    <div class="animated-bar"></div>
</div>

<section class="category">
    <h3>Hair care</h3>
    <div class="category-grid">
            <div class="image-column">
            

    <div class="image-row">

        <div class="img-box">
                <img src="images/argan.jpg" class="main-img">
            <img src="images/m2.jpg" class="hover-img">
        </div>

        <div class="img-box">
            <img src="images/ha1.jpeg" class="main-img">
            <img src="images/ha2.jpeg" class="hover-img">
        </div>

    </div>

    <div class="image-row">

           <div class="img-box">
            <img src="images/h5.jpeg" class="main-img">
            <img src="images/hairmist.jpg" class="hover-img">
        </div>

        <div class="img-box">
           <img src="images/reg.jpg" class="main-img">
            <img src="images/s2.jpg" class="hover-img">
        </div>

    </div>
    
    </div>
        <!-- العمود الأيمن: فيديو -->
        <div class="video-column">
            <video autoplay muted loop>
                <source src="images/hair.mp4" type="video/mp4">
            </video>
        </div>
    </div>
      </div>
        <div class="button-container">
    <button onclick="window.location.href='shop.php'">Go Shop</button>
</div>


    </section>

<!-- ========== GALLERY SECTION ========== -->
<div class="gallery-section">
    <p class="top-text">Discover moments that inspire and connect us.</p>

    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g1.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g2.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g3.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g4.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g5.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g6.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g7.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g8.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g9.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g10.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="script/home.js"></script>
<!-- ================= SKIN QUIZ FULL VERSION ================= -->

<style>
    #skin-quiz-panel {
        position: fixed;
        bottom: 102px;
        right: 28px;
        width: 370px;
        max-height: 560px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.18);
        overflow: hidden;
        display: none;
        flex-direction: column;
        z-index: 9999;
        font-family: Arial;
    }

    #skin-quiz-panel.open { display: flex; }

    .sqp-header {
        background: #8a5a3c;
        color: white;
        padding: 14px;
        display: flex;
        justify-content: space-between;
    }

    .sqp-body { padding: 16px; }

    .sq-step { display: none; }
    .sq-step.active { display: block; }

    .sq-qtext { font-weight: bold; margin-bottom: 10px; }

    .sq-opt {
        display: block;
        margin: 6px 0;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
    }

    .sq-opt.selected {
        background: #f3e6dc;
        border-color: #8a5a3c;
    }

    button {
        cursor: pointer;
    }

    .sq-btn {
        background: #8a5a3c;
        color: white;
        border: none;
        padding: 10px;
        width: 100%;
        margin-top: 10px;
        border-radius: 8px;
    }

    .sq-result {
        text-align: center;
    }
</style>

<!-- زر فتح الكويز -->
<button class="btn btn-primary" onclick="sqToggle()">
    Take the Skin Quiz
</button>

<!-- الكويز -->
<div id="skin-quiz-panel">

    <div class="sqp-header">
        <span>🌿 Skin Quiz</span>
        <button onclick="sqToggle()">✖</button>
    </div>

    <div class="sqp-body">

        <!-- 1 -->
        <div class="sq-step active" id="q0">
            <div class="sq-qtext">كيف بشرتك بعد الغسيل بساعتين؟</div>
            <button class="sq-opt" onclick="pick(this,0,'oily')">دهنية</button>
            <button class="sq-opt" onclick="pick(this,0,'dry')">جافة</button>
            <button class="sq-opt" onclick="pick(this,0,'combo')">مختلطة</button>
            <button class="sq-opt" onclick="pick(this,0,'normal')">عادية</button>
            <button class="sq-btn" onclick="next(1)">التالي</button>
        </div>

        <!-- 2 -->
        <div class="sq-step" id="q1">
            <div class="sq-qtext">كيف مسامك؟</div>
            <button class="sq-opt" onclick="pick(this,1,'oily')">واسعة</button>
            <button class="sq-opt" onclick="pick(this,1,'dry')">صغيرة</button>
            <button class="sq-opt" onclick="pick(this,1,'combo')">T-zone فقط</button>
            <button class="sq-opt" onclick="pick(this,1,'normal')">طبيعية</button>
            <button class="sq-btn" onclick="next(2)">التالي</button>
        </div>

        <!-- 3 -->
        <div class="sq-step" id="q2">
            <div class="sq-qtext">هل تطلع حبوب؟</div>
            <button class="sq-opt" onclick="pick(this,2,'oily')">كثير</button>
            <button class="sq-opt" onclick="pick(this,2,'dry')">نادراً</button>
            <button class="sq-opt" onclick="pick(this,2,'combo')">T-zone فقط</button>
            <button class="sq-opt" onclick="pick(this,2,'normal')">أحياناً</button>
            <button class="sq-btn" onclick="next(3)">التالي</button>
        </div>

        <!-- 4 -->
        <div class="sq-step" id="q3">
            <div class="sq-qtext">مع المرطب بشرتك؟</div>
            <button class="sq-opt" onclick="pick(this,3,'oily')">تدهن بسرعة</button>
            <button class="sq-opt" onclick="pick(this,3,'dry')">تتشربه فوراً</button>
            <button class="sq-opt" onclick="pick(this,3,'combo')">مناطق مختلفة</button>
            <button class="sq-opt" onclick="pick(this,3,'normal')">ممتاز</button>
            <button class="sq-btn" onclick="next(4)">التالي</button>
        </div>

        <!-- 5 -->
        <div class="sq-step" id="q4">
            <div class="sq-qtext">بالحر؟</div>
            <button class="sq-opt" onclick="pick(this,4,'oily')">تلمع كثير</button>
            <button class="sq-opt" onclick="pick(this,4,'dry')">تجف</button>
            <button class="sq-opt" onclick="pick(this,4,'combo')">T-zone يزيد</button>
            <button class="sq-opt" onclick="pick(this,4,'normal')">لا تغيير</button>
            <button class="sq-btn" onclick="next(5)">التالي</button>
        </div>

        <!-- 6 -->
        <div class="sq-step" id="q5">
            <div class="sq-qtext">ملمس البشرة؟</div>
            <button class="sq-opt" onclick="pick(this,5,'oily')">دهنية</button>
            <button class="sq-opt" onclick="pick(this,5,'dry')">خشنة</button>
            <button class="sq-opt" onclick="pick(this,5,'combo')">مختلطة</button>
            <button class="sq-opt" onclick="pick(this,5,'normal')">ناعمة</button>
            <button class="sq-btn" onclick="showResult()">عرض النتيجة</button>
        </div>

        <!-- RESULT -->
        <div class="sq-step" id="result">
            <div class="sq-result" id="resultBox"></div>
        </div>

    </div>
</div>

<script>
    let answers = {};

    function sqToggle(){
        document.getElementById("skin-quiz-panel").classList.toggle("open");
    }

    /* اختيار جواب */
    function pick(el, q, type){
        answers[q] = type;

        let siblings = el.parentNode.querySelectorAll(".sq-opt");
        siblings.forEach(b => b.classList.remove("selected"));
        el.classList.add("selected");
    }

    /* تنقل */
    function next(n){
        document.querySelector(".sq-step.active").classList.remove("active");
        document.getElementById("q"+n).classList.add("active");
    }

    /* حساب النتيجة */
    function getType(){
        let count = {oily:0,dry:0,combo:0,normal:0};

        Object.values(answers).forEach(v=>{
            count[v]++;
        });

        return Object.keys(count).reduce((a,b)=>
            count[a]>count[b]?a:b
        );
    }

    /* النتائج + الروتين */
    const data = {
        oily:{
            title:"بشرة دهنية 💧",
            routine:[
                "غسول جل",
                "تونر ساليسيليك",
                "مرطب خفيف",
                "واقي شمس"
            ]
        },
        dry:{
            title:"بشرة جافة 🌸",
            routine:[
                "غسول كريمي",
                "سيروم ترطيب",
                "كريم ثقيل",
                "زيت ليلي"
            ]
        },
        combo:{
            title:"بشرة مختلطة ⚖️",
            routine:[
                "غسول متوازن",
                "مرطب خفيف",
                "علاج T-zone",
                "واقي شمس"
            ]
        },
        normal:{
            title:"بشرة طبيعية ✨",
            routine:[
                "غسول لطيف",
                "مرطب يومي",
                "واقي شمس",
                "فيتامين C"
            ]
        }
    };

    /* عرض النتيجة + حفظ LocalStorage */
    function showResult(){

        let type = getType();
        let r = data[type];

        localStorage.setItem("skinType", type);

        document.querySelector(".sq-step.active").classList.remove("active");
        document.getElementById("result").classList.add("active");

        document.getElementById("resultBox").innerHTML = `
    <h2>${r.title}</h2>
    <p>روتينك:</p>
    <ul>
      ${r.routine.map(i=>`<li>${i}</li>`).join("")}
    </ul>

    <button class="sq-btn" onclick="goShop('${type}')">
      shop now! 🛍️
    </button>
  `;
    }

    /* ربط الشوب */
    function goShop(type){
        window.location.href = "shop.html?skin=" + type;
    }

    /* إذا رجع المستخدم */
    window.onload = ()=>{
        let saved = localStorage.getItem("skinType");
        if(saved){
            console.log("Last skin type:", saved);
        }
    }
</script>

<!-- ================= END ================= -->
</body>
</html>