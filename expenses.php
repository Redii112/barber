<div class="min-h-screen bg-black p-4 pb-24">
    <!-- Header dengan tombol back -->
    <div class="mb-6 pt-2">
        <a href="?page=dashboard" class="inline-flex items-center gap-2 text-gray-400 hover:text-white mb-4">
            <i data-lucide="arrow-left" class="icon-sm"></i>
            Kembali ke Dashboard
        </a>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-white text-2xl font-bold mb-1">Transaksi Pengeluaran</h1>
                <p class="text-gray-400">Catatan semua pengeluaran operasional</p>
            </div>
            <button data-action="new-expense" class="btn btn-primary">
                <i data-lucide="plus" class="icon-sm mr-2"></i>
                Tambah Pengeluaran
            </button>
        </div>
    </div>

    <!-- Notifikasi -->
    <?php if (isset($_GET['success'])): ?>
        <div class="mb-4 p-3 bg-green-900/50 border border-green-700 text-green-300 rounded">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="icon-sm text-green-500"></i>
                <span><?php echo htmlspecialchars($_GET['success']); ?></span>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="mb-4 p-3 bg-red-900/50 border border-red-700 text-red-300 rounded">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="icon-sm text-red-500"></i>
                <span><?php echo htmlspecialchars($_GET['error']); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Statistik Pengeluaran -->
    <?php
    // Hitung statistik pengeluaran
    $today = date('Y-m-d');
    $month = date('Y-m');
    
    $today_expenses = 0;
    $month_expenses = 0;
    
    $sql_today = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE expense_date = '$today'";
    $result_today = $conn->query($sql_today);
    if ($result_today->num_rows > 0) {
        $row = $result_today->fetch_assoc();
        $today_expenses = $row['total'];
    }
    
    $sql_month = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = '$month'";
    $result_month = $conn->query($sql_month);
    if ($result_month->num_rows > 0) {
        $row = $result_month->fetch_assoc();
        $month_expenses = $row['total'];
    }
    ?>
    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="trending-down" class="icon text-red-500"></i>
            </div>
            <div class="text-white text-xl font-semibold mb-1">
                Rp <?php echo number_format($today_expenses, 0, ',', '.'); ?>
            </div>
            <div class="text-gray-400 text-sm">Pengeluaran Hari Ini</div>
        </div>
        
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="calendar" class="icon text-orange-500"></i>
            </div>
            <div class="text-white text-xl font-semibold mb-1">
                Rp <?php echo number_format($month_expenses, 0, ',', '.'); ?>
            </div>
            <div class="text-gray-400 text-sm">Pengeluaran Bulan Ini</div>
        </div>
    </div>

    <!-- Daftar Pengeluaran -->
    <div class="mb-4">
        <h3 class="text-white font-semibold mb-3">Riwayat Pengeluaran Terbaru</h3>
        
        <div class="space-y-3">
            <?php
            // Ambil data pengeluaran
            $sql = "SELECT * FROM expenses ORDER BY expense_date DESC, created_at DESC LIMIT 20";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0):
                while($expense = $result->fetch_assoc()):
                    // Map warna untuk kategori
                    $categoryColors = [
                        'Bahan Habis Pakai' => 'text-blue-500',
                        'Listrik' => 'text-yellow-500',
                        'Air' => 'text-cyan-500',
                        'Gaji Karyawan' => 'text-green-500',
                        'Sewa Tempat' => 'text-purple-500',
                        'Maintenance' => 'text-orange-500',
                        'Internet' => 'text-blue-400',
                        'Pajak' => 'text-red-500',
                        'Lainnya' => 'text-gray-500'
                    ];
                    
                    $categoryColor = $categoryColors[$expense['category']] ?? 'text-gray-500';
            ?>
                <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-red-500 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <i data-lucide="circle" class="icon-sm <?php echo $categoryColor; ?>"></i>
                                <div class="text-white font-semibold"><?php echo $expense['category']; ?></div>
                            </div>
                            <div class="text-gray-400 text-sm mb-2"><?php echo $expense['description']; ?></div>
                            <div class="text-gray-400 text-sm">
                                <?php echo date('d M Y', strtotime($expense['expense_date'])); ?>
                                • 
                                <?php 
                                $payment_methods = [
                                    'cash' => 'Tunai',
                                    'transfer' => 'Transfer'
                                ];
                                echo $payment_methods[$expense['payment_method']] ?? $expense['payment_method'];
                                ?>
                            </div>
                        </div>
                        <div class="text-red-500 font-semibold text-lg">
                            Rp <?php echo number_format($expense['amount'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500 text-xs">
                            Dicatat: <?php echo date('H:i', strtotime($expense['created_at'])); ?>
                        </span>
                        <form action="process_expense_delete.php" method="POST" onsubmit="return confirm('Hapus pengeluaran ini?')" class="inline">
                            <input type="hidden" name="expense_id" value="<?php echo $expense['id']; ?>">
                            <button type="submit" class="text-red-500 hover:text-red-400">
                                <i data-lucide="trash-2" class="icon-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php 
                endwhile;
            else: 
            ?>
                <div class="card bg-zinc-900 border border-zinc-800 p-8 text-center">
                    <i data-lucide="file-text" class="icon text-gray-400 mx-auto mb-4"></i>
                    <p class="text-gray-400">Belum ada data pengeluaran</p>
                    <p class="text-gray-500 text-sm mt-2">Klik "Tambah Pengeluaran" untuk mulai mencatat</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kategori Pengeluaran -->
    <div>
        <h3 class="text-white font-semibold mb-3">Kategori Pengeluaran</h3>
        <div class="grid grid-cols-2 gap-3">
            <?php
            $categories = [
                'Bahan Habis Pakai' => ['icon' => 'package', 'color' => 'blue', 'desc' => 'Shampoo, conditioner, hairspray'],
                'Listrik' => ['icon' => 'zap', 'color' => 'yellow', 'desc' => 'Pembayaran listrik'],
                'Air' => ['icon' => 'droplets', 'color' => 'cyan', 'desc' => 'Pembayaran air'],
                'Gaji Karyawan' => ['icon' => 'users', 'color' => 'green', 'desc' => 'Gaji barber/staff'],
                'Sewa Tempat' => ['icon' => 'home', 'color' => 'purple', 'desc' => 'Sewa gedung/tempat'],
                'Maintenance' => ['icon' => 'wrench', 'color' => 'orange', 'desc' => 'Perbaikan peralatan'],
                'Internet' => ['icon' => 'wifi', 'color' => 'blue', 'desc' => 'Paket internet'],
                'Pajak' => ['icon' => 'receipt', 'color' => 'red', 'desc' => 'Pajak usaha']
            ];
            
            foreach($categories as $category => $info):
            ?>
                <div class="card bg-zinc-900 border border-zinc-800 p-3 hover:border-<?php echo $info['color']; ?>-500 transition-colors">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-full bg-<?php echo $info['color']; ?>-500/20 flex items-center justify-center">
                            <i data-lucide="<?php echo $info['icon']; ?>" class="icon text-<?php echo $info['color']; ?>-500"></i>
                        </div>
                        <div>
                            <div class="text-white text-sm font-medium"><?php echo $category; ?></div>
                            <div class="text-gray-500 text-xs"><?php echo $info['desc']; ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengeluaran -->
<div id="expense-modal" class="modal">
    <div class="modal-content">
        <div class="p-4 border-b border-zinc-800 flex justify-between items-center">
            <h3 class="text-white font-semibold">Tambah Pengeluaran Baru</h3>
            <button data-action="close-modal" data-modal="expense-modal" class="text-gray-400 hover:text-white">
                <i data-lucide="x" class="icon"></i>
            </button>
        </div>
        <div class="p-4">
            <form action="process_expense.php" method="POST" id="expense-form">
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Tanggal Pengeluaran *</label>
                    <input type="date" name="expense_date" value="<?php echo date('Y-m-d'); ?>" class="input" required>
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Kategori *</label>
                    <select name="category" class="input" required id="category-select">
                        <option value="">Pilih Kategori</option>
                        <option value="Bahan Habis Pakai">Bahan Habis Pakai</option>
                        <option value="Listrik">Listrik</option>
                        <option value="Air">Air</option>
                        <option value="Sewa Tempat">Sewa Tempat</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Internet">Internet</option>
                        <option value="Pajak">Pajak</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Deskripsi</label>
                    <textarea name="description" class="input" rows="3" placeholder="Contoh: Pembelian shampoo 3 botol, bayar listrik bulan November, dll"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Jumlah (Rp) *</label>
                    <input type="number" name="amount" id="expense-amount" class="input" placeholder="0" min="0" required>
                    <div id="amount-display" class="text-amber-500 text-sm mt-1 hidden"></div>
                </div>
                
                <div class="mb-6">
                    <label class="text-gray-400 mb-2 block">Metode Pembayaran *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center p-3 rounded-lg border border-zinc-800 hover:border-amber-500 cursor-pointer">
                            <input type="radio" name="payment_method" value="cash" class="mr-2" checked>
                            <div>
                                <div class="text-white">Tunai</div>
                                <div class="text-gray-500 text-xs">Pembayaran cash</div>
                            </div>
                        </label>
                        <label class="flex items-center p-3 rounded-lg border border-zinc-800 hover:border-amber-500 cursor-pointer">
                            <input type="radio" name="payment_method" value="transfer" class="mr-2">
                            <div>
                                <div class="text-white">Transfer</div>
                                <div class="text-gray-500 text-xs">Bank/EWallet</div>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-end gap-2">
                    <button type="button" data-action="close-modal" data-modal="expense-modal" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" class="icon-sm mr-2"></i>
                        Simpan Pengeluaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// JavaScript untuk modal pengeluaran
document.addEventListener('DOMContentLoaded', function() {
    // Tombol untuk membuka modal pengeluaran baru
    document.querySelectorAll('[data-action="new-expense"]').forEach(button => {
        button.addEventListener('click', function() {
            toggleModal('expense-modal', true);
        });
    });
    
    // Format jumlah pengeluaran real-time
    const expenseAmount = document.getElementById('expense-amount');
    const amountDisplay = document.getElementById('amount-display');
    
    if (expenseAmount && amountDisplay) {
        expenseAmount.addEventListener('input', function() {
            const value = parseFloat(this.value) || 0;
            if (value > 0) {
                amountDisplay.textContent = 'Rp ' + value.toLocaleString('id-ID');
                amountDisplay.classList.remove('hidden');
            } else {
                amountDisplay.classList.add('hidden');
            }
        });
    }
    
    // Validasi form pengeluaran
    const expenseForm = document.getElementById('expense-form');
    if (expenseForm) {
        expenseForm.addEventListener('submit', function(e) {
            const amount = parseFloat(this.querySelector('[name="amount"]').value);
            const category = this.querySelector('[name="category"]').value;
            
            if (amount <= 0) {
                e.preventDefault();
                alert('Jumlah pengeluaran harus lebih dari 0');
                return false;
            }
            
            if (!category) {
                e.preventDefault();
                alert('Pilih kategori pengeluaran');
                return false;
            }
            
            const amountFormatted = 'Rp ' + amount.toLocaleString('id-ID');
            const date = this.querySelector('[name="expense_date"]').value;
            const dateFormatted = new Date(date).toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            if (!confirm(`Simpan pengeluaran ini?\n\nTanggal: ${dateFormatted}\nKategori: ${category}\nJumlah: ${amountFormatted}`)) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Reset form ketika modal ditutup
    document.querySelectorAll('[data-action="close-modal"]').forEach(button => {
        button.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal');
            toggleModal(modalId, false);
            
            if (modalId === 'expense-modal' && expenseForm) {
                expenseForm.reset();
                // Set tanggal kembali ke hari ini
                expenseForm.querySelector('[name="expense_date"]').value = '<?php echo date("Y-m-d"); ?>';
                // Set default radio button
                expenseForm.querySelector('[name="payment_method"][value="cash"]').checked = true;
                // Sembunyikan amount display
                if (amountDisplay) {
                    amountDisplay.classList.add('hidden');
                }
            }
        });
    });
    
    // Auto-hide notifications
    setTimeout(() => {
        document.querySelectorAll('.bg-green-900\\/50, .bg-red-900\\/50').forEach(notification => {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                notification.remove();
            }, 500);
        });
    }, 5000);
    
    // Inisialisasi icons
    lucide.createIcons();
});
</script>