<?php
/**
 * login.php
 * Authentication Page - Login
 * Smart Order Management System
 */
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header('Location: pages/dashboard.php');
    exit();
}

require_once 'classes/Auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $auth = new Auth();
        if ($auth->login($email, $password)) {
            header('Location: pages/dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Smart Order Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bg: #0b0f1a; --surface: #131929; --border: #243050;
            --accent: #4f8ef7; --accent2: #22d3a5;
            --text: #e8edf8; --muted: #8898b8;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        /* Background grid */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(79,142,247,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(79,142,247,.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }
        /* Glow blobs */
        .blob {
            position: fixed; border-radius: 50%;
            filter: blur(80px); opacity: .15; pointer-events: none;
        }
        .blob1 { width:400px; height:400px; background:var(--accent); top:-100px; left:-100px; }
        .blob2 { width:300px; height:300px; background:var(--accent2); bottom:-80px; right:-80px; }

        .login-wrap {
            width: 100%; max-width: 420px;
            padding: 20px;
            position: relative; z-index: 10;
        }
        .login-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 30px 80px rgba(0,0,0,.5);
        }
        .brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: #fff;
            margin: 0 auto 16px;
        }
        .brand h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800; font-size: 1.5rem; color: var(--text);
        }
        .brand p { font-size: .85rem; color: var(--muted); margin-top: 4px; }

        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            font-size: .75rem; font-weight: 600;
            color: var(--muted); margin-bottom: 7px;
            text-transform: uppercase; letter-spacing: .8px;
        }
        .input-wrap { position: relative; }
        .input-wrap i {
            position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
            color: var(--muted); font-size: .95rem;
        }
        input[type=email], input[type=password] {
            width: 100%; padding: 11px 14px 11px 38px;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 10px; color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem; outline: none;
            transition: border-color .2s;
        }
        input:focus { border-color: var(--accent); }
        .error-msg {
            background: rgba(247,88,88,.1);
            border: 1px solid rgba(247,88,88,.3);
            color: #f75858;
            border-radius: 10px; padding: 11px 14px;
            font-size: .85rem; margin-bottom: 18px;
            display: flex; align-items: center; gap: 8px;
        }
        .btn-login {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, var(--accent), #6ba0ff);
            border: none; border-radius: 10px;
            color: #fff; font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: .95rem;
            cursor: pointer; transition: opacity .2s, transform .15s;
            letter-spacing: .3px;
        }
        .btn-login:hover { opacity: .9; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .demo-box {
            margin-top: 22px;
            background: rgba(79,142,247,.06);
            border: 1px solid rgba(79,142,247,.15);
            border-radius: 10px; padding: 14px;
        }
        .demo-box p { font-size: .75rem; color: var(--muted); margin-bottom: 6px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
        .demo-cred { font-size: .8rem; color: var(--text); margin: 3px 0; }
        .demo-cred span { color: var(--accent); font-weight: 600; }
    </style>
</head>
<body>
<div class="blob blob1"></div>
<div class="blob blob2"></div>

<div class="login-wrap">
    <div class="login-card">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-box-seam-fill"></i></div>
            <h1>SmartOMS</h1>
            <p>Smart Order Management System</p>
        </div>

        <?php if ($error): ?>
        <div class="error-msg"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope-fill"></i>
                    <input type="email" name="email" placeholder="Enter your email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </button>
        </form>

        <div class="demo-box">
            <p>Demo Credentials</p>
            <div class="demo-cred">Admin: <span>admin@smartoms.com</span> / <span>password</span></div>
            <div class="demo-cred">Staff: <span>staff@smartoms.com</span> / <span>password</span></div>
        </div>
    </div>
</div>
</body>
</html>
