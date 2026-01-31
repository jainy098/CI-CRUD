<?php

// defined('BASEPATH') or exit('No direct script access allowed');
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

class Crud_Controller extends CI_Controller
{

   public function __construct()
   {
      parent::__construct();
      $this->load->model('Crud_Model', 'crudmodel');
   }

   public function loadview()
   {
      $this->load->view('crudview');
   }


   public function saveInputData()
   {

      $data = json_decode($this->input->post('data'), true);


      //******************* upload file and images****************// 
      $config['upload_path']          = './uploads/';
      $config['allowed_types']        = 'gif|jpg|png';
      $config['max_size']             = '*';
      $config['max_width']            = '*';
      $config['max_height']           = '*';

      $this->load->library('upload', $config);

      if (!empty($_FILES) && isset($_FILES['file'])) {
         if (!$this->upload->do_upload('file')) {
            $error = array('error' => $this->upload->display_errors());
            echo json_encode(['status' => 0, 'message' => "Failed..."]);
         } else {
            $uploaddata =  $this->upload->data();
            $data['filepath'] = $uploaddata['file_name'];
         }
      }
      $result = $this->crudmodel->saveInputData($data);
      if ($result == 'saved') {
         echo json_encode(['status' => 1, 'message' => "Data Saved"]);
      } elseif ($result == 'updated') {
         echo json_encode(['status' => 1, 'message' => "Data Updated..."]);
      } else {
         echo json_encode(['status' => 0, 'message' => "Failed..."]);
      }
      // $this->load->view('upload_success', $data); 
      // }
      //*******************  End upload file and images****************// 

   }

   public function getInputData()
   {
      $result = $this->crudmodel->getInputData();
      if ($result) {
         echo json_encode(['status' => 1, 'message' => "Data Get Successfully", 'value' => $result]);
      } else {
         echo json_encode(['status' => 0, 'message' => "Failed..."]);
      }
   }
   public function editInputDatabyid()
   {
      $id = $this->input->post('id');
      $result = $this->crudmodel->editInputData($id);
      // print_r($result);exit;
      if ($result) {
         echo json_encode($result);
      } else {
         echo json_encode(['type' => "ERRINPUT", 'message' => "No Data Found"]);
      }
   }
   public function deleteInputData()
   {
      $id = $this->input->post('id');
      $data['tstatus'] = 0;
      $result = $this->crudmodel->deleteInputData($id, $data);
      if ($result == 1) {
         echo json_encode(['type' => "Success", 'message' => "Data Delete Successflly"]);
      } else {
         echo json_encode(['type' => "ERRINPUT", 'message' => "No Data Found"]);
      }
   }


   public function cancelInputData()
   {
   }

   public function checkoutdata()
   {
      $postdata = json_decode($this->input->post('data'), true);
      $fields = $this->input->post('fields');
      // print_r($postdata[$fields]);exit;
      $fieldsdata = trim($postdata[$fields]);
      $this->db->select('id,email');
      $this->db->from('crud_table');
      $this->db->where(array($fields => $fieldsdata));
      $checkquery = $this->db->get();
      // echo $this->db->last_query();
      // exit;
      if (isset($postdata->id)) {
         if ($checkquery->num_rows() > 0 && $postdata->id != $checkquery->row()->id) {
            echo json_encode(array('status' => 1, 'message' => $fields . ' Already Exist', 'fields' => $fields));
         } else {
            echo json_encode(array('status' => 0, 'message' => '', 'fields' => $fields));
         }
      } else {
         if ($checkquery->num_rows()) {
            echo json_encode(array('status' => 1, 'message' => $fields . ' Already Exist', 'fields' => $fields));
         } else {
            echo json_encode(array('status' => 0, 'message' => '', 'fields' => $fields));
         }
      }
   }
}
