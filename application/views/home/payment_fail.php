<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
        }
        .message {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 20px;
            font-size: 18px;
            background-color: #f44336;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {
            background-color: #e53935;
        }
    </style>
</head>
<body>

    <div class="message">
        <h1><?=lang('fail_heading');?></h1>
        <p><?=lang('fail_message');?></p>
    </div>
    <a href="<?=base_url();?>" class="btn">Go to Homepage</a>

</body>
</html>
