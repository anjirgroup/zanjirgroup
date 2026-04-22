<?php
session_start(); // Foydalanuvchi tizimga kirganini eslab qolish uchun

// 1. Ma'lumotlar bazasiga ulanish
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "anjir_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Bazaga ulanishda xato: " . mysqli_connect_error());
}

// 2. Kirish mantiqi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Bazadan qidirish
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        
        // Sessiyaga ma'lumotlarni saqlash
        $_SESSION['user_id'] = $user_data['id'];
        $_SESSION['user_email'] = $user_data['email'];
        $_SESSION['company_name'] = $user_data['company_name'];

        echo "<script>
                alert('Xush kelibsiz, " . $user_data['company_name'] . "!');
                window.location.href = 'dashboard.php'; 
              </script>";
    } else {
        echo "<script>alert('Email yoki parol xato!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirish</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <h2 data-key="login">Kirish</h2>
        <p data-key="subtitle">Hisobingizga kiring</p>

        <!-- PHP ga ma'lumot yuborish uchun formaga method va name qo'shildi -->
        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" data-key="loginBtn">Kirish</button>
        </form>

        <div class="extra">
            <a href="#" data-key="forgot">Parolni unutdingizmi?</a>

            <!-- Signup linkini ham .php ga o'zgartirib qo'ydim -->
            <a href="signup.php" class="signup-btn">Sign up</a>
        </div>

    </div>
</div>

 <script src="script.js"></script>
</body>
</html>