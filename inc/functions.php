<?php

function apiResponse($status = 200, $message = "success", $data = null){
    http_response_code($status);
    echo json_encode([
        "message" => $message,
        "data" => $data
    ]);
    exit();
}

function requestMethod($method = "GET"){

    if(isset($_POST['_mehtod'])){
        $valid_method = $_POST['_method'];
    }
    else{
        $valid_method = $_SERVER['REQUEST_METHOD'];
    }
    if($valid_method !== strtoupper($method)){
        apiResponse(405, "Method Not Allowed");
    }
}

?>