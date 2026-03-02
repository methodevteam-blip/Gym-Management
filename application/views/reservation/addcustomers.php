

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

<?php 
$is_edit = isset($customer);
$form_action = $is_edit ? base_url('Reservation/addEditCustomer/'.$customer->id) : base_url('Reservation/addEditCustomer');
$button_text = $is_edit ? lang('update') : lang('submit');
$title = $is_edit ? lang('edit_customer') : lang('add_customer');
?>
<script>
    $(function () {
        //Initialize Select2 Elements
        $('.select2').select2();
    });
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
    <h1><?php echo $title; ?></h1> 
</section>

<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
            <div class="box box-primary">
                <?php echo form_open($form_action); ?>
                <?php if(isset($is_edit)): ?>
                    <input type="hidden" name="customer_id" value="<?php echo $customer->id; ?>">
                <?php endif; ?>

                <div class="box-body">
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('Name'); ?> <span class="required_star">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="<?php echo lang('Name'); ?>" value="<?php echo set_value('name', $is_edit ? $customer->name : ''); ?>">
                            </div>
                            <?php if (form_error('name')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('name'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Surname -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('Surname'); ?> <span class="required_star">*</span></label>
                                <input type="text" name="surname" class="form-control" placeholder="<?php echo lang('Surname'); ?>" value="<?php echo set_value('surname', $is_edit ? $customer->surname : ''); ?>">
                            </div>
                            <?php if (form_error('surname')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('surname'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Phone -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('phone'); ?> <span class="required_star">*</span></label>
                                <input type="text" name="phone" class="form-control" placeholder="<?php echo lang('phone'); ?>" value="<?php echo set_value('phone', $is_edit ? $customer->phone : ''); ?>">
                            </div>
                            <?php if (form_error('phone')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('phone'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- National ID / Iqama Number -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('National ID'); ?>/Iqama Number <span class="required_star">*</span></label>
                                <input type="text" name="national_id" class="form-control" placeholder="Enter National ID" required value="<?php echo set_value('national_id', $is_edit ? $customer->national_id : ''); ?>">
                                <div id="idError" class="text-danger"></div>
                            </div>
                            <?php if (form_error('national_id')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('national_id'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('email'); ?> <span class="required_star">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="<?php echo lang('email'); ?>" value="<?php echo set_value('email', $is_edit ? $customer->email : ''); ?>">
                            </div>
                            <?php if (form_error('email')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('email'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- City -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('city'); ?> <span class="required_star">*</span></label>
                                <input type="text" name="city" class="form-control" placeholder="<?php echo lang('city'); ?>" value="<?php echo set_value('city', $is_edit ? $customer->city : ''); ?>">
                            </div>
                            <?php if (form_error('city')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('city'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- State -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('staten'); ?> <span class="required_star">*</span></label>
                                <input type="text" name="state" class="form-control" placeholder="<?php echo lang('staten'); ?>" value="<?php echo set_value('state', $is_edit ? $customer->state : ''); ?>">
                            </div>
                            <?php if (form_error('state')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('state'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Country -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('countryn'); ?> <span class="required_star">*</span></label>
                                <input type="text" name="country" class="form-control" placeholder="<?php echo lang('countryn'); ?>" value="<?php echo set_value('country', $is_edit ? $customer->country : ''); ?>">
                            </div>
                            <?php if (form_error('country')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('country'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Postal Code -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('postal_code'); ?></label>
                                <input type="text" name="postal_code" class="form-control" placeholder="<?php echo lang('postal_code'); ?>" value="<?php echo set_value('postal_code', $is_edit ? $customer->postal_code : ''); ?>">
                            </div>
                            <?php if (form_error('postal_code')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('postal_code'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Password -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><?php echo lang('password'); ?> <span class="required_star">*</span></label>
                                <input type="<?php echo $is_edit ? 'text' : 'password'; ?>" name="password" class="form-control" placeholder="<?php echo lang('password'); ?>" value="<?php echo set_value('password', $is_edit ? $customer->password : ''); ?>">
                            </div>
                            <?php if (form_error('password')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('password'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Address -->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><?php echo lang('address'); ?> <span class="required_star">*</span></label>
                                <textarea name="address" class="form-control" placeholder="<?php echo lang('address'); ?>"><?php echo set_value('address', $is_edit ? $customer->address : ''); ?></textarea>
                            </div>
                            <?php if (form_error('address')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('address'); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->
                <div class="box-footer">
                    <button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $button_text; ?></button>
                    <a href="<?php echo base_url() ?>Reservation/customers" class="btn btn-primary"><?php echo lang('back'); ?></a>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</section>

