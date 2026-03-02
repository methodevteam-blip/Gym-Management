<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of common_model
 *
 * @author user
 */ 
class Reservation_model extends CI_Model {
    
    public function __construct(){
        parent::__construct(); 
        if ($this->session->has_userdata('language')) {
            $language = $this->session->userdata('language');
        }else{
            $language = 'english';
        }  
        $this->lang->load("$language", "$language");
    }
   
   public function insertInformation($data, $table_name) {
        $this->db->insert($table_name, $data);
        return $this->db->insert_id();
    }
    public function setDefaultTimezone() {
        $this->db->select("time_zone");
        $this->db->from('tbl_settings'); 
        $this->db->where('company_id', $this->session->userdata('company_id'));
        $zoneName = $this->db->get()->row();
        if ($zoneName)
            date_default_timezone_set($zoneName->time_zone);
    }
    public function updateInformation($data, $id, $table_name) {
        $this->db->where('id', $id);
        $this->db->update($table_name, $data);
    }
    public function getDataById($id, $table_name) {
        $this->db->select("*");
        $this->db->from($table_name);
        $this->db->where("id", $id);
        return $this->db->get()->row();
    }
    public function reservation($startMonth = '', $endMonth = '', $status = ''){
      $this->db->select('tbl_reservation.*,tbl_customers_session.name,tbl_customers_session.phone,tbl_customers_session.email');
      $this->db->from('tbl_reservation');
      $this->db->join('tbl_customers_session', 'tbl_customers_session.id = tbl_reservation.user_id', 'left');
        if($startMonth != '' && $endMonth != '') {
                $this->db->where('tbl_reservation.created_at>=', $startMonth);
                $this->db->where('tbl_reservation.created_at <=', $endMonth);
            }
        if($startMonth != '' && $endMonth == '') {
                $this->db->where('tbl_reservation.created_at>=', $startMonth);
            }
        if($startMonth == '' && $endMonth != '') {
                $this->db->where('tbl_reservation.created_at <=', $endMonth);
            }
        if($status != '') {
                $this->db->where('tbl_reservation.status',$status);
            }
      $this->db->where("del_status","Live");
      $this->db->order_by('tbl_reservation.id', 'DESC');
      return $this->db->get()->result();
    }
    public function report_reservation($startMonth = '', $endMonth = ''){
      $this->db->select('tbl_reservation.*,tbl_customers_session.name,tbl_customers_session.phone,tbl_customers_session.email');
      $this->db->from('tbl_reservation');
      $this->db->join('tbl_customers_session', 'tbl_customers_session.id = tbl_reservation.user_id', 'left');
        if($startMonth != '' && $endMonth != '') {
                $this->db->where('tbl_reservation.created_at>=', $startMonth);
                $this->db->where('tbl_reservation.created_at <=', $endMonth);
            }
        if($startMonth != '' && $endMonth == '') {
                $this->db->where('tbl_reservation.created_at>=', $startMonth);
            }
        if($startMonth == '' && $endMonth != '') {
                $this->db->where('tbl_reservation.created_at <=', $endMonth);
            }
                $this->db->where('tbl_reservation.payment_status','Due');
            
      $this->db->where("del_status","Live");
      $this->db->order_by('tbl_reservation.id', 'DESC');
      return $this->db->get()->result();
    }
    public function Notification(){
        $startMonth = date('Y-m-d');
        $endMonth = date('Y-m-d', strtotime("+2 days"));
      $this->db->select('tbl_reservation.*,tbl_customers_session.name,tbl_customers_session.phone,tbl_customers_session.email');
      $this->db->from('tbl_reservation');
      $this->db->join('tbl_customers_session', 'tbl_customers_session.id = tbl_reservation.user_id', 'left');
      $this->db->where('tbl_reservation.end_date >=', $startMonth);
      $this->db->where('tbl_reservation.end_date <=', $endMonth);
      $this->db->where("del_status","Live");
      $this->db->order_by('tbl_reservation.id', 'DESC');
      return $this->db->get()->result();
    }
    public function getSpecificationById($id, $table_name) {
        $this->db->select("*");
        $this->db->from($table_name);
        $this->db->where("good_id", $id);
        return $this->db->get()->result();
    }
    function fetch_subcat($category_id)
    {
        $this->db->where('cat_id', $category_id);
         $this->db->where('del_status','Live');
        $this->db->order_by('sub_cat_name', 'ASC');
        $query = $this->db->get('tbl_subcategories');
        $output = '<option value="">'.lang('select').'</option>';
        foreach($query->result() as $row){
            $output .= '<option value="'.$row->id.'">'.$row->sub_cat_name.' - '.$row->sub_cat_name_arabic.'</option>';
        }
            return $output;
 }
}?>
