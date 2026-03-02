<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apple Pay Integration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f4f9;
        }

        .container {
            text-align: center;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }

        button {
            font-size: 16px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin: 10px;
        }

        #applePayButton {
            background-color: black;
            color: white;
            display: none; /* Initially hidden */
        }

        #normalPayButton {
            background-color: #007bff;
            color: white;
        }

        button:hover {
            opacity: 0.9;
        }

        .note {
            margin-top: 20px; 
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Complete Your Payment</h1>

        <!-- Apple Pay Button -->
        <button id="applePayButton">Pay with Apple Pay</button>

        <!-- Normal Pay Button -->
        <button id="normalPayButton">Pay with Credit Card</button>

        <p class="note">Apple Pay is supported on Apple devices only.</p>
    </div>

    <script>
        // Check if Apple Pay is available
        if (window.ApplePaySession && ApplePaySession.canMakePayments()) {
            document.getElementById('applePayButton').style.display = 'inline-block';

            const paymentRequest = {
                countryCode: 'SA',
                currencyCode: 'SAR',
                total: {
                    label: 'Fitness Basic',
                    amount: '10.00',
                },
                supportedNetworks: ['visa', 'masterCard', 'amex'],
                merchantCapabilities: ['supports3DS'],
                merchantIdentifier: 'merchant.fitnessbasis.sa',
            };

            const session = new ApplePaySession(1, paymentRequest);

            // Validate Merchant
            session.onvalidatemerchant = (event) => {
                fetch('/validateMerchant', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ validationURL: event.validationURL }),
                })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error('Merchant validation failed with status ' + response.status);
                        }
                        return response.json();
                    })
                    .then((merchantSession) => {
                        session.completeMerchantValidation(merchantSession);
                    })
                    .catch((error) => {
                        alert('Error validating merchant: ' + error.message);
                        console.error(error);
                    });
            };

            // Process Payment
            session.onpaymentauthorized = (event) => {
                fetch('/processPayment', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        applePayToken: event.payment.token,
                        amount: '10.00',
                        currency: 'SAR',
                    }),
                })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error('Payment processing failed with status ' + response.status);
                        }
                        return response.json();
                    })
                    .then((result) => {
                        if (result.status === 'success') {
                            session.completePayment(ApplePaySession.STATUS_SUCCESS);
                            alert('Payment Successful!');
                        } else {
                            session.completePayment(ApplePaySession.STATUS_FAILURE);
                            alert('Payment Failed: ' + result.message);
                        }
                    })
                    .catch((error) => {
                        alert('Error processing payment: ' + error.message);
                        console.error(error);
                    });
            };

            // Attach Apple Pay session to button
            document.getElementById('applePayButton').addEventListener('click', () => {
                session.begin();
            });
        } else {
            alert('Apple Pay is not supported on this device.');
        }

        // Normal Pay Button Event (Example)
        document.getElementById('normalPayButton').addEventListener('click', () => {
            alert('Redirecting to credit card payment...');
        });
    </script>
</body>
</html>
