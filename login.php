<?php
session_start();

$customer_file = __DIR__ . '/sessions/customers.json';
$customers = file_exists($customer_file) ? json_decode(file_get_contents($customer_file), true) : [];

$admin_email = "astudent1810@gmail.com";
$admin_password = "1818"; // admin credentials

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST["role"] ?? '';
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($role === "admin") {
        // ✅ Admin login
        if ($email === $admin_email && $password === $admin_password) {
            $_SESSION["admin_logged_in"] = true;
            unset($_SESSION["customer_logged_in"]);
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid admin credentials.";
        }
    } elseif ($role === "customer") {
        // ✅ Customer login/register
        $found = false;
        foreach ($customers as $c) {
            if ($c["email"] === $email && $c["password"] === $password) {
                $_SESSION["customer_logged_in"] = $email;
                unset($_SESSION["admin_logged_in"]);
                $found = true;
                break;
            }
        }

        if (!$found) {
            // register new customer automatically
            $customers[] = ["email" => $email, "password" => $password];
            file_put_contents($customer_file, json_encode($customers, JSON_PRETTY_PRINT));
            $_SESSION["customer_logged_in"] = $email;
        }

        header("Location: index.php");
        exit;
    } else {
        $error = "Please select your role.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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

    <h2 style="margin-bottom:30px;">Login</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST"
          style="max-width:500px; margin:auto; background-color:#111; border:2px solid white; border-radius:15px; padding:30px 25px; box-shadow:0 0 15px grey;">

        <label style="display:block; text-align:left; margin-left:25px; font-weight:bold;">Select Role:</label>
        <select name="role" required style="width:90%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ccc; outline:none;">
            <option value="">-- Select Role --</option>
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select>

        <input type="text" name="email" placeholder="Email" required style="width:90%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ccc; outline:none;">
        <input type="password" name="password" placeholder="Password" required style="width:90%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ccc; outline:none;">

        <button type="submit" style="width:95%; padding:10px; border:none; border-radius:8px; background-color:white; color:black; font-weight:bold; cursor:pointer; margin-top:15px;">
            Login / Register
        </button>
    </form>

    <p style="margin-top:20px;">
        <a href="index.php" style="color:white; text-decoration:none; border:1px solid white; padding:6px 15px; border-radius:8px;">Back to Home</a>
    </p>

</body>
</html>