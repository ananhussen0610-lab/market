<?php
include "connect.php";
include "user.php";
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['add_to_cart'])) {
    $product_code = $_POST['product_code'];
    $amount = $_POST['amount'];

    if (empty($product_code) || empty($amount)) {
        $message = "<div class='alert alert-danger'>Product code and amount are required.</div>";
    } else {
        $result = mysqli_query($conn, "SELECT * FROM product WHERE code = $product_code");
        if (mysqli_num_rows($result) == 0) {  //mysqli_num_rows כדי לבדוק אם יש תוצאות
            $message = "<div class='alert alert-danger'>Product not found.</div>";
        } else {
            $product = mysqli_fetch_assoc($result);
            if ($amount > $product['amount']) {
                $message = "<div class='alert alert-danger'>Not enough stock available.</div>";
            } else {
                $user = new User('', '', $_SESSION['email'], '', '');
                if ($user->addToCart($conn, $product_code, $amount)) {

                    $message = "<div class='alert alert-success'>Product added to cart successfully!</div>";
                } else {
                    $message = "<div class='alert alert-danger'>Failed to add product to cart.</div>";
                }
            }
        }
    }
} elseif (isset($_POST['logout'])) { //isset כדי לבדוק אם המשתמש לחץ על כפתור היציאה
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="style2.css" />
    <title>Products</title>
    <style> 
    
    body {
      background-image: url('b3.jpg'); 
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
</head>
<body>
    <div class="container">
                    <a href="homepage.php" class="link primary-link">🏠 Home Page</a>

        <h2 class="title">Products</h2>

        <div class="message">
            <?php echo $message; ?>
        </div>

        <h3 class="subtitle">Available Products</h3>

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>code</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Available Quantity</th>
                    <th>Add to Cart</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $products = mysqli_query($conn, "SELECT * FROM product"); //mysqli_query כדי לשלוף את כל המוצרים מהטבלה
                while ($row = mysqli_fetch_assoc($products)) {  // mysqli_fetch_assoc כדי לקבךץ את השורות כמערך אסוציאטיבי
                    echo "<tr>";
                    echo "<td><img src='{$row['image']}' alt='Product Image' class='product-image'></td>";
                    echo "<td>{$row['code']}</td>";
                    echo "<td>{$row['name']}</td>";
                    echo "<td>\${$row['price']}</td>";
                    echo "<td>{$row['amount']}</td>";
                    echo "<td>
                            <form method='post' action=''>
                                <input type='hidden' name='product_code' value='{$row['code']}'>
                                <input type='number' name='amount' min='1' max='{$row['amount']}' required class='form-input'>
                                <button type='submit' name='add_to_cart' class='button'>Add</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

    </div>
</body>
</html>