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

<section class="dlf-box-login">
<div class="dfl-box">

    <div class="dfl-heading">
        <h2>Welcome <span>Back</span></h2>

        <p>
            Log in to your account and continue<br>
            your delicious journey!
        </p>
    </div>

<form action="login.php" method="POST" class="dfl-form">

    <!-- Email -->
    <div class="dfl-field">

        <span class="dfl-field-icon">♙</span>

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
        >

    </div>


    <!-- Password -->
    <div class="dfl-field">

        <span class="dfl-field-icon">♙</span>

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <span class="dfl-eye-icon">◉</span>

    </div>


    <!-- Remember -->
    <div class="dfl-options">

        <label class="dfl-remember">

            <input
                type="checkbox"
                name="remember"
            >

            <span>Remember me</span>

        </label>


        <a href="#" class="dfl-forgot">
            Forgot Password?
        </a>

    </div>


    <!-- Login -->
    <button
        type="submit"
        class="dfl-login-btn"
    >
        Log In
        <span>→</span>
    </button>


    <!-- Divider -->
    <div class="dfl-divider">

        <span></span>

        <p>Or</p>

        <span></span>

    </div>


    <!-- Google -->
    <button
        type="button"
        class="dfl-google-btn"
    >
        <span class="dfl-google-letter">G</span>
        Continue with Google
    </button>


    <!-- Signup -->
    <p class="dfl-signup">

        Don't have an account?

        <a href="signup-page.php">
            Sign Up
        </a>

    </p>

</form>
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

</div>
</section>

<script src="responsive.js"></script>
</body>
</html>