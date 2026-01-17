<?php
session_start();

$admin_email = "astudent1810@gmail.com";
$admin_password = "1818"; // change password if you want


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION["admin_logged_in"] = true;
        header("Location: admin_orders.php");

        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('uploads/background1.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
    text-align: center;
    padding-top: 50px;
    font-family: 'Poppins', sans-serif;
">

    <h2 style="margin-bottom:30px;">Admin Login</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" 
      style="max-width:500px; 
             margin:auto; 
             background-color:#111; 
             border:2px solid white; 
             border-radius:15px; 
             padding:30px 25px; 
             box-shadow:0 0 15px grey;">

    <input type="text" name="email" placeholder="Email" required 
           style="width:90%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ccc; outline:none;">
    <input type="password" name="password" placeholder="Password" required 
           style="width:90%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ccc; outline:none;">

    <button type="submit" 
            style="width:95%; padding:10px; border:none; border-radius:8px; background-color:white; color:black; font-weight:bold; cursor:pointer; margin-top:15px;">
        Login
    </button>
</form>

<p style="margin-top:20px;">
    <a href="index.php" 
       style="color:white; text-decoration:none; border:1px solid white; padding:6px 15px; border-radius:8px;">
       Back to Home
    </a>
</p>


</body>
</html>