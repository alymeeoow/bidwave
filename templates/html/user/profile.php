<?php
require "../../../php/profile.php";









?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="../../../static/style/profile.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
</head>


<body>
    
    <form action="profile.php" method="post">
        
  
        <div class="whole">
            <div class="top">
                <div class="profile">
                    <div class="in">
                  

                    <a href="landing.php" class="back-button">Back</a>
                        <div class="in-top">
                      
                            <div class="profile-pic">

                                <img src="../../../static/images/wmsu.png" id="profPic">
                            </div>
                            <div class="profile-name">
                                <div class="profile-name">
                                    <h1><?php echo $firstName; ?></h1>
                                    <h1><?php echo $lastName; ?></h1>
                                </div>
                                <button class="profile_edit"><a href="edit_user_profile.php">Edit Profile</a></button>

                            </div>

                        </div>

                        <div class="bio">
                            <button class="bio_edit"><a href="edit_bio.php">Edit Bio</a></button>
                            <h3><?php echo $bio; ?></h3>
                        </div>
                        <div class="detailes">
                            <div class="age det">
                                <div class="per">
                                    <h3>Age</h3>
                                </div>
                                <div class="give">
                                    <h2><?php echo $age; ?></h2>
                                </div>
                            </div>
                            <div class="separate"></div>
                            <div class="birthday det">
                                <div class="per">
                                    <h3>Birthday</h3>
                                </div>
                                <div class="give">
                                    <h2><?php echo $birthdate; ?></h2>
                                </div>
                            </div>
                            <div class="separate"></div>
                            <div class="Email det">
                                <div class="per">
                                    <h3>Email</h3>
                                </div>
                                <div class="give">
                                    <h2><?php echo $email; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
</body>

</html>

<div class="social">
    <a href="<?php echo $facebook; ?>" target="_blank" class="fb">
        <div class="icon">
            <i class="fab fa-facebook"></i>
        </div>
        <div class="alabel">
            <label for="fa-facebook">Facebook</label>
        </div>
    </a>
    <a href="<?php echo $tiktok; ?>" target="_blank" class="tt">
        <div class="icon">
            <i class="fab fa-tiktok"></i>
        </div>
        <div class="alabel">
            <label for="fa-tiktok">Tiktok</label>
        </div>
    </a>
    <a href="<?php echo $twitter; ?>" target="_blank" class="tw">
        <div class="icon">
            <i class="fab fa-twitter"></i>
        </div>
        <div class="alabel">
            <label for="fa-twitter">Twitter</label>
        </div>
    </a>
    <a href="<?php echo $instagram; ?>" target="_blank" class="ig">
        <div class="icon">
            <i class="fab fa-instagram"></i>
        </div>
        <div class="alabel">
            <label for="fa-instagram">Instagram</label>
        </div>
    </a>
</div>
<div class="radioitems" id="radioitems">
    <input type="radio" id="radioitem1" class="radiobtn myProduct" name="radioitem" onclick="scrollToElement('radioitems')" checked>
    <label for="radioitem1">HISTORY</label>
    <input type="radio" id="radioitem2" class="radiobtn bids" name="radioitem" onclick="scrollToElement('radioitems')">
   

</div>
<div class="items">
    <table>
        <tr class="tableHeader">
            <td>Photo</td>
            <td>Item Name</td>
            <td>Item Description</td>
            <td>Bid Amount</td>
            <td>Status</td>
            <td>Result</td>
            <td>Bid Timestamp</td>
            <td>Payment</td>
        </tr>
        <?php
      
      
      foreach ($userBidHistory as $bid) {
        echo "<tr>";
        echo "<td><img src='{$bid['photo_path']}' ></td>"; 
        echo "<td>{$bid['item_name']}</td>";
        echo "<td>{$bid['item_description']}</td>";
        echo "<td>{$bid['bid_amount']}</td>";
        echo "<td>{$bid['status']}</td>";
        echo "<td>{$bid['result']}</td>";
        echo "<td>" . date('F d, Y h:i A', strtotime($bid['bid_timestamp'])) . "</td>"; 
        echo "<td>";
        
        if ($bid['status'] == 'ongoing') {
            echo "ongoing";
        } elseif ($bid['result'] == 'win') {
            if ($bid['payment_status'] == 'Paid') {
                echo "Paid";
            } elseif ($bid['payment_status'] == 'Cash on Delivery') {
                echo "Cash on Delivery";
            } else {
                echo "<button type='button' class='paymentButton' onclick=\"proceedToPayment('{$bid['item_name']}', '{$bid['bid_amount']}', '{$bid['product_id']}')\">Proceed to Payment</button>";
            }
        } elseif ($bid['status'] == 'paid') {
            echo "Paid";
        } else {
            echo "Bid Lost";
        }
        
        echo "</td>";
        echo "</tr>";

        
      }
    
    
    
    
        
    

    ?>
    
    </table>
