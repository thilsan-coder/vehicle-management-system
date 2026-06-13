<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "config/db.php";

// ADD DRIVER
if(isset($_POST['save'])){
    $fullname = $_POST['fullname'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $status = $_POST['status'];
    $driving_licence_no = $_POST['driving_licence_no'];
    $nic = $_POST['nic'];
    $licence_type = $_POST['licence_type'];

    $profile_photo = $_FILES['profile_photo']['name'];
    $licence_copy = $_FILES['licence_copy']['name'];

    // Upload files
    if($profile_photo){
        move_uploaded_file($_FILES['profile_photo']['tmp_name'], "uploads/driver_photos/".$profile_photo);
    }
    if($licence_copy){
        move_uploaded_file($_FILES['licence_copy']['tmp_name'], "uploads/licence/".$licence_copy);
    }

    $query = "INSERT INTO drivers 
    (full_name, dob, contact_number, address, status, profile_photo, driving_licence_no, nic, licence_type, licence_copy)
    VALUES
    ('$fullname', '$dob', '$contact', '$address', '$status', '$profile_photo', '$driving_licence_no', '$nic', '$licence_type', '$licence_copy')";
    mysqli_query($conn, $query);
    header("Location: driver.php");
    exit();
}

// DELETE DRIVER
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM drivers WHERE id=$id");
    header("Location: driver.php");
    exit();
}

// EDIT MODE
$edit = false;
if(isset($_GET['edit'])){
    $edit = true;
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM drivers WHERE id=$id");
    $driver_data = mysqli_fetch_assoc($res);
}

// UPDATE DRIVER
if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $fullname = $_POST['fullname'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $status = $_POST['status'];
    $driving_licence_no = $_POST['driving_licence_no'];
    $nic = $_POST['nic'];
    $licence_type = $_POST['licence_type'];

    // Handle profile photo update
    if(!empty($_FILES['profile_photo']['name'])){
        $profile_photo = $_FILES['profile_photo']['name'];
        move_uploaded_file($_FILES['profile_photo']['tmp_name'], "uploads/driver_photos/".$profile_photo);
        $profile_photo_sql = ", profile_photo='$profile_photo'";
    } else {
        $profile_photo_sql = "";
    }

    // Handle licence copy update
    if(!empty($_FILES['licence_copy']['name'])){
        $licence_copy = $_FILES['licence_copy']['name'];
        move_uploaded_file($_FILES['licence_copy']['tmp_name'], "uploads/licence/".$licence_copy);
        $licence_copy_sql = ", licence_copy='$licence_copy'";
    } else {
        $licence_copy_sql = "";
    }

    $query = "UPDATE drivers SET 
    full_name='$fullname', 
    dob='$dob', 
    contact_number='$contact', 
    address='$address', 
    status='$status',
    driving_licence_no='$driving_licence_no',
    nic='$nic',
    licence_type='$licence_type'
    $profile_photo_sql
    $licence_copy_sql
    WHERE id=$id";

    mysqli_query($conn, $query);
    header("Location: driver.php");
    exit();
}

// SEARCH
$search = $_GET['search'] ?? "";
$search_sql = "";
if($search){
    $search_safe = mysqli_real_escape_string($conn, $search);
    $search_sql = " WHERE full_name LIKE '%$search_safe%' OR nic LIKE '%$search_safe%'";
}

