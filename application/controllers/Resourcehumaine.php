<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Resourcehumaine extends CI_Controller {

    /**
     * Create on : 27-04-2015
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
    }

    public function index($ajax = FALSE) {
        $this->home($ajax);
    }

    public function home($ajax = FALSE) {
        $this->lang->load("home", $this->session->userdata('language'));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/home/index', FALSE, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/rh/home/index', FALSE);
        }
    }

    public function fiscalite_de_paie($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6006)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/report/fiscalite_de_paie', FALSE, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function fiscalite_de_paie_search() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $this->load->helper('functions_helper');
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $year = date("Y");
        $month = date("m");

        if ($this->input->post("month")) {
            $month = $this->input->post("month");
        }

        if ($this->input->post("year")) {
            $year = $this->input->post("year");
        }
        $res = FALSE;
        $para = array(
            $month . '/' . $year, $idInstitution
        );
        $title = $this->koriss_report->get_rpt_title($this->lang->line("fiscalitepaiepersonnel"));
        if ($this->input->post("option") == 'personnel') {
            $res = $rs->sql('Select matricule, profession, CONCAT(e.nom," ", e.prenom) as nompren, date_format(datePaie, "%d/%m/%Y") as datePaie, elSB.montant AS sb, elUTS.montant as iuts
                        from dbs_rh_personnel_salaire s, dbs_finance_paiement_effectuer_personnel ps,  dbs_rh_personnel_salaire_element elSB, dbs_rh_personnel_salaire_element elUTS, dbs_rh_personnel e, dbs_institution ins 
                        where ps.idSalaire = s.id and s.idPersonnel=e.id and elSB.idElement = ins.confg_salairebase AND elUTS.idElement = ins.config_iuts AND  ins.id = e.idInstitution   AND
                                elSB.idSalaire = s.id AND  elUTS.idSalaire = s.id  and date_format(s.dateDebut,"%m/%Y") = ? and ins.id = ?', $para);
            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "matricule");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "profession");
            $fields[4] = array("property" => "style='text-align:center;'", "value" => "datePaie");
            $fields[5] = array("property" => "style='text-align:right;'", "value" => "sb");
            $fields[6] = array("property" => "style='text-align:right;'", "value" => "iuts");
            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('matricule'));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
            $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('fonction'));
            $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('datepaie'));
            $header[5] = array("property" => "style='text-align:right; width:110px;'", "value" => $this->lang->line('basesalary'));
            $header[6] = array("property" => "style='text-align:right;width:110px;'", "value" => $this->lang->line('iuts'));
        } else {
            $title = $this->koriss_report->get_rpt_title($this->lang->line("fiscalitepaievaca"));
            $res = $rs->sql('Select CONCAT(e.nom," ", e.prenom) as nompren, date_format(datePaie, "%d/%m/%Y") as datePaie, elSB.montant AS sb, elUTS.montant as iuts
                        from dbs_enseignant_salaire s, dbs_finance_paiement_effectuer_vacataire ps,  dbs_enseignant_salaire_element elSB, dbs_enseignant_salaire_element elUTS, dbs_enseignant e, dbs_institution ins 
                        where ps.idSalaire = s.id and s.idEnseignant=e.id and elSB.idElement = ins.confg_salairebase AND elUTS.idElement = ins.config_iuts AND  ins.id = e.idInstitution   AND
                                elSB.idSalaire = s.id AND  elUTS.idSalaire = s.id  and date_format(s.dateDebut,"%m/%Y") = ? and ins.id = ?', $para);
            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
            $fields[2] = array("property" => "style='text-align:center;'", "value" => "datePaie");
            $fields[3] = array("property" => "style='text-align:right;'", "value" => "sb");
            $fields[4] = array("property" => "style='text-align:right;'", "value" => "iuts");
            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
            $header[2] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('datepaie'));
            $header[3] = array("property" => "style='text-align:right; width:110px;'", "value" => $this->lang->line('basesalary'));
            $header[4] = array("property" => "style='text-align:right;width:110px;'", "value" => $this->lang->line('iuts'));
        }

        $total_sb = 0;
        $total_iuts = 0;

        if ($res) {
            foreach ($res as $row) {
                $total_sb += $row->sb;
                $row->sb = gl_format_number($row->sb);
                $total_iuts += $row->iuts;
                $row->iuts = gl_format_number($row->iuts);
            }
        }
        $total_sb = gl_format_number($total_sb);
        $total_iuts = gl_format_number($total_iuts);



        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
        $rpt_date = $this->koriss_report->get_rpt_date('<b>' . $this->lang->line('periode') . ': </b>' . $month . '/' . $year);

        $div = '<div style="width:50%; float:right; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td class="ar">' . $this->lang->line('totalsalbase') . '</td>
                            <td class="ar">' . $total_sb . '</td>
                        </tr>
                        <tr>
                            <td class="ar">' . $this->lang->line('totaliuts') . '</td>
                            <td class="ar">' . $total_iuts . '</td>
                        </tr>
                   </table>
               </div>
            ';
        $bottom_div = '<div style="width:100%; float:right; margin-top:60px;">
                                    <div style="width:50%; margin-bottom:30px; float:right; " class="ar">' . $this->lang->line('leresponsable') . '</div>
                           </div>';
        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($div . $bottom_div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    /*
     * Gestion Des Proffesseurs start here
     * 
     */

    public function personnel_imgresizer($ajax = FALSE) {
        if ($ajax) {
            $footer = '<button id="_avatar_img_cancel"  class="btn btn-default" onclick="reset_popup_preview_state()" type="button">Fermer</button>
                        <button id="_avatar_img_validate" onclick="profile_update_profile()" class="btn btn-primary avatar-save" >Valider</button>';
            $data['src_folder'] = 'dbfiles/user_profile/';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/img_resizer', $data, TRUE), "footer" => $footer));
        }
    }

    public function personnel_upload_photo() {
        $this->load->model('general/ImageResizer');
        $ext = pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION);
        $fname = '_' . date('YmdHis') . '.' . $ext;
        $crop = new ImageResizer('dbfiles/personnel_photo/' . $fname, $_POST['avatar_data'], $_FILES['avatar_file']);
        if ($crop->getMsg() == '') {
            print json_encode(array('status' => 'success', 'img_name' => $fname, 'state' => 200, 'message' => $crop->getMsg()));
        } else {
            print json_encode(array('status' => 'fail'));
        }
    }

    public function enseignant_upload_photo() {
        $this->load->model('general/ImageResizer');
        $ext = pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION);
        $fname = '_' . date('YmdHis') . '.' . $ext;
        $crop = new ImageResizer('dbfiles/enseignant_photo/' . $fname, $_POST['avatar_data'], $_FILES['avatar_file']);
        if ($crop->getMsg() == '') {
            print json_encode(array('status' => 'success', 'img_name' => $fname, 'state' => 200, 'message' => $crop->getMsg()));
        } else {
            print json_encode(array('status' => 'fail'));
        }
    }

    public function personnel_update_photo() {
        $rs = new RecordSet();
        $where = array("id" => $this->input->post("id"));
        $status = $rs->update(array("photo" => $this->input->post("photo")), $where, "dbs_personnel");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function enseignant_maj($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6002)) {
                $rs = new RecordSet("Select *
                                    from dbs_enseignant
                                    where isDeleted = 0 AND idInstitution = ? ORDER BY nom", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/enseignant/enseignant_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function enseignant_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $data['title'] = $this->lang->line('editprof');
        $data["rsMatiere"] = new RecordSet("Select id, code, description
                                            From dbs_matiere
                                            Where idInstitution = ?
                                            ", $idInstitution);
        $this->load->helper("functions");
        if ($ajax) {
            if ($rs->isAuthorized(6002)) {

                $res = $rs->sql("Select * from dbs_enseignant
                      where isDeleted = 0 AND idInstitution = $idInstitution AND id = ?", $this->input->post("target_code"));
                if ($rs->numberRecord > 0) {
                    $data["record"] = $res[0];
                }
                $data['matiere'] = $rs->sql('Select mp.*, m.description as matiere from dbs_matiere m, dbs_enseignant_matiere mp'
                        . ' Where mp.idMatiere = m.id and mp.idProf=?', $this->input->post("target_code"));
                $footer = '<button onclick="show_demission_form(this)" class="btn btn-danger fl">' . $this->lang->line('demission') . '</button>'
                        . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_enseignant_update()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/enseignant/enseignant_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function enseignant_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(6002)) {
                $rsMatiere = new RecordSet("Select id, code, description
                                            From dbs_matiere
                                            Where idInstitution = ?
                                            ", $idInstitution);
                $data["rsMatiere"] = $rsMatiere;
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_enseignant()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/enseignant/enseignant_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function enseignant_update() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $data = $rs->getFormdata(array("matricule","nom", "prenom", "sexe", "email", "tel", "picture", "addresseDomicile", "isVacataire"));
        $data["dateEngagement"] = $rs->toDate($this->input->post("dateEngagement"));
        $status = $rs->update($data, $where, "dbs_enseignant");
        if ($status) {
            $rs->query('delete from dbs_enseignant_matiere where idProf = ?', $this->input->post("target_code"));
            $matiere = $rs->jsonToArray($this->input->post("matiere"));
            if ($matiere) {
                $n = sizeof($matiere);
                for ($i = 0; $i < $n; $i++) {
                    $rs->insert(array(
                        "idProf" => $this->input->post("target_code"),
                        "idMatiere" => $matiere[$i]->matiere,
                        "taux" => $matiere[$i]->th
                            ), 'dbs_enseignant_matiere');
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function enseignant_demission_save() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = array(
            "isDeleted" => 1,
            "motifDemission" => $this->input->post("motif"),
            "dateDemission" => $rs->toDate($this->input->post("date"))
        );
        $status = $rs->update($data, $where, "dbs_enseignant");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function enseignant_profile_delete() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $fName = $this->input->post("picture");
        $file = "dbfiles/enseignant_photo/" . $fName;
        $res = true;
        if (file_exists($file)) {
            $res = unlink($file);
        }
        if ($res) {
            $where = array(
                "id" => $this->input->post("target"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->update(array("picture" => "sys_default.png"), $where, "dbs_enseignant");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function enseignant_save() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = $rs->getFormdata(array("matricule","nom", "prenom", "sexe", "email", "tel", "picture", "addresseDomicile", "isVacataire"));
        $data ["idInstitution"] = $idInstitution;
        $data["dateEngagement"] = $rs->toDate($this->input->post("dateEngagement"));

        $status = $rs->insert($data, "dbs_enseignant");
        if ($status) {
            $this->load->model('journal_model');
            $this->journal_model->enseignant_generate_compte($status, $this->input->post("nom").' '.$this->input->post("prenom"));
            
            $matiere = $rs->jsonToArray($this->input->post("matiere"));
            if ($matiere) {
                $n = sizeof($matiere);
                for ($i = 0; $i < $n; $i++) {
                    $rs->insert(array(
                        "idProf" => $status,
                        "idMatiere" => $matiere[$i]->matiere,
                        "taux" => $matiere[$i]->th
                            ), 'dbs_enseignant_matiere');
                }
            }
            print json_encode(array("status" => "success", "target" => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function enseignant_update_profile() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->update(array("picture" => $this->input->post("pic")), $where, "dbs_enseignant");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_prof() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_enseignant");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * Gestion Des Proffesseurs end here
     * 
     */

    /*
     * Gestion Du Personnel  start here
     * 
     */

    public function maj_personnelle($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6001)) {
                $rs = new RecordSet("Select *
                                    from dbs_rh_personnel
                                    where isDeleted = 0 AND idInstitution = ? ORDER BY nom", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_maj', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function staffe_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $data['title'] = $this->lang->line('edit_employee');
        $data['rsCategorie'] = new RecordSet('Select * from dbs_rh_categorie_personnel where  isDeleted = 0 AND idInstitution = ?', $idInstitution);
        $data["rsBank"] = new RecordSet("Select * from dbs_banque where  isDeleted = 0 AND idInstitution = $idInstitution");
        if ($ajax) {
            if ($rs->isAuthorized(6001)) {
                $res = $rs->sql("Select * from dbs_rh_personnel
                      where isDeleted = 0 AND idInstitution = $idInstitution AND id = ?", $this->input->post("target_code"));
                if ($rs->numberRecord > 0) {
                    $data["record"] = $res[0];
                }
                $footer = '<button onclick="show_demission_form(this)" class="btn btn-danger fl">' . $this->lang->line('demission') . '</button>'
                        . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function staffnew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['title'] = $this->lang->line('newstaff');
        $data['rsCategorie'] = new RecordSet('Select * from dbs_rh_categorie_personnel where  isDeleted = 0 AND idInstitution = ?', $idInstitution);
        $data["rsBank"] = new RecordSet("Select * from dbs_banque where  isDeleted = 0 AND idInstitution = $idInstitution");
        if ($ajax) {
            if ($rs->isAuthorized(6001)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord_staff()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_staff() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $data = $rs->getFormdata(array("matricule", "nom", "prenom", "sexe", "email", "tel", "profession", "idCategorie", "picture", "addresseDomicile", "numerocompte", "numerocnss", "idBank"));
        $data["dateEngagement"] = $rs->toDate($this->input->post("dateEngagement"));
        $data["dateNaiss"] = $rs->toDate($this->input->post("dateNaiss"));
        $status = $rs->update($data, $where, "dbs_rh_personnel");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_staff_demission() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = array(
            "isDeleted" => 1,
            "motifDemission" => $this->input->post("motif"),
            "dateDemission" => $rs->toDate($this->input->post("date"))
        );
        $status = $rs->update($data, $where, "dbs_rh_personnel");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_staff_profile_picture() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $fName = $this->input->post("picture");
        $file = "dbfiles/personnel_photo/" . $fName;
        $res = true;
        if (file_exists($file)) {
            $res = unlink($file);
        }
        if ($res) {
            $where = array(
                "id" => $this->input->post("target"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->update(array("picture" => ""), $where, "dbs_rh_personnel");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function savenew_staff() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $data = $rs->getFormdata(array("matricule", "nom", "prenom", "sexe", "email", "tel", "picture", "profession", "idCategorie", "addresseDomicile", "numerocompte", "numerocnss", "idBank"));
        $data ["idInstitution"] = $idInstitution;
        $data["dateEngagement"] = $rs->toDate($this->input->post("dateEngagement"));
        $data["dateNaiss"] = $rs->toDate($this->input->post("dateNaiss"));
        $status = $rs->insert($data, "dbs_rh_personnel");
        if ($status) {
            $this->load->model('journal_model');
            $this->journal_model->personnel_generate_compte($status, $this->input->post("nom").' '.$this->input->post("prenom"));
            
            print json_encode(array("status" => "success", "target" => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_staff_picture() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->update(array("picture" => $this->input->post("pic")), $where, "dbs_rh_personnel");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_staff() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_rh_personnel");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function conge_staff($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6005)) {
                $today = date("Y-m-d");
                $rs = new RecordSet("Select  c.id,CONCAT(p.nom,' ', p.prenom) AS nompren, p.tel, p.email, c.dateDebut, c.dateFin, c.isPaid, c.note
                                    from dbs_rh_personnel_conge c, dbs_rh_personnel p
                                    where c.idPersonnel = p.id AND p.isDeleted = 0 AND p.idInstitution = $idInstitution AND c.dateFin > ? ORDER BY c.dateDebut", $today);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_conge', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function conge_staff_edit($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6005)) {
                $rsEmployee = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
                $data["rsEmployee"] = $rsEmployee;
                $rsEmployeeCurrent = $rs->sql("Select * FROM dbs_rh_personnel_conge WHERE  id = ?", $this->input->post("target_code"));
                $btnAction = "conf_savenew_staff_conge(this)";
                if ($rsEmployeeCurrent) {
                    $data["rsEmployeeCurrent"] = $rsEmployeeCurrent[0];
                    $btnAction = "conf_update_staff_conge(this)";
                }

                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="' . $btnAction . '">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_conge_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function conge_staff_new($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6005)) {
                $rsEmployee = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
                $data["rsEmployee"] = $rsEmployee;
                $ck = '<div class="checkbox fl"><label><input checked id="conge_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                $footer = $ck . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_savenew_staff_conge()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_conge_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function conge_staff_update() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target")
        );
        $updData = array(
            "idPersonnel" => $this->input->post("employee"),
            "note" => $this->input->post("note"),
            "dateDebut" => $rs->toDate($this->input->post("dateDebut")),
            "dateFin" => $rs->toDate($this->input->post("dateFin")),
            "updatedOn" => date("Y-m-d"),
            "isPaid" => $this->input->post("ispaid"),
            "updatedBy" => $createdBy
        );

        if ($updData["dateDebut"] > $updData["dateFin"]) {
            $a = $updData["dateFin"];
            $updData["dateFin"] = $updData["dateDebut"];
            $updData["dateDebut"] = $a;
        }

        $status = $rs->update($updData, $where, "dbs_rh_personnel_conge");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function conge_staff_savenew() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data = array(
            "idPersonnel" => $this->input->post("employee"),
            "note" => $this->input->post("note"),
            "dateDebut" => $rs->toDate($this->input->post("dateDebut")),
            "dateFin" => $rs->toDate($this->input->post("dateFin")),
            "isPaid" => $this->input->post("ispaid"),
            "createdBy" => $createdBy
        );

        if ($data["dateDebut"] > $data["dateFin"]) {
            $a = $data["dateFin"];
            $data["dateFin"] = $data["dateDebut"];
            $data["dateDebut"] = $a;
        }

        $status = $rs->insert($data, "dbs_rh_personnel_conge");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function get_list_conge_staff() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $dateFrom = date("Y-m-1");
        if ($this->input->post("dateFrom") != "") {
            $dateFrom = $rs->toDate($this->input->post("dateFrom"));
        }

        $dateTo = date("Y-m-t");
        if ($this->input->post("dateTo") != "") {
            $dateTo = $rs->toDate($this->input->post("dateTo"));
        }

        if ($dateFrom > $dateTo) {
            $a = $dateTo;
            $dateTo = $dateFrom;
            $dateFrom = $a;
        }



        $res = $rs->sql("Select  c.id,CONCAT(p.nom,' ', p.prenom) AS nompren, p.tel, p.email, c.dateDebut, 
                                c.dateFin, c.isPaid, c.note, DATEDIFF(dateFin, dateDebut) as durree
                                    from dbs_rh_personnel_conge c, dbs_rh_personnel p
                                    where c.idPersonnel = p.id AND p.isDeleted = 0 AND p.idInstitution = $idInstitution AND  c.dateDebut BETWEEN " . $rs->escape($dateFrom) . " AND " . $rs->escape($dateTo) . " ORDER BY c.dateDebut");

        print json_encode(array("status" => "success", "records" => $res));
    }

    public function delete_conge_staff() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("code")
        );
        $status = $rs->delete($where, "dbs_rh_personnel_conge");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function salaire_emploee_calcul($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper("functions");
        $rs = new RecordSet();

        if ($ajax) {
            if ($rs->isAuthorized(6003)) {
                $rs = new RecordSet("Select concat(nom,' ', prenom) as nompren,tel, email, s.id, s.montantNet, s.isConfirmed
                                    from dbs_rh_personnel e, dbs_rh_personnel_salaire s
                                    where e.id = s.idPersonnel AND e.isDeleted = 0 
                                          AND e.idInstitution = $idInstitution and DATE_FORMAT(dateDebut, '%m/%Y') = ? ORDER BY nom", date('m/Y'));
                $data["dataset"] = $rs->resultObject;
                $data['displaymode'] = 'tabulaire';
                $data['year'] = date('Y');
                $data['month'] = date('m');
                if ($this->input->post("search") > 0) {
                    $data['year'] = $this->input->post("yy");
                    $data['month'] = $this->input->post("mm");
                    $rs = new RecordSet("Select concat(nom,' ', prenom) as nompren,tel, email, s.id, s.montantNet, s.isConfirmed
                                    from dbs_rh_personnel e, dbs_rh_personnel_salaire s
                                    where e.id = s.idPersonnel AND e.isDeleted = 0 
                                          AND e.idInstitution = $idInstitution and DATE_FORMAT(dateDebut, '%m/%Y') = ? ORDER BY nom", $data['month'] . '/' . $data['year']);
                    $data["dataset"] = $rs->resultObject;
                    if ($this->input->post("modeaffichage") == 'pdf') {
                        $data['displaymode'] = 'pdf';
                        $this->load->library('koriss_report');
                        $amounttotal = 0;
                        if ($data['dataset']) {
                            foreach ($data['dataset'] as $row) {
                                $amounttotal += $row->montantNet;
                                //$row->montantNet = gl_format_number($row->montantNet);
                            }
                        }
                        $amounttotal = gl_format_number($amounttotal);
                        $div = '<div style="width:50%; float:right; margin-top:10px;">
                                <table style="width:100%;">
                                     <tr>
                                         <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                                         <td class="ar">' . $amounttotal . '</td>
                                     </tr>
                                </table>
                            </div>
                         ';
                        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                        $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
                        $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
                        $fields[3] = array("property" => "style='text-align:left;'", "value" => "email");
                        $fields[4] = array("property" => "style='text-align:right;'", "value" => "montantNet");

                        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
                        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
                        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('email'));
                        $header[4] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('salairenet'));

                        $table = $this->koriss_report->generate_table($data['dataset'], $fields, $header, 'class = "table table-bordered"');

                        $title = $this->koriss_report->get_rpt_title($this->lang->line('salarylist'));
                        $rpt_date = $this->koriss_report->get_rpt_date('<b>Periode: </b>' . $data['month'] . '/' . $data['year']);

                        $note = '<div style="width:100%;">
                        <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                    </div>';

                        $this->koriss_report->set_html_header_footer();
                        $this->koriss_report->addContent($rpt_date);
                        $this->koriss_report->addContent($title);
                        $this->koriss_report->addContent($note);
                        $this->koriss_report->addContent($table . $div);
                        $r = $this->koriss_report->generate_pdf();
                        $data['url'] =  $this->koriss_report->furl.'?'.date('YmdHis');
                    }
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/calcul_salaire', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function get_emplyee_salary_list() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $dateDebut = $this->input->post("dateDebut");
        $dateFin = $this->input->post("dateFin");

        if ($dateDebut == "") {
            $dateDebut = date("Y-m-d");
        } else {
            $dateDebut = $rs->toDate($dateDebut);
        }

        if ($dateFin == "") {
            $dateFin = date("Y-m-t");
        } else {
            $dateFin = $rs->toDate($dateFin);
        }


        if ($dateDebut > $dateFin) {
            $a = $dateFin;
            $dateFin = $dateDebut;
            $dateDebut = $a;
        }
        $res = $rs->sql("Select e.*, s.montantNet, s.id AS target_code
                                    from dbs_rh_personnel e, dbs_rh_personnel_salaire s
                                    where e.id = s.idPersonnel AND e.isDeleted = 0 AND
                                    s.dateDebut BETWEEN ? AND ?
                                    AND e.idInstitution = $idInstitution ORDER BY nom", array($dateDebut, $dateFin));

        print json_encode(array("status" => "success", "records" => $res));
    }

    public function calcul_salaire_form($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['title'] = $this->lang->line('newstaff');
        if ($ajax) {
            if ($rs->isAuthorized(6004)) {
                $rsEmployee = new RecordSet("SELECT id, CONCAT(nom,' ', prenom, ' | ',tel ) AS nompren, tel, email, picture FROM dbs_rh_personnel WHERE isDeleted = 0 AND idInstitution = $idInstitution ");
                $data["rsEmployee"] = $rsEmployee;
                $rsElementsalaire = new RecordSet("SELECT id, description, type FROM dbs_salaire_element WHERE isDeleted = 0 AND idInstitution = $idInstitution ");
                $data["rsElementsalaire"] = $rsElementsalaire;
                $ck = '<div class="checkbox fl"><label><input checked id="empSal_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                $footer = $ck . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord_staff_salary()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/calcul_salaire_form', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function delete_emplyee_salary() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $salary = json_decode($this->input->post("salary"));
        if ($salary) {
            $n = sizeof($salary);
            for ($i = 0; $i < $n; $i++) {
                $where = array("id" => $salary[$i]->id, "idInstitution" => $idInstitution);
                $status = $rs->delete($where, "dbs_rh_personnel_salaire");
                if ($status) {
                    $whereEl = array("idSalaire" => $salary[$i]->id);
                    $status = $rs->delete($whereEl, "dbs_rh_personnel_salaire_element");
                    $res = $rs->sql('Select * from dbs_rh_personnel_pret_deduction where idSalaire = ?', $salary[$i]->id);
                    if ($res) {
                        $rs->query('Delete from dbs_rh_personnel_pret_deduction where idSalaire = ?', $salary[$i]->id);
                        $rs->query('Update dbs_rh_personnel_pret set montantRembouser = montantRembouser - ? where id = ?', array($res[0]->montant, $res[0]->idPret));
                    }
                    $res = $rs->sql('Select * from dbs_rh_personnel_avancesalaire where idSalaire = ?', $salary[$i]->id);
                    if ($res) {
                        $rs->query('Update dbs_rh_personnel_avancesalaire set idSalaire = 0 , isPaid = 0 where id = ?', array($res[0]->id));
                    }
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function confirm_emplyee_salary() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $updatData = array(
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "isConfirmed" => 1
        );
        $salary = json_decode($this->input->post("salary"));
        if ($salary) {
            $n = sizeof($salary);
            for ($i = 0; $i < $n; $i++) {
                $where = array("id" => $salary[$i]->id, "idInstitution" => $idInstitution);
                $rs->update($updatData, $where, "dbs_rh_personnel_salaire");
                $this->load->model('journal_model');
                $this->journal_model->paiement_personnel_auto_gen($salary[$i]->id);
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function calcul_salaire_editform($ajax = FALSE) {
        $rs = new RecordSet();
        $this->load->helper("functions");
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(6004)) {
                $rsEmployee_salaire = new RecordSet("SELECT s.id as target, CONCAT(e.nom,' ', e.prenom, ' | ',e.tel ) AS 
                                                        nompren, e.tel, e.email, e.picture, s.*
                                             FROM dbs_rh_personnel e, dbs_rh_personnel_salaire s
                                             WHERE e.id = s.idPersonnel AND e.isDeleted = 0 AND
                                               e.idInstitution = $idInstitution  AND s.id = ?", $this->input->post("target"));

                if ($rsEmployee_salaire->numberRecord > 0) {
                    $data["rsSalaire"] = $rsEmployee_salaire->resultObject[0];
                    $data["rsSalaire_element"] = $rsEmployee_salaire->sql("SELECT e.id AS elementCode, e.description, e.type, se.*  
                                              FROM  dbs_salaire_element e, dbs_rh_personnel_salaire_element se
                                              WHERE e.id = se.idElement AND e.idInstitution = $idInstitution AND se.idSalaire = ?
                                                ", $this->input->post("target"));

                    $rsElementsalaire = new RecordSet("SELECT id, description, type FROM dbs_salaire_element WHERE isDeleted = 0 AND idInstitution = $idInstitution ");
                    $data["rsElementsalaire"] = $rsElementsalaire;
                    $ck = '<div class="checkbox fl"><label><input checked id="empedit_Sal_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                    $footer = $ck . '<button class="btn btn-default" onclick="closeandrefreshsalaire(this)">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/calcul_salaire_editform', $data, TRUE), "footer" => $footer));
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

    public function savenew_employee_salary_element() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $data = array(
            "idSalaire" => $this->input->post("targetSalaire"),
            "idElement" => $this->input->post("targetElement"),
            "montant" => $this->input->post("montant")
        );
        $res = $rs->insert($data, "dbs_rh_personnel_salaire_element");

        if ($res) {
            $where = array(
                "id" => $this->input->post("targetSalaire")
            );
            $updData = array(
                "montantNet" => $this->input->post("montantNet"),
                "updatedOn" => date("Y-m-d"),
                "updatedBy" => $updatedBy
            );

            $status = $rs->update($updData, $where, "dbs_rh_personnel_salaire");
        }


        if ($status) {
            print json_encode(array("status" => "success", "target" => $res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_employee_salary_element() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "idSalaire" => $this->input->post("targetSalaire"),
            "idElement" => $this->input->post("targetElement"),
        );
        $updData = array(
            "montant" => $this->input->post("montant")
        );

        $status = $rs->update($updData, $where, "dbs_rh_personnel_salaire_element");
        if ($status) {
            $where = array(
                "id" => $this->input->post("targetSalaire"),
            );
            $updData = array(
                "montantNet" => $this->input->post("montantNet"),
                "updatedOn" => date("Y-m-d"),
                "updatedBy" => $updatedBy
            );
            $res = $rs->update($updData, $where, "dbs_rh_personnel_salaire");
            print json_encode(array("status" => "success", "sal" => $res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_employee_salary() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target")
        );
        $updData = array(
            "dateDebut" => $rs->toDate($this->input->post("dateDebut")),
            "dateFin" => $rs->toDate($this->input->post("dateFin")),
            "remark" => $this->input->post("remark"),
            "updatedOn" => date("Y-m-d"),
            "updatedBy" => $updatedBy
        );

        $status = $rs->update($updData, $where, "dbs_rh_personnel_salaire");

        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_employee_salary_element() {
        $rs = new RecordSet();
        $where = array(
            "idSalaire" => $this->input->post("targetSalaire"),
            "idElement" => $this->input->post("targetElement"),
        );
        $status = $rs->delete($where, "dbs_rh_personnel_salaire_element");
        if ($status) {
            $where = array(
                "id" => $this->input->post("targetSalaire"),
            );
            $updData = array(
                "montantNet" => $this->input->post("montantNet")
            );
            $rs->update($updData, $where, "dbs_rh_personnel_salaire");

            $res = $rs->sql('Select * from dbs_rh_personnel_pret_deduction where idSalaire = ?', $this->input->post("targetSalaire"));
            if ($res) {
                $rs->query('Delete from dbs_rh_personnel_pret_deduction where idSalaire = ?', $this->input->post("targetSalaire"));
                $rs->query('Update dbs_rh_personnel_pret set montantRembouser = montantRembouser - ? where id = ?', array($res[0]->montant, $res[0]->idPret));
            }
            $res = $rs->sql('Select * from dbs_rh_personnel_avancesalaire where idSalaire = ?', $this->input->post("targetSalaire"));
            if ($res) {
                $rs->query('Update dbs_rh_personnel_avancesalaire set idSalaire = 0 , isPaid = 0 where id = ?', array($res[0]->id));
            }
            print json_encode(array("status" => "success", "sal" => $res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function save_employee_newSalary() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $obj_elementSalaire = $rs->jsonToArray($this->input->post("elementSalaire"));

        $data = array(
            "idPersonnel" => $this->input->post("employee"),
            "montantNet" => $this->input->post("montantNet"),
            "dateDebut" => $rs->toDate($this->input->post("dateDebut")),
            "dateFin" => $rs->toDate($this->input->post("dateFin")),
            "remark" => $this->input->post("remark"),
            "idInstitution" => $idInstitution,
            "createdBy" => $createdBy
        );

        if ($data["dateDebut"] > $data["dateFin"]) {
            $a = $data["dateFin"];
            $data["dateFin"] = $data["dateDebut"];
            $data["dateDebut"] = $a;
        }

        $status = $rs->insert($data, "dbs_rh_personnel_salaire");
        $n_success = 0;
        if ($status) {
            $n = sizeof($obj_elementSalaire["rs"]);
            for ($i = 0; $i < $n; $i++) {
                $obj = $obj_elementSalaire ['rs'][$i];

                $dataEl["idSalaire"] = $status;
                $dataEl["idElement"] = $obj->target_code;
                $dataEl["montant"] = $obj->amt;

                $res = $rs->insert($dataEl, "dbs_rh_personnel_salaire_element");
                if ($res) {
                    $n_success++;
                }
            }
            print json_encode(array("status" => "success", "n_success" => $n_success));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * Gestion Des Personnel end here
     * 
     */


    /*
     * Paramater start here
     * 
     */

    public function element_salaire($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6005)) {
                $rs = new RecordSet("Select *
                                    from dbs_salaire_element
                                    where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/salaire_element', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function element_salaire_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(6023)) {
                $data["recordID"] = $this->input->post("code");
                $data["description"] = $this->input->post("desc");
                $data["type"] = $this->input->post("type");
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord_element_salaire()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/salaire_element_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_elemet_salaire() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => $idInstitution
        );
        $type = ($this->input->post("type") == "1") ? 1 : -1;
        $updData = array(
            "description" => $this->input->post("description"),
            "type" => $type,
        );
        $status = $rs->update($updData, $where, "dbs_salaire_element");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_elemet_salaire() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => $idInstitution
        );
        $type = ($this->input->post("type") == "1") ? 1 : -1;
        $updData = array(
            "isDeleted" => 1
        );

        $status = $rs->update($updData, $where, "dbs_salaire_element");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function element_salaire_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(6023)) {
                $ck = '<div class="checkbox fl"><label><input checked id="elementsalaire_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                $footer = $ck . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord_elementsalaire()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/salaire_element_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function savenew_elemet_salaire() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        //$createdBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $type = ($this->input->post("type") == "1") ? 1 : -1;
        $data = array(
            "description" => $this->input->post("description"),
            "type" => $type,
            "idInstitution" => $idInstitution
        );

        $status = $rs->insert($data, "dbs_salaire_element");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function validateDescription() {
        $rs = new RecordSet();
        $target = $this->input->post("target");
        $value = $this->input->post("value");
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        switch ($target) {
            case md5("categorie_employe"):
                $code = $this->input->post("code");
                $para[] = $value;
                $sql = "SELECT id
                            FROM dbs_rh_categorie_personnel  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_rh_categorie_personnel  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                }
                $rs->sql($sql, $para);
                break;
            case md5("elementsalaire"):
                $code = $this->input->post("code");
                $para[] = $value;
                $sql = "SELECT id
                            FROM dbs_salaire_element  
                            WHERE description = ? AND idInstitution = $idInstitution ";
                if ($code !== "" && $code > 0) {
                    $sql = "SELECT id
                            FROM dbs_salaire_element  
                            WHERE description = ? AND  id != ? AND idInstitution = $idInstitution ";
                    $para[] = $code;
                }
                $rs->sql($sql, $para);
                break;
            default:
                print json_encode(array("status" => "case_404"));
                break;
        }

        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    //bank

    public function bank_list($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6006)) {
                $rs = new RecordSet("Select *
                                    from dbs_banque
                                    where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/bank_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_bank() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array($this->input->post("target_code"), $this->input->post("description"));
        $rs->sql("Select * from dbs_banque where idInstitution = $idInstitution AND id != ? AND description = ? ", $para);

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("target_code"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
            );
            $data = array(
                "description" => $this->input->post("description")
            );
            $status = $rs->update($data, $where, "dbs_banque");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function delete_bank() {
        $rs = new RecordSet();

        $where = array(
            "id" => $this->input->post("code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_banque");

        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function new_bank($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6022)) {
                $ck = '<div class="checkbox fl"><label><input checked id="bank_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                $footer = $ck . '<button onclick="bank_leaveandrefresh_fct()" class="btn btn-default">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="confSavenew_bank()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/bank_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function savenew_bank() {
        $rs = new RecordSet();

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array($this->input->post("description"));
        $rs->sql("Select * from dbs_banque where idInstitution = $idInstitution  AND description = ? ", $para);

        if ($rs->numberRecord == 0) {
            $data = $rs->getFormdata(array("description"));
            $data ["idInstitution"] = $idInstitution;
            $status = $rs->insert($data, "dbs_banque");
            if ($status) {
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    /*
     * Parameter here
     * 
     */

    /*
     * repporting
     * 
     */

    public function rpt_conge_abs($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6019)) {
                $data["rsEmployee"] = new RecordSet("SELECT id, CONCAT(nom,' ', prenom, ' | ',tel ) AS nompren, tel, email, picture FROM dbs_rh_personnel WHERE isDeleted = 0 AND idInstitution = $idInstitution ");
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/report/conge_abs', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_conge_abs($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));

        $startDate = ($this->input->post("datedebut")) ? $rs->toDate($this->input->post("datedebut")) : date("Y-d-01");
        $endDate = ($this->input->post("datefin")) ? $rs->toDate($this->input->post("datefin")) : date("Y-d-t");
        $emp = '';
        if ($this->input->post("staff")) {
            $emp = ' AND e.id = ' . $rs->escape($this->input->post("staff"));
        }


        $res = $rs->sql("Select CONCAT(nom,' ',prenom ) AS nompren, email, tel, CONCAT(DATE_FORMAT(dateDebut, '%d/%m/%Y'), ' - ',  DATE_FORMAT(dateFin, '%d/%m/%Y')) as periode,
                            note, if(isPaid=0,'" . $this->lang->line('no') . "','" . $this->lang->line('yes') . "') as isPaid, DATEDIFF(dateFin, dateDebut) as duree
                      FROM dbs_rh_personnel e , dbs_rh_personnel_conge c
                      Where e.id = c.idPersonnel AND idInstitution = $idInstitution
                          and (dateDebut BETWEEN '$startDate' AND '$endDate' OR dateFin BETWEEN '$startDate' AND '$endDate') $emp
                    ");

        if ($export) {
            // $this->helpers->load()

            $this->load->library('koriss_report');
            $title = $this->koriss_report->get_rpt_title($this->lang->line('list_abscense'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);

            if ($this->input->post("staff")) {
                $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "note");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "isPaid");
                $fields[3] = array("property" => "style='text-align:center;'", "value" => "periode");
                $fields[4] = array("property" => "style='text-align:center;'", "value" => "duree");

                $header[0] = array("property" => "", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('note'));
                $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('payee'));
                $header[3] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('periode'));
                $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('dureej'));
            } else {
                $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
                $fields[3] = array("property" => "style='text-align:center;'", "value" => "isPaid");
                $fields[4] = array("property" => "style='text-align:center;'", "value" => "periode");
                $fields[5] = array("property" => "style='text-align:center;'", "value" => "duree");

                $header[0] = array("property" => "", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
                $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
                $header[3] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('payee'));
                $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('periode'));
                $header[5] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('dureej'));
            }
            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_list_staff($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6017)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/report/staff', FALSE, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_list_staff($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $titr = $this->lang->line('listpersonnelle');
        if ($this->input->post("option") == "enseignant") {
            $titr = $this->lang->line('list_enseignant');
            $rs->sql("Select CONCAT(nom,' ',prenom ) AS nompren, email, tel
                  FROM dbs_enseignant 
                  Where isDeleted = 0 AND idInstitution = $idInstitution
                ");
        } else {
            $rs->sql("Select CONCAT(nom,' ',prenom ) AS nompren, email, tel
                  FROM dbs_rh_personnel 
                  Where isDeleted = 0 AND idInstitution = $idInstitution
                ");
        }


        if ($export) {
            // $this->helpers->load()
            $this->lang->load("resourcehumaine", $this->session->userdata('language'));
            $this->load->library('koriss_report');

            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "email");

            $header[0] = array("property" => "", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
            $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('email'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $title = $this->koriss_report->get_rpt_title($this->lang->line('listpersonnelle'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date:</b>' . date('d/m/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_bulletin_salaire($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6020)) {
                $data["rsProf"] = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_enseignant p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
                $rsEmployee = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
                $data["rsEmployee"] = $rsEmployee;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/report/bulletin_pay', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_bulletin_vacataire_salaire() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $res = $rs->sql('Select  CONCAT(nom," ", prenom) as enseignant, date_format(dateDebut, "%m/%Y") as periode from dbs_enseignant e, dbs_enseignant_salaire en where e.id = en.idEnseignant AND en.id =? ', $this->input->post('idSalaire'));
        $master = $res[0];
        $res = $rs->sql("Select e.description, e.type*el.montant as montant
                         From dbs_enseignant_salaire_element el, dbs_salaire_element e where el.idElement = e.id and el.idSalaire = ?
                         AND e.idInstitution = $idInstitution ORDER BY e.description", $this->input->post("idSalaire"));

        $tbody = '';
        $tRevenu = 0;
        $tRetenu = 0;
        $i = 1;
        if ($rs->numberRecord > 0) {
            foreach ($res as $row) {
                $retenu = "-";
                $revenu = "-";
                if ($row->montant > 0) {
                    $tRevenu += $row->montant;
                    $revenu = gl_format_number($row->montant);
                } else {
                    $tRetenu += $row->montant;
                    $retenu = gl_format_number(-$row->montant);
                }
                $tbody .= '<tr><td class="ac">' . $i++ . '</td><td>' . $row->description . '</td><td class="ar">' . $revenu . '</td><td class="ar">' . $retenu . '</td></tr>';
            }

            $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td><td class="ar">' . gl_format_number($tRevenu) . '</td><td class="ar">' . gl_format_number(-$tRetenu) . '</td></tr>';
            $solde = $tRevenu + $tRetenu;
            $tRevenu = ($solde > 0) ? gl_format_number($solde) : "-";
            $tRetenu = ($solde < 0) ? gl_format_number($solde) : "-";
            $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('salairenet') . '</b></td><td class="ar">' . ($tRevenu) . '</td><td class="ar">' . ($tRetenu) . '</td></tr>';
        }
        $this->load->library('koriss_report');

        $table = '
                        <table> 
                            <thead>
                                <tr>
                                <th class="ac">#</th>
                                <th class="al">' . $this->lang->line('description') . '</th>
                                <th class="ar">' . $this->lang->line('revenuplus') . '</th>
                                <th class="ar">' . $this->lang->line('retenumoin') . '</th>
                               </tr>
                             </thead>
                            <tbody>   
                            ' . $tbody . '
                            </tbody>
                        </table>
                     ';

        $div = ' <div style="width:100%; text-align:left; margin-top:10px; padding-top:20px;">
                            <div style="margin-bottom:10px; float:left;height:40px; width:80%;" ><b>' . $this->lang->line('nompren') . ': </b> ' . $master->enseignant . '</div>
                            <div style="height:40px; float:left; width:20%"><b>' . $this->lang->line('periode') . ': </b> ' . $master->periode . '</div>
                   </div>
                   ';

        $bottom_div = '<div style="width:100%; float:right; margin-top:60px;">
                                    <div style="width:50%; margin-bottom:30px; float:right; " class="ar">' . $this->lang->line('leresponsable') . '</div>
                           </div>';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('bulletinpaie'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($div);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($bottom_div);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function rpt_get_bulletin_personnel_salaire() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $res = $rs->sql('Select  CONCAT(nom," ", prenom) as emp, date_format(dateDebut, "%m/%Y") as periode '
                . 'from dbs_rh_personnel e, dbs_rh_personnel_salaire en where e.id = en.idPersonnel AND en.id =? ', $this->input->post('idSalaire'));
        $master = $res[0];
        $res = $rs->sql("Select e.description, e.type*el.montant as montant
                         From dbs_rh_personnel_salaire_element el, dbs_salaire_element e where el.idElement = e.id and el.idSalaire = ?
                         AND e.idInstitution = $idInstitution ORDER BY e.description", $this->input->post("idSalaire"));

        $tbody = '';
        $tRevenu = 0;
        $tRetenu = 0;
        $i = 1;
        if ($rs->numberRecord > 0) {
            foreach ($res as $row) {
                $retenu = "-";
                $revenu = "-";
                if ($row->montant > 0) {
                    $tRevenu += $row->montant;
                    $revenu = gl_format_number($row->montant);
                } else {
                    $tRetenu += $row->montant;
                    $retenu = gl_format_number(-$row->montant);
                }
                $tbody .= '<tr><td class="ac">' . $i++ . '</td><td>' . $row->description . '</td><td class="ar">' . $revenu . '</td><td class="ar">' . $retenu . '</td></tr>';
            }

            $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td><td class="ar">' . gl_format_number($tRevenu) . '</td><td class="ar">' . gl_format_number(-$tRetenu) . '</td></tr>';
            $solde = $tRevenu + $tRetenu;
            $tRevenu = ($solde > 0) ? gl_format_number($solde) : "-";
            $tRetenu = ($solde < 0) ? gl_format_number($solde) : "-";
            $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('salairenet') . '</b></td><td class="ar">' . ($tRevenu) . '</td><td class="ar">' . ($tRetenu) . '</td></tr>';
        }
        $this->load->library('koriss_report');

        $table = '
                        <table> 
                            <thead>
                                <tr>
                                <th class="ac">#</th>
                                <th class="al">' . $this->lang->line('description') . '</th>
                                <th class="ar">' . $this->lang->line('revenuplus') . '</th>
                                <th class="ar">' . $this->lang->line('retenumoin') . '</th>
                               </tr>
                             </thead>
                            <tbody>   
                            ' . $tbody . '
                            </tbody>
                        </table>
                     ';

        $div = ' <div style="width:100%; text-align:left; margin-top:10px; padding-top:20px;">
                            <div style="margin-bottom:10px; float:left;height:40px; width:80%;" ><b>' . $this->lang->line('nompren') . ': </b> ' . $master->emp . '</div>
                            <div style="height:40px; float:left; width:20%"><b>' . $this->lang->line('periode') . ': </b> ' . $master->periode . '</div>
                   </div>
                   ';

        $bottom_div = '<div style="width:100%; float:right; margin-top:60px;">
                                    <div style="width:50%; margin-bottom:30px; float:right; " class="ar">' . $this->lang->line('leresponsable') . '</div>
                           </div>';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('bulletinpaie'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($div);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($bottom_div);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function rpt_get_bulletin_salaire() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $table = ($this->input->post("option") == 'e') ? ' dbs_rh_personnel_salaire_element el, dbs_salaire_element e' : ' dbs_enseignant_salaire_element el, dbs_salaire_element e';
        $res = $rs->sql("Select e.description, e.type*el.montant as montant
                         From $table where el.idElement = e.id and el.idSalaire = ?
                         AND e.idInstitution = $idInstitution ORDER BY e.description", $this->input->post("idSalaire"));

        $tbody = '';
        $tRevenu = 0;
        $tRetenu = 0;
        $i = 1;
        if ($rs->numberRecord > 0) {
            foreach ($res as $row) {
                $retenu = "-";
                $revenu = "-";
                if ($row->montant > 0) {
                    $tRevenu += $row->montant;
                    $revenu = gl_format_number($row->montant);
                } else {
                    $tRetenu += $row->montant;
                    $retenu = gl_format_number(-$row->montant);
                }
                $tbody .= '<tr><td class="ac">' . $i++ . '</td><td>' . $row->description . '</td><td class="ar">' . $revenu . '</td><td class="ar">' . $retenu . '</td></tr>';
            }

            $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td><td class="ar">' . gl_format_number($tRevenu) . '</td><td class="ar">' . gl_format_number(-$tRetenu) . '</td></tr>';
            $solde = $tRevenu + $tRetenu;
            $tRevenu = ($solde > 0) ? gl_format_number($solde) : "-";
            $tRetenu = ($solde < 0) ? gl_format_number($solde) : "-";
            $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('salairenet') . '</b></td><td class="ar">' . ($tRevenu) . '</td><td class="ar">' . ($tRetenu) . '</td></tr>';
        }
        $this->load->library('koriss_report');

        $table = '
                        <table> 
                            <thead>
                                <tr>
                                <th class="ac">#</th>
                                <th class="al">' . $this->lang->line('description') . '</th>
                                <th class="ar">' . $this->lang->line('revenuplus') . '</th>
                                <th class="ar">' . $this->lang->line('retenumoin') . '</th>
                               </tr>
                             </thead>
                            <tbody>   
                            ' . $tbody . '
                            </tbody>
                        </table>
                     ';
        $div = ' <div style="width:100%; text-align:left; margin-top:10px;">
                            <div style="margin-bottom:10px; width:70%;" ><b>' . $this->lang->line('nompren') . ': </b>' . $this->input->post("employe") . ' </div>
                   <div style="float:left;width:30%; margin-bottom:0px; " ><b>Mois: </b> Janvier 20012</div>
                     </div>
                   ';

        $div = ' <div style="width:100%; text-align:left; margin-top:10px; padding-top:20px;">
                            <div style="margin-bottom:10px; float:left;height:40px; width:80%;" ><b>' . $this->lang->line('nompren') . ': </b> ' . $this->input->post('employe') . '</div>
                            <div style="height:40px; float:left; width:20%"><b>' . $this->lang->line('periode') . ': </b> ' . $this->input->post('mois') . '/' . $this->input->post('annee') . '</div>
                   </div>
                   ';

        $bottom_div = '<div style="width:100%; float:right; margin-top:60px;">
                                    <div style="width:50%; margin-bottom:30px; float:right; " class="ar">' . $this->lang->line('leresponsable') . '</div>
                           </div>';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('bulletinpaie'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($div);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($bottom_div);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    /*
     * parameter categorie employe
     * 
     */

    public function categorie_employe($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6007)) {
                $rs = new RecordSet("Select *  from dbs_rh_categorie_personnel where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/categemp_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function categorie_employe_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $this->load->helper("functions");
        if ($ajax) {
            if ($rs->isAuthorized(6007)) {
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["recordID"] = $this->input->post("id");
                $data["description"] = $this->input->post("description");
                $data['dsElement'] = $rs->sql("Select id, type, description
                                            From dbs_salaire_element
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $data["rsCateg_element"] = new RecordSet('Select * from dbs_rh_categorie_element_salaire where idCategorie = ?
                                                            ', $data["recordID"]);
                $dis_selected_only = '<div class="checkbox" style="float: left;"><label><input type="checkbox" onclick="showCheckedElement(this)">' . $this->lang->line('displayselectedonly') . '</label></div>';
                $footer = $dis_selected_only . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_update_categ_element()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/categemp_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function categorie_employe_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(6007)) {
                $data['dsElement'] = $rs->sql("Select id, type, description
                                            From dbs_salaire_element
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $dis_selected_only = '<div class="checkbox" style="float: left;"><label><input type="checkbox" onclick="categ_showCheckedElement(this)">' . $this->lang->line('displayselectedonly') . '</label></div>';
                $footer = $dis_selected_only . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_categ_Savenewrecord()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/categemp_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function categorie_employe_update() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );
        $status = $rs->update(array("description" => $this->input->post("description")), $where, "dbs_rh_categorie_personnel");
        if ($status) {
            $rs->delete(array("idCategorie" => $this->input->post("id")), "dbs_rh_categorie_element_salaire");

            $element = $rs->jsonToArray($this->input->post("element"));
            if ($element) {
                $n = sizeof($element);
                for ($i = 0; $i < $n; $i++) {
                    $obj = $element[$i];
                    $data = array(
                        "idCategorie" => $this->input->post("id"),
                        "idElement" => $obj->element,
                        "montant" => $obj->valeur
                    );
                    $rs->insert($data, "dbs_rh_categorie_element_salaire");
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function categorie_employe_save() {
        $rs = new RecordSet();

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select id from dbs_rh_categorie_personnel where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $data = array(
                "description" => $this->input->post("description"),
                "idInstitution" => $idInstitution
            );
            $status = $rs->insert($data, "dbs_rh_categorie_personnel");
            if ($status) {
                $element = $rs->jsonToArray($this->input->post("element"));
                if ($element) {
                    $n = sizeof($element);
                    for ($i = 0; $i < $n; $i++) {
                        $obj = $element[$i];
                        $data = array(
                            "idCategorie" => $status,
                            "idElement" => $obj->element,
                            "montant" => $obj->valeur
                        );
                        $rs->insert($data, "dbs_rh_categorie_element_salaire");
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

    //element de salaire setting
    public function element_salaire_setting($ajax) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(6005)) {
                $res = $rs->sql('Select  config_iuts, config_cnss, config_pret, config_avancesalaire, confg_salairebase '
                        . 'From dbs_institution where id = ?', $idInstitution);

                $data['config'] = $res[0];
                $data['rsElement'] = new RecordSet("Select id, type, description
                                            From dbs_salaire_element
                                            Where isDeleted = 0 And idInstitution = ? ", $idInstitution);
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button id=""btn_conf_upd_bdgetset class="btn btn-primary" onclick="conf_update_element_salaire_setting(this)">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/para/salaire_element_setting', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_element_salaire_setting() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array("id" => $idInstitution);
        $updData = array(
            "confg_salairebase" => $this->input->post("salairebase"),
            "config_iuts" => $this->input->post("iuts"),
            "config_cnss" => $this->input->post("cnss"),
            "config_pret" => $this->input->post("pret"),
            "config_avancesalaire" => $this->input->post("avancesalaire"),
        );
        $status = $rs->update($updData, $where, "dbs_institution");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    //pret
    public function personnelle_pret($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper("functions");
        if ($ajax) {
            if ($rs->isAuthorized(6002)) {
                $para = array(element('idInstitution', $this->session->userdata('logdata')));
                $rs = new RecordSet("Select p.id, CONCAT(e.matricule,'/',if(e.id<100000,lpad(e.id,6,'0'),e.id)) as matricule, CONCAT(nom, ' ', prenom) as nompren, p.montant, p.montant/p.mensualite as nbreEcheance,
                                            p.mensualite, p.montant - p.montantRembouser as montantDue, datePret
                                            from dbs_rh_personnel_pret p, dbs_rh_personnel e
                                    where  p.idPersonnel =e.id and p.isConfirmed = 0 and p.idInstitution = ? ORDER BY datePret", $para);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_pret', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function personnelle_pret_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data["rsEmployee"] = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
        if ($ajax) {
            if ($rs->isAuthorized(6002)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_personnelle_pret_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_pret_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function personnelle_pret_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $id = $this->input->post("id");
        $this->load->helper("functions");
        $res = $rs->sql('Select * from dbs_rh_personnel_pret where id = ? ', $id);
        if ($res) {
            $data["record"] = $res[0];
            $data["rsEmployee"] = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
            if ($ajax) {
                if ($rs->isAuthorized(6002)) {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_personnelle_pret_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_pret_trans', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function personnelle_pret_update() {
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data = array(
            "idPersonnel" => $this->input->post("employe"),
            "remarque" => $this->input->post("remarque"),
            "datePret" => $rs->toDate($this->input->post("datePret")),
            "dateDebutRemboursement" => $rs->toDate($this->input->post("dateDebutpret")),
            "montant" => $this->input->post("montantPret"),
            "mensualite" => $this->input->post("mensualite"),
            "updatedBy" => $updatedBy,
            "updatedOn" => date('Y-m-d')
        );

        $status = $rs->update($data, array("id" => $this->input->post("id")), "dbs_rh_personnel_pret");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function personnelle_pret_save() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data = array(
            "idPersonnel" => $this->input->post("employe"),
            "remarque" => $this->input->post("remarque"),
            "datePret" => $rs->toDate($this->input->post("datePret")),
            "dateDebutRemboursement" => $rs->toDate($this->input->post("dateDebutpret")),
            "montant" => $this->input->post("montantPret"),
            "mensualite" => $this->input->post("mensualite"),
            "createdBy" => $createdBy,
            "idInstitution" => $idInstitution
        );

        $status = $rs->insert($data, "dbs_rh_personnel_pret");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function personnelle_pret_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id")
        );
        $status = $rs->delete($where, "dbs_rh_personnel_pret");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function personnelle_pret_confirm() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id")
        );
        $updatData = array(
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "isConfirmed" => 1
        );
        $status = $rs->update($updatData, $where, "dbs_rh_personnel_pret");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    //avance sur salaire
    public function personnelle_avancesalaire($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->helper("functions");
        if ($ajax) {
            if ($rs->isAuthorized(6003)) {
                $para = array(element('idInstitution', $this->session->userdata('logdata')));
                $rs = new RecordSet("Select p.id, CONCAT(nom, ' ', prenom) as nompren, p.montant, p.dateOctroie, remarque
                                            from dbs_rh_personnel_avancesalaire p, dbs_rh_personnel e
                                    where  p.idPersonnel =e.id and p.isConfirmed = 0 and p.idInstitution = ? ORDER BY dateOctroie", $para);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_avancesalaire', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function personnelle_avancesalaire_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data["rsEmployee"] = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
        if ($ajax) {
            if ($rs->isAuthorized(6003)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_personnelle_avancesalaire_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_avancesalaire_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function personnelle_avancesalaire_save() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data = array(
            "idPersonnel" => $this->input->post("employe"),
            "remarque" => $this->input->post("remarque"),
            "dateOctroie" => $rs->toDate($this->input->post("dateOctroie")),
            "montant" => $this->input->post("montant"),
            "createdBy" => $createdBy,
            "idInstitution" => $idInstitution
        );

        $status = $rs->insert($data, "dbs_rh_personnel_avancesalaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function personnelle_avancesalaire_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $id = $this->input->post("id");
        $this->load->helper("functions");
        $res = $rs->sql('Select * from dbs_rh_personnel_avancesalaire where id = ? ', $id);
        if ($res) {
            $data["record"] = $res[0];
            $data["rsEmployee"] = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
            if ($ajax) {
                if ($rs->isAuthorized(6003)) {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_personnelle_avancesalaire_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_avancesalaire_trans', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function personnelle_avancesalaire_update() {
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data = array(
            "idPersonnel" => $this->input->post("employe"),
            "remarque" => $this->input->post("remarque"),
            "dateOctroie" => $rs->toDate($this->input->post("dateOctroie")),
            "montant" => $this->input->post("montant"),
            "updatedBy" => $updatedBy,
            "updatedOn" => date('Y-m-d')
        );

        $status = $rs->update($data, array("id" => $this->input->post("id")), "dbs_rh_personnel_avancesalaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function personnelle_avancesalaire_delete() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id")
        );
        $status = $rs->delete($where, "dbs_rh_personnel_avancesalaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function personnelle_avancesalaire_confirm() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("id")
        );
        $updatData = array(
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "isConfirmed" => 1
        );
        $status = $rs->update($updatData, $where, "dbs_rh_personnel_avancesalaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function salaire_emploee_autogen($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $data['dataset'] = $rs->sql('Select e.id, CONCAT(nom," ",prenom) as nompren, tel, email, c.description as categorie, idCategorie
                                       From dbs_rh_categorie_personnel c, dbs_rh_personnel e 
                                       Where e.idCategorie = c.id and e.isDeleted = 0 and e.idInstitution = ?', $idInstitution);
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/staffe/staffe_salary_autogen', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/rh/staffe/staffe_salary_autogen', $data);
        }
    }

    public function salaire_emploee_generate() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $employe = json_decode($this->input->post("employe"));
        $createdby = element('idUser', $this->session->userdata('logdata'));
        if ($employe) {
            $data = array(
                "dateDebut" => $rs->toDate($this->input->post("datedebut")),
                "dateFin" => $rs->toDate($this->input->post("datefin")),
                "remark" => $this->input->post("remarque"),
                "idInstitution" => $idInstitution,
                "createdBy" => $createdby
            );
            $n = sizeof($employe);
            for ($i = 0; $i < $n; $i++) {
                $data['idPersonnel'] = $employe[$i]->employe;
                $idSalaire = $rs->insert($data, 'dbs_rh_personnel_salaire');
                if ($idSalaire) {
                    $sql = "Insert into dbs_rh_personnel_salaire_element (idSalaire, idElement, montant)
                           Select $idSalaire as idSalaire, idElement, montant as montant from dbs_rh_categorie_element_salaire where idCategorie = ?
                           ";
                    $rs->query($sql, $employe[$i]->categorie);
                    $query = 'Select id, montant, mensualite from dbs_rh_personnel_pret 
                           where montantRembouser < montant and idPersonnel = ? and isConfirmed = 1
                           order by datePret
                           ';
                    $pret = $rs->sql($query, $employe[$i]->employe);

                    $query = 'Select id, montant from dbs_rh_personnel_avancesalaire 
                           where isPaid = 0 and idPersonnel = ? and isConfirmed = 1 and isPaid = 0
                           order by dateOctroie
                           ';
                    $av = $rs->sql($query, $employe[$i]->employe);

                    $idElement = $rs->sql('select config_pret, config_avancesalaire from  dbs_institution where id =' . $idInstitution);
                    $idPret = $idElement[0]->config_pret;
                    $idAv = $idElement[0]->config_avancesalaire;
                    $verify = $rs->sql('select * from dbs_rh_personnel_salaire_element where idSalaire = ? and  idElement = ?', array($idSalaire, $idPret));
                    if ($pret && !$verify) {
                        $resIns = $rs->insert(array(
                            "idSalaire" => $idSalaire,
                            "idElement" => $idPret,
                            "montant" => $pret[0]->mensualite
                                ), 'dbs_rh_personnel_salaire_element');
                        if ($resIns) {
                            $resIns = $rs->insert(array(
                                "idSalaire" => $idSalaire,
                                "idPret" => $pret[0]->id,
                                "montant" => $pret[0]->mensualite
                                    ), 'dbs_rh_personnel_pret_deduction');
                            $rs->query('update dbs_rh_personnel_pret set montantRembouser = montantRembouser + ' . $pret[0]->mensualite
                                    . ', updatedOn = ?, updatedBy = ? where id =' . $pret[0]->id, array(date('Y-m-d'), $createdby));
                        }
                    }
                    $verify = $rs->sql('select * from dbs_rh_personnel_salaire_element where idSalaire = ? and  idElement = ?', array($idSalaire, $idAv));
                    if ($av && !$verify) {
                        $resIns = $rs->insert(array(
                            "idSalaire" => $idSalaire,
                            "idElement" => $idAv,
                            "montant" => $av[0]->montant
                                ), 'dbs_rh_personnel_salaire_element');
                        $rs->query('update dbs_rh_personnel_avancesalaire set isPaid = 1 '
                                . ', idSalaire = ?, updatedOn = ?, updatedBy = ? where id =' . $av[0]->id, array($idSalaire, date('Y-m-d'), $createdby));
                    }
                    $net = $rs->sql('Select sum(montant*e.type) as montantNet from dbs_rh_personnel_salaire_element ce,
                                     dbs_salaire_element e where e.id = ce.idElement and ce.idSalaire = ?
                                    ', $idSalaire);
                    if ($net) {
                        $rs->update(array('montantNet' => $net[0]->montantNet), array("id" => $idSalaire), 'dbs_rh_personnel_salaire');
                    }
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    //salaire enseignant
    public function salaire_vacataire_calcul($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper("functions");
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(6007)) {
                $data['displaymode'] = 'tabulaire';
                $data['year'] = date('Y');
                $data['month'] = date('m');
                $rs = new RecordSet("Select concat(nom,' ', prenom) as nompren,tel, email,s.id, s.montantNet, s.isConfirmed
                                    from dbs_enseignant p, dbs_enseignant_salaire s
                                    where p.id = s.idEnseignant AND p.isDeleted = 0 and date_format(s.dateDebut,'%m/%Y') = ?
                                          AND p.idInstitution = $idInstitution ORDER BY nom", $data['month'] . '/' . $data['year']);
                $data["dataset"] = $rs->resultObject;
                if ($this->input->post("search") > 0) {
                    $data['year'] = $this->input->post("yy");
                    $data['month'] = $this->input->post("mm");

                    $rs = new RecordSet("Select concat(nom,' ', prenom) as nompren,tel, email,s.id, s.montantNet, s.isConfirmed
                                    from dbs_enseignant p, dbs_enseignant_salaire s
                                    where p.id = s.idEnseignant AND p.isDeleted = 0 and date_format(s.dateDebut,'%m/%Y') = ?
                                          AND p.idInstitution = $idInstitution ORDER BY nom", $data['month'] . '/' . $data['year']);

                    $data["dataset"] = $rs->resultObject;
                    if ($this->input->post("modeaffichage") == 'pdf') {
                        $data['displaymode'] = 'pdf';
                        $this->load->library('koriss_report');
                        $amounttotal = 0;
                        if ($data['dataset']) {
                            foreach ($data['dataset'] as $row) {
                                $amounttotal += $row->montantNet;
                                //$row->montantNet = gl_format_number($row->montantNet);
                            }
                        }
                        $amounttotal = gl_format_number($amounttotal);
                        $div = '<div style="width:50%; float:right; margin-top:10px;">
                                <table style="width:100%;">
                                     <tr>
                                         <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                                         <td class="ar">' . $amounttotal . '</td>
                                     </tr>
                                </table>
                            </div>
                         ';
                        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                        $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
                        $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
                        $fields[3] = array("property" => "style='text-align:left;'", "value" => "email");
                        $fields[4] = array("property" => "style='text-align:right;'", "value" => "montantNet");

                        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
                        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
                        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('email'));
                        $header[4] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('salairenet'));

                        $table = $this->koriss_report->generate_table($data['dataset'], $fields, $header, 'class = "table table-bordered"');

                        $title = $this->koriss_report->get_rpt_title($this->lang->line('salarylist'));
                        $rpt_date = $this->koriss_report->get_rpt_date('<b>Periode: </b>' . $data['month'] . '/' . $data['year']);

                        $note = '<div style="width:100%;">
                        <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                    </div>';

                        $this->koriss_report->set_html_header_footer();
                        $this->koriss_report->addContent($rpt_date);
                        $this->koriss_report->addContent($title);
                        $this->koriss_report->addContent($note);
                        $this->koriss_report->addContent($table . $div);
                        $r = $this->koriss_report->generate_pdf();
                        $data['url'] =  $this->koriss_report->furl.'?'.date('YmdHis');
                    }
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/enseignant/calcul_salaire_liste', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function salaire_vacataire_calcul_form($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(6007)) {
                $data["rsEnseignant"] = new RecordSet("SELECT id, CONCAT(nom,' ', prenom, ' | ',tel ) AS nompren, tel, email, picture FROM dbs_enseignant WHERE isDeleted = 0 and isVacataire = 1 AND idInstitution = $idInstitution ");
                $rsElementsalaire = new RecordSet("SELECT id, description, type FROM dbs_salaire_element WHERE isDeleted = 0 AND idInstitution = $idInstitution ");
                $data["rsElementsalaire"] = $rsElementsalaire;
                $ck = '<div class="checkbox fl"><label><input checked id="enseignantSal_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                $footer = $ck . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="confSavenewrecord_enseignant_salary()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/enseignant/calcul_salaire_form', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function salaire_vacataire_calcul_save() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $obj_elementSalaire = $rs->jsonToArray($this->input->post("elementSalaire"));

        $data = array(
            "idEnseignant" => $this->input->post("enseignant"),
            "montantNet" => $this->input->post("montantNet"),
            "dateDebut" => $rs->toDate($this->input->post("dateDebut")),
            "dateFin" => $rs->toDate($this->input->post("dateFin")),
            "remark" => $this->input->post("remark"),
            "idInstitution" => $idInstitution,
            "createdBy" => $createdBy
        );

        if ($data["dateDebut"] > $data["dateFin"]) {
            $a = $data["dateFin"];
            $data["dateFin"] = $data["dateDebut"];
            $data["dateDebut"] = $a;
        }

        $status = $rs->insert($data, "dbs_enseignant_salaire");
        $n_success = 0;
        if ($status) {
            $n = sizeof($obj_elementSalaire["rs"]);
            for ($i = 0; $i < $n; $i++) {
                $obj = $obj_elementSalaire ['rs'][$i];

                $dataEl["idSalaire"] = $status;
                $dataEl["idElement"] = $obj->target_code;
                $dataEl["montant"] = $obj->amt;

                $res = $rs->insert($dataEl, "dbs_enseignant_salaire_element");
                if ($res) {
                    $n_success++;
                }
            }
            print json_encode(array("status" => "success", "n_success" => $n_success));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function salaire_vacataire_calcul_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->load->helper("functions");
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(6007)) {
                $rsprof_salaire = new RecordSet("SELECT s.id as target, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS 
                                                        nompren, p.tel, p.email, p.picture, s.*
                                             FROM dbs_enseignant p, dbs_enseignant_salaire s
                                             WHERE p.id = s.idEnseignant AND p.isDeleted = 0 AND
                                               p.idInstitution = $idInstitution  AND s.id = ?", $this->input->post("target"));

                if ($rsprof_salaire->numberRecord > 0) {
                    $data["rsSalaire"] = $rsprof_salaire->resultObject[0];
                    $data["rsSalaire_element"] = $rsprof_salaire->sql("SELECT e.id AS elementCode, e.description, e.type, se.*  
                                              FROM  dbs_salaire_element e, dbs_enseignant_salaire_element se
                                              WHERE e.id = se.idElement AND e.idInstitution = $idInstitution AND se.idSalaire = ?
                                                ", $this->input->post("target"));

                    $rsElementsalaire = new RecordSet("SELECT id, description, type FROM dbs_salaire_element WHERE isDeleted = 0 AND idInstitution = $idInstitution ");
                    $data["rsElementsalaire"] = $rsElementsalaire;
                    $ck = '<div class="checkbox fl"><label><input checked id="empedit_Sal_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                    $footer = $ck . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/enseignant/calcul_salaire_editform', $data, TRUE), "footer" => $footer));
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

    public function salaire_professeur_calcul_element_update() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "idSalaire" => $this->input->post("targetSalaire"),
            "idElement" => $this->input->post("targetElement"),
        );
        $updData = array(
            "montant" => $this->input->post("montant")
        );

        $status = $rs->update($updData, $where, "dbs_enseignant_salaire_element");
        if ($status) {
            $where = array(
                "id" => $this->input->post("targetSalaire"),
            );
            $updData = array(
                "montantNet" => $this->input->post("montantNet"),
                "updatedOn" => date("Y-m-d"),
                "updatedBy" => $updatedBy
            );
            $res = $rs->update($updData, $where, "dbs_enseignant_salaire");
            print json_encode(array("status" => "success", "sal" => $res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function salaire_professeur_calcul_update() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target")
        );
        $updData = array(
            "dateDebut" => $rs->toDate($this->input->post("dateDebut")),
            "dateFin" => $rs->toDate($this->input->post("dateFin")),
            "remark" => $this->input->post("remark"),
            "updatedOn" => date("Y-m-d"),
            "updatedBy" => $updatedBy
        );
        $status = $rs->update($updData, $where, "dbs_enseignant_salaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function salaire_professeur_calcul_element_delete() {
        $rs = new RecordSet();
        $where = array(
            "idSalaire" => $this->input->post("targetSalaire"),
            "idElement" => $this->input->post("targetElement"),
        );
        $status = $rs->delete($where, "dbs_enseignant_salaire_element");
        if ($status) {
            $where = array(
                "id" => $this->input->post("targetSalaire"),
            );
            $updData = array(
                "montantNet" => $this->input->post("montantNet")
            );
            $rs->update($updData, $where, "dbs_enseignant_salaire");
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function salaire_professeur_calcul_element_save() {
        //$idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $updatedBy = element('idUser', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $data = array(
            "idSalaire" => $this->input->post("targetSalaire"),
            "idElement" => $this->input->post("targetElement"),
            "montant" => $this->input->post("montant")
        );
        $res = $rs->insert($data, "dbs_enseignant_salaire_element");

        if ($res) {
            $where = array(
                "id" => $this->input->post("targetSalaire")
            );
            $updData = array(
                "montantNet" => $this->input->post("montantNet"),
                "updatedOn" => date("Y-m-d"),
                "updatedBy" => $updatedBy
            );

            $status = $rs->update($updData, $where, "dbs_enseignant_salaire");
        }
        if ($status) {
            print json_encode(array("status" => "success", "target" => $res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function salaire_vacataire_confirm() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $updatData = array(
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "isConfirmed" => 1
        );
        $salary = json_decode($this->input->post("salary"));
        if ($salary) {
            $n = sizeof($salary);
            for ($i = 0; $i < $n; $i++) {
                $where = array("id" => $salary[$i]->id, "idInstitution" => $idInstitution);
                $rs->update($updatData, $where, "dbs_enseignant_salaire");
                $this->load->model('journal_model');
                $this->journal_model->paiement_vacataire_auto_gen($salary[$i]->id);
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function salaire_vacataire_delete() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $salary = json_decode($this->input->post("salary"));
        if ($salary) {
            $n = sizeof($salary);
            for ($i = 0; $i < $n; $i++) {
                $where = array("id" => $salary[$i]->id, "idInstitution" => $idInstitution);
                $status = $rs->delete($where, "dbs_enseignant_salaire");
                if ($status) {
                    $whereEl = array("idSalaire" => $salary[$i]->id);
                    $status = $rs->delete($whereEl, "dbs_enseignant_salaire_element");
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function salaire_vacataire_autogen($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper("functions");
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $data['iuts'] = $this->config->item('iuts');
        $data['dataset'] = $rs->sql('Select pm.*, CONCAT(nom," ",prenom, " Tel: ",tel) as nompren, m.description as matiere, m.vh
                                       From dbs_enseignant p, dbs_enseignant_matiere pm, dbs_matiere m
                                       Where p.isVacataire = 1 and p.id = pm.idProf and pm.idMatiere=m.id and p.isDeleted = 0 and p.idInstitution = ? order by nompren', $idInstitution);
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/enseignant/salary_autogen', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/rh/staffe/staffe_salary_autogen', $data);
        }
    }

    public function salaire_enseignant_generate() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $enseignant = json_decode($this->input->post("enseignant"));
        $createdby = element('idUser', $this->session->userdata('logdata'));
        if ($enseignant) {
            $data = array(
                "dateDebut" => $rs->toDate($this->input->post("datedebut")),
                "dateFin" => $rs->toDate($this->input->post("datefin")),
                "remark" => $this->input->post("remarque"),
                "idInstitution" => $idInstitution,
                "createdBy" => $createdby
            );
            $n = sizeof($enseignant);
            for ($i = 0; $i < $n; $i++) {
                $data['idEnseignant'] = $enseignant[$i]->enseignant;
                $data['montantNet'] = $enseignant[$i]->net;
                $idSalaire = $rs->insert($data, 'dbs_enseignant_salaire');
                if ($idSalaire) {
                    $idElement = $rs->sql('select config_iuts, confg_salairebase, config_cnss from  dbs_institution where id =' . $idInstitution);
                    $data_detail = array(
                        "idSalaire" => $idSalaire,
                        "idElement" => $idElement[0]->confg_salairebase,
                        "montant" => $enseignant[0]->sb
                    );
                    $rs->insert($data_detail, 'dbs_enseignant_salaire_element');
                    $data_detail = array(
                        "idSalaire" => $idSalaire,
                        "idElement" => $idElement[0]->config_iuts,
                        "montant" => $enseignant[0]->iuts
                    );
                    $rs->insert($data_detail, 'dbs_enseignant_salaire_element');
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function etatpret($ajax = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data["rsEmployee"] = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
        if ($rs->isAuthorized(6001)) {
            $this->lang->load("resourcehumaine", $this->session->userdata('language'));
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/report/etatpret', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function etatpret_search() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $pdf = $this->input->post("isPDF");
        $and = '';

        $rs = new RecordSet();
        $from = date("Y-m-01");
        $to = date("Y-m-t");

        if ($this->input->post("start_date")) {
            $from = $rs->toDate($this->input->post("start_date"));
        }
        if ($this->input->post("end_date")) {
            $to = $rs->toDate($this->input->post("end_date"));
        }
        $para = array(
            $from, $to, '%' . $this->input->post("remarque") . '%', $idInstitution
        );

        $and .= ($this->input->post("employe") > 0) ? " and p.idPersonnel = " . $rs->escape($this->input->post("employe")) : "";

        if ($this->input->post("transaction") == '1' || $this->input->post("transaction") == '0') {
            $and .= ' AND p.isConfirmed = ? ';
            $para[] = $this->input->post("transaction");
        }

        $res = $rs->sql('Select p.id, date_format(p.datePret,"%d/%m/%Y") as datePret, montant as montantPret, montantRembouser, mensualite, montant - montantRembouser as restePayer, '
                . 'concat(e.nom," ",e.prenom) as employe, remarque '
                . 'from dbs_rh_personnel_pret p, dbs_rh_personnel e '
                . 'where e.id = p.idPersonnel and p.datePret BETWEEN ? AND ? AND p.remarque like ? and p.idInstitution = ? ' . $and, $para);

        if ($pdf == 'yes') {
            $this->lang->load("resourcehumaine", $this->session->userdata('language'));
            $this->load->library('koriss_report');
            $totalPret = $totalReste = 0;
            $this->load->helper('functions_helper');
            if ($res) {
                foreach ($res as $row) {
                    $totalPret += $row->montantPret;
                    $row->montantPret = gl_format_number($row->montantPret);
                    $totalReste += $row->restePayer;
                    $row->restePayer = gl_format_number($row->restePayer);
                    $row->mensualite = gl_format_number($row->mensualite);
                }
            }
            $totalPret = gl_format_number($totalPret);
            $totalReste = gl_format_number($totalReste);
            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "datePret");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "employe");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "remarque");
            $fields[4] = array("property" => "style='text-align:right;'", "value" => "montantPret");
            $fields[5] = array("property" => "style='text-align:right;'", "value" => "mensualite");
            $fields[6] = array("property" => "style='text-align:right;'", "value" => "restePayer");
            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line("datepret"));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('employe'));
            $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));
            $header[4] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montantpret'));
            $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('mensualite'));
            $header[6] = array("property" => "style='text-align:right;width:130px;'", "value" => $this->lang->line('resteapayer'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $title = $this->lang->line("listepret") . ' ' . $this->lang->line("periodefrom") . ' ' . gl_format_date($from) . ' ' . $this->lang->line("periode_to") . ' ' . gl_format_date($to);

            $title = $this->koriss_report->get_rpt_title($title);
            $rpt_date = $this->koriss_report->get_rpt_date(date('d/m/Y'));

            $div = '<div style="width:50%; float:right; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td class="ar">' . $this->lang->line('totalpret') . '</td>
                            <td class="ar">' . $totalPret . '</td>
                        </tr>
                        <tr>
                            <td class="ar">' . $this->lang->line('totalapayer') . '</td>
                            <td class="ar">' . $totalReste . '</td>
                        </tr>
                   </table>
               </div>
            ';

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent($div);
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            print json_encode(array("status" => "success", "records" => $res));
        }
    }

    public function etatpret_getpdf() {
        $this->load->helper('functions_helper');
        $this->load->library('koriss_report');
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        $id = $this->input->post("idpret");
        $res = $rs->sql('Select p.id, date_format(p.datePret,"%d/%m/%Y") as datePret, montant as montantPret, montantRembouser, mensualite, montant - montantRembouser as restePayer, '
                . 'concat(e.nom," ",e.prenom) as employe, remarque '
                . 'from dbs_rh_personnel_pret p, dbs_rh_personnel e '
                . 'where e.id = p.idPersonnel and p.id ', $id);
        if ($res) {
            $master = $res[0];
            $nbreEchance = $master->montantPret / $master->mensualite;
            $table = '
                <table style="width:100%;">
                    <thead><tr>
                        <th class="ac">#</th>
                        <th class="ar">' . $this->lang->line('montantpret') . '</th>
                        <th class="ar">' . $this->lang->line('mensualite') . '</th>
                        <th class="ar">' . $this->lang->line('montrestdu') . '</th>
                    </tr></thead>
                    <tbody>
                ';
            $cumul = $master->montantPret;
            for ($i == 0; $i < $nbreEchance; $i++) {
                $table .= '<tr>
                            <td class="ac">' . ($i + 1) . '</td>
                            <td class="ar">' . (gl_format_number($cumul + $master->mensualite - ($master->mensualite))) . '</td>
                            <td class="ar">' . (gl_format_number($master->mensualite)) . '</td>
                            <td class="ar">' . (gl_format_number($cumul - ($master->mensualite))) . '</td>
                        </tr>
                   ';
                $cumul -= $master->mensualite;
            }
            $table .= '</body>
                    </table>
                ';

            $div = ' <div style="width:100%; text-align:left; margin-top:10px; padding-top:20px;">
                            <div style="margin-bottom:10px; float:left;height:40px; width:50%;" ><b>' . $this->lang->line('nompren') . ': </b> ' . $master->employe . '</div>
                            <div style="height:40px; float:left; width:50%"><b>' . $this->lang->line('datepret') . ': </b> ' . $master->datePret . '</div>
                   </div>
                   ';
            //echo $table;
            $this->koriss_report->set_html_header_footer("ex");
            $this->koriss_report->addContent($this->koriss_report->get_rpt_title($this->lang->line('etatrembour')));
            $this->koriss_report->addContent($this->koriss_report->get_rpt_date('<b>' . $this->lang->line('date') . ':</b> ' . date('d/m/Y')));
            $this->koriss_report->addContent($div);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent('<div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div>');
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/edit_404', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function etatavancesalaire($ajax = FALSE) {
        $this->lang->load("resourcehumaine", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data["rsEmployee"] = new RecordSet("SELECT id, CONCAT(p.nom,' ', p.prenom, ' | ',p.tel ) AS nompren, p.tel FROM dbs_rh_personnel p WHERE isDeleted = 0 AND p.idInstitution = $idInstitution ");
        if ($ajax) {
            if ($rs->isAuthorized(6026)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/rh/report/etatavancesalaire', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function etatavancesalaire_export($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper('functions_helper');
        $from = date("Y-m-01");
        $to = date("Y-m-t");

        if ($this->input->post("start_date")) {
            $from = $rs->toDate($this->input->post("start_date"));
        }
        if ($this->input->post("end_date")) {
            $to = $rs->toDate($this->input->post("end_date"));
        }
        $para = array(
            $from, $to, '%' . $this->input->post("remarque") . '%', $idInstitution
        );
        $and = ($this->input->post("employe") > 0) ? " and a.idPersonnel = " . $rs->escape($this->input->post("employe")) : "";

        if ($this->input->post("transaction") == '1' || $this->input->post("transaction") == '0') {
            $and .= ' AND a.isConfirmed = ? ';
            $para[] = $this->input->post("transaction");
        }

        $res = $rs->sql("Select a.id, CONCAT(p.nom,' ', p.prenom) AS nompren, a.montant, date_format(a.dateOctroie,'%d/%m/%Y') as dateOctroie,
                   remarque, tel
                   FROM dbs_rh_personnel_avancesalaire a, dbs_rh_personnel p
                   Where a.idPersonnel = p.id and a.dateOctroie Between ? and ? and remarque like ? and p.idInstitution = ?
                " . $and, $para);


        if ($export) {
            $total = 0;
            if ($rs->numberRecord > 0) {
                foreach ($res as $row) {
                    $total += $row->montant;
                    $row->montant = gl_format_number($row->montant);
                }
            }
            $this->lang->load("resourcehumaine", $this->session->userdata('language'));
            $this->load->library('koriss_report');

            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "dateOctroie");
            $fields[4] = array("property" => "style='text-align:left;'", "value" => "remarque");
            $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

            $header[0] = array("property" => "", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
            $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('dateoctroie'));
            $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));
            $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montant'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $title = $this->koriss_report->get_rpt_title($this->lang->line('avancesalaire'));
            $rpt_date = $this->koriss_report->get_rpt_date(date('d/m/Y'));
            $div = '<div style="width:50%; float:right; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                            <td class="ar">' . gl_format_number($total) . '</td>
                        </tr>
                   </table>
               </div>
            ';

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent($div);
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function etatbulletin_search($export = FALSE) {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $para = array($this->input->post("mois") . $this->input->post("annee"), $idInstitution);
        $res = false;
        if ($this->input->post("option") == 'e') {
            $res = $rs->sql('Select s.id, concat(p.nom," ",p.prenom) as employe, remark, montantNet 
                from  dbs_rh_personnel p, dbs_rh_personnel_salaire s where p.id = s.idPersonnel and DATE_FORMAT(dateDebut, "%m%Y") = ? and p.idInstitution = ?', $para);
        } else {
            $res = $rs->sql('Select s.id, concat(p.nom," ",p.prenom) as employe, remark, montantNet 
                from dbs_enseignant p, dbs_enseignant_salaire s where p.id = s.idEnseignant and  DATE_FORMAT(dateDebut, "%m%Y") = ? and p.idInstitution = ?', $para);
        }

        if ($export) {
            $this->lang->load("resourcehumaine", $this->session->userdata('language'));
            $this->load->library('koriss_report');
            $total = 0;
            $this->load->helper('functions_helper');
            if ($res) {
                foreach ($res as $row) {
                    $total += $row->montantNet;
                    $row->montantNet = gl_format_number($row->montantNet);
                }
            }
            $total = gl_format_number($total);
            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "employe");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "remark");
            $fields[3] = array("property" => "style='text-align:right;'", "value" => "montantNet");
            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line("employe"));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));
            $header[3] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('salairenet'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
            $rpt_date = $this->koriss_report->get_rpt_date(date('d/m/Y'));
            $title = $this->koriss_report->get_rpt_title($this->lang->line("salarylist"));
            $div = '<div style="width:50%; float:right; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                            <td class="ar">' . $total . '</td>
                        </tr>
                   </table>
               </div>
            ';

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent($div);
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            print json_encode(array("status" => "success", "records" => $res));
        }
    }

}
