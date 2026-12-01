<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"] ?? "";
    $email = $_POST["email"] ?? "";
    $phone = $_POST["phone"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($full_name == "" || $email == "" || $phone == "" || $password == "") {
        die("Please fill all required fields.");
    }

    if ($password !== $confirm_password) {
        die("Password and Confirm Password do not match!");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, phone, password)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $full_name,
        $email,
        $phone,
        $hashed_password
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<h2>Signup Successful!</h2>";
        echo "<p>Your account has been created successfully.</p>";

    } else {

        echo "Database Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {

    echo "Form was not submitted using POST.";
}

mysqli_close($conn);

?>