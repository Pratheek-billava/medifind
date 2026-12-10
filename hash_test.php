<?php
require_once "config/database.php";

// CHANGE 'admin123' to whatever password you want for the admin
$password = "admin123";

$hashed = password_hash(
    $password,
    PASSWORD_DEFAULT
);

echo "Here is the hash for the password '" . $password . "':<br>";
echo "<strong>" . $hashed . "</strong>";
?>