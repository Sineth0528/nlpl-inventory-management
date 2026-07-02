<?php
require("connection.php");
require("function.php");
require 'vendors/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

//login form
if (isset($_POST['login'])) {
	$emp = $_POST['empno'];
	$password = $_POST['password'];

	//admin query
	$sql = "SELECT * FROM admin WHERE username='$emp' and password='$password'";
	$res = mysqli_query($con, $sql);
	$count = mysqli_num_rows($res);

	//user query
	$user = mysqli_query($con, "SELECT * FROM user WHERE epfno='$emp' AND password='$password' AND avilable='1'");
	$countuser = mysqli_num_rows($user);

	if ($count > 0) {
		$_SESSION['ADMIN_LOGIN'] = 'yes';
		$_SESSION['admin'] = $emp;
		header('location:index.php');
		die();
	} else if ($countuser > 0) {
		$_SESSION['USER_LOGIN'] = 'yes';
		$_SESSION['empno'] = $emp;
		header('location:user/index.php');
		die();
	} else {
		echo "<script> alert('Input data is Wrong! Please check again'); window.location.href='login.php'; </script>";
	}
}


//add other item (not our inventory) details
if (isset($_POST['addotherdevice'])) {
	$name = $_POST['name'];
	$dep = $_POST['dep'];
	$cat = $_POST['cat'];
	$date = date("Y-m-d");

	mysqli_query($con, "INSERT INTO `other_device`( `name`, `belong`, `categorie`, `ipassign` ,available) 
	VALUES ('$name','$dep','$cat','1' , '1');");
	echo "<script> alert('Data Added! Thank You'); window.location.href='otherdevice.php'; </script>";
}



//=========================================================================================================
//save item details to exel file 
if (isset($_POST['getitemexel'])) {

	$sql = "SELECT * FROM `item` WHERE `item_status` != '0' ORDER BY `inventoryId` DESC";
	//$sql = "SELECT * FROM `item` a left join item_specifiaction b on a.`serial` = b.item_serial";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Categorie');
		$sheet->setCellValue('B1', 'Serial');
		$sheet->setCellValue('C1', 'Manufacture');
		$sheet->setCellValue('D1', 'Model');
		$sheet->setCellValue('E1', 'Model_Number');
		$sheet->setCellValue('F1', 'Purchased Date');
		$sheet->setCellValue('G1', 'Start Licence');
		$sheet->setCellValue('H1', 'End Licence');
		$sheet->setCellValue('I1', 'Vendor');
		$sheet->setCellValue('J1', 'Item Spec');

		$count = 2;
		foreach ($sql_run as $data) {

			$serial = $data['serial']; //serial for get query

			$sheet->setCellValue('A' . $count, $data['categorie']);
			$sheet->setCellValue('B' . $count, $serial);
			$sheet->setCellValue('C' . $count, $data['manufacture']);
			$sheet->setCellValue('D' . $count, $data['model']);
			$sheet->setCellValue('E' . $count, $data['model_number']);
			$sheet->setCellValue('F' . $count, $data['purchased_date']);
			$sheet->setCellValue('G' . $count, $data['startlicence']);
			$sheet->setCellValue('H' . $count, $data['endlicene']);
			$sheet->setCellValue('I' . $count, $data['vendor']);

			//item specific
			$spec_query = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE item_serial = '$serial'");
			$spec_count = mysqli_num_rows($spec_query);
			$spec_array = array();
			$x = 0;
			while ($spec_count > $x) {
				while ($spec_row = mysqli_fetch_assoc($spec_query)) {
					$spec = $spec_row['description'];
					$spec_array[] = $spec;
					$x = $x + 1;
				}
				$sheet->setCellValue('J' . $count, implode(" / ", $spec_array));
			}

			$count++;
		}
		$writer = new Xlsx($spreadsheet);

		$fileName = date("Y-m-d") . " - Items.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='item.php'; </script>";
	}
}

