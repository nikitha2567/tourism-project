<?php
// Simulate booking data (normally from form or database)
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : "Guest";
$booking_id = rand(100000, 999999);
$date = date("d M Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmed</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            color: #28a745;
        }

        .details {
            margin: 20px 0;
            font-size: 18px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #4facfe;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #007bff;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="card">
    <h1>🎉 Booking Confirmed!</h1>
    <p>Thank you, <strong><?php echo $name; ?></strong>!</p>

    <div class="details">
        <p><strong>Booking ID:</strong> <?php echo $booking_id; ?></p>
        <p><strong>Date:</strong> <?php echo $date; ?></p>
    </div>

    <p>We look forward to serving you. A confirmation has been sent.</p>

    <a href="index.html" class="btn">Back to Home</a>
</div>

</body>
</html>