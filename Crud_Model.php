<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Crud_Model extends CI_model
{
  public function saveInputData($data)
  {
    //update
    $DBData = [
      'firstname'  => $data['firstname'],
      'lastname' => $data['lastname'],
      'dob' => date('Y-m-d', strtotime(str_replace('/', '-', $data['dob']))),
      'address' => $data['address'],
      'contactno' => $data['contactno'],
      'email' => $data['email'],
      'gender' => $data['gender'],
    ];

    if (isset($data['filepath'])) {
      $DBData['filepath'] = $data['filepath'];
    }

    if (isset($data['id']) && $data['id'] != '') {
      $this->db->where('id', $data['id']);
      $result1 = $this->db->update('crud_table', $DBData);
      if ($result1) {
        return "updated";
      } else {
        return false;
      }
    } else {
      $DBData['tstatus'] = 1;
      $this->db->insert('crud_table', $DBData);
      $insertId = $this->db->insert_id();
      if ($insertId > 0) {
        return "saved";
      } else {
        return false;
      }
    }
  }

  public function getInputData()
  {
    $this->db->select('*');
    $this->db->from('crud_table');
    $this->db->where('tstatus', 1);
    $result = $this->db->get()->result_array();
    // echo $this->db->last_query();exit;
    return ($result);
  }

  public function editInputData($id)
  {
    $this->db->select('*');
    $this->db->from('crud_table');
    $this->db->where('id', $id);
    $data = $this->db->get()->row_array();
    return $data;
  }


  public function deleteInputData($id, $data)
  {

    $this->db->where('id', $id);
    $this->db->update('crud_table', $data);
    if ($this->db->affected_rows() > 0) {
      return TRUE;
    } else {
      return FALSE;
    }
  }
}
