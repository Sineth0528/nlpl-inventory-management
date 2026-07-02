<?php
require('header.php');

$serial = "";

if (isset($_GET['serial']) && $_GET['serial'] != '') {

    $serial = get_safe_value($con, $_GET['serial']); //serial 

}

if (isset($_GET['id']) && ($_GET['id'] != '')) {

    $id = get_safe_value($con, $_GET['id']); //categorie
    $serial = get_safe_value($con, $_GET['serial']); //serial 
    $res = mysqli_query($con, "SELECT * FROM spare_parts WHERE categorie='$id' AND status = '1' AND `available` IS NULL");
}

?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><?php echo ucfirst($id)  ?></h1>
        <div class="card mb-4">

        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>

            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Serial</th>
                            <th>Specifiaction</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['serial'] ?></td>
                                <td>
                                    <?php

                                    if ($row['categorie'] == "ram") {
                                        echo $row['specifiaction'] . " GB";
                                    } else if ($row['categorie'] == "storage") {
                                        echo $row['specifiaction'] . " GB";
                                    } else {
                                        echo $row['specifiaction'];
                                    }
                                    ?> </td>
                                <?php

                                if (isset($_GET['serial']) && $_GET['serial'] != '') { ?>

                                    <td align="center"><?php echo "<a class='btn btn-success btn-sm' href='assignspareparets_item.php?id=" . $row['id'] . "&serial=" . $serial . "'>Assign</a>"; ?></td>
                                <?php
                                } else { ?>
                                    <td align="center"><?php echo "<a class='btn btn-success btn-sm' href='assignspareparts.php?id=" . $row['serial'] . "'>Assign</a>"; ?></td>
                                <?php }
                                ?>

                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php
require('footer.php');
?>