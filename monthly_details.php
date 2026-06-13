<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "config/db.php";

// Helper function to sanitize input
function clean($data){
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Handle POST for each form: distinguish by hidden input 'form_type'
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type'])){

    $form = $_POST['form_type'];

    switch($form){

        case 'running_vehicles':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $vehicle_reg_no = clean($_POST['vehicle_reg_no']);
            $office = clean($_POST['office']);
            $division = clean($_POST['division']);

            if($id > 0){ // Update
                mysqli_query($conn, "UPDATE running_vehicles SET vehicle_reg_no='$vehicle_reg_no', office='$office', division='$division' WHERE id=$id");
            } else { // Insert
                mysqli_query($conn, "INSERT INTO running_vehicles (vehicle_reg_no, office, division) VALUES ('$vehicle_reg_no', '$office', '$division')");
            }
            header("Location: monthly_details.php#running_vehicles_tab");
            exit();
        break;

        case 'fuel_usage':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $vehicle_reg_no = clean($_POST['vehicle_reg_no']);
            $fuel_type = clean($_POST['fuel_type']);
            $total_usage = (float)$_POST['total_usage'];
            $cost = (float)$_POST['cost'];
            $month = (int)$_POST['month'];
            $year = (int)$_POST['year'];

            if($id > 0){
                mysqli_query($conn, "UPDATE fuel_usage SET vehicle_reg_no='$vehicle_reg_no', fuel_type='$fuel_type', total_usage=$total_usage, cost=$cost, month=$month, year=$year WHERE id=$id");
            } else {
                mysqli_query($conn, "INSERT INTO fuel_usage (vehicle_reg_no, fuel_type, total_usage, cost, month, year) VALUES ('$vehicle_reg_no', '$fuel_type', $total_usage, $cost, $month, $year)");
            }
            header("Location: monthly_details.php#fuel_usage_tab");
            exit();
        break;

        case 'vehicle_operator':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $driver_id = clean($_POST['driver_id']);
            $licence_number = clean($_POST['licence_number']);
            $vehicle_reg_no = clean($_POST['vehicle_reg_no']);

            if($id > 0){
                mysqli_query($conn, "UPDATE vehicle_operator SET driver_id='$driver_id', licence_number='$licence_number', vehicle_reg_no='$vehicle_reg_no' WHERE id=$id");
            } else {
                mysqli_query($conn, "INSERT INTO vehicle_operator (driver_id, licence_number, vehicle_reg_no) VALUES ('$driver_id', '$licence_number', '$vehicle_reg_no')");
            }
            header("Location: monthly_details.php#vehicle_operator_tab");
            exit();
        break;

        case 'repair_details':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $vehicle_reg_no = clean($_POST['vehicle_reg_no']);
            $number_of_services = (int)$_POST['number_of_services'];
            $service_cost = (float)$_POST['service_cost'];
            $repair_cost = (float)$_POST['repair_cost'];
            $spare_parts_cost = (float)$_POST['spare_parts_cost'];
            $month = (int)$_POST['month'];
            $year = (int)$_POST['year'];

            if($id > 0){
                mysqli_query($conn, "UPDATE repair_details SET vehicle_reg_no='$vehicle_reg_no', number_of_services=$number_of_services, service_cost=$service_cost, repair_cost=$repair_cost, spare_parts_cost=$spare_parts_cost, month=$month, year=$year WHERE id=$id");
            } else {
                mysqli_query($conn, "INSERT INTO repair_details (vehicle_reg_no, number_of_services, service_cost, repair_cost, spare_parts_cost, month, year) VALUES ('$vehicle_reg_no', $number_of_services, $service_cost, $repair_cost, $spare_parts_cost, $month, $year)");
            }
            header("Location: monthly_details.php#repair_details_tab");
            exit();
        break;

        case 'running_details':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $vehicle_reg_no = clean($_POST['vehicle_reg_no']);
            $month = (int)$_POST['month'];
            $year = (int)$_POST['year'];
            $opening_km = (int)$_POST['opening_km'];
            $closing_km = (int)$_POST['closing_km'];
            $total_km = $closing_km - $opening_km;

            if($id > 0){
                mysqli_query($conn, "UPDATE running_details SET vehicle_reg_no='$vehicle_reg_no', month=$month, year=$year, opening_km=$opening_km, closing_km=$closing_km, total_km=$total_km WHERE id=$id");
            } else {
                mysqli_query($conn, "INSERT INTO running_details (vehicle_reg_no, month, year, opening_km, closing_km, total_km) VALUES ('$vehicle_reg_no', $month, $year, $opening_km, $closing_km, $total_km)");
            }
            header("Location: monthly_details.php#running_details_tab");
            exit();
        break;
    }
}

