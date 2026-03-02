
<!DOCTYPE html>
<html lang="en">

<style>
.disabled{
    cursor: no-drop;
}

    .btn-primary
    {
        font-size: 14px;
    font-weight: 400;
   
       padding: 10px 28px;
    border-radius: 4px;
    transition: 0.5s;
    color: var(--color-white);
    background: #000;
    font-family: var(--font-secondary);
    }
    .detail
    {
        cursor:pointer;
    }
    
     .form-signin {
    width: 100%;
    max-width: 600px;
    padding: 15px;
    margin: auto;
    border:none;
    box-shadow:none;
   
}
.required_star {
    color: #dd4b39;
}

table, th, td {
  border:1px solid black;
  padding:5px;
}

mobile-nav {
    background: #f6f7fc;
    position: fixed;
    bottom: 0;
    height: 65px;
    width: 100%;
    display: flex;
    justify-content: space-around;
    z-index: 999;
}

@media (max-width: 768px){
.mbllang {
    display: none;
}
}
.image-gallery {
    display: flex;
    justify-content: center;
    flex-wrap: nowrap; /* Ensures images stay in one line */
    padding: 0px 15px 0px 15px; /* Adjust the values as needed for left and right padding */
}

.image-gallery img {
    margin: 10px; /* Maintain spacing between images */
}

.training-content {
    background-image: url('<?php echo base_url();?>assets/images/training.jpg');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    padding: 130px 80px;
    color:#fff;
    font-weight:900;
}

.training-area {
    background-color: #030207;
}

.training-content .section-title {
    margin-bottom: 20px;
}

