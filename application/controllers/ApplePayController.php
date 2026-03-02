<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ApplePayController extends CI_Controller
{
    private $entityId = '8ac9a4c893de56d9019469449367481c';
    private $accessToken = 'OGFjOWE0Y2I5M2RlNTI1MDAxOTQxYjdiOWU3ZDY0NTd8anlwcHhhSkx4Q1U0cnA4PWVvNG4=';
    private $merchantId = 'merchant.fitnessbasis.sa';

    public function __construct()
    {
        parent::__construct();
    }
    
    public function index()
    {
     $this->load->view('home/apple_pay');
    }

    // Step 1: Validate Merchant
    public function validateMerchant()
    {
        $validationURL = $this->input->post('validationURL');

        if (!$validationURL) {
            echo json_encode(['status' => 'error', 'message' => 'Validation URL is missing']);
            return;
        }

        // Path to your .pem certificate file
        $certPath = '/assets/Apple/pay/merchant.pem';
        $keyPath = '/assets/Apple/pay/processing.pem';

        $ch = curl_init($validationURL);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSLCERT, $certPath); // Path to .pem file
        curl_setopt($ch, CURLOPT_SSLKEY, $keyPath);   // Path to key file (if needed)
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'merchantIdentifier' => $this->merchantId,
            'domainName' => $_SERVER['SERVER_NAME'], // Your server's domain name
            'displayName' => 'fitnessbasic',
        ]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($httpCode !== 200) {
            echo json_encode(['status' => 'error', 'message' => 'Merchant validation failed', 'details' => curl_error($ch)]);
            curl_close($ch);
            return;
        }

        curl_close($ch);

        // Return the validated merchant session to the client
        echo $response;
    }

    // Step 2: Process Apple Pay Payment
    public function processPayment()
    {
        $applePayToken = $this->input->post('applePayToken'); // Token from client
        $amount = $this->input->post('amount'); // Payment amount
        $currency = $this->input->post('currency'); // Currency (e.g., USD)

        if (!$applePayToken || !$amount || !$currency) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
            return;
        }

        // Prepare API request payload
        $postData = [
            'paymentType' => 'DB', // DB for direct debit
            'amount' => $amount,
            'currency' => $currency,
            'entityId' => $this->entityId,
            'paymentBrand' => 'APPLEPAY',
            'paymentToken' => json_encode($applePayToken),
        ];

        // Send request to HyperPay API
        $url = "https://test.oppwa.com/v1/payments"; // Use oppwa.com for production
        $response = $this->sendRequest($url, $postData);

        // Handle API response
        echo json_encode($response);
    }

    // Helper function to send HTTP request
    private function sendRequest($url, $postData)
    {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . $this->accessToken,
            "Content-Type: application/x-www-form-urlencoded",
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($httpCode !== 200) {
            return ['status' => 'error', 'message' => 'Payment failed', 'details' => curl_error($ch)];
        }

        curl_close($ch);

        return json_decode($response, true);
    }
     
    public function payment()
    {
        header('Content-Type: text/plain; charset=UTF-8');
        
        $payment_gateway = $this->db->query("SELECT * FROM tbl_payment_gateway")->row();
        
        
    
        $entity_id = $payment_gateway->apple_pay_id;
        $auth_token = $payment_gateway->bearer_token;
        $paymentType = 'APPLEPAY';
    
        $url = $payment_gateway->url;
    
        $formattedAmount = number_format((float)10, 2, '.', '');
    
        $uniqueTransactionId = preg_replace('/[^a-zA-Z0-9]/', '', 'test') . time();
        
        $data = http_build_query([
            "entityId" => $entity_id,
            "amount" => $formattedAmount,
            "currency" => "SAR",
            "paymentType" => "DB",
            "merchantTransactionId" => $uniqueTransactionId,
        ]);
        
                
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization:Bearer $auth_token"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
        $responseData = curl_exec($ch);
    
        if (curl_errno($ch)) {
            return json_encode([
                "status" => "error",
                "message" => "cURL error: " . curl_error($ch)
            ]);
        }
        curl_close($ch);
    
        $response = json_decode($responseData, true);
    
    
        if (isset($response['id'])) {
            
            header('Content-Type: text/html; charset=UTF-8');
            $this->session->set_userdata('payment_session_type', $paymentType);
            $this->load->view('home/payment', ['checkout_id' => $response['id'],'paymentType' => $paymentType]);
    
            return json_encode([
                "status" => "success",
                "message" => "Payment initiated successfully."
            ]);
        } else {
            $errorMessage = isset($response['result']['description']) ? $response['result']['description'] : "Failed to initiate payment. Please try again.";
            return json_encode([
                "status" => "error",
                "message" => $errorMessage
            ]);
        }
    
    }
}
