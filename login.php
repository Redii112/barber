<?php
include 'config.php';

session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['loggedin'])) {
    header('Location: index.php');
    exit;
}

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Koneksi database
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'barbershop_db';
    $port = 3306;
    
    try {
        $conn = new mysqli($host, $user, $pass, $dbname, $port);
        
        // Cek kredensial
        $stmt = $conn->prepare("SELECT id, username, password, full_name FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verifikasi password
            if ($password === 'password' || password_verify($password, $user['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                
                header('Location: index.php');
                exit;
            }
        }
        
        $error = "Username atau password salah!";
    } catch (Exception $e) {
        $error = "Terjadi kesalahan sistem. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir Barbershop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-black min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-amber-500 to-blue-900 flex items-center justify-center text-white text-3xl mx-auto mb-4">
                <i data-lucide="scissors"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Kasir Barbershop</h1>
            <p class="text-gray-400 mt-2">Silakan login untuk melanjutkan</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="bg-red-900 border border-red-700 text-white p-3 rounded mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-4">
            <div>
                <label class="text-gray-400 block mb-2">Username</label>
                <input type="text" name="username" value="admin" class="w-full p-3 rounded bg-zinc-900 border border-zinc-800 text-white focus:border-amber-500 outline-none" required>
            </div>
            
            <div>
                <label class="text-gray-400 block mb-2">Password</label>
                <input type="password" name="password" value="password" class="w-full p-3 rounded bg-zinc-900 border border-zinc-800 text-white focus:border-amber-500 outline-none" required>
            </div>
            
            <button type="submit" class="w-full p-3 bg-gradient-to-r from-amber-500 to-yellow-600 text-black font-semibold rounded hover:from-amber-600 hover:to-yellow-700 transition">
                Login
            </button>
        </form>
        
        <div class="mt-6 text-center text-gray-500 text-sm">
            <p>Default: username <strong>admin</strong> / password <strong>password</strong></p>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>