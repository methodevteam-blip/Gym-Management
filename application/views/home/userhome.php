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
.Reser-css:hover{
    border:none !important;
    border-bottom:2px solid #2a879e !important;
}
.nav-link.active {
     border:none !important;
    border-bottom:2px solid #2a879e !important;
}
.Reser-css{
    color:#2a879e !important;
}
.freeze-btn {
    background-color: #f44336; /* Red for Freeze */
    color: white;
}

.freeze-btn.frozen {
    background-color: #4CAF50; /* Green for Enabled */
}

.freeze-btn:disabled {
    background-color: #ccc; /* Gray out the button when it's disabled */
    cursor: not-allowed;
}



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
    
    .primary
    {
        color: #2a879e; 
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
.ml
{
    text-align:right;
}
.active>.page-link, .page-link.active {
    z-index: 3;
    color: var(--bs-pagination-active-color) !important;
   background: #2a879e !important;
    border-color: var(--bs-pagination-active-border-color) !important;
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
      color:#fff !important;
          --bs-alert-color: #fff !important;
    padding:0px;
}

section {
  padding: 10px 0 !important;
  overflow: hidden;
}
div.gallery {
  margin: 25px;
  border: 1px solid #ccc;
  float: left;
  width: 180px;
 
}

div.gallery:hover {
  border: 1px solid #777;
}

div.gallery img {
  width: 100%;
  height: auto;
}

div.desc {
  padding: 15px;
  text-align: center;
}


 .body-main {
        background: #ffffff;
        border-bottom: 5px solid #2a879e;
        border-top: 5px solid #2a879e;
        margin-top: 30px;
        margin-bottom: 30px;
        padding: 40px 30px !important;
        position: relative ;
       box-shadow: 0 1px 8px #2a879e;
        font-size:16px;
        
        
        
    }

    .main thead {
		background: #2a879e;
        color: #fff;
		}
		
		 .img{
        height: 100px;}
    h1{
       text-align: center;
    }
   
@media print {
  #example {
    display: none;
  }
  
  .modal-footer
  {
      display: none !important; 
  }
  header
  {
      display: none; 
  }
}

/* General Mobile Optimization */
body {
  font-size: 16px;
  line-height: 1.5;
  margin: 0;
  padding: 0;
}

/* Main container adjustments */
#main {
  margin-top: 5%;
  padding: 10px;
}

