<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ged extends CI_Controller {

    /**
     * Create on : 08-11-2014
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
                redirect(base_url());
            }
        }
        $this->lang->load("ged", $this->session->userdata('language'));
    }

    public function index($ajax = FALSE) {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $this->load->helper("functions");
        $data['idInstitution'] = element('idInstitution', $this->session->userdata('logdata'));
        $data['owner'] = element('idUser', $this->session->userdata('logdata'));
        $parentFolder = ($this->input->post("parent_folder") == "") ? 0 : $this->input->post("parent_folder");
        $parentFolder_ = $parentFolder;
        $data["target_code"] = $parentFolder;
        
        $data['emplacement'] = new RecordSet('Select * from dbs_emplacement where idInstitution ='.element('idInstitution', $this->session->userdata('logdata')));
        
        $rsFolder_list = new RecordSet("Select id, folderName
                                            From dbs_sys_mydoc_folder
                                            Where isDeleted = 0 AND createdBy = $owner AND id != ?
                                            ", $parentFolder_);
        $data["rsFolder_list"] = $rsFolder_list;
        $rs = new RecordSet();
        $limit_sub_folder = 20;
        $path = "";
        while ($parentFolder_ != 0 && $limit_sub_folder > 1) {
            $res = $rs->sql("Select id, folderName, idParentFolder from dbs_sys_mydoc_folder "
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
                              Where isDeleted = 0 and isArchieved = 0 AND createdBy = $owner
                                  AND idFolder = $parentFolder
                            ");

        $data["sharedFile"] = $rs->sql("Select f.* , nomPren as owner, f.createdBy as idOwner
                                from dbs_sys_mydoc_file f, dbs_sys_mydoc_access_right_file r,
                                    dbs_sys_user u
                                Where  u.id = f.createdBy AND r.idFile = f.id AND r.autorizeUser = $owner
                                  AND f.isDeleted = 0 
                            ");
        
        $data["rsPublicfile"] = $rs->sql("Select f.* , nomPren as owner, f.createdBy as idOwner
                                from dbs_sys_mydoc_public_files f, dbs_sys_user u
                                Where  u.id = f.createdBy and f.isDeleted = 0 
                            ");
        
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/ged/document', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->general('document', $data);
        }
    }

    public function save_new_folder() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $root_folder = "dbfiles/ged/doc_" . $idInstitution . "/root_for_user_" . $owner;
        if (!file_exists($root_folder)) {
            if (is_writable("dbfiles/ged")) {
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
        $res = $rs->update(array("isArchieved" => 1,'idEmplacement'=>$this->input->post("emplacement")), $where, "dbs_sys_mydoc_file");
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
        $root_folder = "dbfiles/ged/doc_" . $idInstitution . "/root_for_user_" . $owner . "/" . $targetFile;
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
        //$myfile = base_url() . "dbfiles/ged/eleve_inscription/el_" . $idInstitution . "_" . $this->uri->segment(3);
        $rs = new RecordSet();
        $ownership = split("_", $this->uri->segment(3));
        $fileName = $this->uri->segment(4);
        $owner = 0;
        $idFile = 0;

        if (sizeof($ownership) == 2) {
            $owner = $ownership[0];
            $idFile = $ownership[1];
        }

        $path = "dbfiles/ged/doc_" . $idInstitution . "/root_for_user_" . $owner . "/" . $fileName;

        if (!file_exists($path)) {
            $path = "dbfiles/ged/error_404.txt";
        } else {
            if ($owner != $user) {
                $res = $rs->sql("Select * from dbs_sys_mydoc_access_right_file "
                        . "where CONCAT(idFile, '_',autorizeUser) = ? ", $idFile . "_" . $user);
                if (!$res) {
                    $path = "dbfiles/ged/accessdeny.txt";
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
    
    public function download_publicfile() {
        
        $fileName = $this->uri->segment(3);

        $path = "dbfiles/ged/public/" . $fileName;

        if (!file_exists($path)) {
            $path = "dbfiles/ged/error_404.txt";
        } 
        
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($path));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        ob_clean();
        flush();
        readfile($path);
        exit;
    }
    
    public function upload_public_file_in() {
        if (isset($_FILES["avatar_file"])) {
            $owner = element('idUser', $this->session->userdata('logdata'));
            $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
            $rs = new RecordSet();
            $root_folder = "dbfiles/ged/public" ;
            if (!file_exists($root_folder)) {
                if (is_writable("dbfiles/ged")) {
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
                "createdBy" => $owner,
                "idInstitution" => $idInstitution
            );
            $res = $rs->insert($data, "dbs_sys_mydoc_public_files");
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

    public function delete_public_file() {
        $owner = element('idUser', $this->session->userdata('logdata'));
        $target = $this->input->post("target");
        $targetFile = $this->input->post("targetFile");
        $rs = new RecordSet();
        $root_folder = "dbfiles/ged/public/" . $targetFile;
        $res = FALSE;
        $where = array(
            "id" => $target,
            "createdBy" => $owner
        );
        if (file_exists($root_folder)) {
            $res = $rs->update(array("isDeleted" => 1), $where, "dbs_sys_mydoc_public_files");
        } else {
            $res = $rs->delete($where, "dbs_sys_mydoc_file");
        }

        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail_delete"));
        }
    }
    
    public function edit_file_access_right() {
        $user = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $target = $this->input->post("target");
        $data["targetFile"] = $this->input->post("target");
        $data["path_title"] = $this->input->post("path_title");
        $data["rsUser"] = $rs->sql("Select u.id,  nomPren, contact as tel, email, ar.autorizeUser as isAuthorized "
                . "from (dbs_sys_user u LEFT OUTER JOIN dbs_sys_mydoc_access_right_file ar ON ar.autorizeUser = u.id AND ar.idFile = ?) "
                . "where u.id != $user AND  u.isDeleted = 0 ", $target);
        $footer = '<div class="checkbox fl"><label><input onchange="showChecked_user(this)" id="showChecked_user" type="checkbox">' . $this->lang->line('showonlyselecteduser') . '</label></div>'
                . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_update_access_right(this)">' . $this->lang->line('save') . '</button>';

        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/ged/accessright', $data, TRUE), "footer" => $footer));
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
            $root_folder = "dbfiles/ged/doc_" . $idInstitution . "/root_for_user_" . $owner;
            if (!file_exists($root_folder)) {
                if (is_writable("dbfiles/ged")) {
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
    
    public function search_files() {
        $rs = new RecordSet();
        $this->load->helper("functions");
        $owner = element('idUser', $this->session->userdata('logdata'));
        $fname = $this->input->post("fname");
        $data['owner'] = $owner;
        $data['idInstitution'] = element('idInstitution', $this->session->userdata('logdata'));
        $data["files"] = $rs->sql("Select f.*, nomPren as owner, ifnull(e.libelle,' - ') as emplacement from dbs_sys_mydoc_file f left outer join dbs_emplacement e on e.id = f.idEmplacement, dbs_sys_user u
                                    Where  u.id = f.createdBy and fileName like '%".$fname."%' and f.isDeleted = 0 AND (f.createdBy = $owner or f.id in
                                        (Select idFile as id from dbs_sys_mydoc_access_right_file where autorizeUser = $owner))
                                    ");
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/ged/search_result', $data, TRUE)));
    }

}

//end class
