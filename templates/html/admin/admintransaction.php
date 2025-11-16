<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../../static/style/admintransaction.css">
</head>

<body>
    <div class="whole">
        <div class="sidebar">
            <div class="name">
                <h1>BidWave</h1>
            </div>
            <div class="option">
                <div class="opt dashboard" onclick="redirect('admin.php')">
                    <h1>Dashboard</h1>
                </div>
                <div class="opt products" onclick="redirect('product.php')">
                    <h1>Products</h1>
                </div>
                <div class="opt history" onclick="redirect('adminhistory.php')">
                    <h1> Product History</h1>
                </div>
                <div class="opt report" onclick="redirect('admintransaction.php')">
                    <h1>Product Transaction</h1>
                </div>
                <div class="opt chat" onclick="redirect('AdminChat.php')">
                    <h1>Chat</h1>
                </div>
            </div>
        </div>
        <div class="con">
            <div class="top">
                <div class="menu">
                    <i onclick="toggleMenu()" class="menu-icon fas fa-bars"></i>
                    <div class="sidemenu">
                        <div class="menudashboard fff" onclick="redirect('admin.html')">
                            <p>Dashboard</p>
                        </div>
                        <div class="menuproducts fff" onclick="redirect('product.html')">
                            <p>Products</p>
                        </div>
                        <div class="menuhistory fff" onclick="redirect('history.html')">
                            <p>History</p>
                        </div>
                        <div class="menureport fff" onclick="redirect('report.html')">
                            <p>Report</p>
                        </div>
                        <div class="menuchat fff" onclick="redirect('chat.html')">
                            <p>Chat</p>
                        </div>
                    </div>
                </div>
                <div class="search">
                    <div class="consearch">
                        <div class="inp">
                            <input type="text" spellcheck="false">
                        </div>
                        <div class="iconsearch">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>
                <div class="notif">
                    <i class="notification-icon fas fa-bell"></i>
                </div>
                <div class="drop">
                    <div class="conusername">
                        <div class="user">
                            <p>ADMIN USER</p>
                        </div>
                        <div class="down">
                            <i onclick="toggleDropdown()" class="dropdown-icon fas fa-caret-down"></i>
                        </div>
                    </div>
                    <div class="conlogout">
                        <div class="tolog">
                            <p>Logout</p>
                        </div>
                        <div class="logicon">
                            <i class="logout-icon fas fa-sign-out-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="navproduct">
                    <div class="add" onclick="redirect('addproduct.html')">
                        <i class="fas fa-plus"></i>
                        <p>ADD PRODUCTS</p>
                    </div>
                    <div class="view" onclick="redirect('viewproduct.html')">
                        <i class="fas fa-eye"></i>
                        <p>VIEW PRODUCTS</p>
                    </div>
                    <div class="view" onclick="redirect('viewproduct.html')">
                        <i class="fas fa-gavel"></i>
                        <p>AUCTION ITEM</p>
                    </div>
                </div>
                <div class="tables">
                    <table>
                        <tr class="trheader">
                            <td>Picture</td>

                            <td>Name</td>
                            <td>Amount</td>
                            <td>Payment Method</td>
                            <td>User Email</td>
                            <td>Contact Number</td>
                            <td>Country</td>
                            <td>Region</td>
                            <td>Province</td>
                            <td>City</td>
                            <td>Barangay</td>
                            <td>Street</td>
                            <td>House Number</td>
                            <td>LandMark</td>
                            <td>Other Details</td>
                            <td>Payment Status</td>
                            <td>Created at</td>
                        </tr>
                        <?php
                       
                        include '../../../php/dbConnection.php';

                    
                        $sql = "SELECT t.transaction_id, t.user_id, t.item_name, t.bid_amount, t.product_id, t.payment_method, t.contact_number, 
       t.country, t.region, t.province, t.city, t.barangay, t.street, t.house_number, t.landmark, t.other_details, 
       t.payment_status, t.created_at, p.photo_path
    FROM bidwave_transactions t
    LEFT JOIN bidwave_product_history p ON t.product_id = p.product_id";
                        $result = $conn->query($sql);

                    
                        if ($result->num_rows > 0) {
                          
                            while ($row = $result->fetch_assoc()) {
                              
                                $userId = $row['user_id'];
                                $userSql = "SELECT email FROM bidwave_users WHERE user_id = '$userId'";
                                $userResult = $conn->query($userSql);
                                $userRow = $userResult->fetch_assoc();
                                $userEmail = $userRow['email'];

                                echo "<tr>";
                                echo "<td><img src='" . $row['photo_path'] . "' alt=''></td>";
                                echo "<td>" . $row['item_name'] . "</td>";
                                echo "<td>" . $row['bid_amount'] . "</td>";
                                echo "<td>" . $row['payment_method'] . "</td>";
                                echo "<td>" . $userEmail . "</td>"; 
                                echo "<td>" . $row['contact_number'] . "</td>";
                                echo "<td>" . $row['country'] . "</td>";
                                echo "<td>" . $row['region'] . "</td>";
                                echo "<td>" . $row['province'] . "</td>";
                                echo "<td>" . $row['city'] . "</td>";
                                echo "<td>" . $row['barangay'] . "</td>";
                                echo "<td>" . $row['street'] . "</td>";
                                echo "<td>" . $row['house_number'] . "</td>";
                                echo "<td>" . $row['landmark'] . "</td>";
                                echo "<td>" . $row['other_details'] . "</td>";
                                echo "<td>" . $row['payment_status'] . "</td>";
                                echo "<td>" . $row['created_at'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='17'>No data found</td></tr>";
                        }

                       
                        $conn->close();
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleDropdown() {
            var conlogout = document.querySelector('.conlogout');
            var dropdown = document.querySelector('.fa-caret-down');
            if (conlogout.style.display === 'none' || conlogout.style.display === '') {
                conlogout.style.display = 'flex';
                conlogout.style.bottom = '-20px';
                dropdown.style.transform = 'rotate(180deg)';
            } else {
                conlogout.style.display = 'none';
                conlogout.style.display = '-10px';
                dropdown.style.transform = 'rotate(0deg)';
            }
        }

        function toggleMenu() {
            var sidemenu = document.querySelector('.sidemenu');
            if (sidemenu.style.display === 'none' || sidemenu.style.display === '') {
                sidemenu.style.display = 'block';
            } else {
                sidemenu.style.display = 'none';
            }
        }

        function redirect(page) {
            window.location.href = page;
        }
    </script>
</body>

</html>