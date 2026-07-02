<?php
require("connection.php");
require("function.php");


$spec_array = array();

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']); //job id
    $docno = get_safe_value($con, $_GET['docno']);
    $type = get_safe_value($con, $_GET['type']);

    $req_query_show = mysqli_query($con, "SELECT f.* , b.designation , b.epfno , b.fname ,b.department , b.asset_name , c.* , d.ipaddress , e.softpackage FROM jobs a 
                                                left join user b on a.empno = b.epfno 
                                                left join item c on a.productid = c.serial 
                                                left join ip d on a.productid = d.itemserial
                                                left join assign_software e on a.productid = e.item_serial
                                                left join spare_parts_cost f on f.job_id = a.id 
                                                WHERE a.id = '$id' AND f.doc_no = '$docno'");
    $row = mysqli_fetch_assoc($req_query_show);

    if ($type == "new") {
        $reportdate = date("m/d/Y");
    } else {
        $reportdate = date('m/d/Y', strtotime($row['update_date']));
    }
}

$item_serial = $row['serial'];

//age anylsis function
if (!empty($row['purchased_date'])) {
    $age_date = $row['purchased_date'];
    $date1 = date_create(date("Y-m-d"));
    $date2 = date_create($age_date);
    $diff = date_diff($date2, $date1);
    $datecheck = $diff->format('%y years %m months and %d days');
    $age = $datecheck;
} else {
    $age = " ";
}

//item specific
$spec_query = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE item_serial = '$item_serial'");
$spec_count = mysqli_num_rows($spec_query);

$x = 0;
while ($spec_count > $x) {
    while ($spec_row = mysqli_fetch_assoc($spec_query)) {
        $spec = $spec_row['description'] . " " . $spec_row['item_part'];
        $spec_array[] = $spec;
        $x = $x + 1;
    }
}


/*------------------------------------------------------------------------------------------------------------------------*/

$html = '<h3 class="title1">Noritake Lanka Porcelain (Pvt) Limited,</h3>
        <h5 class="title2">
            <small><em>ICT Department</em></small>
        </h5>

        <table>
            <tr>
                <td colspan="6" class="title3">
                    Hardware Replacement Request From</td>
                <td colspan="2"></td>
                <td colspan="2" class="doc">Doc No:</td>
                <td colspan="2" class="doc1">' . $docno . '</td>
            </tr>
			 <tr>
                <td colspan="8"></td>
                <td colspan="2" class="doc">Job ID:</td>
                <td colspan="2" class="doc1">' . $row['job_id'] . '</td>
            </tr>
            <tr>
                <td colspan="12" class="title4">
                    User Details
                </td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">Computer Name:</td>
                <td colspan="2" class="submenu2"> ' . $row['asset_name'] . '</td>
                <td colspan="2" class="submenu1">Users Name:</td>
                <td colspan="2" class="submenu2"> ' . $row['fname'] . ' </td>
                <td colspan="2" class="submenu1">Department:</td>
                <td colspan="2" class="submenu2"> ' . $row['department'] . '</td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">INV No:</td>
                <td colspan="2" class="submenu2">' . $row['inventoryId'] . '</td>
                <td colspan="2" class="submenu1">EPF NO:</td>
                <td colspan="2" class="submenu2">' . $row['epfno'] . '</td>
                <td colspan="2" class="submenu1">Designation:</td>
                <td colspan="2" class="submenu2">' . $row['designation'] . '</td>
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="12" class="title4">
                    Computer Details
                </td>
            </tr>

            <tr>
                <td colspan="2" class="submenu1">Item Category:</td>
                <td colspan="2" class="submenu2">' . $row['categorie'] . '</td>
                <td colspan="2" class="submenu1">Brand:</td>
                <td colspan="2" class="submenu2">' . $row['manufacture'] . '</td>
                <td colspan="2" class="submenu1">Model:</td>
                <td colspan="2" class="submenu2">' . $row['model_number'] . '</td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">OS:</td>
                <td colspan="2" class="submenu2">' . $row['softpackage'] . '</td>
                <td colspan="2" class="submenu1">Ip Address:</td>
                <td colspan="2" class="submenu2">' . $row['ipaddress'] . '</td>
                <td colspan="2" class="submenu1">Serial No:</td>
                <td colspan="2" class="submenu2">' . $row['serial'] . '</td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">Age:</td>
                <td colspan="2">' . $age . '</td>
                <td colspan="2" class="submenu1">Configuration:</td>
                <td colspan="6">' . implode(" / ", $spec_array) . '</td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">
                    Problem:
                </td>
                <td colspan="12" class="submenu2">' . $row['problem'] . '</td>
            <tr height="15px">
                <td colspan="12">
                </td>
            </tr>

            <tr>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
                <td colspan="5"></td>
                <td colspan="4" class="submenutd">
                    Date: ' . $reportdate . '
                </td>
            </tr>
            <tr>
                <td colspan="3" class="sign">
                    User Signature
                </td>
                <td colspan="9"></td>
            </tr>

            <tr>
                <td colspan="12">
                    <hr>
                </td>
            </tr>

            <tr>
                <td colspan="2" class="submenu1">ICT Budget Cat:</td>
                <td colspan="4" class="submenu2">' . $row['ict_budget_cat'] . '</td>        
                <td colspan="6"></td>        
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="3" class="part">Request Part</td>
                <td colspan="3" class="part">Estimated Cost (Rs.)</td>
                <td colspan="6" class="part">ICT Comments</td>
            </tr>';


