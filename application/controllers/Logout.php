<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Logout extends CI_Controller {

    /**
     * Create on : 27-04-2015
     * By : Korgho Issa
     * For : administration controler 
     *
     */
    public function __construct() {
        parent::__construct();
    }

    public function index($ajax = FALSE) {
        $this->session->sess_destroy();
        redirect('/');
    }

   
}
