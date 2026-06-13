<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>About Us - Vehicle Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f4f6f9;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        .content {
            margin-left: 250px; /* width of sidebar */
            padding: 30px;
            min-height: 100vh;
        }
        @media (max-width: 768px) {
            .content {
                margin-left: 0;
                padding: 15px;
            }
        }
        .about-section {
            padding: 60px 0;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            background-color: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 15px;
            font-size: 36px;
            margin-left: auto;
            margin-right: auto;
        }
        .icon-circle.driver {
            background-color: #198754;
        }
        .icon-circle.repair {
            background-color: #fd7e14;
        }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <h2 class="mb-4"><i class="fa-solid fa-info-circle"></i> About Vehicle Management System</h2>

    <div class="about-section text-center">
        <div class="container">
            <h3>Our Mission</h3>
            <p class="lead">To provide an efficient and user-friendly system to manage vehicles, drivers, repairs, and maintenance details seamlessly for your organization.</p>

            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="icon-circle">
                        <i class="fa-solid fa-car"></i>
                    </div>
                    <h5>Vehicle Management</h5>
                    <p>Keep track of vehicle details, status, and documentation all in one place.</p>
                </div>
                <div class="col-md-4">
                    <div class="icon-circle driver">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <h5>Driver Management</h5>
                    <p>Manage driver information, licenses, and assignments effectively.</p>
                </div>
                <div class="col-md-4">
                    <div class="icon-circle repair">
                        <i class="fa-solid fa-tools"></i>
                    </div>
                    <h5>Repair & Maintenance</h5>
                    <p>Track repairs, services, and expenses to maintain vehicle health.</p>
                </div>
            </div>

            <hr class="my-5">

            <h3>About the Team</h3>
            <p>Our dedicated team is committed to delivering reliable software solutions that simplify your operations.</p>

            <h5>Contact Us</h5>
            <p>Email: support@vehiclemanagement.com | Phone: +1 234 567 890</p>
        </div>
    </div>

</div>

</body>
</html>
