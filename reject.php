<?php
if(isset($_GET['id'])){
    $id=$_GET['id'];
   include('config.php');
   $query="UPDATE `booking` SET `booking_status`='Rejected' WHERE `id`=$id";
   $res=mysqli_query($conn,$query);
   if($res>0){
    $q="SELECT * from `booking` WHERE `id`=$id";
    $r=mysqli_query($conn,$q);
    $d=mysqli_fetch_array($r);
    $route_id=$d['route_id'];
    $seats=$d['no_of_seats'];
    $query1="SELECT * from `routes` WHERE `id`=$route_id";
    $ress=mysqli_query($conn,$query1);
    $dataa=mysqli_fetch_array($ress);
    $slot=$dataa['booked'];
    $uslot=$slot-$seats;
    $queryy="UPDATE `routes` SET `booked`=$uslot WHERE `id`=$route_id";
    $res1=mysqli_query($conn,$queryy);
    if($res1>0){
        echo "<script>window.location.assign('booking.php?msg=Rejected Successfully')</script>";
    }
    else{
       echo "<script>window.location.assign('booking.php?msg=Error!!Try Again')</script>";
   }
}
else{
    echo "<script>window.location.assign('booking.php?msg=Error!!Try Again')</script>";
}

}

?>