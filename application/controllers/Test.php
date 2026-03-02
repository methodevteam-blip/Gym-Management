<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {
    
    private $api_url = "test"; // "https://api.tabby.ai/api/v2/checkout";
    private $public_key = "test";  // "pk_test_0193f7d5-9035-0b28-3cb6-e3abb396b1db";
    private $merchant_code = "اساس اللياقةsau";
    
    public function __construct()
    {
        parent::__construct();
        
    }
    public function test_html()
    {
        $this->load->view('test');
    }
    public function create_session()
    {
        $data = [
            "payment" => [
                "amount" => "100",
                "currency" => "SAR",
                "description" => "string",
                "buyer" => [
                    "phone" => "500000001",
                    "email" => "card.success@tabby.ai",
                    "name" => "string",
                    "dob" => "2019-08-24"
                ],
                "order" => [
                    "reference_id" => "order_1231",
                    "items" => [
                        [
                            "title" => "string",
                            "quantity" => 1,
                            "unit_price" => "100.00"
                        ]
                    ]
                ]
            ],
            "lang" => "en",
            "merchant_code" => $this->merchant_code,
            "merchant_urls" => [
                "success" => base_url("test/success"),
                "cancel" =>  base_url("test/cancel"),
                "failure" => base_url("test/cancel"),
            ]
        ];

        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->public_key
        ]);

        // Execute cURL request
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            echo "cURL Error: " . curl_error($ch);
        }

        curl_close($ch);

        

        // Handle response
        print_r($response_data);
        if ($http_code === 200) {
            $response_data = json_decode($response, true);
        $webUrl = $response_data['configuration']['available_products']['installments'][0]['web_url']; 
            
            header("Location: $webUrl");
exit;
        } else {
            echo "Error: Unable to create session.";
        }
    }

    
    public function success() {
        echo "Payment successful!";
    }

    public function cancel() {
        echo "Payment cancelled!";
    }

    public function test()
    {
        // Generate a unique transaction ID
        // $uniqueTransactionId = uniqid('txn_');

        // // Define your entity_id and amount (you can fetch these dynamically)
        // $entity_id = '8ac7a4c793b51da00193b5a5496b0133'; // Example entity_id
        // $amount = 399.00; // Example amount

        // // Format the amount
        // $formattedAmount = number_format($amount, 2, '.', '');

        // // Prepare the payment data
        // $data = [
        //     'entity_id' => $entity_id,
        //     'amount' => $formattedAmount,
        //     'currency' => 'SAR',
        //     'paymentType' => 'DB',
        //     'testMode' => 'EXTERNAL',
        //     'merchantTransactionId' => $uniqueTransactionId
        // ];

        // Pass the checkout_id and payment data to the view
        $this->load->view('home/payment', ['checkout_id' => '3C1C7FE807DE3667C1C3EF2B7710FD78.prod02-vm-tx04', 'paymentData' => $data]);
    }
    


// function initiatePayment() {
//     // Payment gateway details
//     $entity_id = '8ac9a4cb93de525001941b7d799e645f';
//     $url = "https://eu-prod.oppwa.com/v1/checkouts";
//     $auth_token = "OGFjOWE0Y2I5M2RlNTI1MDAxOTQxYjdiOWU3ZDY0NTd8anlwcHhhSkx4Q1U0cnA4PWVvNG4=";

//     // Payment data
//     $data = http_build_query([
//         "entityId" => $entity_id,
//         "amount" => "5.00",
//         "currency" => "SAR",
//         "paymentType" => "DB",
//         "merchantTransactionId" => "txn_" . time(),
//         "customer.email" => "testuser@example.com",
//         "billing.street1" => "123 Test Street",
//         "billing.city" => "Riyadh",
//         "billing.state" => "Riyadh",
//         "billing.country" => "SA",
//         "billing.postcode" => "12345",
//         "customer.givenName" => "John",
//         "customer.surname" => "Doe"
//     ]);

//     // Initialize cURL
//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $url);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, [
//         "Authorization:Bearer $auth_token"
//     ]);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); // Secure
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_VERBOSE, true); // Debugging

//     // Execute cURL
//     $responseData = curl_exec($ch);

//     if (curl_errno($ch)) {
//         $errorDetails = curl_error($ch);
//         error_log("cURL Error: $errorDetails");
//         echo "cURL Error: " . $errorDetails;
//         curl_close($ch);
//         return;
//     }
//     curl_close($ch);

//     // Decode and process the response
//     $response = json_decode($responseData, true);

//     if (!empty($response['id'])) {
//         echo "Payment initiated successfully. Checkout ID: " . $response['id'];
//     } else {
//         $errorMessage = $response['result']['description'] ?? "Unknown error occurred.";
//         echo "Payment failed: " . $errorMessage;
//         error_log("Payment Error: " . json_encode($response));
//     }
// }


