<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Check if the user is attempting to register
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are present in the request
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Hash the password using password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL query to insert the user into the database
        $stmt = $mysqli->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        // Execute the query
        if ($stmt->execute()) {
            // If the user is created successfully, return a JSON response with a success message
            $response = array(
                'status' => 'success',
                'message' => 'User created successfully'
            );
            echo json_encode($response);
        } else {
            // If there's an error creating the user, return a JSON response with an error message
            $response = array(
                'status' => 'error',
                'message' => 'Error creating user'
            );
            echo json_encode($response);
        }
    } else {
        // If the required fields are not present, return a JSON response with an error message
        $response = array(
            'status' => 'error',
            'message' => 'Please provide all required fields'
        );
        echo json_encode($response);
    }
}

// Check if the user is attempting to login
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are present in the request
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user from the database
        $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);

        // Execute the query
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the user exists in the database
        if ($result->num_rows > 0) {
            // Fetch the user's details from the database
            $user = $result->fetch_assoc();

            // Verify the password using password_verify()
            if (password_verify($password, $user['password'])) {
                // If the password is correct, log the user in and return a JSON response with their details
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $response = array(
                    'status' => 'logged_in',
                    'user_id' => $user['id'],
                    'username' => $user['username']
                );
                echo json_encode($response);
            } else {
                // If the password is incorrect, return a JSON response with an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Incorrect password'
                );
                echo json_encode($response);
            }
        } else {
            // If the user does not exist, return a JSON response with an error message
            $response = array(
                'status' => 'error',
                'message' => 'User not found'
            );
            echo json_encode($response);
        }
    } else {
        // If the required fields are not present, return a JSON response with an error message
        $response = array(
            'status' => 'error',
            'message' => 'Please provide all required fields'
        );
        echo json_encode($response);
    }
}

// Check if the user is attempting to logout
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
}

// Close the database connection
$mysqli->close();
?>