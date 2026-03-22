<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "idiscuss";

try {
    $conn = mysqli_connect($server, $username, $password, $database);
} catch (mysqli_sql_exception $e) {
    die('<div class="container my-4"><div class="alert alert-danger">
            <strong>Database Connection Failed!</strong><br>
            Error: ' . $e->getMessage() . '
         </div></div>');
}
?>