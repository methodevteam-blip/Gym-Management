<section class="content-header">
    <h1>Student Discount</h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
               <?php echo form_open(base_url() . 'Reservation/students_discount', $arrayName = array('id' => 'students_discount', 'enctype' => 'multipart/form-data')) ?>
                    <input type="hidden" name="discount_id" value="<?php echo isset($discount) ? $discount->id : ''; ?>"> <!-- Hidden field for edit -->

                    <div class="box-body">
                        <div class="row">
                            <!-- Discount Name -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Discount Name <span class="required_star">*</span></label>
                                    <input type="text" name="discount_name" class="form-control" placeholder="Enter Discount Name" value="<?php echo isset($discount) ? $discount->discount_name : ''; ?>" required>
                                </div>
                            </div>

                            <!-- Discount Type -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Discount Type <span class="required_star">*</span></label>
                                    <select name="discount_type" class="form-control select2" style="width: 100%;" required>
                                        <option value="">Select</option>
                                        <option value="amount" <?php echo (isset($discount->discount_type) && $discount->discount_type == 'amount') ? 'selected' : ''; ?>>Amount</option>
                                        <option value="percentage" <?php echo (isset($discount->discount_type) && $discount->discount_type == 'percentage') ? 'selected' : ''; ?>>Percentage</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Discount Value -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Discount Value <span class="required_star">*</span></label>
                                    <input type="number" name="discount_value" class="form-control" placeholder="Enter Discount Value" value="<?php echo isset($discount->discount_value) ? $discount->discount_value : ''; ?>" required>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Status <span class="required_star">*</span></label>
                                    <select name="status" class="form-control select2" style="width: 100%;" required>
                                        <option value="enabled" <?php echo (isset($discount->status) && $discount->status == 'enabled') ? 'selected' : ''; ?>>Enabled</option>
                                        <option value="disabled" <?php echo (isset($discount->status) && $discount->status == 'disabled') ? 'selected' : ''; ?>>Disabled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box-footer">
                        <button type="submit" name="submit" value="submit" class="btn btn-primary">Save</button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</section>

<script>
    $(function () {
        $('.select2').select2();
    });
</script>
