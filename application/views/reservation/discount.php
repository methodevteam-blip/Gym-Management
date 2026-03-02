<?php
if ($this->session->flashdata('exception')) {

    echo '<section class="content-header"><div class="alert alert-success alert-dismissible"> 
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <p><i class="icon fa fa-check"></i>';
    echo $this->session->flashdata('exception');
    echo '</p></div></section>';
}
?> 

<section class="content-header">
    <div class="row">
        <div class="col-md-6">
            <h2 class="top-left-header"><?php echo lang('discount'); ?> </h2>
        </div>
        <div class="col-md-offset-4 col-md-2">
            <a href="<?php echo base_url() ?>reservation/addEditDiscount"><button type="button" class="btn btn-block btn-primary pull-right"><?php echo lang('add_discount'); ?></button></a>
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
                                <th style="width: 15%"><?php echo lang('category_name'); ?></th>
                              
                                <th style="width: 15%"><?php echo lang('start_date'); ?></th>
                               
                                <th style="width: 15%"><?php echo lang('end_date'); ?></th>
                                  <th style="width: 20%"><?php echo lang('amount'); ?></th>
                                   <th style="width: 20%"><?php echo lang('discount_type'); ?></th>
                                <th style="width: 20%"><?php echo lang('use_discount'); ?></th>
                                <th style="width: 20%;text-align: center"><?php echo lang('actions'); ?></th>
                            </tr>
                        </thead>
                       
                        <tfoot>
                            <tr>
                                <th style="width: 1%"><?php echo lang('sn'); ?></th>
                                <th><?php echo lang('category_name'); ?></th>
                               
                                <th><?php echo lang('start_date'); ?></th>
                              
                                
                                  <th><?php echo lang('end_date') . ' : ' . $sii; ?></th>
                                <th><?php echo lang('amount'); ?></th>
                                <th><?php echo lang('discount_type');; ?></th>
                                <th><?php echo lang('use_discount');; ?></th>
                                <th style="text-align: center"><?php echo lang('actions'); ?></th>
                            </tr>
                        </tfoot>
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
    $(function () { 
        $('#datatable').DataTable({ 
            'autoWidth'   : false,
            'ordering'    : false
        })
    })
</script>
