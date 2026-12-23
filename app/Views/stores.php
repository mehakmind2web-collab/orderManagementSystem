<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        h1{
            text-align:center;
            color:white;
        }
    body {
        font-family: Arial, sans-serif;
        background-color: black;
        margin: 0;
        padding: 40px;
    }

    table {
        width: 80%;
        margin: auto;
        border-collapse: collapse;
        background-color: white;
    }

    th, td {
        padding: 12px;
        text-align: center;
        border: 1px solid #ccc;
    }

    th {
        background-color: #35E6A8;
        color: black;
    }

    tr:hover {
        background-color: #f2f2f2;
    }
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <h1>STORES</h2>
    <table >

        <thead>
            <tr>
                <th>S.No.</th>
                <th>Store Name</th>
                <th>Domain</th>
                <th>Country</th>
            </tr>
        </thead>

        <tbody>
            <?php $i=1; ?>
            <?php foreach ($data as $d): ?>
                <tr>
                    <td><?=$i++ ?></td>
                    <td><?= esc($d['storeName']) ?></td>
                    <td><?= esc($d['domain']) ?></td>
                    <td><?= esc($d['country']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

</body>
</html>