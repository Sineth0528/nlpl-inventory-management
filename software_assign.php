<?php
require('header.php');
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h3 align="center">Assign Item</h3>
        <div class="card mb-4">
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <div class="form-group row">
                    <?php
                    //softwareproductcategorie db  
                    $sql = "SELECT * FROM softwareproduct WHERE status IS NULL";
                    $res = mysqli_query($con, $sql);
                    ?>

                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <select class="form-control" name="softwareproduct" id="package">
                            <option value="Not Selected"> Not selected </option>
                            <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                <option value="<?php echo $row['id'] ?>"> <?php echo $row['name'] ?> </option> <?php } ?>
                        </select>
                        <label>Package</label>
                    </div>

                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                        <select class="form-control" name="subcat" id="subcat">

                        </select>
                        <label for="subcat">Select Product</label>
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
                            <th>Product Key</th>
                            <th>Remaning Qty</th>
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

<script>
    $(document).ready(function() {
        $("#package").on("change", function() {
            var package = $("#package").val();
            var getURL = "get-softsubcat.php?package=" + package;
            $.get(getURL, function(data, status) {
                $("#subcat").html(data);
            });
        });
    });


    function filterTable() {
        const searchInput = document.getElementById('searchInput');
        const filterValue = searchInput.value.toLowerCase();
        const tableRows = document.querySelectorAll('#result-table tbody tr');

        tableRows.forEach(row => {
            const productkey = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
            const remaningqty = row.querySelector('td:nth-child(2)').textContent.toLowerCase();

            // Show/hide rows based on the filter
            if (
                productkey.includes(filterValue) ||
                remaningqty.includes(filterValue)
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
    subcat.addEventListener('change', function() {

        // Get references to the dropdown and table elements
        const package = document.getElementById('package').value;
        const subcat = document.getElementById('subcat').value;
        // console.log(package);
        // console.log(subcat);
        const tableBody = document.querySelector('#result-table tbody');


        // Clear the table body before populating it with new data
        tableBody.innerHTML = '';

        function createEditLink(id) {
            return `
                    <td align="center"><a class='btn btn-success btn-sm' href='assignsoftware.php?id=${id}'>Assign</a></td>
                    `;


        }


        // Make an AJAX request to fetch data from the server
        fetch(`get_assign_soft.php?package=${package}&subcat=${subcat}`)
            .then(response => response.json())
            .then(data => {
                // Populate the table with the fetched data
                data.forEach(soft => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
            <td>${soft.productkey}</td>
            <td>${soft.remaningqty}</td>
            <td>${createEditLink(soft.productkey)}</td>
          `;
                    tableBody.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });
    });
</script>


<?php
require('footer.php');
?>