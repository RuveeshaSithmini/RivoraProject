document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll("#button1");
    
    buttons.forEach(button => {
        button.addEventListener("click", function () {
            alert("Item added to cart!");
        });
    });



    // Smooth scroll for navigation
    document.querySelectorAll("nav ul li a").forEach(anchor => {
        anchor.addEventListener("click", function (e) {
            if (this.hash !== "") {
                e.preventDefault();
                const hash = this.hash;
                document.querySelector(hash).scrollIntoView({
                    behavior: "smooth"
                });
            }
        });
    });
});


// JavaScript for search and category filtering
document.addEventListener("DOMContentLoaded", function () {
    // Search functionality
    document.getElementById("search").addEventListener("input", function () {
        let filter = this.value.toLowerCase();
        let products = document.querySelectorAll(".product");
        
        products.forEach(product => {
            let title = product.querySelector("h3").textContent.toLowerCase();
            if (title.includes(filter)) {
                product.style.display = "block";
            } else {
                product.style.display = "none";
            }
        });
    });



// images slider
let slideIndex = 0;
showSlides();

function showSlides() {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}
  slides[slideIndex-1].style.display = "block";
  setTimeout(showSlides, 2000); // Change image every 2 seconds
}

    // Category filtering
    document.querySelectorAll(".category").forEach(category => {
        category.addEventListener("click", function () {
            let selectedCategory = this.getAttribute("href").replace(".html", "");
            localStorage.setItem("selectedCategory", selectedCategory);
            window.location.href = "category.html";
        });
    });



    // Load category products on category.html
    if (window.location.pathname.includes("category.html")) {
        let selectedCategory = localStorage.getItem("selectedCategory");
        document.getElementById("category-title").textContent = selectedCategory.charAt(0).toUpperCase() + selectedCategory.slice(1);
        let products = document.querySelectorAll(".product");
        
        products.forEach(product => {
            if (product.getAttribute("data-category") === selectedCategory) {
                product.style.display = "block";
            } else {
                product.style.display = "none";
            }
        });
    }
});

