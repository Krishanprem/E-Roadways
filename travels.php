<?php
include('header.php');
?>
<div class="container">
	<div class="col-md-5 bann-info1">
		<i class="fa fa-ticket"></i>
		<h3>30% OFFER  WITH TICKET BOOKING FREE</h3>
	</div>
	<div class="col-md-7 bann-info">
		<h2>Online Tickets with Zero Booking Fees</h2>
		<div class="ban-top">
		<form action="bus.php" method="post">
			<div class="bnr-left">
				<label class="inputLabel">From</label>
				<input class="city" type="text" placeholder="Enter a city" name="start" required>
			</div>
			<div class="bnr-left">
				<label class="inputLabel">To</label>
				<input class="city" type="text" placeholder="Enter a city" name="end" required>
			</div>
				<div class="clearfix"></div>
			
		</div>
		<div class="sear">
			
			<button class="seabtn" name="submit" type="submit">Search Buses</button>
			
		</div>
		</form>
	</div>
	<div class="clearfix"></div>
</div>
<!--- /banner ---->
<!--- travel ---->
<div class="travel">
	<div class="container">
		<h3>Bus Routes Charter</h3>
		<p>A/C Multi-Axle Semisleeper, A/C Sleeper, Non A/C Seater & Sleeper bus types operated by this travel operator. Now book online bus tickets at  Check the amenities provided such as blanket, water, video which can vary by routes before booking tickets.customers can book tickets online. Book tickets and enjoy the benefits of m-ticket.</p>
			<div class="tra-top">
				<h4>Bus Routes Charter : Bus routes and timings</h4>
					<ul class="rout">
						<li class="rou">Route</li>
						<li class="ser">Serv<span class="sen">ices</span></li>
						<li class="fir">Tim<span class="sen">ing</span></li>
						<li class="dat">View Details</li>
						<div class="clearfix"></div>
					</ul>
					<!--- rou-secnd ---->
					
					<?php 
					include('config.php');
					 $query="SELECT routes.*, bus.slots,bus.description from `routes` inner join `bus` on routes.bus=bus.bus_number where routes.status='Active'";
				   	$res=mysqli_query($conn,$query);
					while($data=mysqli_fetch_array($res)){
					?>
					<ul class="rou-secnd animated wow fadeInUp animated" data-wow-duration="1200ms" data-wow-delay="500ms" style="visibility: visible; animation-duration: 1200ms; animation-delay: 500ms; animation-name: fadeInUp;">
						<li class="rou">
							<p><?php echo $data['start_city']."-".$data['end_city']?></p>
						</li>
						<li class="ser">
							<p><?php echo $data['mode']?></p>
						</li>
						<li class="fir">
							<p><?php echo $data['departure_time']?></p>
						</li>
						<li class="dat">
							<a href="bus.php?start=<?php echo $data['start_city']?>&end=<?php echo $data['end_city']?>" class="det">View Buses</a>
						</li>
						<div class="clearfix"></div>
					</ul>
					<?php
					}
					?>
					<!--- /rou-secnd ---->
			</div>
	</div>
</div>
<!--- /travel ---->
<?php
include('footer.php');
?>