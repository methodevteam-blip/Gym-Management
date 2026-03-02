<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of user_model
 *
 * @author user
 */

class Authentication_model extends CI_Model {
    public function __construct(){
        parent::__construct(); 
        if ($this->session->has_userdata('language')) {
            $language = $this->session->userdata('language');
        }else{
            $language = 'english';
        }  
        $this->lang->load("$language", "$language");
    }

    public function getUserInformation($email_address, $password) {
        $this->db->select("*");
        $this->db->from("tbl_users");
        $this->db->where("email_address", $email_address);
        $this->db->where("password", $password);
        $this->db->where("active_status", 'Active');
        $this->db->where("del_status", 'Live');
        return $this->db->get()->row();
    }

 public function countCustomer($table_name){
        
        return $count_customer = $this->db->query("select count(*) as count_customer from $table_name")->row();
    }
    
     public function countReservation($table_name){
        
        return $count_reservation = $this->db->query("select count(*) as count_reservation from $table_name")->row();
    }
    
    public function countreservationPending($table_name){
        
        return $count_reservationpending = $this->db->query("select count(*) as count_reservationpending from $table_name where status = 'Pending'")->row();
    }
    
    public function countreservationConfirmed($table_name)
    {
        return $count_reservationconfirmed = $this->db->query("select count(*) as count_reservationconfirmed from $table_name where status = 'Confirmed'")->row();
    }
    
     public function countreservationCancel($table_name)
    {
        return $count_reservationcancel = $this->db->query("select count(*) as count_reservationcancel from $table_name where status = 'Cancel'")->row();
    }
    public function Notification(){
        $startMonth = date('Y-m-d');
        $endMonth = date('Y-m-d', strtotime("+3 days"));
      $this->db->select('tbl_reservation.*,tbl_customers_session.name,tbl_customers_session.phone,tbl_customers_session.email');
      $this->db->from('tbl_reservation');
      $this->db->join('tbl_customers_session', 'tbl_customers_session.id = tbl_reservation.user_id', 'left');
      $this->db->where('tbl_reservation.end_date >=', $startMonth);
      $this->db->where('tbl_reservation.end_date <=', $endMonth);
      $this->db->where("del_status","Live");
      $this->db->order_by('tbl_reservation.id', 'DESC');
      return $this->db->get()->result();
    }
}

