<?php

include('includes/dbconnect.php');
include('includes/functions.php');

$ticker_id = mysqli_real_escape_string($link, $_POST['ticker_id']) ?? trim($_POST['ticker_id']);

$create_favorite = "INSERT INTO favorites (ticker_id, added_date) VALUES ('$ticker_id', NOW())";
$result = mysqli_query($link, $create_favorite) or die("MySQLi ERROR: ".mysqli_error($link));

//get the last inserted favorite id
$last_inserted_id = mysqli_insert_id($link);

echo json_encode(['success' => true, 'message' => 'Favorite added successfully.', 'fav_id' => $last_inserted_id]);
