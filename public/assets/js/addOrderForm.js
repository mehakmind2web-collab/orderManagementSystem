

function calculatePrice(event){


let row = event.target.closest('.product-row');
    let product = row.querySelector('.product');
let quantity = row.querySelector('.quantity');
     let price = row.querySelector('.price');
    let subtotal = row.querySelector('.subtotal');
     let selectedOption = product.options[product.selectedIndex];


    let unitPrice = selectedOption.dataset.price|| 0;

    
    price.value =unitPrice

    subtotal.value =price.value *quantity.value;
    calculateTotal();


}
function addMoreProducts(event){

    
    let row = productContainer.querySelector('.product-row');
    let newRow = row.cloneNode(true);

    newRow.querySelector('.quantity').value = 1;


    newRow.querySelector('.product').selectedIndex = 0;
newRow.querySelector('.price').value = '';
newRow.querySelector('.subtotal').value = '';
    productContainer.appendChild(newRow);
    calculateTotal();

}


function removeProduct(event) {

    if (event.target.classList.contains('remove-product')) {

        let rowCount = productContainer.querySelectorAll('.product-row').length;

        if (rowCount > 1) {
            let row = event.target.closest('.product-row');
            productContainer.removeChild(row);
            calculateTotal();
        }

    }

}
function calculateTotal() {

    let total = 0;
    let subtotals = productContainer.querySelectorAll('.subtotal');



    for (let i = 0; i < subtotals.length; i++) {

    total = total + Number(subtotals[i].value);
        // total = total + subtotals[i].value;


    }
    totalAmount.value=total;

}
let productContainer = document.getElementById('product-container');
productContainer.addEventListener('input', calculatePrice);

let addProduct = document.getElementById('addProduct');
addProduct.addEventListener('click', addMoreProducts);

productContainer.addEventListener('click', removeProduct);

let totalAmount=document.getElementById('totalAmount');

// calculateTotal();