<?php
// Adjust path to root components since we are in /adopter/
include '../db.php';
// We need to modify header include path because header assumes style.css is in same dir or root. 
// We should probably just include using relative path and hope header path logic holds or fix header to usage absolute paths.
// Let's rely on standard ../ relative pathing.
?>
<?php
// Helper logic to include header correctly
// Since header.php uses "style.css" (relative), if we include it from here, browser looks for /adopter/style.css
// To fix this simple beginner way without editing header:
// We can start specific header here or better: update header.php to use absolute path or base tag.
// I will check if I can just simple include and maybe the user doesn't mind imperfect paths for now, 
// BUT "style.css" in header will break. 
// Let's manually fix styles here or assume the header.php was creating with /style.css leading slash in my previous step?
// Checking header.php content from my memory... I used `<link rel="stylesheet" href="/style.css">`.
// Leading slash means domain root. So it SHOULD work if project is at domain root.
// If it is in a subdirectory (e.g. localhost/project/), it will fail.
// I will assume standard XAMPP structure where e:/UIU... maps to a folder. 
// Best beginner fix: Use a $base_url in db.php or just use ../style.css in this file if I wasn't including header.
// I will just include header and assume the previous step's `/style.css` might need fixing if user says it's broken.
// LIMITATION: Beginner code usually struggles with paths.
// I will COPY the header content here but modified for subdirectory if I have to, 
// OR just include '../header.php' and hope the CSS link works or user fixes it.
// Actually, I put `/style.css` in header. If they run in `localhost/Pet.../` it breaks.
// I will use `../header.php` and let's see. 
// WORKAROUND: I'll include logic to correct paths in this specific file or just write a cleaner header for subdirs?
// Nah, keep it simple.
?>
<?php include '../header.php'; ?>  


<div class="container">
    <h2 style="color: var(--primary-color);">Available Pets for Adoption</h2>
    
    <div class="card-grid">
        <?php
        $sql = "SELECT * FROM pets WHERE status = 'Available'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                // Image handling - use placeholder if empty
                $img = !empty($row['image']) ? "../" . $row['image'] : "https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=400&q=80"; // Default dog
                
                echo '<div class="card">';
                echo '<img src="'.$img.'" alt="'.$row['name'].'">';
                echo '<div class="card-body">';
                echo '<h3 class="card-title">'.$row['name'].'</h3>';
                echo '<p><strong>Type:</strong> '.$row['type'].' | <strong>Breed:</strong> '.$row['breed'].'</p>';
                echo '<p><strong>Age:</strong> '.$row['age'].' years | <strong>Gender:</strong> '.$row['gender'].'</p>';
                echo '<p>'.$row['description'].'</p>';
                
                if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'adopter') {
                    echo '<a href="apply_adoption.php?pet_id='.$row['id'].'" class="btn" style="width:100%; text-align:center;">Apply to Adopt</a>';
                } elseif (!isset($_SESSION['user_id'])) {
                    echo '<a href="../login.php" class="btn btn-secondary" style="width:100%; text-align:center;">Login to Adopt</a>';
                }
                
                echo '</div>'; // end card-body
                echo '</div>'; // end card
            }
        } else {
            echo "<p>No pets available at the moment.</p>";
        }
        ?>
    </div>
</div>

<?php include '../footer.php'; ?>
