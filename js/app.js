document.addEventListener('DOMContentLoaded', () => {
    
    // --- ELEMEN DOM ---
    const userMenuButton = document.getElementById('userMenuButton');
    const logoutMenu = document.getElementById('logoutMenu');
    const logoutButton = document.getElementById('logoutButton');
    const mainContent = document.getElementById('main-content');
    const addCategoryButton = document.getElementById('addCategoryButton');
    const addCategoryFromEmpty = document.getElementById('addCategoryFromEmpty');
    const emptyState = document.getElementById('empty-state');
    const addCategoryContainer = document.getElementById('add-category-container');
    
    // Elemen Modal
    const taskModal = document.getElementById('taskModal');
    const taskForm = document.getElementById('taskForm');
    const closeModalButton = document.getElementById('closeModalButton');
    const taskCategoryIdInput = document.getElementById('taskCategoryIdInput');
    const taskIdInput = document.getElementById('taskIdInput');
    const taskNameInput = document.getElementById('taskNameInput');
    const taskDescInput = document.getElementById('taskDescInput');
    const taskDueDateInput = document.getElementById('taskDueDateInput');
    const taskPriorityInput = document.getElementById('taskPriorityInput');
    const modalTitle = taskModal.querySelector('div.absolute');
    const modalSubmitButton = taskForm.querySelector('button[type="submit"]');

    let localData = []; // Variabel untuk menyimpan data saat ini

    // --- FUNGSI API ---
    async function apiCall(action, data = {}) {
        try {
            const response = await fetch(`php/api.php?action=${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        } catch (error) {
            console.error("API call failed:", error);
            showNotification("Gagal terhubung ke server. Periksa koneksi Anda.", "alert");
            return { success: false, message: "Network error" };
        }
    }

    // --- FUNGSI RENDER ---
    const priorityClasses = {
        Tinggi: 'bg-red-500 text-white',
        Sedang: 'bg-yellow-400 text-black',
        Rendah: 'bg-green-500 text-white'
    };

    function renderApp(data) {
        mainContent.querySelectorAll('.category-card').forEach(card => card.remove());
        
        if (data.length === 0) {
            emptyState.style.display = 'flex';
            addCategoryContainer.style.display = 'none';
        } else {
            emptyState.style.display = 'none';
            addCategoryContainer.style.display = 'block';

            data.forEach(category => {
                const categoryEl = document.createElement('div');
                categoryEl.className = 'category-card bg-gray-200 w-80 p-4 rounded-lg flex-shrink-0 shadow-md';
                categoryEl.dataset.categoryId = category.ID_Kategori;
                
                let tasksHTML = '';
                const activeTasks = category.tasks.filter(t => t.Status == 0);
                const completedTasks = category.tasks.filter(t => t.Status == 1);

                const priorityOrder = { 'Tinggi': 1, 'Sedang': 2, 'Rendah': 3 };
                activeTasks.sort((a, b) => (priorityOrder[a.Prioritas] || 4) - (priorityOrder[b.Prioritas] || 4));

                if (activeTasks.length === 0 && completedTasks.length === 0) {
                    tasksHTML = '<p class="text-gray-500 text-center py-8">Belum ada tugas</p>';
                } else {
                    activeTasks.forEach(task => {
                        tasksHTML += createTaskCardHTML(task);
                    });

                    if (activeTasks.length > 0 && completedTasks.length > 0) {
                        tasksHTML += `
                            <div class="flex items-center my-2">
                                <hr class="flex-grow border-t border-gray-400">
                                <span class="px-2 text-xs text-gray-400">Tugas Terselesaikan</span>
                                <hr class="flex-grow border-t border-gray-400">
                            </div>
                        `;
                    }
                    completedTasks.forEach(task => {
                        tasksHTML += createTaskCardHTML(task);
                    });
                }

                categoryEl.innerHTML = `
                    <div class="flex justify-between items-center mb-4">
                        <div class="category-title-container flex-grow mr-2">
                            <h2 class="category-title font-bold text-lg border-b-2 border-transparent hover:border-red-600 cursor-pointer truncate">${category.Nama_Kategori}</h2>
                        </div>
                        <button class="add-task-btn bg-red-600 text-white px-3 py-1 rounded-full text-sm hover:bg-red-700 flex-shrink-0">+ Tugas</button>
                    </div>
                    <div class="task-list space-y-3">${tasksHTML}</div>
                    <button class="delete-category-btn bg-red-600 text-white w-full mt-4 py-2 rounded-lg hover:bg-red-700">Hapus Kategori</button>
                `;
                mainContent.insertBefore(categoryEl, addCategoryContainer);
            });
        }
    }

    function createTaskCardHTML(task) {
        const priorityClass = priorityClasses[task.Prioritas] || 'bg-gray-400';
        return `
            <div class="task-card bg-white p-3 rounded-lg mb-3 shadow ${task.Status == 1 ? 'completed' : ''}" data-task-id="${task.ID_Tugas}">
                <div class="flex items-start space-x-3">
                    <input type="checkbox" class="task-checkbox mt-1 h-5 w-5" ${task.Status == 1 ? 'checked' : ''}>
                    <div class="flex-grow">
                        <p class="font-semibold task-name">${task.Judul_Tugas}</p>
                        <p class="text-sm text-gray-600 task-description">${task.Deskripsi}</p>
                    </div>
                    <div class="flex flex-col space-y-2">
                        <button class="delete-task-btn text-gray-500 hover:text-red-600">
                            <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                         <button class="edit-task-btn text-gray-500 hover:text-blue-600">
                            <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L14.732 3.732z"></path></svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-between items-center mt-3">
                    <div class="text-xs text-gray-500">${task.Tanggal_Tenggat || 'Tanpa tenggat'}</div>
                    <div class="text-xs font-bold px-2 py-1 rounded-full ${priorityClass}">${task.Prioritas}</div>
                </div>
            </div>
        `;
    }

    // --- FUNGSI AKSI ---
    async function refreshData() {
        const data = await apiCall('get_data');
        if (Array.isArray(data)) {
            localData = data; // **PENTING**: Perbarui data lokal
            renderApp(data);
        }
    }

    async function addCategoryAction() {
        const result = await apiCall('add_category', { name: `Kategori Baru` });
        if(result.success) {
            await refreshData();
            showToast('Kategori berhasil ditambahkan!');
            setTimeout(() => {
                const newCard = mainContent.querySelector(`[data-category-id='${result.id}']`);
                if (newCard) {
                    newCard.classList.add('animate-category-appear');
                    newCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }, 10);
        }
    }

    // --- EVENT LISTENERS ---
    addCategoryButton.addEventListener('click', addCategoryAction);
    addCategoryFromEmpty.addEventListener('click', addCategoryAction);

    mainContent.addEventListener('click', async (e) => {
        const categoryEl = e.target.closest('.category-card');
        if (!categoryEl) return;
        const categoryId = parseInt(categoryEl.dataset.categoryId);

        // Hapus kategori
        if (e.target.closest('.delete-category-btn')) {
            const confirmed = await showNotification('Apakah Anda yakin ingin menghapus kategori ini?', 'confirm');
            if(confirmed) {
                categoryEl.classList.add('animate-category-disappear');
                await apiCall('delete_category', { id: categoryId });
                setTimeout(async () => {
                    await refreshData();
                    showToast('Kategori berhasil dihapus!');
                }, 300);
            }
            return;
        }

        // Edit nama kategori
        if (e.target.classList.contains('category-title')) {
            const title = e.target;
            const container = title.parentElement;

            if (container.querySelector('input')) return;

            title.style.display = 'none';
            const input = document.createElement('input');
            input.type = 'text';
            input.value = title.textContent;
            input.className = 'font-bold text-lg bg-transparent border-b-2 border-red-600 focus:outline-none w-full';
            container.appendChild(input);
            input.focus();
            input.select();

            const saveChanges = async () => {
                const category = localData.find(c => c.ID_Kategori === categoryId);
                const newName = input.value.trim();

                if (newName !== '' && category.Nama_Kategori !== newName) {
                    await apiCall('update_category_name', { id: categoryId, name: newName });
                    showToast('Kategori berhasil diperbarui!');
                }
                await refreshData();
            };

            input.addEventListener('blur', saveChanges);
            input.addEventListener('keydown', (ev) => {
                if (ev.key === 'Enter') saveChanges();
                if (ev.key === 'Escape') refreshData();
            });
            return;
        }

        // Tambah tugas
        if (e.target.closest('.add-task-btn')) {
            openModal(categoryId);
            return;
        }

        // Task card actions
        const taskCard = e.target.closest('[data-task-id]');
        if (taskCard) {
            const taskId = parseInt(taskCard.dataset.taskId);

            // Hapus tugas
            if (e.target.closest('.delete-task-btn')) {
                const confirmed = await showNotification('Apakah Anda yakin ingin menghapus tugas ini?', 'confirm');
                if(confirmed) {
                    await apiCall('delete_task', { id: taskId });
                    await refreshData();
                    showToast('Tugas berhasil dihapus!');
                }
                return;
            }

            // Edit tugas
            if (e.target.closest('.edit-task-btn')) {
                const category = localData.find(c => c.ID_Kategori === categoryId);
                if (category) {
                    const task = category.tasks.find(t => t.ID_Tugas === taskId);
                    if (task) {
                        openModal(categoryId, task);
                    }
                }
                return;
            }

            // Checkbox tugas
            if (e.target.matches('.task-checkbox')) {
                const newStatus = e.target.checked ? 1 : 0;
                await apiCall('update_task_status', { id: taskId, completed: newStatus });
                await refreshData();
                return;
            }
        }
    });
    
    // --- FUNGSI MODAL ---
    function openModal(categoryId, task = null) {
        taskForm.reset();
        taskCategoryIdInput.value = categoryId;
        if (task) { 
            // **BUG FIX**: Mengubah judul modal saat mengedit
            modalTitle.textContent = "Edit Tugas";
            modalSubmitButton.textContent = "Simpan Perubahan";

            taskIdInput.value = task.ID_Tugas;
            taskNameInput.value = task.Judul_Tugas;
            taskDescInput.value = task.Deskripsi;
            taskDueDateInput.value = task.Tanggal_Tenggat;
            taskPriorityInput.value = task.Prioritas;
        } else {
            // Mengembalikan ke default saat menambah
            modalTitle.textContent = "Tambah Tugas";
            modalSubmitButton.textContent = "+ Tugas";
            taskIdInput.value = '';
        }
        taskModal.classList.remove('hidden');
    }

    function closeModal() {
        taskModal.classList.add('hidden');
    }

    closeModalButton.addEventListener('click', closeModal);

    taskForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const categoryId = parseInt(taskCategoryIdInput.value);
        const taskId = taskIdInput.value;

        const taskData = {
            id: taskId ? parseInt(taskId) : null,
            name: taskNameInput.value,
            description: taskDescInput.value,
            due_date: taskDueDateInput.value,
            priority: taskPriorityInput.value,
        };

        if (taskId) {
            await apiCall('update_task', { taskData });
            showToast('Tugas berhasil diperbarui!');
        } else {
            await apiCall('add_task', { categoryId, taskData });
            showToast('Tugas berhasil ditambahkan!');
        }

        await refreshData();
        closeModal();
    });

    // --- Menu Logout & Sapaan Pengguna ---
    userMenuButton.addEventListener('click', () => {
        logoutMenu.classList.toggle('hidden');
    });

    logoutButton.addEventListener('click', async (e) => {
        e.preventDefault();
        await fetch('php/auth.php?action=logout');
        window.location.href = 'index.php';
    });
    
    // --- LOGIKA DRAG-TO-SCROLL ---
    const slider = document.querySelector('.category-container');
    let isDown = false;
    let startX;
    let scrollLeft;

    slider.addEventListener('mousedown', (e) => {
        if(e.target.matches('input, button, textarea, select')) return;
        isDown = true;
        slider.classList.add('active-drag');
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
    });
    slider.addEventListener('mouseleave', () => {
        isDown = false;
        slider.classList.remove('active-drag');
    });
    slider.addEventListener('mouseup', () => {
        isDown = false;
        slider.classList.remove('active-drag');
    });
    slider.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 2; 
        slider.scrollLeft = scrollLeft - walk;
    });

    // --- INISIALISASI ---
    async function initializeApp() {
        const response = await fetch('php/auth.php?action=check_session');
        const session = await response.json();

        if (session.loggedIn) {
            await refreshData();
        } else {
            window.location.href = 'index.php';
        }
    }
    
    initializeApp();
});
