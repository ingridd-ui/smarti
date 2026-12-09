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
        if (!$this->session->userdata('admin_session')) {
            if ($this->input->is_ajax_request()) {
                show_error("Session Expired", 401);
                exit();
            } else {
                redirect(base_url());
                exit();
            }
        }
        $this->load->model('recordSet');
        $this->load->helper('functions_helper');
        $this->idInstitution = $this->session->userdata('idInstitution');
    }

    public function validateDescription() {
        $rs = new RecordSet();
        $target = $this->input->post("target");
        $value = $this->input->post("value");
        $idInstitution = $this->idInstitution;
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
            case md5("sue"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_sous_unite_enseignement  
                            WHERE libelle = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_sous_unite_enseignement  
                            WHERE libelle = ? AND idInstitution = $idInstitution ";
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

    /// 
    // frais scolaire

    public function config_frais_tranche($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        $data['dataset'] = $rs->sql("Select *, date_format(dateDebut, '%d/%m/%Y') as dateDebut, date_format(dateFin, '%d/%m/%Y') as dateFin from dbs_frais_periode_tranche");
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_tranche', $data, TRUE)));
        }
    }

    public function config_frais_tranche_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $res = $rs->sql("Select *, date_format(dateDebut, '%d/%m/%Y') as dateDebut, date_format(dateFin, '%d/%m/%Y') as dateFin from dbs_frais_periode_tranche where id = ? ", $this->input->post("id"));
            if ($res) {
                $data['tranche'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="tranche_conf_update()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_tranche_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function config_frais_tranche_new($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="tranche_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_tranche_new', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function config_frais_tranche_save() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "dateDebut" => $rs->toDate($this->input->post("dd")),
            "dateFin" => $rs->toDate($this->input->post("df"))
        );
        $status = $rs->insert($data, "dbs_frais_periode_tranche");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function config_frais_tranche_update() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "dateDebut" => $rs->toDate($this->input->post("dd")),
            "dateFin" => $rs->toDate($this->input->post("df"))
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_frais_periode_tranche');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function config_frais_scolaire_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        $data['dstype_charge'] = $rs->sql("Select * from dbs_finance_etudiant_charge_type where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
        $data['dataset'] = $rs->sql('Select f.description as filiere, n.description as niveau, t.libelle as type, montant, prixModule '
                . 'from dbs_frais_classe fc, dbs_type_inscription t, dbs_filiere f, dbs_niveau n '
                . 'where fc.idFiliere = f.id and fc.idNiveau = n.id and fc.idType = t.id and f.idInstitution = ? ORDER BY t.libelle, f.description ', $this->idInstitution);
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_scolaire_list', $data, TRUE)));
        }
    }

    public function config_frais_scolaire($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;
        $data["rstranche"] = new RecordSet("Select *, date_format(dateDebut, '%d/%m/%Y') as dateDebut, date_format(dateFin, '%d/%m/%Y') as dateFin from dbs_frais_periode_tranche");
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
        $data["rstypeinsription"] = new RecordSet("Select id, concat(code, ': ', libelle) as libelle
                                                From dbs_type_inscription
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by libelle", $idInstitution);
        $data["rstypecharge"] = new RecordSet("Select id, libelle
                                                From dbs_finance_etudiant_charge_type
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by libelle", $idInstitution);
        $rs = new RecordSet();
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_scolaire', $data, TRUE)));
        }
    }

    public function config_frais_scolaire_load() {
        $rs = new RecordSet();
        $res = $rs->sql('Select id, montant, prixModule from dbs_frais_classe where idFiliere = ? and idNiveau = ? and idType = ? ', array($this->input->post('filiere'), $this->input->post('niveau'), $this->input->post('type')));
        $charge = false;
        $frais = false;
        if ($res) {
            $frais = $res[0];
            $charge = $rs->sql('Select cc.idCharge, ct.libelle, montant, isDispatchable from dbs_frais_classe_charge cc, dbs_finance_etudiant_charge_type ct '
                    . 'Where cc.idCharge = ct.id and cc.idFraisclasse = ?', $frais->id);

            $tranche = $rs->sql('Select idTranche,libelle, montant, montantCumul from dbs_frais_classe_tranche ct, dbs_frais_periode_tranche t '
                    . 'Where t.id = ct.idTranche and ct.idFraisclasse = ?', $frais->id);
            print json_encode(array("status" => "success", "prixModule" => $frais->prixModule, 'montant' => $frais->montant, 'charge' => $charge, 'tranche' => $tranche));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function config_frais_scolaire_trans($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $this->idInstitution = $this->idInstitution;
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
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="config_frais_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/config_frais_scolaire_trans', $data, TRUE), "footer" => $footer));
        }
    }

    public function config_frais_scolaire_save() {
        $rs = new RecordSet();
        $filiere = $this->input->post("filiere");
        $niveau = $this->input->post("niveau");
        $type = $this->input->post("type_inscription");
        $frais_total = $rs->toNumeric($this->input->post("frais_total"));
        $mntreprisemod = $rs->toNumeric($this->input->post("mntreprisemod"));
        $cumul_dispatche = $rs->toNumeric($this->input->post("cumul_dispatche"));
        $charge = $this->input->post("charge");
        $charge_mnt = $this->input->post("montant");
        $isDispatchable = $this->input->post("isDispatchable");
        $res = $rs->sql('Select * from dbs_frais_classe where idFiliere = ? and idNiveau = ? and idType = ?', array($filiere, $niveau, $type));
        $data = array(
            'idFiliere' => $filiere,
            'idNiveau' => $niveau,
            'idType' => $type,
            'prixModule' => $mntreprisemod,
            'montantTranche' => $cumul_dispatche,
            'montant' => $frais_total
        );
        $id = 0;
        if ($res) {
            $rs->delete(array('idFraisclasse' => $res[0]->id), 'dbs_frais_classe_tranche');
            $rs->delete(array('idFraisclasse' => $res[0]->id), 'dbs_frais_classe_charge');
            $rs->update($data, array('id' => $res[0]->id), 'dbs_frais_classe');
            $id = $res[0]->id;
        } else {
            $id = $rs->insert($data, "dbs_frais_classe");
        }
        $n = sizeof($charge);
        for ($i = 0; $i < $n; $i++) {
            $rs->insert(array(
                'idFraisclasse' => $id,
                'idCharge' => $charge[$i],
                'montant' => $rs->toNumeric($charge_mnt[$i]),
                'isDispatchable' => $isDispatchable[$i]
                    ), "dbs_frais_classe_charge");
        }

        $tr_montant = $this->input->post("tr_montant");
        $tr_montantCumul = $this->input->post("tr_montantCumul");
        $tranche = $this->input->post("tranche");
        $n = sizeof($tranche);
        for ($i = 0; $i < $n; $i++) {
            $data = array(
                "idFraisclasse" => $id,
                "idTranche" => $tranche[$i],
                "montant" => $rs->toNumeric($tr_montant[$i]),
                "montantCumul" => $rs->toNumeric($tr_montantCumul[$i])
            );
            $rs->insert($data, 'dbs_frais_classe_tranche');
        }

        print json_encode(array("status" => "success"));
    }

    public function config_frais_scolaire_tranche_remove_row() {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post("id")), 'dbs_frais_classe_tranche');
        print json_encode(array("status" => "success"));
    }

    //tire de diplome

    public function titre_diplome($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_titre_diplome where idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome', $data, TRUE)));
        }
    }

    public function titre_diplome_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;
        if ($ajax) {
            $res = $rs->sql('Select * from dbs_titre_diplome where id = ?', $this->input->post("id"));
            $data['diplome'] = $res[0];
            $data['lst_niveau'] = $rs->sql('Select n.description, n.id from dbs_titre_diplome_niveau nm, dbs_niveau n where nm.idNiveau = n.id  and nm.idTitre = ?', $this->input->post("id"));
            $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
            $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
            $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 And idInstitution = ? and idNiveau = ? and idFiliere = ? 
                                                ", array($idInstitution, $res[0]->idNiveau, $res[0]->idFiliere));
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button type="button" class="btn btn-primary" onclick="conf_update_diplome()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome_edit', $data, TRUE), "footer" => $footer));
        }
    }

    public function titre_diplome_new($ajax = FALSE) {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
            $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="diplome_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function titre_diplome_save() {
        $rs = new RecordSet();
        $data = array(
            'code' => $this->input->post("code"),
            'libelle' => $this->input->post("libelle"),
            'idFiliere' => $this->input->post("filiere"),
            'idNiveau' => $this->input->post("dernier_niveau"),
            'pourcentageStage' => $this->input->post("stage"),
            'idInstitution' => $this->idInstitution
        );
        if ($this->input->post("specialite") > 0) {
            $data['idSpecialite'] = $this->input->post("specialite");
        }
        if (isset($_FILES["specimen"]) && $_FILES["specimen"]["error"] == 0) {
            $allowed_spec = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf');
            $ext = smarti_validate_upload_ext($_FILES["specimen"]["name"], $allowed_spec);
            if ($ext === FALSE) {
                print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
                return;
            }
            $output_dir = "dbfiles/diplome/";
            $data['specimen'] = 'spec_' . (date('Ymdhis')) . '.' . $ext;
            move_uploaded_file($_FILES["specimen"]["tmp_name"], $output_dir . $data['specimen']);
        }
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
            'code' => $this->input->post("code"),
            'libelle' => $this->input->post("libelle"),
            'idNiveau' => $this->input->post("dernier_niveau"),
            'idFiliere' => $this->input->post("filiere"),
            'idSpecialite' => $this->input->post("specialite"),
            'pourcentageStage' => $this->input->post("stage"),
        );
        if (isset($_FILES["specimen"]) && $_FILES["specimen"]["error"] == 0) {
            $allowed_spec = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf');
            $ext = smarti_validate_upload_ext($_FILES["specimen"]["name"], $allowed_spec);
            if ($ext === FALSE) {
                print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
                return;
            }
            $output_dir = "dbfiles/diplome/";
            smarti_safe_unlink($output_dir, $this->input->post("old_specimen"));
            $data['specimen'] = 'spec_' . (date('Ymdhis')) . '.' . $ext;
            move_uploaded_file($_FILES["specimen"]["tmp_name"], $output_dir . $data['specimen']);
        }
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

    public function titre_diplome_setting($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $res = $rs->sql('Select id, code, libelle from dbs_titre_diplome where id = ? ', $this->input->post("id"));
            $data['diplome'] = $res[0];
            $data['diplome_ligne'] = $rs->sql('Select * from dbs_titre_diplome_ligne where idTitre = ? ', $res[0]->id);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome_setting', $data, TRUE)));
        }
    }

    public function titre_diplome_setting_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data['idTitre'] = $this->input->post("idTitre");
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_titre_diplome()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome_setting_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function titre_diplome_setting_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $res = $rs->sql('Select * from dbs_titre_diplome_ligne where id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data['diplome'] = $res[0];
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_upd_titre_diplome()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/titre_diplome_setting_edit', $data, TRUE), "footer" => $footer));
        }
    }

    public function titre_diplome_setting_delete($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $res = $rs->sql('Select * from dbs_diplome_static_field_value where 	idLigne = ? ', $this->input->post("id"));
        if ($res) {
            print json_encode(array("status" => "fail"));
        } else {
            $rs->delete(array('id' => $this->input->post("id")), 'dbs_titre_diplome_ligne');
            print json_encode(array("status" => "success"));
        }
    }

    public function titre_diplome_setting_save() {
        $rs = new RecordSet();
        $data = array(
            "idTitre" => $this->input->post("idTitre"),
            "isFrombd" => $this->input->post("isFrombd"),
            "css" => $this->input->post("css"),
        );
        if ($this->input->post("isFrombd") > 0) {
            $data['fieldName'] = $this->input->post("fieldName");
        } else {
            $data['fieldName'] = $this->input->post("libelle");
        }
        $status = $rs->insert($data, "dbs_titre_diplome_ligne");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function titre_diplome_setting_upd() {
        $rs = new RecordSet();
        $data = array(
            "css" => $this->input->post("css"),
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_titre_diplome_ligne");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * parameter emplacement start
     * 
     */

    public function emplacement($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_emplacement where idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/emplacement_liste', $data, TRUE)));
        }
    }

    public function emplacement_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $res = $rs->sql('Select * from dbs_emplacement where id = ?', $this->input->post("id"));
            $data['record'] = $res[0];
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button type="button" class="btn btn-primary" onclick="conf_update_emplacement()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/emplacement_trans', $data, TRUE), "footer" => $footer));
        }
    }

    public function emplacement_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_emplacement()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/emplacement_trans', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function emplacement_update() {
        $rs = new RecordSet();
        $rs->sql("Select * from dbs_emplacement where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), $this->idInstitution));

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
        $rs->sql("Select id from dbs_emplacement where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), $this->idInstitution));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                "idInstitution" => $this->idInstitution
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
            $rs = new RecordSet('Select ue.*, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe '
                    . 'from ((dbs_unite_enseignement ue left outer join dbs_filiere f on f.id = ue.filiereUe) left outer join dbs_niveau n on n.id = ue.niveauUe) left outer join dbs_filiere_specialite s on s.id =ue.specialiteUe  '
                    . 'where ue.isDeleted = 0 and ue.idInstitution = ? order by ue.filiereUe, ue.niveauUe, ue.specialiteUe ', $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ue_list', $data, TRUE)));
        }
    }

    public function ue_get_all() {
        $para = array($this->idInstitution);
        $and ='';
        if($this->input->post("filiere") > 0){
            $para[] = $this->input->post("filiere");
            $and .=' and filiereUe = ? ';
        }
        if($this->input->post("niveau") > 0){
            $para[] = $this->input->post("niveau");
            $and .=' and niveauUe = ? ';
        }
        if($this->input->post("specialite") > 0){
            $para[] = $this->input->post("specialite");
            $and .=' and specialiteUe = ? ';
        }
        $rs = new RecordSet("Select * from dbs_unite_enseignement where isDeleted = 0 and idInstitution = ? ".$and, $para);
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function ue_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            $idInstitution = $this->idInstitution;
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
            );
            $res = $rs->sql("Select * from dbs_unite_enseignement where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
            if ($res) {
                $data['ue'] = $res[0];
                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
                $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 And idInstitution = ? and idNiveau = ? and idFiliere = ? 
                                                ", array($idInstitution, $res[0]->niveauUe, $res[0]->filiereUe));
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="ue_conf_update()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ue_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ue_new($ajax = FALSE) {
        $rs = new RecordSet();
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="ue_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ue_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function ue_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "filiereUe" => $this->input->post("filiere"),
            "niveauUe" => $this->input->post("niveau"),
            "specialiteUe" => $this->input->post("specialite"),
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
            "filiereUe" => $this->input->post("filiere"),
            "niveauUe" => $this->input->post("niveau"),
            "specialiteUe" => $this->input->post("specialite"),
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
            "idInstitution" => $this->idInstitution
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_unite_enseignement");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function sue_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_sous_unite_enseignement where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/sue_list', $data, TRUE)));
        }
    }

    public function sue_get_all() {
        $and = '';
        $para = array($this->idInstitution);
        if ($this->input->post("ue") > 0) {
            $and = ' and idUe = ?';
            $para[] = $this->input->post("ue");
        }
        $rs = new RecordSet("Select id, concat(code,': ',libelle) as libelle from dbs_sous_unite_enseignement where isDeleted = 0 and idInstitution = ? " . $and, $para);
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function sue_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsue"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                From dbs_unite_enseignement
                                                Where idInstitution = ?", $this->idInstitution);
        if ($ajax) {
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
            );
            $res = $rs->sql("Select * from dbs_sous_unite_enseignement where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
            if ($res) {
                $data['sue'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="trsue">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="sue_conf_update()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/sue_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="trsue">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function sue_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data['ue'] = $this->input->post("ue");
        $data["rsue"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                From dbs_unite_enseignement
                                                Where idInstitution = ?", $this->idInstitution);
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="trsue">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="sue_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/sue_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function sue_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "libelle" => $this->input->post("description"),
            "code" => $this->input->post("code"),
            "idUe" => $this->input->post("ue"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_sous_unite_enseignement");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function sue_update() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("description"),
            "idUe" => $this->input->post("ue")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_sous_unite_enseignement');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function sue_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => $this->idInstitution
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_sous_unite_enseignement");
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

    public function configuration_base($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $data["dataset"] = $rs->sql("Select * from dbs_mention");
            $data["dsClasse"] = $rs->sql('Select c.id, c.code, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe from (dbs_filiere_classe c, dbs_filiere f, dbs_niveau n) '
                    . 'left outer join dbs_filiere_specialite s on s.id = c.idSpecialite '
                    . 'Where c.idNiveau = n.id and c.idFiliere = f.id ');
            $data['dsTypecharge'] = $rs->sql("Select * from dbs_finance_etudiant_charge_type where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data['dsFrais'] = $rs->sql('Select f.description as filiere, n.description as niveau, t.libelle as type, montant, prixModule '
                    . 'from dbs_frais_classe fc, dbs_type_inscription t, dbs_filiere f, dbs_niveau n '
                    . 'where fc.idFiliere = f.id and fc.idNiveau = n.id and fc.idType = t.id and f.idInstitution = ? ORDER BY t.libelle, f.description ', $this->idInstitution);
            $data["dsPeriode"] = $rs->sql("Select p.*, n.description as niveau from dbs_periode p left outer join dbs_niveau n ON n.id=p.idNiveau where p.idInstitution = ?", $this->idInstitution);
            $data["dsDiplome"] = $rs->sql("Select * from dbs_titre_diplome where idInstitution = ?", $this->idInstitution);
            $data["dsUfr"] = $rs->sql("Select * from dbs_ufr where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dsFiliere"] = $rs->sql("Select * from dbs_filiere where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dsNiveau"] = $rs->sql("Select * from dbs_niveau where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dsSpecialite"] = $rs->sql("Select * from dbs_filiere_specialite where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dsOptioninscription"] = $rs->sql("Select * from dbs_type_inscription where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/configuration_base', $data, TRUE)));
        }
    }

    /*
     * parameter  filiere 
     * 
     */

    public function filiere_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_filiere where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/filiere_list', $data, TRUE)));
        }
    }

    public function filiere_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsufr"] = new RecordSet("Select id, concat(code, ': ',libelle) as description 
                                                        From dbs_ufr
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
        if ($ajax) {
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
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
        }
    }

    public function filiere_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $data["rsufr"] = new RecordSet("Select id, concat(code, ': ',libelle) as description 
                                                        From dbs_ufr
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="filiere_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/filiere_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function filiere_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "code" => $this->input->post("code"),
            "description" => $this->input->post("description"),
            "idUfr" => $this->input->post("ufr"),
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
            "description" => $this->input->post("description"),
            "idUfr" => $this->input->post("ufr")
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
            "idInstitution" => $this->idInstitution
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
            $rs = new RecordSet("Select p.*, n.description as niveau from dbs_periode p left outer join dbs_niveau n ON n.id=p.idNiveau where p.idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/periode_list', $data, TRUE)));
        }
    }

    public function periode_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsNiveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        if ($ajax) {
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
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
        }
    }

    public function periode_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsNiveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="periode_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/periode_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function periode_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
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
     * start specialite 
     */

    public function get_lst_specialite() {
        $rs = new RecordSet("Select id, concat(code, ': ',libelle) as libelle, code from dbs_filiere_specialite where isDeleted = 0 and idInstitution = ? and idNiveau = ? and idFiliere = ? ", array($this->idInstitution, $this->input->post("niveau"), $this->input->post("filiere")));
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function specialite($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_filiere_specialite where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/specialite_list', $data, TRUE)));
        }
    }

    public function specialite_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ',description) as description 
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
        if ($ajax) {
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
            );
            $res = $rs->sql("Select * from dbs_filiere_specialite where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
            if ($res) {
                $data['specialite'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="specialite_conf_update()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/specialite_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function specialite_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ',description) as description 
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="specialite_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/specialite_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function specialite_save() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("description"),
            "idNiveau" => $this->input->post("niveau"),
            "idFiliere" => $this->input->post("filiere"),
            "idInstitution" => $this->idInstitution
        );
        $status = $rs->insert($data, "dbs_filiere_specialite");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function specialite_update() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("description"),
            "idNiveau" => $this->input->post("niveau"),
            "idFiliere" => $this->input->post("filiere")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_filiere_specialite');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function specialite_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => $this->idInstitution
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_filiere_specialite");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * end specialite
     */

    /*
     * start classe 
     */

    public function get_lst_classe() {
        $rs = new RecordSet("Select id, concat(code, ': ',libelle) as libelle from dbs_filiere_classe where isDeleted = 0 and idInstitution = ? and idNiveau = ? and idFiliere = ? ", array($this->idInstitution, $this->input->post("niveau"), $this->input->post("filiere")));
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function classe($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_filiere_classe where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/classe_list', $data, TRUE)));
        }
    }

    public function classe_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $res = $rs->sql('Select * from dbs_filiere_classe where id = ? ', $this->input->post("id"));
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ',description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
        $data["rsfomule"] = new RecordSet("Select libelle as id, libelle From dbs_sys_master_code where master ='fomuleMoyenne'");
        $data["rsmdlpv"] = new RecordSet("Select libelle as id, libelle From dbs_sys_master_code where master ='modelPV'");
        $data["rsmdlbul"] = new RecordSet("Select libelle as id, libelle From dbs_sys_master_code where master ='modelBulletin'");
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ',description) as description From dbs_filiere  Where isDeleted = 0 And idInstitution = ?  Order by description", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle From dbs_filiere_specialite Where isDeleted = 0 And idNiveau = ? and idFiliere = ?  Order by libelle", array($res[0]->idNiveau, $res[0]->idFiliere));
        if ($ajax) {
            $data['classe'] = $res[0];
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="classe_conf_update()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/classe_edit', $data, TRUE), "footer" => $footer));
        }
    }

    public function classe_new($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select fomuleMoyenne, modelBulletin, modelPV from dbs_institution where id = ?', $this->idInstitution);
        $data['institution'] = $res[0];
        $this->lang->load("generalite", $this->session->userdata('language'));
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ',description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
        $data["rsfomule"] = new RecordSet("Select libelle as id, libelle From dbs_sys_master_code where master ='fomuleMoyenne'");
        $data["rsmdlpv"] = new RecordSet("Select libelle as id, libelle From dbs_sys_master_code where master ='modelPV'");
        $data["rsmdlbul"] = new RecordSet("Select libelle as id, libelle From dbs_sys_master_code where master ='modelBulletin'");
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ',description) as description From dbs_filiere  Where isDeleted = 0 And idInstitution = ?  Order by description", $this->idInstitution);
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="classe_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/classe_new', $data, TRUE), "footer" => $footer));
        }
    }

    public function classe_save() {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_filiere_classe where code = ? or (idNiveau = ? and idFiliere = ? and idSpecialite = ?) ',
                array($this->input->post("code"), $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("specialite")));
        if ($res) {
            print json_encode(array("status" => "existe"));
        } else {
            $data = array(
                "code" => $this->input->post("code"),
                "idNiveau" => $this->input->post("niveau"),
                "idFiliere" => $this->input->post("filiere"),
                "pv" => $this->input->post("mdlpv"),
                "bulletin" => $this->input->post("mdlbul"),
                "formule" => $this->input->post("formule"),
            );
            if ($this->input->post("specialite") > 0) {
                $data['idSpecialite'] = $this->input->post("specialite");
            }
            $status = $rs->insert($data, "dbs_filiere_classe");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function classe_update() {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_filiere_classe where id != ? and (code = ? or (idNiveau = ? and idFiliere = ? and idSpecialite = ?)) ',
                array($this->input->post("id"), $this->input->post("code"), $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("specialite")));
        if ($res) {
            print json_encode(array("status" => "existe"));
        } else {
            $data = array(
                "code" => $this->input->post("code"),
                "idNiveau" => $this->input->post("niveau"),
                "idSpecialite" => 0,
                "idFiliere" => $this->input->post("filiere"),
                "pv" => $this->input->post("mdlpv"),
                "bulletin" => $this->input->post("mdlbul"),
                "formule" => $this->input->post("formule"),
            );
            if ($this->input->post("specialite") > 0) {
                $data['idSpecialite'] = $this->input->post("specialite");
            }
            $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_filiere_classe");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function classe_delete() {
        $rs = new RecordSet();
        $result = $rs->delete(array('id' => $this->input->post("id")), 'dbs_filiere_classe');
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * end classe
     */

    /*
     * start type_charge 
     */

    public function type_charge($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_finance_etudiant_charge_type where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/type_charge_list', $data, TRUE)));
        }
    }

    public function type_charge_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
            );
            $res = $rs->sql("Select * from dbs_finance_etudiant_charge_type where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
            if ($res) {
                $data['type_charge'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="type_charge_conf_update()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/type_charge_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_charge_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="type_charge_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/type_charge_new', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function type_charge_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "numOrdre" => $this->input->post("numOrdre"),
            "libelle" => $this->input->post("description"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_finance_etudiant_charge_type");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function type_charge_update() {
        $rs = new RecordSet();
        $data = array(
            "numOrdre" => $this->input->post("numOrdre"),
            "libelle" => $this->input->post("description")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_finance_etudiant_charge_type');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function type_charge_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => $this->idInstitution
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_finance_etudiant_charge_type");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * end type_charge
     */

    /*
     * start type_inscription 
     */

    public function type_inscription($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_type_inscription where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/type_inscription_list', $data, TRUE)));
        }
    }

    public function type_inscription_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
            );
            $res = $rs->sql("Select * from dbs_type_inscription where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
            if ($res) {
                $data['type_inscription'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="type_inscription_conf_update()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/type_inscription_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_inscription_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="type_inscription_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/type_inscription_new', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function type_inscription_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("description"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_type_inscription");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function type_inscription_update() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("description")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_type_inscription');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function type_inscription_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => $this->idInstitution
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_type_inscription");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * end type_inscription
     */

    /*
     * start ufr 
     */

    public function ufr_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_ufr where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ufr_list', $data, TRUE)));
        }
    }

    public function ufr_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            $idInstitution = $this->idInstitution;
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
            );
            $res = $rs->sql("Select * from dbs_ufr where isDeleted = 0 and id = ? and idInstitution = ? ", $para);
            if ($res) {
                $data['ufr'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="ufr_conf_update()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ufr_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ufr_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="ufr_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/ufr_new', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function ufr_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("description"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_ufr");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function ufr_update() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("description")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_ufr');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function ufr_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => $this->idInstitution
        );
        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_ufr");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * end ufr
     */

    /*
     * start niveau 
     */

    public function niveau_list($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_niveau where isDeleted = 0 and idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_list', $data, TRUE)));
        }
    }

    public function niveau_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            $idInstitution = $this->idInstitution;
            $para = array(
                $this->input->post("id"),
                $this->idInstitution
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
        }
    }

    public function niveau_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="niveau_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_new', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function niveau_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "code" => $this->input->post("code"),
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
            "code" => $this->input->post("code"),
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
            "idInstitution" => $this->idInstitution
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
                $idInstitution = $this->idInstitution;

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
                    $idIns = $this->idInstitution;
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
                    $data["status"] = "current_year";
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
                }
            }
        }
    }

    public function budget_setting($ajax) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        if ($ajax) {
            if ($currentYear) {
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
        }
    }

    public function update_budget_setting() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("year"),
            "idInstitution" => $this->idInstitution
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
        $idInstitution = $this->idInstitution;

        if ($ajax) {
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
        }
    }

    public function savenew_budget() {
        $rs = new RecordSet();
        $dataInsertB = array(
            "idCategory" => $this->input->post("idCategory"),
            "amount" => $this->input->post("amount"),
            "idAnnee" => $this->input->post("targetyear"),
            "idInstitution" => $this->idInstitution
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
        $idInstitution = $this->idInstitution;
        $this->load->helper("functions");
        if ($ajax) {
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
        }
    }

    public function update_budget() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("targetcode"),
            "idInstitution" => $this->idInstitution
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
        $rs->update(array('status' => 3), array('status' => 1), "dbs_annee_scholaire");
        $status = $rs->update(array('status' => $this->input->post("statut")), array("id" => $this->input->post("id")), "dbs_annee_scholaire");
        if ($status) {
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $this->session->set_userdata('idAnnee', $currentYear[0]->id);
                $this->session->set_userdata('libAnnee', $currentYear[0]->description);
            }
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
        $data["dataset"] = $rs->sql("Select * from dbs_annee_scholaire where idInstitution = ?", array($this->idInstitution));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/anneescholaire_list', $data, TRUE)));
        }
    }

    public function annee_scholaire_periode_statut($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $this->load->helper("functions");
        $idIns = $this->idInstitution;
        $rs = new RecordSet();
        $data["rsperiode"] = new RecordSet("Select p.id, p.description, n.description as niveau
                                                        From dbs_periode p, dbs_niveau n
                                                        Where n.id = p.idNiveau and p.idInstitution = ?  order by n.id, p.id ", $idIns);
        if ($ajax) {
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
                    $data["libelle"] = $row->description;
                }
                $data["periode"] = $rs->sql("Select ap.*, p.idNiveau, p.description, n.description as niveau from dbs_annee_scholaire_periode ap, dbs_periode p,  dbs_niveau n
                                                 Where n.id = p.idNiveau and ap.idPeriode = p.id and  ap.idInstitution = ? And idAnnee = ?
                                                 Order By n.id, p.id ", array($idIns, $targetCode));

                $data["budget"] = $rs->sql("Select b.*, c.description, c.type 
                                                from dbs_budget b, dbs_budget_category c 
                                                 Where b.idCategory = c.id AND b.idInstitution = ? And idAnnee = ?
                                                Order by c.description", array($idIns, $targetCode));
            }

            $rs->sql("Select id, description, type from dbs_budget_category where isDeleted = 0 AND idInstitution = ?", array($this->idInstitution));
            $data["rsbudgetCategoryList"] = $rs;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/annee_scholaire_periode_statut', $data, TRUE)));
        }
    }

    public function annee_scholaire_edit($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idIns = $this->idInstitution;
        $rs = new RecordSet();
        $res = $rs->sql('Select id, date_format(datedebut, "%d/%m/%Y") as datedebut, date_format(datefin, "%d/%m/%Y") as datefin, description  from dbs_annee_scholaire where id = ? ', $this->input->post("id"));
        $data['annee'] = $res[0];
        $data["yearcheckstatus"] = "noneyearfound";
        $data["periode"] = $rs->sql("Select p.id as pid,  p.description as periode, ap.id, date_format(datedebut, '%d/%m/%Y') as datedebut, date_format(datefin, '%d/%m/%Y') as datefin
                                                        From dbs_periode p  left outer join dbs_annee_scholaire_periode ap on ap.idPeriode = p.id and ap.idAnnee = ? 
                                                        Where p.idInstitution = ? ", array($this->input->post("id"), $idIns));
        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button><button onclick="conf_update_annee()" class="btn btn-primary" type="button">' . $this->lang->line('save') . '</button>';
            $data["rsbudgetCategoryList"] = $rs;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/annee_scholaire_edit', $data, TRUE), "footer" => $footer));
        }
    }

    public function annee_scholaire_new($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idIns = $this->idInstitution;
        $rs = new RecordSet();
        $data["yearcheckstatus"] = "noneyearfound";
//        $this->load->model('sys/license_model');
//        $ar = $this->license_model->get_license_item_status("noYear");
        $data["periode"] = $rs->sql("Select p.id, concat(n.description, '<b> -> ', p.description,'</b>') as description
                                                        From dbs_periode p, dbs_niveau n
                                                        Where n.id=p.idNiveau and p.idInstitution = ? ", $idIns);
        if ($ajax) {
//            if ($ar && $ar['actual_value'] < $ar['license_value'] || $ar['license_value'] == 99) {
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
//                        $rs->sql("Select id, description, type from dbs_budget_category where isDeleted = 0 AND idInstitution = ?", array($this->idInstitution));
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button><button onclick="conf_save_annee()" class="btn btn-primary" type="button">' . $this->lang->line('save') . '</button>';
            $data["rsbudgetCategoryList"] = $rs;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/anneescholaire_new', $data, TRUE), "footer" => $footer));
//                    } else {
//                        $data["errorCode"] = "newYearNext";
//                        $data["number"] = $ar['license_value'];
//                        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/systeme/license_limited', $data, TRUE)));
//                    }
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
        //$rs->query('Update dbs_annee_scholaire_periode set status = 3 where idAnnee = ? and idPeriode in (select id from dbs_periode where idNiveau = ?) ', array($this->input->post("annee"), $this->input->post("niveau")));
        $res = $rs->update(array('status' => $this->input->post("statut")), array('id' => $this->input->post("id")), "dbs_annee_scholaire_periode");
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
        $idInstitution = $this->idInstitution;
        $createdBy = $this->session->userdata('idUser');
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
            $dd = $this->input->post('periode_dd');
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
            $sql = 'Insert into dbs_matiere_affectation (idMatiere, idPeriode, idAnnee) '
                    . 'Select id as idMatiere, idPeriode, ' . $id . ' as idAnnee from dbs_matiere where idInstitution = ?';
            $rs->query($sql, array($idInstitution));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_year() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $createdBy = $this->session->userdata('idUser');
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
            $dd = $this->input->post('periode_dd');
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
                if ($annee_periode[$i] > 0) {
                    $rs->update($data, array('id' => $annee_periode[$i]), 'dbs_annee_scholaire_periode');
                } else {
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
        $idIns = $this->idInstitution;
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $res = $rs->sql('Select maquetteEnseignement from dbs_institution where id = ?', $this->idInstitution);
            $data['config'] = $res[0];
            $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
            $data["rsperiode"] = new RecordSet("Select id, description, idNiveau
                                                        From dbs_periode
                                                        Where idInstitution = ? ", $this->idInstitution);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/matiere_list', $data, TRUE)));
        }
    }

    public function matiere_affectation($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                $res = $rs->sql('Select maquetteEnseignement from dbs_institution where id = ?', $this->idInstitution);
                $data['config'] = $res[0];
                $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
                $data["rsperiode"] = new RecordSet("Select id, description, idNiveau
                                                        From dbs_periode
                                                        Where idInstitution = ? ", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/matiere_affectation', $data, TRUE)));
            } else {
                $data["status"] = "current_year";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function matiere_affectation_save() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $filiere = $this->input->post("filiere");
        $niveau = $this->input->post("niveau");
        $matiere_affecter = $this->input->post("matiere_affecter");
        $periode_affecter = $this->input->post("periode_affecter");
        $n = sizeof($periode_affecter);
        $and = '';
        $para = array($annee, $filiere, $niveau);
        if ($this->input->post("specialite") > 0) {
            $and = ' and idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        $rs->query('Delete from dbs_matiere_affectation where idAnnee = ? and idMatiere in (Select id from dbs_matiere where idFiliere = ? AND idNiveau = ? ' . $and . ') ', $para);
        for ($i = 0; $i < $n; $i++) {
            $rs->insert(array('idAnnee' => $annee, 'idMatiere' => $matiere_affecter[$i], 'idPeriode' => $periode_affecter[$i]), 'dbs_matiere_affectation');
        }
        print json_encode(array("status" => "success"));
    }

    public function matiere_affectation_globale() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $rs->query('Delete from dbs_matiere_affectation where idAnnee = ?  ', $annee);
        $sql = 'Insert into dbs_matiere_affectation (idMatiere, idPeriode, idAnnee) '
                . 'Select id as idMatiere, idPeriode, ' . $annee . ' as idAnnee from dbs_matiere where idInstitution = ?';
        $rs->query($sql, array($this->idInstitution));
        print json_encode(array("status" => "success"));
    }

    public function matiere_get_list_by_etudiant() {
        $rs = new RecordSet();
        $res = $rs->sql('Select DISTINCT m.id, m.code, concat(m.code, ": ",m.description) as description, m.coefficient, m.vh '
                . 'from dbs_matiere m, dbs_etudiant_matiere em where em.idMatiere = m.id and em.idEtudiant = ? and em.idAnnee = ? ', array($this->input->post("etudiant"), $this->input->post("annee")));
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function matiere_get_list_bypara_prix() {
        $rs = new RecordSet();
        $and = '';
        $para = array($this->input->post("type"), $this->input->post("annee"), $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("specialite"));
        if ($this->input->post("periode")) {
            $and .= ' and idPeriode = ? ';
            $para[] = $this->input->post("periode");
        }
        $res = $rs->sql('Select DISTINCT m.id, m.code, concat(m.code, ": ",m.description) as description, m.coefficient, m.vh, fc.prixModule, u.description as ue '
                . 'from ((dbs_matiere m, dbs_matiere_affectation ma) left outer join dbs_unite_enseignement u  on u.id = m.idUe ) left outer join dbs_frais_classe fc on fc.idNiveau = m.idNiveau and fc.idFiliere = m.idFiliere and fc.idType = ?  '
                . 'where ma.idMatiere = m.id and ma.idAnnee = ? and m.idNiveau = ? and m.idFiliere = ? and m.idSpecialite = ? ' . $and . ' ORDER BY m.description ', $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function matiere_get_list_bypara() {
        $rs = new RecordSet();
        $and = '';
        $para = array($this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("specialite"));
        if ($this->input->post("periode")) {
            $and .= ' and idPeriode = ? ';
            $para[] = $this->input->post("periode");
        }
        $res = $rs->sql('Select m.*, u.description as ue from dbs_matiere m left outer join dbs_unite_enseignement u  on u.id = m.idUe '
                . 'where idNiveau = ? and idFiliere = ? and idSpecialite = ? ' . $and . ' ORDER BY m.description ', $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function matiere_get_affecter() {
        $rs = new RecordSet();
        $para = array($this->input->post("annee"), $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("specialite"));
        $res = $rs->sql('Select m.id, m.code, m.idPeriode as periode, m.description, u.description as ue, ma.idPeriode from (dbs_matiere m left outer join dbs_matiere_affectation ma on ma.idMatiere = m.id and ma.idAnnee = ?) left outer join dbs_unite_enseignement u  on u.id = m.idUe '
                . 'where idNiveau = ? and idFiliere = ? and idSpecialite = ? ORDER BY m.description ', $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function matiere_update() {
        $rs = new RecordSet();
        $where = array("id" => $this->input->post("id"));
        $data = array(
            "code" => $this->input->post("code"),
            "description" => $this->input->post("description"),
            "idUe" => $this->input->post("ue"),
            "idSue" => $this->input->post("sue"),
            "coefficient" => $this->input->post("coef"),
            "vh" => $this->input->post("vh"),
            "credit" => $this->input->post("credit"),
            "idPeriode" => $this->input->post("periode")
        );
        $status = $rs->update($data, $where, "dbs_matiere");
        $rs->query('Update dbs_unite_enseignement set '
                        . 'coefUe = (select sum(coefficient) FROM dbs_matiere where dbs_matiere.idUe = dbs_unite_enseignement.id ), '
                        . 'creditUe = (select sum(credit) FROM dbs_matiere where dbs_matiere.idUe = dbs_unite_enseignement.id ) '
                        . 'WHERE id = ?', $this->input->post("ue"));
        if($this->input->post("ue") != $this->input->post("ueOld")){
           $rs->query('Update dbs_unite_enseignement set '
                        . 'coefUe = (select sum(coefficient) FROM dbs_matiere where dbs_matiere.idUe = dbs_unite_enseignement.id ), '
                        . 'creditUe = (select sum(credit) FROM dbs_matiere where dbs_matiere.idUe = dbs_unite_enseignement.id ) '
                        . 'WHERE id = ?', $this->input->post("ueOld")); 
        }
        
        if ($status) {
            if ($this->input->post("update_affectation") > 0) {
                $this->load->library('general');
                $currentYear = $this->general->get_scholar_year();
                if ($currentYear) {
                    $rs->query('Delete from dbs_matiere_affectation where idAnnee = ? and idMatiere = ?', array($currentYear[0]->id, $this->input->post("id")));
                    $rs->insert(array('idAnnee' => $currentYear[0]->id, 'idMatiere' => $this->input->post("id"), 'idPeriode' => $this->input->post("periode")), 'dbs_matiere_affectation');
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function matiere_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;
        $res = $rs->sql('Select maquetteEnseignement from dbs_institution where id = ?', $this->idInstitution);
        $data['config'] = $res[0];
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
        $data["rsperiode"] = new RecordSet("Select id, description, idNiveau
                                                From dbs_periode
                                                Where idInstitution = ?", $idInstitution);
        $data["rsue"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                From dbs_unite_enseignement
                                                Where idInstitution = ?", $idInstitution);
        $rs = new RecordSet();
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/matiere_new', $data, TRUE)));
        }
    }

    public function matiere_new_import($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;
        $res = $rs->sql('Select maquetteEnseignement from dbs_institution where id = ?', $this->idInstitution);
        $data['config'] = $res[0];

        switch ($res[0]->maquetteEnseignement) {
            case 'UE-SUE-EC':
                $data['tpl_upload_module'] = 'tpl_upload_module_sue.xls';
                break;
            default:
                $data['tpl_upload_module'] = 'tpl_upload_module.xls';
                break;
        }

        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
        $rs = new RecordSet();
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/matiere_new_import', $data, TRUE)));
        }
    }

    public function matiere_new_import_load_file() {
        $ar_module = array();
        if (isset($_FILES["fj"])) {
            $this->load->library('general');
            $this->load->library('excel');
            $xls_data = $this->excel->read_uploadfile('fj');
            $module = $xls_data->sheets[0];
            $n = 100;
            $i = 1;
            if ($this->input->post('maquette') == 'UE-EC') {
                while (isset($module['A' . $i]) && $i < $n) {
                    $i++;
                    if (isset($module['A' . $i])) {
                        $ar_module[] = array('periode' => $module['A' . $i], 'codeue' => $module['B' . $i], 'libue' => $module['C' . $i], 'codec' => $module['D' . $i], 'libec' => $module['E' . $i], 'coef' => $module['F' . $i], 'credit' => $module['G' . $i], 'vh' => $module['H' . $i]);
                    }
                }
            } else {
                while (isset($module['A' . $i]) && $i < $n) {
                    $i++;
                    if (isset($module['A' . $i])) {
                        $ar_module[] = array('periode' => $module['A' . $i], 'codeue' => $module['B' . $i], 'libue' => $module['C' . $i], 'codesue' => $module['D' . $i], 'libsue' => $module['E' . $i], 'codec' => $module['F' . $i], 'libec' => $module['G' . $i], 'coef' => $module['H' . $i], 'credit' => $module['I' . $i], 'vh' => $module['J' . $i]);
                    }
                }
            }
        }
        print json_encode(array("status" => "success", 'module' => $ar_module));
    }

    public function matiere_new_import_save() {
        $rs = new RecordSet();
        $filiere = $this->input->post('filiere');
        $niveau = $this->input->post('niveau');
        $specialite = $this->input->post('specialite');
        $periode = $this->input->post('periode');
        $codeue = $this->input->post('codeue');
        $libue = $this->input->post('libue');
        $codec = $this->input->post('codec');
        $libec = $this->input->post('libec');
        $coef = $this->input->post('coef');
        $vh = $this->input->post('vh');
        $credit = $this->input->post('credit');
        $codesue = $this->input->post('codesue');
        $libsue = $this->input->post('libsue');

        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        $n = sizeof($codec);
        $idInstitution = $this->idInstitution;
        $andspec = '';
        $dataue = array();
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $res = $rs->sql('Select id from dbs_periode where description  = ? and idNiveau = ? ', array($periode[$i], $niveau));
                if ($res) {
                    $data = array(
                        "idFiliere" => $filiere,
                        "idNiveau" => $niveau,
                        "idPeriode" => $res[0]->id,
                        "code" => $codec[$i],
                        "description" => $libec[$i],
                        "idSue" => 0,
                        "coefficient" => $coef[$i],
                        "vh" => $vh[$i],
                        "credit" => $credit[$i],
                        "idInstitution" => $idInstitution
                    );
                    $paraue = array($libue[$i], $codeue[$i], $filiere, $niveau);
                    if ($specialite > 0) {
                        $data['idSpecialite'] = $specialite;
                        $paraue[] = $specialite;
                        $andspec = ' and specialiteUe = ? ';
                        $dataue['specialiteUe'] = $specialite;
                    }
                   
                    $ue = $rs->sql('Select id from dbs_unite_enseignement where description  = ? and code = ? and filiereUe = ? and niveauUe = ?  '.$andspec, $paraue);
                    if ($ue) {
                        $data['idUe'] = $ue[0]->id;
                    } else {
                        $dataue['code'] = $codeue[$i];
                        $dataue['description'] = $libue[$i];
                        $dataue['idInstitution'] = $this->idInstitution;
                        $dataue['filiereUe'] = $filiere;
                        $dataue['niveauUe'] = $niveau ;
                        $data['idUe'] = $rs->insert($dataue, 'dbs_unite_enseignement');
                    }

                    if ($this->input->post('maquette') == 'UE-SUE-EC' && $codesue[$i] != '') {
                        $sue = $rs->sql('Select id from dbs_sous_unite_enseignement where libelle  = ? and code = ? and idUe = ?', array($libsue[$i], $codesue[$i], $data['idUe']));
                        if ($sue) {
                            $data['idSue'] = $ue[0]->id;
                        } else {
                            $data['idSue'] = $rs->insert(array('code' => $codesue[$i], 'libelle' => $libsue[$i], 'idUe' => $data['idUe'], 'idInstitution' => $this->idInstitution), 'dbs_sous_unite_enseignement');
                        }
                    }

                    
                    $id = $rs->insert($data, "dbs_matiere");

                    if ($this->input->post("update_affectation") && $currentYear) {
                        $rs->insert(array('idAnnee' => $currentYear[0]->id, 'idMatiere' => $id, 'idPeriode' => $res[0]->id), 'dbs_matiere_affectation');
                    }
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function matiere_edit() {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;
        $res = $rs->sql('Select maquetteEnseignement from dbs_institution where id = ?', $this->idInstitution);
        $data['config'] = $res[0];
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
        $res = $rs->sql('Select * from dbs_matiere where id = ?', $this->input->post('id'));
        if ($res) {
            $data['matiere'] = $res[0];
            $data["rsue"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                From dbs_unite_enseignement
                                                Where filiereUe = ? and niveauUe = ? and specialiteUe = ?", array($res[0]->idFiliere, $res[0]->idNiveau, $res[0]->idSpecialite));
            $data["rsperiode"] = new RecordSet("Select id, description
                                                From dbs_periode
                                                Where idNiveau = ? and idInstitution = ?", array($res[0]->idNiveau, $idInstitution));
            $data["rssue"] = new RecordSet("Select id, concat(code, ': ', libelle) as libelle
                                                From dbs_sous_unite_enseignement
                                                Where idInstitution = ? and idUe = ? ", array($idInstitution, $res[0]->idUe));
            $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 And idInstitution = ? and idNiveau = ? and idFiliere = ? 
                                                ", array($idInstitution, $res[0]->idNiveau, $res[0]->idFiliere));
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
        $specialite = $this->input->post('specialite');
        $periode = $this->input->post('periode');
        $code = $this->input->post('code');
        $description = $this->input->post('description');
        $ue = $this->input->post('ue');
        $sue = $this->input->post('sue');
        $coef = $this->input->post('coef');
        $vh = $this->input->post('vh');
        $credit = $this->input->post('credit');
        $n = sizeof($code);
        $idInstitution = $this->idInstitution;

        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array(
                    "idFiliere" => $filiere,
                    "idNiveau" => $niveau,
                    "idPeriode" => $periode,
                    "code" => $code[$i],
                    "description" => $description[$i],
                    "idUe" => $ue[$i],
                    "idSue" => $sue[$i],
                    "coefficient" => $coef[$i],
                    "vh" => $vh[$i],
                    "credit" => $credit[$i],
                    "idInstitution" => $idInstitution
                );
                if ($specialite > 0) {
                    $data['idSpecialite'] = $specialite;
                }
                $id = $rs->insert($data, "dbs_matiere");
                if ($this->input->post("update_affectation") && $currentYear) {
                    $rs->insert(array('idAnnee' => $currentYear[0]->id, 'idMatiere' => $id, 'idPeriode' => $periode), 'dbs_matiere_affectation');
                }
                $rs->query('Update dbs_unite_enseignement set '
                        . 'coefUe = (select sum(coefficient) FROM dbs_matiere where dbs_matiere.idUe = dbs_unite_enseignement.id ), '
                        . 'creditUe = (select sum(credit) FROM dbs_matiere where dbs_matiere.idUe = dbs_unite_enseignement.id ) '
                        . 'WHERE id = ?', $ue[$i]);
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function matiere_export_to_pdf() {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $config = $rs->sql('Select maquetteEnseignement from dbs_institution where id = ?', $this->idInstitution);

        $and = '';
        $para = array($this->idInstitution);
        if ($this->input->post("periode") > 0) {
            $and .= ' and m.idPeriode = ?';
            $para[] = $this->input->post("periode");
        }
        if ($this->input->post("filiere") > 0) {
            $and .= ' and m.idFiliere = ?';
            $para[] = $this->input->post("filiere");
        }

        if ($this->input->post("niveau") > 0) {
            $and .= ' and m.idNiveau = ?';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and m.idSpecialite = ?';
            $para[] = $this->input->post("specialite");
        }
        $res = $rs->sql('Select m.code, concat(m.code,": ",m.description) as mlibelle, coefficient, vh, credit, concat(u.code, ":", u.description) as ue,concat(su.code, ":", su.libelle) as sue, p.description as periode, concat(f.description," | ", n.description) as filiere, n.description as niveau '
                . 'From ((((dbs_matiere m left outer join dbs_unite_enseignement u on u.id=m.idUe) left outer join dbs_periode p on p.id=m.idPeriode) '
                . 'left outer join dbs_niveau n on n.id=m.idNiveau) left outer join dbs_filiere f on f.id=m.idFiliere) left outer join dbs_sous_unite_enseignement su on su.id = m.idSue where m.idInstitution = ? ' . $and . ' order by m.idFiliere, m.idNiveau, m.idPeriode, u.description', $para);
        $this->load->library('koriss_report');

        $filiere = '';
        $niveau = '';
        $periode = '';
        $i = 1;
        $firsttime = TRUE;
        $total = array();
        $content = '';
        $ue_content = '';
        $ue = '';
        $rp = 1;
        if ($res) {
            switch ($config[0]->maquetteEnseignement) {
                case 'UE-SUE-EC':
                    foreach ($res as $row) {
                        if ($filiere !== $row->filiere) {
                            if ($firsttime) {
                                $firsttime = FALSE;
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content . '</tbody></table><p style="page-break-after:always"></p>';
                            }
                            $filiere = $row->filiere;
                            $niveau = $row->niveau;
                            $content .= '<table><thead><tr><th style="padding:10px;" class="ac" colspan="6"><h3><b>' . $row->filiere . '.</b></h3></th></tr><tr><th style="width:200px;" class="al">' . $this->lang->line("ue") . '</th><th style="width:150px;" class="al">' . $this->lang->line("sue") . '</th><th style="width:350px;" class="al">' . $this->lang->line("ec") . '</th><th class="ac">' . $this->lang->line("coef") . '</th><th class="ac">' . $this->lang->line("vh") . '</th>'
                                    . '<th class="ac">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                            $i = 1;
                            $periode = '';
                            $rp = 1;
                            $ue_content = '';
                        }

                        if ($periode != $row->periode) {
                            if ($periode != '') {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                            }
                            $periode = $row->periode;
                            $content .= '<tr><td colspan="6" class="ac"><h3><b>' . $row->periode . '</b></h3></td></tr>';
                            $rp = 1;
                            $ue = '';
                        }

                        if ($ue != $row->ue) {
                            if ($ue == '') {
                                $ue_content = '<td class="al">' . $row->sue . '</td><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                                $ue_content = '<td class="al">' . $row->sue . '</td><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            }
                            $ue = $row->ue;
                            $rp = 1;
                        } else {
                            $ue_content .= '<tr><td class="al">' . $row->sue . '</td><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                    . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            $rp++;
                        }
                    }
                    $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $row->ue . '</b></td>' . $ue_content . '</tbody></table>';
                    break;
                default:
                    foreach ($res as $row) {
                        if ($filiere !== $row->filiere) {
                            if ($firsttime) {
                                $firsttime = FALSE;
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content . '</tbody></table><p style="page-break-after:always"></p>';
                            }
                            $filiere = $row->filiere;
                            $niveau = $row->niveau;
                            $content .= '<table><thead><tr><th style="padding:10px;" class="ac" colspan="5"><h3><b>' . $row->filiere . '.</b></h3></th></tr><tr><th style="width:200px;" class="al">' . $this->lang->line("ue") . '</th><th style="width:350px;" class="al">' . $this->lang->line("ec") . '</th><th class="ac">' . $this->lang->line("coef") . '</th><th class="ac">' . $this->lang->line("vh") . '</th>'
                                    . '<th class="ac">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                            $i = 1;
                            $periode = '';
                            $rp = 1;
                            $ue_content = '';
                        }

                        if ($periode != $row->periode) {
                            if ($periode != '') {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                            }
                            $periode = $row->periode;
                            $content .= '<tr><td colspan="5" class="ac"><h3><b>' . $row->periode . '</b></h3></td></tr>';
                            $rp = 1;
                            $ue = '';
                        }

                        if ($ue != $row->ue) {
                            if ($ue == '') {
                                $ue_content = '<td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                                $ue_content = '<td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            }
                            $ue = $row->ue;
                            $rp = 1;
                        } else {
                            $ue_content .= '<tr><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                    . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            $rp++;
                        }
                    }
                    $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $row->ue . '</b></td>' . $ue_content . '</tbody></table>';
                    break;
            }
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

    public function matiere_export_to_excel() {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $config = $rs->sql('Select maquetteEnseignement from dbs_institution where id = ?', $this->idInstitution);

        $and = '';
        $para = array($this->idInstitution);
        if ($this->input->get("periode") > 0) {
            $and .= ' and m.idPeriode = ?';
            $para[] = $this->input->get("periode");
        }
        if ($this->input->get("filiere") > 0) {
            $and .= ' and m.idFiliere = ?';
            $para[] = $this->input->get("filiere");
        }

        if ($this->input->get("niveau") > 0) {
            $and .= ' and m.idNiveau = ?';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and m.idSpecialite = ?';
            $para[] = $this->input->get("specialite");
        }
        $res = $rs->sql('Select m.code, concat(m.code,": ",m.description) as mlibelle, coefficient, vh, credit, concat(u.code, ":", u.description) as ue,concat(su.code, ":", su.libelle) as sue, p.description as periode, concat(f.description," | ", n.description) as filiere, n.description as niveau '
                . 'From ((((dbs_matiere m left outer join dbs_unite_enseignement u on u.id=m.idUe) left outer join dbs_periode p on p.id=m.idPeriode) '
                . 'left outer join dbs_niveau n on n.id=m.idNiveau) left outer join dbs_filiere f on f.id=m.idFiliere) left outer join dbs_sous_unite_enseignement su on su.id = m.idSue where m.idInstitution = ? ' . $and . ' order by m.idFiliere, m.idNiveau, m.idPeriode, u.description', $para);
        $this->load->library('koriss_report');

        $filiere = '';
        $niveau = '';
        $periode = '';
        $i = 1;
        $firsttime = TRUE;
        $total = array();
        $content = '';
        $ue_content = '';
        $ue = '';
        $rp = 1;
        if ($res) {
            switch ($config[0]->maquetteEnseignement) {
                case 'UE-SUE-EC':
                    foreach ($res as $row) {
                        if ($filiere !== $row->filiere) {
                            if ($firsttime) {
                                $firsttime = FALSE;
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content . '</tbody></table><p style="page-break-after:always"></p>';
                            }
                            $filiere = $row->filiere;
                            $niveau = $row->niveau;
                            $content .= '<table><thead><tr><th style="padding:10px;" class="ac" colspan="6"><h3><b>' . $row->filiere . '.</b></h3></th></tr><tr><th style="width:200px;" class="al">' . $this->lang->line("ue") . '</th><th style="width:150px;" class="al">' . $this->lang->line("sue") . '</th><th style="width:350px;" class="al">' . $this->lang->line("ec") . '</th><th class="ac">' . $this->lang->line("coef") . '</th><th class="ac">' . $this->lang->line("vh") . '</th>'
                                    . '<th class="ac">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                            $i = 1;
                            $periode = '';
                            $rp = 1;
                            $ue_content = '';
                        }

                        if ($periode != $row->periode) {
                            if ($periode != '') {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                            }
                            $periode = $row->periode;
                            $content .= '<tr><td colspan="6" class="ac"><h3><b>' . $row->periode . '</b></h3></td></tr>';
                            $rp = 1;
                            $ue = '';
                        }

                        if ($ue != $row->ue) {
                            if ($ue == '') {
                                $ue_content = '<td class="al">' . $row->sue . '</td><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                                $ue_content = '<td class="al">' . $row->sue . '</td><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            }
                            $ue = $row->ue;
                            $rp = 1;
                        } else {
                            $ue_content .= '<tr><td class="al">' . $row->sue . '</td><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                    . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            $rp++;
                        }
                    }
                    $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $row->ue . '</b></td>' . $ue_content . '</tbody></table>';
                    break;
                default:
                    foreach ($res as $row) {
                        if ($filiere !== $row->filiere) {
                            if ($firsttime) {
                                $firsttime = FALSE;
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content . '</tbody></table><p style="page-break-after:always"></p>';
                            }
                            $filiere = $row->filiere;
                            $niveau = $row->niveau;
                            $content .= '<table><thead><tr><th style="padding:10px;" class="ac" colspan="5"><h3><b>' . $row->filiere . '.</b></h3></th></tr><tr><th style="width:200px;" class="al">' . $this->lang->line("ue") . '</th><th style="width:350px;" class="al">' . $this->lang->line("ec") . '</th><th class="ac">' . $this->lang->line("coef") . '</th><th class="ac">' . $this->lang->line("vh") . '</th>'
                                    . '<th class="ac">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                            $i = 1;
                            $periode = '';
                            $rp = 1;
                            $ue_content = '';
                        }

                        if ($periode != $row->periode) {
                            if ($periode != '') {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                            }
                            $periode = $row->periode;
                            $content .= '<tr><td colspan="5" class="ac"><h3><b>' . $row->periode . '</b></h3></td></tr>';
                            $rp = 1;
                            $ue = '';
                        }

                        if ($ue != $row->ue) {
                            if ($ue == '') {
                                $ue_content = '<td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            } else {
                                $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $ue . '</b></td>' . $ue_content;
                                $ue_content = '<td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                        . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            }
                            $ue = $row->ue;
                            $rp = 1;
                        } else {
                            $ue_content .= '<tr><td class="al">' . $row->mlibelle . '</td><td class="ac">' . $row->coefficient . '</td>'
                                    . '<td class="ac">' . $row->vh . '</td><td class="ac">' . $row->credit . '</td></tr>';
                            $rp++;
                        }
                    }
                    $content .= '<tr><td rowspan="' . $rp . '" class="al"><b>' . $row->ue . '</b></td>' . $ue_content . '</tbody></table>';
                    break;
            }
        }

        header('Content-type: application/excel');
        $filename = 'maquettte_pedagogie.xls';
        header('Content-Disposition: attachment; filename=' . $filename);

        $data = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">
        <head>
            <!--[if gte mso 9]>
            <xml>
                <x:ExcelWorkbook>
                    <x:ExcelWorksheets>
                        <x:ExcelWorksheet>
                            <x:Name>Sheet 1</x:Name>
                            <x:WorksheetOptions>
                                <x:Print>
                                    <x:ValidPrinterInfo/>
                                </x:Print>
                            </x:WorksheetOptions>
                        </x:ExcelWorksheet>
                    </x:ExcelWorksheets>
                </x:ExcelWorkbook>
            </xml>
            <![endif]-->
        </head>

        <body>
            ' . $content . '
        </body></html>';
        echo $data;
    }

    public function matiere_full_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select GROUP_CONCAT(libelle) as message from ('
                . 'Select Distinct "Etudiant" as libelle from dbs_etudiant_matiere where idMatiere = ? '
                . 'Union '
                . 'Select Distinct "Affectation annuelle" as libelle from dbs_matiere_affectation where idMatiere = ? '
                . 'Union '
                . 'Select Distinct "Examen" as libelle from dbs_examen_matiere where idMatiere = ? '
                . 'Union '
                . 'Select Distinct "Enseignant" as libelle from dbs_enseignant_matiere where idMatiere = ? '
                . 'Union '
                . 'Select Distinct "Planification cours" from dbs_planning_cours where idMatiere = ?) as t ', array($id, $id, $id, $id, $id));
//        if ($res && !is_null($res[0]->message)) {
//            print json_encode(array("status" => "fail", "message" => $res[0]->message));
//        } else {
        $rs->delete(array('id' => $id), 'dbs_matiere');
        print json_encode(array("status" => "success"));
//        }
    }

    /*
     * parameter niveau
     * 
     */

    public function niveaulist($ajax = FALSE) {
        $this->lang->load("generalite", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select niv.*  from dbs_niveau niv where niv.isDeleted = 0 AND niv.idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_list', $data, TRUE)));
        }
    }

    public function niveauedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            $idInstitution = $this->idInstitution;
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
        }
    }

    public function niveaunew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;

        if ($ajax) {
            $rsMatiere = new RecordSet("Select id, code, description
                                            From dbs_matiere
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
            $data["dataset_mat"] = $rsMatiere->resultObject;
            $dis_selected_only = '<div class="checkbox" style="float: left;"><label><input type="checkbox" onclick="showCheckedElement(this)">' . $this->lang->line('displayselectedonly') . '</label></div>';
            $footer = $dis_selected_only . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/niveau_trans', $data, TRUE), "footer" => $footer));
        }
    }

    public function update_niveau() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $rs->sql("Select * from dbs_niveau "
                . "where idInstitution = $idInstitution AND description = ? and "
                . "id != ? ", array($this->input->post("description"), $this->input->post("code")));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => $this->idInstitution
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

        $idInstitution = $this->idInstitution;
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
            "idInstitution" => $this->idInstitution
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
            $rs = new RecordSet("Select * from dbs_budget_category where isDeleted = 0 AND idInstitution = ?", $this->idInstitution);
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/categorybudget_list', $data, TRUE)));
        }
    }

    public function categoryBudgetnew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;

        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/categorybudget_trans', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function savenew_budgetCateggory() {
        $rs = new RecordSet();

        $idInstitution = $this->idInstitution;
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
            $idInstitution = $this->idInstitution;
            $data["recordID"] = $this->input->post("code");
            $data["description"] = $this->input->post("desc");
            $data["type"] = $this->input->post("type");

            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button  class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/para/categorybudget_trans', $data, TRUE), "footer" => $footer));
        }
    }

    public function update_categoryBudget() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $rs->sql("Select * from dbs_budget_category "
                . "where idInstitution = $idInstitution AND description = ? and "
                . "id != ? ", array($this->input->post("description"), $this->input->post("code")));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => $this->idInstitution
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
            "idInstitution" => $this->idInstitution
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
        $idInstitution = $this->idInstitution;
        if ($ajax) {
            if ($currentYear) {
                $this->load->helper('functions_helper');
                $rs = new RecordSet("Select a.*
                                    from dbs_annee_scholaire_activite a
                                    where a.idAnnee = " . $currentYear[0]->id . " AND a.idInstitution = $idInstitution");
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/activite_scholaire_list', $data, TRUE)));
            } else {
                $data["status"] = "current_year";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function activite_scholaire_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        $idInstitution = $this->idInstitution;
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($currentYear) {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                                <button class="btn btn-primary" onclick="confSavenewrecord_activitescholaire(this)">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/activite_scholaire_new', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $data["status"] = "current_year";
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
        }
    }

    public function activite_scholaire_save() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        $data = array(
            "titre" => $this->input->post("titre"),
            "datedebut" => $rs->toDate($this->input->post("datedebut")),
            "datefin" => $rs->toDate($this->input->post("datefin")),
            "montant" => $this->input->post("montant"),
            "memo" => $this->input->post("memo"),
            "idAnnee" => $currentYear[0]->id,
            "createdBy" => $this->session->userdata('idUser'),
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
        $idInstitution = $this->idInstitution;

        if ($ajax) {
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
        }
    }

    public function activite_scholaire_update() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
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
        $idInstitution = $this->idInstitution;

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
        $idInstitution = $this->idInstitution;
        if ($ajax) {
            $rsYear = new RecordSet("Select description as year, id"
                    . "                 From dbs_annee_scholaire Where idInstitution = $idInstitution");
            $data["rsYear"] = $rsYear;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/report/etat_budget', $data, TRUE)));
        }
    }

    public function rpt_get_etat_budget($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;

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
        $idInstitution = $this->idInstitution;
        $this->load->library('general');
        if ($ajax) {
            $currentYear = $this->general->get_scholar_year();
            $para = array(($currentYear) ? $currentYear[0]->id : 0, $idInstitution);
            $rsYear = new RecordSet("Select description as year, id"
                    . "                 From dbs_annee_scholaire Where idInstitution = $idInstitution");
            $data["rsYear"] = $rsYear;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/report/etat_activite_scholaire', $data, TRUE)));
        }
    }

    public function rpt_get_etat_activites($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;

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
        $idInstitution = $this->idInstitution;
        $rs = new RecordSet();

        $directory = "dbfiles/sys_report/inst_" . $idInstitution;
        $data["rpt_file"] = glob("{$directory}/*");

        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/generalite/config_report', $data, TRUE)));
        }
    }

    public function rpt_setting_upload_file() {
        $type_file = $this->input->post("new_rpt_file_option");
        $idInstitution = $this->idInstitution;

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

        $allowed_img = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $ext = smarti_validate_upload_ext($_FILES["avatar_file"]["name"], $allowed_img);
        if ($ext === FALSE || $_FILES["avatar_file"]["error"] != 0 || @getimagesize($_FILES["avatar_file"]["tmp_name"]) === FALSE) {
            print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
            exit();
        }
        $safe_type = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $type_file);
        if ($safe_type === '') {
            $safe_type = 'rpt';
        }
        $folder_path .= "/" . $safe_type . "_" . date("Y_m_d_his") . "." . $ext;

        @move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $folder_path) or die("Couldn't upload. Check permissions and retry.");

        print json_encode(array("status" => "success"));
    }

    public function preview_rpt() {
        $idInstitution = $this->idInstitution;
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
        $hname = $this->input->post("header");
        $idInstitution = $this->idInstitution;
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

        $option = $this->input->post("option");
        $rs = new RecordSet();
        $data = array('updatedOn' => date('Y-m-d'));
        $where = array(
            'idInstitution' => $idInstitution
        );
        $data[$option . '_footer'] = $footer;
        $data[$option . '_header'] = $header;
        $res = $rs->sql('Select * from dbs_sys_report_setting where idInstitution = ?', $this->idInstitution);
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
        $idInstitution = $this->idInstitution;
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