html {
    scroll-behavior: smooth;
}
</style>







  <main id="main">

 





    <!-- ======= Services Section ======= -->
    <section id="services" class="services">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
         
        <?php foreach($categories as $c){?>
        <div class="section-header">
        <h2><?=$c->cat_name?></h2>
        </div>
        <div class="row gy-5">
            <?php foreach($goods as $good){?>
          <div class="col-xl-4 col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="img">
                <img src="<?php echo base_url(); ?>assets/POS/images/<?=$good->image?>" class="img-fluid" alt="" width="300px">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-bounding-box-circles"></i>
                </div>
                <div>
                   
                  <h3><?php $sub = resortsubcategoryName($good->sub_cat_id);echo $sub->sub_cat_name;?></h3>
                 
                </div>
                 <h4><?=$good->good_name?></h4>
                <p><?=$good->description?></p>
                 <h3 data-toggle="modal" data-target="#exampleModaldetails_<?=$good->id?>" class="detail"><?php echo lang('Details'); ?></h3>
             
                 <h3>SAR <?php if($good->discount > 0){?><strike><?=$good->price + $good->discount?></strike> <?php } echo $good->price?></h3> 
                 <div class="justify-content-center">
                    
                     <button class="btn-primary" data-toggle="modal" data-target="#exampleModalCenterform_<?=$good->id?>"><?= lang(strtolower($good->selling_type)) ?></button>
                     
                     
                  </div>
              </div>
              
            </div>
          </div>
          <!-- Modal -->
          
          <?php }?>
          <!-- End Service Item -->
        </div>
        <?php }?>

      </div>
      </div>
    </section>
    
    
    <!--modal form details-->
    <?php foreach($goods as $good){?>
   <div class="modal fade" id="exampleModaldetails_<?=$good->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><?php echo lang('specification'); ?></h5>
     
         <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
      <table class="table table-bordered table-hover" style="width:100%">
    <?php $specifications = all_specification($good->id);
    foreach($specifications as $s){?> 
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

 <!-- Modal -->
<div class="modal fade" id="exampleModalCenterform_<?=$good->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> <?php echo lang('reservation_form'); ?></h5>
       <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
      <div class="form-signin">
<form class="row g-3" method="POST" action="<?php base_url();?>/Reservation/reservation">
    

  <div class="col-md-12">
      <input name="good_id" type="hidden" value="<?=$good->id?>"/>
      <!--<input name="user_id" type="hidden" value="<?=$this->session->userdata('customer_id')?>"/>-->
      
       <input id="perMonth_<?=$good->id?>" type="hidden" value="<?php $sub = resortsubcategoryName($good->sub_cat_id);echo $sub->sub_cat_name;?>"/>
      
      <input class="days_<?=$good->id?>" type="hidden" name="no_of_days" value="">
      <input type="hidden" name="price" value="<?=$good->price?>">
      <input class="total_<?=$good->id?>" type="hidden" name="total" value="">
     <label for="customers"><?php echo lang('select_customer'); ?></label>
                <select name="user_id" id="customers" class="form-control">
                    <?php foreach ($get_users as $user): ?>
                        <option value="<?= $user->id; ?>"><?= $user->name; ?></option> 
                    <?php endforeach; ?>
                </select>
    <label for="inputstart_date" class="form-label"><?php echo lang('start_date'); ?><span class="required_star">*</span></label>
    <input type="date" onchange="chengeDate(<?=$good->id?>)" class="form-control hideprevious" required autocomplete="off" name="start_date" id="startDate_<?=$good->id?>">
    <?php if (form_error('start_date')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('start_date'); ?></p>
                    </div>
                <?php } ?>
  </div>
  
  <div class="col-md-12">
    <label for="inputend_date" class="form-label"><?php echo lang('end_date'); ?><span class="required_star">*</span></label> 
    <input type="date" onchange="chengeDate(<?=$good->id?>)" class="form-control hideprevious" required autocomplete="off" readonly name="end_date" id="endDate_<?=$good->id?>" >
    <?php if (form_error('end_date')) { ?>
                    <div class="alert alert-error">
                        <p><?php echo form_error('end_date'); ?></p>
                    </div>
                <?php } ?>
  </div>
  <div class="col-md-12">
    <label for="inputspecialrequirement" class="form-label"><?php echo lang('special_requirement') ?></label>
    <textarea type="textarea" class="form-control" name="special_requirement" rows="4" cols="50" id="inputspecialrequirement"></textarea>
</div>

  

  
    <div class="col-4">
    <label for="inputdays" class="form-label"><?php echo lang('no_days'); ?></label>
   <h4 id="days_<?=$good->id?>">0</h4>
   
  </div>
  <div class="col-8">
    <label for="inputfromto" class="form-label"><?php echo lang('from'); ?> - <?php echo lang('to'); ?></label>
   <h4 id="starttoend_<?=$good->id?>"></h4>
  </div>
  

    <div class="col-6">
    <label for="inputroomprice"  class="form-label"><?php echo lang('Priceweb'); ?></label>
   <h4 id="price_<?=$good->id?>"><?=$good->price?></h4>
  </div>
   <div class="col-6">
    <label for="inputtotal"  class="form-label"><?php echo lang('g_total'); ?></label>
   <h4 id="total_<?=$good->id?>"></h4>
  </div>
 
 
      <button type="submit" id="disabled_<?=$good->id?>" disabled name="submit" value="submit" class="btn-primary disabled"><?php echo lang('submit'); ?></button>
  
</form>
   </div>

      
      </div>
     
    </div>
  </div>
</div>
<?php }?>
   <!--modal form details end-->



  </main><!-- End #main -->
  

<script>
// function chengeDate(e){
//     var startDate = $("#startDate_"+e).val();
//     var endDate = $("#endDate_"+e).val();
//     var start = new Date(startDate),
//     end   = new Date(endDate),
//     diff  = new Date(end - start),
//     days  = diff/1000/60/60/24;
//     var day = parseFloat(days) + parseFloat(1);
//     $("#days_"+e).html(day);
//     $(".days_"+e).val(day);
//     $("#starttoend_"+e).html(startDate+' to '+endDate);
//     var price = $("#price_"+e).html();
//   $("#total_"+e).html(parseFloat(price));
//   $(".total_"+e).val(parseFloat(price));
//   if(startDate && endDate){
//       $('#disabled_'+e).removeAttr('disabled');
//       $('#disabled_'+e).removeClass('disabled');
//       $('#disabled_'+e).css('cursor','pointer');
//   }
// }

// function chengeDate(e) {
//     var startDate = $("#startDate_" + e).val(); // Get the start date value
//     var perMonthValue = parseInt($("#perMonth_" + e).val()); // Get the selected months from dropdown
    
//     var perMonth = parseInt(perMonthValue);
//     if (isNaN(perMonth) || perMonth <= 0) {
//         perMonth = 1; // Default to 1 month
//     }

//     if (startDate && perMonth) {
//         // Calculate the end date based on the selected months
//         var start = new Date(startDate);
//         var end = new Date(start);
//         end.setMonth(end.getMonth() + perMonth); // Add months to start date
//         end.setDate(end.getDate() - 1);

//         // Format end date as YYYY-MM-DD
//         var endDate = end.toISOString().split("T")[0];

//         // Set the calculated end date in the endDate input
//         $("#endDate_" + e).val(endDate);

//         // Calculate the difference in days
//         var diff = new Date(end - start);
//         var days = diff / 1000 / 60 / 60 / 24;
//         var day = parseFloat(days) + parseFloat(1);

//         // Update the days and total in the UI
//         $("#days_" + e).html(day);
//         $(".days_" + e).val(day);
//         $("#starttoend_" + e).html(startDate + " to " + endDate);

//         // Update the price (example, assuming price logic is static)
//         var price = $("#price_" + e).html();
//         $("#total_" + e).html(parseFloat(price));
//         $(".total_" + e).val(parseFloat(price));

//         // Enable the button if both dates are set
//         $('#disabled_' + e).removeAttr('disabled').removeClass('disabled').css('cursor', 'pointer');
//     } else {
//         alert("Please select a start date and ensure the number of months is set.");
//     }
// }

function chengeDate(e) {
    var startDate = $("#startDate_" + e).val(); // Get the start date value
    var perMonthValue = $("#perMonth_" + e).val().trim(); // Get the selected time duration from input

    // Initialize duration and unit
    var duration = 0;
    var unit = "";

    // Extract numbers and text from the duration input (e.g., '2 months')
    var regex = /(\d+)\s*(\w+)/;
    var match = perMonthValue.match(regex);

    if (match) {
        duration = parseInt(match[1]);
        unit = match[2].toLowerCase();
    }

    // Default to 1 month if no valid input is provided
    if (!duration || !unit) {
        duration = 1;
        unit = "month";
    }
    

    if (startDate && duration > 0) {
        // Parse the start date and initialize the end date
        var start = new Date(startDate);
        var end = new Date(start);

        // Handle the duration unit
        switch (unit) {
            case "month":
            case "months":
                // Save the original day of the start date
                const startDay = start.getDate();

                // Add the specified number of months
                end.setMonth(end.getMonth() + duration);

                // If the resulting month doesn't have the same day, adjust to the last day of the month
                if (end.getDate() < startDay) {
                    end.setDate(0); // Set to the last day of the previous month
                }
                break;

            case "year":
            case "years":
                end.setFullYear(end.getFullYear() + duration);
                break;

            case "day":
            case "days":
                end.setDate(end.getDate() + duration);
                break;

            default:
                alert("Invalid duration unit. Please use months, years, or days.");
                return;
        }

        // Format the end date as YYYY-MM-DD
        var endDate = end.toISOString().split("T")[0];

        // Set the calculated end date in the endDate input
        $("#endDate_" + e).val(endDate);

        // Calculate the difference in days
        var timeDiff = end - start;
        var days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24)); // Convert milliseconds to days

        // Update the UI with calculated values
        $("#days_" + e).html(days);
        $(".days_" + e).val(days);
        $("#starttoend_" + e).html(startDate + " to " + endDate);

        // Update the price (assuming price logic is static)
        var price = $("#price_" + e).html();
        $("#total_" + e).html(parseFloat(price));
        $(".total_" + e).val(parseFloat(price));

        // Enable the submit button
        $('#disabled_' + e).removeAttr('disabled').removeClass('disabled').css('cursor', 'pointer');
    } else {
        alert("Please select a start date and ensure the duration is set correctly.");
    }
}

$(function(){
    var dtToday = new Date();
    
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
    
    var maxDate = year + '-' + month + '-' + day;

    // or instead:
    // var maxDate = dtToday.toISOString().substr(0, 10);

    // alert(maxDate);
    $('.hideprevious').attr('min', maxDate);
});
</script>
<script>
    // Select all navigation links
const navLinks = document.querySelectorAll('.nav-link');

// Add click event listener to each link
navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default anchor behavior
        const targetId = this.getAttribute('href'); // Get the target section's ID
        const targetElement = document.querySelector(targetId); // Select the target element

        // Scroll to the target element
        targetElement.scrollIntoView({
            behavior: 'smooth' // Smooth scroll effect
        });
    });
});

</script>



