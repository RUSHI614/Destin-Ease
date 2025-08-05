<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$destination = $data['destination'];
$from_date = $data['from_date'];
$to_date = $data['to_date'];

// Validate input
if (empty($destination) || empty($from_date) || empty($to_date)) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
    exit();
}

// OpenWeatherMap API configuration
$api_key = '6c0b64e8e12b8e97c63b8c00e2ee7bd0';
$base_url = 'https://api.openweathermap.org/data/2.5';

try {
    // Get coordinates for the city
    $geo_url = "https://api.openweathermap.org/geo/1.0/direct";
    $geo_params = [
        'q' => urlencode($destination),
        'limit' => 1,
        'appid' => $api_key
    ];
    
    $geo_url .= '?' . http_build_query($geo_params);
    
    // Initialize cURL session for geocoding
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $geo_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10
    ]);
    
    // Execute cURL request
    $geo_response = curl_exec($ch);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        throw new Exception('Failed to connect to weather service: ' . curl_error($ch));
    }
    
    // Get HTTP status code
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code !== 200) {
        throw new Exception('Weather service returned status code: ' . $http_code);
    }
    
    // Close cURL session
    curl_close($ch);
    
    $geo_data = json_decode($geo_response, true);

    if (empty($geo_data)) {
        echo json_encode([
            'success' => false,
            'message' => 'Location not found. Please check the city name.'
        ]);
        exit();
    }

    $lat = $geo_data[0]['lat'];
    $lon = $geo_data[0]['lon'];

    // Convert dates to timestamps
    $from_timestamp = strtotime($from_date);
    $to_timestamp = strtotime($to_date);
    $current_timestamp = time();
    
    // Basic date validation
    if ($from_timestamp < $current_timestamp) {
        echo json_encode([
            'success' => false,
            'message' => 'Departure date cannot be in the past'
        ]);
        exit();
    }
    
    if ($to_timestamp < $from_timestamp) {
        echo json_encode([
            'success' => false,
            'message' => 'Return date must be after departure date'
        ]);
        exit();
    }

    // Get historical weather data for the same dates in previous years
    $historical_temps = array();
    $current_year = date('Y');
    
    // Get data for the last 3 years
    for ($year = $current_year - 3; $year < $current_year; $year++) {
        $historical_url = "$base_url/onecall/timemachine";
        $historical_params = [
            'lat' => $lat,
            'lon' => $lon,
            'dt' => strtotime("$year-" . date('m-d', $from_timestamp)),
            'units' => 'metric',
            'appid' => $api_key
        ];
        
        $historical_url .= '?' . http_build_query($historical_params);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $historical_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10
        ]);
        
        $historical_response = curl_exec($ch);
        
        if (!curl_errno($ch) && curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200) {
            $historical_data = json_decode($historical_response, true);
            if (!empty($historical_data['current']['temp'])) {
                $historical_temps[] = $historical_data['current']['temp'];
            }
        }
        
        curl_close($ch);
    }

    // Calculate average temperature from historical data
    $avg_temp = !empty($historical_temps) ? array_sum($historical_temps) / count($historical_temps) : 20; // Default to 20°C if no historical data

    // Determine weather zone based on average temperature
    $zone = '';
    $temperature_range = '';

    if ($avg_temp <= 0) {
        $zone = 'EXTREME COLD';
        $temperature_range = 'Below 0°C';
    } elseif ($avg_temp <= 10) {
        $zone = 'COLD';
        $temperature_range = '0°C - 10°C';
    } elseif ($avg_temp <= 20) {
        $zone = 'COOL';
        $temperature_range = '10°C - 20°C';
    } elseif ($avg_temp <= 30) {
        $zone = 'WARM';
        $temperature_range = '20°C - 30°C';
    } else {
        $zone = 'HOT';
        $temperature_range = 'Above 30°C';
    }

    // Calculate trip duration in days
    $trip_duration = ceil(($to_timestamp - $from_timestamp) / (60 * 60 * 24));

    echo json_encode([
        'success' => true,
        'zone' => $zone,
        'temperature_range' => $temperature_range,
        'average_temperature' => round($avg_temp, 1),
        'trip_duration' => $trip_duration,
        'departure_date' => date('Y-m-d', $from_timestamp),
        'return_date' => date('Y-m-d', $to_timestamp),
        'note' => 'Weather forecast is based on historical data for the same dates in previous years'
    ]);

} catch (Exception $e) {
    error_log('Weather API Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Unable to fetch weather information: ' . $e->getMessage()
    ]);
} 