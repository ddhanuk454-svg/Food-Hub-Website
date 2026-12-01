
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
                    <a href="index.php">Home</a>
                </li>

                <li>
                    <a href="menu.php">Menu</a>
                </li>

                <li>
                    <a href="about.php">About</a>
                </li>

                <li>
                    <a href="contact.php" class="dh-menu-active">Contact</a>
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
    <!-- ================= CONTACT PAGE ================= -->

<section class="dfc-contact-page">

    <!-- Contact Hero -->
    <div class="dfc-contact-hero">

        <div class="dfc-contact-hero-text">
            <h1>
                <span>‹</span>
                Contact <strong>Us</strong>
                <span>›</span>
            </h1>

            <p>
                We'd love to hear from you! Get in touch with us for
                any questions, feedback or support.
            </p>
        </div>

    </div>


    <!-- Contact Information + Form -->
    <div class="dfc-contact-main">

        <!-- Left Information -->
        <div class="dfc-contact-info">

            <div class="dfc-info-box">
                <div class="dfc-info-icon">📍</div>

                <div>
                    <h3>Our Address</h3>
                    <p>
                        123 Food Street, Green Park,<br>
                        Rajkot, India
                    </p>
                </div>
            </div>


            <div class="dfc-info-box">
                <div class="dfc-info-icon">☎</div>

                <div>
                    <h3>Phone Number</h3>
                    <p>
                      IND  +91 91454 55528<br>
                      NEP  +977 98264 46139
                    </p>
                </div>
            </div>


            <div class="dfc-info-box">
                <div class="dfc-info-icon">✉</div>

                <div>
                    <h3>Email Us</h3>
                    <p>
                        support@drazofoodhouse.com<br>
                        We reply within 24 hours
                    </p>
                </div>
            </div>


            <div class="dfc-info-box">
                <div class="dfc-info-icon">◷</div>

                <div>
                    <h3>Opening Hours</h3>
                    <p>
                        Monday - Sunday<br>
                        10:00 AM - 10:00 PM
                    </p>
                </div>
            </div>


            <!-- Small Food Image -->
            <div class="dfc-info-food">
                <img src="ing/photoi.png" alt="Burger">

                <span>
                    Fresh Food<br>
                    Always!
                </span>
            </div>

        </div>


        <!-- Contact Form -->
        <div class="dfc-message-card">

            <div class="dfc-message-heading">
                <div class="dfc-message-icon">➤</div>

                <div>
                    <h2>Send Us a Message</h2>
                    <p>
                        Fill out the form below and we'll get back to
                        you as soon as possible.
                    </p>
                </div>
            </div>


            <form class="dfc-contact-form">

                <div class="dfc-form-group">
                    <label>Your Name *</label>
                    <input
                        type="text"
                        placeholder="Enter your name" required
                    >
                </div>


                <div class="dfc-form-group">
                    <label>Your Email *</label>
                    <input
                        type="email"
                        placeholder="Enter your email address" required
                    >
                </div>


                <div class="dfc-form-group">
                    <label>Subject</label>

                    <select required>
                        <option>Select a subject</option>
                        <option>Order Related</option>
                        <option>Feedback</option>
                        <option>Support</option>
                        <option>Other</option>
                    </select>
                </div>


                <div class="dfc-form-group">
                    <label>Your Message *</label>

                    <textarea
                        placeholder="Write your message here..." required
                    ></textarea>
                </div>


                <button type="submit" class="dfc-send-button">
                    ➤ Send Message
                </button>

            </form submit>

        </div>

    </div>


    <!-- Find Us -->
    <div class="dfc-find-section">

        <div class="dfc-find-content">

            <div class="dfc-find-title">
                <div class="dfc-find-icon">📍</div>

                <h2>Find Us</h2>
            </div>

            <p class="dfc-find-description">
                Visit our restaurant and enjoy the best food in town.
                We are always happy to see you!
            </p>


            <div class="dfc-location-detail">
                <span>📍</span>

                <div>
                    <strong>Address</strong>
                    <p>
                        123 Food Street, Green Park,<br>
                        Rajkot, 210001
                    </p>
                </div>
            </div>


            <div class="dfc-location-detail">
                <span>☎</span>

                <div>
                    <strong>Phone</strong>
                    <p>+91 91454 55528</p>
                </div>
            </div>


            <div class="dfc-location-detail">
                <span>◷</span>

                <div>
                    <strong>Open Hours</strong>
                    <p>Mon - Sun, 10:00 AM - 10:00 PM</p>
                </div>
            </div>

        </div>


        <!-- Map -->
        <div class="dfc-map-area">

            <img
                src="ing/iii.png"
                alt="DRAZO Food House Location"
            >

            <div class="dfc-map-marker">
                📍
            </div>

            <div class="dfc-map-label">
                <strong>DRAZO Food House</strong>
                <small>123 Food Street, Green Park</small>
            </div>

        </div>

    </div>


    <!-- Bottom Order Banner -->
    <div class="dfc-contact-order">

        <div class="dfc-order-text">

            <h2>
                Hungry?
            </h2>

            <p>
                Order Your <strong>Favorite Food!</strong>
            </p>

            <a href="menu.php" class="dfc-order-btn">
                🛒 Order Now →
            </a>

        </div>


        <div class="dfc-order-food">
            <img
                src="ing/photoi.png"
                alt="Order Food"
            >
        </div>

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