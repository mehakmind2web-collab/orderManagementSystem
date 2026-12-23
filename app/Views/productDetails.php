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
<h1>PRODUCTS</h2>

<table>
    <tr>
<th>S.No.</th>
<th>Product Name</th>
<th>description</th>
<th>category</th>
<th>price</th>
<th>Country of Organisation</th>
<th>Store Name</th>
</tr>



<?php $i=1; ?>
<?php foreach($data as $d):?>
    <tr>
    <td> <?=$i++ ?> </td>
    <td> <?=$d['productName']  ?> </td>
        <td> <?= $d['description']  ?> </td>
    <td> <?= $d['category']  ?> </td>
    <td> <?= $d['price']  ?> </td>
    <td> <?= $d['countryOfOrganisation']  ?> </td>
    <td> <?= $d['storeName']  ?> </td>
</tr>


  <?php endforeach; ?>
</table>






















</body>
</html>