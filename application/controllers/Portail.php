<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Portail extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : administration controler 
     *
     */
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('language')) {
            $this->session->set_userdata('language', $this->config->item("sys_language"));
        }
    }

    public function index() {
        $this->load->view('portail/index');
    }

}
