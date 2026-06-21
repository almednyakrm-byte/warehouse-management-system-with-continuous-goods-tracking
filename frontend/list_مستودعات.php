**list_مستودعات.php**

<?php
// Session validation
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
    <title>مستودعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Arabic font support */
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&display=swap');
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username']; ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="document.location='logout.php'">تسجيل الخروج</button>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">مستودعات</h1>
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="openSlideOver()">إضافة مستودع جديد</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="بحث...">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 p-2">اسم المستودع</th>
                    <th class="border border-gray-400 p-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>

    <!-- Slide-over for adding new item -->
    <div id="slide-over" class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-md p-4 w-full max-w-md">
                <h2 class="text-lg font-bold mb-4">إضافة مستودع جديد</h2>
                <form id="add-form">
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-bold mb-2">اسم المستودع:</label>
                        <input type="text" id="name" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="اسم المستودع" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                    </div>
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="addRecord()">إضافة</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fetch-retry@3.2.1/dist/fetch-retry.min.js"></script>
    <script>
        // Function to open slide-over
        function openSlideOver() {
            document.getElementById('slide-over').classList.add('fixed');
        }

        // Function to close slide-over
        function closeSlideOver() {
            document.getElementById('slide-over').classList.remove('fixed');
        }

        // Function to search records
        function searchRecords() {
            const searchValue = document.getElementById('search').value;
            fetch('../backend/مستودعات.php?search=' + searchValue)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.name}</td>
                            <td>
                                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2" onclick="editRecord(${record.id})">تعديل</button>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        // Function to add new record
        function addRecord() {
            const formData = new FormData(document.getElementById('add-form'));
            fetch('../backend/مستودعات.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeSlideOver();
                        searchRecords();
                    } else {
                        alert(data.message);
                    }
                });
        }

        // Function to edit record
        function editRecord(id) {
            fetch('../backend/مستودعات.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    const nameInput = document.getElementById('name');
                    nameInput.value = data.name;
                    nameInput.pattern = '[A-Za-z\u0600-\u06FF0-9\s]+';
                    document.getElementById('add-form').action = '../backend/مستودعات.php?id=' + id;
                    document.getElementById('add-form').method = 'PUT';
                    document.getElementById('add-form').onsubmit = function() {
                        return false;
                    };
                    document.getElementById('add-form').onreset = function() {
                        closeSlideOver();
                        searchRecords();
                    };
                });
            openSlideOver();
        }

        // Function to delete record
        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا المستودع؟')) {
                fetch('../backend/مستودعات.php?id=' + id, {
                    method: 'DELETE'
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            searchRecords();
                        } else {
                            alert(data.message);
                        }
                    });
            }
        }

        // Load initial records
        fetch('../backend/مستودعات.php')
            .then(response => response.json())
            .then(data => {
                const records = document.getElementById('records');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.name}</td>
                        <td>
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2" onclick="editRecord(${record.id})">تعديل</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    records.appendChild(row);
                });
            });
    </script>
</body>
</html>

**مستودعات.php (backend file)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Search records
if (isset($_GET['search'])) {
    $searchValue = $_GET['search'];
    $query = "SELECT * FROM مستودعات WHERE name LIKE '%$searchValue%'";
} else {
    $query = "SELECT * FROM مستودعات";
}

// Execute query
$result = $conn->query($query);

// Fetch records
$records = array();
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

// Output records
echo json_encode($records);

// Add new record
if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $query = "INSERT INTO مستودعات (name) VALUES ('$name')";
    $conn->query($query);
    echo json_encode(array('success' => true));
} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM مستودعات WHERE id = '$id'";
    $result = $conn->query($query);
    $record = $result->fetch_assoc();
    echo json_encode($record);
} elseif (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {