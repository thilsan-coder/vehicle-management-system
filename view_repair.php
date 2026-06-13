<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: repair.php");
    exit();
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM repairs WHERE id=$id");
$repair = mysqli_fetch_assoc($result);

if (!$repair) {
    echo "<div class='alert alert-danger m-4'>Repair record not found!</div>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Repair Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        .detail-box {
            box-shadow: 0 0 8px gray;
            border-radius: 10px;
            padding: 20px;
            background: #fff;
        }
        img {
            max-width: 150px;
            height: auto;
            border-radius: 5px;
            border: 1px solid #ccc;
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

        <!-- Main content -->
        <div class="col-md-10 p-4">

            <h2 class="mb-3"><i class="fa-solid fa-wrench"></i> Repair Details</h2>
            <a href="repair.php" class="btn btn-secondary mb-3"><i class="fa-solid fa-arrow-left"></i> Back</a>

            <div class="detail-box">

                <div class="row mb-3">
                    <div class="col-md-6"><strong>Repair ID:</strong> <?php echo htmlspecialchars($repair['repair_id']); ?></div>
                    <div class="col-md-6"><strong>Vehicle Reg Number:</strong> <?php echo htmlspecialchars($repair['vehicle_reg_no']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6"><strong>Repair Date:</strong> <?php echo htmlspecialchars($repair['repair_date']); ?></div>
                    <div class="col-md-6"><strong>Location:</strong> <?php echo htmlspecialchars($repair['location']); ?></div>
                </div>

                <div class="mb-3">
                    <strong>Repair Description:</strong>
                    <p><?php echo nl2br(htmlspecialchars($repair['repair_description'])); ?></p>
                </div>

                <div class="mb-3">
                    <strong>Total Amount:</strong> <?php echo htmlspecialchars($repair['total_amount']); ?>
                </div>

                <h5>Photos</h5>
                <div class="row text-center mb-3">
                    <div class="col-md-6">
                        <strong>Repair Photo</strong><br>
                        <?php if (!empty($repair['repair_photo']) && file_exists("uploads/repairs/" . $repair['repair_photo'])): ?>
                            <img src="uploads/repairs/<?php echo htmlspecialchars($repair['repair_photo']); ?>" alt="Repair Photo" />
                        <?php else: ?>
                            <p><em>No repair photo available</em></p>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <strong>Bill Photo</strong><br>
                        <?php if (!empty($repair['bill_photo']) && file_exists("uploads/bills/" . $repair['bill_photo'])): ?>
                            <img src="uploads/bills/<?php echo htmlspecialchars($repair['bill_photo']); ?>" alt="Bill Photo" />
                        <?php else: ?>
                            <p><em>No bill photo available</em></p>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <div class="text-center">
                    <a href="repair.php?edit=<?php echo $repair['id']; ?>" class="btn btn-warning me-2">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    <a href="repair.php?delete=<?php echo $repair['id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this repair?')"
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
