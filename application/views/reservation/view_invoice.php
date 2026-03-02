 
<style>
    .body-main {
        background: #ffffff;
        border-bottom: 15px solid ##2a879e;
        border-top: 15px solid ##2a879e;
        margin-top: 30px;
        margin-bottom: 30px;
        padding: 40px 30px !important;
        position: relative ;
        box-shadow: 0 1px 21px #2a879e;
        font-size:16px;
        
        
        
    }

    .main thead {
		background: ##2a879e;
        color: #fff;
		}
    .img{
        height: 100px;}
    h1{
       text-align: center;
    }
</style>


<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary">

              <div class="container">

<div class="page-header">
    <h1>Invoice Template  </h1>
</div>


<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3 body-main">
            <div class="col-md-12">
               <div class="row">
                    <div class="col-md-4">
                        <img class="img" alt="Invoce Template" width="200" src="<?php echo base_url(); ?>assets/images/logo.png" />
                    </div>
                    <div class="col-md-8 text-right">
                        
                        <p>Abu bakar</p>
                        <p>1800-234-124</p>
                        <p>example@gmail.com</p>
                    </div>
                </div>
                <br />
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h2>INVOICE</h2>
                       
                    </div>
                </div>
                <br />
                <div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th><h5><?php echo lang('goods'); ?></h5></th>
                                <th><h5><?php echo lang('price'); ?></h5></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="col-md-9">A113 Studio in Riyadh</td>
                                <td class="col-md-3"><i class="fas fa-rupee-sign" area-hidden="true"></i> 550 </td>
                            </tr>
                           
                            <tr>
                                <td class="text-right">
                                <p>
                                    <strong><?php echo lang('vat')?>:</strong>
                                </p>
                                <p>
                                    <strong><?php echo lang('total') ?>: </strong>
                                </p>
							   
							    </td>
                                <td>
                                <p>
                                    <strong><i class="fas fa-rupee-sign" area-hidden="true"></i> 500 </strong>
                                </p>
                                <p>
                                    <strong><i class="fas fa-rupee-sign" area-hidden="true"></i>1050 </strong>
                                </p>
							   
							    </td>
                            </tr>
                            <tr style="color: #F81D2D;">
                                <td class="text-right"><h4><strong><?php echo lang('total') ?>:</strong></h4></td>
                                <td class="text-left"><h4><strong><i class="fas fa-rupee-sign" area-hidden="true"></i> 1050 </strong></h4></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div>
                    <div class="col-md-12">
                        <p><b>Date :</b> 6 June 2023</p>
                      
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

                
            </div>
        </div>
    </div>
</section>
