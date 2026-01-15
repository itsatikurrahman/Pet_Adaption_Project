<?php
include '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'adopter') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['pet_id'])) {
    $pet_id = $_GET['pet_id'];
    $user_id = $_SESSION['user_id'];

    // Check if already applied
    $check = $conn->query("SELECT * FROM adoption_applications WHERE pet_id = '$pet_id' AND user_id = '$user_id'"); // AND status != 'Rejected' ? 
    // Simply prevent duplicate pending applications
    
    if ($check->num_rows == 0) {
        $sql = "INSERT INTO adoption_applications (user_id, pet_id) VALUES ('$user_id', '$pet_id')";
        if ($conn->query($sql) === TRUE) {
            // Should we update pet status to 'Pending'? 
            // Often shelters want to review applications while pet is still visible.
            // Let's keep it Available until approved.
            header("Location: my_applications.php?msg=applied");
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        header("Location: my_applications.php?msg=already_applied");
    }
} else {
    header("Location: browse_pets.php");
}
?>
