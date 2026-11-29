<?php

include('includes/dbconnect.php');
include('includes/functions.php');

$fav_id = mysqli_real_escape_string($link, $_POST['fav_id']);

$remove_favorite = "DELETE FROM favorites WHERE fav_id = $fav_id";
$result = mysqli_query($link, $remove_favorite) or die("MySQLi ERROR: ".mysqli_error($link));

echo json_encode(['success' => true, 'message' => 'Favorite removed successfully.']);
