<?php

require("connection.php");
require("function.php");

$date = date('Y-m-d');

// if (isset($_POST['items'])) {
//     $selectedItems = $_POST['items'];
// }


// exit();




if (isset($_POST['items']) && isset($_POST['epf'])) {

    $selectedItems = $_POST['items'];

    $epf = $_POST['epf'];

    $req_query_show = mysqli_query($con, "SELECT * FROM user WHERE epfno = '$epf' ORDER BY id DESC");
    $row = mysqli_fetch_assoc($req_query_show);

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
                    Items Details
                </td>
            </tr>

            <tr>
                <td colspan="12"></td>
            </tr>

            <tr>
                <td colspan="3" class="submenu1">Category</td>
                <td colspan="3" class="submenu1">Brand</td>
                <td colspan="3" class="submenu1">Model</td>
                <td colspan="3" class="submenu1">Serial</td>
                <td colspan="3" class="submenu1">Assign Date</td>
            </tr>';

    foreach ($selectedItems as $item) {
        echo $item = htmlspecialchars($item);

        $itemQuery = mysqli_query($con, "SELECT a.*, b.issuedate  FROM item a
                                            LEFT JOIN assign_product b ON a.serial = b.item_serial
                                            WHERE a.serial = '$item' AND b.status = '1' ORDER BY categorie ASC");

        $itemRow = mysqli_fetch_assoc($itemQuery);
        $html .= '
    <tr>
        <td colspan="3" class="submenu2">' . $itemRow['categorie'] . '</td>
        <td colspan="3" class="submenu2">' . $itemRow['manufacture'] . '</td>
        <td colspan="3" class="submenu2">' . $itemRow['model'] . '</td>
        <td colspan="3" class="submenu2">' . $itemRow['serial'] . '</td>
        <td colspan="3" class="submenu2">' . $itemRow['issuedate'] . '</td>
    </tr>';
    }


    $html .= '<tr>
                <td colspan="12"></td>
            </tr>
            <tr>
                <td colspan="12"></td>
            </tr>
            <hr>
            <tr>
                <td colspan="12" class="content">I hereby agree to take care of and return in good condition the devices, which is the property of Noritake Lanka Porcelain (Pvt) Limited</td>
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
    if ($mpdf->Output($docno . '.pdf', "D")) {
        echo "<script>alert('PDF Downloaded!!');window.location.href='select_item_user.php';</script>";
    }
}
