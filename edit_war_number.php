<?php
require("connection.php");

if (isset($_POST['update'])) {
    //get values

    $no_serial = [];

    for ($x = 0; $x < 5; $x++) {
        $y = $x;
        $war_number = $_POST['war_number' . $x];
        $serial     = $_POST['serial' . $x];

        if ((!empty($war_number)) && (!empty($serial))) {
            $check_item_serial       = mysqli_query($con, "SELECT serial FROM item WHERE serial = '$serial'");        //check item serial avilabale or not
            $check_spare_part_serial = mysqli_query($con, "SELECT serial FROM spare_parts WHERE serial = '$serial'"); //check spare serial avilabale or not

            //check serial numbers avilabale or not
            if ((mysqli_num_rows($check_item_serial) == 1) || (mysqli_num_rows($check_spare_part_serial) == 1)) {
                $check_war_num_item  = mysqli_query($con, "SELECT war_number FROM item WHERE serial = '$serial'");         //select war_number from item
                $check_war_num_spare = mysqli_query($con, "SELECT war_number FROM spare_parts WHERE serial = '$serial'");  //select war_number from spare_parts
                //check if war number avilable or not
                if ((mysqli_num_rows($check_war_num_item) == 1) || (mysqli_num_rows($check_war_num_spare) == 1)) {
                    //update war number
                    if (mysqli_num_rows($check_war_num_item) == 1) {
                        //insert into old war number to past_war_num_details tabel
                        $past_war_num_row = mysqli_fetch_assoc($check_war_num_item);
                        $past_war_number  = $past_war_num_row['war_number'];
                        mysqli_query($con, "INSERT INTO past_war_num_details(serial,past_war_num) VALUES('$serial', '$past_war_number')");
                        //update item war number
                        mysqli_query($con, "UPDATE item SET war_number = '$war_number' WHERE serial = '$serial'");
                        if (empty($no_serial)) {
                            echo "<script>alert('War Number Updated!'); window.location.href = 'edit_war_number.php';</script>";
                        } else {
                            echo "<script>alert('War Number Updated!');</script>";
                        }
                    } else {
                        //insert into old war number to past_war_num_details tabel
                        $past_war_num_row = mysqli_fetch_assoc($check_war_num_spare);
                        $past_war_number  = $past_war_num_row['war_number'];
                        mysqli_query($con, "INSERT INTO past_war_num_details(serial, past_war_num) VALUES('$serial', '$past_war_number')");
                        //update spare parts war number
                        mysqli_query($con, "UPDATE spare_parts SET war_number = '$war_number' WHERE serial = '$serial'");
                        if (empty($no_serial)) {
                            echo "<script>alert('War Number Updated!'); window.location.href = 'edit_war_number.php';</script>";
                        } else {
                            echo "<script>alert('War Number Updated!');</script>";
                        }
                    }
                } else {
                    //insert new war number
                    if (mysqli_num_rows($check_war_num_item) == 0) {
                        //insert new war_num to item
                        mysqli_query($con, "UPDATE item SET war_number = '$war_number' WHERE serial = '$serial'");
                        if (empty($no_serial)) {
                            echo "<script>alert('War Number Added!'); window.location.href = 'edit_war_number.php';</script>";
                        } else {
                            echo "<script>alert('War Number Added!');</script>";
                        }
                    } else {
                        //insert new war_num to spare parts
                        mysqli_query($con, "UPDATE spare_parts SET war_number = '$war_number' WHERE serial = '$serial'");
                        if (empty($no_serial)) {
                            echo "<script>alert('War Number Added!'); window.location.href = 'edit_war_number.php';</script>";
                        } else {
                            echo "<script>alert('War Number Added!');</script>";
                        }
                    }
                }
            } else {
                //check and same serial and war number add to array to display
                $data = ['serial' => $serial, 'war_number' => $war_number];
                $no_serial[] = $data;
            }
        }
    }

    if (!empty($no_serial)) {
        echo "<script>alert('Please Check Again this Serial Numbers!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Use Properly</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: auto;
            text-align: center;
            height: 40px;
        }



        input[type="text"] {
            width: 80%;
            padding: 8px;
            border-radius: 3px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            display: block;
            width: 40%;
            padding: 10px;
            background-color: blue;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .tcenter {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Update Warrenty Number</h2>
        <hr>
        <br>
        <form method="post" action="">
            <table>
                <tr>
                    <td><b>Serial:</b></td>
                    <td><b>New Warrenty Num:</b></td>
                </tr>

                <?php
                if (!empty($no_serial)) {
                    $count = count($no_serial[0]);
                    $count = $count - 1;
                    for ($x = 0; $count > $x; $x++) { ?>
                        <tr>
                            <td><input type="text" name="serial<?php echo $x; ?>" value="<?php echo !empty($no_serial) ? $no_serial[$x]['serial'] : '' ?>"></td>
                            <td><input pattern="\d{6}" placeholder="Please enter exactly six digits (0-9)" type="text" name="war_number<?php echo $x; ?>" value="<?php echo !empty($no_serial) ? $no_serial[$x]['war_number'] : '' ?>"></td>
                        <?php
                        echo "</tr>";
                    }
                } else {
                    echo "<tr>";
                    for ($x = 0; $x < 6; $x++) { ?>
                            <td><input type="text" name="serial<?php echo $x; ?>"></td>
                            <td><input pattern="\d{6}" placeholder="Please enter exactly six digits (0-9)" type="text" name="war_number<?php echo $x; ?>"></td>
                    <?php
                        echo "</tr>";
                    }
                } ?>

            </table>

            <br>

            <table>
                <tr>
                    <td width='180px'>&nbsp;</td>
                    <td><input type="submit" value="Update" onclick="return updatecheck()" name="update"></td>
                </tr>
            </table>
        </form>
    </div>

    <script>
        function updatecheck() {
            var result = confirm("Want to Update?");
            if (result) {
                return true;
            } else {
                return false;
            }
        }
    </script>
</body>

</html>