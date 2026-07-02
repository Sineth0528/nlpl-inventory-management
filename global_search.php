<?php

require('header.php');
$keyword = null;
$avilabel_tabels[] = 0;
$userepf = array();
$user_array = false;

if (isset($_POST['search'])) {

    $keyword = trim($_POST['globle_serach']);

    // Get the list of table names in the database
    $tables = array();
    $result = $con->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    // Search for the keyword in each table
    $results = array();
    $avilabel_tabels = array();
    $colum = array();
    foreach ($tables as $table) {
        $sql = "SELECT * FROM $table WHERE ";
        $columns = array();
        $result = $con->query("SHOW COLUMNS FROM $table");
        while ($row = $result->fetch_assoc()) {
            $columns[] = $row['Field'];
        }
        foreach ($columns as $column) {
            $sql .= "$column LIKE '%$keyword%' OR ";
            $colum[] = $column;
        }
        $sql = rtrim($sql, "OR ");
        $query = $con->query($sql);
        while ($row = $query->fetch_assoc()) {
            $results[] = $row;
            $avilabel_tabels[] = $table;
        }
    }
}
?>


<main>
    <div class="container-fluid px-4">

        <br>
        <h4 style="text-decoration: underline;">You are Searched :- <span style="color:blue"><?php echo $keyword ?></span></h4>
        <br>

        <div class="card mb-4">

            <?php
            if (count($avilabel_tabels) > 0) {
                //echo implode(",", array_unique($avilabel_tabels));
                //echo  print_r($results);
                foreach (array_unique($avilabel_tabels) as $value) {

                    if ($value == "user") {
                        $user_query = mysqli_query($con, "SELECT DISTINCT a.* , b.empno FROM user a LEFT JOIN
                                                            assign_product b ON a.epfno = b.empno
                                                            WHERE CONCAT (fname, lname) LIKE '%$keyword%' OR epfno = '$keyword'");
                        if (mysqli_num_rows($user_query) > 0) { ?>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <caption style="text-align: center;">User</caption>
                                    <tr>
                                        <th>EPFNO</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                    </tr>
                                    <tr>
                                        <?php while ($row_user   = mysqli_fetch_assoc($user_query)) {

                                            $ass_tabel = "assign_product";
                                            if (!in_array($ass_tabel, array_unique($avilabel_tabels))) {
                                                if ($row_user['empno'] <> NULL) {
                                                    $value = $ass_tabel;
                                                    $userepf[] = $row_user['empno'];
                                                }
                                            }

                                        ?>
                                            <td><?php echo $row_user['epfno'] ?></td>
                                            <td><?php echo $row_user['fname'] ?></td>
                                            <td><?php echo $row_user['department'] ?></td>
                                    </tr>
                                <?php } ?>
                                </table>
                            </div>

                        <?php
                        }
                    }

                    if (($value == "buffer_stock") && ($value <> "assign_product")) {
                        $buffer_s_query = mysqli_query($con, "SELECT * FROM buffer_stock a 
                                                            LEFT JOIN assign_product b ON a.item_serial = b.item_serial 
                                                            LEFT JOIN item c ON a.item_serial = c.serial
                                                            WHERE a.item_serial = '$keyword' OR a.inventoryId = '$keyword' AND a.`status` = '1'");
                        if (mysqli_num_rows($buffer_s_query) > 0) {
                        ?>

                            <div class="card-body">
                                <table class="table table-bordered">
                                    <caption style="text-align: center;">Item</caption>
                                    <tr>
                                        <th>ID</th>
                                        <th>Categorie</th>
                                        <th>Manufacture</th>
                                        <th>Model</th>
                                        <th>Model_Number</th>
                                        <th>Serial Key</th>
                                        <th>End Warrenty</th>
                                        <th>Remaning Days for Warrenty</th>
                                    </tr>
                                    <tr>
                                        <?php while ($buffer_row   = mysqli_fetch_assoc($buffer_s_query)) {

                                            $ass_tabel = "assign_product";
                                            if (!in_array($ass_tabel, array_unique($avilabel_tabels))) {
                                                if ($buffer_row['empno'] <> NULL) {
                                                    $value = $ass_tabel;
                                                }
                                            }

                                            $date1 = date_create(date("Y-m-d"));
                                            $date2 = date_create($buffer_row['endlicene']);
                                            $diff = date_diff($date1, $date2);
                                            $wardate = $diff->format("%R%a");
                                        ?>
                                            <td><?php echo "<a target='_blank' style='text-decoration:none; color: #000000; font-weight:bold;' href='itemspec.php?id=" . $buffer_row['id'] . "'>" . $buffer_row['inventoryId'] . "</a>"; ?></td>
                                            <td><?php echo $buffer_row['categorie'] ?></td>
                                            <td><?php echo $buffer_row['manufacture'] ?></td>
                                            <td><?php echo $buffer_row['model'] ?></td>
                                            <td><?php echo $buffer_row['model_number'] ?></td>
                                            <td><?php echo $buffer_row['serial']; ?></td>
                                            <td><?php echo $buffer_row['endlicene'] ?></td>
                                            <td><?php if ($wardate >= 0) {
                                                    echo $wardate . "  days";
                                                } else {
                                                    echo "<small style='color:red'><B> Expired </B> </small>";
                                                } ?></td>
                                        <?php } ?>
                                    <tr>
                                </table>
                            </div>
                        <?php }
                    }

                    if ($value == "assign_product") {

                        if (count($userepf) > 0) {
                            $user_array = true;
                            $keyword = $userepf[0];
                            $assign_query = mysqli_query($con, "select b.id as item_id, b.inventoryId , b.categorie as itemcat , b.model , b.model_number , b.serial ,c.fname , c.epfno , c.department ,a.issuedate ,a.status, a.id AS assignid , a.type , d.name , d.serial as spareserial, d.categorie, a.asset_name from assign_product a 
                                                            left join item b on a.item_serial=b.serial 
                                                            left join user c on a.empno=c.epfno 
                                                            left join spare_parts d on a.item_serial = d.serial 
                                                            WHERE a.status = '1' AND a.item_serial = '$keyword' OR b.inventoryId='$keyword' OR c.epfno = '$keyword' AND a.status = '1'");
                        } else {
                            $assign_query = mysqli_query($con, "select b.id as item_id,  b.inventoryId , b.categorie as itemcat , b.model , b.model_number , b.serial ,c.fname , c.epfno , c.department ,a.issuedate ,a.status, a.id AS assignid , a.type , d.name , d.serial as spareserial, d.categorie, a.asset_name from assign_product a 
                                                            left join item b on a.item_serial=b.serial 
                                                            left join user c on a.empno=c.epfno 
                                                            left join spare_parts d on a.item_serial = d.serial 
                                                            WHERE a.status = '1' AND a.item_serial = '$keyword' OR b.inventoryId='$keyword' OR c.epfno = '$keyword' AND a.status = '1'");
                        }

                        if (mysqli_num_rows($assign_query) > 0) {
                        ?>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <caption style="text-align: center;">Assign Product</caption>
                                    <tr>
                                        <th>Asset Name</th>
                                        <th>EMPNO</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Categorie</th>
                                        <th>Inv ID</th>
                                        <th>Product Name</th>
                                        <th>Serial Key</th>
                                        <th>Isuue Date</th>
                                    </tr>
                                    <tr>
                                        <?php

                                        if ($user_array == true) {
                                            foreach ($userepf as $keyword) {
                                                $assign_query = mysqli_query($con, "select b.id as item_id,  b.inventoryId , b.categorie as itemcat , b.model , b.model_number , b.serial ,c.fname , c.epfno , c.department ,a.issuedate ,a.status, a.id AS assignid , a.type , d.name , d.serial as spareserial, d.categorie, a.asset_name from assign_product a 
                                                            left join item b on a.item_serial=b.serial 
                                                            left join user c on a.empno=c.epfno 
                                                            left join spare_parts d on a.item_serial = d.serial 
                                                            WHERE a.status = '1' AND a.item_serial = '$keyword' OR b.inventoryId='$keyword' OR c.epfno = '$keyword' AND a.status = '1' ORDER BY c.department");
                                                while ($row_assign   = mysqli_fetch_assoc($assign_query)) { ?>

                                                    <td><?php echo $row_assign['asset_name'] ?></td>
                                                    <td><?php echo $row_assign['epfno'] ?></td>
                                                    <td><?php echo $row_assign['fname'] ?></td>
                                                    <td><?php echo $row_assign['department'] ?></td>

                                                    <?php if ($row_assign['categorie'] == null) { ?>
                                                        <td><?php echo $row_assign['itemcat']; ?></td>
                                                    <?php } else { ?>
                                                        <td><?php echo $row_assign['categorie']; ?></td>
                                                    <?php  } ?>

                                                    <td><?php echo "<a target='_blank' style='text-decoration:none; color: #000000; font-weight:bold;' href='itemspec.php?id=" . $row_assign['item_id'] . "'>" . $row_assign['inventoryId'] . "</a>"; ?></td>

                                                    <?php if ($row_assign['categorie'] == null) { ?>
                                                        <td><?php echo $row_assign['model_number'] ?></td>
                                                    <?php } else { ?>
                                                        <td><?php echo $row_assign['name']  . " (" .  $row_assign['categorie'] . ")" ?></td>
                                                    <?php  } ?>

                                                    <?php if ($row_assign['categorie'] == null) { ?>
                                                        <td><?php echo $row_assign['serial'] ?></td>
                                                    <?php } else { ?>
                                                        <td><?php echo $row_assign['spareserial'] ?></td>
                                                    <?php  } ?>
                                                    <td><?php echo $row_assign['issuedate'] ?></td>
                                    </tr>
                                <?php }
                                            }
                                        } else {
                                            while ($row_assign   = mysqli_fetch_assoc($assign_query)) { ?>
                                <td><?php echo $row_assign['asset_name'] ?></td>
                                <td><?php echo $row_assign['epfno'] ?></td>
                                <td><?php echo $row_assign['fname'] ?></td>
                                <td><?php echo $row_assign['department'] ?></td>

                                <?php if ($row_assign['categorie'] == null) { ?>
                                    <td><?php echo $row_assign['itemcat']; ?></td>
                                <?php } else { ?>
                                    <td><?php echo $row_assign['categorie']; ?></td>
                                <?php  } ?>

                                <td><?php echo "<a target='_blank' style='text-decoration:none; color: #000000; font-weight:bold;' href='itemspec.php?id=" . $row_assign['item_id'] . "'>" . $row_assign['inventoryId'] . "</a>"; ?></td>

                                <?php if ($row_assign['categorie'] == null) { ?>
                                    <td><?php echo $row_assign['model_number'] ?></td>
                                <?php } else { ?>
                                    <td><?php echo $row_assign['name']  . " (" .  $row_assign['categorie'] . ")" ?></td>
                                <?php  } ?>

                                <?php if ($row_assign['categorie'] == null) { ?>
                                    <td><?php echo $row_assign['serial'] ?></td>
                                <?php } else { ?>
                                    <td><?php echo $row_assign['spareserial'] ?></td>
                                <?php  } ?>
                                <td><?php echo $row_assign['issuedate'] ?></td>
                                </tr>
                        <?php }
                                        } ?>
                                </table>
                            </div>
                        <?php
                        }
                    }
                    if ($value == "spare_parts") {
                        $spare_p_query = mysqli_query($con, "SELECT * FROM `spare_parts` WHERE `available` IS NULL AND `serial` = '$keyword' OR inventoryId= '$keyword'");
                        if (mysqli_num_rows($spare_p_query) > 0) { ?>

                            <div class="card-body">
                                <table class="table table-bordered">
                                    <caption style="text-align: center;">Spare Parts</caption>
                                    <tr>
                                        <th>Inventory ID</th>
                                        <th>Categorie</th>
                                        <th>Specification</th>
                                        <th>Model_Number</th>
                                        <th>Serial Key</th>
                                        <th>End Warrenty</th>
                                        <th>Remaning Days for Warrenty</th>
                                    </tr>
                                    <tr>
                                        <?php while ($row_spare   = mysqli_fetch_assoc($spare_p_query)) {
                                            $date1 = date_create(date("Y-m-d"));
                                            $date2 = date_create($row_spare['endlicene']);
                                            $diff = date_diff($date1, $date2);
                                            $wardate = $diff->format("%R%a days");

                                        ?>
                                            <td><?php echo $row_spare['inventoryId']  ?></td>
                                            <td><?php echo $row_spare['categorie'] ?></td>
                                            <td><?php echo $row_spare['specifiaction'] ?></td>
                                            <td><?php echo $row_spare['name'] ?></td>
                                            <td><?php echo $row_spare['serial'] ?></td>
                                            <td><?php echo $row_spare['endlicene'] ?></td>
                                            <td><?php if ($wardate >= 0) {
                                                    echo $wardate;
                                                } else {
                                                    echo "<small style='color:red'><B> Expired </B> </small>";
                                                } ?></td>
                                    </tr>
                                <?php } ?>
                                </table>
                            </div>
            <?php }
                    }
                }
            } else {
                echo '<h5>No results found.</h5>';
            }

            ?>

        </div>
    </div>
</main>


<?php
require('footer.php');
?>