<?php
session_start();
$passcode = "1234";
$error = "";

if (isset($_POST['passcode'])) {
    if ($_POST['passcode'] === $passcode) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Incorrect passcode.";
    }
}

// Pass error to HTML page
include 'login.html';
?>

