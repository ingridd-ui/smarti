<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Espace_etudiant extends CI_Controller {

    /**
     * Module: comptabilite
     * Created on : 28-03-2017
     * By : Korgho Issa
     * */
    public $idInstitution;

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('etudiant')) {
            if ($this->input->is_ajax_request()) {
                show_error("Session Expired", 401);
            } else {
                $this->login();
            }
        }
        $this->load->model('recordSet');
        $this->lang->load("espace_etudiant", $this->session->userdata('language'));        
    }
    
    public function index($ajax = FALSE) {
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_etudiant/index', false, TRUE)));
        } else {
            $this->viewloader->espace_etudiant('espace_etudiant/index', false);
        }
    }

    
}

//end of class