//save vendor details to excel
if (isset($_POST['getvendorexel'])) {

	$sql = "SELECT * FROM vendor";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Name');
		$sheet->setCellValue('B1', 'MobilePhone');
		$sheet->setCellValue('C1', 'LanPhone');
		$sheet->setCellValue('D1', 'Status');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['name']);
			$sheet->setCellValue('B' . $count, $data['tp']);
			$sheet->setCellValue('C' . $count, $data['lantp']);
			$sheet->setCellValue('D' . $count, $data['status']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Vendors.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='vendor.php'; </script>";
	}
}

//save Software details to excel
if (isset($_POST['getsoftexel'])) {

	$sql = "SELECT * FROM softwear";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Product Key');
		$sheet->setCellValue('B1', 'Package');
		$sheet->setCellValue('C1', 'Purchased Date');
		$sheet->setCellValue('D1', 'Start Licence');
		$sheet->setCellValue('E1', 'End Licence');
		$sheet->setCellValue('F1', 'Qty');
		$sheet->setCellValue('G1', 'Remaning Qty');
		$sheet->setCellValue('H1', 'Status');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['productkey']);
			$sheet->setCellValue('B' . $count, $data['package']);
			$sheet->setCellValue('C' . $count, $data['purchased_date']);
			$sheet->setCellValue('D' . $count, $data['startlicence']);
			$sheet->setCellValue('E' . $count, $data['endlicene']);
			$sheet->setCellValue('F' . $count, $data['qty']);
			$sheet->setCellValue('G' . $count, $data['remaningqty']);
			$sheet->setCellValue('H' . $count, $data['status']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$name = date("Y-m-d") . " - Software.xlsx";
		$writer->save('report/' . $name . '');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='software.php'; </script>";
	}
}


//save ip details
if (isset($_POST['getip'])) {

	$empno = "";

	$sql = "select a.*, c.inventoryId , b.*, c.categorie , d.empno from ip a left join other_device b on a.device=b.id left join item c on a.itemserial=c.serial left join assign_product d on a.itemserial = d.item_serial where a.available='0' ";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'IP Address');
		$sheet->setCellValue('B1', 'Device');
		$sheet->setCellValue('C1', 'User');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['ipaddress']);

			if ($data['type'] == 'IT') {
				$sheet->setCellValue('B' . $count, $data['inventoryId'] . " - "  . $data['device'] . " - " . $data['itemserial']);
			} else {
				$sheet->setCellValue('B' . $count, $data['name']);
			}

			if ($data['type'] == 'IT') {
				if (isset($data['empno'])) {
					$empno  = $data['empno'];
					$empres = mysqli_query($con, "SELECT * FROM `user` WHERE epfno = '$empno' ");
					$numrows = mysqli_num_rows($empres);

					if ($numrows > 0) {
						$emprow = mysqli_fetch_assoc($empres);
						$sheet->setCellValue('C' . $count, $empno . " - " . $emprow['fname'] . " - " . $emprow['department']);
					}
				}
			} else {
				$sheet->setCellValue('C' . $count, $data['belong']);
			}


			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - IP.xlsx";

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='ipaddress.php'; </script>";
	}
}

//save ewaste details
if (isset($_POST['getewaste'])) {

	//$date = $_POST['ewastedate'];

	// if ($date <> null) {
	// 	$sql = "SELECT * FROM ewaste WHERE date= '$date'";
	// 	$sql_run = mysqli_query($con, $sql);
	// } else {
	// 	$sql_run = mysqli_query($con, "SELECT * FROM ewaste");
	// 	$date = date("Y-m-d");
	// }

	$date = date("Y-m-d");
	$sql_run = mysqli_query($con, "SELECT * FROM ewaste where status = '1' ");


	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Name');
		$sheet->setCellValue('B1', 'Serial Key');
		$sheet->setCellValue('C1', 'Category');
		$sheet->setCellValue('D1', 'Product Key');
		$sheet->setCellValue('E1', 'Ewasted Date');
		$sheet->setCellValue('F1', 'Reason');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['name']);
			$sheet->setCellValue('B' . $count, $data['serialkey']);
			$sheet->setCellValue('C' . $count, $data['category']);
			$sheet->setCellValue('D' . $count, $data['productkey']);
			$sheet->setCellValue('E' . $count, $data['date']);
			$sheet->setCellValue('F' . $count, $data['reason']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);

		$fileName = $date . " - Ewaste.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='ewaste.php'; </script>";
	}
}

