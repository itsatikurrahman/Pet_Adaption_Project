<?php include '../header.php'; ?>
<link rel="stylesheet" href="../style.css">
<?php
include '../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit();
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = $_POST['age'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];
    
    $sql = "UPDATE pets SET name='$name', breed='$breed', age='$age', description='$description', status='$status' WHERE id='$id'";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "Pet updated successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}

$pet = $conn->query("SELECT * FROM pets WHERE id='$id'")->fetch_assoc();
?>

<div class="container">
    <h2>Edit Pet: <?php echo $pet['name']; ?></h2>
    <?php if($msg) echo "<div class='message success'>$msg</div>"; ?>
    
    <form action="" method="post" style="max-width: 600px;">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $pet['name']; ?>" required>
        </div>
        <div class="form-group">
            <label>Breed</label>
            <input type="text" name="breed" value="<?php echo $pet['breed']; ?>">
        </div>
        <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" value="<?php echo $pet['age']; ?>">
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="Available" <?php if($pet['status']=='Available') echo 'selected'; ?>>Available</option>
                <option value="Pending" <?php if($pet['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Adopted" <?php if($pet['status']=='Adopted') echo 'selected'; ?>>Adopted</option>
            </select>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"><?php echo $pet['description']; ?></textarea>
        </div>
        <button type="submit" class="btn">Update Pet</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../footer.php'; ?>
