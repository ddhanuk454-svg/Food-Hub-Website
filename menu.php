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
                    <a href="menu.php" class="dh-menu-active">Menu</a>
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
    <!-- ================= MENU PAGE ================= -->

<section class="dfm-menu-page">

    <!-- Menu Hero -->
    <div class="dfm-menu-hero">

        <div class="dfm-menu-intro">
            <span>Our Menu</span>

            <h1>
                Delicious Food
                <br>
                <b>Freshly Made</b>
            </h1>

            <p>
                Explore our wide range of delicious meals
                prepared with fresh ingredients.
            </p>
        </div>

        <div class="dfm-menu-hero-image">
            <img src="ing/burg.jpeg" alt="Delicious Burger">
        </div>

    </div>


    <!-- Category Buttons -->
    <div class="dfm-category-row">

        <a href="#burgers" class="dfm-category-active">
            🍔 <span>All</span>
        </a>

        <a href="#burgers">
            🍔 <span>Burgers</span>
        </a>

        <a href="#pizzas">
            🍕 <span>Pizzas</span>
        </a>

        <a href="#sandwiches">
            🥪 <span>Sandwiches</span>
        </a>

        <a href="#pasta">
            🍝 <span>Pasta</span>
        </a>

        <a href="#drinks">
            🥤 <span>Drinks</span>
        </a>

        <a href="#desserts">
            🍰 <span>Desserts</span>
        </a>

    </div>


    <!-- ================= BURGERS ================= -->

    <div class="dfm-food-section" id="burgers">

        <div class="dfm-section-title">
            <div>
                <h2>🍔 Burgers</h2>
                <p>Juicy and freshly prepared burgers</p>
            </div>

            <a href="#">View All →</a>
        </div>


        <div class="dfm-food-list">

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/bug2.avif" alt="Cheese Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Cheese Burger</h3>
                    <p>Classic cheesy burger</p>

                    <div class="dfm-price-line">
                        <strong>₹129</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/bug1.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>BBQ Burger</h3>
                    <p>Smoky BBQ flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹159</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge1.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Burger King</h3>
                    <p>Burgers Fries Drinks</p>

                    <div class="dfm-price-line">
                        <strong>₹150</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge2.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Aura At The Top</h3>
                    <p>Cheese BWQ flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹129</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge3.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>McDonald's</h3>
                    <p>Wheat BBQ flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹149</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge4.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Yummy Bites</h3>
                    <p>Choclate flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹179</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge5.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Mahi Fast Food</h3>
                    <p>Chilly flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹145</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge6.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>The Burger House</h3>
                    <p>Smothly flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹142</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge7.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Food Lab</h3>
                    <p>Smooth cheese flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹129</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/buge8.avif" alt="BBQ Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Hari Om Burger</h3>
                    <p>Onion soft flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹139</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/bug3.avif" alt="Veg Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Burger</h3>
                    <p>Fresh crispy veg patty</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/bug4.avif" alt="Double Patty Burger">
                </div>

                <div class="dfm-card-details">
                    <h3>Double Patty Burger</h3>
                    <p>Double patty delight</p>

                    <div class="dfm-price-line">
                        <strong>₹189</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- ================= PIZZAS ================= -->

    <div class="dfm-food-section" id="pizzas">

        <div class="dfm-section-title">
            <div>
                <h2>🍕 Pizzas</h2>
                <p>Hot, cheesy and freshly baked</p>
            </div>

            <a href="#">View All →</a>
        </div>


        <div class="dfm-food-list">

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza1.avif" alt="Margherita Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Margherita Pizza</h3>
                    <p>Classic cheese pizza</p>

                    <div class="dfm-price-line">
                        <strong>₹199</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza2.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Farmhouse Pizza</h3>
                    <p>Loaded with vegetables</p>

                    <div class="dfm-price-line">
                        <strong>₹249</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza5.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Vegetable Pizza</h3>
                    <p>Chesey with vegetables</p>

                    <div class="dfm-price-line">
                        <strong>₹279</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza6.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Jelly Pizza</h3>
                    <p>Jelly with vegetables</p>

                    <div class="dfm-price-line">
                        <strong>₹259</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza7.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>House Pizza</h3>
                    <p>Loaded with Chilly</p>

                    <div class="dfm-price-line">
                        <strong>₹239</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza8.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Milt Pizza</h3>
                    <p>Cheese with milt</p>

                    <div class="dfm-price-line">
                        <strong>₹229</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza10.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>La Pino'z Pizza</h3>
                    <p>Loaded with Cheesey</p>

                    <div class="dfm-price-line">
                        <strong>₹219</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza11.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Crismy Pizza</h3>
                    <p>vegetables with Crismy</p>

                    <div class="dfm-price-line">
                        <strong>₹259</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza12.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Farm Pizza</h3>
                    <p>chine with Wheat</p>

                    <div class="dfm-price-line">
                        <strong>₹229</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza13.avif" alt="Farmhouse Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Cheppy Pizza</h3>
                    <p>Loaded with vegetables</p>

                    <div class="dfm-price-line">
                        <strong>₹239</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza3.avif" alt="Pepper Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Pepper Paneer Pizza</h3>
                    <p>Spicy paneer topping</p>

                    <div class="dfm-price-line">
                        <strong>₹269</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pizza4.avif" alt="Veg Pizza">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Supreme</h3>
                    <p>Loaded veggie pizza</p>

                    <div class="dfm-price-line">
                        <strong>₹229</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- ================= SANDWICHES ================= -->

    <div class="dfm-food-section" id="sandwiches">

        <div class="dfm-section-title">
            <div>
                <h2>🥪 Sandwiches</h2>
                <p>Fresh and tasty sandwiches</p>
            </div>

            <a href="#">View All →</a>
        </div>


        <div class="dfm-food-list">

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand1.avif" alt="Cheese Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Cheese Sandwich</h3>
                    <p>Grilled cheesy sandwich</p>

                    <div class="dfm-price-line">
                        <strong>₹119</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand2.avif" alt="Club Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Club Sandwich</h3>
                    <p>Classic club sandwich</p>

                    <div class="dfm-price-line">
                        <strong>₹149</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand5.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand6.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand7.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand8.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand9.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand10.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand11.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand12.jpg" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand3.avif" alt="Veg Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Veg Sandwich</h3>
                    <p>Fresh vegetable filling</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/sand4.avif" alt="Paneer Sandwich">
                </div>

                <div class="dfm-card-details">
                    <h3>Paneer Sandwich</h3>
                    <p>Soft paneer filling</p>

                    <div class="dfm-price-line">
                        <strong>₹139</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- ================= PASTA ================= -->

    <div class="dfm-food-section" id="pasta">

        <div class="dfm-section-title">
            <div>
                <h2>🍝 Pasta</h2>
                <p>Creamy and delicious pasta</p>
            </div>

            <a href="#">View All →</a>
        </div>


        <div class="dfm-food-list">

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta3.avif" alt="White Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>White Sauce Pasta</h3>
                    <p>Creamy white sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹179</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>



            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta1.avif" alt="Arrabbiata Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Arrabbiata Pasta</h3>
                    <p>Spicy Italian flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹189</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta5.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta6.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta7.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta8.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta9.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta10.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta11.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta12.jpg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta4.jpeg" alt="Red Sauce Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Red Sauce Pasta</h3>
                    <p>Rich tomato sauce</p>

                    <div class="dfm-price-line">
                        <strong>₹169</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/pasta2.jpg" alt="Pesto Pasta">
                </div>

                <div class="dfm-card-details">
                    <h3>Pesto Pasta</h3>
                    <p>Fresh pesto flavour</p>

                    <div class="dfm-price-line">
                        <strong>₹199</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- ================= DRINKS ================= -->

    <div class="dfm-food-section" id="drinks">

        <div class="dfm-section-title">
            <div>
                <h2>🥤 Drinks</h2>
                <p>Cool and refreshing drinks</p>
            </div>

            <a href="#">View All →</a>
        </div>


        <div class="dfm-food-list">

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold2.webp" alt="Cold Coffee">
                </div>

                <div class="dfm-card-details">
                    <h3>Cold Coffee</h3>
                    <p>Chilled creamy coffee</p>

                    <div class="dfm-price-line">
                        <strong>₹99</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold1.avif" alt="Chocolate Shake">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Shake</h3>
                    <p>Rich chocolate shake</p>

                    <div class="dfm-price-line">
                        <strong>₹149</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold5.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold6.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold7.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold8.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold9.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold10.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold11.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold12.jpg" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold3.avif" alt="Orange Juice">
                </div>

                <div class="dfm-card-details">
                    <h3>Orange Juice</h3>
                    <p>Fresh orange juice</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cold4.avif" alt="Lemon Soda">
                </div>

                <div class="dfm-card-details">
                    <h3>Lemon Soda</h3>
                    <p>Fresh fizzy drink</p>

                    <div class="dfm-price-line">
                        <strong>₹79</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- ================= DESSERTS ================= -->

    <div class="dfm-food-section" id="desserts">

        <div class="dfm-section-title">
            <div>
                <h2>🍰 Desserts</h2>
                <p>Sweet treats for you</p>
            </div>

            <a href="#">View All →</a>
        </div>


        <div class="dfm-food-list">

            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake1.avif" alt="Chocolate Cake">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Cake</h3>
                    <p>Soft chocolate cake</p>

                    <div class="dfm-price-line">
                        <strong>₹129</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake5.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake6.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake7.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake8.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake9.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake10.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake11.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake12.jpg" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake2.avif" alt="Brownie">
                </div>

                <div class="dfm-card-details">
                    <h3>Chocolate Brownie</h3>
                    <p>Warm chocolate brownie</p>

                    <div class="dfm-price-line">
                        <strong>₹109</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake3.avif" alt="Ice Cream">
                </div>

                <div class="dfm-card-details">
                    <h3>Vanilla Ice Cream</h3>
                    <p>Cool creamy dessert</p>

                    <div class="dfm-price-line">
                        <strong>₹89</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>


            <div class="dfm-food-card">
                <div class="dfm-card-picture">
                    <img src="menu/cake4.avif" alt="Fruit Bowl">
                </div>

                <div class="dfm-card-details">
                    <h3>Fresh Fruit Bowl</h3>
                    <p>Fresh seasonal fruits</p>

                    <div class="dfm-price-line">
                        <strong>₹119</strong>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>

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
const adminFoodCategories = {
    Burgers: "burgers",
    Pizzas: "pizzas",
    Sandwiches: "sandwiches",
    Pasta: "pasta",
    Drinks: "drinks",
    Desserts: "desserts"
};

