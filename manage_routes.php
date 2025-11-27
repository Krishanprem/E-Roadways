<?php
include('header.php');
if(!isset($_SESSION['email'])){
    echo "<script>window.location.assign('user_login.php?msg=Please Login First!!')</script>";
}
?>
<div class="agent">
	<div class="container-fluid">
        <div class="row container-fluid">
            <div class="col-md-1"></div>
            <div class="col-md-10">
                    <h1>Manage Routes </h1>
            </div>
            <div class="col-md-1">
                <a href="add_routes.php" class="btn btn-danger">New </a>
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
            <table class="table table-responsive table-bordered table-striped table-hover font1">
                <thead>
                    <tr>  
                        <th>Sr. No.</th>
                        <th>Bus Number</th>
                        <th>Departure Station</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Fare</th>
                        <th>Seats</th>
                        <th>Booked</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query="SELECT * from `routes`";
                    include('config.php');
                    $res=mysqli_query($conn,$query);
                    $sno=1;
                    while($data=mysqli_fetch_array($res)){
                        ?>
                        <tr>
                            <td><?php echo $sno?></td>
                            <td><?php echo $data['bus']?></td>
                            <td><?php echo $data['start_city']?></td>
                            <td><?php echo $data['end_city']?></td>
                            <td><?php echo $data['departure_date']?></td>
                            <td><?php echo $data['departure_time']?></td>
                            <td><?php echo $data['fare']?></td>
                            <td><?php echo $data['slots']?></td>
                            <td><?php echo $data['booked']?></td>
                            <td>
                                <a href="edit_routes.php?id=<?php echo $data['id']?>" class="btn btn-success">Edit</a>
                            </td>
                            <td>
                                <a href="delete_routes.php?id=<?php echo $data['id']?>" class="btn btn-danger">Delete</a>
                            </td>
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