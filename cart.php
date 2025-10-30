<?php
include "connect.php";
include "user.php";
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$user = new User('', '', $_SESSION['email'], '', '');
$cart_items = $user->cart($conn);

$message = '';
if (isset($_POST['buy'])) {
    if (empty($cart_items)) {
        $message = "<div class='alert alert-danger'>Your cart is empty. Please add items to your cart before buying.</div>";
    } else {
        foreach ($cart_items as $item) {
            $product_code = $item['product_code'];
            $amount_in_cart = $item['amount'];

            $result = mysqli_query($conn, "SELECT amount FROM product WHERE code = '$product_code'");
            if ($result && mysqli_num_rows($result) > 0) { // בדיקה אם המוצר קיים
                $product = mysqli_fetch_assoc($result);  //mysqli_fetch_assoc כדי לקבל את המידע של המוצר
                $newAmount = $product['amount'] - $amount_in_cart;

                if ($newAmount >= 0) {
                    mysqli_query($conn, "UPDATE product SET amount = $newAmount WHERE code = '$product_code'");
                } else {
                    $message = "<div class='alert alert-danger'>Not enough stock for product code $product_code.</div>";
                    break;  
                }
            }
        }

        if (empty($message)) {
            $user->clearCart($conn);
            $message = "<div class='alert alert-success'>Purchase successful! Thank you for shopping with us.</div>";
            $cart_items = [];
        }
    }
} else {
    
}
if (isset($_POST['delete'])) {
    $delete_code = $_POST['delete_code'];
    $user->deleteFromCart($conn, $delete_code);
    $cart_items = $user->cart($conn);
}
if (isset($_POST['edit'])) {
    $edit_code = $_POST['edit_code'];
    $edit_amount = intval($_POST['edit_amount']); //intval כדי להבטיח שהערך הוא מספר שלם

    if ($edit_amount > 0) {
        $user->updateCartAmount($conn, $edit_code, $edit_amount);
    }

    $cart_items = $user->cart($conn);
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="style2.css" />

    <style> 
    
    body {
      background-image: url('b2.jpg'); 
      background-size: cover; 
      background-position: center; 
      background-repeat: no-repeat; 
      background-attachment: fixed; 
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #050827;
    }
  </style>
    <title>Cart</title>
</head>
<body>
    <div class="container cart-container">
                    <a href="homepage.php" class="link primary-link">🏠 Home Page</a>

        <h1 class="page-title cart-title">🛒 Welcome to Your Cart</h1>
        

        <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

<div class="cart-items-section">
    <?php if (!empty($cart_items)) : ?>
        <?php
    $total_cart_price = 0; 
    ?>
        <?php foreach ($cart_items as $item) : ?>
                <?php
                
    $code = $item['product_code'];
$result = mysqli_query($conn, "SELECT name, price , image FROM product WHERE code = '$code'");
if ($result && mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
    $total_price = $product['price'] * $item['amount'];
} else {
// אם המוצר לא קיים, הסר אותו מהקארט
    $user->deleteFromCart($conn, $code);
    continue;  // ממשיך ללולאה הבאה
}


    $total_cart_price += $total_price;


    ?>

            <div class="cart-item">
         <p><strong>Product Code:</strong> <?= $item['product_code']; ?></p>
        <p><strong>Name:</strong> <?=($product['name']); ?></p> 
        <?php if (!empty($product['image'])): ?>
    <img src="<?= ($product['image']) ?>" alt="<?= ($product['name']) ?>" style="width: 150px; height: auto; border-radius: 10px; margin-bottom: 10px;">
<?php endif; ?>

        <p><strong>Price:</strong> $<?= number_format($product['price'], 2); //number_format כדי להציג את המחיר בפורמט עם שני ספרות עשרוניות ?></p> 
                <form method="post">
            <input type="hidden" name="edit_code" value="<?= $item['product_code']; ?>"> 
            <label>
                        <p><strong>Amount:</strong></p>

                <input type="number" name="edit_amount" value="<?= $item['amount']; ?>" min="1" style="width: 60px;">
            </label>
            <button type="submit" name="edit" class="button" ">
                ✏ Edit
            </button>
        </form>
                <p><strong>Total Price:</strong> $<?= number_format($total_price, 2); ?></p>

                <form method="post" >
                    <input type="hidden" name="delete_code" value="<?= $item['product_code']; ?>">
                    <button type="submit" name="delete" class="button" >
                        🗑 Delete
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
            <?php if ($total_cart_price > 0): ?>
    <p >
        Total Cart Price: $<?= number_format($total_cart_price, 2); ?>
    </p>
<?php endif; ?>
        <p class="cart-items-count">🧺 You have <?= count($cart_items); ?> item(s) in your cart.</p>

        <form method="post">
            <div class="cart-actions">
                <button type="submit" name="buy" class="button primary-button buy-button">✅ Buy Now</button>
            </div>
        </form>
    <?php else : ?>
        <p class="empty-cart-message">🚫 Your cart is currently empty.</p>
    <?php endif; ?>
</div>


        <div class="page-links">
            <a href="logout.php" class="link logout-link">🚪 Logout</a>
        </div>
    </div>
</body>
</html>