<?php
// --- Use this script to generate a new password hash ---

// 1. SET YOUR NEW PASSWORD HERE
$new_password = 'samir123';

// 2. This line hashes the password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// 3. This will display the hash on your screen
echo "<h3>Your New Password Hash:</h3>";
echo "<p>Copy the text below and paste it into the 'password' column for your admin user in the database.</p>";
echo "<textarea rows='3' cols='80' readonly>" . htmlspecialchars($hashed_password) . "</textarea>";

?>