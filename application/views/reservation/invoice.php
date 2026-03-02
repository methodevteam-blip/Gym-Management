 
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
        <?php echo lang('invoice'); ?>
    </h1> 
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary">

           <form action="">
                 <div class="box-body">
                    <div class="row">
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?php echo lang('customer_name'); ?> <span class="required_star">*</span></label>
                                <select tabindex="2" class="form-control select2" id="customer_name" name="customer_name" style="width: 100%;">
                                    <option value=""><?php echo lang('select'); ?></option>
                                   
                                </select>
                            </div>
                          
                        </div>
                       
                      
    
  
  
  </div>
             
</form>

                <div class="box-footer" style="margin-top:20px;">
                    <button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo lang('submit'); ?></button>
                    <a href="<?php echo base_url() ?>Reservation/goods"><button type="button" class="btn btn-primary"><?php echo lang('back'); ?></button></a>
                      <a href="<?php echo base_url() ?>Reservation/view_invoice"><button type="button" class="btn btn-primary"><?php echo lang('invoice'); ?></button></a>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</section>

