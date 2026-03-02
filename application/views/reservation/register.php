<?php 
// $language = $web_settings->web_language;
if($_SESSION["language"] == 'english'){
    $language = 'english';
   
}else{
    
    $language = 'arabic';
}
$this->lang->load($language,$language);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Home</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?php echo base_url();?>assets/home/assets/img/favicon.png" rel="icon">


  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo base_url();?>assets/home/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/home/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/home/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assetshome/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/home/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Variables CSS Files. Uncomment your preferred color scheme -->
  <link href="<?php echo base_url();?>assets/home/assets/css/variables.css" rel="stylesheet">
  

  <!-- Template Main CSS File -->
  <link href="<?php echo base_url();?>assets/home/assets/css/main.css" rel="stylesheet">
  


</head>
<style>
    .btn-primary
    {
        font-size: 14px;
    font-weight: 400;
   
       padding: 10px 28px;
    border-radius: 4px;
    transition: 0.5s;
    color: var(--color-white);
    background: #2a879e;
    font-family: var(--font-secondary);
    }
    
    .form-signin {
    width: 100%;
    max-width: 600px;
    padding: 15px;
    margin: auto;
    border: 2px solid #2a879e;
    border-radius: 10px;
    box-shadow: rgb(0 0 0 / 35%) 0px 5px 15px;
}
.required_star {
    color: #dd4b39;
}
.alert-error {
    background-color: #d63535 !important;
    border-left: 20px solid #b21e1e;
    border-radius: 10px;
    box-shadow: #764e94 0px 3px 8px;
    color: #fff;
    padding: 0px;
    margin-top: 10px;
}
.alert-success
{
    background-color: #5ca282 !important;
    border-left: 20px solid #1e8958;
    border-radius: 10px;
    box-shadow: #764e94 0px 3px 8px;
      color:#fff;
    padding:0px;
}
</style>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top" data-scrollto-offset="0">
    <div class="container-fluid d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center scrollto me-auto me-lg-0 px-5">
       
         <img src="<?php echo base_url();?>assets/images/logo.png" alt=""> 
    
      </a>

      <nav id="navbar" class="navbar">
        <ul>

         

          <!--<li><a class="nav-link scrollto" href="index.html#about">About</a></li>-->
          <!--<li><a class="nav-link scrollto" href="index.html#services">Services</a></li>-->
         <li class="nav-item">
             <a class="nav-link counterCartMain" aria-current="page" href="" title="Login/Signup"> <i class="bi bi-person-square" style="font-size:2rem"></i>
            </a>
                                
                            </li>
          
         
        </ul>
        <i class="bi bi-list mobile-nav-toggle d-none"></i>
      </nav><!-- .navbar -->

    

    </div>
  </header><!-- End Header -->
  
 


  <main id="main" style="margin-top:8%;">

 

   

   <div class="form-signin">
<form class="row g-3" method="POST" action="<?php base_url().'Home/register'?>">
     <h1 class="h3 mb-3 fw-normal">Sign-up
    
</h1>

<?php if ($this->session->flashdata('exception_signup')) {

    echo '<section class="content-header"><div class="alert alert-danger alert-dismissible"> 
    <p>';
    echo $this->session->flashdata('exception_signup');
    echo '</p></div></section>';
}?>
 

      <hr>
  <div class="col-md-12">
    <label for="inputname" class="form-label">Name<span class="required_star">*</span></label>
    <input type="name" class="form-control" autocomplete="off" name="name" id="inputname" placeholder="Enter name">
    <?php if (form_error('name')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('name'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
  <div class="col-md-12">
    <label for="inputphone" class="form-label">Phone<span class="required_star">*</span></label> 
    <input type="phone" class="form-control" autocomplete="off" name="phone" id="inputphone" placeholder="Enter phone">
    <?php if (form_error('phone')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('phone'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-md-12">
    <label for="inputemail" class="form-label">Email<span class="required_star">*</span></label>
    <input type="email" class="form-control" name="email" id="inputemail">
    <?php if (form_error('email')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('email'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
  
  <div class="col-6">
    <label for="inputpassword" class="form-label">Password<span class="required_star">*</span></label>
    <input type="password" class="form-control" name="password" id="inputpassword">
    <?php if (form_error('password')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('password'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-6">
    <label for="inputconfirmpassword" class="form-label">Confirm Password<span class="required_star">*</span></label>
    <input type="password" class="form-control" name="c_password" id="inputconfirmpassword">
    <?php if (form_error('c_password')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('c_password'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-12 mt-5">
      Already registered? <a href="<?php echo base_url(); ?>home/signin">Sign in here </a>


   
  </div>
 <div class="d-flex">
      <button type="submit" name="submit" value="submit" class="btn-primary mx-3">Sign up</button>
       <a href="<?php echo base_url(); ?>home/index"  type="submit" class="btn-primary mx-3">Home</a>
 </div>
  
  
</form>
   </div>




  </main><!-- End #main -->
  
  



  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?php echo base_url();?>assets/home/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/aos/aos.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="<?php echo base_url();?>assets/home/assets/js/main.js"></script>

</body>

</html>