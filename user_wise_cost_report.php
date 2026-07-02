<?php
require('header.php');
$show = null;
$emp = null;

$item_tot = 0;
$spare_tot = 0;
$rpr_tot = 0;

if (isset($_POST['srch'])) {
    $emp  = $_POST['emp'];
    $show = "1";

    /* item expenses */
    $item_ex_query = mysqli_query($con, "SELECT b.price, b.id as item_id, b.model, b.categorie  FROM assign_product a
                                                                        INNER JOIN item b ON a.item_serial = b.serial WHERE  a.status = '1' AND empno = '$emp'");
    $item_ex_count = mysqli_num_rows($item_ex_query);

    /* spare part expenses */
    $spare_ex_query = mysqli_query($con, "SELECT a.item_part, a.description, b.price, c.empno FROM item_specifiaction a
                                            INNER JOIN spare_parts b ON a.itempart_id = b.id
                                            INNER JOIN assign_product c ON a.item_serial = c.item_serial WHERE c.status = '1' AND empno = '$emp'");
    $spare_ex_count = mysqli_num_rows($spare_ex_query);

    /* Repair item expenses */
    $rpr_item_ex_query = mysqli_query($con, "SELECT a.cost, b.id as item_id, b.categorie, b.model FROM item_cost a 
                                                INNER JOIN item b ON a.item_id = b.id
                                                INNER JOIN assign_product c ON b.serial = c.item_serial
                                                WHERE c.status = '1' AND empno = '$emp'");
    $rpr_item_ex_count = mysqli_num_rows($rpr_item_ex_query);
}

?>
<main>
    <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <br>
        <h3 style="text-align: center;">User Wise Cost Report</h3>
        <hr>


        <form action="" method="post">
            <div class="form-group row">
                <div class="form-floating col-sm-3 mb-3 mb-sm-0">
                    <input class="form-control form-control-sm" id="empno" type="text" name="emp" value="<?php echo $emp ?>" />
                    <label>EMP NO:</label>
                </div>
                <div class="form-floating col-sm-3 mb-3 mb-sm-0">
                    <button class="btn btn-primary" name="srch">Search</button>
                </div>
            </div>
        </form>


        <?php if (isset($show)) { ?>
            <div class="card mb-4">
                <div class="card-body">
                    <table id="userwisecost" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Part</th> <!-- name - categorie -->
                                <th>Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- /* item expenses */ -->
                            <?php if ($item_ex_count > 0) {

                            ?>
                                <tr>
                                    <?php while ($item_row = mysqli_fetch_assoc($item_ex_query)) { ?>
                                        <td>Item</td>
                                        <td><?php echo $item_row['categorie'] . " - " . $item_row['model'] ?></td>
                                        <td><?php echo $item_row['price'] ?></td>

                                </tr>
                        <?php
                                        $item_tot = $item_tot + $item_row['price'];
                                        $item_tot = number_format((float)$item_tot, 2, '.', '');
                                    }
                                } ?>

                        <!-- /* spare part expenses */ -->
                        <?php if ($spare_ex_count > 0) {

                        ?>
                            <tr>
                                <?php while ($spare_row = mysqli_fetch_assoc($spare_ex_query)) { ?>
                                    <td>Spare Part</td>
                                    <td><?php echo $spare_row['description'] ?></td>
                                    <td><?php echo $spare_row['price'] ?></td>

                            </tr>
                    <?php
                                    $spare_tot = $spare_tot + $spare_row['price'];
                                    $spare_tot = number_format((float)$spare_tot, 2, '.', '');
                                }
                            } ?>

                    <!-- /* Repair item expenses */ -->
                    <?php if ($rpr_item_ex_count > 0) {

                    ?>
                        <tr>
                            <?php while ($rpr_item_row = mysqli_fetch_assoc($rpr_item_ex_query)) { ?>
                                <td>Repair</td>
                                <td><?php echo $rpr_item_row['categorie'] . " - " . $rpr_item_row['model']  ?></td>
                                <td><?php echo $rpr_item_row['cost'] ?></td>

                        </tr>
                <?php
                                $rpr_tot = $rpr_tot + round($rpr_item_row['cost'], 2);
                                $rpr_tot = number_format((float)$rpr_tot, 2, '.', '');
                            }
                        } ?>



                <tr>
                    <td><b>Total</b></td>
                    <td>&nbsp;</td>
                    <td style="font-weight: bold;">
                        <?php
                        $total = $rpr_tot + $spare_tot + $item_tot;
                        $total = number_format((float)$total, 2, '.', '');
                        echo $total;
                        ?>
                    </td>
                </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<script>
    $(document).ready(function() {
        $(function() {
            $('#empno').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: 'get-empno.php',
                        dataType: 'json',
                        data: {
                            term: request.term,
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                }
            });

        });
    });
</script>

<?php
require('footer.php');
?>