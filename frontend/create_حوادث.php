**create_حوادث.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include navigation
include 'navigation.php';

// Include form
include 'form.php';

// Include footer
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        // Validate form on submit
        $('#create-form').submit(function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: '../backend/حوادث.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data == 'success') {
                        window.location.href = 'list_حوادث.php';
                    } else {
                        alert('Error: ' + data);
                    }
                }
            });
        });
    });
</script>


**form.php**

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">Create حوادث</h2>
    <form id="create-form" class="space-y-6" method="POST">
        <div class="grid grid-cols-1 gap-6">
            <div class="col-span-6 sm:col-span-3">
                <label for="title" class="block text-sm font-medium text-slate-900">Title</label>
                <input type="text" id="title" name="title" class="block w-full px-3 py-2 pl-10 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Title">
            </div>
            <div class="col-span-6 sm:col-span-3">
                <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
                <textarea id="description" name="description" class="block w-full px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Description"></textarea>
            </div>
            <div class="col-span-6 sm:col-span-3">
                <label for="date" class="block text-sm font-medium text-slate-900">Date</label>
                <input type="date" id="date" name="date" class="block w-full px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Date">
            </div>
            <div class="col-span-6 sm:col-span-3">
                <label for="location" class="block text-sm font-medium text-slate-900">Location</label>
                <input type="text" id="location" name="location" class="block w-full px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Location">
            </div>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Create</button>
    </form>
</div>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create حوادث</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <?php include 'navigation.php'; ?>
    <?php include 'content.php'; ?>
    <?php include 'footer.php'; ?>
</body>
</html>


**footer.php**

<footer class="bg-slate-900 text-white p-4">
    <div class="container mx-auto p-4">
        <p class="text-center text-sm">Copyright &copy; 2023</p>
    </div>
</footer>


**navigation.php**

<nav class="bg-slate-900 text-white p-4">
    <div class="container mx-auto p-4 flex justify-between items-center">
        <a href="#" class="text-sm font-bold">Home</a>
        <ul class="flex items-center space-x-4">
            <li><a href="#" class="text-sm">About</a></li>
            <li><a href="#" class="text-sm">Contact</a></li>
        </ul>
    </div>
</nav>


**content.php**

<div class="container mx-auto p-4">
    <?php include 'create_حوادث.php'; ?>
</div>