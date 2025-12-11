<?php
/**
 * Konfigurasi Database
 * SIG Desa Ujungwatu
 */

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sig_desa_ujungwatu');

/**
 * Koneksi ke database
 */
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                throw new Exception("Koneksi gagal: " . $conn->connect_error);
            }
            
            $conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error koneksi database: ' . $e->getMessage()
            ]);
            exit;
        }
    }
    
    return $conn;
}

/**
 * Helper function untuk response JSON
 */
function sendJSONResponse($success, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Helper function untuk mendapatkan method HTTP
 */
function getHttpMethod() {
    return $_SERVER['REQUEST_METHOD'];
}

/**
 * Helper function untuk mendapatkan data dari request body
 */
function getRequestBody() {
    $input = file_get_contents('php://input');
    return json_decode($input, true);
}

