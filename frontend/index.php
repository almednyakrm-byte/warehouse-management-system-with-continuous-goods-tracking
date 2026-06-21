<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مستودعات مع تتبع متواصل للبضائع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            font-family: Arial, sans-serif;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-indigo-800">
        <h1 class="text-3xl text-white">نظام إدارة مستودعات مع تتبع متواصل للبضائع</h1>
        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-indigo-800">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white">مرحباً <?= $_SESSION['username'] ?></h2>
            <div class="flex justify-between items-center p-4">
                <div class="w-1/2">
                    <h3 class="text-lg text-white">إحصائيات</h3>
                    <div class="stats-grid">
                        <div class="stat">
                            <div class="stat-title text-lg text-white">مستودعات</div>
                            <div class="stat-value text-3xl text-white" id="warehouses-count">0</div>
                        </div>
                        <div class="stat">
                            <div class="stat-title text-lg text-white">بضائع</div>
                            <div class="stat-value text-3xl text-white" id="products-count">0</div>
                        </div>
                        <div class="stat">
                            <div class="stat-title text-lg text-white">فواتير</div>
                            <div class="stat-value text-3xl text-white" id="invoices-count">0</div>
                        </div>
                        <div class="stat">
                            <div class="stat-title text-lg text-white">إمدادات</div>
                            <div class="stat-value text-3xl text-white" id="supplies-count">0</div>
                        </div>
                    </div>
                </div>
                <div class="w-1/2">
                    <h3 class="text-lg text-white">روابط سريعة</h3>
                    <ul class="list-none p-0 m-0">
                        <li class="py-2"><a href="warehouses.php" class="text-lg text-white hover:text-indigo-400">مستودعات</a></li>
                        <li class="py-2"><a href="products.php" class="text-lg text-white hover:text-indigo-400">بضائع</a></li>
                        <li class="py-2"><a href="invoices.php" class="text-lg text-white hover:text-indigo-400">فواتير</a></li>
                        <li class="py-2"><a href="supplies.php" class="text-lg text-white hover:text-indigo-400">إمدادات</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('api/stats')
            .then(response => {
                document.getElementById('warehouses-count').textContent = response.data.warehouses_count;
                document.getElementById('products-count').textContent = response.data.products_count;
                document.getElementById('invoices-count').textContent = response.data.invoices_count;
                document.getElementById('supplies-count').textContent = response.data.supplies_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: Replace `api/stats` with the actual API endpoint that returns the stats data. Also, make sure to create the necessary backend files to handle the API requests and return the stats data in the expected format.