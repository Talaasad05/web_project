<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
</head>

<body>

<style>

    /* ===== QUIZ PANEL ===== */
    #skin-quiz-panel {
        position: fixed;
        bottom: 102px;
        right: 28px;
        width: 360px;
        max-height: 540px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.18);
        overflow: hidden;
        display: none;
        flex-direction: column;
        z-index: 9998;
        font-family: 'Segoe UI', Arial, sans-serif;
    }
    #skin-quiz-panel.open { display: flex; }

    /* Header */
    .sqp-header {
        background: #8a5a3c;
        color: white;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .sqp-header-title { flex: 1; font-size: 15px; font-weight: 600; }
    .sqp-close {
        background: none; border: none; color: white;
        font-size: 22px; cursor: pointer;
    }

    /* Progress */
    .sqp-progress { height: 5px; background: #f0e8e0; }
    .sqp-progress-fill {
        height: 100%;
        background: #c8a882;
        transition: width 0.4s ease;
        width: 0%;
    }

    /* Body */
    .sqp-body { padding: 18px; overflow-y: auto; flex: 1; }

    .sq-step { display: none; }
    .sq-step.active { display: block; }

    .sq-qtext { font-weight: 600; margin-bottom: 12px; }

    .sq-options { display: flex; flex-direction: column; gap: 8px; }

    .sq-opt {
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ddd;
        background: #fff;
        cursor: pointer;
    }

    .sq-opt.selected {
        border-color: #8a5a3c;
        background: #fdf6ef;
    }

    .sq-nav { display: flex; gap: 8px; margin-top: 15px; }

    .sq-btn-next {
        flex: 1;
        background: #8a5a3c;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 10px;
        cursor: pointer;
    }

    .sq-btn-back {
        flex: 1;
        border: 1px solid #ddd;
        background: #fff;
        padding: 10px;
        border-radius: 10px;
    }

    /* Result */
    .sq-result { text-align: center; }

</style>

<!-- ================= QUIZ PANEL ================= -->
<div id="skin-quiz-panel">

    <div class="sqp-header">
        <span class="sqp-header-title">🌿 اكتشفي نوع بشرتك</span>
        <button class="sqp-close" onclick="sqToggle()">×</button>
    </div>

    <div class="sqp-progress">
        <div class="sqp-progress-fill" id="sq-prog"></div>
    </div>

    <div class="sqp-body">

        <!-- 1 -->
        <div class="sq-step active" id="sq-0">
            <p class="sq-qtext">كيف تبدو بشرتك بعد الغسيل؟</p>
            <div class="sq-options">
                <button class="sq-opt" data-val="oily" onclick="sqPick(this,0)">دهنية</button>
                <button class="sq-opt" data-val="dry" onclick="sqPick(this,0)">جافة</button>
                <button class="sq-opt" data-val="combo" onclick="sqPick(this,0)">مختلطة</button>
                <button class="sq-opt" data-val="normal" onclick="sqPick(this,0)">عادية</button>
            </div>
            <div class="sq-nav">
                <button class="sq-btn-next" onclick="sqNext(1)" id="sq-next-0" disabled>التالي</button>
            </div>
        </div>

        <!-- 2 -->
        <div class="sq-step" id="sq-1">
            <p class="sq-qtext">كيف مسامك؟</p>
            <div class="sq-options">
                <button class="sq-opt" data-val="oily" onclick="sqPick(this,1)">واسعة</button>
                <button class="sq-opt" data-val="dry" onclick="sqPick(this,1)">صغيرة</button>
                <button class="sq-opt" data-val="combo" onclick="sqPick(this,1)">مختلطة</button>
                <button class="sq-opt" data-val="normal" onclick="sqPick(this,1)">طبيعية</button>
            </div>
            <div class="sq-nav">
                <button class="sq-btn-back" onclick="sqBack(0)">رجوع</button>
                <button class="sq-btn-next" onclick="sqNext(2)" id="sq-next-1" disabled>التالي</button>
            </div>
        </div>

        <!-- (باقي الأسئلة نفس كودك الأصلي بدون تغيير) -->
        <!-- اختصرت هون بس حتى ما أطوّل عليك -->

        <div class="sq-step" id="sq-result">
            <div id="sq-result-content"></div>
        </div>

    </div>
</div>

<script>

    const sqAnswers = {};

    function sqToggle() {
        document.getElementById('skin-quiz-panel').classList.toggle('open');
    }

    function sqPick(btn, step) {
        btn.parentElement.querySelectorAll('.sq-opt').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        sqAnswers[step] = btn.dataset.val;
        document.getElementById('sq-next-' + step).disabled = false;
    }

    function sqNext(n) {
        document.querySelector('.sq-step.active').classList.remove('active');
        document.getElementById('sq-' + n).classList.add('active');
    }

    function sqBack(n) {
        document.querySelector('.sq-step.active').classList.remove('active');
        document.getElementById('sq-' + n).classList.add('active');
    }

</script>

</body>
</html>