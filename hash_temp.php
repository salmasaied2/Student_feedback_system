<?php
// The password you used for Admin and Student
$password = '123456'; 
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "Hashed Password: " . $hashed_password;
?>