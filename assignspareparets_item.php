<?php
require('header.php');

$serial = "";
$serialkeyprint = "";
$jobid = $_SESSION['jobid'];

if (isset($_GET['serial']) && $_GET['serial'] != '') {

  $serial = get_safe_value($con, $_GET['serial']); //serial 

}

if (isset($_GET['id']) && $_GET['id'] != '') {

  $id     = get_safe_value($con, $_GET['id']); //id

  $res = mysqli_query($con, "SELECT * FROM spare_parts WHERE id='$id'");
  $row = mysqli_fetch_assoc($res);

  $item_part   = $row['categorie'];
  $description = $row['specifiaction'];
  $add_date    = date('Y-m-d');
  $status = "1";
}


if (isset($_GET['type']) && $_GET['type'] != '') {
  $type = get_safe_value($con, $_GET['type']);

  $id         = get_safe_value($con, $_GET['id']); //new item id
  $serial     = get_safe_value($con, $_GET['serial']); // main item serial

  $removedate = date('Y-m-d');

  if ($type == 'add') {

    mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`,  `status` , `itempart_id`) 
        VALUES ('$serial','$item_part','$description','$add_date','$status' , '$id')");
    mysqli_query($con, "UPDATE `spare_parts` SET status = '0' WHERE id='$id'");
    echo "<script> alert('Spare Part Added!'); window.location.href='jobassign.php?id=" . $jobid . "&productid=" . $serial  . "'; </script>";
  }

  if ($type == 'stock') {

    $sparepartsid = get_safe_value($con, $_GET['sparepartid']); //old item id

    if ($sparepartsid <> '0') {

      mysqli_query($con, "UPDATE `item_specifiaction` SET `status`='0' , remove_date = '$removedate' WHERE itempart_id = '$sparepartsid'");
      mysqli_query($con, "UPDATE `spare_parts` SET status = '1' WHERE id='$sparepartsid' ");
    } else {

      header('addspareparts.php');
    }
  }
}
?>

<div class="card-body">

  <main>
    <div class="container">
      <div class="row justify-content-left">


        <div class="card-header">
          <h3 class="text-center font-weight-light my-4">Assign <?php echo $serialkeyprint ?></h3>
        </div>


        <div class="row justify-content-center">
          <div class="col-lg-11">
            <div class="card shadow-lg border-0 rounded-lg mt-5">

              <div class="card-body">

                <form method="POST" action="">

                  <div class="form-group row">
                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                      <h6>Model Number: <?php echo $serial . " " . "<a class='btn btn-primary btn-sm'  href='?type=add" . "&id=" . $id . "&serial=" . $serial . "'>Add</a>"; ?> </h6>
                    </div>

                  </div>

                </form>

                <!-- insert serial number -->
                <div class="serialwaste"> </div>
                <hr>
                <?php
                $res = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE `item_part`= '$item_part' AND status = '1' AND item_serial= '$serial' ");
                $count = mysqli_num_rows($res);

                if ($count > 0) {
                ?>
                  <table id="datatablesSimple">
                    <thead>
                      <tr>
                        <th>Item Part</th>
                        <th>Description</th>
                        <th>Add Date</th>
                        <th>Update Date</th>
                        <th></th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>

                        <?php
                        while (
                          $row = mysqli_fetch_assoc($res)
                        ) { ?>

                          <td><?php echo ucfirst($row['item_part'])  ?></td>
                          <td><?php echo $row['description'] ?></td>
                          <td><?php echo $row['add_date'] ?></td>
                          <td><?php echo $row['update_date'] ?></td>

                          <td align="center"><?php echo "<a class='btn btn-success btn-sm' onclick='return myConfirm();' href='?type=stock&sparepartid=" . $row['itempart_id'] . "&id=" . $id . "&serial=" . $serial . " '>To Stock</a>"; ?></td>
                          <td align="center"><a class="btn btn-danger btn-sm toewaste" onclick='return myConfirm();' style="color: white" id="<?= $row['id'] ?>">To Ewaste</a></td>

                      </tr>
                    <?php } ?>
                    </tbody>
                  </table>
                <?php } ?>

                <script>
                  function myConfirm() {
                    var result = confirm("Are You Sure?");
                    if (result) {
                      return true;
                    } else {
                      return false;
                    }
                  }

                  $(document).ready(function() {

                    //Check ewaste serial
                    $(".toewaste").click(function() {
                      let item_id = $(this).attr("id")
                      $.ajax({
                        type: "POST",
                        url: "sparepartsewaste.php",
                        data: {
                          item_id: item_id,
                          action: "towaste"
                        },
                        success: function(response) {
                          if (response != 1) {
                            $('.serialwaste').html(response)
                          } else if (response == 1) {
                            alert('E-wasted');
                            window.location.reload();
                          } else alert(response)
                        }
                      });
                    })

                    //Add new serial for ewaste
                    $(document).on("click", "#add_new_serial", function() {
                      let serial_no = $('#serial_no').val()
                      let modelname = $('#modelname').val()
                      let item_id = $('.toewaste').attr("id")

                      if (!serial_no) {
                        alert('Need a serial number to procced.')
                      } else {
                        $.ajax({
                          type: "POST",
                          url: "sparepartsewaste.php",
                          data: {
                            item_id: item_id, //main id
                            serial_no: serial_no, //include spare part serial number
                            modelname: modelname,
                            action: 'add_serial'
                          },
                          success: function(response) {
                            if (response == 1) {
                              alert('Serial added.')
                              window.location.reload()
                            } else alert(response)
                          }
                        });
                      }
                    })
                  })
                </script>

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