try {
    const adminFoods = JSON.parse(localStorage.getItem("drazoAdminProducts") || "[]");

    adminFoods.forEach(function(product) {
        const categoryId = adminFoodCategories[product.category];
        const target = categoryId && document.querySelector("#" + categoryId + " .dfm-food-list");

        if (!target || !product.available || !product.name) return;

        const card = document.createElement("div");
        const picture = document.createElement("div");
        const image = document.createElement("img");
        const details = document.createElement("div");
        const name = document.createElement("h3");
        const description = document.createElement("p");
        const priceLine = document.createElement("div");
        const price = document.createElement("strong");
        const button = document.createElement("button");

        card.className = "dfm-food-card";
        picture.className = "dfm-card-picture";
        details.className = "dfm-card-details";
        priceLine.className = "dfm-price-line";
        image.src = product.image || "menu/bug1.avif";
        image.alt = product.name;
        name.textContent = product.name;
        description.textContent = product.description || "Freshly prepared for you";
        price.textContent = "₹" + Number(product.price || 0);
        button.type = "button";
        button.textContent = "Add to Cart";

        picture.appendChild(image);
        details.append(name, description, priceLine);
        priceLine.append(price, button);
        card.append(picture, details);
        target.appendChild(card);
    });
} catch (error) {
    console.error("Unable to load admin-managed menu items", error);
}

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

