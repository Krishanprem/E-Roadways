<?php
include('header.php');
if(!isset($_SESSION['email'])){
    echo "<script>window.location.assign('user_login.php?msg=Please Login First!!')</script>";
}
?>
<style>
    .container{
        margin-top:30px;
    }
	#welcome{
     
        width:100%;
        border:1px solid black;
        margin:10px;
        padding-top:90px;
        
    }
    .newone{
        border:2px solid green;
        box-shadow: 5px 5px 9px green;
        padding:40px;
        margin-top:20px;
        margin-bottom: 20px;
        
    }
    .font3{
        color:black;
        font-weight:400px;
        font-size:30px;
    }
 
    
</style>
<div class="slider-area2">
        <div class="slider-height2 d-flex align-items-center">
            <div class="container">
                <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap hero-cap2 text-center">
                        <h2>Dashboard</h2>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
<div class="container">
	<div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8" id="welcome">
           <h1 class="text-center">WELCOME ADMIN </h1>
            <div class="row">
                <div class="col-md-1"></div>
                    <div class="col-md-4 newone font3">
                        <a href="booking.php"> <h1 class="text-dark text-center">Total Bookings</h1></a>
                       
                        <a href="booking.php" class="text-dark">
                            <?php
                            $query="SELECT * from `booking`";
                            include('config.php');
                            $res=mysqli_query($conn,$query);
                            $data=mysqli_num_rows($res);
                            echo "<h1 class='text-dark text-center'>".$data."</h1>";
                            ?>
                        </a>
                        
                    </div>
                
                    <div class="col-md-2"></div>
                    <div class="col-md-4 newone font3">
                        <a href="manage_bus.php"> <h1 class="text-dark text-center">Total Buses</h1></a>
                       
                        <a href="manage_bus.php" class="text-dark">
                            <?php
                            $query="SELECT * from `bus`";
                            include('config.php');
                            $res=mysqli_query($conn,$query);
                            $data=mysqli_num_rows($res);
                            echo "<h1 class='text-dark text-center'>".$data."</h1>";
                            ?>
                        </a>
                    </div>
                </div>
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-4 newone font3">
                    <a href="manage_routes.php"> <h1 class="text-dark text-center">Total Routes</h1></a>
                    <a href="manage_routes.php" class="text-dark">
                        <?php
                         $query="SELECT * from `routes`";
                         include('config.php');
                         $res=mysqli_query($conn,$query);
                         $data=mysqli_num_rows($res);
                        echo "<h1 class='text-dark text-center'>".$data."</h1>";
                        ?>
                    </a>
                </div>
                <div class="col-md-2"></div>
                <div class="col-md-4 newone font3">
                    <a href="manage_user.php"> <h1 class="text-dark text-center">Total Users</h1></a>
                    <a href="manage_user.php" class="text-dark">
                        <?php
                            $query="SELECT * from `users`";
                            include('config.php');
                            $res=mysqli_query($conn,$query);
                            $data=mysqli_num_rows($res);
                        echo "<h1 class='text-dark text-center'>".$data."</h1>";
                        ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php
include('footer.php');
?>