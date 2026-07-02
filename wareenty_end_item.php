<?php
require('header.php');

//remaining item list
$sql = "SELECT * FROM `item` WHERE `item_status` != '0' ORDER BY `inventoryId` DESC";
$res = mysqli_query($con, $sql);

?>

<main>
    <a href="javascript:window.open('','_self').close();"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <br>
        <div class="card mb-4">
            <div class="card-body">
                <table class="table table-striped table-bordered">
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
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            while ($row = mysqli_fetch_assoc($res)) {

                                $date1 = date_create(date("Y-m-d"));
                                $date2 = date_create($row['endlicene']);
                                $diff = date_diff($date1, $date2);
                                $datecheck = $diff->format("%R%a");

                                if (($datecheck > 0) && ($datecheck < 30) && ($row['endlicene'] != NULL)) { ?>
                                    <td><?php echo "<a style='text-decoration:none; color: #000000; font-weight:bold;' href='itemspec.php?id=" . $row['id'] . "'>" . $row['inventoryId'] . "</a>"; ?></td>
                                    <td><?php echo $row['categorie'] ?></td>
                                    <td><?php echo $row['manufacture'] ?></td>
                                    <td><?php echo $row['model'] ?></td>
                                    <td><?php echo $row['model_number'] ?></td>
                                    <td><?php echo $row['serial']; ?></td>
                                    <td><?php echo $row['endlicene'] ?></td>
                                    <td><?php echo $datecheck; ?> </td>
                                <?php } ?>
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