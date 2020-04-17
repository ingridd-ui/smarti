<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class User extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : administration controler 
     *
     */
    public function __construct() {
        parent::__construct();
    }

    public function index() {
        if ($this->session->userdata('logdata')) {
            redirect(base_url() . 'home');
        } else {
            $this->login();
        }
    }

    public function setlanguage($langs) {
        if ($langs == "fr" || $langs == "en") {
            $this->session->set_userdata('language', $langs);
        }
        redirect("administration");
    }

    public function lock_handler() {
        $this->load->model('recordSet');
        $opt = $this->input->post("option");
        $pwd = $this->input->post("pwd");
        if ($opt == "lock") {
            $this->session->set_userdata('is_lock', "yes");
            print json_encode(array("status" => "success"));
        } else {
            $rs = new RecordSet("Select id from dbs_sys_user where id  = ? and pwd = ? ", array(element('idUser', $this->session->userdata('logdata')), md5($pwd)));
            $this->session->unset_userdata('is_lock');
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function login_admin($lang = NULL) {
        if (!file_exists("application/controllers/installation.php")) {
            $lan = (is_null($lang)) ? $this->config->item("sys_language") : $lang;
            $this->session->set_userdata('language', $lan);
            $this->lang->load("sys_login", $lan);
            $this->load->view("login_admin");
        } else {
            redirect(base_url() . "installation");
        }
    }

    public function check_login() {
        $this->load->model('recordSet');
        $user = $this->input->post('email');
        $pwd = $this->input->post('password');
        $typeLogin = $this->input->post('typeLogin');
        $this->load->model('sys/login_model');
        echo $this->login_model->verifyLogin($user, $pwd, $typeLogin);
    }

    public function checkLogin_select_company() {
        $this->load->model('recordSet');
        $user = $this->input->post('email');
        $pwd = $this->input->post('password');
        $comp = $this->input->post('compagnie');
        $this->load->model('sys/login_model');
        echo $this->login_model->verifyLogin_select_comp($user, $pwd, $comp);
    }

    public function Logout() {
        $this->session->sess_destroy();
        redirect(base_url());
    }

    public function profile($ajax = FALSE) {
        $this->load->model('recordSet');
        $this->lang->load("user_profile", $this->session->userdata('language'));

        if ($ajax) {
            $rs = new RecordSet();
            //var_dump(element('idUser', $this->session->userdata('logdata')));
            $data ["userRs"] = $rs->sql("SELECT u.*
                                          FROM dbs_sys_user u
                                          WHERE u.id = ?", element('idUser', $this->session->userdata('logdata')));

            $data ["imgFolder"] = "admin_profile";


            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnCpteUpdate" id="btnCpteUpdate"class="btn btn-primary" onclick="conf_update_profile()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/user/edit_profile', $data, TRUE), "footer" => $footer));
        }
    }

    public function update_userprofile($ajax = FALSE) {
        $this->load->model('recordSet');
        if ($ajax) {
            $rs = new RecordSet();
            $updData = $rs->getFormdata(array("nomPren", "contact", "email"));
            $result = $rs->update($updData, element('idUser', $this->session->userdata('logdata')), "dbs_sys_user");
            if ($result) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function delete_profile() {
        if ($this->session->userdata("user_profile_pic") !== 'sys_default.png' && $this->session->userdata("user_profile_pic") !== '') {
            $src = 'dbfiles/user_profile/' . $this->session->userdata("user_profile_pic");
            unlink($src);
            $rs = new RecordSet();
            $rs->query('update dbs_sys_user set picture = "" where id = ' . element('idUser', $this->session->userdata('logdata')));
            $this->session->set_userdata('user_profile_pic', 'sys_default.png');
        }
        print json_encode(array("status" => "success"));
    }

    public function profile_imgresizer($ajax = FALSE) {
        if ($ajax) {
            $this->lang->load("sys_general", $this->session->userdata('language'));
            $footer = '<button id="_avatar_img_cancel"  class="btn btn-default" onclick="reset_popup_preview_state()" type="button">' . $this->lang->line('close') . '</button>
                        <button id="_avatar_img_validate" onclick="profile_update_profile()" class="btn btn-primary avatar-save" >' . $this->lang->line('validate') . '</button>';
            $data['src_folder'] = 'dbfiles/user_profile/';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/img_resizer', $data, TRUE), "footer" => $footer));
        }
    }

    public function profile_picture_update() {
        $this->load->model('general/ImageResizer');
        $ext = pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION);
        $id = element('idUser', $this->session->userdata('logdata'));
        $fname = 'user_' . $id . '.' . $ext;
        $crop = new ImageResizer('dbfiles/user_profile/' . $fname, $_POST['avatar_data'], $_FILES['avatar_file']);
        if ($crop->getMsg() == '') {
            $rs = new RecordSet();
            $rs->query('Update dbs_sys_user set picture = "' . $fname . '" where id = ' . element('idUser', $this->session->userdata('logdata')));
            $this->session->set_userdata('user_profile_pic', $fname);
            print json_encode(array('status' => 'success','fname'=>$fname, 'state' => 200, 'message' => $crop->getMsg()));
        } else {
            print json_encode(array('status' => 'fail'));
        }
    }

    public function change_pwd($ajax = FALSE) {
        $this->load->model('recordSet');
        $this->lang->load("user_profile", $this->session->userdata('language'));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnCpteUpdate" id="btnCpteUpdate"class="btn btn-primary" onclick="updatepwd()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/user/change_pwd', null, TRUE), "footer" => $footer));
        }
    }

    public function update_userpwd($ajax = FALSE) {
        $this->load->model('recordSet');
        if ($ajax) {
            $newpwd = $this->input->post("newpwd");
            $oldpwd = $this->input->post("oldpwd");
            $idUser = element('idUser', $this->session->userdata('logdata'));
            $rs = new RecordSet();
            $res = $rs->sql("select id from dbs_sys_user where id = $idUser and pwd = ?", md5($oldpwd));
            if ($res) {
                $result = $rs->update(array("pwd" => md5($newpwd)), $idUser, "dbs_sys_user");
                if ($result) {
                    print json_encode(array("status" => "success"));
                } else {
                    print json_encode(array("status" => "fail"));
                }
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function forget_pwd($ajax = FALSE) {
        // $this->setlanguage($this->config->item("sys_language"));
        $this->lang->load("user_profile", $this->config->item("sys_language"));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/user/forget_pwd', null, TRUE)));
        }
    }

    public function close_installation() {
        $fileName = "application/controllers/installation.php";
        @rename($fileName, "application/controllers/installationOld.php");
        redirect(base_url(), 'refresh');
    }
    
    /*
     * crée par: walida
     * crée le: 15/04/2020
     */
    public function login_etudiant($lang = NULL) {
        $lan = (is_null($lang)) ? $this->config->item("sys_language") : $lang;
        $this->session->set_userdata('language', $lan);
        $this->lang->load("sys_login", $lan);
        $this->load->view("login_etudiant");
    }
    
    public function login_etudiant_check() {
        $this->load->model('recordSet');
        $user = $this->input->post('email');
        $pwd = $this->input->post('password');
        $typeLogin = $this->input->post('typeLogin');
        $this->load->model('sys/login_model');
        echo $this->login_model->verifyLogin_etudiant($user, $pwd, $typeLogin);
    }
    
    /* 
     * fin code walida
     */
    
    
    /*
     * crée par: rachel
     * crée le: 15/04/2020
     */
    public function login_enseignant($lang = NULL) {
        $lan = (is_null($lang)) ? $this->config->item("sys_language") : $lang;
        $this->session->set_userdata('language', $lan);
        $this->lang->load("sys_login", $lan);
        $this->load->view("login_enseignant");
    }
    
    public function login_enseignant_check() {
        $this->load->model('recordSet');
        $user = $this->input->post('email');
        $pwd = $this->input->post('password');
        $typeLogin = $this->input->post('typeLogin');
        $this->load->model('sys/login_model');
        echo $this->login_model->verifyLogin_enseignant($user, $pwd, $typeLogin);
    }
    
    /* 
     * fin code rachel
     */

}
