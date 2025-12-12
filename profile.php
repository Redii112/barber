<div class="min-h-screen bg-black p-4 pb-24">
    <!-- Header dengan efek gradien -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-zinc-900 via-zinc-800 to-zinc-900 p-6 mb-6 border border-zinc-800">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-40 h-40 bg-blue-500 rounded-full blur-3xl"></div>
        </div>
        
        <!-- Konten header -->
        <div class="relative">
            <a href="?page=dashboard" class="inline-flex items-center gap-3 text-gray-300 hover:text-white transition-colors group mb-4">
                <div class="w-10 h-10 rounded-full bg-zinc-800 flex items-center justify-center group-hover:bg-amber-500/20 transition-colors">
                    <i data-lucide="arrow-left" class="icon-sm"></i>
                </div>
                <span class="font-medium">Kembali ke Dashboard</span>
            </a>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-white text-3xl font-bold mb-2">Profil Kasir</h1>
                    <p class="text-gray-400">Kelola informasi akun Anda</p>
                </div>
                <div class="hidden md:block">
                    <div class="flex items-center gap-2 text-amber-500">
                        <i data-lucide="shield" class="icon"></i>
                        <span class="text-sm font-medium">Akses Admin</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Profil -->
    <div class="card bg-gradient-to-br from-zinc-900 to-zinc-800 border border-zinc-800 overflow-hidden mb-6">
        <div class="p-6 md:p-8">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <!-- Avatar -->
                <div class="relative">
                    <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-amber-500 via-yellow-500 to-orange-500 flex items-center justify-center text-white text-4xl font-bold shadow-lg">
                        <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 rounded-full bg-green-500 border-4 border-zinc-900 flex items-center justify-center">
                        <i data-lucide="check" class="icon-sm text-white"></i>
                    </div>
                </div>
                
                <!-- Info Profil -->
                <div class="flex-1 text-center md:text-left">
                    <h2 class="text-white text-2xl font-bold mb-1"><?php echo $_SESSION['full_name']; ?></h2>
                    <p class="text-gray-400 mb-3"><?php echo $_SESSION['username']; ?>@barbershop.com</p>
                    
                    <div class="flex flex-wrap gap-2 justify-center md:justify-start">
                        <span class="badge bg-amber-500/20 text-amber-500 border border-amber-500/30">
                            <i data-lucide="crown" class="icon-sm mr-1"></i>
                            Administrator
                        </span>
                        <span class="badge bg-blue-500/20 text-blue-500 border border-blue-500/30">
                            <i data-lucide="clock" class="icon-sm mr-1"></i>
                            Aktif
                        </span>
                    </div>
                </div>
                
                <!-- Action Button -->
                <div class="mt-4 md:mt-0">
                    <button onclick="openEditModal()" class="btn btn-primary px-6">
                        <i data-lucide="edit-3" class="icon-sm mr-2"></i>
                        Edit Profil
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid Informasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <!-- Informasi Personal -->
        <div class="card bg-zinc-900 border border-zinc-800 p-5 hover:border-amber-500/50 transition-colors group">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-amber-500/20 flex items-center justify-center group-hover:bg-amber-500/30 transition-colors">
                    <i data-lucide="user" class="icon text-amber-500"></i>
                </div>
                <h3 class="text-white font-semibold">Informasi Personal</h3>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-zinc-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <i data-lucide="user-circle" class="icon-sm text-gray-400"></i>
                        <div>
                            <div class="text-gray-400 text-xs">Nama Lengkap</div>
                            <div class="text-white font-medium"><?php echo $_SESSION['full_name']; ?></div>
                        </div>
                    </div>
                    <i data-lucide="copy" class="icon-sm text-gray-500 cursor-pointer hover:text-amber-500"></i>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-zinc-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <i data-lucide="at-sign" class="icon-sm text-gray-400"></i>
                        <div>
                            <div class="text-gray-400 text-xs">Username</div>
                            <div class="text-white font-medium"><?php echo $_SESSION['username']; ?></div>
                        </div>
                    </div>
                    <i data-lucide="copy" class="icon-sm text-gray-500 cursor-pointer hover:text-amber-500"></i>
                </div>
            </div>
        </div>

        <!-- Informasi Akun -->
        <div class="card bg-zinc-900 border border-zinc-800 p-5 hover:border-blue-500/50 transition-colors group">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center group-hover:bg-blue-500/30 transition-colors">
                    <i data-lucide="shield" class="icon text-blue-500"></i>
                </div>
                <h3 class="text-white font-semibold">Informasi Akun</h3>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-zinc-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="icon-sm text-gray-400"></i>
                        <div>
                            <div class="text-gray-400 text-xs">Email</div>
                            <div class="text-white font-medium"><?php echo $_SESSION['username']; ?>@barbershop.com</div>
                        </div>
                    </div>
                    <i data-lucide="copy" class="icon-sm text-gray-500 cursor-pointer hover:text-blue-500"></i>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-zinc-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <i data-lucide="key" class="icon-sm text-gray-400"></i>
                        <div>
                            <div class="text-gray-400 text-xs">Role</div>
                            <div class="text-white font-medium">Kasir / Administrator</div>
                        </div>
                    </div>
                    <div class="badge bg-green-500/20 text-green-500 border border-green-500/30">
                        Full Access
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Kerja -->
        <div class="card bg-zinc-900 border border-zinc-800 p-5 hover:border-green-500/50 transition-colors group">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-green-500/20 flex items-center justify-center group-hover:bg-green-500/30 transition-colors">
                    <i data-lucide="briefcase" class="icon text-green-500"></i>
                </div>
                <h3 class="text-white font-semibold">Informasi Kerja</h3>
            </div>
            
            <div class="space-y-4">
                <div class="p-3 bg-zinc-800/50 rounded-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <i data-lucide="clock" class="icon-sm text-gray-400"></i>
                        <div>
                            <div class="text-gray-400 text-xs">Shift Kerja</div>
                            <div class="text-white font-medium">08:00 - 18:00</div>
                        </div>
                    </div>
                    <div class="text-gray-500 text-xs">Senin - Sabtu • 10 jam/hari</div>
                </div>
                
                <div class="p-3 bg-zinc-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <i data-lucide="calendar" class="icon-sm text-gray-400"></i>
                        <div>
                            <div class="text-gray-400 text-xs">Bergabung Sejak</div>
                            <div class="text-white font-medium">01 Januari 2024</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="card bg-zinc-900 border border-zinc-800 p-5 hover:border-purple-500/50 transition-colors group">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center group-hover:bg-purple-500/30 transition-colors">
                    <i data-lucide="bar-chart-3" class="icon text-purple-500"></i>
                </div>
                <h3 class="text-white font-semibold">Statistik</h3>
            </div>
            
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3 bg-zinc-800/50 rounded-lg text-center">
                    <div class="text-2xl font-bold text-white mb-1">156</div>
                    <div class="text-gray-400 text-xs">Transaksi</div>
                    <div class="text-green-500 text-xs mt-1">+12%</div>
                </div>
                
                <div class="p-3 bg-zinc-800/50 rounded-lg text-center">
                    <div class="text-2xl font-bold text-white mb-1">24.5M</div>
                    <div class="text-gray-400 text-xs">Total Penjualan</div>
                    <div class="text-green-500 text-xs mt-1">+18%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <button onclick="openChangePassword()" class="btn flex items-center justify-center gap-3 p-4 bg-zinc-900 border border-zinc-800 hover:border-blue-500 hover:bg-blue-500/10 transition-colors">
            <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                <i data-lucide="lock" class="icon text-blue-500"></i>
            </div>
            <div class="text-left">
                <div class="text-white font-medium">Ubah Password</div>
                <div class="text-gray-500 text-xs">Perbarui kata sandi akun</div>
            </div>
            <i data-lucide="chevron-right" class="icon-sm text-gray-500 ml-auto"></i>
        </button>
        
        <button onclick="openNotificationSettings()" class="btn flex items-center justify-center gap-3 p-4 bg-zinc-900 border border-zinc-800 hover:border-amber-500 hover:bg-amber-500/10 transition-colors">
            <div class="w-10 h-10 rounded-lg bg-amber-500/20 flex items-center justify-center">
                <i data-lucide="bell" class="icon text-amber-500"></i>
            </div>
            <div class="text-left">
                <div class="text-white font-medium">Notifikasi</div>
                <div class="text-gray-500 text-xs">Atur preferensi notifikasi</div>
            </div>
            <i data-lucide="chevron-right" class="icon-sm text-gray-500 ml-auto"></i>
        </button>
        
        <a href="?page=dashboard&action=activity" class="btn flex items-center justify-center gap-3 p-4 bg-zinc-900 border border-zinc-800 hover:border-green-500 hover:bg-green-500/10 transition-colors">
            <div class="w-10 h-10 rounded-lg bg-green-500/20 flex items-center justify-center">
                <i data-lucide="activity" class="icon text-green-500"></i>
            </div>
            <div class="text-left">
                <div class="text-white font-medium">Aktivitas</div>
                <div class="text-gray-500 text-xs">Lihat riwayat aktivitas</div>
            </div>
            <i data-lucide="chevron-right" class="icon-sm text-gray-500 ml-auto"></i>
        </a>
    </div>

    <!-- Logout Button -->
    <div class="card bg-gradient-to-br from-red-900/20 to-red-800/10 border border-red-800/30">
        <div class="p-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center">
                        <i data-lucide="log-out" class="icon text-red-500"></i>
                    </div>
                    <div>
                        <div class="text-white font-medium">Keluar dari Akun</div>
                        <div class="text-gray-400 text-sm">Keluar dari sistem kasir</div>
                    </div>
                </div>
                <button data-action="logout" class="btn px-6" style="background: linear-gradient(to right, #ef4444, #dc2626); color: #fff;">
                    Logout
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Profil -->
<div id="edit-modal" class="modal">
    <div class="modal-content max-w-md">
        <div class="p-5 border-b border-zinc-800 flex justify-between items-center bg-gradient-to-r from-zinc-900 to-zinc-800">
            <div>
                <h3 class="text-white font-semibold text-lg">Edit Profil</h3>
                <p class="text-gray-400 text-sm">Perbarui informasi pribadi Anda</p>
            </div>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-white">
                <i data-lucide="x" class="icon"></i>
            </button>
        </div>
        
        <div class="p-5">
            <form id="edit-form">
                <div class="mb-4">
                    <label class="text-gray-400 text-sm mb-2 block">Nama Lengkap</label>
                    <input type="text" class="input" value="<?php echo $_SESSION['full_name']; ?>" placeholder="Masukkan nama lengkap">
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 text-sm mb-2 block">Email</label>
                    <input type="email" class="input" value="<?php echo $_SESSION['username']; ?>@barbershop.com" placeholder="Masukkan email">
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 text-sm mb-2 block">Nomor Telepon</label>
                    <input type="tel" class="input" placeholder="Masukkan nomor telepon">
                </div>
                
                <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary px-5">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-5">
                        <i data-lucide="save" class="icon-sm mr-2"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Fungsi modal