//stock item details save
if (isset($_POST['getstock'])) {

	$sql = "SELECT item.* FROM item,buffer_stock WHERE item.serial=buffer_stock.item_serial AND buffer_stock.proassign='1' AND item.item_status != '0'";
	$sql_run = mysqli_query($con, $sql);


	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Inventory ID');
		$sheet->setCellValue('B1', 'Model Number');
		$sheet->setCellValue('C1', 'Serial');
		$sheet->setCellValue('D1', 'Category');
		$sheet->setCellValue('E1', 'Manufacture');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['inventoryId']);
			$sheet->setCellValue('B' . $count, $data['model_number']);
			$sheet->setCellValue('C' . $count, $data['serial']);
			$sheet->setCellValue('D' . $count, $data['categorie']);
			$sheet->setCellValue('E' . $count, $data['manufacture']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Stock.xlsx";

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='bufferstock.php'; </script>";
	}
}

//assign product
if (isset($_POST['getasspro'])) {

	$sql = "SELECT c.epfno , c.fname , c.department , b.categorie , b.inventoryId , b.model_number , b.serial , a.issuedate  FROM assign_product a 
			INNER JOIN item b ON a.item_serial = b.serial
			INNER JOIN user c ON a.empno = c.epfno WHERE a.status = '1' ORDER BY b.categorie";
	$sql_run = mysqli_query($con, $sql);


	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'EPF NO');
		$sheet->setCellValue('B1', 'Name');
		$sheet->setCellValue('C1', 'Department');
		$sheet->setCellValue('D1', 'Categorie');
		$sheet->setCellValue('E1', 'Inventory ID');
		$sheet->setCellValue('F1', 'Serial');
		$sheet->setCellValue('G1', 'Model Number');
		$sheet->setCellValue('H1', 'Issue Date');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['epfno']);
			$sheet->setCellValue('B' . $count, $data['fname']);
			$sheet->setCellValue('C' . $count, $data['department']);
			$sheet->setCellValue('D' . $count, $data['categorie']);
			$sheet->setCellValue('E' . $count, $data['inventoryId']);
			$sheet->setCellValue('F' . $count, $data['serial']);
			$sheet->setCellValue('G' . $count, $data['model_number']);
			$sheet->setCellValue('H' . $count, $data['issuedate']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Assign Product.xlsx";

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='bufferstock.php'; </script>";
	}
}


//User used item details
if (isset($_POST['getuserused'])) {

	$empno = $_SESSION['userusedid'];
	$sql = "select b.serial, b.categorie, c.package , c.productkey ,a.status, a.issuedate from userused a left join item b on a.itemid=b.serial left join softwear C on a.softwareid=c.productkey WHERE a.empno='$empno'";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Item Serial');
		$sheet->setCellValue('B1', 'Categorie');
		$sheet->setCellValue('C1', 'Package');
		$sheet->setCellValue('D1', 'Productkey');
		$sheet->setCellValue('E1', 'Issue Date');
		$sheet->setCellValue('F1', 'Status');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['serial']);
			$sheet->setCellValue('B' . $count, $data['categorie']);
			$sheet->setCellValue('C' . $count, $data['package']);
			$sheet->setCellValue('D' . $count, $data['productkey']);
			$sheet->setCellValue('E' . $count, $data['issuedate']);
			$sheet->setCellValue('F' . $count, $data['status']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$name = date("Y-m-d") . " - " .  " EMP  " . $empno . " - Userused.xlsx";
		$writer->save('report/' . $name . '');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='userused.php?id=" . $empno . "'; </script>";
	}
}


