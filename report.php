<?php
require('header.php');
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Reports</h1>

        <div class="card mb-4">
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Report</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Inventory Summary Report</td>
                            <td align="center">
                                <form method="POST" action="formhandle.php">
                                    <div>
                                        <?php
                                        echo "<a href='reportview.php?type=summery' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                        ?>
                                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="summary"> Save Report</button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                        <tr>
                            <td>Inventory Summary Report (Location)</td>
                            <td align="center">
                                <form method="POST" action="formhandle.php">
                                    <div>
                                        <?php
                                        echo "<a href='reportview.php?type=location' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                        ?>
                                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="location"> Save Report</button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                        <tr>
                            <td>Age Analysis</td>
                            <td align="center">
                                <form method="POST" action="formhandle.php">
                                    <div>
                                        <?php
                                        echo "<a href='reportview.php?type=age' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                        ?>
                                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="ageanalys"> Save Report</button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                        <tr>
                            <td>Date Range Report (Item)</td>
                            <td align="center">
                                <form method="POST" action="formhandle.php">
                                    <div>
                                        <?php
                                        echo "<a href='reportview.php?type=daterange' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                        ?>
                                        <button type="button" class="btn btn-primary btn-sm push" data-toggle="modal" data-target="#exampleModalCenter"> Save Report </button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                        <tr>
                            <td>Job Report</td>
                            <td align="center">
                                <form method="POST" action="formhandle.php">
                                    <div>
                                        <?php
                                        echo "<a href='reportview.php?type=jobrange' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                        ?>
                                        <button type="button" class="btn btn-primary btn-sm push" data-toggle="modal" data-target="#exampleModalCenterjob"> Save Report </button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                        <tr>
                            <td>Past Ewaste Report</td>
                            <td align="center">
                                <form method="POST" action="formhandle.php">
                                    <div>
                                        <?php
                                        echo "<a href='reportview.php?type=ewaste' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                        ?>
                                        <button type="submit" class="btn btn-primary btn-sm push" name="pastewaste"> Save Report </button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                        <tr>
                            <td>Department Wise Item Assign</td>
                            <td align="center">
                                <form method="POST" action="formhandle.php">
                                    <div>
                                        <?php
                                        echo "<a href='reportview.php?type=itemdepwise' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                        ?>
                                        <button type="button" class="btn btn-primary btn-sm push" data-toggle="modal" data-target="#exampleModalCenterdepwise"> Save Report </button>
                                    </div>
                                </form>
                            </td>
                        </tr>

                        <tr>
                            <td>Part Request Forms</td>
                            <td style="text-align: center;">
                                <div>
                                    <?php
                                    echo "<a href='reportview.php?type=partreqform' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                    ?>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Item Outside Reparing Approval Forms</td>
                            <td style="text-align: center;">
                                <div>
                                    <?php
                                    echo "<a href='reportview.php?type=itemreqform' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                    ?>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Item Outside Warrenty Status View</td>
                            <td style="text-align: center;">
                                <div>
                                    <?php
                                    echo "<a href='warrenty_status_view.php' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                    ?>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>GRN Item list</td>
                            <td style="text-align: center;">
                                <div>
                                    <?php
                                    echo "<a href='grn_item_list.php' target='_blank' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                    ?>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>User Assign PDF</td>
                            <td style="text-align: center;">
                                <div>
                                    <?php
                                    echo "<a href='select_item_user.php' target='_blank' class='btn btn-success btn-icon-split btn-sm'>View</a>";
                                    ?>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Modal for Date Range Report -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Enter Date</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <form method="POST" action="formhandle.php">
                            <td>Minimum date:</td>
                            <td><input type="date" name="min" required></td>
                            <td> </td>
                            <td>Maximum date:</td>
                            <td><input type="date" name="max" required value="<?php echo date('Y-m-d') ?>"></td>
                            <td></td>
                            <td>
                            </td>
                    </tr>
                </tbody>
            </table>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button class="btn btn-primary" type="submit" name="daterange"> Download </button>
            </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal for Job Report -->
<div class="modal fade" id="exampleModalCenterjob" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Enter Date</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <form method="POST" action="formhandle.php">
                            <td>Minimum date:</td>
                            <td><input type="date" name="min"></td>
                            <td> </td>
                            <td>Maximum date:</td>
                            <td><input type="date" name="max" required value="<?php echo date('Y-m-d') ?>"></td>
                            <td></td>
                            <td>
                            </td>
                    </tr>
                </tbody>
            </table>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button class="btn btn-primary" type="submit" name="jobrange"> Download </button>
            </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal for Dep Wise -->
<div class="modal fade" id="exampleModalCenterdepwise" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Select Dep</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <form method="POST" action="formhandle.php">
                            <td>
                                <select class="form-select" name="depwiseitem" id="" required>
                                    <?php
                                    echo "<option value=''>--Select--</option>";
                                    $show_dep_query = mysqli_query($con, "SELECT DISTINCT department FROM user ORDER BY department ASC");
                                    while ($show_dep_row = mysqli_fetch_assoc($show_dep_query)) {
                                        echo "<option value='" . $show_dep_row['department'] . "'>" . $show_dep_row['department'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </td>

                    </tr>
                </tbody>
            </table>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button class="btn btn-primary" type="submit" name="depwiseitembtn"> Download </button>
            </div>
            </form>

        </div>
    </div>
</div>


<?php
require('footer.php');
?>