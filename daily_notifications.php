<?php
session_start();
if (!isset($_SESSION['employee_id']) || $_SESSION['employee_role'] !== 'admin') {
    header("Location: login_employee.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خدماتنا</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 20px;
            align-items: center;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 200px;
        }
        .card h2 {
            color: #000;
            font-size: 18px;
        }
        .card p {
            color: #555;
            font-size: 14px;
        }
        .btn {
            background-color: #000;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn:hover {
            background-color: #000;
        }
        header{
            align-items: center; 
            height: 200px; /* أو أي ارتفاع يناسبك */
            overflow: hidden;
        }

        header img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        img{
            width: 100px;
            height: auto;
        }
    </style>
</head>
<body>

<header><img src="https://images.unsplash.com/photo-1628260905419-072bca352f25?q=80&w=2320&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"></header>
<br><br><br>
<div class="container">
    <div class="card">
        <img src="https://i.pinimg.com/474x/40/ee/d1/40eed1976d0bf3adf766d1f7c8203a53.jpg">
        <h2>Users</h2><br>
        <a href="manage_employees.php" class="btn">Manage</a>
    </div>
    <div class="card">
        <img src="https://i.pinimg.com/474x/8a/0c/b4/8a0cb4744c9ad08ce10ece74957d3f1a.jpg">
        <h2>Message</h2><br>
        <a href="manage_message.php" class="btn">Manage</a>
    </div>
    <div class="card">
        <img src="https://i.pinimg.com/474x/79/00/97/7900978b58477c205d542f51221984db.jpg"><br>
        <h2>Expiry</h2><br>
        <a href="manage_expiry.php" class="btn">Manage</a>
    </div>
    <div class="card">
        <img src="https://i.pinimg.com/736x/82/50/af/8250af0ff7ca7484cc907054bb52d85e.jpg"><br><br>
        <h2>Needs</h2><br>
        <a href="manage_needs.php" class="btn">Manage</a>
    </div>
    <div class="card">
        <img src="https://i.pinimg.com/474x/a5/2e/81/a52e81d552800750264b19174077740b.jpg">
        <h2>donations</h2><br>
        <a href="manage_donations.php" class="btn">Manage</a>
    </div>
    <div class="card">
        <img src="https://i.pinimg.com/736x/4e/93/0f/4e930f56c77446d5a2c3682a35ab5e5c.jpg"><br><br>
        <h2>Delivery</h2><br>
        <a href="manage_delivery_login.php" class="btn">Manage</a>
    </div>
</div>

</body>
</html>
