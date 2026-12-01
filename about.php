<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DRAZO Food House</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="script.js"></script>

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
                    <a href="index.php">Home</a>
                </li>

                <li>
                    <a href="menu.php">Menu</a>
                </li>

                <li>
                    <a href="about.php" class="dh-menu-active">About</a>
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
<!-- ================= DRAZO FOOD HOUSE ABOUT PAGE ================= -->

<section class="dfo-about-main">

    <div class="dfo-about-wrap">

        <!-- LEFT CONTENT -->
        <div class="dfo-about-text">

            <div class="dfo-about-small-title">
                About Us
                <span></span>
            </div>

            <h1>
                Our Story
                <strong>Tastes Better Together</strong>
            </h1>

            <p class="dfo-about-para">
                At DRAZO Food House, we believe that great food brings
                people together. Our journey started with a simple idea —
                to serve fresh, tasty and high-quality food, made with
                love and care.
            </p>


            <!-- FEATURES -->
            <div class="dfo-about-features">

                <div class="dfo-about-feature">
                    <div class="dfo-feature-circle">🍃</div>

                    <div>
                        <h3>Fresh Ingredients</h3>
                        <p>Always Fresh</p>
                    </div>
                </div>


                <div class="dfo-about-feature">
                    <div class="dfo-feature-circle">👨‍🍳</div>

                    <div>
                        <h3>Expert Chefs</h3>
                        <p>Skilled & Professional</p>
                    </div>
                </div>


                <div class="dfo-about-feature">
                    <div class="dfo-feature-circle">♥</div>

                    <div>
                        <h3>Happy Customers</h3>
                        <p>Our Priority</p>
                    </div>
                </div>

            </div>

        </div>


        <!-- RIGHT IMAGE -->
        <div class="dfo-about-photo">

            <div class="dfo-food-message">
                Good Food
                <br>
                Good Mood
                <span>♥</span>
            </div>

            <div class="dfo-photo-shape">
                <img src="ing/img3.png"
                     alt="DRAZO Food House Chef">
            </div>

        </div>

    </div>

</section>


<!-- ================= OUR JOURNEY ================= -->

<section class="dfo-journey">

    <div class="dfo-journey-wrap">

        <!-- Journey Text -->
        <div class="dfo-journey-content">

            <div class="dfo-journey-label">
                Our Journey
                <span></span>
            </div>

            <h2>
                From a small kitchen to your home
            </h2>

            <p>
                What started as a small kitchen with a big dream has now
                become a trusted food brand. We are grateful to every
                customer who has been a part of our journey.
            </p>

            <a href="contact.php" class="dfo-journey-button">
                Learn More
                <span>→</span>
            </a>

        </div>


        <!-- Journey Image -->
        <div class="dfo-journey-photo">

            <img src="ing/img4.jpeg"
                 alt="Fresh Food">

            <div class="dfo-journey-note">
                Real Food<br>
                Real People<br>
                Real Stories
                <b>♥</b>
            </div>

        </div>

    </div>

</section>
<!-- ================= OUR SPECIALTIES ================= -->

<section class="dsp-specialties">

    <div class="dsp-section-heading">
        <div class="dsp-heading-label">
            <span>‹</span>
            Our Specialties
            <span>›</span>
        </div>

        <h2>
            Popular Food <strong>Categories</strong>
        </h2>

        <div class="dsp-heading-line"></div>
    </div>


    <div class="dsp-category-grid">

        <!-- Burger -->
        <div class="dsp-category-card">
            <div class="dsp-category-image">
                <img src="menu/bug3.avif" alt="Burgers">
            </div>

            <div class="dsp-category-icon dsp-burger-icon">🍔</div>

            <h3>Burgers</h3>
        </div>


        <!-- Pizza -->
        <div class="dsp-category-card">
            <div class="dsp-category-image">
                <img src="menu/pizza8.avif" alt="Pizza">
            </div>

            <div class="dsp-category-icon dsp-pizza-icon">🍕</div>

            <h3>Pizza</h3>
        </div>


        <!-- Sandwich -->
        <div class="dsp-category-card">
            <div class="dsp-category-image">
                <img src="menu/sand3.avif" alt="Sandwiches">
            </div>

            <div class="dsp-category-icon dsp-sandwich-icon">🥪</div>

            <h3>Sandwiches</h3>
        </div>


        <!-- Pasta -->
        <div class="dsp-category-card">
            <div class="dsp-category-image">
                <img src="menu/pasta2.jpg" alt="Pasta">
            </div>

            <div class="dsp-category-icon dsp-pasta-icon">🍝</div>

            <h3>Pasta</h3>
        </div>


        <!-- Dessert -->
        <div class="dsp-category-card">
            <div class="dsp-category-image">
                <img src="menu/cake1.avif" alt="Desserts">
            </div>

            <div class="dsp-category-icon dsp-dessert-icon">🧁</div>

            <h3>Desserts</h3>
        </div>

    </div>

