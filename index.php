<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DRAZO Food House</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

</head>

<body>

    <!-- =====================================================
         NAVBAR
    ====================================================== -->

    <header class="dh-main-header">

        <nav class="dh-navigation">

            <!-- Logo -->
            <a href="#" class="dh-logo">

                <span class="dh-logo-symbol">🍳</span>

                <span class="dh-logo-text">
                    <strong>DRAZO</strong>
                    <small>Food House</small>
                </span>

            </a>


            <!-- Menu -->
            <ul class="dh-menu-list">

                <li>
                    <a href="index.php" class="dh-menu-active">Home</a>
                </li>

                <li>
                    <a href="menu.php">Menu</a>
                </li>

                <li>
                    <a href="about.php">About</a>
                </li>

                <li>
                    <a href="contact.php">Contact</a>
                </li>

            </ul>


            <!-- Full Search Bar -->
            <div class="dh-search-box">

                <input
                    type="text"
                    placeholder="Search for food..."
                >

                <button type="button">
                    🔍
                </button>

            </div>

         

            <!-- Right Icons -->
            <div class="dh-header-actions">
                   <div class="dh-location-wrapper">

    <input type="checkbox" id="dh-location-toggle">

    <label for="dh-location-toggle" class="dh-location-btn">
        <i class="fa-solid fa-location-dot"></i>
        <span>Location</span>
        <i class="fa-solid fa-chevron-down"></i>
    </label>

    <div class="dh-location-dropdown">

        <div class="dh-location-heading">
            <i class="fa-solid fa-location-dot"></i>

            <div>
                <h3>Select Your Location</h3>
                <p>Choose your city or area</p>
            </div>
        </div>

        <div class="dh-location-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search your area...">
        </div>

        <h4 class="dh-popular-title">
            <i class="fa-solid fa-location-crosshairs"></i>
            Popular Locations
        </h4>

        <div class="dh-location-list">

            <div class="dh-location-item active">
                <i class="fa-solid fa-location-dot"></i>
                <span>Gujrat</span>
                <i class="fa-solid fa-check"></i>
            </div>

            <div class="dh-location-item">
                <i class="fa-solid fa-location-dot"></i>
                <span>Mumbai</span>
            </div>

            <div class="dh-location-item">
                <i class="fa-solid fa-location-dot"></i>
                <span>Delhi</span>
            </div>

            <div class="dh-location-item">
                <i class="fa-solid fa-location-dot"></i>
                <span>Chennai</span>
            </div>

            <div class="dh-location-item">
                <i class="fa-solid fa-location-dot"></i>
                <span>Bangalore</span>
            </div>

        </div>

        <div class="dh-current-location">
            <i class="fa-solid fa-location-crosshairs"></i>
            <span>Use My Current Location</span>
        </div>

    </div>
