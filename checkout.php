<?php
session_start();

$total = 0;

// calculate total only if cart is not empty
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - ArtGallery</title>
<link rel="stylesheet" href="style.css">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: paleturquoise;
  text-align: center;
  padding: 40px;
}
.checkout-box {
  background: white;
  padding: 30px;
  border-radius: 10px;
  max-width: 500px;
  margin: 0 auto;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
}
.qr {
  width: 220px;
  margin: 20px auto;
  display: block;
}
.btn {
  display: inline-block;
  padding: 10px 20px;
  background: black;
  color: white;
  text-decoration: none;
  border-radius: 8px;
  margin-top: 10px;
}
</style>
</head>
<body>

<div class="checkout-box">
  
  <h2>🧾 Order Summary</h2>
  <p><strong>Total Items:</strong> <?php echo count($_SESSION['cart']); ?></p>
  <p><strong>Total Price:</strong> Eth <?php echo $total; ?></p>

  <h3><b>💳 Payment</b></h3>
  <u><p>Scan the QR code below(click on the link after scan the Qr code) to make your payment.</p></u>
  <img src="uploads\payment_qr.png" alt="QR Code" class="qr">
<button id="connect">Connect to MetaMask</button>

<script>
document.getElementById("connect").onclick = async function () {
    if (window.ethereum) {
        try {
            await window.ethereum.request({ method: 'eth_requestAccounts' });
            alert("MetaMask opened!");
        } catch (err) {
            console.log(err);
        }
    } else {
        alert("MetaMask not installed!");
    }
};
</script>


  <p><strong>Ethereum Code</strong></p>

  <br>ID: <b>ArtGallary</b></br>

  <a href="thankyou.php" class="btn">I Have Paid ✔️</a>
</div>

</body>
</html>