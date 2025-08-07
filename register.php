<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Aplikasi To-Do List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="registerPage" class="page auth-page active">
        <div class="bg-[#1F2937] text-white w-full max-w-md rounded-2xl shadow-2xl p-10 space-y-6">
            <div class="flex flex-col items-center">
                 <div class="w-20 h-20 rounded-full bg-[#991B1B] flex items-center justify-center mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="white" viewBox="0 0 24 24"><path d="M15 12c2.7 0 4.8-2.1 4.8-4.8S17.7 2.4 15 2.4 10.2 4.5 10.2 7.2 12.3 12 15 12zM15 14.4c-3.2 0-9.6 1.6-9.6 4.8V21.6H24V19.2C24 16 18.6 14.4 15 14.4zM4 9V7H2V5h2V3h2v2h2v2H6v2H4z"/></svg>
                </div>
                <h2 class="text-3xl font-semibold">DAFTAR</h2>
            </div>
            <form id="registerForm" class="space-y-5">
                <div>
                    <label class="block font-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Nama Lengkap" class="bg-gray-200 text-black w-full rounded-md px-3 py-2 focus:outline-none" required>
                </div>
                <div>
                    <label class="block font-bold mb-1">Email</label>
                    <input type="email" name="email" placeholder="Email" class="bg-gray-200 text-black w-full rounded-md px-3 py-2 focus:outline-none" required>
                </div>
                <div>
                    <label class="block font-bold mb-1">Password</label>
                    <input type="password" name="password" placeholder="Password" class="bg-gray-200 text-black w-full rounded-md px-3 py-2 focus:outline-none" required>
                </div>
                <div class="text-right">
                    <a href="index.php" class="text-sm text-blue-400 hover:underline">Sudah punya akun? Login</a>
                </div>
                <button type="submit" class="w-full bg-[#991B1B] text-white font-bold py-3 rounded-md hover:bg-red-800 transition">DAFTAR</button>
            </form>
        </div>
    </div>
    <div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center hidden z-50">
        <div class="bg-white text-black p-8 rounded-2xl shadow-xl w-full max-w-sm mx-4 text-center transform transition-all scale-95 opacity-0" id="notificationBox">
            <p id="notificationMessage" class="text-lg mb-6"></p>
            <div id="notificationButtons" class="flex justify-center space-x-4"></div>
        </div>
    </div>
    <script src="js/notifications.js"></script>
    <script src="js/auth.js"></script>
</body>
</html>
