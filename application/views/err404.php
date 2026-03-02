<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@600;900&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/4b9ba14b0f.js" crossorigin="anonymous"></script>
    <title>404</title>
  </head>
  <style>
*{
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}    
    .mainbox {
      background-color: #fff;
      margin: auto;
      height: 600px;
      width: 600px;
      position: relative;
    }
    
      .err {
        color: <?=$themes->color_6;?>;
        font-family: 'Nunito Sans', sans-serif;
        font-size: 11rem;
        position:absolute;
        left: 20%;
        top: 8%;
      }
    
    .far {
      position: absolute;
      font-size: 8.5rem;
      left: 42%;
      top: 15%;
      color: #2c5f7d;
    }
    
     .err2 {
        color: #2c5f7d;
        font-family: 'Nunito Sans', sans-serif;
        font-size: 11rem;
        position:absolute;
        left: 68%;
        top: 8%;
      }
    
    .msg {
        text-align: center;
        font-family: 'Nunito Sans', sans-serif;
        font-size: 1.6rem;
        position:absolute;
        left: 16%;
        top: 45%;
        color: #2c5f7d;
        width: 75%;
      }
    
    a {
      text-decoration: none;
    color: #2c5f7d;
    }
    
    a:hover {
        color: #2c5f7d;
      transition: all 0.2s ease-in-out;
    }
</style>
  <body>
<div class="mainbox">
      <div class="err">4</div>
      <i class="far fa-question-circle fa-spin"></i>
      <div class="err2">4</div>
      <div class="msg">Page Not Found!<p><a href="<?php echo base_url(); ?>">Go Back to Home.</a></p></div>
</div>
</body>
</html>