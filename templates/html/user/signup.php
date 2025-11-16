<?php

require "../../../php/register.php"

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGNUP</title>
    <link rel="stylesheet" href="../../../static/style/signup.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
</head>
<body>
    <div class="login">
        <div class="container">
            <input type="checkbox" id="signup_toggle">
            <form class="form" action="signup.php" method="POST" >
                <div class="form_back">
                    <div class="form_details">SignUp</div>

                    <?php if (!empty($successBannerMessage)) : ?>
                        <div class="success-banner"><?php echo $successBannerMessage; ?></div>
                    <?php elseif (!empty($errorBannerMessage)) : ?>
                        <div class="error-banner"><?php echo $errorBannerMessage; ?></div>
                    <?php endif; ?>
                    <input placeholder="Username" class="input" type="text" name = "username" required>
                    <input placeholder="Email" class="input" type="text" name = "email" required>
                    <input placeholder="Password" class="input" type="password" name = "password" required>
                    <input placeholder="Confirm Password" class="input" type="password" name = "confirm_password" required> 
                    <button id="signup_btn" type="submit" class="btn">Signup</button>
                    <span class="switch">Already have an account? 
                        <label class="signup_tog" for="signup_toggle" onclick="redirectToLoginPage()">
                            Sign In
                        </label>
                    </span>
                </div>
            </form>
        </div>
    </div>
    <script>
        function redirectToLoginPage() {
            window.location.href = "login.php";
        }
    </script>
</body>
</html>
