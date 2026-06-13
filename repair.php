<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "config/db.php";

// ADD REPAIR
if(isset($_POST['save'])){
    $repair_id = $_POST['repair_id'];
    $vehicle_reg = $_POST['vehicle_reg'];
    $repair_date = $_POST['repair_date'];
    $description = $_POST['description'];
    $total_amount = $_POST['total_amount'];
    $location = $_POST['location'];

    $repair_photo = $_FILES['repair_photo']['name'];
    $bill_photo = $_FILES['bill_photo']['name'];

    if($repair_photo){
        move_uploaded_file($_FILES['repair_photo']['tmp_name'], "uploads/repairs/".$repair_photo);
    }
    if($bill_photo){
        move_uploaded_file($_FILES['bill_photo']['tmp_name'], "uploads/bills/".$bill_photo);
    }

    mysqli_query($conn, "INSERT INTO repairs 
    (repair_id, vehicle_reg_no, repair_date, repair_photo, repair_description, total_amount, bill_photo, location) 
    VALUES 
    ('$repair_id', '$vehicle_reg', '$repair_date', '$repair_photo', '$description', '$total_amount', '$bill_photo', '$location')");

    header("Location: repair.php");
    exit();
}

// DELETE
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM repairs WHERE id=$id");
    header("Location: repair.php");
    exit();
}

// EDIT MODE
$edit = false;
if(isset($_GET['edit'])){
    $edit = true;
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM repairs WHERE id=$id");
    $repair_data = mysqli_fetch_assoc($res);
}

// UPDATE
if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $repair_id = $_POST['repair_id'];
    $vehicle_reg = $_POST['vehicle_reg'];
    $repair_date = $_POST['repair_date'];
    $description = $_POST['description'];
    $total_amount = $_POST['total_amount'];
    $location = $_POST['location'];

    // Handle repair photo update
    if(!empty($_FILES['repair_photo']['name'])){
        $repair_photo = $_FILES['repair_photo']['name'];
        move_uploaded_file($_FILES['repair_photo']['tmp_name'], "uploads/repairs/".$repair_photo);
        $repair_photo_sql = ", repair_photo='$repair_photo'";
    } else {
        $repair_photo_sql = "";
    }

    // Handle bill photo update
    if(!empty($_FILES['bill_photo']['name'])){
        $bill_photo = $_FILES['bill_photo']['name'];
        move_uploaded_file($_FILES['bill_photo']['tmp_name'], "uploads/bills/".$bill_photo);
        $bill_photo_sql = ", bill_photo='$bill_photo'";
    } else {
        $bill_photo_sql = "";
    }

    $query = "UPDATE repairs SET
        repair_id='$repair_id',
        vehicle_reg_no='$vehicle_reg',
        repair_date='$repair_date',
        repair_description='$description',
        total_amount='$total_amount',
        location='$location'
        $repair_photo_sql
        $bill_photo_sql
        WHERE id=$id";

    mysqli_query($conn, $query);
    header("Location: repair.php");
    exit();
}

// SEARCH
$search = $_GET['search'] ?? "";
$search_sql = "";
if($search){
    $search_safe = mysqli_real_escape_string($conn, $search);
    $search_sql = " WHERE repair_id LIKE '%$search_safe%' OR vehicle_reg_no LIKE '%$search_safe%'";
}

