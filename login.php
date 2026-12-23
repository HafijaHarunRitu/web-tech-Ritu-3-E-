<?php
 
session_start();
 
include("db.php");
 
$username="";
$password="";
$error="";
 
if($_SERVER["REQUEST_METHOD"]=="POST")
{
 
$username=$_POST["username"];
$password=$_POST["password"];
 
if(empty($username))
{
$error="Enter Username";
}
 
else if(empty($password))
{
$error="Enter Password";
}
 
else
{

$stmt = mysqli_prepare($conn, "SELECT ID, Username, password FROM student WHERE Username = ?");

if ($stmt === false) {
    $error = "Login failed: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, "UTF-8");
} else {
    mysqli_stmt_bind_param($stmt, "s", $username);

    if (!mysqli_stmt_execute($stmt)) {
        $error = "Login failed: " . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, "UTF-8");
    } else {
        mysqli_stmt_bind_result($stmt, $studentId, $studentUsername, $storedPassword);
        $authenticated = false;

        while (mysqli_stmt_fetch($stmt)) {
            if (password_verify($password, $storedPassword) || hash_equals((string)$storedPassword, $password)) {
                $_SESSION["id"] = $studentId;
                $_SESSION["user_id"] = $studentId;
                $_SESSION["username"] = $studentUsername;
                $authenticated = true;
                break;
            }
        }

        if ($authenticated) {
            session_regenerate_id(true);
            mysqli_stmt_close($stmt);
            header("Location: dashboard.php");
            exit;
        }

        $error = "Invalid Username or Password";
    }

    mysqli_stmt_close($stmt);
}
 
}
 
}
 
?>
 
<!DOCTYPE html>
 
<html>
 
<head>
 
<title>Login</title>
 
</head>
 
<body>
 
<h1 align="center">
 
Student Management System
 
</h1>
 
<hr>
 
<fieldset>
 
<legend>
 
<b>LOGIN</b>
 
</legend>
 
<form method="post">
 
Username
 
<br>
 
<input
type="text"
name="username"
value="<?php echo $username;?>">
 
<br><br>
 
Password (initially Student ID)
 
<br>
 
<input
type="password"
name="password">
 
<br><br>
 
<input
type="submit"
value="Login">
 
<a href="reg.php">
 
<input
type="button"
value="Registration">
 
</a>
 
<br><br>
 
<span style="color:red;">
 
<?php
 
echo $error;
 
?>
 
</span>
 
</form>
 
</fieldset>
 
<hr>
 
<p align="center">
 
Copyright &copy;
 
<?php echo date("Y");?>
 
</p>
 
</body>
 
</html>