<?php
include('header.php');
?>
<?php
if(isset($_REQUEST['start'])){
	$end=$_REQUEST['end'];
	$start=$_REQUEST['start'];
	$dest="Buses from ".$start." to ".$end;	
	include('config.php');
	  $query="SELECT routes.*, bus.slots,bus.description from `routes` inner join `bus` on routes.bus=bus.bus_number where routes.start_city='$start' and routes.end_city='$end' ";
	$res=mysqli_query($conn,$query);
}
else{
	$dest='Showing all buses';
	include('config.php');
	 $query="SELECT routes.*, bus.slots,bus.description from `routes` inner join `bus` on routes.bus=bus.bus_number where routes.status='Active'";
	$res=mysqli_query($conn,$query);
}

?>
<!--- bus-tp ---->
<div class="bus-tp">
	<div class="container">
		<p>Fare starts from : &#8377; 100</p>
		<h2><?php echo $dest?></h2>
		<div class="clearfix"></div>
	</div>
</div>
<!--- /bus-tp ---->
<!--- bus-btm ---->
<?php
if(isset($_GET['msg']))
{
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
<div class="bus-btm">
	<div class="container">
		<ul>
			<li class="trav"><a href="#">Bus Number</a></li>
			<li class="dept"><a href="#">Depart </a></li>
			<li class="arriv"><a href="#">Route </a></li>
			<li class="seat"><a href="#">Total Seats</a></li>
			<li class="fare"><a href="#">Fare</a></li>
				<div class="clearfix"></div>
		</ul>
	</div>
</div>
<!--- /bus-btm ---->
<!--- bus-midd ---->
<div class="bus-midd wow zoomIn animated animated" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: zoomIn; min-height:500px">
	<div class="container">
		<?php
		while($data=mysqli_fetch_array($res)){;
		?>
			<ul class="first">
				<li class="trav">
					<div class="bus-ic">
						<img src="images/bus.png" class="img-responsive" alt="">
					</div>
					<div class="bus-txt">
						<h4><?php echo $data['bus']?></h4>
						<p><?php echo $data['description']?></p>
					</div>
					<div class="clearfix"></div>
				</li>
				<li class="dept">
					<div class="bus-ic1">
						<i class="fa fa-clock-o"></i>
					</div>
					<div class="bus-txt1">
						<h4><a href="#"><?php echo $data['departure_time']?></a></h4>
						
					</div>
					<div class="clearfix"></div>
				</li>
				
				<li class="arriv">
					<div class="bus-txt2">
						<h4><a href="#"><?php echo $data['start_city']."<br>".$data['end_city']?></a></h4>
						
					</div>
				</li>
				<li class="seat">
					<div class="bus-ic3">
						<img src="images/seat.png" class="img-responsive" alt="">
					</div>
					<div class="bus-txt3">
						<h4><?php echo $data['slots']?></h4>
						
					</div>
					<div class="clearfix"></div>
				</li>
				<li class="fare">
					<div class="bus-txt4">
						<div class="row">
							<div class="col-md-4"></div>
							<div class="col-md-4">
								<h5>&#8377; <?php echo $data['fare']?></h5>
							</div>
						</div>
						
						<div class="row">
							<div class="col-md-6">
								<a href="#img<?php echo $data['bus']?>" class="view">View Seats</a>
							</div>
							<div class="col-md-6">
								<?php if($data['booked']<$data['slots']){?>
								<a href="book_ticket.php?id=<?php echo $data['id']?>" class="view" >Book Seat</a>
								<?php
								}else{
									?>
									<a href="?msg=All seats are booked in this route" class="view">All Booked</a>
									<?php
								}
								?>
							</div>
						</div>
						

						<?php
						
						?>
							<div class="lightbox" id="img<?php echo $data['bus']?>">
							<div class="box">
								<a class="close" href="#">X</a>
									<div class="set-left">
										<ul class="set">
										<?php
										$seat=$data['slots']-$data['booked'];
											for($i=1;$i<=$seat;$i++){
										?>
											<li><a href="#"><img src="images/seat-3.png" class="img-responsive" alt=""></a></li>
											<?php
											}
											if($data['booked']!=0){
											for($i=1;$i<=$data['booked'];$i++){
												?>
												<li><a href="#"><img src="images/seat-2.png" class="img-responsive" alt=""></a></li>
												<?php
												}
											}
											?>	
										</ul>
									</div>
									<div class="set-right">
										<ul class="ste1">
											<li><img src="images/seat-2.png" class="img-responsive" alt=""> </li>
											<li><p class="aval">Booked Seat</p></li>
											<div class="clearfix"></div>
										</ul>
										<ul class="ste1">
											<li><img src="images/seat-3.png" class="img-responsive" alt=""> </li>
											<li><p class="aval">Available for Ladies</p></li>
											<div class="clearfix"></div>
										</ul>
										<ul class="ste1">
											<li><img src="images/seat-4.png" class="img-responsive" alt=""> </li>
											<li><p class="aval">Selected Seat</p></li>
											<div class="clearfix"></div>
										</ul>
										<ul class="ste1">
											<li><img src="images/seat-5.png" class="img-responsive" alt=""> </li>
											<li><p class="aval">Booked by Gents</p></li>
											<div class="clearfix"></div>
										</ul>
										<ul class="ste1">
											<li><img src="images/seat-3.png" class="img-responsive" alt=""> </li>
											<li><p class="aval">Booked by Ladies</p></li>
											<div class="clearfix"></div>
										</ul>
									</div>
									<div class="clearfix"></div>
							</div>
							</div>   

					</div>
				</li>
					<div class="clearfix"></div>
			</ul>
		<?php
		}
		?>
	</div>
</div>
<!--- /bus-midd ---->
<?php
include('footer.php');
?>