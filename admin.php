<?php
include "connect.php";
include "user.php";
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
$checkAdmin = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");
if (mysqli_num_rows($checkAdmin) !== 1) {
    header("Location: homepage.php");
    exit();
}


if (isset($_POST['add_new_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $color = $_POST['color'];
    $weight = $_POST['weight'];
    $image = $_POST['image'];
    $amount = $_POST['amount'];

    if (empty($name) || empty($price) || empty($color) || empty($weight) || empty($image) || empty($amount)) {
        echo "<div class='alert alert-danger'>All fields are required.</div>";
           header("Location: admin.php");
        exit();
    }

    $user = new User('', '', $_SESSION['email'], '', '');
    if ($user->AddProduct($conn, $name, $price, $color, $weight, $image , $amount)) {
        echo "<div class='alert alert-success'>Product added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to add product.</div>";
    }
    header("Location: admin.php");
    exit();

} elseif (isset($_POST['edit_product'])) {
    $product_code = $_POST['product_code'];
    $price = $_POST['price'];
    $amount = $_POST['amount'];

    $user = new User('', '', $_SESSION['email'], '', '');
    if ($user->editProduct($conn, $product_code, $price, $amount)) {
        echo "<div class='alert alert-success'>Product updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to update product.</div>";
    }

} elseif (isset($_POST['delete_product'])) {
    $product_code = $_POST['product_code'];

    if (empty($product_code)) {
        echo "<div class='alert alert-danger'>Product code is required.</div>";
        exit();
    }

    if (mysqli_query($conn, "DELETE FROM product WHERE code = $product_code")) {
        echo "<div class='alert alert-success'>Product deleted successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to delete product.</div>";
    }

} 

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>




<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style2.css">
    <script src="script.js"></script>
    <title>Admin</title>
        <style> 
    
    body {
      background-image: url('b4.jpg'); 
      background-size: cover;
      background-position: center; 
      background-repeat: no-repeat; 
      background-attachment: fixed; 
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #050827;
    }
button[name="add_new_product"],
button.primary-button {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    font-size: 1em;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

button[name="add_new_product"]:hover,
button.primary-button:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

button[name="edit_product"] {
    background-color: #ffc107;
    color: #000;
    padding: 8px 16px;
    font-size: 0.95em;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    margin: 5px 5px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

button[name="edit_product"]:hover {
    background-color: #e0a800;
    transform: scale(1.05);
}

button[name="delete_product"] {
    background-color: #dc3545;
    color: white;
    padding: 8px 16px;
    font-size: 0.95em;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    margin: 5px 5px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

button[name="delete_product"]:hover {
    background-color: #c82333;
    transform: scale(1.05);
}

.product-card input[type="number"] {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin: 4px 0;
    font-size: 0.9em;
}

  </style>

</head>
<body>
    
    <div class="container">
        
        <div class="admin-links-section">
            <a href="homepage.php" class="link admin-link">Home Page</a>
            <a href="cart.php" class="link admin-link">Cart</a>
            <a href="logout.php" class="link admin-link logout-link">Logout</a>
        </div>
        <h1 class="admin-title">Admin Panel</h1>

        <div class="admin-buttons-section">
            <button class="button admin-button primary-button">Add New Product</button>
            
            <!-- <button class="button admin-button delete-button">Delete Product</button>
            <button class="button admin-button edit-button">Edit Product</button> -->
        </div>
        
<form id="addProductForm" method="post" style="display:none; margin-top: 20px;">
    <input type="text" name="name" placeholder="Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="text" name="color" placeholder="Color" required>
    <input type="text" name="weight" placeholder="Weight" required>
    <input type="text" name="image" placeholder="Image URL" required>
    <input type="number" name="amount" placeholder="Amount" required min="1" step="1">

    <button type="submit" name="add_new_product">Add Product</button>
</form>

        <div class="product-list">
<?php
$products = mysqli_query($conn, "SELECT * FROM product");
while ($row = mysqli_fetch_assoc($products)) {
    echo "
    <div class='product-card'>
        <img src='{$row['image']}' alt='Product Image' class='product-image'>
        <div class='product-info'>
            <h3>{$row['name']}</h3>
            <p>Price: {$row['price']} ₪</p>
            <p>Color: {$row['color']}</p>
            <p>Weight: {$row['weight']}</p>
            <p>Amount: {$row['amount']}</p>

            <form method='post' style='display:inline-block;'>
                <input type='hidden' name='product_code' value='{$row['code']}'>
                <input type='number' name='price' value='{$row['price']}' placeholder='New Price' required>
                <input type='number' name='amount' value='{$row['amount']}' placeholder='New Amount' required>
                <button type='submit' name='edit_product'>Edit</button>
            </form>

            <form method='post' style='display:inline-block;'>
                <input type='hidden' name='product_code' value='{$row['code']}'>
                <button type='submit' name='delete_product' onclick=\"return confirm('Are you sure?');\">Delete</button>
            </form>
        </div>
    </div>
    ";
}
?>
</div>


<form id="deleteProductForm" method="post" style="display:none; margin-top: 20px;">
    <input type="number" name="product_code" placeholder="Product Code" required>
    <button type="submit" name="delete_product">Delete Product</button>
</form>

<form id="editProductForm" method="post" style="display:none; margin-top: 20px;">
    <input type="number" name="product_code" placeholder="Product Code" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="number" name="amount" placeholder="Amount" required min="1" step="1">

    <button type="submit" name="edit_product">Edit Product</button>
</form>


    </div>
</body>
</html>