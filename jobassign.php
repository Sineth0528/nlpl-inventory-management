<?php
require('header.php');

$completedate = date('Y-m-d');

if (isset($_GET['id']) && $_GET['id'] != '') {

  $id     = get_safe_value($con, $_GET['id']);
  $serial = get_safe_value($con, $_GET['productid']);

  $_SESSION['jobid'] = $id;
}

if (isset($_POST['assign'])) {
  $assignto = $_POST['assignto'];
  mysqli_query($con, "UPDATE `jobs` SET `assigned_person`='$assignto' , status = '7' WHERE `id` = '$id' ");
  echo "<script> alert('Assigend'); window.location.href='jobassign.php?id=" . $id  . "&productid=" . $serial . "'; </script>";
}

if (isset($_POST['done'])) {

  //check job to return because when item repair to vendor
  $job_check     = mysqli_query($con, "SELECT order_status, repaired_date, id FROM jobs WHERE productid = '$serial' AND order_status IS NOT NULL ORDER BY id DESC LIMIT 1");
  $job_row       = mysqli_fetch_assoc($job_check);

  if (mysqli_num_rows($job_check) == 0) {
    $checkrow = 0;
  } else {
    $checkrow = 1;
  }

  if (($checkrow != 0) && ($job_row['repaired_date'] == null)) {
    echo "<script> alert('Item Cant Returned! Because Its Out of Repair!'); window.location.href='jobassign.php?id=" . $id  . "&productid=" . $serial . "'; </script>";
  } else {
    $solution = $_POST['solution'];
    mysqli_query($con, "UPDATE `jobs` SET status = '5', solution = '$solution', complete_date='$completedate' WHERE id = '$id' ");
    echo "<script> alert('Job Done!'); window.location.href='requestedjobs.php'; </script>";
  }
}

