<?php
// Start session to manage user authentication
session_start();
// Include the site header (navigation, logo, etc.)
include 'includes/header.php';
// Connect to the database
include 'includes/db_connect.php';

// Initialize variables for form fields and error message
$email = $password = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); // Get email from POST
    $password = $_POST['password']; // Get password from POST
    if (empty($email) || empty($password)) {
        $error = 'Both fields are required.';
    } else {
        // Prepare and execute query to find user by email
        $stmt = $conn->prepare('SELECT id, name, password FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            // If user found, verify password
            $stmt->bind_result($id, $name, $hashed);
            $stmt->fetch();
            if (password_verify($password, $hashed)) {
                // Set session variables and redirect to homepage
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid credentials.';
            }
        } else {
            $error = 'Invalid credentials.';
        }
        $stmt->close();
    }
}
?>
<div class="container">
    <h2>User Login</h2>
    <?php if ($error): ?>
        <!-- Show error message if login fails -->
        <div style="color:red;"><p><?php echo $error; ?></p></div>
    <?php endif; ?>
    <!-- Login form -->
    <form method="post">
        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a>.</p>
</div>
<?php include 'includes/footer.php'; ?> 