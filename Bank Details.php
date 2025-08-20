<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Payment Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #b4b5b5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #434349;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 150%;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 500px;
            margin-right: 50%;
        }

        h2 {
            margin-bottom: 20px;
            color: white;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            width: 100%;
        }

        label {
            color: white;
            width: 30%;
            text-align:  left;
            margin-right: 10px;
        }

        input {
            width: 50%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        input[type="submit"] {
            background-color: #ccc;
            color: black;
            border: none;
            cursor: pointer;
            border: 1px solid #ccc;
            width: auto;
            padding: 10px 20px;
        }

        input[type="submit"]:hover {
            background-color: #434349;
            color: white;
        }
    </style>
</head>
<body>
   
        <form action="process_payment.php" method="post" class="payment-form">
        <div class="container">
            <h2>Bank Payment Details</h2>
            <div class="form-group">
                <label for="account_holder">Account Holder Name</label>
                <input type="text" id="account_holder" name="account_holder" placeholder="Account Holder Name" required>
            </div>
            <div class="form-group">
                <label for="bank_name">Bank Name</label>
                <input type="text" id="bank_name" name="bank_name" placeholder="Bank Name" required>
            </div>
            <div class="form-group">
                <label for="account_number">Account Number</label>
                <input type="text" id="account_number" name="account_number" placeholder="Account Number" required>
            </div>
            <div class="form-group">
                <label for="ifsc_code">IFSC Code</label>
                <input type="text" id="ifsc_code" name="ifsc_code" placeholder="IFSC Code" required>
            </div>
            <input type="submit" value="Submit Payment">
            </div>
        </form>
   
    <script>
        document.querySelector('.payment-form').addEventListener('submit', function(event) {
            var accountNumber = document.querySelector('input[name="account_number"]').value;
            var ifscCode = document.querySelector('input[name="ifsc_code"]').value;

            if (!/^\d{9,18}$/.test(accountNumber)) {
                alert('Invalid account number!');
                event.preventDefault();
            }

            if (!/^[A-Z]{4}0[A-Z0-9]{6}$/.test(ifscCode)) {
                alert('Invalid IFSC code!');
                event.preventDefault();
            }
        });
    </script>
</body>
</html>





<?php

include 'Connection.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {   
    $account_holder = $_POST['account_holder'];
    $bank_name = $_POST['bank_name'];
    $account_number = $_POST['account_number'];
    $ifsc_code = $_POST['ifsc_code'];

    $stmt = $conn->prepare("INSERT INTO bank_details (account_holder, bank_name, account_number, ifsc_code) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssss", $account_holder, $bank_name, $account_number, $ifsc_code);

    if ($stmt->execute()) {
        echo "Payment details submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