function openEditModal() {
    document.getElementById('edit-modal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('edit-modal').style.display = 'none';
}

function openChangePassword() {
    alert('Fitur ubah password akan segera tersedia!');
}

function openNotificationSettings() {
    alert('Fitur pengaturan notifikasi akan segera tersedia!');
}

// Validasi form edit
document.getElementById('edit-form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Perubahan berhasil disimpan!');
    closeEditModal();
});

// Inisialisasi icons
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    
    // Logout confirmation
    document.querySelector('[data-action="logout"]').addEventListener('click', function() {
        if (confirm('Apakah Anda yakin ingin logout?')) {
            window.location.href = 'logout.php';
        }
    });
    
    // Close modal when clicking outside
    document.getElementById('edit-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
});
</script>

<style>
.card {
    border-radius: 1rem;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.badge {
    display: inline-flex;
    align-items: center;
    padding: 0.35rem 0.75rem;
    border-radius: 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.input {
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: 0.75rem;
    background: #27272a;
    border: 1px solid #3f3f46;
    color: #fff;
    transition: all 0.2s;
}

.input:focus {
    border-color: #FFD700;
    box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
}

.modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 1rem;
}

.modal-content {
    background: #18181b;
    border: 1px solid #3f3f46;
    border-radius: 1rem;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.75rem;
    font-weight: 500;
    transition: all 0.2s;
    cursor: pointer;
    border: none;
    outline: none;
}

.btn-primary {
    background: linear-gradient(to right, #FFD700, #FFA500);
    color: #000;
    padding: 0.75rem 1.5rem;
}

.btn-primary:hover {
    background: linear-gradient(to right, #FFA500, #FF8C00);
    transform: translateY(-1px);
}

.btn-secondary {
    background: #27272a;
    color: #fff;
    padding: 0.75rem 1.5rem;
    border: 1px solid #3f3f46;
}

.btn-secondary:hover {
    background: #3f3f46;
}
</style>