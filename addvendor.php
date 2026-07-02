<?php
require ('header.php');

$name="";
$mobiletp="";
$lantp="";
$msg="";


if(isset ($_GET['id']) && $_GET['id'] !='' ){
	
	$id=get_safe_value($con, $_GET['id']);
	$res=mysqli_query($con,"select * from vendor where id='$id'");
	$check=mysqli_num_rows($res);
	if($check>0){
		$row=mysqli_fetch_assoc($res);
		$nameve=$row["name"];
	}
	else{
		header('location:vendor.php');
		die();
	}
}

if(isset($_POST['addvendor'])){
    $namev=$_POST['namev'];
	$tp=$_POST['tp'];
	$lantp=$_POST['lantp'];
	
	$res=mysqli_query($con,"SELECT * FROM vendor WHERE name='$namev'");
	$check=mysqli_num_rows($res);
	
	if($check>0){
		
		if(isset ($_GET['id']) && $_GET['id'] !='' ){
			$getData=mysqli_fetch_assoc($res);
			if($id==$getData['id']){
				
			}else{
				$msg="Vendor already exist!";
			}
		}else{

			$msg="Vendor already exist!";
		}
	}

    //vendor details add and update
	if($msg==''){
		if(isset ($_GET['id']) && $_GET['id'] !='' ){
		mysqli_query($con,"UPDATE vendor set name = '$namev', tp='$tp', lantp='$lantp' where id='$id'" );
		}else{
		mysqli_query($con,"INSERT INTO vendor(name,tp,lantp,status) VALUE('$namev','$tp','$lantp', '1')");	
		}
		echo "<script> alert('Data Added! Thank You'); window.location.href='vendor.php'; </script>";
		die();	
		
	}
}




// show edit data
if(isset ($_GET['id']) && $_GET['id'] !='' ){
	
	$id=get_safe_value($con, $_GET['id']);
	$res=mysqli_query($con,"select * from vendor where id='$id'");
	$row=mysqli_fetch_assoc($res);
    $name=$row["name"];
    $mobiletp=$row["tp"];
    $lantp=$row["lantp"];
    
}

?>
    
<div class="card-body">

<main>
<div class="container">
    <div class="row justify-content-left">
                            
                                
                <div class="card-header">
					<h3 class="text-center font-weight-light my-4">Add Vendor</h3></div>
					

				<div class="row justify-content-center">
                <div class="col-lg-11">
				<div class="card shadow-lg border-0 rounded-lg mt-5">

                <div class="card-body">

                    <div class="field_error" style='color:red'><?php echo $msg ?></div>

                    &nbsp; &nbsp;

                     <form method="POST" action="">
					 <div class="form-group row">
                         <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <input class="form-control form-control-sm" type="text" name="namev" placeholder="Vendor Name" required value="<?php echo $name ?>" />
                            <label>Vendor Name</label>
                            </div>
                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                               <input class="form-control" type="tel" pattern="[0-9]{3} [0-9]{7}" name="tp" placeholder="MobilePhone (XXX XXXXXXX)" value="<?php echo $mobiletp ?>" />
                                   <label>Mobile Phone (XXX XXXXXXX)</label>
                             </div> 
					 </div>
					 <br>

					 <div class="form-group row">
                             <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                               <input class="form-control" type="tel" pattern="[0-9]{3} [0-9]{7}" name="lantp" placeholder="LanPhone (XXX XXXXXXX)" value="<?php echo $lantp ?>" />
                                   <label>Lan Phone (XXX XXXXXXX)</label>
                             </div> 
					 </div>
					 <br>
                                <button class="btn btn-primary" type="submit" name="addvendor">Submit</button>
                                             
                        </form>

</div>
</div>
</div>
</div>
</div>
</div>
</main>
</div>

<?php 
require ('footer.php');
?>