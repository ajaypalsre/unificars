<?php
/**
 * Razorpay Signature Generator for Testing
 * 
 * This script helps you generate valid Razorpay signatures for testing
 * the payment verification endpoint without using actual Razorpay checkout.
 */

// Configuration - Update these values
$razorpayKeySecret = '5F3ivNxJYCVvk25HhXE6CSOG'; // From your .env file
$orderId = 'order_S9IQwetDdcU8Vf'; // From create-order API response
$paymentId = 'pay_test123456789'; // Any test payment ID

// Generate signature
$message = $orderId . '|' . $paymentId;
$signature = hash_hmac('sha256', $message, $razorpayKeySecret);

?>
<!DOCTYPE html>
<html>

<head>
    <title>Razorpay Signature Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #3399cc;
            margin-top: 0;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .result {
            background: #f0f8ff;
            padding: 15px;
            border-radius: 4px;
            border-left: 4px solid #3399cc;
            margin-top: 20px;
        }

        .code {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            overflow-x: auto;
            margin-top: 15px;
        }

        button {
            background: #3399cc;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #2277aa;
        }

        .success {
            color: #28a745;
        }

        .info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 4px;
            border-left: 4px solid #ffc107;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Razorpay Signature Generator</h1>

        <div class="info">
            <strong>Instructions:</strong>
            <ol>
                <li>Update the variables in this PHP file with your actual values</li>
                <li>Refresh this page to generate a new signature</li>
                <li>Copy the generated values and use them in Postman</li>
            </ol>
        </div>

        <div class="input-group">
            <label>Razorpay Key Secret:</label>
            <input type="text" value="<?php echo htmlspecialchars($razorpayKeySecret); ?>" readonly>
        </div>

        <div class="input-group">
            <label>Order ID:</label>
            <input type="text" value="<?php echo htmlspecialchars($orderId); ?>" readonly>
        </div>

        <div class="input-group">
            <label>Payment ID:</label>
            <input type="text" value="<?php echo htmlspecialchars($paymentId); ?>" readonly>
        </div>

        <div class="result">
            <strong class="success">✅ Generated Signature:</strong>
            <div class="code">
                <?php echo $signature; ?>
            </div>
        </div>

        <div class="result">
            <strong>Complete Postman Request Body:</strong>
            <div class="code">{
                "razorpay_order_id": "
                <?php echo $orderId; ?>",
                "razorpay_payment_id": "
                <?php echo $paymentId; ?>",
                "razorpay_signature": "
                <?php echo $signature; ?>"
                }
            </div>
        </div>

        <div class="result">
            <strong>Calculation Details:</strong>
            <div class="code">Message:
                <?php echo $message; ?>

                Algorithm: HMAC-SHA256
                Secret:
                <?php echo $razorpayKeySecret; ?>
                Signature:
                <?php echo $signature; ?>
            </div>
        </div>
    </div>
</body>

</html>