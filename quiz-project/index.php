<?php
session_start();
include "leaderboard/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['first_name'];
            header("Location: 1stpage.php");
            exit();
        } else {
            $error='Invalid email or password';
        }
    } else {
    $error = 'User not found';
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
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    
</head>
<body>
        <div class="loginform" > 
            <?php if (!empty($error)) { ?>
    <p style="color:red; 
    font-weight:bold;
    position: absolute;
    top: 340px; display:grid; place-items:center; width:100%;">
        <?php echo $error; ?>
    </p>
<?php } ?>
        <form action="index.php" method="POST">
        <img src="images/quiz.jpg.png" alt="quiz logo" style="width: 270px; height: 100px;margin-top: 20px;">
        <h2 style="font-size: 32px; font-family: sans-serif ; font-family: sans-serif">Login</h2>
        <b>
        <div class="input-group">
            <input type="email" name="email" id="email" placeholder="     Email" required>
        </div>
          
        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="     password" required>
        </div>
        <br>
        <button class="lb" type="submit">Login</button>
       </b>
    </form>
         <p>---------------------------- OR ----------------------------</p>
            
        <br><br>
        <p class="extra">
            Don't have an account? 
            <a href="register.php" style="color: aqua;">Register</a>
        </p>
        </div>

        
</body>
</html>