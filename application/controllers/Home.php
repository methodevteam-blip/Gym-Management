<?php
 session_start();
defined('BASEPATH') OR exit('No direct script access allowed');
include('assets/POS/phpqrcode/qrlib.php');

class Home extends CI_Controller {
    // tabby
    private $api_url = "https://api.tabby.ai/api/v2/";
    private $public_key = "pk_0193f7d5-9035-0b28-3cb6-e3aad1cf9827";
    private $secret_key = "sk_0193f7d5-9035-0b28-3cb6-e3ab1d51a0bb";
    private $merchant_code = "Fitnessbase";
    // tamara
    private $tamaraApiUrl = 'https://api.tamara.co/checkout';
    private $apiKey = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhY2NvdW50SWQiOiIwZTE0YzRhOS02ZmFiLTRmZDUtOTg4Ni01OGI0YTQ0NTQwZDYiLCJ0eXBlIjoibWVyY2hhbnQiLCJzYWx0IjoiZmM5N2IzMmUtNDIzNC00ZDIzLWExZjAtNjZiZTBmYTdhNjA0Iiwicm9sZXMiOlsiUk9MRV9NRVJDSEFOVCJdLCJpc010bHMiOmZhbHNlLCJpYXQiOjE3MzgwMTAxNzUsImlzcyI6IlRhbWFyYSBQUCJ9.aHL9IyAmFCxSCw14AJaek4QFZq-In3R73tG1AKMjRAnkEupbr9H4IsQj6e1R7hbMmEjGdAzV-6Ugte0exnGlQ6OWUKTYE949aMFk5vmVk6VTUgrlE2jqoRHBA4ExZOJHEFz24GF61OZ53K8zpWkb9QiEt4hEfW5zjGW0fHeyoQwL13vyg0bIzt7F_cZu5hbiaDVzDnFN3-lc1znwV0L_sBAN-6d-TQGaYW2V78KBCbmMf7T4B3qID9DDG-obJbXp1fHDamw9UKA58n5AJ2-5G0y4cZpByuvedsSoUZKgh3SXr4Vvc3FM8fBIRcnKMUE_Uf5VN0mKgjEaX_v5BbQJUA';
     
    public function __construct() {
       
        parent::__construct();
        
        date_default_timezone_set('Asia/Riyadh');
        $this->load->model('Home_model');
        $this->load->model('Reservation_model');
        $this->load->library('form_validation');
        $this->load->library('email');
    }
    
    public function setlanguage($language = ''){
    
    if ($language == "english") {
        $language = "english";
        $_SESSION["language"] = $language;
    }else{
         $language = "arabic";
          $_SESSION["language"] = $language;
    }
    redirect($_SERVER["HTTP_REFERER"]);
   }
    
    public function index(){
     $data['categories'] = $this->db->query("SELECT * FROM tbl_categories WHERE del_status='Live'")->result();
     $data['goods'] = $this->db->query("SELECT * FROM tbl_goods WHERE del_status='Live'")->result();
     $this->load->view('home/index',$data);
    }
    
    public function forgot_password()
    {
     $this->load->view('home/forgot_password');
    }
    
   public function send_reset_email()
   {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('exception_reset', validation_errors());
        redirect('home/forgot_password');
    } else {
        $email = $this->input->post('email');

        $user = $this->db->get_where('tbl_customers_session', ['email' => $email])->row();

        if (!$user) {
            $this->session->set_flashdata('exception_reset', 'Email not found!');
            redirect('home/forgot_password');
        }

        $new_password = bin2hex(random_bytes(4));

        // $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $this->db->where('email', $email)->update('tbl_customers_session', ['password' => $new_password]);

        $this->send_email($email, $new_password);

        $this->session->set_flashdata('exception_sussess', 'Your new password has been sent to your email.');
        redirect('home/forgot_password');
    }
}

    private function send_email($to, $new_password)
    {
    $subject = 'Password Reset Successfully';
    $this->load->library('email');
    
    $names = 'Fitness Basis';
    $email = 'info@fitnessbasis.sa';
    $mailto = $to;
    
    $msg = '<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #ddd3;
            height: 100vh;
            vertical-align: middle;
            display: flex;
            font-family: Muli;
            font-size: 14px;
        }
        .card {
            margin: auto;
            width: 38%;
            max-width:600px;
            padding: 4vh 0;
            box-shadow: 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            border-top: 3px solid #2a879e;
            border-bottom: 3px solid #2a879e;
            border-left: none;
            border-right: none;
        }
        @media(max-width:768px) {
            .card {
                width: 90%;
            }
        }
        .title {
            color: #2a879e;
            font-weight: 600;
            margin-bottom: 2vh;
            padding: 0 8%;
            font-size: 28px;
        }
        #details {
            font-weight: 400;
        }
        .info {
            padding: 10px;
            border: 2px solid #2a879e;
            border-radius: 15px;
            box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
        }
        .footer {
            padding: 0 8%;
            font-size: 18px;
            text-align: center;
            margin-top: 10px;
        }
        .footer img {
            height: 5vh;
        }
        .footer a {
            color: rgb(252, 103, 49);
        }
    </style>
    </head>
    <body>
    <div class="card">
       <h1 style="text-align: center;" class="text-center">Password Reset</h1>
