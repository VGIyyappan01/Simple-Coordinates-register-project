<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        /* General Styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
           
        }
        

        .wrapper {
            display: flex;
            flex-direction: row;
            width: 100%;
            height: 100vh;
        }

        /* Sidebar Styling */
        #sidebar {
            width: 250px;
            background: #333;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            padding-top: 20px;
            transition: all 0.3s ease;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #444;
            text-align: center;
        }

        #sidebar ul.components {
            padding: 0;
            list-style-type: none;
        }

        #sidebar ul li {
            padding: 20px;
            text-align: center;
        }

        #sidebar ul li a {
            color: #fff;
            text-decoration: none;
            display: block;
        }

        #sidebar ul li a:hover {
            background: #575757;
        }

        /* Page Content */
        #content {
            margin-left: 250px;
            width: calc(100% - 250px);
            background: #fff;
            overflow-y: auto;
            padding-top: 60px;
        }

        #page-title {
            margin-bottom: 20px;
        }

        #page-content {
            padding: 20px;
            background: #f4f4f4;
            border-radius: 8px;
            min-height: 200px;
        }

        /* Top Menu Bar */
        .top-menu {
            background: #444;
            color: #fff;
            padding: 10px;
            position: fixed;
            top: 0;
            left: 250px;
            width: calc(100% - 250px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        .top-menu button {
            background: #28a745;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            margin-right: 10px;
        }

        .top-menu button:hover {
            background: #218838;
        }

        .top-menu .left-buttons {
            display: flex;
        }

        .top-menu button#back {
            background: #dc3545;
        }

        .top-menu button#back:hover {
            background: #c82333;
        }

        .logout-button {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            margin-right: 10px;
        }

        .logout-button:hover {
            background: #c82333;
        }

        /* Media Queries for Mobile View */
        @media (max-width: 768px) {
            #sidebar {
                width: 200px;
                position: fixed;
                left: -200px;
                top: 0;
                height: 100%;
                transition: all 0.3s ease;
            }

            #content {
                margin-left: 0;
                width: 100%;
            }

            .top-menu {
                left: 0;
                width: 100%;
            }

            #sidebar.active {
                left: 0;
            }

            .toggle-btn {
                display: block;
                position: fixed;
                left: 10px;
                top: 10px;
                background: #444;
                color: #fff;
                padding: 10px;
                border-radius: 5px;
                cursor: pointer;
                z-index: 1100;
            }
        }

        @media (max-width: 480px) {
            #sidebar {
                width: 180px;
                left: -180px;
            }

            .top-menu {
                padding: 5px;
            }

            .top-menu button {
                padding: 5px 10px;
            }
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <!-- Side Menu -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>Dashboard</h3>
            </div>
            <ul class="list-unstyled components">
                <li>
                    <a href="#" onclick="loadContent('Admin_profile.php')">Profile</a>
                </li>
                <li>
                    <a href="#" onclick="loadContent('Admin_registration.html')">Registration</a>
                </li>
                <li>
                    <a href="#" onclick="loadContent('Admin_slot_details.html')">Book Slot</a>
                </li>
                <li> 
                    <a href="#" onclick="loadContent('Admin_bank_details.html')">Bank Details</a>
                </li>
                <li>
                    <a href="#" onclick="loadContent('reports')">Reports</a>
                </li>
            </ul>
        </nav>

        <!-- Top Menu -->
        <div class="top-menu">
            <div class="left-buttons">
                <button onclick="loadContent('home')">Home</button>
                <button id="back" onclick="goBack()">Back</button>
            </div>
            <button class="logout-button" onclick="window.location.href='Admin_index.php'">Logout</button>
        </div>

        <!-- Mobile Toggle Button -->
        <div class="toggle-btn" onclick="toggleSidebar()">
            ☰
        </div>

        <!-- Page Content -->
        <div id="content">
            <div class="container">
                <div id="page-content">
                    <!-- Dynamic content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Store a reference to the previous loaded page for back button
        let lastPage = '';

        // Function to load dynamic content
        function loadContent(page) {
            lastPage = document.getElementById('page-content').innerHTML;

            // Create an AJAX request
            var xhr = new XMLHttpRequest();
            xhr.open('GET', page, true);

            xhr.onload = function() {
                if (xhr.status == 200) {
                    document.getElementById('page-content').innerHTML = xhr.responseText;
                } else {
                    document.getElementById('page-content').innerHTML = 'An error occurred while loading the page.';
                }
            };

            xhr.onerror = function() {
                document.getElementById('page-content').innerHTML = 'Network error.';
            };

            // Send the request
            xhr.send();
        }

        // Go back to the last loaded page
        function goBack() {
            if (lastPage) {
                document.getElementById('page-content').innerHTML = lastPage;
            }
        }

        // Toggle the sidebar for mobile view
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
    </script>

</body>
</html>
