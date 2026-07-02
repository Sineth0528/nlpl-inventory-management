<?php
require ('header.php');

$serial = get_safe_value($con, $_GET['id']); //get serial

//one item
if(isset($_POST['adddisassemble'])){

    $name       = $_POST['model'];
    $itemserial = $_POST['itemserial'];
    $itemspec   = $_POST['itemspec'];
    $spec       = $_POST['spec'];
    $date       = date('Y-m-d');

        mysqli_query($con , "INSERT INTO `spare_parts`(`name`, `serial`, `mainserial` ,`specifiaction`, `categorie`, `date`, `status`) 
        VALUES ('$name','$itemserial','$serial','$spec','$itemspec','$date', '1')" );

        switch($itemspec){
			case "ram":		
                
                $res      = mysqli_query($con , "SELECT ram from item_specifiaction WHERE item_serial = '$serial' ");
                $row      = mysqli_fetch_assoc($res);
                $ramtabel = $row['ram'];
                
                if($ramtabel <> $spec){
                    $updateram = $ramtabel - $spec;
                    mysqli_query($con , "UPDATE `item_specifiaction` SET `ram`='$updateram' WHERE `item_serial`= '$serial'");
                } else {
                    mysqli_query($con , "UPDATE `item_specifiaction` SET `ram`='' WHERE `item_serial`= '$serial'");
                }             
            break;
            
			case "storage":
				mysqli_query($con , "UPDATE `item_specifiaction` SET `storage`='' WHERE `item_serial`= '$serial'");
			break;

			case "dvd":
				mysqli_query($con , "UPDATE `item_specifiaction` SET `dvd`='' WHERE `item_serial`= '$serial'");
			break;

			default:	
        }

        echo "<script> alert('Data Added! Thank You'); window.location.href='ewaste.php'; </script>";

}

//add more item
if(isset($_POST['addmoreitem']))
    {

        $name       = $_POST['model'];
        $itemserial = $_POST['itemserial'];
        $itemspec   = $_POST['itemspec'];
        $spec       = $_POST['spec'];
        $date       = date('Y-m-d');

        mysqli_query($con , "INSERT INTO `spare_parts`(`name`, `serial`, `mainserial` ,`specifiaction`, `categorie`, `date` , `status`) 
        VALUES ('$name','$itemserial','$serial','$spec','$itemspec','$date' , '1') " );
        
        switch($itemspec){
			case "ram":		
                
                $res      = mysqli_query($con , "SELECT ram from item_specifiaction WHERE item_serial = '$serial' ");
                $row      = mysqli_fetch_assoc($res);
                $ramtabel = $row['ram'];
                
                if($ramtabel <> $spec){
                    $updateram = $ramtabel - $spec;
                    mysqli_query($con , "UPDATE `item_specifiaction` SET `ram`='$updateram' WHERE `item_serial`= '$serial'");
                } else {
                    mysqli_query($con , "UPDATE `item_specifiaction` SET `ram`='' WHERE `item_serial`= '$serial'");
                }             
            break;
            
			case "storage":
				mysqli_query($con , "UPDATE `item_specifiaction` SET `storage`='' WHERE `item_serial`= '$serial'");
			break;

			case "dvd":
				mysqli_query($con , "UPDATE `item_specifiaction` SET `dvd`='' WHERE `item_serial`= '$serial'");
			break;

			default:	
        }

        ?>

        

<script> var serial = <?php echo $serial; ?>; </script>

<?php
        echo "<script>
        alert('Data Added! Thank You'); window.location.href='disassemble.php?id=' + serial ; </script>";

    }
?>

<div class="card-body">
<main>
<div class="container">
    <div class="row justify-content-left">
                            
                                
                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Disassemble Items</h3></div>

                <div class="row justify-content-center">
                <div class="col-lg-11">
				<div class="card shadow-lg border-0 rounded-lg mt-5">

                <div class="card-body">

                     <form method="POST" action="">

                    <div class="form-group row">

                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                <select class="form-control" name="itemspec"  id="itemspec">
                                    <option value="Not Selected" > Not selected </option>
                                    <option value="ram"> RAM </option> 
                                    <option value="storage"> Storage </option> 
                                    <option value="dvd"> DVD </option> 
                                    <option value="other"> Other </option> 
                                </select>
                                <label>Part</label>
                             </div>

                            <!-- spec -->
                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" id="spec" >
                                
                            </div>

                    </div>
                    <br>

                    <div class="form-group row">
                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <input class="form-control form-control-sm" type="text" name="itemserial" required />
                            <label>Serial Key</label>
							</div>

							<div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <input class="form-control form-control-sm" type="text" name="model" />
                            <label>Brand Name</label>
                            </div>
                    </div>
                    <br>
                            
                    <button class="btn btn-primary" type="submit" name="addmoreitem">Add More</button>
                        <button class="btn btn-primary" type="submit" name="adddisassemble">Submit</button>
                                
                                   
                        </form>



<script>
		$(document).ready(function(){
			$("#itemspec").on("change", function(){
				var itemspec = $("#itemspec").val();
                var serial = <?php echo $serial; ?>;
				var getURL     = "get-itemspec.php?itemspec=" + itemspec + "&serial=" + serial;
				$.get(getURL, function(data, status){
					$("#spec").html(data);
				});
			});
});	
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
require ('footer.php');
?>