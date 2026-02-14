<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Booking</title>
    <?php require("inc/links.php")?>
    <style>
    .container {
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .message {
        font-size: 50px;
        color: #333;
        margin: 20px 0;
        opacity: 0;
        animation: animateMessage 0.5s forwards;
    }

    .circle {
        width: 200px;
        height: 200px;
        border: 2px solid #28a745;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        animation: animateCircle 2s forwards;
    }

    .done-icon {
        font-size: 100px;
        color: #28a745;
    }

    @keyframes animateCircle {
        0% {
            transform: scale(0);
        }
        100% {
            transform: scale(1);
        }
    }

    @keyframes animateMessage {
        100% {
            opacity: 1;
        }
    }
</style>
</head>
<body>
    <div class="container p-5">
        <div class="message">Everything Done !</div>
        <div class="circle">
            <div class="done-icon">&#10004;</div>
        </div>
        <div class="message">Thank you for booking from AY Hotel</div>
        <button type="submit">Confirm</button>
    </div>
</body>
</html>
