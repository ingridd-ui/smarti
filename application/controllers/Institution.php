<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Institution extends CI_Controller {

    /**
     * Create on : 13 sept 2015
     * By : Korgho Issa
     * For :  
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
    
    public function imgresizer($ajax = FALSE) {
        if ($ajax) {
            $footer = '<button id="_avatar_img_cancel"  class="btn btn-default" onclick="reset_popup_preview_state()" type="button">Fermer</button>
                        <button id="_avatar_img_validate" onclick="profile_update_profile()" class="btn btn-primary avatar-save" >Valider</button>';
            $data['src_folder'] = 'dbfiles/company_profile/';
            $data['img_width'] = '260';
            $data['img_height'] = '180';
            $data['img_aspectratio'] = 260/180;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/img_resizer', $data, TRUE), "footer" => $footer));
        }
    }

    public function maj_institution($ajax = FALSE) {
        $this->lang->load("sys_institution", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1002)) {
                $rs = new RecordSet("Select *
                                    from dbs_institution ORDER BY nom");
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/institution/institution_maj', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function savenew_institution() {
       $rs = new RecordSet();

        //control license
        //control if doublon

        $data = array(
            "nom" => $this->input->post("nom"),
            "numReg" => $this->input->post("numregistration"),
            "dateReg" => $rs->toDate($this->input->post("dateregistration")),
            "tel" => $this->input->post("tel")
        );

        $idInstitution = $rs->insert($data, "dbs_institution");
        
        $this->load->model('sys/license_model');
        $activationCode = $this->license_model->get_item_license_code($idInstitution);
        $rs->query("Update dbs_institution set activationCode = '" . $activationCode . "' where id = $idInstitution");

        $res = $rs->sql("Select * from dbs_sys_module");
        if ($res) {
            foreach ($res as $row) {
                if (true) { //verify module license
                    $dataModule = array(
                        "idInstitution" => $idInstitution,
                        "idModule" => $row->id
                    );
                   $rs->insert($dataModule, "dbs_sys_module_institution");
                }
            }
        }
        

        $dataGroup = array(
            "description" => $this->input->post("groupName"),
            "idInstitution" => $idInstitution,
            "isActif" => 1
        );
        $idGroup = $rs->insert($dataGroup, "dbs_sys_user_group");

        $sqlCmd = "SELECT distinct menu.id as menuId
                      FROM dbs_sys_module_institution mod_ins, dbs_sys_menu menu, dbs_sys_module module
                      WHERE module.id = mod_ins.idModule AND module.id = menu.idModule 
                            AND mod_ins.idInstitution = $idInstitution ";

        $res = $rs->sql($sqlCmd);
        
        
        if ($res) {
            foreach ($res as $row) {
                $dataGroupRight = array(
                    "idGroup" => $idGroup,
                    "idInstitution" => $idInstitution,
                    "idMenu" => $row->menuId
                );
                $rs->insert($dataGroupRight, "dbs_sys_group_right_admin");
            }
        }
        
       

        $dataUser = array(
            "nomPren" => $this->input->post("nompren"),
            "email" => $this->input->post("login"),
            "pwd" => md5($this->input->post("pwd")),
            "idInstitution" => $idInstitution,
            "idGroup" => $idGroup,
            "isActif" => 1
        );

        $idUser = $rs->insert($dataUser, "dbs_sys_admin_users");

        $this->load->model('sys/license_model');
        $activationCode = $this->license_model->get_item_license_code($idUser);
        $rs->query("Update dbs_sys_admin_users set activationCode = '" . $activationCode . "' where id = $idUser");


        print json_encode(array("status" => "success", "result" => "i-" . $idInstitution . "|g-" . $idGroup . "|u-" . $idUser));
    }

    public function edit_institution($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_institution", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['title'] = $this->lang->line('edit_institution');
        $this->load->helper("functions");
        $data ["imgFolder"] = "sys_logo";
        if ($ajax) {
            $footer = FALSE;
            $res = $rs->sql("Select * from dbs_institution
                      where id = ?", $idInstitution);
            if ($rs->numberRecord > 0) {
                $data["record"] = $res[0];

                if ($rs->isAuthorized(1002)) {
                    $data["autorized_user"] = TRUE;
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="inst_conf_UpdateRecord()">' . $this->lang->line('save') . '</button>';
                }
            }
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/institution/institution_edit', $data, TRUE), "footer" => $footer));
        }
    }
    
    function update_logo() {
        $this->load->model('general/ImageResizer');
        $ext = pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION);
        $id =  element('idInstitution', $this->session->userdata('logdata'));
        $_fname = 'comp_' . $id . '.' . $ext;
        $crop = new ImageResizer('dbfiles/company_profile/' . $_fname, $_POST['avatar_data'], $_FILES['avatar_file']);
        if ($crop->getMsg() == '') {
            $rs = new RecordSet();
            $rs->query('Update dbs_institution set logo = ? where id = ' . element('idInstitution', $this->session->userdata('logdata')),$_fname);
            $this->session->set_userdata('logo', $_fname);
            print json_encode(array('status' => 'success','fname'=>$_fname, 'state' => 200, 'message' => $crop->getMsg()));
        } else {
            print json_encode(array('status' => 'fail'));
        }
    }

    public function new_institution($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_institution", $this->session->userdata('language'));
        $data['title'] = $this->lang->line('new_institution');
        $this->load->model('sys/license_model');
        $ar = $this->license_model->get_license_item_status("noIns");

        if ($ajax) {
            if ($ar && $ar['actual_value'] < $ar['license_value'] || $ar['license_value'] == 99) {
                if ($rs->isAuthorized(1002)) {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="confSavenewrecord_institution(this)">' . $this->lang->line('save') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/institution/institution_new', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["errorCode"] = "noIns";
                $data["number"] = $ar['license_value'];
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/license_limited', $data, TRUE)));
            }
        }
    }

    public function update_institution() {
        $rs = new RecordSet();
        $where = array(
            "id" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = $rs->getFormdata(array("nom", "numReg", "email", "tel", "devise", "tva", "ville", "bp", "adrLigne1", "adrLigne2", "adrLigne3"));
        $data["dateReg"] = $rs->toDate($this->input->post("dateReg"));
        $status = $rs->update($data, $where, "dbs_institution");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_institution_logo() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $fName = $this->input->post("picture");
        $file = "dbfiles/company_profile/" . $fName;
        $res = true;
        if (file_exists($file)) {
            $res = unlink($file);
        }
        if ($res) {
            $where = array(
                "id" => $idInstitution
            );
            $status = $rs->update(array("logo" => ""), $where, "dbs_institution");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function validate_evaluation_email() {
        $rs = new RecordSet();
        $email = $this->input->post("email");
        $res = $rs->sql('Select id from dbs_sys_admin_users where email = ?',$email );
        if($rs->numberRecord>0){
            print json_encode(array("status" => "exist")); 
        }  else {
            print json_encode(array("status" => "noexist"));
        }
        
    }

}
