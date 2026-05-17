// ========== TOGGLE ICONS OVERLAY ==========


fetch('navbar.html')
    .then(response => response.text())
    .then(data => {
      document.getElementById('navbar-container').innerHTML = data;
    })
    .catch(error => console.log('Error loading navbar:', error));

function toggleIcons(element){
    element.classList.toggle("active");
}
function sqToggle() {
    document.getElementById('skin-quiz-panel').classList.toggle('open');
}

// ========== GALLERY DRAG FUNCTIONALITY ==========
const gallery = document.getElementById("gallery");

if (gallery) {
    let isDown = false;
    let startX;
    let scrollLeft;

    // عند الضغط
    gallery.addEventListener("mousedown", (e) => {
        isDown = true;
        gallery.style.cursor = "grabbing";
        startX = e.pageX;
        scrollLeft = gallery.scrollLeft;
    });

    // لما تتركي
    gallery.addEventListener("mouseup", () => {
        isDown = false;
        gallery.style.cursor = "grab";
    });

    gallery.addEventListener("mouseleave", () => {
        isDown = false;
        gallery.style.cursor = "grab";
    });

    // الحركة
    gallery.addEventListener("mousemove", (e) => {
        if (!isDown) return;

        e.preventDefault();

        const x = e.pageX;
        const walk = (x - startX) * 1.5;
        gallery.scrollLeft = scrollLeft - walk;
    });
}
