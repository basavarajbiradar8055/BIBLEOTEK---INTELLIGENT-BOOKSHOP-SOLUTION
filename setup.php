<?php
// One-time setup: creates the database and loads database/bibliotek_db.sql into it.
// Start Apache and MySQL in XAMPP, then open http://localhost/bibliotek/setup.php once.
require_once('initialize.php');
mysqli_report(MYSQLI_REPORT_OFF);  // errors are checked with the if-statements below

$conn = @new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD);
if($conn->connect_error){
    die("Cannot connect to MySQL. Start MySQL in the XAMPP Control Panel, then reload this page.");
}

// create the database, but never overwrite one that already has tables
$conn->query("CREATE DATABASE IF NOT EXISTS `".DB_NAME."`");
$conn->select_db(DB_NAME);
if($conn->query("SHOW TABLES")->num_rows > 0){
    die("The database '".DB_NAME."' is already set up. <a href='./'>Open the shop</a>");
}

// load the tables and sample data from the SQL file
$sql = file_get_contents(__DIR__.'/database/bibliotek_db.sql');
if($conn->multi_query($sql)){
    do {
        if($result = $conn->store_result()) $result->free();
    } while($conn->more_results() && $conn->next_result());
}
if($conn->error){
    die("Error while loading the database: ".$conn->error);
}

echo "Database '".DB_NAME."' is ready.<br><br>";
echo "<a href='./'>Open the shop</a> | <a href='./admin/'>Open the admin panel</a> (username: admin, password: admin123)";
