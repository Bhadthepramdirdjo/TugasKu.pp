// --- SISTEM NOTIFIKASI KUSTOM ---
const notificationModal = document.getElementById('notificationModal');
const notificationBox = document.getElementById('notificationBox');
const notificationMessage = document.getElementById('notificationMessage');
const notificationButtons = document.getElementById('notificationButtons');
const toastNotification = document.getElementById('toastNotification');
const toastMessage = document.getElementById('toastMessage');

function showNotification(message, type = 'alert') {
    return new Promise((resolve) => {
        notificationMessage.textContent = message;
        notificationButtons.innerHTML = '';

        if (type === 'confirm') {
            const yesButton = document.createElement('button');
            yesButton.textContent = 'Ya';
            yesButton.className = 'bg-red-600 text-white font-semibold py-2 px-8 rounded-lg hover:bg-red-700 transition';
            yesButton.onclick = () => {
                closeNotification();
                resolve(true);
            };

            const noButton = document.createElement('button');
            noButton.textContent = 'Tidak';
            noButton.className = 'bg-gray-300 text-black font-semibold py-2 px-6 rounded-lg hover:bg-gray-400 transition';
            noButton.onclick = () => {
                closeNotification();
                resolve(false);
            };

            notificationButtons.appendChild(noButton);
            notificationButtons.appendChild(yesButton);
        } else {
            const okButton = document.createElement('button');
            okButton.textContent = 'OK';
            okButton.className = 'bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg hover:bg-blue-700 transition';
            okButton.onclick = () => {
                closeNotification();
                resolve(true);
            };
            notificationButtons.appendChild(okButton);
        }

        notificationModal.classList.remove('hidden');
        setTimeout(() => {
            notificationBox.classList.remove('scale-95', 'opacity-0');
        }, 10);
    });
}

function closeNotification() {
    notificationBox.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        notificationModal.classList.add('hidden');
    }, 200);
}

function showToast(message) {
    toastMessage.textContent = message;
    toastNotification.classList.remove('bg-blue-500', 'bg-red-500');
    toastNotification.classList.add('bg-green-500');

    toastNotification.classList.remove('hidden', 'toast-animate-out');
    toastNotification.classList.add('toast-animate-in');

    setTimeout(() => {
        toastNotification.classList.remove('toast-animate-in');
        toastNotification.classList.add('toast-animate-out');
    }, 3000);
}