$repairs_res = mysqli_query($conn, "SELECT * FROM repairs $search_sql ORDER BY repair_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Repair Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        .card-box {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        img {
            max-width: 100px;
            border-radius: 5px;
            height: auto;
        }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content p-4">

    <h3><i class="fa-solid fa-wrench"></i> Repair Management</h3>

    <!-- Add / Edit Repair Form -->
    <div class="card card-box p-4 mb-4">
        <h5><?php echo $edit ? '<i class="fa-solid fa-pen"></i> Edit Repair' : '<i class="fa-solid fa-plus"></i> Add Repair'; ?></h5>
        <form method="post" enctype="multipart/form-data">
            <?php if($edit): ?>
                <input type="hidden" name="id" value="<?php echo $repair_data['id']; ?>">
            <?php endif; ?>

            <div class="row">
                <div class="col-md-4 mb-2">
                    <label>Repair ID</label>
                    <input type="text" name="repair_id" class="form-control" placeholder="Repair ID" required value="<?php echo $edit ? htmlspecialchars($repair_data['repair_id']) : ''; ?>">
                </div>
                <div class="col-md-4 mb-2">
                    <label>Vehicle Registration Number</label>
                    <input type="text" name="vehicle_reg" class="form-control" placeholder="Vehicle Registration Number" required value="<?php echo $edit ? htmlspecialchars($repair_data['vehicle_reg_no']) : ''; ?>">
                </div>
                <div class="col-md-4 mb-2">
                    <label>Repair Date</label>
                    <input type="date" name="repair_date" class="form-control" required value="<?php echo $edit ? $repair_data['repair_date'] : ''; ?>">
                </div>
            </div>

            <div class="mb-3">
                <label>Repair Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Description" required><?php echo $edit ? htmlspecialchars($repair_data['repair_description']) : ''; ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-2">
                    <label>Total Amount</label>
                    <input type="number" step="0.01" name="total_amount" class="form-control" placeholder="Total Amount" required value="<?php echo $edit ? htmlspecialchars($repair_data['total_amount']) : ''; ?>">
                </div>
                <div class="col-md-4 mb-2">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" placeholder="Location" required value="<?php echo $edit ? htmlspecialchars($repair_data['location']) : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-2">
                    <label>Repair Photo</label>
                    <input type="file" name="repair_photo" class="form-control" <?php echo $edit ? '' : 'required'; ?>>
                    <?php if($edit && !empty($repair_data['repair_photo']) && file_exists("uploads/repairs/".$repair_data['repair_photo'])): ?>
                        <img src="uploads/repairs/<?php echo htmlspecialchars($repair_data['repair_photo']); ?>" alt="Repair Photo" class="mt-2" />
                    <?php endif; ?>
                </div>
                <div class="col-md-3 mb-2">
                    <label>Bill Photo</label>
                    <input type="file" name="bill_photo" class="form-control" <?php echo $edit ? '' : 'required'; ?>>
                    <?php if($edit && !empty($repair_data['bill_photo']) && file_exists("uploads/bills/".$repair_data['bill_photo'])): ?>
                        <img src="uploads/bills/<?php echo htmlspecialchars($repair_data['bill_photo']); ?>" alt="Bill Photo" class="mt-2" />
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" name="<?php echo $edit ? 'update' : 'save'; ?>" class="btn btn-success mt-3">
                <i class="fa-solid fa-save"></i> <?php echo $edit ? 'Update Repair' : 'Add Repair'; ?>
            </button>

            <?php if($edit): ?>
                <a href="repair.php" class="btn btn-secondary mt-3 ms-2">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Search -->
    <div class="card card-box p-3 mb-3">
        <form method="get" class="d-flex" autocomplete="off">
            <input type="text" name="search" class="form-control me-2" placeholder="🔍 Search by Repair ID or Vehicle Reg Number" value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-primary"><i class="fa-solid fa-search"></i> Search</button>
        </form>
    </div>

    <!-- Repair List -->
    <div class="card card-box p-3">
        <h5><i class="fa-solid fa-list"></i> Repair List</h5>
        <table class="table table-hover table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Repair ID</th>
                    <th>Vehicle Reg No</th>
                    <th>Repair Date</th>
                    <th>Total Amount</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($repairs_res) > 0): ?>
                    <?php while($repair = mysqli_fetch_assoc($repairs_res)): ?>
                        <tr>
                            <td><?php echo $repair['id']; ?></td>
                            <td><?php echo htmlspecialchars($repair['repair_id']); ?></td>
                            <td><?php echo htmlspecialchars($repair['vehicle_reg_no']); ?></td>
                            <td><?php echo htmlspecialchars($repair['repair_date']); ?></td>
                            <td><?php echo htmlspecialchars($repair['total_amount']); ?></td>
                            <td><?php echo htmlspecialchars($repair['location']); ?></td>
                            <td>
                                <a href="view_repair.php?id=<?php echo $repair['id']; ?>" class="btn btn-info btn-sm" title="View"><i class="fa-solid fa-eye"></i></a>
                                <a href="repair.php?edit=<?php echo $repair['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <a href="repair.php?delete=<?php echo $repair['id']; ?>" onclick="return confirm('Delete this repair?')" class="btn btn-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No repair records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
