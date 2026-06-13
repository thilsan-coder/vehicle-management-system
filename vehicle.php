<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
include "config/db.php";

// Helper function for safe file upload
function uploadFile($fileInputName, $uploadDir, $oldFileName = null) {
    if(isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] == 0){
        $filename = time() . '_' . basename($_FILES[$fileInputName]['name']);
        move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $uploadDir . $filename);
        return $filename;
    }
    // Return old filename if exists (edit case, no new upload)
    return $oldFileName;
}

// ADD VEHICLE
if(isset($_POST['save'])){
    $vehicle_no = $_POST['vehicle_no'];
    $reg_no = $_POST['reg_no'];
    $type = $_POST['type'];
    $model = $_POST['model'];
    $fuel = $_POST['fuel'];
    $status = $_POST['status'];
    $renew = $_POST['renew'];
    $end = $_POST['end'];
    $office = $_POST['office'];
    $section = $_POST['section'];
    $driver = $_POST['driver'];

    $licence = uploadFile('licence', 'uploads/licence/');
    $insurance = uploadFile('insurance', 'uploads/insurance/');
    $photo = uploadFile('photo', 'uploads/vehicle/');
    $crbook = uploadFile('crbook', 'uploads/crbook/');

    $sql = "INSERT INTO vehicles 
    (vehicle_no, reg_no, type, model, fuel_type, status, licence_copy, insurance_copy, vehicle_photo, cr_book, licence_renew, licence_end, office, section, driver_name)
    VALUES ('$vehicle_no', '$reg_no', '$type', '$model', '$fuel', '$status', '$licence', '$insurance', '$photo', '$crbook', '$renew', '$end', '$office', '$section', '$driver')";

    mysqli_query($conn, $sql);
    header("Location: vehicle.php");
    exit();
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM vehicles WHERE id=$id");
    header("Location: vehicle.php");
    exit();
}

