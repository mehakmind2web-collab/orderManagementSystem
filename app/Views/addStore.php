<!DOCTYPE html>
<html lang="en">
<head>
    <style>
    body {
    font-family: Arial, sans-serif;
    background-color: black;
    margin: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

h2 {
    color: #35E6A8;
    text-align: center;
}

form {
    background-color: white;
    padding: 30px;
    width: 350px;
    border-radius: 15px;
}

label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
}

input {
    width: 100%;
    height: 35px;
    box-sizing: border-box;
    margin-top: 5px;
    background-color: #171717;
    color: white;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 12px;
    background-color: #35E6A8;
    color: white;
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
    
<form id=formAddStore method="post" action='addStores'>

<label for="storeName">Store Name</label>

<input type= "text" id="storeName" name="storeName" placeholder="enter store name">   
<br>
<br>

<label for="country">country Name</label>
<input type= "text" id="country" name="country" placeholder="enter country name" > 
<br>
<br>

<label for="domain">Domain Of Store </label>
<input type="url" id="domain" name="domain" placeholder="enter domain of store">
<br>
<br>


<button>SUBMIT</button>


</form>






</body>

</html>