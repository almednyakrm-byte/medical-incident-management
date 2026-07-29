**create_إجراءات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Sanitize input
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);

    // Insert data into database
    $query = "INSERT INTO إجراءات (name, description) VALUES ('$name', '$description')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect back to list page
        header('Location: list_إجراءات.php');
        exit;
    } else {
        echo 'Error inserting data';
    }
}

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة إجراء</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .slate-900 {
            color: #1a1d23;
        }
        .indigo-500 {
            color: #6b6bcf;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-bold slate-900 mb-4">إضافة إجراء</h2>
        <form id="create-form" method="post">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium slate-900">اسم الإجراء</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="اسم الإجراء">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium slate-900">وصف الإجراء</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="وصف الإجراء"></textarea>
            </div>
            <button type="submit" name="submit" class="w-full px-4 py-2 text-sm font-medium indigo-500 bg-indigo-500 hover:bg-indigo-700 rounded-md">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/إجراءات.php',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response === 'true') {
                            window.location.href = 'list_إجراءات.php';
                        } else {
                            alert('Error adding data');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/إجراءات.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Sanitize input
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);

    // Insert data into database
    $query = "INSERT INTO إجراءات (name, description) VALUES ('$name', '$description')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'true';
    } else {
        echo 'false';
    }
}

// Close database connection
mysqli_close($conn);
?>