// search box js
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.querySelector(".dh-search-box input");
    const searchButton = document.querySelector(".dh-search-box button");

    function searchFood() {

        // Search text
        let searchText = searchInput.value
            .toLowerCase()
            .replace(/\s+/g, "");

        const sections = document.querySelectorAll(".dfm-food-section");

        sections.forEach(function (section) {

            const cards = section.querySelectorAll(".dfm-food-card");

            let found = false;

            cards.forEach(function (card) {

                const foodName = card.querySelector("h3")
                    .textContent
                    .toLowerCase()
                    .replace(/\s+/g, "");

                const foodDescription = card.querySelector("p")
                    .textContent
                    .toLowerCase()
                    .replace(/\s+/g, "");

                if (
                    searchText === "" ||
                    foodName.includes(searchText) ||
                    foodDescription.includes(searchText)
                ) {
                    card.style.display = "";
                    found = true;
                } else {
                    card.style.display = "none";
                }

            });

            // Hide complete category if no product found
            if (found || searchText === "") {
                section.style.display = "";
            } else {
                section.style.display = "none";
            }

        });
    }

    // Search button click
    searchButton.addEventListener("click", function () {
        searchFood();
    });

    // Press Enter to search
    searchInput.addEventListener("keydown", function (event) {

        if (event.key === "Enter") {
            event.preventDefault();
            searchFood();
        }

    });

});

