<?php

$city = $_GET['city'] ?? 'Manila';
$apiKey = "YOUR_API_KEY";

$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

$response = file_get_contents($url);

echo $response;