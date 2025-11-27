<?php
if(isset($_REQUEST['id'])){
    $id=$_REQUEST['id'];
    include('config.php');
    $query="SELECT * from `users` where `id`='$id'";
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
                    <h1>Edit User </h1>
            </div>
            <div class="col-md-1">
                <a href="manage_user.php" class="btn btn-danger">Manage </a>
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
			<form method="post" class="agent-left">
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       First Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" value="<?php echo $data['first_name']?>" name="first_name" class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Last Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" value="<?php echo $data['last_name']?>" name="last_name" class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Email
                    </div>
                    <div class="col-md-10">
                        <input type="email" name="email" value="<?php echo $data['email']?>"  class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Password
                    </div>
                    <div class="col-md-10">
                        <input type="password" name="password" class="form-control">
                        <input type="hidden" name="hidpassword" required value="<?php echo $data['password']?>" class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Contact
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="contact" pattern="[6-9]{1}[0-9]{9}" required class="form-control" value="<?php echo $data['contact']?>" >
                        <input type="hidden" name="id" required class="form-control" value="<?php echo $data['id']?>" >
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
if(isset($_REQUEST['password'])){
    $password=md5($_REQUEST['password']);
}
else{
    $password=md5($_REQUEST['hidpassword']);
}
$id=$_REQUEST['id'];
include('config.php');
$query="UPDATE `users` SET `first_name`='$first_name',`last_name`='$last_name',`contact`='$contact',`email`='$email',`password`='$password' WHERE `id`='$id'";;
$res=mysqli_query($conn,$query);
if($res>0){
    echo "<script>window.location.assign('manage_user.php?msg=Updated Successfully')</script>";
}
else{
    echo "<script>window.location.assign('manage_user.php?msg=Cannot Update record!! Try again later')</script>";
}}
}
else{
   echo "<script>window.location.assign('manage_user.php?msg=Something Went Wrong')</script>";
}
?>
