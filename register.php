<?php
include 'db.php';
session_start();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $username = mysqli_real_escape_string($conn, $username);
        $full_name = mysqli_real_escape_string($conn, $full_name);
        $email = mysqli_real_escape_string($conn, $email);
        $role = $_POST['role']; // Get role from form

        // Basic validation for role
        if ($role !== 'adopter' && $role !== 'staff') {
            $role = 'adopter'; // Fallback
        }

        // Check availability
        $check = $conn->query("SELECT * FROM users WHERE username='$username'");
        if ($check->num_rows > 0) {
            $error = "Username already taken.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            // $role is now set from POST

            $sql = "INSERT INTO users (username, password, role, full_name, email) VALUES ('$username', '$hashed_password', '$role', '$full_name', '$email')";

            if ($conn->query($sql) === TRUE) {
                $success = "Registration successful! You can now <a href='login.php'>Login</a>";
            } else {
                $error = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}
?>

<?php include 'header.php'; ?>

<div style="max-width: 500px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: var(--primary-color);">Create Account</h2>
    
    <?php if ($error): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>I want to:</label>
            <select name="role" required>
                <option value="adopter">Adopt a Pet</option>
                <option value="staff">Join as Staff</option>
            </select>
        </div>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Sign Up</button>
    </form>
    
    <p style="text-align: center; margin-top: 15px;">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>

<?php include 'footer.php'; ?>