// Handle delete for all tabs via GET ?delete_id= & type=

if(isset($_GET['delete_id'], $_GET['type'])){
    $id = (int)$_GET['delete_id'];
    $type = $_GET['type'];

    $allowed_types = ['running_vehicles', 'fuel_usage', 'vehicle_operator', 'repair_details', 'running_details'];
    if(in_array($type, $allowed_types)){
        mysqli_query($conn, "DELETE FROM $type WHERE id=$id");
    }

    header("Location: monthly_details.php#$type"."_tab");
    exit();
}

// Fetch data for each tab for listing
$running_vehicles = mysqli_query($conn, "SELECT * FROM running_vehicles ORDER BY id DESC");
$fuel_usage = mysqli_query($conn, "SELECT * FROM fuel_usage ORDER BY year DESC, month DESC");
$vehicle_operator = mysqli_query($conn, "SELECT * FROM vehicle_operator ORDER BY id DESC");
$repair_details = mysqli_query($conn, "SELECT * FROM repair_details ORDER BY year DESC, month DESC");
$running_details = mysqli_query($conn, "SELECT * FROM running_details ORDER BY year DESC, month DESC");

// Edit handling - if ?edit_id & ?type are present, fetch data to pre-fill form
$edit_data = null;
$edit_type = null;
if(isset($_GET['edit_id'], $_GET['type'])){
    $edit_id = (int)$_GET['edit_id'];
    $edit_type = $_GET['type'];
    $allowed_types = ['running_vehicles', 'fuel_usage', 'vehicle_operator', 'repair_details', 'running_details'];
    if(in_array($edit_type, $allowed_types)){
        $res = mysqli_query($conn, "SELECT * FROM $edit_type WHERE id=$edit_id");
        if(mysqli_num_rows($res) == 1){
            $edit_data = mysqli_fetch_assoc($res);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monthly Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content p-4">

<h2>Monthly Details Management</h2>

<!-- Tabs nav -->
<ul class="nav nav-tabs" id="monthlyTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link <?php echo (!$edit_type || $edit_type=='running_vehicles') ? 'active' : ''; ?>" id="running_vehicles_tab-btn" data-bs-toggle="tab" data-bs-target="#running_vehicles_tab" type="button" role="tab">Running Vehicles</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link <?php echo ($edit_type=='fuel_usage') ? 'active' : ''; ?>" id="fuel_usage_tab-btn" data-bs-toggle="tab" data-bs-target="#fuel_usage_tab" type="button" role="tab">Fuel Usage</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link <?php echo ($edit_type=='vehicle_operator') ? 'active' : ''; ?>" id="vehicle_operator_tab-btn" data-bs-toggle="tab" data-bs-target="#vehicle_operator_tab" type="button" role="tab">Vehicle Operator</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link <?php echo ($edit_type=='repair_details') ? 'active' : ''; ?>" id="repair_details_tab-btn" data-bs-toggle="tab" data-bs-target="#repair_details_tab" type="button" role="tab">Repair Details</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link <?php echo ($edit_type=='running_details') ? 'active' : ''; ?>" id="running_details_tab-btn" data-bs-toggle="tab" data-bs-target="#running_details_tab" type="button" role="tab">Running Details</button>
  </li>
</ul>

<!-- Tabs content -->
<div class="tab-content pt-3">

  <!-- Running Vehicles Tab -->
  <div class="tab-pane fade <?php echo (!$edit_type || $edit_type=='running_vehicles') ? 'show active' : ''; ?>" id="running_vehicles_tab" role="tabpanel">
    <h4>Running Vehicles</h4>
    <form method="post" class="mb-3">
      <input type="hidden" name="form_type" value="running_vehicles" />
      <input type="hidden" name="id" value="<?php echo ($edit_type=='running_vehicles' && $edit_data) ? $edit_data['id'] : ''; ?>" />
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <input type="text" name="vehicle_reg_no" class="form-control" placeholder="Vehicle Registration Number" required
                 value="<?php echo ($edit_type=='running_vehicles' && $edit_data) ? htmlspecialchars($edit_data['vehicle_reg_no']) : ''; ?>" />
        </div>
        <div class="col-md-4">
          <select name="office" class="form-select" required>
            <option value="">Select Office</option>
            <?php
            $offices = ['RM Office', 'OIC Office', 'MCE Office'];
            foreach($offices as $office){
                $selected = ($edit_type=='running_vehicles' && $edit_data && $edit_data['office'] == $office) ? 'selected' : '';
                echo "<option value=\"$office\" $selected>$office</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-4">
          <input type="text" name="division" class="form-control" placeholder="Division" required
                 value="<?php echo ($edit_type=='running_vehicles' && $edit_data) ? htmlspecialchars($edit_data['division']) : ''; ?>" />
        </div>
      </div>
      <button type="submit" class="btn btn-success mt-3"><?php echo ($edit_type=='running_vehicles') ? 'Update' : 'Add'; ?></button>
      <?php if($edit_type=='running_vehicles'): ?>
        <a href="monthly_details.php#running_vehicles_tab" class="btn btn-secondary mt-3 ms-2">Cancel</a>
      <?php endif; ?>
    </form>

    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Vehicle Reg No</th><th>Office</th><th>Division</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php while($row = mysqli_fetch_assoc($running_vehicles)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['vehicle_reg_no']); ?></td>
          <td><?php echo htmlspecialchars($row['office']); ?></td>
          <td><?php echo htmlspecialchars($row['division']); ?></td>
          <td>
            <a href="monthly_details.php?edit_id=<?php echo $row['id']; ?>&type=running_vehicles#running_vehicles_tab" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
            <a href="monthly_details.php?delete_id=<?php echo $row['id']; ?>&type=running_vehicles#running_vehicles_tab" onclick="return confirm('Delete this entry?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Fuel Usage Tab -->
  <div class="tab-pane fade <?php echo ($edit_type=='fuel_usage') ? 'show active' : ''; ?>" id="fuel_usage_tab" role="tabpanel">
    <h4>Fuel Usage</h4>
    <form method="post" class="mb-3">
      <input type="hidden" name="form_type" value="fuel_usage" />
      <input type="hidden" name="id" value="<?php echo ($edit_type=='fuel_usage' && $edit_data) ? $edit_data['id'] : ''; ?>" />
      <div class="row g-3 align-items-center">
        <div class="col-md-3">
          <input type="text" name="vehicle_reg_no" class="form-control" placeholder="Vehicle Registration Number" required
                 value="<?php echo ($edit_type=='fuel_usage' && $edit_data) ? htmlspecialchars($edit_data['vehicle_reg_no']) : ''; ?>" />
        </div>
        <div class="col-md-3">
          <select name="fuel_type" class="form-select" required>
            <option value="">Select Fuel Type</option>
            <?php
            $fuels = ['Petrol', 'Diesel', 'Electric'];
            foreach($fuels as $fuel){
                $selected = ($edit_type=='fuel_usage' && $edit_data && $edit_data['fuel_type'] == $fuel) ? 'selected' : '';
                echo "<option value=\"$fuel\" $selected>$fuel</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <input type="number" step="0.01" name="total_usage" class="form-control" placeholder="Total Usage" required
                 value="<?php echo ($edit_type=='fuel_usage' && $edit_data) ? htmlspecialchars($edit_data['total_usage']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" step="0.01" name="cost" class="form-control" placeholder="Cost" required
                 value="<?php echo ($edit_type=='fuel_usage' && $edit_data) ? htmlspecialchars($edit_data['cost']) : ''; ?>" />
        </div>
        <div class="col-md-1">
          <input type="number" min="1" max="12" name="month" class="form-control" placeholder="Month" required
                 value="<?php echo ($edit_type=='fuel_usage' && $edit_data) ? htmlspecialchars($edit_data['month']) : ''; ?>" />
        </div>
        <div class="col-md-1">
          <input type="number" min="2000" max="2100" name="year" class="form-control" placeholder="Year" required
                 value="<?php echo ($edit_type=='fuel_usage' && $edit_data) ? htmlspecialchars($edit_data['year']) : ''; ?>" />
        </div>
      </div>
      <button type="submit" class="btn btn-success mt-3"><?php echo ($edit_type=='fuel_usage') ? 'Update' : 'Add'; ?></button>
      <?php if($edit_type=='fuel_usage'): ?>
        <a href="monthly_details.php#fuel_usage_tab" class="btn btn-secondary mt-3 ms-2">Cancel</a>
      <?php endif; ?>
    </form>

    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Vehicle Reg No</th><th>Fuel Type</th><th>Total Usage</th><th>Cost</th><th>Month</th><th>Year</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php while($row = mysqli_fetch_assoc($fuel_usage)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['vehicle_reg_no']); ?></td>
          <td><?php echo htmlspecialchars($row['fuel_type']); ?></td>
          <td><?php echo $row['total_usage']; ?></td>
          <td><?php echo $row['cost']; ?></td>
          <td><?php echo $row['month']; ?></td>
          <td><?php echo $row['year']; ?></td>
          <td>
            <a href="monthly_details.php?edit_id=<?php echo $row['id']; ?>&type=fuel_usage#fuel_usage_tab" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
            <a href="monthly_details.php?delete_id=<?php echo $row['id']; ?>&type=fuel_usage#fuel_usage_tab" onclick="return confirm('Delete this entry?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Vehicle Operator Tab -->
  <div class="tab-pane fade <?php echo ($edit_type=='vehicle_operator') ? 'show active' : ''; ?>" id="vehicle_operator_tab" role="tabpanel">
    <h4>Vehicle Operator</h4>
    <form method="post" class="mb-3">
      <input type="hidden" name="form_type" value="vehicle_operator" />
      <input type="hidden" name="id" value="<?php echo ($edit_type=='vehicle_operator' && $edit_data) ? $edit_data['id'] : ''; ?>" />
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <input type="text" name="driver_id" class="form-control" placeholder="Driver ID" required
                 value="<?php echo ($edit_type=='vehicle_operator' && $edit_data) ? htmlspecialchars($edit_data['driver_id']) : ''; ?>" />
        </div>
        <div class="col-md-4">
          <input type="text" name="licence_number" class="form-control" placeholder="Licence Number" required
                 value="<?php echo ($edit_type=='vehicle_operator' && $edit_data) ? htmlspecialchars($edit_data['licence_number']) : ''; ?>" />
        </div>
        <div class="col-md-4">
          <input type="text" name="vehicle_reg_no" class="form-control" placeholder="Vehicle Registration Number" required
                 value="<?php echo ($edit_type=='vehicle_operator' && $edit_data) ? htmlspecialchars($edit_data['vehicle_reg_no']) : ''; ?>" />
        </div>
      </div>
      <button type="submit" class="btn btn-success mt-3"><?php echo ($edit_type=='vehicle_operator') ? 'Update' : 'Add'; ?></button>
      <?php if($edit_type=='vehicle_operator'): ?>
        <a href="monthly_details.php#vehicle_operator_tab" class="btn btn-secondary mt-3 ms-2">Cancel</a>
      <?php endif; ?>
    </form>

    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Driver ID</th><th>Licence Number</th><th>Vehicle Reg No</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php while($row = mysqli_fetch_assoc($vehicle_operator)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['driver_id']); ?></td>
          <td><?php echo htmlspecialchars($row['licence_number']); ?></td>
          <td><?php echo htmlspecialchars($row['vehicle_reg_no']); ?></td>
          <td>
            <a href="monthly_details.php?edit_id=<?php echo $row['id']; ?>&type=vehicle_operator#vehicle_operator_tab" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
            <a href="monthly_details.php?delete_id=<?php echo $row['id']; ?>&type=vehicle_operator#vehicle_operator_tab" onclick="return confirm('Delete this entry?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Repair Details Tab -->
  <div class="tab-pane fade <?php echo ($edit_type=='repair_details') ? 'show active' : ''; ?>" id="repair_details_tab" role="tabpanel">
    <h4>Repair Details</h4>
    <form method="post" class="mb-3">
      <input type="hidden" name="form_type" value="repair_details" />
      <input type="hidden" name="id" value="<?php echo ($edit_type=='repair_details' && $edit_data) ? $edit_data['id'] : ''; ?>" />
      <div class="row g-3 align-items-center">
        <div class="col-md-3">
          <input type="text" name="vehicle_reg_no" class="form-control" placeholder="Vehicle Registration Number" required
                 value="<?php echo ($edit_type=='repair_details' && $edit_data) ? htmlspecialchars($edit_data['vehicle_reg_no']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" name="number_of_services" class="form-control" placeholder="Number of Services" required
                 value="<?php echo ($edit_type=='repair_details' && $edit_data) ? htmlspecialchars($edit_data['number_of_services']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" step="0.01" name="service_cost" class="form-control" placeholder="Service Cost" required
                 value="<?php echo ($edit_type=='repair_details' && $edit_data) ? htmlspecialchars($edit_data['service_cost']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" step="0.01" name="repair_cost" class="form-control" placeholder="Repair Cost" required
                 value="<?php echo ($edit_type=='repair_details' && $edit_data) ? htmlspecialchars($edit_data['repair_cost']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" step="0.01" name="spare_parts_cost" class="form-control" placeholder="Spare Parts Cost" required
                 value="<?php echo ($edit_type=='repair_details' && $edit_data) ? htmlspecialchars($edit_data['spare_parts_cost']) : ''; ?>" />
        </div>
        <div class="col-md-1">
          <input type="number" min="1" max="12" name="month" class="form-control" placeholder="Month" required
                 value="<?php echo ($edit_type=='repair_details' && $edit_data) ? htmlspecialchars($edit_data['month']) : ''; ?>" />
        </div>
        <div class="col-md-1">
          <input type="number" min="2000" max="2100" name="year" class="form-control" placeholder="Year" required
                 value="<?php echo ($edit_type=='repair_details' && $edit_data) ? htmlspecialchars($edit_data['year']) : ''; ?>" />
        </div>
      </div>
      <button type="submit" class="btn btn-success mt-3"><?php echo ($edit_type=='repair_details') ? 'Update' : 'Add'; ?></button>
      <?php if($edit_type=='repair_details'): ?>
        <a href="monthly_details.php#repair_details_tab" class="btn btn-secondary mt-3 ms-2">Cancel</a>
      <?php endif; ?>
    </form>

    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Vehicle Reg No</th><th>Services</th><th>Service Cost</th><th>Repair Cost</th><th>Spare Parts Cost</th><th>Month</th><th>Year</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php while($row = mysqli_fetch_assoc($repair_details)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['vehicle_reg_no']); ?></td>
          <td><?php echo $row['number_of_services']; ?></td>
          <td><?php echo $row['service_cost']; ?></td>
          <td><?php echo $row['repair_cost']; ?></td>
          <td><?php echo $row['spare_parts_cost']; ?></td>
          <td><?php echo $row['month']; ?></td>
          <td><?php echo $row['year']; ?></td>
          <td>
            <a href="monthly_details.php?edit_id=<?php echo $row['id']; ?>&type=repair_details#repair_details_tab" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
            <a href="monthly_details.php?delete_id=<?php echo $row['id']; ?>&type=repair_details#repair_details_tab" onclick="return confirm('Delete this entry?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Running Details Tab -->
  <div class="tab-pane fade <?php echo ($edit_type=='running_details') ? 'show active' : ''; ?>" id="running_details_tab" role="tabpanel">
    <h4>Running Details</h4>
    <form method="post" class="mb-3">
      <input type="hidden" name="form_type" value="running_details" />
      <input type="hidden" name="id" value="<?php echo ($edit_type=='running_details' && $edit_data) ? $edit_data['id'] : ''; ?>" />
      <div class="row g-3 align-items-center">
        <div class="col-md-3">
          <input type="text" name="vehicle_reg_no" class="form-control" placeholder="Vehicle Registration Number" required
                 value="<?php echo ($edit_type=='running_details' && $edit_data) ? htmlspecialchars($edit_data['vehicle_reg_no']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" min="1" max="12" name="month" class="form-control" placeholder="Month" required
                 value="<?php echo ($edit_type=='running_details' && $edit_data) ? htmlspecialchars($edit_data['month']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" min="2000" max="2100" name="year" class="form-control" placeholder="Year" required
                 value="<?php echo ($edit_type=='running_details' && $edit_data) ? htmlspecialchars($edit_data['year']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" min="0" name="opening_km" class="form-control" placeholder="Opening KM" required
                 value="<?php echo ($edit_type=='running_details' && $edit_data) ? htmlspecialchars($edit_data['opening_km']) : ''; ?>" />
        </div>
        <div class="col-md-2">
          <input type="number" min="0" name="closing_km" class="form-control" placeholder="Closing KM" required
                 value="<?php echo ($edit_type=='running_details' && $edit_data) ? htmlspecialchars($edit_data['closing_km']) : ''; ?>" />
        </div>
      </div>
      <button type="submit" class="btn btn-success mt-3"><?php echo ($edit_type=='running_details') ? 'Update' : 'Add'; ?></button>
      <?php if($edit_type=='running_details'): ?>
        <a href="monthly_details.php#running_details_tab" class="btn btn-secondary mt-3 ms-2">Cancel</a>
      <?php endif; ?>
    </form>

    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Vehicle Reg No</th><th>Month</th><th>Year</th><th>Opening KM</th><th>Closing KM</th><th>Total KM</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php while($row = mysqli_fetch_assoc($running_details)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['vehicle_reg_no']); ?></td>
          <td><?php echo $row['month']; ?></td>
          <td><?php echo $row['year']; ?></td>
          <td><?php echo $row['opening_km']; ?></td>
          <td><?php echo $row['closing_km']; ?></td>
          <td><?php echo $row['total_km']; ?></td>
          <td>
            <a href="monthly_details.php?edit_id=<?php echo $row['id']; ?>&type=running_details#running_details_tab" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
            <a href="monthly_details.php?delete_id=<?php echo $row['id']; ?>&type=running_details#running_details_tab" onclick="return confirm('Delete this entry?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</div>
</body>
</html>
