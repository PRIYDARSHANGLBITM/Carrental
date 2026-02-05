<nav class="ts-sidebar">
	<ul class="ts-sidebar-menu">

		<li class="ts-label">Main</li>
		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) {
			echo 'active';
		} ?>"><a href="dashboard"><i class="fa fa-dashboard"></i> Dashboard</a></li>

		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'create-brand') !== false || strpos($_SERVER['REQUEST_URI'], 'manage-brand') !== false) {
			echo 'active';
		} ?>">
			<a href="#"><i class="fa fa-files-o"></i> Brands</a>
			<ul>
				<li><a href="create-brand">Create Brand</a></li>
				<li><a href="manage-brands">Manage Brands</a></li>
			</ul>
		</li>

		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'post-avehical') !== false || strpos($_SERVER['REQUEST_URI'], 'manage-vehicles') !== false) {echo 'active';} ?>">
			<a href="#"><i class="fa fa-car"></i> Vehicles</a>
			<ul>
				<li><a href="post-avehical">Post a Vehicle</a></li>
				<li><a href="manage-vehicles">Manage Vehicles</a></li>
			</ul>
		</li>

		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'new-bookings') !== false || strpos($_SERVER['REQUEST_URI'], 'confirmed-bookings') !== false || strpos($_SERVER['REQUEST_URI'], 'canceled-bookings') !== false) {
			echo 'active';
		} ?>"><a href="#"><i class="fa fa-sitemap"></i> Bookings</a>
			<ul>
				<li><a href="new-bookings">New</a></li>
				<li><a href="confirmed-bookings">Confirmed</a></li>
				<li><a href="canceled-bookings">Cancelled</a></li>
			</ul>
		</li>



		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'testimonials') !== false) {echo 'active';} ?>"><a href="testimonials"><i class="fa fa-table"></i> Manage Testimonials</a></li>

		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'manage-conactusquery') !== false) {echo 'active';} ?>"><a href="manage-conactusquery"><i class="fa fa-desktop"></i> Manage Conatctus Query</a></li>

		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'reg-users') !== false) {echo 'active';} ?>"><a href="reg-users"><i class="fa fa-users"></i> Reg Users</a></li>

		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'manage-pages') !== false) {echo 'active';} ?>"><a href="manage-pages"><i class="fa fa-files-o"></i> Manage Pages</a></li>
		
		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'update-contactinfo') !== false) {echo 'active';} ?>"><a href="update-contactinfo"><i class="fa fa-files-o"></i> Update Contact Info</a></li>

		<li class="<?php if (strpos($_SERVER['REQUEST_URI'], 'manage-subscribers') !== false) {echo 'active';} ?>"><a href="manage-subscribers"><i class="fa fa-table"></i> Manage Subscribers</a></li>

	</ul>
</nav>