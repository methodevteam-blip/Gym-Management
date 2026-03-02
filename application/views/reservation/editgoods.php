 
<script>
    $(function () {
        //Initialize Select2 Elements
        $('.select2').select2()
    })
</script>

<style type="text/css">
    .required_star{
        color: #dd4b39;
    }

    .radio_button_problem{
        margin-bottom: 19px;
    }
</style> 
<section class="content-header">
    <h1>
        <?php echo lang('add_goods'); ?>
    </h1> 
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary">

                <!-- /.box-header -->
                <!-- form start -->
                 <?php echo form_open(base_url() . 'Reservation/addgoods/' . $encrypted_id, $arrayName = array('id' => 'Reservation', 'enctype' => 'multipart/form-data')) ?>
                
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">

                            <div class="form-group">
                                <label><?php echo lang('name'); ?> <span class="required_star">*</span></label>
                                <input tabindex="1" type="text" name="good_name" class="form-control" placeholder="<?php echo lang('good_name'); ?>" value="<?=$goods->good_name?>">
                            </div>
                            <?php if (form_error('good_name')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('good_name'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label><?php echo lang('category'); ?> <span class="required_star">*</span></label>
                                <select tabindex="2" class="form-control category select2" id="category" name="category_id" style="width: 100%;">
                                    <option value=""><?php echo lang('select'); ?></option>
                                    <?php foreach($categories as $category){?>
                                    <option value="<?=$category->id?>" <?php if($goods->cat_id == $category->id){echo "selected";} ?>><?=$category->cat_name?> - <?=$category->cat_name_arabic?></option>
                                    <?php }?>
                                </select>
                            </div>
                           <?php if (form_error('category_id')) { ?>
                                    <div class="alert alert-error" style="padding: 5px !important;">
                                        <p><?php echo form_error('category_id'); ?></p>
                                    </div>
                                <?php } ?>  
                        </div>
                        
                               <div class="col-md-4">
                            <div class="form-group">
                                <label><?php echo lang('sub_category'); ?><span class="required_star">*</span></label>
                                <select tabindex="2" class="form-control sub_category select2"  name="sub_category_id" style="width: 100%;">
                                    <option value="<?=$goods->sub_cat_id?>">
                                    <?php $sub = resortsubcategoryName($goods->sub_cat_id);
                                    echo $sub->sub_cat_name.' - '.$sub->sub_cat_name_arabic; ?></option>
                                   
                                </select>
                            </div>
                        <?php if (form_error('sub_category_id')) { ?>
                                    <div class="alert alert-error" style="padding: 5px !important;">
                                        <p><?php echo form_error('sub_category_id'); ?></p>
                                    </div>
                                <?php } ?>  
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-md-2">

                            <div class="form-group">
                                <label><?php echo lang('Priceweb'); ?> <span class="required_star">*</span></label>
                                <input tabindex="2" type="text" name="price" class="form-control integerchk" placeholder="<?php echo lang('price'); ?>" value="<?=$goods->price + $goods->discount;?>">
                            </div>
                             <?php if (form_error('price')) { ?>
                                    <div class="alert alert-error" style="padding: 5px !important;">
                                        <p><?php echo form_error('price'); ?></p>
                                    </div>
                                <?php } ?>  
                        </div>
                        
                        <div class="col-md-2">

                            <div class="form-group">
                                <label><?php echo lang('discount'); ?></label>
                                <input tabindex="2" type="text" name="discount" class="form-control integerchk" placeholder="<?php echo lang('discount'); ?>" value="<?php echo $goods->discount; ?>">
                            </div> 
                        </div>
                        
                        <div class="col-md-2">

                            <div class="form-group">
                                <label><?php echo lang('discounted_price'); ?></label>
                                <input tabindex="2" type="text" name="discounted_price" class="form-control integerchk" readonly placeholder="<?php echo lang('discounted_price'); ?>" value="<?=$goods->price?>">
                            </div>  
                        </div>

                        <div class="col-md-2">
                                <div class="form-group">
                                    <label><?php echo lang('selling_type'); ?> <span class="required_star">*</span></label>  
                                    <div class="radio">
                                        <label> 
                                           

                                            <input tabindex="6" type="checkbox" name="selling_type" id="subscription" value="Subscription" <?php if($goods->selling_type == 'Subscription'){ echo 'checked';}?>><?php echo lang('subscription'); ?> 
                                        </label>
                                    </div>
                                </div>
                                <?php if (form_error('selling_type')) { ?>
                                    <div class="alert alert-error" style="padding: 5px !important;">
                                        <p><?php echo form_error('selling_type'); ?></p>
                                    </div>
                                <?php } ?>  
                                
                                </div>
                                
                              <div class="col-md-4" style="margin-top:2%;">
                            <div class="form-group">
                                <label><?php echo lang('image'); ?></label>
                                <input tabindex="5" type="file" id="photo" name="photo" class="form-control " placeholder="<?php echo lang('photo'); ?>" value="">
                            </div>
                        <!--<div id="file">-->
                        <!--  Choose File-->
                        <!-- <input type="file" class="hide_file" name="photo" id="photo">-->
                        <!--</div>-->
                            <?php if (form_error('photo')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('photo'); ?></p>
                                </div>
                            <?php } ?>
                            <input type="hidden" value="<?= $goods->image ?>" name="photo"> 
                            <?php if(!empty($goods->image)){?>
                            <img style="margin-bottom: 5px;" width="150" height="150" class="img-responsive" src="<?= base_url() . "assets/POS/images/" . $goods->image ?>" alt="Photo">
                            <?php } ?>
                        </div> 
                              
                                <div class="col-md-12">
                                   <div class="form-group">
                                       <label><?php echo lang('description'); ?> <span class="required_star">*</span></label>
                                <textarea tabindex="5" type="text" id="description" name="description" class="form-control " placeholder="<?php echo lang('description'); ?>"><?=$goods->description?></textarea>
                                       </div>
                                       <?php if (form_error('description')) { ?>
                                    <div class="alert alert-error" style="padding: 5px !important;">
                                        <p><?php echo form_error('description'); ?></p>
                                    </div>
                                <?php } ?>  
                              </div>  
                              
                               
                              
                                 <div class="col-md-12">
                                   <div class="form-group">
                                       <label><?php echo lang('specification'); ?> <span class="required_star">*</span></label>
                                        <div class="form-group">
                                <a class="btn btn-primary btn-xs" style="margin-left: 5px; margin-top: 10px;" id="add_row" ><i style="color:white" class="fa fa-plus"></i> </a>
                                </div>
                                        <div>
                                            <?php $i = 1;
                                            foreach($specification as $s){
                                            $i++ ?>
                <div class="row row_id_<?=$s->id?>" id="row_id_<?=$i?>" >
                     <input type="hidden" name="specification_id[]" value="<?=$s->id?>" />
                <div class="col-md-3">
                    <div class="form-group">
                        <input tabindex="1" type="text" name="specification_name[]" class="form-control" placeholder="<?php echo lang('enter_name'); ?>" value="<?=$s->specification_name?>"/>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <input tabindex="1" type="text" name="specification_value[]" class="form-control" placeholder="<?php echo lang('enter_value'); ?>" value="<?=$s->specification_value?>"/>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <a class="btn btn-danger btn-xs" style="margin-left: 5px; margin-top: 10px;" onclick="deleterow_by_ajax(<?=$s->id?>)" ><i style="color:#2a879e" class="fa fa-trash"></i></a>
                    </div>
                </div>
                </div>
                <?php }?>
                                        </div>
                                       <div id="specification">
                                           
                                       </div>
                               
                                       </div>
                              </div>  
                  

                    </div>
                </div>
                <!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo lang('submit'); ?></button>
                    <a href="<?php echo base_url() ?>Reservation/goods"><button type="button" class="btn btn-primary"><?php echo lang('back'); ?></button></a>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</section>

<script>
var tab_index = "<?php echo $i;?>";
    $('#add_row').click(function(){
               
                var cart_row = '<div class="row" id="row_id_'+tab_index+'"> <input type="hidden" name="specification_id[]" value="add_new" />'+
                '<div class="col-md-3"><div class="form-group"><input tabindex="1" type="text" name="specification_name[]" class="form-control" placeholder="<?php echo lang('enter_name'); ?>"></div></div>'+
                '<div class="col-md-3"><div class="form-group"><input tabindex="1" type="text" name="specification_value[]" class="form-control" placeholder="<?php echo lang('enter_value'); ?>"></div></div>'+
                '<div class="col-md-3"><div class="form-group"><a class="btn btn-danger btn-xs" style="margin-left: 5px; margin-top: 10px;" onclick="deleterow('+tab_index+')" ><i style="color:#2a879e" class="fa fa-trash"></i></a></div></div></div>';
                    
                tab_index++;
                $('#specification').append(cart_row);
        });
function deleterow(id){
$(".row_id_"+id).remove();
}
function deleterow_by_ajax(id){
$.ajax({
    url:"<?php echo base_url(); ?>Reservation/delete_row_by_ajax",
    method:"POST",
    data:{id:id},
    success:function(data)
    {
     console.log('deleted successfully');
    }
   });
$("#row_id_"+id).remove();
}
</script>
<script>

$(document).ready(function(){
    
 $('.category').on('change', function() {
  var category_id = $('.category').val();
  if(category_id != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>Reservation/fetch_subcategory",
    method:"POST",
    data:{category_id:category_id},
    success:function(data)
    {
     $('.sub_category').html(data);
    }
   });
  }
  else
  {
   $('.sub_category').html('<option value=""><?php echo lang('select')?></option>');
  }
 });
  });
  
  </script>
  
  <script>
    $(document).ready(function () {
        function calculateDiscountedPrice() {
            let price = parseFloat($("input[name='price']").val()) || 0;
            let discount = parseFloat($("input[name='discount']").val()) || 0;
            let discountedPrice = price - discount;
            $("input[name='discounted_price']").val(discountedPrice.toFixed(0));
        }

        $("input[name='price'], input[name='discount']").on('input', function () {
            calculateDiscountedPrice();
        });
    });
</script>