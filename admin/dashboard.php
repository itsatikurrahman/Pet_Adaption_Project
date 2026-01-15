<?php include '../header.php'; ?>
<link rel="stylesheet" href="../style.css">
<?php
include '../db.php';
// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}
?>

<div class="container">
    <h2>Admin Dashboard - Analytics</h2>
    
    <div class="card-grid">
        <div class="stat-card">
            <h3>
                <?php
                echo $conn->query("SELECT count(*) as count FROM pets WHERE status='Adopted'")->fetch_assoc()['count'];
                ?>
            </h3>
            <p>Total Adoptions</p>
        </div>
        
        <div class="stat-card">
            <h3>
                <?php
                echo $conn->query("SELECT count(*) as count FROM users WHERE role='adopter'")->fetch_assoc()['count'];
                ?>
            </h3>
            <p>Registered Adopters</p>
        </div>
        
        <div class="stat-card">
             <h3>
                <?php
                echo $conn->query("SELECT count(*) as count FROM pets WHERE status='Available'")->fetch_assoc()['count'];
                ?>
            </h3>
            <p>Available Pets</p>
        </div>
    </div>
    
    <div style="display: flex; gap: 20px; margin-top: 40px;">
        <div style="flex: 1; background: #fff; padding: 20px; border-radius: 8px;">
            <h3>Adoptions by Pet Type</h3>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Adoptions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT type, count(*) as count FROM pets WHERE status='Adopted' GROUP BY type");
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr><td>".$row['type']."</td><td>".$row['count']."</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2'>No data yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <div style="flex: 1; background: #fff; padding: 20px; border-radius: 8px;">
            <h3>Recent User Registrations</h3>
            <ul>
                <?php
                $result = $conn->query("SELECT username, created_at FROM users ORDER BY created_at DESC LIMIT 5");
                while($row = $result->fetch_assoc()){
                    echo "<li>".$row['username']." - ".date("M d, Y", strtotime($row['created_at']))."</li>";
                }
                ?>
            </ul>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
