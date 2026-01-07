<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['theme'])) {
    setcookie("theme", $_POST['theme'], time() + (86400 * 30));
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="theme.css">
</head>

<body class="<?php echo $_COOKIE['theme'] ?? 'light'; ?>">

<h3>Select Theme</h3>

<form method="post">
    <select name="theme">
        <option value="light">Light Mode</option>
        <option value="dark">Dark Mode</option>
    </select><br><br>
    <button type="submit">Save Preference</button>
</form>

</body>
</html>
