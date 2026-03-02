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
  

    .required_star{
        color: #dd4b39;
    }


</style>
<section class="content">
    <div class="row">
        <div class="col-md-12">
             <button type="button" class="btn btn-info btn-sm " data-toggle="modal" data-target="#myModal"> <?php echo lang('add_sub_category'); ?></button>

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><?php echo lang('add_sub_category'); ?></h4>
        </div>
        <?php echo form_open(base_url() . 'Reservation/subcategory') ?>
        <div class="modal-body">
          <div class="box box-primary">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label><?php echo lang('category_name'); ?></label>
                            <div class="form-group">
                                
                                <select  name="cat_id" class="form-control select2" style="width:100%">
                                    <?php foreach($categories as $c){?>
                                    <option value="<?=$c->id?>"><?=$c->cat_name?> - <?=$c->cat_name_arabic?></option>
                                    <?php }?>
                                </select>
                                </div>
                           <?php if (form_error('category_name')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('category_name'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        </div>
                    <div class="row">
                        <div class="col-md-12">

                            <div class="form-group">
                                <label><?php echo lang('sub_category_name'); ?></label>
                                <input tabindex="1" type="text" name="sub_category_name" class="form-control special" placeholder="<?php echo lang('sub_category_name'); ?>" value="<?php echo set_value('sub_category_name'); ?>">
                            </div>
                           <?php if (form_error('sub_category_name')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('sub_category_name'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        </div>
                         <div class="row">
                        <div class="col-md-12">

                            <div class="form-group">
                                <label><?php echo lang('sub_category_name_arabic'); ?> *</label>
                                <input tabindex="2" type="text" name="sub_category_name_arabic" class="form-control special" placeholder="<?php echo lang('sub_category_name_arabic'); ?>" value="<?php echo set_value('sub_category_name_arabic'); ?>">
                            </div>
                            <?php if (form_error('sub_category_name_arabic')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('sub_category_name_arabic'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                </div>
            </div>
        </div>
        </div>
        <div class="modal-footer">
            <div class="box-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('close_new'); ?></button>
                <button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo lang('submit'); ?></button>
                </div>
        </div>
        <?php echo form_close(); ?>
      </div>
      
    </div>
  </div>
  </div>
  </div>

    
    
    
    <div class="row" style="margin-top:10px;">
        <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary">
                <!-- /.box-header -->
                <div class="box-body table-responsive">
                    <table id="datatable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%"><?php echo lang('sn'); ?></th>
                                <th style="width: 28%"><?php echo lang('category_name'); ?></th>
                                <th style="width: 18%"><?php echo lang('sub_category_name'); ?></th>
                                <th style="width: 18%"><?php echo lang('sub_category_name_arabic'); ?></th>
                                <th style="width: 6%;text-align: center%"><?php echo lang('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                           
                           <?php foreach($subcategories as $subcategory){?>
                                <tr>
                                    <td style="text-align: center"><?=$subcategory->id?></td>
                                    <td><?php $cat = resortcategoryName($subcategory->cat_id);
                                    if($this->session->userdata('language') == 'arabic'){
                                    echo $cat->cat_name_arabic;}else{ echo $cat->cat_name;}?>
                                    </td>
                                    <td><?=$subcategory->sub_cat_name?></td>
                                     <td><?=$subcategory->sub_cat_name_arabic?></td>
                                    
                                   
                                    <td style="text-align: center">
                                        <a class="Edit" data-toggle="modal" title="<?php echo lang('edit'); ?>" data-target="#myModal_<?=$subcategory->id?>" ><i class="fa fa-edit tiny-icon primary" style="margin-left:5px;"></i></a>
                                        <a class="Delete" href="<?php echo base_url() ?>Reservation/deletesubcategory/<?php echo $this->custom->encrypt_decrypt($subcategory->id, 'encrypt'); ?>" title="<?php echo lang('delete'); ?>"><i class="fa fa-trash tiny-icon primary" style="margin-left:5px;"></i></a>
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
    <?php foreach($subcategories as $subcategory){?>
    <div class="modal fade" id="myModal_<?=$subcategory->id?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><?php echo lang('edit_sub_category'); ?></h4>
        </div>
        <?php echo form_open(base_url() . 'Reservation/subcategory/'.$this->custom->encrypt_decrypt($subcategory->id, 'encrypt')) ?>
        <div class="modal-body">
          <div class="box box-primary">
                <div class="box-body">
                     <div class="row">
                        <div class="col-md-12">

                            <div class="form-group">
                                <label><?php echo lang('category_name'); ?></label>
                                <select  name="cat_id" class="form-control" style="width:100%">
                                    <?php foreach($categories as $c){?>
                                    <option value="<?=$c->id?>" <?php if($c->id == $subcategory->cat_id){ echo 'selected';}?>><?=$c->cat_name?> - <?=$c->cat_name_arabic?></option>
                                    <?php }?>
                                </select>
                                </div>
                           <?php if (form_error('category_name')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('category_name'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        </div>
                    <div class="row">
                        <div class="col-md-12">

                            <div class="form-group">
                                <label><?php echo lang('sub_category_name'); ?></label>
                                <input tabindex="1" type="text" name="sub_category_name" class="form-control special" placeholder="<?php echo lang('sub_category_name'); ?>" value="<?= $subcategory->sub_cat_name ?>">
                            </div>
                           <?php if (form_error('sub_category_name')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('sub_category_name'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        </div>
                         <div class="row">
                        <div class="col-md-12">

                            <div class="form-group">
                                <label><?php echo lang('sub_category_name_arabic'); ?> *</label>
                                <input tabindex="2" type="text" name="sub_category_name_arabic" class="form-control special" placeholder="<?php echo lang('sub_category_name_arabic'); ?>" value="<?= $subcategory->sub_cat_name_arabic ?>">
                            </div>
                            <?php if (form_error('sub_category_name_arabic')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('sub_category_name_arabic'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                </div>
            </div>
        </div>
        </div>
        <div class="modal-footer">
            <div class="box-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('close_new'); ?></button>
                <button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo lang('submit'); ?></button>
                </div>
        </div>
        <?php echo form_close(); ?>
      </div>
      
    </div>
  </div>
    <?php }?>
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
<script>
    $('input.form-control').on('keyup paste', function(e) {
  var pattern = /[`~!@#$%^&*_|+\-=?;:..’“'"<>,€£¥•،٫؟»«\{\}\[\]\\\/]+/gi;
  if (pattern.test($(this).val())) {
    $(this).val($(this).val().replace(pattern, ''));
  }
});
</script>
