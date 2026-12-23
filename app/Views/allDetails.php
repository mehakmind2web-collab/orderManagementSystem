<?php?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<table>
    <tr>
<th>firstName</th>
<th>lastName</th>
<th>phone_number</th>
<th>user_type</th>
<th>email</th>
<th>user_password</th>
</tr>
<?php
foreach($data as $d):?>
    <tr>
    <td> <?=$d['firstName']  ?> </td>
        <td> <?= $d['lastName']  ?> </td>
    <td> <?= $d['phone_number']  ?> </td>
    <td> <?= $d['user_type']  ?> </td>
    <td> <?= $d['email']  ?> </td>
    <td> <?= $d['user_password']  ?> </td>
</tr>


  <?php endforeach; ?>


</table>
    
</body>
</html>