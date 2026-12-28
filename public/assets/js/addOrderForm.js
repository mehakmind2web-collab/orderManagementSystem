

function calculatePrice(event){
let quantity=document.getElementById('quantity').value;

let selectedOption = product.querySelector('option:checked');
let price = selectedOption.dataset.price;

let unitPrice = document.querySelector('.price');
unitPrice.value = price;


let subTotal = document.querySelector('.subtotal');
subTotal.value=price*quantity;

// console.log(price*quantity);
}







let product=document.getElementById('product');
product.addEventListener('change',calculatePrice);


let quantity = document.getElementById('quantity');
// quantity.addEventListener('input', calculatePrice);
quantity.addEventListener('change', calculatePrice);

