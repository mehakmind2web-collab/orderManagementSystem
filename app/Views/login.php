<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>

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
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 90%;
            max-width: 420px;
        }

        h2 {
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
        }

        label {
            display: block;
            color: #e5e7eb;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            height: 42px;
            padding: 10px 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            background-color: #0b0f14;
            color: white;
            border: 1px solid #2a323d;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        input::placeholder {
            color: #9ca3af;
            font-size: 13px;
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

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background-color: #35E6A8;
            color: #0b0f14;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #2bc991;
            transform: translateY(-2px);
        }

        .error {
            color: #ff6b6b;
            font-size: 13px;
            margin: 0;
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

        @media (max-width: 600px) {
            .login-container {
                width: 95%;
                padding: 0 15px;
            }

            form {
                padding: 20px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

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