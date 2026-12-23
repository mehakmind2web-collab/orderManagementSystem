<!DOCTYPE html>
<html lang="en">
<head>

<style>
    h1 {
    color: #35E6A8;
    text-align: center;
    margin-bottom: 20px;
    }
    body {
        font-family: Arial, sans-serif;
        background-color: black;
        margin: 0;
        padding: 30px 15px;
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: center;
    }

    form {
        background-color: white;
        padding: 25px;
        width: 350px;
        border-top: 5px solid #35E6A8;
        border-radius: 12px;
    }

    label {
        display: block;
        margin-top: 12px;
        font-weight: bold;
    }

    input, select {
        box-sizing: border-box;
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        background-color: #171717;
        color: white;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    input::placeholder {
        color: #ccc;
    }

    button {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        background-color: #35E6A8;
        color: black;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 > Add Product <h2>
<form id=addProducts method="post" action="addProduct">

<label for="productName"> Product Name</label>
<input id="productName" name="productName" placeholder ="enter Product Name">

<label for="description"> Description</label>
<input id="description" name="description" placeholder ="enter Product description">

<label for="category"> Category</label>
<select id="category" name="category" >
    <option value="">Select a category</option>
    <option value="Electronics">Electronics</option>
    <option value="Clothing">Clothing</option>
    <option value="Footwear">Footwear</option>
    <option value="Grocery">Grocery</option>
    <option value="Home & Kitchen">Home & Kitchen</option>
    <option value="Beauty & Personal Care">Beauty & Personal Care</option>
    <option value="Sports & Fitness">Sports & Fitness</option>
    <option value="Books & Stationery">Books & Stationery</option></select>

<label for="price"> Price</label>
<input id="price" name="price" placeholder ="enter price">


<label for="countryOfOrganisation"> country of organisation</label>
<input id="countryOfOrganisation" name="countryOfOrganisation" placeholder ="enter country">


<!-- <label for="storeNAme"> country of organisation</label>
<input id="country" name="country" placeholder ="enter country"> -->

<label for="storeName">Select Store</label>
<select id="storeName" name="storeName">
 <?php foreach($data as $d): ?>
<option value="<?= esc($d['id']) ?>">
    <?= esc($d['storeName']) ?>
</option>
  <?php endforeach; ?>

</select>



<button> SUBMIT </button>
</form>





</body>
</html>