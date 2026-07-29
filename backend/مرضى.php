<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/patients' => array('GET', 'POST'),
    '/patients/:id' => array('GET', 'PUT', 'DELETE')
);

// Get route and method
$route = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Check if route and method are valid
if (!isset($routes[$route]) || !in_array($method, $routes[$route])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Validate and sanitize input data
if ($method == 'POST' || $method == 'PUT') {
    $requiredFields = array('name', 'age', 'email');
    foreach ($requiredFields as $field) {
        if (!isset($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        $input[$field] = filter_var($input[$field], FILTER_SANITIZE_STRING);
    }
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($method == 'GET') {
    if (strpos($route, '/patients/') !== false) {
        // Get patient by ID
        $id = (int) explode('/', $route)[3];
        $stmt = $db->prepare('SELECT * FROM patients WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($patient) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($patient);
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Patient not found'));
        }
    } else {
        // Get all patients
        $stmt = $db->prepare('SELECT * FROM patients');
        $stmt->execute();
        $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($patients);
    }
} elseif ($method == 'POST') {
    // Create new patient
    $stmt = $db->prepare('INSERT INTO patients (name, age, email) VALUES (:name, :age, :email)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':age', $input['age']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Patient created successfully'));
} elseif ($method == 'PUT') {
    // Update patient
    $id = (int) explode('/', $route)[3];
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('UPDATE patients SET name = :name, age = :age, email = :email WHERE id = :id');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':age', $input['age']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Patient updated successfully'));
} elseif ($method == 'DELETE') {
    // Delete patient
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $id = (int) explode('/', $route)[3];
    $stmt = $db->prepare('DELETE FROM patients WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Patient deleted successfully'));
}

$db = null;