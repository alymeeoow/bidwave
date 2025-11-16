<?php

require "../../../php/edit_bio.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT BIO</title>
    <link rel="stylesheet" href="../../../static/style/edit_bio.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
</head>

<body>
    <div class="login">
        <div class="container">
            <div class="container2">
                <input type="checkbox" id="signup_toggle">
                <form class="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                    <div class="form_front">
                        <div class="form_details"> Edit Bio</div>
                        <button class="back"><a href="profile.php">Back</a></button>
                        <?php if (!empty($errorBannerMessage)) : ?>
                            <div class="error-banner"><?php echo $errorBannerMessage; ?></div>
                        <?php endif; ?>

                        <div class="parent">
                            <div class="input-group">

                            <textarea placeholder="Enter Bio" class="input" name="bio" rows="10"><?php echo htmlspecialchars($bio); ?></textarea>

                          
                            </div>
                        </div>
                        <button class="btn" type="submit" style="align-items: center;">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <script src="../../static/javascript/user_details.js"></script>
</body>

</html>
