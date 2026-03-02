<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Reservation system</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"> 
        <!-- jQuery 3 -->
        <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script> 
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- Select2 -->
        <script src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>
        <!-- Select2 -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.min.css">
        <!-- InputMask -->
        <script src="<?php echo base_url(); ?>assets/plugins/input-mask/jquery.inputmask.js"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/input-mask/jquery.inputmask.extensions.js"></script>
        <!-- iCheck -->
        <script src="<?php echo base_url(); ?>assets/plugins/iCheck/icheck.min.js"></script>
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/iCheck/all.css">
        <!-- Sweet alert -->
        <script src="<?php echo base_url(); ?>assets/bower_components/sweetalert2/dist/sweetalert.min.js"></script>
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/sweetalert2/dist/sweetalert.min.css">
        <!-- Include a polyfill for ES6 Promises (optional) for IE11 and Android browser -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/core-js/2.4.1/core.js"></script>

        <!-- Numpad -->
        <script src="<?php echo base_url(); ?>assets/bower_components/numpad/jquery.numpad.js"></script>
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/numpad/jquery.numpad.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/numpad/theme.css">
        <!--datepicker-->
        <!-- bootstrap datepicker -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/datepicker/datepicker.css">

        <!-- bootstrap datepicker -->
        <script src="<?php echo base_url(); ?>assets/bower_components/datepicker/bootstrap-datepicker.js"></script>

        <!-- Bootstrap 3.3.7 -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">
        <!-- Ionicons -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/Ionicons/css/ionicons.min.css"> 

        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/jquery.mCustomScrollbar.css">
        <!-- AdminLTE Skins. Choose a skin from the css/skins
             folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.css">
        <!-- iCheck -->
        <link href="<?php echo base_url(); ?>asset/plugins/iCheck/minimal/color-scheme.css" rel="stylesheet">
        <!-- Favicon -->
        <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicon.png" type="image/x-icon">
        <!-- Favicon -->
        <link rel="icon" href="<?php echo base_url(); ?>assets/images/favourite" type="image/x-icon">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/0.8.2/css/flag-icon.min.css">

       

        <!-- Theme style -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.css"> 

        <!-- Google Font -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
       
        <style type="text/css">
        

            .company_info{
                min-height: 41px;
                color: white !important;
                text-align: center;
                font-weight: bold;
            }
            
            
            .breadcrumb{
                padding: 0px 5px !important;
            }
            .btn-primary{
                background-color: #3c8dbc;
            }
            .form_question{
                font-size: 24px;
                color: #3c8dbc; 
                padding-top: 7px; 
            }
            .main-footer{
                padding: 10px !important;
            }
            .main-footer p{
                padding-top: 10px;
            }
            .left-sdide{
                float: left !important;
            }
            .navbar-nav > .user-menu > .dropdown-menu dropdown-menu-right{
                width: 50px;
            }
            .dropdown-menu{
                border: 1px solid #3c8dbc !important;
            }
            .loader{
                display: none;
            }
            #myModal .modal-title{text-align: left;}
            #register_details_body p{ text-align:left; margin:0px 0px 10px 0px;}
              @media screen {
  #printSection {
      display: none;
  }
}



.loader {
  border: 16px solid #f3f3f3;
  border-radius: 50%;
  border-top: 16px solid #3498db;
  width: 120px;
  height: 120px;
  -webkit-animation: spin 2s linear infinite; /* Safari */
  animation: spin 2s linear infinite;
}

.imgsize
{
    width:20px;
    height:20px;
}

.imgsvg
{
      width:24px;
    height:24px;
}

.imgpng
{
     width:60px;
    height:50px; 
    
}

.animate-charcter
{
   
   
  background-image: linear-gradient(
    -225deg,
    #231557 0%,
    #44107a 29%,
    #ff1361 67%,
    #fff800 100%
  );
  background-size: auto auto;
  background-clip: border-box;
  background-size: 200% auto;
  color: #fff;
  background-clip: text;
  text-fill-color: transparent;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: textclip 2s linear infinite;
 
   
   
}

.user-menu a:hover
{
    border:2px solid #7a4d96;
    border-radius:15px;
    background-color:#fff;
   
   
    
    

}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

#arrowAnim {
  width: 100vw;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.arrow {
  width: 5vw;
  height: 5vw;
  border: 2.5vw solid;
  border-color: black transparent transparent black;
  transform: rotate(-45deg);
}


