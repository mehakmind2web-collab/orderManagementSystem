// console.log("conected man");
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
document.getElementById('confirm_password')
    .addEventListener('keyup', validateConfirmpassword);