$html2 = ' <tr>
                <td colspan="12"></td>
            </tr>
            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
                <td colspan="5"></td>
                <td colspan="4" class="submenutd">
                    Date:
                </td>
            </tr>
            <tr>
                <td colspan="3" class="sign">
                    Checked By
                </td>
                <td colspan="9"></td>
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>
            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="4" class="submenu1">Comment Manager ICT</td>
                <td colspan="8"></td>
            </tr>


            <tr>
                <td colspan="12">
                    ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
                </td>
            </tr>
            <tr>
                <td colspan="12">
                    ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
                </td>
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>
            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
                <td colspan="5"></td>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
            </tr>
            <tr>
                <td colspan="3" class="sign">
                    Manager ICT
                </td>
                <td colspan="5"></td>
                <td colspan="3" class="sign">
                    Date
                </td>
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>
            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
                <td colspan="5"></td>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
            </tr>
            <tr>
                <td colspan="3" class="sign">
                    Finance Manager
                </td>
                <td colspan="5"></td>
                <td colspan="3" class="sign">
                    Date
                </td>
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>
            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
                <td colspan="5"></td>
                <td colspan="3" class="sign">
                    ---------------------------------
                </td>
            </tr>
            <tr>
                <td colspan="3" class="sign">
                    Director / General Manager
                </td>
                <td colspan="5"></td>
                <td colspan="3" class="sign">
                    Date
                </td>
            </tr>

            

            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </table>';



// Output a PDF file directly to the browser
require_once __DIR__ . '/vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf(['margin_top' => 5, 'margin_bottom' => 0]);

// Load a stylesheet
$stylesheet = file_get_contents('css/pdftabel.css');

$mpdf->WriteHTML($stylesheet, 1); // The parameter 1 tells that this is css/style only and no body/html/text
$mpdf->WriteHTML($html, 2);

// Query to get the information you want
$req_part_query = mysqli_query($con, "SELECT req_part, estimate_cost, ict_comment  FROM spare_parts_cost WHERE job_id = '$id' AND doc_no = '$docno'");
$row1 = array();
while ($data = mysqli_fetch_array($req_part_query)) $row1[] = $data;
foreach ($row1 as $x) {
    $req_part = $x['req_part'];
    $estimate_cost = $x['estimate_cost'];
    $ict_comment = $x['ict_comment'];
    $mpdf->WriteHTML('
                    <tr>
                        <td colspan="3" class="part1">' . $req_part . '</td>
                        <td colspan="3" class="part1">' . $estimate_cost . '</td>
                        <td colspan="6" class="part1">' . $ict_comment . '</td>
                    </tr>');
}





$mpdf->WriteHTML($html2, 2);


$mpdf->Output($docno . '.pdf', "D");

if ($type == "new") {
    mysqli_query($con, "UPDATE `spare_parts_cost` SET `status`='1' WHERE doc_no = '$docno'");
}
