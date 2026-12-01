<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Details | DRAZO Food House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dfd-page">
    <main class="dfd-container">
        <a class="dfd-back-link" href="menu.php">← Back to Menu</a>

        <section class="dfd-product" aria-labelledby="dfd-product-name">
            <div class="dfd-image-wrap">
                <img id="dfd-product-image" src="" alt="">
            </div>

            <div class="dfd-product-info">
                <span class="dfd-eyebrow">Freshly prepared for you</span>
                <h1 id="dfd-product-name"></h1>
                <p id="dfd-product-description"></p>
                <strong class="dfd-price" id="dfd-product-price"></strong>

                <div class="dfd-quantity">
                    <span>Quantity</span>
                    <div class="dfd-quantity-controls" aria-label="Choose quantity">
                        <button type="button" id="dfd-decrease" aria-label="Decrease quantity">−</button>
                        <output id="dfd-quantity-value" aria-live="polite">1</output>
                        <button type="button" id="dfd-increase" aria-label="Increase quantity">+</button>
                    </div>
                </div>

                <button type="button" class="dfd-add-button" id="dfd-add-to-cart">
                    Add to Cart
                </button>
                <a class="dfd-cart-link" href="cart.php">View Cart</a>
                <p class="dfd-status" id="dfd-status" role="status" aria-live="polite"></p>
            </div>
        </section>
    </main>

    <script>
    (function () {
        const nameElement = document.getElementById("dfd-product-name");
        const descriptionElement = document.getElementById("dfd-product-description");
        const imageElement = document.getElementById("dfd-product-image");
        const priceElement = document.getElementById("dfd-product-price");
        const quantityElement = document.getElementById("dfd-quantity-value");
        const statusElement = document.getElementById("dfd-status");
        const addButton = document.getElementById("dfd-add-to-cart");
        let product;
        let quantity = 1;

        try {
            product = JSON.parse(sessionStorage.getItem("selectedFoodProduct") || "null");
        } catch (error) {
            console.error("Unable to load the selected menu item", error);
        }

        if (!product || !product.name || !product.image || !Number.isFinite(Number(product.price))) {
            document.querySelector(".dfd-product").innerHTML =
                '<div class="dfd-empty"><h1>Food item not found</h1><p>Please choose an item from the menu first.</p><a class="dfd-add-button" href="menu.php">Browse Menu</a></div>';
            return;
        }

        nameElement.textContent = product.name;
        descriptionElement.textContent = product.description || "Delicious and freshly prepared.";
        imageElement.src = product.image;
        imageElement.alt = product.name;
        priceElement.textContent = "₹" + Number(product.price);
        document.title = product.name + " | DRAZO Food House";

        function updateQuantity() {
            quantityElement.textContent = quantity;
        }

        document.getElementById("dfd-decrease").addEventListener("click", function () {
            quantity = Math.max(1, quantity - 1);
            updateQuantity();
        });

        document.getElementById("dfd-increase").addEventListener("click", function () {
            quantity++;
            updateQuantity();
        });

        addButton.addEventListener("click", function () {
            let cart;

            try {
                cart = JSON.parse(localStorage.getItem("foodCart") || "[]");
                if (!Array.isArray(cart)) throw new Error("Cart data is invalid");
            } catch (error) {
                console.error("Unable to read the shopping cart", error);
                statusElement.textContent = "Unable to update your cart. Please try again.";
                return;
            }

            const existingProduct = cart.find(function (item) {
                return item.name === product.name;
            });

            if (existingProduct) {
                existingProduct.quantity = Number(existingProduct.quantity || 0) + quantity;
            } else {
                cart.push({
                    name: product.name,
                    price: Number(product.price),
                    image: product.image,
                    quantity: quantity
                });
            }

            try {
                localStorage.setItem("foodCart", JSON.stringify(cart));
            } catch (error) {
                console.error("Unable to save the shopping cart", error);
                statusElement.textContent = "Unable to save your cart. Please try again.";
                return;
            }

            statusElement.textContent = product.name + " added to cart.";
        });
    }());
    </script>
</body>
</html>
