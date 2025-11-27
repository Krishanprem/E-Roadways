<?php
include('header.php');
if(!isset($_SESSION['email'])){
    echo "<script>window.location.assign('user_login.php?msg=Please Login First!!')</script>";
}
$email=$_SESSION['email'];
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<div class="agent">
	<div class="container-fluid">
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
			<h1>My Bookings</h1>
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
            <form method="post" style="display:inline" action="my_booking.php">
                <div class="container">
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-10" style="display:inline">
                            <div class="row">
                                <div class="col-md-10">
                                    <input type="text" name="pnrno" class='form-control' palceholder="Enter PNR number or Bus Number">
                                </div>
                                <div class="col-md-1">
                                    <button style="margin-top:10px;" class="btn btn-danger" name="submit" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <?php
            if(isset($_REQUEST['submit'])){
                $pnr=$_REQUEST['pnrno'];
                $email=$_SESSION['email'];
                 $query="SELECT * from `booking` where (`user_mail`='$email' and `pnr`='$pnr') OR (`user_mail`='$email' and `bus`='$pnr')";
            }
            else{
                $query="SELECT * from `booking` where `user_mail`='$email'";
            }
               
            ?>
            <table class="table table-responsive table-bordered table-striped table-hover font1" style="margin-top:20px;">
                <thead>
                    <tr>  
                        <th>Sr. No.</th>
                        <th>PNR NO.</th>
                        <th>Name</th>
                        <th>Bus Number</th>
                        <th>Route</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>No of Seats</th>
                        <th>Total Fare</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <!-- <th>Action</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                     include('config.php');
                     $res=mysqli_query($conn,$query);
                     $sno=1;
                    while($data=mysqli_fetch_array($res)){
                        ?>
                        <tr>
                            <td><?php echo $sno?></td>
                            <td><?php echo $data['pnr']?></td>
                            <td><?php echo $data['user_name']?></td>
                            <td><?php echo $data['bus']?></td>
                            <td><?php echo $data['route']?></td>
                            <td><?php echo $data['departure_date']?></td>
                            <td><?php echo $data['departure_time']?></td>
                            <td><?php echo $data['no_of_seats']?></td>
                            <td><?php echo $data['total_amount']?></td>
                            <td><?php echo $data['booking_date']?></td>
                            <td><?php echo $data['booking_status']?></td>
                            <!-- <td>
                                <a href="edit_routes.php?id=<?php echo $data['id']?>" style="font-size:20px;"><i class="fa fa-edit text-success"></i></a>
                                <a href="delete_routes.php?id=<?php echo $data['id']?>" style="font-size:20px;"><i class="fa fa-trash text-danger"></i></a>
                            </td> -->
                        </tr>
                        <?php
                        $sno++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
include('footer.php');
?>