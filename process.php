<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$name = htmlspecialchars($_POST["name"] ?? "", ENT_QUOTES, "UTF-8");
$usn = htmlspecialchars($_POST["usn"] ?? "", ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8");
$phone = htmlspecialchars($_POST["phone"] ?? "", ENT_QUOTES, "UTF-8");
$gender = htmlspecialchars($_POST["gender"] ?? "", ENT_QUOTES, "UTF-8");
$address = htmlspecialchars($_POST["address"] ?? "", ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #80e0d4, #a7c5eb);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 520px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .success-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #e0f7e9;
            color: #16834a;
            font-size: 38px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        h1 {
            text-align: center;
            color: #16834a;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        h2 {
            font-size: 19px;
            color: #333;
            border-bottom: 2px solid #3b65d9;
            padding-bottom: 10px;
        }

        .detail {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            color: #444;
            overflow-wrap: anywhere;
        }

        .detail strong {
            display: inline-block;
            width: 125px;
            color: #222;
            vertical-align: top;
        }

        .address {
            white-space: pre-wrap;
        }

        .back-button {
            display: block;
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #3965d8;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
            transition: background 0.3s;
        }

        .back-button:hover {
            background: #254bb5;
        }

        @media (max-width: 420px) {
            .container {
                padding: 22px;
            }

            .detail strong {
                width: 105px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="success-icon">&#10003;</div>

        <h1>Registration Successful!</h1>

        <p class="subtitle">
            Your registration form has been submitted successfully.
        </p>

        <h2>Student Details</h2>

        <div class="detail">
            <strong>Full Name:</strong> <?= $name ?>
        </div>

        <div class="detail">
            <strong>USN:</strong> <?= $usn ?>
        </div>

        <div class="detail">
            <strong>Email:</strong> <?= $email ?>
        </div>

        <div class="detail">
            <strong>Phone:</strong> <?= $phone ?>
        </div>

        <div class="detail">
            <strong>Gender:</strong> <?= $gender ?>
        </div>

        <div class="detail">
            <strong>Address:</strong>
            <span class="address"><?= $address ?></span>
        </div>

        <a href="index.html" class="back-button">
            Back to Registration Form
        </a>

    </div>
</body>
</html>
    