<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    header("Location: signin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
       

        /* Menu Bar */
        .menu-bar {
            position: absolute;
            top: 1rem;
            left: 1rem;
            cursor: pointer;
            z-index: 10;
        }

        .menu-bar i {
            font-size: 1.5rem;
        }

        /* Sidebar (Dropdown) */
        .sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            height: 100%;
            width: 250px;
            background-color: #af4d98; /* Pink background */
            transition: left 0.3s ease;
            padding-top: 3rem;
            z-index: 5;
            box-shadow: 2px 0px 5px rgba(0, 0, 0, 0.3);
        }

        .sidebar.active {
            left: 0; /* Shows the sidebar when active */
        }

        .sidebar a {
            text-decoration: none;
            color: white; /* White text for links */
            padding: 1rem;
            display: block;
            text-align: center;
            font-size: 1.2rem;
        }

        .sidebar a:hover {
            background-color: #f4e4ba;
        }

      

        
    </style>
</head>
<body>
    <div class="menu-bar" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars"></i>
    </div>

    <div class="sidebar" id="sidebar">
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <h2>Currency Converter</h2>
        <form>
            <div class="amount">
                <p>Enter Amount</p>
                <input value="1" type="text" />
            </div>
            <div class="dropdown">
                <div class="from">
                    <p>From</p>
                    <div class="select-container">
                        <img src="https://flagsapi.com/US/flat/64.png" />
                        <select name="from"></select>
                    </div>
                </div>
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
                <div class="to">
                    <p>To</p>
                    <div class="select-container">
                        <img src="https://flagsapi.com/IN/flat/64.png" />
                        <select name="to"></select>
                    </div>
                </div>
            </div>
            <div class="msg">1 USD = 80 INR</div>
            <button type="button">Get Exchange Rate</button>
        </form>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
    </script>
    <script src="codes.js"></script>
    <script src="app.js"></script>
</body>
</html>