//User used software details
if (isset($_POST['getsoftpro'])) {

	$sql = "select a.* , b.model_number , b.serial, c.package , c.productkey , d.* from assign_software a left join item b on a.item_serial=b.serial 
	left join softwear c on c.productkey=a.productkey left join user d on d.epfno=a.empno ORDER BY a.type DESC";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		$sheet->setCellValue('A1', 'Type');
		$sheet->setCellValue('B1', 'EMPNO');
		$sheet->setCellValue('C1', 'Name');
		$sheet->setCellValue('D1', 'Department');
		$sheet->setCellValue('E1', 'Model');
		$sheet->setCellValue('F1', 'Serial');
		$sheet->setCellValue('G1', 'Package Name');
		$sheet->setCellValue('H1', 'Product Key');
		$sheet->setCellValue('I1', 'Issue Date');


		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['type']);
			$sheet->setCellValue('B' . $count, $data['epfno']);
			$sheet->setCellValue('C' . $count, $data['fname']);
			$sheet->setCellValue('D' . $count, $data['department']);
			$sheet->setCellValue('E' . $count, $data['model_number']);
			$sheet->setCellValue('F' . $count, $data['serial']);
			$sheet->setCellValue('G' . $count, $data['package']);
			$sheet->setCellValue('H' . $count, $data['productkey']);
			$sheet->setCellValue('I' . $count, $data['issuedate']);

			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$name = date("Y-m-d") . " - User Used Software List.xlsx";
		$writer->save('report/' . $name . '');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='assignsoftware.php'; </script>";
	}
}

//User used product details
if (isset($_POST['getsparepartsexel'])) {

	$sql = "SELECT * FROM `spare_parts` ORDER BY categorie ";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Categorie');
		$sheet->setCellValue('B1', 'Manufacture');
		$sheet->setCellValue('C1', 'Model_Number');
		$sheet->setCellValue('D1', 'Part Serial Key');
		$sheet->setCellValue('E1', 'Type');
		$sheet->setCellValue('F1', 'Price (Rs)');
		$sheet->setCellValue('G1', 'Purchased Date');
		$sheet->setCellValue('H1', 'Start Warrenty');
		$sheet->setCellValue('I1', 'End Warrenty');
		$sheet->setCellValue('J1', 'Vendor');
		$sheet->setCellValue('K1', 'Item Status');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['categorie']);
			$sheet->setCellValue('B' . $count, $data['manufacture']);
			$sheet->setCellValue('C' . $count, $data['name']);
			$sheet->setCellValue('D' . $count, $data['serial']);
			$sheet->setCellValue('E' . $count, $data['type']);
			$sheet->setCellValue('F' . $count, $data['price']);
			$sheet->setCellValue('G' . $count, $data['date']);
			$sheet->setCellValue('H' . $count, $data['startlicence']);
			$sheet->setCellValue('I' . $count, $data['endlicene']);
			$sheet->setCellValue('J' . $count, $data['vendor']);
			$sheet->setCellValue('K' . $count, $data['status']);

			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$name = date("Y-m-d") . " - Spare Parts.xlsx";
		$writer->save('report/' . $name . '');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='spareparts.php'; </script>";
	}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////

//Inventory Summary Report
if (isset($_POST['summary'])) {

	$sql = "SELECT `categorie`,COUNT(*) AS qty FROM buffer_stock WHERE proassign='0' AND status = '1' GROUP BY categorie ";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Categorie');
		$sheet->setCellValue('B1', 'Qty');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['categorie']);
			$sheet->setCellValue('B' . $count, $data['qty']);

			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Inventory Summary Report.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='spareparts.php'; </script>";
	}
}

//Inventory Summary Report (Location)
if (isset($_POST['location'])) {

	$sql = "SELECT `categorie`,`venue`,COUNT(`categorie`) as qty FROM `item` WHERE `item_status` != '0'  GROUP BY categorie, `venue` ";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Categorie');
		$sheet->setCellValue('B1', 'Location');
		$sheet->setCellValue('C1', 'Qty');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['categorie']);
			$sheet->setCellValue('B' . $count, $data['venue']);
			$sheet->setCellValue('C' . $count, $data['qty']);

			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Inventory Summary Report (Location).xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='spareparts.php'; </script>";
	}
}

