<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        /* Add your custom styles here */
        .wrapper {
            display: flex;
        }
        #sidebar {
            width: 200px;
        }
        #content {
            flex: 1;
            padding: 20px;
        }
    </style>
    
</head>
<body>
    <div class="wrapper">
         
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>Dashboard</h3>
            </div>
            <ul class="list-unstyled components">
                <li><a href="Customer_index.php">Dashboard</a></li>
                <li><a href="Customer_profile.php">Profile</a></li>
                <li><a href="Customer_registration.php">Registration</a></li>
                <li><a href="Customer_bank_details.php">Bank</a></li>
                <li><a href="Customer_slot_details.php">Slot</a></li>
                <li><a href="update_password.php">ResetPassword</a></li>
                <li><a href="Report.html">Report</a></li>
                <li><a href="Logout.html">Logout</a></li>
            </ul>
        </nav>
        <!-- Page Content -->
        <div id="content">
            <div id="form-container">
                
            </div>
        </div>
    </div>
    <!-- Toggle Sidebar Button -->
    <button id="toggleSidebar" aria-label="Toggle Sidebar">&#x25B6;</button>



    <script>
        $(document).ready(function() {
           
            $('#sidebar a').on('click', function(e) {
                e.preventDefault();  
                var url = $(this).attr('href');  
                
             
                $('#form-container').load(url, function(response, status, xhr) {
                    if (status === "error") {
                        alert("Error: " + xhr.status + " " + xhr.statusText);
                    }
                });
            });
        });



        // <.................side bar movement.........................>

        document.addEventListener('DOMContentLoaded', function () {
    const toggleButton = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');

    toggleButton.addEventListener('click', function () {
        sidebar.classList.toggle('active');

        // Check if it's a mobile view
        if (window.innerWidth <= 768) {
            content.style.marginLeft = '0'; // No margin on mobile
        } else {
            content.style.marginLeft = sidebar.classList.contains('active') ? '0' : '230px';
        }
    });

    // Adjust sidebar if the window resizes
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768 && !sidebar.classList.contains('active')) {
            content.style.marginLeft = '230px'; // Reset margin for larger screens
        } else {
            content.style.marginLeft = '0'; // Reset for mobile
        }
    });
});

    </script>

    
</body>
</html>
