<?php
require('header.php');
$docno = null;


if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']);
    $jobtabelquery = mysqli_query($con, "SELECT * FROM jobs WHERE id = '$id'");
    $jobtabelrow   = mysqli_fetch_assoc($jobtabelquery);

    $serial = $jobtabelrow['productid'];
}
?>

<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">

                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Part Pending</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-11">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Item Part</th>
                                                <th>Description</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>

                                                <?php
                                                $res    = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE `item_serial`= '$serial' && `status`='1'  ORDER BY `item_part` ");
                                                while ($row = mysqli_fetch_assoc($res)) { ?>

                                                    <td><?php echo ucfirst($row['item_part'])  ?></td>
                                                    <td><?php echo $row['description'] ?></td>
                                                    <td><?php if ($row['itempart_id'] <> null) {
                                                            checkwarrenty($con, $row['itempart_id'], $id); //call function
                                                        }
                                                        ?></td>

                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>

                                    <hr>

                                    <?php
                                    echo "<a class='btn btn-primary' href='viewstockspareparts.php?serial=" . $serial . "''>View Stock</a> &nbsp;";
                                    echo "<a class='btn btn-primary' href='ordernewsparepart.php?id=" . $id . "'>Order Spare Part</a> &nbsp;";

                                    //get item tabel warennty period!!
                                    $item_warrenty_check = mysqli_query($con, "SELECT * FROM item WHERE serial = '$serial' ");
                                    $item_war_row = mysqli_fetch_assoc($item_warrenty_check);

                                    $date1 = date_create(date("Y-m-d"));
                                    $date2 = date_create($item_war_row['endlicene']);
                                    $diff = date_diff($date1, $date2);
                                    $wardate = $diff->format("%R%a");

                                    if (($wardate > 0) && ($jobtabelrow['order_status'] == NULL)) {
                                        echo "<a class='btn btn-primary' target='_blank' href='to_vendor_include_s_part.php?id=" . $id . "&item_serial=" . $serial . " '>Send Include Spare Part</a> &nbsp;";
                                    }

                                    //part req form button show
                                    $show_btn_query       = mysqli_query($con, "SELECT * FROM spare_parts_cost WHERE job_id = '$id'");
                                    $count_show_btn_query = mysqli_num_rows($show_btn_query);

                                    if ($count_show_btn_query == 0) {
                                    ?>
                                        <button style='float: right; color: white' type="button" class="btn btn-info" data-toggle="modal" data-target="#exampleModalCenter">
                                            Parts Req Form
                                        </button>
                                    <?php } ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Req Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id='req' method="POST">
                <div class="modal-body">

                    <label>Problem:-</label>
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="problem" required />
                    </div>

                    <label>ICT Budget Main Category:-</label>
                    <div class="form-floating mb-3">
                        <select class="form-control form-control-sm border border-primary" name="bdgt" id="bdgt" required>
                            <option value=""> Not selected </option>
                            <?php
                            $res = mysqli_query($con, "SELECT * FROM ict_budget_cat WHERE status = '1' ");
                            while ($row = mysqli_fetch_assoc($res)) { ?>
                                <option> <?php echo $row['name'] ?> </option> <?php } ?>
                        </select>
                    </div>

                    <label>Budget Category:-</label>
                    <div class="form-floating mb-3">
                        <select class="form-control form-control-sm border border-primary" name="subbudjet" id="subbudjet" required>

                        </select>
                    </div>


                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="hidden" name="id" value="<?php echo $id ?>" />
                    </div>

                    <div class="row">
                        <div class="col-md-4"> <!-- Column 1 -->
                            <label>Request Part:</label>
                            <div class="form-floating mb-3">
                                <input class="form-control form-control-sm border border-primary" type="text" id="req_part1" name="req_part1" required />
                            </div>
                        </div>
                        <div class="col-md-4"> <!-- Column 2 -->
                            <label>Estimate Cost: - (Rs.)</label>
                            <div class="form-floating mb-3">
                                <input class="form-control form-control-sm border border-primary" type="text" id="cost1" name="cost1" required />
                            </div>
                        </div>
                        <div class="col-md-4"> <!-- Column 3 -->
                            <label>ICT Comment:</label>
                            <div class="form-floating mb-3">
                                <input class="form-control form-control-sm border border-primary" type="text" id="comment1" name="comment1" required />
                            </div>
                        </div>
                    </div>


                    <!-- fetch new coloums -->
                    <div id="inputList">
                    </div>
                    <br>

                    <button type="button" class="btn btn-success btn-sm" id="addInputs"> + </button>

                </div>

                <div id="add" class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>

                <div class="modal-footer" id="msg">
                </div>
            </form>

        </div>
    </div>
</div>


<script>
    $(document).on('submit', '#req', function(e) {
        e.preventDefault();

        $.ajax({
            method: "POST",
            url: "insert_parts_req_pdf.php",
            data: $(this).serialize(),
            success: function(data) {
                $('#add').hide(data);
                $('#msg').html(data);
                $('#req').find('input').val('')
            }
        });
    });

    //Budget cat ajax
    $("#bdgt").on("change", function() {
        var budjet = $("#bdgt").val();
        var getURL = "get-budget-cat.php?budjet=" + budjet;
        $.get(getURL, function(data, status) {
            $("#subbudjet").html(data);
        });
    });

    var num = 2;

    $('#addInputs').click(function() {

        var inputField = $('<div class="col-md-4">' +
            '<div class="form-floating mb-3">' +
            '<input class="form-control form-control-sm border border-primary" type="text" id="req_part1" name="req_part' + num + '" required />' +
            '</div>' +
            '</div>' +
            '<div class="col-md-4">' +
            '<div class="form-floating mb-3">' +
            '<input class="form-control form-control-sm border border-primary" type="text" id="cost1" name="cost' + num + '" required />' +
            '</div>' +
            '</div>' +
            '<div class="col-md-4">' +
            '<div class="form-floating mb-3">' +
            '<input class="form-control form-control-sm border border-primary" type="text" id="comment1" name="comment' + num + '" required />' +
            '</div>' +
            '</div>');
        var hide = '<input type="hidden" name="num" value="' + num + '" />';
        var removeButton = $('<button type="button" style="width: 5%;" class="btn btn-danger btn-sm removeInput">-</button>');
        var div = $('<div class="row"></div>').append(inputField, removeButton, hide);
        $('#inputList').append(div);

        num++;

        // Hide the remove button for all inputs except the last one
        $('#inputList').children('div').not(':last').find('.removeInput').hide();
    });

    $('#inputList').on('click', '.removeInput', function() {
        $(this).parent().remove();
        num--;

        // Show the remove button for the new last input
        $('#inputList').children('div').last().find('.removeInput').show();
    });
</script>

<?php
require('footer.php');
?>