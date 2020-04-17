<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Installation_closing extends CI_Controller {

    /**
     * Create on : 21-09-2015
     * By : Korgho Issa
     * For :   
     *
     */
    public function __construct() {
        parent::__construct();

        $this->load->model('sys/license_model');
    }

    public function index($lang = "fr") {
        $fileName = "application/controllers/installation.php";
        @rename($fileName, "application/controllers/installationOld.php");
        redirect(base_url(), 'refresh');
    }


}
