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
            <h2 class="top-left-header"><?php echo lang('customers'); ?> </h2>
        </div>
        
         <div class="col-md-offset-2 col-md-4">
            <ul class="list-inline text-right">
                <li>
                    <a href="<?php echo base_url() ?>Reservation/addEditCustomer"><button type="button" class="btn btn-block btn-primary pull-right"><?php echo lang('add_customer'); ?></button></a>
                </li>
           
            </ul>
            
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
                                <th><?php echo lang('surname'); ?></th>
                                <th><?php echo lang('national_id'); ?></th>
                                <th><?php echo lang('phone'); ?></th>
                                <th><?php echo lang('email'); ?></th>
                                <th><?php echo lang('city'); ?></th>
                                <th><?php echo lang('state'); ?></th>
                                <th><?php echo lang('country'); ?></th>
                                <th><?php echo lang('postal_code'); ?></th>
                                <th><?php echo lang('address'); ?></th>
                                <th><?php echo lang('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($customers as $key => $customer) { ?>
                            <tr>
                                <td><?= $key + 1 ?></td>
                                <td><?= $customer->name ?></td>
                                <td><?= $customer->surname ?></td>
                                <td><?= $customer->national_id ?></td>
                                <td><?= $customer->phone ?></td>
                                <td><?= $customer->email ?></td>
                                <td><?= $customer->city ?></td>
                                <td><?= $customer->state ?></td>
                                <td><?= $customer->country ?></td>
                                <td><?= $customer->postal_code ?></td>
                                <td><?= $customer->address ?></td>
                                <td>
                                    <a href="<?= base_url('Reservation/addEditCustomer/'.$customer->id) ?>" class="btn btn-sm btn-primary">Edit</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>


                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>
</section>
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
