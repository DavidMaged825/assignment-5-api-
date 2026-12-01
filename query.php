<?php

// Add column image to table products


require_once "inc/config.php";


$query = "ALTER TABLE products ADD COLUMN image VARCHAR(155)";

$result = mysqli_query($conn, $query);

if($result){
    echo "Add column Sucessfully";
}

?>