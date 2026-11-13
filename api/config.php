<?php
// API Response Helper
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Database Configuration
$dbConfig = [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: 5432,
    'name' => getenv('DB_NAME') ?: 'aerotrust',
    'user' => getenv('DB_USER') ?: 'postgres',
    'pass' => getenv('DB_PASS') ?: ''
];

// API Keys
$apiKeys = [
    'firebase' => getenv('FIREBASE_API_KEY') ?: '',
    'openai' => getenv('OPENAI_API_KEY') ?: '',
    'aviationstack' => getenv('AVIATIONSTACK_KEY') ?: '',
    'opensky' => getenv('OPENSKY_KEY') ?: '',
    'openweathermap' => getenv('OPENWEATHERMAP_KEY') ?: ''
];

// JWT Secret
$jwtSecret = getenv('JWT_SECRET') ?: 'aerotrust-secret-key-change-in-production';

// Rate Limiting
define('RATE_LIMIT_PUBLIC', 100); // per minute
define('RATE_LIMIT_AUTH', 1000); // per minute
?>{
  "name": "aerotrust/api",
  "version": "1.0.0",
  "description": "AeroTrust Backend API",
  "main": "index.php",
  "scripts": {
    "start": "php -S localhost:8000",
    "migrate": "php scripts/migrate.php"
  },
  "dependencies": {
    "firebase/php-jwt": "^6.0",
    "ramsey/uuid": "^4.7"
  }
}