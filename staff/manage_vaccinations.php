<?php include '../header.php'; ?>
<link rel="stylesheet" href="../style.css">
<?php
include '../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

$pet_id = $_GET['id'] ?? null;
if (!$pet_id) {
    echo "No pet specified.";
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vaccination_status = mysqli_real_escape_string($conn, $_POST['vaccination_status']);
    $sql = "UPDATE pets SET vaccination_status='$vaccination_status' WHERE id='$pet_id'";
    if ($conn->query($sql) === TRUE) {
        $msg = "Vaccination records updated.";
    } else {
        $msg = "Error updating record.";
    }
}

$pet = $conn->query("SELECT * FROM pets WHERE id='$pet_id'")->fetch_assoc();
?>

<div class="container">
    <h2>Manage Vaccinations for: <?php echo $pet['name']; ?></h2>
    
    <?php if($msg) echo "<div class='message success'>$msg</div>"; ?>
    
    <div style="background: #fff; padding: 20px; border-radius:8px; max-width:600px;">
        <form method="post">
            <div class="form-group">
                <label>Vaccination History & Status</label>
                <textarea name="vaccination_status" rows="10" placeholder="Enter vaccination details here..."><?php echo $pet['vaccination_status']; ?></textarea>
            </div>
            <button type="submit" class="btn">Update Records</button>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>
