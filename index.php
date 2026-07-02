<?php
require('header.php');

$exres = 0;
$i = 0;
$sof = 0;


//remaining item list
$sql = "SELECT * FROM item";
$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {

    $date1 = date_create(date("Y-m-d"));
    $date2 = date_create($row['endlicene']);
    $diff = date_diff($date1, $date2);
    $datecheck = $diff->format("%R%a");

    if (($datecheck < 30) && ($row['endlicene'] != NULL)) {
        $i = $i + 1;
    }
}

//remaining software list
$sqlsof = "SELECT * FROM softwear WHERE warr_type = '1'";
$ressof = mysqli_query($con, $sqlsof);

while ($row = mysqli_fetch_assoc($ressof)) {

    $date1 = date_create(date("Y-m-d"));
    $date2 = date_create($row['endlicene']);
    $diff = date_diff($date1, $date2);
    $datecheck = $diff->format("%R%a");

    if ($datecheck < 30) {
        $sof = $sof + 1;
    }
}

//count undone jobs
$count_job_query = mysqli_query($con, "SELECT COUNT(*) AS count FROM jobs WHERE `status` != '5' AND `delete_status` IS NULL");
$fetch_job_row = mysqli_fetch_assoc($count_job_query);
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Dashboard</h1>
        <hr>
        <div class="row">

            <div class="col-xl-3 col-md-6">
                <div class="card bg-secondary text-white mb-4">
                    <div class="card-body"> <i class="fa fa-user"></i> <b> User Details</b> </div>
                    <div class="card-footer d-flex align-items-center justify-content-between bg-transparent">
                        <a class="small text-white stretched-link" href="user.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card bg-secondary text-white mb-4">
                    <div class="card-body "><i class="fa fa-briefcase"></i> <b> Jobs &nbsp; <?php echo $fetch_job_row['count'] ?></b> </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="requestedjobs.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card bg-secondary text-white mb-4">
                    <div class="card-body"><i class="fa fa-list"></i> <b> Softwear List &nbsp; <?php echo $sof; ?></b></div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="software.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card bg-secondary text-white mb-4">
                    <div class="card-body"><i class="fa fa-laptop"></i> <b> Item List &nbsp; <?php echo $i; ?> </b></div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="item.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-secondary text-white mb-4">
                    <div class="card-body"><i class="fa fa-server"></i> <b> Ip Address </b></div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="ipaddress.php">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <hr>

        <div class="form-group row">
            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                <div class="card">
                    <div class="card-header">
                        Complete Jobs
                    </div>
                    <canvas id="graph"></canvas>
                </div>
            </div>

            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                <div class="card">
                    <div class="card-header">
                        Pending Jobs
                    </div>
                    <canvas id="pendingjobs"></canvas>
                </div>
            </div>
        </div>
        <br>
        <div class="form-group row">
            <div class="form-floating col-sm-12 mb-3 mb-sm-0">
                <div class="card">
                    <div class="card-header">
                        Item Stock
                    </div>
                    <canvas id="itemstock"></canvas>
                </div>
            </div>
        </div>

</main>
<script src="js/view_chart.js"></script>
<?php
require('footer.php');
?>