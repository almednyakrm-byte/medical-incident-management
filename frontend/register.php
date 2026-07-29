<?php
// Initialize session
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-slate-900 flex justify-center items-center">
    <div class="bg-indigo-500 p-10 rounded-lg shadow-lg">
        <h1 class="text-3xl text-white font-bold mb-4">Register</h1>
        <form id="register-form">
            <div class="mb-4">
                <label for="username" class="block text-white text-sm font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" required pattern="[A-Za-z\u0600-\u06FF0-9\s]+" class="block w-full p-2 text-white bg-indigo-500 border border-white rounded">
                <span class="text-red-500 text-xs" id="username-error"></span>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-white text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" required class="block w-full p-2 text-white bg-indigo-500 border border-white rounded">
                <span class="text-red-500 text-xs" id="email-error"></span>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-white text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required pattern="[A-Za-z\u0600-\u06FF0-9\s]+" class="block w-full p-2 text-white bg-indigo-500 border border-white rounded">
                <span class="text-red-500 text-xs" id="password-error"></span>
            </div>
            <button type="submit" class="bg-white text-indigo-500 p-2 rounded-lg w-full font-bold">Register</button>
        </form>
        <div class="mt-4 text-white" id="register-message"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#register-form').submit(function(e) {
                e.preventDefault();
                var username = $('#username').val();
                var email = $('#email').val();
                var password = $('#password').val();

                $.ajax({
                    type: 'POST',
                    url: '../backend/auth.php?action=register',
                    data: {username: username, email: email, password: password},
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('#register-message').html('Registration successful!');
                            $('#register-message').removeClass('text-red-500').addClass('text-green-500');
                            $('#username-error').html('');
                            $('#email-error').html('');
                            $('#password-error').html('');
                        } else {
                            if (response.errors.username) {
                                $('#username-error').html(response.errors.username);
                            } else {
                                $('#username-error').html('');
                            }
                            if (response.errors.email) {
                                $('#email-error').html(response.errors.email);
                            } else {
                                $('#email-error').html('');
                            }
                            if (response.errors.password) {
                                $('#password-error').html(response.errors.password);
                            } else {
                                $('#password-error').html('');
                            }
                            $('#register-message').html('Registration failed!');
                            $('#register-message').removeClass('text-green-500').addClass('text-red-500');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>