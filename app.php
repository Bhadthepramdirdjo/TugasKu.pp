<?php
session_start();
// Jika tidak ada sesi user_id, redirect ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi To-Do List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="Image/Logo.svg" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="appPage" class="page active">
        <header class="bg-[#B91C1C] text-white shadow-lg p-4 flex justify-between items-center">
            <div class="flex items-center">
                <img src="Image/Logo.svg" alt="Logo Tugasku" class="h-10 w-10 rounded-md object-contain mr-3" />
                <!-- <span class="text-black font-bold text-lg bg-white px-2 py-1 rounded-md hidden sm:inline">Tugasku</span> -->
            </div>
            <div class="relative">
                <button id="userMenuButton" class="bg-white text-black px-4 py-1 rounded-md flex items-center space-x-2">
                    <span class="font-semibold">Hi, <span id="usernameDisplay"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span></span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="logoutMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl z-20 hidden">
                    <a href="#" id="logoutButton" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
                </div>
            </div>
        </header>
        <main class="p-4 sm:p-6 lg:p-8">
            <div class="bg-gradient-to-b from-[#1F2937] to-[#111827] rounded-xl shadow-2xl p-6 min-h-[80vh] flex flex-col">
                <div id="main-content" class="flex items-start space-x-6 overflow-x-auto pb-4 category-container flex-grow">
                    <div id="empty-state" class="hidden w-full h-full flex-col justify-center items-center text-center">
                        <p class="text-gray-400 text-xl mb-4">Mulai organisir harimu, tambahkan kategori pertamamu!</p>
                        <button id="addCategoryFromEmpty" class="bg-white text-black w-60 h-10 rounded-lg hover:bg-gray-200 transition font-semibold border border-gray-300 shadow-sm">+ Kategori Tugas</button>
                    </div>
                    <div id="add-category-container" class="flex-shrink-0">
                        <button id="addCategoryButton" class="bg-white text-black w-60 h-10 rounded-lg hover:bg-gray-200 transition font-semibold border border-gray-300 shadow-sm">+ Kategori Tugas</button>
                    </div>
                </div>
            </div>
        </main>
        <div id="taskModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
            <div class="bg-[#1F2937] text-white p-8 rounded-2xl shadow-xl w-full max-w-md mx-4 relative">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-[#991B1B] text-white font-bold py-3 px-8 rounded-lg text-xl">Tambah Tugas</div>
                <form id="taskForm" class="space-y-4 mt-8">
                    <input type="hidden" id="taskCategoryIdInput">
                    <input type="hidden" id="taskIdInput">
                    <div>
                        <label for="taskNameInput" class="block font-semibold mb-1">Nama Tugas</label>
                        <input type="text" id="taskNameInput" class="w-full bg-gray-200 text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none" required>
                    </div>
                    <div>
                        <label for="taskDescInput" class="block font-semibold mb-1">Deskripsi Tugas</label>
                        <textarea id="taskDescInput" rows="3" class="w-full bg-gray-200 text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                         <div>
                            <label for="taskDueDateInput" class="block font-semibold mb-1">Tenggat Tugas</label>
                            <input type="date" id="taskDueDateInput" class="w-full bg-gray-200 text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none">
                        </div>
                        <div>
                            <label for="taskPriorityInput" class="block font-semibold mb-1">Prioritas</label>
                            <select id="taskPriorityInput" class="w-full bg-gray-200 text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none">
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-4">
                        <button type="button" id="closeModalButton" class="bg-gray-300 text-black font-semibold py-2 px-6 rounded-lg hover:bg-gray-400">Batal</button>
                        <button type="submit" class="bg-lime-500 text-black font-bold py-2 px-6 rounded-lg hover:bg-lime-600">+ Tugas</button>
                    </div>
                </form>
            </div>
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
    <script src="js/app.js"></script>
</body>
</html>
