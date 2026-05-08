<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
require_once('config.php');
require_once('k.phar');

$data = $db->getAll('SELECT * FROM feedback');
#s($data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Страница отображения данных</title>
    <link href="./assets/css/compiled.css" rel="stylesheet">
    <script src="./assets/js/xlsx.js"></script>

</head>

<body class="bg-gray-100 p-8">
    <div class="container mx-auto">
        <a class="font-medium text-blue-600 md:py-6 dark:text-blue-500" href="./" aria-current="page">Главная</a>
        <div class="flex">
           
            <h1 class="text-2xl font-bold">Данные</h1>
            <button class=" ml-4 bg-blue-500 text-white px-2 py-2 rounded-md" onclick="downloadXLSX()">Скачать</button>
          
        </div>

        <div class="bg-white shadow-md rounded my-4 mt-4">
            <table class="min-w-max w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">ID</th>
                        <th class="py-3 px-6 text-left">Дата создания</th>
                        <th class="py-3 px-6 text-left">Имя</th>
                        <th class="py-3 px-6 text-center">Код НО</th>
                        <th class="py-3 px-6 text-center">Текст</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="text-gray-600 text-sm font-light">
                </tbody>
            </table>
        </div>

    </div>
    <script>
        const data = <?php echo json_encode($data); ?>;
    </script>

    <script>
        // Функция для отображения данных в таблице
        function renderTable() {
            const tableBody = document.getElementById('table-body');
            data.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
            <td class="py-3 px-6 text-left">${row.id}</td>
            <td class="py-3 px-6 text-left">${row.created}</td>
            <td class="py-3 px-6 text-left">${row.name}</td>
            <td class="py-3 px-6 text-center">${row.kno}</td>
            <td class="py-3 px-6 text-center">${row.text}</td>
        `;
                tableBody.appendChild(tr);
            });
        }

        // Функция для скачивания данных в формате xlsx
        function downloadXLSX() {

            // Преобразование данных в формат, понятный библиотеке SheetJS
            const ws_data = data.map(row => [row.id, row.created, row.name, row.kno, row.text]);
            ws_data.unshift(["ID", "Дата создания", "Имя", "KNO", "Текст"]); // добавление заголовков

            // Создание рабочего листа и книги
            const ws = XLSX.utils.aoa_to_sheet(ws_data);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Data");

            // Получение текущей даты и времени
            const now = new Date();
            const dateTimeFormat = new Intl.DateTimeFormat('ru-RU', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const [{
                value: day
            }, , {
                value: month
            }, , {
                value: year
            }, , {
                value: hour
            }, , {
                value: minute
            }, , {
                value: second
            }] = dateTimeFormat.formatToParts(now);
            const formattedDateTime = `${year}${month}${day}_${hour}${minute}${second}`;

            // Сохранение книги в файл
            XLSX.writeFile(wb, `ГИД_ЕНС_${formattedDateTime}.xlsx`);
        }
        // Вызываем функцию для отображения данных при загрузке страницы
        window.onload = renderTable;
    </script>
</body>

</html>