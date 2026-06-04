<?php

include "config.php";

$difficulty = $_GET['difficulty'];

$sql = "SELECT * FROM questions_for_anime
        WHERE difficulty='$difficulty' 
        ORDER BY RAND() LIMIT 1";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

echo json_encode($row);

?>