//Age Anlays Summary
if (isset($_POST['ageanalys'])) {

	$sql = "select * from item a 
	left join user b on a.last_user= b.epfno 
	where a.item_status != '0' ORDER BY a.categorie";
	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Inventory ID');
		$sheet->setCellValue('B1', 'Categorie');
		$sheet->setCellValue('C1', 'Serial');
		$sheet->setCellValue('D1', 'Model');
		$sheet->setCellValue('E1', 'Manufacturer');
		$sheet->setCellValue('F1', 'Purchased Date');
		$sheet->setCellValue('G1', 'Age (Days)');
		$sheet->setCellValue('H1', 'User');

		$count = 2;
		foreach ($sql_run as $data) {

			$age = passdate($data['purchased_date']);

			$sheet->setCellValue('A' . $count, $data['inventoryId']);
			$sheet->setCellValue('B' . $count, $data['categorie']);
			$sheet->setCellValue('C' . $count, $data['serial']);
			$sheet->setCellValue('D' . $count, $data['model']);
			$sheet->setCellValue('E' . $count, $data['manufacture']);
			$sheet->setCellValue('F' . $count, $data['purchased_date']);
			$sheet->setCellValue('G' . $count, $age);
			$sheet->setCellValue('H' . $count, $data['epfno'] . " - " . $data['fname']);

			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Age Analys Report.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='spareparts.php'; </script>";
	}
}

//Inventory Summary Report (Location)
if (isset($_POST['daterange'])) {

	$min = $_POST['min'];
	$max = $_POST['max'];

	$sql = "SELECT a.inventoryId , a.serial , a.model , a.purchased_date , a.categorie , a.price , c.epfno , c.fname , c.department FROM item a 
    left join assign_product b on a.serial = b.item_serial 
    left join user c on b.empno = c.epfno 
    WHERE a.purchased_date BETWEEN '$min' AND '$max'";

	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Inventory ID');
		$sheet->setCellValue('B1', 'Categorie');
		$sheet->setCellValue('C1', 'Serial');
		$sheet->setCellValue('D1', 'Model');
		$sheet->setCellValue('E1', 'Purchased Date');
		$sheet->setCellValue('F1', 'Price');
		$sheet->setCellValue('G1', 'EPF NO');
		$sheet->setCellValue('H1', 'Name');
		$sheet->setCellValue('I1', 'Dep');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['inventoryId']);
			$sheet->setCellValue('B' . $count, $data['categorie']);
			$sheet->setCellValue('C' . $count, $data['serial']);
			$sheet->setCellValue('D' . $count, $data['model']);
			$sheet->setCellValue('E' . $count, $data['purchased_date']);
			$sheet->setCellValue('F' . $count, $data['price']);
			$sheet->setCellValue('G' . $count, $data['epfno']);
			$sheet->setCellValue('H' . $count, $data['fname']);
			$sheet->setCellValue('I' . $count, $data['department']);

			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Date Range Report.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='spareparts.php'; </script>";
	}
}

