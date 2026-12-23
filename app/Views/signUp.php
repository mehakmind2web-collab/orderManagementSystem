<!-- 


<!DOCTYPE html>
<html lang="en">
<head>

<style>

 
    /* * {
        box-sizing: border-box;
    }*/

 @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background-color: #0b0f14;
    color: #f5f7fa;
    margin: 0;
    min-height: 100vh;
}
select {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 15px;
    background-color: #0b0f14;
    color: white;
    border: 1px solid #2a323d;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
}
    
  form {
    background-color: #151b23;
    padding: 30px;
    width: 100%;
    border-radius: 12px;
    border: 1px solid #2a323d;
    display: flex;
flex-direction: column;
gap: 4px;
}
label {
    display: block;
    color: #e5e7eb;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 5px;
}
/*
    h1 {
        text-align: center;
        color: #1e3a8a;
    }

    label {
        display: inline-block;
        margin-top: 12px;
        font-weight: bold;
    }

    input:not([type="radio"]) {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    input:focus {
        outline: none;
        border-color: #2563eb;
    }

    input[type="radio"] {
        margin: 12px 5px;
    }
*/
    button {
    width: 100%;
    padding: 12px;
    background-color: #35E6A8;
    color: #0b0f14;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}


button:hover {
    background-color: #2bc991;
    transform: translateY(-2px);
}
       /* 

    button:hover {
        background-color: #1e40af;
    }
   

    body {
    background-color: #000000;
    color: #ffffff;
}



h1 {
    color: #35E6A8;
}
*/
/* label {
    color: #ffffff;
} */

/* input:not([type="radio"]) {
    background-color: #171717;
    color: #ffffff;
 
} */

input:not([type="radio"]) {
        width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 15px;
    background-color: #0b0f14;
    color: white;
    border: 1px solid #2a323d;
    border-radius: 8px;
    font-size: 14px;
}

input[type="radio"] {
    width: auto;
    margin: 0 8px 0 0;
    accent-color: #35E6A8;
}
input::placeholder {
    color: #9ca3af;
    font-size: 14px;
}

input:focus {
    outline: none;
    border-color: #35E6A8;
    box-shadow: 0 0 5px rgba(53, 230, 168, 0.3);
}
input:-webkit-autofill {
    -webkit-box-shadow: 0 0 0 1000px #0b0f14 inset;
    -webkit-text-fill-color: white;
}
input[type="date"] {
    color-scheme: dark;
}
input::placeholder {
    color: white;
}
/*
input:focus {
    border-color: #35E6A8;
}

button {
    background-color: #35E6A8;
    color: #000000;
}

button:hover {
    background-color: #20C98E;
}
    */
.signup-container {
    width: 90%;
    max-width: 950px;
    margin: 40px auto;
    padding: 0 15px;
}
    input:not([type="radio"]) {
    width: 100%;
    height: 35px;
    padding: 8px;
    margin-top: 5px;
        margin-bottom: 5px;

}
/* form {
    background-color: #151515;
} */

    .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.form-row > div {
    min-width: 0;
}
.role-options {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 40px;
      margin-top: 6px;
    padding: 8px 12px;
    background-color: #0b0f14;
    border: 1px solid #2a323d;
    border-radius: 8px;
}
.role-options label {
    display: flex;
    align-items: center;
    margin: 0;
    cursor: pointer;
}
.form-row .error:empty {
    display: none;
}
.form-row button {
    margin-top: 27px;
}
 h1 {
    color: #35E6A8;
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 25px;
}
select:focus {
    outline: none;
    border-color: #35E6A8;
    box-shadow: 0 0 5px rgba(53, 230, 168, 0.3);
}
select option {
    background-color: #151b23;
    color: white;
}
/* form {
    width: 100%;
    display: flex;
flex-direction: column;
}  */
span{
    color:red;
}
.error {
    display: block;
    color: #ff6b6b;
    font-size: 13px;
    margin: 0;
}
.success {
    color: #35E6A8;
    background-color: #123329;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
    margin-bottom: 15px;
}
.alert-error {
    color: #ff6b6b;
    background-color: #3b1d22;
    border: 1px solid #ff6b6b;
    padding: 12px;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
    margin-bottom: 15px;
}
a {
    color: #35E6A8;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
.login-link {
    text-align: center;
    margin-top: 20px;
    color: #e5e7eb;
    font-size: 14px;
}
* {
    box-sizing:border-box;
}


@media (max-width: 600px) {
    .signup-container {
        width: 95%;
        margin: 20px auto;
    }

    form {
        padding: 20px;
    }

    h1 {
        font-size: 24px;
    }
    .form-row {
    grid-template-columns: 1fr;
    gap: 0;
}
}
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="signup-container">

    <h1> SIGN UP  FORM </h1>

<form id="signUp" action="<?= base_url('signUp') ?>" method="post">



<div class="form-row">
    <div>
<label for="firstName">First Name</label>
<input type = "text" name="firstName" id= "firstName" placeholder="enter your First Name" > 
<span  class="error" id=fNameError></span> 
 </div>

    <div>


<label for="lastName">LastName </label>
<input  type = "text" name="lastName" id= "lastName" placeholder="enter your last Name" > 
<span  class="error" id=lNameError></span> 

   </div>
</div>





<div class="form-row">
    <div>

<label for="phone_number">Phone Number</label>
<input type = "tel" name="phone_number" id= "phone_number" placeholder="enter your Phone Number" > 
<span  class="error"id=phoneNumberError></span> 

</div>

    <div>
 
1 Client
  2 Admin
<div class="role-options">
    <label>
        <input type="radio" name="user_type" value="1"> Client
    </label>

    <label>
        <input type="radio" name="user_type" value="2"> Admin
    </label>
</div>



<div class="form-row">
    <div>

<label for="dob">Date of Birth</label>
<input type = "date" name="dob" id= "dob" placeholder="enter your DOB" > 
<span  class="error"  id=dobError></span> 

</div>

    <div>
<label for="houseNumber">House Number</label>
<input type = "text" name="houseNumber" id= "houseNumber" placeholder="enter your House Number" > 
<span  class="error"  id=houseError></span> 

</div>

    <div>


    <div class="form-row">
    <div>
<label for="landmark">Landmark</label>
<input type = "text" name="landmark" id= "landmark" placeholder="enter your landmark" > 
<span   class="error" id=landmarkError></span> 
</div>

    <div>






<label for="city">City</label>
<input type = "text" name="city" id= "city" placeholder="enter your city" > 
<span  class="error"  id=cityError></span> 
</div>

    <div>

<div class="form-row">
    <div>
<label for="state">State</label>
<input type = "text" name="state" id= "state" placeholder="enter your state" > 
<span  class="error"  id=stateError></span> 
</div>

    <div>

<label for="pincode">Pincode</label>
<input type = "text" name="pincode" id= "pincode" placeholder="enter your pincode" > 
<span  class="error"  id=pincodeError></span> 

</div>

    <div>











<div class="form-row">
    <div>

<label for="email">Email </label>
<input type = "text" name="email" id= "email" placeholder="enter your email" > 
<span  class="error"  id=emailError></span> 

</div>

    <div>

<label for="user_password">Password </label>
<input type = "password" name="user_password" id= "user_password" placeholder="enter your  password"  > 
<span  class="error" id=passwordError></span> 
</div>

    <div>



<div class="form-row">
    <div>

<label for="confirm_password">Confirm Password </label>
<input type = "password" name="confirm_password" id= "confirm_password" placeholder="enter your confirm  password"  > 
<span  class="error" id=confirmpasswordError></span> 
</div>

    <div>

<button>SUBMIT</button>
</div>

    <div>
</form>
  <p class="login-link">
        Already have an account? <a href="login">Login</a>
    </p>
</div>



</body>
</html> 



 -->




 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0b0f14;
            color: #f5f7fa;
            margin: 0;
            min-height: 100vh;
        }

        .signup-container {
            width: 90%;
            max-width: 950px;
            margin: 40px auto;
            padding: 0 15px;
        }

        h1 {
            color: #35E6A8;
            text-align: center;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        form {
            background-color: #151b23;
            padding: 30px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #2a323d;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .form-row > div {
            min-width: 0;
        }

        label {
            display: block;
            color: #e5e7eb;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        input:not([type="radio"]) {
            width: 100%;
            height: 42px;
            padding: 10px 12px;
            margin-top: 5px;
            background-color: #0b0f14;
            color: white;
            border: 1px solid #2a323d;
            border-radius: 8px;
            font-size: 14px;
        }
        select {
    width: 100%;
    height: 42px;
    padding: 10px 12px;
    margin-top: 5px;
    background-color: #0b0f14;
    color: white;
    border: 1px solid #2a323d;
    border-radius: 8px;
    font-size: 14px;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
}

select:focus {
    outline: none;
    border-color: #35E6A8;
}

        input::placeholder {
            color: #9ca3af;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #35E6A8;
            box-shadow: 0 0 5px rgba(53, 230, 168, 0.3);
        }

        input[type="date"] {
            color-scheme: dark;
        }

        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #0b0f14 inset;
            -webkit-text-fill-color: white;
        }

        input[type="radio"] {
            width: auto;
            margin: 0 8px 0 0;
            accent-color: #35E6A8;
        }

        .role-options {
            display: flex;
            align-items: center;
            gap: 20px;
            height: 42px;
            margin-top: 5px;
            padding: 8px 12px;
            background-color: #0b0f14;
            border: 1px solid #2a323d;
            border-radius: 8px;
        }

        .role-options label {
            display: flex;
            align-items: center;
            margin: 0;
            cursor: pointer;
        }

        .error {
            display: block;
            color: #ff6b6b;
            font-size: 13px;
            margin-top: 5px;
        }
  

.error:empty {
    display: none;
}

      

        button {
            width: 100%;
            padding: 12px;
            background-color: #35E6A8;
            color: #0b0f14;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #2bc991;
            transform: translateY(-2px);
        }

        .submit-row {
            margin-top: 10px;
        }

        .success {
            color: #35E6A8;
            background-color: #123329;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .alert-error {
            color: #ff6b6b;
            background-color: #3b1d22;
            border: 1px solid #ff6b6b;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
            margin-bottom: 15px;
        }

        a {
            color: #35E6A8;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #e5e7eb;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .signup-container {
                width: 95%;
                margin: 20px auto;
            }

            form {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }
    </style>
</head>

<body>

<div class="signup-container">

    <h1>SIGN UP FORM</h1>

    <form id="signUp" action="<?= base_url('signUp') ?>" method="post">

        <!-- Row 1: First Name and Last Name -->
        <div class="form-row">

            <div>
                <label for="firstName">First Name</label>
                <input type="text"
                       name="firstName"
                       id="firstName"
                       placeholder="Enter your first name"
                       value="<?= esc($arr['firstName'] ?? '') ?>">

                <span class="error" id="fNameError">
                     <?= esc($errors['firstName'] ?? '') ?>
                </span>
            </div>

            <div>
                <label for="lastName">Last Name</label>
                <input type="text"
                       name="lastName"
                       id="lastName"
                       placeholder="Enter your last name"
                       value="<?= esc($arr['lastName'] ?? '') ?>" >

                <span class="error" id="lNameError">
                    <?= esc($errors['lastName'] ?? '') ?>

                </span>
            </div>

        </div>

        <!-- Row 2: Phone Number and Role -->
        <div class="form-row">

            <div>
                <label for="phone_number">Phone Number</label>
                <input type="tel"
                       name="phone_number"
                       id="phone_number"
                       placeholder="Enter your phone number"
                       value="<?= esc($arr['phone_number'] ?? '') ?>" >

                <span class="error" id="phoneNumberError">
                        <?= esc($errors['phone_number'] ?? '') ?>

                </span>
            </div>

            <div>
                <label>Select Your Role</label>

                <div class="role-options">

                    <label>
                        <input type="radio" name="user_type" value="1" <?= ($arr['user_type'] ?? '') == '1' ? 'checked' : '' ?>>
                        Client
                    </label>

                    <label>
                        <input type="radio" name="user_type" value="2" <?= ($arr['user_type'] ?? '') == '2' ? 'checked' : '' ?>>
                        Admin
                    </label>

                </div>

                    <span class="error" id="userTypeError">
    <?= esc($errors['user_type'] ?? '') ?>
</span>
            </div>

        </div>

        <!-- Row 3: Date of Birth and House Number -->
        <div class="form-row">

            <div>
                <label for="dob">Date of Birth</label>
                <input type="date"
                       name="dob"
                       id="dob" 
                       value="<?= esc($arr['dob'] ?? '') ?>"
                       max=<?= date('Y-m-d')?> >
                       

                <span class="error" id="dobError">
                    <?= esc($errors['dob'] ?? '') ?>

                </span>
            </div>

            <div>
                <label for="houseNumber">House Number</label>
                <input type="text"
                       name="houseNumber"
                       id="houseNumber"
                       placeholder="Enter your house number"
                       value="<?= esc($arr['houseNumber'] ?? '') ?>">

                <span class="error" id="houseError">
                        <?= esc($errors['houseNumber'] ?? '') ?>

                </span>
            </div>

        </div>


        <!-- Row 4: Landmark and City -->
        <div class="form-row">

            <div>
                <label for="landmark">Landmark</label>
                <input type="text"
                       name="landmark"
                       id="landmark"
                       placeholder="Enter your landmark"
                        value="<?= esc($arr['landmark'] ?? '') ?>">

                <span class="error" id="landmarkError">
                        <?= esc($errors['landmark'] ?? '') ?>

                </span>
            </div>

            <div>
                <label for="city">City</label>
                <input type="text"
                       name="city"
                       id="city"
                       placeholder="Enter your city"
                       value="<?= esc($arr['city'] ?? '') ?>">

                <span class="error" id="cityError">
                         <?= esc($errors['city'] ?? '') ?>
                </span>

            </div>

        </div>

        <!-- Row 5: State and Pincode -->
        <div class="form-row">

            <div>
                <label for="state">State</label>
                <!-- <input type="text"
                       name="state"
                       id="state"
                       placeholder="Enter your state">

                <span class="error" id="stateError"></span> -->

              <select id="state" name="state" >
                <option value="">Select State</option>

                         <?php foreach ($data as $d): ?>
                         <option value="<?= esc($d['state_name']) ?>"
                        <?= ($arr['state'] ?? '') === $d['state_name'] ? 'selected' : '' ?>>

                        <?= esc($d['state_name']) ?>
                 </option>
             <?php endforeach; ?>
                </select>
            <span class="error" id="stateError">
                    <?= esc($errors['state'] ?? '') ?>
                </span>
                    </div>


            <div>
                <label for="pincode">Pincode</label>
                <input type="text"
                       name="pincode"
                       id="pincode"
                       placeholder="Enter your pincode"
                         value="<?= esc($arr['pincode'] ?? '') ?>">

                <span class="error" id="pincodeError">
                          <?= esc($errors['pincode'] ?? '') ?>

                </span>
            </div>

        </div>

        <!-- Row 6: Email and Password -->
        <div class="form-row">

            <div>
                <label for="email">Email</label>
                <input type="text"
                       name="email"
                       id="email"
                       placeholder="Enter your email"
                         value="<?= esc($arr['email'] ?? '') ?>">

                <span class="error" id="emailError">
                    <?= esc($errors['email'] ?? '') ?>

                </span>
            </div>

            <div>
                <label for="user_password">Password</label>
                <input type="password"
                       name="user_password"
                       id="user_password"
                       placeholder="Enter your password">

                <span class="error" id="passwordError">
                        <?= esc($errors['user_password'] ?? '') ?>

                </span>
            </div>

        </div>

        <!-- Row 7: Confirm Password and Submit -->
        <div class="form-row">

            <div>
                <label for="confirm_password">Confirm Password</label>
                <input type="password"
                       name="confirm_password"
                       id="confirm_password"
                       placeholder="Confirm your password">

                <span class="error" id="confirmpasswordError">
                        <?= esc($errors['confirm_password'] ?? '') ?>

                </span>
            </div>

            <div class="submit-row">
                <button type="submit">SUBMIT</button>
            </div>

        </div>

    </form>

    <p class="login-link">
        Already have an account? <a href="logIn">Login</a>
    </p>

</div>
<script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>
</html>
