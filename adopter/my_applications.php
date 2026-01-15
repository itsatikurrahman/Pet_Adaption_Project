<?php include '../header.php'; ?>

<?php
// Since header is included, we have session start already? 
// No, header checks if session none then starts.
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'adopter') {
  echo "<script>window.location.href='../login.php';</script>";
  exit();
}

$user_id = $_SESSION['user_id'];
?>

<div class="container">
    <h2>My Adoption Applications</h2>

    <?php 
    if(isset($_GET['msg'])){
        if($_GET['msg'] == 'applied') echo '<div class="message success">Application submitted successfully!</div>';
        if($_GET['msg'] == 'already_applied') echo '<div class="message error">You have already applied for this pet.</div>';
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>Pet Name</th>
                <th>Type</th>
                <th>Application Date</th>
                <th>Status</th>
                <th>Reason/Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT a.*, p.name as pet_name, p.type 
                    FROM adoption_applications a 
                    JOIN pets p ON a.pet_id = p.id 
                    WHERE a.user_id = '$user_id' 
                    ORDER BY a.application_date DESC";
            
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $statusColor = 'black';
                    if($row['status'] == 'Approved') $statusColor = 'green';
                    if($row['status'] == 'Rejected') $statusColor = 'red';
                    if($row['status'] == 'Pending') $statusColor = 'orange';

                    echo "<tr>";
                    echo "<td>".$row['pet_name']."</td>";
                    echo "<td>".$row['type']."</td>";
                    echo "<td>".$row['application_date']."</td>";
                    echo "<td style='color:$statusColor; font-weight:bold;'>".$row['status']."</td>";
                    echo "<td>".$row['reason']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>You haven't applied for any pets yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include '../footer.php'; ?>
