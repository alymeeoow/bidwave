<?php

session_start();

include_once '../../../php/dbConnection.php';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['order_placed']) && $_SESSION['order_placed'] && isset($_SESSION['payment_method']) && $_SESSION['payment_method'] === 'CashonDelivery') {
    // Show the success banner
    $successBannerDisplay = 'block';
} else {
    // Hide the success banner by default
    $successBannerDisplay = 'none';
}
// Retrieve product_id from URL parameters
$product_id = isset($_GET['product_id']) ? $_GET['product_id'] : '';
$item_name = isset($_GET['item_name']) ? $_GET['item_name'] : '';
$bid_amount = isset($_GET['bid_amount']) ? $_GET['bid_amount'] : '';

// Check if product_id is not empty
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $contact = isset($_POST['contact_number']) ? $_POST['contact_number'] : '';
    $country = isset($_POST['country']) ? $_POST['country'] : '';
    $region = isset($_POST['region']) ? $_POST['region'] : '';
    $province = isset($_POST['province']) ? $_POST['province'] : '';
    $city = isset($_POST['city']) ? $_POST['city'] : '';
    $barangay = isset($_POST['barangay']) ? $_POST['barangay'] : '';
    $street = isset($_POST['street']) ? $_POST['street'] : '';
    $house_number = isset($_POST['house_number']) ? $_POST['house_number'] : '';
    $landmark = isset($_POST['landmark']) ? $_POST['landmark'] : '';
    $other_details = isset($_POST['other']) ? $_POST['other'] : ''; // Changed to match textarea name
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
    $item_name = isset($_POST['item_name']) ? $_POST['item_name'] : '';
    $bid_amount = isset($_POST['bid_amount']) ? $_POST['bid_amount'] : '';

    // Sanitize input data
    $contact = htmlspecialchars($contact);
    $country = htmlspecialchars($country);
    $region = htmlspecialchars($region);
    $province = htmlspecialchars($province);
    $city = htmlspecialchars($city);
    $barangay = htmlspecialchars($barangay);
    $street = htmlspecialchars($street);
    $house_number = htmlspecialchars($house_number);
    $landmark = htmlspecialchars($landmark);
    $other_details = htmlspecialchars($other_details);
    $payment_method = htmlspecialchars($payment_method);
    $product_id = htmlspecialchars($product_id);
    $item_name = htmlspecialchars($item_name);
    $bid_amount = htmlspecialchars($bid_amount);

    $user_id = $_SESSION['user_id'];

    // Insert into database
    $sql = "INSERT INTO bidwave_transactions (user_id, contact_number, country, region, province, city, barangay, street, house_number, landmark, other_details, payment_method, product_id, item_name, bid_amount) 
        VALUES ('$user_id', '$contact', '$country', '$region', '$province', '$city', '$barangay', '$street', '$house_number', '$landmark', '$other_details', '$payment_method', '$product_id', '$item_name', '$bid_amount')";

    if ($conn->query($sql) === TRUE) {
        // Redirect based on payment method
        if ($payment_method === 'Paypal') {
            header('Location: paypal.php');
            exit();
        } elseif ($payment_method === 'CashonDelivery') {
            // For Cash on Delivery, set payment_status to CashonDelivery
            $sql_update = "UPDATE bidwave_transactions SET payment_status = 'CashonDelivery' WHERE user_id = '$user_id' AND product_id = '$product_id'";
            if ($conn->query($sql_update) === TRUE) {
            } else {
                echo "Error updating payment status: " . $conn->error;
            }
        } else {
        }
    } else {
        echo "Error placing order: " . $conn->error;
    }

    $conn->close();
} else {
}
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BidWave Payment</title>
    <link rel="stylesheet" href="../../../static/style/payment.css">
</head>

