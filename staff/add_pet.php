<?php include '../header.php'; ?>
<link rel="stylesheet" href="../style.css">
<?php
include '../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
     echo "<script>window.location.href='../login.php';</script>";
    exit();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $added_by = $_SESSION['user_id'];
    
    // Image Upload
    $target_dir = "../uploads/";
    // Create folder if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    
    // Simple upload logic
    $uploadOk = 1;
    // Check if image file is a actual image or fake image
    if(isset($_POST["submit"])) {
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            $msg = "File is not an image.";
            $uploadOk = 0;
        }
    }
    
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Store relative path in DB
            $db_image_path = "uploads/" . basename($_FILES["image"]["name"]);
            
             $sql = "INSERT INTO pets (name, type, breed, age, gender, description, image, added_by, status) 
                    VALUES ('$name', '$type', '$breed', '$age', '$gender', '$description', '$db_image_path', '$added_by', 'Available')";
            
            if ($conn->query($sql) === TRUE) {
                $msg = "New pet added successfully!";
            } else {
                $msg = "Error: " . $sql . "<br>" . $conn->error;
            }

        } else {
            $msg = "Sorry, there was an error uploading your file.";
        }
    }
}
?>

<div class="container">
    <h2>Add New Pet</h2>
    <?php if($msg) echo "<div class='message'>$msg</div>"; ?>
    
    <form action="" method="post" enctype="multipart/form-data" style="max-width: 600px; background: #fff; padding: 20px; border-radius: 8px;">
        <div class="form-group">
            <label>Pet Name</label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label>Type (Dog, Cat, etc.)</label>
            <select name="type">
                <option value="Dog">Dog</option>
                <option value="Cat">Cat</option>
                <option value="Bird">Bird</option>
                <option value="Other">Other</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Breed</label>
            <input type="text" name="breed">
        </div>
        
        <div class="form-group">
            <label>Age (Years)</label>
            <input type="number" name="age" required>
        </div>
        
        <div class="form-group">
            <label>Gender</label>
            <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        
        <div class="form-group">
            <label>Pet Image</label>
            <input type="file" name="image" required>
        </div>
        
        <button type="submit" class="btn">Add Pet</button>
    </form>
</div>
<?php include '../footer.php'; ?>
