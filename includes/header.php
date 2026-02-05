<header>
  <div class="default-header">
    <div class="container">

      <div class="row">
        <div class="col-sm-3 col-md-2">
          <div class="logo"> <a href="index"><img src="assets/images/logo.png" alt="image"  /></a> </div>
        </div>
        <div class="col-sm-9 col-md-10">
          <div class="header_info">

            <?php
            $sql = "SELECT EmailId,ContactNo from tblcontactusinfo";
            $query = $dbcon->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            foreach ($results as $result) {
              $email = $result->EmailId;
              $contactno = $result->ContactNo;
            }
            ?>

            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-envelope" aria-hidden="true"></i> </div>
              <p class="uppercase_text">For Support Mail us : </p>
              <a href="mailto:<?php echo htmlentities($email); ?>"><?php echo htmlentities($email); ?></a>
            </div>
            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-phone" aria-hidden="true"></i> </div>
              <p class="uppercase_text">Service Helpline Call Us: </p>
              <a href="tel:<?php echo htmlentities($contactno); ?>"><?php echo htmlentities($contactno); ?></a>
            </div>
            <div class="social-follow">

            </div>
            <?php if (isset($_SESSION['login']) || isset($_SESSION['alogin'])) {
              echo 'Welcome To CarRental';
               } else {
                echo '<div class="login_btn"> <a href="#loginform" class="btn btn-xs uppercase" data-toggle="modal"
                  data-dismiss="modal">Login / Register</a> </div>';
            } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav id="navigation_bar" class="navbar navbar-default">
    <div class="container">
      <div class="navbar-header">
        <button id="menu_slide" data-target="#navigation" aria-expanded="false" data-toggle="collapse"
          class="navbar-toggle collapsed" type="button"> <span class="sr-only">Toggle navigation</span> <span
            class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
      </div>
      <div class="header_wrap">
        <?php
        if (isset($_SESSION['login'])) {
          ?>
          <div class="user_login">
            <ul>
              <li class="dropdown"> <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                    class="fa fa-user-circle" aria-hidden="true"></i>
                  <?php
                  $email = $_SESSION['login'];
                  $sql = "SELECT FullName FROM tblusers WHERE EmailId=:email ";
                  $query = $dbcon->prepare($sql);
                  $query->bindParam(':email', $email, PDO::PARAM_STR);
                  $query->execute();
                  $results = $query->fetchAll(PDO::FETCH_OBJ);
                  if ($query->rowCount() > 0) {
                    foreach ($results as $result) {

                      echo htmlentities($result->FullName);
                    }
                  } ?>
                  <i class="fa fa-angle-down" aria-hidden="true"></i></a>
                <ul class="dropdown-menu">
                  <?php if ($_SESSION['login']) { ?>

                    <li><a href="profile" class="tex">Profile Settings</a></li>
                    <li><a href="update-password" class="tex">Update Password</a></li>
                    <li><a href="my-booking" class="tex">My Booking</a></li>
                    <li><a href="post-testimonial" class="tex">Post a Testimonial</a></li>
                    <li><a href="my-testimonials" class="tex">My Testimonial</a></li>
                    <li><a href="logout" class="tex">Sign Out</a></li>
                  <?php } ?>
                </ul>
              </li>
            </ul>
          </div>
          <?php
        }
        ?>
        <div class="header_search">
          <div id="search_toggle"><i class="fa fa-search" aria-hidden="true"></i></div>
          <form action="search" method="post" id="header-search-form">
            <input type="text" placeholder="Search..." name="searchdata" class="form-control" required="true">
            <button type="submit" name="search"><i class="fa fa-search" aria-hidden="true"></i></button>
          </form>
        </div>
      </div>
      <div class="collapse navbar-collapse" id="navigation">
 
        <ul class="nav navbar-nav">

          <li class="button-35"><a href="index">Home</a> </li>
          <li class="button-35"><a href="page?type=aboutus">About Us</a></li>
          <li class="button-35"><a href="car-listing">Car Listing</a>
          <li class="button-35"><a href="page?type=faqs">FAQs</a></li>
          <li class="button-35"><a href="contact-us">Contact Us</a></li>
        

        </ul>
      </div>
    </div>
  </nav>
  <!-- Navigation end -->
  <!-- nav css -->
  


</header>