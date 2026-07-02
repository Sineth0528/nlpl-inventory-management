<?php

function get_safe_value($con, $str)
{
	if (($str != '')) {
		$str = trim($str);
		return mysqli_real_escape_string($con, $str);
	}
}

//check wareenty to spareparts replace
function checkwarrenty($con, $spareid, $jobid)
{

	//to show sended vendor button
	$sendvendorquery = mysqli_query($con, "SELECT * FROM job_spareparts WHERE sparepart_id='$spareid'");
	$checkitem = mysqli_num_rows($sendvendorquery);

	if ($checkitem == 0) {
		//check date query
		$checkdate = mysqli_query($con, "SELECT * FROM `spare_parts` WHERE id = '$spareid'");
		$row = mysqli_fetch_assoc($checkdate);

		$date1 = date_create(date("Y-m-d"));
		$date2 = date_create($row['endlicene']);
		$diff = date_diff($date1, $date2);
		$datecheck = $diff->format("%R%a");

		if ($datecheck > 0) {
			echo "<a class='btn btn-primary btn-sm' href='sparepartsvendor.php?id=" . $spareid . "&jobid=" . $jobid . "'>Send to Vendor</a>";
		} else {
			echo "<h6 style='color: red;'> Warranty Expired! </h6>";
		}
	} else {
		$adddate = mysqli_fetch_assoc($sendvendorquery);
		if ($adddate['add_date'] == null) {
			echo "<a class='btn btn-secondary btn-sm' href='sparepartsvendor.php?id=" . $spareid . "&jobid=" . $jobid . "'>Sended</a>";
		} else if ($adddate['new_status'] == "0") {
			echo "<a class='btn btn-success btn-sm' href='sparepartsvendor.php?id=" . $spareid . "&jobid=" . $jobid . "'>Done! (Same Item)</a>";
			echo "&nbsp;";
			echo "<a class='btn btn-primary btn-sm' href='sparepartsvendor.php?id=" . $spareid . "&jobid=" . $jobid . "&again=again'>Send to Vendor Again</a>";
		} else {
			echo "<a class='btn btn-success btn-sm' href='sparepartsvendor.php?id=" . $spareid . "&jobid=" . $jobid . "'>Done! (New Item)</a>";
			echo "<a class='btn btn-primary btn-sm' href='sparepartsvendor.php?id=" . $spareid . "&jobid=" . $jobid . "&again=again'>Send to Vendor Again</a>";
		}
	}
}

//last invventory id
function getlastinventoryid($con)
{
	//get last inventory id
	//item tabel
	$itemquery     = mysqli_query($con, "SELECT `inventoryId` FROM item WHERE `id` = ( SELECT MAX(id) FROM item)");
	$itemres       = mysqli_fetch_assoc($itemquery);
	$itemid        = $itemres['inventoryId'];
	$filterditemid = (int)filter_var($itemid, FILTER_SANITIZE_NUMBER_INT);

	//spareparts tabel
	$sparepartsquery    = mysqli_query($con, "SELECT `inventoryId` FROM spare_parts WHERE `id` = ( SELECT MAX(id) FROM spare_parts)");
	$sparepartsres      = mysqli_fetch_assoc($sparepartsquery);
	$sparepartsid       = $sparepartsres['inventoryId'];
	$filterdsparepartid = (int)filter_var($sparepartsid, FILTER_SANITIZE_NUMBER_INT);

	$inventoryId = max($filterditemid, $filterdsparepartid);
	$inventoryId = "NLPL/ICT/" . ($inventoryId + 1);

	return $inventoryId;
}

//for get report in age analys
function passdate($date)
{
	$date1 = date_create(date("Y-m-d"));
	$date2 = date_create($date);
	$diff = date_diff($date2, $date1);
	$datecheck = $diff->format('%y years %m months and %d days');
	return $datecheck;
}

function itemspec($proc, $ram, $hdd, $ssd, $dvd, $con, $serial, $adddate)
{
	if (!empty($proc)) {
		mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`, `status`) 
                VALUES ('$serial','Processor','$proc','$adddate','1')");
	}

	if (!empty($ram)) {
		mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`, `status`) 
                VALUES ('$serial','Ram','$ram','$adddate','1')");
	}

	if (!empty($hdd)) {
		mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`, `status`) 
                VALUES ('$serial','HDD','$hdd','$adddate','1')");
	}

	if (!empty($ssd)) {
		mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`, `status`) 
                VALUES ('$serial','SDD','$ssd','$adddate','1')");
	}

	if (!empty($dvd)) {
		mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`, `status`) 
                VALUES ('$serial','DVD','$dvd','$adddate','1')");
	}
}

//this function use for doc no calculate and grn number calculate
function docno($con, $date, $col, $tabel)
{
	$doc_no_query = mysqli_query($con, "SELECT $col FROM $tabel WHERE `id` = ( SELECT MAX(id) FROM $tabel)");
	$count_docno = mysqli_num_rows($doc_no_query);

	if ($count_docno > 0) {
		$doc_no_row = mysqli_fetch_assoc($doc_no_query);
		$doc_no_check = $doc_no_row[$col];
	} else {
		$doc_no_check = NULL;
	}

	if ($doc_no_check <> NULL) {                                                       //check null or not
		$filtered_date = substr($doc_no_check, 0, 6);                                  //year and month
		if ($filtered_date == $date) {                                                 //check date to add invoice number
			$filtered_lastidx = substr($doc_no_check, strpos($doc_no_check, '-') + 1); //invoice number
			$invoice_num =  $filtered_lastidx + 1;                                     //add to lastidx to
			$docno = $filtered_date . "-" . $invoice_num;
		} else {                                                                       //new month calculate
			$docno = $date . "-" . '1';
		}
	} else {
		$docno = $date . "-" . '1';
	}

	return $docno;
}

//get latest war number
function showwar($con)
{
	$item_query = "SELECT MAX(war_number) AS max_war_number FROM (SELECT war_number FROM item WHERE war_number IS NOT NULL UNION SELECT war_number FROM spare_parts WHERE war_number IS NOT NULL) AS combined";

	$result = mysqli_query($con, $item_query);
	$row = mysqli_fetch_assoc($result);

	if ($row['max_war_number']) {
		// Increment the maximum war number by 1
		$war_number = intval($row['max_war_number']) + 1;
	} else {
		// Set a default war number if no records exist
		$war_number = '001002';
	}

	// Pad the war number to the desired length
	$war_number = str_pad($war_number, strlen("001002"), "0", STR_PAD_LEFT);

	return $war_number;
}
