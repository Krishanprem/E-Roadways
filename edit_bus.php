<?php
if(isset($_REQUEST['id'])){
    $id=$_REQUEST['id'];
    include('config.php');
    $query="SELECT * from `bus` where `id`='$id'";
    $res=mysqli_query($conn,$query);
    $data=mysqli_fetch_array($res);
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
                    <h1>Edit Bus </h1>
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
                        <input type="text" value="<?php echo $data['bus_number']?>" name="bus_no" class="form-control" placeholder="Enter Bus Number" required>
                        <input type="hidden" value="<?php echo $data['id']?>" name="id">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Description
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="description" value="<?php echo $data['description']?>" class="form-control" placeholder="Enter description" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Total Seats
                    </div>
                    <div class="col-md-10">
                        <input type="text" value="<?php echo $data['slots']?>" name="seats" class="form-control" placeholder="Enter Total Seats" required>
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

<?php
include('footer.php');
?>
<?php
if(isset($_REQUEST['submit'])){

$busno=$_REQUEST['bus_no'];
$description=$_REQUEST['description'];
$seats=$_REQUEST['seats'];
$id=$_REQUEST['id'];
include('config.php');
$query="UPDATE `bus` set `bus_number`='$busno',`description`='$description',`slots`='$seats' where `id`='$id'";
$res=mysqli_query($conn,$query);
if($res>0){
    echo "<script>window.location.assign('manage_bus.php?msg=Updated Successfully')</script>";
}
else{
    echo "<script>window.location.assign('manage_bus.php?msg=Cannot Update record!! Try again later')</script>";
}}
}
else{
   echo "<script>window.location.assign('manage_bus.php?msg=Something Went Wrong')</script>";
}
?>
