<?php


require_once "../inc/config.php";

requestMethod("get");

$query = "SELECT * FROM products";

$result = mysqli_query($conn, $query);

$products = mysqli_fetch_all($result, MYSQLI_ASSOC);

if($products){
    apiResponse(200, "products retrieved successfully", $products);
}

?>