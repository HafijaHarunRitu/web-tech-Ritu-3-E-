<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Session-e id thakle seta nebe, na thakle form theke id nibe
    $id = $_SESSION['user_id'] ?? intval($_POST['id'] ?? 0);
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($id <= 0 || empty($current_password) || empty($new_password)) {
        $message = "Shob ghor thikmoto puron korun!";
    } elseif ($new_password !== $confirm_password) {
        $message = "New password ebong confirm password mile ni!";
    } else {
        // ID diye current password anar jonno prepared statement
        $stmt = $conn->prepare("SELECT password FROM student WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $db_password = $row['password'];

            // Jodi password_hash() kora thake tahole password_verify(), naile plain text check
            $is_valid = password_verify($current_password, $db_password) || ($current_password === $db_password);

            if ($is_valid) {
                $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

                $update = $conn->prepare("UPDATE student SET password = ? WHERE id = ?");
                $update->bind_param("si", $hashed_new_password, $id);

                if ($update->execute()) {
                    $message = "Password shofolbhabe change hoyeche!";
                } else {
                    $message = "Update korte somossa hoyeche.";
                }
                $update->close();
            } else {
                $message = "Current password bhul!";
            }
        } else {
            $message = "Ei ID diye kono student pawa jay ni!";
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
</head>
<body>
    <h2>Change Password</h2>

    <?php if (!empty($message)): ?>
        <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <label>Student ID:</label><br>
            <input type="number" name="id" required><br><br>
        <?php endif; ?>

        <label>Current Password:</label><br>
        <input type="password" name="current_password" required><br><br>

        <label>New Password:</label><br>
        <input type="password" name="new_password" required><br><br>

        <label>Confirm New Password:</label><br>
        <input type="password" name="confirm_password" required><br><br>

        <button type="submit">Update Password</button>
    </form>
</body>
</html>