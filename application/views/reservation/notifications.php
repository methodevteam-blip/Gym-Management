    <?php
if ($this->session->flashdata('exception')) {

    echo '<section class="content-header"><div class="alert alert-success alert-dismissible"> 
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <p><i class="icon fa fa-check"></i>';
    echo $this->session->flashdata('exception');
    echo '</p></div></section>';
}
?>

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
   

</style>
<section class="content-header">
    <div class="row">
        <div class="col-md-6">
            <h2 class="top-left-header"><?php echo lang('notifications'); ?> </h2>
        </div>
        
    </div>
</section>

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
                                <th><?php echo lang('name'); ?></th>
                                <th><?php echo lang('phone'); ?></th>
                                <th><?php echo lang('email'); ?></th>
                                <th><?php echo lang('start_date'); ?></th>
                                <th><?php echo lang('end_date'); ?></th>
                                <th><?php echo lang('g_total'); ?></th>
                                <th><?php echo lang('status'); ?></th>
                                <th><?php echo lang('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($records as $key=> $record){$key++?>
                          <tr>
                            <td><?=$key?></td>
                            <td><?=$record->name?></td>
                            <td><?=$record->phone?></td>
                            <td><?=$record->email?></td>
                            <td><?=date('d/m/Y', strtotime($record->start_date));?></td>
                            <td><?=date('d/m/Y', strtotime($record->end_date));?></td>
                            <td><?=$record->total?></td>
                            <td>
                            <?php
                            $d = date('Y-m-d');
                            $date1=date_create($d);
                            $date2=date_create($record->end_date);
                            $diff=date_diff($date1,$date2);
                            ?>
                             time end soon( <?=$diff->days;?> left )
                            </td>
                            <td><i class="fa fa-eye primary" title="View Details" style="margin-left:5px;" data-toggle="modal" data-target="#details_<?=$record->id?>"></i>
                               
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
          <h4 class="modal-title"><?php echo lang('details'); ?></h4>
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
                                    <td>Goods Name</td>
                                    <td><?php $good = resortGoodsName($record->goods_id);
                                    echo $good->good_name?></td>
                                  </tr>
                                  <tr>
                                    <td>Goods Image</td>
                                    <td><?php $good = resortGoodsName($record->goods_id);?>
                                    <img src="<?php echo base_url(); ?>assets/POS/images/<?=$good->image?>" width="70" height="70">
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>Category</td>
                                     <td><?php $cat = resortcategoryName($good->cat_id);
                                    echo $cat->cat_name?></td>
                                  </tr>
                                  <tr>
                                    <td>Sub Category</td>
                                   <td><?php $subcat = resortsubcategoryName($good->sub_cat_id);
                                    echo $subcat->sub_cat_name?></td>
                                  </tr>
                                  <tr>
                                    <td>Booking Date/Time</td>
                                    <td><?=date('d/m/Y h:i A', strtotime($record->created_at));?></td>
                                  </tr>
                                  <tr>
                                    <td>Booking Start Date</td>
                                    <td><?=date('d/m/Y', strtotime($record->start_date));?></td>
                                  </tr>
                                  <tr>
                                    <td>Booking End Date</td>
                                    <td><?=date('d/m/Y', strtotime($record->end_date));?></td>
                                  </tr>
                                  <tr>
                                    <td>No Of Days</td>
                                    <td><?=$record->no_of_days?></td>
                                  </tr>
                                  <tr>
                                    <td>Price</td>
                                    <td><?=$record->price?></td>
                                  </tr>
                                  <tr>
                                    <td>Total</td>
                                    <td><?=$record->total?></td>
                                  </tr>
                                  <tr>
                                    <td>Special Requirement</td>
                                    <td><?=$record->special_requirement?></td>
                                  </tr>
                                  <?php $specifications = all_specification($record->goods_id);
                                    foreach($specifications as $s){?> 
                                            <tr>
                                            <td> <?=$s->specification_name?> </td>
                                            <td>  <?=$s->specification_value?></td>
                                            </tr>
                                    <?php }?>
                                  
                                </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
        <div class="modal-body">
          <div class="row">
        
               <div class="col-md-12">
    <label for="inputname" class="form-label" style="margin-top:20px;">To<span class="required_star">*</span></label>
    <input type="email" class="form-control" autocomplete="off" name="to" id="inputname" readonly required value="<?=$record->email?>">
    <?php if (form_error('to')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('to'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
  
   <div class="col-md-12">
    <label for="inputname" class="form-label" style="margin-top:20px;">Attachment</label>
    <input type="file" class="form-control" autocomplete="off" name="attachment" id="inputname">
    <?php if (form_error('attachment')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('attachment'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
    <div class="col-md-12">
    <label for="inputname" class="form-label"  style="margin-top:20px;">Subject<span class="required_star">*</span></label>
   
    <textarea class="form-control" autocomplete="off" name="subject" id="inputname" required style="height: 300px"></textarea>
    <?php if (form_error('subject')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('subject'); ?></p>
                    </div>
                <?php } ?>
  </div>
          </div>
        </div>
        <div class="modal-footer">
              <button type="submit" name="submit" class="btn btn-primary" data-dismiss="modal" col="100">Send</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          
        </div>
      </div>
      
    </div>
  </div>
<?php }?>

</div>

<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
<script>
    var jqry = $.noConflict();
    jqry(document).ready(function() {

        // Language settings for English and Arabic (including other DataTable texts)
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

        // Set the language for the DataTable based on the selected language
        var selectedLanguage = "<?php echo $this->session->userdata('language'); ?>"; 

        jqry('#datatable').DataTable({
            'autoWidth': false,
            'ordering': true,
            'language': languageSettings[selectedLanguage] // Apply language settings dynamically
        });
    });
</script>
