<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shuttle Slot Booking</title>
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
    width:  30%;
    text-align: center;
}

h2 {
    margin-bottom: 50px;
    color: white;
}

.form-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

label {
    color: white;
    width: 35%;
    text-align:  left;
    margin-left: 10px;
}

input, select {
    width: 50%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    margin-right: 70px;
}

input[type="submit"] {
    background-color: #ccc;
    color: black;
    border: none;
    cursor: pointer;
    width: 20%;
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

input[type="submit"]:hover {
    background-color: #434349;
    color: white;
}

     </style>
</head>
<body>
    <div class="container">
        <h2>Shuttle Slot Booking</h2>
        <form action="book_slot.php" method="post" class="booking-form">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="time">Time Slot</label>
                <select id="time" name="time" required>
                    <option value="08:00-09:00">08:00-09:00</option>
                    <option value="09:00-10:00">09:00-10:00</option>
                    <option value="10:00-11:00">10:00-11:00</option>
                    <option value="11:00-12:00">11:00-12:00</option>
                    <option value="12:00-13:00">12:00-13:00</option>
                </select>
            </div>
            <input type="submit" value="Book Slot">
        </form>
    </div>
</body>
</html>
<?php
include 'Connection.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Database connection
    

    $stmt = $conn->prepare("INSERT INTO bookings (name, date, time) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $date, $time);

    if ($stmt->execute()) {
        echo "Slot booked successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
