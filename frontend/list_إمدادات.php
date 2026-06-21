**list_إمدادات.php**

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
    <title>إمدادات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Arabic font support */
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&display=swap');
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4">
        <header class="bg-gray-800 text-white p-4 flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="document.location='logout.php'">تسجيل الخروج</button>
            </div>
        </header>
        <main class="bg-gray-100 p-4">
            <h1 class="text-3xl font-bold mb-4">إمدادات</h1>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="openModal()">إضافة جديد</button>
                <input type="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="بحث" id="search" oninput="filterData()">
            </div>
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr>
                        <th class="border border-gray-400 p-2">الاسم</th>
                        <th class="border border-gray-400 p-2">الوصف</th>
                        <th class="border border-gray-400 p-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="data">
                    <?php
                    // Fetch data from backend
                    $data = json_decode(file_get_contents('../backend/إمدادات.php'), true);
                    foreach ($data as $item) {
                        ?>
                        <tr>
                            <td class="border border-gray-400 p-2"><?= $item['name'] ?></td>
                            <td class="border border-gray-400 p-2"><?= $item['description'] ?></td>
                            <td class="border border-gray-400 p-2 flex justify-between items-center">
                                <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" onclick="editItem(<?= $item['id'] ?>)">تعديل</button>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteItem(<?= $item['id'] ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 z-10 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true"></span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">إضافة جديد</h3>
                            <form id="form" class="mt-2">
                                <div class="mb-4">
                                    <label for="name" class="block text-sm font-medium text-gray-700">الاسم</label>
                                    <input type="text" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" id="name" placeholder="الاسم" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                                </div>
                                <div class="mb-4">
                                    <label for="description" class="block text-sm font-medium text-gray-700">الوصف</label>
                                    <textarea class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" id="description" placeholder="الوصف" required></textarea>
                                </div>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto" onclick="closeModal()">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Open modal
        function openModal() {
            document.getElementById('modal').style.display = 'block';
        }

        // Close modal
        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }

        // Filter data
        function filterData() {
            const search = document.getElementById('search').value;
            const data = document.getElementById('data');
            const rows = data.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const name = row.cells[0].textContent;
                const description = row.cells[1].textContent;
                if (name.includes(search) || description.includes(search)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        // Edit item
        function editItem(id) {
            openModal();
            const form = document.getElementById('form');
            const nameInput = form.elements['name'];
            const descriptionInput = form.elements['description'];
            fetch(`../backend/إمدادات.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    nameInput.value = data.name;
                    descriptionInput.value = data.description;
                });
        }

        // Delete item
        function deleteItem(id) {
            if (confirm('هل أنت متأكد من حذف هذا العنصر؟')) {
                fetch(`../backend/إمدادات.php?id=${id}&action=delete`, { method: 'DELETE' })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('تم حذف العنصر بنجاح');
                            location.reload();
                        } else {
                            alert('حدث خطأ أثناء حذف العنصر');
                        }
                    });
            }
        }

        // Add new item
        document.getElementById('form').addEventListener('submit', event => {
            event.preventDefault();
            const formData = new FormData(event.target);
            fetch('../backend/إمدادات.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم إضافة العنصر بنجاح');
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء إضافة العنصر');
                    }
                });
            closeModal();
        });
    </script>
</body>
</html>


**backend/إمدادات.php**

<?php
// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get data from database
$data = array();
if (isset($_GET['id'])) {
    // Edit item
    $id = $_GET['id'];
    $item = array();
    // Fetch