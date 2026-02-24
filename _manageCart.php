<?php
include '_dbconnect.php';
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId = $_SESSION['userId'];
    if(isset($_POST['addToCart'])) {
        $itemId = $_POST["itemId"];
        // Check whether this item exists
        $existSql = "SELECT * FROM `viewcart` WHERE pizzaId = '$itemId' AND `userId`='$userId'";
        $result = mysqli_query($conn, $existSql);
        $numExistRows = mysqli_num_rows($result);
        if($numExistRows > 0){
            echo "<script>alert('Item Already Added.');
                    window.history.back(1);
                    </script>";
        }
        else{
            $sql = "INSERT INTO `viewcart` (`pizzaId`, `itemQuantity`, `userId`, `addedDate`) VALUES ('$itemId', '1', '$userId', current_timestamp())";   
            $result = mysqli_query($conn, $sql);
            if ($result){
                echo "<script>
                    window.history.back(1);
                    </script>";
            }
        }
    }
    if(isset($_POST['removeItem'])) {
        $itemId = $_POST["itemId"];
        $sql = "DELETE FROM `viewcart` WHERE `pizzaId`='$itemId' AND `userId`='$userId'";   
        $result = mysqli_query($conn, $sql);
        echo "<script>alert('Removed');
                window.history.back(1);
            </script>";
    }
    if(isset($_POST['removeAllItem'])) {
        $sql = "DELETE FROM `viewcart` WHERE `userId`='$userId'";   
        $result = mysqli_query($conn, $sql);
        echo "<script>alert('Removed All');
                window.history.back(1);
            </script>";
    }
    if(isset($_POST['checkout'])) {
        $amount = $_POST["amount"];
        $address1 = $_POST["address"];
        $address2 = $_POST["address1"];
        $phone = $_POST["phone"];
        $zipcode = $_POST["zipcode"];
        $password = $_POST["password"];
        $address = $address1.", ".$address2;
        
        $passSql = "SELECT * FROM users WHERE id='$userId'"; 
        $passResult = mysqli_query($conn, $passSql);
        $passRow = mysqli_fetch_assoc($passResult);
        $userName = $passRow['username'];
    
        if (password_verify($password, $passRow['password'])){ 
            // Insert into orders table
            $sql = "INSERT INTO `orders` (`userId`, `address`, `zipCode`, `phoneNo`, `amount`, `paymentMode`, `orderStatus`, `orderDate`) 
                    VALUES ('$userId', '$address', '$zipcode', '$phone', '$amount', '0', '0', current_timestamp())";
            $result = mysqli_query($conn, $sql);
            $orderId = $conn->insert_id;
    
            if ($result) {
                // Fetch items from the cart
                $cartSql = "SELECT * FROM `viewcart` WHERE userId='$userId'"; 
                $cartResult = mysqli_query($conn, $cartSql);
                
                while($cartRow = mysqli_fetch_assoc($cartResult)) {
                    $pizzaId = $cartRow['pizzaId'];
                    $itemQuantity = $cartRow['itemQuantity'];
                    
                    // Insert each item into orderitems table
                    $itemSql = "INSERT INTO `orderitems` (`orderId`, `pizzaId`, `itemQuantity`) 
                                VALUES ('$orderId', '$pizzaId', '$itemQuantity')";
                    mysqli_query($conn, $itemSql);
    
                    // Reduce the quantity in the pizza table
                    $quantitySql = "SELECT quantity FROM pizza WHERE pizzaId = '$pizzaId'";
                    $quantityResult = mysqli_query($conn, $quantitySql);
                    $quantityRow = mysqli_fetch_assoc($quantityResult);
                    $currentQuantity = $quantityRow['quantity'];
                    $newQuantity = $currentQuantity - $itemQuantity;
    
                    // If stock is sufficient, update the pizza quantity
                    if ($newQuantity >= 0) {
                        $updateSql = "UPDATE pizza SET quantity = '$newQuantity' WHERE pizzaId = '$pizzaId'";
                        mysqli_query($conn, $updateSql);
                    } else {
                        // Handle case where stock is insufficient (e.g., show error, cancel order)
                        echo '<script>alert("Insufficient stock for item: ' . $pizzaId . '. Please adjust your order.");
                              window.history.back(1);
                              </script>';
                        exit();
                    }
                }
                
                // Clear the cart after placing the order
                $deleteCartSql = "DELETE FROM `viewcart` WHERE `userId`='$userId'";   
                mysqli_query($conn, $deleteCartSql);
    
                // Show success message
                echo '<script>alert("Thanks for ordering with us. Your order id is ' .$orderId. '.");
                    window.location.href="../index.php";  
                    </script>';
                exit();
            }
        } else {
            echo '<script>alert("Incorrect Password! Please enter correct Password.");
                  window.history.back(1);
                  </script>';
            exit();
        }    
    }
}    
?>

