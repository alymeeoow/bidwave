<?php
require "../../../php/edit_user_profile.php";

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT PROFILE</title>
    <link rel="stylesheet" href="../../../static/style/edit_user_profile.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
</head>

<body>
 

        <div class="login">
            <div class="container">
                <div class="container2">
                    <input type="checkbox" id="signup_toggle">
                    <form class="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <div class="form_front">

                            <div class="form_details">Edit Profile</div>
                            <button class="back"><a href="profile.php">Back</a></button>
                            <div class="parent">
                                <div class="input-group">
                                    <input placeholder="First Name" class="input" type="text" name="first_name" value="<?php echo $first_name; ?>" required>
                                    <input placeholder="Last Name" class="input" type="text" name="last_name" value="<?php echo $last_name; ?>" required>
                                    <input placeholder="Birthday" class="input" type="date" id="birthdate" name="birthdate" value="<?php echo $birthdate; ?>" required>
                                    <input placeholder="Age" class="input" type="number" id="age" name="age" value="<?php echo $age; ?>" readonly>
                                </div>
                                <div class="input-group links">
                                    <input placeholder="Facebook Link" class="input" type="text" name="facebook_link" value="<?php echo $facebook_link; ?>">
                                    <input placeholder="Tiktok Link" class="input" type="text" name="tiktok_link" value="<?php echo $tiktok_link; ?>">
                                    <input placeholder="Twitter Link" class="input" type="text" name="twitter_link" value="<?php echo $twitter_link; ?>">
                                    <input placeholder="Instagram Link" class="input" type="text" name="instagram_link" value="<?php echo $instagram_link; ?>">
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