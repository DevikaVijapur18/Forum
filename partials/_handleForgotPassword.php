<?php
session_start();
include '_dbconnect.php';

require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['send_otp'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $checkSql = "SELECT * FROM `users` WHERE user_email = '$email'";
    $result = mysqli_query($conn, $checkSql);
    
    if(mysqli_num_rows($result) > 0){
        $otp = rand(100000, 999999);
        
        date_default_timezone_set("Asia/Kolkata");
        $expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));
        
        $sql = "UPDATE `users` SET `reset_token` = '$otp', `token_expire` = '$expiry' WHERE `user_email` = '$email'";
        if(mysqli_query($conn, $sql)){
            
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com'; 
                $mail->SMTPAuth   = true;
                
                
                $mail->Username   = 'devikavijapur0718@gmail.com'; 
                $mail->Password   = 'choc tnzb mhya ecdx';       
               

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;

                
                $mail->setFrom('your_real_email@gmail.com', 'iDiscuss Support'); 
                $mail->addAddress($email); 

                
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Code - iDiscuss';
                $mail->Body    = '
                    <div style="font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4;">
                        <div style="background-color: white; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <h2 style="color: #333;">Password Reset</h2>
                            <p>You requested to reset your password. Use the code below:</p>
                            <h1 style="background-color: #eee; padding: 15px; display: inline-block; letter-spacing: 5px; border-radius: 5px;">'.$otp.'</h1>
                            <p style="color: #777;">This code expires in 15 minutes.</p>
                            <hr style="border:0; border-top: 1px solid #eee;">
                            <small style="color: #999;">If you did not request this, please ignore this email.</small>
                        </div>
                    </div>';
                
                $mail->AltBody = 'Your password reset code is: ' . $otp;

                $mail->send();
                
                $_SESSION['reset_email'] = $email;
                $_SESSION['otp_sent'] = true;
                header("Location: ../verify_otp.php");
                exit();
                
            } catch (Exception $e) {
                $_SESSION['reset_error'] = "Mailer Error: {$mail->ErrorInfo}";
                header("Location: ../forgot_password.php");
                exit();
            }
        }
    } else {
        $_SESSION['reset_error'] = "This email is not registered with us.";
        header("Location: ../forgot_password.php");
        exit();
    }
}
?>