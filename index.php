<?php
require 'config.php';
?>
<!DOCTYPE html>
<html>
<head><title>Social Login</title></head>
<body>
    <h2>Login using Social Accounts</h2>

    <!-- Google Login Option-->
    <a href="https://accounts.google.com/o/oauth2/auth?scope=email%20profile&redirect_uri=<?= GOOGLE_REDIRECT_URI ?>&response_type=code&client_id=<?= GOOGLE_CLIENT_ID ?>&access_type=online">
        <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png">
    </a>

    <!-- Facebook Login Option-->
    <a href="https://www.facebook.com/v17.0/dialog/oauth?client_id=<?= FB_APP_ID ?>&redirect_uri=<?= FB_REDIRECT_URI ?>&scope=email">
        <img src="https://www.facebook.com/images/fb_icon_325x325.png" width="50">
        Login with Facebook
    </a>

    <?php if (isset($_SESSION['user'])): ?>
        <h3>Welcome <?= $_SESSION['user']['name'] ?></h3>
        <img src="<?= $_SESSION['user']['picture'] ?>" width="100"><br>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</body>
</html>
