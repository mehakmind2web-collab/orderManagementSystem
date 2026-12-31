
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

</head>

<body class="signup-page">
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
                       value="<?= esc($userAccountDetails['firstName'] ?? '') ?>">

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
                       value="<?= esc($userAccountDetails['lastName'] ?? '') ?>" >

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
                       value="<?= esc($userAccountDetails['phone_number'] ?? '') ?>" >

                <span class="error" id="phoneNumberError">
                        <?= esc($errors['phone_number'] ?? '') ?>

                </span>
            </div>

            <div>
                <label>Select Your Role</label>

                <div class="role-options">

                    <label>
                        <input type="radio" name="user_type" value="1" <?= ($userAccountDetails['user_type'] ?? '') == '1' ? 'checked' : '' ?>>
                        Client
                    </label>

                    <label>
                        <input type="radio" name="user_type" value="2" <?= ($userAccountDetails['user_type'] ?? '') == '2' ? 'checked' : '' ?>>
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
                       value="<?= esc($userAccountDetails['dob'] ?? '') ?>"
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
                       value="<?= esc($userAccountDetails['houseNumber'] ?? '') ?>">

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
                        value="<?= esc($userAccountDetails['landmark'] ?? '') ?>">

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
                       value="<?= esc($userAccountDetails['city'] ?? '') ?>">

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

                         <?php foreach ($stateName as $d): ?>
                         <option value="<?= esc($d['state_name']) ?>"
                        <?= ($userAccountDetails['state'] ?? '') === $d['state_name'] ? 'selected' : '' ?>>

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
                         value="<?= esc($userAccountDetails['pincode'] ?? '') ?>">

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
                         value="<?= esc($userAccountDetails['email'] ?? '') ?>">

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
