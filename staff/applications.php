<?php include '../header.php'; ?>
<link rel="stylesheet" href="../style.css">
<?php
include '../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Handle Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $app_id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'approve') {
        // Approve: set application status to Approved, update pet status to Adopted
        $conn->query("UPDATE adoption_applications SET status='Approved' WHERE id='$app_id'");
        
        // Get pet id
        $get_pet = $conn->query("SELECT pet_id FROM adoption_applications WHERE id='$app_id'");
        $pet_res = $get_pet->fetch_assoc();
        $pet_id = $pet_res['pet_id'];
        
        $conn->query("UPDATE pets SET status='Adopted' WHERE id='$pet_id'");
        
        // Reject other pending applications for this pet?
        // Optional but good practice.
        $conn->query("UPDATE adoption_applications SET status='Rejected', reason='Pet adopted by another user' WHERE pet_id='$pet_id' AND id!='$app_id' AND status='Pending'");
        
        $msg = "Application approved!";
    } elseif ($action == 'reject') {
        $conn->query("UPDATE adoption_applications SET status='Rejected' WHERE id='$app_id'");
        $msg = "Application rejected.";
    }
}
?>

<div class="container">
    <h2>Manage Applications</h2>
    <?php if(isset($msg)) echo "<div class='message success'>$msg</div>"; ?>

    <table>
        <thead>
            <tr>
                <th>Adopter</th>
                <th>Pet</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT a.id, a.status, a.application_date, u.full_name, p.name as pet_name 
                    FROM adoption_applications a
                    JOIN users u ON a.user_id = u.id
                    JOIN pets p ON a.pet_id = p.id
                    ORDER BY a.application_date DESC";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$row['full_name']."</td>";
                    echo "<td>".$row['pet_name']."</td>";
                    echo "<td>".$row['application_date']."</td>";
                    echo "<td>".$row['status']."</td>";
                    echo "<td>";
                    if ($row['status'] == 'Pending') {
                        echo "<a href='applications.php?action=approve&id=".$row['id']."' class='btn-success' style='color:green; font-weight:bold; margin-right:10px;'>Approve</a>";
                        echo "<a href='applications.php?action=reject&id=".$row['id']."' class='btn-danger' style='color:red; font-weight:bold;'>Reject</a>";
                    } else {
                        echo "Completed";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No applications found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php include '../footer.php'; ?>
