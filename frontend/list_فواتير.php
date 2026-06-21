<?php
// Session validation
session_start();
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
    <title>فواتير</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-gray-900 py-4">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-lg text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg text-white mr-4"><?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">تسجيل الخروج</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <h1 class="text-3xl text-gray-700 mb-4">فواتير</h1>
        <div class="flex justify-between mb-4">
            <button id="add-new-item" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</button>
            <input id="search" type="search" placeholder="بحث" class="py-2 pl-10 text-sm text-gray-700">
        </div>
        <table id="table" class="w-full table-auto">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">الاسم</th>
                    <th class="px-4 py-2">الوصف</th>
                    <th class="px-4 py-2">العمليات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table data will be populated here -->
            </tbody>
        </table>
    </main>

    <!-- Modal for adding new item -->
    <div id="modal" class="hidden fixed top-0 left-0 z-50 w-full h-full bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-4 w-1/2">
            <h2 class="text-lg text-gray-700 mb-4">إضافة جديد</h2>
            <form id="add-form">
                <input type="text" id="name" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" placeholder="الاسم" class="py-2 pl-10 text-sm text-gray-700 w-full mb-4">
                <input type="text" id="description" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" placeholder="الوصف" class="py-2 pl-10 text-sm text-gray-700 w-full mb-4">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
            </form>
        </div>
    </div>

    <script>
        // Fetch API to get list of records
        fetch('../backend/فواتير.php')
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById('table-body');
                data.forEach(item => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${item.name}</td>
                        <td class="px-4 py-2">${item.description}</td>
                        <td class="px-4 py-2">
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="editItem(${item.id})">تعديل</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteItem(${item.id})">حذف</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });

        // Add new item
        document.getElementById('add-new-item').addEventListener('click', () => {
            document.getElementById('modal').classList.remove('hidden');
        });

        document.getElementById('add-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const description = document.getElementById('description').value;
            fetch('../backend/فواتير.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ name, description })
            })
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('table-body');
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${data.name}</td>
                        <td class="px-4 py-2">${data.description}</td>
                        <td class="px-4 py-2">
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="editItem(${data.id})">تعديل</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteItem(${data.id})">حذف</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                    document.getElementById('modal').classList.add('hidden');
                    document.getElementById('add-form').reset();
                });
        });

        // Edit item
        function editItem(id) {
            fetch(`../backend/فواتير.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modal').classList.remove('hidden');
                    document.getElementById('name').value = data.name;
                    document.getElementById('description').value = data.description;
                    document.getElementById('add-form').addEventListener('submit', (e) => {
                        e.preventDefault();
                        const name = document.getElementById('name').value;
                        const description = document.getElementById('description').value;
                        fetch(`../backend/فواتير.php?id=${id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ name, description })
                        })
                            .then(response => response.json())
                            .then(data => {
                                const tableBody = document.getElementById('table-body');
                                const rows = tableBody.children;
                                for (let i = 0; i < rows.length; i++) {
                                    if (rows[i].children[2].children[0].getAttribute('onclick').includes(`editItem(${id})`)) {
                                        rows[i].children[0].textContent = data.name;
                                        rows[i].children[1].textContent = data.description;
                                        break;
                                    }
                                }
                                document.getElementById('modal').classList.add('hidden');
                                document.getElementById('add-form').reset();
                            });
                    });
                });
        }

        // Delete item
        function deleteItem(id) {
            fetch(`../backend/فواتير.php?id=${id}`, {
                method: 'DELETE'
            })
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('table-body');
                    const rows = tableBody.children;
                    for (let i = 0; i < rows.length; i++) {
                        if (rows[i].children[2].children[0].getAttribute('onclick').includes(`editItem(${id})`)) {
                            rows[i].remove();
                            break;
                        }
                    }
                });
        }

        // Search bar
        document.getElementById('search').addEventListener('input', () => {
            const searchValue = document.getElementById('search').value.toLowerCase();
            const rows = document.getElementById('table-body').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const name = row.children[0].textContent.toLowerCase();
                const description = row.children[1].textContent.toLowerCase();
                if (name.includes(searchValue) || description.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>