//Job Report
if (isset($_POST['jobrange'])) {

	$min = $_POST['min'];
	$max = $_POST['max'];

	if (!empty($min)) {
		$sql = "SELECT a.jobcat, a.solution, a.type, b.epfno, b.fname, b.department, c.serial, c.model, c.categorie, a.details, a.date, a.complete_date, e.fname as itname, e.epfno as itno, d.name 
	FROM jobs a 
	LEFT JOIN user b ON a.empno = b.epfno 
	LEFT JOIN item c ON a.productid = c.serial 
	LEFT JOIN job_status d ON a.status = d.id 
	LEFT JOIN user e ON a.assigned_person = e.id 
	WHERE a.date BETWEEN CAST('$min' AS DATE) AND CAST('$max' AS DATE) AND a.delete_status IS NULL
	ORDER BY a.date ASC";
	} else {
		$sql = "SELECT a.jobcat, a.solution, a.type, b.epfno, b.fname, b.department, c.serial, c.model, c.categorie, a.details, a.date, a.complete_date, e.fname as itname, e.epfno as itno, d.name 
	FROM jobs a 
	LEFT JOIN user b ON a.empno = b.epfno 
	LEFT JOIN item c ON a.productid = c.serial 
	LEFT JOIN job_status d ON a.status = d.id 
	LEFT JOIN user e ON a.assigned_person = e.id 
	WHERE a.delete_status IS NULL 
	ORDER BY a.date ASC";
	}



	$sql_run = mysqli_query($con, $sql);

	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Request Date');
		$sheet->setCellValue('B1', 'EMP');
		$sheet->setCellValue('C1', 'Type');
		$sheet->setCellValue('D1', 'Jobcat');
		$sheet->setCellValue('E1', 'Device');
		$sheet->setCellValue('F1', 'Job');
		$sheet->setCellValue('G1', 'Solution');
		$sheet->setCellValue('H1', 'Status');
		$sheet->setCellValue('I1', 'Assigend Person');
		$sheet->setCellValue('J1', 'Complete Date');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['date']);
			$sheet->setCellValue('B' . $count, $data['epfno'] . " - " . $data['fname'] . " - " . $data['department']);
			$sheet->setCellValue('C' . $count, $data['type']);
			$sheet->setCellValue('D' . $count, $data['jobcat']);
			if ($data['type'] == "item") {
				$sheet->setCellValue('E' . $count, $data['serial'] . " - " . $data['model'] . " - " . " (" . $data['categorie'] . ")");
			}
			$sheet->setCellValue('F' . $count, $data['details']);
			$sheet->setCellValue('G' . $count, $data['solution']);
			$sheet->setCellValue('H' . $count, $data['name']);
			$sheet->setCellValue('I' . $count, $data['itno'] . " - " . $data['itname']);
			$sheet->setCellValue('J' . $count, $data['complete_date']);

			$count++;
		}
		$writer = new Xlsx($spreadsheet);
		$fileName = date("Y-m-d") . " - Job Report.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='spareparts.php'; </script>";
	}
}

//past ewaste report
if (isset($_POST['pastewaste'])) {

	$date = date("Y-m-d");
	$sql_run = mysqli_query($con, "SELECT * FROM ewaste where status = '0' ");


	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Name');
		$sheet->setCellValue('B1', 'Serial Key');
		$sheet->setCellValue('C1', 'Category');
		$sheet->setCellValue('D1', 'Ewasted Date');
		$sheet->setCellValue('E1', 'Reason');
		$sheet->setCellValue('F1', 'Transfer Date');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['name']);
			$sheet->setCellValue('B' . $count, $data['serialkey']);
			$sheet->setCellValue('C' . $count, $data['category']);
			$sheet->setCellValue('D' . $count, $data['date']);
			$sheet->setCellValue('E' . $count, $data['reason']);
			$sheet->setCellValue('F' . $count, $data['transfer_date']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);

		$fileName = $date . " - Ewaste.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

		exit();
	} else {
		echo "<script> alert('No Data to Print!'); window.location.href='ewaste.php'; </script>";
	}
}

//Department wise Item
if (isset($_POST['depwiseitembtn'])) {
	$date = date("Y-m-d");
	$dep = $_POST['depwiseitem'];
	$sql_run = mysqli_query($con, "SELECT b.epfno, b.fname, c.categorie, c.serial, c.model FROM assign_product a
                                                INNER JOIN user b ON a.empno = b.epfno
                                                INNER JOIN item c ON a.item_serial = c.serial
                                                WHERE b.department = '$dep' AND a.status = '1'
                                                ORDER BY a.empno");


	if (mysqli_num_rows($sql_run) > 0) {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'EMPNO');
		$sheet->setCellValue('B1', 'Name');
		$sheet->setCellValue('C1', 'Cat');
		$sheet->setCellValue('D1', 'Item Serial');
		$sheet->setCellValue('E1', 'Model');

		$count = 2;
		foreach ($sql_run as $data) {
			$sheet->setCellValue('A' . $count, $data['epfno']);
			$sheet->setCellValue('B' . $count, $data['fname']);
			$sheet->setCellValue('C' . $count, $data['categorie']);
			$sheet->setCellValue('D' . $count, $data['serial']);
			$sheet->setCellValue('E' . $count, $data['model']);
			$count++;
		}
		$writer = new Xlsx($spreadsheet);

		$fileName = $date . "_" . $dep . " - _dep_wise_item.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

		exit();
	} else {
		echo "<script> alert('No Data to Print! '); window.location.href='ewaste.php'; </script>";
	}
}
