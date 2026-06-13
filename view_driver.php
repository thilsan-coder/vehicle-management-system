<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: driver.php");
    exit();
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM drivers WHERE id=$id");
$driver = mysqli_fetch_assoc($result);

if (!$driver) {
    echo "<div class='alert alert-danger m-4'>Driver not found!</div>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Driver Details</title>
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
            border: 1px solid #ccc;
            border-radius: 5px;
            max-width: 150px;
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

        <!-- Main content -->
        <div class="col-md-10 p-4">

            <h2 class="mb-3"><i class="fa-solid fa-id-card"></i> Driver Full Details</h2>
            <a href="driver.php" class="btn btn-secondary mb-3"><i class="fa-solid fa-arrow-left"></i> Back</a>

            <div class="detail-box">

                <div class="row mb-3">
                    <div class="col-md-6"><strong>Full Name:</strong> <?php echo htmlspecialchars($driver['full_name']); ?></div>
                    <div class="col-md-6"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($driver['dob']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6"><strong>Contact Number:</strong> <?php echo htmlspecialchars($driver['contact_number']); ?></div>
                    <div class="col-md-6"><strong>Address:</strong> <?php echo htmlspecialchars($driver['address']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4"><strong>Status:</strong> <?php echo htmlspecialchars($driver['status']); ?></div>
                    <div class="col-md-4"><strong>Driving Licence Number:</strong> <?php echo htmlspecialchars($driver['driving_licence_no']); ?></div>
                    <div class="col-md-4"><strong>NIC Number:</strong> <?php echo htmlspecialchars($driver['nic']); ?></div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4"><strong>Licence Type:</strong> <?php echo htmlspecialchars($driver['licence_type']); ?></div>
                </div>

                <h5>Photos</h5>
                <div class="row text-center mb-3">

                    <div class="col-md-6">
                        <strong>Profile Photo</strong><br>
                        <?php if (!empty($driver['profile_photo']) && file_exists("uploads/driver_photos/" . $driver['profile_photo'])): ?>
                            <img src="uploads/driver_photos/<?php echo htmlspecialchars($driver['profile_photo']); ?>" alt="Profile Photo" />
                        <?php else: ?>
                            <p><em>No profile photo available</em></p>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <strong>Licence Copy</strong><br>
                        <?php if (!empty($driver['licence_copy']) && file_exists("uploads/licence/" . $driver['licence_copy'])): ?>
                            <img src="uploads/licence/<?php echo htmlspecialchars($driver['licence_copy']); ?>" alt="Licence Copy" />
                        <?php else: ?>
                            <p><em>No licence copy available</em></p>
                        <?php endif; ?>
                    </div>

                </div>

                <hr>

                <div class="text-center">
                    <a href="driver.php?edit=<?php echo $driver['id']; ?>" class="btn btn-warning me-2">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    <a href="driver.php?delete=<?php echo $driver['id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this driver?')"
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

