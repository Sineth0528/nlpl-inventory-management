<?php
require('header.php');

$showtabel = false;
$grn = NULL;

$show_query = mysqli_query($con, "SELECT a.grn_number, COUNT(a.id) AS qty, a.purchased_date, a.vendor,
                                        COUNT(CASE WHEN b.proassign = 1 AND b.status = 1 THEN 1 END) AS stock
                                    FROM item a
                                    INNER JOIN buffer_stock b ON a.serial = b.item_serial
                                    WHERE a.grn_number IS NOT NULL
                                    GROUP BY a.grn_number
                                    ORDER BY a.id DESC");
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">GRN</h1>

        <!-- <table border="0" cellspacing="5" cellpadding="5">
            <tbody>
                <tr>
                    <form method="POST" action="">
                        <th>Enter GRN:</th>
                        <td><input type="text" id="grn" name="grn" value="<?php //echo $grn 
                                                                            ?>" required></td>

                        <td></td>
                        <td>
                            <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="btn_grn"> Search </button>
                        </td>
                    </form>
                </tr>
            </tbody>
        </table> -->
        <br>
        <div class="card mb-4">
            <div class="card-body">
                <table id="datatablesSimple" class="dataTable table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>GRN Num</th>
                            <th>Purchase Date</th>
                            <th>Vendor</th>
                            <th>QTY</th>
                            <th>Avilabale QTY</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php while ($show_row = mysqli_fetch_assoc($show_query)) { ?>
                                <td><?php echo $show_row['grn_number'] ?></td>
                                <td><?php echo $show_row['purchased_date'] ?></td>
                                <td><?php echo $show_row['vendor'] ?></td>
                                <td><?php echo $show_row['qty'] ?></td>
                                <td><?php echo $show_row['stock'] ?></td>
                                <td align="center"><button id="<?php echo $show_row['grn_number']; ?>" type="button" class="btn btn-primary btn-sm push" data-toggle="modal" data-target="#exampleModalCenter" onclick="passid(this.id)">
                                        Show
                                    </button></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="fetched-data"></div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        $(function() {
            $('#grn').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: 'get-grn.php',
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

    function passid(id) {
        var id = id;
        $.ajax({
            type: 'post',
            url: 'grn_number_item_show.php', //Here you will fetch records 
            data: 'rowid=' + id, //Pass $id
            success: function(data) {
                $('.fetched-data').html(data); //Show fetched data from database
            }
        });
    }
</script>

<?php
require('footer.php');
?>