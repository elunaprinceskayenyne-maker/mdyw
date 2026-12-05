<?php
require "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST["username"]]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST["password"], $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["username"] = $user["username"];
        header("Location: index.php");
        exit;
    }
    $error = "Wrong username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In - Madayaw Laundry Shop</title>
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
  <div class="login">
    <h2>Madayaw Laundry Shop</h2>
    <p>Please sign in to continue.</p>
    <p class="red"><?= e($error) ?></p>
    <form method="post">
      <input name="username" placeholder="Username" required>
      <input name="password" type="password" placeholder="Password" required>
      <button>Sign In</button>
    </form>
  </div>
</body>
</html>
