<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Gestionetudiant extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : administration controler 
     *
     *  The parameter of isAuthorize is an idMenu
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

    public function datatable_card_etudiant() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and i.idAnnee = ? ';
        $para = array($this->input->post("annee"));
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and i.dateInscrit between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }
        if ($this->input->post("filiere") > 0) {
            $and .= ' and i.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and i.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and i.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        if ($this->input->post("type") > 0) {
            $and .= ' and i.idTypeinscription = ? ';
            $para[] = $this->input->post("type");
        }
        if (empty($this->input->post('search')['value'])) {
            $query = 'Select  i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse, creditSms '
                    . 'from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                    . 'Where n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id ' . $and . ' ORDER BY i.createdOn DESC';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'Select  i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse, creditSms '
                    . 'from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                    . 'Where n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id ' . $and . ' AND (matricule like ? or concat(e.nom, " ",e.prenom) like ? or tel like ? or email like ? or concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) like ? ) ORDER BY i.createdOn DESC';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $data[] = array(
                    '<div class="ac width-100"> <input value="' . $r->idEtudiant . '" class="ck_card" type="checkbox" name="etudiant[]" /></div>',
                    $r->dateInscrit,
                    '<div title="' . $r->titleClasse . '" class="al">' . $r->classe . '</div>',
                    $r->matricule,
                    $r->nompren,
                    '<div class="ac">' . $r->creditSms . '</div>',
                    '<div class="ac"><div class="ac width-100"><button data-filiere="' . $r->idFiliere . '" data-niveau="' . $r->idNiveau . '" data-specialite="' . $r->idSpecialite . '" data-etudiant="' . $r->idEtudiant . '" type="button" onclick="generate_student_card_by_id(this)" class="btn btn-xs btn-primary"><i class="fa fa-credit-card"></i></button> </div></div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $rs->numberOfPage,
            "recordsFiltered" => $n,
            "data" => $data
        );
        echo json_encode($output);
    }

    public function student_card_generate_multiple() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $rpt = new koriss_report(['mode' => 'utf-8', 'format' => 'A4', 'margin_left' => 5, 'margin_right' => 5, 'margin_top' => 5, 'margin_bottom' => 5, 'margin_header' => 2, 'margin_footer' => 2]);
        $list_etud = $this->input->post('etudiant');
        $n = sizeof($list_etud);
        $card = $rs->sql('Select * from dbs_card where id = ? ', $this->input->post('card'));
        $detail = $rs->sql('Select * from dbs_card_detail where idCard = ? ', $this->input->post("card"));
        $specimen = 'background-repeat:repeat-y; background-image: url(' . base_url() . 'dbfiles/card/examplaire/' . $card[0]->recto . '); background-image-resize:4;';
        $content = '';
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $para = array($this->input->post('annee'), $list_etud[$i], $this->input->post('filiere'));
                $etudi = $rs->sql('Select picture, matricule, nom, prenom, email, tel, concat(nom, " ", prenom) as nompren, date_format(dateNaiss, "%d/%m/%Y") as dateNaiss, lieuNaiss, concat(date_format(dateNaiss, "%d/%m/%Y")," <b> A </b>", lieuNaiss) as datelieuNaiss, na.description as nationalite, '
                        . 'f.code as codeFiliere, f.description as libFiliere, n.code as codeNiveau, n.description as libNiveau, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " <b>en</b> ",f.description,if(s.code is null,"",concat(" <b>Option</b> ",s.libelle))) as libClasse, a.description as annee '
                        . 'From ((dbs_filiere f, dbs_etudiant e, dbs_inscription i, dbs_niveau n, dbs_annee_scholaire a) left outer join dbs_nationalite na on na.id = e.idNation) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite '
                        . 'where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and n.id=i.idNiveau and i.idAnnee =? and i.idEtudiant = ? and i.idFiliere = ?', $para);
                $etudiant = (array) $etudi[0];
                $content .= '<div style="' . $specimen . '; width:84mm; height:54mm; float:left;"><div style="margin-top:0px;height:0;">&nbsp;</div>';
                $content .= '<div style="' . $card[0]->cssPhoto . '"><img style="width:100%; height:100%;" src="' . (base_url() . 'dbfiles/etudiant_profile/' . $etudiant['picture']) . '"  /></div>';

                if ($detail) {
                    foreach ($detail as $c) {
                        if (isset($etudiant[$c->fieldName])) {
                            $content .= '<div style="' . $c->css . '">' . $etudiant[$c->fieldName] . '</div>';
                        }
                    }
                }
                $content .= '</div>';
            }
        }

        $rpt->addContent($content);
        $r = $rpt->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $rpt->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function student_card($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $rs = new RecordSet();
        $data['rscard'] = new RecordSet('Select * from dbs_card where idInstitution = ? order by id desc', $this->idInstitution);
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id,concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                Order by description", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 and idFiliere = ? and idNiveau = ? 
                                                ", array($this->input->post("filiere"), $this->input->post("niveau")));
        $data["rstype"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 and idInstitution = ? 
                                                ", array($this->idInstitution));
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $data['type'] = $this->input->post("type");
        $data["annee"] = 0;
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            }
        }
        if ($rs->isAuthorized(3003)) {
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function student_card_examplaire($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($rs->isAuthorized(3003)) {
                $data["examplaire"] = $rs->sql('Select * from  dbs_card where idInstitution = ?', $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card_examplaire', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function student_card_model_examplaire($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($rs->isAuthorized(3003)) {
                $data["rsmodel"] = $rs->sql("Select id,libelle, bg_img_exple, bg_img_tpl from dbs_card_template", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card_model_examplaire', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function student_card_examplaire_new($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card_examplaire_new', FALSE, TRUE)));
        }
    }

    public function student_card_examplaire_edit($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_card where id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data['card'] = $res[0];
            $data['detail'] = $rs->sql('Select * from dbs_card_detail where idCard = ?', $this->input->post("id"));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card_examplaire_edit', $data, TRUE)));
        }
    }

    public function student_card_examplaire_save() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $output_dir = "dbfiles/card/examplaire/";
        $allowed_img = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        if (isset($_FILES["recto"]) && $_FILES["recto"]["error"] == 0) {
            $ext_recto = smarti_validate_upload_ext($_FILES["recto"]["name"], $allowed_img);
            if ($ext_recto === FALSE || @getimagesize($_FILES["recto"]["tmp_name"]) === FALSE) {
                print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
                return;
            }
            $recto = 'cd_' . date('YmdHis') . '.' . $ext_recto;
            move_uploaded_file($_FILES["recto"]["tmp_name"], $output_dir . $recto);
            $verso = NULL;
            $data = array(
                'libelle' => $this->input->post("libelle"),
                'cssPhoto' => $this->input->post("cssPhoto"),
                'recto' => $recto,
                'idInstitution' => $idInstitution,
            );
            if (isset($_FILES["verso"]) && $_FILES["verso"]["error"] == 0) {
                $ext_verso = smarti_validate_upload_ext($_FILES["verso"]["name"], $allowed_img);
                if ($ext_verso === FALSE || @getimagesize($_FILES["verso"]["tmp_name"]) === FALSE) {
                    print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
                    return;
                }
                $verso = 'vs_' . date('YmdHis') . '.' . $ext_verso;
                move_uploaded_file($_FILES["verso"]["tmp_name"], $output_dir . $verso);
                $data['verso'] = $verso;
            }
            $id = $rs->insert($data, 'dbs_card');
            $fieldName = $this->input->post("fieldName");
            $fieldCss = $this->input->post("fieldCss");
            $n = sizeof($fieldName);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(
                        array(
                            'idCard' => $id,
                            'fieldName' => $fieldName[$i],
                            'css' => $fieldCss[$i]
                        ), 'dbs_card_detail');
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function student_card_examplaire_update() {
        $rs = new RecordSet();
        $output_dir = "dbfiles/card/examplaire/";
        $data = array('libelle' => $this->input->post("libelle"), 'cssPhoto' => $this->input->post("cssPhoto"),);
        $allowed_img = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        if (isset($_FILES["recto"]) && $_FILES["recto"]["error"] == 0) {
            $ext_recto = smarti_validate_upload_ext($_FILES["recto"]["name"], $allowed_img);
            if ($ext_recto === FALSE || @getimagesize($_FILES["recto"]["tmp_name"]) === FALSE) {
                print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
                return;
            }
            $recto = 'cd_' . date('YmdHis') . '.' . $ext_recto;
            move_uploaded_file($_FILES["recto"]["tmp_name"], $output_dir . $recto);
            $data['recto'] = $recto;
            smarti_safe_unlink($output_dir, $this->input->post("old_recto"));
        }

        if (isset($_FILES["verso"]) && $_FILES["verso"]["error"] == 0) {
            $ext_verso = smarti_validate_upload_ext($_FILES["verso"]["name"], $allowed_img);
            if ($ext_verso === FALSE || @getimagesize($_FILES["verso"]["tmp_name"]) === FALSE) {
                print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
                return;
            }
            $verso = 'vs_' . date('YmdHis') . '.' . $ext_verso;
            move_uploaded_file($_FILES["verso"]["tmp_name"], $output_dir . $verso);
            $data['verso'] = $verso;
            smarti_safe_unlink($output_dir, $this->input->post("old_verso"));
        }

        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_card');
        $fieldName = $this->input->post("fieldName");
        $fieldCss = $this->input->post("fieldCss");
        $n = sizeof($fieldName);
        for ($i = 0; $i < $n; $i++) {
            $rs->insert(
                    array(
                        'idCard' => $this->input->post("id"),
                        'fieldName' => $fieldName[$i],
                        'css' => $fieldCss[$i]
                    ), 'dbs_card_detail');
        }
        print json_encode(array("status" => "success"));
    }

    public function student_card_examplaire_row_delete() {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post("id")), 'dbs_card_detail');
        print json_encode(array("status" => "success"));
    }

    public function student_card_examplaire_row_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $res = $rs->sql('Select * from dbs_card_detail where id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data['detail'] = $res[0];
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_upd_row()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card_examplaire_row_edit', $data, TRUE), "footer" => $footer));
        }
    }

    public function student_card_examplaire_row_update() {
        $rs = new RecordSet();
        $data = array(
            'css' => $this->input->post("css")
        );
        $status = $rs->update($data, array("id" => $this->input->post("id")), "dbs_card_detail");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function student_card_examplaire_selected() {
        $idInstitution = $this->session->userdata('idInstitution');
        $rs = new RecordSet();
        $rs->query('Update dbs_card_examplaire set isSelected = 0 where idInstitution=?', $idInstitution);
        $data = array(
            'isSelected' => 1,
            'updatedBy' => $this->session->userdata('idUser'),
            'updatedOn' => date('Y-m-d')
        );
        $status = $rs->update($data, array("id" => $this->input->post("id")), "dbs_card_examplaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function student_card_by_id() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $rpt = new koriss_report(['mode' => 'utf-8', 'format' => [85, 54], 'margin_left' => 0, 'margin_right' => 0, 'margin_top' => 0, 'margin_bottom' => 0, 'margin_header' => 0, 'margin_footer' => 0]);
        $para = array($this->input->post('annee'), $this->input->post('etudiant'), $this->input->post('filiere'));
        $etudi = $rs->sql('Select  if(sexe="f", "Feminin", "Masculin") as sexe, picture, matricule, nom, prenom, email, tel, concat(nom, " ", prenom) as nompren, date_format(dateNaiss, "%d/%m/%Y") as dateNaiss, lieuNaiss, concat(date_format(dateNaiss, "%d/%m/%Y")," <b> A </b>", lieuNaiss) as datelieuNaiss, na.description as nationalite, '
                . 'f.code as codeFiliere, f.description as libFiliere, n.code as codeNiveau, n.description as libNiveau, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " <b>en</b> ",f.description,if(s.code is null,"",concat(" <b>Option</b> ",s.libelle))) as libClasse, a.description as annee,'
                . 'e.nomTuteur, e.contactTuteur, CONCAT (e.nomTuteur, "  - ", e.contactTuteur) as nomcontactTuteur '
                . 'From ((dbs_filiere f, dbs_etudiant e, dbs_inscription i, dbs_niveau n, dbs_annee_scholaire a) left outer join dbs_nationalite na on na.id = e.idNation) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite '
                . 'where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and n.id=i.idNiveau and i.idAnnee =? and i.idEtudiant = ? and i.idFiliere = ?', $para);
        $etudiant = (array) $etudi[0];
        $card = $rs->sql('Select * from dbs_card where id = ? ', $this->input->post('card'));
        $detail = $rs->sql('Select * from dbs_card_detail where idCard = ? ', $this->input->post("card"));

        $specimen = 'background-repeat:repeat-y; background-image: url(' . base_url() . 'dbfiles/card/examplaire/' . $card[0]->recto . '); background-image-resize:4;';
        $content = '<body style="' . $specimen . '"><div style="margin-top:0px;height:0;">&nbsp;</div>';
        $content .= '<div style="' . $card[0]->cssPhoto . '"><img style="width:100%; height:100%;" src="' . (base_url() . 'dbfiles/etudiant_profile/' . $etudiant['picture']) . '"  /></div>';

        if ($detail) {
            foreach ($detail as $c) {
                if (isset($etudiant[$c->fieldName])) {
                    $content .= '<div style="' . $c->css . '">' . $etudiant[$c->fieldName] . '</div>';
                }
            }
        }
        $content .= '</body>';

        $rpt->addContent($content);
        $r = $rpt->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $rpt->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function student_card_download() {
        $card = $this->input->get('card');
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($card));
        ob_clean();
        flush();
        readfile($card);
        exit;
    }

    ///

    public function etudiant_update_matricule($id, $prefixe) {
        $rs = new RecordSet();
        $matricule = $prefixe . str_pad($id, 7, '0', STR_PAD_LEFT);
        $rs->query('Update dbs_etudiant set matricule = ? where id = ?', array($matricule, $id));
        return $matricule;
    }

    public function etudiant_update_matricule_new() {
        $rs = new RecordSet();
        $institution = $rs->sql('Select prefixeMatricule, sufixeMatricule, etudiant_serial_number, serial_number_padding from dbs_institution where id = ?', $this->idInstitution);
        $rs->query('Update dbs_institution set etudiant_serial_number = etudiant_serial_number + 1 where id = ?', $this->idInstitution);
        $mat = $institution[0]->prefixeMatricule . str_pad($institution[0]->etudiant_serial_number, $institution[0]->serial_number_padding, '0', STR_PAD_LEFT) . $institution[0]->sufixeMatricule;
        $res = $rs->sql('Select id from dbs_etudiant where isDeleted = 0 and matricule = ?', $mat);
        if ($res) {
            $this->etudiant_update_matricule_new();
        }
        return $mat;
    }

    public function jesoussigner($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        if ($ajax) {
            $data['nom_directeur_etude'] = $this->config->item("nom_directeur_etude");
            $data['titre_directeur_etude'] = $this->config->item("titre_directeur_etude");
            $data['etablissement_location'] = $this->config->item("etablissement_location");
            $data['etablissement_nom'] = $this->config->item("etablissement_nom");
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="jesoussigner_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/para_sousignateur', $data, TRUE), "footer" => $footer));
        }
    }

    public function jesoussigner_save() {
        $fileName = "application/config/config.php";

        $nom_directeur_etude = str_replace("'", "\'", $this->input->post('nom_directeur_etude'));
        $titre_directeur_etude = str_replace("'", "\'", $this->input->post('titre_directeur_etude'));
        $etablissement_location = str_replace("'", "\'", $this->input->post('etablissement_location'));
        $etablissement_nom = str_replace("'", "\'", $this->input->post('etablissement_nom'));

        $pattern = array(
            '$config[\'nom_directeur_etude\']',
            '$config[\'titre_directeur_etude\']',
            '$config[\'etablissement_location\']',
            '$config[\'etablissement_nom\']'
        );

        $newValue = array(
            '$config[\'nom_directeur_etude\'] = \'' . '' . $nom_directeur_etude . '\';',
            '$config[\'titre_directeur_etude\'] = \'' . '' . $titre_directeur_etude . '\';',
            '$config[\'etablissement_location\'] = \'' . '' . $etablissement_location . '\';',
            '$config[\'etablissement_nom\'] = \'' . '' . $etablissement_nom . '\';'
        );

        $this->load->library('general');

        $this->general->updateIni($fileName, $pattern, $newValue);
        print json_encode(array("status" => "success"));
    }

    public function home($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $currentYear = $this->general->get_scholar_year();
        $data["currentYear"] = " ... ";
        if ($currentYear) {
            $data["currentYear"] = $currentYear[0]->description;
        }
        $data["currentPeriode"] = " ... ";

        $currentPeriode = $this->general->get_scholar_periode();
        if ($currentPeriode) {
            $data["currentPeriode"] = $currentPeriode[0]->description;
        }
        $this->lang->load("home", $this->session->userdata('language'));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/home/index', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/gestionetudiant/home/index', $data);
        }
    }

    public function index($ajax = FALSE) {
        $this->home($ajax);
    }

    public function etudiant_imgresizer($ajax = FALSE) {
        if ($ajax) {
            $this->lang->load("sys_general", $this->session->userdata('language'));
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line("close") . '</button>
                        <button id="_avatar_img_validate" onclick="profile_update_profile()" class="btn btn-primary avatar-save" >' . $this->lang->line('validate') . '</button>';
            $data['src_folder'] = 'dbfiles/user_profile/';
            $data['img_width'] = '110';
            $data['img_height'] = '120';
            $data['img_aspectratio'] = 110 / 120;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/img_resizer', $data, TRUE), "footer" => $footer));
        }
    }

    public function etudiant_updateprofile() {
        $this->load->model('general/ImageResizer');
        $ext = pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION);
        $fname = '_' . date('YmdHis') . '.' . $ext;
        $crop = new ImageResizer('dbfiles/etudiant_profile/' . $fname, $_POST['avatar_data'], $_FILES['avatar_file']);
        if ($crop->getMsg() == '') {
            print json_encode(array('status' => 'success', 'img_name' => $fname, 'state' => 200, 'message' => $crop->getMsg()));
        } else {
            print json_encode(array('status' => 'fail'));
        }
    }

    public function maj_affectation_module($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $idInstitution = $this->session->userdata('idInstitution');
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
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
            if ($currentYear) {
                $data['annee'] = $currentYear[0];
                if ($rs->isAuthorized(3010)) {
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/maj_affectation_module', $data, TRUE)));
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

    public function maj_affectation_module_save() {
        $rs = new RecordSet();
        $module = $this->input->post("matiere");
        $etudiant = $this->input->post("etudiant");
        $annee = $this->input->post("annee");
        $periode = $this->input->post("periode");
        $n = sizeof($etudiant);
        $m = sizeof($module);
        if ($this->input->post("action") == 'add') {
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $m; $j++) {
                    $res = $rs->sql('select idEtudiant from dbs_etudiant_matiere where idEtudiant = ? AND idMatiere = ? AND idAnnee = ? ', array($etudiant[$i], $module[$j], $annee));
                    if (!$res) {
                        $rs->insert(array(
                            'idEtudiant' => $etudiant[$i],
                            'idMatiere' => $module[$j],
                            'idAnnee' => $annee,
                            'idPeriode' => $periode
                                ), 'dbs_etudiant_matiere');
                    }
                }
            }
        } else {
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $m; $j++) {
                    $rs->delete(array('idEtudiant' => $etudiant[$i], 'idMatiere' => $module[$j], 'idAnnee' => $annee), 'dbs_etudiant_matiere');
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function maj_affectation_module_saveOld() {
        $rs = new RecordSet();
        $module = $this->input->post("matiere");
        $etudiant = $this->input->post("etudiant");
        $annee = $this->input->post("annee");
        $periode = $this->input->post("periode");
        $n = sizeof($etudiant);
        if ($this->input->post("action") == 'add') {
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idEtudiant' => $etudiant[$i],
                    'idMatiere' => $module,
                    'idAnnee' => $annee,
                    'idPeriode' => $periode
                        ), 'dbs_etudiant_matiere');
            }
        } else {
            for ($i = 0; $i < $n; $i++) {
                $rs->delete(array('idEtudiant' => $etudiant[$i], 'idMatiere' => $module, 'idAnnee' => $annee), 'dbs_etudiant_matiere');
            }
        }

        print json_encode(array("status" => "success"));
    }

    public function maj_affectation_module_etudiant_affecter() {
        $rs = new RecordSet();
        if ($this->input->post("option") == 'remove') {
            $etudiant = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, if(me.idMatiere is null, '', 'checked') as checked
                                FROM (dbs_etudiant e, dbs_inscription ins) inner join dbs_etudiant_matiere me on me.idEtudiant = ins.idEtudiant and me.idAnnee = ins.idAnnee and me.idMatiere = ?
                                WHERE e.id = ins.idEtudiant AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                              ", array($this->input->post("matiere"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("annee"))
            );
        } else {
            $etudiant = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                  and ins.idEtudiant NOT IN  (Select me.idEtudiant from dbs_etudiant_matiere me where me.idAnnee = ? and me.idMatiere = ?)
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("annee"), $this->input->post("annee"), $this->input->post("matiere"))
            );
        }
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function load_module_and_etudiant() {
        $rs = new RecordSet();
        $and = '';
        $para = array($this->input->post("annee"), $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("specialite"));
        if ($this->input->post("periode")) {
            $and .= ' and idPeriode = ? ';
            $para[] = $this->input->post("periode");
        }

        $matiere = $rs->sql('Select m.*, u.description as ue, p.description as periode from (dbs_matiere m, dbs_matiere_affectation ma, dbs_periode p) left outer join dbs_unite_enseignement u  on u.id = m.idUe '
                . 'where ma.idMatiere = m.id and ma.idAnnee = ? and p.id = ma.idPeriode and m.idNiveau = ? and m.idFiliere = ? and m.idSpecialite = ? ' . $and . ' ORDER BY p.id, m.description ', $para);

        $etudiant = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel
                                FROM dbs_etudiant e, dbs_inscription ins
                                WHERE e.id = ins.idEtudiant AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                              ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("annee"))
        );
        print json_encode(array("status" => "success", "etudiant" => $etudiant, 'matiere' => $matiere));
    }

    public function get_module_affecter_etudiant($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        if ($ajax) {
            $data['nompren'] = $this->input->post("nompren");
            $data['dataset'] = $rs->sql('Select m.code, m.description, vh, credit, coefficient, p.description as periode from dbs_matiere m, dbs_matiere_affectation mataf, dbs_etudiant_matiere em, dbs_periode p where mataf.idMatiere = m.id and mataf.idAnnee = em.idAnnee and  p.id = mataf.idPeriode and em.idMatiere = m.id and em.idAnnee = ? and em.idEtudiant = ? ORDER BY p.id, m.description ', array($this->input->post("annee"), $this->input->post("etudiant")));
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/maj_affectation_module_etudiant', $data, TRUE), "footer" => $footer));
        }
    }

    public function inscription_pedagogique_get_etud_and_mat() {
        $rs = new RecordSet();
        $year = ($this->input->post("annee") == 'cancel') ? 0 : $this->input->post("annee");
        $etudiant = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $year)
        );

        $matiere = $rs->sql("SELECT m.*, u.description as ue
                  FROM dbs_matiere m, dbs_unite_enseignement u
                  WHERE m.idUe = u.id AND m.idFiliere = ? AND m.idNiveau = ?
                ", array($this->input->post("filiere"), $this->input->post("niveau"))
        );
        print json_encode(array("status" => "success", "etudiant" => $etudiant, "matiere" => $matiere));
    }

    public function inscription_pedagogique_matiere() {
        $rs = new RecordSet();
        $matiere = $rs->sql("SELECT m.*, u.description as ue
                  FROM dbs_matiere m, dbs_unite_enseignement u, dbs_etudiant_matiere em
                  WHERE em.idEtudiant = ? and em.idMatiere = m.id and em.idAnnee= ? and m.idUe = u.id AND m.idFiliere = ? AND m.idNiveau = ?
                ", array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"))
        );
        print json_encode(array("status" => "success", "records" => $matiere));
    }

    public function inscription_pedagogique_matiere_insert() {
        $rs = new RecordSet();
        $res = $rs->insert(array(
            'idEtudiant' => $this->input->post("etudiant"),
            'idMatiere' => $this->input->post("matiere"),
            'idAnnee' => $this->input->post("annee")
                ), 'dbs_etudiant_matiere');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function inscription_pedagogique_matiere_delete() {
        $rs = new RecordSet();
        $res = $rs->delete(array('idEtudiant' => $this->input->post("etudiant"),
            'idMatiere' => $this->input->post("matiere"),
            'idAnnee' => $this->input->post("annee")), 'dbs_etudiant_matiere');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    ///

    public function datatable_reprise_module() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and r.idAnnee = ? ';
        $para = array($this->input->post("annee"));
        if ($this->input->post("filiere") > 0) {
            $and .= ' and r.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and r.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and r.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        if (empty($this->input->post('search')['value'])) {
            $query = 'Select  r.*, date_format(dateReprise, "%d/%m/%Y") as dateReprise, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                    . 'from (dbs_inscription_reprise r, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =r.idSpecialite '
                    . 'Where n.id = r.idNiveau and e.id=r.idEtudiant and r.idFiliere = f.id ' . $and . ' ORDER BY r.createdOn DESC';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'Select  r.*, date_format(dateReprise, "%d/%m/%Y") as dateReprise, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                    . 'from (dbs_inscription_reprise r, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =r.idSpecialite '
                    . 'Where n.id = r.idNiveau and e.id=r.idEtudiant and r.idFiliere = f.id ' . $and . ' AND (r.numReprise like ? or matricule like ? or concat(e.nom, " ",e.prenom) like ? or tel like ? or email like ? or concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) like ? ) ORDER BY r.createdOn DESC';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $delete = ' onclick = "reprise_module_conf_delete(this)" ';
                $edit = ' onclick = "reprise_module_edit(' . $r->id . ')" ';
                $conf = ' onclick = "conf_conf(this)" ';
                if ($r->isConfirmed) {
                    $delete = ' class="disabled" ';
                    $edit = ' class="disabled" ';
                    $conf = ' class="disabled" ';
                }

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a data-id="' . $r->id . '" title="' . $this->lang->line('afficherdetails') . '" onclick="reprise_module_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('afficherdetails') . '</a></li>
                                    <li class="divider"></li>  
                                    <li><a data-id="' . $r->id . '" href="javascript:" onclick="reprise_moyenne(' . $r->id . ')"><i class="fa fa-calendar"></i> ' . $this->lang->line('calculmoy') . '</a></li>
                                    <li><a data-id="' . $r->id . '" href="javascript:" ' . $edit . '><i class="fa fa-edit"></i> ' . $this->lang->line('modification') . '</a></li>
                                    <li><a data-id="' . $r->id . '" id="btn_conf_' . $r->id . '" href="javascript:" ' . $conf . '><i class="fa fa-thumbs-o-up"></i> ' . $this->lang->line('confirm') . '</a></li>
                                    <li class="divider"></li> 
                                    <li><a data-id="' . $r->id . '" title="' . $this->lang->line('delete') . '" id="btn_del_' . $r->id . '"  href="javascript:" ' . $delete . '><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac"><input value="' . $r->id . '" type="checkbox" name="reprise[]" /></div>',
                    $r->dateReprise,
                    $r->numReprise,
                    '<div title="' . $r->titleClasse . '" class="al">' . $r->classe . '</div>',
                    $r->etudiant,
                    '<div class="ar">' . gl_format_number($r->montant) . '</div>',
                    '<div class="ac">' . $btn . '</div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $rs->numberOfPage,
            "recordsFiltered" => $n,
            "data" => $data
        );
        echo json_encode($output);
    }

    public function reprise_module($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $rs = new RecordSet();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id,concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                Order by description", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 and idFiliere = ? and idNiveau = ? 
                                                ", array($this->input->post("filiere"), $this->input->post("niveau")));
        $data["rstype"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 and idInstitution = ? 
                                                ", array($this->idInstitution));

        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $data["annee"] = 0;
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            }
        }
        if ($rs->isAuthorized(3001)) {
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reprise_module', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function reprise_module_moyenne($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $res = $rs->sql('Select  r.*, date_format(dateReprise, "%d/%m/%Y") as dateReprise, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                . 'from (dbs_inscription_reprise r, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =r.idSpecialite '
                . 'Where n.id = r.idNiveau and e.id=r.idEtudiant and r.idFiliere = f.id and r.id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data['reprise'] = $res[0];
            $data['detail'] = $rs->sql('Select r.*, concat(m.code, ": ", m.description) as description, coefficient, vh from dbs_inscription_reprise_module r, dbs_matiere m '
                    . 'WHERE m.id = r.idModule and r.idReprise = ? ', $this->input->post("id"));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reprise_module_moyenne', $data, TRUE)));
        }
    }

    public function reprise_module_moyenne_update() {
        $rs = new RecordSet();
        $module = $this->input->post("module");
        $moyenne = $this->input->post("moyenne");
        $n = sizeof($module);
        for ($i = 0; $i < $n; $i++) {
            $rs->update(array('moyenneReprise' => $moyenne[$i]), array(
                'idReprise' => $this->input->post("reprise"),
                'idModule' => $module[$i]
                    ), 'dbs_inscription_reprise_module');
        }
        print json_encode(array("status" => 'success'));
    }

    public function reprise_module_view($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $res = $rs->sql('Select  r.*, date_format(dateReprise, "%d/%m/%Y") as dateReprise, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                . 'from (dbs_inscription_reprise r, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =r.idSpecialite '
                . 'Where n.id = r.idNiveau and e.id=r.idEtudiant and r.idFiliere = f.id and r.id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data['reprise'] = $res[0];
            $data['detail'] = $rs->sql('Select r.*, concat(m.code, ": ", m.description) as description, coefficient, vh from dbs_inscription_reprise_module r, dbs_matiere m '
                    . 'WHERE m.id = r.idModule and r.idReprise = ? ', $this->input->post("id"));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reprise_module_view', $data, TRUE)));
        }
    }

    public function reprise_module_edit($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $data["rscharge"] = new RecordSet("Select id, libelle From dbs_finance_etudiant_charge_type Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        $res = $rs->sql('Select  r.*, date_format(dateReprise, "%d/%m/%Y") as dateReprise, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                . 'from (dbs_inscription_reprise r, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =r.idSpecialite '
                . 'Where n.id = r.idNiveau and e.id=r.idEtudiant and r.idFiliere = f.id and r.id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data['reprise'] = $res[0];
            $data['detail'] = $rs->sql('Select r.*, concat(m.code, ": ", m.description) as description, coefficient, vh from dbs_inscription_reprise_module r, dbs_matiere m '
                    . 'WHERE m.id = r.idModule and r.idReprise = ? ', $this->input->post("id"));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reprise_module_edit', $data, TRUE)));
        }
    }

    public function reprise_module_update($ajax = FALSE) {
        $rs = new RecordSet();
        $data = array(
            'idTypecharge' => $this->input->post("typecharge"),
            'dateReprise' => $rs->toDate($this->input->post("date_reprise")),
            'nombreModule' => $this->input->post("nbremodule"),
            'remarque' => $this->input->post("remarque"),
            'montant' => $rs->toNumeric($this->input->post("montantotal")),
            'updateBy' => $this->session->userdata('idUser'),
            'updatedOn' => date('Y-m-d'),
            'idInstitution' => $this->idInstitution
        );
        $res = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_inscription_reprise');
        if ($res) {
            $rs->delete(array('idReprise' => $this->input->post("id")), 'dbs_inscription_reprise_module');
            $module = $this->input->post("module");
            $prix_module = $this->input->post("prix_module");
            $n = sizeof($module);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idReprise' => $this->input->post("id"),
                    'idModule' => $module[$i],
                    'montant' => $rs->toNumeric($prix_module[$i]),
                        ), 'dbs_inscription_reprise_module');
            }
            print json_encode(array("status" => 'success'));
        } else {
            print json_encode(array("status" => 'fail'));
        }
    }

    public function reprise_module_delete($ajax = FALSE) {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post("id")), 'dbs_inscription_reprise');
        $rs->delete(array('idReprise' => $this->input->post("id")), 'dbs_inscription_reprise_module');
        print json_encode(array("status" => 'success'));
    }

    public function reprise_module_new($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3008)) {
                    $data["annee"] = $currentYear[0];
                    $data["rscharge"] = new RecordSet("Select id, libelle From dbs_finance_etudiant_charge_type Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
                    $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reprise_module_new', $data, TRUE)));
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

    public function reprise_module_note($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $data['module'] = $this->input->post("module");
        $data['reprise'] = $this->input->post("reprise");
        $data['moyenneExamen'] = $this->input->post("moyenneExamen");
        $data['evaluation'] = $rs->sql('Select code, note, date_format(dateComposition, "%d/%m/%Y") as dateComposition from dbs_evaluation e, dbs_inscription_reprise_module_note mn '
                . 'where mn.idEvaluation = e.id and mn.idModule = ? and mn.idReprise = ?', array($data['module'], $data['reprise']));
        $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reprise_module_note', $data, TRUE), "footer" => $footer));
    }

    public function reprise_module_add_module($ajax = FALSE) {
        $data['annee'] = $this->input->post("annee");
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $data["rstype"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 and idInstitution = ? 
                                                ", array($this->idInstitution));
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
        $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="reprise_module_insert_row(this)">' . $this->lang->line('inserer') . '</button>';

        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reprise_module_add_module', $data, TRUE), "footer" => $footer));
    }

    public function reprise_module_save($ajax = FALSE) {
        $rs = new RecordSet();
        $specialite = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }
        $data = array(
            'numReprise' => $rs->auto_gen_serial_number('prefixeNumreprise', 'numReprise'),
            'remarque' => $this->input->post("remarque"),
            'idAnnee' => $this->input->post("annee"),
            'idEtudiant' => $this->input->post("etudiant"),
            'idFiliere' => $this->input->post("filiere"),
            'idNiveau' => $this->input->post("niveau"),
            'idTypecharge' => $this->input->post("typecharge"),
            'idSpecialite' => $specialite,
            'idAnnee' => $this->input->post("annee"),
            'dateReprise' => $rs->toDate($this->input->post("date_reprise")),
            'nombreModule' => $this->input->post("nbremodule"),
            'montant' => $rs->toNumeric($this->input->post("montantotal")),
            'createdBy' => $this->session->userdata('idUser'),
            'idInstitution' => $this->idInstitution
        );
        $res = $rs->insert($data, 'dbs_inscription_reprise');
        if ($res) {
            $module = $this->input->post("module");
            $prix_module = $this->input->post("prix_module");
            $n = sizeof($module);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idReprise' => $res,
                    'idModule' => $module[$i],
                    'montant' => $rs->toNumeric($prix_module[$i]),
                        ), 'dbs_inscription_reprise_module');
            }
            print json_encode(array("status" => 'success'));
        } else {
            print json_encode(array("status" => 'fail'));
        }
    }

    public function reprise_module_confirm($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_inscription_reprise where id = ?', $this->input->post("id"));
        $idCharge = $rs->insert(array(
            'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
            'idEtudiant' => $res[0]->idEtudiant,
            'idAnnee' => $res[0]->idAnnee,
            'idFiliere' => $res[0]->idFiliere,
            'idNiveau' => $res[0]->idNiveau,
            'idSpecialite' => $res[0]->idSpecialite,
            'idType' => $res[0]->idTypecharge,
            'remarque' => '-|- N°Reprise ' . $res[0]->numReprise,
            'montant' => $res[0]->montant,
            'dateCharge' => date('Y-m-d'),
            'createdBy' => $this->session->userdata('idUser')
                ), 'dbs_finance_etudiant_charge');
        $data = array(
            'idCharge' => $idCharge,
            'updateBy' => $this->session->userdata('idUser'),
            'updatedOn' => date('Y-m-d'),
            'isConfirmed' => 1,
        );
        $res = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_inscription_reprise');
        print json_encode(array("status" => 'success'));
    }

    public function reprise_module_calcul_moyenne() {
        $rs = new RecordSet();
        $reprise = $this->input->post("reprise");
        $n = sizeof($reprise);
        $fomule = $rs->sql('Select fomuleMoyenne from dbs_institution where id = ?', $this->session->userdata('idInstitution'));
        $min_moy = $this->config->item('moyenne_validation_matiere');

        switch ($this->input->post("option")) {
            case '1':
                for ($i = 0; $i < $n; $i++) {
                    //moyenne matiere
                    $rs->query("Update dbs_inscription_reprise_module set moyenneReprise = 
                                        (SELECT SUM(moyenne*pourcentage/100) AS moyenne
                                            FROM (
                                                    SELECT round(SUM(ifnull(note,0))/count(note),2) AS moyenne, idEtudiant, idType, e.idMatiere, pourcentage
                                                    FROM dbs_evaluation e, dbs_inscription_reprise_module_note n, dbs_evaluation_type t, dbs_inscription_reprise r
                                                    WHERE t.id = e.idType and e.id = n.idEvaluation and n.idReprise = r.id and r.id = ? 
                                                    GROUP BY r.idEtudiant, e.idType, e.idMatiere
                                                ) AS ta
                                                where dbs_inscription_reprise_module.idReprise = ? and ta.idMatiere = dbs_inscription_reprise_module.idModule), moyenneEvaluation = moyenneReprise
                                           WHERE dbs_inscription_reprise_module.idReprise = ? 
                                       ", array($reprise[$i], $reprise[$i], $reprise[$i]));

                    $exam = $rs->sql('Select id, pourcentage from dbs_examen e, dbs_inscription_reprise_module rm where e.id=rm.idExamen and rm.idReprise = ? ', array($reprise[$i]));
                    if ($exam) {
                        $pex = $exam[0]->pourcentage / 100;
                        $pev = (100 - $exam[0]->pourcentage) / 100;
                        $rs->query('Update  dbs_inscription_reprise_module set moyenneExamen = '
                                . '(moyenneExamen*' . $pex . '), moyenneEvaluation = moyenneEvaluation*' . $pev . ', moyenneReprise = moyenneExamen+moyenneEvaluation '
                                . 'where idReprise = ? ', array($reprise[$i]));
                    }
                }
                break;
            case '2':
                for ($i = 0; $i < $n; $i++) {
                    $res = $rs->sql('Select distinct m.idFiliere, m.idNiveau, m.idSpecialite, em.idAnnee, mataf.idPeriode, r.idEtudiant from dbs_inscription_reprise r, dbs_inscription_reprise_module rm, dbs_matiere m, dbs_matiere_affectation mataf, dbs_etudiant_matiere em '
                            . 'where mataf.idMatiere = m.id and mataf.idAnnee = mataf.idAnnee and  rm.idReprise = r.id and rm.idModule = m.id and em.idEtudiant = r.idEtudiant and em.idMatiere = m.id and r.id = ? ', $reprise[$i]);
                    if ($res) {
                        foreach ($res as $row) {
                            $rs->query('Update dbs_inscription_reprise_module set moyenneActuelle = (Select moy_finale dbs_etudiant_matiere WHERE idMatiere =idModule and idEtudiant = ? and idAnnee = ? ) where idReprise = ? ', array($row->idEtudiant, $row->idAnnee, $reprise[$i]));
                            $rs->query('Update dbs_etudiant_matiere set moy_finale = (Select moyenneReprise from dbs_inscription_reprise_module WHERE idMatiere = idModule and  idReprise = ? ) where idEtudiant = ? and idAnnee = ?', array($reprise[$i], $row->idEtudiant, $row->idAnnee));

                            //moyenne ue 
                            $rs->query("DELETE from dbs_moyenne_ue WHERE  idUe in (Select distinct from dbs_matiere m, dbs_inscription_reprise_module rm where rm.idModule = m.id and rm.idReprise = ? ) and idEtudiant in (Select idEtudiant from dbs_inscription_reprise where id = ? )", array($reprise[$i], $reprise[$i]));
                            $rs->query("Insert into dbs_moyenne_ue  (idEtudiant, idUe, idPeriode, idAnnee, moy_auto, moy_normal, moy_finale)
                                        SELECT em.idEtudiant, idUe, mataf.idPeriode, em.idAnnee, 
                                            round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_1, 
                                            round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_2, 
                                            round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_3
                                        FROM dbs_etudiant_matiere em, dbs_matiere m, dbs_matiere_affectation mataf, dbs_inscription_reprise_module rm
                                        WHERE mataf.idMatiere = m.id and mataf.idAnnee = em.idAnnee and rm.idEtudiant = em.idEtudiant  em.idMatiere = m.id and rm.idReprise =? 
                                        GROUP BY em.idEtudiant, m.idUe, em.idAnnee
                                        ", array($reprise[$i]));

                            $rs->query('Delete from dbs_moyenne_periodique where idEtudiant = ? and idPeriode =? and idAnnee =? ', array($row->idEtudiant, $row->idPeriode, $row->idAnnee));
                            $rs->query("Insert into dbs_moyenne_periodique  (idEtudiant, idPeriode, idAnnee, moy_auto, moy_finale, mention, resultat, isValidated)
                                        SELECT em.idEtudiant, ? as idPeriode, ? as idAnnee, 
                                            round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_1, 
                                            round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_2, 
                                            (Select libelle from dbs_mention where round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) between noteMini and noteMax limit 0,1) as mention,
                                            if(round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) < $min_moy OR (Select count(*) from dbs_etudiant_matiere em1 where em1.moy_finale = 0 and em1.idAnnee = ins.idAnnee and em1.idEtudiant = ins.idEtudiant and em1.idMatiere in (Select id from dbs_matiere m, dbs_matiere_affectation mataf where mataf.idMatiere = m.id and mataf.idAnnee = $row->idAnnee and m.idFiliere =? and m.idNiveau = ? and m.idSpecialite = ? and mataf.idPeriode = ?)) > 0, 'Ajourné(e)', 'Admis(e)') as resultat,
                                            if(round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) < $min_moy OR (Select count(*) from dbs_etudiant_matiere em1 where em1.moy_finale = 0 and em1.idAnnee = ins.idAnnee and em1.idEtudiant = ins.idEtudiant and em1.idMatiere in (Select id from dbs_matiere m, dbs_matiere_affectation mataf where mataf.idMatiere = m.id and mataf.idAnnee = $row->idAnnee and m.idFiliere =? and m.idNiveau = ? and m.idSpecialite = ? and mataf.idPeriode = ?)) > 0, 0, 1) as isValidated
                                        FROM dbs_etudiant_matiere em, dbs_matiere m, dbs_matiere_affectation mataf
                                        WHERE mataf.idMatiere = m.id and mataf.idAnnee = em.idAnnee and  em.idEtudiant = ?  em.idMatiere = m.id and m.idSpecialite = ? and m.idNiveau = ? and m.idFiliere = ? and mataf.idPeriode = ?
                                        ", array($row->idPeriode, $row->idAnnee, $row->idEtudiant, $row->idSpecialite, $row->idNiveau, $row->idFiliere, $row->idPeriode));
                        }
                    }
                }
                break;
        }
        print json_encode(array("status" => "success"));
    }

    ///

    public function datatable_prevalidation_module() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and p.idAnnee = ? ';
        $para = array($this->input->post("annee"));
        if ($this->input->post("filiere") > 0) {
            $and .= ' and p.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and p.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and p.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        if (empty($this->input->post('search')['value'])) {
            $query = 'Select  p.*, date_format(dateValidation, "%d/%m/%Y") as dateValidation, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                    . 'from (dbs_inscription_prevalidation p, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =p.idSpecialite '
                    . 'Where n.id = p.idNiveau and e.id=p.idEtudiant and p.idFiliere = f.id ' . $and . ' ORDER BY p.createdOn DESC';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'Select  p.*, date_format(dateValidation, "%d/%m/%Y") as dateValidation, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                    . 'from (dbs_inscription_prevalidation p, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =p.idSpecialite '
                    . 'Where n.id = p.idNiveau and e.id=p.idEtudiant and p.idFiliere = f.id ' . $and . ' AND (p.numPrevalidation like ? or matricule like ? or concat(e.nom, " ",e.prenom) like ? or tel like ? or email like ? or concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) like ? ) ORDER BY p.createdOn DESC';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $delete = ' onclick = "prevalidation_module_conf_delete(this)" ';
                $edit = ' onclick = "prevalidation_module_edit(' . $r->id . ')" ';
                $conf = ' onclick = "conf_conf(this)" ';
                if ($r->isConfirmed) {
                    $delete = ' class="disabled" ';
                    $edit = ' class="disabled" ';
                    $conf = ' class="disabled" ';
                }

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a data-id="' . $r->id . '" title="' . $this->lang->line('afficherdetails') . '" onclick="prevalidation_module_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('afficherdetails') . '</a></li>
                                    <li class="divider"></li>  
                                    <li><a data-id="' . $r->id . '" href="javascript:" ' . $edit . '><i class="fa fa-edit"></i> ' . $this->lang->line('modification') . '</a></li>
                                    <li><a data-id="' . $r->id . '" data-etudiant="' . $r->idEtudiant . '" data-annee="' . $r->idAnnee . '"  id="btn_conf_' . $r->id . '" href="javascript:" ' . $conf . '><i class="fa fa-thumbs-o-up"></i> ' . $this->lang->line('confirm') . '</a></li>
                                    <li class="divider"></li> 
                                    <li><a  data-id="' . $r->id . '" title="' . $this->lang->line('delete') . '" id="btn_del_' . $r->id . '"  href="javascript:" ' . $delete . '><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->dateValidation,
                    $r->numPrevalidation,
                    '<div title="' . $r->titleClasse . '" class="al">' . $r->classe . '</div>',
                    $r->etudiant,
                    '<div class="ac">' . gl_format_number($r->nombreModule) . '</div>',
                    '<div class="ac">' . $btn . '</div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $rs->numberOfPage,
            "recordsFiltered" => $n,
            "data" => $data
        );
        echo json_encode($output);
    }

    public function prevalidation_module($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $rs = new RecordSet();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id,concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                Order by description", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 and idFiliere = ? and idNiveau = ? 
                                                ", array($this->input->post("filiere"), $this->input->post("niveau")));
        $data["rstype"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 and idInstitution = ? 
                                                ", array($this->idInstitution));

        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $data["annee"] = 0;
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            }
        }
        if ($rs->isAuthorized(3001)) {
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/prevalidation_module', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function prevalidation_module_view($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $res = $rs->sql('Select  r.*, date_format(dateValidation, "%d/%m/%Y") as dateValidation, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                . 'from (dbs_inscription_prevalidation r, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =r.idSpecialite '
                . 'Where n.id = r.idNiveau and e.id=r.idEtudiant and r.idFiliere = f.id and r.id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data['prevalidation_module'] = $res[0];
            $data['detail'] = $rs->sql('Select r.*, concat(m.code, ": ", m.description) as description, coefficient, vh from dbs_inscription_prevalidation_module r, dbs_matiere m '
                    . 'WHERE m.id = r.idModule and r.idPrevalidation = ? ', $this->input->post("id"));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/prevalidation_module_view', $data, TRUE)));
        }
    }

    public function prevalidation_module_edit($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $res = $rs->sql('Select  r.*, date_format(dateValidation, "%d/%m/%Y") as dateValidation, e.matricule, concat(e.matricule, ": ",e.nom, " ",e.prenom) as etudiant, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                . 'from (dbs_inscription_prevalidation r, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =r.idSpecialite '
                . 'Where n.id = r.idNiveau and e.id=r.idEtudiant and r.idFiliere = f.id and r.id = ? ', $this->input->post("id"));
        if ($ajax) {
            $data["rsmodule"] = new RecordSet('Select DISTINCT m.id, m.code, concat(m.code, ": ",m.description) as description, m.coefficient, m.vh '
                    . 'from dbs_matiere m, dbs_etudiant_matiere em where em.idMatiere = m.id and em.idEtudiant = ? and em.idAnnee = ? ', array($res[0]->idEtudiant, $res[0]->idAnnee));
            $data['prevalidation_module'] = $res[0];
            $data['detail'] = $rs->sql('Select r.*, concat(m.code, ": ", m.description) as description, coefficient, vh from dbs_inscription_prevalidation_module r, dbs_matiere m '
                    . 'WHERE m.id = r.idModule and r.idPrevalidation = ? ', $this->input->post("id"));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/prevalidation_module_edit', $data, TRUE)));
        }
    }

    public function prevalidation_module_update($ajax = FALSE) {
        $rs = new RecordSet();
        $data = array(
            'dateValidation' => $rs->toDate($this->input->post("date")),
            'nombreModule' => $this->input->post("nbremodule"),
            'remarque' => $this->input->post("remarque"),
            'updateBy' => $this->session->userdata('idUser'),
            'updatedOn' => date('Y-m-d')
        );
        $res = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_inscription_prevalidation');
        if ($res) {
            $rs->delete(array('idPrevalidation' => $this->input->post("id")), 'dbs_inscription_prevalidation_module');
            $module = $this->input->post("module");
            $moyenne = $this->input->post("moyenne");
            $n = sizeof($module);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idPrevalidation' => $this->input->post("id"),
                    'idModule' => $module[$i],
                    'moyenne' => $rs->toNumeric($moyenne[$i]),
                        ), 'dbs_inscription_prevalidation_module');
            }
            print json_encode(array("status" => 'success'));
        } else {
            print json_encode(array("status" => 'fail'));
        }
    }

    public function prevalidation_module_delete($ajax = FALSE) {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post("id")), 'dbs_inscription_prevalidation');
        $rs->delete(array('idPrevalidation' => $this->input->post("id")), 'dbs_inscription_prevalidation_module');
        print json_encode(array("status" => 'success'));
    }

    public function prevalidation_module_new($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3008)) {
                    $data["annee"] = $currentYear[0];
                    $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/prevalidation_module_new', $data, TRUE)));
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

    public function prevalidation_module_save($ajax = FALSE) {
        $rs = new RecordSet();
        $specialite = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }
        $data = array(
            'numPrevalidation' => $rs->auto_gen_serial_number('prefixNumprevalisation', 'numPrevalidation'),
            'remarque' => $this->input->post("remarque"),
            'idAnnee' => $this->input->post("annee"),
            'idEtudiant' => $this->input->post("etudiant"),
            'idFiliere' => $this->input->post("filiere"),
            'idNiveau' => $this->input->post("niveau"),
            'idSpecialite' => $specialite,
            'idAnnee' => $this->input->post("annee"),
            'dateValidation' => $rs->toDate($this->input->post("date")),
            'nombreModule' => $this->input->post("nbremodule"),
            'createdBy' => $this->session->userdata('idUser'),
            'idInstitution' => $this->idInstitution
        );
        $res = $rs->insert($data, 'dbs_inscription_prevalidation');
        if ($res) {
            $module = $this->input->post("module");
            $moyenne = $this->input->post("moyenne");
            $n = sizeof($module);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idPrevalidation' => $res,
                    'idModule' => $module[$i],
                    'moyenne' => $rs->toNumeric($moyenne[$i]),
                        ), 'dbs_inscription_prevalidation_module');
            }
            print json_encode(array("status" => 'success'));
        } else {
            print json_encode(array("status" => 'fail'));
        }
    }

    public function prevalidation_module_confirm($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->query('DELETE FROM dbs_etudiant_matiere WHERE idEtudiant = ? and idAnnee = ? and idMatiere in (Select idModule from dbs_inscription_prevalidation_module where idPrevalidation = ? )', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("id")));
        $data = array(
            'updateBy' => $this->session->userdata('idUser'),
            'updatedOn' => date('Y-m-d'),
            'isConfirmed' => 1,
        );
        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_inscription_prevalidation');

        print json_encode(array("status" => 'success'));
    }

    ///

    public function datatable_inscription() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and i.idAnnee = ? ';
        $para = array($this->input->post("annee"));
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and i.dateInscrit between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }
        if ($this->input->post("filiere") > 0) {
            $and .= ' and i.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and i.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and i.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        if ($this->input->post("type_inscription") > 0) {
            $and .= ' and i.idTypeinscription = ? ';
            $para[] = $this->input->post("type_inscription");
        }
        if ($this->input->post("paysorigine") > 0) {
            $and .= ' and e.idPaysnaiss = ? ';
            $para[] = $this->input->post("paysorigine");
        }
        if ($this->input->post("nationalite") > 0) {
            $and .= ' and e.idNation = ? ';
            $para[] = $this->input->post("nationalite");
        }
        if ($this->input->post("bourse") > 0) {
            $and .= ' and i.idBourse = ? ';
            $para[] = $this->input->post("bourse");
        }
        if ($this->input->post("hasBourse") != '') {
            $and .= ' and i.hasBourse = ? ';
            $para[] = $this->input->post("hasBourse");
        }

        if (empty($this->input->post('search')['value'])) {
            $query = 'Select  i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse, creditSms '
                    . 'from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                    . 'Where n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id ' . $and . ' ORDER BY i.createdOn DESC';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'Select  i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse, creditSms '
                    . 'from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                    . 'Where n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id ' . $and . ' AND (matricule like ? or concat(e.nom, " ",e.prenom) like ? or tel like ? or email like ? or date_format(dateNaiss, "%d/%m/%Y") like ? or  concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) like ? ) ORDER BY i.createdOn DESC';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $attestation = '<li><a data-isConfirmed="' . $r->isConfirmed . '" data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" title="' . $this->lang->line('attestation') . '" id="btn_attestation_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '" onclick="get_fiche_preattestation(this)" href="javascript:"><i class="fa fa-shield"></i> ' . $this->lang->line('attestation') . '</a></li>';
                $valider = '<li><a id="btn_val_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '"  class="statut_inscription" data-status="1" data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '"  onclick="conf_upd_statut(this)" href="javascript:"><i class="fa fa-check-square-o"></i> ' . $this->lang->line('valider') . '</a></li>';
                if ($r->isConfirmed) {
                    $attestation = '<li><a data-isConfirmed="' . $r->isConfirmed . '" data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" title="' . $this->lang->line('attestation') . '" id="btn_attestation_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '" onclick="get_fiche_attestation(this)" href="javascript:"><i class="fa fa-shield"></i> ' . $this->lang->line('attestation') . '</a></li>';
                    $valider = '<li><a id="btn_val_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '" class="statut_inscription" data-status="0" data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" onclick="conf_upd_statut(this)" href="javascript:"><i class="fa fa-minus-square"></i> ' . $this->lang->line('invalider') . '</a></li>';
                }
                $certi = '';
                if ($rs->isAuthorized('3012')) {
                    $certi = '<li><a data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" title="' . $this->lang->line('certificat') . '" id="btn_cert_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '"  href="javascript:" onclick="rpt_get_certificaticat(this)"><i class="fa fa-legal"></i> ' . $this->lang->line('certificat') . '</a></li>';
                }

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" title="' . $this->lang->line('ficheinscription') . '" id="btn_fiche_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '" onclick="get_fiche_inscription(this)" href="javascript:"><i class="fa fa-file-text-o"></i> ' . $this->lang->line('ficheinscription') . '</a></li>
                                    ' . $attestation . '
                                    ' . $certi . '
                                    <li class="divider"></li>
                                    <li><a data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" data-idNiveau="' . $r->idNiveau . '" data-idSpecialite="' . $r->idSpecialite . '" data-idTypeinscription="' . $r->idTypeinscription . '" data-hasBourse="' . $r->hasBourse . '" title="' . $this->lang->line('edit') . '" id="btn_edit_fil_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '"  href="javascript:" onclick="inscription_edit(this)"><i class="fa fa-edit"></i> ' . $this->lang->line('modifier') . '</a></li>
                                    <li><a data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" title="' . $this->lang->line('changerclasse') . '" id="btn_change_fil_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '"  href="javascript:" onclick="changement_classe(this)"><i class="fa fa-exchange"></i> ' . $this->lang->line('changerclasse') . '</a></li>
                                    <li><a data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" title="' . $this->lang->line('abandonner') . '" id="btn_ban_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '"  href="javascript:" onclick="abandon_inscription(this)"><i class="fa fa-ban"></i> ' . $this->lang->line('abandonner') . '</a></li>
                                    <li><a data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-etudiant="' . $r->idEtudiant . '" title="' . $this->lang->line('annuler') . '" id="btn_del_' . $r->idAnnee . $r->idFiliere . $r->idEtudiant . '"  href="javascript:" onclick="del_inscription(this)"><i class="fa fa-trash-o"></i> ' . $this->lang->line('annuler') . '</a></li>
                                    <li class="divider"></li>
                                    ' . $valider . '
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->dateInscrit,
                    '<div title="' . $r->titleClasse . '" class="al">' . $r->classe . '</div>',
                    $r->matricule,
                    $r->nompren,
                    '<div class="ac">' . $r->creditSms . '</div>',
                    '<div class="ac">' . $btn . '</div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $rs->numberOfPage,
            "recordsFiltered" => $n,
            "data" => $data
        );
        echo json_encode($output);
    }

    public function inscription($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $rs = new RecordSet();
        $data["rsBourse"] = new RecordSet("Select id, concat(code, ' - ',libelle) as bourse From dbs_bourse Where isDeleted =0 and isActivated = 1");
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id,concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                Order by description", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 and idFiliere = ? and idNiveau = ? 
                                                ", array($this->input->post("filiere"), $this->input->post("niveau")));
        $data["rstype"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 and idInstitution = ? 
                                                ", array($this->idInstitution));
        $data["rsnation"] = new RecordSet("Select id,  description
                                                        From dbs_nationalite
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
        $data["rspaysorigine"] = new RecordSet("Select id,  description
                                                        From dbs_pays
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
        $data['dd'] = $this->input->post("dd");
        $data['df'] = $this->input->post("df");
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $data['type'] = $this->input->post("type");

        $data['type_inscription'] = $this->input->post("type_inscription");
        $data['hasBourse'] = $this->input->post("hasBourse");
        $data['paysorigine'] = $this->input->post("paysorigine");
        $data['nationalite'] = $this->input->post("nationalite");
        $data['bourse'] = $this->input->post("bourse");

        $data["annee"] = 0;
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            }
        }
        if ($rs->isAuthorized(3001)) {
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function inscription_excel() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $specialite = $this->input->get("specialite");
        if (is_null($specialite)) {
            $specialite = 0;
        }

        $para = array($this->input->get("annee"));
        $and = '';

        if ($this->input->get("filiere") > 0) {
            $and .= ' and ins.idFiliere = ? ';
            $para[] = $this->input->get("filiere");
        }
        if ($this->input->get("niveau") > 0) {
            $and .= ' and ins.idNiveau = ? ';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and ins.idSpecialite = ? ';
            $para[] = $this->input->get("specialite");
        }
        if ($this->input->get("dd") != '' && $this->input->get("df") != '') {
            $and .= ' and ins.dateInscrit Between ? and ? ';
            $para[] = $rs->toDate($this->input->get("dd"));
            $para[] = $rs->toDate($this->input->get("df"));
        }
        if ($this->input->get("type_inscription") > 0) {
            $and .= ' and ins.idTypeinscription = ? ';
            $para[] = $this->input->get("type_inscription");
        }
        if ($this->input->get("paysorigine") > 0) {
            $and .= ' and e.idPaysnaiss = ? ';
            $para[] = $this->input->get("paysorigine");
        }
        if ($this->input->get("nationalite") > 0) {
            $and .= ' and e.idNation = ? ';
            $para[] = $this->input->get("nationalite");
        }
        if ($this->input->get("bourse") > 0) {
            $and .= ' and ins.idBourse = ? ';
            $para[] = $this->input->get("bourse");
        }
        if ($this->input->get("hasBourse") != '') {
            $and .= ' and ins.hasBourse = ? ';
            $para[] = $this->input->get("hasBourse");
        }
        $res = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, nom, prenom, email, tel, nomTuteur, contactTuteur, lieuNaiss, date_format(dateNaiss, '%d/%m/%Y') as dateNaiss, n.description as nationalite, sexe,
                    date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, totalVersement, totalRemise, totalCharge, netapayer,
                    concat(niv.code, ' - ',f.code,if(s.code is null,'',concat(' | ',s.code))) as classe, f.description as filiere, n.description as niveau, s.libelle as specialite
                  FROM ((dbs_etudiant e, dbs_inscription ins, dbs_filiere f, dbs_niveau niv) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite) left outer join dbs_nationalite n on n.id = e.idNation 
                  WHERE niv.id = ins.idNiveau and ins.idFiliere = f.id and e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idAnnee = ? " . $and . "
                  order by ins.idFiliere, ins.idNiveau, ins.idSpecialite, e.nom, e.prenom ", $para);

        $this->load->library('excel');
        $f = $this->excel->create_file();
        $head = array("Matricule", "Nom", "Prenom", "Date de naissance", "Lieu de naissance", "Nationalité", "Tel", "Genre", 'Date inscription', 'Total charge', 'Total remise', 'Net a payer', 'Total versement', 'Code classe', 'Filière', 'Niveau', 'Specialité');
        $f->add_sheet($res, array("matricule", "nom", 'prenom', 'dateNaiss', 'lieuNaiss', 'nationalite', 'tel', 'sexe', 'dateInscrit', 'totalCharge', 'totalRemise', 'netapayer', 'totalVersement', 'classe', 'filiere', 'niveau', 'specialite'), $head, 65, 5);
        $f->auto_resize_column(array('A', 'B', 'C'));

        $f->set_cell_value('A1', 'Filière');
        $f->set_cell_value('A2', 'Niveau');
        $f->set_cell_value('A3', 'Spécialité');
        $f->set_cell_value('B1', $this->input->get("txtfiliere"));
        $f->set_cell_value('B2', $this->input->get("txtniveau"));
        $f->set_cell_value('B3', $this->input->get("txtspecialite"));

        $f->merge_cell('B1:H1');
        $f->merge_cell('B2:H2');
        $f->merge_cell('B3:H3');

        $f->save();
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=etudiant_' . '.xls');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        ob_clean();
        flush();
        readfile($f->new_file_path);
        exit;
    }

    public function inscription_new($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3001)) {
                    $data['disabled'] = ($rs->isAuthorized(5007) && $rs->isAuthorized(5021)) ? '' : 'disabled';
                    $data["scholaryear"] = $currentYear[0]->description;
                    $data["idyear"] = $currentYear[0]->id;
                    $data["rsBourse"] = new RecordSet("Select id, concat(code, ' - ',libelle) as bourse From dbs_bourse Where isDeleted =0 and isActivated = 1");
                    $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["nationalite"] = new RecordSet("Select id, description
                                                            From dbs_nationalite
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $idInstitution);
                    $data["pays"] = new RecordSet("Select id, description
                                                            From dbs_pays
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $idInstitution);
                    $data["rstype"] = new RecordSet("Select id, concat(code,': ',libelle) as libelle
                                                            From dbs_type_inscription
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $idInstitution);
                    $data["rstypecharge"] = new RecordSet("Select id, libelle
                                                From dbs_finance_etudiant_charge_type
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by libelle", $idInstitution);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_new', $data, TRUE)));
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

    public function inscription_save() {
        $rs = new RecordSet();
        $data = $rs->getFormdata(array("ine", "nom", "prenom", "sexe", "lieuNaiss", "email", "tel", "tel2", "nomTuteur", "lienParente", "emailTuteur", "occupationTuteur", "adresseDomicile", "idNation", "idPaysnaiss"));
        $data["matricule"] = $this->etudiant_update_matricule_new();

        if ($this->input->post("matricule")) {
            $data["matricule"] = $this->input->post("matricule");
        }

        $data["password"] = md5($data["matricule"]);
        $data["contactTuteur"] = preg_replace("/[^0-9]/", "", $this->input->post("contactTuteur"));
        $data["passwordTuteur"] = md5('tuteur');

        $data["dateNaiss"] = $rs->toDate($this->input->post("dateNaiss"));
        $data ["idInstitution"] = $this->session->userdata('idInstitution');
        $data ["createdBy"] = $this->session->userdata('idUser');
        $specialite = 0;
        $idBourseclasse = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }
        if (!$this->input->post("idNation") > 0) {
            $data["idNation"] = 1;
        }
        if (isset($_FILES["avatar_file"]) && $_FILES["avatar_file"]["error"] == 0) {
            $this->load->model('general/ImageResizer');
            $fname = 'etud_' . date('YmdHis') . '.' . pathinfo($_FILES["avatar_file"]["name"], PATHINFO_EXTENSION);
            new ImageResizer('dbfiles/etudiant_profile/' . $fname, $_POST['avatar_data'], $_FILES['avatar_file']);
            $data['picture'] = $fname;
        }
        $status = $rs->insert($data, "dbs_etudiant");
        if ($status) {
            $montantFrais = $rs->toNumeric($this->input->post("frais_total"));
            $hasBourse = $this->input->post("hasBourse");
            $bourse = $this->input->post("idBourse");
            if ($this->input->post("hasBourse")) {
                $res = $rs->sql('Select * from dbs_bourse_classe where idFiliere = ? and idNiveau = ? and idSpecialite = ? and idTypeinscription = ? and idBourse = ? ',
                        array($this->input->post("filiere"), $this->input->post("niveau"), $specialite, $this->input->post("type"), $bourse));
                if ($res) {
                    $montantFrais = $res[0]->montantNonprisencpt;
                    $idBourseclasse = $res[0]->id;
                } else {
                    $hasBourse = 0;
                    $bourse = null;
                }
            }
            $s = 1;
            $this->load->model('journal_model');
            $this->journal_model->etudiant_generate_compte($status, $data["matricule"] . ' | ' . $this->input->post("nom") . ' ' . $this->input->post("prenom"));

            $res = $rs->insert(array(
                "idEtudiant" => $status,
                "idAnnee" => $this->input->post("annee"),
                "idFiliere" => $this->input->post("filiere"),
                "idNiveau" => $this->input->post("niveau"),
                "idSpecialite" => $specialite,
                "idTypeinscription" => $this->input->post("type"),
                "dateInscrit" => $rs->toDate($this->input->post("dateInscrit")),
                "isConfirmed" => $this->input->post("isConfirmed"),
                "hasBourse" => $hasBourse,
                "idBourse" => $bourse,
                "totalCharge" => $montantFrais,
                "solde" => $montantFrais,
                "scolarite_annee_en_cours" => $montantFrais,
                "netapayer" => $montantFrais
                    ), "dbs_inscription");

            $sql = 'Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                    select ' . $status . ' as idEtudiant,  id as idMatiere, ' . $this->input->post("annee") . '
                     From dbs_matiere m, dbs_matiere_affectation ma where ma.idMatiere = m.id and ma.idAnnee = ? and idFiliere = ? and idNiveau = ? and idSpecialite = ? 
                    ';
            $rs->query($sql, array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $specialite));
            if ($idBourseclasse == 0) {
                $charge = $this->input->post("charge");
                $montant = $this->input->post("montant");
                $n = sizeof($charge);
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                        'idEtudiant' => $status,
                        'idAnnee' => $this->input->post("annee"),
                        'idFiliere' => $this->input->post("filiere"),
                        'idNiveau' => $this->input->post("niveau"),
                        'idSpecialite' => $specialite,
                        'idType' => $charge[$i],
                        'remarque' => '-|-',
                        'montant' => $rs->toNumeric($montant[$i]),
                        'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                        'createdBy' => $this->session->userdata('idUser')
                    );
                    $rs->insert($data, 'dbs_finance_etudiant_charge');
                }
            } else {
                $res = $rs->sql('Select * from dbs_bourse_classe_charge where montantPartetudiant > 0 and idBourseclasse = ?', $idBourseclasse);
                if ($res) {
                    $n = sizeof($res);
                    for ($i = 0; $i < $n; $i++) {
                        $data = array(
                            'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                            'idEtudiant' => $status,
                            'idAnnee' => $this->input->post("annee"),
                            'idFiliere' => $this->input->post("filiere"),
                            'idNiveau' => $this->input->post("niveau"),
                            'idSpecialite' => $specialite,
                            'idType' => $res[$i]->idCharge,
                            'remarque' => '-|-',
                            'montant' => $res[$i]->montantPartetudiant,
                            'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                            'createdBy' => $this->session->userdata('idUser')
                        );
                        $rs->insert($data, 'dbs_finance_etudiant_charge');
                    }
                }
            }

            $cursus_institut = $this->input->post("cursus_institut");
            $cursus_annee = $this->input->post("cursus_annee");
            $cursus_niveau = $this->input->post("cursus_niveau");
            $cursus_filiere = $this->input->post("cursus_filiere");
            $cursus_resultat = $this->input->post("cursus_resultat");
            $cursus_pays = $this->input->post("cursus_pays");
            $cursus_ville = $this->input->post("cursus_ville");

            if ($cursus_institut) {
                $n = sizeof($cursus_institut);
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        'idEtudiant' => $status,
                        'pays' => $cursus_pays[$i],
                        'ville' => $cursus_ville[$i],
                        'universite' => $cursus_institut[$i],
                        'annee' => $cursus_annee[$i],
                        'filiere' => $cursus_filiere[$i],
                        'niveau' => $cursus_niveau[$i],
                        'resultat' => $cursus_resultat[$i]
                    );
                    $rs->insert($data, 'dbs_etudiant_cursus');
                }
            }

            if ($this->input->post("fj_titre")) {
                $n = sizeof($this->input->post("fj_titre"));
                $output_dir = "dbfiles/etudiant_document/";
                $allowed_doc = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt');
                for ($i = 0; $i < $n; $i++) {
                    if ($_FILES["tj_file"]["error"][$i] == 0) {
                        $ext = smarti_validate_upload_ext($_FILES["tj_file"]["name"][$i], $allowed_doc);
                        if ($ext === FALSE) {
                            continue;
                        }
                        $fname = "doc_" . date('YmdHis') . '_' . $i . '_.' . $ext;
                        $data = array(
                            "titre" => $this->input->post("fj_titre")[$i],
                            'fname' => $fname,
                            'idEtudiant' => $status
                        );
                        $rs->insert($data, 'dbs_etudiant_document');
                        @move_uploaded_file($_FILES["tj_file"]["tmp_name"][$i], $output_dir . $fname);
                    }
                }
            }

            if ($res) {
                $s = 2;
            }
            print json_encode(array("status" => "success", "step" => $s, "code" => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function inscription_statut() {
        $rs = new RecordSet();
        $where = array(
            "idFiliere" => $this->input->post("filiere"),
            "idAnnee" => $this->input->post("annee"),
            "idEtudiant" => $this->input->post("etudiant")
        );
        $status = $rs->update(array("isConfirmed" => $this->input->post("statut")), $where, "dbs_inscription");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function inscription_annuler($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $query = 'Select  i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                . 'from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                . 'Where n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id  and i.idEtudiant = ? and i.idFiliere = ? and i.idAnnee =? ';
        $res = $rs->sql($query, array($this->input->post("etudiant"), $this->input->post("filiere"), $this->input->post("annee")));
        if ($ajax) {
            $data['inscription'] = $res[0];
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_annuler', $data, TRUE)));
        }
    }

    public function inscription_annuler_save($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select id from dbs_finance_etudiant_versement where isDeleted =0 and idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));
        if ($res) {
            print json_encode(array("status" => "fail-paie"));
            return 0;
        }

        $specialite = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }

        $rs->query('Insert into dbs_inscription_annulation(idEtudiant, idAnnee, idFiliere, idNiveau, idSpecialite, idTypeinscription, dateInscrit, totalVersement, totalRemise, totalCharge, solde, scolarite_annee_en_cours, mntreporter_annee_precedent, netapayer, dateAnnulation, motifAnnulation, createdOn, isConfirmed, hasBourse, updatedOn, updatedBy) '
                . 'select idEtudiant, idAnnee, idFiliere, idNiveau, idSpecialite, idTypeinscription, dateInscrit, totalVersement, totalRemise, totalCharge, solde, scolarite_annee_en_cours, mntreporter_annee_precedent, netapayer, ? as dateAnnulation, ? as motifAnnulation, createdOn, isConfirmed, hasBourse, updatedOn, updatedBy from dbs_inscription '
                . 'where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array(date('Y-m-d'), $this->input->post("motif"), $this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

        $rs->delete(array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("filiere")
                ), 'dbs_inscription');

        $rs->query('Delete from dbs_etudiant_matiere where idEtudiant = ? and idAnnee = ? and idMatiere in (Select id from dbs_matiere where idFiliere = ? and idNiveau = ? and idSpecialite = ?)
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $specialite));

        $res = $rs->sql('Select id from dbs_finance_etudiant_charge where idJournal >0 and idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));
        if ($res) {
            $this->load->model('journal_model');
            foreach ($res as $row) {
                $this->journal_model->charge_cancel_auto_gen($row->id);
            }
        }

        $rs->query('update dbs_finance_etudiant_charge set isDeleted =1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? and idNiveau = ? and idSpecialite = ?
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $specialite));

        print json_encode(array("status" => "success"));
    }

    public function inscription_abandonner($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $query = 'Select  i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse '
                . 'from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                . 'Where n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id  and i.idEtudiant = ? and i.idFiliere = ? and i.idAnnee =? ';
        $res = $rs->sql($query, array($this->input->post("etudiant"), $this->input->post("filiere"), $this->input->post("annee")));
        if ($ajax) {
            $data['inscription'] = $res[0];
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_abandonner', $data, TRUE)));
        }
    }

    public function inscription_abandonner_save($ajax = FALSE) {
        $rs = new RecordSet();
//        $res = $rs->sql('Select id from dbs_finance_etudiant_versement where isDeleted =0 and idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));
//        if ($res) {
//            print json_encode(array("status" => "fail-paie"));
//            return 0;
//        }

        $specialite = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }

        $rs->query('Insert into dbs_inscription_abandon(idEtudiant, idAnnee, idFiliere, idNiveau, idSpecialite, idTypeinscription, dateInscrit, totalVersement, totalRemise, totalCharge, solde, scolarite_annee_en_cours, mntreporter_annee_precedent, netapayer, dateAbandon, motifAbandon, createdOn, isConfirmed, hasBourse, updatedOn, updatedBy) '
                . 'select idEtudiant, idAnnee, idFiliere, idNiveau, idSpecialite, idTypeinscription, dateInscrit, totalVersement, totalRemise, totalCharge, solde, scolarite_annee_en_cours, mntreporter_annee_precedent, netapayer, ? as dateAbandon, ? as motifAbandon, createdOn, isConfirmed, hasBourse, updatedOn, updatedBy from dbs_inscription '
                . 'where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array(date('Y-m-d'), $this->input->post("motif"), $this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

        $rs->delete(array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("filiere")
                ), 'dbs_inscription');

        $rs->query('Delete from dbs_etudiant_matiere where idEtudiant = ? and idAnnee = ? and idMatiere in (Select id from dbs_matiere where idFiliere = ? and idNiveau = ? and idSpecialite = ?)
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $specialite));

        $res = $rs->sql('Select id from dbs_finance_etudiant_charge where idJournal > 0 and idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));
        if ($res) {
            $this->load->model('journal_model');
            foreach ($res as $row) {
                $this->journal_model->charge_cancel_auto_gen($row->id);
            }
        }
        $rs->query('update dbs_finance_etudiant_charge set isDeleted =1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? and idNiveau = ? and idSpecialite = ?
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $specialite));

        print json_encode(array("status" => "success"));
    }

    public function inscription_changer_classe($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data["rsBourse"] = new RecordSet("Select id, concat(code, ' - ',libelle) as bourse From dbs_bourse Where isDeleted =0 and isActivated = 1");
        $res = $rs->sql('Select e.matricule, e.nom, e.prenom, e.email, e.tel, e.picture, i.*, date_format(dateInscrit, "%d/%m/%Y") dateInscrit from dbs_inscription i, dbs_etudiant e where e.id=i.idEtudiant and i.idAnnee=? and i.idFiliere = ? and i.idEtudiant = ? ', array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("etudiant")));
        if ($ajax) {
            if ($rs->isAuthorized(3001)) {
                $data['inscription'] = $res[0];
                $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                            From dbs_filiere_specialite
                                                            Where isDeleted = 0 and idNiveau = ? and idFiliere = ? 
                                                            ", array($res[0]->idNiveau, $res[0]->idFiliere));
                $data["rstype"] = new RecordSet("Select id, concat(code,': ',libelle) as libelle
                                                            From dbs_type_inscription
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $idInstitution);
                $data["rstypecharge"] = new RecordSet("Select id, libelle
                                                From dbs_finance_etudiant_charge_type
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by libelle", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_changer_classe', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function inscription_changer_classe_save($ajax = FALSE) {
        $rs = new RecordSet();
        $specialite = 0;
        $idBourseclasse = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }

        $etudiant_charge = $rs->sql('Select id from dbs_finance_etudiant_charge where idJournal > 0 and idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("oldFiliere")));
        if ($etudiant_charge) {
            $this->load->model('journal_model');
            foreach ($etudiant_charge as $row) {
                $this->journal_model->charge_cancel_auto_gen($row->id);
            }
        }
        $etudiant_versement = $rs->sql('Select id from dbs_finance_etudiant_versement where idJournal > 0 and idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("oldFiliere")));
        if ($etudiant_versement) {
            $this->load->model('journal_model');
            foreach ($etudiant_versement as $row) {
                $this->journal_model->versement_auto_gen_cancel($row->id);
            }
        }

        $rs->query('update dbs_finance_etudiant_charge set isDeleted =1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("oldFiliere")));

        $rs->query('update dbs_finance_etudiant_versement set isDeleted =1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("oldFiliere")));

        $rs->query('Delete from dbs_etudiant_matiere where idEtudiant = ? and idAnnee = ? and idMatiere in (Select id from dbs_matiere m, dbs_matiere_affectation ma where ma.idMatiere = m.id and ma.idAnnee = ? and m.idFiliere = ? and m.idNiveau = ? and m.idSpecialite = ?)
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("annee"), $this->input->post("oldFiliere"), $this->input->post("oldNiveau"), $this->input->post("oldSpecialite")));

        $rs->query('Delete from dbs_note where idEtudiant = ? and idEvaluation in (Select e.id from dbs_evaluation e, dbs_matiere m where m.id=e.idMatiere and e.idAnnee = ? and m.idFiliere = ? and m.idNiveau = ? and m.idSpecialite = ?)
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("oldFiliere"), $this->input->post("oldNiveau"), $this->input->post("oldSpecialite")));

        $rs->query('Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                    select ' . $this->input->post("etudiant") . ' as idEtudiant,  id as idMatiere, ' . $this->input->post("annee") . '
                     From dbs_matiere m, dbs_matiere_affectation ma where ma.idMatiere = m.id and ma.idAnnee = ? and idFiliere = ? and idNiveau = ? and idSpecialite = ? 
                    ', array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $specialite));

        $rs->query('Insert into dbs_inscription_changement_filiere(idEtudiant, idAnnee, idFiliere, idNiveau, idSpecialite, newFiliere, newNiveau, newSpecialite, idTypeinscription, dateInscrit, totalVersement, totalRemise, totalCharge, solde, scolarite_annee_en_cours, mntreporter_annee_precedent, netapayer, createdOn, isConfirmed, hasBourse, updatedOn, updatedBy) '
                . 'select idEtudiant, idAnnee, idFiliere, idNiveau, idSpecialite, ? as newFiliere, ? as newNiveau, ? as newSpecialite, idTypeinscription, dateInscrit, totalVersement, totalRemise, totalCharge, solde, scolarite_annee_en_cours, mntreporter_annee_precedent, netapayer, createdOn, isConfirmed, hasBourse, updatedOn, updatedBy from dbs_inscription '
                . 'where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("oldFiliere")));

        $rs->delete(array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("oldFiliere")
                ), 'dbs_inscription');

        $montantFrais = $rs->toNumeric($this->input->post("frais_total"));
        $hasBourse = $this->input->post("hasBourse");
        $bourse = $this->input->post("idBourse");
        if ($this->input->post("hasBourse")) {
            $res = $rs->sql('Select * from dbs_bourse_classe where idFiliere = ? and idNiveau = ? and idSpecialite = ? and idTypeinscription = ? and idBourse = ? ',
                    array($this->input->post("filiere"), $this->input->post("niveau"), $specialite, $this->input->post("type"), $bourse));
            if ($res) {
                $montantFrais = $res[0]->montantNonprisencpt;
                $idBourseclasse = $res[0]->id;
            } else {
                $hasBourse = 0;
                $bourse = null;
            }
        }
        $rs->insert(array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("newYear"),
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau"),
            "idSpecialite" => $specialite,
            "idTypeinscription" => $this->input->post("type"),
            "dateInscrit" => $rs->toDate($this->input->post("dateInscrit")),
            "isConfirmed" => $this->input->post("isConfirmed"),
            "idBourse" => $bourse,
            "hasBourse" => $this->input->post("hasBourse"),
            "totalCharge" => $montantFrais,
            "solde" => $montantFrais,
            "scolarite_annee_en_cours" => $montantFrais,
            "netapayer" => $montantFrais
                ), "dbs_inscription");

        if ($idBourseclasse == 0) {
            $charge = $this->input->post("charge");
            $montant = $this->input->post("montant");
            $n = sizeof($charge);
            for ($i = 0; $i < $n; $i++) {
                $data = array(
                    'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                    'idEtudiant' => $this->input->post("etudiant"),
                    'idAnnee' => $this->input->post("newYear"),
                    'idFiliere' => $this->input->post("filiere"),
                    'idNiveau' => $this->input->post("niveau"),
                    'idSpecialite' => $specialite,
                    'idType' => $charge[$i],
                    'remarque' => '-|-',
                    'montant' => $rs->toNumeric($montant[$i]),
                    'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                    'createdBy' => $this->session->userdata('idUser')
                );
                $rs->insert($data, 'dbs_finance_etudiant_charge');
            }
        } else {
            $res = $rs->sql('Select * from dbs_bourse_classe_charge where montantPartetudiant > 0 and idBourseclasse = ?', $idBourseclasse);
            if ($res) {
                $n = sizeof($res);
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                        'idEtudiant' => $this->input->post("etudiant"),
                        'idAnnee' => $this->input->post("newYear"),
                        'idFiliere' => $this->input->post("filiere"),
                        'idNiveau' => $this->input->post("niveau"),
                        'idSpecialite' => $specialite,
                        'idType' => $res[$i]->idCharge,
                        'remarque' => '-|-',
                        'montant' => $res[$i]->montantPartetudiant,
                        'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                        'createdBy' => $this->session->userdata('idUser')
                    );
                    $rs->insert($data, 'dbs_finance_etudiant_charge');
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function inscription_cancel_bourse() {
        $rs = new RecordSet();
        $montantFrais = 0;

        $rs->query('update dbs_finance_etudiant_charge set isDeleted =1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

        $rs->query('update dbs_finance_etudiant_versement set isDeleted = 1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

        $res = $rs->sql('Select idCharge, f.montant from dbs_frais_classe c,  dbs_frais_classe_charge f where f.idFraisclasse = c.id and idFiliere = ? and idNiveau = ? and idType = ?', 
                array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("type")));
        if ($res) {
            $n = sizeof($res);
            for ($i = 0; $i < $n; $i++) {
                $data = array(
                    'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                    'idEtudiant' => $this->input->post("etudiant"),
                    'idAnnee' => $this->input->post("annee"),
                    'idFiliere' => $this->input->post("filiere"),
                    'idNiveau' => $this->input->post("niveau"),
                    'idSpecialite' => $this->input->post("specialite"),
                    'idType' => $res[$i]->idCharge,
                    'remarque' => '-|-',
                    'montant' => $res[$i]->montant,
                    'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                    'createdBy' => $this->session->userdata('idUser')
                );
                $rs->insert($data, 'dbs_finance_etudiant_charge');
            }
        }

        $rs->query("update dbs_inscription set hasBourse = 0, idBourse = null, totalCharge =  $montantFrais, solde = $montantFrais, scolarite_annee_en_cours = $montantFrais, netapayer = $montantFrais  where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ", array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

        print json_encode(array("status" => "success"));
    }

    public function inscription_edit($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $data['backto'] = $this->input->post("backto");
        if ($ajax) {
            $data["rsBourse"] = new RecordSet("Select id, concat(code, ' - ',libelle) as bourse From dbs_bourse Where isDeleted =0 and isActivated = 1");
            $data["pays"] = new RecordSet("Select id, description
                                                            From dbs_pays
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $this->idInstitution);
            $data["nationalite"] = new RecordSet("Select id, description
                                                            From dbs_nationalite
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $this->idInstitution);
            $data["rstype"] = new RecordSet("Select id, concat(code,': ',libelle) as libelle
                                                            From dbs_type_inscription
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $this->idInstitution);
            $data["docEtudiant"] = $rs->sql("Select * from dbs_etudiant_document where idEtudiant = ?", $this->input->post("etudiant"));
            $data["cursusEtudiant"] = $rs->sql("Select * From dbs_etudiant_cursus Where idEtudiant = ?", $this->input->post("etudiant"));
            $query = 'Select e.*, date_format(dateNaiss, "%d/%m/%Y") as dateNaiss from dbs_etudiant e Where e.id = ? ';
            $res = $rs->sql($query, array($this->input->post("etudiant")));
            $data['inscription'] = $res[0];
            $data['hasBourse'] = $this->input->post("hasBourse");
            $data['idAnnee'] = $this->input->post("annee");
            $data['idFiliere'] = $this->input->post("filiere");
            $data['idNiveau'] = $this->input->post("niveau");
            $data['idSpecialite'] = $this->input->post("specialite");
            $data['idTypeinscription'] = $this->input->post("type");
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_edit', $data, TRUE)));
        }
    }

    public function inscription_update() {
        $rs = new RecordSet();
        $data = $rs->getFormdata(array("ine", "nom", "prenom", "sexe", "lieuNaiss", "email", "tel", "tel2", "nomTuteur", "contactTuteur", "lienParente", "emailTuteur", "occupationTuteur", "adresseDomicile", "idNation", "idPaysnaiss"));
        $data["dateNaiss"] = $rs->toDate($this->input->post("dateNaiss"));
        $data ["createdBy"] = $this->session->userdata('idUser');
        if (isset($_FILES["avatar_file"]) && $_FILES["avatar_file"]["error"] == 0) {
            $path = 'dbfiles/etudiant_profile/' . $this->input->post("oldPicture");
            if (file_exists($path) && $this->input->post("oldPicture") != 'sys_default.png' && $this->input->post("oldPicture") != '') {
                @unlink($path);
            }
            $this->load->model('general/ImageResizer');
            $fname = 'etud_' . date('YmdHis') . '.' . pathinfo($_FILES["avatar_file"]["name"], PATHINFO_EXTENSION);
            new ImageResizer('dbfiles/etudiant_profile/' . $fname, $_POST['avatar_data'], $_FILES['avatar_file']);
            $data['picture'] = $fname;
        }
        if ($this->input->post("update_mat") > 0) {
            $data['matricule'] = $this->input->post("matricule");
        }
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_etudiant");
        if ($status) {
            $id_cursus = $this->input->post("id_cursus");
            $cursus_institut = $this->input->post("cursus_institut");
            $cursus_annee = $this->input->post("cursus_annee");
            $cursus_niveau = $this->input->post("cursus_niveau");
            $cursus_filiere = $this->input->post("cursus_filiere");
            $cursus_resultat = $this->input->post("cursus_resultat");
            $cursus_pays = $this->input->post("cursus_pays");
            $cursus_ville = $this->input->post("cursus_ville");

            if ($cursus_institut > 0) {
                $n = sizeof($cursus_institut);
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        'idEtudiant' => $this->input->post("id"),
                        'pays' => $cursus_pays[$i],
                        'ville' => $cursus_ville[$i],
                        'universite' => $cursus_institut[$i],
                        'annee' => $cursus_annee[$i],
                        'filiere' => $cursus_filiere[$i],
                        'niveau' => $cursus_niveau[$i],
                        'resultat' => $cursus_resultat[$i]
                    );
                    if ($id_cursus[$i] > 0) {
                        $rs->update($data, array('id' => $id_cursus[$i]), 'dbs_etudiant_cursus');
                    } else {
                        $rs->insert($data, 'dbs_etudiant_cursus');
                    }
                }
            }


            if ($this->input->post("fj_titre")) {
                $n = sizeof($this->input->post("fj_titre"));
                $output_dir = "dbfiles/etudiant_document/";
                $allowed_doc = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt');
                for ($i = 0; $i < $n; $i++) {
                    if ($_FILES["tj_file"]["error"][$i] == 0) {
                        $ext = smarti_validate_upload_ext($_FILES["tj_file"]["name"][$i], $allowed_doc);
                        if ($ext === FALSE) {
                            continue;
                        }
                        $fname = "doc_" . date('YmdHis') . '_' . $i . '_.' . $ext;
                        $data = array(
                            "titre" => $this->input->post("fj_titre")[$i],
                            'fname' => $fname,
                            'idEtudiant' => $this->input->post("id"),
                        );
                        $rs->insert($data, 'dbs_etudiant_document');
                        @move_uploaded_file($_FILES["tj_file"]["tmp_name"][$i], $output_dir . $fname);
                    }
                }
            }
            if ($this->input->post("idBourse") > 0) {
                $res = $rs->sql('Select * from dbs_bourse_classe where idFiliere = ? and idNiveau = ? and idSpecialite = ? and idTypeinscription = ? and idBourse = ? ',
                        array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("type"), $this->input->post("idBourse")));
                if ($res) {
                    $montantFrais = $res[0]->montantNonprisencpt;
                    $rs->query('update dbs_finance_etudiant_charge set isDeleted =1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

                    $rs->query('update dbs_finance_etudiant_versement set isDeleted =1 where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ', array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

                    $rs->query("update dbs_inscription set hasBourse =1, idBourse = ?, totalCharge =  $montantFrais, solde = $montantFrais, scolarite_annee_en_cours = $montantFrais, netapayer = $montantFrais  where idEtudiant = ? and idAnnee = ? and idFiliere = ? 
                    ", array($this->input->post("idBourse"), $this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere")));

                    $charge = $rs->sql('Select * from dbs_bourse_classe_charge where montantPartetudiant > 0 and idBourseclasse = ?', $res[0]->id);
                    if ($charge) {
                        $n = sizeof($charge);
                        for ($i = 0; $i < $n; $i++) {
                            $data = array(
                                'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                                'idEtudiant' => $this->input->post("etudiant"),
                                'idAnnee' => $this->input->post("annee"),
                                'idFiliere' => $this->input->post("filiere"),
                                'idNiveau' => $this->input->post("niveau"),
                                'idSpecialite' => $this->input->post("specialite"),
                                'idType' => $charge[$i]->idCharge,
                                'remarque' => '-|-',
                                'montant' => $charge[$i]->montantPartetudiant,
                                'dateCharge' => gmdate('Y-m-d'),
                                'createdBy' => $this->session->userdata('idUser')
                            );
                            $rs->insert($data, 'dbs_finance_etudiant_charge');
                        }
                    }
                }
            }
            print json_encode(array("status" => "success", "code" => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_etudiant_img_name() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target"),
            "idInstitution" => $this->session->userdata('idInstitution')
        );
        $status = $rs->update(array("picture" => $this->input->post("value")), $where, "dbs_etudiant");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function upload_etudiant_files() {
        $output_dir = "dbfiles/etudiant_document/";
        $idInstitution = $this->session->userdata('idInstitution');
        if (isset($_FILES["myfile"])) {
            if (!is_array($_FILES["myfile"]["name"])) {// single file
                $allowed_doc = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt');
                $ext = smarti_validate_upload_ext($_FILES["myfile"]["name"], $allowed_doc);
                if ($ext === FALSE || $_FILES["myfile"]["error"] != 0) {
                    print json_encode(array("status" => "fail", "errorCode" => "invalid_file_type"));
                    return;
                }
                $etudiant = $this->input->post("targetcode");
                $id_doc_type = $this->input->post("typefichier");
                $safe_etudiant = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $etudiant);
                $safe_doc_type = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $id_doc_type);
                $fileName = "et_" . $idInstitution . "_" . $safe_etudiant . "_" . $safe_doc_type . "." . $ext;
                move_uploaded_file($_FILES["myfile"]["tmp_name"], $output_dir . $fileName);

                $rs = new RecordSet("Select * from dbs_etudiant_document where idDocument = ? And idEtudiant= ? ", array($id_doc_type, $etudiant));
                $res = FALSE;
                if ($rs->numberRecord == 0) {
                    $res = $rs->insert(array(
                        "idDocument" => $id_doc_type,
                        "idEtudiant" => $etudiant), "dbs_etudiant_document"
                    );
                }
                print json_encode(array("status" => "success"));
            }
        }
    }

    public function reinscription($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data["rsBourse"] = new RecordSet("Select id, concat(code, ' - ',libelle) as bourse From dbs_bourse Where isDeleted =0 and isActivated = 1");
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3002)) {
                    $data["annee"] = $currentYear[0];
                    $data['disabled'] = ($rs->isAuthorized(5007) && $rs->isAuthorized(5021)) ? '' : 'disabled';
                    $data["rsAnnee"] = new RecordSet("Select id, status, dateDebut, datefin, description "
                            . "From dbs_annee_scholaire "
                            . "Where idInstitution =  $idInstitution "
                            . "Order BY datedebut");
                    $data["rsniveau"] = new RecordSet("Select id,  concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["rstype"] = new RecordSet("Select id, concat(code,': ',libelle) as libelle
                                                            From dbs_type_inscription
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $idInstitution);
                    $data["rstypecharge"] = new RecordSet("Select id, libelle
                                                From dbs_finance_etudiant_charge_type
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by libelle", $idInstitution);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reinscription', $data, TRUE)));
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

    public function etudiant_get_list() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($this->input->post("matricule") == '') {
            if ($this->input->post("annee") !== 'cancel') {
                $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, solde, creditSms
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("annee"))
                );
            } else {
                $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, 0 solde, creditSms
                  FROM dbs_etudiant e, dbs_inscription_annulation ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and idSpecialite = ?  and ins.idAnnee = ?
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("annee"))
                );
            }
        } else {
            $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, solde, creditSms
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant and e.idInstitution = $idInstitution AND matricule = ? 
                  ORDER BY createdOn DESC LIMIT 1", $this->input->post("matricule")
            );
        }
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function etudiant_get_historique_inscription() {
        $rs = new RecordSet();
        $res = $rs->sql('Select a.description as annee, m.moy_finale as mf, f.code as filiere, n.description as niveau, solde '
                . 'From (dbs_inscription i, dbs_niveau n, dbs_filiere f, dbs_annee_scholaire a) left outer join dbs_moyenne_annuelle m on m.idAnnee=i.idAnnee and i.idEtudiant = m.idEtudiant '
                . 'Where i.idNiveau=n.id and i.idFiliere=f.id and i.idAnnee=a.id and i.idEtudiant = ? ', $this->input->post("etudiant"));
        if ($res) {
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function inscription_signateur($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('general');
        $rs = new RecordSet();
        $currentYear = $this->general->get_scholar_year();
        $res = $rs->sql('Select id, jesoussignerToP, jesoussignerBottom from dbs_annee_scholaire where id = ?', $currentYear[0]->id);
        $data['institution'] = $res[0];
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_signateur', $data, TRUE)));
    }

    public function inscription_signateur_save() {
        $rs = new RecordSet();
        $rs->update(array('jesoussignerToP' => $this->input->post("jesoussignerToP"), 'jesoussignerBottom' => $this->input->post("jesoussignerBottom")), array('id' => $this->input->post("id")), 'dbs_annee_scholaire');
        print json_encode(array("status" => "success"));
    }

//

    public function reinscription_validate() {
        $rs = new RecordSet();
        $para = array($this->input->post("annee"), $this->input->post("etudiant"), $this->input->post("filiere"));
        $res = $rs->sql('Select idAnnee from dbs_inscription where idAnnee=? and idEtudiant=? and idFiliere=? ', $para);
        if ($res) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    public function reinscription_save() {
        $rs = new RecordSet();
        $para = array($this->input->post("etudiant"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
        $rs->query('Delete from dbs_inscription where idEtudiant = ? and (idAnnee =0 or idAnnee = ?) and idFiliere = ?  and  idNiveau = ?', $para);
        $rs->query('Delete from dbs_etudiant_matiere where idEtudiant = ? and idAnnee = ? and idMatiere in '
                . '(Select id from dbs_matiere where idFiliere = ? and idNiveau = ?)', $para);

        $sql = 'Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                            select ' . $this->input->post("etudiant") . ' as idEtudiant,  id as idMatiere, ' . $this->input->post("annee") . '
                            From dbs_matiere where idFiliere = ? and idNiveau = ?
                            ';
        $rs->query($sql, array($this->input->post("filiere"), $this->input->post("niveau")));
        $montantFrais = 0;
        $res = $rs->sql('Select montant from dbs_finance_config_frais_scolaire '
                . 'where idFiliere = ? and idNiveau = ?', array($this->input->post("filiere"), $this->input->post("niveau")));
        if ($res) {
            $montantFrais = $res[0]->montant;
        }

        $montant_reporter = $rs->toNumeric($this->input->post("montant_reporter"));

        $res = $rs->insert(array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau"),
            "totalCharge" => $montantFrais + $montant_reporter,
            "solde" => $montantFrais + $montant_reporter,
            "scolarite_annee_en_cours" => $montantFrais,
            "netapayer" => $montantFrais + $montant_reporter
                ), "dbs_inscription");
        if ($res) {
            $data = array(
                'idEtudiant' => $this->input->post("etudiant"),
                'idAnnee' => $this->input->post("annee"),
                'idFiliere' => $this->input->post("filiere"),
                'idNiveau' => $this->input->post("niveau"),
                'idType' => 1,
                'remarque' => '-|-',
                'montant' => $montantFrais,
                'dateCharge' => date('Y-m-d'),
                'createdBy' => $this->session->userdata('idUser')
            );
            $charge = $rs->insert($data, 'dbs_finance_etudiant_charge');

            $rs->update(array('numCharge' => $this->format_num_charge($charge)), array('id' => $charge), 'dbs_finance_etudiant_charge');

            if ($montant_reporter > 0) {
                $data = array(
                    'idEtudiant' => $this->input->post("etudiant"),
                    'idAnnee' => $this->input->post("annee"),
                    'idFiliere' => $this->input->post("filiere"),
                    'idNiveau' => $this->input->post("niveau"),
                    'idType' => 2,
                    'remarque' => '-|-',
                    'montant' => $montant_reporter,
                    'dateCharge' => date('Y-m-d'),
                    'createdBy' => $this->session->userdata('idUser')
                );
                $charge = $rs->insert($data, 'dbs_finance_etudiant_charge');
                $rs->update(array('numCharge' => $this->format_num_charge($charge)), array('id' => $charge), 'dbs_finance_etudiant_charge');
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function etudiant_maj($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3001)) {
                    $data["scholaryear"] = $currentYear[0]->description;
                    $data["idyear"] = $currentYear[0]->id;
                    $sql = "Select id, status, dateDebut, datefin, description "
                            . "From dbs_annee_scholaire "
                            . "Where idInstitution =  $idInstitution "
                            . "Order BY datedebut";
                    $data["rsAnnee"] = new RecordSet($sql);

                    $data["documenttype"] = new RecordSet("Select * from dbs_type_document 
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            Order By description ", $idInstitution);
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["nationalite"] = new RecordSet("Select id, description
                                                            From dbs_nationalite
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $idInstitution);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/etudiant_maj', $data, TRUE)));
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

    public function etudiant_maj_get_detail() {
        $rs1 = new RecordSet();
        $cursus = $rs1->sql('Select * from dbs_etudiant_cursus where idEtudiant = ?', $this->input->post("id"));
        $rs = new RecordSet("SELECT * FROM dbs_etudiant
                            WHERE id = ?", $this->input->post("id"));
        if ($rs->numberRecord > 0) {
            $obj = $rs->resultObject;
            $img = $obj[0]->picture;
            $div = FALSE;
            if (!is_null($img) || $img != "") {
                $div = "<img id='etud_img' width='180px' height='180px' src='" . base_url() . "dbfiles/etudiant_profile/" . $img . "' >";
            }
            $rsDoc = new RecordSet("SELECT description as document, idDocument, CONCAT(idEtudiant,'_',idDocument) AS fName 
                                     FROM dbs_type_document t, dbs_etudiant_document d
                                     WHERE  t.id = d.idDocument AND d.idEtudiant = ?
                                     ", $this->input->post("id"));

            print json_encode(array("status" => "success", "profileimg" => $div, "cursus" => $cursus, "rsDoc" => $rsDoc->resultObject, "etudiant" => $rs->records[0]));
        }
    }

    public function etudiant_maj_delete_cursus() {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post("id")), 'dbs_etudiant_cursus');
        print json_encode(array("status" => "success"));
    }

    public function etudiant_document_download() {
        $idInstitution = $this->session->userdata('idInstitution');
        $var1 = glob("dbfiles/etudiant_document/et_" . $idInstitution . "_" . $this->uri->segment(3) . ".*");
        if (sizeof($var1)) {
            $file = "dbfiles/etudiant_document/et_" . $idInstitution . "_" . $this->uri->segment(3) . "." . substr(strrchr($var1[0], '.'), 1);
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($file));
            ob_clean();
            flush();
            readfile($file);
            exit;
        } else {
            $file = "dbfiles/error.txt";
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($file));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));
            ob_clean();
            flush();
            readfile($file);
            exit;
        }
    }

    public function etudiant_document_delete() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $path = "dbfiles/etudiant_document/" . $this->input->post("fname");
        if (file_exists($path)) {
            @unlink($path);
        }
        $res2 = $rs->delete(array("id" => $this->input->post("id")), "dbs_etudiant_document");
        if ($res2) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function etudiant_maj_profile_delete() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $fName = $this->input->post("picture");
        $file = "dbfiles/etudiant_profile/" . $fName;
        $res = true;
        if (file_exists($file)) {
            $res = unlink($file);
        }
        if ($res) {
            $where = array(
                "id" => $this->input->post("target"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->update(array("picture" => "default_profile.png"), $where, "dbs_etudiant");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function etudiant_maj_update() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data = $rs->getFormdata(array("matricule", "ine", "nom", "prenom", "sexe", "lieuNaiss",
            "email", "tel", "nomTuteur", "contactTuteur",
            "lienParente", "emailTuteur", "occupationTuteur", "adresseDomicile", "idNation"));

        $data["dateNaiss"] = $rs->toDate($this->input->post("dateNaiss"));
        $data ["updatedBy"] = $this->session->userdata('idUser');

        $where = array(
            "id" => $this->input->post("idEtudiant"),
            "idInstitution" => $idInstitution
        );

        $status = $rs->update($data, $where, "dbs_etudiant");
        $cursus = json_decode($this->input->post("cursus"));
        if ($cursus) {
            foreach ($cursus as $row) {
                $data = array(
                    'idEtudiant' => $this->input->post("idEtudiant"),
                    'annee' => $row->annee,
                    'filiere' => $row->filiere,
                    'niveau' => $row->niveau,
                    'resultat' => $row->resultat
                );
                $rs->insert($data, 'dbs_etudiant_cursus');
            }
        }
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function inscription_cancel($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3016)) {
                    $data["scholaryear"] = $currentYear[0]->description;
                    $data["idyear"] = $currentYear[0]->id;

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_cancel', $data, TRUE)));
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

    public function inscription_cancel_confirm() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $this->load->model('journal_model');

        $res = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, netapayer, totalVersement, totalCharge, solde
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee"))
        );

        $data = array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau"),
            "netapayer" => $res[0]->netapayer,
            "totalVersement" => $res[0]->totalVersement,
            "solde" => $res[0]->solde
        );

        $rs->insert($data, 'dbs_inscription_annulation');

        $rs->delete(array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau")
                ), 'dbs_inscription');
        if ($res[0]->solde > 0) {
            $this->journal_model->etudiant_annulation_inscription($this->input->post("etudiant"), $res[0]->solde);
        }
        print json_encode(array("status" => "success"));
    }

    public function etudiant_import_download_template() {
        $file = "dbfiles/template/upload_etudiant.xls";
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($file));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        ob_clean();
        flush();
        readfile($file);
        exit;
    }

    public function etudiant_import_extract_data() {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data['annee'] = $currentYear[0];
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
        $unthorize_ext = array("php", "html");
        if (isset($_FILES["import_data_etudiant"])) {
            $ext = pathinfo($_FILES["import_data_etudiant"]["name"], PATHINFO_EXTENSION);
            if (!in_array($ext, $unthorize_ext)) {
                $this->load->library('excel');
                $xls_data = $this->excel->read_uploadfile('import_data_etudiant');
                $data["table_content"] = $xls_data->format_table($xls_data->sheets[0], 13);
                $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);
                $data["rstype"] = new RecordSet("Select id, concat(code,': ',libelle) as libelle
                                                            From dbs_type_inscription
                                                            Where isDeleted = 0 And idInstitution = ?
                                                            ", $this->idInstitution);
                $data["rstypecharge"] = new RecordSet("Select id, libelle
                                                From dbs_finance_etudiant_charge_type
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by libelle", $this->idInstitution);
                print json_encode(array("status" => "success", "content" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_from_import', $data, TRUE)));
            } else {
                print json_encode(array("status" => "fail", "errorCode" => "Ext.500"));
            }
        } else {
            print json_encode(array("status" => "fail", "errorCode" => "file.404"));
        }
    }

    public function etudiant_import_save_data() {
        //get_object_vars
        $idInstitution = $this->session->userdata('idInstitution');
        $this->load->library('general');
        $annee = $this->input->post("annee");
        $rs = new RecordSet();

        $list_etudiant = json_decode($this->input->post("etudiant"));
        $ar_nationalite = array();
        $n = sizeof($list_etudiant);
        $specialite = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }
        $montantFrais = $rs->toNumeric($this->input->post("frais_total"));

        if ($list_etudiant) {
            for ($i = 0; $i < $n; $i++) {
                $idEtudiant = 0;
                $matricule = '';
                if (trim($list_etudiant[$i]->matricule) == '') {
                    $matricule = $this->etudiant_update_matricule_new();
                } else {
                    $res = $rs->sql('Select id from dbs_etudiant where matricule = ? and idInstitution = ? ', array(trim($list_etudiant[$i]->matricule), $idInstitution));
                    if ($res) {
                        $idEtudiant = $res[0]->id;
                    } else {
                        $matricule = $list_etudiant[$i]->matricule;
                    }
                }

                if ($idEtudiant == 0) {
                    $idNation = 1;
                    if (isset($ar_nationalite[$list_etudiant[$i]->nationalite])) {
                        $idNation = $ar_nationalite[$list_etudiant[$i]->nationalite];
                    } else {
                        $res = $rs->sql("Select id from dbs_nationalite where description = ? and idInstitution = $idInstitution", $list_etudiant[$i]->nationalite);
                        if ($res) {
                            $idNation = $res[0]->id;
                            $ar_nationalite[$list_etudiant[$i]->nationalite] = $idNation;
                        } else {
                            if (trim($list_etudiant[$i]->nationalite) !== '') {
                                $idNation = $rs->insert(array('description' => $list_etudiant[$i]->nationalite, "idInstitution" => $idInstitution), 'dbs_nationalite');
                            }
                        }
                    }

                    $data = array(
                        "matricule" => $matricule,
                        "idNation" => $idNation,
                        "nom" => $list_etudiant[$i]->nom,
                        "prenom" => $list_etudiant[$i]->prenom,
                        "sexe" => ($list_etudiant[$i]->sexe == 'f') ? 'f' : 'm',
                        "dateNaiss" => $rs->toDate($list_etudiant[$i]->dateNaiss),
                        "lieuNaiss" => $list_etudiant[$i]->lieuNaiss,
                        "email" => $list_etudiant[$i]->email,
                        "tel" => $list_etudiant[$i]->tel,
                        "nomTuteur" => $list_etudiant[$i]->parent,
                        "password" => md5($data["matricule"]),
                        "passwordTuteur" => md5('tuteur'),
                        "contactTuteur" => preg_replace("/[^0-9]/", "", $list_etudiant[$i]->telParent),
                        "idInstitution" => $idInstitution,
                        "createdBy" => $this->session->userdata('idUser')
                    );
                    $idEtudiant = $rs->insert($data, "dbs_etudiant");
                    $this->load->model('journal_model');
                    $this->journal_model->etudiant_generate_compte($idEtudiant, $data["matricule"] . ' | ' . $list_etudiant[$i]->nom . ' ' . $list_etudiant[$i]->prenom);
                }

                $res = $rs->sql('Select idEtudiant from dbs_inscription where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array($idEtudiant, $annee, $this->input->post("filiere")));
                if (!$res) {
                    $rs->insert(array(
                        "idEtudiant" => $idEtudiant,
                        "idAnnee" => $annee,
                        "idFiliere" => $this->input->post("filiere"),
                        "idNiveau" => $this->input->post("niveau"),
                        "idSpecialite" => $specialite,
                        "idTypeinscription" => $this->input->post("type"),
                        "dateInscrit" => $rs->toDate($this->input->post("dateInscrit")),
                        "isConfirmed" => $this->input->post("isConfirmed"),
                        "hasBourse" => $this->input->post("hasBourse"),
                        "totalCharge" => $montantFrais,
                        "solde" => $montantFrais,
                        "scolarite_annee_en_cours" => $montantFrais,
                        "netapayer" => $montantFrais
                            ), "dbs_inscription");
                    $this->load->model('journal_model');
                    $this->journal_model->etudiant_generate_compte($idEtudiant, $data["matricule"] . ' | ' . $list_etudiant[$i]->nom . ' ' . $list_etudiant[$i]->prenom);
                    $sql = 'Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                    select ' . $idEtudiant . ' as idEtudiant,  id as idMatiere, ' . $annee . '
                     From dbs_matiere where idFiliere = ? and idNiveau = ? and idSpecialite = ? 
                    ';
                    $rs->query($sql, array($this->input->post("filiere"), $this->input->post("niveau"), $specialite));
                    $charge = $this->input->post("charge");
                    $montant = $this->input->post("montant");
                    $j = sizeof($charge);
                    for ($k = 0; $k < $j; $k++) {
                        $data = array(
                            'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                            'idEtudiant' => $idEtudiant,
                            'idAnnee' => $annee,
                            'idFiliere' => $this->input->post("filiere"),
                            'idNiveau' => $this->input->post("niveau"),
                            'idSpecialite' => $specialite,
                            'idType' => $charge[$k],
                            'remarque' => '-|-',
                            'montant' => $rs->toNumeric($montant[$k]),
                            'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                            'createdBy' => $this->session->userdata('idUser')
                        );
                        $rs->insert($data, 'dbs_finance_etudiant_charge');
                    }
                    if ($this->input->post("corespondanceCharge") > 0 && $rs->toNumeric($list_etudiant[$i]->montantCharge) > 0) {
                        $data = array(
                            'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                            'idEtudiant' => $idEtudiant,
                            'idAnnee' => $annee,
                            'idFiliere' => $this->input->post("filiere"),
                            'idNiveau' => $this->input->post("niveau"),
                            'idSpecialite' => $specialite,
                            'idType' => $this->input->post("corespondanceCharge"),
                            'remarque' => '-|-',
                            'montant' => $rs->toNumeric($list_etudiant[$i]->montantCharge),
                            'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                            'createdBy' => $this->session->userdata('idUser')
                        );
                        $rs->insert($data, 'dbs_finance_etudiant_charge');
                        $para = array($rs->toNumeric($list_etudiant[$i]->montantCharge), $rs->toNumeric($list_etudiant[$i]->montantCharge), $rs->toNumeric($list_etudiant[$i]->montantCharge), $idEtudiant, $annee, $this->input->post('filiere'));
                        $rs->query('Update dbs_inscription set totalCharge = totalCharge + ?, solde = solde + ?, netapayer = netapayer+? where idEtudiant = ? and idAnnee = ? and idFiliere = ?', $para);
                    }
                    if ($rs->toNumeric($list_etudiant[$i]->cumulVersement) > 0) {
                        $montantDispatch = $rs->toNumeric($list_etudiant[$i]->cumulVersement);
                        $ch = $rs->sql('Select c.id, c.montant from dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t where c.idType = t.id and idEtudiant = ? and idFiliere = ? and idAnnee = ? ORDER BY numOrdre ',
                                array($idEtudiant, $this->input->post("filiere"), $annee));
                        if ($ch) {
                            $data = array(
                                "numVersement" => $rs->auto_gen_serial_number('prefixeNumversement', 'numVersement'),
                                'idEtudiant' => $idEtudiant,
                                'idFiliere' => $this->input->post('filiere'),
                                'idNiveau' => $this->input->post('niveau'),
                                'idAnnee' => $annee,
                                'idMethode' => 1,
                                'dateVersement' => $rs->toDate($this->input->post('dateInscrit')),
                                'createdBy' => $this->session->userdata('idUser')
                            );
                            $montantVersement = 0;
                            $idVersement = $rs->insert($data, 'dbs_finance_etudiant_versement');
                            foreach ($ch as $row) {
                                if ($montantDispatch > 0) {
                                    $montant = $row->montant;
                                    if ($montant > $montantDispatch) {
                                        $montant = $montantDispatch;
                                    }
                                    $montantDispatch = $montantDispatch - $montant;
                                    $montantVersement += $montant;
                                    $rs->insert(array(
                                        'idVersement' => $idVersement,
                                        'idCharge' => $row->id,
                                        'montantPayer' => $montant,
                                        'restePayer' => $row->montant - $montant
                                            ), 'dbs_finance_etudiant_versement_charge');
                                    $rs->query('Update dbs_finance_etudiant_charge set montantPayer = montantPayer + ? where id = ?', array($montant, $row->id));
                                }
                            }
                            $rs->query('Update dbs_finance_etudiant_versement set montant =  ? where id = ? ', array($montantVersement, $idVersement));
                            $rs->query('Update dbs_inscription set totalVersement = totalVersement + ?, solde = solde - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ?',
                                    array($montantVersement, $montantVersement, $idEtudiant, $annee, $this->input->post('filiere')));
                        }
                    }
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function datatable_etudiant() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = '';
        $para = array();
        if ($this->input->post("annee") > 0) {
            $and .= ' and i.idAnnee = ? ';
            $para[] = $this->input->post("annee");
        }
        if ($this->input->post("filiere") > 0) {
            $and .= ' and i.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and i.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and i.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        if ($this->input->post("type_inscription") > 0) {
            $and .= ' and i.idTypeinscription = ? ';
            $para[] = $this->input->post("type_inscription");
        }
        if ($this->input->post("paysorigine") > 0) {
            $and .= ' and e.idPaysnaiss = ? ';
            $para[] = $this->input->post("paysorigine");
        }
        if ($this->input->post("nationalite") > 0) {
            $and .= ' and e.idNation = ? ';
            $para[] = $this->input->post("nationalite");
        }
        if ($this->input->post("hasBourse") != '') {
            $and .= ' and i.hasBourse = ? ';
            $para[] = $this->input->post("hasBourse");
        }
        if ($this->input->post("bourse") > 0) {
            $and .= ' and i.idBourse = ? ';
            $para[] = $this->input->post("bourse");
        }
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and i.dateInscrit Between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }
        if (empty($this->input->post('search')['value'])) {
            $query = 'Select DISTINCT e.id, date_format(dateNaiss, "%d/%m/%Y") as dateNaiss, date_format(e.createdOn, "%d/%m/%Y") as createdOn, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, e.nomTuteur, e.contactTuteur '
                    . 'from ((dbs_etudiant e, dbs_inscription i, dbs_filiere f, dbs_niveau niv, dbs_annee_scholaire a) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite)  left outer join dbs_nationalite n on n.id=e.idNation '
                    . 'Where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and i.idNiveau = niv.id and e.isDeleted = 0 ' . $and . ' ORDER BY e.id DESC';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'Select DISTINCT e.id, date_format(dateNaiss, "%d/%m/%Y") as dateNaiss, date_format(e.createdOn, "%d/%m/%Y") as createdOn, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, e.nomTuteur, e.contactTuteur '
                    . 'from ((dbs_etudiant e, dbs_inscription i, dbs_filiere f, dbs_niveau niv, dbs_annee_scholaire a) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite)  left outer join dbs_nationalite n on n.id=e.idNation '
                    . 'Where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and i.idNiveau = niv.id and e.isDeleted = 0 ' . $and . ' AND (matricule like ? or concat(e.nom, " ",e.prenom) like ? or tel like ? or email like ? or date_format(dateNaiss, "%d/%m/%Y") like ? or  concat(niv.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) like ? ) ORDER BY e.id DESC';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $btn = '<div class="ac width-100"><button type="button" onclick="view_details_etudiant(' . $r->id . ')" class="btn btn-xs btn-info"><i class="fa fa-eye"></i></button></div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->createdOn,
                    $r->matricule,
                    $r->nompren,
                    $r->dateNaiss,
                    $r->tel,
                    $r->nomTuteur . ' - ' . $r->contactTuteur,
                    $btn
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $rs->numberOfPage,
            "recordsFiltered" => $n,
            "data" => $data
        );
        echo json_encode($output);
    }

    public function rpt_list_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data["dd"] = $this->input->post("dd");
        $data["df"] = $this->input->post("df");
        $data["filiere"] = $this->input->post("filiere");
        $data["niveau"] = $this->input->post("niveau");
        $data["specialite"] = $this->input->post("specialite");
        $data["type_inscription"] = $this->input->post("type_inscription");
        $data["paysorigine"] = $this->input->post("paysorigine");
        $data["nationalite"] = $this->input->post("nationalite");
        $data["orderby"] = $this->input->post("orderby");
        $data["choixcollonne"] = $this->input->post("choixcollonne");
        $data["nombrecollonnevide"] = $this->input->post("nombrecollonnevide");
        $data["hasBourse"] = $this->input->post("hasBourse");
        $data["bourse"] = $this->input->post("bourse");
        $data['annee'] = $this->input->post("annee");
        $data["rsBourse"] = new RecordSet("Select id, concat(code, ' - ',libelle) as bourse From dbs_bourse Where isDeleted =0 and isActivated = 1");
        if ($ajax) {
            if ($rs->isAuthorized(3006)) {
                $sql = "Select id, datedebut, datefin,  description, status "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 and idFiliere = ? and idNiveau = ? 
                                                ", array($this->input->post("filiere"), $this->input->post("niveau")));
                $data["rsnation"] = new RecordSet("Select id,  description
                                                        From dbs_nationalite
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                $data["rspaysorigine"] = new RecordSet("Select id,  description
                                                        From dbs_pays
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                $data["rstype"] = new RecordSet("Select id, concat(code, ': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by libelle", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/list_etudiant', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_list_etudiant_view($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $res = $rs->sql('Select e.*, (' . date('Y') . '- date_format(dateNaiss, "%Y")) as age, date_format(dateNaiss, "%d/%m/%Y") as dateNaiss, n.description as nationalite, p.description as paysNaiss from (dbs_etudiant e left outer join dbs_nationalite n on e.idNation =n.id) '
                . 'left outer join dbs_pays p on p.id = e.idPaysnaiss where e.id = ?', $this->input->post("id"));
        if ($ajax) {
            $data["chargeEtudiant"] = $rs->sql("SELECT c.idAnnee, a.description as annee, c.numCharge, t.libelle, date_format(dateCharge, '%d/%m/%Y') as dateCharge, cumlRemise,  c.montant,  cumlRemise, c.montantPayer, (c.montant - c.montantPayer) as reste, remarque 
                                                from dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_annee_scholaire a 
                                                where c.isDeleted=0 and  c.idAnnee = a.id and t.id = c.idType and idEtudiant = ? Order by c.idAnnee, c.id desc", array($this->input->post("id")));
            $data["parcoursEtudiant"] = $rs->sql("SELECT ma.mention, ma.moy_finale, ma.resultat, a.description as annee, concat(f.description,if(s.code is null,'',concat(' <b> Option </b> ',s.libelle))) as filiere, niv.description as niveau "
                    . "from ((dbs_inscription i, dbs_filiere f, dbs_niveau niv, dbs_annee_scholaire a) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite) "
                    . "LEFT outer join dbs_moyenne_annuelle ma on ma.idEtudiant = i.idEtudiant and ma.idAnnee = i.idAnnee "
                    . "where i.idAnnee = a.id and i.idFiliere = f.id and i.idNiveau = niv.id and i.idEtudiant = ? "
                    . "ORDER BY a.description desc", $this->input->post("id"));
            $data["moduleEtudiant"] = $rs->sql("Select concat(m.idFiliere,m.idNiveau,if(m.idSpecialite is null,'0',m.idSpecialite)) as idClasse, m.*, em.*, concat(u.code, ' - ', u.description) as ue, p.description as periode "
                    . "From dbs_matiere m, dbs_unite_enseignement u, dbs_etudiant_matiere em, dbs_inscription i, dbs_periode p "
                    . "Where p.id = m.idPeriode and u.id = m.idUe and i.idEtudiant = em.idEtudiant and i.idAnnee = em.idAnnee and em.idMatiere = m.id and em.idEtudiant = ? order by i.idAnnee, i.idFiliere, m.description ", $this->input->post("id"));
            $data["cursusEtudiant"] = $rs->sql("Select * From dbs_etudiant_cursus Where idEtudiant = ?", $this->input->post("id"));
            $data["docEtudiant"] = $rs->sql("Select * from dbs_etudiant_document where idEtudiant = ?", $this->input->post("id"));
            $data["rsAnnee"] = new RecordSet("Select distinct a.id, a.description, a.status From dbs_annee_scholaire a, dbs_inscription i Where a.id = i.idAnnee and i.idEtudiant = ?", $this->input->post("id"));
            $data["rsClasse"] = new RecordSet("SELECT DISTINCT concat(f.id,niv.id,if(s.id is null,'0',s.id)) as id, f.id as idFiliere, niv.id as idNiveau, s.id as idSpecialite, concat(niv.code, ' - ',f.code,if(s.code is null,'',concat(' | ',s.code))) as classe "
                    . "from (dbs_inscription i, dbs_filiere f, dbs_niveau niv) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite "
                    . "where i.idFiliere = f.id and i.idNiveau = niv.id and i.idEtudiant = ?", $this->input->post("id"));
            $data['etudiant'] = $res[0];
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/etudiant_view', $data, TRUE)));
        }
    }

    public function rpt_get_list_etudiant($export = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $idInstitution = $this->session->userdata('idInstitution');
        $year = ($this->input->post("annee") == 'cancel') ? 0 : $this->input->post("annee");

        $oderby = ($this->input->post("orderby") == 'alpha') ? '' : ' e.id ';
        switch ($this->input->post("orderby")) {
            case 'alpha':
                $oderby = ' nom, prenom ';
                break;
            case 'numinscrit':
                $oderby = ' e.id,nom,prenom ';
                break;
            case 'age':
                $oderby = " (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')),nom,prenom,lieuNaiss ";
            default:
                break;
        }

        $para = array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $year);
        $and = '';

        if ($this->input->post("type_inscription") > 0) {
            $and .= ' and ins.idTypeinscription = ? ';
            $para[] = $this->input->post("type_inscription");
        }
        if ($this->input->post("paysorigine") > 0) {
            $and .= ' and e.idPaysnaiss = ? ';
            $para[] = $this->input->post("paysorigine");
        }
        if ($this->input->post("nationalite") > 0) {
            $and .= ' and e.idNation = ? ';
            $para[] = $this->input->post("nationalite");
        }
        if ($this->input->post("hasBourse") != '') {
            $and .= ' and ins.hasBourse = ? ';
            $para[] = $this->input->post("hasBourse");
        }
        if ($this->input->post("bourse") > 0) {
            $and .= ' and ins.idBourse = ? ';
            $para[] = $this->input->post("bourse");
        }
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and ins.dateInscrit Between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }
        $res = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel, nomTuteur, contactTuteur, (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')) as age, lieuNaiss
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? " . $and . "
                  order by $oderby ", $para);

        if ($export) {

            $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;width:110px;'", "value" => "matricule");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");

            $header[0] = array("property" => "", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('matricule'));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));

            $n = 3;
            switch ($this->input->post("choixcollonne")) {
                case 'lstetcont':
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
                    //$fields[4] = array("property" => "style='text-align:left;'", "value" => "email");
                    //$header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('email'));
                    $n = 4;
                    break;
                case 'lstcoorparent':
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "nomTuteur");
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('parentortuteur'));
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "contactTuteur");
                    $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('contactparent'));
                    $n = 5;
                    break;
                case 'lstsimpleagelieu';
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "age");
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('age'));
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "lieuNaiss");
                    $header[4] = array("property" => "style='text-align:left;width:130px;'", "value" => $this->lang->line('birthplace'));
                    $n = 5;
                    break;
                default:
                    break;
            }
            $nb = $this->input->post("nombrecollonnevide");
            if ($nb > 0) {
                $header[2] = array("property" => "style='text-align:left; width:230px;'", "value" => $this->lang->line('nompren'));
                $k = $nb + $n;
                for ($i = $n; $i < $k; $i++) {
                    $header[$i] = array("property" => "style='text-align:left;'", "value" => "");
                }
            }
            $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:5px; padding-bottom:5px; border: 1px solid #000; font-size:12px;">
                                    <div style="float:left;height:10px; margin-top:0px; width:68%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:15px; float:right; margin-top:0px; width:30%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:10px; margin-top:10px; width:96%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . (empty($this->input->post('specialite_txt')) ? '' : ' <b>Option </b>' . $this->input->post('specialite_txt')) . '</div>
                            </div>';
            $this->load->library('koriss_report');
            $table = $this->koriss_report->generate_table($res, $fields, $header, ' style="font-size:12px;" class = "table table-bordered"');

            $title = $this->koriss_report->get_rpt_title($this->lang->line('list_etudiant'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($top_div . $table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_liste_etudiant_excel() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $year = ($this->input->get("annee") == 'cancel') ? 0 : $this->input->get("annee");

        $oderby = ($this->input->get("orderby") == 'alpha') ? '' : ' e.id ';
        switch ($this->input->get("orderby")) {
            case 'alpha':
                $oderby = ' nom, prenom ';
                break;
            case 'numinscrit':
                $oderby = ' e.id,nom,prenom ';
                break;
            case 'age':
                $oderby = " (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')),nom,prenom,lieuNaiss ";
            default:
                break;
        }
        $specialite = $this->input->get("specialite");
        if (is_null($specialite)) {
            $specialite = 0;
        }

        $para = array($this->input->get("filiere"), $this->input->get("niveau"), $specialite, $year);
        $and = '';
        
        if ($this->input->get("bourse") > 0) {
            $and .= ' and ins.idBourse = ? ';
            $para[] = $this->input->get("bourse");
        }
        if ($this->input->get("type_inscription") > 0) {
            $and .= ' and ins.idTypeinscription = ? ';
            $para[] = $this->input->get("type_inscription");
        }
        if ($this->input->get("nationalite") > 0) {
            $and .= ' and e.idNation = ? ';
            $para[] = $this->input->get("nationalite");
        }
        if ($this->input->get("hasBourse") != '') {
            $and .= ' and ins.hasBourse = ? ';
            $para[] = $this->input->get("hasBourse");
        }
        if ($this->input->get("dd") != '' && $this->input->get("df") != '') {
            $and .= ' and ins.dateInscrit Between ? and ? ';
            $para[] = $rs->toDate($this->input->get("dd"));
            $para[] = $rs->toDate($this->input->get("df"));
        }
        $res = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, nom, prenom, email, tel, nomTuteur, contactTuteur, (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')) as age, lieuNaiss, date_format(dateNaiss, '%d/%m/%Y') as dateNaiss, n.description as nationalite, sexe
                  FROM (dbs_etudiant e, dbs_inscription ins) left outer join dbs_nationalite n on n.id = e.idNation 
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? " . $and . "
                  order by $oderby ", $para);

        $this->load->library('excel');
        $f = $this->excel->create_file();
        $head = array("Matricule", "Nom", "Prenom", "Date de naissance", "Lieu de naissance", "Nationalité", "Tel", "Genre");
        $f->add_sheet($res, array("matricule", "nom", 'prenom', 'dateNaiss', 'lieuNaiss', 'nationalite', 'tel', 'sexe'), $head, 65, 5);
        $f->auto_resize_column(array('A', 'B', 'C'));

        $f->set_cell_value('A1', 'Filière');
        $f->set_cell_value('A2', 'Niveau');
        $f->set_cell_value('A3', 'Spécialité');
        $f->set_cell_value('B1', $this->input->get("txtfiliere"));
        $f->set_cell_value('B2', $this->input->get("txtniveau"));
        $f->set_cell_value('B3', $this->input->get("txtspecialite"));

        $f->merge_cell('B1:H1');
        $f->merge_cell('B2:H2');
        $f->merge_cell('B3:H3');

        $f->save();
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=etudiant_' . '.xls');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        ob_clean();
        flush();
        readfile($f->new_file_path);
        exit;
    }

    public function rpt_statistique_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($rs->isAuthorized(3011)) {
                $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/statistique', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_statistique_etudiant() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $idAnnee = $rs->escape($this->input->post("year"));
        $niveau = $rs->sql('Select description, id from dbs_niveau where isDeleted = 0');

        $totalFille = $totalGarcon = 0;
        $table = '<table><thead><tr><th rowspan="2" class="al">' . $this->lang->line('filiere') . '</th>';
        $tr = '<tr>';
        $ar_tot = array();
        if ($niveau) {
            foreach ($niveau as $row) {
                $table .= '<th colspan="3">' . $row->description . '</th>';
                $tr .= '<th class="ac">H</th><th class="ac">F</th><th class="ac">T</th>';
                $ar_tot['nh_' . $row->id] = 0;
                $ar_tot['nf_' . $row->id] = 0;
                $ar_tot['nt_' . $row->id] = 0;
            }
        }
        $table .= '<th colspan="3">Totaux</th></tr>' . $tr . '<th class="ac">H</th><th class="ac">F</th><th class="ac">T</th></tr></thead><tbody>';

        $query = 'SELECT f.description as filiere, n.code as niveau, n.id as nid,
                            (SELECT count(id) FROM dbs_etudiant e, dbs_inscription ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id  AND (sexe = "F"  OR sexe = "f")) AS nbrFille,
                             (SELECT count(id) FROM dbs_etudiant e, dbs_inscription ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id AND (sexe = "M" OR sexe = "m")) AS nbrGarcon,
                             (SELECT  TRUNCATE(AVG(' . DATE("Y") . ' - DATE_FORMAT(dateNaiss,"%Y")),2)
                              FROM dbs_etudiant e, dbs_inscription ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id)  AS moyenneAge
                     FROM dbs_niveau n, dbs_filiere f
                     WHERE n.isDeleted = 0 and f.isDeleted = 0 and f.idInstitution =' . $this->session->userdata('idInstitution') . ' order by f.id, n.id';
        ;

        if ($this->input->post("option") == 'abandon') {
            $query = 'SELECT f.description as filiere, n.description as niveau, n.id as nid,
                            (SELECT count(e.id) FROM dbs_etudiant e, dbs_inscription_abandon ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id  AND (sexe = "F"  OR sexe = "f")) AS nbrFille,
                             (SELECT count(e.id) FROM dbs_etudiant e, dbs_inscription_abandon ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id AND (sexe = "M" OR sexe = "m")) AS nbrGarcon,
                             (SELECT  TRUNCATE(AVG(' . DATE("Y") . ' - DATE_FORMAT(dateNaiss,"%Y")),2)
                              FROM dbs_etudiant e, dbs_inscription_abandon ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id)  AS moyenneAge
                     FROM dbs_niveau n, dbs_filiere f
                     WHERE n.isDeleted = 0 and f.isDeleted = 0 and f.idInstitution =' . $this->session->userdata('idInstitution');
        }
        $res = $rs->sql($query);

        $f = '';
        $first = TRUE;
        $tot_f = 0;
        $tot_h = 0;
        if ($res) {
            foreach ($res as $row) {
                if ($row->filiere != $f) {
                    if ($first) {
                        $first = false;
                    } else {
                        $table .= '<td class="ac">' . $tot_h . '</td><td class="ac">' . $tot_f . '</td><td class="ac">' . ($tot_h + $tot_f ) . '</td></tr>';
                    }
                    $table .= '<tr><td class="al">' . $row->filiere . '</td>';
                    $f = $row->filiere;
                    $tot_f = 0;
                    $tot_h = 0;
                }
                $tot_f += $row->nbrFille;
                $tot_h += $row->nbrGarcon;
                $totalFille += $row->nbrFille;
                $totalGarcon += $row->nbrGarcon;
                $ar_tot['nh_' . $row->nid] += $row->nbrGarcon;
                $ar_tot['nf_' . $row->nid] += $row->nbrFille;
                $ar_tot['nt_' . $row->nid] += $row->nbrGarcon + $row->nbrFille;
                $table .= '<td class="ac">' . $row->nbrGarcon . '</td><td class="ac">' . $row->nbrFille . '</td><td class="ac">' . ($row->nbrFille + $row->nbrGarcon ) . '</td>';
            }
        }
        $table .= '<td class="ac">' . $tot_h . '</td><td class="ac">' . $tot_f . '</td><td class="ac">' . ($tot_h + $tot_f ) . '</td></tr><tr><th class="ar">TATAUX</th>';
        $ar = array_values($ar_tot);
        foreach ($ar as $v) {
            $table .= '<td class="ac">' . $v . '</td>';
        }
        $table .= '<th class="ac">' . $totalGarcon . '</th><th class="ac">' . $totalFille . '</th><th class="ac">' . ($totalFille + $totalGarcon ) . '</th></tr></tbody></table>';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('statetudiant') . ': ' . $this->input->post("option"));

        $rpt_date = $this->koriss_report->get_rpt_date('<b>' . date('d/m/Y') . '</b>');
        $rpt = new koriss_report("A4-L");

        $rpt->set_html_header_footer();
        $rpt->addContent($rpt_date);
        $rpt->addContent($title);
        $rpt->addContent($table);

        $r = $rpt->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $rpt->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function rpt_get_statistique_etudiant_excel() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $idAnnee = $rs->escape($this->input->get("annee"));
        $niveau = $rs->sql('Select description, id from dbs_niveau where isDeleted = 0');

        $totalFille = $totalGarcon = 0;
        $table = '<table><thead><tr><th rowspan="2" class="al">' . $this->lang->line('filiere') . '</th>';
        $tr = '<tr>';
        $ar_tot = array();
        if ($niveau) {
            foreach ($niveau as $row) {
                $table .= '<th colspan="3">' . $row->description . '</th>';
                $tr .= '<th class="ac">H</th><th class="ac">F</th><th class="ac">T</th>';
                $ar_tot['nh_' . $row->id] = 0;
                $ar_tot['nf_' . $row->id] = 0;
                $ar_tot['nt_' . $row->id] = 0;
            }
        }
        $table .= '<th colspan="3">Totaux</th></tr>' . $tr . '<th class="ac">H</th><th class="ac">F</th><th class="ac">T</th></tr></thead><tbody>';

        $query = 'SELECT f.description as filiere, n.code as niveau, n.id as nid,
                            (SELECT count(id) FROM dbs_etudiant e, dbs_inscription ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id  AND (sexe = "F"  OR sexe = "f")) AS nbrFille,
                             (SELECT count(id) FROM dbs_etudiant e, dbs_inscription ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id AND (sexe = "M" OR sexe = "m")) AS nbrGarcon,
                             (SELECT  TRUNCATE(AVG(' . DATE("Y") . ' - DATE_FORMAT(dateNaiss,"%Y")),2)
                              FROM dbs_etudiant e, dbs_inscription ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id)  AS moyenneAge
                     FROM dbs_niveau n, dbs_filiere f
                     WHERE n.isDeleted = 0 and f.isDeleted = 0 and f.idInstitution =' . $this->session->userdata('idInstitution') . ' order by f.id, n.id';

        if ($this->input->get("option") == 'abandon') {
            $query = 'SELECT f.description as filiere, n.description as niveau, n.id as nid,
                            (SELECT count(e.id) FROM dbs_etudiant e, dbs_inscription_abandon ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id  AND (sexe = "F"  OR sexe = "f")) AS nbrFille,
                             (SELECT count(e.id) FROM dbs_etudiant e, dbs_inscription_abandon ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id AND (sexe = "M" OR sexe = "m")) AS nbrGarcon,
                             (SELECT  TRUNCATE(AVG(' . DATE("Y") . ' - DATE_FORMAT(dateNaiss,"%Y")),2)
                              FROM dbs_etudiant e, dbs_inscription_abandon ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id)  AS moyenneAge
                     FROM dbs_niveau n, dbs_filiere f
                     WHERE n.isDeleted = 0 and f.isDeleted = 0 and f.idInstitution =' . $this->session->userdata('idInstitution');
        }
        $res = $rs->sql($query);

        $f = '';
        $first = TRUE;
        $tot_f = 0;
        $tot_h = 0;
        if ($res) {
            foreach ($res as $row) {
                if ($row->filiere != $f) {
                    if ($first) {
                        $first = false;
                    } else {
                        $table .= '<td class="ac">' . $tot_h . '</td><td class="ac">' . $tot_f . '</td><td class="ac">' . ($tot_h + $tot_f ) . '</td></tr>';
                    }
                    $table .= '<tr><td class="al">' . $row->filiere . '</td>';
                    $f = $row->filiere;
                    $tot_f = 0;
                    $tot_h = 0;
                }
                $tot_f += $row->nbrFille;
                $tot_h += $row->nbrGarcon;
                $totalFille += $row->nbrFille;
                $totalGarcon += $row->nbrGarcon;
                $ar_tot['nh_' . $row->nid] += $row->nbrGarcon;
                $ar_tot['nf_' . $row->nid] += $row->nbrFille;
                $ar_tot['nt_' . $row->nid] += $row->nbrGarcon + $row->nbrFille;
                $table .= '<td class="ac">' . $row->nbrGarcon . '</td><td class="ac">' . $row->nbrFille . '</td><td class="ac">' . ($row->nbrFille + $row->nbrGarcon ) . '</td>';
            }
        }
        $table .= '<td class="ac">' . $tot_h . '</td><td class="ac">' . $tot_f . '</td><td class="ac">' . ($tot_h + $tot_f ) . '</td></tr><tr><th class="ar">TATAUX</th>';
        $ar = array_values($ar_tot);
        foreach ($ar as $v) {
            $table .= '<td class="ac">' . $v . '</td>';
        }
        $table .= '<th class="ac">' . $totalGarcon . '</th><th class="ac">' . $totalFille . '</th><th class="ac">' . ($totalFille + $totalGarcon ) . '</th></tr></tbody></table>';

        header('Content-type: application/excel');
        $filename = 'export_data.xls';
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
           ' . $table . '
        </body></html>';
        echo $data;
    }

    public function rpt_attestation_inscription($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(3021)) {
                $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/attestation_inscription', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_attestation_inscription() {
        setlocale(LC_TIME, "fr_FR.utf8");
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $res = $rs->sql("SELECT matricule, ine, concat(nom, ' ', prenom) as nompren, date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, dateNaiss as dateNaissFormat, dateNaiss, lieuNaiss, n.description as nationalite, if(sexe='m','monsieur','mademoiselle') as titregenre, if(sexe='m','Masculin','Féminin') as sexe, email, tel, a.description annee, "
                . "picture, nomTuteur, contactTuteur, emailTuteur, lienParente, adresseDomicile, occupationTuteur, concat(niv.description,', au programme <b>', f.description, '</b>', if(s.id is null,'', concat(' option <b>', s.libelle, '</b>'))) as classe, jesoussignerToP, jesoussignerBottom "
                . "from ((dbs_etudiant e, dbs_inscription i, dbs_filiere f, dbs_niveau niv, dbs_annee_scholaire a) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite)  left outer join dbs_nationalite n on n.id=e.idNation "
                . "where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and i.idNiveau = niv.id and i.idAnnee =? and i.idFiliere = ? and e.id = ?", array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("etudiant")));

        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $content = '';
        $ine_html = !empty($res[0]->ine) ? htmlspecialchars($res[0]->ine, ENT_QUOTES, 'UTF-8') : '';
        $ine_inline = $ine_html !== '' ? " (N° INE : <b>" . $ine_html . "</b>)" : "";
        $ine_li = $ine_html !== '' ? "<li><b>INE :</b> " . $ine_html . "</li>" : "";

        switch ($this->config->item("option_attestation_inscription")) {
            case 'M01':
                $content = "<div> 
                        <div style='font-size:30px; text-align:center; '><b><u>ATTESTATION D'INSCRIPTION</u></b></div>
                        <div style='font-size:23px; line-height:1.6; text-align:justify; padding:0px 20px;'>
                           <p style='text-align:justify; font-size:20px;'>
                                " . $res[0]->jesoussignerToP . ' ' . $res[0]->titregenre . " <b> " . $res[0]->nompren . "</b>" . $ine_inline . " né(e) le  <b>" . strftime("%d %B %Y", strtotime($res[0]->dateNaissFormat)) . "</b> à <b>" . $res[0]->lieuNaiss . "</b> est régulièrement inscrit(e) en <b>" . $res[0]->classe . "</b>, au titre de l'année universitaire <b>" . $res[0]->annee . "</b>.
                           </p>
                           <p style='text-align:justify;'>
                               En foi de quoi, cette attestation lui est délivrée pour servir et valoir ce que de droit.
                           </p>
                           <p style='font-size:13px; '>
                                <b><i>N.B: il ne sera délivré qu’une seule attestation. Il appartient à l’étudiant(e) d’en faire établir des copies certifiées conformes.</i></b>
                           </p>
                        </div>
                        <p style='text-align: right; font-size:20px; '>Fait à " . $this->config->item('etablissement_location') . " le, " . strftime("%d %B %Y", strtotime(date('Y-m-d'))) . "</p>
                        " . $res[0]->jesoussignerBottom . "
                    </div>
                    ";
                break;
            default:
                $content = "<div> 
                        <p style='text-align: right; font-size:20px; '>" . $this->config->item('etablissement_location') . ", " . strftime("%d %B %Y", strtotime(date('Y-m-d'))) . "</p>
                        <div style='font-size:25px; text-align:center; '><b><u>ATTESTATION DE PREINSCRIPTION</u></b></div>
                        <div style='font-size:20px; line-height:1.6; text-align:justify;'>
                           <p style='text-align:justify;'>
                                " . $res[0]->jesoussignerToP . "
                               <ul>
                                    <li><b>Nom & prénom:</b>  " . $res[0]->nompren . "</li>
                                    <li><b>Né(e) le :</b>  " . $res[0]->dateNaiss . " <b>à</b> " . $res[0]->lieuNaiss . "</li>
                                    <li><b>Matricule:</b>  " . $res[0]->matricule . "</li>
                                    " . $ine_li . "
                               </ul>
                               est régulièrement inscrit(e) dans notre établissement en " . $res[0]->classe . ", au titre de l'année universitaire <b>" . $res[0]->annee . "</b>.
                           </p>
                           <p style='text-align:justify;'>
                               En foi de quoi, la présente attestation lui est délivrée pour servir et valoir ce que de droit.
                           </p>
                           <p style='font-size:11px; '>
                                <b><i>N.B: il ne sera délivré qu’une seule attestation. Il appartient à l’interressé(e) d’en faire établir des copies certifiées conformes.</i></b>
                           </p>
                        </div>
                        " . $res[0]->jesoussignerBottom . "
                    </div>
                    ";
                break;
        }

        $this->koriss_report->set_html_header_footer("ex");
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function rpt_get_attestation_preinscription() {
        setlocale(LC_TIME, "fr_FR.utf8");
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $res = $rs->sql("SELECT matricule, concat(nom, ' ', prenom) as nompren, date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, dateNaiss as dateNaissFormat, date_format(dateNaiss, '%d/%m/%Y') as dateNaiss, lieuNaiss, n.description as nationalite, if(sexe='m','Masculin','Féminin') as sexe, email, tel, a.description annee, "
                . "if(sexe='m','monsieur','mademoiselle') as titregenre, picture, nomTuteur, contactTuteur, emailTuteur, lienParente, adresseDomicile, occupationTuteur, concat(niv.description,', <b>', f.description, '</b>', if(s.id is null,'', concat(' option <b>', s.libelle, '</b>'))) as classe, jesoussignerToP, jesoussignerBottom "
                . "from ((dbs_etudiant e, dbs_inscription i, dbs_filiere f, dbs_niveau niv, dbs_annee_scholaire a) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite)  left outer join dbs_nationalite n on n.id=e.idNation "
                . "where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and i.idNiveau = niv.id and i.idAnnee =? and i.idFiliere = ? and e.id = ?", array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("etudiant")));

        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $content = '';

        switch ($this->config->item("option_attestation_inscription")) {
            case 'M01':
                $content = "<div> 
                        <div style='font-size:30px; text-align:center; '><b><u>ATTESTATION DE PREINSCRIPTION</u></b></div>
                        <div style='font-size:23px; line-height:1.6; text-align:justify; padding:0px 20px;'>
                           <p style='text-align:justify; font-size:20px;'>
                                " . $res[0]->jesoussignerToP . ' ' . $res[0]->titregenre . "<b> " . $res[0]->nompren . "</b> né(e) le  <b>" . strftime("%d %B %G", strtotime($res[0]->dateNaissFormat)) . "</b> à <b>" . $res[0]->lieuNaiss . "</b> est accepté(e) dans notre établissement en <b>" . $res[0]->classe . "</b>, au titre de l'année universitaire <b>" . $res[0]->annee . "</b>, sous réserve d'acquitement des obligations adminitratives y afférant.
                           </p>
                           <p style='text-align:justify;'>
                               En foi de quoi, la présente attestation lui est délivrée pour servir et valoir ce que de droit.
                           </p>
                           <p style='font-size:13px; '>
                                <b><i>N.B: il ne sera délivré qu’une seule attestation. Il appartient à l’étudiant(e) d’en faire établir des copies certifiées conformes.</i></b>
                           </p>
                        </div>
                        <p style='text-align: right; font-size:20px; '>Fait à " . $this->config->item('etablissement_location') . " le, " . strftime("%d %B %G", strtotime(date('Y-m-d'))) . "</p>
                        " . $res[0]->jesoussignerBottom . "
                    </div>
                    ";
                break;
            default:
                $content = "<div> 
                        <p style='text-align: right; font-size:20px; '>" . $this->config->item('etablissement_location') . ", " . date('d M Y') . "</p>
                        <div style='font-size:25px; text-align:center; '><b><u>ATTESTATION DE PREINSCRIPTION</u></b></div>
                        <div style='font-size:20px; line-height:1.6; text-align:justify;'>
                           <p style='text-align:justify;'>
                                " . $res[0]->jesoussignerToP . "
                               <ul>
                                    <li><b>Nom & prénom:</b>  " . $res[0]->nompren . "</li>
                                    <li><b>Né(e) le :</b>  " . $res[0]->dateNaiss . " <b>à</b> " . $res[0]->lieuNaiss . "</li>
                                    <li><b>Matricule:</b>  " . $res[0]->matricule . "</li>
                               </ul>
                               est accepté(e) dans notre établissement en " . $res[0]->classe . ", au titre de l'année universitaire <b>" . $res[0]->annee . "</b>, sous réserve d'acquitement des obligations adminitratives y afférant.
                           </p>
                           <p style='text-align:justify;'>
                               En foi de quoi, la présente attestation lui est délivrée pour servir et valoir ce que de droit.
                           </p>
                           <p style='font-size:11px; '>
                                <b><i>N.B: il ne sera délivré qu’une seule attestation. Il appartient à l’étudiant(e) d’en faire établir des copies certifiées conformes.</i></b>
                           </p>
                        </div>
                        " . $res[0]->jesoussignerBottom . "
                    </div>
                    ";
                break;
        }

        $this->koriss_report->set_html_header_footer("ex");
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function rpt_get_certificaticat() {
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $res = $rs->sql("SELECT matricule, concat(nom, ' ', prenom) as nompren, date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, date_format(dateNaiss, '%d/%m/%Y') as dateNaiss, lieuNaiss, n.description as nationalite, if(sexe='m','Masculin','Féminin') as sexe, email, tel, a.description annee, "
                . "picture, nomTuteur, contactTuteur, emailTuteur, lienParente, adresseDomicile, occupationTuteur, concat(niv.description,', <b>', f.description, '</b>', if(s.id is null,'', concat(' option <b>', s.libelle, '</b>'))) as classe, jesoussignerToP, jesoussignerBottom "
                . "from ((dbs_etudiant e, dbs_inscription i, dbs_filiere f, dbs_niveau niv, dbs_annee_scholaire a) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite)  left outer join dbs_nationalite n on n.id=e.idNation "
                . "where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and i.idNiveau = niv.id and i.idAnnee =? and i.idFiliere = ? and e.id = ?", array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("etudiant")));

        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        $content = "<div> 
                        <p style='text-align: right; font-size:20px; '>" . $this->config->item('etablissement_location') . ", " . date('d M Y') . "</p>
                        <div style='font-size:25px; text-align:center; '><b><u>CERTIFICAT DE SCOLARITE</u></b></div>
                        <div style='font-size:20px; line-height:1.6; text-align:justify;'>
                           <p style='text-align:justify;'>
                                " . $res[0]->jesoussignerToP . "
                               <ul>
                                    <li><b>Nom & prénom:</b>  " . $res[0]->nompren . "</li>
                                    <li><b>Né(e) le :</b>  " . $res[0]->dateNaiss . " <b>à</b> " . $res[0]->lieuNaiss . "</li>
                                    <li><b>Matricule:</b>  " . $res[0]->matricule . "</li>
                               </ul>
                               est régulièrement inscrit(e) dans notre établissement en " . $res[0]->classe . ", au titre de l'année universitaire <b>" . $res[0]->annee . "</b>.
                           </p>
                           <p style='text-align:justify;'>
                               En foi de quoi, ce présent certificat lui est délivrée pour servir et valoir ce que de droit.
                           </p>
                           <p style='font-size:11px; '>
                                <b><i>N.B: il ne sera délivré qu’un seul certificat. Il appartient à l’étudiant(e) d’en faire établir des copies certifiées conformes.</i></b>
                           </p>
                        </div>
                        " . $res[0]->jesoussignerBottom . "
                    </div>
                    ";
        $this->koriss_report->set_html_header_footer("ex");
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function fiche_inscription($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(3007)) {
                $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/fiche_inscription', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function fiche_inscription_pdf() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $this->load->library('koriss_report');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        $res = $rs->sql("SELECT nom, prenom, date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, date_format(dateNaiss, '%d/%m/%Y') as dateNaiss, lieuNaiss, n.description as nationalite, if(sexe='m','Masculin','Féminin') as sexe, email, tel, a.description annee, "
                . "picture, nomTuteur, contactTuteur, emailTuteur, lienParente, adresseDomicile, occupationTuteur, f.description as filiere, concat(niv.description, if(s.id is null,'', concat(' option <b>', s.libelle, '</b>'))) as niveau "
                . "from ((dbs_etudiant e, dbs_inscription i, dbs_filiere f, dbs_niveau niv, dbs_annee_scholaire a) left outer join dbs_filiere_specialite s on s.id = i.idSpecialite)  left outer join dbs_nationalite n on n.id=e.idNation "
                . "where a.id = i.idAnnee and i.idEtudiant = e.id and i.idFiliere = f.id and i.idNiveau = niv.id and i.idAnnee =? and i.idFiliere = ? and e.id = ?", array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("etudiant")));
        $cur = $rs->sql('Select * from dbs_etudiant_cursus where idEtudiant = ?', $this->input->post("etudiant"));
        $table = '';
        if ($cur) {
            $fields[0] = array("property" => "style='text-align:left;'", "value" => "universite");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "annee");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "niveau");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "filiere");
            $fields[4] = array("property" => "style='text-align:center;'", "value" => "resultat");

            $header[0] = array("property" => "style='text-align:left;  width:240px;'", "value" => $this->lang->line('institut'));
            $header[1] = array("property" => "style='text-align:left;  width:100px;'", "value" => $this->lang->line('anneeacademique'));
            $header[2] = array("property" => "style='text-align:left; width:150px;'", "value" => $this->lang->line('niveau'));
            $header[3] = array("property" => "style='text-align:left; width:240px;'", "value" => $this->lang->line('filièreformation'));
            $header[4] = array("property" => "style='text-align:center; width:140px;'", "value" => $this->lang->line('resultat'));

            $table = $this->koriss_report->generate_table($cur, $fields, $header, 'class = "table table-bordered"');
        } else {
            $table = "<table class = 'table table-bordered'  ><thead><tr><th style='text-align:left;' >" . $this->lang->line('anneeacademique') . "</th><th style='text-align:left;' >" . $this->lang->line('nivann') . "</th><th style='text-align:left;' >" . $this->lang->line('filièreformation') . "</th><th style='text-align:center;' >" . $this->lang->line('resultat') . "</th></tr></thead><tbody><tr><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:center; height:25px;' ></td></tr><tr><td style='text-align:left;height:25px;' ></td><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:center;' ></td></tr><tr><td style='text-align:left;height:25px;' ></td><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:center;' ></td></tr></tbody></table>";
        }

        $content = '
                <div style="width:100%; height:950px; border:3px double #000; padding:5px;">
                    <div style="width:100%; font-size:15px;">
                        <div style="margin-top:5px;">
                            <div style="margin-top:-20px;margin-left:480px; width:150px; height:150px; border: 1px solid #001; padding:15px;"> 
                                <img style="width:140px;" src="' . base_url() . 'dbfiles/etudiant_profile/' . $res[0]->picture . '" />
                            </div>
                        </div>
                        <div style="border-bottom:1px solid #000;"><b>IDENTITE</b></div>
                        <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('firstname') . ': </b> <div style="margin-left:45px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->nom . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="height:20px; margin-top:0px; float:right; width:100%"><b>' . $this->lang->line('lastname') . ': </b> <div style="margin-left:65px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->prenom . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:40%; margin-top:0px;" ><b>' . $this->lang->line('datenaiss') . ': </b> <div style="margin-left:120px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->dateNaiss . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:59%"><b>' . $this->lang->line('lieunaiss') . ': </b> <div style="margin-left:140px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->lieuNaiss . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:55%; margin-top:0px;" ><b>' . $this->lang->line('nationalite') . ': </b> <div style="margin-left:95px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >' . $res[0]->nationalite . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:44%"><b>' . $this->lang->line('sex') . ': </b> <div style="margin-left:40px; margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->sexe . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:60%; margin-top:0px;" ><b>' . $this->lang->line('email') . ': </b> <div style="margin-left:55px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->email . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:39%"><b>' . $this->lang->line('tel') . ': </b> <div style="margin-left:60px; margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->tel . '</div></div>
                         </div>
                        <div style="margin-top:30px;border-bottom:1px solid #000;"><b>PERSONNE A CONTACTER EN CAS DE BESOIN</b></div>
                        <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('nompren') . ': </b> <div style="margin-left:125px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->nomTuteur . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:50%; margin-top:0px;" ><b>' . $this->lang->line('relationship') . ': </b> <div style="margin-left:105px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->lienParente . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:49%"><b>' . $this->lang->line('occupation') . ': </b> <div style="margin-left:95px; margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->occupationTuteur . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:50%; margin-top:0px;" ><b>' . $this->lang->line('email') . ': </b> <div style="margin-left:55px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->emailTuteur . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:49%"><b>' . $this->lang->line('tel') . ': </b> <div style="margin-left:55px; margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->contactTuteur . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:30px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('adressedom') . ': </b> <div style="margin-left:135px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->adresseDomicile . '</div></div>
                         </div>
                         
                         <div style="margin-top:30px;border-bottom:1px solid #000;"><b>DETAILS DE L\'INSCRIPTION</b></div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('filiere') . ': </b> <div style="margin-left:60px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >' . $res[0]->filiere . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('niveau') . ': </b> <div style="margin-left:70px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >' . $res[0]->niveau . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:50%; margin-top:0px;" ><b>' . $this->lang->line('dateInscription') . ': </b> <div style="margin-left:125px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->dateInscrit . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:30px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('observation') . ': </b> <div style="margin-left:105px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                            <div style="margin-left:0px; margin-top:20px; height:10px; width:100%; border-bottom:1px dotted #000;" ></div>
                         </div>
                         <p style="page-break-after:always"></p>
                         <div style="margin-top:30px;border-bottom:1px solid #000;"><b>CURSUS ACADEMIQUE</b></div>
                         <div style="width:100%; margin-top:20px;">' . $table . '</div>
                    </div>
                </div>
              ';

        $title = $this->koriss_report->get_rpt_title($this->lang->line("ficheins") . ' ANNEE SCOLAIRE ' . $res[0]->annee . '');
        $rpt_date = $this->koriss_report->get_rpt_date($this->input->post('rpt_date'));

        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    /*
     * Transaction end here
     * 
     */

    public function validate_matricule_etudiant() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $etudiant = $this->input->post("etudiant");
        $mat = $this->input->post("matricule");
        $res = FALSE;
        if ($etudiant > 0) {
            $sql = "SELECT id
                            FROM dbs_etudiant  
                            WHERE matricule = ? AND  id != ? AND idInstitution = $idInstitution ";
            $res = $rs->sql($sql, array($mat, $etudiant));
        } else {
            $sql = "SELECT id
                            FROM dbs_etudiant  
                            WHERE matricule = ? AND idInstitution = $idInstitution ";
            $res = $rs->sql($sql, array($mat));
        }
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    public function validateDescription() {
        $rs = new RecordSet();
        $target = $this->input->post("target");
        $value = $this->input->post("value");
        $idInstitution = $this->session->userdata('idInstitution');
        switch ($target) {
            case md5("occupation"):
                $sql = "SELECT id
                            FROM dbs_occupation  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                $para = array($value);
                $rs->sql($sql, $para);
                break;

            case md5("document"):
                $sql = "SELECT id
                            FROM dbs_type_document  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                $para = array($value);
                $rs->sql($sql, $para);
                break;
            case md5("niveauclasse"):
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
            case md5("classe"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_classe  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_classe  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                }

                $rs->sql($sql, $para);
                break;
            case md5("ecole"):
                $code = $this->input->post("code");
                $para[] = $value;
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_ecoles  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                } else {
                    $sql = "SELECT id
                            FROM dbs_ecoles  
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

    /*
     * parameter sanction  start
     * 
     */

    public function sanctionlist($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(3017)) {
                $rs = new RecordSet("Select * 
                                    from dbs_discipline_sanction
                                    where isDeleted = 0 AND idInstitution = ?", $this->session->userdata('idInstitution'));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/sanction_list', $data, TRUE)));
            } else {
                $footer = '<b utton class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_sanction() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');

        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => $this->session->userdata('idInstitution')
        );
        $data = $rs->getFormdata(array("description", "brefDesc", "condition"));
        $status = $rs->update($data, $where, "dbs_discipline_sanction");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function savenew_sanction() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');

        $data = $rs->getFormdata(array("description", "brefDesc", "condition"));
        $data["idInstitution"] = $idInstitution;
        $status = $rs->insert($data, "dbs_discipline_sanction");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_sanction() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => $this->session->userdata('idInstitution')
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_discipline_sanction");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * parameter sanction  end
     * 
     */

    /*
     * parameter nationalite start
     * 
     */

    public function nationalitelist($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $data["dataset"] = $rs->sql("Select * from dbs_nationalite where isDeleted = 0 AND idInstitution = ?", $this->session->userdata('idInstitution'));
            $data["datasetpays"] = $rs->sql("Select * from dbs_pays where isDeleted = 0 AND idInstitution = ?", $this->session->userdata('idInstitution'));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/nationalite_list', $data, TRUE)));
        }
    }

    public function nationaliteedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        if ($ajax) {
            $data["recordID"] = $this->input->post("code");
            $data["description"] = $this->input->post("description");
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/nationalite_trans', $data, TRUE), "footer" => $footer));
        }
    }

    public function nationalitenew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/nationalite_trans', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function update_nationalite() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select * from dbs_nationalite where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => $this->session->userdata('idInstitution')
            );
            $status = $rs->update(array("description" => $this->input->post("description")), $where, "dbs_nationalite", 13);
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function savenew_nationalite() {
        $rs = new RecordSet();

        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select * from dbs_nationalite where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $data = array(
                "description" => $this->input->post("description"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->insert($data, "dbs_nationalite", 12);
            if ($status) {
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function delete_nationalite() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => $this->session->userdata('idInstitution')
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_nationalite", 14);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function refresh_nationalite_list() {
        $idInstitution = $this->session->userdata('idInstitution');
        $rs = new RecordSet("Select id, description from dbs_nationalite where isDeleted = 0 And idInstitution = $idInstitution ");
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    /*
     * parameter pays start
     * 
     */

    public function payslist($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            $rs = new RecordSet("Select * from dbs_pays where isDeleted = 0 AND idInstitution = ?", $this->session->userdata('idInstitution'));
            $data["dataset"] = $rs->resultObject;
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/pays_list', $data, TRUE)));
        }
    }

    public function paysedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        if ($ajax) {
            $data["recordID"] = $this->input->post("code");
            $data["description"] = $this->input->post("description");
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/pays_trans', $data, TRUE), "footer" => $footer));
        }
    }

    public function paysnew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        if ($ajax) {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/pays_trans', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function update_pays() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select * from dbs_pays where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => $this->session->userdata('idInstitution')
            );
            $status = $rs->update(array("description" => $this->input->post("description")), $where, "dbs_pays", 13);
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function savenew_pays() {
        $rs = new RecordSet();

        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select * from dbs_pays where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $data = array(
                "description" => $this->input->post("description"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->insert($data, "dbs_pays", 12);
            if ($status) {
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function delete_pays() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => $this->session->userdata('idInstitution')
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_pays", 14);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function refresh_pays_list() {
        $idInstitution = $this->session->userdata('idInstitution');
        $rs = new RecordSet("Select id, description from dbs_pays where isDeleted = 0 And idInstitution = $idInstitution ");
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    /*
     * parameter nationalite end
     * 
     */


    /*
     * parameter type document start
     * 
     */

    public function documentlist($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(3014)) {
                $rs = new RecordSet("Select * from dbs_type_document where isDeleted = 0 AND idInstitution = ?", $this->session->userdata('idInstitution'));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/document_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function documentedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(3014)) {
                $data["recordID"] = $this->input->post("code");
                $data["description"] = $this->input->post("description");
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/document_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function documentnew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(3014)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/document_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_document() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select * from dbs_type_document where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => $this->session->userdata('idInstitution')
            );
            $status = $rs->update(array("description" => $this->input->post("description")), $where, "dbs_type_document", 16);
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function savenew_document() {
        $rs = new RecordSet();

        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select id from dbs_type_document where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $data = array(
                "description" => $this->input->post("description"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->insert($data, "dbs_type_document", 15);
            if ($status) {
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function delete_document() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => $this->session->userdata('idInstitution')
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_type_document", 17);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function refresh_type_document_list() {
        $idInstitution = $this->session->userdata('idInstitution');
        $rs = new RecordSet("Select id, description from dbs_type_document where isDeleted = 0 And idInstitution = $idInstitution ");
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    /*
     * parameter type document end
     * 
     */

    /*
     * parameter ecoles start
     * 
     */

    public function ecolelist($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(3013)) {
                $rs = new RecordSet("Select *
                                    from dbs_ecoles
                                    where isDeleted = 0 AND idInstitution = ?", $this->session->userdata('idInstitution'));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/ecole_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ecoleedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(3013)) {
                $idInstitution = $this->session->userdata('idInstitution');
                $data["recordID"] = $this->input->post("code");
                $data["description"] = $this->input->post("desc");
                $data["tel"] = $this->input->post("tel");
                $data["email"] = $this->input->post("email");
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/ecole_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ecolenew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $idInstitution = $this->session->userdata('idInstitution');

        if ($ajax) {
            if ($rs->isAuthorized(3013)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/ecole_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_ecole() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select * from dbs_ecoles "
                . "where idInstitution = $idInstitution AND description = ? and "
                . "id != ? ", array($this->input->post("description"), $this->input->post("code")));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => $this->session->userdata('idInstitution')
            );
            $data = $rs->getFormdata(array("description", "tel", "email"));
            $status = $rs->update($data, $where, "dbs_ecoles", 25);
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function savenew_ecole() {
        $rs = new RecordSet();

        $idInstitution = $this->session->userdata('idInstitution');
        $rs->sql("Select id from dbs_ecoles where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $data = $rs->getFormdata(array("description", "tel", "email"));
            $data ["idInstitution"] = $idInstitution;
            $status = $rs->insert($data, "dbs_ecoles", 24);
            if ($status) {
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function delete_ecole() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => $this->session->userdata('idInstitution')
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_ecoles", 26);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function refresh_ecoles_list() {
        $idInstitution = $this->session->userdata('idInstitution');
        $rs = new RecordSet("Select id, description, email, tel from dbs_ecoles where isDeleted = 0 And idInstitution = $idInstitution ");
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    /*
     * parameter ecoles end
     * 
     */

    /*
     * repporting
     * 
     */

    public function rpt_schedule($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($rs->isAuthorized(3009)) {
                if ($currentYear) {
                    $data["scholaryear"] = $currentYear[0]->description;
                    $data["idyear"] = $currentYear[0]->id;

                    $data["scholar_nextyear"] = FALSE;
//                    $nextyear = $this->general->get_scholar_year(2);
//                    if ($nextyear) {
//                        $ny1 = date("Y", strtotime($nextyear[0]->datedebut));
//                        $ny2 = date("Y", strtotime($nextyear[0]->datefin));
//                        $ny = ($ny1 == $ny2) ? $ny1 : $ny1 . "-" . $ny2;
//                        if ($ny == $y) {
//                            $ny = "(+)" . $ny;
//                        }
//                        $data["scholar_nextyear"] = $ny;
//                        $data["idnextyear"] = $nextyear[0]->id;
//                    }

                    $rsClasse = new RecordSet("Select id, description, idNiveau, nbreplace
                                            From dbs_classe
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                    $data["rsclasse"] = $rsClasse;
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/schedule', $data, TRUE)));
                } else {
                    $data["status"] = "current_year";
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_schedule($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        $week_day = array(0, $this->lang->line('monday'),
            $this->lang->line('tuesday'),
            $this->lang->line('wednesday'),
            $this->lang->line('thursday'),
            $this->lang->line('friday'),
            $this->lang->line('saturday'),
            $this->lang->line('sunday'));

        $rs->sql("Select s.jour,  CONCAT(s.heureDebut,' - ', s.heureFin) AS heure, CONCAT(p.nom,' ', p.prenom) AS prof, p.tel, m.description AS matiere 
                  from dbs_professeur_schedule s, dbs_professeur p, dbs_matiere m
                  where s.idProf = p.id AND s.idMatiere = m.id AND p.idInstitution = $idInstitution  AND s.idClasse = ? ORDER BY jour", $this->input->post("classe"));

        if ($rs->resultObject) {
            foreach ($rs->resultObject as $row) {
                $row->jour = $week_day[$row->jour];
            }
        }
        if ($export) {

            $this->load->library('koriss_report');

            $fields[0] = array("property" => "style='text-align:left;'", "value" => "prof");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "matiere");
            $fields[2] = array("property" => "style='text-align:center;'", "value" => "jour");
            $fields[3] = array("property" => "style='text-align:center;'", "value" => "heure");

            $header[0] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('prof'));
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('matiere'));
            $header[2] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('jours'));
            $header[3] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('heure'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $title = $this->koriss_report->get_rpt_title($this->input->post('titre'));
            $rpt_date = $this->koriss_report->get_rpt_date($this->input->post('rpt_date'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_abscense($ajax = FALSE) {

        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($rs->isAuthorized(3008)) {

                $sql = "Select id, status, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where (status = 1 OR status = 3) and idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $rsClasse = new RecordSet("Select id, description, idNiveau, nbreplace
                                            From dbs_classe
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $rsMatiere = new RecordSet("Select id, code, description
                                            From dbs_matiere
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $data["rsMatiere"] = $rsMatiere;

                $data["rsclasse"] = $rsClasse;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/absence', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function reinscripiton_auto($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');

        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);

        $sql = "Select id, status, dateDebut, datefin,  description "
                . "From dbs_annee_scholaire "
                . "Where status = 3 and idInstitution =  $idInstitution "
                . "Order BY datedebut";
        $data["rsAnnee"] = new RecordSet($sql);

        if ($ajax) {
            if ($rs->isAuthorized(3004)) {
                if ($currentYear) {
                    $data["cy_des"] = $currentYear[0]->description;
                    $data["cy_id"] = $currentYear[0]->id;
                    $this->load->helper('functions_helper');
                } else {
                    $data["status"] = "current_year";
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/reinscripiton_auto', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function reinscripiton_auto_save() {
        $rs = new RecordSet();
        $etudiant = $this->input->post("etudiant");
        $solde = $this->input->post("solde");
        $specialite = 0;
        $idBourseclasse = 0;
        if ($this->input->post("specialite") > 0) {
            $specialite = $this->input->post("specialite");
        }
        $montantFrais = $rs->toNumeric($this->input->post("frais_total"));
        $hasBourse = $this->input->post("hasBourse");
        $bourse = $this->input->post("idBourse");
        if ($this->input->post("hasBourse")) {
            $res = $rs->sql('Select * from dbs_bourse_classe where idFiliere = ? and idNiveau = ? and idSpecialite = ? and idTypeinscription = ? and idBourse = ? ',
                    array($this->input->post("filiere"), $this->input->post("niveau"), $specialite, $this->input->post("type"), $bourse));
            if ($res) {
                $montantFrais = $res[0]->montantNonprisencpt;
                $idBourseclasse = $res[0]->id;
            } else {
                $hasBourse = 0;
                $bourse = null;
            }
        }

        $n = sizeof($etudiant);
        for ($i = 0; $i < $n; $i++) {
            $para = array($etudiant[$i], $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
            $rs->query('Delete from dbs_inscription where idEtudiant = ? and idAnnee = ? and idFiliere = ?  and  idNiveau = ?', $para);
            $rs->query('Delete from dbs_etudiant_matiere where idEtudiant = ? and idAnnee = ? and idMatiere in '
                    . '(Select id from dbs_matiere where idFiliere = ? and idNiveau = ?)', $para);
            $rs->insert(array(
                "idEtudiant" => $etudiant[$i],
                "idAnnee" => $this->input->post("annee"),
                "idFiliere" => $this->input->post("filiere"),
                "idNiveau" => $this->input->post("niveau"),
                "idSpecialite" => $specialite,
                "idTypeinscription" => $this->input->post("type"),
                "dateInscrit" => $rs->toDate($this->input->post("dateInscrit")),
                "isConfirmed" => $this->input->post("isConfirmed"),
                "idBourse" => $bourse,
                "hasBourse" => $this->input->post("hasBourse"),
                "totalCharge" => $montantFrais,
                "solde" => $montantFrais,
                "scolarite_annee_en_cours" => $montantFrais,
                "netapayer" => $montantFrais
                    ), "dbs_inscription");

            $sql = 'Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                    select ' . $etudiant[$i] . ' as idEtudiant,  id as idMatiere, ' . $this->input->post("annee") . '
                     From dbs_matiere m, dbs_matiere_affectation ma where ma.idMatiere = m.id and ma.idAnnee = ? and idFiliere = ? and idNiveau = ? and idSpecialite = ? 
                    ';
            $rs->query($sql, array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $specialite));

            if ($idBourseclasse == 0) {
                $charge = $this->input->post("charge");
                $montant = $this->input->post("montant");
                $k = sizeof($charge);
                for ($p = 0; $p < $k; $p++) {
                    $data = array(
                        'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                        'idEtudiant' => $etudiant[$i],
                        'idAnnee' => $this->input->post("annee"),
                        'idFiliere' => $this->input->post("filiere"),
                        'idNiveau' => $this->input->post("niveau"),
                        'idSpecialite' => $specialite,
                        'idType' => $charge[$p],
                        'remarque' => '-|-',
                        'montant' => $rs->toNumeric($montant[$p]),
                        'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                        'createdBy' => $this->session->userdata('idUser')
                    );
                    $rs->insert($data, 'dbs_finance_etudiant_charge');
                }
            } else {
                $res = $rs->sql('Select * from dbs_bourse_classe_charge where montantPartetudiant > 0 and idBourseclasse = ?', $idBourseclasse);
                if ($res) {
                    $n = sizeof($res);
                    for ($i = 0; $i < $n; $i++) {
                        $data = array(
                            'numCharge' => $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge'),
                            'idEtudiant' => $etudiant[$i],
                            'idAnnee' => $this->input->post("annee"),
                            'idFiliere' => $this->input->post("filiere"),
                            'idNiveau' => $this->input->post("niveau"),
                            'idSpecialite' => $specialite,
                            'idType' => $res[$i]->idCharge,
                            'remarque' => '-|-',
                            'montant' => $res[$i]->montantPartetudiant,
                            'dateCharge' => $rs->toDate($this->input->post("dateInscrit")),
                            'createdBy' => $this->session->userdata('idUser')
                        );
                        $rs->insert($data, 'dbs_finance_etudiant_charge');
                    }
                }
            }
        }

        print json_encode(array("status" => "success"));
    }

    public function reinscription_auto_load_etudiant() {
        $rs = new RecordSet();
        $res = false;
        $old_specialite = ($this->input->post('old_specialite') > 0) ? $this->input->post('old_specialite') : 0;
        switch ($this->input->post('optionprovenance')) {
            case 'annuler':
                $para = array($this->input->post('old_filiere'), $this->input->post('annee_precedent'), $this->input->post('filiere'), $this->input->post('annee_en_cours'));
                $res = $rs->sql('Select e.id, matricule, concat(nom, " ", prenom) as nompren, ifnull(round(moy_finale,2),0) as moy_finale, solde '
                        . 'From (dbs_etudiant e, dbs_inscription_annulation i) left outer join dbs_moyenne_annuelle m on m.idAnnee=i.idAnnee and e.id=m.idEtudiant '
                        . 'Where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idEtudiant not in  '
                        . '(Select idEtudiant from dbs_inscription where idFiliere = ? and idAnnee = ? )', $para);
                break;
            case 'abandon':
                $para = array($this->input->post('old_filiere'), $this->input->post('annee_precedent'), $this->input->post('filiere'), $this->input->post('annee_en_cours'));
                $res = $rs->sql('Select e.id, matricule, concat(nom, " ", prenom) as nompren, ifnull(round(moy_finale,2),0) as moy_finale, solde '
                        . 'From (dbs_etudiant e, dbs_inscription_abandon i) left outer join dbs_moyenne_annuelle m on m.idAnnee=i.idAnnee and e.id=m.idEtudiant '
                        . 'Where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idEtudiant not in  '
                        . '(Select idEtudiant from dbs_inscription where idFiliere = ? and idAnnee = ? )', $para);
                break;
            default:
                $para = array($this->input->post('old_filiere'), $this->input->post('old_niveau'), $old_specialite, $this->input->post('annee_precedent'), $this->input->post('filiere'), $this->input->post('annee_en_cours'));
                $res = $rs->sql('Select e.id, matricule, concat(nom, " ", prenom) as nompren, ifnull(round(moy_finale,2),0) as moy_finale, solde '
                        . 'From (dbs_etudiant e, dbs_inscription i) left outer join dbs_moyenne_annuelle m on m.idAnnee=i.idAnnee and i.idEtudiant=m.idEtudiant '
                        . 'Where i.idEtudiant = e.id and i.idFiliere = ? and i.idNiveau = ? and i.idSpecialite = ? and i.idAnnee = ? and i.idEtudiant not in  '
                        . '(Select idEtudiant from dbs_inscription where idFiliere = ? and idAnnee = ? )', $para);
                break;
        }
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function etat_inscription_annuller($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            if ($rs->isAuthorized(3005)) {
                $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/etat_inscription_annuller', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function etat_inscription_annuller_pdf($export = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $para = array($this->input->post("annee"));

        $and = '';

        if ($this->input->post("filiere") > 0) {
            $para[] = $this->input->post("filiere");
            $and .= ' AND ins.idFiliere = ? ';
        }

        if ($this->input->post("niveau") > 0) {
            $para[] = $this->input->post("niveau");
            $and .= ' AND ins.idNiveau = ? ';
        }



        $res = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel, netapayer, totalVersement, solde
                        FROM dbs_etudiant e, dbs_inscription_annulation ins
                        WHERE e.id = ins.idEtudiant   and ins.idAnnee = ?  $and
                        order by nom,prenom ", $para);

        $n = $c = $s = 0;
        if ($res) {
            foreach ($res as $row) {
                $n += $row->netapayer;
                $c += $row->totalVersement;
                $s += $row->solde;
            }
        }

        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar">' . $this->lang->line('cumulcharge') . '</td>
                             <td class="ar">' . $n . '</td>
                         </tr>
                         <tr>
                             <td class="ar">' . $this->lang->line('cumulversement') . '</td>
                             <td class="ar">' . $c . '</td>
                         </tr>
                         <tr>
                             <td class="ar">' . $this->lang->line('cumulsolde') . '</td>
                             <td class="ar">' . $s . '</td>
                         </tr>
                    </table>
                </div>
             ';

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;width:110px;'", "value" => "matricule");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[4] = array("property" => "style='text-align:right;width:110px;'", "value" => "netapayer");
        $fields[5] = array("property" => "style='text-align:right;width:110px;'", "value" => "totalVersement");
        $fields[6] = array("property" => "style='text-align:right;width:110px;'", "value" => "solde");

        $header[0] = array("property" => "", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('matricule'));
        $header[2] = array("property" => "style='text-align:left; width:200px;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
        $header[4] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('netapayer'));
        $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('versement'));
        $header[6] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('solde'));

        $this->load->library('koriss_report');

        $note = '<div style="width:100%; text-align:left; margin-top:5px; margin-bottom:10px;">
                                    <div style="float:left;height:15px; width:55%; margin-top:0px;" ><b>' . $this->lang->line('filiere') . ': </b> <div style="margin-left:55px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >' . $this->input->post("filiere_txt") . ' |' . $this->input->post("niveau_txt") . '</div></div>
                                    <div style="height:20px; margin-top:0px; float:right; width:44%"><b>' . $this->lang->line('annee') . ': </b> <div style="margin-left:60px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >' . $this->input->post("annee_txt") . '</div></div>
                                 </div>
                                <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>';

        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('lstinsannuller'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($note . $table . $div);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function rpt_lst_inscription_annuler($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            $sql = "Select id, datedebut, datefin,  description "
                    . "From dbs_annee_scholaire "
                    . "Where idInstitution =  $idInstitution "
                    . "Order by status, datedebut";
            $data["rsAnnee"] = new RecordSet($sql);
            $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/rpt_lst_inscription_annuler', $data, TRUE)));
        }
    }

    public function rpt_lst_inscription_annuler_pdf($export = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $para = array($this->input->post("annee"));
        $and = '';

        if ($this->input->post("filiere") > 0) {
            $and .= ' and ins.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and ins.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and ins.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        $rs = new RecordSet("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel, nomTuteur, contactTuteur, (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')) as age, 
                        lieuNaiss, date_format(dateAnnulation, '%d/%m/%Y') as dateAnnulation, motifAnnulation, netapayer, totalVersement
                  FROM dbs_etudiant e, dbs_inscription_annulation ins
                  WHERE e.id = ins.idEtudiant and ins.idAnnee = ? " . $and . "
                  order by nom, prenom ", $para);

        if ($export) {
            $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;width:110px;'", "value" => "matricule");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
            $fields[4] = array("property" => "style='text-align:left;'", "value" => "dateAnnulation");
            $fields[5] = array("property" => "style='text-align:left;'", "value" => "motifAnnulation");
            $fields[6] = array("property" => "style='text-align:left;'", "value" => "netapayer");
            $fields[7] = array("property" => "style='text-align:left;'", "value" => "totalVersement");

            $header[0] = array("property" => "", "value" => "#");
            $header[1] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('matricule'));
            $header[2] = array("property" => "style='text-align:left; width:120px;'", "value" => $this->lang->line('nompren'));
            $header[3] = array("property" => "style='text-align:left; width:100px;'", "value" => $this->lang->line('tel'));
            $header[4] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('dateann'));
            $header[5] = array("property" => "style='text-align:left; width:280px;'", "value" => $this->lang->line('motifann'));
            $header[6] = array("property" => "style='text-align:left; width:100;'", "value" => $this->lang->line('netapayer'));
            $header[7] = array("property" => "style='text-align:left; width:100;'", "value" => $this->lang->line('cumulversement'));

            $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:5px; padding-bottom:5px; border: 1px solid #000; font-size:12px;">
                            <div style="float:left;height:10px; margin-top:0px; width:68%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                            <div style="height:15px; float:right; margin-top:0px; width:30%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                            <div style="float:left;height:10px; margin-top:10px; width:96%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ' <b>Option </b>' . $this->input->post('specialite_txt') . '</div>
                        </div>';
            $this->load->library('koriss_report');
            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, ' style="font-size:12px;" class = "table table-bordered"');

            $title = $this->koriss_report->get_rpt_title($this->lang->line('lstinsann'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($top_div . $table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_lst_inscription_annuler_excel($export = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $para = array($this->input->get("annee"));
        $and = '';

        if ($this->input->get("filiere") > 0) {
            $and .= ' and ins.idFiliere = ? ';
            $para[] = $this->input->get("filiere");
        }
        if ($this->input->get("niveau") > 0) {
            $and .= ' and ins.idNiveau = ? ';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and ins.idSpecialite = ? ';
            $para[] = $this->input->get("specialite");
        }

        $rs = new RecordSet("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel, nomTuteur, contactTuteur, (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')) as age, 
                        lieuNaiss, date_format(dateAnnulation, '%d/%m/%Y') as dateAnnulation, motifAnnulation, netapayer, totalVersement
                  FROM dbs_etudiant e, dbs_inscription_annulation ins
                  WHERE e.id = ins.idEtudiant and ins.idAnnee = ? " . $and . "
                  order by nom, prenom ", $para);

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;width:110px;'", "value" => "matricule");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "dateAnnulation");
        $fields[5] = array("property" => "style='text-align:left;'", "value" => "motifAnnulation");
        $fields[6] = array("property" => "style='text-align:left;'", "value" => "netapayer");
        $fields[7] = array("property" => "style='text-align:left;'", "value" => "totalVersement");

        $header[0] = array("property" => "", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('matricule'));
        $header[2] = array("property" => "style='text-align:left; width:120px;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left; width:100px;'", "value" => $this->lang->line('tel'));
        $header[4] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('dateann'));
        $header[5] = array("property" => "style='text-align:left; width:280px;'", "value" => $this->lang->line('motifann'));
        $header[6] = array("property" => "style='text-align:left; width:100;'", "value" => $this->lang->line('netapayer'));
        $header[7] = array("property" => "style='text-align:left; width:100;'", "value" => $this->lang->line('cumulversement'));

        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:5px; padding-bottom:5px; border: 1px solid #000; font-size:12px;">
                            <div style="float:left;height:10px; margin-top:0px; width:68%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->get('filiere_txt') . '</div>
                            <div style="height:15px; float:right; margin-top:0px; width:30%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->get('annee_txt') . '</div>
                            <div style="float:left;height:10px; margin-top:10px; width:96%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->get('niveau_txt') . ' <b>Option </b>' . $this->input->get('specialite_txt') . '</div>
                        </div>';
        $this->load->library('koriss_report');
        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, ' style="font-size:12px;" class = "table table-bordered"');

        header('Content-type: application/excel');
        $filename = 'export_data.xls';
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
                        ' . $top_div . '
                       ' . $table . '
                    </body></html>';
        echo $data;
    }

    public function rpt_lst_abandon($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        if ($ajax) {
            $sql = "Select id, datedebut, datefin,  description "
                    . "From dbs_annee_scholaire "
                    . "Where idInstitution =  $idInstitution "
                    . "Order by status, datedebut";
            $data["rsAnnee"] = new RecordSet($sql);
            $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
            $data["rsnation"] = new RecordSet("Select id,  description
                                                        From dbs_nationalite
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
            $data["rstype"] = new RecordSet("Select id, concat(code, ': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by libelle", $idInstitution);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/rpt_lst_abandon', $data, TRUE)));
        }
    }

    public function rpt_lst_abandon_pdf($export = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $para = array($this->input->post("annee"));
        $and = '';

        if ($this->input->post("filiere") > 0) {
            $and .= ' and ins.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and ins.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and ins.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        $rs = new RecordSet("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel, nomTuteur, contactTuteur, (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')) as age, 
                        lieuNaiss, date_format(dateAbandon, '%d/%m/%Y') as dateAbandon, motifAbandon
                  FROM dbs_etudiant e, dbs_inscription_abandon ins
                  WHERE e.id = ins.idEtudiant and ins.idAnnee = ? " . $and . "
                  order by nom, prenom ", $para);

        if ($export) {
            $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;width:110px;'", "value" => "matricule");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
            $fields[4] = array("property" => "style='text-align:left;'", "value" => "dateAbandon");
            $fields[5] = array("property" => "style='text-align:left;'", "value" => "motifAbandon");

            $header[0] = array("property" => "", "value" => "#");
            $header[1] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('matricule'));
            $header[2] = array("property" => "style='text-align:left; width:120px;'", "value" => $this->lang->line('nompren'));
            $header[3] = array("property" => "style='text-align:left; width:100px;'", "value" => $this->lang->line('tel'));
            $header[4] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('dateaban'));
            $header[5] = array("property" => "style='text-align:left; width:280px;'", "value" => $this->lang->line('motifaban'));

            $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:5px; padding-bottom:5px; border: 1px solid #000; font-size:12px;">
                            <div style="float:left;height:10px; margin-top:0px; width:68%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                            <div style="height:15px; float:right; margin-top:0px; width:30%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                            <div style="float:left;height:10px; margin-top:10px; width:96%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ' <b>Option </b>' . $this->input->post('specialite_txt') . '</div>
                        </div>';
            $this->load->library('koriss_report');
            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, ' style="font-size:12px;" class = "table table-bordered"');

            $title = $this->koriss_report->get_rpt_title($this->lang->line('lstaban'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($top_div . $table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_lst_abandon_excel($export = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $para = array($this->input->get("annee"));
        $and = '';

        if ($this->input->get("filiere") > 0) {
            $and .= ' and ins.idFiliere = ? ';
            $para[] = $this->input->get("filiere");
        }
        if ($this->input->get("niveau") > 0) {
            $and .= ' and ins.idNiveau = ? ';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and ins.idSpecialite = ? ';
            $para[] = $this->input->get("specialite");
        }
        $rs = new RecordSet("SELECT netapayer, totalVersement, matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel, nomTuteur, contactTuteur, (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')) as age, 
                        lieuNaiss, date_format(dateAbandon, '%d/%m/%Y') as dateAbandon, motifAbandon
                  FROM dbs_etudiant e, dbs_inscription_abandon ins
                  WHERE e.id = ins.idEtudiant and ins.idAnnee = ? " . $and . "
                  order by nom, prenom ", $para);

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;width:110px;'", "value" => "matricule");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "dateAbandon");
        $fields[5] = array("property" => "style='text-align:left;'", "value" => "motifAbandon");
        $fields[6] = array("property" => "style='text-align:left;'", "value" => "netapayer");
        $fields[7] = array("property" => "style='text-align:left;'", "value" => "totalVersement");

        $header[0] = array("property" => "", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('matricule'));
        $header[2] = array("property" => "style='text-align:left; width:120px;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left; width:100px;'", "value" => $this->lang->line('tel'));
        $header[4] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('dateann'));
        $header[5] = array("property" => "style='text-align:left; width:280px;'", "value" => $this->lang->line('motifann'));
        $header[6] = array("property" => "style='text-align:left; width:100;'", "value" => $this->lang->line('netapayer'));
        $header[7] = array("property" => "style='text-align:left; width:100;'", "value" => $this->lang->line('cumulversement'));

        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:5px; padding-bottom:5px; border: 1px solid #000; font-size:12px;">
                            <div style="float:left;height:10px; margin-top:0px; width:68%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->get('filiere_txt') . '</div>
                            <div style="height:15px; float:right; margin-top:0px; width:30%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->get('annee_txt') . '</div>
                            <div style="float:left;height:10px; margin-top:10px; width:96%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->get('niveau_txt') . ' <b>Option </b>' . $this->input->get('specialite_txt') . '</div>
                        </div>';
        $this->load->library('koriss_report');
        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, ' style="font-size:12px;" class = "table table-bordered"');

        header('Content-type: application/excel');
        $filename = 'export_data.xls';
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
                        ' . $top_div . '
                       ' . $table . '
                    </body></html>';
        echo $data;
    }

    public function datatable_changement_classe() {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and i.idAnnee = ? ';
        $para = array($this->input->post("annee"));
        if ($this->input->post("filiere") > 0) {
            $and .= ' and i.idFiliere = ? ';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and i.idNiveau = ? ';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and i.idSpecialite = ? ';
            $para[] = $this->input->post("specialite");
        }
        if ($this->input->post("type") > 0) {
            $and .= ' and i.idTypeinscription = ? ';
            $para[] = $this->input->post("type");
        }
        if (empty($this->input->post('search')['value'])) {
            $query = 'Select totalVersement, netapayer, date_format(i.createdOn, "%d/%m/%Y %H:%i") as dateChange, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(icn.code, " - ",icf.code,if(ics.code is null,"",concat(" | ",ics.code))) as exClasse, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as newClasse '
                    . 'from ((dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_inscription_changement_filiere i, dbs_filiere icf, dbs_niveau icn) left outer join dbs_filiere_specialite s on s.id =i.newSpecialite) left outer join dbs_filiere_specialite ics on ics.id =i.idSpecialite '
                    . 'Where icn.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = icf.id and n.id = i.newNiveau and i.newFiliere = f.id ' . $and . ' ORDER BY i.createdOn DESC';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'Select totalVersement, netapayer, date_format(i.createdOn, "%d/%m/%Y %H:%i") as dateChange, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(icn.code, " - ",icf.code,if(ics.code is null,"",concat(" | ",ics.code))) as exClasse, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as newClasse '
                    . 'from ((dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_inscription_changement_filiere i, dbs_filiere icf, dbs_niveau icn) left outer join dbs_filiere_specialite s on s.id =i.newSpecialite) left outer join dbs_filiere_specialite ics on ics.id =i.idSpecialite '
                    . 'Where icn.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = icf.id and n.id = i.newNiveau and i.newFiliere = f.id ' . $and . ' AND (matricule like ? or concat(e.nom, " ",e.prenom) like ? or tel like ? or email like ? or concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) like ? )  ORDER BY i.createdOn DESC';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li class="divider"></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->matricule,
                    $r->nompren,
                    '<div class="al">' . $r->exClasse . '</div>',
                    '<div class="al">' . $r->newClasse . '</div>',
                    '<div class="al">' . $r->dateChange . '</div>',
                    '<div class="ar">' . $r->netapayer . '</div>',
                    '<div class="ar">' . $r->totalVersement . '</div>',
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $rs->numberOfPage,
            "recordsFiltered" => $n,
            "data" => $data
        );
        echo json_encode($output);
    }

    public function changement_classe($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $rs = new RecordSet();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id,concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                Order by description", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 and idFiliere = ? and idNiveau = ? 
                                                ", array($this->input->post("filiere"), $this->input->post("niveau")));
        $data["rstype"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_type_inscription
                                                        Where isDeleted = 0 and idInstitution = ? 
                                                ", array($this->idInstitution));
        $data['dd'] = $this->input->post("dd");
        $data['df'] = $this->input->post("df");
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $data['type'] = $this->input->post("type");
        $data["annee"] = 0;
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            }
        }
        if ($rs->isAuthorized(3001)) {
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/changement_classe', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function etudiant_download_file() {

        $fileName = $this->input->get("pname");
        $rname = preg_replace(
                array("/\s+/", "/[^-\.\w]+/"), array("_", ""), trim($this->input->get("fname")));

        $path = "dbfiles/etudiant_document/" . $fileName;

        if (!file_exists($path)) {
            $path = "dbfiles/error_404.txt";
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . ($rname . '.') . pathinfo($fileName, PATHINFO_EXTENSION));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        ob_clean();
        flush();
        readfile($path);
        exit;
    }

}

//end of file