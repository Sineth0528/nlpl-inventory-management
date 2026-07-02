<?php
require('header.php');
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Tabel Management</h1>

        <div class="card mb-4">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <td>
                                <a style='text-decoration:none;' href="adddepartment.php">
                                    <h5>Add Departments</h5>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <a style='text-decoration:none;' href="additemcat.php">
                                    <h5>Add Item Category</h5>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <a style='text-decoration:none;' href="addsparecat.php">
                                    <h5>Add Spare Parts Category</h5>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <a style='text-decoration:none;' href="addsoftcat.php">
                                    <h5>Add Software Category</h5>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <a style='text-decoration:none;' href="addipaddress.php">
                                    <h5>Add Ip Range</h5>
                                </a>
                            </td>
                        </tr>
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

            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <form method="POST" action="formhandle.php">
                            <td>Minimum date:</td>
                            <td><input type="date" name="min" required></td>
                            <td> </td>
                            <td>Maximum date:</td>
                            <td><input type="date" name="max" required></td>
                            <td></td>
                            <td>
                            </td>
                    </tr>
                </tbody>
            </table>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button class="btn btn-primary" type="submit" name="daterange"> Download </button>
            </div>
            </form>

        </div>
    </div>
</div>

<?php
require('footer.php');
?>