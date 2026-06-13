<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "config/db.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: vehicle.php");
    exit();
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM vehicles WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(!$row){
    echo "<div class='alert alert-danger m-4'>Vehicle not found!</div>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Vehicle Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .detail-box {
            box-shadow: 0px 0px 8px gray;
            border-radius: 10px;
            padding: 20px;
            background: #fff;
        }
        img {
            border: 1px solid #ccc;
            border-radius: 5px;
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 p-0 bg-light vh-100">
            <?php include "sidebar.php"; ?>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">

            <h2 class="mb-3"><i class="fa-solid fa-car"></i> Vehicle Full Details</h2>
            <a href="vehicle.php" class="btn btn-secondary mb-3"><i class="fa-solid fa-arrow-left"></i> Back</a>

            <div class="detail-box">

                <div class="row mb-3">
                    <div class="col-md-6"><strong>Vehicle Number:</strong> <?php echo htmlspecialchars($row['vehicle_no']); ?></div>
                    <div class="col-md-6"><strong>Registration Number:</strong> <?php echo htmlspecialchars($row['reg_no']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4"><strong>Type:</strong> <?php echo htmlspecialchars($row['type']); ?></div>
                    <div class="col-md-4"><strong>Model:</strong> <?php echo htmlspecialchars($row['model']); ?></div>
                    <div class="col-md-4"><strong>Fuel Type:</strong> <?php echo htmlspecialchars($row['fuel_type']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4"><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></div>
                    <div class="col-md-4"><strong>Licence Renew Date:</strong> <?php echo htmlspecialchars($row['licence_renew']); ?></div>
                    <div class="col-md-4"><strong>Licence End Date:</strong> <?php echo htmlspecialchars($row['licence_end']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6"><strong>Office:</strong> <?php echo htmlspecialchars($row['office']); ?></div>
                    <div class="col-md-6"><strong>Section:</strong> <?php echo htmlspecialchars($row['section']); ?></div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6"><strong>Driver Name:</strong> <?php echo htmlspecialchars($row['driver_name']); ?></div>
                </div>

                <h5>Documents</h5>
                <div class="row text-center mb-3">

                    <div class="col-md-3">
                        <strong>Licence Copy</strong><br>
                        <?php if (!empty($row['licence_copy']) && file_exists("uploads/licence/" . $row['licence_copy'])): ?>
                            <img src="uploads/licence/<?php echo htmlspecialchars($row['licence_copy']); ?>" alt="Licence Copy" width="150">
                        <?php else: ?>
                            <p><em>No licence image available</em></p>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-3">
                        <strong>Insurance Copy</strong><br>
                        <?php if (!empty($row['insurance_copy']) && file_exists("uploads/insurance/" . $row['insurance_copy'])): ?>
                            <img src="uploads/insurance/<?php echo htmlspecialchars($row['insurance_copy']); ?>" alt="Insurance Copy" width="150">
                        <?php else: ?>
                            <p><em>No insurance image available</em></p>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-3">
                        <strong>Vehicle Photo</strong><br>
                        <?php if (!empty($row['vehicle_photo']) && file_exists("uploads/vehicle/" . $row['vehicle_photo'])): ?>
                            <img src="uploads/vehicle/<?php echo htmlspecialchars($row['vehicle_photo']); ?>" alt="Vehicle Photo" width="150">
                        <?php else: ?>
                            <p><em>No vehicle photo available</em></p>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-3">
                        <strong>CR Book</strong><br>
                        <?php if (!empty($row['cr_book']) && file_exists("uploads/crbook/" . $row['cr_book'])): ?>
                            <a href="uploads/crbook/<?php echo htmlspecialchars($row['cr_book']); ?>" target="_blank" class="btn btn-info btn-sm mt-2">
                                <i class="fa-solid fa-file-pdf"></i> View PDF
                            </a>
                        <?php else: ?>
                            <p><em>No CR book PDF available</em></p>
                        <?php endif; ?>
                    </div>

                </div>

                <hr>

                <div class="text-center">
                    <a href="vehicle.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning me-2">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    <a href="vehicle.php?delete=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this vehicle?')" 
                       class="btn btn-danger">
                       <i class="fa-solid fa-trash"></i> Delete
                    </a>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>