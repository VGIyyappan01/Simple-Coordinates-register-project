<?php
include 'Connection.php';  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from POST request
    $accountHolderName = $conn->real_escape_string($_POST['account_holder_name']);
    $accountNumber = $conn->real_escape_string($_POST['account_number']);
    $ifscNumber = $conn->real_escape_string($_POST['ifsc_number']);
    $upiNumber = $conn->real_escape_string($_POST['upi_number']);
    $bankName  = $conn->real_escape_string($_POST['bank_name']);
    $userId = $conn->real_escape_string($_POST['user_id']);
    $branch = $conn->real_escape_string($_POST['branch']);
  
    // Prepare the SQL statement to call the stored procedure
    $stmt = $conn->prepare("CALL sp_admin_bank(?, ?, ?, ?, ?, ?, ?)");
    
    // Bind parameters to the prepared statement
    $stmt->bind_param("sssssss", $accountHolderName, $accountNumber, $ifscNumber, $upiNumber, $bankName, $userId, $branch);
    
    // Execute the prepared statement
    if ($stmt->execute()) {
        echo "Bank account information inserted successfully.";
    } else {
        echo "Error inserting bank account information: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bank Details</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin: 10px 0 5px;
        }

        input {
            padding: 10px;
            font-size: 16px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        #message {
            margin-top: 20px;
            font-size: 18px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Bank Details</h2>
        <form id="userForm">
            <label for="account_holder_name">Account Holder Name</label>
            <input type="text" id="account_holder_name" name="account_holder_name" required>

            <label for="account_number">Account Number</label>
            <input type="text" id="account_number" name="account_number" required>

            <label for="ifsc_number">IFSC Code</label>
            <input type="text" id="ifsc_number" name="ifsc_number" required>

            <label for="upi_number">UPI Number</label>
            <input type="text" id="upi_number" name="upi_number" required>

            <label for="bank_name">Bank Name</label>
            <input type="text" id="bank_name" name="bank_name" required>

            <label for="user_id">User ID</label>
            <input type="text" id="user_id" name="user_id" required>

            <label for="branch">Branch Name</label>
            <input type="text" id="branch" name="branch" required>

            <button type="button" onclick="submitForm()">Submit</button>
        </form>
        <div id="message"></div>
    </div>

    <script>
        function submitForm() {
            // Get form data
            const accountHolderName = document.getElementById('account_holder_name').value;
            const accountNumber = document.getElementById('account_number').value;
            const ifscNumber = document.getElementById('ifsc_number').value;
            const upiNumber = document.getElementById('upi_number').value;
            const bankName = document.getElementById('bank_name').value;
            const userId = document.getElementById('user_id').value;
            const branch = document.getElementById('branch').value;

            // Prepare the data to send in POST request
            const formData = new URLSearchParams();
            formData.append('account_holder_name', accountHolderName);
            formData.append('account_number', accountNumber);
            formData.append('ifsc_number', ifscNumber);
            formData.append('upi_number', upiNumber);
            formData.append('bank_name', bankName);
            formData.append('user_id', userId);
            formData.append('branch', branch);

            // Create a fetch request to submit the form data via AJAX
            fetch('Admin_bank_details.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: formData.toString()
            })
            .then(response => response.text())
            .then(data => {
                // Display the response in the message div
                document.getElementById('message').textContent = data;
                document.getElementById('userForm').reset(); // Reset form after submission
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('message').textContent = 'Error submitting form';
            });
        }
    </script>
</body>
</html>
