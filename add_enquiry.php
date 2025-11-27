<?php
include('header.php');
?>
<div class="agent">
	<div class="container">
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
			<div class="ag-bt">
				<a class="regist" href="#">Enquiry </a>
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
                       Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="name" class="form-control" required>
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
                        Contact
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="contact" pattern="[6-9]{1}[0-9]{9}" required class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Subject
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="subject" required class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Message
                    </div>
                    <div class="col-md-10">
                        <textarea name="message" required class="form-control" style="width:100%"></textarea>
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
    $name=$_REQUEST['name'];
    $email=$_REQUEST['email'];
    $subject=$_REQUEST['subject'];
	$contact=$_REQUEST['contact'];
	$message=$_REQUEST['message'];
	include('config.php');
	$query="INSERT INTO `enquiry`(`name`,`email`,`contact`,`subject`,`message`) VALUES ('$name','$email','$contact','$subject','$message')";
	$res=mysqli_query($conn,$query);
	if($res>0){
		echo "<script>window.location.assign('add_enquiry.php?msg=Sent Successfully')</script>";
	}
	else{
		echo "<script>window.location.assign('add_enquiry.php?msg=Error Try Again!')</script>";
	}
}

?>