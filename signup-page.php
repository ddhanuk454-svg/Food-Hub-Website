<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | DRAZO Food House</title>
    <link rel="stylesheet" href="sinup.css">
</head>
<body>
    <section class="dls-box-sinup">
    <div class="dfs-signup-card">

    <!-- Heading -->
    <div class="dfs-signup-heading">

        <div class="dfs-account-icon">
            ♙
        </div>

        <div>
            <h2>
                Create <span>Account</span>
            </h2>

            <p>
                Join us and enjoy delicious food, special offers<br>
                and a great experience!
            </p>
        </div>

    </div>


    <!-- Signup Form -->
   <form action="signup.php" method="POST" class="dfs-signup-form">

    <div class="dfs-signup-field">
        <span class="dfs-field-symbol">♙</span>

        <input
            type="text"
            name="full_name"
            placeholder="Full Name"
            required
        >

        <b>*</b>
    </div>


    <div class="dfs-signup-field">
        <span class="dfs-field-symbol">✉</span>

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
        >

        <b>*</b>
    </div>


    <div class="dfs-signup-field">
        <span class="dfs-field-symbol">⌕</span>

        <input
            type="tel"
            name="phone"
            placeholder="Phone Number"
            required
        >

        <b>*</b>
    </div>


    <div class="dfs-signup-field">
        <span class="dfs-field-symbol">♙</span>

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <b>*</b>
    </div>


    <div class="dfs-signup-field">
        <span class="dfs-field-symbol">♙</span>

        <input
            type="password"
            name="confirm_password"
            placeholder="Confirm Password"
            required
        >

        <b>*</b>
    </div>


    <label class="dfs-terms-row">
        <input type="checkbox" required>

        <span>
            I agree to the
            <a href="#">Terms &amp; Conditions</a>
            and
            <a href="#">Privacy Policy</a>
        </span>
    </label>


    <button
        type="submit"
        class="dfs-signup-button"
    >
        <span>♙</span>
        Sign Up
        <strong>→</strong>
    </button>
        <!-- Divider -->
        <div class="dfs-signup-divider">

            <span></span>

            <p>Or</p>

            <span></span>

        </div>


        <!-- Google -->
        <button
            type="button"
            class="dfs-google-button"
        >
            <span class="dfs-google-mark">G</span>
            Continue with Google
        </button>


        <!-- Login -->
        <p class="dfs-login-text">
            Already have an account?
            <a href="login-page.php">Login</a>
        </p>

    </form>
</div>
</section>
</body>
</html>