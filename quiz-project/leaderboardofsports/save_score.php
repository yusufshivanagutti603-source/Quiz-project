<?php

include "config.php";

$name = $_POST['name'];
$score = $_POST['score'];

$sql = "INSERT INTO leaderboard_for_sport(name,score) VALUES('$name','$score')";

$conn->query($sql);

echo "saved";

?>
