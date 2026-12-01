<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

if (!isset($_SESSION["admin_csrf"])) {
    $_SESSION["admin_csrf"] = bin2hex(random_bytes(32));
}

if (isset($_GET["check"])) {
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode([
        "authenticated" => !empty($_SESSION["is_admin"]),
        "csrf" => $_SESSION["admin_csrf"]
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["logout"])) {
    if (!hash_equals($_SESSION["admin_csrf"] ?? "", $_POST["csrf"] ?? "")) {
        http_response_code(403);
        exit("Invalid request.");
    }

    $_SESSION = [];
    session_destroy();
    header("Location: index.php", true, 303);
    exit;
}

$error = "";
$adminEmail = strtolower(trim((string) getenv("DRAZOE_ADMIN_EMAIL")));

if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST["logout"])) {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $csrf = $_POST["csrf"] ?? "";

    if (!hash_equals($_SESSION["admin_csrf"], $csrf)) {
        $error = "Session expired. Refresh and try again.";
    } elseif ($adminEmail === "") {
        $error = "Admin login is not configured. Set DRAZOE_ADMIN_EMAIL on your PHP server.";
    } elseif (!hash_equals($adminEmail, $email) || $password === "") {
        $error = "Email or password is incorrect.";
    } else {
        require __DIR__ . "/database.php";
        $sql = "SELECT password FROM users WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            if ($user && password_verify($password, $user["password"])) {
                session_regenerate_id(true);
                $_SESSION["is_admin"] = true;
                $_SESSION["admin_email"] = $email;
                $_SESSION["admin_csrf"] = bin2hex(random_bytes(32));
                header("Location: admin.php", true, 303);
                exit;
            }
        }

        $error = "Email or password is incorrect.";
    }
}

if (!empty($_SESSION["is_admin"]) && $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php", true, 303);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#202620">
<title>Admin Login | DRAZO Food House</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#20251f;--muted:#777e75;--line:#e5e7df;--accent:#e86b3a;--dark:#202620}*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;grid-template-columns:minmax(0,1.1fr) minmax(360px,.9fr);font:14px/1.5 "DM Sans",sans-serif;color:var(--ink);background:#f5f5f1}.story{position:relative;min-height:100vh;padding:44px clamp(30px,7vw,105px);overflow:hidden;background:var(--dark);color:#f8f7ef;display:flex;flex-direction:column;justify-content:space-between}.story:after{content:"";position:absolute;width:420px;height:420px;right:-130px;bottom:-170px;border:1px solid #ffffff1b;border-radius:50%;box-shadow:0 0 0 45px #ffffff08,0 0 0 90px #ffffff05;pointer-events:none}.brand{display:flex;align-items:center;gap:11px;color:inherit;text-decoration:none;position:relative;z-index:1}.brand-mark{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:#ef9662;color:#202620;font:800 18px Manrope}.brand strong{display:block;font:800 15px Manrope;letter-spacing:0}.brand small{color:#b7beb3;font-size:11px}.story-copy{position:relative;z-index:1;max-width:510px;padding:40px 0}.eyebrow{color:#f49a62;font-size:10px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}.story h1{max-width:460px;margin:15px 0 13px;font:800 clamp(35px,5vw,64px)/1.05 Manrope;letter-spacing:0}.story-copy p{max-width:390px;color:#bfc5bb;font-size:15px}.story-foot{position:relative;z-index:1;color:#aeb7aa;font-size:11px}.login-side{display:grid;place-items:center;padding:30px}.login-box{width:min(390px,100%)}.back{display:inline-block;margin-bottom:34px;color:var(--muted);text-decoration:none;font-weight:600}.back:hover{color:var(--accent)}.login-box h2{margin:0 0 6px;font:800 27px Manrope;letter-spacing:0}.intro{margin:0 0 26px;color:var(--muted)}.field{display:grid;gap:7px;margin-bottom:16px}.field label{font-weight:700;font-size:12px}.field input{width:100%;height:46px;padding:0 13px;border:1px solid var(--line);border-radius:6px;background:white;outline:none;color:var(--ink)}.field input:focus{border-color:#e8a080;box-shadow:0 0 0 3px #e86b3a1a}.submit{width:100%;height:46px;margin-top:5px;border:0;border-radius:6px;background:var(--accent);color:white;font-weight:800}.submit:hover{background:#d95624}.error,.setup{padding:11px 12px;margin-bottom:15px;border-radius:5px;font-size:12px}.error{background:#fff0ed;color:#9e3f34}.setup{background:#fbf5e8;color:#63563c}.note{margin:16px 0 0;color:var(--muted);font-size:11px;text-align:center}.mobile-brand{display:none}
@media(max-width:760px){body{display:block;background:#f5f5f1}.story{display:none}.login-side{min-height:100vh;padding:24px;align-content:center}.mobile-brand{display:flex;margin-bottom:36px}.back{margin-bottom:25px}.login-box h2{font-size:25px}}
</style>
</head>
<body>
<section class="story" aria-label="DRAZO Food House">
<a class="brand" href="index.php"><span class="brand-mark">D</span><span><strong>DRAZO</strong><small>Food House</small></span></a>
<div class="story-copy"><span class="eyebrow">Management portal</span><h1>Good food.<br>Well managed.</h1><p>Sign in with your authorized DRAZO administrator account to manage the storefront.</p></div>
<div class="story-foot">DRAZO Food House · Admin access</div>
</section>
<main class="login-side"><div class="login-box">
<a class="brand mobile-brand" href="index.php"><span class="brand-mark">D</span><span><strong>DRAZO</strong><small>Food House</small></span></a>
<a class="back" href="index.php">← Back to website</a>
<h2>Admin login</h2><p class="intro">Use your registered account credentials.</p>
<?php if ($error !== ""): ?><div class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<?php if ($adminEmail === ""): ?><div class="setup">Admin access needs setup: define <strong>DRAZOE_ADMIN_EMAIL</strong> in the PHP server environment, using the email of an existing registered account.</div><?php endif; ?>
<form method="post" action="admin-login.php" autocomplete="on">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION["admin_csrf"], ENT_QUOTES, "UTF-8") ?>">
<div class="field"><label for="email">Admin email</label><input id="email" name="email" type="email" autocomplete="username" required></div>
<div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
<button class="submit" type="submit">Sign in to admin</button>
</form>
<p class="note">Only the configured administrator email can access this dashboard.</p>
</div></main>
</body>
</html>
