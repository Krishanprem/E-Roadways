<?php
include('header.php');
if(!isset($_SESSION['email'])){
    echo "<script>window.location.assign('user_login.php?msg=Please Login First!!')</script>";
}
?>
<div class="agent">
	<div class="container">
        <div class="row container">
            <div class="col-md-1"></div>
            <div class="col-md-10">
                    <h1>Add Bus </h1>
            </div>
            <div class="col-md-1">
                <a href="manage_bus.php" class="btn btn-danger">Manage </a>
            </div>
        </div>
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
			
			 <?php
                if(isset($_GET['msg'])){
                ?>
                <div class="row my-3">
                    <div class="col-md-12 mt-5">
                        <div class="alert alert-primary alert-dismissible font1" role="alert">
                            <strong><?php echo $_GET['msg']?></strong> 
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>
			 <form method="post">
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Bus Number
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="bus_no" class="form-control" placeholder="Enter Bus Number" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Description
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="description" class="form-control" placeholder="Enter description" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Total Seats
                    </div>
                    <div class="col-md-10">
                        <input type="number" min="0" name="seats" class="form-control" placeholder="Enter Total Seats " required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <button type="submit" class=" btn btn-primary" name="submit"> Submit</button>
                    </div>

                </div>
            </form>
		</div>
			<div class="clearfix"></div>
	</div>
</div>
<script>
    function hit(){
        var mode=document.getElementById('mode').value;
        if(mode=='Regular'){
            document.getElementById('date').disabled=true;
        }
        else{
            document.getElementById('date').disabled=false;   
        }
        var mode=document.getElementById('mode').value;
        //alert(mode);
        if(mode=='Regular'){
            document.getElementById('date').disabled=true;
        }
        else{
            document.getElementById('date').disabled=false;
        }
    }
   
</script>
<?php
include('footer.php');
?>
<?php
if(isset($_REQUEST['submit'])){
	$busno=$_REQUEST['bus_no'];
    $seats=$_REQUEST['seats'];
    $description=$_REQUEST['description'];
	include('config.php');
	$query="INSERT INTO `bus`(`bus_number`,`description`,`slots`)VALUES('$busno','$description','$seats')";
	$res=mysqli_query($conn,$query);
	if($res>0){
		echo "<script>window.location.assign('add_bus.php?msg=Added Successfully')</script>";
	}
	else{
		echo "<script>window.location.assign('add_bus.php?msg=Error!! Try again')</script>";
	}
}

?>