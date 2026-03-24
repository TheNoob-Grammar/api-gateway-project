<?php

$location = $_GET['location'] ?? 'Cagayan de Oro';
$apiKey = "YOUR_GOOGLE_API_KEY";

$url = "https://maps.googleapis.com/maps/api/geocode/json?address=$location&key=$apiKey";

$response = file_get_contents($url);

echo $response;