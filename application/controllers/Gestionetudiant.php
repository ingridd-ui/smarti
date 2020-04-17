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

        if (!$this->session->userdata('logdata')) {
            if ($this->input->is_ajax_request()) {
                show_error("Session Expired", 401);
            } else {
                $this->login();
            }
        }
        $this->load->model('recordSet');
    }

    public function student_card_generate_multiple() {
        $this->load->model('card_model');
        $etud = $this->input->post('etudiant');
        $t = $this->card_model->get_current_template();
        $verso = '';
        if ($t) {
            if (!is_null($t->verso) && file_exists('dbfiles/card/examplaire/' . $t->verso)) {
                $verso = '<img style="margin-top:1px; margin-left:1px;" src="dbfiles/card/examplaire/' . $t->verso . '" />';
            }
        }
        $n = sizeof($etud);
        $p = 'dbfiles/card/output/temp';
        $photo = array();
        if (!file_exists($p)) {
            mkdir($p);
        }
        $content = '';
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $path = $this->card_model->generate_student_card_by_id($etud[$i], 'temp/img_' . $etud[$i] . '_.');
                if ($path) {
                    $photo[] = $path;
                    $content .= '<img style="margin-top:1px; margin-right:1px;" src="' . $path . '" />' . $verso;
                }
            }
        }
        $this->load->library('koriss_report');
        $this->koriss_report->addContent($content);
        $r = $this->koriss_report->generate_pdf();
        $this->load->helper('functions_helper');
        delete_folder_with_content($p);
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function student_card($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(3003)) {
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
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function format_num_charge($idCharge) {
        return 'CE'.str_pad($idCharge, 7, '0', STR_PAD_LEFT);
    }

    public function student_card_examplaire($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(3003)) {
                $data["examplaire"] = $rs->sql('Select e.id, bg_img_tpl as model, recto, verso,isSelected '
                        . 'from  dbs_card_examplaire e, dbs_card_template t '
                        . 'where t.id=e.idTemplate and idInstitution = ?', $idInstitution);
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
            $data["rsModel"] = new RecordSet("Select id, libelle, bg_img_exple from dbs_card_template");
            $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="conf_save_examplaire()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/card/student_card_examplaire_new', $data, TRUE), "footer" => $footer));
        }
    }

    function student_card_examplaire_save() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $output_dir = "dbfiles/card/examplaire/";
        if (isset($_FILES["recto"]) && $_FILES["recto"]["error"] == 0 && $this->input->post("model") > 0) {
            $recto = 'recto_' . $idInstitution . '_' . date('YmdHis') . '.' . pathinfo($_FILES["recto"]["name"], PATHINFO_EXTENSION);
            move_uploaded_file($_FILES["recto"]["tmp_name"], $output_dir . $recto);
            $verso = NULL;
            $data = array(
                'idTemplate' => $this->input->post("model"),
                'recto' => $recto,
                'idInstitution' => $idInstitution,
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
            );
            if (isset($_FILES["verso"]) && $_FILES["verso"]["error"] == 0) {
                $verso = 'verso_' . $idInstitution . '_' . date('YmdHis') . '.' . pathinfo($_FILES["verso"]["name"], PATHINFO_EXTENSION);
                move_uploaded_file($_FILES["verso"]["tmp_name"], $output_dir . $verso);
                $data['verso'] = $verso;
            }
            $rs = new RecordSet();
            $rs->insert($data, 'dbs_card_examplaire');
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function student_card_examplaire_selected() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $rs->query('Update dbs_card_examplaire set isSelected = 0 where idInstitution=?', $idInstitution);
        $data = array(
            'isSelected' => 1,
            'updatedBy' => element('idUser', $this->session->userdata('logdata')),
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
        $id = $this->input->post("etudiant");
        $this->load->model('card_model');
        $card = $this->card_model->generate_student_card_by_id($id);
        if ($card) {
            print json_encode(array("status" => "success", 'id' => $id, 'img_path' => $card));
        } else {
            print json_encode(array("status" => "fail"));
        }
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

    public function etudiant_update_matricule_new($id, $num_auto, $prefixe, $sufixe) {
        $rs = new RecordSet();
        $numauto = ($num_auto == '') ? str_pad($id, 7, '0', STR_PAD_LEFT) : $num_auto;
        $matricule = $prefixe . $numauto.$sufixe;
        $rs->query('Update dbs_etudiant set matricule = ? where id = ?', array($matricule, $id));
        return $matricule;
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

    public function inscription_pedagogique($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
        $data["rsue"] = new RecordSet("Select id, description
                                                From dbs_unite_enseignement
                                                Where idInstitution = ?", $idInstitution);
        $rs = new RecordSet();
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($rs->isAuthorized(3020)) {
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription_pedagogique', $data, TRUE)));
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

    public function inscription($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $res = $rs->sql('Select * from dbs_institution where id = ? ', $idInstitution);
        $data['prefixe'] = $res[0]->prefixeMatricule;
        $data['sufixe'] = $res[0]->sufixeMatricule;
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3001)) {
                    $data["scholaryear"] = $currentYear[0]->description;
                    $data["idyear"] = $currentYear[0]->id;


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
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/trans/inscription', $data, TRUE)));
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
        $data = $rs->getFormdata(array("nom", "prenom", "sexe", "lieuNaiss",
            "email", "tel", "nomTuteur", "contactTuteur",
            "lienParente", "emailTuteur", "occupationTuteur", "adresseDomicile", "idNation"));

        $data["dateNaiss"] = $rs->toDate($this->input->post("dateNaiss"));
        $data ["idInstitution"] = element('idInstitution', $this->session->userdata('logdata'));

        $montantFrais = 0;
        $res = $rs->sql('Select montant from dbs_finance_config_frais_scolaire '
                . 'where idFiliere = ? and idNiveau = ?', array($this->input->post("filiere"), $this->input->post("niveau")));
        if ($res) {
            $montantFrais = $res[0]->montant;
        }

        $data ["createdBy"] = element('idUser', $this->session->userdata('logdata'));
        $status = $rs->insert($data, "dbs_etudiant");
        if ($status) {
            $s = 1;
            $num = $this->etudiant_update_matricule_new($status, $this->input->post("num_auto_gene"), $this->input->post("prefixe_matricule"), $this->input->post("sufixe_matricule"));
            $this->load->model('journal_model');
            $this->journal_model->etudiant_generate_compte($status, $num . ' | ' . $this->input->post("nom") . ' ' . $this->input->post("prenom"));

            $res = $rs->insert(array(
                "idEtudiant" => $status,
                "idAnnee" => $this->input->post("tagetyear"),
                "idFiliere" => $this->input->post("filiere"),
                "idNiveau" => $this->input->post("niveau"),
                "totalCharge" => $montantFrais,
                "solde" => $montantFrais,
                "scolarite_annee_en_cours" => $montantFrais,
                "netapayer" => $montantFrais
                    ), "dbs_inscription");

            $sql = 'Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                    select ' . $status . ' as idEtudiant,  id as idMatiere, ' . $this->input->post("tagetyear") . '
                     From dbs_matiere where idFiliere = ? and idNiveau = ?
                    ';
            $rs->query($sql, array($this->input->post("filiere"), $this->input->post("niveau")));


            $data = array(
                'idEtudiant' => $status,
                'idAnnee' => $this->input->post("tagetyear"),
                'idFiliere' => $this->input->post("filiere"),
                'idNiveau' => $this->input->post("niveau"),
                'idType' => 1,
                'remarque' => '-|-',
                'montant' => $montantFrais,
                'dateCharge' => date('Y-m-d'),
                'createdBy' => element('idUser', $this->session->userdata('logdata'))
            );
            $charge = $rs->insert($data, 'dbs_finance_etudiant_charge');
            
            $rs->update(array('numCharge'=>$this->format_num_charge($charge)), array('id'=>$charge), 'dbs_finance_etudiant_charge');
            
            $cursus = json_decode($this->input->post("cursus"));
            if($cursus){
                foreach ($cursus as $row) {
                    $data = array(
                        'idEtudiant' => $status,
                        'annee' => $row->annee,
                        'filiere' => $row->filiere,
                        'niveau' => $row->niveau,
                        'resultat' => $row->resultat
                    );
                    $rs->insert($data, 'dbs_etudiant_cursus');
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

    public function update_etudiant_img_name() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if (isset($_FILES["myfile"])) {
            if (!is_array($_FILES["myfile"]["name"])) {// single file
                $ext = substr(strrchr($_FILES["myfile"]["name"], '.'), 1);
                $error = $_FILES["myfile"]["error"];
                $etudiant = $this->input->post("targetcode");
                $id_doc_type = $this->input->post("typefichier");
                $fileName = "et_" . $idInstitution . "_" . $etudiant . "_" . $id_doc_type . "." . $ext;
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(3002)) {
                    $data["cy_des"] = $currentYear[0]->description;
                    $data["cy_id"] = $currentYear[0]->id;

                    $nextYear = $this->general->get_scholar_year(2);
                    if ($nextYear) {
                        $data["ny_des"] = $nextYear[0]->description;
                        $data["ny_id"] = $nextYear[0]->id;
                    }

                    $sql = "Select id, status, dateDebut, datefin, description "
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($this->input->post("matricule") == '') {
            if($this->input->post("annee") !== 'cancel'){
                 $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, solde
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee"))
            );
            }else {
                 $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, 0 solde
                  FROM dbs_etudiant e, dbs_inscription_annulation ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ?
                ", array($this->input->post("filiere"), $this->input->post("niveau"))
            );
            }
           
        } else {
            $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel
                  FROM dbs_etudiant e
                  WHERE e.idInstitution = $idInstitution AND matricule = ? 
                ", $this->input->post("matricule")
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
                'createdBy' => element('idUser', $this->session->userdata('logdata'))
            );
            $charge = $rs->insert($data, 'dbs_finance_etudiant_charge');
            
            $rs->update(array('numCharge'=>$this->format_num_charge($charge)), array('id'=>$charge), 'dbs_finance_etudiant_charge');
            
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
                    'createdBy' => element('idUser', $this->session->userdata('logdata'))
                );
                $charge = $rs->insert($data, 'dbs_finance_etudiant_charge');
                $rs->update(array('numCharge'=>$this->format_num_charge($charge)), array('id'=>$charge), 'dbs_finance_etudiant_charge');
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
            
            print json_encode(array("status" => "success", "profileimg" => $div, "cursus"=>$cursus, "rsDoc" => $rsDoc->resultObject, "etudiant" => $rs->records[0]));
        }
    }
    
    public function etudiant_maj_delete_cursus() {
        $rs = new RecordSet();
        $rs->delete(array('id'=>$this->input->post("id")), 'dbs_etudiant_cursus');
        print json_encode(array("status" => "success"));
    }

    public function etudiant_document_download() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $fName = "et_" . $idInstitution . "_" . $this->input->post("idEtudiant") . "_" . $this->input->post("idDocument");
        $var1 = glob("dbfiles/etudiant_document/" . $fName . ".*");
        if (sizeof($var1)) {
            $file = "dbfiles/etudiant_document/" . $fName . "." . substr(strrchr($var1[0], '.'), 1);
            unlink($file);
        }
        $res2 = $rs->delete(array("idDocument" => $this->input->post("idDocument"), "idEtudiant" => $this->input->post("idEtudiant")), "dbs_etudiant_document");
        if ($res2) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function etudiant_maj_profile_delete() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = $rs->getFormdata(array("matricule", "nom", "prenom", "sexe", "lieuNaiss",
            "email", "tel", "nomTuteur", "contactTuteur",
            "lienParente", "emailTuteur", "occupationTuteur", "adresseDomicile", "idNation"));

        $data["dateNaiss"] = $rs->toDate($this->input->post("dateNaiss"));
        $data ["updatedBy"] = element('idUser', $this->session->userdata('logdata'));

        $where = array(
            "id" => $this->input->post("idEtudiant"),
            "idInstitution" => $idInstitution
        );
        
        $status = $rs->update($data, $where, "dbs_etudiant");
        $cursus = json_decode($this->input->post("cursus"));
            if($cursus){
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $unthorize_ext = array("php", "html");
        if (isset($_FILES["import_data_etudiant"])) {
            $ext = pathinfo($_FILES["import_data_etudiant"]["name"], PATHINFO_EXTENSION);
            if (!in_array($ext, $unthorize_ext)) {
                $this->load->library('excel');
                $xls_data = $this->excel->read_uploadfile('import_data_etudiant');
                $data["table_content"] = $xls_data->format_table($xls_data->sheets[0], 13);
                $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $list_etudiant = json_decode($this->input->post("etudiant"));
        $ar_niv = array();
        $ar_filiere = array();
        $ar_nationalite = array();
        $n = sizeof($list_etudiant);

        $res = $rs->sql('Select * from dbs_institution where id = ? ', $idInstitution);
        $prefixe = $res[0]->prefixeMatricule;



        if ($list_etudiant) {
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            $y = $currentYear[0]->description;
            $y .= '/';
            for ($i = 0; $i < $n; $i++) {
                $idFiliere = 0;
                $idNiv = 0;
                $idNation = 1;
                if (isset($ar_filiere[$list_etudiant[$i]->filiere])) {
                    $idFiliere = $ar_filiere[$list_etudiant[$i]->filiere];
                } else {
                    $res = $rs->sql("Select id from dbs_filiere where code = ? and idInstitution = $idInstitution", $list_etudiant[$i]->filiere);
                    if ($res) {
                        $idFiliere = $res[0]->id;
                        $ar_filiere[$list_etudiant[$i]->filiere] = $idFiliere;
                    }
                }

                if (isset($ar_niv[$list_etudiant[$i]->niveau])) {
                    $idNiv = $ar_niv[$list_etudiant[$i]->niveau];
                } else {
                    $res = $rs->sql("Select id from dbs_niveau where description = ? and idInstitution = $idInstitution", $list_etudiant[$i]->niveau);
                    if ($res) {
                        $idNiv = $res[0]->id;
                        $ar_niv[$list_etudiant[$i]->niveau] = $idNiv;
                    }
                }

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
                
                if ($idFiliere > 0 && $idNiv > 0) {

                    $montantFrais = 0;
                    $res_ = $rs->sql('Select montant from dbs_finance_config_frais_scolaire '
                            . 'where idFiliere = ? and idNiveau = ?', array($idFiliere, $idNiv));
                    if ($res_) {
                        $montantFrais = $res_[0]->montant;
                    }

                    $data = array(
                        "idNation" => $idNation,
                        "matricule" => $list_etudiant[$i]->matricule,
                        "nom" => $list_etudiant[$i]->nom,
                        "prenom" => $list_etudiant[$i]->prenom,
                        "sexe" => ($list_etudiant[$i]->sexe == 'f') ? 'f' : 'm',
                        "dateNaiss" => $rs->toDate($list_etudiant[$i]->dateNaiss),
                        "lieuNaiss" => $list_etudiant[$i]->lieuNaiss,
                        "email" => $list_etudiant[$i]->email,
                        "tel" => $list_etudiant[$i]->tel,
                        "nomTuteur" => $list_etudiant[$i]->parent,
                        "contactTuteur" => $list_etudiant[$i]->telParent,
                        "idInstitution" => $idInstitution,
                        "createdBy" => element('idUser', $this->session->userdata('logdata'))
                    );
                    $idEtudiant = $rs->insert($data, "dbs_etudiant");
                    $num = $list_etudiant[$i]->matricule;
                    if (trim($list_etudiant[$i]->matricule) == '') {
                        $num = $this->etudiant_update_matricule($idEtudiant, $prefixe);
                    }


                    $this->load->model('journal_model');
                    $this->journal_model->etudiant_generate_compte($idEtudiant, $num . ' | ' . $list_etudiant[$i]->nom . ' ' . $list_etudiant[$i]->prenom);

                    $res = $rs->insert(array(
                        "idEtudiant" => $idEtudiant,
                        "idAnnee" => $currentYear[0]->id,
                        "idFiliere" => $idFiliere,
                        "idNiveau" => $idNiv,
                        "totalCharge" => $montantFrais,
                        "solde" => $montantFrais,
                        "scolarite_annee_en_cours" => $montantFrais,
                        "netapayer" => $montantFrais
                            ), "dbs_inscription");

                    $data_ = array(
                        'idEtudiant' => $idEtudiant,
                        'idAnnee' => $currentYear[0]->id,
                        'idFiliere' => $idFiliere,
                        "idNiveau" => $idNiv,
                        'idType' => 1,
                        'remarque' => '-|-',
                        'montant' => $montantFrais,
                        'dateCharge' => date('Y-m-d'),
                        'createdBy' => element('idUser', $this->session->userdata('logdata'))
                    );
                    $charge = $rs->insert($data_, 'dbs_finance_etudiant_charge');
                    $rs->update(array('numCharge'=>$this->format_num_charge($charge)), array('id'=>$res), 'dbs_finance_etudiant_charge');
                    
                    $sql = 'Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                            select ' . $idEtudiant . ' as idEtudiant,  id as idMatiere, ' . $currentYear[0]->id . '
                            From dbs_matiere where idFiliere = ? and idNiveau = ?
                            ';
                    $rs->query($sql, array($idFiliere, $idNiv));
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function rpt_list_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(3006)) {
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
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/report/list_etudiant', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_list_etudiant($export = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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

        $rs = new RecordSet("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel, nomTuteur, contactTuteur, (" . date('Y') . " - DATE_FORMAT(dateNaiss,'%Y')) as age, lieuNaiss
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
                  order by $oderby ", array($this->input->post("filiere"), $this->input->post("niveau"), $year)
        );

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
                $k = $nb + $n + 1;
                for ($i = $n + 1; $i < $k; $i++) {
                    $header[$i] = array("property" => "style='text-align:left;'");
                }
            }


            $this->load->library('koriss_report');


            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $title = $this->koriss_report->get_rpt_title($this->lang->line('list_etudiant') . ': ' . $this->input->post('filiere_txt') . ' | ' . $this->input->post('niveau_txt'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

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

    public function rpt_liste_etudiant_excel($year, $filiere, $niveau) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $year = ($this->input->post("annee") == 'cancel') ? 0 : $year;
        $res = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email, tel
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
                  order by nom, prenom", array($filiere, $niveau, $year)
        );

        $this->load->library('excel');
        $f = $this->excel->create_file();
        $head = array("Matricule", "Nom & prenom", "Tel.");
        $f->add_sheet($res, array("matricule", "nompren", 'tel'), $head, 65, 5);
        $f->auto_resize_column(array('A', 'B', 'C'));

        $f->set_cell_value('A2', 'Liste des etudiants');
        $f->merge_cell('A1:C1');
        $f->merge_cell('A2:C2');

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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(3019)) {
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
        $query = 'SELECT f.description as filiere, n.description as niveau, 
                            (SELECT count(id) FROM dbs_etudiant e, dbs_inscription ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id  AND (sexe = "F"  OR sexe = "f")) AS nbrFille,
                             (SELECT count(id) FROM dbs_etudiant e, dbs_inscription ins 
                             WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id AND (sexe = "M" OR sexe = "m")) AS nbrGarcon,
                             (SELECT  TRUNCATE(AVG(' . DATE("Y") . ' - DATE_FORMAT(dateNaiss,"%Y")),2)
                              FROM dbs_etudiant e, dbs_inscription ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ' . $idAnnee . ' and ins.idNiveau = n.id and ins.idFiliere = f.id)  AS moyenneAge
                     FROM dbs_niveau n, dbs_filiere f
                     WHERE n.isDeleted = 0 and f.isDeleted = 0 and f.idInstitution =' . element('idInstitution', $this->session->userdata('logdata'));
        ;


        $res = $rs->sql($query);
        $totalFille = $totalGarcon = 0;
        $table = '<table>
                            <thead>
                                <tr><th class="al">' . $this->lang->line('filiere') . '</th><th class="al">' . $this->lang->line('niveau') . '</th><th class="ac">' . $this->lang->line('nbrFille') . '</th><th class="ac">' . $this->lang->line('nbrGarcon') . '</th><th class="ac">' . $this->lang->line('effectiftotal') . '</th><th class="ac">' . $this->lang->line('moyenneAge') . '</th></tr>
                            </thead>
                            <tbody>
                      ';
        if ($res) {
            foreach ($rs->resultObject as $row) {
                $totalFille += $row->nbrFille;
                $totalGarcon += $row->nbrGarcon;
                $table .= '<tr><td class="al">' . $row->filiere . '</td><<td class="al">' . $row->niveau . '</td><td class="ac">' . $row->nbrFille . '</td><td class="ac">' . $row->nbrGarcon . '</td><td class="ac">' . ($row->nbrFille + $row->nbrGarcon) . '</td><td class="ac">' . $row->moyenneAge . '</td></tr>';
            }
        }
        $table .= '<tr><td colspan="2" class="ar">' . $this->lang->line('totalgeneral') . '</td><td class="ac">' . $totalFille . '</td><td class="ac">' . $totalGarcon . '</td><td class="ac">' . ($totalGarcon + $totalFille) . '</td><td class="ac"> - </td></tbody></table>';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('statetudiant'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>' . date('d/m/Y') . '</b>');

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($table);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function rpt_attestation_inscription($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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

    public function rpt_get_attestation_inscription($export = FALSE) {
        
        //qr code
        $this->load->library('ciqrcode');
        $params['level'] = 'H';
	$params['size'] = 20;
        $params['savename'] = 'dbfiles/qr_code/qr_code_'.element('idUser', $this->session->userdata('logdata')).'.png';
        
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("SELECT e.id as targetCode, matricule, CONCAT(nom,' ', prenom) AS nompren, DATE_FORMAT(dateNaiss, '%Y-%m-%d')  as dateNaiss,
                    	lieuNaiss as lieuNaiss,email, tel, DATE_FORMAT(dateInscrit, '%Y-%m-%d')  as dateInscrit 
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND ins.idFiliere = ? and ins.idNiveau = ? AND ins.idAnnee = ? and e.idInstitution = $idInstitution 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee")));

        if ($export) {
            $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
            $this->load->library('koriss_report');
            $etudiant = '<b>' . $this->input->post('etudiant') . '</b>';
            $dateNais = '<b>' . $this->input->post('dateNais') . '</b>';
            $lieuNais = '<b>' . $this->input->post('lieuNais') . '</b>';
            $year = '<b>' . $this->input->post('annee') . '</b>';
            $filiere = '<b>' . $this->input->post('filiere') . '</b>';
            $niveau = '<b>' . $this->input->post('niveau') . '</b>';
            $matricule = '<b>' . $this->input->post('matricule') . '</b>';

            $this->koriss_report->set_html_header_footer("ex");
            $nom_directeur_etude = $this->config->item("nom_directeur_etude");
            $titre_directeur_etude = $this->config->item("titre_directeur_etude");
            $etablissement_location = $this->config->item("etablissement_location");
            $etablissement_nom = $this->config->item("etablissement_nom");
            $params['data'] = $this->config->item("etablissement_nom").' > ' .$matricule;
            $qr_path = $this->ciqrcode->generate($params);

//            $content = '
//                <div style="width:100%; border:1px solid #E7E7E7; padding:10px;">
//                    <div style="width:95%;">
//                        <div style="width:100%; border-bottom:1px dotted #000; margin-top:10px;">' . $this->lang->line("jesoussigner") . $jesoussigner . ', ' . $this->lang->line("attesteque") . '</div>
//                         <div style="width:100%; border-bottom:1px dotted #000; margin-top:10px;" ><b><i>' . $etudiant . '</i></b></div>
//                         <div style="width:100%; border-bottom:1px dotted #000; margin-top:10px;" >' . $this->lang->line("nele") . '<b><i>' . $dateNais . ' </i></b>' . $this->lang->line("a") . '<b><i>' . $lieuNais . '</i></b></div></div>
//                             <div style="width:100%; border-bottom:1px dotted #000; margin-top:10px;">' . $this->lang->line("afrequenter") . '<b><i>' . $year . '</i> (<i>' . $filiere . ' | ' . $niveau . '</i>)</b></div>
//                             <div style="width:100%; border-bottom:1px dotted #000; margin-top:10px;">' . $this->lang->line("servirvaloirdroit") . '</div>
//                     </div>
//                <div style = " width:95%; margin-top:50px; text-align:right; margin-bottom:30px;">
//                        ' . $this->lang->line("lede") . '
//                </div>
//                </div>
//              ';
            $date = date('d/m/Y');
            $content = "<div style='padding:30px;'> 
                    <div style='border:5px double #000; padding:10px; font-size:30px; text-align:center; margin-bottom:10px;'><b>ATTESTATION D'INSCRIPTION</b></div>
                     <div style='font-size:20px; line-height:1.7;'>
                        <p style='text-align:justify;'> 
                           Je sousigné, <b>$nom_directeur_etude</b>,  $titre_directeur_etude de $etablissement_nom, 
                           atteste que l'étudiant(e) $etudiant, née le  $dateNais à $lieuNais, est inscrit(e) dans notre établissement au titre de l'année académique $year
                           en  $filiere, $niveau sous le matricule $matricule
                        </p>
                        <p style='text-align:justify;'>
                            En foi de quoi, la présente attestation lui est délivrée pour servir et valoir ce que de droit.
                        <p style='text-align:right; margin-top:20px;'>
                            $etablissement_location le, $date
                            <br/>
                            <b>$titre_directeur_etude</b>
                           <br/>
                           <br/>
                            $nom_directeur_etude
                        </p>
                        <div style='margin-top:-150px; float:left;'><img style='width:120px; heigh:120px;' src=".$qr_path." /></div>
                     </div>
                     </div>
                    ";

            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($content);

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
    
    public function fiche_inscription($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('koriss_report');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        $res = $rs->sql("SELECT nom, prenom, date_format(dateNaiss, '%d/%m/%Y') as dateNaiss, lieuNaiss, n.description as nationalite, if(sexe='m','Masculin','Féminin') as sexe, email, tel, "
                . "picture, nomTuteur, contactTuteur, emailTuteur, lienParente, adresseDomicile "
                . "from dbs_etudiant e left outer join dbs_nationalite n on n.id=e.idNation where e.id = ?", array($this->input->post("etudiant")));

        $cur = $rs->sql('Select * from dbs_etudiant_cursus where idEtudiant = ?', $this->input->post("etudiant"));
        $table = '';
        if($cur){
            $fields[0] = array("property" => "style='text-align:left;'", "value" => "annee");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "niveau");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "filiere");
            $fields[3] = array("property" => "style='text-align:center;'", "value" => "resultat");

            $header[0] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('anneeacademique'));
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nivann'));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('filièreformation'));
            $header[3] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('resultat'));

            $table = $this->koriss_report->generate_table($cur, $fields, $header, 'class = "table table-bordered"');

        } else {
            $table = "<table class = 'table table-bordered'  ><thead><tr><th style='text-align:left;' >".$this->lang->line('anneeacademique')."</th><th style='text-align:left;' >".$this->lang->line('nivann')."</th><th style='text-align:left;' >".$this->lang->line('filièreformation')."</th><th style='text-align:center;' >".$this->lang->line('resultat')."</th></tr></thead><tbody><tr><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:center; height:25px;' ></td></tr><tr><td style='text-align:left;height:25px;' ></td><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:center;' ></td></tr><tr><td style='text-align:left;height:25px;' ></td><td style='text-align:left;' ></td><td style='text-align:left;' ></td><td style='text-align:center;' ></td></tr></tbody></table>";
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
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('firstname') . ': </b> <div style="margin-left:50px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->nom . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="height:20px; margin-top:0px; float:right; width:100%"><b>' . $this->lang->line('lastname') . ': </b> <div style="margin-left:70px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->prenom . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:40%; margin-top:0px;" ><b>' . $this->lang->line('datenaiss') . ': </b> <div style="margin-left:120px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->dateNaiss . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:59%"><b>' . $this->lang->line('lieunaiss') . ': </b> <div style="margin-left:145px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->lieuNaiss . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:55%; margin-top:0px;" ><b>' . $this->lang->line('nationalite') . ': </b> <div style="margin-left:95px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >' . $res[0]->nationalite . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:44%"><b>' . $this->lang->line('sex') . ': </b> <div style="margin-left:50px; margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->sexe . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:50%; margin-top:0px;" ><b>' . $this->lang->line('email') . ': </b> <div style="margin-left:55px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->email . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:49%"><b>' . $this->lang->line('tel') . ': </b> <div style="margin-left:55px; margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->tel . '</div></div>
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
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('adressedom') . ': </b> <div style="margin-left:145px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->adresseDomicile . '</div></div>
                         </div>
                         <div style="margin-top:30px;border-bottom:1px solid #000;"><b>CURSUS ACADEMIQUE</b></div>
                         <div style="width:100%; margin-top:20px;">' . $table . '</div>
                         <div style="margin-top:30px;border-bottom:1px solid #000;"><b>DETAILS DE L\'INSCRIPTION</b></div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('filiere') . ': </b> <div style="margin-left:60px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >' . $this->input->post('filiere') . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('niveau') . ': </b> <div style="margin-left:70px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >' . $this->input->post('niveau') . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:10px;">
                            <div style="float:left;height:15px; width:50%; margin-top:0px;" ><b>' . $this->lang->line('dateInscription') . ': </b> <div style="margin-left:125px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.' . $this->input->post('dateInscription') . '</div></div>
                         </div>
                         <div style="width:100%; text-align:left; margin-top:20px; margin-bottom:30px;">
                            <div style="float:left;height:15px; width:100%; margin-top:0px;" ><b>' . $this->lang->line('observation') . ': </b> <div style="margin-left:105px;margin-top:-20px; height:15px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                            <div style="margin-left:0px; margin-top:20px; height:10px; width:100%; border-bottom:1px dotted #000;" ></div>
                         </div>
                    </div>
                </div>
              ';

        $title = $this->koriss_report->get_rpt_title($this->lang->line("ficheins") . ' ANNEE SCOLAIRE ' . $this->input->post("annee_txt") . '');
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
                                    where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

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
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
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
            if ($rs->isAuthorized(3015)) {
                $rs = new RecordSet("Select * from dbs_nationalite where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/nationalite_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function nationaliteedit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(3015)) {
                $data["recordID"] = $this->input->post("code");
                $data["description"] = $this->input->post("description");
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/nationalite_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function nationalitenew($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(3015)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSavenewrecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/gestionetudiant/para/nationalite_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_nationalite() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select * from dbs_nationalite where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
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

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_nationalite", 14);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function refresh_nationalite_list() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet("Select id, description from dbs_nationalite where isDeleted = 0 And idInstitution = $idInstitution ");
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
                $rs = new RecordSet("Select * from dbs_type_document where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select * from dbs_type_document where idInstitution = $idInstitution AND description = ?", array($this->input->post("description")));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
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

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_type_document", 17);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function refresh_type_document_list() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
                                    where isDeleted = 0 AND idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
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
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs->sql("Select * from dbs_ecoles "
                . "where idInstitution = $idInstitution AND description = ? and "
                . "id != ? ", array($this->input->post("description"), $this->input->post("code")));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code"),
                "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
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

        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $result = $rs->update(array("isDeleted" => 1), $where, "dbs_ecoles", 26);
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function refresh_ecoles_list() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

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
        $etudiant = $this->input->post('etudiant');
        $report = $this->input->post('solde');
        $annee = $this->input->post('annee');
        $filiere = $this->input->post('filiere');
        $niveau = $this->input->post('niveau');


        $montantFrais = 0;
        $res = $rs->sql('Select montant from dbs_finance_config_frais_scolaire '
                . 'where idFiliere = ? and idNiveau = ?', array($this->input->post("filiere"), $this->input->post("niveau")));
        if ($res) {
            $montantFrais = $res[0]->montant;
        }

        $n = sizeof($etudiant);
        for ($i = 0; $i < $n; $i++) {
            $para = array($etudiant[$i], $annee, $filiere, $niveau);
            $rs->query('Delete from dbs_inscription where idEtudiant = ? and idAnnee = ? and idFiliere = ?  and  idNiveau = ?', $para);
            $rs->query('Delete from dbs_etudiant_matiere where idEtudiant = ? and idAnnee = ? and idMatiere in '
                    . '(Select id from dbs_matiere where idFiliere = ? and idNiveau = ?)', $para);

            $montant_reporter = $rs->toNumeric($report[$i]);

            $res = $rs->insert(array(
                "idEtudiant" => $etudiant[$i],
                "idAnnee" => $annee,
                "idFiliere" => $filiere,
                "idNiveau" => $niveau,
                "totalCharge" => $montantFrais + $montant_reporter,
                "solde" => $montantFrais + $montant_reporter,
                "scolarite_annee_en_cours" => $montantFrais,
                "netapayer" => $montantFrais + $montant_reporter
                    ), "dbs_inscription");

            if ($res) {
                $sql = 'Insert into dbs_etudiant_matiere (idEtudiant, idMatiere, idAnnee) 
                                    select ' . $etudiant[$i] . ' as idEtudiant,  id as idMatiere, ' . $annee . '
                                    From dbs_matiere where idFiliere = ? and idNiveau = ?
                                    ';
                $rs->query($sql, array($filiere, $niveau));

                $data = array(
                    'idEtudiant' => $etudiant[$i],
                    'idAnnee' => $annee,
                    'idFiliere' => $filiere,
                    "idNiveau" => $niveau,
                    'idType' => 1,
                    'remarque' => '-|-',
                    'montant' => $montantFrais,
                    'dateCharge' => date('Y-m-d'),
                    'createdBy' => element('idUser', $this->session->userdata('logdata'))
                );
                $charge = $rs->insert($data, 'dbs_finance_etudiant_charge');
                $rs->update(array('numCharge'=>$this->format_num_charge($charge)), array('id'=>$res), 'dbs_finance_etudiant_charge');
                if ($montant_reporter > 0) {
                    $data = array(
                        'idEtudiant' => $etudiant[$i],
                        'idAnnee' => $annee,
                        'idFiliere' => $filiere,
                        "idNiveau" => $niveau,
                        'idType' => 2,
                        'remarque' => '-|-',
                        'montant' => $montant_reporter,
                        'dateCharge' => date('Y-m-d'),
                        'createdBy' => element('idUser', $this->session->userdata('logdata'))
                    );
                    $charge = $rs->insert($data, 'dbs_finance_etudiant_charge');
                    $rs->update(array('numCharge'=>$this->format_num_charge($charge)), array('id'=>$res), 'dbs_finance_etudiant_charge');
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function reinscription_auto_load_etudiant() {
        $rs = new RecordSet();
        $para = array($this->input->post('old_filiere'), $this->input->post('old_niveau'), $this->input->post('annee_precedent'),
            $this->input->post('niveau'), $this->input->post('filiere'), $this->input->post('annee_en_cours'));
        $res = $rs->sql('Select e.id, matricule, concat(nom, " ", prenom) as nompren, ifnull(round(moy_finale,2),0) as moy_finale, solde '
                . 'From (dbs_etudiant e, dbs_inscription i) left outer join dbs_moyenne_annuelle m on m.idAnnee=i.idAnnee and e.id=m.idEtudiant '
                . 'Where i.idEtudiant = e.id and i.idNiveau = ? and i.idFiliere = ? and i.idAnnee = ? and e.id not in  '
                . '(Select idEtudiant from dbs_inscription where idNiveau = ? and idFiliere = ? and idAnnee = ? )', $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function etat_inscription_annuller($ajax = FALSE) {
        $this->load->library('general');
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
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
        $this->koriss_report->addContent($note . $table.$div);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date("YmdHis") . "' type='application/pdf'> <p>Not found</p></object> "));
    }

}

//end of file