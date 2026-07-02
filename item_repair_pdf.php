<?php
require("connection.php");
require("function.php");


$spec_array = array();

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']); //job id
    $docno = get_safe_value($con, $_GET['docno']);
    $type = get_safe_value($con, $_GET['type']);

    $req_query_show = mysqli_query($con, "SELECT f.* , b.designation , b.epfno , b.fname ,b.department , b.asset_name , c.* , d.ipaddress , e.softpackage, g.repair_vendor FROM jobs a 
                                                left join user b on a.empno = b.epfno 
                                                left join item c on a.productid = c.serial 
                                                left join ip d on a.productid = d.itemserial
                                                left join assign_software e on a.productid = e.item_serial
                                                left join item_req_form f on f.job_id = a.id
                                                left join jobs g on g.id = a.id 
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
require_once __DIR__ . '/vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf(['margin_top' => 5, 'margin_bottom' => 0]);

// Heading
$mpdf->WriteHTML('
    <h3 style="line-height: 10px; text-align:center;">Noritake Lanka Porcelain (Pvt) Limited,</h3>
    <h5 style="line-height: 1px; text-align:center; font-weight: normal;"><em>ICT Department</em></h5>');

//user details
$mpdf->WriteHTML('<columns column-count="2" vAlign="J" column-gap="7" />');
$mpdf->WriteHTML(
    '
    <h3 style="text-decoration: underline;">Outside Reparing Approval Form</h3>
    <h4 style="text-decoration: underline;"><strong>User Details</h4>

    <p><strong>Computer Name</strong><span style="font-weight: 400;">:-&nbsp;</span> ' . $row['asset_name'] . ' </p>
    <p><strong>User &rsquo;s Name</strong><span style="font-weight: 400;"> &nbsp;&nbsp;&nbsp; :-</span>&nbsp; ' . $row['fname'] . ' </p>
    <p><strong>Department</strong><span style="font-weight: 400;">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; :-</span>&nbsp;&nbsp;' . $row['department'] . ' </p>
    '
);

$mpdf->WriteHTML('<columnbreak />');

$mpdf->WriteHTML('
    <h3 style="text-align: right;">Doc No: ER-' . $docno . ' <br> Job Id:&nbsp;' . $id . ' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h3>
    <br>
    <p><strong>INV No</strong><span style="font-weight: 400;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:- </span> &nbsp;' . $row['inventoryId'] . '  </p>
    <p><strong>EPF No</strong><span style="font-weight: 400;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:- </span> &nbsp;' . $row['epfno'] . ' </p>
    <p><strong>Designation</strong><span style="font-weight: 400;">:-</span> &nbsp;' . $row['designation'] . ' </p>
');
//user details end

//computer details start
$mpdf->WriteHTML('<columns column-count="2" vAlign="J" column-gap="7" />');
$mpdf->WriteHTML('
    <h4 style="text-decoration: underline;"><strong>Computer Details</h4>
    
    <p><strong>Item Category</strong><span style="font-weight: 400;">&nbsp;:-</span>&nbsp; ' . $row['categorie'] . ' </p>
    <p><strong>Model</strong><span style="font-weight: 400;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:-</span>&nbsp;&nbsp;' . $row['model_number'] . '</p>
    <p><strong>IP Address</strong><span style="font-weight: 400;">:-</span>' . $row['ipaddress'] . '</p>
    <p><strong>Configuration</strong><span style="font-weight: 400;"> :- </span> <span style="font-size: 13.5px;">' . implode(" / ", $spec_array) . '</span></p>
    <strong>Problem</strong><span style="font-weight: 400;">:-</span>&nbsp;' . $row['problem'] . '
    ');

$mpdf->WriteHTML('<columnbreak />');
$mpdf->WriteHTML('
    <br>
    <p><strong>Brand</strong><span style="font-weight: 400;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:-</span>&nbsp;' . $row['manufacture'] . ' </p>
    <p><strong>OS</strong><span style="font-weight: 400;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:-</span> ' . $row['softpackage'] . '</p>
    <p><strong>Serial No</strong><span style="font-weight: 400;">:-</span>&nbsp;' . $row['serial'] . '</p>
    <p><strong>Age </strong><span style="font-weight: 400;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:-</span>&nbsp;' . $age . '</p>
    ');
//computer details end
//problem section end


/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$mpdf->WriteHTML('<columns column-count="1" vAlign="J" column-gap="7" /> <hr>');
//ict comment start
$mpdf->WriteHTML(
    '<p><strong>Vendor </strong><span style="font-weight: 400;">:-</span>&nbsp; ' . $row['repair_vendor'] . '</p>
    <p><strong>ICT Comments </strong><span style="font-weight: 400;">&nbsp;&nbsp;:-</span>&nbsp;' . $row['ict_comment'] . '</p>
    <p><strong>ICT Budget Cat </strong><span style="font-weight: 400;">:-</span>&nbsp; ' . $row['ict_budget_sub_cat'] . '</p>'
);
//ict comment end

//signatrue start
$mpdf->WriteHTML('<columns column-count="2" vAlign="J" column-gap="7" />');
$mpdf->WriteHTML(
    '<span style="font-weight: 400;">-------------------------------</span> 
        <br><strong style="font-size: 13.28px;">Checked By</strong>'
);
$mpdf->WriteHTML('<columnbreak />');
$mpdf->WriteHTML(
    '<p> <strong style="font-size: 13.28px;">Date: </strong><span style="font-weight: 400; font-size: 13.28px;">' . $reportdate . '</span> </p>'
);
//signature end

//comment ict manger start
$mpdf->WriteHTML('<columns column-count="1" vAlign="J" column-gap="7" />');
$mpdf->WriteHTML('
    <p><strong>Comment Manager ICT</strong></p>
    <span style="font-weight: 400;">----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</span>
    </p>');

//signature section start
$mpdf->WriteHTML('<columns column-count="2" vAlign="J" column-gap="7" />');
$mpdf->WriteHTML(
    '<p><span style="font-weight: 400;">-------------------------------</span> 
        <br><strong style="font-size: 13.28px;">Manager-ICT</strong> <strong></strong> 
    </p>
    <pre></pre>
    <p><span style="font-weight: 400;">-------------------------------</span> 
        <br><strong style="font-size: 13.28px;">Finance Manager</strong> <strong></strong> 
        </p>
    <pre></pre>
        <p><span style="font-weight: 400;">-------------------------------</span> 
        <br><strong style="font-size: 13.28px;">Director / General Manager</strong> <strong></strong> 
        </p>
    '
);
$mpdf->WriteHTML('<columnbreak />');
$mpdf->WriteHTML(
    '<p><span style="font-weight: 400;">----------------------</span> 
        <br><strong style="font-size: 13.28px;">Date</strong> 
        </p>
        <pre></pre>
        <p><span style="font-weight: 400;">----------------------</span> 
        <br><strong style="font-size: 13.28px;">Date</strong> 
        </p>
        <pre></pre>
        <p><span style="font-weight: 400;">----------------------</span> 
        <br><strong style="font-size: 13.28px;">Date</strong> 
        </p>'
);
//signature section end

// Output a PDF file directly to the browser
$mpdf->Output($docno . '.pdf', "D");

if ($type == "new") {
    mysqli_query($con, "UPDATE `item_req_form` SET `status`='1' WHERE doc_no = '$docno'");
}
