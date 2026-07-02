<?php
require('header.php');

if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']);

    $itemquery = mysqli_query($con, "SELECT * FROM spare_parts WHERE id = '$id'");
    $itemres = mysqli_fetch_assoc($itemquery);
}
?>

<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">


                <div class="row justify-content-center">
                    <div class="col-lg-11">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <div class="card-body">

                                    <!-- show more details about item -->
                                    <?php
                                    echo "<h6 style='float: right; color: #2E8B57;'> ID: " . $itemres['inventoryId']  . "</h6>";
                                    ?>

                                    <h6> Manufacture : <?php echo $itemres['manufacture']; ?> </h6>
                                    <h6> Price : <?php echo $itemres['price']; ?> </h6>
                                    <h6> Purchased Day : <?php echo $itemres['date']; ?> </h6>
                                    <h6> Start Warerenty : <?php echo $itemres['startlicence']; ?> </h6>
                                    <h6> Vendor : <?php echo $itemres['vendor']; ?> </h6>
                                    <h6> Type : <?php echo $itemres['type']; ?> </h6>

                                    <!-- End show more details about item -->

                                    <!-- Show assign item  -->

                                    <?php
                                    if ($itemres['status'] == 0) {
                                        echo "<hr>";
                                        $assign_query = mysqli_query($con, "SELECT c.serial , c.model , c.categorie , c.inventoryId , e.epfno , e.fname FROM spare_parts a 
                                        LEFT JOIN item_specifiaction b ON a.id = b.itempart_id 
                                        LEFT JOIN item c ON b.item_serial = c.serial 
                                        LEFT JOIN assign_product d ON c.serial = d.item_serial 
                                        LEFT JOIN user e ON d.empno = e.epfno 
                                        WHERE a.status = '0' AND a.id = '$id'");
                                        $fetch_data = mysqli_fetch_assoc($assign_query);
                                    ?>
                                        <h5 style='color: blue;'>Assign Item And User</h5>
                                        <h6> Inventory ID : <?php echo $fetch_data['inventoryId']; ?> </h6>
                                        <h6> Serial : <?php echo $fetch_data['serial']; ?> </h6>
                                        <h6> Model : <?php echo $fetch_data['model']; ?> </h6>
                                        <h6> Categorie : <?php echo $fetch_data['categorie']; ?> </h6>
                                        <?php
                                        if ($fetch_data['epfno'] <> NULL) {
                                        ?>
                                            <br>
                                            <h6> EMPNO : <?php echo $fetch_data['epfno']; ?> </h6>
                                            <h6> Name : <?php echo $fetch_data['fname']; ?> </h6>

                                    <?php
                                        }
                                    }
                                    ?>

                                    <!-- End Show assign item  -->



                                </div>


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