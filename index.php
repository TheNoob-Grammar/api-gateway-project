<?php

header("Content-Type: application/json");

$endpoint = $_GET['endpoint'] ?? '';

switch($endpoint){

    case 'weather':
        require 'controllers/WeatherController.php';
        break;

    case 'maps':
        require 'controllers/MapsController.php';
        break;

    case 'email':
        require 'controllers/EmailController.php';
        break;

    case 'sms':
        require 'controllers/SMSController.php';
        break;

    case 'payment':
        require 'controllers/PaymentController.php';
        break;

    default:
        echo json_encode(["error" => "Invalid endpoint"]);
}