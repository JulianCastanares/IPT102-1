<?php
session_start();

if (!isset($_SESSION['acc_type']) || $_SESSION['acc_type'] !== 'Admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
<style>
        body {
            font-family: Arial, sans-serif;
            /* background: #1e293b; */
            background: #009579;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .dashboard {
            background: #ffffffff;
            padding: 40px;
            color:black;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
        }
        h1 {
            margin-bottom: 15px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 15px;
            background: #ef4444;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background: #dc2626;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1>Welcome Admin</h1>
        <p>This is the admin dashboard.</p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
