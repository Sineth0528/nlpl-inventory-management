<?php
require("connection.php");
require 'vendors/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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
