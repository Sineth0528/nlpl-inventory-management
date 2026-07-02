<?php
require('header.php');

if (isset($_POST['Assign'])) {

    $itemid = $_POST['id'];
    $userempno = $_POST['empno'];
    $date = date("Y-m-d");

    //get_serial for insert and update tabel
    $serial_query = mysqli_query($con, "SELECT serial FROM item WHERE id = '$itemid'");
    $serial_get   = mysqli_fetch_assoc($serial_query);
    $serial       = $serial_get['serial'];

    mysqli_query($con, "INSERT INTO `temp_assign`(`item_serial`, `empno`, `issuedate`, `status` , type) VALUES ('$serial','$userempno','$date' , '1' , 'item')");
    mysqli_query($con, "UPDATE `buffer_stock` SET proassign='0' WHERE item_serial='$serial'");

    echo "<script> alert('ITEM Assigend!'); </script>";
}

?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h3 align="center">Tempory Assign Item</h3>
        <div class="card mb-4">
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <div class="form-group row">
                    <?php
                    //department db  
                    $sql = "SELECT DISTINCT categorie FROM buffer_stock WHERE status = '1' AND proassign = '1' ";
                    $res = mysqli_query($con, $sql);
                    ?>

                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <select class="form-control" name="dep" id="dropdown">
                            <option value="Not Selected"> Not selected </option>
                            <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                <option value="<?php echo $row['categorie'] ?>"> <?php echo $row['categorie'] ?> </option> <?php } ?>
                        </select>
                        <label>Item Cat</label>
                    </div>
                </div>
                <br>
            </div>
            <div class="card-body">
                <!--  -->
                <div class="form-group row">
                    <!-- Add a search input field -->
                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <input type="text" class="form-control" id="searchInput" placeholder="Search">
                        <label for="searchInput">Search</label>
                    </div>
                </div>

                <table class="table table-striped table-bordered" id="result-table">
                    <thead>
                        <tr>
                            <th>Inventory Id</th>
                            <th>Manufacturer</th>
                            <th>Serial</th>
                            <th>Model</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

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

                    <div class="form-group row">
                        <?php
                        //user db  
                        $res = mysqli_query($con, "SELECT * FROM `department`");
                        ?>

                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <select class="form-control" name="dep" id="dep">
                                <option value="Not Selected"> Not selected </option>
                                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                    <option> <?php echo $row['name'] ?> </option> <?php } ?>
                            </select>
                            <label>Department</label>
                        </div>



                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <select class="form-control" name="empno" id="empno">

                            </select>
                            <label for="empno">EMPNO - NAME</label>
                        </div>

                        <div class="fetched-data"></div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" name="Assign" class="btn btn-success">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {

        //get employer details ajax
        $("#dep").on("change", function() {
            var dep = $("#dep").val();
            var getURL = "get-depuser.php?dep=" + dep;
            $.get(getURL, function(data, status) {
                $("#empno").html(data);
            });
        });
    });

    function filterTable() {
        const searchInput = document.getElementById('searchInput');
        const filterValue = searchInput.value.toLowerCase();
        const tableRows = document.querySelectorAll('#result-table tbody tr');

        tableRows.forEach(row => {
            const inventoryId = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
            const manufacture = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const serial = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const model = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
            const editLink = row.querySelector('td:nth-child(5)').innerHTML;

            // Show/hide rows based on the filter
            if (
                inventoryId.includes(filterValue) ||
                manufacture.includes(filterValue) ||
                serial.includes(filterValue) ||
                model.includes(filterValue)
            ) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Add an event listener to the search input field
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', filterTable);



    // Add an event listener to the dropdown
    dropdown.addEventListener('change', function() {

        // Get references to the dropdown and table elements
        const dropdown = document.getElementById('dropdown');
        const tableBody = document.querySelector('#result-table tbody');

        const selectedValue = this.value;

        // Clear the table body before populating it with new data
        tableBody.innerHTML = '';

        function createEditLink(itemId) {
            return `
                    <button id="${itemId}"
                        type="button"
                        class="btn btn-success btn-sm push"
                        data-toggle="modal"
                        data-target="#exampleModalCenter"
                        onclick="passid(this.id)">
                        Assign
                    </button>`;


        }


        // Make an AJAX request to fetch data from the server
        fetch(`get_for_tempory_assign.php?selectedValue=${selectedValue}`)
            .then(response => response.json())
            .then(data => {
                // Populate the table with the fetched data
                data.forEach(item => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
            <td>${item.inventoryId}</td>
            <td>${item.manufacture}</td>
            <td>${item.serial}</td>
            <td>${item.model}</td>
            <td>${createEditLink(item.id)}</td>
          `;
                    tableBody.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });
    });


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