</section>


<!-- ================= OUR MISSION ================= -->

<section class="dsp-mission">

    <div class="dsp-mission-content">

        <div class="dsp-mission-title">
            <span class="dsp-mission-symbol">🎯</span>
            <h2>Our Mission</h2>
        </div>

        <p class="dsp-mission-text">
            “Our mission is to serve delicious, fresh and quality food
            while making every meal special for our customers.”
        </p>

        <div class="dsp-mission-line"></div>


        <div class="dsp-mission-points">

            <div class="dsp-mission-point">
                <span>🍃</span>
                <b>Fresh Ingredients</b>
            </div>

            <div class="dsp-mission-point">
                <span>🛡️</span>
                <b>Quality Food</b>
            </div>

            <div class="dsp-mission-point">
                <span>♥</span>
                <b>Happy Customers</b>
            </div>

        </div>

    </div>


    <div class="dsp-mission-image">
        <img src="images/mission-burger.jpg" alt="DRAZO Burger">
    </div>

</section>


<!-- ================= CUSTOMER REVIEWS ================= -->

<section class="dsp-reviews">

    <div class="dsp-section-heading dsp-review-heading">

        <div class="dsp-heading-label">
            <span>‹</span>
            ⭐ Customer Reviews
            <span>›</span>
        </div>

        <div class="dsp-heading-line"></div>

    </div>


    <div class="dsp-review-grid">

        <!-- Review 1 -->
        <div class="dsp-review-card">

            <div class="dsp-review-user">

                <img src="ing/dhoni.jpeg"
                     alt="MS Dhoni">

                <div>
                    <h3>MS Dhoni</h3>

                    <div class="dsp-stars">
                        ★★★★★
                    </div>
                </div>

            </div>

            <p>
                “Amazing taste and fresh food! The burger was perfectly
                made. Highly recommended!”
            </p>

        </div>


        <!-- Review 2 -->
        <div class="dsp-review-card">

            <div class="dsp-review-user">

                <img src="ing/hardik.jpeg"
                     alt="Priya Singh">

                <div>
                    <h3>Hardik Pandya</h3>

                    <div class="dsp-stars">
                        ★★★★★
                    </div>
                </div>

            </div>

            <p>
                “Loved the pizza! Great quality and quick delivery.
                Will order again soon!”
            </p>

        </div>


        <!-- Review 3 -->
        <div class="dsp-review-card">

            <div class="dsp-review-user">

                <img src="ing/virat.jpeg"
                     alt="Amit Verma">

                <div>
                    <h3>Virat Kholi</h3>

                    <div class="dsp-stars">
                        ★★★★★
                    </div>
                </div>

            </div>

            <p>
                “The pasta and dessert were fantastic. Best food
                experience so far!”
            </p>

        </div>

    </div>

</section>


<!-- ================= FOOD GALLERY ================= -->

<section class="dsp-gallery">

    <div class="dsp-section-heading">

        <div class="dsp-heading-label">
            <span>‹</span>
            📷 Food Gallery
            <span>›</span>
        </div>

        <div class="dsp-heading-line"></div>

    </div>


    <div class="dsp-gallery-grid">

        <div class="dsp-gallery-item">
            <img src="menu/bug1.avif" alt="Burger">
        </div>

        <div class="dsp-gallery-item">
            <img src="menu/pizza1.avif" alt="Pizza">
        </div>

        <div class="dsp-gallery-item">
            <img src="menu/sand1.avif" alt="Sandwich">
        </div>

        <div class="dsp-gallery-item">
            <img src="menu/pasta1.avif  " alt="Pasta">
        </div>

        <div class="dsp-gallery-item">
            <img src="menu/cake1.avif" alt="Dessert">
        </div>

        <div class="dsp-gallery-item">
            <img src="menu/cold2.webp" alt="Milkshake">
        </div>

    </div>

</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="dsp-order-banner">

    <div class="dsp-order-content">

        <div class="dsp-order-small">
            <span>›</span>
            Hungry?
        </div>

        <h2>
            Let’s Get Your
            <strong>Favorite Food!</strong>
        </h2>

        <a href="menu.php" class="dsp-order-button">
            🛒
            Order Now
        </a>

    </div>


    <div class="dsp-order-image">
        <img src="images/order-burger.jpg" alt="Favorite Burger">
    </div>

</section>
    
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
</script>

<script src="responsive.js"></script>
</body>
</html>