.arrowSliding {
  position: absolute;
  -webkit-animation: slide 4s linear infinite; 
          animation: slide 4s linear infinite;
}

.delay1 {
  -webkit-animation-delay: 1s; 
    animation-delay: 1s;
}
.delay2 {
  -webkit-animation-delay: 2s; 
    animation-delay: 2s;
}
.delay3 {
  -webkit-animation-delay: 3s; 
    animation-delay: 3s;
}

@-webkit-keyframes slide {
    0% { opacity:0; transform: translateX(15vw); }  
   20% { opacity:1; transform: translateX(9vw); } 
   80% { opacity:1; transform: translateX(-9vw); }  
  100% { opacity:0; transform: translateX(-15vw); } 
}
@keyframes slide {
    0% { opacity:0; transform: translateX(15vw); }  
   20% { opacity:1; transform: translateX(9vw); } 
   80% { opacity:1; transform: translateX(-9vw); }  
  100% { opacity:0; transform: translateX(-15vw); } 
}
        </style>
        <script>
            jQuery(document).ready(function($) { 
                $('[data-mask]').inputmask()
                $('.select2').select2() 
                $(".delete").click(function(e){
                    e.preventDefault();
                    var linkURL = this.href;
                    warnBeforeRedirect(linkURL);
                });
                function warnBeforeRedirect(linkURL) {
                    swal({
                        title: "<?php echo lang('alert') ?>!",
                        text: "<?php echo lang('are_you_sure') ?>?",
                        cancelButtonText:'<?php echo lang('cancel'); ?>',
                        confirmButtonText:'<?php echo lang('ok'); ?>',
                        confirmButtonColor: '#3c8dbc',
                        showCancelButton: true
                    }, function() {
                        window.location.href = linkURL;
                    });
                }
                //iCheck for checkbox and radio inputs
                $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
                    checkboxClass: 'icheckbox_minimal-blue',
                    radioClass   : 'iradio_minimal-blue'
                })


                $(document).on('keydown', '.integerchk', function(e){ 
                     var keys = e.charCode || e.keyCode || 0;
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
        <script>  
            $(function () {

                //Date picker
                $('#date').datepicker({
                    format: 'yyyy-mm-dd',
                    autoclose: true
                });
                $('#dates2').datepicker({
                    format: 'yyyy-mm-dd',
                    autoclose: true
                });
                $('.customDatepicker').datepicker({
                    format: 'yyyy-mm-dd',
                    autoclose: true
                });
                $(".datepicker_months").datepicker({
                    format: 'yyyy-M',
                    autoclose: true,
                    viewMode: "months",
                    minViewMode: "months"
                });
            })

            var today = new Date();
            var dd = today.getDate();
            var mm = today.getMonth()+1; //January is 0!
            var yyyy = today.getFullYear();

            if(dd<10) {
                dd = '0'+dd
            } 

            if(mm<10) {
                mm = '0'+mm
            }  
            today = yyyy + '-' + mm + '-' + dd;
        </script>
    </head>

    <?php
    $uri = $this->uri->segment(2);
    ?>
    
    <!-- ADD THE CLASS sidebar-collapse TO HIDE THE SIDEBAR PRIOR TO LOADING THE SITE -->
    <body class="hold-transition skin-blue sidebar-mini <?php
    if ($uri == "POS" || $uri == "sales" ) {
        echo "sidebar-collapse";
    }
    ?>">
<div id="modal-loading" style="display: none;">
    <div class="blackbg"></div>
    <div class="loader"></div>
</div>
        <!--<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">-->
        <!-- Site wrapper -->
        <div class="wrapper">

    <header class="main-header">
        <!-- Logo -->
        <a href="#" class="logo mt-2" style="margin-top:5px;">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <span class="logo-mini"><img src="<?php echo base_url(); ?>assets/images/logo.png" width="50px" height="50px" ></span>
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg"><img src="<?php echo base_url(); ?>assets/images/logo.png" width="180px" height="50px" ></span>
                </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top">
            <!-- Sidebar toggle button-->
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span> 
            </a> 

            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.2/css/bootstrap-select.min.css">
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li class="nav-item dropdown as">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-user-circle" style="font-size:15px;"></i><?php echo $this->session->userdata('full_name'); ?>
                        </a>
                    </li>
                    
                    <li class="dropdown messages-menu open" style="width: 150px;padding-top: 12px;">
                        <?php $language = $this->session->userdata('language'); ?>
                        <form action="<?php echo base_url(); ?>Authentication/setlanguage" method="POST">
                            <select tabindex="2" class="form-control select2" name="language" style="width: 100%;" onchange='this.form.submit()'> 
                                <option data-content="<span class='flag-icon flag-icon-us'></span> English" value="english" 
                                    <?php if(isset($language) && $language == 'english') echo "selected"; ?>>
                                    <?php echo lang('English'); ?>
                                </option>
                                <option value="arabic"
                                    <?php if(isset($language) && $language == 'arabic') echo "selected"; ?>>
                                    <?php echo lang('Arabic'); ?>
                                </option> 
                            </select>
                        </form>
                    </li> 
                    
                    <!-- User Account -->
                    <li class="nav-item dropdown as">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-sign-out" style="font-size:20px;"></i>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" href="<?php echo base_url(); ?>Authentication/logOut">
                                <i class="fa fa-sign-out"></i> <?php echo lang('logout'); ?>
                            </a> 
                        </div>
                    </li>  
                </ul>
            </div>
        </nav>
    </header>

    <!-- Left side column. contains the sidebar -->
    <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
            <!-- Sidebar user panel --> 
              
                   
            <div id="left_menu_to_scroll">
                <!-- sidebar menu: style can be found in sidebar.less -->
                <ul class="sidebar-menu" data-widget="tree">
                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Authentication/userProfile">
                            <i class="fa fa-home"></i> <span><?php echo lang('home'); ?></span>
                        </a>
                    </li>
                    <?php }?>

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/category">
                            <i class="fa fa-list"></i> <span><?php echo lang('category'); ?></span>
                        </a>
                    </li>
                    <?php }?> 

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/subcategory">
                            <i class="fa fa-th-list"></i> <span><?php echo lang('sub_category'); ?></span>
                        </a>
                    </li>
                    <?php }?> 

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/goods">
                            <i class="fa fa-archive"></i> <span><?php echo lang('goods'); ?></span>
                        </a>
                    </li>
                    <?php }?> 

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/booking">
                            <i class="fa fa-calendar"></i> <span><?php echo lang('reservations'); ?></span>
                        </a>
                    </li>
                    <?php }?> 

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/students_discount">
                            <i class="fa fa-graduation-cap"></i> <span>Students Discount</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/notifications">
                            <i class="fa fa-bell"></i> <span><?php echo lang('notifications'); ?></span>
                        </a>
                    </li>
                    <?php }?>

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/reports">
                            <i class="fa fa-bar-chart"></i> <span><?php echo lang('reports'); ?></span>
                        </a>
                    </li>
                    <?php }?>

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/customers">
                            <i class="fa fa-users"></i> <span><?php echo lang('customers'); ?></span>
                        </a>
                    </li>
                    <?php }?> 

                    <?php if ($this->session->userdata('role') == "Admin"){ ?>
                    <li>
                        <a href="<?php echo base_url(); ?>Reservation/newSubscription">
                            <i class="fa fa-plus-circle"></i> <span><?php echo lang('new_subscription'); ?></span>
                        </a>
                    </li>
                    <?php }?> 
                </ul>
            </div>
        </section>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">  
        <!-- Main content -->
        <?php
        if (isset($main_content)) {
            echo $main_content;
        }
        ?> 
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">  
        <div class="row">
            <div class="col-md-12" style="text-align: center;">
                <strong>Powered by Imdady @ <?=date('Y')?></strong>
                <div class="hidden-lg">
                </div> 
            </div> 
        </div> 
    </footer> 
</div>


       
        <!-- Modal -->
     
            
      ]
        <!-- Bootstrap 3.3.7 -->
        <script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- SlimScroll -->
        <script src="<?php echo base_url(); ?>assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
        <!-- FastClick -->
        <script src="<?php echo base_url(); ?>assets/bower_components/fastclick/lib/fastclick.js"></script>
        <!-- AdminLTE App -->
        <script src="<?php echo base_url(); ?>assets/dist/js/adminlte.min.js"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="<?php echo base_url(); ?>assets/dist/js/demo.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/POS/js/jquery.cookie.js"></script>
        <!-- custom scrollbar plugin -->
        <script src="<?php echo base_url(); ?>assets/dist/js/jquery.mCustomScrollbar.concat.min.js"></script>
       
    </body>
</html>





<script type="text/javascript">
    jQuery("body").prepend('<div class="loader">Loading...</div>');
    jQuery(document).ready(function() {
        jQuery("#loader").remove();
    });
</script>