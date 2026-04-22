<?php
session_start();

// Agar foydalanuvchi login qilmagan bo'lsa, uni login sahifasiga qaytarib yuboramiz
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Sizning Profilingiz</title>
    <link rel="stylesheet" href="style.css"> <!-- O'zingizni CSS faylingizni ulab qo'ying -->
</head>
<body>
    <div class="container">
        <h1>Xush kelibsiz!</h1>
        <p>Siz tizimga muvaffaqiyatli kirdingiz.</p>
        <p>Sizning email: <strong><?php echo $_SESSION['user_email']; ?></strong></p>
        
        <br>
        <a href="logout.php" style="color: red;">Tizimdan chiqish</a>
    </div>
</body>
</html>