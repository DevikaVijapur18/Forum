<?php
$showError = "false";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    include '_dbconnect.php';
    
    $email = $_POST['loginEmail'];
    $pass = $_POST['loginPass'];
    $redirectURL = $_POST['redirectURL']; 

    $email = mysqli_real_escape_string($conn, $email);

    $sql = "SELECT * FROM `users` WHERE user_email='$email'";
    $result = mysqli_query($conn, $sql);
    $numRows = mysqli_num_rows($result);
    
    if($numRows == 1){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($pass, $row['user_pass'])){
            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $row['sno'];
            $_SESSION['useremail'] = $email;
            
            $redirectURL = preg_replace('/([?&])error=[^&]+/', '', $redirectURL);
            $redirectURL = preg_replace('/([?&])signupsuccess=[^&]+/', '', $redirectURL);
            $redirectURL = preg_replace('/([?&])loginsuccess=[^&]+/', '', $redirectURL);
            
            $separator = (strpos($redirectURL, '?') !== false) ? '&' : '?';
            header("Location: " . $redirectURL . $separator . "loginsuccess=true");
            exit();
        } 
        else{
            $showError = "Invalid Credentials";
        }
    } 
    else{
        $showError = "Invalid Credentials";
    }

    $separator = (strpos($redirectURL, '?') !== false) ? '&' : '?';
    header("Location: " . $redirectURL . $separator . "error=" . $showError);
}
?>