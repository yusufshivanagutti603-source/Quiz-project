<?php

include "config.php";

$name = $_POST['name'];
$score = $_POST['score'];

$sql = "INSERT INTO leaderboard_for_anime(name,score) VALUES('$name','$score')";

$conn->query($sql);

echo "saved";

?>
