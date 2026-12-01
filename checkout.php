<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - DRAZO Food House</title>

    <link rel="stylesheet" href="checkout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

</head>

<body>

    <div class="dfc-checkout-container">
        <h1>Checkout</h1>
        <p class="dfc-subtitle">Complete your order</p>

        <div class="dfc-checkout-box">

            <div class="dfc-section">
                <h2>Delivery Details</h2>

                <input type="text" placeholder="Full Name">
                <input type="text" placeholder="Mobile Number">
                <textarea placeholder="Delivery Address"></textarea>
            </div>

            <div class="dfc-section">
                <h2>Payment Method</h2>

                <label class="dfc-payment-option">
                    <input type="radio" name="payment" value="cod" checked>
                    Cash on Delivery
                </label>

                <label class="dfc-payment-option">
                    <input type="radio" name="payment" value="upi">
                    UPI
                </label>

                <label class="dfc-payment-option">
                    <input type="radio" name="payment" value="card">
                    Card
                </label>
            </div>

            <div class="dfc-total">
                <span>Total Amount</span>
                <strong id="checkoutTotal">₹0</strong>
            </div>

            <button class="dfc-place-order">
                Place Order →
            </button>
            
             <a href="cart.php">
            <button class="dfc-back-btn">
                ← Back to Cart
            </button>
        </a>

        </div>

    </div>
    <script>
    const cart = JSON.parse(localStorage.getItem("foodCart")) || [];

    let subtotal = 0;

    cart.forEach(function(item) {
        subtotal += item.price * item.quantity;
    });

    const tax = Math.round(subtotal * 0.10);
    const total = subtotal + tax;

    document.getElementById("checkoutTotal").textContent = "₹" + total;
</script>
</body>
</html>