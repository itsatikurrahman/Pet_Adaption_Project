<?php
include 'db.php';

$password = '123456';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Update Admin
$sql_admin = "UPDATE users SET password = '$hashed_password' WHERE username = 'admin'";
if ($conn->query($sql_admin) === TRUE) {
    echo "Admin password updated to '123456'<br>";
} else {
    echo "Error updating admin: " . $conn->error . "<br>";
}

// Update Staff
$sql_staff = "UPDATE users SET password = '$hashed_password' WHERE username = 'staff'";
if ($conn->query($sql_staff) === TRUE) {
    echo "Staff password updated to '123456'<br>";
} else {
    echo "Error updating staff: " . $conn->error . "<br>";
}

// Update Adopter (optional, for consistency with comments)
$sql_adopter = "UPDATE users SET password = '$hashed_password' WHERE username = 'adopter'";
if ($conn->query($sql_adopter) === TRUE) {
    echo "Adopter password updated to '123456'<br>";
} else {
    echo "Error updating adopter: " . $conn->error . "<br>";
}

echo "<br>Done! You can now login with password: 123456";
?>
