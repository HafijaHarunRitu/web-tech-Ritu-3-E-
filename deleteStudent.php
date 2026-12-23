<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

include("db.php");

$message = "";
$id = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    $id = $_POST["id"] ?? "";

    if (!ctype_digit((string)$id) || (int)$id <= 0) {
        $message = "Enter a valid student ID.";
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM student WHERE ID = ?");

        if ($stmt === false) {
            $message = "Delete failed: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, "UTF-8");
        } else {
            $studentId = (int)$id;
            mysqli_stmt_bind_param($stmt, "i", $studentId);

            if (mysqli_stmt_execute($stmt)) {
                $message = mysqli_stmt_affected_rows($stmt) > 0
                    ? "Student deleted successfully."
                    : "No student found with that ID.";
            } else {
                $message = "Delete failed: " . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, "UTF-8");
            }

            mysqli_stmt_close($stmt);
        }
    }
}

$result = mysqli_query($conn, "SELECT ID, Username, Age, Dept FROM student");
$loadError = $result === false
    ? "Could not load student records: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, "UTF-8")
    : "";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Student</title>
</head>
<body>
    <h1 align="center">Delete Student</h1>
    <hr>

    <form method="post">
        <label for="id">Student ID</label><br>
        <input type="number" id="id" name="id" min="1" value="<?php echo htmlspecialchars((string)$id, ENT_QUOTES, "UTF-8"); ?>" required>
        <br><br>
        <input type="submit" name="delete" value="Delete">
        <a href="dashboard.php"><input type="button" value="Back"></a>
        <br><br>
        <span><?php echo $message; ?></span>
    </form>

    <hr>
    <?php if ($loadError !== ""): ?>
        <p><?php echo $loadError; ?></p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Age</th>
                <th>Department</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string)$row["ID"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars((string)$row["Username"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars((string)$row["Age"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars((string)$row["Dept"], ENT_QUOTES, "UTF-8"); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <?php mysqli_free_result($result); ?>
    <?php endif; ?>

    <hr>
    <p align="center">Copyright &copy; <?php echo date("Y"); ?></p>
</body>
</html>
