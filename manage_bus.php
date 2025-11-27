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
                    <h1>Manage Bus </h1>
            </div>
            <div class="col-md-1">
                <a href="add_bus.php" class="btn btn-danger">New </a>
            </div>
        </div>
        <div class="col-md-1"></div>
		<div class="col-md-10 justify-content-center agent-left wow fadeInDown animated" data-wow-delay=".5s">
			<div class="ag-bt">
				<h1>Manage Bus </h1>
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
            <table class="table table-bordered table-striped table-hover font1">
                <thead>
                    <tr>  
                        <th>Sr. No.</th>
                        <th>Bus Number</th>
                        <th>Description</th>
                        <th>Total Seats</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query="SELECT * from `bus`";
                    include('config.php');
                    $res=mysqli_query($conn,$query);
                    $sno=1;
                    while($data=mysqli_fetch_array($res)){
                        ?>
                        <tr>
                            <td><?php echo $sno?></td>
                            <td><?php echo $data['bus_number']?></td>
                            <td><?php echo $data['description']?></td>
                            <td><?php echo $data['slots']?></td>
                            <td>
                                <a href="edit_bus.php?id=<?php echo $data['id']?>" class="btn btn-success">Edit</a>
                            </td>
                            <td>
                                <a href="delete_bus.php?id=<?php echo $data['id']?>" class="btn btn-danger">Delete</a>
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