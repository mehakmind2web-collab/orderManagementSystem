<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>


    <link rel ="stylesheet" href= <?= base_url('/assets/css/style.css') ?>>
</head>

<body class="login-page">

    <div class="login-container">

        <h2>LOGIN FORM</h2>
        <?php if ($message = session()->getFlashdata('error')): ?>
            <div class="alert-error"><?= esc($message) ?></div>
        <?php endif; ?>

        <form id="signUp"  action="logInSave" method="post">

            <label for="email">Email</label>

            <input type="text"
                   name="email"
                   id="email"
                   placeholder="Enter your email">
                
                    <span class="error" id="emailError">
                    <?= esc($errors['email'] ?? '') ?>

                </span>

            <label for="user_password">Enter Password</label>

            <input type="text"
                   name="user_password"
                   id="user_password"
                   placeholder="Enter your password">

                    <span class="error" id="passwordError">
                        <?= esc($errors['user_password'] ?? '') ?>

                </span>
       

            <button>SUBMIT</button>

        </form>

    </div>

    <script src="<?= base_url('assets/js/script.js') ?>"></script>

</body>
</html>