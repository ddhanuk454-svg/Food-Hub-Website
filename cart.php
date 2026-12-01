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
    <section class="food-cart-section">

    <div class="food-cart-heading">
        <h1>🛒 <span>Your Cart</span></h1>
        <p>Review your items and proceed to checkout.</p>
    </div>

    <div class="food-cart-layout">

<div class="food-cart-box">

    <div class="food-cart-header">
        <span>Product</span>
        <span>Price</span>
        <span>Quantity</span>
        <span>Total</span>
        <span>Remove</span>
    </div>

    <!-- Products will come from localStorage -->
    <div id="food-cart-products"></div>

    <a href="menu.php" class="food-continue-shopping">
        ← Continue Shopping
    </a>

</div>

        <!-- Order Summary -->
        <div class="food-order-summary">

            <h2>Order Summary</h2>

            <div class="food-summary-row">
                <span>Subtotal (<span id="food-item-count">3</span> items)</span>
                <strong id="food-subtotal">₹547</strong>
            </div>

            <div class="food-summary-row">
                <span>Shipping</span>
                <strong class="food-free-shipping">Free</strong>
            </div>

            <div class="food-summary-row">
                <span>Tax (10%)</span>
                <strong id="food-tax">₹55</strong>
            </div>

            <div class="food-summary-line"></div>

            <div class="food-final-total">
                <span>Total</span>
                <strong id="food-grand-total">₹602</strong>
            </div>

        
            <button class="food-checkout-btn" onclick="window.location.href='checkout.php'">
                 🔒 Proceed to Checkout
            </button>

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

let cart = JSON.parse(localStorage.getItem("foodCart")) || [];

const cartProducts = document.getElementById("food-cart-products");


function displayCart() {

    cartProducts.innerHTML = "";

    if (cart.length === 0) {

        cartProducts.innerHTML = `
            <div style="padding:30px;text-align:center;color:black;">
                <h2>Your Cart is Empty</h2>
                <p>Add some delicious food from the Menu.</p>
            </div>
        `;

        updateSummary();
        return;
    }


    cart.forEach(function(product, index) {

        const item = document.createElement("div");

        item.className = "food-cart-item";

        item.innerHTML = `

            <div class="food-product-info">

                <img src="${product.image}" alt="${product.name}">

                <div>
                    <h3>${product.name}</h3>
                    <p>Delicious & Fresh</p>
                    <small>Freshly Prepared</small>
                </div>

            </div>

            <div class="food-product-price">
                ₹${product.price}
            </div>

            <div class="food-quantity-control">

                <button onclick="decreaseQuantity(${index})">
                    −
                </button>

                <span class="food-qty-value">
                    ${product.quantity}
                </span>

                <button onclick="increaseQuantity(${index})">
                    +
                </button>

            </div>

            <div class="food-item-total">
                ₹${product.price * product.quantity}
            </div>

            <button 
                class="food-remove-btn"
                onclick="removeProduct(${index})">
                🗑
            </button>
        `;

        cartProducts.appendChild(item);

    });

    updateSummary();
}


function increaseQuantity(index) {

    cart[index].quantity++;

    saveCart();

}


function decreaseQuantity(index) {

    if (cart[index].quantity > 1) {

        cart[index].quantity--;

    } else {

        cart.splice(index, 1);

    }

    saveCart();

}


function removeProduct(index) {

    cart.splice(index, 1);

    saveCart();

}


function saveCart() {

    localStorage.setItem(
        "foodCart",
        JSON.stringify(cart)
    );

    displayCart();

}


function updateSummary() {

    let subtotal = 0;
    let totalItems = 0;

    cart.forEach(function(product) {

        subtotal += product.price * product.quantity;

        totalItems += product.quantity;

    });


    const tax = Math.round(subtotal * 0.10);

    const total = subtotal + tax;


    document.getElementById("food-subtotal").textContent =
        "₹" + subtotal;

    document.getElementById("food-tax").textContent =
        "₹" + tax;

    document.getElementById("food-grand-total").textContent =
        "₹" + total;

    document.getElementById("food-item-count").textContent =
        totalItems;

}


displayCart();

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