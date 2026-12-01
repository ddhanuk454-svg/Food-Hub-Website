<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        die("Please enter email and password.");
    }

    $sql = "SELECT id, full_name, email, phone, password
            FROM users
            WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {

            echo "<h2>Login Successful!</h2>";

            echo "<p>Welcome, " .
                 htmlspecialchars($user["full_name"]) .
                 "!</p>";

        } else {

            echo "<h2>Wrong Password!</h2>";

        }

    } else {

        echo "<h2>Email not registered!</h2>";

    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {

    echo "Please submit the login form.";

}

?>