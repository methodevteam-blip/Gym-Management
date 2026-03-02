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
            <h2 class="top-left-header"><?php echo lang('reports'); ?> </h2>
        </div>
        
    </div>
</section>


<section class="content-header">
   
    <div class="row">
        <?php echo form_open(base_url() . 'Reservation/reports') ?>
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
                <button type="submit" name="submit" value="submit" class="btn btn-block btn-primary pull-left"><?php echo lang('submit'); ?></button>
            </div>
        </div>
        
        <div class="col-md-2">
            <?php echo form_open(base_url() . 'Reservation/reports') ?>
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
            <th><?php echo lang('email'); ?></th>
            <th><?php echo lang('payment_status'); ?></th>
            <th><?php echo lang('payment_method'); ?></th>
            <th><?php echo lang('amount'); ?></th>
            <th><?php echo lang('vat'); ?></th>
            <th><?php echo lang('paid_amount'); ?></th>
            <th><?php echo lang('dis_amount'); ?></th>
            <th><?php echo lang('due_amount'); ?></th>
            <th><?php echo lang('status'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $total_amount = 0;
        $total_vat = 0;
        $total_paid = 0;
        $total_discount = 0;
        $total_due = 0;

        foreach($records as $key=> $record) {
            $key++;
            $discount = $record->price - $record->total;
            $due = $record->total - $record->paid;

            $total_amount += $record->price;
            $total_vat += $record->vat;
            $total_paid += $record->paid;
            $total_discount += $discount;
            $total_due += $due;
        ?>
        <tr>
            <td><?=$key?></td>
            <td><?=date('d/m/Y h:i A', strtotime($record->created_at));?></td>
            <td><?=$record->name?></td>
            <td><?=$record->phone?></td>
            <td><?=$record->email?></td>
            <td><?=$record->payment_status?></td>
            <td><?=$record->payment_method?></td>
            <td class="amount"><?=$record->price?></td>
            <td class="vat"><?=$record->vat?></td>
            <td class="paid"><?=$record->paid?></td>
            <td class="discount"><?=$discount?></td>
            <td class="due"><?=$due?></td>
            <td><?=$record->status?></td>
        </tr>
        <?php } ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7" style="text-align:right">Total:</th>
            <th id="totalAmount"><?= number_format($total_amount, 2) ?></th>
            <th id="totalVat"><?= number_format($total_vat, 2) ?></th>
            <th id="totalPaid"><?= number_format($total_paid, 2) ?></th>
            <th id="totalDiscount"><?= number_format($total_discount, 2) ?></th>
            <th id="totalDue"><?= number_format($total_due, 2) ?></th>
            <th></th>
        </tr>
    </tfoot>
</table>

                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>
</section>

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
