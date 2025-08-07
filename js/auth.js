document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    // Cek jika pengguna sudah login di halaman index, langsung arahkan ke app.php
    if (loginForm) {
        fetch('php/auth.php?action=check_session')
            .then(res => res.json())
            .then(data => {
                if (data.loggedIn) {
                    window.location.href = 'app.php';
                }
            });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = e.target.name.value.trim();
            const email = e.target.email.value.trim();
            const password = e.target.password.value.trim();

            if (!name || !email || !password) {
                await showNotification('Akun tidak berhasil dibuat! Silakan masukkan data yang sesuai.', 'alert');
                return;
            }

            const response = await fetch('php/auth.php?action=register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email, password })
            });
            const result = await response.json();

            if (result.success) {
                await showNotification('Akun berhasil dibuat!', 'alert');
                registerForm.reset();
                window.location.href = 'index.php';
            } else {
                await showNotification(result.message || 'Terjadi kesalahan.', 'alert');
            }
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = e.target.email.value;
            const password = e.target.password.value;

            const response = await fetch('php/auth.php?action=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password })
            });
            const result = await response.json();

            if (result.success) {
                showToast(`Login Berhasil, ${result.user.name}!`);
                setTimeout(() => {
                    window.location.href = 'app.php';
                }, 1000); // Beri waktu untuk melihat toast
            } else {
                await showNotification(result.message || 'Login gagal!', 'alert');
            }
        });
    }
});