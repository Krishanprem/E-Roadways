<?php
if(isset($_REQUEST['id'])){
    $id=$_REQUEST['id'];
    include('config.php');
    $query="SELECT * from `routes` where `id`='$id'";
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
                    <h1>Edit Routes </h1>
            </div>
            <div class="col-md-1">
                <a href="manage_routes.php" class="btn btn-danger">Manage </a>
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
                        <input type="text" name="start" class="form-control" value="<?php echo $data['start_city']?>" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                      End City Name
                    </div>
                    <div class="col-md-10">
                        <input type="text" name="end" class="form-control" value="<?php echo $data['end_city']?>" required>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                        Bus
                    </div>
                    <div class="col-md-10">
                        <select class="form-control" name="bus" required onchange="getseat(this.value)">
                            <?php
                            $q="SELECT * from `bus`";
                            include('config.php');
                            $r=mysqli_query($conn,$q);
                            $sno=1;
                            while($d=mysqli_fetch_array($r)){
                            ?>
                            <option <?php
                                if($data['bus']==$d['bus_number']){
                                    ?>
                                    selected
                                    <?php
                                }
                            ?> ><?php echo $d['bus_number']?></option>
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
                            <?php if($data['mode']=='Regular'){
                            ?>
                            <option selected>Regular</option>
                            <option>Fixed</option>
                            <?php
                            }else{
                                ?>
                                <option >Regular</option>
                                <option selected>Fixed</option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Departure Date
                    </div>
                    <div class="col-md-10">
                        <input type="date" name="date" required class="form-control" value="<?php echo $data['departure_date']?>" id='date'> 
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Departure Time
                    </div>
                    <div class="col-md-10">
                        <input type="time" name="time" required class="form-control" value="<?php echo $data['departure_time']?>">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 mt-2">
                       Bus Fare
                    </div>
                    <div class="col-md-10">
                        <input type="number" name="fees" min="0" required class="form-control" value="<?php echo $data['fare']?>">
                        <input type="hidden" name="id" required class="form-control" value="<?php echo $data['id']?>">
                    </div>
                </div>
                <div id="result">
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
                            <input type="number" name="booked" min="0" required class="form-control" value="<?php echo $data['booked']?>">
                        </div>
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
    var mode=document.getElementById('mode').value;
        if(mode=='Regular'){
            document.getElementById('date').disabled=true;
            
        }
        else{
            document.getElementById('date').disabled=false;   
        }
    function hit(){
        var mode=document.getElementById('mode').value;
        if(mode=='Regular'){
            document.getElementById('date').disabled=true;
            document.getElementById('date').value=" ";
        }
        else{
            document.getElementById('date').disabled=false;   
        }
    }
   function getseat(vals){
        //alert(vals);
        var url="getseats.php?x="+vals;
        if(window.XMLHttpRequest)
            {
            obj=new XMLHttpRequest();
            }
            else
            {
                obj= new ActiveXObject("Microsoft.XMLHTTP");
            }
            obj.open("GET",url,true);
            obj.send();
            obj.onreadystatechange=function()
            {
                if(obj.readyState == 4 && obj.status==200)
                {
                    var res=obj.responseText;
                    
                    document.getElementById("result").innerHTML=res;
                }
            }
   }
</script>
<?php
include('footer.php');
?>

<?php
if(isset($_REQUEST['submit'])){

$id=$_REQUEST['id'];
$start=$_REQUEST['start'];
$seats=$_REQUEST['seats'];
$booked=$_REQUEST['booked'];
$end=$_REQUEST['end'];
$bus=$_REQUEST['bus'];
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
$query="UPDATE `routes` SET `start_city`='$start',`end_city`='$end',`bus`='$bus',`slots`='$seats',`booked`='$booked',`mode`='$mode',`departure_date`='$date',`departure_time`='$time',`fare`='$fees' where `id`='$id'";
$res=mysqli_query($conn,$query);
if($res>0){
    echo "<script>window.location.assign('manage_routes.php?msg=Updated Successfully')</script>";
}
else{
    echo "<script>window.location.assign('manage_routes.php?msg=Cannot Update record!! Try again later')</script>";
}}
}
else{
   echo "<script>window.location.assign('manage_routes.php?msg=Something Went Wrong')</script>";
}
?>
