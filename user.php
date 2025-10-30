<?php
class User {
    
    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $confirm_password;

    public function __construct($first_name, $last_name, $email, $password, $confirm_password) {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->email = $email;
        $this->password = $password;
        $this->confirm_password = $confirm_password;
    }

    public function isValidUser($conn) {
        $sql = "SELECT * FROM users WHERE email='$this->email' AND password='$this->password'";
        $result = mysqli_query($conn, $sql);
        return mysqli_num_rows($result) > 0;
   
    }

    public function isAdmin($conn) {
        $sql = "SELECT * FROM admin WHERE email='$this->email' AND password='$this->password'";
        $result = mysqli_query($conn, $sql);
        return mysqli_num_rows($result) > 0;
    }
public function AddToCart($conn, $product_code, $amount) {
    // תבדוק אם המוצר כבר קיים בקארט
    $checkSql = "SELECT amount FROM cart WHERE user_email = '$this->email' AND product_code = '$product_code'";
    $result = mysqli_query($conn, $checkSql);
    
    if (mysqli_num_rows($result) > 0) {
        // המוצר כבר קיים בקארט, עדכן את הכמות
        $row = mysqli_fetch_assoc($result);
        $newAmount = $row['amount'] + $amount;
        $updateSql = "UPDATE cart SET amount = $newAmount WHERE user_email = '$this->email' AND product_code = '$product_code'";
        return mysqli_query($conn, $updateSql);
    } else {
// המוצר לא קיים בקארט, הוסף אחרת
        $insertSql = "INSERT INTO cart (user_email, product_code, amount) VALUES ('$this->email', '$product_code', $amount)";
        return mysqli_query($conn, $insertSql);
    }
}


public function cart($conn) {
    $sql = "SELECT * FROM cart WHERE user_email='$this->email'";
    $result = mysqli_query($conn, $sql); //mysqli_query כדי לבצע את השאילתה
    $cart_items = []; // יצירת מערך ריק לאחסון פרטי הקארט
    while ($row = mysqli_fetch_assoc($result)) { //mysqli_fetch_assoc כדי לקבל את המידע של כל פריט בקארט
        $cart_items[] = $row;
    }
    return $cart_items;
}
public function clearCart($conn) {
    $email = $this->email;
    $sql = "DELETE FROM cart WHERE user_email = '$email'";
    return mysqli_query($conn, $sql);
}
    public function AddProduct($conn, $name, $price, $color, $weight, $image,$amount) {
        $sql = "INSERT INTO product (name, price, color, weight, image ,amount) VALUES ('$name', '$price', '$color', '$weight', '$image' , '$amount')";
        return mysqli_query($conn, $sql);
    }
    
    public function deleteProduct($conn, $product_code) {
        $sql = "DELETE FROM product WHERE code = '$product_code'";
        return mysqli_query($conn, $sql);
    }
    
    public function editProduct($conn, $product_code, $price, $amount) {
        $sql = "UPDATE product SET price = '$price', amount = '$amount' WHERE code = '$product_code'";
        return mysqli_query($conn, $sql);
    }
public function buy($conn, $product_code, $amount) {
    $result = mysqli_query($conn, "SELECT amount FROM product WHERE code = '$product_code'");
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['amount'] >= $amount; 
    }
    return false;
}
public function deleteFromCart($conn, $product_code) {
    $email = $this->email;
    $sql = "DELETE FROM cart WHERE user_email = '$email' AND product_code = '$product_code' LIMIT 1";
    return mysqli_query($conn, $sql);
}
public function updateCartAmount($conn, $product_code, $new_amount) {
    $sql = "UPDATE cart SET amount = $new_amount WHERE user_email = '$this->email' AND product_code = '$product_code'";
    return mysqli_query($conn,$sql);
}

}
?>