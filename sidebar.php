<style>
body{
    background:#f4f6f9;
}

.sidebar{
    height:100vh;
    width:240px;
    background:#111827;
    color:white;
    position:fixed;
}

.sidebar h3{
    text-align:center;
    padding:15px;
    background:#1f2933;
    margin:0;
}

.sidebar a{
    display:flex;
    align-items:center;
    padding:12px 20px;
    color:#cbd5e1;
    text-decoration:none;
    transition:0.3s;
    font-size:15px;
}

.sidebar a i{
    margin-right:12px;
    font-size:16px;
}

.sidebar a:hover{
    background:#2563eb;
    color:white;
    padding-left:30px;
}

.active{
    background:#2563eb;
    color:white;
}

.topbar{
    height:60px;
    background:white;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
    padding:15px;
}

.content{
    margin-left:240px;
    padding:20px;
}
</style>

<div class="sidebar">
    <h3><i class="fa-solid fa-car"></i> VMS</h3>

    <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="vehicle.php"><i class="fa-solid fa-car-side"></i> Vehicle Details</a>
    <a href="driver.php"><i class="fa-solid fa-user"></i> Driver Details</a>
    <a href="repair.php"><i class="fa-solid fa-wrench"></i> Repair Details</a>
    <a href="monthly_details.php"><i class="fa-solid fa-calendar"></i> Monthly Report</a>
    <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
    <a href="About.php"><i class="fa-solid fa-circle-info"></i> About</a>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>
