<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../../static/style/adminhistory.css">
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
                        <div class="menudashboard fff" onclick="redirect('admin.php')">
                            <p>Dashboard</p>
                        </div>
                        <div class="menuproducts fff" onclick="redirect('product.php')">
                            <p>Products</p>
                        </div>
                        <div class="menuhistory fff" onclick="redirect('adminhistory.php')">
                            <p>Product History</p>
                        </div>
                        <div class="menureport fff" onclick="redirect('transaction.php')">
                            <p>Product Transaction</p>
                        </div>
                        <div class="menuchat fff" onclick="redirect('AdminChat.php')">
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
                            <td>Starting time</td>
                            <td>Ending time</td>
                            <td>Category</td>
                            <td>Description</td>
                            <td>Highest Bidder</td>
                            <td>Bid Amount</td>
                        </tr>
                        <tr>
                        <?php
                       
                        include '../../../php/dbConnection.php';

                       
                        $sql = "SELECT p.photo_path, p.name, p.start_time, p.end_time, p.category, p.description, u.email AS highest_bidder, p.bid_amount
                                FROM bidwave_product_history p
                                LEFT JOIN bidwave_users u ON p.highest_bidder = u.user_id";
                        $result = $conn->query($sql);

                      
                        if ($result->num_rows > 0) {
                         
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><img src='" . $row['photo_path'] . "' alt=''></td>";
                                echo "<td>" . $row['name'] . "</td>";
                                echo "<td>" . $row['start_time'] . "</td>";
                                echo "<td>" . $row['end_time'] . "</td>";
                                echo "<td>" . $row['category'] . "</td>";
                                echo "<td>" . $row['description'] . "</td>";
                                echo "<td>" . $row['highest_bidder'] . "</td>"; 
                                echo "<td>" . $row['bid_amount'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8'>No data found</td></tr>";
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