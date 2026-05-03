<?php include("../controller/AuthController.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial;
            background: linear-gradient(120deg, #8e44ad, #c39bd3);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #fff;
            padding: 30px;
            width: 320px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #8e44ad;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #8e44ad;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #6c3483;
        }

        p {
            text-align: center;
            margin-top: 12px;
        }

        a {
            color: #8e44ad;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .message {
            text-align: center;
            margin-top: 10px;
            color: red;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Create Account</h2>

    <form method="POST" onsubmit="return validateForm()">
        <input type="text" id="username" name="username" placeholder="u-001" required>
        <input type="password" id="password" name="password" placeholder="Min 6 characters" required>
        <button name="register">Register</button>
    </form>

    <p>Already have account? <a href="index.php">Login</a></p>

    <div class="message" id="errorMsg">
        <?php $auth->register(); ?>
    </div>
</div>

<script>
function validateForm() {
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;
    let error = document.getElementById("errorMsg");

    let pattern = /^u-\d+$/;//taken from the internet

    if (!pattern.test(username)) {
        error.innerHTML = " Username must be like u-001";
        return false;
    }

    if (password.length < 6) {
        error.innerHTML = " Password must be at least 6 characters";
        return false;
    }

    return true;
}
</script>

</body>
</html>