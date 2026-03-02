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



<section class="content-header" >
    <h1>
        <?php echo lang('goods'); ?>
    </h1>  
    
    <div style="margin-top:10px;">
      <a href="<?php echo base_url() ?>Reservation/addgoods">   <button type="button" class="btn btn-info btn-md"> <?php echo lang('add_goods'); ?></button></a>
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
                                <th style="width: 14%"><?php echo lang('image'); ?></th>
                                 <th style="width: 14%"><?php echo lang('name'); ?></th>
                                <th style="width: 14%"><?php echo lang('category_name'); ?></th>
                                 <th style="width: 14%"><?php echo lang('sub_category'); ?></th>
                                  <th style="width: 8%"><?php echo lang('Priceweb'); ?></th>
                                  <th style="width: 8%"><?php echo lang('discount'); ?></th>
                                  <th style="width: 14%"><?php echo lang('discounted_price'); ?></th>
                                  <th style="width: 14%"><?php echo lang('QR_Image'); ?></th>
                                   <th style="width: 14%"><?php echo lang('selling_type'); ?></th>
                                   
                                   
                               
                                <th style="width: 8%;text-align: center%"><?php echo lang('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                           
                           <?php foreach($goods as $good){?>
                                <tr>
                                     <td style="text-align: center"><?=$good->id?></td>
                                     <td><img src="<?php echo base_url(); ?>assets/POS/images/<?=$good->image?>" width="70" height="70"></td>
                                     <td><?=$good->good_name?></td>
                                     <td><?php $cat = resortcategoryName($good->cat_id);
                                    if($this->session->userdata('language') == 'arabic'){
                                    echo $cat->cat_name_arabic;}else{ echo $cat->cat_name;}?>
                                     </td>
                                     <td><?php $sub = resortsubcategoryName($good->sub_cat_id);
                                    if($this->session->userdata('language') == 'arabic'){
                                    echo $sub->sub_cat_name_arabic;}else{ echo $sub->sub_cat_name;}?>
                                      </td>
                                      <td><?=$good->price + $good->discount?></td> 
                                      <td><?=$good->discount?></td>
                                      <td><?=$good->price?></td>
                                      <td><a href="<?php echo base_url(); ?>assets/productqrt/<?=$good->id?>.png"download><img src="<?php echo base_url(); ?>assets/productqrt/<?=$good->id?>.png" width="70" height="70"></a></td>
                                      <td><?=$good->selling_type?></td>
                                       
                                      
                                   
                                    <td style="text-align: right">
                                        <a href="<?php echo base_url() ?>Reservation/generate_qrt/<?php echo $this->custom->encrypt_decrypt($good->id, 'encrypt'); ?>" title="<?php echo lang('Generate_QR'); ?>"><i class="fa fa-qrcode" style="margin-left:-35px;"></i>
                                        <a href="<?php echo base_url() ?>Reservation/viewdetails/<?php echo $this->custom->encrypt_decrypt($good->id, 'encrypt'); ?>" title="<?php echo lang('view_details'); ?>"><i class="fa fa-eye tiny-icon primary" style="margin-left:5px;"></i></a>
                                        <a href="<?php echo base_url() ?>Reservation/addgoods/<?php echo $this->custom->encrypt_decrypt($good->id, 'encrypt'); ?>" title="<?php echo lang('edit'); ?>"><i class="fa fa-pencil tiny-icon primary" style="margin-left:5px;"></i></a>
                                        <a class="delete" href="<?php echo base_url() ?>Reservation/deletegoods/<?php echo $this->custom->encrypt_decrypt($good->id, 'encrypt'); ?>" title="<?php echo lang('delete'); ?>"><i class="fa fa-trash tiny-icon primary" style="margin-left:5px;"></i></a>
                                            </ul>
                                        </div>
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