//ewaste item
if (isset($_POST['ewaste'])) {

  //check job to return because when item repair to vendor
  $job_check     = mysqli_query($con, "SELECT order_status, repaired_date, id FROM jobs WHERE productid = '$serial' AND order_status IS NOT NULL ORDER BY id DESC LIMIT 1");
  $job_row       = mysqli_fetch_assoc($job_check);

  if (mysqli_num_rows($job_check) == 0) {
    $checkrow = 0;
  } else {
    $checkrow = 1;
  }

  if (($checkrow != 0) && ($job_row['repaired_date'] == null)) {
    echo "<script> alert('Item Cant Returned! Because Its Out of Repair!'); window.location.href='jobassign.php?id=" . $id  . "&productid=" . $serial . "'; </script>";
  } else {
    $res = mysqli_query($con, "select * from item where serial='$serial' ");
    $rowwaste = mysqli_fetch_assoc($res);
    $cat = $rowwaste["categorie"];

    $lastempquery = mysqli_query($con, "SELECT * FROM `jobs` WHERE id = '$id' ");
    $row = mysqli_fetch_assoc($lastempquery);
    $lastuser = $row['empno'];

    $solution = $_POST['solution'];

    mysqli_query($con, "INSERT INTO `ewaste`(`category`, `name`, `serialkey`, `lastuser`, `date`,  `reason`)
   VALUES ('$cat','Item','$serial','$lastuser','$completedate','$solution') ");
    mysqli_query($con, "UPDATE `jobs` SET status = '3', solution = 'Broken', complete_date='$completedate' WHERE id = '$id' ");

    mysqli_query($con, "UPDATE item SET item_status='0' WHERE serial='$serial'"); //item tabel status = 0
    mysqli_query($con, "UPDATE `buffer_stock` SET `status` = '0' WHERE `item_serial` = '$serial'"); //buffer stock status = 0
    mysqli_query($con, "UPDATE `ip` SET `device`='',`available`='1',`itemserial`='' WHERE `itemserial`='$serial'"); //remove from ip tabel
    mysqli_query($con, "UPDATE `assign_product` SET `status` = '0' , removedday = '$completedate' WHERE `item_serial` = '$serial'"); //assign_product tabel status = 0

    echo "<script> alert('Ewasted!'); window.location.href='requestedjobs.php'; </script>";
  }
}

if (isset($_POST['jobcat'])) {
  $jobcatselect = $_POST['jobcatselect'];
  mysqli_query($con, "UPDATE `jobs` SET status = '1', jobcat = '$jobcatselect' WHERE id = '$id' ");
  echo "<script> alert('Done!'); window.location.href='jobassign.php?id=" . $id  . "&productid=" . $serial . "'; </script>";
}

//ewaste include sparepart
if (isset($_POST['deleteother'])) {
  $cat = $_POST['cat'];
  $spareserial = $_POST['serial'];
  $reason = $_POST['reason'];

  mysqli_query($con, "INSERT INTO `ewaste`(`category`, `name`, `serialkey`, `lastuser`, `date`,  `reason`)
   VALUES ('$cat','Spare Part','$spareserial','$serial','$completedate','$reason') ");

  echo "<script> alert('Ewasted'); window.location.href='jobassign.php?id=" . $id  . "&productid=" . $serial . "'; </script>";
}

//stock include sparepart but not included in system
if (isset($_POST['stockother'])) {
  $cat     = $_POST['cat'];
  $manu = $_POST['manufaca'];
  $model   = $_POST['model'];
  $spec    = $_POST['spec'];
  $serial  = $_POST['serial'];

  $inventoryId = getlastinventoryid($con); //call function

  if ($serial == NULL) {
    $serial = $inventoryId;
    $checkrow = 0;
  } else {
    $checkquery = mysqli_query($con, "SELECT * FROM spare_parts WHERE serial='$serial'");
    $checkrow = mysqli_num_rows($checkquery);
  }

  if ($checkrow == 0) {
    $query = mysqli_query($con, "INSERT INTO `spare_parts`(`name`, `serial`, `specifiaction`, `categorie`, `type`, `manufacture`,  `status` , `inventoryId`) 
                    VALUES ('$model','$serial','$spec','$cat','Used','$manu', '1' , '$inventoryId')");
    echo "<script> alert('Done!'); window.location.href='jobassign.php?id=" . $id  . "&productid=" . $serial . "'; </script>";
  } else {
    echo "<script> alert('Cant add, Beacuse Same Serial!!'); window.location.href='jobassign.php?id=" . $id  . "&productid=" . $serial . "'; </script>";
  }
}


?>

<div class="card-body">
  <a href="requestedjobs.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
  <main>
    <div class="container">

      <div class="row justify-content-left">

        <div class="card-header">
          <h3 class="text-center font-weight-light my-4">Assign Jobs</h3>
        </div>

        <div class="row justify-content-center">
          <div>

            <div class="card shadow-lg border-0 rounded-lg mt-5">

              <div class="card-body">

                <div class="card-body">

                  <?php
                  $restype   = mysqli_query($con, "select a.*, b.* , d.fname, d.department, d.epfno ,a.id as jobid, c.order_status as newsparestatus from jobs a 
                                                    left join user d on a.empno=d.epfno 
                                                    left join item b on a.productid=b.serial
                                                    left join job_newsparepart c on a.id =c.job_id 
                                                    WHERE a.id = '$id'");
                  $checktype = mysqli_fetch_assoc($restype);
                  $_SESSION['jobempname'] = $checktype['epfno']
                  ?>

                  <!-- job details -->
                  <h6 style='float: right;'>Job ID: <?php echo $checktype['jobid'] ?></h6>

                  <?php
                  if ($checktype['type'] == 'item') {
                    echo "<h6>Product : " . $checktype['model'] . " - " . $checktype['model_number'] . " (" . $checktype['serial'] . ") (" . $checktype['categorie'] . ")" . " </h6>";
                  }
                  ?>

                  <!-- checking cost history -->
                  <?php
                  $check_item_id_query = mysqli_query($con, "SELECT item_cost.*FROM item_cost INNER JOIN item ON item_cost.item_id = item.id WHERE item.serial = '$serial'");
                  $count_row = mysqli_num_rows($check_item_id_query);
                  if ($count_row > 0) {
                  ?>
                    <button style='float: right;' type="button" class="btn btn-outline-info btn-sm" data-toggle="modal" data-target=".bd-example-modal-sm">
                      Cost History
                    </button>
                  <?php } ?>

                  <h6>Job : <?php echo $checktype['details'] ?></h6>
                  <h6>Job Owner : <?php echo $checktype['fname'] . "-" . $checktype['department']   ?></h6>


                  <!-- item repair -->
                  <?php if ($checktype['status'] == 4) { ?>
                    <hr>
                    <h6>Repair Vendor : <?php echo $checktype['repair_vendor'] ?>&nbsp;|
                      Repair Outdate : <?php echo $checktype['repair_outdate'] ?>&nbsp;|
                      Repaired Date : <?php echo $checktype['repaired_date'] ?></h6>
                    <h6></h6>
                  <?php }

                  if ($checktype['order_status'] <> null) {
                    $order_status = $checktype['order_status'];
                    if ($order_status != "99") {
                      $order_status = $order_status - 1;
                    }
                    $order_status_qurey      = mysqli_query($con, "SELECT status_name_after FROM item_repair_outside_status WHERE id = '$order_status'");
                    $order_status_qurey_row  = mysqli_fetch_assoc($order_status_qurey);

                    echo "<H6>Sending to Vendor Status: " . $order_status_qurey_row['status_name_after'] . "</H6>";
                  }
                  ?>

                  <!-- new spare part order -->
                  <?php
                  if ($checktype['newsparestatus'] <> null) {
                    echo "<hr>";
                    $order_status = $checktype['newsparestatus'];
                    switch ($order_status) {
                      case 1:
                        echo "<h6>Order New Spare Part : Quotation Called</h6>";
                        break;
                      case 2:
                        echo "<h6>Order New Spare Part : Approve </h6>";
                        break;
                      case 3:
                        echo "<H6>Order New Spare Part : PO </H6>";
                        break;
                      case 4:
                        echo "<H6>Order New Spare Part : System Approve</H6>";
                        break;
                      case 5:
                        echo "<H6>Order New Spare Part : PO Supplier </H6>";
                        break;
                      default:
                        echo "<H6>Order New Spare Part : Apply </H6>";
                    }
                  }
                  ?>

                  <!-- insert serial number -->
                  <div class="serialwaste"> </div>


                  <!-- tabel for item -->
                  <?php

                  if (($checktype['type'] == "item") && ($_GET['productid'] != NULL)) {
                  ?>
                    <hr>
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>Item Part</th>
                          <th>Description</th>
                          <th>Add Date</th>
                          <th>Remove Date</th>
                          <th>Update Date</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>

                          <?php
                          $res    = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE `item_serial`= '$serial' AND status='1' ORDER BY `item_part`");
                          while ($row = mysqli_fetch_assoc($res)) { ?>

                            <td><?php echo ucfirst($row['item_part'])  ?></td>
                            <td><?php echo $row['description'] ?></td>
                            <td><?php echo $row['add_date'] ?></td>
                            <td><?php echo $row['remove_date'] ?></td>
                            <td><?php echo $row['update_date'] ?></td>
                            <td><?php
                                if ($row['status'] == 1) {
                                  echo "Include";
                                } else {
                                  echo "Removed";
                                }
                                ?></td>

                            <td align="center">
                              <?php
                              if (($checktype['status'] == 7 || 2) && ($row['status'] == 1) && ($checktype['status'] != 5)) { ?>

                                <a class="btn btn-success btn-sm tostock" style="color: white" id="<?= $row['id'] ?>">To Stock</a>
                                <a class="btn btn-danger btn-sm toewaste" style="color: white" id="<?= $row['id'] ?>">To Ewaste</a>

                              <?php } ?>
                            </td>

                        </tr>
                      <?php } ?>

                      <tr>
                        <?php
                        $ewastespare = mysqli_query($con, "SELECT * FROM ewaste WHERE serialkey = '$serial' ");
                        while ($ewaterow = mysqli_fetch_assoc($ewastespare)) { ?>
                          <td><?php echo ucfirst($ewaterow['category'])  ?></td>
                          <td><?php echo ucfirst($ewaterow['category'])  ?></td>
                          <td><?php echo  " - " ?></td>
                          <td><?php echo $ewaterow['date'] ?></td>
                          <td><?php echo $ewaterow['date'] ?></td>
                          <td><?php echo "Removed" ?></td>
                      </tr>
                    <?php } ?>

                    <tr>
                      <td colspan="7"></td>
                    </tr>
                    <tr>
                      <td colspan="6"></td>
                      <td style="text-align: center;">
                        <!-- stock parts -->
                        <button type="button" class="btn btn-sm btn-success push" data-toggle="modal" data-target="#exampleModalCenter1">
                          Stock Part
                        </button>
                        <!-- ewaste parts -->
                        <button type="button" class="btn btn-sm btn-danger push" data-toggle="modal" data-target="#exampleModalCenter">
                          Ewaste Part
                        </button>
                      </td>
                    </tr>

                      </tbody>
                    </table>
                    <!-- tabel for Software -->
                  <?php
                  } else if ($checktype['type'] == "software") { ?>
                    Product
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>Product Key</th>
                          <th>Package</th>
                          <th>End Licence</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>

                          <?php
                          $res    = mysqli_query($con, "SELECT * FROM `softwear` WHERE `productkey`= '$serial' ");
                          while ($row = mysqli_fetch_assoc($res)) { ?>

                            <td><?php echo ucfirst($row['productkey'])  ?></td>
                            <td><?php echo $row['package'] ?></td>
                            <td><?php echo $row['endlicene'] ?></td>
                        </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                  <?php
                  } ?>
                </div>

                <hr>

                <!-- start show button and others -->
                <form method="POST" action="">

                  <?php
                  $checkassigend = mysqli_query($con, "SELECT status, type ,jobcat FROM `jobs` where id = '$id' ");
                  $checkrow      = mysqli_fetch_assoc($checkassigend);

                  // show select assign person
                  if ($checkrow['status']  == "6") {  ?>

                    <div class="form-group row">
                      <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <select class="form-control" name="assignto" required>
                          <option value="">Not Selected</option>
                          <?php
                          $res = mysqli_query($con, "SELECT * FROM `user` WHERE `department`='IT' AND avilable='1' ");
                          while ($row = mysqli_fetch_assoc($res)) {
                          ?>
                            <option value="<?php echo $row['id'] ?>"> <?php echo $row['fname']   ?> </option> <?php } ?>
                        </select>
                        <label>Assign To:</label>
                      </div>
                    </div>

                    <br>

                    <button class="btn btn-success " type="submit" name="assign">Assign</button>

                    <!-- show job done label (when job done)  -->
                  <?php  } else if ($checkrow['status']  == "5") { ?>

                    <div class="alert alert-success" align="center" role="alert">

                      <!-- check if avilabale or not technical resons -->
                      <?php
                      $techincal_query = mysqli_query($con, "SELECT * FROM job_technical WHERE jobid = '$id'");
                      $technical_count = mysqli_num_rows($techincal_query);

                      if ($technical_count > 0) {
                        while ($fetch_tec = mysqli_fetch_assoc($techincal_query)) {
                          echo "<b>" . $fetch_tec['solution'] . "</b>";
                        }
                      }
                      ?>
                      <b><?php echo $checktype['solution'] ?></b> <br>
                      <b>Job Done!</b>
                    </div>

                    <!-- show job done label (when job done)  -->
                  <?php  } else if ($checkrow['status']  == "3") { ?>

                    <div class="alert alert-danger" align="center" role="alert">
                      <b><?php echo $checktype['solution'] ?></b> <br>
                      <b>Ewasted!</b>
                    </div>


                    <!-- show job categorie -->
                  <?php
                  } else if (($checkrow['status'] == "7") && ($checkrow['type'] == "item")) { ?>

                    <div class="form-group row">
                      <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <select class="form-control" name="jobcatselect">
                          <option value="Not Selected"> Not selected </option>
                          <option value="S/W">S/W</option>
                          <option value="H/W">H/W</option>
                          <option value="N/W">N/W</option>
                          <option value="Other">Other</option>
                        </select>
                        <label>Job Categorie</label>
                      </div>
                    </div>

                    <button class="btn btn-success " type="submit" name="jobcat">Done</button>

                    <!-- after select job categorie   -->
                  <?php
                  } else if (($checkrow['status'] == "1" || "4") && ($checkrow['type'] == "item") && ($checkrow['jobcat'] == "H/W") || ($checkrow['jobcat'] == "N/W") || ($checkrow['jobcat'] == "Other")) {
                    $cat = $checktype['categorie'];
                    echo "<a class='btn btn-primary' target='_blank' href='technicalissue.php?jobid=" . $id . "'>Technical Issue</a> &nbsp; &nbsp;";
                    echo "<a class='btn btn-primary' target='_blank' href='viewstockitem_jobs.php?jobid=" . $id . "&cat=" . $cat . "'>Replace</a> &nbsp; &nbsp;";
                    echo "<a class='btn btn-primary' target='_blank' href='partpending.php?id=" . $id . "'>Part Pending</a> &nbsp; &nbsp;";
                    echo "<a class='btn btn-primary' target='_blank' href='repairitem.php?id=" . $id . "'>Sending to Vendor</a>";
                    echo "<button class='btn btn-danger' style='float: right;' type='submit' onclick='return myConfirm();' name='ewaste'>To Ewaste (Item)</button>";
                  ?>


                    <?php
                    echo "<hr>";
                    echo "<button class='btn btn-success' style='float: right;' type='submit' name='done'>Job Done</button>";
                    echo "<br>";
                    ?>

                    <p>
                    <div class="form-floating mb-3">
                      <input class="form-control form-control-sm border border-success" type="text" name="solution" />
                      <label><b>Reason</b></label>
                    </div>
                    </p>

                    <!-- Start Software Solution -->
                  <?php
                  } else if (($checkrow['status']  == "7") && ($checkrow['type']  == "software") || ($checkrow['jobcat'] == "S/W")) {

                    echo "<a class='btn btn-primary' href='viewstocksoft.php?id=" . $id . "'>Replace Software Licence</a> &nbsp;";
                    echo "<button class='btn btn-success' style='float: right;' type='submit' name='done'>Job Done</button> &nbsp; &nbsp;";
                    echo "<a class='btn btn-primary' href='ordernewsparepart.php?id=" . $id . "'>Order New Software</a> &nbsp; &nbsp;"; ?>

                    <p>
                    <div class="form-floating mb-3">
                      <input class="form-control form-control-sm border border-success" type="text" name="solution" />
                      <label><b>Solution</b></label>
                    </div>
                    </p>

                    <!-- Other Solution -->
                  <?php
                  } else if (($checkrow['status']  == "7") && ($checkrow['type']  == "other")) {
                    echo "<button class='btn btn-success' style='float: right;' type='submit' name='done'>Job Done</button> <br> <br>"; ?>

                    <div class="form-floating mb-3">
                      <input class="form-control form-control-sm border border-success" type="text" name="solution" />
                      <label><b>Solution</b></label>
                    </div>

                  <?php
                  } ?>

                </form>

                <!-- Modal Ewaste -->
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
                          <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Part Categorie</label>
                            <input class="form-control form-control-sm border border-primary" type="text" name="cat" required />
                          </div>
                          <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Serial</label>
                            <input class="form-control form-control-sm border border-primary" type="text" name="serial" />
                          </div>
                          <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Reason</label>
                            <input class="form-control form-control-sm border border-primary" type="text" name="reason" required />
                          </div>
                        </div>

                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          <button type="submit" name="deleteother" class="btn btn-danger">Ewaste</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- Modal Stock -->
                <div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Add to Stock</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>

                      <form action="" method="POST">
                        <div class="modal-body">
                          <div class="form-group">
                            <select class="form-control form-control-sm border border-primary" name="cat" required>
                              <option value=""> Not selected </option>
                              <?php
                              $sql = "SELECT * FROM spare_partscat where status IS NULL";
                              $res = mysqli_query($con, $sql);
                              while ($row = mysqli_fetch_assoc($res)) {
                                echo '<option value="' . $row["name"] . '">' . $row["name"] . '</option>';
                              }
                              ?>
                            </select>
                          </div>
                          <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Manufacture</label>
                            <input class="form-control form-control-sm border border-primary" type="text" name="manufaca" />
                          </div>
                          <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Model Number</label>
                            <input class="form-control form-control-sm border border-primary" type="text" name="model" />
                          </div>
                          <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Specification</label>
                            <input class="form-control form-control-sm border border-primary" type="text" name="spec" required />
                          </div>
                          <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Serial</label>
                            <input class="form-control form-control-sm border border-primary" type="text" name="serial" />
                          </div>
                        </div>

                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          <button type="submit" name="stockother" class="btn btn-success">To Stock</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- Modal for cost history -->
                <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Cost History</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">

                        <table class="table table-bordered">
                          <tr>
                            <th colspan="2">Date</th>
                            <th>Cost</th>
                            <th>Note</th>
                          </tr>
                          <tr>
                            <?php while ($fetch_cost = mysqli_fetch_assoc($check_item_id_query)) { ?>
                              <td colspan="2"> <?php echo $fetch_cost['date'] ?> </td>
                              <td> <?php echo "Rs. " . $fetch_cost['cost'] ?> </td>
                              <td> <?php echo $fetch_cost['note'] ?> </td>
                          </tr>
                        <?php } ?>
                        <tr>
                          <td colspan="2"><b>Total</b></td>
                          <td>
                            <b>
                              <?php
                              $total_query = mysqli_query($con, "SELECT SUM(item_cost.cost) AS total FROM item_cost INNER JOIN item ON item_cost.item_id = item.id WHERE item.serial = '$serial'");
                              $total_fetch = mysqli_fetch_assoc($total_query);
                              echo "Rs. "  . $total_fetch['total'];
                              ?>
                            </b>
                          </td>
                          <td>&nbsp;</td>
                        </tr>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>



                <script>
                  function myConfirm() {
                    var result = confirm("Are You Sure to Do This?");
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
                          } else {
                            alert(response);
                          }
                        }
                      });
                    })

                    //Add new serial for ewaste
                    $(document).on("click", "#add_new_serial", function() {
                      let serial_no = $('#serial_no').val()
                      let modelname = $('#modelname').val()
                      let item_id = $('#sitemid').val()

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
                            } else {
                              alert(response);
                            }
                          }
                        });
                      }
                    })

                    /////////////////////////////////////////////////////////////////////////////////////////////////

                    //Check stock serial
                    $(".tostock").click(function() {
                      let item_id = $(this).attr("id")
                      $.ajax({
                        type: "POST",
                        url: "sparepartsstock.php",
                        data: {
                          item_id: item_id,
                          action: "tostock"
                        },
                        success: function(response) {
                          if (response != 1) {
                            $('.serialwaste').html(response)
                          } else if (response == 1) {
                            alert('Back to Stock');
                            window.location.reload();
                          } else {
                            alert(response);
                          }
                        }
                      });
                    })

                    //Add new serial for stock
                    $(document).on("click", "#add_new_serial", function() {
                      let serial_no = $('#serial_no').val()
                      let name = $('#name').val()
                      let manufac = $('#manufac').val()
                      let item_id = $('#sitemid').val()

                      if (!serial_no) {
                        alert('Need a serial number to procced.')
                      } else {
                        $.ajax({
                          type: "POST",
                          url: "sparepartsstock.php",
                          data: {
                            item_id: item_id, //main id
                            serial_no: serial_no, //include spare part serial number
                            name: name,
                            manufac: manufac,
                            action: 'add_serial'
                          },
                          success: function(response) {
                            if (response == 1) {
                              alert('Serial added.')
                              window.location.reload()
                            } else {
                              alert(response);
                            }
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