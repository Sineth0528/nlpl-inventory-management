<?php
require('header.php');

$pk = "";
$softwareproduct = "";
$purchased_date = "";
$startlicence = "";
$endlicene = "";
$type = "";

$msg = "";

$same_serial = array();


if (isset($_GET['id']) && $_GET['id'] != '') {

	$id = get_safe_value($con, $_GET['id']);
	$res = mysqli_query($con, "select * from softwear where id='$id'");
	$check = mysqli_num_rows($res);
	if ($check > 0) {
		$row = mysqli_fetch_assoc($res);
		$productkey = $row["productkey"];
	} else {
		header('location:software.php');
		die();
	}
}

if (isset($_POST['addsoft'])) {


	$softwareproduct = $_POST['softwareproduct'];
	$subcat = $_POST['subcat'];
	$purchased_date = $_POST['purchased_date'];
	$startlicence = $_POST['startlicence'];
	$endlicene = $_POST['endlicene'];
	$type = $_POST['type'];
	$qty = $_POST['qty'];
	$wartype = $_POST['wartype'];

	if ($wartype == "life") {
		$wartype = "0"; // 0 mean life time
		$endlicene = "0";
	} else {
		$wartype = "1"; //1 mean limited time
	}


	//software details add and update
	if ($msg == '') {
		if (isset($_GET['id']) && $_GET['id'] != '') {
			$productkey = $_POST['productkey1'];
			mysqli_query($con, "UPDATE softwear SET productkey='$productkey',package='$softwareproduct', purchased_date='$purchased_date', startlicence='$startlicence' ,endlicene='$endlicene', status='1' WHERE id='$id' ");
		} else {

			/* This part add for get names from db -> start */
			$get_main_name = mysqli_query($con, "SELECT * FROM softwareproduct WHERE id = '$softwareproduct'");
			$row_main      = mysqli_fetch_assoc($get_main_name);
			$main_name     = $row_main['name'];

			$get_sub_name  = mysqli_query($con, "SELECT * FROM software_product_sub WHERE id = '$subcat' AND main_id = '$softwareproduct'");
			$row_sub       = mysqli_fetch_assoc($get_sub_name);
			$sub_name      = $row_sub['name'];

			$softwareproduct_name = $main_name . " " . $sub_name;
			/* ->end */


			//insert with loop
			if (isset($_POST['num'])) {
				$num = $_POST['num']; //get hidden input value
			} else {
				$num = 1;
			}

			$x = 1;
			while ($x <= $num) {
				$productkey  = trim($_POST['productkey' . $x]); //get serial key from input field

				$checkquery = mysqli_query($con, "SELECT * FROM softwear WHERE productkey='$productkey'");
				$checkrow = mysqli_num_rows($checkquery);

				if ($checkrow == 0) {
					$view = mysqli_query($con, "INSERT INTO `softwear`(`productkey`, `package`, `purchased_date`, `startlicence`, `endlicene`, `type`, `qty`, `remaningqty`, `status` , `warr_type`, `main_id`, `sub_id`) 
													VALUES ('$productkey','$softwareproduct_name','$purchased_date','$startlicence','$endlicene','$type','$qty', '$qty' ,'1' , '$wartype', '$softwareproduct', '$subcat')");
				} else {
					$same_serial[] = $productkey;
				}
				$x = $x + 1;
			}

			if (!empty($same_serial)) {
				$display_arr = implode(" , ", $same_serial);
				echo '<script type="text/javascript">alert("Same Serial: ' . $display_arr . '")</script>';
			} else {
				//echo '<script">alert("' . $display_arr . '")</script>';
				echo "<script> alert('Data Added! Thank You'); window.location.href='software.php'; </script>";
				die();
			}
		}
	}
}


// show edit data
if (isset($_GET['id']) && $_GET['id'] != '') {

	$id = get_safe_value($con, $_GET['id']);
	$res = mysqli_query($con, "select * from softwear where id='$id'");
	$row = mysqli_fetch_assoc($res);
	$pk = $row['productkey'];
	$package = $row['package'];
	$purchased_date = $row['purchased_date'];
	$startlicence = $row['startlicence'];
	$endlicene = $row['endlicene'];
}
?>


<div class="card-body">

	<main>
		<div class="container">
			<div class="row justify-content-left">


				<div class="card-header">
					<a href="software.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
					<h3 class="text-center font-weight-light my-4">Add Software</h3>
				</div>

				<div class="row justify-content-center">
					<div class="col-lg-11">
						<div class="card shadow-lg border-0 rounded-lg mt-5">

							<div class="card-body">


								<div class="field_error" style='color:red'><?php echo $msg ?></div>

								<form method="POST" action="">

									<div class="form-group row">
										<div class="form-floating col-sm-6 mb-3 mb-sm-0">
											<select class="form-control" name="wartype" onchange='checkwarr()' id="getwarrenty">
												<option value="Not Selected"> Not selected </option>
												<option id="Bundle" value="life">Life Time Warranty</option>
												<option id="Solo" value="limited">Limited Time Warranty</option>
												<!-- <option id="Solo" value="life">Open Source</option> -->
											</select>
											<label>Warrenty ??</label>
										</div>
									</div>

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
											<select class="form-control" name="subcat" id="subcat" required>

											</select>
											<label for="subcat">Select Product</label>
										</div>
									</div>

									<div class="form-group row">
										<div class="form-floating col-sm-6 mb-3 mb-sm-0">
											<input class="form-control form-control-sm" placeholder="Purchased Date" type="date" name="purchased_date" required value="<?php echo $purchased_date ?>" />
											<label>Purchased Date</label>
										</div>

										<div class="form-floating col-sm-6 mb-3 mb-sm-0">
											<input class="form-control form-control-sm" placeholder="Start Licence" type="date" name="startlicence" required value="<?php echo $startlicence ?>" />
											<label>Start Licence</label>
										</div>
									</div>

									<div class="form-group row" id="wperiod" style="display: none">

										<div class="form-floating col-sm-6 mb-3 mb-sm-0">
											<input class="form-control form-control-sm" placeholder="End Licence" type="date" name="endlicene" value="<?php echo $endlicene ?>" />
											<label>End Licence</label>
										</div>

									</div>

									<div class="form-group row">
										<div class="form-floating col-sm-6 mb-3 mb-sm-0">
											<select class="form-control" name="type" onchange='checkIfYes()' id="defect">
												<option value="Not Selected"> Not selected </option>
												<option id="Bundle" value="Bundle">Bundle</option>
												<option id="Solo" value="Solo">Solo</option>
											</select>
											<label>Type</label>
										</div>

										<div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="extra">
											<input class="form-control form-control-sm" placeholder="Purchased Date" type="text" name="qty" required value="1" />
											<label>Quntity</label>
										</div>
									</div>

									<div class="form-group row" id="prokey" style="display: none">
										<div class="form-floating col-sm-6 mb-3 mb-sm-0">
											<input class="form-control form-control-sm" placeholder="Product Key" type="text" name="productkey1" required value="<?php echo $pk ?>" />
											<label>Product Key</label>
										</div>

										<div id="soloadd" style="display: none">
											<br>
											<div class="form-group row">
												<div id="inputList">
												</div>
											</div>
											<button type="button" class="btn btn-success btn-sm" id="addInputs"> + </button>
										</div>

									</div>



									<button class="btn btn-primary" type="submit" name="addsoft">Submit</button>

								</form>


							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
</div>

<script>
	function checkIfYes() {
		if (document.getElementById('defect').value == 'Bundle') {
			document.getElementById('extra').style.display = '';
			document.getElementById('prokey').style.display = '';
			document.getElementById('soloadd').style.display = 'none';
		} else {
			document.getElementById('extra').style.display = 'none';
			document.getElementById('prokey').style.display = '';
			document.getElementById('soloadd').style.display = '';
		}
	}

	function checkwarr() {
		if (document.getElementById('getwarrenty').value == 'limited') {
			document.getElementById('wperiod').style.display = '';
		} else {
			document.getElementById('wperiod').style.display = 'none';
		}
	}

	var num = 2;

	$('#addInputs').click(function() {
		var inputField = $('<input type="text" class="form-control form-control-sm" name="productkey' + num + '" required /> <br>');
		var hide = '<input type="hidden" name="num" value="' + num + '" />';
		var removeButton = $('<button type="button" class="btn btn-danger btn-sm removeInput">-</button>');
		var div = $('<div class="form-floating col-sm-6 mb-3 mb-sm-0 text-end"></div>').append(inputField, removeButton, hide);
		$('#inputList').append(div);
		num++;

		// Hide the remove button for all inputs except the last one
		$('#inputList').children('div').not(':last').find('.removeInput').hide();
	});

	$('#inputList').on('click', '.removeInput', function() {
		$(this).parent().remove();
		num--;

		// Show the remove button for the new last input
		$('#inputList').children('div').last().find('.removeInput').show();
	});


	$(document).ready(function() {
		$("#package").on("change", function() {
			var package = $("#package").val();
			console.log(package);
			var getURL = "get-softsubcat.php?package=" + package;
			$.get(getURL, function(data, status) {
				$("#subcat").html(data);
			});
		});
	});
</script>



<?php
require('footer.php');
?>