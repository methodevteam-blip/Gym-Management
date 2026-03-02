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

      <a href="../" class="logo d-flex align-items-center scrollto me-auto me-lg-0 px-5">
       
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
     <h1 class="h3 mb-3 fw-normal"><?php echo lang('signup'); ?>
    
</h1>

<?php if ($this->session->flashdata('exception_signup')) {

    echo '<section class="content-header"><div class="alert alert-danger alert-dismissible"> 
    <p>';
    echo $this->session->flashdata('exception_signup');
    echo '</p></div></section>';
}?>
 

      <hr>
  <div class="col-md-12">
    <label for="inputname" class="form-label"><?php echo lang('Name'); ?><span class="required_star">*</span></label>
    <input type="name" class="form-control" autocomplete="off" name="name" id="inputname" placeholder="Enter name">
    <?php if (form_error('name')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('name'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
  <div class="col-md-12">
    <label for="inputsurname" class="form-label"><?php echo lang('Surname'); ?><span class="required_star">*</span></label>
    <input type="text" class="form-control" autocomplete="off" name="surname" id="inputsurname" placeholder="Enter surname">
    <?php if (form_error('surname')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('surname'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-md-12">
    <label for="inputphone" class="form-label"><?php echo lang('phone'); ?><span class="required_star">*</span></label> 
    <input type="phone" class="form-control" autocomplete="off" name="phone" id="inputphone" placeholder="Enter phone">
    <?php if (form_error('phone')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('phone'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-md-12">
    <label for="inputID" class="form-label"><?php echo lang('National ID'); ?>/Iqama Number <span class="required_star">*</span></label> 
    <input type="text" class="form-control" autocomplete="off" name="national_id" id="inputID" 
           placeholder="Enter National ID" maxlength="10" pattern="^[12]\d{9}$" required
           onkeypress="return isNumber(event)" oninput="validateID()">
    <div id="idError" class="text-danger"></div>

    <?php if (form_error('national_id')) { ?>
        <div class="alert alert-error">
            <p><?php echo form_error('national_id'); ?></p>
        </div>
    <?php } ?>
</div>
  
  
  <div class="col-md-12">
    <label for="inputemail" class="form-label"><?php echo lang('email'); ?><span class="required_star">*</span></label>
    <input type="email" class="form-control"  name="email" id="inputemail">
    <?php if (form_error('email')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('email'); ?></p>
                    </div>
                <?php } ?>
  </div>
   <div class="col-md-6">
    <label for="inputcity" class="form-label"><?php echo lang('city'); ?></label>
    <input type="text" class="form-control" name="city" id="inputcity">
    <?php if (form_error('city')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('city'); ?></p>
                    </div>
                <?php } ?>
  </div>
    <div class="col-md-6">
    <label for="inputstate" class="form-label"><?php echo lang('staten'); ?></label>
    <input type="text" class="form-control" name="state" id="inputstate">
    <?php if (form_error('state')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('state'); ?></p>
                    </div>
                <?php } ?>
  </div>
   <div class="col-md-6">
    <label for="inputcountry" class="form-label"><?php echo lang('countryn'); ?></label>
    <input type="text" class="form-control" name="country" id="inputcountry">
    <?php if (form_error('country')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('country'); ?></p>
                    </div>
                <?php } ?>
  </div>
    <div class="col-md-6">
    <label for="inputpostalcode" class="form-label"><?php echo lang('postal_code'); ?></label>
    <input type="text" class="form-control" name="postal_code" id="inputpostalcode">
    <?php if (form_error('postal_code')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('postal_code'); ?></p>
                    </div>
                <?php } ?>
  </div>
   <div class="col-md-12">
    <label for="inputaddress" class="form-label"><?php echo lang('address'); ?></label>
    <input type="text" class="form-control" name="address" id="inputaddress">
    <?php if (form_error('address')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('address'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-6">
    <label for="inputpassword" class="form-label"><?php echo lang('password'); ?><span class="required_star">*</span></label>
    <input type="password" class="form-control" name="password" id="inputpassword">
    <?php if (form_error('password')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('password'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-6">
    <label for="inputconfirmpassword" class="form-label"><?php echo lang('confirm_password'); ?><span class="required_star">*</span></label>
    <input type="password" class="form-control" name="c_password" id="inputconfirmpassword">
    <?php if (form_error('c_password')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('c_password'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
      <div class="form-check mt-4">
        <input class="form-check-input" type="checkbox" id="ageCheck" required>
        <label class="form-check-label" for="ageCheck">
           <a href="#"> I confirm that I am at least 16 years old/ أؤكد أنني أتممت 16 سنة على الأقل.</a>
        </label>
    </div>
  
   <div class="form-check mt-4">
        <input class="form-check-input" type="checkbox" id="privacyPolicy" required>
        <label class="form-check-label" for="privacyPolicy">
             <a href="<?php echo base_url(); ?>home/privacypolicy" target="_blank">I agree to the Privacy Policy/أوافق على الشروط والأحكام</a>.
        </label>
    </div>
  <div class="col-12 mt-5">
      Already registered? <a href="<?php echo base_url(); ?>home/signin"><?php echo lang('signin'); ?> here </a>


   
  </div>
 
 <div class="col-12">
                <div class="d-flex">
                    <button type="submit" name="submit" value="submit" class="btn btn-primary">
                        <?php echo lang('signup'); ?>
                    </button>
                    <a href="<?php echo base_url(); ?>home/index" class="btn btn-primary mx-3">
                        <?php echo lang('home'); ?>
                    </a>
                </div>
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
    <script>
    function isNumber(evt) {
        var charCode = evt.which ? evt.which : evt.keyCode;
        if (charCode < 48 || charCode > 57) return false; // Allow only numbers (0-9)
        return true;
    }

    function validateID() {
        var idInput = document.getElementById("inputID");
        var idError = document.getElementById("idError");
        var idValue = idInput.value;

        if (idValue.length === 10 && !/^[12]\d{9}$/.test(idValue)) {
            idError.innerHTML = "National ID must start with 1 (Citizen) or 2 (Resident).";
        } else {
            idError.innerHTML = "";
        }
    }
</script>
</body>

</html>