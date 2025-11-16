<?php

require_once "../../../php/login.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="../../../static/style/login.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
</head>

<body>
    <div class="login">
        <div class="container">
            <input type="checkbox" id="signup_toggle">
            <form class="form" action="login.php" method="post">
                <div class="form_front">
                    <div class="form_details">Login</div>
                    <?php if (!empty($errorBannerMessage)) : ?>
                        <div class="error-banner"><?php echo $errorBannerMessage; ?></div>
                    <?php endif; ?>
                    <input placeholder="Username or Email" class="input" type="text" name="username_or_email">
                    <input placeholder="Password" class="input" type="password" name="password">
                    <button class="btn" type="submit">Login</button>
                    <span class="switch">Don't have an account?
                        <label class="signup_tog" for="signup_toggle" onclick="redirectToSignupPage()">
                            Sign Up
                        </label>
                    </span>
                </div>
            </form>
        </div>
    </div>
    <script>
        function redirectToSignupPage() {
            window.location.href = "signup.php";
        }
    </script>
</body>

</html>