</div>

                <a href="login-page.php" class="dh-action-icon">
                    👤 Login
                </a>

                <a href="cart.php" class="dh-action-cart">
                    🛒 Cart
                 <span id="cart-count">0</span>
                </a>

            </div>


            <!-- Mobile Button -->
            <button class="dh-mobile-menu">
                ☰
            </button>

        </nav>

    </header>


    <!-- =====================================================
         MAIN
    ====================================================== -->

    <main>


        <!-- =================================================
             HERO SECTION
        ================================================== -->

        <section class="dh-hero-section">

            <!-- Left Content -->
            <div class="dh-hero-content">

                <p class="dh-hero-small-text">
                    Good Food • Fresh Ingredients • Fast Delivery
                </p>

                <h1>
                    Delicious Food
                    <br>
                    <span>For Every Mood</span>
                </h1>

                <p class="dh-hero-description">
                    Order your favorite food from DRAZO Food House
                    and enjoy fresh, tasty and delicious meals at your
                    home.
                </p>


                <div class="dh-hero-buttons">

                    <a href="cart.php" class="dh-order-button">
                        Order Now
                        <span>→</span>
                    </a>

                    <a href="menu.php" class="dh-view-button">
                        View Menu
                    </a>

                </div>

                <a href="admin-login.php" class="dh-admin-link">⚙ Admin Login</a>

            </div>


            <!-- Featured food slideshow -->
            <div class="dh-hero-visual" role="region" aria-label="Featured food slideshow">
                <img class="dh-hero-slide is-active" src="ing/hero-burger.jpg" alt="Juicy double cheeseburger" aria-hidden="false">
                <img class="dh-hero-slide" src="ing/hero-pizza.jpg" alt="Freshly baked Margherita pizza" aria-hidden="true">
                <img class="dh-hero-slide" src="ing/hero-fries.jpg" alt="Crispy golden French fries" aria-hidden="true">
                <img class="dh-hero-slide" src="ing/hero-shake.jpg" alt="Chocolate milkshake topped with whipped cream" aria-hidden="true">

                <div class="dh-taste-label">
                    <span>Taste</span>
                    <strong>The Best</strong>
                </div>

                <div class="dh-hero-slider-controls" aria-label="Slideshow controls">
                    <button type="button" data-slide-prev aria-label="Previous food image" title="Previous">‹</button>
                    <button type="button" data-slide-toggle aria-label="Pause slideshow" title="Pause slideshow">Ⅱ</button>
                    <button type="button" data-slide-next aria-label="Next food image" title="Next">›</button>
                </div>

            </div>

        </section>



        <!-- =================================================
             FEATURES
        ================================================== -->

        <section class="dh-feature-area">

            <div class="dh-feature-item">

                <div class="dh-feature-icon">
                    🚚
                </div>

                <div>
                    <h3>Fast Delivery</h3>
                    <p>At Your Doorstep</p>
                </div>

            </div>


            <div class="dh-feature-item">

                <div class="dh-feature-icon">
                    🌿
                </div>

                <div>
                    <h3>Fresh & Healthy</h3>
                    <p>Fresh Ingredients</p>
                </div>

            </div>


            <div class="dh-feature-item">

                <div class="dh-feature-icon">
                    🛡️
                </div>

                <div>
                    <h3>Secure Payment</h3>
                    <p>Safe & Secure</p>
                </div>

            </div>


            <div class="dh-feature-item">

                <div class="dh-feature-icon">
                    ☎️
                </div>

                <div>
                    <h3>24/7 Support</h3>
                    <p>We Are Here</p>
                </div>

            </div>

        </section>



        <!-- =================================================
             POPULAR FOOD
        ================================================== -->

        <section class="dh-popular-section">

            <div class="dh-section-heading">

                <div>

                    <p>Our Menu</p>

                    <h2>Popular Items</h2>

                    <span>
                        Our most loved food items
                    </span>

                </div>

                <a href="menu.php">
                    View All →
                </a>

            </div>


            <!-- Food Cards -->
            <div class="dh-food-grid">


                <!-- Burger -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="menu/bug2.avif"
                            alt="Cheese Burger"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>Cheese Burger</h3>

                        <div class="dh-food-bottom">

                            <strong>₹129</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>


                <!-- Pizza -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="menu/pizza2.avif"
                            alt="Margherita Pizza"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>Margherita Pizza</h3>

                        <div class="dh-food-bottom">

                            <strong>₹199</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>
                <!-- Pizza -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="menu/pizza13.avif"
                            alt="Margherita Pizza"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>Cheesey Pizza</h3>

                        <div class="dh-food-bottom">

                            <strong>₹249</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>
                <!-- Pizza -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="menu/cold2.webp"
                            alt="Margherita Pizza"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>Cold Drink</h3>

                        <div class="dh-food-bottom">

                            <strong>₹49</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>
                <!-- Pizza -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="menu/buge1.avif"
                            alt="Margherita Pizza"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>Cheesey Burger</h3>

                        <div class="dh-food-bottom">

                            <strong>₹129</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>
                <!-- Pizza -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="menu/pasta2.jpg"
                            alt="Margherita Pizza"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>Chilly pasta</h3>

                        <div class="dh-food-bottom">

                            <strong>₹119</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>


                <!-- Fries -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="ing/French Fries.avif"
                            alt="French Fries"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>French Fries</h3>

                        <div class="dh-food-bottom">

                            <strong>₹99</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>


                <!-- Shake -->
                <article class="dh-food-card">

                    <div class="dh-food-image">
                        <img
                            src="menu/cold1.avif"
                            alt="Chocolate Shake"
                        >
                    </div>

                    <div class="dh-food-information">

                        <h3>Chocolate Shake</h3>

                        <div class="dh-food-bottom">

                            <strong>₹149</strong>

                            <button>
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </article>

            </div>

        </section>

    </main>



    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dh-footer-area">


        <!-- Footer Main -->
        <div class="dh-footer-container">


            <!-- Brand -->
            <div class="dh-footer-brand">

                <div class="dh-footer-logo">

                    <span class="dh-footer-logo-icon">
                        🍳
                    </span>

                    <div>
                        <h2>DRAZO</h2>
                        <p>Food House</p>
                    </div>

                </div>

                <p class="dh-footer-copy">
                    © 2026 DRAZO Food House
                </p>

            </div>


            <!-- Company -->
            <div class="dh-footer-column">

                <h3>Company</h3>

                <a href="#">About Us</a>
                <a href="#">DRAZO Corporate</a>
                <a href="#">Careers</a>
                <a href="#">Team</a>
                <a href="#">DRAZO One</a>
                <a href="#">DRAZO Instamart</a>

            </div>


            <!-- Contact -->
            <div class="dh-footer-column">

                <h3>Contact us</h3>

                <a href="#">Help & Support</a>
                <a href="#">Partner With Us</a>
                <a href="#">Ride With Us</a>


                <h3 class="dh-legal-title">
                    Legal
                </h3>

                <a href="#">Terms & Conditions</a>
                <a href="#">Cookie Policy</a>
                <a href="#">Privacy Policy</a>

            </div>


            <!-- Available Cities -->
            <div class="dh-footer-column">

                <h3>Available in:</h3>

                <a href="#">Delhi</a>
                <a href="#">Mumbai</a>
                <a href="#">Bangalore</a>
                <a href="#">Hyderabad</a>
                <a href="#">Pune</a>

                <button class="dh-city-button">
                    100+ Cities
                    <span>⌃</span>
                </button>

            </div>


            <!-- Social -->
            <div class="dh-footer-column">

                <h3>Life at DRAZO</h3>

                <a href="#">Explore With DRAZO</a>
                <a href="#">DRAZO News</a>
                <a href="#">Food Stories</a>


                <h3 class="dh-social-title">
                    Social Links
                </h3>

                <div class="dh-social-icons">

                    <a href="#">in</a>
                    <a href="#">◎</a>
                    <a href="#">f</a>
                    <a href="#">p</a>
                    <a href="#">♥</a>

                </div>

            </div>

        </div>


        <!-- Footer Divider -->
        <div class="dh-footer-divider"></div>


        <!-- App Download -->
        <div class="dh-app-area">

            <h2>
                For better experience, download the
                DRAZO Food House app now
            </h2>


            <div class="dh-app-buttons">

                <a href="#" class="dh-store-button">

                    <span>●</span>

                    <div>
                        <small>Download on the</small>
                        <strong>App Store</strong>
                    </div>

                </a>


                <a href="#" class="dh-store-button">

                    <span>▶</span>

                    <div>
                        <small>GET IT ON</small>
                        <strong>Google Play</strong>
                    </div>

                </a>

            </div>

        </div>

    </footer>
