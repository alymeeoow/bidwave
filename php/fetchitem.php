<?php
session_start();

include_once "dbConnection.php";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT p.product_id, p.name AS item_name, p.description AS item_description, 
        p.start_time, p.end_time, p.photo_path, p.name, p.description, p.category,
        COALESCE(MAX(b.bid_amount), p.starting_price) AS current_bid,
        COALESCE(MAX(b.user_id), 'No bidder') AS highest_bidder_id
        FROM bidwave_products p
        LEFT JOIN bidwave_bids b ON p.product_id = b.product_id
        GROUP BY p.product_id";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      
        echo "<div class='bids' data-product-id='" . $row['product_id'] . "' data-category='" . $row['category'] . "' data-start-time='" . $row['start_time'] . "' data-end-time='" . $row['end_time'] . "'>
                <div class='bidtop'>
                    <div class='bidpic'>
                        <img src='" . $row['photo_path'] . "' alt='Product Photo'>
                    </div>
                    <div class='bidoption'>
                        <div class='bidtime' id='remainingTime" . $row['product_id'] . "'>
                            <h2>Loading...</h2>
                        </div>
                        <div class='bidcurrent'>
                            <h3>current bid:<br>" . $row['current_bid'] . " ₱</h3>
                        </div>
                        <div class='bidplace'>
                            <h4>PLACE BID</h4>
                        </div>
                        <div class='bidinput'>
                            <input type='number' class='inputnum' maxlength='4'>
                            <h3>₱</h3>
                        </div>
                        <div class='bidconfirm'>
                            <button class='confirm' onclick='confirmBid(" . $row['product_id'] . ")'>CONFIRM</button>
                        </div>
                    </div>
                </div>
                <div class='bidbot'>
                    <div class='bidname'>
                        <h1>" . $row['item_name'] . "</h1>
                    </div>
                    <div class='biddes'>
                        <p>" . $row['item_description'] . "</p>
                    </div>
                </div>
              </div>";
    }
} else {
 
   
}


$conn->close();
?>
