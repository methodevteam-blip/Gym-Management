<?php
function dd($value){
    dump($value);
    exit;
}
function dump($value){
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
}

function studentDiscount() {
    $CI = & get_instance();
    $disc = $CI->db->where('id', 1)
                  ->where('status', 'enabled')
                  ->get('tbl_students_discount')
                  ->row();
    return $disc;
}


function resortcategoryName($id) {
    $CI = & get_instance();
    $cat= $CI->db->query("SELECT * FROM tbl_categories where `id`='$id'")->row();
    return $cat;
}
function getCustomerDetails($id) {
    $CI = & get_instance();
    $customer= $CI->db->query("SELECT * FROM tbl_customers_session where `id`='$id'")->row();
    return $customer;
}
function resortGoodsName($id) {
    $CI = & get_instance();
    $cat= $CI->db->query("SELECT * FROM tbl_goods where `id`='$id'")->row();
    return $cat;
}
function resortsubcategoryName($id) {
    $CI = & get_instance();
    $cat= $CI->db->query("SELECT * FROM tbl_subcategories where `id`='$id'")->row();
    return $cat;
}

function partialPayments($reservation_id) {
    $CI = & get_instance();
    $reservation = $CI->db->query("SELECT * FROM partial_payments where `reservation_id`='$reservation_id'")->result();
    return $reservation;
}

function all_specification($good_id) {
    $CI = & get_instance();
    $goods = $CI->db->query("SELECT * FROM tbl_specification where `good_id`='$good_id'")->result();
    return $goods;
}
function reservation_image($res_id) {
    $CI = & get_instance();
    $reservation = $CI->db->query("SELECT * FROM tbl_reservation_file where `reservation_id`='$res_id'")->result();
    return $reservation;
}