/* Card responsiveness */
.card {
  width: 100%;
  padding: 15px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Tab and Buttons */
.nav-tabs .nav-link {
  font-size: 14px;
  padding: 10px 15px;
}

button.btn-primary {
  font-size: 14px;
  padding: 8px 12px;
}

/* Table Responsiveness */
table {
  width: 100%;
  display: block;
  overflow-x: auto; /* Horizontal scroll for smaller screens */
  white-space: nowrap;
}

th, td {
  text-align: center;
  padding: 10px;
}

/* Forms */
input.form-control {
  font-size: 14px;
  padding: 8px;
}

/* Mobile-specific Adjustments */
@media (max-width: 768px) {
  .d-flex {
    flex-direction: column;
    align-items: stretch;
  }
.mbl-btn
{
    padding-top: 70px;
width: 100%; /* ya max-width: 50%; */
display: flex;
justify-content: center;
align-items: center;
}
  .btn-primary {
    width: 100%;
    margin-bottom: 10px;
  }

  .nav-tabs {
    flex-direction: column;
    gap: 5px;
  }

  .nav-link {
    text-align: center;
  }

  .tab-content {
    padding: 10px;
  }

  table th, table td {
    font-size: 12px;
    padding: 8px;
  }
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
            
             <a class="nav-link " aria-current="page" href="<?php echo base_url(); ?>home/index"> <span class="mx-3"><?=$this->session->userdata('customer_name')?></span> <i class="bi bi-person-square" style="font-size:2rem"></i>
            </a>
                                
                            </li>
          
         
        </ul>
        <i class="bi bi-list mobile-nav-toggle d-none"></i>
      </nav><!-- .navbar -->

    

    </div>
  </header><!-- End Header -->
  
 


  <main id="main" style="margin-top:10%;">

 <div class="d-flex justify-content-center align-items-center">
	<div class="card p-3 shadow" style="max-width: 1400px;">
	
		<div class="ml d-flex-justify-content-end mbl-btn">
		    
			    	<button class="btn-primary" onClick="location.href='<?php echo base_url(); ?>home/logout'"  type="button" role="tab" aria-controls="nav-contact" id="chk" aria-selected="false"><?php echo lang('logout'); ?></button>
			    	 <button onClick="location.href='<?php echo base_url(); ?>home/index'"  type="submit" class="btn-primary mx-3"><?php echo lang('home'); ?></button>
			</div>
		<nav>
			<div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
				<button class="Reser-css nav-link <?php if (!$this->session->flashdata('exception_error')) {echo 'active';}?>" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true"><?php echo lang('Subscriptions'); ?></button>
				<button class="Reser-css nav-link <?php if ($this->session->flashdata('exception_error')) {echo 'active';}?>" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><?php echo lang('profile'); ?></button>
			
			</div>
		</nav>
		<div class="tab-content p-3 border bg-light" id="nav-tabContent">
			<div class="tab-pane fade <?php if (!$this->session->flashdata('exception_error')) {echo 'active';}?> show" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
			     <?php
if ($this->session->flashdata('exception')) {

    echo '<section class="content-header"><div class="alert alert-success alert-dismissible">
    <p><i class="icon fa fa-check"></i>';
    echo $this->session->flashdata('exception');
    echo '</p></div></section>';
}
?>
				<p>
				   <table id="example" class="table table-striped nowrap" style="width:100%">
        <thead>
            <tr>
                <th><?php echo lang('sn'); ?></th>
                <th><?php echo lang('start_date'); ?></th>
                <th><?php echo lang('end_date'); ?></th>
                <th><?php echo lang('no_days'); ?></th>
                <th><?php echo lang('Priceweb'); ?></th>
                <th><?php echo lang('g_total'); ?></th>
                 <th><?php echo lang('special_requirement'); ?></th>
                 <th><?php echo lang('payment_method'); ?></th>
                  <th><?php echo lang('payment_status'); ?></th>
                  <th><?php echo lang('account_status'); ?></th>
                <th><?php echo lang('status'); ?></th>
                <th><?php echo lang('actions'); ?></th>
               
            </tr>
        </thead>
        <tbody>
            <?php foreach($reservation as $r){?>
    <tr id="row_<?=$r->id?>">
        <td><?=$r->id?></td>
        <td><?=date('d/m/Y', strtotime($r->start_date));?></td>
        <td><?=date('d/m/Y', strtotime($r->end_date));?></td>
        <td><?=$r->no_of_days?></td>
        <td><?=$r->price?></td>
        <td><?=$r->total?></td>
        <td style="white-space: normal;"><?=$r->special_requirement?></td>
        <td><?=$r->payment_method?></td>
        <td>
            <?php if($r->payment_status == 'Unpaid'){?>
                <button class="btn btn-warning btn-xs" disabled><?=$r->payment_status?></button> 
            <?php } elseif($r->payment_status == 'Failed'){?>
                <button class="btn btn-danger btn-xs" disabled><?=$r->payment_status?></button> 
            <?php } else{ ?>
                <button class="btn btn-success btn-xs" disabled><?=$r->payment_status?></button> 
            <?php }?>
        </td>
       <td>
           <?=$r->payment_status?>
            <!--<button id="freeze_btn_<?=$r->id?>" <?= ($r->payment_status != 'Paid')? 'disabled' : '';?> <?=($r->freeze_limit <= $r->freeze)? 'disabled' : '';?> class="btn btn-warning btn-xs freeze-btn" onclick="FreezeStatus($(this))" data-id="<?=$r->id?>">-->
            <!--    <?php echo ($r->freeze_status == 'freeze') ? 'freeze' : 'enabled'; ?>-->
            <!--</button>-->
        </td>

        <td><?=$r->status?></td>
        <td>
            <i class="bi bi-eye-fill primary" aria-hidden="true" data-bs-toggle="modal" data-bs-target="#reservationdetails_<?=$r->id?>"></i>
            <i class="bi bi-files primary" aria-hidden="true" data-bs-toggle="modal" data-bs-target="#reservationdocument_<?=$r->id?>"></i>
            <i class="bi bi-receipt primary" aria-hidden="true" data-bs-toggle="modal" data-bs-target="#reservationinvoice_<?=$r->id?>"></i>
            <?php if($r->status == 'pending'){?>
                <a href="<?php echo base_url() ?>Home/deletedetails/<?php echo $this->custom->encrypt_decrypt($r->id, 'encrypt'); ?>"> 
                    <i class="bi bi-x-square-fill primary" aria-hidden="true"></i>
                </a>
            <?php }?>
            
            
        </td>
    </tr>
<?php }?>

        </tbody>
    </table> 
				</p>
			</div>
			<div class="tab-pane fade <?php if ($this->session->flashdata('exception_error')) {echo 'active';}?> show" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
				<p> <form class="mt-3" method="post" action="<?=base_url();?>home/userhome">
                            <div class="row">
                               
                                    <h3 class="font-nameA"> <?php echo lang('account_info'); ?> </h3>
                                    
                                    <?php if ($this->session->flashdata('exception_update')) {

    echo '<section class="content-header"><div class="alert alert-success alert-dismissible"> 
    <p>';
    echo $this->session->flashdata('exception_update');
    echo '</p></div></section>';
}?>
<?php if ($this->session->flashdata('exception_not_update')) {

    echo '<section class="content-header"><div class="alert alert-danger alert-dismissible"> 
    <p>';
    echo $this->session->flashdata('exception_not_update');
    echo '</p></div></section>';
}?>

    <!-- Name -->
    <div class="col-md-6">
        <label for="inputname" class="form-label"><?php echo lang('Name'); ?><span class="required_star">*</span></label>
        <input type="text" class="form-control" name="name" id="inputname" value="<?= $customer->name ?>">
        <?php if (form_error('name')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('name'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- Surname -->
    <div class="col-md-6">
        <label for="inputsurname" class="form-label"><?php echo lang('Surname'); ?><span class="required_star">*</span></label>
        <input type="text" class="form-control" name="surname" id="inputsurname" value="<?= $customer->surname ?>">
        <?php if (form_error('surname')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('surname'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- National ID -->
    <div class="col-md-6 mt-2">
        <label for="inputnational_id" class="form-label"><?php echo lang('National ID'); ?><span class="required_star">*</span></label>
        <input type="text" class="form-control" name="national_id" id="inputnational_id" value="<?= $customer->national_id ?>">
        <?php if (form_error('national_id')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('national_id'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- Phone -->
    <div class="col-md-6 mt-2">
        <label for="inputphone" class="form-label"><?php echo lang('Phone'); ?></label>
        <input type="text" class="form-control" name="phone" id="inputphone" value="<?= $customer->phone ?>">
        <?php if (form_error('phone')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('phone'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- Email -->
    <div class="col-md-6 mt-2">
        <label for="inputemail" class="form-label"><?php echo lang('Email'); ?></label>
        <input type="email" class="form-control" autocomplete="off" name="email" id="inputemail" placeholder="Enter Email" value="<?= $customer->email ?>">
        <?php if (form_error('email')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('email'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- City -->
    <div class="col-md-6 mt-2">
        <label for="inputcity" class="form-label"><?php echo lang('City'); ?></label>
        <input type="text" class="form-control" name="city" id="inputcity" value="<?= $customer->city ?>">
        <?php if (form_error('city')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('city'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- State -->
    <div class="col-md-6 mt-2">
        <label for="inputstate" class="form-label"><?php echo lang('State'); ?></label>
        <input type="text" class="form-control" name="state" id="inputstate" value="<?= $customer->state ?>">
        <?php if (form_error('state')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('state'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- Country -->
    <div class="col-md-6 mt-2">
        <label for="inputcountry" class="form-label"><?php echo lang('Country'); ?></label>
        <input type="text" class="form-control" name="country" id="inputcountry" value="<?= $customer->country ?>">
        <?php if (form_error('country')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('country'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- Postal Code -->
    <div class="col-md-6 mt-2">
        <label for="inputpostal_code" class="form-label"><?php echo lang('Postal Code'); ?></label>
        <input type="text" class="form-control" name="postal_code" id="inputpostal_code" value="<?= $customer->postal_code ?>">
        <?php if (form_error('postal_code')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('postal_code'); ?></p>
            </div>
        <?php } ?>
    </div>
    
    <!-- Address -->
    <div class="col-md-12 mt-2">
        <label for="inputaddress" class="form-label"><?php echo lang('Address'); ?></label>
        <textarea class="form-control" name="address" id="inputaddress"><?= $customer->address ?></textarea>
        <?php if (form_error('address')) { ?>
            <div class="alert alert-error">
                <p><?php echo form_error('address'); ?></p>
            </div>
        <?php } ?>
    </div>



                                  
                 <div class="mb-3 mt-3 ">
                        <button type="submit" name="submit" value="submit" class="btn-primary"><i class="fa fa-user-circle"></i> <?php echo lang('save'); ?></button>
                </div>
              

                                   
                                </div>
                            
                        </form>
                        
                       <hr> 
                        <form class="mt-3" method="post" action="<?=base_url();?>home/userhome">
                            <div class="row">
                               
                                    <h3 class="font-nameA"><?php echo lang('Password_Update'); ?></h3>

                             
  
 
  <div class="col-6">
    <label for="inputconfirmpassword" class="form-label"><?php echo lang('old_password'); ?><span class="required_star">*</span></label>
    <input type="password" name="old_password" autocomplete="OFF" class="form-control" id="inputconfirmpassword" placeholder="Enter Old Password">
    <?php if (form_error('old_password')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('old_password'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-6">
    <label for="inputconfirmpassword" class="form-label"><?php echo lang('new_password'); ?><span class="required_star">*</span></label>
    <input type="password" name="password" autocomplete="OFF" class="form-control" id="inputconfirmpassword" placeholder="Enter New Password">
    <?php if (form_error('password')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('password'); ?></p>
                    </div>
                <?php } ?>
  </div>
                                  
                 <div class="mb-3 mt-3 ">
                                     <button type="submit" name="submit_password" value="submit_password" class="btn-primary"><i class="fa fa-user-circle"></i> <?php echo lang('update'); ?></button>
                                </div>
  
  <hr>                

                                   
                                </div>
                            
                        </form></p>
			</div>
			<div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
				<p><strong>This is some placeholder content the Contact tab's associated content.</strong>
					Clicking another tab will toggle the visibility of this one for the next.
					The tab JavaScript swaps classes to control the content visibility and styling. You can use it with
					tabs, pills, and any other <code>.nav</code>-powered navigation.</p>
			</div>
		</div>
	</div>
</div>





  </main><!-- End #main -->
 
   <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {

        // Language settings for English and Arabic
        var languageSettings = {
            english: {
                "sSearch": "Search:",
                "sLengthMenu": "Show _MENU_ entries",
                "sZeroRecords": "No matching records found",
                "sInfo": "Showing _START_ to _END_ of _TOTAL_ entries",
                "sInfoEmpty": "Showing 0 to 0 of 0 entries",
                "sInfoFiltered": "(filtered from _MAX_ total entries)",
                "oPaginate": {
                    "sFirst": "First",
                    "sLast": "Last",
                    "sNext": "Next",
                    "sPrevious": "Previous"
                }
            },
            arabic: {
                "sSearch": "بحث:",
                "sLengthMenu": "عرض _MENU_ مدخلات",
                "sZeroRecords": "لم يتم العثور على سجلات مطابقة",
                "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                "sInfoFiltered": "(تمت التصفية من _MAX_ إجمالي المدخلات)",
                "oPaginate": {
                    "sFirst": "الأول",
                    "sLast": "الأخير",
                    "sNext": "التالي",
                    "sPrevious": "السابق"
                }
            }
        };

        // Set the language dynamically based on the selected language (adjust this as per your PHP session or global settings)
        var selectedLanguage = "<?php echo $this->session->userdata('language'); ?>"; 

        // Initialize DataTable with language settings
        $('#example').DataTable({
            'language': languageSettings[selectedLanguage], // Apply the dynamic language settings
            'autoWidth': false,
            'ordering': true
        });
    });
</script>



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
  
  
  
    <!--modal form details-->
   <!-- Modal -->
   
   
   <!--modal form details end-->
  
    <!--modal form details-->
   <!-- Modal -->
    <?php foreach($reservation as $r){?>
<div class="modal fade" id="reservationdetails_<?=$r->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><?php echo lang('details'); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          
           <table class="table table-bordered table-hover" style="width:100%">
                                
                                  <tr>
                                    <td><?php echo lang('name'); ?></td>
                                    <td><?=$customer->name?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('email'); ?></td>
                                    <td><?=$customer->email?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('phone'); ?></td>
                                    <td><?=$customer->phone?></td>
                                  </tr>
                                  <tr>
                                  <td><?php echo lang('goods_name'); ?></td>
                                    <td><?php $good = resortGoodsName($r->goods_id);
                                    echo $good->good_name?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('goods_image'); ?></td>
                                    <td><?php $good = resortGoodsName($r->goods_id);?>
                                    <img src="<?php echo base_url(); ?>assets/POS/images/<?=$good->image?>" width="70" height="70">
                                    </td>
                                  </tr>
                                  <tr>
                                  <td><?php echo lang('category'); ?></td>
                                     <td><?php $cat = resortcategoryName($good->cat_id);
                                    echo $cat->cat_name?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('sub_category'); ?></td>
                                   <td><?php $subcat = resortsubcategoryName($good->sub_cat_id);
                                    echo $subcat->sub_cat_name?></td>
                                  </tr>
                                  <tr>
                                   <td><?php echo lang('Booking_DateTime'); ?></td>
                                    <td><?=date('d/m/Y h:i A', strtotime($r->created_at));?></td>
                                  </tr>
                                  <tr>
                                      <td><?php echo lang('Booking_Startdate'); ?></td>
                                    <td><?=date('d/m/Y', strtotime($r->start_date));?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('Booking_Enddate'); ?></td>
                                    <td><?=date('d/m/Y', strtotime($r->end_date));?></td>
                                  </tr>
                                  <tr>
                                 <td><?php echo lang('no_days'); ?></td>
                                    <td><?=$r->no_of_days?></td>
                                  </tr>
                                  <tr>
                                     <td><?php echo lang('Priceweb'); ?></td>
                                    <td><?=$r->price?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('g_total'); ?></td>
                                    <td><?=$r->total?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('special_requirement'); ?></td>
                                    <td><?=$r->special_requirement?></td>
                                  </tr>
                                 <?php $specifications = all_specification($r->goods_id);
                foreach($specifications as $s){?> 
                        <tr>
                        <td > <?=$s->specification_name?> </td>
                        <td >  <?=$s->specification_value?></td>
                        </tr>
                  <?php }?>
                                  
                                </table>
    
      </div>
     
    </div>
  </div>
</div>
<div class="modal fade" id="reservationdocument_<?=$r->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><?php echo lang('document'); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <?php  $reservations_file = reservation_image($r->id);
      $require = false;
      foreach($reservations_file as $file){?>   
    <div class="gallery">
  <a target="_blank" href="<?php echo base_url();?>assets/POS/images/upload/<?=$file->image?>">
    <img src="<?php echo base_url();?>assets/POS/images/upload/<?=$file->image?>" alt="no image" width="600" height="400">
  </a>
</div>
<?php 
$require = true;
}if($require != true){?>
<div style="text-align:center;">
  <h3>No Documents</h3>
</div>
<?php }?>

</div>
     
     
    </div>
  </div>
</div>
<!--invoice modal start-->
   <div class="modal fade" id="reservationinvoice_<?=$r->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><?php echo lang('invoice'); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
     
  <!--invoice code-->
            <div class="row">
   
        <div class="col-md-12 body-main">
         
               <div class="row">
                    <div class="col-md-4">
                        <img class="img" alt="Invoce Template" width="200" src="<?php echo base_url(); ?>assets/images/logo.png" />
                    </div>
                    <div class="col-md-8" style="text-align:right;">
                        
                        <p><?=$customer->name?></p>
                        <p><?=$customer->phone?></p>
                        <p><?=$customer->email?></p>
                    </div>
                </div>
                <br />
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h2><?php echo lang('invoice'); ?></h2>
                       <h4>#<?=date('m-d-y',strtotime($r->cur_date)).'-'.$r->id;?></h4>
                    </div>
                </div>
                <br />
                <div>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th><h5><?php echo lang('goods'); ?></h5></th>
                                <th ><h5><?php echo lang('no_of_days'); ?></h5></th>
                                <th><h5><?php echo lang('price'); ?></h5></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="col-md-6" style="border:none"><?=$good->good_name?>
                                <br><p style="color:gray; font-size:12px"><?php echo lang('from'); ?>-<?php echo lang('to'); ?></p>
                                <p style="font-size:14px; margin-top:-12px"><?=date('d/m/Y', strtotime($r->start_date));?> - <?=date('d/m/Y', strtotime($r->end_date));?></p>
                                </td>
                                
                               <td  class="col-md-4">3</td>
                                <td class="col-md-2"><i class="fas fa-rupee-sign" area-hidden="true"></i> <?=$r->price?> </td>
                            </tr>
                            
                                <tr>
                                <td class="col-md-9" style="border:none;"></td>
                                <td><?=lang('total')?>  </td>
                                <td><?=$r->total - $r->vat?></td>
                              
                            </tr>
                            <tr>
                                <td class="col-md-9" style="border:none"></td>
                                <td><?=lang('vat')?>  </td>
                                 <td><?=$r->vat?></td>
                            </tr>
                           
                            <tr style="color: #2a879e; font-size:15px">
                                <td style="border:none"><img src="<?php echo base_url();?><?=$r->qr_code?>" alt="Qr image" width="100" height="100" onerror="this.style.display='none';"></td>
                                <td><?php echo lang('g_total') ?></td>
                                <td><?=$r->g_total?></td>
                            </tr>
                            
                            
                            
                            
                        </tbody>
                    </table>
                </div>
                <div>
                   <div class="col-md-12 d-flex align-items-center">
    <p class="mb-0"><b><?php echo lang('date'); ?> :</b></p>
    <p class="mb-0 ms-2"><?= $r->cur_date ?></p>
</div>

        
            </div>
        </div>
    </div>
            
            <!--invoice code-->
</div>
     <div class="modal-footer">
          <button type="button"  class="btn btn-success" onclick="window.print()" ><?php echo lang('print'); ?></button>
          
          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('close'); ?></button>
          
        </div>
     
    </div>
  </div>
</div>
   
   <?php }?>
   
   <!--modal form details end-->
   
   <script>


// function FreezeStatus(button)
// {
    
    
//     // Handle the Freez$(document).ready(function () {
//     // Handle the Freeze/Enable button click
//         // var button = $(this);
//         var rowId = button.data("id"); // Get the ID of the row
//         var currentStatus = button.text().toLowerCase().trim(); // Trim to avoid whitespace issues

//         // Confirm with the user
//         var confirmMessage =
//             currentStatus === "freeze"
//                 ? "Are you sure you want to enable this item?"
//                 : "Are you sure you want to freeze this item?";
//         if (confirm(confirmMessage)) {
//             // Disable the button and change its text to "Processing"
//             button.prop("disabled", true).text("Processing...");

//             // Make an AJAX request to update the status on the server
//             $.ajax({
//                 url: '<?php echo base_url(); ?>Home/toggleFreezeStatus', // Replace with your actual endpoint
//                 method: 'POST',
//                 data: {
//                     id: rowId,
//                     status: currentStatus === "freeze" ? "enabled" : "freeze",
//                 },
//                 success: function (response) {
//                     try {
//                         response = JSON.parse(response); // Ensure response is parsed
//                     } catch (e) {
//                         alert("Invalid server response.");
//                         button.prop("disabled", false).text(currentStatus === "freeze" ? "Freeze" : "Enabled");
//                         return;
//                     }

//                     // On success, update the button and row status
//                     if (response.success) {
//                         if (currentStatus === "freeze") {
//                             button
//                                 .text("enabled")
//                                 .removeClass("freeze-btn")
//                                 .addClass("freeze-btn frozen");
//                         } else {
//                             button
//                                 .text("freeze")
//                                 .removeClass("freeze-btn frozen")
//                                 .addClass("freeze-btn");
//                         }
//                     } else {
//                         // Handle failure
//                         alert(response.message || "Failed to update status.");
//                         button.prop("disabled", false).text(currentStatus === "freeze" ? "Freeze" : "Enabled");
//                     }
//                 },
//                 error: function () {
//                     // Handle error
//                     alert("An error occurred while updating the status.");
//                     button.prop("disabled", false).text(currentStatus === "freeze" ? "Freeze" : "Enabled");
//                 },
//             });
//         }
//     ("click", function () {});

// }

   </script>
   
   <!--invoice modal ends-->


</body>

</html>