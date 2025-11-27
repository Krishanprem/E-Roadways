<?php
include('header.php');
?>
<div class="agent">
	<div class="container">
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
			<div class="ag-bt">
				<a class="regist" href="#">User Register </a>
			</div>
			 <?php
                if(isset($_GET['msg'])){
                ?>
                <div class="row my-3">
                    <div class="col-md-12 mt-5">
                        <div class="alert " role="alert">
                            <strong><?php echo $_GET['msg']?></strong> 
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>
			<form method="post" class="agent-left">
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       First Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Last Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Email
                    </div>
                    <div class="col-md-10">
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Password
                    </div>
                    <div class="col-md-10">
                        <input type="password" name="password" required class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Contact
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="contact" pattern="[6-9]{1}[0-9]{9}" required class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary" name="submit"> Submit</button>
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
    $first_name=$_REQUEST['first_name'];
    $last_name=$_REQUEST['last_name'];
	$contact=$_REQUEST['contact'];
	$email=$_REQUEST['email'];
	$password=md5($_REQUEST['password']);
	include('config.php');
	$query="INSERT INTO `users`(`first_name`,`last_name`, `email`, `password`, `contact`) VALUES ('$first_name','$last_name','$email','$password','$contact')";
	$res=mysqli_query($conn,$query);
	if($res>0){
        $_SESSION['name']=$name;
        $_SESSION['email']=$email;
        $_SESSION['user']='Users';
		//echo $_SESSION['email'];
		echo "<script>window.location.assign('index.php')</script>";
	}
	else{
		echo "<script>window.location.assign('user_register.php?msg=Error Try Again!')</script>";
	}
}

?>