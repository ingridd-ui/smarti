<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class General extends CI_Controller {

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
                redirect('session/adminLogin');
            }
        }
        $this->load->model('recordSet');
    }
    
    public function mydocuments($ajax = FALSE) {
        $this->lang->load("sys_general_doc", $this->session->userdata('language'));
        $owner = element('idUser', $this->session->userdata('logdata'));
        $this->load->helper("functions");
        $parentFolder = ($this->input->post("parent_folder") == "") ? 0 : $this->input->post("parent_folder");
        $parentFolder_ = $parentFolder;
        $data["target_code"] = $parentFolder;
        $rsFolder_list = new RecordSet("Select id, folderName
                                            From dbs_sys_mydoc_folder
                                            Where isDeleted = 0 AND createdBy = $owner AND id != ?
                                            ", $parentFolder_);
        $data["rsFolder_list"] = $rsFolder_list;
        $rs = new RecordSet();
        $limit_sub_folder = 20;
        $path = "";
        while ($parentFolder_ != 0 && $limit_sub_folder > 1) {
            $res = $rs->sql("Select id, folderName, idParentFolder	from dbs_sys_mydoc_folder "
                    . "where createdBy = $owner AND id = ?", $parentFolder_);
            if ($res) {
                if ($limit_sub_folder != 20) {
                    $path = '<a href="javascript:" data-target="' . $res[0]->id . '" onclick="confirm_open_folder(this)"> : ' . $res[0]->folderName . ' </a>' . " / " . $path;
                } else {
                    $path = $res[0]->folderName . ' / ';
                }

                $parentFolder_ = $res[0]->idParentFolder;
            }
            --$limit_sub_folder;
        }
        $data["path"] = $path;


        $data["rsFolder"] = FALSE;
        $data["rsFile"] = FALSE;

        $data["rsFolder"] = $rs->sql("Select * from dbs_sys_mydoc_folder 
                              Where isDeleted = 0 and createdBy = $owner
                                  AND idParentFolder = $parentFolder
                            ");


        $data["rsFile"] = $rs->sql("Select * from dbs_sys_mydoc_file 
                              Where isDeleted = 0 AND createdBy = $owner
                                  AND idFolder = $parentFolder
                            ");

        $data["sharedFile"] = $rs->sql("Select f.* , nomPren as owner
                                from dbs_sys_mydoc_file f, dbs_sys_mydoc_access_right_file r,
                                    dbs_sys_user u
                                Where u.id = f.createdBy AND r.idFile = f.id AND r.autorizeUser = $owner
                                  AND f.isDeleted = 0 
                            ");

        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/mydoc/document', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->general('document', $data);
        }
    }

    public function save_new_folder() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $root_folder = "public/db_files/mydocument/doc_" . $idInstitution . "/root_for_user_" . $owner;
        if (!file_exists($root_folder)) {
            if (is_writable("public/db_files/mydocument")) {
                if (!mkdir($root_folder, 0777, TRUE)) {
                    print json_encode(array("status" => "fail_mkdir"));
                    exit();
                }
            } else {
                print json_encode(array("status" => "dir_not_writable"));
                exit();
            }
        }
        $parent_folder = $this->input->post("parentFolder");
        $given_name = $this->input->post("folderName");

        $res = $rs->sql("Select id from dbs_sys_mydoc_folder "
                . "where createdBy = $owner AND idInstitution = $idInstitution AND folderName = ?", $given_name);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "folder_exist"));
            exit();
        }

        $data = array(
            "folderName" => $given_name,
            "idParentFolder" => $parent_folder,
            "createdBy" => $owner,
            "idInstitution" => $idInstitution
        );
        $res = $rs->insert($data, "dbs_sys_mydoc_folder");
        if ($res) {
            print json_encode(array("status" => "success", "target" => $res));
        } else {
            print json_encode(array("status" => "fail_insert"));
        }
    }

    function delete_folder() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $target = $this->input->post("target");
        $rs = new RecordSet();

        $res = $rs->sql("select id from dbs_sys_mydoc_folder "
                . "where  createdBy = $owner and idParentFolder = ? "
                . "UNION "
                . "Select id from dbs_sys_mydoc_file where createdBy = $owner and idFolder = ?"
                . "", array($target, $target));
        if ($res) {
            print json_encode(array("status" => "folder_not_empty"));
        } else {
            $where = array(
                "idInstitution" => $idInstitution,
                "id" => $target
            );
            $res = $rs->delete($where, "dbs_sys_mydoc_folder");
            if ($res) {
                print json_encode(array("status" => "success", "target" => $res));
            } else {
                print json_encode(array("status" => "fail_delete"));
            }
        }
    }

    public function archive_file() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $target = $this->input->post("target");
        $rs = new RecordSet();
        $where = array(
            "id" => $target,
            "createdBy" => $owner,
        );
        $res = $rs->update(array("isArchieved" => 1), $where, "dbs_sys_mydoc_file");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail_update"));
        }
    }

    public function cancel_archive_file() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $target = $this->input->post("target");
        $rs = new RecordSet();
        $where = array(
            "id" => $target,
            "createdBy" => $owner,
        );
        $res = $rs->update(array("isArchieved" => 0), $where, "dbs_sys_mydoc_file");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail_update"));
        }
    }

    function delete_file() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $target = $this->input->post("target");
        $targetFile = $this->input->post("targetFile");
        $rs = new RecordSet();
        $root_folder = "public/db_files/mydocument/doc_" . $idInstitution . "/root_for_user_" . $owner . "/" . $targetFile;
        $res = FALSE;
        $where = array(
            "id" => $target,
            "createdBy" => $owner
        );
        if (file_exists($root_folder)) {
            $res = $rs->update(array("isDeleted" => 1), $where, "dbs_sys_mydoc_file");
        } else {
            $res = $rs->delete($where, "dbs_sys_mydoc_file");
        }

        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail_delete"));
        }
    }

    public function download_file() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $user = element('idUser', $this->session->userdata('logdata'));
        //$myfile = base_url() . "public/db_files/eleve_inscription/el_" . $idInstitution . "_" . $this->uri->segment(3);
        $rs = new RecordSet();
        $ownership = split("_", $this->uri->segment(3));
        $fileName = $this->uri->segment(4);
        $owner = 0;
        $idFile = 0;

        if (sizeof($ownership) == 2) {
            $owner = $ownership[0];
            $idFile = $ownership[1];
        }

        $path = "public/db_files/mydocument/doc_" . $idInstitution . "/root_for_user_" . $owner . "/" . $fileName;
        //glob("public/db_files/eleve_inscription/el_" . $idInstitution . "_" . $this->uri->segment(3) . ".*");

        if (!file_exists($path)) {
            $path = "public/db_files/error_404.txt";
        } else {
            if ($owner != $user) {
                $res = $rs->sql("Select * from dbs_sys_mydoc_access_right_file "
                        . "where CONCAT(idFile, '_',autorizeUser) = ? ", $idFile . "_" . $user);
                if (!$res) {
                    $path = "public/db_files/accessdeny.txt";
                }
            }
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($path));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($path));
        ob_clean();
        flush();
        readfile($path);
        exit;
    }

    public function edit_file_access_right() {
        $this->lang->load("sys_general_doc", $this->session->userdata('language'));
        $user = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $target = $this->input->post("target");
        $data["targetFile"] = $this->input->post("target");
        $data["path_title"] = $this->input->post("path_title");
        $data["rsUser"] = $rs->sql("Select u.id, nomPren, contact as tel, email, g.description as groupe, ar.autorizeUser as isAuthorized "
                . "from ((dbs_sys_user u, dbs_sys_user_group g )"
                . "     LEFT OUTER JOIN dbs_sys_mydoc_access_right_file ar ON ar.autorizeUser = u.id AND ar.idFile = ?) "
                . "where u.id != $user AND  u.isDeleted = 0 AND g.id = u.idGroup", $target);
        $footer = '<div class="checkbox fl"><label><input onchange="showChecked_user(this)" id="showChecked_user" type="checkbox">' . $this->lang->line('showonlyselecteduser') . '</label></div>'
                . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_update_access_right(this)">' . $this->lang->line('save') . '</button>';

        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/mydoc/accessright', $data, TRUE), "footer" => $footer));
    }

    public function update_access_right() {
        //get_object_vars

        $rs = new RecordSet();

        $objRights = $rs->jsonToArray($this->input->post("rights"));
        $targetFile = $this->input->post("targetFile");



        $rs->delete(array("idFile" => $targetFile), "dbs_sys_mydoc_access_right_file");
        $n = sizeof($objRights["rs"]);
        if ($objRights) {
            for ($i = 0; $i < $n; $i++) {
                $data = array("idFile" => $targetFile,
                    "autorizeUser" => $objRights ['rs'] [$i]->target_user,
                );
                $rs->insert($data, "dbs_sys_mydoc_access_right_file");
            }
        }
        print json_encode(array("status" => "success"));
    }

    function format_byte($bytes, $precision = 2) {
        $unit = array("B", "KB", "MB", "GB", "TB");
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($unit) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . $unit[$pow];
    }

    public function upload_file_in() {
        if (isset($_FILES["avatar_file"])) {
            $owner = element('idUser', $this->session->userdata('logdata'));
            $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
            $rs = new RecordSet();
            $root_folder = "public/db_files/mydocument/doc_" . $idInstitution . "/root_for_user_" . $owner;
            if (!file_exists($root_folder)) {
                if (is_writable("public/db_files/mydocument")) {
                    if (!mkdir($root_folder, 0777, TRUE)) {
                        print json_encode(array("status" => "fail_mkdir"));
                        exit();
                    }
                } else {
                    print json_encode(array("status" => "dir_not_writable"));
                    exit();
                }
            }
            $strsize = $this->format_byte($_FILES["avatar_file"]["size"]);

            $fname = "f_" . $idInstitution . "_" . $owner . "_" . date("YmdHis") . "." . pathinfo($_FILES["avatar_file"]["name"], PATHINFO_EXTENSION);
            $data = array(
                "fileName" => $this->input->post("doc_file_name"),
                "generatedName" => $fname,
                "size" => $strsize,
                "idFolder" => $this->input->post("parentFolder"),
                "createdBy" => $owner,
                "idInstitution" => $idInstitution
            );
            $res = $rs->insert($data, "dbs_sys_mydoc_file");
            if ($res) {
                $mres = move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $root_folder . "/" . $fname);
                $error = $_FILES["avatar_file"]["error"];
                if ($error == 0) {
                    print json_encode(array("status" => "success"));
                } else {
                    print json_encode(array("status" => "fail_error_code_" . $error));
                }
            } else {
                print json_encode(array("status" => "fail_insert"));
            }
        } else {
            print json_encode(array("status" => "fail_file_404"));
        }
    }

    public function delocation_folder_file() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $target = $this->input->post("target");
        $rs = new RecordSet();
        $data = array(
            "idFolder" => $this->input->post("dest")
        );
        $t = "dbs_sys_mydoc_file";
        if ($this->input->post("type") == "folder") {
            $data = array(
                "idParentFolder" => $this->input->post("dest")
            );
            $t = "dbs_sys_mydoc_folder";
        }
        $where = array(
            "id" => $target,
            "createdBy" => $owner,
        );
        $res = $rs->update($data, $where, $t);
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail_update"));
        }
    }

    //// fullcalendar

    public function fullcalendar($ajax = FALSE) {
        $this->lang->load("sys_general_fullcalendar", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $idUser = element('idUser', $this->session->userdata('logdata'));
        $this->load->helper("functions");
        $rs = new RecordSet();
        if ($ajax) {
            $data["idUser"] = $idUser;
            $data["recordSet"] = $rs->sql(" Select * 
                                                from dbs_sys_fullcalendar 
                                                where  idInstitution = $idInstitution AND (createdBy = $idUser OR isPublic = 1)
                                                order BY dateDebut DESC
                                                ");
            $ck = '<div class="checkbox fl"><label><input id="fullcalendar_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
            $footer = $ck . '<button onclick="fullcalendar_leaveandrefresh_fct()" class="btn btn-default">' . $this->lang->line('close') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/fullcalendar/list', $data, TRUE), "footer" => $footer));
        }
    }

    public function savenew_fullcalendar() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $idUser = element('idUser', $this->session->userdata('logdata'));

        $dateDebut = $this->input->post("dateDebut");
        $dateFin = $this->input->post("dateFin");
        if ($dateDebut == "") {
            $dateDebut = date("Y-m-d");
        } else {
            $dateDebut = $rs->toDate($dateDebut);
        }

        if ($dateFin == "") {
            $dateFin = date("Y-m-d");
        } else {
            $dateFin = $rs->toDate($dateFin);
        }


        if ($dateDebut > $dateFin) {
            $a = $dateFin;
            $dateFin = $dateDebut;
            $dateDebut = $a;
        }

        $isRepetitive = ($this->input->post("isRepetitive") == "true") ? 1 : 0;
        $isPublic = ($this->input->post("isPublic") == "true") ? 1 : 0;

        $data = array(
            "description" => $this->input->post("description"),
            "dateDebut" => $dateDebut,
            "dateFin" => $dateFin,
            "isRepetitive" => $isRepetitive,
            "isPublic" => $isPublic,
            "createdBy" => $idUser,
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_sys_fullcalendar");

        if ($status) {
            print json_encode(array("status" => "success", "target" => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_fullcalendar() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $idUser = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => $idInstitution,
            "createdBy" => $idUser
        );
        $status = $rs->delete($where, 'dbs_sys_fullcalendar');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_fullcalendar() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $idUser = element('idUser', $this->session->userdata('logdata'));

        $dateDebut = $this->input->post("dateDebut");
        $dateFin = $this->input->post("dateFin");
        if ($dateDebut == "") {
            $dateDebut = date("Y-m-d");
        } else {
            $dateDebut = $rs->toDate($dateDebut);
        }

        if ($dateFin == "") {
            $dateFin = date("Y-m-d");
        } else {
            $dateFin = $rs->toDate($dateFin);
        }


        if ($dateDebut > $dateFin) {
            $a = $dateFin;
            $dateFin = $dateDebut;
            $dateDebut = $a;
        }

        $isRepetitive = ($this->input->post("isRepetitive") == "true") ? 1 : 0;
        $isPublic = ($this->input->post("isPublic") == "true") ? 1 : 0;

        $where = array(
            "id" => $this->input->post("target"),
            "idInstitution" => $idInstitution,
            "createdBy" => $idUser
        );

        $data = array(
            "description" => $this->input->post("description"),
            "dateDebut" => $dateDebut,
            "dateFin" => $dateFin,
            "isRepetitive" => $isRepetitive,
            "isPublic" => $isPublic
        );
        $status = $rs->update($data, $where, "dbs_sys_fullcalendar");

        if ($status) {
            print json_encode(array("status" => "success", "target" => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function get_sys_infos($ajax = FALSE) {
        $this->lang->load("sys_infos", $this->session->userdata('language'));
        $data["sys_serial_no"] = $this->config->item("sys_serial_no");
        $data["sys_version"] = $this->config->item("sys_version");
        $data["sys_license_owner"] = $this->config->item("sys_license_owner");

        $siteUrl = base_url();
        preg_match('/(localhost)/', $siteUrl, $matches);

        if (!empty($matches)) {
            $exec = exec("hostname"); //the "hostname" is a valid command in both windows and linux
            $hostname = trim($exec); //remove any spaces before and after
            $ip = gethostbyname($hostname);
            $data["serverip"] = str_replace($matches[0], $ip, $siteUrl);
        } else {
            $data["serverip"] = base_url();
        }


        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/sysinfos', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->general('sysinfos', $data);
        }
    }

    public function sys_config($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_config", $this->session->userdata('language'));
        if ($rs->isAuthorized(94)) {
            $idInstitution = element('idUser', $this->session->userdata('logdata'));
            $data["setting"] = $rs->sql("SELECT a.id as myid, code, value, available_value, updatedOn, ifnull(nomPren,'Admin') as user
                                          FROM dbs_sys_config_list a, dbs_sys_config b 
                                                LEFT OUTER JOIN dbs_sys_user c ON b.updatedBy = c.id
                                        WHERE a.id = b.idConf  AND b.idInstitution = $idInstitution
                                ");

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/sys_config', $data, TRUE)));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function update_setting() {
        $rs = new RecordSet();
        $where = array(
            "idConf" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = array(
            "value" => $this->input->post("value"),
            "updatedOn" => date("Y-m-d"),
            "updatedBy" => element('idUser', $this->session->userdata('logdata'))
        );
        $status = $rs->update($data, $where, "dbs_sys_config");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function reset_setting() {
        $rs = new RecordSet();
        $strSql = "Select available_value from dbs_sys_config_list where id = ?";
        $rs->sql($strSql, $this->input->post("targetcode"));
        if ($rs->numberRecord > 0) {
            $where = array(
                "idConf" => $this->input->post("targetcode"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
            );

            $v = $rs->getFieldValue("available_value");
            $v1 = explode(",", $v);


            if (sizeof($v1)) {
                $data = array(
                    "value" => $v1[0],
                    "updatedOn" => date("Y-m-d"),
                    "updatedBy" => element('idUser', $this->session->userdata('logdata'))
                );
                $status = $rs->update($data, $where, "dbs_sys_config");
                if ($status) {
                    print json_encode(array("status" => "success", "resetvalue" => $v1[0]));
                } else {
                    print json_encode(array("status" => "fail"));
                }
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function get_license_text($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_config", $this->session->userdata('language'));
        if ($rs->isAuthorized(120)) {
            $this->load->model('sys/license_model');
            $noYear = $this->license_model->get_license_item_status("noYear");
            $noUser = $this->license_model->get_license_item_status("noUser");
            $noIns = $this->license_model->get_license_item_status("noIns");
            $data['noYear'] = $noYear["actual_value"] . "/" . $noYear["license_value"];
            $data['noUser'] = $noUser["actual_value"] . "/" . $noUser["license_value"];
            $data['noIns'] = $noIns["actual_value"] . "/" . $noIns["license_value"];
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/license_text', $data, TRUE)));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function mise_a_jour_systeme($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_config", $this->session->userdata('language'));
        if ($rs->isAuthorized(119)) {
            $this->load->model('sys/license_model');
            $noYear = $this->license_model->get_license_item_status("noYear");
            $noUser = $this->license_model->get_license_item_status("noUser");
            $noIns = $this->license_model->get_license_item_status("noIns");
            $data['currentVersion'] = $this->config->item("sys_version");
            $data['noYear'] = $noYear["actual_value"] . "/" . $noYear["license_value"];
            $data['noUser'] = $noUser["actual_value"] . "/" . $noUser["license_value"];
            $data['noIns'] = $noIns["actual_value"] . "/" . $noIns["license_value"];

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/maj_sys', $data, TRUE)));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    // Mise a jour 

    public function error_displayer($error = "error_4040") {
        $data["error_code"] = $error;
        $this->load->library('viewloader');
        $this->viewloader->general('error_displayer', $data);
    }

    public function local_upgrade() {
        if (!isset($_FILES["sg_upgrator_file"])) {
            echo '<script>
                 window.location = "' . base_url() . 'general/error_displayer/error_not_zip_file"
                </script>';
            exit();
        }

        if (file_exists("upgradation/latestversion/zipcontent")) {
            $this->deletefileordir("upgradation/latestversion/zipcontent");
        }

        if (!file_exists("upgradation/latestversion")) {
            mkdir("upgradation/latestversion");
        }

        if (!file_exists("upgradation/latestversion/zipcontent")) {
            mkdir("upgradation/latestversion/zipcontent");
        }

        $tempAr = explode(".", $_FILES["sg_upgrator_file"]["name"]); //Get the extension
        $temp = $tempAr[1];
        if ($temp !== "zip") {
            echo '<script>
                 window.location = "' . base_url() . 'general/error_displayer/error_not_zip_file"
                </script>';
            exit();
        }

        @move_uploaded_file($_FILES["sg_upgrator_file"]["tmp_name"], "upgradation/latestversion/unzipme.zip") or die("Couldn't upload. Check permissions and retry.");

        $zip = new ZipArchive;
        $zip->open('upgradation/latestversion/unzipme.zip');
        $zip->extractTo('upgradation/latestversion/zipcontent');
        $zip->close();

        if (file_exists("application/controllers/sys_upgrator.php")) {
            $this->deletefileordir(base_url() . "application/controllers/sys_upgrator.php");
        }

        @copy("upgradation/latestversion/zipcontent/sys_upgrator.php", "application/controllers/sys_upgrator.php") or die("controller lock. Check permissions and retry.");

        redirect(base_url() . "sys_upgrator", 'refresh');
    }

    public function online_upgrade() {
        $online_update_file_link = $this->config->item("online_update_file_link");
        // if (!file_exists($next_version_set)){
        //      echo '<script>
        //         window.location.replace("' . base_url() . '");
        //         </script>';   
        //         exit(); 
        // }

        $online_upadte_setting = json_decode(str_replace("\r", "", file_get_contents($online_update_file_link)));

        $sys_version = $this->config->item("sys_version");

        if (!$online_upadte_setting) {
            echo '<script>
                window.location.replace("' . base_url() . '");
                </script>';
            exit();
        }

        if ($sys_version == $online_upadte_setting->current_version) {
            echo '<script>
                window.location.replace("' . base_url() . '");
                </script>';
            exit();
        }

        $ar_setting = get_object_vars($online_upadte_setting);


        $v = "update_link_for_version_" . str_replace(".", "_", $this->config->item("sys_version"));

        if (!isset($ar_setting[$v])) {
            echo '<script>
                window.location.replace("' . base_url() . '");
                </script>';
            exit();
        }


        $next_version_download_link = $ar_setting[$v];


        if (file_exists("upgradation/latestversion/zipcontent")) {
            $this->deletefileordir("upgradation/latestversion/zipcontent");
        }

        if (!file_exists("upgradation/latestversion")) {
            mkdir("upgradation/latestversion");
        }

        if (!file_exists("upgradation/latestversion/zipcontent")) {
            mkdir("upgradation/latestversion/zipcontent");
        }

        echo "<p><strong>Status : </strong> downloading upgrator .... </p> <br>";
        flush();
        ob_flush();
        @copy($next_version_download_link, "upgradation/latestversion/unzipme.zip") or die('Server Down! <a href="' . base_url() . '">Back to system</a>');


        if (!file_exists("upgradation/latestversion/unzipme.zip")) {
            echo '<script>
                 window.location = "' . base_url() . 'general/error_displayer/error_online_file_404"
                </script>';
            exit();
        }

        $zip = new ZipArchive;
        $zip->open('upgradation/latestversion/unzipme.zip');
        $zip->extractTo('upgradation/latestversion/zipcontent');
        $zip->close();

        if (file_exists(base_url() . "application/controllers/sys_upgrator.php")) {
            $this->deletefileordir(base_url() . "application/controllers/sys_upgrator.php");
        }

        @copy("upgradation/latestversion/zipcontent/sys_upgrator.php", "application/controllers/sys_upgrator.php") or die("controller lock. Check permissions and retry.");

        echo '<script>
                window.location.replace("' . base_url() . 'sys_upgrator");
                </script>';
    }

    public function deletefileordir($directory) {
        $directory = $directory;
        $res = glob("{$directory}/*");
        foreach ($res as $file) {
            if (is_dir($file)) {
                $this->deletefileordir($file);
            } else {
                unlink($file);
            }
        }
        @rmdir($directory);
    }

    public function manual_utilisation($ajax = FALSE) {
        $this->lang->load("sys_userguide", $this->session->userdata('language'));
        $this->load->library('viewloader');
        $this->viewloader->user_guide("index");
    }

    public function user_guide($ajax = FALSE) {
        $this->manual_utilisation($ajax);
    }

    /// chercher search

    public function execute_search($ajax = FALSE) {
        $option = $this->input->post("option");
        $seach_content = $this->input->post("seach_content");
        $rs = new RecordSet();
        $this->load->helper("functions");
        $from = '';
        switch ($option) {
            case "eleve":
                $from = 'dbs_view_search_eleve';
                break;
            case "prof":
                $from = 'dbs_view_search_professeur';
                break;
            case "livre":
                $from = 'dbs_view_search_livre';
                break;
            default:
                $from = 'dbs_view_search_userguide';
                break;
        }
        $data["option"] = $option;
        $data["seach_content"] = $seach_content;
        $this->lang->load("sys_general", $this->session->userdata('language'));
        $data["search_result"] = $rs->sql("SELECT * FROM $from WHERE content LIKE " . $rs->escape("%" . $seach_content . "%"));
        if ($data["search_result"]) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search/search_result', $data, TRUE)));
        } else {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
        }
    }

    public function get_scholar_year($status = 1) {
        // 1 => current , 2 => next, 3 => close
        $rs = new RecordSet("Select id, datedebut, datefin, bEleve, bSalaire, bVacataire  
                            from dbs_annee_scholaire
                            where idInstitution = ? AND status = ?
                            Order by  datedebut", array($this->idInstitution, $status));
        if ($rs->numberRecord > 0) {
            return $rs->resultObject;
        } else {
            return FALSE;
        }
    }

    public function get_search_content_by_target() {
        $option = $this->input->post("option");
        $target = $this->input->post("target");
        $this->lang->load("sys_general", $this->session->userdata('language'));
        $rs = new RecordSet();
        switch ($option) {
            case "userguide":
                $res = $rs->sql("Select * from dbs_ug_content where idTopic = ?", $target);
                if ($res) {
                    echo json_encode(array("status" => "success", "content" => $res[0]->contenu, "title" => $res[0]->titre));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            case "eleve":
                $currentYear = $this->get_scholar_year();
                $idAnnee = 0;
                if ($currentYear)
                    $idAnnee = $currentYear[0]->id;
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["rsEleve"] = $rs->sql("SELECT e.*, DATE_FORMAT(dateNaissEleve, '%d/%m/%Y') as dateNaissEleve, IFNULL(c.description, 'noclasse') as classe
                          FROM dbs_eleve e, dbs_classe c 
                          WHERE e.idClasse = c.id AND e.idInstitution = $idInstitution AND e.id = ?
                    ", $target);
                if ($data["rsEleve"]) {
                    //Planifie de filtrer en fonction de l'annee en cours 
                    //Planifie ajouter discipline, retard ...
                    $data["rsPayment"] = $rs->sql("Select payeur,  DATE_FORMAT(datePayment, '%d/%m/%Y') as datePayment, montant
                                                    From dbs_compte_payment_eleve p
                                                    Where p.idAnnee = $idAnnee and p.idEleve = ?", $target);
                    $data["rsBiblio"] = $rs->sql("Select l.titre as livre,  DATE_FORMAT(dateEmpr, '%d/%m/%Y') as dateEmpr, remark
                                                    From dbs_biblio_emprunt_eleve e, dbs_biblio_livre l
                                                    Where l.id = e.idLivre and (e.dateRetourEffec is null or e.dateRetourEffec='') and e.idEleve = ?", $target);
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search/eleve', $data, TRUE)));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            case "prof":
                $this->load->helper("functions");
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["rsProfesseur"] = $rs->sql("SELECT * from dbs_professeur where idInstitution = $idInstitution AND id = ?
                    ", $target);
                if ($data["rsProfesseur"]) {
                    //Planifie de filtrer en fonction de l'annee en cours 
                    //Planifie ajouter discipline, retard ...
                    $data["rsTimetable"] = $rs->sql("Select s.*,  CONCAT(s.heureDebut,' - ', s.heureFin) AS heure, c.description AS classe, m.description AS matiere 
                                    from dbs_professeur_schedule s, dbs_matiere m, dbs_classe c
                                    where s.idClasse = c.id AND s.idMatiere = m.id AND c.idInstitution = $idInstitution AND s.idProf = ? ORDER BY m.description", $target);
                    $data["rsAbscense"] = $rs->sql(" Select dateAbs, totalHeure from dbs_professeur_abscense where idProf = ? and dateAbs >= ?
                                                   ", array($target, date("Y-m-d")));
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search/professeur', $data, TRUE)));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            case "livre":
                $this->load->helper("functions");
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["rsLivre"] = $rs->sql("Select l.*, GROUP_CONCAT(a.nompren SEPARATOR ', ') as auteurs, m.description as matiere, 
                                        c.description as categorie, e.nom as editeur,
                                        (IFNULL((select sum(ee.id) from dbs_biblio_emprunt_eleve ee where ee.idLivre = l.id and (ee.dateRetourEffec is null or ee.dateRetourEffec= '')),0)
                                            + 
                                         IFNULL((select sum(eemp.id) from dbs_biblio_emprunt_employee eemp where eemp.idLivre = l.id and (eemp.dateRetourEffec is null or eemp.dateRetourEffec= '')),0)
                                         +
                                         IFNULL((select sum(ep.id) from dbs_biblio_emprunt_professeur ep where ep.idLivre = l.id and (ep.dateRetourEffec is null or ep.dateRetourEffec= '')),0)
                                                ) as quantiteSortie
                                            from (((dbs_biblio_livre l left outer join dbs_matiere m ON m.id = l.idMatiere)
                                            left outer join dbs_biblio_livre_auteur_list al ON al.idLivre = l.id LEFT OUTER JOIN dbs_biblio_livre_auteur a
                                              ON a.id = al.idAuteur) left outer join dbs_biblio_livre_categorie c ON c.id = l.idCategorie)
                                              left outer join dbs_biblio_livre_editeur e on e.id = l.idEditeur
                                            where l.idInstitution = ? and l.id = ?
                                    group by l.id
                                    ", array($idInstitution, $target));
                if ($data["rsLivre"]) {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search/livre', $data, TRUE)));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            default:
                break;
        }
    }

    public function get_topic_content() {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_content where idTopic = ?", $this->input->post("topic"));
        if ($res) {
            $t = $rs->sql("Select t.id as target, description
                           FROM dbs_ug_related_topic x, dbs_ug_topic t
                           WHERE x.idUg_related_y = t.id AND x.idUg_related_x = ? 
                                UNION
                           Select t.id as target, description
                           FROM dbs_ug_related_topic y, dbs_ug_topic t
                           WHERE y.idUg_related_x = t.id AND y.idUg_related_y = ? 
                            ", array($this->input->post("topic"), $this->input->post("topic")));
            $v = $rs->sql(" SELECT id as target, titre, vname
                            FROM dbs_ug_video 
                            WHERE idUgtopic = ?
                            ", $this->input->post("topic"));

            echo json_encode(array("status" => "success", "content" => $res[0]->contenu, "target" => $res[0]->id, "title" => $res[0]->titre, "video" => $v, "related_topic" => $t));
        } else {
            print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
        }
    }

    public function customize_userguide($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_userguide", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            $data["list_topic"] = $rs->sql("Select t.*, m.code as moduleCode
                                                From dbs_ug_topic t, dbs_ug_module m
                                                where t.idUgmodule = m.id
                                        ");
            $data["moduleList"] = $rs->sql("select id, code from dbs_ug_module where displayInMenu = 1");


            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/userguide/customize_ug', $data, TRUE)));
        }
    }

    public function getpdf_userguide($target = 1) {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_content where id = ?", $target);
        $content = "";
        $title = '';
        if ($res) {
            $content = $res[0]->contenu;
            $title = $res[0]->titre;
        }

        $this->load->library('koriss_report');
        $this->koriss_report->set_html_header_footer();

        $header = '';
        $footer = '<div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; ">Page {PAGENO} / {nb}</div>';
        $this->koriss_report->set_html_header_footer($header . '<|>' . $footer);
        $this->koriss_report->addContent('<div style="width:50%; text-align:left; margin-top:-20px;"><img width="100px" height="50px" src="public/img/sys/logo_green_ug.png"></div> <hr/><h1 style="width:100%; text-align:center; margin-top:10px; margin-bottom:10px;">' . $title . '</h1>');
        $this->koriss_report->addContent($content);
        $r = $this->koriss_report->generate_pdf();
        $file = $this->koriss_report->furl;

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename=guide.pdf');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        readfile($file);
    }

    public function save_new_topic() {
        $rs = new RecordSet();
        $data = array(
            "langue" => $this->input->post("langue"),
            "description" => $this->input->post("description"),
            "idUgmodule" => $this->input->post("module")
        );
        $res = $rs->insert($data, "dbs_ug_topic");
        if ($res) {
            echo json_encode(array("status" => "success", "target" => $res));
        } else {
            echo json_encode(array("status" => "fail"));
        }
    }

    public function del_ug_topic() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code")
        );
        $res = $rs->delete($where, "dbs_ug_topic");
        if ($res) {

            //del video
            $res = $rs->sql("Select id,vname from dbs_ug_video where idUgtopic = ?", $this->input->post("target_code"));
            if ($res) {
                foreach ($res as $row) {
                    $vname = "public/ug_video/" . $row->vname;


                    if ($row->vname !== "" && file_exists($vname)) {
                        unlink($vname);
                    }
                    $rs->query("delete from dbs_ug_video where id= ?", $row->id);
                }
            }

            //del related toppic
            $rs->query("Delete from dbs_ug_related_topic where idUg_related_y = ? OR idUg_related_x = ?", array($this->input->post("target_code"), $this->input->post("target_code")));

            //del content
            $rs->query("Delete from dbs_ug_content where idTopic = ?", $this->input->post("target_code"));
            echo json_encode(array("status" => "success"));
        } else {
            echo json_encode(array("status" => "fail"));
        }
    }

    public function update_ug_topic() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code")
        );
        $data = array(
            "langue" => $this->input->post("langue"),
            "description" => $this->input->post("description"),
            "idUgmodule" => $this->input->post("module")
        );
        $res = $rs->update($data, $where, "dbs_ug_topic");
        if ($res) {
            echo json_encode(array("status" => "success", "target" => $res));
        } else {
            echo json_encode(array("status" => "fail"));
        }
    }

    public function save_new_related_topic() {
        $rs = new RecordSet();
        $para = array(
            $this->input->post("topic_x"),
            $this->input->post("topic_y"),
            $this->input->post("topic_y"),
            $this->input->post("topic_x")
        );
        $res = $rs->sql("Select * from dbs_ug_related_topic where (idUg_related_y = ? and idUg_related_x = ?)
                            or (idUg_related_y = ? and idUg_related_x = ?)
                ", $para);
        if (!$res) {
            $data = array(
                "idUg_related_y" => $this->input->post("topic_y"),
                "idUg_related_x" => $this->input->post("topic_x")
            );
            $res = $rs->insert($data, "dbs_ug_related_topic");
            if ($res) {
                echo json_encode(array("status" => "success"));
            } else {
                echo json_encode(array("status" => "fail"));
            }
        } else {
            echo json_encode(array("status" => "success"));
        }
    }

    function get_related_topic() {
        $rs = new RecordSet();
        $t = $rs->sql("Select t.id as target, description
                           FROM dbs_ug_related_topic x, dbs_ug_topic t
                           WHERE x.idUg_related_y = t.id AND x.idUg_related_x = ? 
                                UNION
                           Select t.id as target, description
                           FROM dbs_ug_related_topic y, dbs_ug_topic t
                           WHERE y.idUg_related_x = t.id AND y.idUg_related_y = ? 
                            ", array($this->input->post("topic"), $this->input->post("topic")));
        echo json_encode(array("status" => "success", "recordSet" => $t));
    }

    public function delete_releted_topic() {
        $rs = new RecordSet();
        $where = array(
            "idUg_related_x" => $this->input->post("topic_x"),
            "idUg_related_y" => $this->input->post("topic_y")
        );
        $res = $rs->delete($where, "dbs_ug_related_topic");

        $where = array(
            "idUg_related_y" => $this->input->post("topic_x"),
            "idUg_related_x" => $this->input->post("topic_y")
        );
        $res = $rs->delete($where, "dbs_ug_related_topic");

        echo json_encode(array("status" => "success"));
    }

    public function get_video_list() {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_video where idUgtopic = ?
                         ", $this->input->post("topic"));
        echo json_encode(array("status" => "success", "recordSet" => $res));
    }

    public function ug_delete_video() {
        $rs = new RecordSet();
        $vname = "public/ug_video/" . $this->input->post("vname");

        if ($this->input->post("target") !== "" && file_exists($vname)) {
            unlink($vname);
        }
        $rs->query("delete from dbs_ug_video where id= ?", $this->input->post("target"));
        echo json_encode(array("status" => "success"));
    }

    public function save_new_video() {
        $output_dir = "public/ug_video/";
        $rs = new RecordSet();
        $ext = substr(strrchr($_FILES["select_video"]["name"], '.'), 1);
        $error = $_FILES["select_video"]["error"];
        $data = array(
            "titre" => $this->input->post("ug_video_title"),
            "idUgtopic" => $this->input->post("related_list_topic_video")
        );
        $res = $rs->insert($data, "dbs_ug_video");
        if ($res) {
            $fileName = "ug_v_" . $res . "." . $ext;
            move_uploaded_file($_FILES["select_video"]["tmp_name"], $output_dir . $fileName);
            $re = $rs->query("update dbs_ug_video set vname = ? where id = ?", array($fileName, $res));
        }

        echo json_encode(array("status" => "success"));
    }

    public function get_ug_content() {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_content where idTopic = ?", $this->input->post("topic"));
        if ($res) {
            echo json_encode(array("status" => "success", "title" => $res[0]->titre, "content" => $res[0]->contenu, "target" => $res[0]->id));
        } else {
            echo json_encode(array("status" => "success", "title" => "", "content" => "", "target" => "-1"));
        }
    }

    public function save_ug_content() {
        $rs = new RecordSet();
        $target = $this->input->post("target");
        if ($target > 0) {
            $where = array(
                "id" => $this->input->post("target")
            );
            $data = array(
                "contenu" => $this->input->post("content"),
                "titre" => $this->input->post("title")
            );
            $rs->update($data, $where, "dbs_ug_content");
        } else {
            $data = array(
                "contenu" => $this->input->post("content"),
                "titre" => $this->input->post("title"),
                "idTopic" => $this->input->post("topic")
            );
            $rs->insert($data, "dbs_ug_content");
        }
        echo json_encode(array("status" => "success"));
    }

    /*
     *  mycontacts start
     * 
     */

    public function mycontacts($ajax = FALSE) {
        $this->lang->load("sys_general_contact", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select *
                                    from dbs_sys_contact
                                    where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/mycontact/contact_list', $data, TRUE)));
        }
    }

    public function edit_contact($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_general_contact", $this->session->userdata('language'));

        if ($ajax) {
            $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
            $target = $this->input->post("code");
            $res = $rs->sql("Select * from dbs_sys_contact where idInstitution = $idInstitution and id = ?", $target);
            if ($res) {
                $data["record"] = $res[0];
                $ck = '<div class="checkbox fl"><label><input checked id="contanct_new_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                $footer = $ck . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord_contact()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/mycontact/contact_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/target_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function new_contact($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_general_contact", $this->session->userdata('language'));

        if ($ajax) {
            $ck = '<div class="checkbox fl"><label><input checked id="contanct_new_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
            $footer = $ck . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord_contact()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/mycontact/contact_trans', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function update_contact() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $data = $rs->getFormdata(array("nompren", "tel", "email"));
        $status = $rs->update($data, $where, "dbs_sys_contact");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function savenew_contact() {
        $rs = new RecordSet();

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = $rs->getFormdata(array("nompren", "tel", "email"));
        $data ["idInstitution"] = $idInstitution;
        $status = $rs->insert($data, "dbs_sys_contact");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_contact() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_sys_contact");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function config_report($ajax = FALSE) {
        $this->lang->load("sys_general", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        if ($rs->isAuthorized(122)) {
            $directory = "public/db_files/sys_report/inst_" . $idInstitution;
            $data["rpt_file"] = glob("{$directory}/*");

            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/config_report', $data, TRUE)));
            } else {
                $this->load->library('viewloader');
                $this->viewloader->general('config_report');
            }
        } else {
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE)));
            } else {
                $this->load->library('viewloader');
                $this->viewloader->general('notauthorize');
            }
        }
    }

    public function rpt_setting_upload_file() {
        $type_file = $this->input->post("new_rpt_file_option");
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $folder_path = "public/db_files/sys_report";
        if (!is_writable($folder_path)) {
            print json_encode(array("status" => "fail", "errorCode" => "access_forbidden"));
            exit();
        }

        if (!isset($_FILES["avatar_file"])) {
            print json_encode(array("status" => "fail", "errorCode" => "file_404"));
            exit();
        }
        $folder_path .="/inst_" . $idInstitution;

        if (!file_exists($folder_path)) {
            mkdir($folder_path);
        }

        $ext = substr(strrchr($_FILES["avatar_file"]["name"], '.'), 1);

        $folder_path .= "/" . $type_file . "_" . date("Y_m_d_his") . "." . $ext;

        move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $folder_path) or die("Couldn't upload. Check permissions and retry.");

        print json_encode(array("status" => "success"));
    }

    public function preview_rpt() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $hname = $this->input->post("header");
        $header = '';
        if ($hname !== '') {
            $path = 'public/db_files/sys_report/inst_' . $idInstitution . '/' . $hname;
            list($width, $height) = getimagesize($path);
            $header = '<img height="' . $height . 'px" width="100%" src="' . $path . '">';
        }

        $fname = $this->input->post("footer");
        $footer = '';
        if ($fname == 'temp_no_page') {
            $footer = '<div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; ">Page {PAGENO} / {nb}</div>';
        }

        if ($fname !== '' && $fname !== 'temp_no_page') {
            $path = 'public/db_files/sys_report/inst_' . $idInstitution . '/' . $fname;
            list($width, $height) = getimagesize($path);
            $footer = '<img height="' . $height . 'px" width="100%" src="' . $path . '">';
        }

        $this->load->library('koriss_report');

        $this->koriss_report->set_html_header_footer($header . '<|>' . $footer);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function save_rpt_setting() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $hname = $this->input->post("header");
        $header = '';
        if ($hname !== '') {
            $path = 'public/db_files/sys_report/inst_' . $idInstitution . '/' . $hname;
            list($width, $height) = getimagesize($path);
            $header = '<img height="' . $height . 'px" width="100%" src="' . $path . '">';
        }

        $fname = $this->input->post("footer");
        $footer = '';
        if ($fname == 'temp_no_page') {
            $footer = '<div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; ">Page {PAGENO} / {nb}</div>';
        }

        if ($fname !== '' && $fname !== 'temp_no_page') {
            $path = 'public/db_files/sys_report/inst_' . $idInstitution . '/' . $fname;
            list($width, $height) = getimagesize($path);
            $footer = '<img height="' . $height . 'px" width="100%" src="' . $path . '">';
        }

        $option = $this->input->post("option");
        $rs = new RecordSet();
        $data = array('updatedOn' => date('Y-m-d'));
        $where = array(
            'idInstitution' => $idInstitution
        );
        switch ($option) {
            case 'in':
                $data = array('in_footer' => $footer, 'in_header' => $header);
                break;
            case 'ex':
                $data = array('out_footer' => $footer, 'out_header' => $header);
                break;
        }
        $res = $rs->sql('Select * from dbs_sys_report_setting where idInstitution = ?', $idInstitution);
        if ($res) {
            $rs->update($data, $where, 'dbs_sys_report_setting');
        } else {
            $data['idInstitution'] = $idInstitution;
            $rs->insert($data, 'dbs_sys_report_setting');
        }

        $this->load->library('koriss_report');

        $this->koriss_report->set_html_header_footer($header . '<|>' . $footer);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success"));
    }

    public function delete_rpt_file() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $fname = $this->input->post("rpt_file");

        $path = 'public/db_files/sys_report/inst_' . $idInstitution . '/' . $fname;

        if ($fname !== '' && file_exists($path)) {
            unlink($path);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

}
