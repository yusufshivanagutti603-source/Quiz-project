<?php

include "config.php";

$sql = "SELECT * FROM leaderboard_for_anime ORDER BY score DESC LIMIT 5";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){
$data[] = $row;
}

echo json_encode($data);

?>