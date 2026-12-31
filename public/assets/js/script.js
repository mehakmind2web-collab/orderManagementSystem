const namePattern = /^[A-Za-z]+(?:[ '-][A-Za-z]+)*$/;
const indianPhoneRegex = /^[6-9]\d{9}$/;
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;



function validateFirstName(event){
    let firstName=document.getElementById('firstName').value;
    let fNameError=document.getElementById('fNameError');

fNameError.textContent = ""; 



    if(firstName.trim()==""){

            fNameError.textContent="please enter First Name";
            event.preventDefault();

    }


if(firstName.length<2){
            fNameError.textContent="Name can never be too short ";
            event.preventDefault();

    }


if(firstName.length>15){
            fNameError.textContent="Name can never be too Loong ";
            event.preventDefault();

    }
if(!namePattern.test(firstName) ){
         fNameError.textContent="please enter a valid name ";
            event.preventDefault();
}


}



function validatelastName(event){
    let lastName=document.getElementById('lastName').value;
    let lNameError=document.getElementById('lNameError');
    lNameError.textContent = ""; 

    if(lastName.trim()==""){

            lNameError.textContent="please enter last Name";
            event.preventDefault();

    }


if(lastName.length<2){
            lNameError.textContent="Name can never be too short ";
            event.preventDefault();

    }


if(lastName.length>15){
            lNameError.textContent="Name can never be too Loong ";
            event.preventDefault();

    }
if(!namePattern.test(lastName)){
         lNameError.textContent="please enter a valid last name ";
            event.preventDefault();
}


}


function validatePhoneNumber(event){
    let phone_number=document.getElementById('phone_number').value;
    let phoneNumberError=document.getElementById('phoneNumberError');
    phoneNumberError.textContent = ""; 

    if(phone_number.trim()==""){

            phoneNumberError.textContent="please enter phone number";
            event.preventDefault();

    }


if(phone_number.length!=10){
            phoneNumberError.textContent="please enter valid phone number ";
            event.preventDefault();

    }



if(!indianPhoneRegex.test(phone_number)){
         phoneNumberError.textContent="please enter a valid  phone number  ";
            event.preventDefault();
}

}


function validateEmail(event){
    let email=document.getElementById('email').value;
    let emailError=document.getElementById('emailError');
    emailError.textContent = ""; 

if(email.trim()==""){

            emailError.textContent="please enter email ";
            event.preventDefault();

}



if(!emailRegex.test(email)){
         emailError.textContent="please enter a valid email ";
            event.preventDefault();
}
}

function validatePassword(event){


    let user_password=document.getElementById('user_password').value;
    let passwordError=document.getElementById('passwordError');
    passwordError.textContent = ""; 

    if(user_password.trim()==""){

            passwordError.textContent="please enter password ";
            event.preventDefault();

    }
}

function validateUserType(event){

    let user_type=document.querySelector('input[name="user_type"]:checked');
    let userTypeError=document.getElementById('userTypeError');
    userTypeError.textContent = ""; 

  if (user_type === null) {
        userTypeError.textContent = "Please select one option ";
        event.preventDefault();
    }

}
function validateDob(event){

    let dob=document.getElementById('dob').value;
    let dobError=document.getElementById('dobError');
    dobError.textContent = ""; 

    if (dob.trim() === "") {
    dobError.textContent = "Please enter your date of birth";
    event.preventDefault();
    return;
    }
    let today = new Date();
    today.setHours(0, 0, 0, 0); //so that we can compare with dates only 

    let selectedDob = new Date(dob + "T00:00:00"); //convertes user input into js date object

    if (selectedDob > today) {
        dobError.textContent = "Date of birth cannot be in the future";
        event.preventDefault();
        return;
    }
let age = today.getFullYear() - selectedDob.getFullYear();

let monthDiff = today.getMonth() - selectedDob.getMonth();

if (monthDiff < 0 ||
    (monthDiff === 0 && today.getDate() < selectedDob.getDate())) {
    age--;
}
// The age-- prevents someone who hasn't turned 18 yet
if (age < 18) {
    dobError.textContent = "You must be at least 18 years old";
    event.preventDefault();
    return;
}
}

function validateHouseNumber(event){


    let houseNumber=document.getElementById('houseNumber').value;
    let houseError=document.getElementById('houseError');
    houseError.textContent = ""; 

    if(houseNumber.trim()==""){

            houseError.textContent="please enter House Number ";
            event.preventDefault();

    }


}


function validatelandmark(event){


    let landmark=document.getElementById('landmark').value;
    let landmarkError=document.getElementById('landmarkError');
    landmarkError.textContent = ""; 

    if(landmark.trim()==""){

            landmarkError.textContent="please enter Landmark  ";
            event.preventDefault();

    }


}

function validatecity(event){
    let city=document.getElementById('city').value;
    let cityError=document.getElementById('cityError');
    cityError.textContent = ""; 

    if(city.trim()==""){

            cityError.textContent="please enter City  ";
            event.preventDefault();

    }
}


function validatepincode(event){
    let pincode=document.getElementById('pincode').value;
    let pincodeError=document.getElementById('pincodeError');
    pincodeError.textContent = ""; 

    if(pincode.trim()==""){

            pincodeError.textContent="please enter pincode  ";
            event.preventDefault();

    }
}

function validatepassword(event){
    let user_password=document.getElementById('user_password').value;
    let passwordError=document.getElementById('passwordError');
    passwordError.textContent = ""; 

    if(user_password.trim()==""){

            passwordError.textContent="please enter password  ";
            event.preventDefault();

    }
}

function validateConfirmpassword(event){
    let confirm_password=document.getElementById('confirm_password').value;
    let user_password=document.getElementById('user_password').value;

    let confirmpasswordError=document.getElementById('confirmpasswordError');
    confirmpasswordError.textContent = ""; 

    if(confirm_password.trim()==""){

            confirmpasswordError.textContent="please enter password  ";
            // event.preventDefault();

    }
    else if(user_password!==confirm_password){
        confirmpasswordError.textContent=" Enter  same password  ";
            // event.preventDefault();
    }
    else {
        confirmpasswordError.textContent="";

    }
}





let signUp=document.getElementById('signUp');
if (signUp) {

signUp.addEventListener("submit",validateFirstName);
signUp.addEventListener("submit",validatelastName);
signUp.addEventListener("submit",validatePhoneNumber);
signUp.addEventListener("submit",validateEmail);
signUp.addEventListener("submit",validatePassword);
signUp.addEventListener("submit",validateUserType);
signUp.addEventListener("submit",validateDob);
signUp.addEventListener("submit",validateHouseNumber);
signUp.addEventListener("submit",validatelandmark);
signUp.addEventListener("submit",validatecity);
signUp.addEventListener("submit",validatepincode);
signUp.addEventListener("submit",validatepassword);
// signUp.addEventListener("keyUp",validateConfirmpassword);
signUp.addEventListener("submit", validateConfirmpassword);
document.getElementById('confirm_password').addEventListener('keyup', validateConfirmpassword);

}

function calculatePrice(event){


    let row = event.target.closest('.product-row');
    let product = row.querySelector('.product');
    let allProducts = productContainer.querySelectorAll('.product');

    for (let i = 0; i < allProducts.length; i++) {

        if (allProducts[i] != product && allProducts[i].value == product.value) {

            alert('Product already added. Increase its quantity.');

                product.value = '';            
                return;
        }
    }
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


    }
    totalAmount.value=total;

}


let productContainer = document.getElementById('product-container');
let addProduct = document.getElementById('addProduct');
let totalAmount=document.getElementById('totalAmount');


if (productContainer && addProduct && totalAmount) {

    productContainer.addEventListener('input', calculatePrice);

    addProduct.addEventListener('click', addMoreProducts);

    productContainer.addEventListener('click', removeProduct);

}




let modal = document.getElementById('orderDetailsModal');
let viewButtons = document.querySelectorAll('.view-details-btn');
let closeButtons = document.querySelectorAll('.close-modal');



viewButtons.forEach(function(button) {

    button.addEventListener('click', function() {

        let orderId = button.dataset.orderId;

        let url = document.querySelector('meta[name="order-details-url"]').content;
            // Sends a request to the specified URL.
        fetch(url, {
            method: 'POST',
            body: new URLSearchParams({ orderId: orderId })
        })
        .then(response => response.json())
        .then(data => {
           
            if (data.status == false) {
                alert(data.message);
                return;
            }

            if (data.data.length == 0) {
                alert('Order details not found');
                return;
            }
            let orderNumber = document.getElementById('modalOrderNumber');
            orderNumber.textContent = data.data[0].order_number;
            let totalAmount = document.getElementById('modalTotalAmount');
            totalAmount.textContent = data.data[0].amount;
            let productList = document.getElementById('modalProductList');
            productList.innerHTML = '';
            data.data.forEach(function(product) {

                let row = document.createElement('tr');

                let sku = document.createElement('td');
                sku.textContent = product.sku;

                let name = document.createElement('td');
                name.textContent = product.productName;

                let quantity = document.createElement('td');
                quantity.textContent = product.quantity;

                let price = document.createElement('td');
                price.textContent = product.price;

                let subtotal = document.createElement('td');
                subtotal.textContent = product.subtotal;

                row.appendChild(sku);
                row.appendChild(name);
                row.appendChild(quantity);
                row.appendChild(price);
                row.appendChild(subtotal);

                productList.appendChild(row);

            });
            modal.style.display = 'flex';

        });

    });

});

closeButtons.forEach(function(button) {
    button.addEventListener('click', function() {
        modal.style.display = 'none';
    });
});