<script>
    function updateCartCount() {

    let cart = JSON.parse(localStorage.getItem("foodCart")) || [];

    let totalQuantity = cart.reduce(function(total, item) {
        return total + item.quantity;
    }, 0);

    const cartCount = document.getElementById("cart-count");

    if (cartCount) {
        cartCount.textContent = totalQuantity;
    }
}

updateCartCount();


function updateCartCount() {

    let cart = JSON.parse(localStorage.getItem("foodCart")) || [];

    let totalQuantity = cart.reduce(function(total, item) {
        return total + item.quantity;
    }, 0);

    const cartCount = document.getElementById("cart-count");

    if (cartCount) {
        cartCount.textContent = totalQuantity;
    }
}

updateCartCount();


// ==========================================
// DRAZO HOME PAGE ANIMATIONS
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    // Hero animation
    const heroContent = document.querySelector(".dh-hero-content");
    const heroVisual = document.querySelector(".dh-hero-visual");

    if (heroContent) {
        heroContent.classList.add("dh-js-hero-left");
    }

    if (heroVisual) {
        heroVisual.classList.add("dh-js-hero-right");
    }


    // Food cards scroll animation
    const foodCards = document.querySelectorAll(".dh-food-card");

    const cardObserver = new IntersectionObserver(function(entries) {

        entries.forEach(function(entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add("dh-js-card-show");

                cardObserver.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.15
    });


    foodCards.forEach(function(card, index) {

        card.style.transitionDelay = (index * 0.08) + "s";

        cardObserver.observe(card);

    });


    // Feature animation
    const featureItems = document.querySelectorAll(".dh-feature-item");

    const featureObserver = new IntersectionObserver(function(entries) {

        entries.forEach(function(entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add("dh-js-feature-show");

                featureObserver.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.2
    });


    featureItems.forEach(function(item, index) {

        item.style.transitionDelay = (index * 0.1) + "s";

        featureObserver.observe(item);

    });


    // Food image hover animation
    const foodImages = document.querySelectorAll(".dh-food-image img");

    foodImages.forEach(function(image) {

        image.addEventListener("mouseenter", function() {

            image.classList.add("dh-js-image-zoom");

        });

        image.addEventListener("mouseleave", function() {

            image.classList.remove("dh-js-image-zoom");

        });

    });


    // Order button click animation
    const orderButton = document.querySelector(".dh-order-button");

    if (orderButton) {

        orderButton.addEventListener("click", function() {

            orderButton.classList.add("dh-js-button-click");

            setTimeout(function() {
                orderButton.classList.remove("dh-js-button-click");
            }, 400);

        });

    }


    // Add to Cart button animation
    const cartButtons = document.querySelectorAll(".dh-food-bottom button");

    cartButtons.forEach(function(button) {

        button.addEventListener("click", function() {

            button.classList.add("dh-js-cart-click");

            setTimeout(function() {
                button.classList.remove("dh-js-cart-click");
            }, 350);

        });

    });


    // Cart icon bounce
    const cartLink = document.querySelector(".dh-action-cart");

    if (cartLink) {

        cartLink.addEventListener("mouseenter", function() {

            cartLink.classList.add("dh-js-cart-bounce");

        });

        cartLink.addEventListener("mouseleave", function() {

            cartLink.classList.remove("dh-js-cart-bounce");

        });

    }


    // Navbar shadow while scrolling
    const header = document.querySelector(".dh-main-header");

    window.addEventListener("scroll", function() {

        if (window.scrollY > 40) {

            header.classList.add("dh-js-header-scroll");

        } else {

            header.classList.remove("dh-js-header-scroll");

        }

    });


    // Location items animation
    const locationItems = document.querySelectorAll(".dh-location-item");

    locationItems.forEach(function(item) {

        item.addEventListener("click", function() {

            locationItems.forEach(function(otherItem) {
                otherItem.classList.remove("active");
            });

            item.classList.add("active");

        });

    });

});

</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector(".dh-hero-visual");
    if (!slider) return;

    const slides = Array.from(slider.querySelectorAll(".dh-hero-slide"));
    const pauseButton = slider.querySelector("[data-slide-toggle]");
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let activeIndex = 0;
    let timer;
    let paused = reducedMotion;

    if (reducedMotion) {
        pauseButton.textContent = "▶";
        pauseButton.setAttribute("aria-label", "Play slideshow");
        pauseButton.title = "Play slideshow";
    }

    function showSlide(index) {
        activeIndex = (index + slides.length) % slides.length;
        slides.forEach(function (slide, slideIndex) {
            const active = slideIndex === activeIndex;
            slide.classList.toggle("is-active", active);
            slide.setAttribute("aria-hidden", String(!active));
        });
    }

    function scheduleNext() {
        clearInterval(timer);
        if (!paused) timer = setInterval(function () { showSlide(activeIndex + 1); }, 1000);
    }

    slider.querySelector("[data-slide-prev]").addEventListener("click", function () {
        showSlide(activeIndex - 1);
        scheduleNext();
    });
    slider.querySelector("[data-slide-next]").addEventListener("click", function () {
        showSlide(activeIndex + 1);
        scheduleNext();
    });
    pauseButton.addEventListener("click", function () {
        paused = !paused;
        pauseButton.textContent = paused ? "▶" : "Ⅱ";
        pauseButton.setAttribute("aria-label", paused ? "Play slideshow" : "Pause slideshow");
        pauseButton.title = paused ? "Play slideshow" : "Pause slideshow";
        scheduleNext();
    });
    document.addEventListener("visibilitychange", function () {
        if (document.hidden) clearInterval(timer);
        else scheduleNext();
    });

    showSlide(0);
    scheduleNext();
});
</script>
<script src="responsive.js"></script>
</body>
</html>