<div style="text-align: center;" class="title">Your Password Has Been Reset Successfully</div>

        <div class="info">
            <div class="row">
                <div class="col-12">
                    <p>Your new password is: <strong>' . $new_password . '</strong></p>
                    <p>Please click here to login: <a href="' . base_url() . 'home/signin">Login Now</a></p>
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="row">
                <div class="col-12 mt-2">© ' . date("Y") . ' Fitness Basis</div>
            </div>
        </div>
    </div>
    </body>';

    $config['protocol'] = 'SMTP';
    $config['smtp_host'] = 'mail.fitnessbasis.sa';
    $config['smtp_port'] = '465';
    $config['smtp_user'] = 'info@fitnessbasis.sa';
    $config['smtp_pass'] = 'fitnessbasis123!@#';
    $config['charset'] = "UTF-8";
    $config['mailtype'] = "html";
    $config['priority'] = 1;
    $config['newline'] = "\r\n";
    $config['wordwrap'] = TRUE;

    $this->load->library('email', $config);
    
    $this->email->from($email, $names);
    $this->email->to($mailto);
    $this->email->subject($subject);
    $this->email->message($msg);
    
    if ($this->email->send()) {
        $this->session->set_flashdata('exception', 'Email sending successfully');
    } else {
        $this->session->set_flashdata('exception', 'Email sending failed');
    }
}

    public function privacypolicy()
    {
         $this->load->view('home/privacy-policy'); 
    }
    
    public function reservation()
    {
        $payment = 'cash';
        if($this->input->post('submit')) {
            
            $payment = $this->input->post($this->security->xss_clean('payment_method'));
            $good_id = $this->input->post($this->security->xss_clean('good_id'));
            $total = $this->input->post($this->security->xss_clean('total'));
        
        
            $this->db->select("tbl_subcategories.sub_cat_name");
            $this->db->from('tbl_goods');
            $this->db->join('tbl_subcategories', 'tbl_goods.sub_cat_id = tbl_subcategories.id', 'left');
            $this->db->where('tbl_goods.id', $good_id);
            $sub_cat_name = $this->db->get()->row();
            
            $discount_details = [];

            // Check and add only valid values
            if ($this->input->post('discount_type')) {
                $discount_details['discount_type'] = $this->input->post($this->security->xss_clean('discount_type'));
            }
            
            if ($this->input->post('discount_value')) {
                $discount_details['discount_value'] = $this->input->post($this->security->xss_clean('discount_value'));
            }
            
            if ($this->input->post('card_no')) {
                $discount_details['card_no'] = $this->input->post($this->security->xss_clean('card_no'));
            }
            
            if ($this->input->post('discount_amount')) {
                $discount_details['discount_amount'] = $this->input->post($this->security->xss_clean('discount_amount'));
            }

            $data=array();
            $data['start_date'] = $this->input->post($this->security->xss_clean('start_date'));
            $data['end_date'] = $this->input->post($this->security->xss_clean('end_date'));
            $data['special_requirement'] = $this->input->post($this->security->xss_clean('special_requirement'));
            $data['goods_id'] = $this->input->post($this->security->xss_clean('good_id'));
            $data['user_id'] = $this->input->post($this->security->xss_clean('user_id'));
            $data['no_of_days'] = $this->input->post($this->security->xss_clean('no_of_days'));
            if($data['no_of_days'] > 350 ){
                $data['freeze_limit'] = 2;
            }
            $data['price'] = $this->input->post($this->security->xss_clean('price'));
            $data['total'] = $this->input->post($this->security->xss_clean('total'));
            $data['status'] = 'Pending';
            $data['payment_method'] = $this->input->post($this->security->xss_clean('payment_method'));
            $data['del_status'] = 'Live';
            $data['payment_status'] = 'Unpaid';
            $data['tax'] = 'yes';
            $data['tax_method'] = 'inclusive';
            $data['percentage'] = 15;
            $data['vat'] = number_format($data['total'] / 115 * 15,2);
            $data['g_total'] = $this->input->post($this->security->xss_clean('total'));
            $data['discount_details'] = !empty($discount_details) ? json_encode($discount_details, JSON_UNESCAPED_UNICODE) : null;
            $lastID = $this->Home_model->insert($data,'tbl_reservation');
            
            
            $seller_name = 'Fitness Basic';
            $vat_registration_number = '00000000';
            $invoice_datetimez =  date('Y-m-d H:i:s');
            $invoice_amount =   $data['total'];
            $invoice_subtotal =   $data['total'];
            $itm =  $data['vat'];
            
    $result = chr(1) . chr( strlen($seller_name) ) . $seller_name;
    $result.= chr(2) . chr( strlen($vat_registration_number) ) . $vat_registration_number;
    $result.= chr(3) . chr( strlen($invoice_datetimez) ) . $invoice_datetimez;
    $result.= chr(4) . chr( strlen($invoice_amount) ) . $invoice_amount;
    $result.= chr(5) . chr( strlen($itm) ) . $itm;
    $results =  base64_encode($result);
    
    $path = 'assets/POS/qr_images/';
    $file = $path.$id.".png";
    $ecc = 'L';
    $pixel_Size = 6.5;
    $frame_size = 6.5;
    QRcode::png($results, $file, $ecc, $pixel_Size, $frame_size);
           
        $sale_no_update_array = array('qr_code'=>$file);
        $this->db->where('id', $lastID);
        $this->db->update('tbl_reservation', $sale_no_update_array);
            
        }
        if($payment != 'cash'){
             if($payment === 'Tabby'){
                 $error = $this->tabby_payment($payment,$total,$sub_cat_name->sub_cat_name,$lastID);
             }elseif($payment === 'Tamara'){
                 $error = $this->tamara_payment($payment,$total,$sub_cat_name->sub_cat_name,$lastID);
             }else{
                $error = $this->payment($payment,$total,$sub_cat_name->sub_cat_name,$lastID);
             }
            
            
        }else{
             redirect('home/userhome');
        }
    }
    
    public function signin()
    {
        if ($this->session->userdata('customer_name') || $this->session->userdata('customer_id')) {
            redirect('home/userhome');
        }
       if($this->input->post('submit')) {
        $this->form_validation->set_rules('customer_no', lang('phone'), 'required|max_length[12]|min_length[10]');
        $this->form_validation->set_rules('password', lang('password'), "required|max_length[25]|min_length[8]");
        if ($this->form_validation->run() == TRUE) {
            $customer_no = $this->input->post($this->security->xss_clean('customer_no'));
            $password = $this->input->post($this->security->xss_clean('password'));
            $user_information = $this->Home_model->getCustomerInformation($customer_no, $password);
            //If user exists
            if ($user_information) {
                //If the user is Active
                    $login_session = array();
                    $login_session['customer_id'] = $user_information->id;
                    $login_session['customer_name'] = $user_information->name;
                    $this->session->set_userdata($login_session);
                    redirect('home/index');
                }else{
                $this->session->set_flashdata('exception_login', 'Incorrect Phone/Password');
            }}}
             $this->load->view('home/signin');
   }
   
    public function logout()
    {
        $this->session->unset_userdata('customer_name');
        $this->session->unset_userdata('customer_id');
        redirect('home/index');
    }
    
    public function register()
    {
        if ($this->session->userdata('customer_name') || $this->session->userdata('customer_id')) {
            redirect('home/userhome');
        }
        if($this->input->post('submit')) {
        $this->form_validation->set_rules('name', lang('name'), "required");
        $this->form_validation->set_rules('surname', lang('surname'), "required");
        $this->form_validation->set_rules('phone', lang('phone'), 'required|max_length[15]|min_length[10]|is_unique[tbl_customers_session.phone]');
        $this->form_validation->set_rules('email', lang('email'), "required|valid_email|max_length[50]|is_unique[tbl_customers_session.email]");
        $this->form_validation->set_rules('city', lang('city'));
        $this->form_validation->set_rules('state', lang('state'));
        $this->form_validation->set_rules('country', lang('country'));
        $this->form_validation->set_rules('postal_code', lang('postal_code'));
        $this->form_validation->set_rules('address', lang('address'));
        $this->form_validation->set_rules('national_id', lang('national_id'), "required|max_length[12]|min_length[8]");
    $this->form_validation->set_rules('password', lang('password'), "required|max_length[12]|min_length[8]", [
    'required' => lang('required'),
    'max_length' => lang('max_length'),
    'min_length' => lang('min_length')
]);
        $this->form_validation->set_rules('c_password', lang('password'), "required|matches[password]");
        if ($this->form_validation->run() == TRUE) {
            $number = $this->input->post($this->security->xss_clean('phone'));
            $email = $this->input->post($this->security->xss_clean('email'));
            $customerinfo = $this->db->query("SELECT * FROM tbl_customers_session WHERE phone=$number")->row();
        if(!$customerinfo){
            $customer_info = array();
            $customer_info['name'] = $this->input->post($this->security->xss_clean('name'));
             $customer_info['surname'] = $this->input->post($this->security->xss_clean('surname'));
            $customer_info['phone'] = $number;
            $customer_info['national_id'] = $this->input->post($this->security->xss_clean('national_id'));
            $customer_info['email'] = $email;
            $customer_info['city'] = $this->input->post($this->security->xss_clean('city'));
            $customer_info['state'] = $this->input->post($this->security->xss_clean('state'));
            $customer_info['country'] = $this->input->post($this->security->xss_clean('country'));
            $customer_info['postal_code'] = $this->input->post($this->security->xss_clean('postal_code'));
               $customer_info['address'] = $this->input->post($this->security->xss_clean('address'));
            $customer_info['password'] = $this->input->post($this->security->xss_clean('password'));
            $last_id = $this->Home_model->insert($customer_info , 'tbl_customers_session');
            $login_session = array();
            $login_session['customer_id'] = $last_id;
            $login_session['customer_name'] = $customer_info['name'];
            $this->session->set_userdata($login_session);
             redirect('home/index');
        }else{
            $this->session->set_flashdata('exception_signup', 'You are Already Signup');
        }   
        }}
        $this->load->view('home/register');
    }
    
    public function toggleFreezeStatus()
    {
        $id = $this->input->post('id', true);
        $status = $this->input->post('status', true);
    
        if (!$id || !$status) {
            echo json_encode(['success' => false, 'message' => 'Invalid request.']);
            return;
        }
        $this->db->select('freeze_limit, freeze'); // Sirf freeze_limit column ko select karein
        $this->db->where('id', $id); // ID condition lagayein
        $result = $this->db->get('tbl_reservation')->row_array();
    if($status == 'enabled'){
        $updateData = [
            'freeze_status' => $status,
            'freeze' => ($result->freeze_limit == 1)? 1 : ($result->freeze == 1)? '1' : '2',
            'enable_date' => date('Y-m-d H:i:s')
        ];
    }else{
        $updateData = [
            'freeze_status' => $status,
            'freeze_date' => date('Y-m-d H:i:s')
        ];
    }
    
        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_reservation', $updateData); 
    
        if ($updated) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status.']);
        }
    }

    public function userhome()
    {
        $result = '';
        $id = $this->input->get('id');
        $resourcePath = $this->input->get('resourcePath');
        if($resourcePath){
            $result = $this->Online_Payment_Status($resourcePath,$id);
        }
        
        if ($result['status'] === 'success') {
            $base_url = base_url('home/userhome');
            redirect($base_url);
            exit; 
        }
        if($this->input->post('submit')) {
    // Set an error flash message initially
    $this->session->set_flashdata('exception_error', true);
    
    // Set form validation rules for required fields
    $this->form_validation->set_rules('name', lang('name'), "required");
    $this->form_validation->set_rules('surname', lang('surname'), "required");
    $this->form_validation->set_rules('national_id', lang('national_id'), "required");
    $this->form_validation->set_rules('phone', lang('phone'), "required");
    $this->form_validation->set_rules('email', lang('email'), "required|valid_email");
    $this->form_validation->set_rules('city', lang('city'), "required");
    $this->form_validation->set_rules('state', lang('state'), "required");
    $this->form_validation->set_rules('country', lang('country'), "required");
    $this->form_validation->set_rules('postal_code', lang('postal_code'));
    $this->form_validation->set_rules('address', lang('address'), "required");

    if ($this->form_validation->run() == TRUE) {
        // Retrieve the customer ID from session
        $id = $this->session->userdata("customer_id");
        
        // Prepare customer info array using XSS clean input data
        $customer_info = array();
        $customer_info['name']        = $this->input->post($this->security->xss_clean('name'));
        $customer_info['surname']     = $this->input->post($this->security->xss_clean('surname'));
        $customer_info['national_id'] = $this->input->post($this->security->xss_clean('national_id'));
        $customer_info['phone']       = $this->input->post($this->security->xss_clean('phone'));
        $customer_info['email']       = $this->input->post($this->security->xss_clean('email'));
        $customer_info['city']        = $this->input->post($this->security->xss_clean('city'));
        $customer_info['state']       = $this->input->post($this->security->xss_clean('state'));
        $customer_info['country']     = $this->input->post($this->security->xss_clean('country'));
        $customer_info['postal_code'] = $this->input->post($this->security->xss_clean('postal_code'));
        $customer_info['address']     = $this->input->post($this->security->xss_clean('address'));

        // Update the customer session record in the database
        $this->db->WHERE('id', $id);
        $this->db->update('tbl_customers_session', $customer_info);

        // Update the session with the new customer name
        $login_session['customer_name'] = $customer_info['name'];
        $this->session->set_userdata($login_session);

        // Set a success flash message
        $this->session->set_flashdata('exception_update', 'updated successfully');
    }
}

        if($this->input->post('submit_password')) {
        $this->session->set_flashdata('exception_error', true);
        $id = $this->session->userdata("customer_id");
        $this->form_validation->set_rules('old_password', 'Old Password', "required");
        $this->form_validation->set_rules('password', lang('password'), "required|max_length[25]|min_length[8]");
        if ($this->form_validation->run() == TRUE) {
            
            $old_password =  $this->db->query("SELECT * FROM tbl_customers_session WHERE id=$id")->row();
            if($old_password->password == $this->input->post($this->security->xss_clean('old_password'))){
            $customer_info = array();
            $customer_info['password'] = $this->input->post($this->security->xss_clean('password'));
            $this->db->WHERE('id',$id);
            $this->db->update('tbl_customers_session',$customer_info);
            $this->session->set_flashdata('exception_update', 'updated successfully');
            }else{
                $this->session->set_flashdata('exception_not_update', 'Old Password not match');
            }
        }}
        if($this->session->userdata('customer_name') || $this->session->userdata('customer_id')) {
             $id = $this->session->userdata('customer_id');
             $data =array();
             $data['reservation'] = $this->db->query("SELECT * FROM tbl_reservation WHERE del_status='Live' AND user_id=$id")->result();
             $data['customer'] = $this->db->query("SELECT * FROM tbl_customers_session WHERE id=$id")->row();
             $this->load->view('home/userhome',$data);
        }else{
            redirect('home/signin');
        }
       
    }

    function Online_Payment_Status($path,$checkout_id)
    {
    
    $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id='$checkout_id'")->row();
    $payment_gateway = $this->db->query("SELECT * FROM tbl_payment_gateway WHERE status = 'enable'")->row();
    if (!$payment_gateway) {
        return json_encode(["status" => "error", "message" => "Payment gateway configuration not found."]);
    }
    

    $url = $payment_gateway->site_url . $path;
    if ($details->payment_type == 'mada') {
        $url .= "?entityId=" . $payment_gateway->mada_id;
    } else {
        $url .= "?entityId=" . $payment_gateway->mastercard_id;
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer ' . $payment_gateway->bearer_token
    ));
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $responseData = curl_exec($ch);

    if (curl_errno($ch)) {
        return json_encode(["status" => "error", "message" => curl_error($ch)]);
    }

    curl_close($ch);

    $response = json_decode($responseData, true);

    if (isset($response['result']['code']) ) { 
    $resultCode = $response['result']['code'];
    $resultDescription = $response['result']['description'];
    
    $successCodes = ["000.000.000", "000.100.110"];

    if (in_array($resultCode, $successCodes)) {
        
        $reservation_data =array();
         $reservation_data['payment_status'] = 'Paid';
         $reservation_data['status'] = 'Confirmed';

        $this->Home_model->updateInformationById($details->reservation_id,'tbl_reservation',$reservation_data);
        return json_encode([
            "status" => "success",
            "code" => $resultCode,
            "description" => $resultDescription
        ]);
    } else {
        $reservation_data =array();
         $reservation_data['payment_status'] = 'Failed';
         $reservation_data['status'] = 'Cancel';

        $this->Home_model->updateInformationById($details->reservation_id,'tbl_reservation',$reservation_data);
        return json_encode([
            "status" => "failed",
            "code" => $resultCode,
            "description" => $resultDescription
        ]);
    }
}else {
        return json_encode(["status" => "error", "message" => "Unable to fetch payment status."]);
    }
}

    public function deletedetails($id)
    {
         $id = $this->custom->encrypt_decrypt($id, 'decrypt');
         $sec_id = $this->session->userdata("customer_id");
         $data =array();
         $data['del_status'] = 'delete';
         $this->Home_model->updateInformation($data, $id,$sec_id,"tbl_reservation");
         $this->session->set_flashdata('exception', lang('delete_success'));
         redirect('home/userhome');
    }

    function payment($pay, $amt, $unique, $lastID)
    {
        header('Content-Type: text/plain; charset=UTF-8');
        
        $user_id = $this->session->userdata('customer_id');
        $customer = $this->db->query("SELECT * FROM tbl_customers_session WHERE id = ?", [$user_id])->row();
        
         if (!$customer ) {
            return json_encode([
                "status" => "error",
                "message" => "Customer information invalid."
            ]);
        }
        
        $payment_gateway = $this->db->query("SELECT * FROM tbl_payment_gateway")->row();
        
        if (!$payment_gateway || $payment_gateway->status !== 'enable') {
            return json_encode([
                "status" => "error",
                "message" => "Payment gateway is not configured or disabled."
            ]);
        }
    
        // $entity_id = $pay === 'mada' ? $payment_gateway->mada_id:$payment_gateway->mastercard_id;
        $entity_id = $pay === 'apple_pay' 
    ? $payment_gateway->apple_pay_id 
    : ($pay === 'mada' 
        ? $payment_gateway->mada_id 
        : $payment_gateway->mastercard_id);
        
        $auth_token = $payment_gateway->bearer_token;
        
        // $paymentType = $pay === 'mada' ? 'MADA' : 'VISA';
        $paymentType = $pay === 'apple_pay' 
    ? 'APPLEPAY' 
    : ($pay === 'mada' 
        ? 'MADA' 
        : 'VISA');
    
        $url = $payment_gateway->url;
    
        $formattedAmount = number_format((float)$amt, 2, '.', '');
    
        $uniqueTransactionId = preg_replace('/[^a-zA-Z0-9]/', '', $unique) . time();
        
        $data = http_build_query([
            "entityId" => $entity_id,
            "amount" => $formattedAmount,
            "currency" => "SAR",
            "paymentType" => "DB",
            "merchantTransactionId" => $uniqueTransactionId,
            "customer.email" => $customer->email,
            "billing.street1" => $customer->address,
            "billing.city" => $customer->city,
            "billing.state" => $customer->state,
            "billing.country" => "SA",
            "billing.postcode" => $customer->postal_code,
            "customer.givenName" => $customer->name,
            "customer.surname" => $customer->surname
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
            $records = [
                'checkout_id' => $response['id'],
                'reservation_id' => $lastID,
                'amount' => $formattedAmount,
                'payment_type' => $pay
            ];
            $this->db->insert('tbl_web_payment', $records);
    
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

    public function tabby_payment($pay, $amt, $unique, $lastID)
    {
        $user_id = $this->session->userdata('customer_id');
        $customer = $this->db->query("SELECT * FROM tbl_customers_session WHERE id = ?", [$user_id])->row();
        
         if (!$customer ) {
            return json_encode([
                "status" => "error",
                "message" => "Customer information invalid."
            ]);
        }
        $uniqueTransactionId = preg_replace('/[^a-zA-Z0-9]/', '', $lastID) . time();
        $formattedAmount = number_format((float)$amt, 2, '.', '');
        $data = [
            "payment" => [
                "amount" => $formattedAmount,
                "currency" => "SAR",
                "description" => $customer->name . ' ' . $customer->surname . ' successfully purchased this package with ID ' . $unique,
                "buyer" => [
                    "phone"=> $customer->phone, 
                    "email"=> $customer->email, 
                    "name" => $customer->name
                ],
            "buyer_history"=> [
                    "registered_since"=> $customer->created_at
                ],
                "order" => [
                    "reference_id" => $uniqueTransactionId,
                    "items" => [
                        [
                            "title" => $unique,
                            "quantity" => 1,
                            "unit_price" => $formattedAmount
                        ]
                    ]
                ]
            ],
            "lang" => ($_SESSION["language"] == 'english') ? "en":"ar",
            "merchant_code" => $this->merchant_code,
            "merchant_urls" => [
                "success" => base_url("Home/success"),
                "cancel" =>  base_url("Home/cancel"),
                "failure" => base_url("Home/fail"),
            ]
        ];


        // "phone" => $customer->phone,
        // "email" => $customer->email,
        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->api_url.'checkout');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->public_key
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            echo "cURL Error: " . curl_error($ch);
        }

        curl_close($ch);
        
        if ($http_code === 200) {
            $response_data = json_decode($response, true);
        $payment = $response_data['payment']['status'];
        if($payment != 'CREATED'){
            $base_url = base_url('home/fail');
            redirect($base_url);
        }
        $webUrl = $response_data['configuration']['available_products']['installments'][0]['web_url']; 
            $records = [
            'checkout_id' => $response_data['payment']['id'],
            'reservation_id' => $lastID,
            'amount' => $formattedAmount,
            'payment_type' => $pay
        ];
        $this->db->insert('tbl_web_payment', $records);
            header("Location: $webUrl");
            exit;
        } else {
            echo "Error: Unable to create session.";
        }
    }
    
    // public function verify_payment($payment_id)
    // {
    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, $this->api_url."payments/$payment_id");
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, [
    //         "Authorization: Bearer " . $this->secret_key
    //     ]);
    
    //     $response = curl_exec($ch);
    //     $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    //     curl_close($ch);
    
    //     if ($http_code === 200) {
    //         $response_data = json_decode($response, true);
    //         $status = $response_data['status'];
    
    //         if ($status === 'succeeded') {
    //         $this->db->update('tbl_web_payment', ['status' => 'success'], ['checkout_id' => $payment_id]);
                
    //         $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id = ?", array($payment_id))->row();
    //         $reservation_data = array(
    //                         'payment_status' => 'Paid',
    //                         'status' => 'Confirmed'
    //                     );
    //         $this->Home_model->updateInformationById($details->reservation_id, 'tbl_reservation', $reservation_data);
            
            
    //             return json_encode(["status" => "success", "message" => "Payment verified successfully"]);
    //         } else {
    //             $this->db->update('tbl_web_payment', ['status' => 'failed'], ['checkout_id' => $payment_id]);
                
    //             $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id = ?", array($payment_id))->row();
    //             $reservation_data = array(
    //                             'payment_status' => 'Failed',
    //                             'status' => 'Pending'
    //                         );
    //             $this->Home_model->updateInformationById($details->reservation_id, 'tbl_reservation', $reservation_data);
            
    //             return json_encode(["status" => "error", "message" => "Payment failed"]);
    //         }
    //     } else {
    //         return json_encode(["status" => "error", "message" => "Unable to verify payment"]);
    //     }
    // }
    
    public function tamara_payment($pay, $amt, $unique, $lastID)
    {
        $user_id = $this->session->userdata('customer_id');
        $customer = $this->db->query("SELECT * FROM tbl_customers_session WHERE id = ?", [$user_id])->row();
        
         if (!$customer ) {
            return json_encode([
                "status" => "error",
                "message" => "Customer information invalid."
            ]);
        }
        $uniqueTransactionId = preg_replace('/[^a-zA-Z0-9]/', '', $lastID) . time();
        $formattedAmount = number_format((float)$amt, 2, '.', '');
    
        $merchant_url = [
        "success" => base_url("Home/success"),
        "cancel" => base_url("Home/cancel"),
        "failure" => base_url("Home/fail"),
    ];
    
        $data = [
        "total_amount" => [
            "amount" => $formattedAmount,
            "currency" => "SAR"
        ],
        "shipping_amount" => [
            "amount" => 0,
            "currency" => "SAR"
        ],
        "tax_amount" => [
            "amount" => 0,
            "currency" => "SAR"
        ],
        "order_reference_id" => $uniqueTransactionId,
        "items" => [
            [
                "name" => $unique,
                "type" => "Subcription",
                "reference_id" => "00001",
                "sku" => "SA-00001",
                "quantity" => 1,
                "total_amount" => [
                    "amount" => $formattedAmount,
                    "currency" => "SAR"
                ] 
            ]
        ],
        "consumer" => [
            "email" => $customer->email,
            "first_name" => $customer->name,
            "last_name" => $customer->surname,
            "phone_number" => $customer->phone,
        ],
        "country_code" => "SA",
        "description" => $customer->name . ' ' . $customer->surname . ' successfully purchased this package with ID ' . $unique,
        "merchant_url" => $merchant_url,
        "payment_type" => "PAY_BY_INSTALMENTS",
        "instalments" => 3,
        "billing_address" => [
            "city" => $customer->city,
            "country_code" => "SA",
            "first_name" => $customer->name,
            "last_name" => $customer->surname,
            "line1" => $customer->address
        ],
        "shipping_address" => [
            "city" => $customer->city,
            "country_code" => "SA",
            "first_name" => $customer->name,
            "last_name" => $customer->surname,
            "line1" => $customer->address
        ]
    ];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL            => $this->tamaraApiUrl,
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
        $records = [
            'checkout_id' => $responseData['order_id'],
            'reservation_id' => $lastID,
            'amount' => $formattedAmount,
            'payment_type' => $pay
        ];
        $this->db->insert('tbl_web_payment', $records);
        redirect($responseData['checkout_url']);
        exit();
    } else {
        echo "Split payment creation failed: " . $response;
    }
}
    
    public function success()
    {
        $payment_id = $this->input->get('payment_id');
        $order_id = $this->input->get('orderId');
        if ($payment_id) {
            $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id = ?", array($payment_id))->row();
            $amount = number_format($details->amount,2);
            $capture_response = $this->capture_payment($payment_id,$amount);
            
        }
        
        if ($order_id) {
             $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id = ?", array($order_id))->row();
    
        if (!$details) {
            echo "Invalid Payment ID or Payment record not found.";
            return;
        }
    
        $reservation_data = array(
            'payment_status' => 'Paid',
            'status' => 'Confirmed'
        );
        $this->Home_model->updateInformationById($details->reservation_id, 'tbl_reservation', $reservation_data);
             
             
        }
            $base_url = base_url('home/userhome');
            redirect($base_url);
        
    }

    public function cancel()
    {
        $this->load->view('home/payment_cancel');
    }
    
    public function fail()
    {
        $this->load->view('home/payment_fail');
    }
    
    public function register_webhook()
    {
        $data = [
            "url" => base_url("Home/webhook_listener"), 
            "is_test" => true,
            "header" => [
                "title" => "X-Merchant-Code",
                "value" => $this->merchant_code
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.tabby.ai/api/v1/webhooks");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "X-Merchant-Code: " . $this->merchant_code,
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->secret_key
        ]);

        $response = curl_exec($ch);
        curl_close($ch);
        $response_data = json_decode($response, true);
        echo json_encode($response_data);
    }
    
    public function webhook_listener()
    {
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);

        if (!$data || !isset($data["id"]) || !isset($data["status"])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid request"]);
            exit;
        }

        $payment_id = $data["id"];
        $payment_status = $data["status"];

        $this->db->where("checkout_id", $payment_id);
        $this->db->update("tbl_web_payment", ["payment_status" => $payment_status]);
        $this->capture_payment($payment_id);
        
        // if ($payment_status === "AUTHORIZED") {
        //     $this->capture_payment($payment_id);
        // }

        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Webhook received"]);
    }
    
    public function capture_payment($payment_id, $amount, $currency = 'SAR')
    {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $this->api_url . "payments/$payment_id/captures");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $this->secret_key,
        "Content-Type: application/json"
    ]);

    // Request body (amount and currency required)
    $data = json_encode([
        "amount" => $amount,   // Amount to capture
        "currency" => $currency // Currency (Default: AED)
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code === 200) {
        $response_data = json_decode($response, true);
        $status = $response_data['status'];

        if ($status === 'captured') {
            $this->db->update('tbl_web_payment', ['status' => 'captured'], ['checkout_id' => $payment_id]);

            $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id = ?", [$payment_id])->row();
            $reservation_data = [
                'payment_status' => 'Paid',
                'status' => 'Confirmed'
            ];
            $this->Home_model->updateInformationById($details->reservation_id, 'tbl_reservation', $reservation_data);
            return true;
        } else {
            $this->db->update('tbl_web_payment', ['status' => 'Pending'], ['checkout_id' => $payment_id]);
            $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id = ?", [$payment_id])->row();
            $reservation_data = [
                'payment_status' => $status,
                'status' => 'Pending'
            ];
            $this->Home_model->updateInformationById($details->reservation_id, 'tbl_reservation', $reservation_data);
            return true;
        }
    } else {
        // Payment failed case
        $this->db->update('tbl_web_payment', ['status' => 'failed'], ['checkout_id' => $payment_id]);

        $details = $this->db->query("SELECT * FROM tbl_web_payment WHERE checkout_id = ?", [$payment_id])->row();
        $reservation_data = [
            'payment_status' => 'Failed',
            'status' => 'Cancel'
        ];
        $this->Home_model->updateInformationById($details->reservation_id, 'tbl_reservation', $reservation_data);
        return false;
    }
}


}