$drivers_res = mysqli_query($conn, "SELECT * FROM drivers $search_sql ORDER BY full_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Driver Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .card-box {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        img {
            max-width: 100px;
            height: auto;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content p-4">

    <h3><i class="fa-solid fa-id-card"></i> Driver Management</h3>

    <!-- Add / Edit Driver Form -->
    <div class="card card-box p-4 mb-4">
        <h5>
            <?php echo $edit ? '<i class="fa-solid fa-pen"></i> Edit Driver' : '<i class="fa-solid fa-plus"></i> Add Driver'; ?>
        </h5>
        <form method="post" enctype="multipart/form-data">

            <?php if($edit): ?>
                <input type="hidden" name="id" value="<?php echo $driver_data['id']; ?>">
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Full Name</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Full Name" required
                           value="<?php echo $edit ? htmlspecialchars($driver_data['full_name']) : ''; ?>">
                </div>

                <div class="col-md-6 mb-2">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" required
                           value="<?php echo $edit ? $driver_data['dob'] : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Contact Number</label>
                    <input type="text" name="contact" class="form-control" placeholder="Contact Number" required
                           value="<?php echo $edit ? htmlspecialchars($driver_data['contact_number']) : ''; ?>">
                </div>

                <div class="col-md-6 mb-2">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" placeholder="Address" required
                           value="<?php echo $edit ? htmlspecialchars($driver_data['address']) : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">Select Status</option>
                        <?php
                        $statuses = ['Permanent', 'Temporary', 'Contract Basic'];
                        foreach ($statuses as $status) {
                            $selected = ($edit && $driver_data['status'] === $status) ? 'selected' : '';
                            echo "<option value=\"$status\" $selected>$status</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-4 mb-2">
                    <label>Driving Licence Number</label>
                    <input type="text" name="driving_licence_no" class="form-control" placeholder="Licence Number" required
                           value="<?php echo $edit ? htmlspecialchars($driver_data['driving_licence_no']) : ''; ?>">
                </div>

                <div class="col-md-4 mb-2">
                    <label>NIC Number</label>
                    <input type="text" name="nic" class="form-control" placeholder="NIC Number" required
                           value="<?php echo $edit ? htmlspecialchars($driver_data['nic']) : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Licence Type</label>
                    <input type="text" name="licence_type" class="form-control" placeholder="Licence Type" required
                           value="<?php echo $edit ? htmlspecialchars($driver_data['licence_type']) : ''; ?>">
                </div>

                <div class="col-md-3 mb-2">
                    <label>Profile Photo</label>
                    <input type="file" name="profile_photo" class="form-control" <?php echo $edit ? '' : 'required'; ?>>
                    <?php
                    if($edit && !empty($driver_data['profile_photo']) && file_exists("uploads/driver_photos/".$driver_data['profile_photo'])){
                        echo "<img src='uploads/driver_photos/".htmlspecialchars($driver_data['profile_photo'])."' alt='Profile Photo' class='mt-2'>";
                    }
                    ?>
                </div>

                <div class="col-md-3 mb-2">
                    <label>Licence Copy Photo</label>
                    <input type="file" name="licence_copy" class="form-control" <?php echo $edit ? '' : 'required'; ?>>
                    <?php
                    if($edit && !empty($driver_data['licence_copy']) && file_exists("uploads/licence/".$driver_data['licence_copy'])){
                        echo "<img src='uploads/licence/".htmlspecialchars($driver_data['licence_copy'])."' alt='Licence Copy' class='mt-2'>";
                    }
                    ?>
                </div>
            </div>

            <button type="submit" name="<?php echo $edit ? 'update' : 'save'; ?>" class="btn btn-success mt-3">
                <i class="fa-solid fa-save"></i> <?php echo $edit ? 'Update Driver' : 'Add Driver'; ?>
            </button>

            <?php if($edit): ?>
                <a href="driver.php" class="btn btn-secondary mt-3 ms-2">Cancel</a>
            <?php endif; ?>

        </form>
    </div>

    <!-- Search -->
    <div class="card card-box p-3 mb-3">
        <form method="get" class="d-flex" autocomplete="off">
            <input type="text" name="search" class="form-control me-2" placeholder="🔍 Search by Full Name or NIC" value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-primary"><i class="fa-solid fa-search"></i> Search</button>
        </form>
    </div>

    <!-- Driver List -->
    <div class="card card-box p-3">
        <h5><i class="fa-solid fa-list"></i> Driver List</h5>
        <table class="table table-hover table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Full Name</th>
                    <th>DOB</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>NIC</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($drivers_res) > 0): ?>
                    <?php while($driver = mysqli_fetch_assoc($drivers_res)): ?>
                        <tr>
                            <td><?php echo $driver['id']; ?></td>
                            <td>
                                <?php
                                if(!empty($driver['profile_photo']) && file_exists("uploads/driver_photos/".$driver['profile_photo'])){
                                    echo "<img src='uploads/driver_photos/".htmlspecialchars($driver['profile_photo'])."' alt='Profile Photo'>";
                                } else {
                                    echo "<i class='fa-solid fa-user fa-2x text-secondary'></i>";
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($driver['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($driver['dob']); ?></td>
                            <td><?php echo htmlspecialchars($driver['contact_number']); ?></td>
                            <td><?php echo htmlspecialchars($driver['status']); ?></td>
                            <td><?php echo htmlspecialchars($driver['nic']); ?></td>
                            <td>
                                <a href="view_driver.php?id=<?php echo $driver['id']; ?>" class="btn btn-info btn-sm" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="driver.php?edit=<?php echo $driver['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="driver.php?delete=<?php echo $driver['id']; ?>" 
                                   onclick="return confirm('Delete this driver?')" 
                                   class="btn btn-danger btn-sm" title="Delete">
                                   <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">No drivers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
