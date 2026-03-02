<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Master_model
 *
 * @author user
 */
class Home_model extends CI_Model {



public function getCustomerInformation($customer_no, $password)
 {
    $this->db->select("*");
    $this->db->from("tbl_customers_session");
    $this->db->where("phone", $customer_no);
    $this->db->where("password", $password);
    return $this->db->get()->row();
 }
public function insert($data, $table_name)
 {
    $this->db->insert($table_name, $data);
    return $this->db->insert_id();
 }
 public function updateInformation($data, $id,$sec_id, $table_name) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $sec_id);
        $this->db->update($table_name, $data);
    }
public function updateInformationById($id,$table_name,$data) {
        $this->db->where('id', $id);
        $this->db->update($table_name, $data);
    }
}?>