<style type="text/css"> 
    .field_value{
        font-size: 16px;
        font-style: italic;
    }
    
    table, th, td {
  border:1px solid black;
  padding:5px;
}
</style> 

<section class="content-header">
    <h1>
       <?php echo lang('good_details'); ?>
    </h1>  
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary"> 
                <!-- form start --> 
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-2">

                            <div class="form-group">
                                <h3><?php echo lang('name'); ?></h3>
                                <p class=""><?php echo $goods->good_name; ?></p>
                            </div> 
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group"> 
                                <h3><?php echo lang('category'); ?></h3>
                                <p class=""><?php $cat = resortcategoryName($goods->cat_id);
                                    if($this->session->userdata('language') == 'arabic'){
                                    echo $cat->cat_name_arabic;}else{ echo $cat->cat_name;}?></p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group"> 
                                <h3><?php echo lang('sub_category'); ?></h3>
                                <p class=""><?php $sub = resortsubcategoryName($goods->sub_cat_id);
                                    if($this->session->userdata('language') == 'arabic'){
                                    echo $sub->sub_cat_name_arabic;}else{ echo $sub->sub_cat_name;}?></p>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group"> 
                                <h3><?php echo lang('Priceweb'); ?></h3> 
                                <p class=""> <?php echo $this->session->userdata('currency'); ?> <?php echo $goods->price + $goods->discount; ?></p>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group"> 
                                <h3><?php echo lang('discount'); ?></h3> 
                                <p class=""> <?php echo $this->session->userdata('currency'); ?> <?php echo $goods->discount; ?></p>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group"> 
                                <h3><?php echo lang('discounted_price'); ?></h3> 
                                <p class=""> <?php echo $this->session->userdata('currency'); ?> <?php echo $goods->price; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        
                        
                         <div class="col-md-3">
                            <div class="form-group"> 
                                <h3><?php echo lang('selling_type'); ?></h3> 
                                <p class=""><?php echo $goods->selling_type; ?></p>
                            </div>
                        </div>
                        
                         <div class="col-md-3">
                            <div class="form-group"> 
                                <h3><?php echo lang('image'); ?></h3> 
                                <p class=""><img src="<?php echo base_url(); ?>assets/POS/images/<?=$goods->image?>" width="200" height="200"></p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group"> 
                                <h3><?php echo lang('description'); ?></h3> 
                                <p class=""><?php echo $goods->description; ?></p>
                            </div>
                        </div>
                       
                    </div>
                    
                    
                     <div class="row">
                        
                        
                         <div class="col-md-6">
                            <div class="form-group"> 
                                <h3><?php echo lang('specification'); ?></h3>
                                
                                <table style="width:100%">
                                <?php foreach($specification as $s){ ?>
                                  <tr>
                                    <td> <?=$s->specification_name?> </td>
                                    <td>  <?=$s->specification_value?></td>
                                    
                                  </tr>
                                   <?php }?>
                                </table>
                                
                               
                               
                            </div>
                        </div>
                        
                         
                       
                    </div>

                     

                     
                </div>
                <!-- /.box-body -->

                <div class="box-footer"> 
                    <a href="<?php echo base_url() ?>Reservation/addgoods/<?php echo $this->custom->encrypt_decrypt($goods->id, 'encrypt'); ?>"><button type="button" class="btn btn-primary"><?php echo lang('edit'); ?></button></a>
                    <a href="<?php echo base_url() ?>Reservation/goods"><button type="button" class="btn btn-primary"><?php echo lang('back'); ?></button></a>
                </div> 
            </div>
        </div>
    </div>
    <div class="modal fade" id="featuredPhoto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="ShortCut">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="fa fa-2x">×</i></span></button>
                </div>
                <div class="modal-body">
                    <img class="img-responsive" src="<?= base_url() . "assets/uploads/" . $food_menu_details->pc_original_thumb ?>" alt="featured photo">
                </div>
            </div>
        </div>
    </div>
</section>