<?php

require("connection.php");
require("function.php");


$spec_array = array();
$date = date('Y-m-d');

if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']);
    $item_serial = $id;

    $req_query_show = mysqli_query($con, "SELECT a.*, c.designation , c.epfno , c.fname ,c.department FROM item a
                                            LEFT JOIN assign_product b ON a.serial = b.item_serial
                                            LEFT JOIN user c ON b.empno = c.epfno WHERE a.serial = '$item_serial' AND b.status = '1' ");
    $row = mysqli_fetch_assoc($req_query_show);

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

    $docno = "1";
    $age = "";
    $reportdate = "";
    $asset_name = "";


    $html = '<h3 class="title1">Noritake Lanka Porcelain (Pvt) Limited,</h3>
        <h5 class="title2">
            <small><em>ICT Department</em></small>
        </h5>

        <table>
            <tr>
                <td colspan="6" class="title3">
                    Item Assign Agrement</td>
                <td colspan="6"></td>
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="12" class="title4">
                    User Details
                </td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">EPF NO:</td>
                <td colspan="4" class="submenu2"> ' . $row['epfno'] . '</td>
                <td colspan="2" class="submenu1">Users Name:</td>
                <td colspan="4" class="submenu2"> ' . $row['fname'] . ' </td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">Department:</td>
                <td colspan="4" class="submenu2">' . $row['department'] . '</td>
                <td colspan="2" class="submenu1">Designation:</td>
                <td colspan="4" class="submenu2">' . $row['designation'] . '</td>
            </tr>
            
            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="12" class="title4">
                    Item Details
                </td>
            </tr>

            <tr>
                <td colspan="2" class="submenu1">Item Category:</td>
                <td colspan="4" class="submenu2">' . $row['categorie'] . '</td>
                <td colspan="2" class="submenu1">Brand:</td>
                <td colspan="4" class="submenu2">' . $row['manufacture'] . '</td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">Model:</td>
                <td colspan="4" class="submenu2">' . $row['model'] . '</td>
                <td colspan="2" class="submenu1">Serial:</td>
                <td colspan="4" class="submenu2">' . $row['serial'] . '</td>
            </tr>
            <tr>
                <td colspan="2" class="submenu1">Inventory ID:</td>
                <td colspan="10" class="submenu2">' . $row['inventoryId'] . '</td>
            </tr>
            
            <tr>
                <td colspan="12"></td>
            </tr>
            <tr>
                <td colspan="12"></td>
            </tr>
            <hr>
            <tr>
                <td colspan="12" class="content">I hereby agree to take care and return safely the note book computer, a property of Noritake Lanka Porcelain (Pvt) Limited and bearing</td>
            </tr>

            <tr>
                <td colspan="12"></td>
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
                    ' . $date .  ' 
                </td>
            </tr>
            <tr>
                <td colspan="3" class="sign">
                    User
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
                    ' . $date .  '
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
    $mpdf->Output($docno . '.pdf', "D");
    echo "<script>alert('ITEM Assigned!');window.location.href='item_assign.php';</script>";
}
