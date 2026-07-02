<?php
require('header.php');

$today = date('Y-m-d');

if (isset($_GET['id']) && $_GET['id'] != '') {
  $id = get_safe_value($con, $_GET['id']);

  $job_query = mysqli_query($con, "SELECT a.*, b.department, b.department FROM jobs a 
                                    INNER JOIN user b ON a.empno = b.epfno 
                                    WHERE a.id = '$id'");
  $job_row   = mysqli_fetch_assoc($job_query);
}


if (isset($_POST['addjob'])) {

  if (empty($_POST['serial'])) {
    if (isset($_POST['item'])) {
      $item = $_POST['item'];
    } else {
      $item = null;
    }
  } else {
    $item = $_POST['serial'];
  }

  $type    = $_POST['type'];
  $problem = $_POST['problem'];
  $empno   = $_POST['empno'];
  $date    = $_POST['date'];
  $status  = '6';

  if (!isset($id)) {
    mysqli_query($con, "INSERT INTO `jobs`(`empno`, `productid`, `type`, `date`, `details`, `status`) 
    VALUES ('$empno','$item','$type','$date','$problem','$status')");
    echo "<script> alert('Your Job Request Send! Thank You'); window.location.href='index.php'; </script>";
  } else {
    mysqli_query($con, "UPDATE jobs SET productid = '$item', type = '$type', details = '$problem' WHERE id = '$id' ");
    echo "<script> alert('Your Job Request Send! Thank You'); window.location.href='jobassign.php?id=" . $id . "&productid= " . $item . "'; </script>";
  }
}

?>

<div class="card-body">
  <main>
    <div class="container">
      <div class="row justify-content-left">
        <div class="card-header">
          <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
          <h3 class="text-center font-weight-light my-4">Tell Us Your Problem!</h3>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-11">
            <div class="card shadow-lg border-0 rounded-lg mt-5">

              <div class="card-body">

                <form method="POST" action="">

                  <div class="form-group row">

                    <div class="form-group row">

                      <?php
                      if (!isset($id)) {
                        //user db  
                        $res = mysqli_query($con, "SELECT * FROM `department`");
                      ?>

                        <div class="form-group row">
                          <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <input class="form-control form-control-sm" type="text" name="serial" id="serial" />
                            <label>Enter Item Serial</label>
                          </div>
                        </div>
                        <hr>
                      <?php } ?>

                      <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <?php if (!isset($id)) { ?>
                          <select class="form-control" name="dep" id="dep">
                            <option value="Not Selected"> Not selected </option>
                            <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                              <option> <?php echo $row['name'] ?> </option> <?php } ?>
                          </select>
                          <label>Department</label>
                        <?php } else { ?>

                          <input class="form-control form-control-sm" type="text" name="dep" id="dep" value="<?php echo $job_row['department']; ?>" readonly />
                          <label>Department</label>

                        <?php } ?>
                      </div>



                      <div class=" form-floating col-sm-6 mb-3 mb-sm-0">
                        <?php if (!isset($id)) { ?>
                          <select class="form-control" name="empno" id="empno">

                          </select>
                          <label for="empno">EMPNO - NAME</label>
                        <?php } else { ?>
                          <input class="form-control form-control-sm" type="text" name="empno" id="empno" value="<?php echo $job_row['empno']; ?>" readonly />
                          <label>EMPNO</label>
                        <?php } ?>
                      </div>

                    </div>
                    <br>

                    <div class="form-group row">

                      <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <select class="form-control" name="type" onchange='checkIfYes()' id="type">
                          <option value="Not Selected">Not Selected</option>
                          <option value="item"> Item </option>
                          <option value="software"> Software </option>
                          <option value="other"> Other </option>
                        </select>
                        <label>Product Categorie</label>
                      </div>

                      <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="pro">
                        <select class="form-control" name="item" id="item">

                        </select>
                        <label for="item">Select Product</label>
                      </div>

                    </div>
                    <br>

                    <div class="form-group row">
                      <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <input class="form-control form-control-sm" type="date" name="date" value="<?php echo $today ?>" />
                        <label>Job Date</label>
                      </div>
                    </div>

                    <br>

                    <div class="form-floating mb-3">
                      <input class="form-control form-control-sm" type="text" name="problem" value="<?php if (isset($id)) {
                                                                                                      echo $job_row['details'];
                                                                                                    } ?>" required />
                      <label>Problem??</label>
                    </div>

                    <button class=" btn btn-primary" type="submit" name="addjob">Submit</button>
                </form>



                <script>
                  $(document).ready(function() {

                    //get employer details ajax
                    $("#dep").on("change", function() {
                      var dep = $("#dep").val();
                      console.log(dep);
                      var getURL = "get-depuser.php?dep=" + dep;
                      $.get(getURL, function(data, status) {
                        $("#empno").html(data);
                      });
                    });

                    $("#type").on("change", function() {
                      var type = $("#type").val();
                      var empno = $("#empno").val();
                      var getURL = "get-product.php?itemcatname=" + type + "&empno=" + empno;
                      $.get(getURL, function(data, status) {
                        $("#item").html(data);
                      });
                    });

                    $(function() {
                      $("#serial").autocomplete({
                        source: "get-serial.php",
                        select: function(event, ui) {
                          event.preventDefault();
                          $("#serial").val(ui.item.value);
                        }
                      });
                    });

                    $("#serial").on("change", function() {
                      var serial = $("#serial").val();

                      //$("#dep").val("Accounts");
                      //$("#dep").css("pointer-events", "none");
                      $.ajax({
                        type: 'post',
                        url: 'get-job-serial.php',
                        //data:'tr_code='+tr_code,
                        data: {
                          'serial': serial,
                        },
                        success: function(html) {
                          var data = JSON.parse(html);

                          var epf = data[0].epf;
                          var dep = data[0].dep;
                          var fname = data[0].fname;

                          $("#dep").val(dep);
                          $("#dep").css("pointer-events", "none");
                          $("#empno").html("<option value=' " + epf + "'> " + epf + " - " + fname + " </option>");
                          $("#empno").css("pointer-events", "none");
                          $("#type").val("item");
                          $("#type").css("pointer-events", "none");
                        }
                      });
                    });

                  });

                  function checkIfYes() {
                    if (document.getElementById('type').value == 'other') {
                      document.getElementById('pro').style.display = 'none';
                    } else if (document.getElementById('type').value == 'Not Selected') {
                      document.getElementById('pro').style.display = 'none';
                    } else {
                      document.getElementById('pro').style.display = '';
                    }
                  }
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