<?php

include('includes/dbconnect.php');
include('includes/functions.php');

if (isset($_GET['ticker']) && $_GET['ticker'] !== '') {
    $search = mysqli_real_escape_string($link, $_GET['ticker']);
    $get_ticker = "SELECT ticker, short_name FROM tickers WHERE ticker LIKE '%$search%' OR short_name LIKE '%$search%' ORDER BY ticker ASC LIMIT 100";
} else {
    $get_ticker = "SELECT ticker, short_name FROM tickers ORDER BY ticker ASC LIMIT 50";
}

$result = mysqli_query($link, $get_ticker) or die("MySQL ERROR: " . mysqli_error($link));

while ($row = mysqli_fetch_array($result)) {
    $ticker = $row['ticker'];
    $short_name = $row['short_name'];
    echo "<button class='button small_button' type='button' data-ticker='$ticker'>$ticker - $short_name</button>";
}
