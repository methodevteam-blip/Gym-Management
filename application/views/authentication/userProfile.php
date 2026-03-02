<style type="text/css">
    .user_detail_container{
        background-color: #fff;
        border-radius: 5px;
        color: #3c8dbc;
        padding: 25px 25px 25px 25px; 
        min-height: 362px;
    }

    .user_info_header{
        background-color: #3c8dbc;
        border-radius: 5px;
        color: white;
        padding: 5px 5px 5px 15px; 
        margin-top: 0px; 
    }  
    .box.box-primary {
        border-top-color: #ffffff;
        border: 1px solid #3c8dbc;
    }
    
    h1{
        color: black !important;
        font-size:24px !important;
        font-weight:bold;
    }
    
    
.counter{
    color: var(--main-color);
    background: var(--main-color);
    font-family: 'Mochiy Pop One', sans-serif;
    text-align: center;
    width: 200px;
    padding: 35px 15px 25px 5px;
    margin: 0 auto;
    box-shadow: 5px 5px 6px rgba(0,0,0,0.3);
    position: relative;
    z-index: 1;
}
.counter:before{
    content: '';
    background: #fff;
    width: 100%;
    height: 100%;
    border-radius: 0 0 0 80px;
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: -1;
}
.counter h3{
    font-size: 16px;
    font-weight: 500;
    line-height: 25px;
    text-transform: capitalize;
    margin: 0 0 11px;
}
.counter .counter-icon{
    font-size: 35px;
    line-height: 35px;
    margin: 0 auto 10px;
   
}
.counter .counter-value{
    font-size: 25px;
    font-weight: 700;
    letter-spacing: 1px;
    display: block;
}

.head
{
    color: #be0a0a !important;
}

.head1
{
    color:#1b891d !important;
}

.head2
{
 color: #2c5f7d !important;   
}
.head3
{
    color:#c18a33 !important;
}

.head4
{
    color:#653980 !important;
}

.head5
{
    color:#7C4F09 !important;
}
.counter.red{ --main-color: #be0a0a; }
.counter.green{ --main-color: #1b891d; }
.counter.blue{ --main-color: #2c5f7d; }
.counter.orange{ --main-color: #c18a33; }
.counter.purple{ --main-color: #653980; }
.counter.yellow{ --main-color: #7C4F09; }

@media screen and (max-width:990px){
    .counter{ margin-bottom: 40px; }
}   
</style>

<!-- Main content -->


<section class="content"> 
    <!-- general form elements -->
    <div class="box box-primary" style="padding: 50px;">
        
        

       <div class="container">
    <div class="row" >
       
       
         <div class="col-md-3 col-sm-6">
            <div class="counter red">
                <h4 class="head"><?php echo lang('subscription'); ?></h4>
               
                <span class="counter-value"><?php echo $count_reservation->count_reservation; ?></span>
            </div>
        </div>
         <div class="col-md-3 col-sm-6">
            <div class="counter green">
                <h4 class="head1"><?php echo lang('customers'); ?></h4>
               
                <span class="counter-value"><?php echo $count_customer->count_customer; ?></span>
            </div>
        </div>
         <div class="col-md-3 col-sm-6">
            <div class="counter blue">
                <h4 class="head2"><?php echo lang('c_r'); ?></h4>
               
                <span class="counter-value"><?php echo $count_reservationconfirmed->count_reservationconfirmed; ?></span>
            </div>
        </div>
        
         <div class="col-md-3 col-sm-6">
            <div class="counter orange">
                <h4 class="head3"><?php echo lang('p_r'); ?></h4>
               
                <span class="counter-value"><?php echo $count_reservationpending->count_reservationpending; ?></span>
            </div>
        </div>
        
        
      
       
    </div>
    <div class="row" style="margin-top:50px;;">
        
         <div class="col-md-3 col-sm-6" >
            <div class="counter yellow">
                <h3 class="head5"><?php echo lang('can_r'); ?></h3>
               
                <span class="counter-value"><?php echo $count_reservationcancel->count_reservationcancel; ?></span>
                
            </div>
        </div>
         <div class="col-md-3 col-sm-6" >
            <div class="counter purple">
                <h3 class="head4"> <?php echo lang('notifications'); ?></h3>
               
                <span class="counter-value"><?=count($notification)?></span>
                <a href="<?php echo base_url(); ?>reservation/notifications"><i class="fa fa-eye" style="color:#653980 !important"></i></a>
            </div>
        </div>
    </div>
    </div>
</section> 


 
<script>
  $(document).ready(function(){
    $('.counter-value').each(function(){
        $(this).prop('Counter',0).animate({
            Counter: $(this).text()
        },{
            duration: 3500,
            easing: 'swing',
            step: function (now){
                $(this).text(Math.ceil(now));
            }
        });
    });
});
</script>