<body>
    <div class="whole">
        <form action="payment.php" method="POST">
            <div class="shipping">
                <h1>Shipping Details</h1>
            </div>
            <div class="con">
                <div class="conadd">

                    <div class="contact part">
                        <div class="labels">
                            <label for="contact">Contact Number:</label>
                        </div>
                        <div class="inputs">
                            <input type="tel" name="contact_number" id="contact" required placeholder="Contact Number *">
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="country">Country:</label>
                        </div>
                        <div class="inputs">
                            <select id="country" name="country" required>
                                <option value="Philippines">Philippines</option>
                            </select>
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="region">Region:</label>
                        </div>
                        <div class="inputs">
                            <select id="region" name="region" required>
                                <option value="0" hidden>Select Region *</option>
                            </select>
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="province">Province:</label>
                        </div>
                        <div class="inputs">
                            <select id="province" name="province" required>
                                <option value="" hidden>Select Province *</option>
                                <!-- Province options will be dynamically populated via JavaScript -->
                            </select>
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="city">City/Municipality:</label>
                        </div>
                        <div class="inputs">
                            <select id="city" name="city" required>
                                <option value="" hidden>Select City/Municipality *</option>
                                <!-- City options will be dynamically populated via JavaScript -->
                            </select>
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="barangay">Barangay:</label>
                        </div>
                        <div class="inputs">
                            <select id="barangay" name="barangay" required>
                                <option value="" hidden>Select Barangay *</option>
                            </select>
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="street">Street:</label>
                        </div>
                        <div class="inputs">
                            <input type="text" name="street" id="street" required placeholder="Street *">
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="house_number">House Number:</label>
                        </div>
                        <div class="inputs">
                            <input type="text" name="house_number" id="house_number" required placeholder="House Number *">
                        </div>
                    </div>
                    <div class="contact part">
                        <div class="labels">
                            <label for="landmark">Landmark:</label>
                        </div>
                        <div class="inputs">
                            <input type="text" name="landmark" id="landmark" required placeholder="Landmark *">
                        </div>
                    </div>

                    <div class="contact part">
                        <div class="labels">
                            <label for="payment_method">Payment Method:</label>
                        </div>
                        <div class="inputs">
                            <select id="payment_method" name="payment_method" required>
                                <option value="Paypal">Paypal</option>
                                <option value="CashonDelivery">CashonDelivery</option>
                            </select>
                        </div>
                    </div>
                    <div class="other part">
                        <div class="labels">
                            <label for="other">Other Details:</label>
                        </div>
                        <div class="inputs">
                            <textarea name="other" id="other" cols="30" rows="10" placeholder="(Optional)" spellcheck="false"></textarea>
                        </div>
                    </div>

                  


                    <div class="conbtn">

                    <button onclick="back()">Back to Profile </button>
                       
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        <input type="hidden" name="item_name" value="<?php echo $item_name; ?>">
                        <input type="hidden" name="bid_amount" value="<?php echo $bid_amount; ?>">



                        <button type="submit">Place Order</button>
                    </div>
        </form>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const regionDropdown = document.getElementById('region');
            const provinceDropdown = document.getElementById('province');
            const cityDropdown = document.getElementById('city');
            const barangayDropdown = document.getElementById('barangay');

            fetch('./json/region.json')
                .then(response => response.json())
                .then(data => {
                    data.forEach(region => {
                        const option = new Option(region.region_name, region.region_code);
                        regionDropdown.appendChild(option);
                    });
                });

            regionDropdown.addEventListener('change', function() {
                const regionCode = this.value;
                provinceDropdown.innerHTML = '<option value="" hidden>Select Province *</option>';
                cityDropdown.innerHTML = '<option value="" hidden>Select City/Municipality *</option>';
                barangayDropdown.innerHTML = '<option value="" hidden>Select Barangay *</option>';

                if (regionCode) {
                    fetch('./json/provinces.json')
                        .then(response => response.json())
                        .then(provinces => {
                            const provincesInRegion = provinces.filter(province => province.region_code === regionCode);
                            if (provincesInRegion) {
                                provincesInRegion.forEach(province => {
                                    const option = new Option(province.province_name, province.province_code);
                                    provinceDropdown.appendChild(option);
                                });
                            }
                        });
                }
            });

            provinceDropdown.addEventListener('change', function() {
                const provinceCode = this.value;
                cityDropdown.innerHTML = '<option value="" hidden>Select City/Municipality *</option>';
                barangayDropdown.innerHTML = '<option value="" hidden>Select Barangay *</option>';

                if (provinceCode) {
                    fetch('./json/cities.json')
                        .then(response => response.json())
                        .then(cities => {
                            const citiesInProvince = cities.filter(city => city.province_code === provinceCode);
                            if (citiesInProvince) {
                                citiesInProvince.forEach(city => {
                                    const option = new Option(city.city_name, city.city_code);
                                    cityDropdown.appendChild(option);
                                });
                            }
                        });
                }
            });

            cityDropdown.addEventListener('change', function() {
                const cityCode = this.value;
                barangayDropdown.innerHTML = '<option value="" hidden>Select Barangay *</option>';

                if (cityCode) {
                    fetch('./json/barangays.json')
                        .then(response => response.json())
                        .then(barangays => {
                            const barangaysInCity = barangays.filter(barangay => barangay.city_code === cityCode);
                            if (barangaysInCity) {
                                barangaysInCity.forEach(barangay => {
                                    const option = new Option(barangay.brgy_name, barangay.brgy_code);
                                    barangayDropdown.appendChild(option);
                                });
                            }
                        });
                }
            });
        });

        // Add this script at the end of your body tag or in your JavaScript file
document.addEventListener("DOMContentLoaded", function() {
    const paymentMethodDropdown = document.getElementById('payment_method');
    const successBanner = document.getElementById('success-banner');

    paymentMethodDropdown.addEventListener('change', function() {
        if (this.value === 'CashonDelivery') {
            // Show the success banner
            successBanner.style.display = 'block';
        } else {
            // Hide the success banner for other payment methods
            successBanner.style.display = 'none';
        }
    });
});

function back(){


    window.location.href = 'profile.php'
}



    </script>
</body>

</html>