const container = document.getElementById("container");

const signUpBtn = document.getElementById("signUpBtn");
const signInBtn = document.getElementById("signInBtn");

fetch('navbar.html')
    .then(response => response.text())
    .then(data => {
      document.getElementById('navbar-container').innerHTML = data;
    })
    .catch(error => console.log('Error loading navbar:', error)); 
signUpBtn.addEventListener("click", () => {
    container.classList.add("active");
});

signInBtn.addEventListener("click", () => {
    container.classList.remove("active");
});



