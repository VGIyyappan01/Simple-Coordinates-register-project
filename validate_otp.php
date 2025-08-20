<?php
$otp = $_POST['otp1'] . $_POST['otp2'] . $_POST['otp3'] . $_POST['otp4'];

// Check if the OTP is correct
if ($otp === '2423') {
    echo "<script>
            document.getElementById('password-popup').style.display = 'flex';
          </script>";
} else {
    echo "<script>
            document.getElementById('username-popup').style.display = 'flex';
          </script>";
}
?>
