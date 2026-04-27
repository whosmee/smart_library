<?php
session_start();
include '../../config/database.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        header("Location: ../dashboard/");
    } else {
        $error = "Email atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - SmartLibrary</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-600 to-blue-800 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-2xl w-96">
        <h2 class="text-2xl font-bold text-center mb-2 text-slate-800">SmartLibrary</h2>
        <p class="text-center text-slate-500 mb-6 text-sm">SMK PGRI 1 Surabaya</p>
        
        <?php if(isset($error)) echo "<div class='bg-red-100 text-red-700 p-3 rounded mb-4 text-sm'>$error</div>"; ?>
        
        <form method="POST">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full p-2 border rounded mb-3 focus:ring-2 focus:ring-blue-500 outline-none" required>
            
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" class="w-full p-2 border rounded mb-4 focus:ring-2 focus:ring-blue-500 outline-none" required>
            
            <button type="submit" name="login" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700 font-medium transition">Masuk</button>
        </form>
        <div class="mt-6 text-xs text-center text-slate-400 bg-slate-50 p-2 rounded">
            <p>Demo Admin: admin@smkpgri1.sch.id / admin123</p>
            <p>Demo Siswa: siswa@smkpgri1.sch.id / siswa123</p>
        </div>
    </div>
</body>
</html>