<?php
include('header.php');
if(!isset($_SESSION['email'])){
    echo "<script>window.location.assign('user_login.php?msg=Please Login First!!')</script>";
}

if(isset($_REQUEST['id'])){
    $rid=$_REQUEST['id'];
    $query="SELECT * from `routes` where `id`=$rid";
    include('config.php');
    $res=mysqli_query($conn,$query);
    $data=mysqli_fetch_array($res);
    $bus=$data['bus'];
    $time=$data['departure_time'];
    $date=$data['departure_date'];
    $fees=$data['fare'];
    $totalseat=$data['slots']-$data['booked'];
    $q="SELECT * from `bus` where `bus_number`='$bus'";
    $r=mysqli_query($conn,$q);
    $d=mysqli_fetch_array($r);
    $email=$_SESSION['email'];
    $que="SELECT * from `users` where `email`='$email'";
    $result=mysqli_query($conn,$que);
    $da=mysqli_fetch_array($result);
}
?>
<style>
    .mt-3{
    margin-top:8px !important;
    }
</style>
<div class="agent">
	<div class="container">
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
            <div class="ag-bt">
				<h1>Book Ticket </h1>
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
                        <input type="text" name="first_name" class="form-control " value="<?php echo $da['first_name']?>" required>
                    </div>
                   
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                      Last Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="last_name" class="form-control" value="<?php echo $da['last_name']?>" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                      Contact
                    </div>
                    <div class="col-md-10">
                        <input type="number" name="contact" class="form-control" value="<?php echo $da['contact']?>" required>    
                    </div>
                </div>
                        <input type="hidden" name="uemail" class="form-control" value="<?php echo $da['email']?>"  required>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Bus
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="bus" value="<?php echo $bus?>" class="form-control" readonly required>  
                    </div>
                </div>    
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                      Departure Station
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="start" class="form-control" value="<?php echo $data['start_city']?>" readonly required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                      Destination
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="end" value="<?php echo $data['end_city']?>" class="form-control" readonly required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Departure Date
                    </div>
                    <div class="col-md-10">
                        <?php
                        if($date='Regular'){
                            ?>
                            <input type="date" id="date" name="date" required class="form-control" onblur="out()"> 
                            <?php
                        }
                        else{
                            ?>
                            <input type="date" value="<?php echo $date?>" readonly name="date" class="form-control" >
                            <?php
                        }
                        ?>
                        <span id="id1" style="color:red;"></span>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Departure Time
                    </div>
                    <div class="col-md-10">
                        <input type="time" name="time" value="<?php echo $time?>" required class="form-control" readonly>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Total Seats
                    </div>
                    <div class="col-md-10">
                        <input type="number" name="seats" min="1" value="1" id="seats" onblur="fares()" max="<?php echo $totalseat?>" required class="form-control">
                        <input type="hidden" name="fees" min="0" id="fees"  value="<?php echo $fees ?>" required class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Bus Fare
                    </div>
                    <div class="col-md-10">
                        <input type="number" name="fare" id="fare" min="0" required class="form-control" value="<?php echo $fees?>" >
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
		function out(){
		var dd=document.getElementById('date').value;
		if(dd!=''){
			var dates=dd.split('-');
			var d1=dates[0];
			var d2=dates[1];
			var d3=dates[2];
			var date=new Date();
			var d=date.getDate();
			var m=date.getMonth()+1;
			var y=date.getFullYear();
			if(d<10)
			{
				var fulldate=y+"0"+m+"0"+d;
			}
			else{
				var fulldate=y+"0"+m+""+d;	
			}
			
			var bdate=d1+""+d2+""+d3;
			// alert(bdate);
			// alert(fulldate);
			if(bdate>fulldate)
			{
				document.getElementById('id1').innerHTML="";
				document.getElementById('date').style.borderColor='';
				document.getElementById('date').style.borderWidth='';
				document.getElementById('date').style.borderStyle='';
			
			}
			else{
				document.getElementById('id1').innerHTML="Please Choose a valid date <br>";
				document.getElementById('date').value='';
				document.getElementById('date').style.borderColor='red';
				document.getElementById('date').style.borderWidth='2px';
				document.getElementById('date').style.borderStyle='solid';
			}
		}}
        function fares(){
            var fees=document.getElementById('fees').value;
            var seats=document.getElementById('seats').value;
            var result=fees*seats;
            document.getElementById('fare').value=result;
        }
</script>
<?php
include('footer.php');
?>

<?php
if(isset($_REQUEST['submit'])){
    $uemail=$_REQUEST['uemail'];
    $pnr="PNR".rand();
    $first_name=$_REQUEST['first_name'];
    $last_name=$_REQUEST['last_name'];
    $u_name=$first_name." ".$last_name;
    $contact=$_REQUEST['contact'];
    $start=$_REQUEST['start'];
    $end=$_REQUEST['end'];
	$bus=$_REQUEST['bus'];
    $date=$_REQUEST['date'];
    $time=$_REQUEST['time'];
    $bdate=date('m-d-y');
    $fees=$_REQUEST['fees'];
    $fare=$_REQUEST['fare'];
    $seats=$_REQUEST['seats'];
    $route=$start." ".$end;
	include('config.php');
	 $query="INSERT INTO `booking`(`route_id`,`PNR`,`user_mail`,`user_name`, `contact`, `bus`,`route`, `amount`, `departure_date`, `departure_time`, `booking_date`,`no_of_seats`, `total_amount`) VALUES ('$rid','$pnr','$uemail','$u_name','$contact','$bus','$route','$fees','$date','$time','$bdate','$seats','$fare')";
    $res=mysqli_query($conn,$query);
	if($res>0){
            $query1="SELECT * from `routes` WHERE `id`=$rid";
            $ress=mysqli_query($conn,$query1);
            $dataa=mysqli_fetch_array($ress);
            $book=$dataa['booked'];
            $uslot=$book+$seats;
            $queryy="UPDATE `routes` SET `booked`=$uslot WHERE `id`=$rid";
            $res1=mysqli_query($conn,$queryy);
            if($res1>0){
                echo "<script>window.location.assign('my_booking.php?msg=Added Successfully!')</script>";
            }
            else{
                echo "<script>window.location.assign('book_ticket.php?id=$rid&msg=Error Try Again!')</script>";
            }
            
	}
	else{
		echo "<script>window.location.assign('book_ticket.php?id=$rid&msg=Error Try Again!')</script>";
	}
}

?>
