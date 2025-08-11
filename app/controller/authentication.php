<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!defined('ROOT')) define('ROOT', __DIR__ . '/');

require(ROOT . 'app/model/User.php');
require(ROOT . 'app/model/Mailer.php');

$User = new User();
$Mailer = new Mailer();

// Handle login
if (isset($_POST['loginEmail'], $_POST['loginPassword'])) {
    $email = trim($_POST['loginEmail']);
    $password = $_POST['loginPassword']; // No trimming passwords

    $login_result = $User->login($email, $password);

    if (is_array($login_result)) {
        $_SESSION['loggedInStatus'] = true;
        $_SESSION['user'] = $login_result;
        header("Location: /furreverfriends/home");
        exit();
    } else {
        echo "<script>alert('Invalid email or password.');</script>";
    }
}

// Handle signup
if (
    isset($_POST['signupName'], $_POST['signupEmail'], $_POST['signupPassword'], 
          $_POST['signupPhone'], $_POST['signupState'], $_POST['signupCity'])
) {
    $_SESSION['signupData'] = [
        'signupName'     => trim($_POST['signupName']),
        'signupEmail'    => trim($_POST['signupEmail']),
        'signupPassword' => $_POST['signupPassword'],
        'signupPhone'    => trim($_POST['signupPhone']),
        'signupState'    => trim($_POST['signupState']),
        'signupCity'     => trim($_POST['signupCity'])
    ];

    $signup_result = $User->signup(
        $_SESSION['signupData']['signupName'], 
        $_SESSION['signupData']['signupEmail'], 
        $_SESSION['signupData']['signupPassword'], 
        $_SESSION['signupData']['signupPhone'],
        $_SESSION['signupData']['signupState'], 
        $_SESSION['signupData']['signupCity']
    );

    if ($signup_result === true) {
        echo "<script>alert('Signup Successful! Please login.');</script>";
        unset($_SESSION['signupData']);
    } elseif ($signup_result === "email_exists") {
        echo "<script>alert('Email already exists! Please use a different email.');</script>";
        unset($_SESSION['signupData']);
    } elseif ($signup_result === "phone_exists") {
        echo "<script>alert('Phone number already exists! Please use a different phone number.');</script>";
        unset($_SESSION['signupData']);
    } else {
        echo "<script>alert('Signup failed! Please try again.');</script>";
        unset($_SESSION['signupData']);
    }
}

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] == true) {
    $_SESSION = [];
    session_destroy();
    header("Location: /furreverfriends/authentication");
    exit();
}

require(ROOT . 'app/resources/view/authentication.php');
