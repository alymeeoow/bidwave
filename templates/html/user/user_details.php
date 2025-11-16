
<?php

 require "../../../php/user_details.php"
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="../../../static/style/user_details.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
</head>

<body>
    <div class="login">
        <div class="container">
            <div class="container2">
                <input type="checkbox" id="signup_toggle">
                <form class="form" action="user_details.php" method="POST">
                    <div class="form_front">
                        <div class="form_details">User Details</div>
                        <?php if (!empty($errorBannerMessage)) : ?>
                            <div class="error-banner"><?php echo $errorBannerMessage; ?></div>
                        <?php endif; ?>

                        <div class="parent">

                            <div class="input-group">
                                <input placeholder="First Name" class="input" type="text" name="first_name" required>
                                <input placeholder="Last Name" class="input" type="text" name="last_name" required>
                                <input placeholder="Birthday" class="input" type="date" id="birthdate" name="birthdate" required>
                                <input placeholder="Age" class="input" type="number" id="age" name="age" readonly>
                            </div>
                            <div class="input-group links">
                                <input placeholder="Facebook Link" class="input" type="text" name="facebook_link" optional>
                                <input placeholder="Tiktok Link" class="input" type="text" name="tiktok_link" optional>
                                <input placeholder="Twitter Link" class="input" type="text" name="twitter_link" optional>
                                <input placeholder="Instagram Link" class="input" type="text" name="instagram_link" optional>
                            </div>
                            </div>

                            <button class="btn" type="submit">Submit</button>
                        </div>
                </form>
            </div>
            </div>
        
        
    </div>

  

    <script src="../../../static/javascript/user_details.js"></script>
</body>

</html>