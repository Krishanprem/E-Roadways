<?php
include('header.php');
?>
<div class="agent">
	<div class="container">
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
			<div class="ag-bt">
				<a class="regist" href="#">Admin Login </a>
			</div>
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
			<form method="post" class="form-contact contact_formt">
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Email
                    </div>
                    <div class="col-md-10">
                        <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Password
                    </div>
                    <div class="col-md-10">
                        <input type="password" name="password" required class="form-control" placeholder="Enter Password">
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
	$email=$_REQUEST['email'];
	$password=md5($_REQUEST['password']);
	include('config.php');
	$query="SELECT * from `admin` WHERE `email`='$email' AND `password`='$password'";
	$res=mysqli_query($conn,$query);
    $data=mysqli_fetch_array($res);
	// print_r($data);
	// echo $data['email'];
	if(mysqli_num_rows($res)>0){
       
        $_SESSION['name']=$data['name'];
        $_SESSION['email']=$data['email'];
        $_SESSION['user']='Admin';
		//echo $_SESSION['email'];
		echo "<script>window.location.assign('aindex.php')</script>";
	}
	else{
		echo "<script>window.location.assign('admin_login.php?msg=Invalid Email or Password!')</script>";
	}
}

?>