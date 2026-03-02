<?php 
// $language = $web_settings->web_language;
if($_SESSION["language"] == 'english'){
    $language = 'english';
    $displayLanguage = ($language === 'english') ? 'English' : 'العربية';
   
}else{
    
    $language = 'arabic';
    $displayLanguage = ($language === 'english') ? 'English' : 'العربية';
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="<?php echo base_url();?>assetshome/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/home/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Variables CSS Files. Uncomment your preferred color scheme -->
  <link href="<?php echo base_url();?>assets/home/assets/css/variables.css" rel="stylesheet">
  

  <!-- Template Main CSS File -->
  <link href="<?php echo base_url();?>assets/home/assets/css/main.css" rel="stylesheet">


</head>
<style>
.installments-container {
  margin-top: 15px;
  background-color: #f8f9fa;
  border-radius: 8px;
  padding: 15px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.installment-item {
  display: flex;
  align-items: center;
  margin-bottom: 10px;
}

.installment-item i {
  /*font-size: 24px;*/
  margin-right: 10px;
  /*color: #007bff;*/
}

.installment-item span {
  /*font-size: 16px;*/
  /*color: #333;*/
}

.installment-item strong {
  /*color: #28a745;*/
  font-weight: bold;
}

.disabled{
    cursor: no-drop;
}

.mbl_txt_banner
{
    display:none;
}

    .btn-primary
    {
        font-size: 14px;
    font-weight: 400;
   
       padding: 10px 28px;
    border-radius: 4px;
    transition: 0.5s;
    color: var(--color-white);
    background: #000;
    font-family: var(--font-secondary);
    }
    .detail
    {
        cursor:pointer;
    }
    
     .form-signin {
    width: 100%;
    max-width: 600px;
    padding: 15px;
    margin: auto;
    border:none;
    box-shadow:none;
   
}
.required_star {
    color: #dd4b39;
}

table, th, td {
  border:1px solid black;
  padding:5px;
}

mobile-nav {
    background: #f6f7fc;
    position: fixed;
    bottom: 0;
    height: 65px;
    width: 100%;
    display: flex;
    justify-content: space-around;
    z-index: 999;
}

@media (max-width: 768px){
.mbllang {
    display: none;
}
}
.image-gallery {
    display: flex;
    justify-content: center;
    flex-wrap: nowrap; /* Ensures images stay in one line */
    padding: 0px 15px 0px 15px; /* Adjust the values as needed for left and right padding */
}

.image-gallery img {
    margin: 10px; /* Maintain spacing between images */
}

 .banner {
            height: 450px; /* Adjust height as needed */
 background-image: url('<?php echo base_url();?>assets/images/discount_en.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        
        .banner_arabic {
            height: 450px;
           background-image: url('<?php echo base_url();?>assets/images/BannerFitnessA.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        @media (min-width: 768px) and (max-width: 1024px) {
    .banner_mbl, .banner_arabic_mbl {
        height: 450px; /* iPad-specific height */
        background-image: url('<?php echo base_url();?>assets/images/discount.png');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

        /* Flexbox for centering text */
        display: flex;
        justify-content: center; /* Horizontal centering */
        align-items: center; /* Vertical centering */
        text-align: center; /* Center text alignment */
    }

    .mbl_txt_banner {
        color: #000; /* Adjust text color */
        font-size: 20px; /* Text size for iPad */
        font-weight: bold; /* Make the text bold */
        padding: 0 10px; /* Add padding for better appearance */
        display: block;
    }
}
 @media (min-width: 768px) and (max-width: 1024px) {
     
 .banner_arabic , .banner {
       display:none;
     
    }
     
 }
        
        @media (max-width: 768px) {
    .banner_arabic , .banner {
       display:none;
     
    }
    
    .banner_mbl, .banner_arabic_mbl {
        height: 450px; /* Adjust height as needed */
        background-image: url('<?php echo base_url();?>assets/images/discount.png');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

        /* Flexbox for centering text */
        display: flex;
        justify-content: center; /* Horizontal centering */
        align-items: center; /* Vertical centering */
        text-align: center; /* Center text alignment */
    }

    .mbl_txt_banner {
        color: #000; /* Adjust text color */
        font-size: 24px; /* Adjust text size for mobile */
        font-weight: bold; /* Make the text bold */
        padding: 0 10px; /* Add some padding for better appearance */
        display:block;
    }
    
   
}

.training-content {
    position: relative; /* Relative position for overlay */
  background-image: url('<?php echo base_url();?>assets/images/About-Us.png');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    padding: 130px 80px;
    color: #fff;
    font-weight: 900;
    z-index: 1; /* Ensures text appears above overlay */
}

.training-content::before {
    content: ""; /* Empty content for pseudo-element */
    position: absolute; /* Covers parent completely */
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6); /* Dark overlay with 60% opacity */
    z-index: -1; /* Places overlay behind text */
}

.training-area {
    background-color: #030207;
}

.training-content .section-title {
    margin-bottom: 20px;
}


.whatsapp-btn {
  position: fixed;
  bottom: 80px; /* Adjust the distance from the bottom */
  right: 10px; /* Adjust the distance from the right */
  background-color: #25D366; /* WhatsApp green color */
  color: white;
  width: 50px; /* Reduced width */
  height: 50px; /* Reduced height */
  padding: 0; /* Remove extra padding */
  border-radius: 50%; /* Ensures the button is completely round */
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
  font-size: 24px; /* Adjust icon size */
  text-align: center;
  line-height: 50px; /* Vertically center the icon */
  z-index: 9999; /* Ensures the button is always on top */
  transition: all 0.3s ease-in-out;
  animation: blink-animation 1.5s infinite; /* Apply blinking animation */
  animation-play-state: running; /* Ensure the animation starts playing */
}

/* Hover effect */
.whatsapp-btn:hover {
  background-color: #128C7E; /* Darker WhatsApp green color on hover */
  transform: scale(1.1); /* Slightly enlarge on hover */
  animation-play-state: paused; /* Pause the blinking animation on hover */
}

/* Blinking Animation */
@keyframes blink-animation {
  0% {
    opacity: 1;
  }
  50% {
    opacity: 0.3; /* Fade the button out halfway */
  }
  100% {
    opacity: 1; /* Bring the button back to full opacity */
  }
}

/* Adjusting the WhatsApp icon to fit in the circle */
.whatsapp-btn i {
  font-size: 20px; /* Slightly smaller icon size */
  line-height: 1; /* Ensures the icon is vertically centered */
}



.payment-icon {
  width: 300px; /* Adjust size as needed */
  margin-right: 10px; /* Add spacing between the payment image and icons */
  transition: transform 0.3s ease;
}

.payment-icon:hover {
  transform: scale(1.1); /* Optional hover effect */
}


html {
    scroll-behavior: smooth;
}
</style>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top" data-scrollto-offset="0">
    <div class="container-fluid d-flex align-items-center">

      <a href="./" class="logo d-flex align-items-center scrollto me-auto me-lg-0 px-5">
       
         <img src="<?php echo base_url();?>assets/images/logo.png" alt=""> 
    
      </a>

    <nav id="navbar" class="navbar">
    <ul class="nav-list">
        <?php if($language == 'arabic'){ ?>
            <!-- Arabic order -->
            <li class="nav-item">
                <a class="nav-link" href="#contactus" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('contact'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#services" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('pricing'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#about" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('about'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#hero-animated" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('home'); ?>
                </a>
            </li>
        <?php } else { ?>
            <!-- Default order -->
            <li class="nav-item">
                <a class="nav-link" href="#hero-animated" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('home'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#about" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('about'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#services" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('pricing'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#contactus" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                    <?php echo lang('contact'); ?>
                </a>
            </li>
        <?php } ?>

        <div class="dropdown drpcss mbllang">
            <button class="btn btn-default btn-xs dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" <?php if($language == 'arabic'){ echo 'style="font-size: 1.2rem;"'; } ?>>
                <?=ucfirst($displayLanguage);?>
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                <?php if($language == 'arabic'){?>
                    <li><a class="dropdown-item" href="<?php echo base_url(); ?>home/setlanguage/english" style="font-size: 1.2rem;"> <?php echo lang('English'); ?></a></li>
                <?php }else{?>
                    <li><a class="dropdown-item" href="<?php echo base_url(); ?>home/setlanguage/arabic"> <?php echo lang('Arabic'); ?></a></li>
                <?php }?>
            </ul>
        </div>

        <?php if($this->session->userdata('customer_name')){?>
            <li class="nav-item ">
                <a class="counterCartMain" aria-current="page" href="<?php echo base_url(); ?>home/userhome"><span><?=$this->session->userdata('customer_name')?></span> <i class="bi bi-person-square px-3" style="font-size:2rem"></i></a>
            </li>
        <?php }else{?>
            <li class="nav-item">
                <a class="counterCartMain" aria-current="page" href="<?php echo base_url(); ?>home/signin"><span> <?php echo lang('login'); ?>/ <?php echo lang('signup'); ?></span> 
                    <i class="bi bi-box-arrow-in-right px-3" style="font-size:2rem"></i>
                </a>
            </li>
        <?php }?>
    </ul>
    <i class="bi bi-list mobile-nav-toggle d-none"></i>
</nav>

<!-- .navbar -->

     

    </div>
  </header><!-- End Header -->
  


  <section id="hero-animated" class="hero-animated d-flex align-items-center">
    <div class="container d-flex flex-column justify-content-center align-items-center text-center position-relative mt-4" data-aos="zoom-out">
     
      <h2><?php echo lang('welcome-main'); ?></h2>
     <h3><?php echo lang('welcome-main2'); ?></h3>
     <h4><?php echo lang('welcome-main3'); ?><span class="text-primary"> <?php echo lang('welcome-main4'); ?> </span></h4>
      <div class="d-flex ">
        <a href="#services" class="btn-primary scrollto mt-3"> <?php echo lang('start_today'); ?></a>
       
      </div>
    </div>
  </section>


<section>
    <div class="container">
        <div class="row p-3">
            <div class="col-xs-12 text-center image-gallery">
                <img src="<?php echo base_url(); ?>assets/images/Welcome-1.png" alt="Image 1" class="img-responsive">
                <img src="<?php echo base_url(); ?>assets/images/Welcome-2.png" alt="Image 2" class="img-responsive">
                <img src="<?php echo base_url(); ?>assets/images/Welcome-3.png" alt="Image 3" class="img-responsive">
            </div>
        </div>
    </div>
</section>
  <main id="main">

 

    <!-- ======= About Section ======= -->



<section  id="about" class="about" >
    
     <div class="training-area pb-100 pt-100">
            <div class="container">
                <div class="training-content d-flex flex-column justify-content-center align-items-center text-center position-relative">
                    <div class="section-title">
                        <h2>   <?php echo lang('about'); ?></h2>
                        <p>
          
                            <?php echo lang('about-us'); ?>



      </p>
                    </div>
                     <div class="d-flex ">
        <a href="#services" class="btn-primary scrollto mt-3"><?php echo lang('start_today'); ?></a>
       
      </div>
                </div>
            </div>
        </div>
</section>



     <div class="container-fluid p-0">
       <?php

// Now use the dynamic language logic to display the banner
if ($language == 'english') {
    echo '<div class="banner"></div>';
} else {
    echo '<div class="banner_arabic"></div>';
}
?>

    </div>
    
    
     <div class="container-fluid p-0">
       <?php

// Now use the dynamic language logic to display the banner
if ($language == 'english') {
   echo '<div class="banner_mbl">
                <div class="mbl_txt_banner">
                    <h1>Unlock your fitness Potential.</h1>
                    <h1 class="mbl_txt_banner">Avail 10% Discount on Student Card</h1>
                </div>
              </div>';
    } else {
        echo '<div class="banner_arabic_mbl">
                <div class="mbl_txt_banner" dir="rtl">
                    
                    <h1> خصم طلاب 10% </h1>
                </div>
              </div>';
    }
?>

    </div>

    <!-- ======= Services Section ======= -->
    <section id="services" class="services">
      <div class="container" data-aos="fade-up">
        <?php foreach($categories as $c){?>
        <div class="section-header">
        <h2><?php if($language == 'english'){ echo $c->cat_name; }else{ echo $c->cat_name_arabic; }?></h2>
        </div>
        
        <div class="section-header">
          <!--<h2>  <?php echo lang('pricing'); ?></h2>-->
          <p>
              <?php echo lang('pricing-info'); ?>
          </p>
        </div>
        <div class="row gy-5">
            <?php foreach($goods as $good){?>
          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="img">
                <img src="<?php echo base_url(); ?>assets/POS/images/<?=$good->image?>" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-bounding-box-circles"></i>
                </div>
                <div>
                  
          
                  
                  <h3>
    <?php 
     $sub = resortsubcategoryName($good->sub_cat_id);
    if ($language == 'english') {
        echo $sub->sub_cat_name;
    } else {
        echo $sub->sub_cat_name_arabic;
    }
    ?>
</h3>
                 
                </div>
                 <h4><?=$good->good_name?></h4>
                <p><?=$good->description?></p>
                 <h3 data-bs-toggle="modal" data-bs-target="#exampleModaldetails_<?=$good->id?>" class="detail">  <?php echo lang('Details'); ?></h3>
             
                 
                 <h3>
    <?php if ($good->discount > 0) { ?>
        <strike><?= $good->price + $good->discount ?></strike> 
    <?php } ?>
    <?= $good->price ?> <span>ريال</span>
</h3>

                 <div class="justify-content-center">
                     <?php if(!$this->session->userdata('customer_name')){?>
                    <button class="btn-primary " data-bs-toggle="modal" data-bs-target="#exampleModal" ><?= lang(strtolower($good->selling_type)) ?></button>
                    <?php }else{?>
                     <button class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModalCenterform_<?=$good->id?>"> <?= lang(strtolower($good->selling_type)) ?></button>
                     <?php }?>
                     
                  </div>
                 <div class="mt-4" id="MainScreenTabbyPromo_<?= $good->id ?>"></div>
              </div>
              
            </div>
          </div>
          <!-- Modal -->
          
          <?php }?>
          <!-- End Service Item -->
        </div>
        <?php }?>

      </div>
    </section><!-- End Services Section -->
    
    
    <!--modal form details-->
    <?php foreach($goods as $good){?>
   <div class="modal fade" id="exampleModaldetails_<?=$good->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><?php echo lang('specification'); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <table class="table table-bordered table-hover" style="width:100%">
    <?php $specifications = all_specification($good->id);
    foreach($specifications as $s){?> 
            <tr>
            <td> <?=$s->specification_name?> </td>
            <td>  <?=$s->specification_value?></td>
            </tr>
    <?php }?>
</table>
      </div>
     
    </div>
  </div>
</div>

 <!-- Modal -->
<div class="modal fade" id="exampleModalCenterform_<?=$good->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> <?php echo lang('reservation_form'); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <div class="form-signin">
          


<form class="row g-3" method="POST" action="<?php base_url();?>/home/reservation">
    <?php $disc = studentDiscount();
        if ($disc) { ?>
    <label for="discount" class="form-label"><?= $disc->discount_name; ?></label>

    <!-- Radio Buttons for Yes/No -->
    <div class="form-check">
        <input type="radio" class="form-check-input" name="discount_option_<?= $good->id ?>" id="yes_<?= $good->id ?>" value="yes" onclick="toggleCardInput(<?= $good->id ?>, true)">
        <label class="form-check-label" for="yes_<?= $good->id ?>">Yes</label>
    </div>
    <div class="form-check">
        <input type="radio" class="form-check-input" name="discount_option_<?= $good->id ?>" id="no_<?= $good->id ?>" value="no" checked onclick="toggleCardInput(<?= $good->id ?>, false)">
        <label class="form-check-label" for="no_<?= $good->id ?>">No</label>
    </div>
    <input type="hidden" name="discount_value" class="discount_value" value="<?= $disc->discount_value; ?>" />
    <input type="hidden" class="discount_type" name="discount_type" value="<?= $disc->discount_type; ?>" />
    <!-- Card Number Input Field -->
    <div id="cardInput_<?= $good->id ?>" style="display: none; margin-top: 10px;">
        <label for="card_no_<?= $good->id ?>" class="form-label"><?=lang('add_card_no');?></label>
        <input type="text" class="form-control" name="card_no" id="card_no_<?= $good->id ?>" placeholder="<?=lang('add_card_no');?>">
    </div>
<?php } ?>

  <div class="col-md-12">
      <input name="good_id" type="hidden" value="<?=$good->id?>"/>
      <input name="user_id" type="hidden" value="<?=$this->session->userdata('customer_id')?>"/>
      <input id="perMonth_<?=$good->id?>" type="hidden" value="<?php $sub = resortsubcategoryName($good->sub_cat_id);echo $sub->sub_cat_name;?>"/>
      
      <input class="days_<?=$good->id?>" type="hidden" name="no_of_days" value="">
      <input type="hidden" name="price" value="<?=$good->price?>">
      <input class="total_<?=$good->id?>" type="hidden" name="total" value="<?=$good->price?>">
    <label for="inputstart_date" class="form-label"><?php echo lang('start_date'); ?><span class="required_star">*</span></label>
    
    <input type="date" onchange="chengeDate(<?=$good->id?>)" class="form-control hideprevious" required autocomplete="off" name="start_date" id="startDate_<?=$good->id?>">
    
    <?php if (form_error('start_date')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('start_date'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
  <div class="col-md-12">
    <label for="inputend_date" class="form-label"><?php echo lang('end_date'); ?><span class="required_star">*</span></label> 
    
    <input type="date" onchange="chengeDate(<?=$good->id?>)" class="form-control hideprevious" required autocomplete="off" readonly name="end_date" id="endDate_<?=$good->id?>" >
    
    <?php if (form_error('end_date')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('end_date'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-md-12">
    <label for="inputspecialrequirement" class="form-label"><?php echo lang('special_requirement') ?></label>
    <textarea  type="textarea" class="form-control" name="special_requirement"  rows="4" cols="50" id="inputspecialrequirement"></textarea>
    <?php if (form_error('special_requirement')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('special_requirement'); ?></p>
                    </div>
                <?php } ?>
                
  </div>
  
  

  
    <div class="col-4">
    <label for="inputdays" class="form-label"><?php echo lang('no_days'); ?></label>
   <h4 id="days_<?=$good->id?>">0</h4>
   
  </div>
  <div class="col-8">
    <label for="inputfromto" class="form-label"><?php echo lang('from'); ?> - <?php echo lang('to'); ?></label>
   <h4 id="starttoend_<?=$good->id?>"></h4>من
  </div>
  

    <div class="col-6">
    <label for="inputroomprice"  class="form-label"><?php echo lang('Priceweb'); ?></label>
   <h4 id="price_<?=$good->id?>"><?=$good->price?></h4>
  </div>
   <div class="col-6">
    <label for="inputtotal"  class="form-label"><?php echo lang('g_total'); ?></label>
   <h4 id="total_<?=$good->id?>"><?=$good->price?></h4>
  </div>
  
  
  <div class="col-md-12">
              <label for="payment_method_<?= $good->id ?>" class="form-label"><?php echo lang('payment_method'); ?><span class="required_star">*</span></label>
              <select name="payment_method" id="payment_method_<?= $good->id ?>" class="form-select" required onchange="handlePaymentMethodChange(<?=$good->id ?>)">
                <option value="cash" selected><?php echo lang('cash'); ?></option>
                <option value="mada"><?php echo lang('mada'); ?></option>
                <option value="visa"><?php echo lang('visa'); ?></option>
                <option value="master_card"><?php echo lang('master_card'); ?></option>
                <option value="Tabby"><?php echo lang('Tabby'); ?></option>
                <option value="Tamara"><?php echo lang('Tamara'); ?></option>
                <option value="apple_pay" class="apple_pay_option" style="display: none;">
            <?php echo lang('apple_pay'); ?>
        </option>
              </select>
 <div id="tabby-installments_<?= $good->id ?>" class="installments-container" style="display: none;">
     <div id="TabbyPromo_<?= $good->id ?>"></div>
</div>

<div id="tamara-installments_<?= $good->id ?>" class="installments-container" style="display: none;">
      <h5>Installment Plans</h5>
       <h6><strong>Tamara </strong> <?php echo lang('tabby_pay'); ?></h6>
  <div class="installment-item">
    <i class="fas fa-calendar-check"></i>
    <span>Today: <strong><?=$good->price / 4?> SAR</strong></span>
  </div>
  <div class="installment-item">
    <i class="fas fa-calendar-day"></i>
    <span>In 1 month: <strong><?=$good->price / 4?> SAR</strong></span>
  </div>
  <div class="installment-item">
    <i class="fas fa-calendar-alt"></i>
    <span>In 2 months: <strong><?=$good->price / 4?> SAR</strong></span>
  </div>
  <div class="installment-item">
    <i class="fas fa-calendar"></i>
    <span>In 3 months: <strong><?=$good->price / 4?> SAR</strong></span>
  </div>
</div>

              <?php if (form_error('payment_method')) { ?>
                <div class="alert alert-error">
                  <p><?php echo form_error('payment_method'); ?></p>
                </div>
              <?php } ?>
            </div>
 
 
      <button type="submit" id="disabled_<?=$good->id?>" disabled name="submit" value="submit" class="btn-primary disabled"><?php echo lang('submit'); ?></button>
      
  
</form>
   </div>
      </div>
     
    </div>
  </div>
</div>
<?php }?>
   <!--modal form details end-->

   
   <!--modal form-->
  
   <section class="py-5 bg-light" id="contactus">
  <div class="container">
    <div class="row g-4 align-items-center">
          <div class="col-lg-6">
        <div class="text-center">
          <img src="<?php echo base_url();?>assets/images/Contact-Us.png" alt="Contact Us" class="img-fluid rounded shadow">
        </div>
      </div>
      <!-- Form Section -->
    <div class="col-lg-6">
  <div class="p-4 bg-white rounded shadow" 
       <?php echo ($language === 'arabic') ? 'dir="rtl" lang="ar"' : 'dir="ltr" lang="en"'; ?>>
    <h3 class="text-center mb-4"><?php echo lang('contact-us'); ?></h3>
    <form>
      <div class="mb-3">
        <label for="name" class="form-label"><?php echo lang('Full_Name'); ?></label>
        <input type="text" class="form-control" id="name" placeholder="<?php echo lang('Full_Name'); ?>" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label"><?php echo lang('email_address'); ?></label>
        <input type="email" class="form-control" id="email" placeholder="<?php echo lang('enter_email'); ?>" required>
      </div>
      <div class="mb-3">
        <label for="message" class="form-label"><?php echo lang('message'); ?></label>
        <textarea class="form-control" id="message" rows="4" placeholder="<?php echo lang('enter_message'); ?>" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary w-100"><?php echo lang('send_message'); ?></button>
    </form>
  </div>
</div>

      
      <!-- Image Section -->
    
    </div>
  </div>
</section>

<section class="py-5 bg-light">
    
     <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3537.3359328889023!2d41.7264717!3d27.5520829!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1576457faab60e07%3A0xba56ab84059957b2!2zRml0bmVzcyBCYXNpcyBsYWRpZXMgLSDZhtin2K_ZiiDYp9iz2KfYsyDYp9mE2YTZitin2YLYqSDYp9mE2YbYs9in2KbZig!5e0!3m2!1sen!2s!4v1735456805761!5m2!1sen!2s" 
    width="100%" 
    height="450" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</section>
   
   <!--modal form end-->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Sign in required</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       You have to <a href="<?php echo base_url(); ?>home/signin"><?php echo lang('signin'); ?></a> in order book a training session
      </div>
     
    </div>
  </div>
</div>


  </main><!-- End #main -->
  
  

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer mt-5">
<!-- Floating WhatsApp Button -->
<a href="https://wa.me/966545789700" class="whatsapp-btn">
  <i class="bi bi-whatsapp"></i> <!-- WhatsApp Icon -->
</a>

   

    <div class="footer-legal text-center">
      <div class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">
            <div>
                 <a href="#" class="payment-method">
          <img src="<?php echo base_url(); ?>assets/images/FooterPayment.png" alt="Payment Method" class="payment-icon">
        </a>
            </div>
        <div class="d-flex flex-column align-items-center align-items-lg-start">
            
          <div class="copyright">
            &copy; Copyright <strong><span>Fitness Basis</span></strong>. All Rights Reserved
          </div>
          
          
        </div>

        <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
          <!--<a href="#" class="twitter"><i class="bi bi-twitter"></i></a>-->
          <!--<a href="#" class="whatsapp"><i class="bi bi-whatsapp"></i></a>-->
          <a href="https://www.instagram.com/fitness_basis" class="instagram"><i class="bi bi-instagram"></i></a>
         
         <a href="https://www.tiktok.com/@fitness.basis?_t=8qEu4XVpxvL&_r=1" class="linkedin" target="_blank">
    <i class="bi bi-tiktok"></i>
</a>

        </div>

      </div>
    </div>

  </footer><!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?php echo base_url();?>assets/home/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/aos/aos.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?php echo base_url();?>assets/home/assets/vendor/php-email-form/validate.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

  <!-- Template Main JS File -->
  <script src="<?php echo base_url();?>assets/home/assets/js/main.js"></script>
  <script src="https://checkout.tabby.ai/tabby-promo.js"></script>
<script>
// function chengeDate(e){
//     var startDate = $("#startDate_"+e).val();
//     var endDate = $("#endDate_"+e).val();
//     var start = new Date(startDate),
//     end   = new Date(endDate),
//     diff  = new Date(end - start),
//     days  = diff/1000/60/60/24;
//     var day = parseFloat(days) + parseFloat(1);
//     $("#days_"+e).html(day);
//     $(".days_"+e).val(day);
//     $("#starttoend_"+e).html(startDate+' to '+endDate);
//     var price = $("#price_"+e).html();
//   $("#total_"+e).html(parseFloat(price));
//   $(".total_"+e).val(parseFloat(price));
//   if(startDate && endDate){
//       $('#disabled_'+e).removeAttr('disabled');
//       $('#disabled_'+e).removeClass('disabled');
//       $('#disabled_'+e).css('cursor','pointer');
//   }
// }

// function chengeDate(e) {
//     var startDate = $("#startDate_" + e).val(); // Get the start date value
//     var perMonthValue = parseInt($("#perMonth_" + e).val()); // Get the selected months from dropdown
    
//     var perMonth = parseInt(perMonthValue);
//     if (isNaN(perMonth) || perMonth <= 0) {
//         perMonth = 1; // Default to 1 month
//     }

//     if (startDate && perMonth) {
//         // Calculate the end date based on the selected months
//         var start = new Date(startDate);
//         var end = new Date(start);
//         end.setMonth(end.getMonth() + perMonth); // Add months to start date
//         end.setDate(end.getDate() - 1);

//         // Format end date as YYYY-MM-DD
//         var endDate = end.toISOString().split("T")[0];

//         // Set the calculated end date in the endDate input
//         $("#endDate_" + e).val(endDate);

//         // Calculate the difference in days
//         var diff = new Date(end - start);
//         var days = diff / 1000 / 60 / 60 / 24;
//         var day = parseFloat(days) + parseFloat(1);

//         // Update the days and total in the UI
//         $("#days_" + e).html(day);
//         $(".days_" + e).val(day);
//         $("#starttoend_" + e).html(startDate + " to " + endDate);

//         // Update the price (example, assuming price logic is static)
//         var price = $("#price_" + e).html();
//         $("#total_" + e).html(parseFloat(price));
//         $(".total_" + e).val(parseFloat(price));

//         // Enable the button if both dates are set
//         $('#disabled_' + e).removeAttr('disabled').removeClass('disabled').css('cursor', 'pointer');
//     } else {
//         alert("Please select a start date and ensure the number of months is set.");
//     }
// }

// function chengeDate(e) {
//     var startDate = $("#startDate_" + e).val(); // Get the start date value
//     var perMonthValue = $("#perMonth_" + e).val().trim(); // Get the selected time duration from input
    
//     // Initialize duration and unit
//     var duration = 0;
//     var unit = "";

//     // Check if the value contains numbers and text (like '1 month', '4 years', etc.)
//     var regex = /(\d+)\s*(\w+)/;
//     var match = perMonthValue.match(regex);
    
//     if (match) {
//         duration = parseInt(match[1]);
//         unit = match[2].toLowerCase();
//     }

//     // If no valid input is provided, default to 1 month
//     if (!duration || !unit) {
//         duration = 1;
//         unit = "month"; // Default to months
//     }

//     if (startDate && duration > 0) {
//         // Calculate the end date based on the selected duration and unit
//         var start = new Date(startDate);
//         var end = new Date(start);

//         // Handle the different units
//         switch (unit) {
//             case "month":
//             case "months":
//                 end.setMonth(end.getMonth() + duration); // Add months to start date
//                 break;
//             case "year":
//             case "years":
//                 end.setFullYear(end.getFullYear() + duration); // Add years to start date
//                 break;
//             case "day":
//             case "days":
//                 end.setDate(end.getDate() + duration); // Add days to start date
//                 break;
//             default:
//                 alert("Invalid duration unit. Please use months, years, or days.");
//                 return;
//         }

//         // If it's a month, ensure that the end date is either the same day or the last day of the month
//         if (unit === "month" || unit === "months") {
//             // Get the last day of the next month
//             var lastDayOfNextMonth = new Date(end.getFullYear(), end.getMonth() + 1, 0).getDate();

//             // If the start day exceeds the last day of the next month, set the end date to the last day of that month
//             if (start.getDate() > lastDayOfNextMonth) {
//                 end.setDate(lastDayOfNextMonth); // Set the end date to the last day of the month
//             } else {
//                 end.setDate(start.getDate()); // Keep the same day in the next month
//             }
//         }

//         // Format end date as YYYY-MM-DD
//         var endDate = end.toISOString().split("T")[0];

//         // Set the calculated end date in the endDate input
//         $("#endDate_" + e).val(endDate);

//         // Calculate the difference in days
//         var diff = new Date(end - start);
//         var days = diff / 1000 / 60 / 60 / 24;
//         var day = parseFloat(days) + parseFloat(1); // Add 1 day to include the start date

//         // Update the days and total in the UI
//         $("#days_" + e).html(day);
//         $(".days_" + e).val(day);
//         $("#starttoend_" + e).html(startDate + " to " + endDate);

//         // Update the price (example, assuming price logic is static)
//         var price = $("#price_" + e).html();
//         $("#total_" + e).html(parseFloat(price));
//         $(".total_" + e).val(parseFloat(price));

//         // Enable the button if both dates are set
//         $('#disabled_' + e).removeAttr('disabled').removeClass('disabled').css('cursor', 'pointer');
//     } else {
//         alert("Please select a start date and ensure the number of months/days/years is set correctly.");
//     }
// }


function chengeDate(e) {
    var startDate = $("#startDate_" + e).val(); // Get the start date value
    var perMonthValue = $("#perMonth_" + e).val().trim(); // Get the selected time duration from input

    // Initialize duration and unit
    var duration = 0;
    var unit = "";

    // Extract numbers and text from the duration input (e.g., '2 months')
    var regex = /(\d+)\s*(\w+)/;
    var match = perMonthValue.match(regex);

    if (match) {
        duration = parseInt(match[1]);
        unit = match[2].toLowerCase();
    }

    // Default to 1 month if no valid input is provided
    if (!duration || !unit) {
        duration = 1;
        unit = "month";
    }
    

    if (startDate && duration > 0) {
        // Parse the start date and initialize the end date
        var start = new Date(startDate);
        var end = new Date(start);

        // Handle the duration unit
        switch (unit) {
            case "month":
            case "months":
                // Save the original day of the start date
                const startDay = start.getDate();

                // Add the specified number of months
                end.setMonth(end.getMonth() + duration);

                // If the resulting month doesn't have the same day, adjust to the last day of the month
                if (end.getDate() < startDay) {
                    end.setDate(0); // Set to the last day of the previous month
                }
                break;

            case "year":
            case "years":
                end.setFullYear(end.getFullYear() + duration);
                break;

            case "day":
            case "days":
                end.setDate(end.getDate() + duration);
                break;

            default:
                alert("Invalid duration unit. Please use months, years, or days.");
                return;
        }

        // Format the end date as YYYY-MM-DD
        var endDate = end.toISOString().split("T")[0];

        // Set the calculated end date in the endDate input
        $("#endDate_" + e).val(endDate);

        // Calculate the difference in days
        var timeDiff = end - start;
        var days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24)); // Convert milliseconds to days

        // Update the UI with calculated values
        $("#days_" + e).html(days);
        $(".days_" + e).val(days);
        $("#starttoend_" + e).html(startDate + " to " + endDate);

        // Update the price (assuming price logic is static)
        // var price = $("#price_" + e).html();
        // $("#total_" + e).html(parseFloat(price));
        // $(".total_" + e).val(parseFloat(price));

        // Enable the submit button
        $('#disabled_' + e).removeAttr('disabled').removeClass('disabled').css('cursor', 'pointer');
    } else {
        alert("Please select a start date and ensure the duration is set correctly.");
    }
}



$(function(){
    var dtToday = new Date();
    
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
    
    var maxDate = year + '-' + month + '-' + day;

    // or instead:
    // var maxDate = dtToday.toISOString().substr(0, 10);

    // alert(maxDate);
    $('.hideprevious').attr('min', maxDate);
});
</script>
<script>
    // Select all navigation links
const navLinks = document.querySelectorAll('.nav-link');

// Add click event listener to each link
navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default anchor behavior
        const targetId = this.getAttribute('href'); // Get the target section's ID
        const targetElement = document.querySelector(targetId); // Select the target element

        // Scroll to the target element
        targetElement.scrollIntoView({
            behavior: 'smooth' // Smooth scroll effect
        });
    });
});

</script>
<script>
    function toggleCardInput(id, show) {
    const cardInput = document.getElementById(`cardInput_${id}`);
    const cardField = document.getElementById(`card_no_${id}`);
    const paymentSelect = document.getElementById(`payment_method_${id}`);
    const applePayOptions = document.getElementsByClassName('apple_pay_option');
    const tabbyInstallments = document.getElementById(`tabby-installments_${id}`);
    const tamaraInstallments = document.getElementById(`tamara-installments_${id}`);

    var price = parseFloat($("#price_" + id).html());
    var discount_value = parseFloat($(".discount_value").val());
    var discount_type = $(".discount_type").val();

    let discounted_price;
    if (discount_type === "amount") {
        discounted_price = price - discount_value;
    } else if (discount_type === "percentage") {
        discounted_price = price - (price * (discount_value / 100));
    } else {
        discounted_price = price;
    }

    discounted_price = discounted_price < 0 ? 0 : discounted_price;

    if (show) {
        cardInput.style.display = 'block';
        cardField.setAttribute('required', 'required');

        $("#total_" + id).html(discounted_price.toFixed(2));
        $(".total_" + id).val(discounted_price.toFixed(2));

        // Show only the "cash" option
        if (!isAppleDevice()) {
        for (let i = 0; i < paymentSelect.options.length; i++) {
            if (paymentSelect.options[i].value !== "cash") {
                paymentSelect.options[i].style.display = "none";
            } else {
                paymentSelect.options[i].style.display = "block";
                paymentSelect.options[i].selected = true;
                tabbyInstallments.style.display = 'none';
                tamaraInstallments.style.display = 'none';
            }
        } }else{
            for (let i = 0; i < paymentSelect.options.length; i++) {
            if (paymentSelect.options[i].value !== "cash") {
               paymentSelect.options[i].disabled = true;
                  paymentSelect.options[i].hidden = true;
            } else {
                paymentSelect.options[i].selected = true;
                paymentSelect.options[i].disabled = false;
                paymentSelect.options[i].hidden = false;
                tabbyInstallments.style.display = 'none';
                tamaraInstallments.style.display = 'none';
            }
        }
        }
    } else {
        cardInput.style.display = 'none';
        cardField.removeAttribute('required');

        $("#total_" + id).html(price.toFixed(2));
        $(".total_" + id).val(price.toFixed(2));
            
        if (!isAppleDevice()) {
            
            for (let i = 0; i < paymentSelect.options.length; i++) {
            paymentSelect.options[i].style.display = "block";
            }
            for (let i = 0; i < applePayOptions.length; i++) {
                applePayOptions[i].style.display = 'none';
            }
        }else{
            for (let i = 0; i < paymentSelect.options.length; i++) {
               paymentSelect.options[i].disabled = false;
               paymentSelect.options[i].hidden = false;
            } 
        }
        // Show all options
        

        // Hide Apple Pay if the device is not Apple
        
    }
}
    function isAppleDevice() {
        return /iPad|iPhone|iPod|Macintosh/.test(navigator.userAgent) && !window.MSStream;
    }


    if (isAppleDevice()) {
    let applePayOptions = document.getElementsByClassName('apple_pay_option');
        for (let i = 0; i < applePayOptions.length; i++) {
            applePayOptions[i].style.display = 'block';
        }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
<?php $customerDetails = getCustomerDetails($this->session->userdata('customer_id')); ?>
function handlePaymentMethodChange(id) {
    // Embed customer details from PHP variables into JS variables
    var customerCity    = '<?= $customerDetails->city ?>';
    var customerState   = '<?= $customerDetails->state ?>';
    var customerPostal  = '<?= $customerDetails->postal_code ?>';
    var customerAddress = '<?= $customerDetails->address ?>';

    // Check if any of these required fields is empty
    if (customerCity === '' || customerState === '' || customerPostal === '' || customerAddress === '') {
        Swal.fire({
            title: 'Profile Incomplete',
            text: 'Please update your profile',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        // Set payment method to 'cash'
        document.getElementById('payment_method_' + id).value = 'cash';
        // Disable the submit button
        var submitButton = document.getElementById('disabled_' + id);
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.classList.add('disabled');
        }
        // Optionally hide any installments sections
        var tabbyInstallments = document.getElementById('tabby-installments_' + id);
        var tamaraInstallments = document.getElementById('tamara-installments_' + id);
        if (tabbyInstallments) tabbyInstallments.style.display = 'none';
        if (tamaraInstallments) tamaraInstallments.style.display = 'none';
        return; // Exit early since profile is incomplete
    } else {
        // Re-enable the submit button if it was previously disabled
        var submitButton = document.getElementById('disabled_' + id);
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.classList.remove('disabled');
        }
    }

    // Continue with normal payment method handling
    var paymentMethod = document.getElementById('payment_method_' + id).value;
    var tabbyInstallments = document.getElementById('tabby-installments_' + id);
    var tamaraInstallments = document.getElementById('tamara-installments_' + id);
    var amount = parseFloat(document.querySelector('.total_' + id).value);
    var language = '<?= $language ?>' === 'english' ? 'en' : 'ar'; 

    if (paymentMethod === 'Tabby') {
        tabbyInstallments.style.display = 'block';
        // Fetch Tabby credentials from backend
        fetch("<?= base_url('PaymentController/getTabbyConfig'); ?>", {
            method: "GET",
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        })
        .then(response => response.json())
        .then(data => {
            new TabbyPromo({
                selector: '#TabbyPromo_' + id,
                currency: 'SAR',
                price: amount.toFixed(2).toString(),
                lang: language,
                source: 'product',
                publicKey: data.publicKey,
                merchantCode: data.merchantCode
            });
        })
        .catch(error => console.error("Error fetching Tabby config:", error));
    } else {
        tabbyInstallments.style.display = 'none';
    }

    if (paymentMethod === 'Tamara') {
        tamaraInstallments.style.display = 'block'; 
    } else {
        tamaraInstallments.style.display = 'none';
    }
}
</script>

<?php foreach($goods as $good) { ?> 
    <script>
        fetch("<?= base_url('PaymentController/getTabbyConfig'); ?>", {
            method: "GET",
            headers: {
                "X-Requested-With": "XMLHttpRequest" // AJAX request ensure karne ke liye
            }
        })
        .then(response => response.json())
        .then(data => {
            new TabbyPromo({
                selector: '#MainScreenTabbyPromo_<?php echo $good->id; ?>',
                currency: 'SAR',
                price: <?php echo number_format($good->price, 2, '.', ''); ?>, 
                lang: '<?php echo ($language == 'english') ? 'en' : 'ar'; ?>',
                source: 'product',
                publicKey: data.publicKey, // Securely fetched
                merchantCode: data.merchantCode // Securely fetched
            });
        })
        .catch(error => console.error("Error fetching Tabby config:", error));
    </script>
<?php } ?>


</body>

</html>