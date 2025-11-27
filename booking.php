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
			<h1>Bookings</h1>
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
            <table class="table table-responsive table-bordered table-striped table-hover font1">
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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                   $query="SELECT * from `booking` ORDER BY `id` DESC";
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
                            <?php if($data['booking_status']=='Pending'){
                            ?>
                            <td>
                                <a href="accept.php?id=<?php echo $data['id']?>">
                                    <i style="font-size:20px" class="fa fa-check text-success"></i>
                                </a>
                                <a href="reject.php?id=<?php echo $data['id']?>">
                                    <i style="font-size:20px" class="fa fa-times text-danger"></i>
                                </a>
                            </td>
                            
                            <?php
                            } else{
                                ?>
                                <td><?php echo $data['booking_status']?></td>
                                <?php
                            }
                            ?>
                          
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