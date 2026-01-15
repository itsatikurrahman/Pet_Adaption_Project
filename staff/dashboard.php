<?php include '../header.php'; ?>

<?php
include '../db.php';
// Check role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}
?>

<div class="container">
    <h2>Staff Dashboard</h2>
    
    <div class="card-grid">
        <div class="stat-card">
            <a href="add_pet.php" class="btn" style="margin-top:20px;">+ Add New Pet</a>
        </div>
        <div class="stat-card">
            <h3>
                <?php
                $result = $conn->query("SELECT count(*) as count FROM adoption_applications WHERE status='Pending'");
                $row = $result->fetch_assoc();
                echo $row['count'];
                ?>
            </h3>
            <p>Pending Applications</p>
            <a href="applications.php" class="btn btn-secondary">Review Applications</a>
        </div>
        <div class="stat-card">
            <h3>
                 <?php
                $result = $conn->query("SELECT count(*) as count FROM pets WHERE status='Available'");
                $row = $result->fetch_assoc();
                echo $row['count'];
                ?>
            </h3>
            <p>Available Pets</p>
        </div>
    </div>
    
    <h3>Recent Pets Added</h3>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Type</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM pets ORDER BY created_at DESC LIMIT 5";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    // Check if image path is absolute http or relative
                    $imagePath = $row['image'];
                    if (strpos($imagePath, 'http') === false) {
                        // It's a local path. Since we are in staff/, and images usually in uploads/ or root
                        // If path in DB is "uploads/img.jpg", we need "../uploads/img.jpg"
                        // Or use absolute project path "/Pet_Adaption_Project/"
                         $imagePath = "/Pet_Adaption_Project/" . $imagePath;
                    }

                     echo "<tr>";
                    echo "<td><a href='".$imagePath."' target='_blank'><img src='".$imagePath."' style='width: 80px; height: 80px; object-fit: cover; border-radius: 4px; cursor: pointer;' title='Click to view full size'></a></td>";
                    echo "<td>".$row['name']."</td>";
                    echo "<td>".$row['type']."</td>";
                    echo "<td>".$row['status']."</td>";
                    // Edit/Manage Vaccinations link
                    echo "<td>
                        <a href='edit_pet.php?id=".$row['id']."'>Edit</a> | 
                        <a href='manage_vaccinations.php?id=".$row['id']."'>Vaccinations</a>
                    </td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>

</div>
<?php include '../footer.php'; ?>
