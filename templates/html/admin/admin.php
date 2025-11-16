<?php
include "../../../php/admin.php"
?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../../static/style/admin.css">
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
                    <h1>Product History</h1>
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
                      
                    </div>
                </div>
                <div class="search">
                    <div class="consearch">
                        <div class="inp">
                            <input type="text">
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

                            <a href="../../../php/adminLogout.php">
                                <p>LOGOUT</p>
                            </a>
                            
                            
                        </div>
                        <div class="logicon">
                            <i class="logout-icon fas fa-sign-out-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="navproduct">
                    <div class="add" onclick="redirect('addproduct.php')">
                        <i class="fas fa-plus"></i>
                        <p>ADD PRODUCTS</p>
                    </div>
                    <div class="view" onclick="redirect('viewproduct.html')">
                        <i class="fas fa-eye"></i>
                        <p>VIEW PRODUCTS</p>
                    </div>
                </div>
                <div class="bot">
                    <div class="numberuser">
                        <div class="connum">
                            <div class="num">
                            <p><?php echo $totalUsers; ?></p>
                            </div>
                            <div class="forp">
                                <p>Total Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="likes">
                    <div class="conlike">
                        <div class="tablecon">
                            <table>
                                <tr>
                                    <th>User</th>
                                    <th>Status</th>
                                </tr>
                                <?php if ($resultUsers->num_rows > 0) : ?>
                                    <?php while ($rowUser = $resultUsers->fetch_assoc()) : ?>
                                        <tr>
                                            <td><?php echo $rowUser['username']; ?></td>
                                            <td><?php echo $rowUser['status']; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="2">No users found</td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="feedback">
                    <p>Feedback</p>
                </div>
                <div class="confeed">
                    <div class="feed">
                        <div class="ins">
                            <div class="pro">
                                <div class="pic">
                                    <img src="E.png" alt="">
                                </div>
                                <div class="feeduser">
                                    <p>Username</p>
                                </div>
                            </div>
                            <div class="comment">
                                <p>feedback feedback feedback</p>
                            </div>
                        </div>
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
                    <div class="feed">
                        
                    </div>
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