<?php
session_start();
include '_dbconnect.php';

if(isset($_POST['reset_pass'])){
    $otp = mysqli_real_escape_string($conn, $_POST['otp']);
    $pass = $_POST['new_pass'];
    $cpass = $_POST['cnew_pass'];
    $email = $_SESSION['reset_email'];

    date_default_timezone_set("Asia/Kolkata"); 
    $current_time = date("Y-m-d H:i:s");

    $sql = "SELECT * FROM `users` WHERE user_email = '$email' AND reset_token = '$otp'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $expiry = $row['token_expire'];

        if($current_time <= $expiry){
            if($pass == $cpass){
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                
                $updateSql = "UPDATE `users` SET `user_pass` = '$hash', `reset_token` = NULL, `token_expire` = NULL WHERE `user_email` = '$email'";
                
                if(mysqli_query($conn, $updateSql)){
                    unset($_SESSION['reset_email']);
                    header("Location: ../index.php?signupsuccess=true&msg=Password+changed");
                }
            } else {
                $_SESSION['otp_error'] = "Passwords do not match.";
                header("Location: ../verify_otp.php");
            }
        } else {
            $_SESSION['otp_error'] = "Code has expired. Please request a new one.";
            header("Location: ../verify_otp.php");
        }
    } else {
        $_SESSION['otp_error'] = "Invalid Verification Code.";
        header("Location: ../verify_otp.php");
    }
}
?>