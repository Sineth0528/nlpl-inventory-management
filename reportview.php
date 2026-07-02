<?php
require('header.php');
$_SESSION['datediff'] = NULL;
$min = "";
$max = date('Y-m-d');
$showitemwisetabel = 0;

if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = $_GET['type'];
}

//date range report
if (isset($_POST['dateanlys'])) {

    $min = $_POST['min'];
    $max = $_POST['max'];

    $datediff = mysqli_query($con, "SELECT a.inventoryId , a.serial , a.model , a.purchased_date , a.categorie , a.price , c.epfno , c.fname , c.department FROM item a 
    left join assign_product b on a.serial = b.item_serial 
    left join user c on b.empno = c.epfno 
    WHERE a.purchased_date BETWEEN '$min' AND '$max'");

    $_SESSION['datediff'] = $datediff;
}

//job report view
if (isset($_POST['jobdate'])) {

    $min = $_POST['min'];
    $max = $_POST['max'];

    if (!empty($min)) {
        $datediff = mysqli_query($con, "SELECT a.solution , a.type , b.epfno , b.fname , b.department , c.serial , c.model , c.categorie , a.details , a.date , a.complete_date , e.fname as itname , e.epfno as itno , d.name 
    FROM jobs a left join user b on a.empno = b.epfno 
    left join item c on a.productid= c.serial 
    left join job_status d on a.status = d.id 
    left join user e on a.assigned_person = e.id 
    WHERE a.date ORDER BY a.date DESC");
    } else {
        $datediff = mysqli_query($con, "SELECT a.solution , a.type , b.epfno , b.fname , b.department , c.serial , c.model , c.categorie , a.details , a.date , a.complete_date , e.fname as itname , e.epfno as itno , d.name 
    FROM jobs a left join user b on a.empno = b.epfno 
    left join item c on a.productid= c.serial 
    left join job_status d on a.status = d.id 
    left join user e on a.assigned_person = e.id 
    WHERE a.date BETWEEN '$min' AND '$max' ORDER BY a.date DESC");
    }


    $_SESSION['datediff'] = $datediff;
}

if (isset($_POST['itemdepwisebtn'])) {
    $showitemwisetabel = 1;
    $dep = $_POST['dep'];

    $get_ass_item_res = mysqli_query($con, "SELECT b.epfno, b.fname, c.categorie, c.serial, c.model FROM assign_product a
                                                INNER JOIN user b ON a.empno = b.epfno
                                                INNER JOIN item c ON a.item_serial = c.serial
                                                WHERE b.department = '$dep' AND a.status = '1'
                                                ORDER BY a.empno");
}

?>

<main>
    <a href="report.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Reports View</h1>

        <div class="card mb-4">
            <div class="card-body">

                <?php
                if ($type == "summery") {
                    $query = mysqli_query($con, "SELECT `categorie`,COUNT(*) AS qty FROM buffer_stock WHERE status = '1' GROUP BY categorie");

                ?>
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Categorie</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                while ($fechdata = mysqli_fetch_assoc($query)) {
                                ?>
                                    <td><?php echo $fechdata['categorie'] ?></td>
                                    <td><?php echo $fechdata['qty'] ?></td>
                            </tr>
                        <?php
                                }
                        ?>
                        </tbody>
                    </table>
                <?php } elseif ($type == "age") {
                    $query = mysqli_query($con, "select * from item a left join user b on a.last_user= b.epfno where a.item_status != '0' ORDER BY a.categorie");
                ?>
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Inventory ID</th>
                                <th>Categorie</th>
                                <th>Serial</th>
                                <th>Model</th>
                                <th>Manufacturer</th>
                                <th>Purchased Date</th>
                                <th>Age</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                while ($fechdata = mysqli_fetch_assoc($query)) {
                                    if (!empty($fechdata['purchased_date'])) {
                                        $age = passdate($fechdata['purchased_date']);
                                    } else {
                                        $age = " - ";
                                    }

                                ?>
                                    <td><?php echo $fechdata['inventoryId'] ?></td>
                                    <td><?php echo $fechdata['categorie'] ?></td>
                                    <td><?php echo $fechdata['serial'] ?></td>
                                    <td><?php echo $fechdata['model'] ?></td>
                                    <td><?php echo $fechdata['manufacture'] ?></td>
                                    <td><?php echo $fechdata['purchased_date'] ?></td>
                                    <td><?php echo $age ?></td>
                                    <td><?php echo $fechdata['epfno'] . " - " . $fechdata['fname'] ?></td>
                            </tr>
                        <?php
                                }
                        ?>
                        </tbody>
                    </table>
                <?php } elseif ($type == "location") {
                    $query = mysqli_query($con, "SELECT `categorie`,`venue`,COUNT(`categorie`) as qty FROM `item` WHERE `item_status` != '0'  GROUP BY categorie, `venue`");

                ?>
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Categorie</th>
                                <th>Location</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                while ($fechdata = mysqli_fetch_assoc($query)) {
                                ?>
                                    <td><?php echo $fechdata['categorie'] ?></td>
                                    <td><?php echo $fechdata['venue'] ?></td>
                                    <td><?php echo $fechdata['qty'] ?></td>
                            </tr>
                        <?php
                                }
                        ?>
                        </tbody>
                    </table>
                <?php } elseif ($type == "daterange") {  ?>

                    <table border="0" cellspacing="5" cellpadding="5">
                        <tbody>
                            <tr>
                                <form method="POST" action="">
                                    <td>Minimum date:</td>
                                    <td><input type="date" name="min" value="<?php echo $min ?>" required></td>
                                    <td> </td>
                                    <td>Maximum date:</td>
                                    <td><input type="date" name="max" value="<?php echo $max ?>" required></td>
                                    <td></td>
                                    <td>
                                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="dateanlys"> Search </button>
                                    </td>
                                </form>
                            </tr>
                        </tbody>
                    </table>
                    <?php
                    if ($_SESSION['datediff'] != NULL) {
                        $query = $_SESSION['datediff'];
                    ?>
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Inventory ID</th>
                                    <th>Categorie</th>
                                    <th>Serial</th>
                                    <th>Model</th>
                                    <th>Purchased Date</th>
                                    <th>Price</th>
                                    <th>EPF NO</th>
                                    <th>Name</th>
                                    <th>Dep</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    while ($fechdata = mysqli_fetch_assoc($query)) {
                                    ?>
                                        <td><?php echo $fechdata['inventoryId'] ?></td>
                                        <td><?php echo $fechdata['categorie'] ?></td>
                                        <td><?php echo $fechdata['serial'] ?></td>
                                        <td><?php echo $fechdata['model'] ?></td>
                                        <td><?php echo $fechdata['purchased_date'] ?></td>
                                        <td><?php echo $fechdata['price'] ?></td>
                                        <td><?php echo $fechdata['epfno'] ?></td>
                                        <td><?php echo $fechdata['fname'] ?></td>
                                        <td><?php echo $fechdata['department'] ?></td>
                                </tr>
                            <?php
                                    }
                            ?>
                            </tbody>
                        </table>
                    <?php }
                } elseif ($type == "jobrange") { ?>
                    <table border="0" cellspacing="5" cellpadding="5">
                        <tbody>
                            <tr>
                                <form method="POST" action="">
                                    <td>Minimum date:</td>
                                    <td><input type="date" name="min" value="<?php echo $min ?>"></td>
                                    <td> </td>
                                    <td>Maximum date:</td>
                                    <td><input type="date" name="max" value="<?php echo $max ?>" required></td>
                                    <td></td>
                                    <td>
                                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="jobdate"> Search </button>
                                    </td>
                                </form>
                            </tr>
                        </tbody>
                    </table>
                    <?php
                    if ($_SESSION['datediff'] != NULL) {
                        $query = $_SESSION['datediff'];
                    ?>
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Request Date</th>
                                    <th>EMP</th>
                                    <th>Type</th>
                                    <th>Device</th>
                                    <th>Job</th>
                                    <th>Solution</th>
                                    <th>Status</th>
                                    <th>Assigend Person</th>
                                    <th>Complete Date</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    while ($fechdata = mysqli_fetch_assoc($query)) {
                                    ?>
                                        <td><?php echo $fechdata['date'] ?></td>
                                        <td><?php echo $fechdata['epfno'] . " - " . $fechdata['fname'] . " - " . $fechdata['department'] ?></td>
                                        <td><?php echo $fechdata['type'] ?></td>

                                        <?php if ($fechdata['type'] == "Item") { ?>
                                            <td><?php echo $fechdata['serial'] . " - " . $fechdata['model'] . " - " . " (" . $fechdata['categorie'] . ")" ?></td>
                                        <?php } else { ?>
                                            <td></td>
                                        <?php } ?>
                                        <td><?php echo $fechdata['details'] ?></td>
                                        <td><?php echo $fechdata['solution'] ?></td>
                                        <td><?php echo $fechdata['name'] ?></td>
                                        <td><?php echo $fechdata['itno'] . " - " . $fechdata['itname'] ?></td>
                                        <td><?php echo $fechdata['complete_date'] ?></td>

                                </tr>
                        <?php
                                    }
                                }
                        ?>
                            </tbody>
                        </table>


                    <?php } elseif ($type == "partreqform") {
                    $query = mysqli_query($con, "SELECT a.doc_no , a.update_date , b.id ,  c.epfno ,c.fname , c.department FROM spare_parts_cost a LEFT JOIN jobs b ON a.job_id = b.id LEFT JOIN user c ON b.empno = c.epfno WHERE a.status = '1' ORDER BY a.id DESC");
                    ?>
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Doc No</th>
                                    <th>Issue Date</th>
                                    <th>User</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    while ($fechdata = mysqli_fetch_assoc($query)) {
                                        $id = $fechdata['id'];
                                        $docno = $fechdata['doc_no'];
                                    ?>
                                        <td><?php echo $docno  ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($fechdata['update_date'])) ?></td>
                                        <td><?php echo $fechdata['epfno'] . " - " . $fechdata['fname'] . " - " . $fechdata['department'] ?></td>
                                        <td style="text-align: center;"><?php echo "<a class='btn btn-primary btn-sm' href='spare_parts_pdf.php?id=" . $id . "&docno= " . $docno . "&type=old'>Print</a>"; ?></td>

                                </tr>
                            <?php
                                    }
                            ?>
                            </tbody>
                        </table>
                    <?php } elseif ($type == "ewaste") {
                    $query = mysqli_query($con, "SELECT * FROM ewaste WHERE `status` = '0' AND transfer_date IS NOT NULL ORDER BY id");
                    ?>
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Categorie</th>
                                    <th>Model</th>
                                    <th>Serial Key</th>
                                    <th>Reason</th>
                                    <th>Transfer Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($query)) {
                                    ?>
                                        <td><?php echo $row['name'] ?></td>
                                        <td><?php echo $row['category'] ?></td>
                                        <td><?php echo $row['productkey'] ?></td>
                                        <td><?php echo $row['serialkey']; ?></td>
                                        <td><?php echo $row['reason'] ?></td>
                                        <td><?php echo $row['date'] ?></td>
                                </tr>
                            <?php
                                    }
                            ?>
                            </tbody>
                        </table>
                    <?php } elseif ($type == "itemreqform") {
                    $query = mysqli_query($con, "SELECT a.doc_no , a.update_date , b.id ,  c.epfno ,c.fname , c.department FROM item_req_form a LEFT JOIN jobs b ON a.job_id = b.id LEFT JOIN user c ON b.empno = c.epfno WHERE a.status = '1' ORDER BY a.id DESC");
                    ?>
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Doc No</th>
                                    <th>Issue Date</th>
                                    <th>User</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    while ($fechdata = mysqli_fetch_assoc($query)) {
                                        $id = $fechdata['id'];
                                        $docno = $fechdata['doc_no'];
                                    ?>
                                        <td><?php echo $docno  ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($fechdata['update_date'])) ?></td>
                                        <td><?php echo $fechdata['epfno'] . " - " . $fechdata['fname'] . " - " . $fechdata['department'] ?></td>
                                        <td style="text-align: center;"><?php echo "<a class='btn btn-primary btn-sm' href='item_repair_pdf.php?id=" . $id . "&docno= " . $docno . "&type=old'>Print</a>"; ?></td>

                                </tr>
                            <?php
                                    }
                            ?>
                            </tbody>
                        </table>
                    <?php } elseif ($type == "itemdepwise") { ?>
                        <table border="0" cellspacing="5" cellpadding="5">
                            <tbody>
                                <tr>
                                    <form method="POST" action="">
                                        <td>
                                            <select name="dep" id="" required>
                                                <?php
                                                echo !isset($dep) ? "<option value=''>--Select--</option>" : "<option value='$dep'> $dep </option>";
                                                $show_dep_query = mysqli_query($con, "SELECT DISTINCT department FROM user ORDER BY department ASC");
                                                while ($show_dep_row = mysqli_fetch_assoc($show_dep_query)) {
                                                    echo "<option value='" . $show_dep_row['department'] . "'>" . $show_dep_row['department'] . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td>&nbsp;</td>
                                        <td>
                                            <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="itemdepwisebtn"> Search </button>
                                        </td>
                                    </form>
                                </tr>
                            </tbody>
                        </table>
                        <br>
                        <?php if ($showitemwisetabel == 1) { ?>
                            <table id="datatablesSimple" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>EMPNO</th>
                                        <th>Name</th>
                                        <th>Cat</th>
                                        <th>Item Serial</th>
                                        <th>Model</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php
                                        while ($fechdata = mysqli_fetch_assoc($get_ass_item_res)) {
                                        ?>
                                            <td><?php echo $fechdata['epfno'] ?></td>
                                            <td><?php echo $fechdata['fname'] ?></td>
                                            <td><?php echo $fechdata['categorie'] ?></td>
                                            <td><?php echo $fechdata['serial'] ?></td>
                                            <td><?php echo $fechdata['model'] ?></td>
                                    </tr>
                                <?php
                                        }
                                ?>
                                </tbody>
                            </table>
                    <?php }
                    } ?>
            </div>
        </div>
    </div>
</main>
<?php
require('footer.php');
?>