document.addEventListener("DOMContentLoaded", function () {

    /* =====================================================
       1. ADD TO CART
    ===================================================== */

    const cartButtons = document.querySelectorAll(
        ".dfm-price-line button"
    );

    cartButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const card = this.closest(".dfm-food-card");

            const productName = card.querySelector("h3").textContent.trim();

            const productPrice = parseInt(
                card.querySelector("strong").textContent
                .replace("₹", "")
                .trim()
            );

            const productImage =
                card.querySelector("img").getAttribute("src");

            let cart =
                JSON.parse(localStorage.getItem("foodCart")) || [];

            const existingProduct = cart.find(function (item) {
                return item.name === productName;
            });

            if (existingProduct) {

                existingProduct.quantity++;

            } else {

                cart.push({
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    quantity: 1
                });

            }

            localStorage.setItem(
                "foodCart",
                JSON.stringify(cart)
            );

            updateCartCount();

            /* Button animation */

            const originalText = this.textContent;

            this.textContent = "✓ Added";

            this.style.transform = "scale(1.1)";

            setTimeout(() => {

                this.style.transform = "scale(1)";
                this.textContent = originalText;

            }, 800);

        });

    });


    /* =====================================================
       2. CART COUNT
    ===================================================== */

    function updateCartCount() {

        let cart =
            JSON.parse(localStorage.getItem("foodCart")) || [];

        let totalQuantity = cart.reduce(function (
            total,
            item
        ) {

            return total + Number(item.quantity);

        }, 0);

        const cartCount =
            document.getElementById("cart-count");

        if (cartCount) {

            cartCount.textContent = totalQuantity;

            /* Cart count animation */

            cartCount.style.transform = "scale(1.4)";

            setTimeout(function () {

                cartCount.style.transform = "scale(1)";

            }, 300);

        }

    }

    updateCartCount();


    /* =====================================================
       3. FOOD CARD SCROLL ANIMATION
    ===================================================== */

    const foodCards =
        document.querySelectorAll(".dfm-food-card");

    foodCards.forEach(function (card) {
        const image = card.querySelector(".dfm-card-picture img");
        const name = card.querySelector("h3");
        const description = card.querySelector(".dfm-card-details p");
        const price = card.querySelector(".dfm-price-line strong");

        if (!image || !name || !description || !price) return;

        const imageLink = document.createElement("a");
        imageLink.href = "food-details.php";
        imageLink.className = "dfm-food-image-link";
        imageLink.setAttribute("aria-label", "View " + name.textContent.trim() + " details");

        image.parentNode.insertBefore(imageLink, image);
        imageLink.appendChild(image);

        imageLink.addEventListener("click", function () {
            sessionStorage.setItem("selectedFoodProduct", JSON.stringify({
                name: name.textContent.trim(),
                description: description.textContent.trim(),
                price: Number(price.textContent.replace(/[^\d.]/g, "")),
                image: image.getAttribute("src")
            }));
        });
    });

    const cardObserver = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add(
                        "dfm-card-show"
                    );

                }

            });

        },
        {
            threshold: 0.15
        }
    );

    foodCards.forEach(function (card) {

        card.classList.add("dfm-card-hidden");

        cardObserver.observe(card);

    });


    /* =====================================================
       4. HERO ANIMATION
    ===================================================== */

    const heroText =
        document.querySelector(".dfm-menu-intro");

    const heroImage =
        document.querySelector(".dfm-menu-hero-image");

    if (heroText) {

        heroText.classList.add("dfm-hero-text-animation");

    }

    if (heroImage) {

        heroImage.classList.add("dfm-hero-image-animation");

    }


    /* =====================================================
       5. SEARCH FOOD
    ===================================================== */

    const searchInput =
        document.querySelector(".dh-search-box input");

    const searchButton =
        document.querySelector(".dh-search-box button");

    function searchFood() {

        if (!searchInput) return;

        const searchText =
            searchInput.value
            .toLowerCase()
            .trim();

        const sections =
            document.querySelectorAll(
                ".dfm-food-section"
            );

        sections.forEach(function (section) {

            const cards =
                section.querySelectorAll(
                    ".dfm-food-card"
                );

            let found = false;

            cards.forEach(function (card) {

                const foodName =
                    card.querySelector("h3")
                    .textContent
                    .toLowerCase();

                const foodDescription =
                    card.querySelector("p")
                    .textContent
                    .toLowerCase();

                if (
                    searchText === "" ||
                    foodName.includes(searchText) ||
                    foodDescription.includes(searchText)
                ) {

                    card.style.display = "";

                    found = true;

                    /* Search result animation */

                    card.classList.add(
                        "dfm-search-show"
                    );

                } else {

                    card.style.display = "none";

                    card.classList.remove(
                        "dfm-search-show"
                    );

                }

            });


            /* Hide category */

            if (found || searchText === "") {

                section.style.display = "";

            } else {

                section.style.display = "none";

            }

        });

    }


    /* Search button */

    if (searchButton) {

        searchButton.addEventListener(
            "click",
            searchFood
        );

    }


    /* Enter key */

    if (searchInput) {

        searchInput.addEventListener(
            "keydown",
            function (event) {

                if (event.key === "Enter") {

                    event.preventDefault();

                    searchFood();

                }

            }
        );

    }


    /* =====================================================
       6. CATEGORY BUTTON ANIMATION
    ===================================================== */

    const categoryButtons =
        document.querySelectorAll(
            ".dfm-category-row a"
        );

    categoryButtons.forEach(function (button) {

        button.addEventListener(
            "click",
            function () {

                categoryButtons.forEach(
                    function (item) {

                        item.classList.remove(
                            "dfm-category-selected"
                        );

                    }
                );

                this.classList.add(
                    "dfm-category-selected"
                );

            }
        );

    });


    /* =====================================================
       7. LOCATION ITEM CLICK
    ===================================================== */

    const locationItems =
        document.querySelectorAll(
            ".dh-location-item"
        );

    locationItems.forEach(function (item) {

        item.addEventListener(
            "click",
            function () {

                locationItems.forEach(
                    function (location) {

                        location.classList.remove(
                            "active"
                        );

                    }
                );

                this.classList.add("active");

            }
        );

    });


    /* =====================================================
       8. IMAGE HOVER EFFECT
    ===================================================== */

    foodCards.forEach(function (card) {

        const image =
            card.querySelector("img");

        if (image) {

            card.addEventListener(
                "mouseenter",
                function () {

                    image.style.transform =
                        "scale(1.08)";

                }
            );

            card.addEventListener(
                "mouseleave",
                function () {

                    image.style.transform =
                        "scale(1)";

                }
            );

        }

    });

});
</script>

<script src="responsive.js"></script>
</body>
</html>
