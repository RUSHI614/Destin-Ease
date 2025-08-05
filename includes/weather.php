<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check for required POST parameters
if (!isset($_POST['city']) || !isset($_POST['date'])) {
    echo json_encode(['error' => 'City and date are required.']);
    exit;
}

$city = trim($_POST['city']);
$date = trim($_POST['date']);

// OpenWeatherMap API configuration
$apiKey = '6c0b64e8e12b8e97c63b8c00e2ee7bd0';
$apiUrl = "https://api.openweathermap.org/data/2.5/forecast?q=" . urlencode($city) . "&appid=" . $apiKey . "&units=metric";

try {
    // Initialize cURL session
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
    ]);

    // Execute cURL request
    $response = curl_exec($ch);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        error_log('cURL Error: ' . curl_error($ch));
        throw new Exception('Failed to connect to weather service: ' . curl_error($ch));
    }
    
    // Get HTTP status code
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        error_log('Weather API Response: ' . $response);
        throw new Exception('Weather service returned status code: ' . $httpCode . '. Response: ' . $response);
    }

    $data = json_decode($response, true);
    if (!$data || !isset($data['list']) || empty($data['list'])) {
        error_log('Invalid Weather Data: ' . $response);
        throw new Exception('Invalid weather data received. Please try again later.');
    }

    // Find the forecast closest to the requested date
    $targetTimestamp = strtotime($date);
    $closest = null;
    $minDiff = PHP_INT_MAX;
    
    foreach ($data['list'] as $forecast) {
        $forecastTimestamp = strtotime($forecast['dt_txt']);
        $diff = abs($forecastTimestamp - $targetTimestamp);
        if ($diff < $minDiff) {
            $minDiff = $diff;
            $closest = $forecast;
        }
    }

    if (!$closest) {
        throw new Exception('No forecast data available for the selected date');
    }

    // Extract weather data
    $temperature = $closest['main']['temp'];
    $weatherCondition = $closest['weather'][0]['main'];
    $humidity = $closest['main']['humidity'];
    $windSpeed = $closest['wind']['speed'];

    // Return the weather data
    echo json_encode([
        'temperature' => $temperature,
        'weather_condition' => $weatherCondition,
        'humidity' => $humidity,
        'wind' => $windSpeed
    ]);

} catch (Exception $e) {
    error_log('Weather API Error: ' . $e->getMessage());
    echo json_encode([
        'error' => $e->getMessage(),
        'details' => 'Please check if the city name is correct and try again.'
    ]);
} 