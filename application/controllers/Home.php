<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Home extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : administration controler 
     *
     */
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logdata')) {
            if ($this->input->is_ajax_request()) {
                show_error("Session Expired", 401);
            } else {
                redirect(base_url());
            }
        }
    }


    public function index($ajax = FALSE) {
        $this->load->model('recordSet');
        $this->lang->load("home", $this->session->userdata('language'));
        $this->load->helper('functions');
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
       
        $idUser = element('idUser', $this->session->userdata('logdata'));
        $res = $rs->sql(" Select * 
                                                from dbs_sys_fullcalendar 
                                                where  idInstitution = $idInstitution AND (createdBy = $idUser OR isPublic = 1)
                                                order BY dateDebut DESC
                                              ");
        $json = '';
        $isFirstTime = true;
        if ($res) {
            foreach ($res as $row) {
                if ($isFirstTime) {
                    $isFirstTime = FALSE;
                } else {
                    $json .=",";
                }
                $d = $row->dateDebut;
                $f = date('Y-m-d', strtotime($row->dateFin.' + 1 days'));
                if ($row->isRepetitive) {
                    $row->description = "[r] " . $row->description;
                    $f = date('Y-m-d'); //gl_date_add(date('Y-m-d'), gl_date_diff($d, $f)." days");
                    $d = date('Y-m-d');
                }
                $json .= '{id:' . $row->id . ',title:"' . $row->description . '",start:"' . $d . '",end:"' . $f . '"}';
            }
        }
         $data["defaultDate"] = date("Y-m-d");
        $data["jsonEvents"] = $json;
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/home/index', $data, TRUE)));
        } else {
            $this->viewloader->backOffice('espace_admin/home/index', $data);
        }
    }


}

//end class
