<?php

include_once "../../../php/addproduct.php";
date_default_timezone_set('Asia/Manila');

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="../../../static/style/addproduct.css">
</head>

<body>



    <form action="addproduct.php" method="POST" enctype="multipart/form-data">

        <div class="whole">
            <div class="con">
                <div class="form">
                    <div class="pic"></div>
                    <div class="addpic " >
                        <label for="fileInput">Add Photo</label>

                        <input type="file" id="fileInput" name="photo"  required>
                       
                    </div>
                    <div class="toflex">
                        <div class="top">
                            <div class="price">
                                <div class="setn">
                                    <p>Name</p>
                                </div>
                                <div class="inp"><input type="text" name="name" id=""></div>
                            </div>
                            <div class="set">
                        <div class="tag">
                            <p>Set time</p>
                        </div>
                        <div class="start">
                            <div class="setn">
                                <p>Start</p>
                            </div>
                            <div class="inp">
                            
                                <input type="datetime-local" name="start_time" id="start_time"  >
                            </div>
                        </div>
                                  <div class="end">
                            <div class="setn">
                                <p>End</p>
                            </div>
                            <div class="inp">
                               
                                <input type="datetime-local" name="end_time" id="end_time" required>
                            </div>
                        </div>
                    </div>
                            <div class="price">
                                <div class="setn">
                                    <p>Starting Price</p>
                                </div>
                                <div class="inp"><input type="number" name="starting_price" id=""></div>
                            </div>
                        </div>
                        <div class="bot">
                            <div class="category price ">
                                <div class="setn">
                                    <p>Category</p>
                                </div>
                                <div class="inp">
                                    <select id="categorySelect" class="custom-select" name="category" required>
                                        <option value="">Choose Category</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Appliances">Appliances</option>
                                        <option value="Books">Books</option>
                                        <option value="Toys">Toys</option>
                                        <option value="Sports Equipment">Sports Equipment</option>
                                        <option value="Accessories">Accessories</option>
                                        <option value="Furniture">Furniture</option>
                                        <option value="Pet Supplies">Pet Supplies</option>
                                        <option value="Art">Art</option>
                                        <option value="Musical Instruments">Musical Instruments</option>
                                        <option value="Electronics">Electronics</option>
                                    </select>
                                </div>
                            </div>
                            <div class="description">
                                <div class="setn">
                                    <p>Description</p>
                                </div>
                                <input type="hidden" name="admin_id" value="admin_form_identifier">
                                <div class="desinp"><textarea name="description" id="" cols="30" rows="10" spellcheck="false" required></textarea></div>
                            </div>

                            <?php if (!empty($successBanner)) : ?>
                            <div class="success-banner"><?php echo $successBanner; ?></div>
                        <?php elseif (!empty($errorBanner)) : ?>
                            <div class=" error-banner"><?php echo $errorBanner; ?></div>
                        <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="topost">
                        <button class="post" type="submit">Post</button>
                        <button class="cancel" onclick="redirect('admin.php')">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <script src="../../../static/javascript/addproduct.js"></script>
</body>

</html>