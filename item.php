<?php
require('header.php');

//fetch data to show
$sql = "SELECT * FROM `item` WHERE `item_status` != '0' ORDER BY `id` DESC";
$res = mysqli_query($con, $sql);

//delete data
if (isset($_POST['delete'])) {

    $id = $_POST['id'];

    $res = mysqli_query($con, "select * from item where id='$id'");
    $rowwaste = mysqli_fetch_assoc($res);

    $cat = $rowwaste['categorie'];
    $name = "Item";
    $serialkey = $rowwaste['serial'];
    $productkey = $rowwaste['model_number'];
    $lastuser = $rowwaste['last_user'];
    $date = date('Y-m-d');
    $reason = $_POST['reason'];

    //check job to return because when item repair to vendor
    $job_check = mysqli_query($con, "SELECT order_status, repaired_date, id FROM jobs WHERE productid = '$serialkey' ORDER BY id DESC LIMIT 1");
    $job_row   = mysqli_fetch_assoc($job_check);

    if ($job_row['order_status'] == NULL) {
        $checkrow = 0;
    } else {
        $checkrow = 1;
    }

    if (($checkrow != 0) && ($job_row['repaired_date'] == null)) {
        echo "<script> alert('Item Cant Ewaste! Because Its Out of Repair!!'); window.location.href='item.php'; </script>";
    } else {
        if ($lastuser != "") {
            mysqli_query($con, "INSERT INTO `ewaste` (`id`, `category`, `name`, `serialkey`, `productkey`, `lastuser`, `date`, `status`, `reason` , transfer_date) 
    VALUES (NULL, '$cat', '$name', '$serialkey', NULL, '$lastuser', '$date', '1', '$reason' , NULL)");
        } else {
            mysqli_query($con, "INSERT INTO `ewaste` (`id`, `category`, `name`, `serialkey`, `productkey`, `lastuser`, `date`, `status`, `reason` , transfer_date) 
    VALUES (NULL, '$cat', '$name', '$serialkey', NULL, NULL, '$date', '1' , '$reason' , NULL)");
        }

        mysqli_query($con, "UPDATE item SET item_status='0' WHERE id='$id'"); //item tabel status = 0
        mysqli_query($con, "UPDATE `buffer_stock` SET `status` = '0' , proassign = '0' WHERE `buffer_stock`.`item_serial` = '$serialkey'"); //buffer stock status = 0
        mysqli_query($con, "UPDATE `ip` SET `device`='',`available`='1',`itemserial`='' WHERE `itemserial`='$serialkey'"); //remove from ip tabel
        mysqli_query($con, "UPDATE `assign_product` SET `status` = '0' , removedday = '$date' WHERE `assign_product`.`item_serial` = '$serialkey'"); //assign_product tabel status = 0
        echo "<script> alert('Item Ewasted!'); window.location.href='item.php'; </script>";
    }
}

?>

<main>
    <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Item Details Table</h1>
        <div class="card mb-4">
            <div class="card-body border-top">
                <form method="POST" action="formhandle.php">
                    <div>
                        <button style='float: right;' class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getitemexel"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Item details</button>
                    </div>
                </form>
                <!-- <a style='text-decoration:none; font-size: 1.25rem;margin-top: 0; margin-bottom: 0.5rem;font-weight: 500; line-height: 1.2;' href="additem.php">
                    Add Item
                </a> -->
                <a style='text-decoration:none; font-size: 1.25rem;margin-top: 0; margin-bottom: 0.5rem;font-weight: 500; line-height: 1.2;' href="additem.php">
                    Add Item
                </a>
                &nbsp;&nbsp;&nbsp;
                <a target="_blank" style='text-decoration:none; font-size: 1.25rem;margin-top: 0; margin-bottom: 0.5rem;font-weight: 500; line-height: 1.2;' href="wareenty_end_item.php">
                    Warrenty end item
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Item
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Categorie</th>
                            <th>Manufacture</th>
                            <th>Model</th>
                            <th>Model_Number</th>
                            <th>Serial Key</th>
                            <th>End Warrenty</th>
                            <th>Remaning Days for Warrenty</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            while ($row = mysqli_fetch_assoc($res)) {

                                $date1 = date_create(date("Y-m-d"));
                                $date2 = date_create($row['endlicene']);
                                $diff = date_diff($date1, $date2);
                                $wardate = $diff->format("%R%a");
                            ?>
                                <td><?php echo "<a style='text-decoration:none; color: #000000; font-weight:bold;' href='itemspec.php?id=" . $row['id'] . "'>" . $row['inventoryId'] . "</a>"; ?></td>
                                <td><?php echo $row['categorie'] ?></td>
                                <td><?php echo $row['manufacture'] ?></td>
                                <td><?php echo $row['model'] ?></td>
                                <td><?php echo $row['model_number'] ?></td>
                                <td><?php echo $row['serial']; ?></td>
                                <td><?php echo $row['endlicene'] ?></td>
                                <td><?php if ($wardate >= 0) {
                                        echo $wardate . "  days";
                                    } else {
                                        echo "<small style='color:red'><B> Expired </B> </small>";
                                    } ?></td>
                                <td align="center">
                                    <?php echo "<a class='btn btn-success btn-sm' href='additem.php?id=" . $row['id'] . "'>Edit</a> &nbsp; &nbsp; &nbsp;"; ?>
                                </td>
                                <td>
                                    <button id="<?php echo $row['id']; ?>" type="button" class="btn btn-danger btn-sm push" data-toggle="modal" data-target="#exampleModalCenter" onclick="passid(this.id)">
                                        Ewaste
                                    </button>
                                </td>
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
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Enter Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="POST">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="reason" />
                    </div>
                    <div class="fetched-data"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="delete" class="btn btn-danger">Ewaste</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function myConfirm() {
        var result = confirm(" Want to delete?");
        if (result) {
            return true;
        } else {
            return false;
        }
    }

    /*  $(function() {
          $('.push').click(function() {
              var id = $(this).attr('id');
              console.log(id);
              alert(id);
              exit();
              $.ajax({
                  type: 'post',
                  url: 'ewasteidfetch.php', //Here you will fetch records 
                  data: 'rowid=' + id, //Pass $id
                  success: function(data) {
                      $('.fetched-data').html(data); //Show fetched data from database
                  }
              });
          });
      }); */

    function passid(id) {
        var id = id;
        $.ajax({
            type: 'post',
            url: 'ewasteidfetch.php', //Here you will fetch records 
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