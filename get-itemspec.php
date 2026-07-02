<?php
	require("connection.php");

	if ( isset($_GET['itemspec'])  ) {

		$itemspec = mysqli_real_escape_string($con, $_GET['itemspec']);
		$serial = mysqli_real_escape_string($con, $_GET['serial']);

		$query 		= "SELECT * FROM item_specifiaction WHERE item_serial = '$serial' ";
		$result_set = mysqli_query($con, $query);
		$result = mysqli_fetch_assoc($result_set);

		$item_list = "";

		switch($itemspec){
			case "Ram":		
				
				$item_list .= "	<input class='form-control form-control-sm' type='text' name='spec' value=\"{$result['ram']}\" />
								<label>Spec</label>";	
				echo $item_list;
			break;

			case "storage":
				$item_list .= "	<input class='form-control form-control-sm' type='text' name='spec' value=\"{$result['storage']}\" />
								<label>Spec</label>";	
				echo $item_list;
			break;

			case "dvd":
				$item_list .= "	<input class='form-control form-control-sm' type='text' name='spec' value=\"{$result['dvd']}\" />
								<label>Spec</label>";	
				echo $item_list;
			break;

			default:
			$item_list .= "	<input class='form-control form-control-sm' type='text' name='spec' />
			<label>Disassemble Part Name</label>";	
			echo $item_list;

		}



			
	
			

		
	} 
	else {
		echo "<option>Error</option>";
	}

	
?>