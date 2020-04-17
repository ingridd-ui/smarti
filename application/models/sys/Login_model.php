<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Login_model extends RecordSet {

    private $rs;
    public $ci;

    public function __construct($myQuery = null, $myParam = null, $tName = null) {
        parent::__construct($myQuery, $myParam, $tName);

        $this->ci = & get_instance();
        ///   $this->load->model('recordSet');
        //   $this->rs = new RecordSet();
    }

    public function verifyLogin($userName, $pwd) {


        //verify login
        $sql = 'SELECT  u.id as idUser, u.isDeleted, u.isActif, u.picture, u.nomPren, activationCode as user_code
                FROM  dbs_sys_user u 
                WHERE u.email = ? and u.pwd = ?
                ';

        $res = $this->sql($sql, array($userName, md5($pwd)));
        if ($res) {
            if ($res[0]->isDeleted == 1 || $res[0]->isActif == 0) {
                return json_encode(array("status" => "user-desabled", "message" => ""));
            }

            //get authorized company
            $sql = 'SELECT i.id as idInstitution, i.nom, i.logo, i.activationCode as int_code, g.isActif as group_isActif,
                            g.isDeleted as group_isDeleted, ui.idGroup, g.description as groupName 
                    FROM dbs_institution i, dbs_sys_user_institution ui, dbs_sys_user_group g
                    WHERE ui.idInstitution = i.id AND ui.idUser = ? AND g.id = ui.idGroup
                    ';

            $authorizedCompany = $this->sql($sql, $res[0]->idUser);

            if ($authorizedCompany && $this->numberRecord == 1) {


                if ($authorizedCompany[0]->group_isDeleted == 1 || $authorizedCompany[0]->group_isActif == 0 || $authorizedCompany[0]->idGroup == "" || is_null($authorizedCompany[0]->idGroup)) {
                    return json_encode(array("status" => "group-desabled", "message" => ""));
                }

                $pic = ( $res[0]->picture == "" || is_null($res[0]->picture)) ? "sys_default.png" : $res[0]->picture;
                //$picPath = base_url() . "public/db_pictures/admin_profile/" . $pic;

                $sess_array = array(
                    'idUser' => $res[0]->idUser,
                    'username' => $res[0]->nomPren,
                    'idGroup' => $authorizedCompany[0]->idGroup,
                    'groupName' => $authorizedCompany[0]->groupName,
                    'idInstitution' => $authorizedCompany[0]->idInstitution
                );

                $this->set_default_cong($authorizedCompany[0]->idInstitution);


                $logo = ($authorizedCompany[0]->logo == "") ? "default_logo.jpg" : $authorizedCompany[0]->logo;
                $this->session->set_userdata("logo", $logo);

                $this->session->set_userdata('user_profile_pic', $pic);

                $this->session->set_userdata('logdata', $sess_array);
                $redirection = base_url() . "home";

                return json_encode(array("status" => "success", "redirection" => $redirection));
            } elseif ($this->numberRecord > 1) {
                return json_encode(array("status" => "select_company", "records" => $authorizedCompany));
            } else {
                return json_encode(array("status" => "company_404", "message" => ""));
            }
        } else {
            return json_encode(array("status" => "pwd-login-invalid", "message" => ""));
        }
    }

    function set_default_cong($idInstitution = 0) {
        $this->session->set_userdata('language', $this->config->item("sys_language"));
        $this->session->set_userdata("layout_display", $this->config->item("layout_display"));
        $this->session->set_userdata("menu_display", $this->config->item("menu_display"));
    }

    public function verifyLogin_select_comp($user, $pwd, $comp) {
        $sql = 'SELECT  u.id as idUser,  u.picture, u.nomPren, ui.idGroup, g.description as groupName,
                       i.logo, ui.idInstitution, i.activationCode as int_code, g.isDeleted as group_isDeleted, g.isActif as group_isActif
                FROM  dbs_sys_user u, dbs_institution i, dbs_sys_user_institution ui, dbs_sys_user_group g
                WHERE  u.id = ui.idUser AND ui.idInstitution = i.id and ui.idGroup = g.id and
                    u.email = ? and u.pwd = ? and i.id = ?
                ';

        $res = $this->sql($sql, array($user, md5($pwd), $comp));
        if ($res) {

            if ($res[0]->group_isDeleted == 1 || $res[0]->group_isActif == 0 || $res[0]->idGroup == "" || is_null($res[0]->idGroup)) {
                return json_encode(array("status" => "group-desabled", "message" => ""));
            }

            $sess_array = array(
                'idUser' => $res[0]->idUser,
                'username' => $res[0]->nomPren,
                'idGroup' => $res[0]->idGroup,
                'groupName' => $res[0]->groupName,
                'idInstitution' => $res[0]->idInstitution
            );

            $this->set_default_cong($res[0]->idInstitution);


            $logo = ($res[0]->logo == "") ? "default_logo.jpg" : $res[0]->logo;
            $this->session->set_userdata("logo", $logo);

            $pic = ( $res[0]->picture == "" || is_null($res[0]->picture)) ? "sys_default.png" : $res[0]->picture;
            $this->session->set_userdata('user_profile_pic', $pic);

            $this->session->set_userdata('logdata', $sess_array);
            $redirection = base_url() . "home/index";

            //  redirect("$redirectionhj", 'refresh');
            return json_encode(array("status" => "success", "redirection" => $redirection));
        } else {
            return json_encode(array("status" => "fail"));
        }
    }

    /*
     * créer par walida
     * créer le 16/04/2020
     */
    public function verifyLogin_etudiant($userName, $pwd) {
        $sql = 'SELECT  e.id as idUser, e.isActif, e.picture, e.nom, logo
                FROM dbs_etudiant e, dbs_institution i 
                WHERE e.idInstitution = i.id and (e.matricule = ? or e.email = ?) and e.password = ?
                ';
        $res = $this->sql($sql, array($userName, $userName, md5($pwd)));
        if ($res) {
            if ($res[0]->isActif == 0) {
                return json_encode(array("status" => "user-desabled", "message" => ""));
            }

            $this->session->set_userdata('logo', $res[0]->logo);
            $this->session->set_userdata('etudiant', $res[0]->idUser);
            $this->session->set_userdata('username', $res[0]->nom);
            $this->session->set_userdata('picture', $res[0]->picture);

            $this->session->set_userdata('language', $this->config->item("sys_language"));
            $this->session->set_userdata("layout_display", $this->config->item("layout_display"));
            $this->session->set_userdata("menu_display", $this->config->item("menu_display"));

            return json_encode(array("status" => "success", "redirection" => base_url() . "espace_etudiant"));
        } else {
            return json_encode(array("status" => "pwd-login-invalid", "message" => ""));
        }
    }
    
    /*
     * créer par walida
     * créer le 16/04/2020
     */
    public function verifyLogin_enseignant($userName, $pwd) {
        $sql = 'SELECT  e.id as idUser, e.isActif, e.picture, e.nom, logo
                FROM dbs_enseignant e, dbs_institution i 
                WHERE e.idInstitution = i.id and (e.email  = ? or e.matricule = ?) and e.password = ?
                ';
        $res = $this->sql($sql, array($userName, $userName, md5($pwd)));
        if ($res) {
            if ($res[0]->isActif == 0) {
                return json_encode(array("status" => "user-desabled", "message" => ""));
            }

            $this->session->set_userdata('logo', $res[0]->logo);
            $this->session->set_userdata('enseignant', $res[0]->idUser);
            $this->session->set_userdata('username', $res[0]->nom);
            $this->session->set_userdata('picture', $res[0]->picture);

            $this->session->set_userdata('language', $this->config->item("sys_language"));
            $this->session->set_userdata("layout_display", $this->config->item("layout_display"));
            $this->session->set_userdata("menu_display", $this->config->item("menu_display"));

            return json_encode(array("status" => "success", "redirection" => base_url() . "espace_enseignant"));
        } else {
            return json_encode(array("status" => "pwd-login-invalid", "message" => ""));
        }
    }

    
}
