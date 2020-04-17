<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Generalite extends CI_Controller {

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
                $this->login();
            }
        }
        $this->load->model('recordSet');
        $this->idInstitution = element('idInstitution', $this->session->userdata('logdata'));
    }

    public function validateDescription() {
        $rs = new RecordSet();
        $target = $this->input->post("target");
        $value = $this->input->post("value");
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        switch ($target) {
            case md5("matiere"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_matiere
                            WHERE code = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_matiere  
                            WHERE code = ? AND idInstitution = $idInstitution ";
                }
                $rs->sql($sql, $para);
                break;
            case md5("ue"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_unite_enseignement  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_unite_enseignement  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                }
                $rs->sql($sql, $para);
                break;
            case md5("filiere"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_filiere  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_filiere  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                }

                $rs->sql($sql, $para);
                break;
            case md5("periode"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_periode  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_periode  
                            WHERE description = ? AND idInstitution = $idInstitution";
                }
                $rs->sql($sql, $para);
                break;
            case md5("niveau"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_niveau  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_niveau  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                }

                $rs->sql($sql, $para);
                break;
            default:
                break;
        }

        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    // frais scolaire

    public function config_frais_scolaire($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $this->idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper('functions_helper');
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2002)) {
                $data["dataset"] = $rs->sql("Select n.description as niveau, f.description as filiere, cf.*  "
                        . "from dbs_niveau n, dbs_filiere f, dbs_finance_config_frais_scolaire cf "
                        . "where n.id =cf.idNiveau and f.id = cf.idFiliere and f.idInstitution = ? "
                        . "order by idFiliere, idNiveau ", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_scolaire', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function config_frais_scolaire_trans($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $this->idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper('functions_helper');
        $rs = new RecordSet();
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $this->idInstitution);
        $data['filiere'] = $this->input->post('filiere');
        $data['niveau'] = $this->input->post('niveau');
        $data['montant'] = $this->input->post('montant');
        if ($ajax) {
            if ($rs->isAuthorized(2002)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="config_frais_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_scolaire_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function config_frais_scolaire_save() {
        $rs = new RecordSet();
        $filiere = $this->input->post("filiere");
        $niveau = $this->input->post("niveau");
        $montant = $this->input->post("montant");
        $rs->query('Delete from dbs_finance_config_frais_scolaire where idFiliere = ? and idNiveau = ?', array($filiere, $niveau));
        $data = array(
            "idFiliere" => $filiere,
            "idNiveau" => $niveau,
            "montant" => $montant
        );
        $status = $rs->insert($data, "dbs_finance_config_frais_scolaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    //tire de diplome

    public function titre_diplome($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2020)) {
                $rs = new RecordSet("Select * from dbs_titre_diplome where idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function titre_diplome_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(2020)) {
                $res = $rs->sql('Select * from dbs_titre_diplome where id = ?', $this->input->post("id"));
                $data['diplome'] = $res[0];
                $data['lst_niveau'] = $rs->sql('Select n.description, n.id from dbs_titre_diplome_niveau nm, dbs_niveau n where nm.idNiveau = n.id  and nm.idTitre = ?', $this->input->post("id"));
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button type="button" class="btn btn-primary" onclick="conf_update_diplome()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function titre_diplome_new($ajax = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(2020)) {
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="diplome_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function titre_diplome_save() {
        $rs = new RecordSet();
        $data = array(
            'libelle' => $this->input->post("libelle"),
            'idFiliere' => $this->input->post("filiere"),
            'idNiveau' => $this->input->post("dernier_niveau"),
            'idInstitution' => element('idInstitution', $this->session->userdata('logdata'))
        );
        $id = $rs->insert($data, 'dbs_titre_diplome');
        if ($id) {
            $niveau = $this->input->post("niveau");
            $n = sizeof($this->input->post("niveau"));
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array('idNiveau' => $niveau[$i], 'idTitre' => $id), 'dbs_titre_diplome_niveau');
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function titre_diplome_update() {
        $rs = new RecordSet();
        $data = array(
            'libelle' => $this->input->post("libelle"),
            'idNiveau' => $this->input->post("dernier_niveau"),
            'idFiliere' => $this->input->post("filiere")
        );
        $id = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_titre_diplome');
        if ($id) {
            $rs->query('delete from dbs_titre_diplome_niveau where idTitre = ?', $this->input->post("id"));
            $niveau = $this->input->post("niveau");
            $n = sizeof($this->input->post("niveau"));
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array('idNiveau' => $niveau[$i], 'idTitre' => $this->input->post("id")), 'dbs_titre_diplome_niveau');
            }
        }
        print json_encode(array("status" => "success"));
    }

    /*
     * parameter emplacement start
     * 
     */

    public function emplacement($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2012)) {
                $rs = new RecordSet("Select * from dbs_emplacement where idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/emplacement_liste', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emplacement_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(2012)) {
                $res = $rs->sql('Select * from dbs_emplacement where id = ?', $this->input->post("id"));
                $data['record'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button type="button" class="btn btn-primary" onclick="conf_update_emplacement()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/emplacement_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emplacement_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(2012)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_emplacement()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/emplacement_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emplacement_update() {
        $rs = new RecordSet();
        $rs->sql("Select * from dbs_emplacement where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), element('idInstitution', $this->session->userdata('logdata'))));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("id")
            );
            $status = $rs->update(array("libelle" => $this->input->post("libelle")), $where, "dbs_emplacement");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function emplacement_save() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_emplacement where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), element('idInstitution', $this->session->userdata('logdata'))));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
            );
            $status = $rs->insert($data, "dbs_emplacement");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function emplacement_get_all() {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_emplacement');
        print json_encode(array("status" => "success", "records" => $res));
    }

    /*
     * parameter emplacement end
     * 
     */

    /*
     * parameter unite enseignement start 
     * 
     */

    public function ue_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2019)) {
                $rs = new RecordSet("Select * from dbs_unite_enseignement where isDeleted = 0 and idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ue_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ue_get_all() {
        $rs = new RecordSet("Select * from dbs_unite_enseignement where isDeleted = 0 and idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function ue_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(2019)) {
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $para = array(
                    $this->input->post("id"),
                    element('idInstitution', $this->session->userdata('logdata'))
                );
                $res = $rs->sql("Select * from dbs_unite_enseignement where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
                if ($res) {
                    $data['ue'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="ue_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ue_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ue_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(2019)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="ue_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ue_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ue_save() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "description" => $this->input->post("description"),
            "code" => $this->input->post("code"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_unite_enseignement");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function ue_update() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("code"),
            "description" => $this->input->post("description")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_unite_enseignement');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function ue_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_unite_enseignement");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * parameter unite enseignement end 
     * 
     */



    /*
     * parameter  filiere 
     * 
     */

    public function filiere_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2005)) {
                $rs = new RecordSet("Select * from dbs_filiere where isDeleted = 0 and idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/filiere_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function filiere_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(2005)) {
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $para = array(
                    $this->input->post("id"),
                    element('idInstitution', $this->session->userdata('logdata'))
                );
                $res = $rs->sql("Select * from dbs_filiere where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
                if ($res) {
                    $data['filiere'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="filiete_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/filiere_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function filiere_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(2005)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="filiere_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/filiere_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function filiere_save() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "code" => $this->input->post("code"),
            "description" => $this->input->post("description"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_filiere");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function filiere_update() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("code"),
            "description" => $this->input->post("description")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_filiere');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function filiere_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_filiere");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * END para filiere
     */


    /*
     * parameter  periode start
     * 
     */

    public function periode_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2001)) {
                $rs = new RecordSet("Select p.*, n.description as niveau from dbs_periode p left outer join dbs_niveau n ON n.id=p.idNiveau where p.idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/periode_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function periode_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsNiveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", element('idInstitution', $this->session->userdata('logdata')));
        if ($ajax) {
            if ($rs->isAuthorized(2001)) {
                $para = array(
                    $this->input->post("id"),
                    element('idInstitution', $this->session->userdata('logdata'))
                );
                $res = $rs->sql("Select * from dbs_periode where id = ? and idInstitution = ? ", $para);
                if ($res) {
                    $data['periode'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="periode_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/periode_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function periode_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsNiveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", element('idInstitution', $this->session->userdata('logdata')));
        if ($ajax) {
            if ($rs->isAuthorized(2001)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="periode_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/periode_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function periode_save() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "description" => $this->input->post("description"),
            "idNiveau" => $this->input->post("niveau"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_periode");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function periode_update() {
        $rs = new RecordSet();
        $data = array(
            "description" => $this->input->post("description"),
            "idNiveau" => $this->input->post("niveau"),
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_periode');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * END para periode
     */


    /*
     * start niveau 
     */

    public function niveau_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2006)) {
                $rs = new RecordSet("Select * from dbs_niveau where isDeleted = 0 and idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function niveau_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(2005)) {
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $para = array(
                    $this->input->post("id"),
                    element('idInstitution', $this->session->userdata('logdata'))
                );
                $res = $rs->sql("Select * from dbs_niveau where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
                if ($res) {
                    $data['niveau'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="niveau_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function niveau_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(2005)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="niveau_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function niveau_save() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "description" => $this->input->post("description"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_niveau");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function niveau_update() {
        $rs = new RecordSet();
        $data = array(
            "description" => $this->input->post("description")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_niveau');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function niveau_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_niveau");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * end niveau
     */

    /*
     * parameter  budget 
     * 
     */

    public function budgetlist($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper("functions");
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data['displaymode'] = 'tabulaire';
        if ($ajax) {
            if ($this->input->post("search") > 0) {
                $data['displaymode'] = 'pdf';
                $rs = new RecordSet();
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

                $res = $rs->sql("SELECT c.description, c.type, b.amount ex_estimated_amt,b.amount AS in_estimated_amt,
                          (SELECT SUM(montant) FROM dbs_compte_autre_payment_effectuer p WHERE p.idBudget = b.id) AS ex_actual_amt,
                          (SELECT SUM(montant) FROM dbs_compte_autre_payment_recu pe WHERE pe.idBudget = b.id) AS in_actual_amt
                         FROM dbs_budget_category c, dbs_budget b
                         WHERE c.id = b.idCategory AND b.idInstitution = $idInstitution AND b.idAnnee = ?
                         ORDER BY description, b.amount
                        ", $this->input->post("annee"));

                $this->load->helper('functions_helper');

                $total_ex_estimated_amt = 0;
                $total_in_estimated_amt = 0;
                $total_ex_actual_amt = 0;
                $total_in_actual_amt = 0;
                if ($rs->numberRecord > 0) {
                    foreach ($res as $row) {
                        if ($row->type > 0) {
                            $total_in_estimated_amt += $row->in_estimated_amt;
                            $row->in_estimated_amt = gl_format_number($row->in_estimated_amt);
                            $row->ex_estimated_amt = "-";

                            $total_in_actual_amt += $row->in_actual_amt;
                            $row->in_actual_amt = gl_format_number($row->in_actual_amt);
                            $row->ex_actual_amt = "-";
                        } else {
                            $total_ex_estimated_amt += $row->ex_estimated_amt;
                            $row->ex_estimated_amt = gl_format_number($row->in_estimated_amt);
                            $row->in_estimated_amt = "-";

                            $total_ex_actual_amt += $row->ex_actual_amt;
                            $row->ex_actual_amt = gl_format_number($row->ex_actual_amt);
                            $row->in_actual_amt = "-";
                        }
                    }
                }

                $total_ex_estimated_amt = gl_format_number($total_ex_estimated_amt);
                $total_in_estimated_amt = gl_format_number($total_in_estimated_amt);
                $total_ex_actual_amt = gl_format_number($total_ex_actual_amt);
                $total_in_actual_amt = gl_format_number($total_in_actual_amt);

                // $this->helpers->load()
                $this->lang->load("generalite", $this->session->userdata('language'));
                $this->load->library('koriss_report');

                $table = ' <table id="list_budget" data-current-target="" class="table table-hover table-bordered" >
                <thead>
                    <tr>
                        <th rowspan="2" class="ac" style="max-width:30px;">#</th>
                        <th rowspan="2" >' . $this->lang->line('description') . '</th>
                        <th colspan="2" class="ac">' . $this->lang->line('income') . '</th>
                        <th colspan="2" class="ac">' . $this->lang->line('expense') . '</th>
                    </tr>
                    <tr>
                        <th class="ar">' . $this->lang->line('montant_estimer') . '</th>
                        <th class="ar">' . $this->lang->line('montant_actual') . '</th>
                        <th class="ar">' . $this->lang->line('montant_estimer') . '</th>
                        <th class="ar">' . $this->lang->line('montant_actual') . '</th>
                    </tr>
                </thead>';
                if ($res) {
                    $table .= "<tbody>";
                    $i = 1;
                    foreach ($res as $row) {
                        $table .= "<tr><td class='ac'>" . $i++ . "</td><td>" . $row->description . "</td><td class='ar'>" . $row->in_estimated_amt .
                                "</td><td class='ar'>" . $row->in_actual_amt . "</td><td class='ar'>" . $row->ex_estimated_amt . "</td><td class='ar'>" . $row->ex_actual_amt . "</td></tr>";
                    }
                    $table .= "<tr><td colspan='2' class='ar'>" . $this->lang->line('total') . "</td><td class='ar'>" . $total_in_estimated_amt . "</td><td class='ar'>" . $total_in_actual_amt . "</td>"
                            . "<td class='ar'>" . $total_ex_estimated_amt . "</td><td class='ar'>" . $total_ex_actual_amt . "</td>";
                    $table .= "</tbody>";
                }
                $table .= "</table>";
                $title = $this->koriss_report->get_rpt_title($this->lang->line('etatbudget'));
                $rpt_date = $this->koriss_report->get_rpt_date('<b>' . $this->lang->line('date') . ': </b>' . date('d/m/Y'));

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($table);

                $r = $this->koriss_report->generate_pdf();
                print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
            } else {
                if ($currentYear) {
                    // only user allow to create new can do budgeting
                    if ($rs->isAuthorized(2009)) {
                        $idIns = element('idInstitution', $this->session->userdata('logdata'));
                        $rs = new RecordSet("Select b.*, c.description, c.type 
                                                from dbs_annee_scholaire a, dbs_budget b, dbs_budget_category c 
                                                 Where b.idInstitution = a.idInstitution AND a.id = b.idAnnee AND b.idCategory = c.id AND b.idInstitution = ? And a.status = 1
                                                Order by a.datedebut, c.description
                                                ", $idIns);
                        $data["budget"] = $rs->resultObject;
                        $data["currentYear"] = $currentYear[0]->id;
                        $rsYear = new RecordSet("Select description as year, id"
                                . "                 From dbs_annee_scholaire Where idInstitution = $idIns order by status");
                        $data["rsYear"] = $rsYear;
                        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/budget_list', $data, TRUE)));
                    } else {
                        $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                    }
                } else {
                    $data["status"] = "current_year";
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
                }
            }
        }
    }

    public function budget_setting($ajax) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(2009)) {
                    $data["currentYear"] = $currentYear[0];
                    $para = array($this->input->post("targetyear"), $idInstitution);
                    $data["budgetList"] = $rs->sql("Select b.id, c.type, c.description From dbs_budget b, dbs_budget_category c where c.id = b.idCategory AND b.idAnnee = ? AND b.idInstitution = ? ", $para);
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button id=""btn_conf_upd_bdgetset class="btn btn-primary" onclick="conf_update_budget_setting(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/budget_setting', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["status"] = "current_year";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function update_budget_setting() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("year"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = array(
            "bEtudiant" => $this->input->post("bEtudiant"),
            "bSalaire" => $this->input->post("bSalaire"),
            "bVacataire" => $this->input->post("bVacataire"),
        );
        $idP = $rs->update($data, $where, "dbs_annee_scholaire");
        if ($idP) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function bugetnew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            if ($rs->isAuthorized(2009)) {
                $currentYearID = $this->input->post("targetyear");
                $data["targetyear"] = $currentYearID;
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';
                $rs->sql("Select id, description, type from dbs_budget_category 
                         where  id not in (SELECT idCategory FROM dbs_budget 
                                           WHERE idInstitution = $idInstitution  AND idAnnee = ? ) "
                        . "     AND isDeleted = 0 AND idInstitution = ?", array($currentYearID, $idInstitution));
                $data["rsbudgetCategoryList"] = $rs;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/budget_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function savenew_budget() {
        $rs = new RecordSet();
        $dataInsertB = array(
            "idCategory" => $this->input->post("idCategory"),
            "amount" => $this->input->post("amount"),
            "idAnnee" => $this->input->post("targetyear"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $idB = $rs->insert($dataInsertB, "dbs_budget");
        if ($idB) {
            print json_encode(array("status" => "success", "code" => $idB));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function budgetedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper("functions");
        if ($ajax) {
            if ($rs->isAuthorized(2009)) {
                $data["recordID"] = $this->input->post("code");
                $data["idCateg"] = $this->input->post("idCateg");
                $data["amt"] = $this->input->post("amt");

                $currentYearID = $this->input->post("targetyear");
                $data["targetyear"] = $currentYearID;
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';
                $rs->sql("Select id, description, type from dbs_budget_category 
                         where  id not in (SELECT idCategory FROM dbs_budget 
                                WHERE idInstitution = $idInstitution  AND idAnnee = ? AND  idCategory != ?) 
                                AND isDeleted = 0 AND idInstitution = $idInstitution", array($currentYearID, $data["idCateg"]));
                $data["rsbudgetCategoryList"] = $rs;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/budget_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_budget() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = array(
            "idCategory" => $this->input->post("categoryId"),
            "amount" => $this->input->post("amount")
        );
        $idP = $rs->update($data, $where, "dbs_budget");
        if ($idP) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function annee_scolaire_change_status() {
        $rs = new RecordSet();
        $rs->update(array('status' => 3), array('status' =>1), "dbs_annee_scholaire");
        $status = $rs->update(array('status' => $this->input->post("statut")), array("id" => $this->input->post("id")), "dbs_annee_scholaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     *  Annee scolaire
     */

    public function annee_scholaire_liste($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        $data["dataset"] = $rs->sql("Select * from dbs_annee_scholaire where idInstitution = " . element('idInstitution', $this->session->userdata('logdata')));
        if ($ajax) {
            if ($rs->isAuthorized(2004)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/anneescholaire_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', $data, TRUE), "footer" => $footer));
            }
        }
    }

    public function annee_scholaire_periode_statut($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $this->load->helper("functions");
        $idIns = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data["rsperiode"] = new RecordSet("Select p.id, p.description, n.description as niveau
                                                        From dbs_periode p, dbs_niveau n
                                                        Where n.id = p.idNiveau and p.idInstitution = ?  order by n.id, p.id ", $idIns);
        if ($ajax) {
            if ($rs->isAuthorized(2004)) {
                $targetCode = $this->input->post("targetCode");

                $data["startdate"] = FALSE;
                $data["enddate"] = FALSE;
                $data["nbrPeriode"] = FALSE;
                $data["budget"] = FALSE;
                $data["periode"] = FALSE;
                $data["note"] = FALSE;
                $data["libelle"] = FALSE;
                $data["year_status"] = FALSE;
                $data["id"] = $targetCode;
                $res = $rs->sql("Select * from dbs_annee_scholaire 
                                  where id = ? AND idInstitution = ?", array($targetCode, $idIns));
                if ($rs->numberRecord > 0) {
                    foreach ($res as $row) {
                        $data["startdate"] = date("d/m/Y", strtotime($row->datedebut));
                        $data["enddate"] = date("d/m/Y", strtotime($row->datefin));
                        $data["nbrPeriode"] = $row->nbrePeriode;
                        $data["note"] = $row->memo;
                        $data["status"] = $row->status;
                        $data["libelle"]  = $row->description;
                    }
                    $data["periode"] = $rs->sql("Select ap.*, p.idNiveau, p.description, n.description as niveau from dbs_annee_scholaire_periode ap, dbs_periode p,  dbs_niveau n
                                                 Where n.id = p.idNiveau and ap.idPeriode = p.id and  ap.idInstitution = ? And idAnnee = ?
                                                 Order By n.id, p.id ", array($idIns, $targetCode));

                    $data["budget"] = $rs->sql("Select b.*, c.description, c.type 
                                                from dbs_budget b, dbs_budget_category c 
                                                 Where b.idCategory = c.id AND b.idInstitution = ? And idAnnee = ?
                                                Order by c.description", array($idIns, $targetCode));
                }

                $rs->sql("Select id, description, type from dbs_budget_category where isDeleted = 0 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata')));
                $data["rsbudgetCategoryList"] = $rs;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/annee_scholaire_periode_statut', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', $data, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function annee_scholaire_edit($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idIns = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $res = $rs->sql('Select id, date_format(datedebut, "%d/%m/%Y") as datedebut, date_format(datefin, "%d/%m/%Y") as datefin, description  from dbs_annee_scholaire where id = ? ', $this->input->post("id"));
        $data['annee'] =  $res[0];
        $data["yearcheckstatus"] = "noneyearfound";
        $data["periode"] = $rs->sql("Select p.id as pid,  p.description as periode, ap.id, date_format(datedebut, '%d/%m/%Y') as datedebut, date_format(datefin, '%d/%m/%Y') as datefin
                                                        From dbs_periode p  left outer join dbs_annee_scholaire_periode ap on ap.idPeriode = p.id and ap.idAnnee = ? 
                                                        Where p.idInstitution = ? ", array($this->input->post("id"), $idIns));
        if ($ajax) {
            if ($rs->isAuthorized(2004)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button><button onclick="conf_update_annee()" class="btn btn-primary" type="button">' . $this->lang->line('save') . '</button>';
                $data["rsbudgetCategoryList"] = $rs;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/annee_scholaire_edit', $data, TRUE),"footer"=>$footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', $data, TRUE), "footer" => $footer));
            }
        }
    }


    public function annee_scholaire_new($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idIns = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data["yearcheckstatus"] = "noneyearfound";
//        $this->load->model('sys/license_model');
//        $ar = $this->license_model->get_license_item_status("noYear");
        $data["periode"] = $rs->sql("Select id, description
                                                        From dbs_periode
                                                        Where idInstitution = ? ", $idIns);
        if ($ajax) {
//            if ($ar && $ar['actual_value'] < $ar['license_value'] || $ar['license_value'] == 99) {
            if ($rs->isAuthorized(2004)) {
//                    $yearChecking = $rs->sql("SELECT
//                                  (CASE 
//                                       WHEN count(t2.id) = 0 then 
//                                        (SELECT 
//                                          CASE 
//                                             WHEN count(t1.id) = 0 THEN
//                                                (SELECT
//                                                    CASE 
//                                                        WHEN count(t3.id) = 0 THEN 'noneyearfound'
//                                                        WHEN count(t3.id) > 0 THEN t3.datefin
//                                                    END 
//                                                  FROM dbs_annee_scholaire t3
//                                                  WHERE t3.idInstitution = ? AND t3.status = 3
//                                                  ORDER BY t3.datedebut LIMIT 1
//                                                )
//                                            WHEN count(t1.id) > 0 THEN t1.datefin
//                                           END
//                                        FROM dbs_annee_scholaire t1
//                                        WHERE t1.idInstitution = ? AND t1.status = 3
//                                        ORDER BY t1.datedebut LIMIT 1   
//                                        )
//                                        WHEN count(t2.id) > 0 THEN 'nextyearexist'
//                                     END   
//                                  ) as status
//                            FROM dbs_annee_scholaire t2
//                            WHERE t2.idInstitution = ? AND t2.status = 2 
//                            ORDER by t2.datedebut LIMIT 1
//                        ", array($idIns, $idIns, $idIns));
//                    if ($yearChecking) {
//                        $d = DateTime::createFromFormat("Y-m-d", $yearChecking[0]->status);
//                        $data["yearcheckstatus"] = $yearChecking[0]->status;
//                        if ($d) {
//                            $data["yearcheckstatus"] = $d->format("d/m/Y");
//                        }
//                    }
//                    if ($data["yearcheckstatus"] !== "nextyearexist") {
//                        $rs->sql("Select id, description, type from dbs_budget_category where isDeleted = 0 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata')));
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button><button onclick="conf_save_annee()" class="btn btn-primary" type="button">' . $this->lang->line('save') . '</button>';
                $data["rsbudgetCategoryList"] = $rs;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/anneescholaire_new', $data, TRUE),"footer"=>$footer));
//                    } else {
//                        $data["errorCode"] = "newYearNext";
//                        $data["number"] = $ar['license_value'];
//                        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/license_limited', $data, TRUE)));
//                    }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', $data, TRUE), "footer" => $footer));
            }
//            } else {
//                $data["errorCode"] = "noYear";
//                $data["number"] = $ar['license_value'];
//                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/license_limited', $data, TRUE)));
//            }
        }
    }

    public function activate_periode() {

        $this->load->library('general');
        $currentPeriode = $this->general->get_scholar_periode();

        if ($currentPeriode) {
            print json_encode(array("status" => "error-periode-exist"));
            return 0;
        }
        $rs = new RecordSet();

        $data = array(
            "status" => 1,
            "updatedOn" => date("Y-m-d")
        );

        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $res = $rs->update($data, $where, "dbs_annee_scholaire_periode");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function desactivate_periode() {

        $rs = new RecordSet();

        $data = array(
            "status" => 3,
            "updatedOn" => date("Y-m-d")
        );

        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $res = $rs->update($data, $where, "dbs_annee_scholaire_periode");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function periode_change_status() {
        $rs = new RecordSet();
        $rs->query('Update dbs_annee_scholaire_periode set status = 3 where idAnnee = ? and idPeriode in (select id from dbs_periode where idNiveau = ?) ', array($this->input->post("annee"), $this->input->post("niveau")));
        $res = $rs->update(array('status'=>$this->input->post("statut")), array('id' => $this->input->post("id")), "dbs_annee_scholaire_periode");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function reactivate_year() {

        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        if ($currentYear) {
            print json_encode(array("status" => "error-year-exist"));
            return 0;
        }
        $rs = new RecordSet();

        $data = array(
            "status" => 1,
            "updatedOn" => date("Y-m-d")
        );

        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $res = $rs->update($data, $where, "dbs_annee_scholaire");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function desactivate_year() {
        $rs = new RecordSet();
        $data = array(
            "status" => 3,
            "updatedOn" => date("Y-m-d")
        );
        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $res = $rs->update($data, $where, "dbs_annee_scholaire");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_year_general() {
        $rs = new RecordSet();
        $data = array(
            "description" => $this->input->post("libelle"),
            "datedebut" => $rs->toDate($this->input->post("startdate")),
            "datefin" => $rs->toDate($this->input->post("enddate")),
            "nbrePeriode" => $this->input->post("nbrePeriode")
        );

        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $res = $rs->update($data, $where, "dbs_annee_scholaire");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function upd_note() {
        $rs = new RecordSet();
        $data = array(
            "memo" => $this->input->post("note")
        );

        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $res = $rs->update($data, $where, "dbs_annee_scholaire");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function deleteperiode() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $res = $rs->delete($where, "dbs_annee_scholaire_periode");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_periode() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = array(
            "datedebut" => $rs->toDate($this->input->post("startdate")),
            "datefin" => $rs->toDate($this->input->post("enddate"))
        );
        $idP = $rs->update($data, $where, "dbs_annee_scholaire_periode");
        if ($idP) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function add_new_single_periode() {
        $rs = new RecordSet();
        $dataInsert = array(
            "idPeriode" => $this->input->post("periode"),
            "datedebut" => $rs->toDate($this->input->post("startdate")),
            "datefin" => $rs->toDate($this->input->post("enddate")),
            "idAnnee" => $this->input->post("targetyear"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $idP = $rs->insert($dataInsert, "dbs_annee_scholaire_periode");
        if ($idP) {
            print json_encode(array("status" => "success", "targetcode" => $idP));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function savenewyear() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $data = array(
            "description" => $this->input->post("libelle"),
            "datedebut" => $rs->toDate($this->input->post("dd")),
            "datefin" => $rs->toDate($this->input->post("df")),
            "idInstitution" => $idInstitution,
            "createdBy" => $createdBy
        );
        $id = $rs->insert($data, "dbs_annee_scholaire");
        if ($id) {
            $periode = $this->input->post('periode_id');
            $dd= $this->input->post('periode_dd');
            $df = $this->input->post('periode_df');
            $n = sizeof($periode);
            for ($i = 0; $i < $n; $i++) {
                $dataInsert = array(
                    "idPeriode" => $periode[$i],
                    "datedebut" => $rs->toDate($dd[$i]),
                    "datefin" => $rs->toDate($df[$i]),
                    "idAnnee" => $id,
                    "idInstitution" => $idInstitution
                );
                $rs->insert($dataInsert, "dbs_annee_scholaire_periode");
                
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function update_year() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $data = array(
            "description" => $this->input->post("libelle"),
            "datedebut" => $rs->toDate($this->input->post("dd")),
            "datefin" => $rs->toDate($this->input->post("df")),
            "idInstitution" => $idInstitution,
            "createdBy" => $createdBy
        );
        $id = $this->input->post("id");
        $res = $rs->update($data, array('id' => $id), "dbs_annee_scholaire");
        if ($res) {
            $periode = $this->input->post('periode_id');
            $dd= $this->input->post('periode_dd');
            $df = $this->input->post('periode_df');
            $annee_periode = $this->input->post('annee_periode');
            $n = sizeof($periode);
            for ($i = 0; $i < $n; $i++) {
                
                $data = array(
                    "idPeriode" => $periode[$i],
                    "datedebut" => $rs->toDate($dd[$i]),
                    "datefin" => $rs->toDate($df[$i]),
                    "idAnnee" => $id,
                    "idInstitution" => $idInstitution
                );
                if( $annee_periode[$i] > 0 ){
                    $rs->update($data, array('id' => $annee_periode[$i]), 'dbs_annee_scholaire_periode');
                }  else {
                    $rs->insert($data, "dbs_annee_scholaire_periode");
                }
                
                
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function getcurrentyearendingdate() {
        $rs = new RecordSet();
        $idIns = element('idInstitution', $this->session->userdata('logdata'));
        $res = $rs->sql("Select datefin from dbs_annee_scholaire 
                         where idInstitution = ? AND status = 1 
                         Order by datedebut LIMIT 1
                        ", $idIns);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "enddate" => date("d/m/Y", strtotime($res[0]->datefin))));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_budget() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->delete($where, "dbs_budget");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_single_budget() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = array(
            "idCategory" => $this->input->post("categoryId"),
            "amount" => $this->input->post("amount")
        );
        $idP = $rs->update($data, $where, "dbs_budget");
        if ($idP) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function savenew_singlebudget() {
        $rs = new RecordSet();
        $dataInsertB = array(
            "idCategory" => $this->input->post("categoryId"),
            "amount" => $this->input->post("amount"),
            "idAnnee" => $this->input->post("targetyear"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $idB = $rs->insert($dataInsertB, "dbs_budget");
        if ($idB) {
            print json_encode(array("status" => "success", "targetcode" => $idB));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * Parameter matiere
     * 
     */

    public function matiere_list($ajax = FALSE) {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2010)) {
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                $data["rsperiode"] = new RecordSet("Select id, description
                                                        From dbs_periode
                                                        Where idInstitution = ? ", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/matiere_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function matiere_get_list_bypara() {
        $rs = new RecordSet();
        $para = array($this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("periode"));
        $res = $rs->sql('Select m.*, u.description as ue from dbs_matiere m left outer join dbs_unite_enseignement u  on u.id = m.idUe '
                . 'where idNiveau = ? and idFiliere = ? and idPeriode = ? ', $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function matiere_update() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $data = array(
            "code" => $this->input->post("code"),
            "description" => $this->input->post("description"),
            "idUe" => $this->input->post("ue"),
            "coefficient" => $this->input->post("coef"),
            "vh" => $this->input->post("vh"),
            "credit" => $this->input->post("credit"),
            "idPeriode" => $this->input->post("periode"),
            "idNiveau" => $this->input->post("niveau"),
            "idFiliere" => $this->input->post("filiere")
        );
        $status = $rs->update($data, $where, "dbs_matiere");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function matiere_new($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
        $data["rsperiode"] = new RecordSet("Select id, description, idNiveau
                                                From dbs_periode
                                                Where idInstitution = ?", $idInstitution);
        $data["rsue"] = new RecordSet("Select id, description
                                                From dbs_unite_enseignement
                                                Where idInstitution = ?", $idInstitution);
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2010)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/matiere_new', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function matiere_edit() {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
        $data["rsperiode"] = new RecordSet("Select id, description
                                                From dbs_periode
                                                Where idInstitution = ?", $idInstitution);
        $data["rsue"] = new RecordSet("Select id, description
                                                From dbs_unite_enseignement
                                                Where idInstitution = ?", $idInstitution);
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_matiere where id = ?', $this->input->post('id'));
        if ($res) {
            $data['matiere'] = $res[0];
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="matiere_conf_update()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "footer" => $footer, "view" => $this->load->view('espace_admin/generalite/para/matiere_edit', $data, TRUE)));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function matiere_save() {
        $rs = new RecordSet();
        $filiere = $this->input->post('filiere');
        $niveau = $this->input->post('niveau');
        $periode = $this->input->post('periode');
        $code = $this->input->post('code');
        $description = $this->input->post('description');
        $ue = $this->input->post('ue');
        $coef = $this->input->post('coef');
        $vh = $this->input->post('vh');
        $credit = $this->input->post('credit');
        $n = sizeof($code);
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array(
                    "idFiliere" => $filiere,
                    "idNiveau" => $niveau,
                    "idPeriode" => $periode,
                    "code" => $code[$i],
                    "description" => $description[$i],
                    "idUe" => $ue[$i],
                    "coefficient" => $coef[$i],
                    "vh" => $vh[$i],
                    "credit" => $credit[$i],
                    "idInstitution" => $idInstitution
                );
                $rs->insert($data, "dbs_matiere");
            }
        }
        print json_encode(array("status" => "success"));
    }
    
    public function matiere_export_to_pdf() {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        $and = '';
        $para = array($this->idInstitution);
        if($this->input->post("periode")>0){
            $and .=' and m.idPeriode = ?';
            $para[] = $this->input->post("periode");
        }
        if($this->input->post("filiere")>0){
            $and .=' and m.idFiliere = ?';
            $para[] = $this->input->post("filiere");
        }
        if($this->input->post("niveau")>0){
            $and .=' and m.idNiveau = ?';
            $para[] = $this->input->post("niveau");
        }
        $res = $rs->sql('Select m.code, m.description as mlibelle, coefficient, vh, credit, u.code as ue, p.description as periode, concat(f.description," | ", n.description) as filiere, n.description as niveau '
                . 'From (((dbs_matiere m left outer join dbs_unite_enseignement u on u.id=m.idUe) left outer join dbs_periode p on p.id=m.idPeriode) '
                . 'left outer join dbs_niveau n on n.id=m.idNiveau) left outer join dbs_filiere f on f.id=m.idFiliere where m.idInstitution = ? '.$and.' order by m.idFiliere, m.idNiveau, m.idPeriode, m.code',$para);
        $this->load->library('koriss_report');

        
        $filiere = '';
        $niveau = '';
        $periode = '';
        $i = 1;
        $firsttime = TRUE;
        $total = array();
        $content = '';
        if ($res) {
            foreach ($res as $row) {
                if ($filiere !== $row->filiere) {
                    $i = 1;
                    $periode = '';
                    if($firsttime){
                        $firsttime = FALSE;
                    } else {
                        $content .='</tbody></table><br/>';
                    }
                   $filiere = $row->filiere;
                   $niveau =$row->niveau;
                    $content .= '<table></thead><tr><th class="al" colspan="7">'.$row->filiere.'.</th></tr><tr><th class="ac">#</th><th style="width:100px;" class="ac">' . $this->lang->line("code") . '</th><th style="width:250px;" class="al">' . $this->lang->line("libelle") . '</th><th style="width:200px;" class="al">' . $this->lang->line("ue") . '</th><th class="ac">' . $this->lang->line("coef") . '</th><th class="ac">' . $this->lang->line("vh") . '</th>'
                         . '<th class="ac">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                }
                
                if($periode !== $row->periode){
                    $periode = $row->periode;
                    $content .= '<tr><td colspan="7">'.$row->periode.'</td></tr>';
                }
                
                $content .= '<tr><td class="ac">' . ($i++) . '</td><td class="ac">' . $row->code . '</td><td class="al">' . $row->mlibelle . '</td><td class="al">' . $row->ue . '</td><td class="ac">' . $row->coefficient . '</td>'
                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
               
            }
            $content .='</tbody></table>';
        }
        $title = $this->koriss_report->get_rpt_title($this->lang->line('lstmat'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($content);
        $r = $this->koriss_report->generate_pdf();
        $url = $this->koriss_report->furl . '?' . date('YmdHis');
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    /*
     * parameter niveau
     * 
     */

    public function niveaulist($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2006)) {
                $rs = new RecordSet("Select niv.*  from dbs_niveau niv where niv.isDeleted = 0 AND niv.idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function niveauedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(2006)) {
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["recordID"] = $this->input->post("code");
                $data["description"] = $this->input->post("desc");
                $data["moyennepassage"] = $this->input->post("moyennePassage");
                $rsMatiere_Niveau = new RecordSet("SELECT * FROM dbs_niveau_matiere 
                                                   WHERE  idNiveau = ?
                                                    ", $data['recordID']);
                $data["rsMatiere_Niveau"] = $rsMatiere_Niveau;

                $rsMatiere = new RecordSet("Select id, code, description
                                            From dbs_matiere
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $data["dataset_mat"] = $rsMatiere->resultObject;
                $dis_selected_only = '<div class="checkbox" style="float: left;"><label><input type="checkbox" onclick="showCheckedElement(this)">' . $this->lang->line('displayselectedonly') . '</label></div>';
                $footer = $dis_selected_only . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function niveaunew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            if ($rs->isAuthorized(2006)) {
                $rsMatiere = new RecordSet("Select id, code, description
                                            From dbs_matiere
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $data["dataset_mat"] = $rsMatiere->resultObject;
                $dis_selected_only = '<div class="checkbox" style="float: left;"><label><input type="checkbox" onclick="showCheckedElement(this)">' . $this->lang->line('displayselectedonly') . '</label></div>';
                $footer = $dis_selected_only . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_niveau() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select * from dbs_niveau "
                . "where idInstitution = $idInstitution AND description = ? and "
                . "id != ? ", array($this->input->post("description"), $this->input->post("code")));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
            );
            $data = $rs->getFormdata(array("description", "moyennePassage"));
            $status = $rs->update($data, $where, "dbs_niveau", 19);
            if ($status) {
                $where_for_del = array("idNiveau" => $this->input->post("code"));

                $rs->delete($where_for_del, "dbs_niveau_matiere");
                $ob_matieres = $rs->jsonToArray($this->input->post("matieres"));

                if ($ob_matieres) {
                    $n = sizeof($ob_matieres["rs"]);
                    $data_coef = array(
                        "idNiveau" => $this->input->post("code")
                    );
                    for ($i = 0; $i < $n; $i++) {
                        $obj = $ob_matieres ['rs'][$i];
                        $data_coef["idMatiere"] = $obj->target_code;
                        $data_coef["coefficient"] = $obj->coef;

                        $rs->insert($data_coef, "dbs_niveau_matiere");
                    }
                }
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function savenew_niveau() {
        $rs = new RecordSet();

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select id from dbs_niveau where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $data = $rs->getFormdata(array("description", "moyennePassage"));
            $data ["idInstitution"] = $idInstitution;
            $status = $rs->insert($data, "dbs_niveau", 18);
            if ($status) {
                $data_coef = array(
                    "idNiveau" => $status
                );
                $ob_matieres = $rs->jsonToArray($this->input->post("matieres"));

                if ($ob_matieres) {
                    $n = sizeof($ob_matieres["rs"]);
                    for ($i = 0; $i < $n; $i++) {
                        $obj = $ob_matieres ['rs'][$i];
                        $data_coef["idMatiere"] = $obj->target_code;
                        $data_coef["coefficient"] = $obj->coef;

                        $rs->insert($data_coef, "dbs_niveau_matiere");
                    }
                }
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function delete_niveau() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_niveau", 20);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * parameter BUDGET category
     * 
     */

    public function categorybudgetlist($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(2002)) {
                $rs = new RecordSet("Select * from dbs_budget_category where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/categorybudget_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function categoryBudgetnew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            if ($rs->isAuthorized(2002)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/categorybudget_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function savenew_budgetCateggory() {
        $rs = new RecordSet();

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select * from dbs_budget_category where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $data = array(
                "description" => $this->input->post("description"),
                "type" => $this->input->post("type"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->insert($data, "dbs_budget_category", 27);
            if ($status) {
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function categoryBudgetedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(2002)) {
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["recordID"] = $this->input->post("code");
                $data["description"] = $this->input->post("desc");
                $data["type"] = $this->input->post("type");

                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/categorybudget_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_categoryBudget() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select * from dbs_budget_category "
                . "where idInstitution = $idInstitution AND description = ? and "
                . "id != ? ", array($this->input->post("description"), $this->input->post("code")));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
            );
            $data = $rs->getFormdata(array("description", "type"));
            $status = $rs->update($data, $where, "dbs_budget_category", 28);
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function delete_categoryBudget() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_budget_category", 29);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * activite
     * 
     */

    public function activite_scholaire_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(2008)) {
                    $this->load->helper('functions_helper');
                    $rs = new RecordSet("Select a.*
                                    from dbs_annee_scholaire_activite a
                                    where a.idAnnee = " . $currentYear[0]->id . " AND a.idInstitution = $idInstitution");
                    $data["dataset"] = $rs->resultObject;
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/activite_scholaire_list', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["status"] = "current_year";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function activite_scholaire_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($currentYear) {
            if ($ajax) {
                if ($rs->isAuthorized(2008)) {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                                <button class="btn btn-primary" onclick="confSavenewrecord_activitescholaire(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/activite_scholaire_new', FALSE, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            $data["status"] = "current_year";
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
        }
    }

    public function activite_scholaire_save() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        $data = array(
            "titre" => $this->input->post("titre"),
            "datedebut" => $rs->toDate($this->input->post("datedebut")),
            "datefin" => $rs->toDate($this->input->post("datefin")),
            "montant" => $this->input->post("montant"),
            "memo" => $this->input->post("memo"),
            "idAnnee" => $currentYear[0]->id,
            "createdBy" => element('idUser', $this->session->userdata('logdata')),
            "idInstitution" => $idInstitution
        );

        $res = $rs->insert($data, "dbs_annee_scholaire_activite");

        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function activite_scholaire_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            if ($rs->isAuthorized(2008)) {
                $this->load->helper('functions_helper');

                $rs->sql("SELECT *
                          FROM dbs_annee_scholaire_activite
                          WHERE idInstitution = $idInstitution AND id =" . $rs->escape($this->input->post("target")));

                if ($rs->numberRecord > 0) {
                    $rsPau = $rs->resultObject;
                    $data["rsActivitescholaire"] = $rsPau[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                                <button class="btn btn-primary" onclick="confupdaterecord_activitescholaire(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/activite_scholaire_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function activite_scholaire_update() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "titre" => $this->input->post("titre"),
            "datedebut" => $rs->toDate($this->input->post("datedebut")),
            "datefin" => $rs->toDate($this->input->post("datefin")),
            "montant" => $this->input->post("montant"),
            "memo" => $this->input->post("memo")
        );

        $where = array(
            "id" => $this->input->post("target"),
            "idInstitution" => $idInstitution
        );

        $res = $rs->update($data, $where, "dbs_annee_scholaire_activite");

        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function activite_scholaire_delete() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $where = array(
            "id" => $this->input->post("target"),
            "idInstitution" => $idInstitution
        );

        $res = $rs->delete($where, "dbs_annee_scholaire_activite");

        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * etat budget
     * 
     */

    public function rpt_etat_budget($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(2007)) {
                $rsYear = new RecordSet("Select description as year, id"
                        . "                 From dbs_annee_scholaire Where idInstitution = $idInstitution");
                $data["rsYear"] = $rsYear;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/report/etat_budget', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_etat_budget($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $res = $rs->sql("SELECT c.description, c.type, b.amount ex_estimated_amt,b.amount AS in_estimated_amt,
                          (SELECT SUM(montant) FROM dbs_compte_autre_payment_effectuer p WHERE p.idBudget = b.id) AS ex_actual_amt,
                          (SELECT SUM(montant) FROM dbs_compte_autre_payment_recu pe WHERE pe.idBudget = b.id) AS in_actual_amt
                         FROM dbs_budget_category c, dbs_budget b
                         WHERE c.id = b.idCategory AND b.idInstitution = $idInstitution AND b.idAnnee = ?
                         ORDER BY description, b.amount
                        ", $this->input->post("year"));

        $this->load->helper('functions_helper');

        $total_ex_estimated_amt = 0;
        $total_in_estimated_amt = 0;
        $total_ex_actual_amt = 0;
        $total_in_actual_amt = 0;
        if ($rs->numberRecord > 0) {
            foreach ($res as $row) {
                if ($row->type > 0) {
                    $total_in_estimated_amt += $row->in_estimated_amt;
                    $row->in_estimated_amt = gl_format_number($row->in_estimated_amt);
                    $row->ex_estimated_amt = "-";

                    $total_in_actual_amt += $row->in_actual_amt;
                    $row->in_actual_amt = gl_format_number($row->in_actual_amt);
                    $row->ex_actual_amt = "-";
                } else {
                    $total_ex_estimated_amt += $row->ex_estimated_amt;
                    $row->ex_estimated_amt = gl_format_number($row->in_estimated_amt);
                    $row->in_estimated_amt = "-";

                    $total_ex_actual_amt += $row->ex_actual_amt;
                    $row->ex_actual_amt = gl_format_number($row->ex_actual_amt);
                    $row->in_actual_amt = "-";
                }
            }
        }

        $total_ex_estimated_amt = gl_format_number($total_ex_estimated_amt);
        $total_in_estimated_amt = gl_format_number($total_in_estimated_amt);
        $total_ex_actual_amt = gl_format_number($total_ex_actual_amt);
        $total_in_actual_amt = gl_format_number($total_in_actual_amt);

        if ($export) {
            // $this->helpers->load()
            $this->lang->load("generalite", $this->session->userdata('language'));
            $this->load->library('koriss_report');

            $table = ' <table id="list_budget" data-current-target="" class="table table-hover table-bordered" >
                <thead>
                    <tr>
                        <th rowspan="2" class="ac" style="max-width:30px;">#</th>
                        <th rowspan="2" >' . $this->lang->line('description') . '</th>
                        <th colspan="2" class="ac">' . $this->lang->line('income') . '</th>
                        <th colspan="2" class="ac">' . $this->lang->line('expense') . '</th>
                    </tr>
                    <tr>
                        <th class="ar">' . $this->lang->line('montant_estimer') . '</th>
                        <th class="ar">' . $this->lang->line('montant_actual') . '</th>
                        <th class="ar">' . $this->lang->line('montant_estimer') . '</th>
                        <th class="ar">' . $this->lang->line('montant_actual') . '</th>
                    </tr>
                </thead>';
            if ($res) {
                $table .= "<tbody>";
                $i = 1;
                foreach ($res as $row) {
                    $table .= "<tr><td class='ac'>" . $i++ . "</td><td>" . $row->description . "</td><td class='ar'>" . $row->in_estimated_amt .
                            "</td><td class='ar'>" . $row->in_actual_amt . "</td><td class='ar'>" . $row->ex_estimated_amt . "</td><td class='ar'>" . $row->ex_actual_amt . "</td></tr>";
                }
                $table .= "<tr><td colspan='2' class='ar'>" . $this->lang->line('total') . "</td><td class='ar'>" . $total_in_estimated_amt . "</td><td class='ar'>" . $total_in_actual_amt . "</td>"
                        . "<td class='ar'>" . $total_ex_estimated_amt . "</td><td class='ar'>" . $total_ex_actual_amt . "</td>";
                $table .= "</tbody>";
            }
            $table .= "</table>";
            $title = $this->koriss_report->get_rpt_title($this->lang->line('etatbudget'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>' . $this->lang->line('date') . ': </b>' . date('d/m/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "total_in_estimated_amt" => $total_in_estimated_amt, "total_ex_estimated_amt" => $total_ex_estimated_amt, "total_in_actual_amt" => $total_in_actual_amt, "total_ex_actual_amt" => $total_ex_actual_amt, "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_etat_activite($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        if ($ajax) {
            if ($rs->isAuthorized(2003)) {
                $currentYear = $this->general->get_scholar_year();
                $para = array(($currentYear) ? $currentYear[0]->id : 0, $idInstitution);
                $rsYear = new RecordSet("Select description as year, id"
                        . "                 From dbs_annee_scholaire Where idInstitution = $idInstitution");
                $data["rsYear"] = $rsYear;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/report/etat_activite_scholaire', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_etat_activites($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $res = $rs->sql("SELECT titre, date_format(dateDebut,'%d/%m/%Y') as dateDebut, date_format(dateFin,'%d/%m/%Y') as dateFin, montant
                         FROM dbs_annee_scholaire_activite
                         WHERE idInstitution = $idInstitution AND idAnnee = ?
                        ", $this->input->post("year"));

        $this->load->helper('functions_helper');

        $total = 0;
        if ($rs->numberRecord > 0) {
            foreach ($res as $row) {
                $row->dateDebut = gl_format_date($row->dateDebut);
                $row->dateFin = gl_format_date($row->dateFin);
                $total += $row->montant;
                $row->montant = gl_format_number($row->montant);
            }
        }

        $total = gl_format_number($total);

        if ($export) {
            // $this->helpers->load()
            $this->lang->load("generalite", $this->session->userdata('language'));
            $this->load->library('koriss_report');

            $table = ' <table id="list_budget" data-current-target="" class="table table-hover table-bordered" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th class="al">' . $this->lang->line('description') . '</th>
                        <th class="ac">' . $this->lang->line('datedebut') . '</th>
                        <th class="ac">' . $this->lang->line('datefin') . '</th>
                        <th class="ar">' . $this->lang->line('montant') . '</th>
                    </tr>
                </thead>';
            if ($res) {
                $table .= "<tbody>";
                $i = 1;
                foreach ($res as $row) {
                    $table .= "<tr><td class='ac'>" . $i++ . "</td>"
                            . "<td>" . $row->titre . "</td>" .
                            "</td  class='ac'><td class='ar'>" . $row->dateDebut . "</td>" .
                            "<td class='ac'>" . $row->dateFin . "</td>"
                            . "<td class='ar'>" . $row->montant . "</td></tr>";
                }
                $table .= "<tr><td colspan='4' class='ar'>" . $this->lang->line('total') . "</td><td class='ar'>" . $total . "</td>";
                $table .= "</tbody>";
            }
            $table .= "</table>";


            $title = $this->koriss_report->get_rpt_title($this->lang->line('listeactivitecholaire'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>' . $this->lang->line('date') . ': </b>' . date('d/m/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "total" => $total, "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    //config report
    public function config_report($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        if ($rs->isAuthorized(2011)) {
            $directory = "dbfiles/sys_report/inst_" . $idInstitution;
            $data["rpt_file"] = glob("{$directory}/*");

            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/config_report', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE)));
            }
        }
    }

    public function rpt_setting_upload_file() {
        $type_file = $this->input->post("new_rpt_file_option");
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $folder_path = "dbfiles/sys_report";
        if (!is_writable($folder_path)) {
            print json_encode(array("status" => "fail", "errorCode" => "access_forbidden"));
            exit();
        }

        if (!isset($_FILES["avatar_file"])) {
            print json_encode(array("status" => "fail", "errorCode" => "file_404"));
            exit();
        }
        $folder_path .= "/inst_" . $idInstitution;

        if (!file_exists($folder_path)) {
            mkdir($folder_path);
        }

        $ext = substr(strrchr($_FILES["avatar_file"]["name"], '.'), 1);

        $folder_path .= "/" . $type_file . "_" . date("Y_m_d_his") . "." . $ext;

        @move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $folder_path) or die("Couldn't upload. Check permissions and retry.");

        print json_encode(array("status" => "success"));
    }

    public function preview_rpt() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $hname = $this->input->post("header");
        $header = '';
        if ($hname !== '') {
            $path = 'dbfiles/sys_report/inst_' . $idInstitution . '/' . $hname;
            list($width, $height) = getimagesize($path);
            $header = '<img height="' . $height . 'px" width="100%" src="' . $path . '">';
        }

        $fname = $this->input->post("footer");
        $footer = '';
        if ($fname == 'temp_no_page') {
            $footer = '<div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; ">Page {PAGENO} / {nb}</div>';
        }

        if ($fname !== '' && $fname !== 'temp_no_page') {
            $path = 'dbfiles/sys_report/inst_' . $idInstitution . '/' . $fname;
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
            $path = 'dbfiles/sys_report/inst_' . $idInstitution . '/' . $hname;
            list($width, $height) = getimagesize($path);
            $header = '<img width="100%" src="' . $path . '">';
        }

        $fname = $this->input->post("footer");
        $footer = '';
        if ($fname == 'temp_no_page') {
            $footer = '<div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; ">Page {PAGENO} / {nb}</div>';
        }

        if ($fname !== '' && $fname !== 'temp_no_page') {
            $path = 'dbfiles/sys_report/inst_' . $idInstitution . '/' . $fname;
            list($width, $height) = getimagesize($path);
            $footer = '<img style="padding-top: ' . $height . 'px; " width="100%" height="' . $height . 'px" src="' . $path . '">';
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

        $path = 'dbfiles/sys_report/inst_' . $idInstitution . '/' . $fname;

        if ($fname !== '' && file_exists($path)) {
            unlink($path);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    //end config rpt
}

// end of file