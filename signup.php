<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "anjir_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Bazaga ulanib bo'lmadi: " . mysqli_connect_error());
}

$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // xavfsizlik (oddiy himoya)
    $company = mysqli_real_escape_string($conn, $_POST['company_name']);
    $industry = mysqli_real_escape_string($conn, $_POST['industry']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "INSERT INTO users 
    (company_name, industry, website, description, email, phone, country, city, password)
    VALUES 
    ('$company', '$industry', '$website', '$desc', '$email', '$phone', '$country', '$city', '$password')";

    if (mysqli_query($conn, $sql)) {
        $success = true;
    } else {
        echo "Xato: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Company</title>
<link rel="stylesheet" href="signup.css">
</head>

<body>

<?php if($success): ?>
<script>
alert("Muvaffaqiyatli ro'yxatdan o'tdingiz!");
</script>
<?php endif; ?>

<div class="container">

    <div class="left">
        <h1>Register Your Company</h1>
        <p>Join ANJIR GROUP and start collaborating with top sales agents</p>

        <form id="form" action="signup.php" method="POST">

            <label>Company Name *</label>
            <input type="text" name="company_name" required>

            <label>Industry *</label>
            <input type="text" name="industry" required>

            <label>Website</label>
            <input type="text" name="website">

            <label>Company Description</label>
            <textarea name="description"></textarea>

            <label>Contact Email *</label>
            <input type="email" name="email" id="email" required>

            <label>Contact Phone *</label>
            <input type="tel" name="phone" id="phone" required>

            <div class="row">
                <div>
                    <label>Country</label>
                    <input type="text" name="country">
                </div>

                <div>
                    <label>City</label>
                    <input type="text" name="city">
                </div>
            </div>

            <label>Password *</label>
            <input type="password" name="password" required minlength="6">

            <button type="submit" class="btn">Register Company</button>

        </form>

        <p class="login">
            Already registered?
            <a href="login.html">Sign in here</a>
        </p>
    </div>

</div>

<script>
const form = document.getElementById("form");
const emailInput = document.getElementById("email");
const phoneInput = document.getElementById("phone");

let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
let phoneRegex = /^\+998\d{9}$/;

form.addEventListener("submit", function(e){

    let valid = true;

    emailInput.classList.remove("error");
    phoneInput.classList.remove("error");

    if(!emailRegex.test(emailInput.value)){
        emailInput.classList.add("error");
        valid = false;
    }

    if(!phoneRegex.test(phoneInput.value)){
        phoneInput.classList.add("error");
        valid = false;
    }

    if(!valid){
        e.preventDefault();
    }

});
</script>

</body>
</html>