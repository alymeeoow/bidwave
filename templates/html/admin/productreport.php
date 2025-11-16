<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../../static/style/productreport.css">
</head>
<body>
    <div class="whole">
        <div class="sidebar">
            <div class="name">
                <h1>BidWave</h1>
            </div>
            <div class="option">
                <div class="opt dashboard" onclick="redirect('admin.html')">
                    <h1>Dashboard</h1>
                </div>
                <div class="opt products" onclick="redirect('product.html')">
                    <h1>Products</h1>
                </div>
                <div class="opt users">
                    <h1>Users</h1>
                </div>
                <div class="opt report">
                    <h1>Report</h1>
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
                        <div class="menuusers fff">
                            <p>Users</p>
                        </div>
                        <div class="menureport fff">
                            <p>Report</p>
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
                    <div class="view">
                        <i class="fas fa-eye"></i>
                        <p>VIEW PRODUCTS</p>
                    </div>
                </div>
                <div class="tostick">
                    <div class="categories">
                        <div class="radio-container">
                            <input type="radio" name="caca" id="all" checked>
                            <label for="all">All</label>
                            <p>ALL</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="clothing">
                            <label for="clothing">Clothing</label>
                            <p>Clothing</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Appliances">
                            <label for="Appliances">Appliances</label>
                            <p>Appliances</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Books">
                            <label for="Books">Books</label>
                            <p>Books</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Toys">
                            <label for="Toys">Toys</label>
                            <p>Toys</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Sports Equipment">
                            <label for="Sports Equipment">Sports Equipment</label>
                            <p>Sports Equipment</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Accessories">
                            <label for="Accessories">Accessories</label>
                            <p>Accessories</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Furniture">
                            <label for="Furniture">Furniture</label>
                            <p>Furniture</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Pet Supplies">
                            <label for="Pet Supplies">Pet Supplies</label>
                            <p>Pet Supplies</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Art">
                            <label for="Art">Art</label>
                            <p>Art</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Musical Instruments">
                            <label for="Musical Instruments">Musical Instruments</label>
                            <p>Musical Instruments</p>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="caca" id="Electronics">
                            <label for="Electronics">Electronics</label>
                            <p>Electronics</p>
                        </div>
                    </div>
                    <div class="black"></div>
                </div>
                
                <div class="conitems">
                    <table>
                        <tr class="trheader">
                            <td>Picture</td>
                            <td>Name</td>
                            <td>Description</td>
                            <td>Starting Price</td>
                            <td>Status</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapap papapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapap papapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapap papapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapappa papapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papap appapapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapa ppapapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapa ppapapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapapp  apapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapapp apapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapapp  apapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapapp apapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapapp apapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
                        <tr>
                            <td><img src="E.png" alt=""></td>
                            <td>papapapp apapapap</td>
                            <td>haha</td>
                            <td>50</td>
                            <td>Ongoing</td>
                        </tr>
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