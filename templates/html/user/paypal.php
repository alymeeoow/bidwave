<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<?php

include_once '../../../php/dbConnection.php';
include_once 'config.php';

function fetchUserItemForPaypalPayment($userId) {
    global $conn;


    $stmt = $conn->prepare("SELECT * FROM bidwave_transactions WHERE user_id = ? AND payment_method = 'Paypal' AND payment_status = 'Pending'");

 
    $stmt->bind_param("s", $userId);

 
    $stmt->execute();

 
    $result = $stmt->get_result();

  
    if ($result->num_rows > 0) {
       
        $row = $result->fetch_assoc();
        return $row;
    } else {
        return null;
    }


    $stmt->close();
}


session_start();
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

  
    $userItem = fetchUserItemForPaypalPayment($userId);

  
    if ($userItem) {
        $item_name = $userItem['item_name'];
        $bid_amount = $userItem['bid_amount'];
    } else {
     
        $item_name = "";
        $bid_amount = "";
    }
} else {
 
    $item_name = "";
    $bid_amount = "";
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .order-details {
            margin-bottom: 20px;
        }

        .order-details p {
            margin: 10px 0;
            color: #555;
        }

        .paypal-button {
            text-align: center;
        }

        .paypal-submit-button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .paypal-submit-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>PayPal Payment</h1>
        <div class="order-details">
            <p><strong>Item Name:</strong> <?php echo $item_name; ?></p>
            <p><strong>Amount:</strong> P<?php echo $bid_amount; ?></p>
        </div>
        <div class="paypal-button">
          
            <form action="<?php echo PAYPAL_URL; ?>" method="post">
                <input type="hidden" name="item_name" value="<?php echo $item_name; ?>">
                <input type="hidden" name="bid_amount" value="<?php echo $bid_amount; ?>">
                <input type="hidden" name="cmd" value="_xclick">
                <input type="hidden" name="business" value="<?php echo PAYPAL_ID; ?>">
                <input type="hidden" name="amount" value="<?php echo $bid_amount; ?>">
                <input type="hidden" name="currency_code" value="<?php echo PAYPAL_CURRENCY; ?>">
                <input type="hidden" name="return" value="<?php echo PAYPAL_RETURN_URL; ?>">
                <input type="hidden" name="cancel_return" value="<?php echo PAYPAL_CANCEL_URL; ?>">
                <input type="submit" value="Proceed to PayPal" class="paypal-submit-button">
            </form>
        </div>
    </div>
</body>

</html>