// EDIT
$edit = false;
$data = null;
if(isset($_GET['edit'])){
    $edit = true;
    $id = $_GET['edit'];
    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM vehicles WHERE id=$id"));
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $vehicle_no = $_POST['vehicle_no'];
    $reg_no = $_POST['reg_no'];
    $type = $_POST['type'];
    $model = $_POST['model'];
    $fuel = $_POST['fuel'];
    $status = $_POST['status'];
    $renew = $_POST['renew'];
    $end = $_POST['end'];
    $office = $_POST['office'];
    $section = $_POST['section'];
    $driver = $_POST['driver'];

    $licence = uploadFile('licence', 'uploads/licence/', $_POST['old_licence']);
    $insurance = uploadFile('insurance', 'uploads/insurance/', $_POST['old_insurance']);
    $photo = uploadFile('photo', 'uploads/vehicle/', $_POST['old_photo']);
    $crbook = uploadFile('crbook', 'uploads/crbook/', $_POST['old_crbook']);

    $sql = "UPDATE vehicles SET
        vehicle_no='$vehicle_no',
        reg_no='$reg_no',
        type='$type',
        model='$model',
        fuel_type='$fuel',
        status='$status',
        licence_copy='$licence',
        insurance_copy='$insurance',
        vehicle_photo='$photo',
        cr_book='$crbook',
        licence_renew='$renew',
        licence_end='$end',
        office='$office',
        section='$section',
        driver_name='$driver'
        WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: vehicle.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicle Management</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.card-box{
    border-radius:15px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}
</style>

<script>
function showSection(){
    let office = document.getElementById("office").value;

    document.getElementById("rm").style.display = "none";
    document.getElementById("oic").style.display = "none";
    document.getElementById("mce").style.display = "none";

    if(office === "RM"){
        document.getElementById("rm").style.display = "block";
    }
    else if(office === "OIC"){
        document.getElementById("oic").style.display = "block";
    }
    else if(office === "MCE"){
        document.getElementById("mce").style.display = "block";
    }
}


function cancelEdit(){
    window.location.href = 'vehicle.php';
}
</script>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="topbar mb-3">
<h4><i class="fa-solid fa-car"></i> Vehicle Management</h4>
</div>

<div class="container-fluid">

<!-- ADD / EDIT VEHICLE FORM -->
<div class="card card-box p-4 mb-4">
<h5><i class="fa-solid fa-plus"></i> <?php echo $edit ? 'Edit Vehicle' : 'Add Vehicle'; ?></h5>
<form method="post" enctype="multipart/form-data" autocomplete="off">

<input type="hidden" name="id" value="<?php echo $edit ? $data['id'] : ''; ?>">
<!-- For keeping old files on edit -->
<input type="hidden" name="old_licence" value="<?php echo $edit ? $data['licence_copy'] : ''; ?>">
<input type="hidden" name="old_insurance" value="<?php echo $edit ? $data['insurance_copy'] : ''; ?>">
<input type="hidden" name="old_photo" value="<?php echo $edit ? $data['vehicle_photo'] : ''; ?>">
<input type="hidden" name="old_crbook" value="<?php echo $edit ? $data['cr_book'] : ''; ?>">

<div class="row">
    <div class="col-md-3 mb-3">
        <label for="vehicle_no" class="form-label">Vehicle Number</label>
        <input type="text" id="vehicle_no" name="vehicle_no" class="form-control" placeholder="Enter Vehicle Number" required
        value="<?php echo $edit ? htmlspecialchars($data['vehicle_no']) : ''; ?>">
    </div>

    <div class="col-md-3 mb-3">
        <label for="reg_no" class="form-label">Registration Number</label>
        <input type="text" id="reg_no" name="reg_no" class="form-control" placeholder="Enter Registration Number" required
        value="<?php echo $edit ? htmlspecialchars($data['reg_no']) : ''; ?>">
    </div>

    <div class="col-md-3 mb-3">
        <label for="type" class="form-label">Vehicle Type</label>
        <select id="type" name="type" class="form-control" required>
            <option value="">Select Vehicle Type</option>
            <?php
            $types = ['Double Cab','Lorry','Bike','Backhoe','Single Cab','Three Wheeler' ,'Tractor','Bowser','Van','Bus'];
            foreach($types as $t){
                $selected = ($edit && $data['type'] == $t) ? "selected" : "";
                echo "<option value='$t' $selected>$t</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-3 mb-3">
        <label for="model" class="form-label">Model</label>
        <input type="text" id="model" name="model" class="form-control" placeholder="Enter Model"
        value="<?php echo $edit ? htmlspecialchars($data['model']) : ''; ?>">
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <label for="fuel" class="form-label">Fuel Type</label>
        <select id="fuel" name="fuel" class="form-control" required>
            <option value="">Select Fuel Type</option>
            <?php
            $fuels = ['Petrol','Diesel','Electric'];
            foreach($fuels as $f){
                $selected = ($edit && $data['fuel_type'] == $f) ? "selected" : "";
                echo "<option value='$f' $selected>$f</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-3 mb-3">
        <label for="status" class="form-label">Vehicle Status</label>
        <select id="status" name="status" class="form-control" required>
            <option value="">Select Status</option>
            <?php
            $statusOptions = ['Active', 'Under Maintenance', 'Condemned'];
            foreach($statusOptions as $s){
                $selected = ($edit && $data['status'] == $s) ? "selected" : "";
                echo "<option value='$s' $selected>$s</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-3 mb-3">
        <label for="renew" class="form-label">Licence Renew Date</label>
        <input type="date" id="renew" name="renew" class="form-control"
        value="<?php echo $edit ? $data['licence_renew'] : ''; ?>">
    </div>

    <div class="col-md-3 mb-3">
        <label for="end" class="form-label">Licence End Date</label>
        <input type="date" id="end" name="end" class="form-control"
        value="<?php echo $edit ? $data['licence_end'] : ''; ?>">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="office" class="form-label">Office</label>
        <select id="office" name="office" onchange="showSection()" class="form-control" required>
            <option value="">Select Office</option>
            <?php
            $offices = ['RM', 'OIC', 'MCE'];
            foreach($offices as $o){
                $selected = ($edit && $data['office'] == $o) ? "selected" : "";
                $displayName = $o == 'RM' ? 'RM Office' : ($o == 'OIC' ? 'OIC Office' : 'MCE Office');
                echo "<option value='$o' $selected>$displayName</option>";
            }
            ?>
        </select>
    </div>

    <!-- RM Section -->
    <div class="col-md-4 mb-3" id="rm" style="display:none;">
        <label class="form-label">Section (RM)</label>
        <select name="section" class="form-control">
            <?php
            $sections_rm = ['RM-section', 'DE-section', 'COM-section'];
            foreach($sections_rm as $sec){
                $selected = ($edit && $data['section'] == $sec) ? "selected" : "";
                echo "<option value='$sec' $selected>$sec</option>";
            }
            ?>
        </select>
    </div>

    <!-- OIC Section -->
    <div class="col-md-4 mb-3" id="oic" style="display:none;">
        <label class="form-label">Section (OIC)</label>
        <select name="section" class="form-control">
            <?php
            $sections_oic = [
                "Polonnaruwa W.S.S","Polonnaruwa W.T.P",
                "Bendiwewa W.S.S","Bendiwewa W.T.P",
                "Minneriya W.S.S","Minneriya W.T.P",
                "Somawathiya W.S.S","Somawathiya W.T.P",
                "Medirigiriya W.S.S","Medirigiriya W.T.P",
                "Sewagama W.S.S","Sewagama W.T.P",
                "Bakamoona W.S.S","Bakamoona W.T.P",
                "Aralaganvila W.S.S","Aralaganvila W.T.P",
                "Gallella W.S.S","Gallella W.T.P",
                "Manampitiya W.S.S","Manampitiya W.T.P",
                "Dimbulagala W.S.S","Dimbulagala W.T.P"
            ];

            foreach($sections_oic as $sec){
                $selected = ($edit && $data['section'] == $sec) ? "selected" : "";
                echo "<option value='$sec' $selected>$sec</option>";
            }
            ?>
        </select>
    </div>

    <!-- MCE Section -->
    <div class="col-md-4 mb-3" id="mce" style="display:none;">
        <label class="form-label">Section (MCE)</label>
        <select name="section" class="form-control">
            <?php
            $sections_mce = ['Mechanical', 'Electrical', 'Workshop'];
            foreach($sections_mce as $sec){
                $selected = ($edit && $data['section'] == $sec) ? "selected" : "";
                echo "<option value='$sec' $selected>$sec</option>";
            }
            ?>
        </select>
    </div>
</div>


<div class="row">
    <div class="col-md-3 mb-3">
        <label for="driver" class="form-label">Driver Name</label>
        <input type="text" id="driver" name="driver" class="form-control" placeholder="Enter Driver Name"
        value="<?php echo $edit ? htmlspecialchars($data['driver_name']) : ''; ?>">
    </div>
    <div class="col-md-3 mb-3">
        <label for="licence" class="form-label">Vehicle Licence Image</label>
        <input type="file" id="licence" name="licence" class="form-control">
        <?php if($edit && !empty($data['licence_copy'])): ?>
        <small>Current: <a href="uploads/licence/<?php echo $data['licence_copy']; ?>" target="_blank"><?php echo $data['licence_copy']; ?></a></small>
        <?php endif; ?>
    </div>
    <div class="col-md-3 mb-3">
        <label for="insurance" class="form-label">Vehicle Insurance Image</label>
        <input type="file" id="insurance" name="insurance" class="form-control">
        <?php if($edit && !empty($data['insurance_copy'])): ?>
        <small>Current: <a href="uploads/insurance/<?php echo $data['insurance_copy']; ?>" target="_blank"><?php echo $data['insurance_copy']; ?></a></small>
        <?php endif; ?>
    </div>
    <div class="col-md-3 mb-3">
        <label for="photo" class="form-label">Vehicle Photo</label>
        <input type="file" id="photo" name="photo" class="form-control">
        <?php if($edit && !empty($data['vehicle_photo'])): ?>
        <small>Current: <a href="uploads/vehicle/<?php echo $data['vehicle_photo']; ?>" target="_blank"><?php echo $data['vehicle_photo']; ?></a></small>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="crbook" class="form-label">CR Book (PDF)</label>
        <input type="file" id="crbook" name="crbook" class="form-control" accept="application/pdf">
        <?php if($edit && !empty($data['cr_book'])): ?>
        <small>Current: <a href="uploads/crbook/<?php echo $data['cr_book']; ?>" target="_blank"><?php echo $data['cr_book']; ?></a></small>
        <?php endif; ?>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" name="<?php echo $edit ? 'update' : 'save'; ?>" class="btn btn-success">
        <i class="fa-solid fa-save"></i> <?php echo $edit ? 'Update Vehicle' : 'Add Vehicle'; ?>
    </button>
    <?php if($edit): ?>
    <button type="button" class="btn btn-secondary" onclick="cancelEdit()">Cancel</button>
    <?php endif; ?>
</div>

</form>
</div>

<!-- SEARCH -->
<div class="card card-box p-3 mb-3">
<form method="get" class="d-flex" autocomplete="off">
<input type="text" name="search" class="form-control me-2" placeholder="🔍 Search Vehicle Number" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
<button class="btn btn-primary"><i class="fa-solid fa-search"></i> Search</button>
</form>
</div>

<!-- VEHICLE LIST -->
<div class="card card-box p-3">
<h5><i class="fa-solid fa-list"></i> Vehicle List</h5>

<table class="table table-hover table-striped align-middle">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Vehicle No</th>
<th>Office</th>
<th>Driver</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$search = $_GET['search'] ?? "";
$search = mysqli_real_escape_string($conn, $search);
$res = mysqli_query($conn, "SELECT * FROM vehicles WHERE vehicle_no LIKE '%$search%' ORDER BY id DESC");

while($row = mysqli_fetch_assoc($res)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['vehicle_no']); ?></td>
<td><?php echo htmlspecialchars($row['office']); ?></td>
<td><?php echo htmlspecialchars($row['driver_name']); ?></td>
<td>
<a href="view_vehicle.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="View Details">
<i class="fa-solid fa-eye"></i>
</a>
<a href="vehicle.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit Vehicle">
<i class="fa-solid fa-pen"></i>
</a>
<a href="vehicle.php?delete=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this vehicle?')" 
class="btn btn-danger btn-sm" title="Delete Vehicle">
<i class="fa-solid fa-trash"></i>
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>

<script>
function showSection(){
    var office = document.getElementById("office").value;

    document.getElementById("rm").style.display = "none";
    document.getElementById("oic").style.display = "none";
    document.getElementById("mce").style.display = "none";

    if(office === "RM"){
        document.getElementById("rm").style.display = "block";
    }
    else if(office === "OIC"){
        document.getElementById("oic").style.display = "block";
    }
    else if(office === "MCE"){
        document.getElementById("mce").style.display = "block";
    }
}

function cancelEdit(){
    window.location.href = 'vehicle.php';
}

// Auto show correct section on edit
window.onload = function(){
    showSection();
}
</script>
