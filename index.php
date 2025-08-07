<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi To-Do List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="Image/Logo.svg" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="loginPage" class="page auth-page active">
        <div class="bg-[#1F2937] text-white w-full max-w-md rounded-2xl shadow-2xl p-8 space-y-6">
            <div class="flex flex-col items-center">
                <div class="w-20 h-20 rounded-full bg-[#991B1B] flex items-center justify-center mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" width="40" height="40"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                </div>
                <h2 class="text-2xl font-semibold">LOGIN</h2>
            </div>
            <form id="loginForm" class="space-y-4">
                <div>
                    <label class="block font-bold text-white mb-1">Email</label>
                    <input type="email" name="email" placeholder="Email" class="bg-gray-200 text-black w-full rounded-md px-3 py-2 focus:outline-none" required>
                </div>
                <div>
                    <label class="block font-bold text-white mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="passwordInput" placeholder="Password" class="bg-gray-200 text-black w-full rounded-md px-3 py-2 focus:outline-none pr-10" required>
                        <button type="button" id="togglePassword" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-600 focus:outline-none">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="text-right">
                    <a href="register.php" class="text-sm text-blue-400 hover:underline">Belum punya akun? Daftar disini</a>
                </div>
                <button type="submit" class="w-full bg-[#991B1B] text-white font-bold py-3 rounded-md hover:bg-red-800 transition">LOGIN</button>
            </form>
        </div>
    </div>
    <div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center hidden z-50">
        <div class="bg-white text-black p-8 rounded-2xl shadow-xl w-full max-w-sm mx-4 text-center transform transition-all scale-95 opacity-0" id="notificationBox">
            <p id="notificationMessage" class="text-lg mb-6"></p>
            <div id="notificationButtons" class="flex justify-center space-x-4"></div>
        </div>
    </div>
    <div id="toastNotification" class="fixed top-5 right-5 text-white py-3 px-6 rounded-lg shadow-lg z-50 hidden">
        <p id="toastMessage"></p>
    </div>
    <script src="js/notifications.js"></script>
    <script src="js/auth.js"></script>
        <script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95M6.873 6.873A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.293 5.95M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
            `;
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            `;
        }
    });
    </script>
</body>
</html>
