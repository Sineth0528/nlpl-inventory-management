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

        const selectedValue = encodeURIComponent(this.value);

        // Clear the table body before populating it with new data
        tableBody.innerHTML = '';

        function createEditLink(itemId) {
            return `
                    <td align="center"><a class='btn btn-success btn-sm' href='assignitem.php?id=${itemId}'>Assign</a></td>
                    `;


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
            <td>${createEditLink(item.serial)}</td>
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