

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
                    <h1>Add Routes </h1>
            </div>
            <div class="col-md-1">
                <a href="manage_routes.php" class="btn btn-danger">Manage</a>
            </div>
        </div>
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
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
                      Start City Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="start" class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                      End City Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="end" class="form-control" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Bus
                    </div>
                    <div class="col-md-10">
                        <select class="form-control" name="bus"required>
                            <option value="" selected disabled>SELECT</option>
                            <?php
                            $query="SELECT * from `bus`";
                            include('config.php');
                            $res=mysqli_query($conn,$query);
                            $sno=1;
                            while($data=mysqli_fetch_array($res)){
                            ?>
                            <option><?php echo $data['bus_number']?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                      Mode
                    </div>
                    <div class="col-md-10">
                        <select name="mode" required class="form-control"  id='mode' onchange='hit()'> 
                            <option selected disabled value="">Select</option>
                            <option>Regular</option>
                            <option>Fixed</option>
                        </select>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Departure Date
                    </div>
                    <div class="col-md-10">
                        <input type="date" name="date" required class="form-control" value="<?php echo $data['departure_date']?>" id='date' > 
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Departure Time
                    </div>
                    <div class="col-md-10">
                        <input type="time" name="time" required class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Bus Fare
                    </div>
                    <div class="col-md-10">
                        <input type="number" name="fees" min="0" required class="form-control">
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
<script>
    function hit(){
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
    $start=$_REQUEST['start'];
    $end=$_REQUEST['end'];
	$bus=$_REQUEST['bus'];
    include('config.php');
        $query1="SELECT * from `bus` WHERE `bus_number`='$bus'";
        $ress=mysqli_query($conn,$query1);
        $dataa=mysqli_fetch_array($ress);
        $slots=$dataa['slots'];
    $mode=$_REQUEST['mode'];
    if(isset($_REQUEST['date'])){   
        $date=$_REQUEST['date'];
    }
    else{
        $date='Regular';
    }
    $time=$_REQUEST['time'];
    $fees=$_REQUEST['fees'];
	include('config.php');
	echo $query="INSERT INTO `routes`(`start_city`, `end_city`, `bus`,`slots`,`mode`, `departure_date`, `departure_time`, `fare`) VALUES ('$start','$end','$bus','$slots','$mode','$date','$time','$fees')";
    $res=mysqli_query($conn,$query);
	if($res>0){
        echo "<script>window.location.assign('add_routes.php?msg=Added Successfully!')</script>";
	}
	else{
		echo "<script>window.location.assign('add_routes.php?msg=Error Try Again!')</script>";
	}
}
?>