public function whatapps()
{
$phoneNumberId = "101849572666925";
$accessToken = "EAAcs7xebeuABO9ltbV30oymlvLqBpaqZBLJ6VZBsXnj17OuYLZAgJ344gIdjdYgZAd0zrL3xQayMJNKEAvP7cF7FwMWZB2ZBNMmfq5w2j5bNjuwX9agedZCz7ZC9LSzyrqVqXqeonKlLdE9LEIto0svAPQ2jHYZCOBl4XEFetZBRYUsgjJsxiARJ6F88KlS6GuY12wlvMGSYjIjEcuG5BlI09ZClskHwgMZD";
$recipientNumber = "923441312900"; // Recipient's phone number
$fileUrl = "https://your-server.com/path-to/invoice.pdf";

$url = "https://graph.facebook.com/v17.0/$phoneNumberId/messages";

$data = [
    "messaging_product" => "whatsapp",
    "to" => $recipientNumber,
    "type" => "document",
    "document" => [
        "link" => $fileUrl,
        "filename" => "invoice.pdf"
    ]
];

$headers = [
    "Authorization: Bearer $accessToken",
    "Content-Type: application/json"
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

echo "Response: " . $response;

}


    private $tamaraApiUrl = 'https://api.tamara.co'; // Sandbox URL
    private $apiKey = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhY2NvdW50SWQiOiIwZTE0YzRhOS02ZmFiLTRmZDUtOTg4Ni01OGI0YTQ0NTQwZDYiLCJ0eXBlIjoibWVyY2hhbnQiLCJzYWx0IjoiZmM5N2IzMmUtNDIzNC00ZDIzLWExZjAtNjZiZTBmYTdhNjA0Iiwicm9sZXMiOlsiUk9MRV9NRVJDSEFOVCJdLCJpc010bHMiOmZhbHNlLCJpYXQiOjE3MzgwMTAxNzUsImlzcyI6IlRhbWFyYSBQUCJ9.aHL9IyAmFCxSCw14AJaek4QFZq-In3R73tG1AKMjRAnkEupbr9H4IsQj6e1R7hbMmEjGdAzV-6Ugte0exnGlQ6OWUKTYE949aMFk5vmVk6VTUgrlE2jqoRHBA4ExZOJHEFz24GF61OZ53K8zpWkb9QiEt4hEfW5zjGW0fHeyoQwL13vyg0bIzt7F_cZu5hbiaDVzDnFN3-lc1znwV0L_sBAN-6d-TQGaYW2V78KBCbmMf7T4B3qID9DDG-obJbXp1fHDamw9UKA58n5AJ2-5G0y4cZpByuvedsSoUZKgh3SXr4Vvc3FM8fBIRcnKMUE_Uf5VN0mKgjEaX_v5BbQJUA'; // Replace with your Tamara API key

    public function createSplitPayment() {
    
    // Order details
    $data = array(
    "total_amount" => array(
        "amount" => 300,
        "currency" => "SAR"
    ),
    "shipping_amount" => array(
        "amount" => 0,
        "currency" => "SAR"
    ),
    "tax_amount" => array(
        "amount" => 0,
        "currency" => "SAR"
    ),
    "order_reference_id" => "1231234123-abda-fdfe--afd31241",
    "items" => array(
        array(
            "name" => "Lego City 8601",
            "type" => "Digital",
            "reference_id" => "123",
            "sku" => "SA-12436",
            "quantity" => 1,
            "total_amount" => array(
                "amount" => 100,
                "currency" => "SAR"
            )
        )
    ),
    "consumer" => array(
        "email" => "customer@email.com",
        "first_name" => "Mona",
        "last_name" => "Lisa",
        "phone_number" => "566027755"
    ),
    "country_code" => "SA",
    "description" => "lorem ipsum dolor",
    "merchant_url" => array(
        "cancel" => "http://awesome-qa-tools.s3-website.me-south-1.amazonaws.com/#/cancel",
        "failure" => "http://awesome-qa-tools.s3-website.me-south-1.amazonaws.com/#/fail",
        "success" => "http://awesome-qa-tools.s3-website.me-south-1.amazonaws.com/#/success",
        "notification" => "https://store-demo.com/payments/tamarapay"
    ),
    "payment_type" => "PAY_BY_INSTALMENTS",
    "instalments" => 3,
    "billing_address" => array(
        "city" => "Riyadh",
        "country_code" => "SA",
        "first_name" => "Mona",
        "last_name" => "Lisa",
        "line1" => "3764 Al Urubah Rd"
    ),
    "shipping_address" => array(
        "city" => "Riyadh",
        "country_code" => "SA",
        "first_name" => "Mona",
        "last_name" => "Lisa",
        "line1" => "3764 Al Urubah Rd"
    )
);
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL            => $this->tamaraApiUrl . '/checkout',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ],
        CURLOPT_POSTFIELDS     => json_encode($data)
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($httpCode == 200) {
        $responseData = json_decode($response, true);
        redirect($responseData['checkout_url']);
    } else {
        echo "Split payment creation failed: " . $response;
    }
}





}
