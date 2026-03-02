<?php
defined('BASEPATH') OR exit('No direct script access allowed');
include('assets/POS/phpqrcode/qrlib.php');

class Reservation extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->library('excel'); //load PHPExcel library 
        $this->load->library('form_validation');
        $this->load->model('Reservation_model');
         $this->load->model('Home_model');
        date_default_timezone_set('Asia/Riyadh');
        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }
       
        
    } 
    public function students_discount()
    {
        $id = 1;
        if ($this->input->post('submit')) {
        // Get form data
        $discountData = array(
            'discount_name'    => $this->input->post('discount_name'),
            'discount_type'    => $this->input->post('discount_type'),
            'discount_value'   => $this->input->post('discount_value'),
            'status'           => $this->input->post('status')
        );

        if ($id) {
            $this->Reservation_model->updateInformation($discountData, $id, 'tbl_students_discount');
            $this->session->set_flashdata('success', 'Discount updated successfully!');
        } else {
            $this->Reservation_model->insertInformation($discountData, 'tbl_students_discount');
            $this->session->set_flashdata('success', 'Discount added successfully!');
        }
    }

    if ($id) {
        $data['discount'] = $this->Reservation_model->getDataById($id, 'tbl_students_discount');
    }

    $data['main_content'] = $this->load->view('reservation/students_discount', $data, TRUE);
    $this->load->view('userHome', $data);
    }
    
    public function reports() 
    {
        $data = array();
        if ($this->input->post('submit')) {
            $startMonth =$this->input->post('startDate');
            $endMonth =$this->input->post('endDate');
            $data['records'] = $this->Reservation_model->report_reservation($startMonth,$endMonth);
        }else{
            $data['records'] = $this->Reservation_model->report_reservation(); 
        }
        if ($this->input->post('reset')) {
            $data['records'] = $this->Reservation_model->report_reservation(); 
        }
       
        $data['main_content'] = $this->load->view('reservation/reports', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    public function booking() 
    {
        $data = array();
        if ($this->input->post('submit')) {
            $startMonth =$this->input->post('startDate');
            $endMonth =$this->input->post('endDate');
            $status =$this->input->post('status');
            $data['records'] = $this->Reservation_model->reservation($startMonth,$endMonth,$status);
        }else{
            $data['records'] = $this->Reservation_model->reservation(); 
        }
        if ($this->input->post('reset')) {
            $data['records'] = $this->Reservation_model->reservation(); 
        }
       
        $data['main_content'] = $this->load->view('reservation/booking', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    public function addEditCustomer($id = '') 
    {
    $data = array();
    
    // Handle form submission
    if ($this->input->post('submit')) {
        // Set validation rules for all fields
        $this->form_validation->set_rules('name', lang('customer_name'), 'required');
        $this->form_validation->set_rules('surname', lang('Surname'), 'required');
        $this->form_validation->set_rules('phone', lang('phone'), 'required|regex_match[/^[0-9]+$/]');
        $this->form_validation->set_rules('email', lang('email'), 'required|valid_email');
        $this->form_validation->set_rules('national_id', lang('National ID'), 'required|regex_match[/^[12]\d{9}$/]');
        $this->form_validation->set_rules('city', lang('city'), 'required');
        $this->form_validation->set_rules('state', lang('staten'), 'required');
        $this->form_validation->set_rules('country', lang('countryn'), 'required');
        $this->form_validation->set_rules('postal_code', lang('postal_code'), 'trim');
        $this->form_validation->set_rules('address', lang('address'), 'required');
        $this->form_validation->set_rules('password', lang('password'), 'required|min_length[6]');

        // Run validation
        if ($this->form_validation->run() == TRUE) {
            // Prepare data for insertion/update
            $fmc_info = array(
                'name'         => htmlspecialchars($this->input->post('name')),
                'surname'      => htmlspecialchars($this->input->post('surname')),
                'phone'        => htmlspecialchars($this->input->post('phone')),
                'email'        => htmlspecialchars($this->input->post('email')),
                'national_id'  => htmlspecialchars($this->input->post('national_id')),
                'city'         => htmlspecialchars($this->input->post('city')),
                'state'        => htmlspecialchars($this->input->post('state')),
                'country'      => htmlspecialchars($this->input->post('country')),
                'postal_code'  => htmlspecialchars($this->input->post('postal_code')),
                'address'      => htmlspecialchars($this->input->post('address')),
                'password'     => $this->input->post('password') // Consider hashing for security
            );

            // Determine customer ID to update.
            // Use $id parameter if available; otherwise, check a hidden field (if set in the form)
            $customer_id = !empty($id) ? $id : $this->input->post('customer_id');

            if(!empty($customer_id)) {
                // Update existing customer
                $this->Reservation_model->updateInformation($fmc_info, $customer_id, "tbl_customers_session");
                $this->session->set_flashdata('exception', lang('update_success'));
            } else {
                // Insert new customer
                $this->Reservation_model->insertInformation($fmc_info, "tbl_customers_session");
                $this->session->set_flashdata('exception', lang('insertion_success'));
            }
            // Redirect to customers list
            redirect('Reservation/customers');
        } else {
            // Validation failed, reload form with errors
            $data['main_content'] = $this->load->view('reservation/addcustomers', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    } else {
        // Not a form submission: check if an edit is requested via URL
        // If $id is provided, use it; otherwise check the URI segment
        $customer_id = !empty($id) ? $id : $this->uri->segment(3);
        if($customer_id) {
            $data['customer'] = $this->Reservation_model->getDataById($customer_id, "tbl_customers_session");
        }
        $data['main_content'] = $this->load->view('reservation/addcustomers', $data, TRUE);
        $this->load->view('userHome', $data);
    }
}

    public function customers() {
        $data = array();
         $data['customers'] = $this->db->query("SELECT * FROM tbl_customers_session")->result();
        $data['main_content'] = $this->load->view('reservation/customers', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    function fetch_subcategory()
    {
  if($this->input->post('category_id'))
  {
   echo $this->Reservation_model->fetch_subcat($this->input->post('category_id'));
  }
 }
    
    public function notifications()
    {
        $data = array();
        $data['records'] = $this->Reservation_model->Notification();
        $data['main_content'] = $this->load->view('reservation/notifications', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    public function delete_row_by_ajax()
    {
        if($this->input->post('id'))
      {
        $id = $this->input->post('id');
        $this->db->delete('tbl_specification', array('id' => $id));
      }
    }
    
    public function deletecategory($id)
    {
         $id = $this->custom->encrypt_decrypt($id, 'decrypt');
        //  $this->db->delete('tbl_categories', array('id' => $id));
         $data =array();
         $data['del_status'] = 'delete';
         $this->Reservation_model->updateInformation($data, $id, "tbl_categories");
         $this->session->set_flashdata('exception', lang('delete_success'));
         redirect('reservation/category');
    }
    
    public function deletesubcategory($id)
    {
         $id = $this->custom->encrypt_decrypt($id, 'decrypt');
        //  $this->db->delete('tbl_categories', array('id' => $id));
         $data =array();
         $data['del_status'] = 'delete';
         $this->Reservation_model->updateInformation($data, $id, "tbl_subcategories");
         $this->session->set_flashdata('exception', lang('delete_success'));
         redirect('reservation/subcategory');
    }
    
    public function deletegoods($id)
    {
         $id = $this->custom->encrypt_decrypt($id, 'decrypt');
        //  $this->db->delete('tbl_categories', array('id' => $id));
         $data =array();
         $data['del_status'] = 'delete';
         $this->Reservation_model->updateInformation($data, $id, "tbl_goods");
         $this->session->set_flashdata('exception', lang('delete_success'));
         redirect('reservation/goods');
    }
    
    public function deleteSubscription($id)
    {
         $id = $this->custom->encrypt_decrypt($id, 'decrypt');
        //  $this->db->delete('tbl_categories', array('id' => $id));
         $data =array();
         $data['del_status'] = 'delete';
         $this->Reservation_model->updateInformation($data, $id, "tbl_reservation");
         $this->session->set_flashdata('exception', lang('delete_success'));
         redirect('reservation/booking');
    }
    
    public function newSubscription()
    {
            $data = array();
             $data['categories'] = $this->db->query("SELECT * FROM tbl_categories WHERE del_status='Live'")->result();
             $data['get_users'] = $this->db->query("SELECT * FROM tbl_customers_session")->result();
            
     $data['goods'] = $this->db->query("SELECT * FROM tbl_goods WHERE del_status='Live'")->result();
       $data['main_content'] = $this->load->view('reservation/new-subscription', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
     public function reservation()
    {
        if($this->input->post('submit')) {
            $data=array();
            $data['start_date'] = $this->input->post($this->security->xss_clean('start_date'));
            $data['end_date'] = $this->input->post($this->security->xss_clean('end_date'));
            $data['special_requirement'] = $this->input->post($this->security->xss_clean('special_requirement'));
            $data['goods_id'] = $this->input->post($this->security->xss_clean('good_id'));
            $data['user_id'] = $this->input->post($this->security->xss_clean('user_id'));
            $data['no_of_days'] = $this->input->post($this->security->xss_clean('no_of_days'));
            $data['price'] = $this->input->post($this->security->xss_clean('price'));
            $data['total'] = $this->input->post($this->security->xss_clean('total'));
            $data['status'] = 'Pending';
            $data['del_status'] = 'Live';
             $data['payment_status'] = 'Unpaid';
             $data['tax'] = 'yes';
            $data['tax_method'] = 'inclusive';
            $data['percentage'] = 15;
            $data['vat'] = number_format($data['total'] / 115 * 15, 2);
            $data['g_total'] = $this->input->post($this->security->xss_clean('total'));
            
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
         redirect('Reservation/booking');
    }
    
    public function category($encrypted_id = "")
    {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $data = array();
        $data['categories'] = $this->db->query("SELECT * FROM tbl_categories WHERE del_status='Live'")->result();
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('cat_name_arabic', lang('category_name_arabic'), 'required|max_length[50]');
            $this->form_validation->set_rules('cat_name', lang('category_name'), 'required|max_length[50]');
          if ($this->form_validation->run() == TRUE) {
                $fmc_info = array();
                $fmc_info['cat_name'] = htmlspecialchars($this->input->post($this->security->xss_clean('cat_name'))); 
                $fmc_info['cat_name_arabic'] = htmlspecialchars($this->input->post($this->security->xss_clean('cat_name_arabic')));
                $fmc_info['del_status'] = 'Live';
                if ($id == "") {
                    $this->Reservation_model->insertInformation($fmc_info, "tbl_categories");
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $this->Reservation_model->updateInformation($fmc_info, $id, "tbl_categories");
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('reservation/category');
            } else {
                    $data['main_content'] = $this->load->view('reservation/category', $data, TRUE);
                    $this->load->view('userHome', $data);
            }
        } else {
                $data['encrypted_id'] = $encrypted_id;
                $data['main_content'] = $this->load->view('reservation/category', $data, TRUE);
                $this->load->view('userHome', $data);
            
        }
    }
    
    public function subcategory($encrypted_id = "")
    {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $data = array();
        $data['subcategories'] = $this->db->query("SELECT * FROM tbl_subcategories WHERE del_status='Live'")->result();
        $data['categories'] = $this->db->query("SELECT * FROM tbl_categories WHERE del_status='Live'")->result();
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('sub_category_name', lang('sub_category_name'), 'required|max_length[50]');
            $this->form_validation->set_rules('sub_category_name_arabic', lang('sub_category_name_arabic'), 'required|max_length[50]');
            $this->form_validation->set_rules('cat_id', lang('category_name'), 'required|max_length[50]');
          if ($this->form_validation->run() == TRUE) {
                $fmc_info = array();
                $fmc_info['cat_id'] = htmlspecialchars($this->input->post($this->security->xss_clean('cat_id'))); 
                $fmc_info['sub_cat_name'] = htmlspecialchars($this->input->post($this->security->xss_clean('sub_category_name')));
                $fmc_info['sub_cat_name_arabic'] = htmlspecialchars($this->input->post($this->security->xss_clean('sub_category_name_arabic')));
                $fmc_info['del_status'] = 'Live';
                if ($id == "") {
                    $this->Reservation_model->insertInformation($fmc_info, "tbl_subcategories");
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $this->Reservation_model->updateInformation($fmc_info, $id, "tbl_subcategories");
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('reservation/subcategory');
            } else {
                if ($id == "") {
                    $data['main_content'] = $this->load->view('reservation/subcategory', $data, TRUE);
                    $this->load->view('userHome', $data);
                } else {
                    $data['encrypted_id'] = $encrypted_id;
                    $data['category_information'] = $this->Reservation_model->getDataById($id, "tbl_subcategories");
                    $data['main_content'] = $this->load->view('reservation/subcategory', $data, TRUE);
                    $this->load->view('userHome', $data);
                }
            }
        } else {
            
                $data['main_content'] = $this->load->view('reservation/subcategory', $data, TRUE);
                $this->load->view('userHome', $data);
        }
    
    }
    
    public function goods()
    {
        $data = array();
        $data['goods'] = $this->db->query("SELECT * FROM tbl_goods WHERE del_status='Live'")->result();
        $data['main_content'] = $this->load->view('reservation/goods', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    public function view_invoice()
    {
        $data = array();
       
        $data['main_content'] = $this->load->view('reservation/view_invoice', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    
    public function generate_qrt($encrypted_id)
    {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        
        $detail = $this->db->query("SELECT * FROM tbl_goods WHERE id='$id'")->row();
        
        $details = $this->db->query("SELECT * FROM tbl_specification WHERE good_id='$id'")->result();
        
        
        $link ='name:'. $detail->good_name.'price'.$detail->price.'Selling Type'.$detail->selling_type.'Description'.$detail->description.'Created at'.$detail->created_at;
            
            
            foreach($details as $d)
        {
            
            $link.= ' '.$d->specification_name.' '.$d->specification_value;
        }
        
            
            $path = 'assets/productqrt/';
            unlink('assets/productqrt/'.$detail->id.'.png');
            $file = $path.$detail->id.'.png';
            // $ecc stores error correction capability('L')
            $ecc = 'L';
            $pixel_Size = 2.5;
            $frame_size = 2.5;
            // Generates QR Code and Stores it in directory given
            QRcode::png($link, $file, $ecc, $pixel_Size, $frame_size);
             $this->session->set_flashdata('exception', 'QRcode has been updated successfully!');
             
        
        
        redirect('reservation/goods');
    }
    
    public function viewdetails($encrypted_id)
    {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $data = array();
        $data['goods'] = $this->Reservation_model->getDataById($id,'tbl_goods');
        $data['specification'] = $this->Reservation_model->getSpecificationById($id, "tbl_specification");
        $data['main_content'] = $this->load->view('reservation/viewdetails', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    public function invoice()
    {
         $data = array();
       
        $data['main_content'] = $this->load->view('reservation/invoice', $data, TRUE);
        $this->load->view('userHome', $data);
    }
    
    public function addgoods($encrypted_id = "")
    {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $data = array();
        $data['categories'] = $this->db->query("SELECT * FROM tbl_categories WHERE del_status='Live'")->result();
         if ($this->input->post('submit')) {
            $this->form_validation->set_rules('good_name', lang('name'), 'required|max_length[50]');
            $this->form_validation->set_rules('category_id', lang('category_name'), 'required|max_length[50]');
            $this->form_validation->set_rules('price', lang('price'), 'required|max_length[50]');
            $this->form_validation->set_rules('sub_category_id', lang('sub_category'), 'required|max_length[50]');
            if(!$this->input->post($this->security->xss_clean('booking'))){
                $this->form_validation->set_rules('selling_type', lang('selling_type'), 'required|max_length[50]');
            }
            $this->form_validation->set_rules('sub_category_id', lang('sub_category'), 'required|max_length[50]');
            if ($_FILES['photo']['name'] != "") {
                $this->form_validation->set_rules('photo', lang('photo'), 'callback_validate_photo');
            }
            $this->form_validation->set_rules('description', lang('description'), 'required');
          if ($this->form_validation->run() == TRUE) {
              if($this->input->post('booking') && $this->input->post('selling_type')){ 
                    $type =htmlspecialchars($this->input->post($this->security->xss_clean('booking'))).' / '.htmlspecialchars($this->input->post($this->security->xss_clean('selling_type')));
                    }else{
                        if($this->input->post('booking')){
                           $type = htmlspecialchars($this->input->post($this->security->xss_clean('booking')));
                        }else{
                           $type= htmlspecialchars($this->input->post($this->security->xss_clean('selling_type')));
                        }
                        
                    }
                $goods = array();
                $goods['good_name'] = htmlspecialchars($this->input->post($this->security->xss_clean('good_name'))); 
                $goods['cat_id'] = htmlspecialchars($this->input->post($this->security->xss_clean('category_id')));
                $goods['sub_cat_id'] = htmlspecialchars($this->input->post($this->security->xss_clean('sub_category_id')));
                $goods['selling_type'] = $type;
                $goods['price'] = htmlspecialchars($this->input->post($this->security->xss_clean('discounted_price')));
                $goods['discount'] = htmlspecialchars(
                                    !empty($this->input->post('discount')) 
                                        ? $this->security->xss_clean($this->input->post('discount')) 
                                        : 0
                                );
                $goods['description'] = htmlspecialchars($this->input->post($this->security->xss_clean('description')));
                $goods['del_status'] = 'Live';
                if ($_FILES['photo']['name'] != "") {  

                    $goods['image'] = $this->session->userdata('photo'); 
                    $this->session->unset_userdata('photo'); 
                }
                
                if ($id == "") {
                    $l_id = $this->Reservation_model->insertInformation($goods, "tbl_goods");
                    $this->savePurchaseIngredients($_POST['specification_id'], $l_id, 'tbl_specification');
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                    redirect('reservation/goods');
                } else {
                    $this->Reservation_model->updateInformation($goods, $id, "tbl_goods");
                    $this->savePurchaseIngredients($_POST['specification_id'], $id, 'tbl_specification');
                    $this->session->set_flashdata('exception', lang('update_success'));
                    redirect('reservation/goods');
                }
            }else{
                if ($id == "") {
                $data['main_content'] = $this->load->view('reservation/addgoods', $data, TRUE);
                $this->load->view('userHome', $data);
            } else {
                $data['encrypted_id'] = $encrypted_id;
                $data['goods'] = $this->Reservation_model->getDataById($id, "tbl_goods");
                $data['specification'] = $this->Reservation_model->getSpecificationById($id, "tbl_specification");
                $data['main_content'] = $this->load->view('reservation/editgoods', $data, TRUE);
                $this->load->view('userHome', $data);
            }
            }
             
         }else{
             if ($id == "") {
                $data['main_content'] = $this->load->view('reservation/addgoods', $data, TRUE);
                $this->load->view('userHome', $data);
            } else {
                $data['encrypted_id'] = $encrypted_id;
                $data['goods'] = $this->Reservation_model->getDataById($id, "tbl_goods");
                $data['specification'] = $this->Reservation_model->getSpecificationById($id, "tbl_specification");
                $data['main_content'] = $this->load->view('reservation/editgoods', $data, TRUE);
                $this->load->view('userHome', $data);
            }
            }
    }
    
    public function validate_photo() {

        if ($_FILES['photo']['name'] != "") {
            $config['upload_path'] = './assets/POS/images';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = '2048';
            $config['maintain_ratio'] = TRUE;
            $config['encrypt_name'] = TRUE;
            $config['detect_mime'] = TRUE;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload("photo")) {
                
                $upload_info = $this->upload->data();


                if ($upload_info['image_width'] != 800 || $upload_info['image_height'] != 600) {
                    $this->form_validation->set_message('validate_photo', "File height must be 600px and width must be 800px");
                    return FALSE;
                }

                $photo = $upload_info['file_name']; 
                
                $config['image_library'] = 'gd2';
                $config['source_image'] = './assets/POS/images/'.$photo;
                // $config['create_thumb'] = TRUE;
                $config['maintain_ratio'] = TRUE;
                $config['width'] = 800;
                $config['height'] = 600;

                $this->load->library('image_lib', $config); 

                $this->image_lib->resize();
                $this->session->set_userdata('photo', $upload_info['file_name']);

            } else {
                $this->form_validation->set_message('validate_photo', $this->upload->display_errors());
                return FALSE;
            }
        }
    }
    
    public function savePurchaseIngredients($data, $id, $table_name)
    {
        foreach ($data as $row => $d):
            if($_POST['specification_id'][$row] == 'add_new'){
            $fmi = array();
            $fmi['specification_name'] = $_POST['specification_name'][$row];
            $fmi['specification_value'] = $_POST['specification_value'][$row];
            $fmi['good_id'] = $id;
            $this->Reservation_model->insertInformation($fmi,$table_name);
            }else{
            $fmi = array();
            $fmi['specification_name'] = $_POST['specification_name'][$row];
            $fmi['specification_value'] = $_POST['specification_value'][$row];
            $fmi['good_id'] = $id;
            $this->Reservation_model->updateInformation($fmi,$_POST['specification_id'][$row],$table_name);
            }
        endforeach;
    }
    
    public function change_order_status_by_ajax()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $data =['status'=>$status];
        $tbl = $this->Reservation_model->updateInformation($data,$id,'tbl_reservation');
        echo $tbl;
    }
    
    public function change_pay_status()
    {
    // Retrieve input data
    $id = $this->input->post('recordId');
    $payment_method = $this->input->post('paymentMethod');
    $paid_amount = $this->input->post('paidAmount');
    $due_amount = $this->input->post('dueAmount');

    // Fetch the existing record from the database
    $reservation = $this->Reservation_model->getDataById($id, 'tbl_reservation');
    if (!$reservation) {
        echo json_encode(['status' => 'error', 'message' => 'Reservation record not found.']);
        return;
    }

    // Get the current paid amount and calculate the new paid amount
    $current_paid_amount = $reservation->paid;
    $total_paid_amount = $current_paid_amount + $paid_amount;

    // Validate that the new paid amount does not exceed the due amount
    if ($total_paid_amount > $reservation->price) {
        echo json_encode(['status' => 'error', 'message' => 'Paid amount cannot exceed the total price.']);
        return;
    }

    // Calculate the new due amount
    $new_due_amount = $reservation->price - $total_paid_amount;

    // Determine payment status based on the new due amount
    $payment_status = ($paid_amount == $due_amount) ? 'Paid' : 'Due';

    // Update the reservation record
    $data = [
        'payment_status' => $payment_status,
        'payment_method' => $payment_method,
        'paid' => $total_paid_amount,
    ];

    $update_status = $this->Reservation_model->updateInformation($data, $id, 'tbl_reservation');
    
    $insertData = [
        'reservation_id' => $id,
        'paid_amount' => $paid_amount,
        'payment_method' => $payment_method,
        ];
    
    $insertInfo = $this->Reservation_model->insertInformation($insertData,'partial_payments');

    // Respond based on the update status
    if ($update_status) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Payment status updated successfully.',
            'payment_status' => $payment_status,
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update payment status.']);
    }
}

    public function Send_Email_Customer()
    {
        if($this->input->post('submit')){ 
    if ($_FILES['attachment']['name'] != "") {
    $this->load->library('upload');
    $dataInfo = array();
    $files = $_FILES;
    $cpt = count($_FILES['attachment']['name']);
            for($i=0; $i<$cpt; $i++)
    {           
        $_FILES['attachment']['name']= $files['attachment']['name'][$i];
        $_FILES['attachment']['type']= $files['attachment']['type'][$i];
        $_FILES['attachment']['tmp_name']= $files['attachment']['tmp_name'][$i];
        $_FILES['attachment']['error']= $files['attachment']['error'][$i];
        $_FILES['attachment']['size']= $files['attachment']['size'][$i];    

        $this->upload->initialize($this->set_upload_options());
        $this->upload->do_upload('attachment');
        $dataInfo[] = $this->upload->data();
    }     
     }
        $subject = $this->input->post('subject');
        $compose = $this->input->post('compose_email');
        $this->load->library('email');
        $names = 'Fitness Basis';
        $email = 'info@fitnessbasis.sa';
        $mailto = $this->input->post('mail_to');
        $msg = '<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body{
    background: #ddd3;
    height: 100vh;
    vertical-align: middle;
    display: flex;
    font-family: Muli;
    font-size: 14px;    
}
.card{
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
@media(max-width:768px){
    .card{
        width: 90%;
    }
}
.title{
    color: #2a879e;
    font-weight: 600;
    margin-bottom: 2vh;
    padding: 0 8%;
    font-size: 28px;
}
#details{
    font-weight: 400;
}
.info{
    padding: 10px;
    border: 2px solid #2a879e;
    border-radius:15px;
    box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
}
.info .col-5{
    padding: 0;
}
#heading{
    color: grey;
    line-height: 6vh;
    font-weight:bold;
}
.pricing{
    background-color: #ddd3;
    padding: 2vh 8%;
    font-weight: 400;
    line-height: 2.5;
}
.pricing .col-3{
    padding: 0;
}
.total{
    padding: 2vh 8%;
    color: rgb(252, 103, 49);
    font-weight: bold;
}
.total .col-3{
    padding: 0;
}
.footer{
    padding: 0 8%;
    font-size: 18px;
    text-align:center;
    margin-top:10px;
}
.footer img{
    height: 5vh;
}
.footer a{
    color: rgb(252, 103, 49);
}
.footer .col-10, .col-2{
    display: flex;
    padding: 3vh 0 0;
    align-items: center;
}
.footer .row{
    margin: 0;
}
#progressbar {
    margin-bottom: 3vh;
    overflow: hidden;
    color: rgb(252, 103, 49);
    padding-left: 0px;
    margin-top: 3vh
}
#progressbar li {
    list-style-type: none;
    font-size: x-small;
    width: 25%;
    float: left;
    position: relative;
    font-weight: 400;
    color: rgb(160, 159, 159);
}
#progressbar #step1:before {
    content: "";
    color: rgb(252, 103, 49);
    width: 5px;
    height: 5px;
    margin-left: 0px !important;
    /* padding-left: 11px !important */
}
#progressbar #step2:before {
    content: "";
    color: #fff;
    width: 5px;
    height: 5px;
    margin-left: 32%;
}
#progressbar #step3:before {
    content: "";
    color: #fff;
    width: 5px;
    height: 5px;
    margin-right: 32% ; 
    /* padding-right: 11px !important */
}
#progressbar #step4:before {
    content: "";
    color: #fff;
    width: 5px;
    height: 5px;
    margin-right: 0px !important;
    /* padding-right: 11px !important */
}
#progressbar li:before {
    line-height: 29px;
    display: block;
    font-size: 12px;
    background: #ddd;
    border-radius: 50%;
    margin: auto;
    z-index: -1;
    margin-bottom: 1vh;
}
#progressbar li:after {
    content: "";
    height: 2px;
    background: #ddd;
    position: absolute;
    left: 0%;
    right: 0%;
    margin-bottom: 2vh;
    top: 1px;
    z-index: 1;
}
.progress-track{
    padding: 0 8%;
}
#progressbar li:nth-child(2):after {
    margin-right: auto;
}
#progressbar li:nth-child(1):after {
    margin: auto;
}
#progressbar li:nth-child(3):after {
    float: left;
    width: 68%;
}
#progressbar li:nth-child(4):after {
    margin-left: auto;
    width: 132%;
}
#progressbar  li.active{
    color: black;
}
#progressbar li.active:before,
#progressbar li.active:after {
    background: rgb(252, 103, 49);
}
</style>
</head>
<body>
<div class="card">
            <h1 style="text-align: center;" class="text-center">Thank You!</h1>
            <div style="text-align: center;" class="title">For Your Subscription</div>
            <div class="info">
                <div class="row">
                    <div class="col-12">
                        <p>'.$compose.'</p>
                        </div>
                </div>      
            </div>
            <div class="footer">
                <div class="row">
                    <div class="col-12 mt-2">© '.date("Y").' Fitness Basis</div>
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
        $this->load->library('email',$config);
        // $this->email->initialize($config); 
        $this->email->from($email, $names);
        $this->email->to($mailto);
        $this->email->subject($subject);
        $this->email->message($msg);
         if ($_FILES['attachment']['name'] != "") {
            for($i=0; $i<$cpt; $i++)
            {           
              $this->email->attach($dataInfo[$i]['full_path']);
            }
       }
        if ($this->email->send()){
            if ($_FILES['attachment']['name'] != "") {
            for($i=0; $i<$cpt; $i++)
            {   delete_files($dataInfo[$i]['file_path']);
            }
            $this->session->set_flashdata('exception', 'Email send with attachment successfully ');
            }else{
            $this->session->set_flashdata('exception', 'Email send successfully');
            }
        }else{
            $this->session->set_flashdata('exception', 'Email sending failed');
        }
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function upload_multi_file()
     {
         if ($this->input->post('submit')) {
      if ($_FILES['filefield']['name'] != "") {
        $this->load->library('upload');
        $dataInfo = array();
        $files = $_FILES;
        $cpt = count($_FILES['filefield']['name']);
                for($i=0; $i<$cpt; $i++)
        {           
            $_FILES['filefield']['name']= $files['filefield']['name'][$i];
            $_FILES['filefield']['type']= $files['filefield']['type'][$i];
            $_FILES['filefield']['tmp_name']= $files['filefield']['tmp_name'][$i];
            $_FILES['filefield']['error']= $files['filefield']['error'][$i];
            $_FILES['filefield']['size']= $files['filefield']['size'][$i];    
    
            $this->upload->initialize($this->set_upload_options());
            $this->upload->do_upload('filefield');
            $dataInfo[] = $this->upload->data();
            $data = array(
            'reservation_id' => $this->input->post('reser_id'),
            'image' => $dataInfo[$i]['file_name']
         );
         $this->Reservation_model->insertInformation($data, "tbl_reservation_file");
        }  $this->session->set_flashdata('exception', 'Image upload successfully');   
         }}
         redirect($_SERVER['HTTP_REFERER']);
     }
     
    private function set_upload_options()
    {   
        //upload an image options
        $config = array();
        $config['upload_path'] = './assets/POS/images/upload';
        $config['allowed_types'] = 'doc|docx|pdf|jpg|png';
        $config['max_size']      = '0';
        $config['overwrite']     = FALSE;
    
        return $config;
    }
    
    public function Updated_Customer_Invoice()
    {
        if($this->input->post('submit')) {
             $reser = array();
             $reser['tax'] = htmlspecialchars($this->input->post($this->security->xss_clean('tax'))); 
             $reser['tax_method'] = htmlspecialchars($this->input->post($this->security->xss_clean('tax_method'))); 
             $reser['percentage'] = htmlspecialchars($this->input->post($this->security->xss_clean('percentage'))); 
             $reser['vat'] = htmlspecialchars($this->input->post($this->security->xss_clean('vat'))); 
            //  $reser['total'] = htmlspecialchars($this->input->post($this->security->xss_clean('total'))); 
             $reser['g_total'] = htmlspecialchars($this->input->post($this->security->xss_clean('g_total')));
             $reser['cur_date'] = date('d M Y');
             $id = htmlspecialchars($this->input->post($this->security->xss_clean('id')));
             $this->Reservation_model->updateInformation($reser,$id,'tbl_reservation');
             
                $seller_name = 'Fitness Basic';
                $vat_registration_number = '00000000';
                $invoice_datetimez =  date('Y-m-d H:i:s');
                $invoice_amount =   $reser['g_total'];
                $invoice_subtotal =   $reser['g_total'];
                $itm =  $reser['vat'];
                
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
            $this->db->where('id', $id);
            $this->db->update('tbl_reservation', $sale_no_update_array);
            $this->session->set_flashdata('exception', 'Invoice save successfully');
        }
         redirect($_SERVER['HTTP_REFERER']);
    }

}
