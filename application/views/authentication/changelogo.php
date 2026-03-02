<style type="text/css">
    .required_star{
        color: #dd4b39;
    }

    .radio_button_problem{
        margin-bottom: 19px;
    }
</style>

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
    <h1>
       Change Logo
    </h1>

</section>

<!-- Main content -->
<section class="content">
    <div class="row">

        <!-- left column -->
        <div class="col-md-12">
                            <?php echo form_open(base_url() . 'Master/addLogo', $arrayName = array('enctype' => 'multipart/form-data')) ?>

            <div class="box box-primary">
                <!-- /.box-header -->
                <!-- form start -->
                
                <div class="box-body">
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label><?php echo lang('photo'); ?> </label>
                                <input tabindex="10" type="file"  name="photo" id="photo">
                            </div>
                            <?php if (form_error('photo')) { ?>
                                <div class="alert alert-error" style="padding: 5px !important;">
                                    <p><?php echo form_error('photo'); ?></p>
                                </div>
                            <?php } ?>
                        </div>


                       


                    </div>
                </div>

                <div class="box-footer">
                    <button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo lang('submit'); ?></button>
                </div>
             
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>