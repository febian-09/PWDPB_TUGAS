<?php
session_start();
require_once 'koneksi.php';

$error = '';
$success = '';
$activeTab = isset($_POST['register']) ? 'register' : 'login';

// Proses Login
if (isset($_POST['login'])) {
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE username='{$_POST['username']}'"));
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: tiket.php");
        exit();
    }
    $error = "Username atau password salah!";
}

// Proses Register
if (isset($_POST['register'])) {
    if ($_POST['reg_password'] != $_POST['confirm_password']) {
        $error = "Password tidak cocok!";
    } elseif (strlen($_POST['reg_password']) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif (!mysqli_query($conn, "INSERT INTO users (username, password, email) VALUES ('{$_POST['reg_username']}', '" . password_hash($_POST['reg_password'], PASSWORD_DEFAULT) . "', '{$_POST['email']}')")) {
        $error = "Username sudah digunakan!";
    } else {
        $success = "Registrasi berhasil! Silakan login.";
        $activeTab = 'login';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Tiket Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df') no-repeat center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            width: 380px;
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 12px;
        }

        button {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            background: #007bff;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .tab {
            display: flex;
            margin-bottom: 15px;
        }

        .tab button {
            flex: 1;
            background: #ddd;
            color: black;
        }

        .tab button.active {
            background: #007bff;
            color: white;
        }

        .pane { display: none; }
        .pane.active { display: block; }

        .error, .success {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .footer {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="box">
    <h3>TIKET ONLINE<br>JAKARTA - MALAYSIA</h3>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>

    <div class="tab">
        <button class="<?= $activeTab=='login' ? 'active' : '' ?>" onclick="showTab(event,'login')">LOGIN</button>
        <button class="<?= $activeTab=='register' ? 'active' : '' ?>" onclick="showTab(event,'register')">DAFTAR</button>
    </div>

    <!-- LOGIN -->
    <div id="login" class="pane <?= $activeTab=='login' ? 'active' : '' ?>">
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">LOGIN</button>
        </form>
    </div>

    <!-- REGISTER -->
    <div id="register" class="pane <?= $activeTab=='register' ? 'active' : '' ?>">
        <form method="post">
            <input type="text" name="reg_username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="reg_password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit" name="register">DAFTAR</button>
        </form>
    </div>
</div>

<div class="footer">&copy; 2024 Tiket Online Jakarta - Malaysia</div>

<script>
function showTab(e, tab) {
    document.querySelectorAll('.pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab button').forEach(b => b.classList.remove('active'));
    document.getElementById(tab).classList.add('active');
    e.currentTarget.classList.add('active');
}
</script>

</body>
</html>