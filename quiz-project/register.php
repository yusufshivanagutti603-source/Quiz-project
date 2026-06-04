<?php
session_start();
include "leaderboard/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname = trim($_POST['first_name'] ?? '');
    $lname = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $raw_password = $_POST['password'] ?? '';

    if ($fname == "" || $lname == "" || $email == "" || $raw_password == "") {
        $_SESSION['error'] = "All fields are required!";
        header("Location: register.php");
        exit;
    }

    $password = password_hash($raw_password, PASSWORD_DEFAULT);

    // Check existing user
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Email already registered! Please login.";
        header("Location: register.php");
        exit;
    }

    // Insert
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fname, $lname, $email, $password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['error'] = "Something went wrong!";
        header("Location: register.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizVerse</title>
    <link rel="icon" type="image/png" href="images/q.png">
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="register"> 
          <?php if (!empty($error)) { ?>
    <p style="color:red; 
    font-weight:bold;
    position: absolute;
    top: 340px; display:grid; place-items:center; width:100%;">
        <?php echo $error; ?>
    </p>
<?php } ?>
    <form action="" method="POST">
        <img src="images/quiz.jpg.png" alt="quiz logo" style="width: 270px; height: 100px;margin-top: 20px;">
        <h2 style="font-size: 32px; text-align: center; font-family: Mononoki;">Register</h2>
        <div class="input-group" >
            <input type="text" name="first_name" id="text" placeholder="     First Name" required>
        </div>
        <div class="input-group" >
            <input type="text" name="last_name" id="ph" placeholder="     Last Name" required>
        </div>

        <div class="input-group">
            <input type="email" name="email" id="email" placeholder="     Email" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="     Password" required>
        </div>
        <br><br>
        <button class="lb" type="submit" style="margin-top: 0px;">Register</button>
        <br><br><b>
        <p class="extra">
            Have an account?
            <a href="index.php" style="color: aqua;">login</a>
        </p></b>
    </form>

</div>
</body>
</html>