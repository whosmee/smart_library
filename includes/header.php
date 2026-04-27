<?php
// FIX PATH: Menggunakan __DIR__ agar path selalu akurat dari folder manapun
require_once __DIR__ . '/../config/database.php'; 

// Cek session agar tidak error jika belum login
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartLibrary - SMK PGRI 1</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#2563EB', secondary: '#10B981', dark: '#1E293B' },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        .fade-in { animation: fadeIn 0.4s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        /* Sidebar Active State */
        .sidebar-link.active { background-color: rgba(255, 255, 255, 0.1); border-right: 4px solid #10B981; color: #10B981; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">
    
    <!-- Mobile Header -->
    <header class="md:hidden bg-white shadow-sm fixed top-0 left-0 w-full z-10 flex items-center justify-between px-4 h-16">
        <button id="menu-btn" class="text-slate-600 hover:text-primary"><i class="fas fa-bars text-xl"></i></button>
        <span class="font-bold text-lg text-dark">SmartLibrary</span>
        <div class="w-8"></div>
    </header>

    <div class="flex min-h-screen pt-16 md:pt-0">
        <!-- Panggil Sidebar dengan path absolut -->
        <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="flex-1 md:ml-64 p-4 md:p-8 min-h-screen">
            <!-- Toast Container -->
            <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2"></div>