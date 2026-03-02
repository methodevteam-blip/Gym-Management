<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Reservation System</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- jQuery 3 -->
        <script src="<?php echo base_url();?>assets/bower_components/jquery/dist/jquery.min.js"></script>
        <!-- Bootstrap 3.3.7 -->
        <!-- Favicon -->
        <link rel="stylesheet" href="https://demo.imdadyrms.com/assets/POS/css/font_awesome_all.css">
        <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicon.png" type="image/x-icon">
        <!-- Favicon -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/login/bootstrap.min.css">
    
        <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/login/AdminLTE.min.css">
         <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/login/signin.css">
             <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/login/common.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.min.css">
        <!-- iCheck -->
     
        <!-- Favicon -->
        <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicon.ico" type="image/x-icon">
        <!-- Favicon -->
        <link rel="icon" href="<?php echo base_url(); ?>assets/images/favicon.ico" type="image/x-icon">
        
   
        <!-- Google Font -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <style type="text/css"> 
          
            .alert-danger
            {
                padding-top: 18px;
            }
        </style>
        <script>
            jQuery(document).ready(function($) {
                $(document).on('keydown', '.integerchk', function(e){ 
                    return (
                    keys == 8 ||
                        keys == 9 ||
                        keys == 13 ||
                        keys == 46 ||
                        keys == 110 ||
                        keys == 86 ||
                        keys == 190 ||
                        (keys >= 35 && keys <= 40) ||
                        (keys >= 48 && keys <= 57) ||
                        (keys >= 96 && keys <= 105));
                });

                $(document).on('keyup', '.integerchk', function(e){
                    var input = $(this).val();
                    var ponto = input.split('.').length;
                    var slash = input.split('-').length;
                    if (ponto > 2)
                        $(this).val(input.substr(0,(input.length)-1));
                    $(this).val(input.replace(/[^0-9]/,''));
                    if(slash > 2)
                        $(this).val(input.substr(0,(input.length)-1));
                    if (ponto ==2)
                        $(this).val(input.substr(0,(input.indexOf('.')+3)));
                    if(input == '.')
                        $(this).val("");

                });

            });
        </script>
    </head>
    <body style="overflow:hidden;">

       
 <div class="login-auth-page" style="text-align: -webkit-center; margin-top:80px;" >
  
        <div class="h-100 d-flex">

           

           
                <div class="col-12 col-sm-8 col-md-6 col-lg-4 px-xl-2 mx-auto">
                    <div class="login-box-body px-3">
                        
                        
                                                <?php echo form_open(base_url('Authentication/loginCheck')); ?>
                        <div>
                           <div class="login">
                <a href="#"><img src="<?php echo base_url(); ?>assets/images/logo.png"  ></a>
            </div>
                           
                        </div>
                        
                          <div style="margin-top:50px;">
         <?php
            if ($this->session->flashdata('exception_1')) {
                echo '<div class="alert alert-danger alert-dismissible fade show mt-5" role="alert"> 
               ';
                echo $this->session->flashdata('exception_1');
                echo '</div>';
            }
            ?>
    </div>
                        <div class="col-sm-12 mb-3">
                            <div class="form-group has-feedback">
                               
                                    <input type="text" class="form-control styleml" name="email_address" id="email_address" placeholder="<?php echo lang('email_address'); ?>" autocomplete="off">
                            </div>
                            
                        </div>
                        <?php if (form_error('email_address')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('email_address'); ?></p>
                    </div>
                <?php } ?>
                        <div class="col-sm-12 mb-3">
                            <div class="form-group has-feedback pass">
                                 <input type="password" name="password" id="password" class="form-control stylpass"  placeholder="<?php echo lang('password'); ?>" autocomplete="off">
                            </div>
                              <?php if (form_error('password')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('password'); ?></p>
                    </div>
                <?php } ?>
                        </div>

                        
                        <div class="col-sm-12">
                               <button type="submit" name="submit" value="submit" class="btn bg-blue-btn w-100"><?php echo lang('login'); ?></button>
                        </div>
                        
                      
                       <?php echo form_close(); ?>

                                            </div>
                </div>
            </div>
            
        </div>
        
   

    
    </body>
</html>
