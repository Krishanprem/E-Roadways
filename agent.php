<?php
include('header.php');
?>
<!--- agent ---->
<div class="agent">
	<div class="container">
		<div class="col-md-6 agent-left wow fadeInDown animated" data-wow-delay=".5s">
			<div class="ag-bt">
				<a class="regist" href="#">Register Online &amp; Start Now</a>
			</div>
			<p>Submit details we will call you back</p>
			<form>
				<input type="text" placeholder="Name">
				<input type="text" placeholder="Email">
				<input type="text" placeholder="Organization">
				<input type="text" placeholder="Phone">
				<input type="text" placeholder="City">
				<select name="" id="" class="grayTextNormal">
					<option value="-- Select State --">-- Select State --</option>
					<option value="Los Angeles Charter">Los Angeles Charter</option>
					<option value="New Orleans">New Orleans Charter</option>
					<option value="Charlotte">Charlotte Charter</option>
					<option value="Washington">Washington Charter</option>
				</select>
				<textarea placeholder="Message"></textarea>
				<div class="sub">
					<input type="submit" value="Submit">
				</div>
			</form>
		</div>
		<div class="col-md-6 agent-right wow fadeInUp animated" data-wow-delay=".5s">
			<iframe src="https://player.vimeo.com/video/126154239" width="500" height="375" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
			<h3>About Bus</h3>
			<p>Lorem Ipsum comes from sections (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. </p>
			<h3>Contact Us</h3>
			<p><a href="mailto:example@email.com">contact@example.com</a></p>
			<p>+4561238970</p>
		</div>
			<div class="clearfix"></div>
	</div>
</div>
<!--- /agent ---->
<?php
include('footer.php');
?>