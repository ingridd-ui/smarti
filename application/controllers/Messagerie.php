<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Messagerie extends CI_Controller {

    /**
     * Create on : 
     * By : Korgho Issa
     * For : administration controler 
     * ON: 08-10-2014
     *
     */
    public function __construct() {
        parent::__construct();

        if (!$this->session->userdata('logdata')) {
            if ($this->input->is_ajax_request()) {
                show_error("Session Expired", 401);
            } else {
                $this->login();
            }
        }

        $this->load->model('recordSet');
    }

    public function index($ajax = FALSE) {
        $this->home($ajax);
    }

    public function home($ajax = FALSE) {

        $this->lang->load("home", $this->session->userdata('language'));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/home/index', FALSE, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/messageri/home/index', FALSE);
        }
    }

    //config
    public function configuration($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $data['cc'] = $this->config->item("setting_email_cc");
        $data['from'] = $this->config->item("setting_email_from");
        
        $data['sms_from'] = $this->config->item("setting_sms_from");
        $data['sms_gateway'] = $this->config->item("setting_sms_gateway_provider");
        $data['sms_telindicateur'] = $this->config->item("setting_phone_no_indicator");
        
        $data['cm_authentification'] = $this->config->item("setting_gateway_cm_authentification");
        $data['cm_url'] = $this->config->item("setting_gateway_cm_url");
        $data['infobip_authentification'] = $this->config->item("setting_gateway_infobip_authentification");
        $data['infobip_url'] = $this->config->item("setting_gateway_infobip_url");
        $data['infobip_username'] = $this->config->item("setting_gateway_username");
        $data['infobip_mdp'] = $this->config->item("setting_gateway_mdp");

        if ($ajax) {
            if ($rs->isAuthorized(7004)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/configuration', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/messageri/configuration', FALSE);
        }
    }

    public function sms_new($ajax = TRUE) {
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $data['sms_gateway_provider'] = $this->config->item('setting_sms_gateway_provider');
        $data['sms_from'] = $this->config->item('setting_sms_from');
        $data['sms_telindicateur'] = $this->config->item("setting_phone_no_indicator");
        $this->load->helper("functions");
        //$para = array(date("Y-m-1"),date("Y-m-t"));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(7006)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/new', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backoffice('messagerie/email/list', $data);
        }
    }

    public function save_email_setting() {
        $fileName = "application/config/config.php";

        $cc = $this->input->post('cc');
        $from = $this->input->post('from');
        $pattern = array(
            '$config[\'setting_email_from\']',
            '$config[\'setting_email_cc\']'
        );

        $newValue = array(
            '$config[\'setting_email_from\'] = \'' . '' . $from  . '\';',
            '$config[\'setting_email_cc\'] = \'' . '' . $cc . '\';',
        );

        $this->load->library('general');

        $this->general->updateIni($fileName, $pattern, $newValue);
        print json_encode(array("status" => "success"));
    }

    public function save_sms_setting() {
        $fileName = "application/config/config.php";

        $gateway = $this->input->post('gateway');
        $from = $this->input->post('from');
        $indicator = $this->input->post('indicator');

        $pattern = array(
            '$config[\'setting_sms_from\']',
            '$config[\'setting_sms_gateway_provider\']',
            '$config[\'setting_phone_no_indicator\']',
        );

        $newValue = array(
            '$config[\'setting_sms_from\'] = \'' . '' . $from . '\';',
            '$config[\'setting_sms_gateway_provider\'] = \'' . '' . $gateway . '\';',
            '$config[\'setting_phone_no_indicator\'] = \'' . '' . $indicator . '\';'
        );

        $this->load->library('general');

        $this->general->updateIni($fileName, $pattern, $newValue);
        print json_encode(array("status" => "success"));
    }
    
    public function save_infobip_setting() {
        $fileName = "application/config/config.php";

        $url = $this->input->post('url');
        
        $username = $this->input->post('username');
        $mdp = $this->input->post('mdp');
        $auth = base64_encode($username.':'.$mdp);
        $pattern = array(
            '$config[\'setting_gateway_infobip_url\']',
            '$config[\'setting_gateway_infobip_authentification\']',
            '$config[\'setting_gateway_username\']',
            '$config[\'setting_gateway_mdp\']'
        );

        $newValue = array(
            '$config[\'setting_gateway_infobip_url\'] = \'' . '' . $url . '\';',
            '$config[\'setting_gateway_infobip_authentification\'] = \'' . '' . $auth . '\';',
            '$config[\'setting_gateway_username\'] = \'' . '' . $username . '\';',
            '$config[\'setting_gateway_mdp\'] = \'' . '' . $mdp . '\';',
        );

        $this->load->library('general');

        $this->general->updateIni($fileName, $pattern, $newValue);
        print json_encode(array("status" => "success"));
    }
    
    public function save_cm_setting() {
        $fileName = "application/config/config.php";

        $url = $this->input->post('url');
        $auth = $this->input->post('authentification');

        $pattern = array(
            '$config[\'setting_gateway_cm_url\']',
            '$config[\'setting_gateway_cm_authentification\']'
        );

        $newValue = array(
            '$config[\'setting_gateway_cm_url\'] = \'' . '' . $url . '\';',
            '$config[\'setting_gateway_cm_authentification\'] = \'' . '' . $auth . '\';'
        );

        $this->load->library('general');

        $this->general->updateIni($fileName, $pattern, $newValue);
        print json_encode(array("status" => "success"));
    }

    //email

    public function email_list($ajax = FALSE) {
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/email/onbuilding', FALSE, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backoffice('messagerie/email/onbuilding');
        }
    }

