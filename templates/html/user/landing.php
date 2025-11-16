<?php


include_once "../../../php/landing.php";

include_once "../../../php/OnlineStatus.php";


updateUserStatusOnline($conn);


?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BidWave</title>
    <link rel="stylesheet" href="../../../static/style/landing.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="whole">
        <div class="header">
            <a href="aboutus.html">ABOUT US</a>
            <a href="">HOME</a>
            <a href="#" onclick="scrollToElement('auction')">PRODUCT</a>
            <a href="contact.html">CONTACT</a>
        </div>
        <div class="search">
            <div class="bidwave">
                <h3>BIDWAVE</h3>
            </div>
            <div class="search1">
                <input placeholder="Search" type="text">
            </div>
            <div class="bell">
                <i class="fas fa-bell"></i>
            </div>

            <div class="bell">
    <a href="UserChat.php">
        <i class="fas fa-envelope"></i>
    </a>
</div>
            <div class="myaccount">
                <a href="profile.php" class="abutton">
                    <button>my account</button>
                </a>
            </div>

            <div class="log-out">
                <a href="../../../php/log-out.php" class="abutton">
                    <button>Log-out</button>
                </a>
            </div>
        </div>
        <div class="hot">
            <div class="first">
                <img src="../../../static/images/slides/firstSlide.png" id="first">
            </div>
            <div class="second">
                <img src="../../../static/images/slides/secondSlide.png" id="second">
            </div>
            <div class="third">
                <img src="../../../static/images/slides/trirdSlide.png" id="third">
            </div>
            <div class="forth">
                <img src="../../../static/images/slides/forthSlide.png" id="forth">
            </div>
        </div>
        <div class="category" id="category">
            <h1>Categories:</h1>
        </div>
        <div class="categoryContainer">
            <div class="categorySlide">
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Clothing.png" id="clothing">
                    </div>
                    <div class="tags">
                        <h1 data-category="Clothing"> Clothing</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Appliances.png" id="Appliances">
                    </div>
                    <div class="tags">
                        <h1 data-category="Appliances">Appliances</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Books.png" id="Books">
                    </div>
                    <div class="tags">
                        <h1 data-category="Books">Books</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Toys.png" id="Toys">
                    </div>
                    <div class="tags">
                        <h1 data-category="Toys">Toys</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Sports.png" id="Sports">
                    </div>
                    <div class="tags">
                        <h1 data-category="Sports">Sports<br>Equipment</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Accessories.png" id="Accessories">
                    </div>
                    <div class="tags">
                        <h1 data-category="Accessories">Accessories</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Furniture.png" id="Furniture">
                    </div>
                    <div class="tags">
                        <h1 data-category="Furniture">Furniture</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Pet.png" id="Pet">
                    </div>
                    <div class="tags">
                        <h1 data-category="Pet Supplies">Pet Supplies</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img data-category="Art" src="../../../static/images/categories/Art.png" id="Art">
                    </div>
                    <div class="tags">
                        <h1 data-category="Art">Art</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Musical.png" id="Musical">
                    </div>
                    <div class="tags">
                        <h1 data-category="Musical">Musical Instruments</h1>
                    </div>
                </div>
                <div class="c1">
                    <div class="icon">
                        <img src="../../../static/images/categories/Electronics.png" id="Electronics">
                    </div>
                    <div class="tags">
                        <h1 data-category="Electronics">Electronics</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="auction" id="auction">
            <input class="aucradio" type="radio" id="liveAuction" name="auctionO" value="live auction">
            <label for="liveAuction">Live Auction</label>

        </div>
        <div class="items" id="items">
            <div id="bidSuccessBanner" class="banner"></div>
            <?php foreach ($rows as $row) : ?>
                <div class='bids' data-product-id="<?= $row['product_id'] ?>" data-category="<?= $row['category'] ?>">
                    <div class='bidtop'>
                        <div class='bidpic'>
                            <img src='<?= $row['photo_path'] ?>' id='productPhoto'>
                        </div>
                        <div class='bidoption'>
                            <div class='bidtime' id='remainingTime<?= $row['product_id'] ?>'>

                                <h2>Loading...</h2>

                            </div>
                            <div class='bidcurrent'>
                                <h3>current bid:<br><?php echo $row['current_bid'];  ?> ₱</h3>
                            </div>
                            <div class='bidplace'>
                                <h4>PLACE BID</h4>
                            </div>
                            <div class='bidinput'>
                                <input type='number' class='inputnum' maxlength='4'>
                                <h3>₱</h3>
                            </div>
                            <div class='bidconfirm'>
                                <button class='confirm' onclick='confirmBid(<?= $row['product_id'] ?>)'>CONFIRM</button>
                            </div>
                        </div>
                    </div>
                    <div class='bidbot'>
                        <div class='bidname'>
                            <h1><?= $row['name'] ?></h1>
                        </div>
                        <div class='biddes'>
                            <p><?= $row['description'] ?></p>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const meetAnchor = document.querySelector('.Button1 a');
            meetAnchor.addEventListener('click', function() {
                scrollToElement('auction');
            });

            const memberElement = document.querySelector('.member');
            if (memberElement) {
                memberElement.addEventListener('click', function() {
                    var link = this.getAttribute('href');
                    window.open(link, '_blank');
                });
            }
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


        function reloadPageWhenTimerEnds(productId) {

            var remainingTimeElement = document.getElementById('remainingTime' + productId);
            if (remainingTimeElement.textContent.trim() === '0 d 0 h 0 m 0 s') {

                console.log('Reloading page...');
                window.location.href = window.location.href; // Reload the page
            }
        }

        function updateRemainingTime() {
            <?php foreach ($rows as $row) : ?>
                var startTime<?= $row['product_id'] ?> = new Date('<?= $row['start_time'] ?>');
                var endTime<?= $row['product_id'] ?> = new Date('<?= $row['end_time'] ?>');
                var remainingTime<?= $row['product_id'] ?> = Math.max(0, endTime<?= $row['product_id'] ?>.getTime() - new Date().getTime());
                var days<?= $row['product_id'] ?> = Math.floor(remainingTime<?= $row['product_id'] ?> / (1000 * 60 * 60 * 24));
                var hours<?= $row['product_id'] ?> = Math.floor((remainingTime<?= $row['product_id'] ?> % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes<?= $row['product_id'] ?> = Math.floor((remainingTime<?= $row['product_id'] ?> % (1000 * 60 * 60)) / (1000 * 60));
                var seconds<?= $row['product_id'] ?> = Math.floor((remainingTime<?= $row['product_id'] ?> % (1000 * 60)) / 1000);

                if (days<?= $row['product_id'] ?> == 0 && hours<?= $row['product_id'] ?> == 0 && minutes<?= $row['product_id'] ?> == 0 && seconds<?= $row['product_id'] ?> == 0) {
                    transferProductHistory(<?= $row['product_id'] ?>);
                }

                var remainingTimeString<?= $row['product_id'] ?> = days<?= $row['product_id'] ?> + ' d ' + hours<?= $row['product_id'] ?> + ' h ' + minutes<?= $row['product_id'] ?> + ' m ' + seconds<?= $row['product_id'] ?> + ' s';
                document.getElementById('remainingTime<?= $row['product_id'] ?>').innerHTML = '<h2>' + remainingTimeString<?= $row['product_id'] ?> + '</h2>';

                reloadPageWhenTimerEnds(<?= $row['product_id'] ?>);
            <?php endforeach; ?>
        }



        function transferProductHistory(productId) {
            $.ajax({
                type: 'POST',
                url: '../../../php/transfer.php',
                data: {
                    product_id: productId
                },
                success: function(response) {
                    console.log('Product history transferred successfully for product ' + productId);

                    deleteBids(productId);
                    deleteProduct(productId);
                },
                error: function(xhr, status, error) {
                    console.error('Error transferring product history:', error);
                }
            });
        }



        function deleteBids(productId) {
            $.ajax({
                type: 'POST',
                url: '../../../php/deletebids.php',
                data: {
                    product_id: productId
                },
                success: function(response) {
                    console.log('Bids deleted successfully for product ' + productId);
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting bids:', error);
                }
            });
        }

        function deleteProduct(productId) {
            $.ajax({
                type: 'POST',
                url: '../../../php/deleteproducts.php',
                data: {
                    product_id: productId
                },
                success: function(response) {
                    console.log('Product deleted successfully for product ' + productId);
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting product:', error);
                }
            });
        }

        function checkAndUpdateProductStatus() {

            $.ajax({
                type: 'POST',
                url: '../../../php/checkResultstatus.php',
                success: function(response) {
                    console.log('Product status checked and updated successfully');
                },
                error: function(xhr, status, error) {
                    console.error('Error checking and updating product status:', error);
                }
            });
        }


        checkAndUpdateProductStatus();
        setInterval(checkAndUpdateProductStatus, 1000);






        updateRemainingTime();

        setInterval(updateRemainingTime, 1000);




        function showBanner(message, type) {
            var banner = document.getElementById('bidSuccessBanner');
            banner.textContent = message;
            banner.className = 'banner ' + type;
            banner.style.display = 'block';
            setTimeout(function() {
                banner.style.display = 'none';
            }, 1);
        }

        function confirmBid(productId) {
            var bidAmount = parseFloat(document.querySelector('#items .bids[data-product-id="' + productId + '"] .bidinput .inputnum').value);
            if (isNaN(bidAmount) || bidAmount <= 0) {
                alert("Please enter a valid bid amount.");
                return;
            }


            var currentBid = parseFloat(document.querySelector('#items .bids[data-product-id="' + productId + '"] .bidcurrent h3').textContent.replace('current bid:', '').trim());


            if (bidAmount <= currentBid) {
                alert("Your bid amount must be higher than the current bid.");
                return;
            }

            if (confirm("Are you sure you want to place  a bid for $" + bidAmount + "?")) {
                $.ajax({
                    type: 'POST',
                    url: '<?= $_SERVER["PHP_SELF"] ?>',
                    data: {
                        product_id: productId,
                        bid_amount: bidAmount
                    },
                    success: function(response) {
                        if (response.includes('Bid placed successfully')) {

                            showBanner('Bid placed successfully', 'success');

                            setTimeout(function() {
                                window.location.reload();
                            }, 1000);
                        } else {
                            console.error('Unexpected response:', response);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }
        }



        function updateCurrentBid() {
            $('.bids').each(function() {
                var $this = $(this);
                var productId = $this.data('product-id');
                $.ajax({
                    type: 'POST',
                    url: '../../../php/refreshcurrentbid.php',
                    data: {
                        product_id: productId
                    },
                    success: function(response) {
                        $this.find('.bidcurrent h3').html('current bid:<br>' + response + ' ₱');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating current bid:', error);
                    }
                });
            });
        }
        setInterval(updateCurrentBid, 1000);



        function updateUserStatusOnline() {


            $.ajax({
                type: 'POST',
                url: '../../../php/OnlineStatus.php',
                success: function(response) {
                    console.log('User status updated to online');
                },
                error: function(xhr, status, error) {
                    console.error('Error updating user status:', error);
                }
            });
        }





        $(document).ready(function() {
            updateUserStatusOnline();
        });


        function updateUserStatusOffline() {
            $.ajax({
                type: 'POST',
                url: '../../../php/OfflineStatus.php',
                data: {
                    logout: true
                },
                success: function(response) {
                    console.log('User status updated to offline');
                },
                error: function(xhr, status, error) {
                    console.error('Error updating user status:', error);
                }
            });
        }


        $(document).ready(function() {
            $('.log-out a').click(function(e) {
                e.preventDefault();
                updateUserStatusOffline();

                window.location.href = $(this).attr('href');
            });
        });

        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.tags h1').forEach(function(category) {

                category.addEventListener('click', function() {

                    var categoryName = category.getAttribute('data-category');

                    filterItemsByCategory(categoryName);
                });
            });
        });

        function filterItemsByCategory(categoryName) {

            document.querySelectorAll('.bids').forEach(function(item) {

                var itemCategory = item.getAttribute('data-category');

                if (itemCategory === categoryName) {

                    item.style.display = 'block';
                } else {

                    item.style.display = 'none';
                }
            });
        }





        document.addEventListener('DOMContentLoaded', function() {

            document.querySelector('.search1 input').addEventListener('input', function() {
                var searchQuery = this.value.toLowerCase().trim();
                filterItemsBySearch(searchQuery);
            });
        });

        function filterItemsBySearch(query) {
            document.querySelectorAll('.bids').forEach(function(item) {

                var itemName = item.querySelector('.bidname h1').textContent.toLowerCase();
                var itemDescription = item.querySelector('.biddes p').textContent.toLowerCase();
                var currentBid = item.querySelector('.bidcurrent h3').textContent.toLowerCase();


                if (itemName.includes(query) || itemDescription.includes(query) || currentBid.includes(query)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        var lastFetchTimestamp = null;
        var fetchedItemIds = [];

        function updateItems() {
            $.ajax({
                type: 'GET',
                url: '../../../php/fetchitem.php',
                dataType: 'html',
                data: {
                    lastFetchTimestamp: lastFetchTimestamp
                },
                success: function(response) {
                    var newItems = $(response);
                    var hasNewItems = false;

                    newItems.each(function() {
                        var itemId = $(this).data('product-id');
                        if (!fetchedItemIds.includes(itemId) && $('#items').find('.bids[data-product-id="' + itemId + '"]').length === 0) {
                            $('#items').append($(this));
                            fetchedItemIds.push(itemId);
                            hasNewItems = true;
                        }
                    });

                    lastFetchTimestamp = new Date().toISOString();


                    if (hasNewItems) {
                        updateRemainingTime();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error updating items:', error);

                    $('#items .bidtime h2').text('Loading...');
                }
            });


            setTimeout(function() {

                if ($('#items .bidtime h2:contains("Loading...")').length > 0) {
                    console.log('Bid time is unavailable. Reloading page...');
                    window.location.reload();
                }
            }, 5000);
        }

        updateItems();

        setInterval(updateItems, 1000);
    </script>



</body>

</html>