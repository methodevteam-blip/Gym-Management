<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Authentication extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        $this->load->model('Authentication_model');
        $this->load->library('form_validation');
    }

    public function index() {
        if ($this->session->userdata('user_id')) {
            //If the user is Super Admin
            if ($this->session->userdata('role') == 'Admin') { 
                redirect("Authentication/userProfile");
            }
        }
         $this->load->view('authentication/login');
         
    }

    public function loginCheck() {
        if ($this->input->post('submit')) {
            
        $this->form_validation->set_rules('email_address', lang('email'), 'required|valid_email');
        $this->form_validation->set_rules('password', lang('password'), "required|max_length[25]");
        if ($this->form_validation->run() == TRUE) {
            $email_address = $this->input->post($this->security->xss_clean('email_address'));
            $password = $this->input->post($this->security->xss_clean('password'));
            $user_information = $this->Authentication_model->getUserInformation($email_address, $password);


            //If user exists
            if ($user_information) {

                //If the user is Active
                if ($user_information->active_status == 'Active') {
                    $login_session = array();
                    //User Information
                    $login_session['user_id'] = $user_information->id;
                    $login_session['language'] = $user_information->language;
                    $login_session['full_name'] = $user_information->full_name;
                    $login_session['phone'] = $user_information->phone;
                    $login_session['email_address'] = $user_information->email_address; 
                    $login_session['role'] = $user_information->role; 
                    //Menu access information
                    //Set session
                    $this->session->set_userdata($login_session);
                  redirect('Authentication/index');
                } else {
                    $this->session->set_flashdata('exception_1', lang('user_not_active'));
                    redirect('Authentication/index');
                }
            } else {
                 $this->session->unset_userdata('user_id');
                $this->session->unset_userdata('full_name');
                $this->session->unset_userdata('phone');
                $this->session->unset_userdata('email_address');
                $this->session->unset_userdata('role');
                $this->session->unset_userdata('menu_access');
                $this->session->unset_userdata('language');
                $this->session->set_flashdata('exception_1', lang('incorrect_email_password'));
                redirect('Authentication/index');
            }
        } else {
            $this->load->view('authentication/login');
        }
    }else{
         $this->load->view('authentication/login');
    }
}
 

    public function userProfile() {
        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }
         $data = array();
         $data['count_customer'] = $this->Authentication_model->countCustomer('tbl_customers_session');
         $data['count_reservation'] = $this->Authentication_model->countReservation('tbl_reservation');
         $data['count_reservationpending'] = $this->Authentication_model->countreservationPending('tbl_reservation');
         $data['count_reservationconfirmed'] = $this->Authentication_model->countreservationConfirmed('tbl_reservation');
         $data['count_reservationcancel'] = $this->Authentication_model->countreservationCancel('tbl_reservation');
         $data['notification'] = $this->Authentication_model->Notification();
         $data['main_content'] = $this->load->view('authentication/userProfile', $data, TRUE);
         $this->load->view('userHome', $data);
       
    }
    public function logOut() {
        //User Information 
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('full_name');
        $this->session->unset_userdata('phone');
        $this->session->unset_userdata('email_address');
        $this->session->unset_userdata('role');
        $this->session->unset_userdata('menu_access');
        $this->session->unset_userdata('language');
        redirect('Authentication/index');
    }
    public function setlanguage(){
    $id=$this->session->userdata('user_id');
    $language=$this->input->post('language');
    if ($language == "") {
        $language = "english";
    }
    $data['language']=$language;
    $this->session->set_userdata('language', $language);
    $this->db->WHERE('id',$id);
    $this->db->update('tbl_users',$data);
    redirect($_SERVER["HTTP_REFERER"]);
   }

}
