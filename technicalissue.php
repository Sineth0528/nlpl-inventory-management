<?php
require('header.php');

if (isset($_GET['jobid']) && $_GET['jobid'] != '') {

    $jobid = get_safe_value($con, $_GET['jobid']);

    $technicalquery = mysqli_query($con, "SELECT * FROM `job_technical` WHERE `jobid`='$jobid' order by count asc");
    $techincalrow   = mysqli_fetch_assoc($technicalquery);
    $count = mysqli_num_rows($technicalquery);
}

if (isset($_POST['submit'])) {

    $x = $count + 1;
    while ($x <= 3) {
        $solu  = $_POST['solution' . $x];
        if (!empty($solu)) {
            mysqli_query($con, "INSERT INTO `job_technical`(`jobid`, `solution`, `count`) VALUES ('$jobid','$solu','$x')");
        }
        $x = $x + 1;
    }

    echo "<script> alert('Done!'); window.location.href='technicalissue.php?jobid=" . $jobid . "'; </script>";
}

?>

<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">


                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Type Your Technically Issue</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-11">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <div class="card-body">
                                    <form method="post">

                                        <?php
                                        $query = mysqli_query($con, "SELECT * FROM `job_technical` WHERE `jobid`='$jobid' order by count asc");
                                        switch ($count) {
                                            case 3:
                                                while ($row = mysqli_fetch_assoc($query)) {
                                                    echo "<h5> &#x2022 " . $row['solution'] . "</h5>";
                                                }
                                                break;

                                            case 2:
                                                while ($row = mysqli_fetch_assoc($query)) {
                                                    echo "<h5> &#x2022 " . $row['solution'] . "</h5>";
                                                } ?>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control form-control-sm border" type="text" name="solution3" />
                                                    <label>Solution 3</label>
                                                </div>

                                            <?php
                                                break;
                                            case 1:
                                                while ($row = mysqli_fetch_assoc($query)) {
                                                    echo "<h5> &#x2022 " . $row['solution'] . "</h5>";
                                                } ?>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control form-control-sm border" type="text" name="solution2" />
                                                    <label>Solution 2</label>
                                                </div>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control form-control-sm border" type="text" name="solution3" />
                                                    <label>Solution 3</label>
                                                </div>

                                            <?php break;
                                            default: ?>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control form-control-sm border" type="text" name="solution1" />
                                                    <label>Solution 1</label>
                                                </div>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control form-control-sm border" type="text" name="solution2" />
                                                    <label>Solution 2</label>
                                                </div>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control form-control-sm border" type="text" name="solution3" />
                                                    <label>Solution 3</label>
                                                <?php
                                        }

                                        if ($count <> 3) { ?>
                                                <br>
                                                <div>
                                                    <button type="submit" name="submit" class="btn btn-success">Apply</button>
                                                </div>
                                            <?php }
                                            ?>




                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require('footer.php');
?>