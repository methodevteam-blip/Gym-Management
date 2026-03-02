<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="<?php echo base_url();?>assets/home/assets/css/payment.css" rel="stylesheet">
    <title>Payment</title>
</head>

<body>
    <?php 
$paymentType = strtoupper($paymentType); // Convert to uppercase
?>
    <!-- Debugging: Print the checkout_id to check if it's passed correctly -->
 

    <!-- Include the payment widget script dynamically with the checkout ID -->
    <script async src="https://eu-prod.oppwa.com/v1/paymentWidgets.js?checkoutId=<?php echo $checkout_id; ?>"></script>

    <!-- Payment Form (This will show the card input fields and other options) -->
    <form action="https://fitnessbasis.sa/home/userhome" class="paymentWidgets" data-brands="<?=$paymentType?>"></form>

<!--data-brands="MADA VISA MASTER ANEX"-->
    <!--<script type="text/javascript">-->
    <!--    var wpwlOptions = {-->
    <!--        paymentTarget: "_top",-->
    <!--        locale: "ar"-->
    <!--    }-->
    <!--</script>-->
</body>
</html>
