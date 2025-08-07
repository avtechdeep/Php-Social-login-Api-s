<?php
require 'config.php';

require_once 'vendor/autoload.php';

$fb = new \Facebook\Facebook([
  'app_id' => FB_APP_ID,
  'app_secret' => FB_APP_SECRET,
  'default_graph_version' => 'v17.0',
]);

$helper = $fb->getRedirectLoginHelper();

try {
    $accessToken = $helper->getAccessToken(FB_REDIRECT_URI);
    if (!$accessToken) {
        throw new Exception("No access token.");
    }

    $response = $fb->get('/me?fields=id,name,email,picture', $accessToken);
    $user = $response->getGraphUser();

    $_SESSION['user'] = [
        'name' => $user['name'],
        'email' => $user['email'],
        'picture' => $user['picture']['url'],
    ];

    header('Location: index.php');
    exit;
} catch (Exception $e) {
    echo 'Facebook Login failed: ' . $e->getMessage();
}
