<?php


require_once "../inc/config.php";

requestMethod("get");

$query = "SELECT * FROM supplier";

$result = mysqli_query($conn, $query);

$suppliers = mysqli_fetch_all($result, MYSQLI_ASSOC);

if($suppliers){
    apiResponse(200, "suppliers retrieved successfully", $suppliers);
}

?>