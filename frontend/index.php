<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة الحوادث الطبية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">منصة إدارة الحوادث الطبية</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً</h2>
            <p class="text-lg">إدارة الحوادث الطبية</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded p-4 text-white">
                    <h3 class="text-lg font-bold mb-2">عدد المرضى</h3>
                    <p id="patients-count" class="text-lg"></p>
                </div>
                <div class="bg-slate-800 rounded p-4 text-white">
                    <h3 class="text-lg font-bold mb-2">عدد الحوادث</h3>
                    <p id="incidents-count" class="text-lg"></p>
                </div>
                <div class="bg-slate-800 rounded p-4 text-white">
                    <h3 class="text-lg font-bold mb-2">عدد الإجراءات</h3>
                    <p id="procedures-count" class="text-lg"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <ul class="list-none mb-0">
                <li class="mb-2"><a href="#" class="text-lg hover:text-indigo-500">مرضى</a></li>
                <li class="mb-2"><a href="#" class="text-lg hover:text-indigo-500">حوادث</a></li>
                <li class="mb-2"><a href="#" class="text-lg hover:text-indigo-500">إجراءات</a></li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('patients-count').textContent = data.patients_count;
                document.getElementById('incidents-count').textContent = data.incidents_count;
                document.getElementById('procedures-count').textContent = data.procedures_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Please note that you need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, you need to create a backend API to handle the stats data and return it in JSON format.

You can use a PHP framework like Laravel or a simple PHP script to create the API. Here's an example of a simple PHP script that returns the stats data:


<?php
header('Content-Type: application/json');

$patients_count = 100;
$incidents_count = 50;
$procedures_count = 200;

$data = array(
    'patients_count' => $patients_count,
    'incidents_count' => $incidents_count,
    'procedures_count' => $procedures_count
);

echo json_encode($data);
?>


This script returns the stats data in JSON format, which can be consumed by the frontend JavaScript code.