//    public function email_list($ajax = FALSE) {
//        $this->lang->load("messagerie", $this->session->userdata('language'));
//        $owner = element('idUser', $this->session->userdata('logdata'));
//        $this->load->helper("functions");
//        //$para = array(date("Y-m-1"),date("Y-m-t"));
//        $rs = new RecordSet();
//        if ($rs->isAuthorized(7001)) {
//            $data["email_from"] = $this->config->item('setting_email_from');
//            $data["rsMsg"] = $rs->sql("Select e.* , GROUP_CONCAT(CONCAT('<span class=\'label label-info\'>',r.email,'</span>') SEPARATOR '  ') as recepteur "
//                    . "                from (dbs_msg_email e Left outer join dbs_msg_email_recepteur r ON e.id = r.idMsg) "
//                    . "                where e.createdBy = $owner GROUP BY e.id");
//            if ($ajax) {
//                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/email/list', $data, TRUE)));
//            } else {
//                $this->load->library('viewloader');
//                $this->viewloader->backoffice('messagerie/email/list', $data);
//            }
//        } else {
//            if ($ajax) {
//                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
//                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
//            }
//        }
//    }

    public function delete_email() {
        $rs = new RecordSet();
        $target = $this->input->post('target');

        $rs->query("Delete from dbs_msg_email_recepteur WHERE idMsg = ?", $target);

        $where = array('id' => $target);
        $res = $rs->delete($where, "dbs_msg_email");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    function get_email_sento_form($ajax = FALSE) {
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rsClasse = new RecordSet("Select id, description
                                            From dbs_classe
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
        $data["rsClasse"] = $rsClasse;
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/email/sendto_form', $data, TRUE)));
        }
    }

    public function save_email_as_draft() {
        $rs = new RecordSet();
        $user = element('idUser', $this->session->userdata('logdata'));
        $sendto = $this->input->post('sendto');
        $data = array(
            "sujet" => $this->input->post('subject'),
            "message" => $this->input->post('message'),
            "createdBy" => $user
        );
        $res = $rs->insert($data, "dbs_msg_email");
        if ($res) {
            $ar = explode(',', $sendto);
            $send = array();
            if ($ar) {
                foreach ($ar as $email) {
                    if (!in_array($email, $send)) {
                        $send [] = $email;
                        $rs->insert(array("idMsg" => $res, "email" => $email), "dbs_msg_email_recepteur");
                    }
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    function send_email_($str_sendto_list, $subjet, $message, $attach_path = NULL) {
        $this->load->library('email');
        $this->email->clear(TRUE);

        $user_name = element('username', $this->session->userdata('logdata'));
        $cc = $this->config->item('setting_email_cc');
        $from = $this->config->item('setting_email_from');

        $this->email->from($from, $user_name);
        $this->email->to($str_sendto_list);
        $this->email->cc($cc);
        $this->email->bcc($str_sendto_list);

        $this->email->subject($subjet);
        $this->email->message($message);
        if (!is_null($attach_path)) {
            $this->email->attach($attach_path);
        }

        $this->email->send();
        return $this->email->print_debugger();
    }

    public function send_new_msg_email() {

        $rs = new RecordSet();
        $user = element('idUser', $this->session->userdata('logdata'));

        $sendto = $this->input->post('sendto');
        $subjet = $this->input->post('subject');
        $message = $this->input->post('message');

        $data = array(
            "sujet" => $subjet,
            "message" => $message,
            "dateEnvoie" => date('Y-m-d'),
            "createdBy" => $user
        );
        $res = $rs->insert($data, "dbs_msg_email");

        $str_sendto_list = '';
        if ($res) {
            $ar = explode(',', $sendto);
            $send = array();
            if ($ar) {
                foreach ($ar as $email) {
                    if (!in_array($email, $send)) {
                        $send [] = $email;
                        $str_sendto_list .= $email . ',';
                        $rs->insert(array("idMsg" => $res, "email" => $email), "dbs_msg_email_recepteur");
                    }
                }
            }

            $str_sendto_list = rtrim($str_sendto_list, ',');
            $msg_res = $this->send_email_($str_sendto_list, $subjet, $message);

            print json_encode(array("status" => "success", "result" => $msg_res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function send_draftemail() {
        $rs = new RecordSet();

        $target = $this->input->post('target');
        $res = $rs->sql('Select email from dbs_msg_email_recepteur where idMsg = ? ', $target);

        $str_sendto_list = '';

        if (!$res) {
            print json_encode(array("status" => "fail", "code" => "no_send_to"));
            exit();
        } else {
            foreach ($res as $row) {
                $str_sendto_list .= $row->email . ',';
            }
        }
        $str_sendto_list = rtrim($str_sendto_list, ',');
        $subjet = '';
        $message = '';

        $res = $rs->sql('Select * from dbs_msg_email where id= ? ', $target);
        if ($res) {
            $ar = $res[0];
            $subjet = $ar->sujet;
            $message = $ar->message;
        } else {
            print json_encode(array("status" => "fail", "code" => "msg_404"));
            exit();
        }

        $user = element('idUser', $this->session->userdata('logdata'));

        $data = array(
            "dateEnvoie" => date('Y-m-d')
        );
        $where = array(
            "id" => $target
        );
        $res = $rs->update($data, $where, "dbs_msg_email");

        if ($res) {

            $msg_res = $this->send_email_($str_sendto_list, $subjet, $message);

            print json_encode(array("status" => "success", "result" => $msg_res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function sms_list($ajax = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $data['sms_gateway_provider'] = $this->config->item('setting_sms_gateway_provider');
        $data['sms_from'] = $this->config->item('setting_sms_from');
        $data['sms_telindicateur'] = $this->config->item("setting_phone_no_indicator");
        
        $dd = date("Y-m-1");
        $df = date("Y-m-t");
        $data['dd'] =  date("01/m/Y");
        $data['df'] =  date("t/m/Y");
        if($this->input->post('dd') && $this->input->post('df')){
            $dd = $rs->toDate($this->input->post('dd'));
            $df = $rs->toDate($this->input->post('df'));
            $data['dd'] = $this->input->post('dd');
            $data['df'] = $this->input->post('df');
        }
        
        $para = array($dd, $df, $idInstitution);
        
        $data["rsMsg"] = $rs->sql("Select *, date_format(dateEnvoie,'%d/%m/%Y') as dateEnvoie,  recepteur
                  from dbs_msg_sms where dateEnvoie is not null and dateEnvoie Between ? and ? and idInstitution = ? ", $para);
        if ($ajax) {
            if ($rs->isAuthorized(7005)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backoffice('messagerie/email/list', $data);
        }
    }

    public function sms_draft($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['sms_gateway_provider'] = $this->config->item('setting_sms_gateway_provider');
        $data['sms_from'] = $this->config->item('setting_sms_from');
        $data['sms_telindicateur'] = $this->config->item("setting_phone_no_indicator");

        $dd = date("Y-m-1");
        $df = date("Y-m-t");
        $data['dd'] =  date("01/m/Y");
        $data['df'] =  date("t/m/Y");
        if($this->input->post('dd') && $this->input->post('df')){
            $dd = $rs->toDate($this->input->post('dd'));
            $df = $rs->toDate($this->input->post('df'));
            $data['dd'] = $this->input->post('dd');
            $data['df'] = $this->input->post('df');
        }
        
        $para = array($dd, $df, $idInstitution);
        
        $data["rsMsg"] = $rs->sql("Select *, date_format(createdOn,'%d/%m/%Y') as createdOn,  recepteur
                  from dbs_msg_sms where dateEnvoie is null and createdOn Between ? and ? and idInstitution = ? ", $para);
        
        if ($ajax) {
            if ($rs->isAuthorized(7007)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/draft', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backoffice('messagerie/email/list', $data);
        }
    }
    
    public function sms_historique_search() {
        $rs = new RecordSet();
        $startDate = $rs->toDate($this->input->post("startDate"));
        if (!$startDate) {
            $startDate = date("Y-m-1");
        }
        $endDate = $rs->toDate($this->input->post("endDate"));
        if (!$endDate) {
            $endDate = date("Y-m-t");
        }
        $para = array($startDate, $endDate, "%" . $this->input->post('remarque') . '%');
        $res = $rs->sql("Select s.id, s.remarque, s.message,date_format(dateEnvoie,'%d/%m/%Y') as dateEnvoie,  GROUP_CONCAT(CONCAT('<span class=\'label label-info\'>',r.tel, '<span class=\'label label-default\'>',r.status,'</span>','</span>') SEPARATOR '  ') as recepteur "
                . "                from (dbs_msg_sms s Left outer join dbs_msg_sms_recepteur r ON s.id = r.idMsg) "
                . "                where dateEnvoie Between ? and ? and remarque like ? GROUP BY s.id DESC", $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function delete_sms() {
        $rs = new RecordSet();
        $target = $this->input->post('target');

        $where = array('id' => $target);
        $res = $rs->delete($where, "dbs_msg_sms");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    function get_sms_sento_form($ajax = FALSE) {
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['sms_telindicateur'] = $this->config->item("setting_phone_no_indicator");
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/sendto_form', $data, TRUE)));
        }
    }

    function send_sms_to_gateway_provider($phone_list, $message) {
        $this->load->library('sms_gateway');
        $gateway = $this->config->item("setting_sms_gateway_provider");
        $response = FALSE;
        switch ($gateway) {
            case 'cm':
                $response = $this->sms_gateway->cm_sendMessage($phone_list, $message);
                break;
            case 'infobip':
                $response = $this->sms_gateway->infobip_sendMessage($phone_list, $message);
                break;
            default:
                break;
        }
       return $response; 
    }

    public function send_new_msg_sms() {

        $rs = new RecordSet();
        $user = element('idUser', $this->session->userdata('logdata'));
        $sendto = $this->input->post('sendto');
        $message = $this->input->post('message');
        $data = array(
            "message" => $message,
            'recepteur'=> $sendto,
            "remarque" => $this->input->post('remarque'),
            'gateway' => $this->config->item("setting_sms_gateway_provider"),
            "createdBy" => $user,
            'idInstitution' =>element('idInstitution', $this->session->userdata('logdata'))
        );
        if($this->input->post('opt') >0){
            $data['dateEnvoie'] = date('Y-m-d');
        }
        $res = $rs->insert($data, "dbs_msg_sms");

        if ($res) {
            if($this->input->post('opt') >0){
                $this->send_sms_to_gateway_provider($sendto, $message);
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function send_draft_sms() {
        $rs = new RecordSet();
        $target = $this->input->post('target');
        $res1 = $rs->sql('Select * from dbs_msg_sms where id = ? ',$target);
        $res = $rs->update(array("dateEnvoie" => date('Y-m-d')), array( "id" => $target), "dbs_msg_sms");
        $phonlist = $res1[0]->recepteur;
        $message = $res1[0]->message;
        if ($res) {
            $this->send_sms_to_gateway_provider($phonlist, $message);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function get_list_personnel() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data['dataset'] = $rs->sql('Select concat(matricule, " | ", nom," ",prenom ) as nompren, tel from dbs_rh_personnel where isDeleted = 0 and idInstitution = ?', $idInstitution);
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_result', $data, TRUE)));
    }

    public function get_etudiant_search_para() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $sql = "Select id, status, dateDebut, datefin, if(date_format(datedebut,'%Y') = date_format(datefin,'%Y'),date_format(datefin,'%Y'), CONCAT(date_format(datedebut,'%Y'),'-',date_format(datefin,'%Y')) ) AS description "
                . "From dbs_annee_scholaire "
                . "Where idInstitution =  $idInstitution "
                . "Order BY datedebut";
        $data["rsAnnee"] = new RecordSet($sql);

        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_para_etudiant', $data, TRUE)));
    }

    public function get_etudiant_liste() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['dataset'] = $rs->sql("SELECT CONCAT(matricule, ' | ', nom,' ', prenom) AS nompren, tel
            FROM dbs_etudiant e, dbs_inscription ins
            WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
          ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee"))
        );
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_result', $data, TRUE)));
    }

    public function get_rappeletudiantnonjrs_search_para() {
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("messagerie", $this->session->userdata('language'));
        $sql = "Select id, status, dateDebut, datefin, if(date_format(datedebut,'%Y') = date_format(datefin,'%Y'),date_format(datefin,'%Y'), CONCAT(date_format(datedebut,'%Y'),'-',date_format(datefin,'%Y')) ) AS description "
                . "From dbs_annee_scholaire "
                . "Where idInstitution =  $idInstitution "
                . "Order BY datedebut";
        $data["rsAnnee"] = new RecordSet($sql);

        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_para_rappeletudiantnonjrs', $data, TRUE)));
    }
    
    public function get_biblio_search_para() {
        $this->lang->load("messagerie", $this->session->userdata('language'));
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_para_biblio', FALSE, TRUE)));
    }
    
    public function get_bibilio_livre_non_retourner() {
        $rs = new RecordSet();
        $para = array(element('idInstitution', $this->session->userdata('logdata')));
        $and = '';
        if ($this->input->post("r_dd") !== '' && $this->input->post("r_df") !== '') {
            $and .= ' and dateRetour between ? and ? ';
            $para[] = $rs->toDate($this->input->post("r_dd"));
            $para[] = $rs->toDate($this->input->post("r_df"));
        } 

        if ($this->input->post("e_dd") !== '' && $this->input->post("e_df") !== '') {
            $and .= ' and dateEmprunt between ? and ? ';
            $para[] = $rs->toDate($this->input->post("e_dd"));
            $para[] = $rs->toDate($this->input->post("e_df"));
        }
        
        $data['dataset'] = $rs->sql('Select CONCAT(matricule, " | ",nom," ", prenom) AS nompren, tel
                                     From dbs_biblio_emprunt_etudiant empr, dbs_etudiant e where e.id = empr.idEtudiant and empr.idInstitution = ? 
                                     and (select count(*) from dbs_biblio_emprunt_etudiant_livre where idEmprunt = empr.id and dateRetour is null) > 0
                                    ' . $and, $para);

        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_result', $data, TRUE)));
    }

    public function get_rappeletudiantnonjrs() {
        $rs = new RecordSet();
        $filiere = $this->input->post("filiere");
        $annee = $this->input->post("annee");
        $niveau = $this->input->post("niveau");
        $soldesup = $this->input->post("soldesup");
        $soldeinf = $this->input->post("soldeinf");
        $and = '';
        $para = array($filiere, $annee, $niveau);
        if($soldesup > -1){
          $and = ' and solde  > ?';  
          $para [] = $soldesup;
        } elseif($soldeinf > -1) {
            $and = ' and solde  < ?';  
            $para [] = $soldeinf; 
        } else {
            $and = ' and solde  != 0 '; 
        }
        
        $data['dataset'] = $rs->sql("SELECT CONCAT(matricule, ' | ',nom,' ', prenom) AS nompren, email as email, tel, solde
                         From dbs_etudiant e, dbs_inscription i
                         where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idNiveau = ?
                        ".$and." order by solde, nom, prenom", $para);
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_result', $data, TRUE)));
    }

    public function get_rappelrembousement() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $query = 'Select distinct concat(matricule," | ", nom," ",prenom) as nompren, tel1 as tel
                          From dbs_adherent a, dbs_operation_inscription i
                      Where  i.idAdherent = a.id and montantRembourser < montant and a.idInstitution = ?
                ';
        $data['dataset'] = $rs->sql($query, $idInstitution);
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/messagerie/sms/search_result', $data, TRUE)));
    }

}
