<?php
require('header.php');
?>

<div class="page-wrapper">

    <!-- Page body -->
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                <div class="col-lg-4">
                    <div class="card cardborder shadow-lg importantlower">
                        <div class="card-header">
                            <h3 class="card-title">My Info</h3>
                        </div>
                        <div class="card-body">
                            <div class="datagrid">
                                <div class="datagrid-item">
                                    <div class="datagrid-content"><i class="fas fa-signature"></i> My Name : <b> <?php echo $emp_row['fname'] . " " . $emp_row['lname']; ?> </b> </div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-content"><i class="fas fa-building"></i> Department : <b> <?php echo $emp_row['department']; ?> </b> </div>

                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-content"><i class="fas fa-ellipsis-h"></i> My IP : <b> <?php echo $_SERVER['REMOTE_ADDR']; ?> </b> </div>

                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-content"><i class="fas fa-desktop"></i> No of Items : <b> <?php
                                                                                                                    $count_item_query = mysqli_query($con, "SELECT COUNT(*) AS item FROM assign_product WHERE status = '1' AND empno = '$emp'");
                                                                                                                    if ($count_item_query) {
                                                                                                                        $count_item_row = mysqli_fetch_assoc($count_item_query);
                                                                                                                        echo $count_item_row['item'];
                                                                                                                    } else {
                                                                                                                        echo "Error fetching item count";
                                                                                                                    }
                                                                                                                    ?> </b> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-cards">
                    <div class="col-md-4">
                        <div class="tile important" onclick="window.location.href='./problem.php'">
                            <img src="images/message.png" alt="Icon" style="width: 50px; height: 50px;">
                            <h3>Tell Your Problem?</h3>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="tile important" onclick="window.location.href='./jobs.php'">
                            <img src="images/shopping-bag.png" alt="Icon" style="width: 50px; height: 50px;">
                            <h3>Job Status</h3>
                        </div>
                    </div>

                    <div class="col-md-11">
                        <div class="tile important">
                            <img src="images/problem.png" alt="Icon" style="width: 50px; height: 50px;">
                            <h3 style="font-size: 16px;">
                                If your request is related to system development, please complete the attached Excel file, "IT System Development Request and Outcome Feedback.xls," and email it to tharindud@noritake.lk.
                                <br><br>
                                <a href="excel_files/IT system development request and outcome feedback.xlsx" download>
                                    <button type="button" class="btn btn-success" data-mdb-ripple-init>Download Excel File</button>
                                </a>
                            </h3>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php
    require('footer.php');
    ?>