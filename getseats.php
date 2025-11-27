<?php 
$id=$_REQUEST['x'];
include('config.php');
$query ="SELECT * FROM `bus` where `bus_number`='$id'";
$result=mysqli_query($conn,$query);
$data=mysqli_fetch_array($result);
$que ="SELECT * FROM `routes` where `bus`='$id'";
$res=mysqli_query($conn,$que);
$da=mysqli_fetch_array($res)
        ?>
        <div class="row form-group">
            <div class="col-md-2 mt-2">
            Seats
            </div>
            <div class="col-md-10">
                <input type="number" name="seats" min="0" required class="form-control" value="<?php echo $data['slots']?>">
            </div>
        </div>
        <div class="row form-group">
            <div class="col-md-2 mt-2">
            Booked
            </div>
            <div class="col-md-10">
                <input type="number" name="booked" min="0" required class="form-control" <?php 
                if($da['booked']!=""){
                    ?>
                    value="<?php echo $da['booked']?>"
                    <?php
                }
                else{
                    ?>
               value="0" 
            <?php
        }?>
        >
            </div>
        </div>
    




