<style type="text/css">
    .top-left-header{
        margin-top: 0px !important;
    }
     .switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}
.hide{
    display:none !important;
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #8357a4 ;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
    table, th, td {
  border:1px solid black;
  padding:5px;
}

.btn-dangers
{
    color: #fff;
    background-color: #d9534f !important;
    border-color: #d43f3a !important;
}
.btn-dangers:hover
{
    color:#fff;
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
   

</style>
<div class="upd" style="display:none;background-color:green;color:white;margin:20px;padding:20px;">Updated Successfully</div>
<section class="content-header">
    <div class="row">
        <div class="col-md-6">
            <h2 class="top-left-header"><?php echo lang('subscription'); ?> </h2>
        </div>
        
    </div>
</section>


<section class="content-header">
   
    <div class="row">
        <?php echo form_open(base_url() . 'Reservation/booking') ?>
        <div class="col-md-2">
            
            <div class="form-group">
                <input tabindex="1" type="date" id="" name="startDate"  class="form-control" placeholder="<?php echo lang('start_date'); ?>" value="<?php echo set_value('startDate'); ?>">
            </div>
        </div>
        <div class="col-md-2">

            <div class="form-group">
                <input tabindex="2" type="date" id="endMonth" name="endDate"  class="form-control" placeholder="<?php echo lang('end_date'); ?>" value="<?php echo set_value('endDate'); ?>">
            </div>
        </div>
        <div class="col-md-2">

            <div class="form-group">
                 <select tabindex="2" class="form-control select2" name="status" style="width: 100%;">
                                    <option value=""> <?php echo lang('select_status'); ?></option>
                                    <option value="Pending"> <?php echo lang('pending'); ?></option>
                                    <option value="Confirmed"><?php echo lang('confirmed'); ?></option>
                                    <option value="Cancel"><?php echo lang('cancel'); ?></option>
                                </select></div>
        </div>
        <div class="col-md-1">
            <div class="form-group">
                <button type="submit" name="submit" value="submit" class="btn btn-block btn-primary pull-left"><?php echo lang('submit'); ?></button>
            </div>
        </div>
        
        <div class="col-md-1">
            <?php echo form_open(base_url() . 'Reservation/booking') ?>
            <div class="form-group">
                <button type="submit" name="reset" value="reset" class="btn btn-block btn-primary pull-left"> <?php echo lang('Reset'); ?></button>
            </div>
            <?php echo form_close(); ?>
        </div>
        <div class="hidden-lg">
            <div class="clearfix"></div>
        </div> 
    </div>
    <?php echo form_close(); ?>
</section>
<?php
if ($this->session->flashdata('exception')) {

    echo '<section class="content-header"><div class="alert alert-success alert-dismissible"> 
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <p><i class="icon fa fa-check"></i>';
    echo $this->session->flashdata('exception');
    echo '</p></div></section>';
}
?>
 <section class="content-header error" style="display:none"><div class="alert alert-success alert-dismissible"> 
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <p><i class="icon fa fa-check"></i><span id="error"></span></p></div></section>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary">
                <!-- /.box-header -->
               
                <div class="box-body table-responsive">
                    <table id="datatable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%"><?php echo lang('sn'); ?></th>
                                <th><?php echo lang('date'); ?></th>
                                <th><?php echo lang('name'); ?></th>
                                <th><?php echo lang('phone'); ?></th>
                                <th><?php echo lang('start_date'); ?></th>
                                <th><?php echo lang('end_date'); ?></th>
                                <th><?php echo lang('remaining_days'); ?></th>
                                <th><?php echo lang('amount'); ?></th>
                                <th><?php echo lang('paid_amount'); ?></th>
                                <th><?php echo lang('due_amount'); ?></th>
                                <th><?php echo lang('payment_method'); ?></th>
                                <th><?php echo lang('payment_status'); ?></th>
                                <th><?php echo lang('status'); ?></th>
                                <th><?php echo lang('account_status'); ?></th>
                                <th style="width: 10%"><?php echo lang('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($records as $key=> $record){$key++?>
                          <tr>
                            <td><?=$key?></td>
                            <td><?=date('d/m/Y h:i A', strtotime($record->created_at));?></td>
                            <td><?=$record->name?></td>
                            <td><?=$record->phone?></td>
                            <td><?=date('d/m/Y', strtotime($record->start_date));?></td>
                            <td><?=date('d/m/Y', strtotime($record->end_date));?></td>
                            <td>
                                <?php
                                if($record->status == 'Confirmed'){
                                if($record->freeze_status != 'freeze'){
                                $currentDate = new DateTime();
                                $endDate = new DateTime($record->end_date);
                                $interval = $currentDate->diff($endDate);
                                if ($endDate >= $currentDate) {
                                   echo 'You have ' . $interval->days . ' day(s) remaining.';
                                } else {
                                    echo 'Your subscription has expired.';
                                }}else{
                                    echo 'Your account is frozen as of ' . date('d M, Y', strtotime($record->freeze_date)) . '.';
                                }}else{
                                   echo $record->status;
                                }
                                ?>
                            </td>
                            <td><?=$record->total?></td>
                            <td><?=$record->paid?></td>
                            <td><?=$record->total - $record->paid?></td>
                            <td><?=$record->payment_method?></td>
                             <td>
                           <?php if($record->payment_status == 'Unpaid'){?>
                            <button type="button" class="btn btn-xs btn-warning"  onclick="pay_status('<?= $record->id ?>', 'Unpaid', <?= $record->price - $record->paid ?>)"  id="pay_status<?=$record->id?>" value="Paid" data-toggle="modal" data-target="#paymentModal" >  <?php echo lang('unpaid'); ?> </button> 
                           <?php }elseif($record->payment_status == 'Failed'){?>
                            <button type="button" class="btn btn-xs btn-dangers" id="pay_status<?=$record->id?>" value="Failed">  <?php echo lang('failed'); ?> </button> 
                           <?php }elseif($record->payment_status == 'Due'){?>
                            <button type="button" class="btn btn-xs btn-dangers" id="pay_status<?=$record->id?>"  onclick="pay_status('<?= $record->id ?>', 'Due', <?= $record->price - $record->paid ?>)"  id="pay_status<?=$record->id?>" value="Due" data-toggle="modal" data-target="#paymentModal">  <?php echo lang('due'); ?> </button> 
                           <?php }else{?>
                           <button type="button" class="btn btn-xs btn-success"  >  <?php echo lang('paid'); ?> </button>
                           <?php }?>
                           </td>
                            <td>
                               <select tabindex="2" class="form-control" id="status_<?=$record->id?>" name="status" onchange="myStatus('<?=$record->id?>')" style="width: 100%;">
                                    <option value="Pending" <?php if($record->status == 'Pending'){ echo 'selected';}?> <?php if($record->status == 'Confirmed'){ echo 'disabled';}?>> <?php echo lang('pending'); ?></option>
                                    <option value="Confirmed" <?php if($record->status == 'Confirmed'){ echo 'selected';}?>> <?php echo lang('confirmed'); ?></option>
                                    <option value="Cancel" <?php if($record->status == 'Cancel'){ echo 'selected';}?>> <?php echo lang('cancel'); ?></option>
                                </select>
                            </td>

            <td <?=($record->freeze_status == 'freeze') ? 'title="'.date('d/M/Y', strtotime($record->freeze_date)).'"' : '';?> >
                        <button id="freeze_btn_<?=$record->id?>" <?= ($record->payment_status != 'Paid')? 'disabled' : '';?> <?=($record->freeze_limit <= $record->freeze)? 'disabled' : '';?> class="btn btn-warning btn-xs freeze-btn" onclick="FreezeStatus($(this))" data-id="<?=$record->id?>">
                            <?=($record->freeze_status == 'freeze') ? 'freeze' : 'enabled'; ?>
                        </button>
        </td>

                                                        <td>
                    <i class="fa fa-eye primary" title="View Details" style="margin-left:5px;" data-toggle="modal" data-target="#details_<?=$record->id?>"></i>
                    <i class="fa fa-upload primary" title="Upload File" style="margin-left:5px;" data-toggle="modal" data-target="#upload_<?=$record->id?>"></i>
                    <i class="fa fa-envelope primary" title="Send Email" style="margin-left:5px;" data-toggle="modal" data-target="#sendemail_<?=$record->id?>"></i>
                    <i class="fa fa-file primary" title="Invoice" style="margin-left:5px;" data-toggle="modal" onclick="vatPercentage('<?=$record->id?>')" data-target="#invoice_<?=$record->id?>"></i>
                    <a href="<?= base_url('Reservation/deleteSubscription/'.$record->id) ?>" onclick="return confirm('Are you sure you want to delete?')">
                        <i class="fa fa-trash primary" style="margin-left:5px;"></i>
                    </a>

                </td>

                          </tr>
                            <?php }?>
                        </tbody>
                    </table>
                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>
</section>
<?php foreach($records as $record){?>
<!--details modal-->
<div class="modal fade" id="details_<?=$record->id?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><?= lang('details'); ?></h4>
        </div>
        <div class="modal-body">
          <table class="table table-bordered table-hover" style="width:100%">
                                
                                  <tr>
                                    <td><?php echo lang('name'); ?></td>
                                    <td><?=$record->name?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('email'); ?></td>
                                    <td><?=$record->email?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('phone'); ?></td>
                                    <td><?=$record->phone?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('goods_name'); ?></td>
                                    <td><?php $good = resortGoodsName($record->goods_id);
                                    echo $good->good_name?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('goods_image'); ?></td>
                                    <td><?php $good = resortGoodsName($record->goods_id);?>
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
                                    <td><?=date('d/m/Y h:i A', strtotime($record->created_at));?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('Booking_Startdate'); ?></td>
                                    <td><?=date('d/m/Y', strtotime($record->start_date));?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('Booking_Enddate'); ?></td>
                                    <td><?=date('d/m/Y', strtotime($record->end_date));?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('no_days'); ?></td>
                                    <td><?=$record->no_of_days?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('amount'); ?></td>
                                    <td><?=$record->price?></td>
                                  </tr>
                                 
                                  <tr>
                                    <td><?php echo lang('paid_amount'); ?></td>
                                    <td><?=$record->paid?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('due_amount'); ?></td>
                                    <td><?=$record->price - $record->paid?></td>
                                  </tr>
                                  <tr>
                                    <td><?php echo lang('g_total'); ?></td>
                                    <td><?=$record->total?></td>
                                  </tr>
                                  <?php  $partialPayments = partialPayments($record->id);
                                  if($partialPayments){?>
                                   <tr>
                                    <td><?php echo lang('partial_payments'); ?></td>
                                    <td>
                                        <?=$record->price?>
                                        <table class="table table-bordered mt-2">
                                            <thead>
                                                <tr>
                                                    <th>Amount</th>
                                                    <th>Payment Method</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                foreach ($partialPayments as $payment) { ?>
                                                    <tr>
                                                        <td><?php echo $payment->paid_amount; ?></td>
                                                        <td><?php echo $payment->payment_method; ?></td>
                                                        <td><?php echo date('d/M/Y h:i:s A', strtotime($payment->payment_date)); ?></td>

                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                    <?php }?>
                                  <tr>
                                    <td><?php echo lang('special_requirement'); ?></td>
                                    <td><?=$record->special_requirement?></td>
                                  </tr>
                                  <?php $specifications = all_specification($record->goods_id);
                                    foreach($specifications as $s){?> 
                                            <tr>
                                            <td> <?=$s->specification_name?> </td>
                                            <td>  <?=$s->specification_value?></td>
                                            </tr>
                                    <?php }?>
                                    
                                    <tr>
                                        <td><?php echo lang('account_status'); ?></td>
                                        <td><?= ($record->freeze_status == 'freeze') ? 'Freeze' : 'Enabled'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><?php echo lang('freeze_date_time'); ?></td>
                                        <td><?= $record->freeze_date . ' / ' . $record->enable_date; ?></td>
                                    </tr>
                                    <tr>
                                        <td><?php echo lang('freeze_days'); ?></td>
                                        <td>
                                            <?php
                                            // Define freeze_date and enable_date
                                            $freeze_date = new DateTime($record->freeze_date);
                                            $enable_date = $record->enable_date ? new DateTime($record->enable_date) : new DateTime();
                                    
                                            // Calculate the difference in days
                                            $interval = $freeze_date->diff($enable_date);
                                            echo $interval->days . ' days';
                                            ?>
                                        </td>
                                    </tr>

                                  
                                </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('close_new'); ?></button>
        </div>
      </div>
      
    </div>
  </div>
  
  
  <!-- Modal email -->
  <div class="modal fade" id="sendemail_<?=$record->id?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><?php echo lang('send_email'); ?></h4>
        </div>
        <form action="<?=base_url();?>/Reservation/Send_Email_Customer" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row">
               <div class="col-md-12">
    <label for="inputname" class="form-label" style="margin-top:20px;"><?php echo lang('to'); ?><span class="required_star">*</span></label>
    <input type="email" class="form-control" autocomplete="off" name="mail_to" id="inputname" readonly required value="<?=$record->email?>">
    </div>
    <div class="col-md-12">
    <label for="inputname" class="form-label" style="margin-top:20px;"><?php echo lang('subject'); ?><span class="required_star">*</span></label>
    <input type="text" class="form-control" autocomplete="off" name="subject" required>
    </div>
    <div class="col-md-12">
    <label for="inputname" class="form-label" style="margin-top:20px;"><?php echo lang('attachments'); ?></label>
    <input type="file" class="form-control" autocomplete="off" name="attachment[]" multiple="multiple" id="inputname">
    </div>
    <div class="col-md-12">
    <label for="inputname" class="form-label"  style="margin-top:20px;"><?php echo lang('compose'); ?><span class="required_star">*</span></label>
    <textarea class="form-control" autocomplete="off" name="compose_email" id="inputname" required style="height: 200px"></textarea>
    </div>
          </div>
        </div>
        <div class="modal-footer">
              <button type="submit" name="submit" class="btn btn-primary" value="submit"> <?php echo lang('send'); ?></button>
          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('close_new'); ?></button>
          
        </div>
        </form>
      </div>
      
    </div>
  </div>
  
  <!--upload document Modal-->
  <div class="modal fade" id="upload_<?=$record->id?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
          <form action="<?=base_url();?>/Reservation/upload_multi_file" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><?php echo lang('upload_document'); ?></h4>
          <input type="hidden" value="<?=$record->id?>" name="reser_id"/>
        </div>
        <div class="modal-body">
          <div class="row">
              <div class="col">
                  <input type="file" name="filefield[]" multiple="multiple" class="form-control">
              </div>
          </div>
        </div>
        <div class="modal-footer">
              <button type="submit" name="submit" class="btn btn-primary" value="submit"><?php echo lang('submit'); ?></button>
          <button type="button" class="btn btn-default" data-dismiss="modal"> <?php echo lang('close_new'); ?></button>
          
        </div>
        </form>
      </div>
      
    </div>
  </div>
  
  <!-- Modal email -->
  <div class="modal fade" id="invoice_<?=$record->id?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"> <?php echo lang('create_edit_invoice'); ?></h4>
        </div>
        <form action="<?=base_url();?>/Reservation/Updated_Customer_Invoice" method="post">
        <div class="modal-body">
             <div class="row">
                        <div class="col-md-4">
                            <div class="form-group radio_button_problem">
                                <label><?php echo lang('tax_gym'); ?> </label>   
                                <div class="radio">
                                    <label> 
                                        <input tabindex="5" type="radio" name="tax" onclick="noTax('<?=$record->id?>')" id="tax_<?=$record->id?>" value="no" 
                                       <?php
                                        if ($record->tax == "no") {
                                            echo "checked";
                                        };
                                        ?>
                                        ><?php echo lang('no'); ?> </label>
                                    <label>

                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 

                                        <input tabindex="6" type="radio" name="tax" onclick="noTax('<?=$record->id?>')" id="tax_<?=$record->id?>" value="yes" 
                                        <?php
                                        if ($record->tax == "yes") {
                                            echo "checked";
                                        };
                                        ?>
                                        ><?php echo lang('yes'); ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                         <div class="col-md-4 hide_<?=$record->id?>" style="display:<?php if($record->tax == 'no'){ echo 'none';}else{ echo 'block';}?>">

                                <div class="form-group">
                                    <label><?php echo lang('tax_method'); ?> </label>
                                    <select tabindex="1" id="tax_method_<?=$record->id?>" onchange="vatPercentage('<?=$record->id?>')" name="tax_method"  class="form-control">
                                        <option value="inclusive"  <?php if($record->tax_method == 'inclusive'){ echo "selected"; }?>><?php echo lang('inclusive'); ?></option>
                                        <!--<option value="exclusive" <?php //if($record->tax_method == 'exclusive'){ echo "selected"; }?>><?php //echo lang('exclusive'); ?></option>-->
                                          
                                       
                                        </select>
                                </div>
                            </div>
                        
                        
                         <div class="col-md-4 hide_<?=$record->id?>" style="display:<?php if($record->tax == 'no'){ echo 'none';}else{ echo 'block';}?>">

                            <div class="form-group">
                                <label><?php echo lang('percentage'); ?> </label>
                                <input tabindex="1" type="number" name="percentage" onkeyup="vatPercentage('<?=$record->id?>')" id="percentage_<?=$record->id?>" class="form-control" value="<?=$record->percentage?>" >
                                <input type="hidden" id="price_<?=$record->id?>" value="<?=$record->total?>" />
                                <input type="hidden" class="vat_<?=$record->id?>" name="vat" value="0" />
                                <input type="hidden" class="total_<?=$record->id?>" name="total" value="<?=$record->total?>" />
                                <input type="hidden" class="gtotal_<?=$record->id?>" name="g_total" value="<?=$record->total?>" />
                                <input type="hidden" name="id" value="<?=$record->id?>" />
                            </div>
                        </div>
                        
                        </div>
            
            <!--invoice code-->
            <div class="row">
   
        <div class="col-md-10 col-md-offset-1 body-main">
            <div class="col-md-12">
               <div class="row">
                    <div class="col-md-4">
                        <img class="img" alt="Invoce Template" width="200" src="<?php echo base_url(); ?>assets/images/logo.png" />
                    </div>
                    <div class="col-md-8 text-right">
                        
                        <p><?=$record->name?></p>
                        <p><?=$record->phone?></p>
                        <p><?=$record->email?></p>
                    </div>
                </div>
                <br />
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h2><?php echo lang('invoice'); ?></h2>
                        <?php if($record->cur_date){?>
                         <h4>#<?=date('m-d-y').'-'.$record->id;?></h4>
                         <?php }else{?>
                         <h4>#<?=date('m-d-y',strtotime($record->cur_date)).'-'.$record->id;?></h4>
                         <?php }?>
                       
                    </div>
                </div>
                <br />
                <div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th><h5><?php echo lang('goods_name'); ?></h5></th>
                                <th ><h5><?php echo lang('no_days'); ?></h5></th>
                                <th><h5><?php echo lang('Priceweb'); ?></h5></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="col-md-6" style="border:none"><?php $subcat = resortsubcategoryName($good->sub_cat_id);
                                    echo $subcat->sub_cat_name?>
                                <br><p style="color:gray; font-size:12px"><?php echo lang('from'); ?>-<?php echo lang('to'); ?></p>
                                <p style="font-size:14px; margin-top:-12px"><?=date('d/m/Y', strtotime($record->start_date));?> - <?=date('d/m/Y', strtotime($record->end_date));?></p>
                                </td>
                                
                               <td  class="col-md-4"><?=$record->no_of_days?></td>
                                <td class="col-md-2"><i class="fas fa-rupee-sign" area-hidden="true"></i> <?=$record->price?> </td>
                            </tr>
                            
                                <tr>
                                    <td class="col-md-9" style="border:none">
                                <?php  $partialPayments = partialPayments($record->id);
                                  if($partialPayments){?>
                                    
                                        <?php echo lang('partial_payments'); ?>
                                        <table class="table table-bordered mt-2">
                                            <tbody>
                                                <?php 
                                                foreach ($partialPayments as $payment) { ?>
                                                    <tr>
                                                        <td><?php echo $payment->paid_amount; ?></td>
                                                        <td><?php echo $payment->payment_method; ?></td>
                                                        <td><?php echo date('d/M/Y h:i:s A', strtotime($payment->payment_date)); ?></td>

                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                   
                                    <?php }?>
                                     </td>
                                <td><?=lang('paid_amount')?>  </td>
                                <td ><?=$record->paid?></td>
                              
                            </tr>
                             <tr>
                                <td class="col-md-9" style="border:none"></td>
                                <td><?=lang('due_amount')?>  </td>
                                <td><?=$record->price - $record->paid?></td>
                            </tr>
                            <tr>
                                <td class="col-md-9" style="border:none"></td>
                                <td><?=lang('total')?>  </td>
                                <td id="total_<?=$record->id?>" ><?=$record->total?></td>
                            </tr>
                            <tr>
                                <td class="col-md-9" style="border:none"></td>
                                <td><?=lang('vat')?>  </td>
                                 <td id="vat_<?=$record->id?>">0.00</td>
                            </tr>
                           
                            <tr style="color: #2a879e; font-size:15px">
                                <td style="border:none"><img src="<?php echo base_url();?><?=$record->qr_code?>" alt="Qr image" width="100" height="100" onerror="this.style.display='none';"></td>
                                <td><?php echo lang('g_total') ?></td>
                                <td id="gtotal_<?=$record->id?>"><?=$record->total?></td>
                            </tr>
                            
                            
                            
                            
                        </tbody>
                    </table>
                </div>
                <div>
                   
                 
<div class="col-md-12 d-flex align-items-center">
    <p class="mb-0"><b><?php echo lang('date'); ?> :</b></p>
    <p class="mb-0 ms-2"><?=date('d M Y')?></p>
</div>
                       
                   
                </div>
            </div>
        </div>
    </div>
            
            <!--invoice code-->
        </div>
        <div class="modal-footer">
          <!--<button type="button"  class="btn btn-success" onclick="window.print()" >Print</button>-->
          <button type="submit" name="submit" class="btn btn-primary" value="submit"> <?php echo lang('save'); ?></button>
          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('close_new'); ?></button>
          
        </div>
        </form>
      </div>
      
    </div>
  </div>
<?php }?>
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="paymentModalLabel">Update Payment Status</h4>
            </div>
            <div class="modal-body">
                <form id="paymentForm">
                    <input type="hidden" id="recordId" name="recordId" value="">
                    <input type="hidden" id="dueAmount" name="dueAmount" value="">
                     <p><strong>Due Amount:</strong> <span id="dueAmountDisplay"></span></p>

                    <div class="form-group">
                        <label for="paymentMethod">Payment Method</label>
                        <select id="paymentMethod" name="paymentMethod" class="form-control" required onchange="handlePaymentMethodChange()">
                            <option value="cash" selected><?php echo lang('cash'); ?></option>
                            <option value="mada"><?php echo lang('mada'); ?></option>
                            <option value="visa"><?php echo lang('visa'); ?></option>
                            <option value="master_card"><?php echo lang('master_card'); ?></option>
                            <option value="Tabby"><?php echo lang('Tabby'); ?></option>
                            <option value="Tamara"><?php echo lang('Tamara'); ?></option>
                            <option value="apple_pay" class="apple_pay_option" style="display: none;"><?php echo lang('apple_pay'); ?></option>
                        </select>
                    </div>
                    
                    <div id="tabby-installments" class="installments-container" style="display: none;">
                         <div id="TabbyPromo"></div>
                    </div>

                    <div class="form-group">
                        <label for="paidAmount">Paid Amount</label>
                        <input type="number" id="paidAmount" name="paidAmount" class="form-control" required>
                        <small class="text-danger" id="amountError" style="display: none;">Paid amount cannot exceed the due amount.</small>
                    </div>

                    <p>Are you sure you want to update the payment status to <strong id="paymentStatus"></strong>?</p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="validateAndSubmitPayment()">Confirm</button>
            </div>
        </div>
    </div>
</div>


</div>

<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script> 
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/paginate/jquery.dataTables.min.css">
<!--<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">-->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
<script src="https://checkout.tabby.ai/tabby-promo.js"></script>

<script>
    $('#paymentModal').on('hidden.bs.modal', function () {
        // Reset the form fields
        $(this).find('form').trigger('reset');
        
        // Hide any error messages
        $('#amountError').hide();
        
        // Clear the TabbyPromo container if needed
        $('#tabby-installments').css('display', 'none');
        
        // Optionally clear any text elements
        $('#paymentStatus').text('');
        $('#dueAmountDisplay').text('');
    });
</script>


<script>
    var jqry = $.noConflict();
    jqry(document).ready(function () {

        // Title for the exported files
        var TITLE = "<?php echo lang('subscription'); ?> " + today;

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

        // Get selected language from PHP session
        var selectedLanguage = "<?php echo $this->session->userdata('language'); ?>";

        // Initialize DataTable with export buttons and language settings
        jqry('#datatable').DataTable({
            'autoWidth': false,
            'ordering': true,
            'language': languageSettings[selectedLanguage],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'print',
                    title: TITLE,
                    footer: true
                },
                {
                    extend: 'excelHtml5',
                    title: TITLE,
                    footer: true
                },
                {
                    extend: 'pdfHtml5',
                    title: TITLE,
                    footer: true
                }
            ]
        });
    });
</script>



<script>

    
function myStatus(id) {
  var status = $("#status_"+id).val();
  var base_url = '<?php echo base_url();?>';
  $.ajax({
		url:base_url+"Reservation/change_order_status_by_ajax",
		method:"POST",
		data:{
			id : id,
			status : status,
// 			csrf_test_name: $.cookie('csrf_cookie_name')
		},
		success:function(response) {
            $('#error').html('status updated successfully');
            $('.error').css('display','block');
            if (status === "Confirmed") {
                $("#status_" + id + " option[value='Pending']").attr("disabled", true);
            }
		},
	});
}
function noTax(id) {
   var isCheck = $('#tax_'+id+':checked').val();
   if(isCheck == 'yes'){
       $('.hide_'+id).css('display','block');
   }else{
       $('.hide_'+id).css('display','none');
       var percentage = $('#percentage_'+id).val(0);
   }
   vatPercentage(id);
}
function vatPercentage(id){
    var isCheck = $('#tax_'+id+':checked').val();
    var taxMethod = $('#tax_method_'+id).val();
    var percentage = $('#percentage_'+id).val();
    if($.trim(percentage) == "" || $.isNumeric(percentage) == false){
                percentage=0;
            }
    var price = $('#price_'+id).val();
    if(taxMethod == 'inclusive'){
        var inclusive_vat = parseFloat($.trim(percentage))+100;
        var vat = parseFloat($.trim(price))/parseFloat($.trim(inclusive_vat))*parseFloat($.trim(percentage));
        var vatprice = parseFloat($.trim(price))-parseFloat($.trim(vat));
        var g_total = parseFloat($.trim(vatprice))+parseFloat($.trim(vat));
    }else{
        var vat=parseFloat($.trim(price))/100*parseFloat($.trim(percentage));
        var vatprice = parseFloat($.trim(price));
        var g_total = parseFloat($.trim(vatprice))+parseFloat($.trim(vat));
    }
    $('#vat_'+id).html(vat.toFixed(2));
    $('#total_'+id).html(vatprice.toFixed(2));
    $('#gtotal_'+id).html(g_total.toFixed(2));
    $('.vat_'+id).val(vat.toFixed(2));
    $('.total_'+id).val(vatprice.toFixed(2));
    $('.gtotal_'+id).val(g_total.toFixed(2));
}
function handlePaymentMethodChange() {
    
    var paymentMethod = document.getElementById('paymentMethod').value;
    var tabbyInstallments = document.getElementById('tabby-installments');
    
    // if (paymentMethod === 'Tabby') {
    //   tabbyInstallments.style.display = 'block'; 
    // } else {
    //   tabbyInstallments.style.display = 'none';
    // }
    
}
function validateAndSubmitPayment() {
    const dueAmount = parseFloat($('#dueAmount').val());
    const paidAmount = parseFloat($('#paidAmount').val());

    if (paidAmount > dueAmount) {
        $('#amountError').show();
        return; // Prevent submission
    } else {
        $('#amountError').hide();
    }

    const formData = {
        recordId: $('#recordId').val(),
        paymentMethod: $('#paymentMethod').val(),
        paidAmount: paidAmount,
        dueAmount: dueAmount,
    };
    
    var base_url = '<?php echo base_url();?>';
      
  $.ajax({
		url:base_url+"Reservation/change_pay_status",
		method:"POST",
		data:formData,
		success:function(response) {
            alert('Payment status updated successfully!');
            location.reload(); 
		},
		error: function (error) {
            alert('Failed to update payment status. Please try again.');
        },
	});

}

// Real-time validation
$('#paidAmount').on('input', function () {
    const dueAmount = parseFloat($('#dueAmount').val());
    const paidAmount = parseFloat($(this).val());

    if (paidAmount > dueAmount) {
        $('#amountError').show();
    } else {
        $('#amountError').hide();
    }
});

function pay_status(recordId ,paymentStatus ,dueAmount)
{
    
    $('#recordId').val(recordId);
    $('#paymentStatus').text(paymentStatus);
    $('#dueAmount').val(dueAmount);
    $('#dueAmountDisplay').text(dueAmount);
    
    // Reset form and error message
    $('#paidAmount').val('');
    $('#amountError').hide();
//   var pay_status = $("#pay_status"+e).val();


    // var amount = parseFloat(dueAmount);
    
    
    // var language = '<?=$language?>' === 'english' ? 'en' : 'ar'; 

    // fetch("<?= base_url('PaymentController/getTabbyConfig'); ?>", {
    //     method: "GET",
    //     headers: {
    //         "X-Requested-With": "XMLHttpRequest" // Ensure AJAX request
    //     }
    // })
    // .then(response => response.json())
    // .then(data => {
    //     new TabbyPromo({
    //         selector: '#TabbyPromo',
    //         currency: 'SAR',
    //         price: amount.toFixed(2).toString(),
    //         lang: language,
    //         source: 'product',
    //         publicKey: data.publicKey,
    //         merchantCode: data.merchantCode
    //     });
    // })
    // .catch(error => console.error("Error fetching Tabby config:", error));

}

$('#paidAmount').on('input', function () {
    const dueAmount = parseFloat($('#dueAmount').val());
    const paidAmount = parseFloat($(this).val());

    if (paidAmount > dueAmount) {
        $('#amountError').show();
    } else {
        $('#amountError').hide();
    }
});

</script>
 <script>


function FreezeStatus(button)
{
    
    
    // Handle the Freez$(document).ready(function () {
    // Handle the Freeze/Enable button click
        // var button = $(this);
        var rowId = button.data("id"); // Get the ID of the row
        var currentStatus = button.text().toLowerCase().trim(); // Trim to avoid whitespace issues

        // Confirm with the user
        var confirmMessage =
            currentStatus === "freeze"
                ? "Are you sure you want to enable this item?"
                : "Are you sure you want to freeze this item?";
        if (confirm(confirmMessage)) {
            // Disable the button and change its text to "Processing"
            button.prop("disabled", true).text("Processing...");

            // Make an AJAX request to update the status on the server
            $.ajax({
                url: '<?php echo base_url(); ?>Home/toggleFreezeStatus', // Replace with your actual endpoint
                method: 'POST',
                data: {
                    id: rowId,
                    status: currentStatus === "freeze" ? "enabled" : "freeze",
                },
                success: function (response) {
                    try {
                        response = JSON.parse(response); // Ensure response is parsed
                    } catch (e) {
                        alert("Invalid server response.");
                        button.prop("disabled", false).text(currentStatus === "freeze" ? "Freeze" : "Enabled");
                        return;
                    }

                    // On success, update the button and row status
                    if (response.success) {
                        
                        if (currentStatus === "freeze") {
                            button
                                .text("enabled")
                                .removeClass("freeze-btn")
                                .addClass("freeze-btn frozen");
                        } else {
                            button
                                .text("freeze")
                                .removeClass("freeze-btn frozen")
                                .addClass("freeze-btn");
                        }
                        location.reload();
                    } else {
                        // Handle failure
                        alert(response.message || "Failed to update status.");
                        button.prop("disabled", false).text(currentStatus === "freeze" ? "Freeze" : "Enabled");
                    }
                },
                error: function () {
                    // Handle error
                    alert("An error occurred while updating the status.");
                    button.prop("disabled", false).text(currentStatus === "freeze" ? "Freeze" : "Enabled");
                },
            });
        }
    ("click", function () {});

}

   </script>
