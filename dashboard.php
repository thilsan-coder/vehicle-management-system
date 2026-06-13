<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "config/db.php";

// Helper function to get counts with error handling
function getCount($conn, $table)
{
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");
    if (!$res) {
        // You can comment out this line in production to avoid exposing SQL errors
        die("Database query failed on table '$table': " . mysqli_error($conn));
    }
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

// Vehicle counts
$totalVehicles = getCount($conn, "vehicles");

$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM vehicles WHERE status='Active'");
$activeVehicles = $res ? mysqli_fetch_assoc($res)['total'] : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM vehicles WHERE status='Under Maintenance'");
$underMaintenance = $res ? mysqli_fetch_assoc($res)['total'] : 0;

$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM vehicles WHERE status='Condemned'");
$condemnedVehicles = $res ? mysqli_fetch_assoc($res)['total'] : 0;

// Other counts
$totalDrivers = getCount($conn, "drivers");
$totalRepairs = getCount($conn, "repairs");

// Monthly-related counts
$runningVehicles = getCount($conn, "running_vehicles");
$fuelUsageEntries = getCount($conn, "fuel_usage");
$vehicleOperators = getCount($conn, "vehicle_operator");
$repairDetails = getCount($conn, "repair_details");
$runningDetails = getCount($conn, "running_details");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Dashboard - Vehicle Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        body {
            background: #f4f6f9;
        }

        .content {
            margin-left: 250px;
            /* Adjust if sidebar width changes */
            padding: 20px;
        }

        .topbar {
            background: white;
            padding: 15px 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .card {
            border-radius: 12px;
        }

        .card i {
            margin-bottom: 10px;
        }

        /* Responsive sidebar adjustment */
        @media (max-width: 768px) {
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <?php include "sidebar.php"; ?>

    <div class="content">

        <div class="topbar">
            Welcome, <b><?php echo htmlspecialchars($_SESSION['user']); ?></b>
        </div>

        <div class="container-fluid">

            <div class="row g-4">

                <!-- Vehicles -->
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-car fa-3x text-primary"></i>
                        <h5 class="mt-2">Total Vehicles</h5>
                        <h2 class="fw-bold"><?php echo $totalVehicles; ?></h2>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-check-circle fa-3x text-success"></i>
                        <h5 class="mt-2">Active Vehicles</h5>
                        <h2 class="fw-bold"><?php echo $activeVehicles; ?></h2>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-tools fa-3x text-warning"></i>
                        <h5 class="mt-2">Under Maintenance</h5>
                        <h2 class="fw-bold"><?php echo $underMaintenance; ?></h2>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-ban fa-3x text-danger"></i>
                        <h5 class="mt-2">Condemned Vehicles</h5>
                        <h2 class="fw-bold"><?php echo $condemnedVehicles; ?></h2>
                    </div>
                </div>

                <!-- Drivers -->
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-user fa-3x text-info"></i>
                        <h5 class="mt-2">Total Drivers</h5>
                        <h2 class="fw-bold"><?php echo $totalDrivers; ?></h2>
                    </div>
                </div>

                <!-- Repairs -->
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-wrench fa-3x text-secondary"></i>
                        <h5 class="mt-2">Total Repairs</h5>
                        <h2 class="fw-bold"><?php echo $totalRepairs; ?></h2>
                    </div>
                </div>

            </div> <!-- end vehicles & drivers row -->

            <!-- Monthly Details Cards -->
            <div class="row g-4 mt-4">

                <div class="col-md-2 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-truck fa-3x text-primary"></i>
                        <h6 class="mt-2">Running Vehicles</h6>
                        <h3 class="fw-bold"><?php echo $runningVehicles; ?></h3>
                    </div>
                </div>

                <div class="col-md-2 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-gas-pump fa-3x text-warning"></i>
                        <h6 class="mt-2">Fuel Usage Entries</h6>
                        <h3 class="fw-bold"><?php echo $fuelUsageEntries; ?></h3>
                    </div>
                </div>

                <div class="col-md-2 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-id-card fa-3x text-info"></i>
                        <h6 class="mt-2">Vehicle Operators</h6>
                        <h3 class="fw-bold"><?php echo $vehicleOperators; ?></h3>
                    </div>
                </div>

                <div class="col-md-2 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-wrench fa-3x text-secondary"></i>
                        <h6 class="mt-2">Repair Details</h6>
                        <h3 class="fw-bold"><?php echo $repairDetails; ?></h3>
                    </div>
                </div>

                <div class="col-md-2 col-sm-6">
                    <div class="card shadow p-4 text-center bg-white">
                        <i class="fa-solid fa-road fa-3x text-success"></i>
                        <h6 class="mt-2">Running Details</h6>
                        <h3 class="fw-bold"><?php echo $runningDetails; ?></h3>
                    </div>
                </div>

            </div> <!-- end monthly details row -->

            <div class="mt-5 p-4 bg-white rounded shadow">
                <h4>System Overview</h4>
                <p>This modern Vehicle Management System allows you to:</p>
                <ul>
                    <li>Manage Vehicles with detailed info and status tracking</li>
                    <li>Maintain Driver records and licenses</li>
                    <li>Track Repairs and Maintenance History</li>
                    <li>Generate Monthly Reports for analysis</li>
                    <li>Upload and manage important vehicle documents</li>
                    <li>Provide a user-friendly interface with quick insights</li>
                </ul>
            </div>

        </div> <!-- container-fluid -->

    </div> <!-- content -->

</body>

</html>
