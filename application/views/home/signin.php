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

section {
    padding: 5px 0 !important;
    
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
  
 


  <main id="main" style="margin-top:10%;">
    <div class="form-signin">
        <form class="row g-3" method="POST" action="<?php echo base_url().'Home/signin'; ?>">
            <h1 class="h3 mb-3 fw-normal"><?php echo lang('signin'); ?></h1>
            <hr>

            <!-- Flash Message -->
            <?php if ($this->session->flashdata('exception_login')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <p><?php echo $this->session->flashdata('exception_login'); ?></p>
                </div>
            <?php endif; ?>

            <!-- Phone Number Input -->
            <div class="col-12">
                <label for="inputcustomerno" class="form-label">
                    <?php echo lang('phone'); ?><span class="required_star">*</span>
                </label>
                <input type="number" autocomplete="off" class="form-control" id="inputcustomerno" name="customer_no" placeholder="Enter phone number">
                <?php if (form_error('customer_no')): ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('customer_no'); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Password Input -->
            <div class="col-12">
                <label for="inputpassword" class="form-label">
                    <?php echo lang('password'); ?><span class="required_star">*</span>
                </label>
                <input type="password" autocomplete="off" class="form-control" id="inputpassword" name="password">
                <?php if (form_error('password')): ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('password'); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Forgot Password Link -->
            <div class="col-12 text-end">
                <a href="<?php echo base_url(); ?>home/forgot_password" class="text-primary">
                    Forgot Password?
                </a>
            </div>

            <!-- Actions -->
            <div class="col-12">
              Not registered? <a href="<?php echo base_url(); ?>home/register">Register here</a>
          </div>
            <div class="col-12">
                <div class="d-flex">
                    <button type="submit" name="submit" value="submit" class="btn btn-primary">
                        <?php echo lang('signin'); ?>
                    </button>
                    <a href="<?php echo base_url(); ?>home/index" class="btn btn-primary mx-3">
                        <?php echo lang('home'); ?>
                    </a>
                </div>
            </div>
            <hr>
        </form>
    </div>
</main>
<!-- End #main -->
  
  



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