</div>



</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const meetAnchor = document.querySelector('.radiobtn');
        meetAnchor.addEventListener('click', function() {
            scrollToElement('radioitems');
        });
    });

    function scrollToElement(elementId) {
        var element = document.getElementById(elementId);
        if (element) {
            var offsetTop = element.offsetTop;
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        const myProduct = document.querySelector('.myProduct');
        const bids = document.querySelector('.bids');
        const history = document.querySelector('.history');
        const headerResults = document.querySelectorAll('.headerResult');
        const results = document.querySelectorAll('.result');

        function handleResultDisplay() {
            if (myProduct.checked) {
                headerResults.forEach(function(headerResult) {
                    headerResult.style.display = 'none';
                });
                results.forEach(function(result) {
                    result.style.display = 'none';
                });
            } else {
                headerResults.forEach(function(headerResult) {
                    headerResult.style.display = 'block';
                });
                results.forEach(function(result) {
                    result.style.display = 'block';
                });
            }
        }

        handleResultDisplay();

        myProduct.addEventListener('change', handleResultDisplay);
        bids.addEventListener('change', handleResultDisplay);
        history.addEventListener('change', handleResultDisplay);
    });

    function redirectToPage(url) {
        window.location.href = url;
    }
    document.addEventListener("DOMContentLoaded", function() {
        const uploadInput = document.getElementById('uploadInput');
        const uploadedImage = document.getElementById('uploadedImage');

        uploadInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    uploadedImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        const cancelButton = document.getElementById('cancelButton');
        const conproduct = document.querySelector('.conproduct');
        const btnaddproduct = document.querySelector('.btnaddproduct');

        cancelButton.addEventListener('click', function() {
            conproduct.style.display = 'none';
            document.body.style.overflowY = 'auto';
        });

        btnaddproduct.addEventListener('click', function() {
            conproduct.style.display = 'flex';
            document.body.style.overflowY = 'hidden';
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        const inputElement = document.querySelector('.intimespaninput input[type="datetime-local"]');
        const now = new Date();
        const currentDate = now.toISOString().split('.')[0];

        inputElement.setAttribute('min', currentDate);
    });
    document.addEventListener("DOMContentLoaded", function() {
        const cancelButton = document.getElementById('cancelButton');
        const confirmButton = document.querySelector('.confirm');
        const requiredInputs = document.querySelectorAll('.for[required="confirm"]');

        cancelButton.addEventListener('click', function() {
            const conproduct = document.querySelector('.conproduct');
            conproduct.style.display = 'none';
        });

        confirmButton.addEventListener('click', function(event) {
            let isValid = true;
            requiredInputs.forEach(function(input) {
                if (input.value.trim() === '') {
                    isValid = false;
                }
            });

            if (!isValid) {
                event.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });

    function proceedToPayment(itemName, bidAmount, productId) {
    console.log("Item Name: " + itemName);
    console.log("Bid Amount: " + bidAmount);
    console.log("Product ID: " + productId);

 
    window.location.href = 'payment.php?item_name=' + encodeURIComponent(itemName) + '&bid_amount=' + encodeURIComponent(bidAmount) + '&product_id=' + encodeURIComponent(productId);
}

function goBack() {


    window.location.href = "landing.php"
}

</script>

</form>
</body>

</html>