<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Finance extends CI_Controller {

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
        $this->lang->load("finance", $this->session->userdata('language'));
        $this->idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper('functions_helper');
    }

    public function salaire_vacataire_confirm() {
        $rs = new RecordSet();
        $salaire = $this->input->post('salaire');
        $n = sizeof($salaire);
        for ($i = 0; $i < $n; $i++) {
            $rs->update(array('isConfirmed' => 1), array('id' => $salaire[$i]), 'dbs_finance_paiement_effectuer_vacataire');
            $this->load->model('journal_model');
            $this->journal_model->versement_salaire_vacataire_auto_gen($salaire[$i]);
        }
        print json_encode(array("status" => "success"));
    }

    public function salaire_personnel_confirm() {
        $rs = new RecordSet();
        $salaire = $this->input->post('salaire');
        $n = sizeof($salaire);
        for ($i = 0; $i < $n; $i++) {
            $rs->update(array('isConfirmed' => 1), array('id' => $salaire[$i]), 'dbs_finance_paiement_effectuer_personnel');
            $this->load->model('journal_model');
            $this->journal_model->versement_salaire_personnel_auto_gen($salaire[$i]);
        }
        print json_encode(array("status" => "success"));
    }

    public function fiscalite_de_paie($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5018)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/fiscalite_de_paie', FALSE, TRUE)));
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

        if ($this->input->post("mois")) {
            $month = $this->input->post("mois");
        }

        if ($this->input->post("annee")) {
            $year = $this->input->post("annee");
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
                //$row->sb = gl_format_number($row->sb);
                $total_iuts += $row->iuts;
                //$row->iuts = gl_format_number($row->iuts);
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
                                    <div style="width:50%; margin-bottom:30px; float:right; " class="ar">' . $this->lang->line('ledirecteur') . '</div>
                           </div>';
        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($div . $bottom_div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    //versement_etudiant_etat

    public function versement_etudiant_etat($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5013)) {
                $data['rsUser'] = new RecordSet("Select distinct u.id, nomPren from dbs_sys_user u, dbs_sys_user_institution i where u.id=i.idInstitution and idInstitution = $this->idInstitution  and isDeleted = 0 ");
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/versement_etudiant_etat', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function versement_etudiant_etat_search() {
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $dd = $this->input->post("dd");
        $df = $this->input->post("df");
        $remarque = $this->input->post("remarque");
        $annee = $this->input->post("annee");
        $option = $this->input->post("option");
        $user = $this->input->post("user");
        $filiere = $this->input->post("filiere");
        $niveau = $this->input->post("niveau");
        $title = $this->koriss_report->get_rpt_title($this->lang->line('recetteperiodik'));

        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('user') . ' : </b> ' . $this->input->post('user_txt') . '</div>
                            </div>';

        switch ($option) {
            case 'detailler':
                $and = '';
                $para = array('%' . $remarque . '%', $annee);
                if ($filiere > 0) {
                    $para[] = $filiere;
                    $and .= ' and ins.idFiliere = ? ';
                }
                if ($dd !== '' && $df !== '') {
                    $title = $this->koriss_report->get_rpt_title($this->lang->line('recettedu') . $dd . ' ' . $this->lang->line('au') . $df);
                    $para[] = $rs->toDate($dd);
                    $para[] = $rs->toDate($df);
                    $and .= ' and v.dateVersement  Between ? and ? ';
                }
                if ($niveau > 0) {
                    $para[] = $niveau;
                    $and .= ' and ins.idNiveau = ? ';
                }
                if ($user > 0) {
                    $para[] = $user;
                    $and .= ' and v.createdBy = ? ';
                }
                $res = $rs->sql("SELECT v.*, date_format(dateVersement, '%d/%m/%Y') as  dateVersement, CONCAT(matricule, ' | ', nom,' ', prenom) AS etudiant, email as email, tel
                                                        FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_versement v
                                                        WHERE v.isDeleted = 0 and v.idEtudiant =e.id and v.idFiliere = ins.idFiliere and v.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution and v.remarque like ? and ins.idAnnee = ?
                                                        $and order by v.id desc", $para);

                $amounttotal = 0;
                if ($res) {
                    foreach ($res as $row) {
                        $amounttotal += $row->montant;
                        $row->montant = gl_format_number($row->montant);
                    }
                }
                $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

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
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "numVersement");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateVersement");
                $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                $fields[4] = array("property" => "style='text-align:left;'", "value" => "remarque");
                $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

                $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numversement'));
                $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('date'));
                $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('etudiant'));
                $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));
                $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montantverser'));

                $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');


                $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($top_div . $note);
                $this->koriss_report->addContent($table);
                $this->koriss_report->addContent($div);
                $r = $this->koriss_report->generate_pdf();
                print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
                break;
            case 'grouper':
                $and = '';
                $para = array('%' . $remarque . '%', $annee);
                if ($filiere > 0) {
                    $para[] = $filiere;
                    $and .= ' and v.idFiliere = ? ';
                }
                if ($dd !== '' && $df !== '') {
                    $title = $this->koriss_report->get_rpt_title($this->lang->line('recettedu') . $dd . ' ' . $this->lang->line('au') . $df);
                    $para[] = $rs->toDate($dd);
                    $para[] = $rs->toDate($df);
                    $and .= ' and v.dateVersement  Between ? and ? ';
                }
                if ($niveau > 0) {
                    $para[] = $niveau;
                    $and .= ' and v.idNiveau = ? ';
                }
                if ($user > 0) {
                    $para[] = $user;
                    $and .= ' and v.createdBy = ? ';
                }
                $data['displaymode'] = 'pdf';
                $data["dataset"] = $rs->sql("SELECT f.code as filiere, n.description as niveau, sum(v.montant) as montant
                                                        FROM dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n
                                                        Where v.isDeleted = 0 and v.idFiliere=f.id and v.idNiveau=n.id AND v.remarque like ?  and v.idAnnee = ? 
                                                        $and  Group by v.idFiliere, v.idNiveau order by f.description, n.description", $para);

                $table = '<table><thead><tr><th class="ac">#</th><th class="al">' . $this->lang->line('libelle') . '</th><th class="ar">' . $this->lang->line('montant') . '</th></tr></thead><tbody>';
                $total = 0;
                $filiere = '';
                $i = 1;
                $firsttime = TRUE;
                $total_gen = 0;
                if ($data["dataset"]) {
                    foreach ($data["dataset"] as $row) {
                        if ($filiere !== $row->filiere) {
                            if ($firsttime) {
                                $firsttime = FALSE;
                            } else {
                                $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('total') . '</b></td><td class="ar"><b>' . $total . '</b></td></tr>';
                            }
                            $table .= '<tr><td class="ac">' . ($i++) . '</td><td colspan="2" class="al"><b>' . $row->filiere . '</b></td></tr>';
                            $filiere = $row->filiere;
                        }
                        $table .= '<tr><td class="ar" colspan="2">' . $row->niveau . '</td><td class="ar">' . $row->montant . '</td></tr>';
                        $total += $row->montant;
                        $total_gen += $row->montant;
                    }
                    $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('total') . '</b></td><td class="ar"><b>' . $total . '</b></td></tr><tr><td colspan="3"></td></tr>';
                }
                $table .= '<tr><td class="ar" colspan="2"><b>' . $this->lang->line('totalversement') . '</b></td><td class="ar"><b>' . $total_gen . '</b></td></tr></tbody></table>';

                $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

                $title = $this->koriss_report->get_rpt_title($this->lang->line('bilanrecouvrementan'));
                $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($top_div . $note);
                $this->koriss_report->addContent($table);
                $this->koriss_report->addContent($div);
                $r = $this->koriss_report->generate_pdf();
                print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
                break;
            default:
                break;
        }
    }

    public function etat_compte_etudiant($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5014)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);

                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $this->idInstitution);

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/etat_compte_etudiant', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function etat_compte_etudiant_search() {
        $rs = new RecordSet();
        $filiere = $this->input->post("filiere");
        $annee = $this->input->post("idAnnee");
        $idEtudiant = $this->input->post("idEtudiant");
        $etudant_txt = $this->input->post("etudant_txt");
        $annee_txt = $this->input->post("annee_txt");

        $res = $rs->sql("Select * from ((SELECT t.libelle, date_format(dateCharge, '%d/%m/%Y') as dateTrans, c.montant as charge, ' - ' as versement 
                        from dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t where c.isDeleted=0 and t.id = c.idType and idAnnee = ? and idEtudiant = ? and idFiliere = ?)
                            UNION
                        (SELECT CONCAT('" . $this->lang->line('versementnum') . "',numVersement) as libelle, date_format(dateVersement, '%d/%m/%Y') as dateTrans,
                              ' - ' as charge, v.montant as versement from dbs_finance_etudiant_versement v where v.isDeleted = 0 and idAnnee = ? and idEtudiant = ? and idFiliere = ?)
                            UNION
                        (SELECT description as libelle, date_format(dateRemise, '%d/%m/%Y') as dateTrans,
                              ' - ' as charge, r.montant as versement from dbs_finance_etudiant_remise r where r.isDeleted = 0 and idAnnee = ? and idEtudiant = ? and idFiliere = ?)
                              ) as t order by dateTrans, libelle
                        ", array($annee, $idEtudiant, $filiere, $annee, $idEtudiant, $filiere, $annee, $idEtudiant, $filiere));
        $this->load->library('koriss_report');
        $totalversement = 0;
        $totalcharge = 0;
        if ($res) {
            foreach ($res as $row) {
                $totalversement += $row->versement;
                $row->versement = ($row->versement == ' - ') ? $row->versement : gl_format_number($row->versement);
                $totalcharge += $row->charge;
                $row->charge = ($row->charge == ' - ') ? $row->charge : gl_format_number($row->charge);
            }
        }
        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

        $amounttotal = gl_format_number($amounttotal);
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('totalcharge') . '</b></td>
                             <td class="ar">' . gl_format_number($totalcharge) . '</td>
                         </tr>
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('totalversement') . '</b></td>
                             <td class="ar">' . gl_format_number($totalversement) . '</td>
                         </tr>
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('solde') . '</b></td>
                             <td class="ar">' . gl_format_number($totalcharge - $totalversement) . '</td>
                         </tr>
                    </table>
                </div>';
        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:center;'", "value" => "dateTrans");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "libelle");
        $fields[3] = array("property" => "style='text-align:right;'", "value" => "charge");
        $fields[4] = array("property" => "style='text-align:right;'", "value" => "versement");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('date'));
        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('libelle'));
        $header[3] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('charge'));
        $header[4] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('versement'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('etatcompteet'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

        $etudiant_infos = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #777777;">
                            <div style="float:left;height:15px; width:63%;" ><b>' . $this->lang->line('etudiant') . '</b>:' . $etudant_txt . '</div>
                            <div style="height:20px; margin-top:0px; float:right; width:35%"><b>' . $this->lang->line('anneescholaire') . '</b>:' . $annee_txt . '</div>
                    </div>
                   ';
        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($etudiant_infos. $note);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function etudiant_non_a_jrs($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5017)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/etudiant_non_a_jrs', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function etudiant_non_a_jrs_search() {
        $rs = new RecordSet();
        $filiere = $this->input->post("filiere");
        $annee = $this->input->post("annee");
        $annee_txt = $this->input->post("annee_txt");
        $niveau = $this->input->post("niveau");
        $soldesup = $this->input->post("soldesup");
        $soldeinf = $this->input->post("soldeinf");
        $filiere_txt = $this->input->post("filiere_txt");
        $niveau_txt = $this->input->post("niveau_txt");
        $and = '';
        $para = array($filiere, $annee, $niveau);
        
        if ($soldesup !=='') {
            $and .= ' and solde  > ?';
            $para [] = $rs->toNumeric($soldesup);
        } 
        if ($soldeinf !=='') {
            $and .= ' and solde  < ?';
            $para[] = $rs->toNumeric($soldeinf);
        } 
        
        if ($soldeinf =='' && $soldesup ==''){
            $and .= ' and solde  > 0 ';
        }

        $res = $rs->sql("SELECT distinct matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, e.tel, solde, if(en.id is null, 'Non','Oui') as engagement
                         From (dbs_etudiant e, dbs_inscription i) left outer join dbs_finance_engagement en on en.idEtudiant=i.idEtudiant and en.idFiliere =i.idFiliere and en.idAnnee=i.idAnnee 
                         where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idNiveau = ?
                        " . $and . " order by solde, nom, prenom", $para);
        $this->load->library('koriss_report');
        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->solde;
                $row->solde = gl_format_number($row->solde);
            }
        }
        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('nombre') . ' : </b> ' . $n .'</div>
                            </div>';
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td>
                             <td class="ar">' . gl_format_number($total) . '</td>
                         </tr>
                    </table>
                </div>';

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "matricule");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[4] = array("property" => "style='text-align:center;'", "value" => "engagement");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "solde");
        

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('matricule'));
        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
        $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('engagement'));
        $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('solde'));
        

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('etudnonajour'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($top_div.$note);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    //type depense
    public function type_depense($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5012)) {
                $rs = new RecordSet("Select * from dbs_finance_type_depense where idInstitution = ?", $this->idInstitution);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/typedepense_liste', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_depense_new($ajax = FALSE) {
        $rs = new RecordSet();

        if ($ajax) {
            if ($rs->isAuthorized(5012)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_type_depense()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/typedepense_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_depense_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5012)) {
                $res = $rs->sql('Select * from dbs_finance_type_depense where id = ?', $this->input->post("id"));
                $data['record'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_update_type_depense()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/typedepense_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_depense_save() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_finance_type_depense where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), element('idInstitution', $this->session->userdata('logdata'))));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                'idInstitution' => element('idInstitution', $this->session->userdata('logdata'))
            );
            $status = $rs->insert($data, "dbs_finance_type_depense");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function type_depense_update() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_finance_type_depense where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), element('idInstitution', $this->session->userdata('logdata'))));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("id")
            );
            $status = $rs->update(array("libelle" => $this->input->post("libelle")), $where, "dbs_finance_type_depense");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    //type paiement
    public function type_paiement($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5006)) {
                $rs = new RecordSet("Select * from dbs_finance_type_paiement where idInstitution = ?", $this->idInstitution);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/type_paie_liste', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_paiement_new($ajax = FALSE) {
        $rs = new RecordSet();

        if ($ajax) {
            if ($rs->isAuthorized(5006)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_type_paiement()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/type_paie_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_paiement_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5006)) {
                $res = $rs->sql('Select * from dbs_finance_type_paiement where id = ?', $this->input->post("id"));
                $data['record'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_update_type_paiement()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/type_paie_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_paiement_save() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_finance_type_paiement where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), element('idInstitution', $this->session->userdata('logdata'))));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                'idInstitution' => element('idInstitution', $this->session->userdata('logdata'))
            );
            $status = $rs->insert($data, "dbs_finance_type_paiement");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function type_paiement_update() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_finance_type_paiement where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), element('idInstitution', $this->session->userdata('logdata'))));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("id")
            );
            $status = $rs->update(array("libelle" => $this->input->post("libelle")), $where, "dbs_finance_type_paiement");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    //gestion depense
    public function gestion_depense($ajax = false) {
        $rs = new RecordSet();
        $data['displaymode'] = 'tabulaire';
        $data['typedepense'] = new RecordSet("Select id, libelle from dbs_finance_type_depense where idInstitution = ?", array(element('idInstitution', $this->session->userdata('logdata'))));
        $query = 'Select id,  CONCAT(if(d.id<100000,lpad(d.id,5,"0"),d.id), d.formNo) as numpaie, date_format(dateDepense, "%d/%m/%Y") as dateDepense, libelle, beneficiaire, montant, reference, isConfirmed
                    from dbs_finance_paiement_effectuer_autre_depense d
                    where isDeleted = 0 and idInstitution = ? order by id desc limit 0,30
                    ';
        $data['dataset'] = $rs->sql($query, $this->idInstitution);
        if ($this->input->post('search') > 0) {
            $and = '';
            $para = array($rs->toDate($this->input->post("dd")), $rs->toDate($this->input->post("df")), $this->idInstitution);
            if ($this->input->post('min') > 0) {
                $para [] = $this->input->post('min');
                $and .= ' and montant >= ?';
            }
            if ($this->input->post('max') > 0) {
                $para [] = $this->input->post('max');
                $and .= ' and montant <= ?';
            }
            if ($this->input->post('typedepense') > 0) {
                $para [] = $this->input->post('typedepense');
                $and .= ' and idTypedepense =  ?';
            }
            $q = 'Select id,CONCAT(if(d.id<100000,lpad(d.id,5,"0"),d.id), d.formNo) as numpaie, date_format(dateDepense, "%d/%m/%Y") as dateDepense, libelle, beneficiaire, round(montant,2) as montant,reference, isConfirmed
                    from dbs_finance_paiement_effectuer_autre_depense d
                    where isDeleted = 0 and dateDepense between ? and ? and idInstitution = ? 
                    ' . $and;
            $data['dataset'] = $rs->sql($q, $para);

            if ($this->input->post('viewmode') == 'pdf') {
                $this->load->library('koriss_report');
                $data['displaymode'] = 'pdf';
                $amounttotal = 0;
                if ($data['dataset']) {
                    foreach ($data['dataset'] as $row) {
                        $amounttotal += $row->montant;
                        //$row->montant = gl_format_number($row->montant);
                    }
                }
                $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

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
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "numpaie");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateDepense");
                $fields[3] = array("property" => "style='text-align:left;'", "value" => "libelle");
                $fields[4] = array("property" => "style='text-align:left;'", "value" => "reference");
                $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

                $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numpaie'));
                $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datedepense'));
                $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('libelle'));
                $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('reference'));
                $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montant'));

                $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                $title = $this->koriss_report->get_rpt_title($this->lang->line('liste_depense'));
                $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($note);
                $this->koriss_report->addContent($table);
                $this->koriss_report->addContent($div);
                $r = $this->koriss_report->generate_pdf();
                $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
            }
        }

        if ($ajax) {
            if ($rs->isAuthorized(5010)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/gestion_depense', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_depense_new($ajax = FALSE) {
        $rs = new RecordSet();
        $data['typedepense'] = new RecordSet("Select id, libelle from dbs_finance_type_depense where idInstitution = ?", array(element('idInstitution', $this->session->userdata('logdata'))));
        $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
        $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
        if ($ajax) {
            if ($rs->isAuthorized(5010)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_autre_paie()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/gestion_depense_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', $data, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_depense_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_finance_paiement_effectuer_autre_depense where id = ?', $this->input->post('id'));
        $data['depense'] = $res[0];
        $data['typedepense'] = new RecordSet("Select id, libelle from dbs_finance_type_depense where idInstitution = ?", array(element('idInstitution', $this->session->userdata('logdata'))));
        $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
        $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
        if ($ajax) {
            if ($rs->isAuthorized(5010)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_update_depense()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/gestion_depense_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', $data, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_depense_save() {
        $rs = new RecordSet();
        $idAnnee = 0;
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($currentYear) {
            $idAnnee = $currentYear[0]->id;
        }
        $data = array(
            "idAnnee" => $idAnnee,
            "formNo" => $this->input->post("formNo"),
            "idMethode" => $this->input->post("methodePaie"),
            "idComptebank" => $this->input->post("compte"),
            "reference" => $this->input->post("reference"),
            "libelle" => $this->input->post("libelle"),
            "beneficiaire" => $this->input->post("beneficiaire"),
            "dateDepense" => $rs->toDate($this->input->post("datedepense")),
            "montant" => $this->input->post("montant"),
            "idTypedepense" => $this->input->post("type"),
            'idInstitution' => element('idInstitution', $this->session->userdata('logdata'))
        );
        $status = $rs->insert($data, "dbs_finance_paiement_effectuer_autre_depense");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function gestion_depense_update() {
        $rs = new RecordSet();
        $data = array(
            "formNo" => $this->input->post("formNo"),
            "idMethode" => $this->input->post("methodePaie"),
            "idComptebank" => $this->input->post("compte"),
            "reference" => $this->input->post("reference"),
            "libelle" => $this->input->post("libelle"),
            "beneficiaire" => $this->input->post("beneficiaire"),
            "dateDepense" => $rs->toDate($this->input->post("datedepense")),
            "montant" => $this->input->post("montant"),
            "idTypedepense" => $this->input->post("type"),
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_finance_paiement_effectuer_autre_depense");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function gestion_depense_delete() {
        $rs = new RecordSet();
        $data = array("isDeleted" => 1);
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_finance_paiement_effectuer_autre_depense");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function gestion_depense_confirm() {
        $rs = new RecordSet();
        $data = array("isConfirmed" => 1);
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_finance_paiement_effectuer_autre_depense");
        if ($status) {
            $this->load->model('journal_model');
            $this->journal_model->paiement_effectuer_auto_gen($this->input->post("id"));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function gestion_depense_bon_caisse($export = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        $this->load->helpers('functions');

        $res = $rs->sql('Select CONCAT(if(d.id<100000,lpad(d.id,5,"0"),d.id), d.formNo) as numrecu, d.libelle, d.montant, date_format(dateDepense, "%d/%m/%Y") as dateDepense, m.libelle as methode, reference, beneficiaire '
                . 'From dbs_finance_paiement_effectuer_autre_depense d left outer join dbs_finance_methode_paiement m on m.id=d.idMethode '
                . 'Where d.id = ?', $this->input->post('id'));
        $montant = num_to_word($res[0]->montant, $this->lang->line("dictionary")) . ' (' . gl_format_number($res[0]->montant) . ') F CFA';
        $content = '
                <div style="width:100%; border:1px solid #E7E7E7; padding:10px;">
                    <div style="width:95%;">
                            <div style="float:left;height:15px; width:68%;" ><b>' . $this->lang->line('libelle') . ': </b> <div style="margin-left:55px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->libelle . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:30%"><b>' . $this->lang->line('numbon') . ': </b> <div style="margin-left:55px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->numrecu . '</div></div>
                             <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('beneficiaire') . ' : </b><div style="margin-left:100px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->beneficiaire . '</div></div>
                             <div style="float:left;height:15px; width:48%;" ><b>' . $this->lang->line('methodepaie') . ': </b> <div style="margin-left:135px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->methode . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:50%"><b>' . $this->lang->line('reference') . ': </b> <div style="margin-left:80px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->reference . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('montant') . ' : </b><div style="margin-top:-20px; margin-left:70px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $montant . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:10px;"><b>' . $this->lang->line('remarque') . ' : </b><div style="margin-top:-20px; margin-left:85px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                         <div style="margin-top:30px;  height:0px; width:100%; border-bottom:1px dotted #000;" ></div>
                    </div>
                    <div style="width:100%;"><div style="width:100%; text-align:left; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('lebeneficiaire') . '</div><div style="width:100%; text-align:right; margin-top:-50px; margin-bottom:30px; float:right;">' . $this->lang->line('leresponsable') . '</div></div>
                </div>
              ';
        $title = $this->koriss_report->get_rpt_title($this->lang->line("boncaisse"));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . $res[0]->dateDepense);
        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    // paie salaire personnel

    public function payment_effectuer_salaire_personnel($ajax = FALSE) {
        $rs = new RecordSet();
        $data['displaymode'] = 'tabulaire';
        if ($ajax) {
            if ($rs->isAuthorized(5009)) {
                $dd = date("Y-m-1");
                $data['dd'] = date("01/m/Y");
                if ($this->input->post("dd")) {
                    $dd = $rs->toDate($this->input->post("dd"));
                    $data['dd'] = $this->input->post("dd");
                }

                $df = date("Y-m-t");
                $data['df'] = date("t/m/Y");
                if ($this->input->post("df")) {
                    $df = $rs->toDate($this->input->post("df"));
                    $data['df'] = $this->input->post("df");
                }
                $data["dataset"] = $rs->sql("Select pay.id,if(pay.id<100000,lpad(pay.id,6,'0'),pay.id) as numpaie, pay.isConfirmed, CONCAT(nom, ' ', prenom) AS nompren,  tel, Concat(DATE_FORMAT(dateDebut, '%d/%m/%Y'),'-', DATE_FORMAT(dateFin, '%d/%m/%Y')) as periode,
                                            datePaie, pay.montantPayer, pay.idComptebank, idSalaire, reference
                                    from dbs_finance_paiement_effectuer_personnel pay, dbs_rh_personnel emp, dbs_rh_personnel_salaire s
                                    where s.id = pay.idSalaire and datePaie BETWEEN '$dd' AND '$df' AND s.idPersonnel = emp.id AND pay.idInstitution = $this->idInstitution");
                if ($this->input->post("modeaffichage") == 'pdf') {
                    $data['displaymode'] = 'pdf';
                    $this->load->library('koriss_report');
                    $amounttotal = 0;
                    if ($data['dataset']) {
                        foreach ($data['dataset'] as $row) {
                            $amounttotal += $row->montantPayer;
                            //$row->montantPayer = gl_format_number($row->montantPayer);
                        }
                    }
                    $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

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
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "numpaie");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "periode");
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "reference");
                    $fields[5] = array("property" => "style='text-align:left;'", "value" => "datePaie");
                    $fields[6] = array("property" => "style='text-align:right;'", "value" => "montantPayer");

                    $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numpaie'));
                    $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('periodesalaire'));
                    $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('reference'));
                    $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datepaie'));
                    $header[6] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('mntpayer'));

                    $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('listepayment'));
                    $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                    $note = '<div style="width:100%;">
                                <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                            </div>';

                    $this->koriss_report->set_html_header_footer();
                    $this->koriss_report->addContent($rpt_date);
                    $this->koriss_report->addContent($title);
                    $this->koriss_report->addContent($note);
                    $this->koriss_report->addContent($table);
                    $this->koriss_report->addContent($div);
                    $r = $this->koriss_report->generate_pdf();
                    $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/payeffectuer_salaire_personnel_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function payment_effectuer_salaire_personnel_new($ajax = false) {
        $rs = new RecordSet();
        $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
        $data['dataset'] = $rs->sql("Select s.id, CONCAT(nom, ' ', prenom) AS nompren,  tel, montantPayer, montantNet, montantNet - montantPayer as reste,
                                    s.idPersonnel from dbs_rh_personnel_salaire s, dbs_rh_personnel emp
                                    where montantNet > montantPayer and s.isConfirmed = 1 and s.idPersonnel = emp.id  and s.idInstitution = ?", array($this->idInstitution));
        $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(5009)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/payeffectuer_salaire_personnel_new', $data, TRUE)));
            } else {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE)));
            }
        }
    }

    public function payment_effectuer_salaire_personnel_save() {
        $rs = new RecordSet();
        $paiement = json_decode($this->input->post("paiement"));
        $createdby = element('idUser', $this->session->userdata('logdata'));
//        var_dump($paiement);
//        return 0;
        if ($paiement) {
            $data = array(
                "reference" => $this->input->post("reference"),
                "datePaie" => $rs->toDate($this->input->post("datePaie")),
                "idMethode" => $this->input->post("methode"),
                "idComptebank" => $this->input->post("compte"),
                "idInstitution" => $this->idInstitution,
                "createdBy" => $createdby
            );

            $n = sizeof($paiement);
            for ($i = 0; $i < $n; $i++) {
                $data['idSalaire'] = $paiement[$i]->salaire;
                $data['montantPayer'] = $paiement[$i]->montant;
                $idPaie = $rs->insert($data, 'dbs_finance_paiement_effectuer_personnel');
                if ($idPaie) {
                    $rs->query("Update dbs_rh_personnel_salaire set montantPayer = montantPayer + " . $paiement[$i]->montant .
                            " where id =" . $rs->escape($paiement[$i]->salaire));
                    if ($this->input->post('compte') > 0) {
                        $data_ = array(
                            'idComptebank' => $this->input->post('compte'),
                            'reference' => $this->input->post('reference'),
                            'libelle' => 'Versement salaire personel [Salaire : ' . str_pad($paiement[$i]->salaire, 6, '0', STR_PAD_LEFT) . ']',
                            'montantCredit' => $paiement[$i]->montant
                        );
                        $rs->insert($data_, 'dbs_finance_transaction_bank');
                        $rs->query('Update dbs_finance_compte_bank set solde = solde - ? where id = ? ', array($paiement[$i]->montant, $this->input->post('compte')));
                    }
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function payment_effectuer_salaire_personnel_delete() {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post('id')), 'dbs_finance_paiement_effectuer_personnel');
        if ($this->input->post('compte') > 0) {
            $data_ = array(
                'idComptebank' => $this->input->post('compte'),
                'reference' => $this->input->post('reference'),
                'libelle' => 'Suppresstion versement salaire personel [Salaire : ' . str_pad($this->input->post('salaire'), 6, '0', STR_PAD_LEFT) . ']',
                'montantDebit' => $this->input->post('montant')
            );
            $rs->insert($data_, 'dbs_finance_transaction_bank');
            $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($this->input->post('montant'), $this->input->post('compte')));
        }
        $rs->query("Update dbs_rh_personnel_salaire set montantPayer = montantPayer - " . $this->input->post('montant') .
                " where id =" . $rs->escape($this->input->post('salaire')));

        print json_encode(array("status" => "success"));
    }

    // paie salaire vacataire

    public function payment_effectuer_salaire_vacataire($ajax = FALSE) {
        $rs = new RecordSet();
        $data['displaymode'] = 'tabulaire';
        if ($ajax) {
            if ($rs->isAuthorized(5008)) {
                $dd = date("Y-m-1");
                $data['dd'] = date("01/m/Y");
                if ($this->input->post("dd")) {
                    $dd = $rs->toDate($this->input->post("dd"));
                    $data['dd'] = $this->input->post("dd");
                }

                $df = date("Y-m-t");
                $data['df'] = date("t/m/Y");
                if ($this->input->post("df")) {
                    $df = $rs->toDate($this->input->post("df"));
                    $data['df'] = $this->input->post("df");
                }
                $data["dataset"] = $rs->sql("Select pay.id, if(pay.id<100000,lpad(pay.id,6,'0'),pay.id) as numpaie, pay.isConfirmed, CONCAT(nom, ' ', prenom) AS nompren,  tel, Concat(DATE_FORMAT(dateDebut, '%d/%m/%Y'),'-', DATE_FORMAT(dateFin, '%d/%m/%Y')) as periode,
                                                        datePaie, pay.montantPayer, pay.idComptebank, idSalaire, reference
                                                from dbs_finance_paiement_effectuer_vacataire pay, dbs_enseignant ens, dbs_enseignant_salaire s
                                                where s.id = pay.idSalaire and datePaie BETWEEN '$dd' AND '$df' AND s.idEnseignant = ens.id AND pay.idInstitution = $this->idInstitution");
                if ($this->input->post("modeaffichage") == 'pdf') {
                    $data['displaymode'] = 'pdf';
                    $this->load->library('koriss_report');
                    $amounttotal = 0;
                    if ($data['dataset']) {
                        foreach ($data['dataset'] as $row) {
                            $amounttotal += $row->montantPayer;
                            //$row->montantPayer = gl_format_number($row->montantPayer);
                        }
                    }
                    $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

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
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "numpaie");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "periode");
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "reference");
                    $fields[5] = array("property" => "style='text-align:left;'", "value" => "datePaie");
                    $fields[6] = array("property" => "style='text-align:right;'", "value" => "montantPayer");

                    $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numpaie'));
                    $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('periodesalaire'));
                    $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('reference'));
                    $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datepaie'));
                    $header[6] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('mntpayer'));

                    $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('listepayment'));
                    $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                    $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

                    $this->koriss_report->set_html_header_footer();
                    $this->koriss_report->addContent($rpt_date);
                    $this->koriss_report->addContent($title);
                    $this->koriss_report->addContent($note);
                    $this->koriss_report->addContent($table);
                    $this->koriss_report->addContent($div);
                    $r = $this->koriss_report->generate_pdf();
                    $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/payeffectuer_salaire_vacataire_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function payment_effectuer_salaire_vacataire_new($ajax = false) {
        $rs = new RecordSet();
        $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
        $data['dataset'] = $rs->sql("Select s.id, CONCAT(nom, ' ', prenom) AS nompren,  tel, montantPayer, montantNet, montantNet - montantPayer as reste,
                                    s.idEnseignant from dbs_enseignant_salaire s, dbs_enseignant ens
                                    where montantNet > montantPayer and s.isConfirmed = 1 and s.idEnseignant = ens.id  and s.idInstitution = ?", array($this->idInstitution));
        $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(5008)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/payeffectuer_salaire_vacataire_new', $data, TRUE)));
            } else {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE)));
            }
        }
    }

    public function payment_effectuer_salaire_vacataire_save() {
        $rs = new RecordSet();
        $paiement = json_decode($this->input->post("paiement"));
        $createdby = element('idUser', $this->session->userdata('logdata'));
//        var_dump($paiement);
//        return 0;
        if ($paiement) {
            $data = array(
                "reference" => $this->input->post("reference"),
                "datePaie" => $rs->toDate($this->input->post("datePaie")),
                "idMethode" => $this->input->post("methode"),
                "idComptebank" => $this->input->post("compte"),
                "idInstitution" => $this->idInstitution,
                "createdBy" => $createdby
            );

            $n = sizeof($paiement);
            for ($i = 0; $i < $n; $i++) {
                $data['idSalaire'] = $paiement[$i]->salaire;
                $data['montantPayer'] = $paiement[$i]->montant;
                $idPaie = $rs->insert($data, 'dbs_finance_paiement_effectuer_vacataire');
                if ($idPaie) {
                    $rs->query("Update dbs_enseignant_salaire set montantPayer = montantPayer + " . $paiement[$i]->montant .
                            " where id =" . $rs->escape($paiement[$i]->salaire));
                    if ($this->input->post('compte') > 0) {
                        $data_ = array(
                            'idComptebank' => $this->input->post('compte'),
                            'reference' => $this->input->post('reference'),
                            'libelle' => 'Versement salaire vacataire [Salaire : ' . str_pad($paiement[$i]->salaire, 6, '0', STR_PAD_LEFT) . ']',
                            'montantCredit' => $paiement[$i]->montant
                        );
                        $rs->insert($data_, 'dbs_finance_transaction_bank');
                        $rs->query('Update dbs_finance_compte_bank set solde = solde - ? where id = ? ', array($paiement[$i]->montant, $this->input->post('compte')));
                    }
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function payment_effectuer_salaire_vacataire_delete() {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post('id')), 'dbs_finance_paiement_effectuer_vacataire');
        if ($this->input->post('compte') > 0) {
            $data_ = array(
                'idComptebank' => $this->input->post('compte'),
                'reference' => $this->input->post('reference'),
                'libelle' => 'Suppresstion versement salaire personel [Salaire : ' . str_pad($this->input->post('salaire'), 6, '0', STR_PAD_LEFT) . ']',
                'montantDebit' => $this->input->post('montant')
            );
            $rs->insert($data_, 'dbs_finance_transaction_bank');
            $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($this->input->post('montant'), $this->input->post('compte')));
        }
        $rs->query("Update dbs_enseignant_salaire set montantPayer = montantPayer - " . $this->input->post('montant') .
                " where id =" . $rs->escape($this->input->post('salaire')));

        print json_encode(array("status" => "success"));
    }

    // generalite

    public function etudiant_get_list() {
        $rs = new RecordSet();
        if ($this->input->post("matricule") == '') {
            $year = ($this->input->post("annee") == 'cancel') ? 0 : $this->input->post("annee");
            $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, solde
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $year)
            );
        } else {
            $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, solde
                  FROM dbs_etudiant e
                  WHERE e.idInstitution = $this->idInstitution AND matricule = ? 
                ", $this->input->post("matricule")
            );
        }
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    // Remise / subvention

    public function remise_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();
        $data['displaymode'] = 'tabulaire';
        $sql = "Select id, status, datedebut, datefin,  description "
                . "From dbs_annee_scholaire "
                . "Where  idInstitution =  $this->idInstitution "
                . "Order by status, datedebut";
        $data["rsAnnee"] = new RecordSet($sql);
        $data["dataset"] = FALSE;
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['annee'] = $this->input->post("annee");
        $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($rs->isAuthorized(5021)) {
                    if ($this->input->post("search") > 0) {
                        $para = array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
                        $and = '';
                        if ($this->input->post("etudiant") > 0) {
                            $para[] = $this->input->post("etudiant");
                            $and .= ' and r.idEtudiant = ? ';
                        }
                        $data["dataset"] = $rs->sql("SELECT r.*, date_format(dateRemise, '%d/%m/%Y') as dateRemise, CONCAT(matricule, ' | ', nom,' ', prenom) AS etudiant, email as email, tel
                                                    FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_remise r
                                                    WHERE r.isDeleted = 0 and r.idEtudiant =e.id and r.idFiliere = ins.idFiliere and r.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution and r.idAnnee = ? and r.idFiliere = ? and r.idNiveau = ? order by id desc
                                                  " . $and, $para
                        );
                        if ($this->input->post("viewmode") == 'pdf') {
                            $this->load->library('koriss_report');
                            $data['displaymode'] = 'pdf';
                            $amounttotal = 0;
                            if ($data['dataset']) {
                                foreach ($data['dataset'] as $row) {
                                    $amounttotal += $row->montant;
                                }
                            }
                            $note = '<div style="width:100%;">
                                <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                            </div>';
                            $amounttotal = gl_format_number($amounttotal);
                            $div = '<div style="width:50%; float:right; margin-top:10px;">
                                    <table style="width:100%;">
                                         <tr>
                                             <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                                             <td class="ar">' . $amounttotal . '</td>
                                         </tr>
                                    </table>
                                </div>
                                <div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div></div>
                             ';
                            $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                            $fields[1] = array("property" => "style='text-align:left;'", "value" => "numremise");
                            $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateRemise");
                            $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                            $fields[4] = array("property" => "style='text-align:left;'", "value" => "description");
                            $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

                            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numRemise'));
                            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('date'));
                            $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('etudiant'));
                            $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('description'));
                            $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montant'));

                            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                            $title = $this->koriss_report->get_rpt_title($this->lang->line('remiseetudiant'));
                            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                            $note = '<div style="width:100%;">
                                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                                </div>';

                            $this->koriss_report->set_html_header_footer();
                            $this->koriss_report->addContent($rpt_date);
                            $this->koriss_report->addContent($title);
                            $this->koriss_report->addContent($note);
                            $this->koriss_report->addContent($table);
                            $this->koriss_report->addContent($div);
                            $r = $this->koriss_report->generate_pdf();
                            $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
                        }
                    }
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/remise_etudiant', $data, TRUE)));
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

    public function remise_etudiant_affectation($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/remise_etudiant_affectation', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $data["status"] = "current_year";
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
        }
    }

    public function remise_etudiant_affectation_save() {
        $rs = new RecordSet();
        $etudiant = $this->input->post('etudiant');
        $montant = $rs->toNumeric($this->input->post('montant'));
        $n = sizeof($etudiant);
        $data = array(
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'dateRemise' => $rs->toDate($this->input->post('date')),
            'description' => $this->input->post('description'),
            'montant' => $montant,
            'createdBy' => element('idUser', $this->session->userdata('logdata'))
        );
        for ($i = 0; $i < $n; $i++) {
            $data['idEtudiant'] = $etudiant[$i];
            $res = $rs->insert($data, 'dbs_finance_etudiant_remise');
            $para = array($montant, $montant, $montant, $etudiant[$i], $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalRemise = totalRemise + ?, solde = solde - ?, netapayer = netapayer - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', $para);
            $rs->update(array('numRemise' => $this->format_num_remise($res)), array('id' => $res), 'dbs_finance_etudiant_remise');
        }
        print json_encode(array("status" => "success"));
    }

    public function remise_etudiant_new($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5021)) {
                $currentYear = $this->general->get_scholar_year();
                $data['annee'] = $currentYear[0];
                $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_remise()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/remise_etudiant_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function remise_etudiant_confirm() {
        $rs = new RecordSet();
        $remise = $this->input->post('remise');
        $n = sizeof($remise);
        for ($i = 0; $i < $n; $i++) {
            $rs->update(array('isConfirmed' => 1), array('id' => $remise[$i]), 'dbs_finance_etudiant_remise');
            $this->load->model('journal_model');
            $this->journal_model->remise_auto_gen($remise[$i]);
        }
        print json_encode(array("status" => "success"));
    }

    public function remise_etudiant_save() {
        $rs = new RecordSet();
        $data = array(
            'idEtudiant' => $this->input->post('etudiant'),
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'dateRemise' => $rs->toDate($this->input->post('date')),
            'description' => $this->input->post('description'),
            'montant' => $this->input->post('montant'),
            'createdBy' => element('idUser', $this->session->userdata('logdata'))
        );
        $res = $rs->insert($data, 'dbs_finance_etudiant_remise');
        if ($res) {
            $para = array($this->input->post('montant'), $this->input->post('montant'),  $this->input->post('montant'), $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalRemise = totalRemise + ?, solde = solde - ?, netapayer = netapayer - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', $para);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function remise_etudiant_delete() {
        $rs = new RecordSet();
        $data = array(
            'updatedOn' => date('Y-m-d'),
            'updatedBy' => element('idUser', $this->session->userdata('logdata')),
            'isDeleted' => 1
        );
        $res = $rs->update($data, array('id' => $this->input->post('remise')), 'dbs_finance_etudiant_remise');
        if ($res) {
            $para = array($this->input->post('montant'), $this->input->post('montant'), $this->input->post('montant'), $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalRemise = totalRemise - ?, solde = solde + ?, netapayer =  netapayer + ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', $para);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    // Autre charge etudiant

    public function charge_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();
        $data['dd'] = date('01/m/Y');
        $data['df'] = date('t/m/Y');
        $data['displaymode'] = 'tabulaire';
        $data["dataset"] = FALSE;
        $data["rstype"] = new RecordSet("Select * From dbs_finance_etudiant_charge_type");
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['type'] = $this->input->post("type");
        $data['annee'] = $this->input->post("annee");
        $sql = "Select id, status, datedebut, datefin,  description "
                . "From dbs_annee_scholaire "
                . "Where  idInstitution =  $this->idInstitution "
                . "Order by status, datedebut";
        $data["rsAnnee"] = new RecordSet($sql);
        $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                $para = array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee"));
                $and = '';
                if ($rs->isAuthorized(5007)) {
                    if ($this->input->post("search") > 0) {
                        if ($this->input->post("type") > 0) {
                            $para[] = $this->input->post("type");
                            $and .= ' and c.idType = ? ';
                        }
                        if ($this->input->post("etudiant") > 0) {
                            $para[] = $this->input->post("etudiant");
                            $and .= ' and c.idEtudiant = ? ';
                        }
                        $data["dataset"] = $rs->sql("SELECT c.*, date_format(dateCharge, '%d/%m/%Y') as dateCharge, CONCAT(matricule,' | ', nom,' ', prenom) AS etudiant, email as email, tel, t.libelle as type
                                                    FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t
                                                    WHERE c.isDeleted = 0 and t.id = c.idType and c.idEtudiant =e.id and c.idFiliere = ins.idFiliere and c.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant AND 
                                                    e.idInstitution = $this->idInstitution and ins.idFiliere = ? and ins.idNiveau = ? and ins.idAnnee = ? $and
                                                    Order by id desc", $para);
                        if ($this->input->post("viewmode") == 'pdf') {
                            $this->load->library('koriss_report');
                            $data['displaymode'] = 'pdf';
                            $amounttotal = 0;
                            if ($data['dataset']) {
                                foreach ($data['dataset'] as $row) {
                                    $amounttotal += $row->montant;
                                }
                            }
                            $note = '<div style="width:100%;">
                                <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                            </div>';
                            $amounttotal = gl_format_number($amounttotal);
                            $div = '<div style="width:50%; float:right; margin-top:10px;">
                                    <table style="width:100%;">
                                         <tr>
                                             <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                                             <td class="ar">' . $amounttotal . '</td>
                                         </tr>
                                    </table>
                                </div>
                                <div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div></div>
                             ';
                            $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                            $fields[1] = array("property" => "style='text-align:left;'", "value" => "numCharge");
                            $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateCharge");
                            $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                            $fields[4] = array("property" => "style='text-align:left;'", "value" => "type");
                            $fields[5] = array("property" => "style='text-align:left;'", "value" => "remarque");
                            $fields[6] = array("property" => "style='text-align:right;'", "value" => "montant");

                            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('date'));
                            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numcharge'));
                            $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('etudiant'));
                            $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('typecharge'));
                            $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));
                            $header[6] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montant'));

                            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                            $title = $this->koriss_report->get_rpt_title($this->lang->line('autrechargeetudiant'));
                            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                            $note = '<div style="width:100%;">
                                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                                </div>';

                            $this->koriss_report->set_html_header_footer();
                            $this->koriss_report->addContent($rpt_date);
                            $this->koriss_report->addContent($title);
                            $this->koriss_report->addContent($note);
                            $this->koriss_report->addContent($table);
                            $this->koriss_report->addContent($div);
                            $r = $this->koriss_report->generate_pdf();
                            $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
                        }
                    }
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/charge_etudiant', $data, TRUE)));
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

    public function charge_etudiant_affectation($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data["rstype"] = new RecordSet("Select * From dbs_finance_etudiant_charge_type");
        $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/charge_etudiant_affectation', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $data["status"] = "current_year";
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
        }
    }

    public function charge_etudiant_affectation_save() {
        $rs = new RecordSet();
        $etudiant = $this->input->post('etudiant');
        $montant = $rs->toNumeric($this->input->post('montant'));
        $n = sizeof($etudiant);
        $data = array(
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'idType' => $this->input->post('type'),
            'dateCharge' => $rs->toDate($this->input->post('date')),
            'remarque' => $this->input->post('remarque'),
            'montant' => $montant,
            'createdBy' => element('idUser', $this->session->userdata('logdata'))
        );
        for ($i = 0; $i < $n; $i++) {
            $data['idEtudiant'] = $etudiant[$i];
            $res = $rs->insert($data, 'dbs_finance_etudiant_charge');
            $rs->update(array('numCharge' => $this->format_num_charge($res)), array('id' => $res), 'dbs_finance_etudiant_charge');
            $para = array($montant, $montant, $montant, $etudiant[$i], $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalCharge = totalCharge + ?, solde = solde + ?, netapayer = netapayer+? where idEtudiant = ? and idAnnee = ? and idFiliere = ?', $para);
        }
        print json_encode(array("status" => "success"));
    }

    public function charge_etudiant_confirm() {
        $rs = new RecordSet();
        $charge = $this->input->post('charge');
        $n = sizeof($charge);
        for ($i = 0; $i < $n; $i++) {
            $rs->update(array('isConfirmed' => 1), array('id' => $charge[$i]), 'dbs_finance_etudiant_charge');
            $this->load->model('journal_model');
            $this->journal_model->charge_auto_gen($charge[$i]);
        }
        print json_encode(array("status" => "success"));
    }

    public function charge_etudiant_new($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5007)) {
                $currentYear = $this->general->get_scholar_year();
                $data['annee'] = $currentYear[0];
                $data["rstype"] = new RecordSet("Select * From dbs_finance_etudiant_charge_type");
                $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_charge()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/charge_etudiant_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function charge_etudiant_save() {
        $rs = new RecordSet();
        $montant = $rs->toNumeric($this->input->post('montant'));
        $data = array(
            'idEtudiant' => $this->input->post('etudiant'),
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'idType' => $this->input->post('type'),
            'dateCharge' => $rs->toDate($this->input->post('date')),
            'remarque' => $this->input->post('remarque'),
            'montant' => $montant,
            'createdBy' => element('idUser', $this->session->userdata('logdata'))
        );
        $res = $rs->insert($data, 'dbs_finance_etudiant_charge');
        if ($res) {
            $rs->update(array('numCharge' => $this->format_num_charge($res)), array('id' => $res), 'dbs_finance_etudiant_charge');
            $para = array($montant, $montant, $montant,$this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalCharge = totalCharge + ?, solde = solde + ?, netapayer = netapayer + ? where idEtudiant = ? and idAnnee = ? and idFiliere = ?', $para);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function charge_etudiant_delete() {
        $rs = new RecordSet();
        if ($rs->isAuthorized(5026)) {
            $data = array(
                'updatedOn' => date('Y-m-d'),
                'updatedBy' => element('idUser', $this->session->userdata('logdata')),
                'isDeleted' => 1
            );
            $res = $rs->update($data, array('id' => $this->input->post('charge')), 'dbs_finance_etudiant_charge');
            if ($res) {
                $para = array($this->input->post('montant'), $this->input->post('montant'), $this->input->post('montant'),
                    $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
                $rs->query('Update dbs_inscription set totalCharge = totalCharge - ?, solde = solde - ?, netapayer = netapayer - ? '
                        . 'where idEtudiant = ? and idAnnee = ? and idFiliere = ?', $para);
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "notauthorize", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    // versement etudiant

    public function versement_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();
        $createdBy = element('idUser', $this->session->userdata('logdata'));
        $data['displaymode'] = 'tabulaire';
        $data["dataset"] = FALSE;
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['df'] = date('t/m/Y');
        $data['dd'] = date('01/m/Y');
        if ($this->input->post("dd")) {
            $data['dd'] = $this->input->post("dd");
        }
        if ($this->input->post("df")) {
            $data['df'] = $this->input->post("df");
        }
        $data['remarque'] = $this->input->post("remarque");
        $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($rs->isAuthorized(5001)) {
                    if ($this->input->post("search") > 0) {
                        $and = '';
                        $para = array('%' . $this->input->post("remarque") . '%', $rs->toDate($this->input->post("dd")), $rs->toDate($this->input->post("df")), $currentYear[0]->id);
                        if ($this->input->post("filiere") > 0) {
                            $para[] = $this->input->post("filiere");
                            $and .= ' and v.idFiliere = ? ';
                        }
                        if ($this->input->post("niveau") > 0) {
                            $para[] = $this->input->post("niveau");
                            $and .= ' and v.idNiveau = ? ';
                        }
                        $data["dataset"] = FALSE;
                        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('user') . ' : </b> ' . element('username', $this->session->userdata('logdata')) . '</div>
                            </div>';
                        if ($this->input->post("option") == 'grouper') {
                            $data['displaymode'] = 'pdf';
                            $data["dataset"] = $rs->sql("SELECT f.code as filiere, n.description as niveau, sum(v.montant) as montant
                                                        FROM dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n
                                                        Where v.isDeleted = 0 and v.idFiliere=f.id and v.idNiveau=n.id AND v.remarque like ? and dateVersement between ? and ? and v.idAnnee = ? and v.createdBy = $createdBy
                                                        $and  Group by v.idFiliere, v.idNiveau order by f.description, n.description", $para);
                        } else {
                            $data["dataset"] = $rs->sql("SELECT v.*, numVersement, CONCAT(matricule, ' | ', nom,' ', prenom) AS etudiant, email as email, tel
                                                        FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_versement v
                                                        WHERE v.isDeleted = 0 and v.idEtudiant =e.id and v.idFiliere = ins.idFiliere and v.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution and v.remarque like ? and dateVersement between ? and ? and ins.idAnnee = ? and v.createdBy = $createdBy
                                                        $and order by v.id desc", $para);
                        }

                        if ($this->input->post("displaymode") == 'pdf' || $this->input->post("option") == 'grouper') {
                            $this->load->library('koriss_report');
                            $data['displaymode'] = 'pdf';
                            $amounttotal = 0;
                            $table = '';



                            $note = '<div style="width:100%;">
                                <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                            </div>';
                            if ($this->input->post("option") == 'grouper') {
                                $table = '<table><thead><tr><th class="ac">#</th><th class="al">' . $this->lang->line('libelle') . '</th><th class="ar">' . $this->lang->line('montant') . '</th></tr></thead><tbody>';
                                $total = 0;
                                $filiere = '';
                                $i = 1;
                                $firsttime = TRUE;
                                $total_gen = 0;
                                if ($data["dataset"]) {
                                    foreach ($data["dataset"] as $row) {
                                        if ($filiere !== $row->filiere) {
                                            if ($firsttime) {
                                                $firsttime = FALSE;
                                            } else {
                                                $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('total') . '</b></td><td class="ar"><b>' . $total . '</b></td></tr>';
                                            }
                                            $table .= '<tr><td class="ac">' . ($i++) . '</td><td colspan="2" class="al"><b>' . $row->filiere . '</b></td></tr>';
                                            $filiere = $row->filiere;
                                        }
                                        $table .= '<tr><td class="ar" colspan="2">' . $row->niveau . '</td><td class="ar">' . $row->montant . '</td></tr>';
                                        $total += $row->montant;
                                        $total_gen += $row->montant;
                                    }
                                    $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('total') . '</b></td><td class="ar"><b>' . $total . '</b></td></tr><tr><td colspan="3"></td></tr>';
                                }
                                $table .= '<tr><td class="ar" colspan="2"><b>' . $this->lang->line('totalversement') . '</b></td><td class="ar"><b>' . $total_gen . '</b></td></tr></tbody></table>';
                            } else {
                                if ($data['dataset']) {
                                    foreach ($data['dataset'] as $row) {
                                        $amounttotal += $row->montant;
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
                                <div style="width:100%;"><div style="width:100%; text-align:left; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div><div style="width:100%; text-align:right; margin-top:-50px; margin-bottom:30px; float:right;">' . $this->lang->line('lalecaisse') . '</div></div>
                             ';
                                $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                                $fields[1] = array("property" => "style='text-align:left;'", "value" => "numVersement");
                                $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateVersement");
                                $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                                $fields[4] = array("property" => "style='text-align:left;'", "value" => "remarque");
                                $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

                                $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                                $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numversement'));
                                $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('date'));
                                $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('etudiant'));
                                $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));
                                $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montantverser'));
                                $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
                            }
                            $title = $this->koriss_report->get_rpt_title($this->lang->line('recettedu') . $this->input->post("dd") . $this->lang->line('au') . $this->input->post("df"));
                            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                            $note = '<div style="width:100%;">
                                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                                </div>';

                            $this->koriss_report->set_html_header_footer();
                            $this->koriss_report->addContent($rpt_date);
                            $this->koriss_report->addContent($title);
                            $this->koriss_report->addContent($top_div . $note);
                            $this->koriss_report->addContent($table);
                            $this->koriss_report->addContent($div);
                            $r = $this->koriss_report->generate_pdf();
                            $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
                        }
                    } else {
                        $data["dataset"] = $rs->sql("SELECT v.*, numVersement, CONCAT(matricule,' | ',nom,' ', prenom) AS etudiant, email as email, tel
                                                    FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_versement v
                                                    WHERE v.isDeleted = 0 and v.idEtudiant =e.id and v.idFiliere = ins.idFiliere and v.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution AND ins.idAnnee = ? and   v.createdBy = $createdBy order by id desc limit 0,5
                                                    ", array($currentYear[0]->id)
                        );
                    }
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/versement_etudiant', $data, TRUE)));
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

    public function versement_etudiant_confirm() {
        $rs = new RecordSet();
        $versement = $this->input->post('versement');
        $n = sizeof($versement);
        for ($i = 0; $i < $n; $i++) {
            $rs->update(array('isConfirmed' => 1), array('id' => $versement[$i]), 'dbs_finance_etudiant_versement');
            $this->load->model('journal_model');
            $this->journal_model->versement_auto_gen($versement[$i]);
        }
        print json_encode(array("status" => "success"));
    }

    public function versement_etudiant_new($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5001)) {
                $currentYear = $this->general->get_scholar_year();
                $data['annee'] = $currentYear[0];
                $data["rsniveau"] = new RecordSet("Select id, description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
                $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
                $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_versement()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/versement_etudiant_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function versement_etudiant_save() {
        $rs = new RecordSet();
        $data = array(
            'idEtudiant' => $this->input->post('etudiant'),
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'idComptebank' => $this->input->post('compte'),
            'idMethode' => $this->input->post('methodepaie'),
            'dateVersement' => $rs->toDate($this->input->post('date')),
            'remarque' => $this->input->post('remarque'),
            'reference' => $this->input->post('reference'),
            'montant' => $this->input->post('montant'),
            'createdBy' => element('idUser', $this->session->userdata('logdata'))
        );
        $res = $rs->insert($data, 'dbs_finance_etudiant_versement');
        if ($res) {
            $rs->update(array('numVersement' => $this->format_num_versement($this->input->post('formNo'), $res)), array('id' => $res), 'dbs_finance_etudiant_versement');
            if ($this->input->post('compte') > 0) {
                $data = array(
                    'idComptebank' => $this->input->post('compte'),
                    'reference' => $this->input->post('reference'),
                    'libelle' => 'Versement etudiant N°: ' . str_pad($res, 6, '0', STR_PAD_LEFT),
                    'montantDebit' => $this->input->post('montant')
                );
                $rs->insert($data, 'dbs_finance_transaction_bank');
                $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($this->input->post('montant'), $this->input->post('compte')));
            }
            $para = array($this->input->post('montant'), $this->input->post('montant'), $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalVersement = totalVersement + ?, solde = solde - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ?', $para);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function versement_etudiant_delete() {
        $rs = new RecordSet();
        $ver = $rs->sql('Select * from dbs_finance_etudiant_versement where id = ?', $this->input->post('versement'));
        if ($rs->isAuthorized(5011) && $ver) {
            $user = element('idUser', $this->session->userdata('logdata'));
            $res = $rs->update(array('updatedOn'=>date('Y-m-d'), 'updatedBy'=>$user, 'isDeleted'=>1), array('id' => $this->input->post('versement')), 'dbs_finance_etudiant_versement');
            if ($res) {
                $para = array($this->input->post('montant'), $this->input->post('montant'), $this->input->post('etudiant'), $ver[0]->idFiliere, $ver[0]->idAnnee);
                $rs->query('Update dbs_inscription set totalVersement = totalVersement - ?, solde = solde + ? where idEtudiant = ? and idFiliere = ? and idAnnee = ? ', $para);
                if ($this->input->post('compte') > 0) {
                    $data = array(
                        'idComptebank' => $this->input->post('compte'),
                        'reference' => $this->input->post('reference'),
                        'libelle' => 'Annulation du versement etudiant N°: ' . $ver[0]->numVersement,
                        'montantCredit' => $this->input->post('montant')
                    );
                    $rs->insert($data, 'dbs_finance_transaction_bank');
                    $rs->query('Update dbs_finance_compte_bank set solde = solde - ? where id = ? ', array($this->input->post('montant'), $this->input->post('compte')));
                }
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "notauthorize", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function versement_etudiant_recu() {
        $rs = new RecordSet();
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        
        $this->load->library('ciqrcode');
        $qr_params['level'] = 'H';
        $qr_params['size'] = 10;
        
        $qr_params['savename'] = 'dbfiles/qr_code/qr_code_'.element('idUser', $this->session->userdata('logdata')).'.png';
        
                     
        // $title_annee = ' <div style="width:100%; text-align:center; margin-top:0px;">- ' . $this->lang->line('anneescholaire') . ' :  2002 -2000' . $annee_txt . ' - </div>';

        $res = $rs->sql("SELECT v.*, matricule, CONCAT(nom,' ', prenom) AS nompren, f.description as filiere, u.nomPren as user, n.description as niveau, solde, montant 
                                                    FROM dbs_etudiant e, dbs_inscription i, dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n, dbs_sys_user u
                                                    WHERE v.isDeleted = 0 and i.idEtudiant=v.idEtudiant and i.idFiliere=v.idFiliere and i.idNiveau=v.idNiveau and v.idEtudiant =e.id and u.id=v.createdBy and v.idFiliere = f.id and v.idNiveau=n.id and v.id = ?
                                                    ", array($this->input->post('versement'))
        );

        $montant = num_to_word($res[0]->montant, $this->lang->line("dictionary")) . ' (' . gl_format_number($res[0]->montant) . ')';
        
        $qr_params['data'] = 'Date impression : '.date('d/m/Y H:i:s').'Recu numero : '.$res[0]->numVersement.' | Etudiant' .$res[0]->matricule . ' - '. $res[0]->nompren.': '. ' | Filiere : ' .$res[0]->filiere.'- '.$res[0]->niveau. ' | Montant : '.(number_format($res[0]->montant, 0));
        $qr_path = $this->ciqrcode->generate($qr_params);
         


        $content = '
                <div style="width:100%; border:5px double #7F7F7F; padding:10px;">
                    <div style="width:95%;">
                            <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('matricule') . ' : </b><div style="margin-left:80px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->matricule . '</div></div>
                            <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('nompren') . ' : </b><div style="margin-top:-20px; margin-left:121px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->nompren . '</div></div>
                            <div style="float:left;height:15px; width:68%;" ><b>' . $this->lang->line('filiere') . '</b><div style="margin-top:-20px; margin-left:50px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $res[0]->filiere . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:30%"><b>' . $this->lang->line('niveau') . '</b><div style="margin-top:-20px; margin-left:60px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $res[0]->niveau . '</div></div>
                            <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:10px;"><b>' . $this->lang->line('montantverser') . ' : </b><div style="margin-top:-20px; margin-left:122px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $montant . '</div></div>
                                    <div style="float:left;height:15px; width:51%;" ><b>' . $this->lang->line('soldeactuelle') . '</b><div style="margin-top:-20px; margin-left:110px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $res[0]->solde . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:48%"><b>' . $this->lang->line('datetirage') . '</b><div style="margin-top:-20px; margin-left:90px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . date('d/m/Y') . '</div></div>
                    </div>
                    <div style = " width:95%; margin-top:20px; text-align:left; margin-bottom:70px;">
                        <div style="width:100%; padding:5px; margin-top:15px;">
                             <img style="width:110px; heigh:110px;" src="'.$qr_path.'" />
                            <div style="float:left; margin-top:-110px;">
                                <div style="text-align:right;"><b><u>Le responsable</u></b></div>
                                <div style="text-align:right; margin-top:60px;">' . $res[0]->user . ' </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
              ';

        $title = $this->koriss_report->get_rpt_title($this->lang->line("versementnum") . $res[0]->numVersement);
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . gl_format_date($res[0]->dateVersement));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    // Autre paiement recu

    public function autre_paiement_recu($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();
        $data["dataset"] = FALSE;
        $data['rstypepaie'] = new RecordSet("Select id, libelle  from dbs_finance_type_paiement where idInstitution =" . $this->idInstitution);
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($rs->isAuthorized(5002)) {
                    if ($this->input->post("search") > 0) {
                        $and = '';
                        $para = array($rs->toDate($this->input->post("dd")), $rs->toDate($this->input->post("df")), '%' . $this->input->post("payeur") . '%', '%' . $this->input->post("description") . '%');
                        if ($this->input->post("typepaie") > 0) {
                            $para[] = $this->input->post("typepaie");
                            $and = ' and idType = ? ';
                        }
                        $data["dataset"] = $rs->sql("SELECT p.*, Concat(if(p.id<100000,lpad(p.id, 6,'0'),p.id),formNo) as numpaie 
                                                    FROM dbs_finance_paiement_recu_autre p WHERE datePaie between ? and ? and payeur like ? and description like ? and idInstitution = $this->idInstitution " . $and, $para);
                    } else {
                        $data["dataset"] = $rs->sql("SELECT p.*, Concat(if(p.id<100000,lpad(p.id, 6,'0'),p.id),formNo) as numpaie 
                                                    FROM dbs_finance_paiement_recu_autre p WHERE idInstitution = $this->idInstitution order by id desc limit 0,5");
                    }
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/autre_paiement_recu', $data, TRUE)));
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

    public function autre_paiement_recu_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5002)) {
                $data['rstypepaie'] = new RecordSet("Select id, libelle  from dbs_finance_type_paiement where idInstitution =" . $this->idInstitution);
                $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
                $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_autre_paiement()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/autre_paiement_recu_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function autre_paiement_recu_confirm() {
        $rs = new RecordSet();
        $apr = $this->input->post('apr');
        $n = sizeof($apr);
        for ($i = 0; $i < $n; $i++) {
            $rs->update(array('isConfirmed' => 1), array('id' => $apr[$i]), 'dbs_finance_paiement_recu_autre');
            $this->load->model('journal_model');
            $this->journal_model->paiement_recu_auto_gen($apr[$i]);
        }
        print json_encode(array("status" => "success"));
    }

    public function autre_paiement_recu_save() {
        $rs = new RecordSet();
        $idAnnee = 0;
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($currentYear) {
            $idAnnee = $currentYear[0]->id;
        }
        $data = array(
            'idAnnee' => $idAnnee,
            'idType' => $this->input->post('idType'),
            'payeur' => $this->input->post('payeur'),
            'description' => $this->input->post('description'),
            'idMethode' => $this->input->post('methodepaie'),
            'idComptebank' => $this->input->post('compte'),
            'datePaie' => $rs->toDate($this->input->post('date')),
            'reference' => $this->input->post('reference'),
            'montant' => $this->input->post('montant'),
            'formNo' => $this->input->post('formNo'),
            'createdBy' => element('idUser', $this->session->userdata('logdata')),
            'idInstitution' => $this->idInstitution
        );
        $res = $rs->insert($data, 'dbs_finance_paiement_recu_autre');
        if ($res) {
            if ($this->input->post('compte') > 0) {
                $data = array(
                    'idComptebank' => $this->input->post('compte'),
                    'reference' => $this->input->post('reference'),
                    'libelle' => 'Autre paiement recu N°: ' . str_pad($res, 6, '0', STR_PAD_LEFT),
                    'montantDebit' => $this->input->post('montant')
                );
                $rs->insert($data, 'dbs_finance_transaction_bank');
                $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($this->input->post('montant'), $this->input->post('compte')));
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function autre_paiement_recu_delete() {
        $rs = new RecordSet();
        $res = $rs->delete(array('id' => $this->input->post('paiement')), 'dbs_finance_paiement_recu_autre');
        if ($res) {
            if ($this->input->post('compte') > 0) {
                $data = array(
                    'idComptebank' => $this->input->post('compte'),
                    'reference' => $this->input->post('reference'),
                    'libelle' => 'Annulation du paiement recu  N°: ' . str_pad($this->input->post('paiement'), 6, '0', STR_PAD_LEFT),
                    'montantCredit' => $this->input->post('montant')
                );
                $rs->insert($data, 'dbs_finance_transaction_bank');
                $rs->query('Update dbs_finance_compte_bank set solde = solde - ? where id = ? ', array($this->input->post('montant'), $this->input->post('compte')));
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function autre_paiement_recu_recu() {
        $rs = new RecordSet();
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        // $title_annee = ' <div style="width:100%; text-align:center; margin-top:0px;">- ' . $this->lang->line('anneescholaire') . ' :  2002 -2000' . $annee_txt . ' - </div>';

        $res = $rs->sql("SELECT p.*, Concat(if(p.id<100000,lpad(p.id, 6,'0'),p.id),formNo) as numpaie, m.libelle as methode, u.nomPren as user 
                                                    FROM (dbs_finance_paiement_recu_autre p, dbs_sys_user u) 
                                                         left outer join dbs_finance_methode_paiement m on m.id = p.idMethode WHERE u.id=p.createdBy and P.id = ? ", $this->input->post('paiement'));
        $montant = num_to_word($res[0]->montant, $this->lang->line("dictionary")) . ' (' . gl_format_number($res[0]->montant) . ')';
        $content = '
                <div style="width:100%; border:5px double #7F7F7F; padding:10px;">
                    <div style="width:95%;">
                         <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('recude') . ' : </b><div style="margin-left:70px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->payeur . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('autirede') . ' : </b><div style="margin-top:-20px; margin-left:85px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->description . '</div></div>
                             <div style="float:left;height:15px; width:48%;" ><b>' . $this->lang->line('methodepaie') . ': </b> <div style="margin-left:135px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->methode . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:50%"><b>' . $this->lang->line('reference') . ': </b> <div style="margin-left:80px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->reference . '</div></div>
                        <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:10px;"><b>' . $this->lang->line('lasommede') . ' : </b><div style="margin-top:-20px; margin-left:105px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $montant . '</div></div>
                    </div>
                    <div style = " width:95%; margin-top:45px; text-align:right; margin-bottom:100px;">
                         <div style="float:right; width:50% text-align:left;"> 
                            <div><b><u>Le caissier(e)</b></u></div>
                            <div style="margin-top:20px;">' . $res[0]->user . '</div>
                         </div>
                         <div style="float:left; widht:50%; text-align:left;"><b><u>Le remettant</b></u></div>
                    </div>
                </div>
              ';

        $title = $this->koriss_report->get_rpt_title($this->lang->line("recupaienum") . $res[0]->numpaie);
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . gl_format_date($res[0]->datePaie));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    //parameter methode paiement

    public function methode_paiement($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5020)) {
                $data["dataset"] = $rs->sql('Select * from dbs_finance_methode_paiement');
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/methode_paie', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function methode_paiement_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5020)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_methode_paie()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/methode_paie_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function methode_paiement_save() {
        $rs = new RecordSet();
        $data = array(
            'libelle' => $this->input->post('libelle'),
        );
        $res = $rs->insert($data, 'dbs_finance_methode_paiement');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    //type charge

    public function type_charge($ajax = FALSE) {
        $idInstitution = $this->idInstitution;
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5003)) {
                $rs = new RecordSet("Select * from dbs_finance_etudiant_charge_type");
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/typecharge_liste', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_charge_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5003)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_type_charge()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/typecharge_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_charge_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5003)) {
                $res = $rs->sql('Select * from dbs_finance_etudiant_charge_type where id = ?', $this->input->post("id"));
                $data['record'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_update_type_charge()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/typecharge_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_charge_save() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_finance_etudiant_charge_type where libelle = ? ", array($this->input->post("libelle")));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle")
            );
            $status = $rs->insert($data, "dbs_finance_etudiant_charge_type");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function type_charge_update() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_finance_etudiant_charge_type where libelle = ?", array($this->input->post("libelle")));
        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("id")
            );
            $status = $rs->update(array("libelle" => $this->input->post("libelle")), $where, "dbs_finance_etudiant_charge_type");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    //compte banque

    public function compte_bank_list($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5016)) {
                $rs = new RecordSet("Select * from dbs_finance_compte_bank where idInstitution = ?", $this->idInstitution);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/compte_bank_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function compte_bank_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5016)) {
                $idInstitution = $this->idInstitution;

                $res = $rs->sql("Select id, bank, compteNumber, dateOuverture, soldeInitiale from dbs_finance_compte_bank where idInstitution = $idInstitution  AND  id = ?", $this->input->post("targetcode"));
                if ($res) {
                    $data["record"] = $res[0];
                }
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="confUpdateRecord_cpteBank()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/compte_bank_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function compte_bank_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5016)) {
                $ck = '<div class="checkbox fl"><label><input checked id="cptbank_leaveandrefresh" type="checkbox">' . $this->lang->line('leaveandrefresh') . '</label></div>';
                $footer = $ck . '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="confSavenewrecord_cptbank(this)">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/para/compte_bank_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_comptebank() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $para = array($this->input->post("targetcode"), $this->input->post("compteNumber"));
        $rs->sql("Select * from dbs_finance_compte_bank where idInstitution = $idInstitution AND id != ? AND compteNumber = ? ", $para);

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("targetcode"),
                "idInstitution" => $this->idInstitution
            );
            $data = array(
                "compteNumber" => $this->input->post("compteNumber"),
                "dateOuverture" => $rs->toDate($this->input->post("dateOuverture")),
                "bank" => $this->input->post("bank"),
                "updatedOn" => date("Y-m-d"),
                "updatedBy" => element('idUser', $this->session->userdata('logdata'))
            );
            $status = $rs->update($data, $where, "dbs_finance_compte_bank");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function savenew_comptebank() {
        $rs = new RecordSet();

        $idInstitution = $this->idInstitution;
        $rs->sql("Select id from dbs_finance_compte_bank where idInstitution = $idInstitution AND compteNumber = ?", array($this->input->post("compteNumber")));

        if ($rs->numberRecord == 0) {
            $data = array(
                "compteNumber" => $this->input->post("compteNumber"),
                "dateOuverture" => $rs->toDate($this->input->post("dateOuverture")),
                "soldeInitiale" => $this->input->post("soldeInitiale"),
                "solde" => $this->input->post("soldeInitiale"),
                "bank" => $this->input->post("bank")
            );
            $data ["idInstitution"] = $idInstitution;
            $status = $rs->insert($data, "dbs_finance_compte_bank");
            if ($status) {
                print json_encode(array("status" => "success", "code" => $status));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function format_num_remise($idRemise) {
        return 'RE' . str_pad($idRemise, 7, '0', STR_PAD_LEFT);
    }

    public function format_num_charge($idCharge) {
        return 'CE' . str_pad($idCharge, 7, '0', STR_PAD_LEFT);
    }

    public function format_num_versement($frm, $idVersement) {
        return $frm . str_pad($idVersement, 7, '0', STR_PAD_LEFT);
    }

    public function engagement_paiement($ajax = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                        From dbs_filiere
                                        Where isDeleted = 0 And idInstitution = ?
                                        Order by description", $this->idInstitution);
        $sql = "Select id, status, datedebut, datefin,  description "
                . "From dbs_annee_scholaire "
                . "Where  idInstitution =  $idInstitution "
                . "Order by status, datedebut";
        $data["rsAnnee"] = new RecordSet($sql);
        $data['displaymode'] = 'tabulaire';
        if ($ajax) {
            if ($rs->isAuthorized(5004)) {
                $this->load->helper('functions_helper');
                if ($this->input->post("search") > 0) {
                    $and = '';
                    $para = array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));

                    $rs = new RecordSet("Select  e.id, numEngagement, concat(nom, ' ', prenom) as nompren, CONCAT(f.code, ' | ',n.description) as filiere, date_format(dateFin, '%d/%m/%Y') as dateFin, solde "
                            . "From dbs_etudiant et, dbs_inscription ins, dbs_finance_engagement e, dbs_filiere f, dbs_niveau n "
                            . "Where et.id=ins.idEtudiant and ins.idFiliere=f.id and ins.idNiveau=n.id and e.idEtudiant=et.id and e.idFiliere=f.id and e.idNiveau=n.id and e.idAnnee=ins.idAnnee and e.idAnnee = ? and e.idFiliere = ? and e.idNiveau = ? order by id desc ",$para);
                    $data["dataset"] = $rs->resultObject;
                    $data["dataset"] = $rs->resultObject;
                    if ($this->input->post("displaymode") == 'pdf') {
                        $this->load->library('koriss_report');
                        $data['displaymode'] = 'pdf';
                        $amounttotal = 0;
                        if ($data['dataset']) {
                            foreach ($data['dataset'] as $row) {
                                $amounttotal += $row->reste_a_payer;
                            }
                        }
                        $note = '<div style="width:100%;">
                                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                                </div>';

                        $amounttotal = gl_format_number($amounttotal);
                        $div = '<div style="width:50%; float:right; margin-top:10px;">
                                            <table style="width:100%;">
                                                 <tr>
                                                     <td class="ar">' . $this->lang->line('totalrestepayer') . '</td>
                                                     <td class="ar">' . $amounttotal . '</td>
                                                 </tr>
                                            </table>
                                        </div>
                                     ';

                        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numEngagement");
                        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
                        $fields[3] = array("property" => "style='text-align:left;'", "value" => "dateFin");
                        $fields[4] = array("property" => "style='text-align:right;'", "value" => "reste_a_payer");

                        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numengagement'));
                        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
                        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datefinengagement'));
                        $header[4] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('resteapayer'));

                        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                        $title = $this->koriss_report->get_rpt_title($this->lang->line('listeengagement') . ' de : ' . $this->input->post("classe_txt"));
                        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';
                        $bottom_div = '<div style="width:100%; text-align:right; margin-top:60px;">' . $this->lang->line('leresponsable') . '</div>';

                        $this->koriss_report->set_html_header_footer();
                        $this->koriss_report->addContent($rpt_date);
                        $this->koriss_report->addContent($title);
                        $this->koriss_report->addContent($note);
                        $this->koriss_report->addContent($table);
                        $this->koriss_report->addContent($div . $bottom_div);
                        $r = $this->koriss_report->generate_pdf();
                        $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
                    }
                } else {
                    $rs = new RecordSet("Select  e.id, numEngagement, concat(nom, ' ', prenom) as nompren, CONCAT(f.code, ' | ',n.description) as filiere, date_format(dateFin, '%d/%m/%Y') as dateFin, solde "
                            . "From dbs_etudiant et, dbs_inscription ins, dbs_finance_engagement e, dbs_filiere f, dbs_niveau n "
                            . "Where et.id=ins.idEtudiant and ins.idFiliere=f.id and ins.idNiveau=n.id and e.idEtudiant=et.id and e.idFiliere=f.id and e.idNiveau=n.id and e.idAnnee=ins.idAnnee order by id desc limit 0,50 ");
                    $data["dataset"] = $rs->resultObject;
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/engagement_paiement', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function engagement_paiement_new($ajax = FALSE) {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(5004)) {
            $sql = "Select id, status, dateDebut, datefin,  description "
                    . "From dbs_annee_scholaire "
                    . "Where idInstitution =  $idInstitution and status=1 "
                    . "Order BY datedebut";
            $data["rsAnnee"] = new RecordSet($sql);

            $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, description
                                        From dbs_filiere
                                        Where isDeleted = 0 And idInstitution = ?
                                        Order by description", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/engagement_paiement_new', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function engagement_paiement_edit($ajax = FALSE) {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(5004)) {
            $sql = "Select id, status, dateDebut, datefin,  description "
                    . "From dbs_annee_scholaire "
                    . "Where idInstitution =  $idInstitution and status=1 "
                    . "Order BY datedebut";
            $data["rsAnnee"] = new RecordSet($sql);

            $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, description
                                        From dbs_filiere
                                        Where isDeleted = 0 And idInstitution = ?
                                        Order by description", $this->idInstitution);
            $res = $rs->sql('Select *, date_format(dateFin,"%d/%m/%Y") as dateFin, date_format(dateEngagement,"%d/%m/%Y") as dateEngagement from dbs_finance_engagement where id = ?', $this->input->post("id"));
            if ($ajax) {
                if ($res) {
                    $data['engagement'] = $res[0];
                    $data['details'] = $rs->sql('Select *, date_format(echeance,"%d/%m/%Y") as echeance from dbs_finance_engagement_details where idEngagement = ? ', $res[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/engagement_paiement_edit', $data, TRUE)));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function engagement_save() {
        $rs = new RecordSet();
        $libelle = $this->input->post("libelle");
        $echeance = $this->input->post("echeance");
        $mnt_tranche = $this->input->post("montant");
        $data = array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau"),
            "dateEngagement" => $rs->toDate($this->input->post("dateengagement")),
            "dateFin" => $rs->toDate($this->input->post("datefinengagement")),
            "engagementpriepar" => $this->input->post("engagementprispar"),
            "tel" => $this->input->post("tel"),
            "remarque" => $this->input->post("remarque"),
            "mntNet" => $rs->toNumeric($this->input->post("mnt_net")),
            "createdBy" => element('idUser', $this->session->userdata('logdata')),
            'idInstitution' => element('idInstitution', $this->session->userdata('logdata'))
        );
        $idEngagement = $rs->insert($data, "dbs_finance_engagement");
        $numEngagement = 'EPE' . str_pad($idEngagement, 7, '0', STR_PAD_LEFT);
        $rs->update(array('numEngagement' => $numEngagement), array('id' => $idEngagement), 'dbs_finance_engagement');
        $n = sizeof($libelle);
        for ($i = 0; $i < $n; $i++) {
            $data = array(
                'idEngagement' => $idEngagement,
                'libelle' => $libelle[$i],
                'echeance' => $rs->toDate($echeance[$i]),
                'montant' => $rs->toNumeric($mnt_tranche[$i])
            );
            $rs->insert($data, "dbs_finance_engagement_details");
        }
        if ($idEngagement) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function engagement_update() {
        $rs = new RecordSet();
        $libelle = $this->input->post("libelle");
        $echeance = $this->input->post("echeance");
        $mnt_tranche = $this->input->post("montant");
        $idEngagement = $this->input->post("id");
        $data = array(
            "idEtudiant" => $this->input->post("etudiant"),
            "idAnnee" => $this->input->post("annee"),
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau"),
            "dateEngagement" => $rs->toDate($this->input->post("dateengagement")),
            "dateFin" => $rs->toDate($this->input->post("datefinengagement")),
            "engagementpriepar" => $this->input->post("engagementprispar"),
            "tel" => $this->input->post("tel"),
            "remarque" => $this->input->post("remarque"),
            "mntNet" => $rs->toNumeric($this->input->post("mnt_net")),
            "createdBy" => element('idUser', $this->session->userdata('logdata')),
            'idInstitution' => element('idInstitution', $this->session->userdata('logdata'))
        );
        $rs->update($data, array('id' => $idEngagement), "dbs_finance_engagement");
        $rs->delete(array('idEngagement' => $idEngagement), 'dbs_finance_engagement_details');
        $n = sizeof($libelle);
        for ($i = 0; $i < $n; $i++) {
            $data = array(
                'idEngagement' => $idEngagement,
                'libelle' => $libelle[$i],
                'echeance' => $rs->toDate($echeance[$i]),
                'montant' => $rs->toNumeric($mnt_tranche[$i])
            );
            $rs->insert($data, "dbs_finance_engagement_details");
        }
        print json_encode(array("status" => "success"));
    }

    public function engagement_attestation_pdf($export = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select e.*, concat(nom, " ", prenom) as nompren, u.nomPren as responsable, concat(f.code," | ",n.description) as filiere, date_format(dateFin,"%d/%m/%Y") as dateFin, date_format(dateEngagement,"%d/%m/%Y") as dateEngagement '
                . 'from dbs_finance_engagement e, dbs_filiere f, dbs_niveau n, dbs_etudiant et, dbs_sys_user u where e.idNiveau=n.id and e.idFiliere=f.id and e.createdBy = u.id and e.idEtudiant=et.id and e.id = ?', $this->input->post("id"));
        $content = '';
        if ($res) {
            $content = 'dsd';
            $detail = $rs->sql('Select *, date_format(echeance,"%d/%m/%Y") as echeance from dbs_finance_engagement_details where idEngagement = ? ', $res[0]->id);
            $tableau = '<table class="table"><thead><tr><th colspan="3">Tableau des echeances</th></tr><tr><th class="al" style="width:300px;">' . $this->lang->line('libelle') . '</th><th class="al">' . $this->lang->line('echeance') . '</th><th class="ar">' . $this->lang->line('montant') . '</th></tr></thead><tbody>';
            if ($detail) {
                foreach ($detail as $row) {
                    $tableau .= '<tr><td class="al">' . $row->libelle . '</td><td class="al">' . $row->echeance . '</td><td class="ar">' . $row->montant . '</td></tr>';
                }
            }

            $etablissement_location = $this->config->item("etablissement_location");

            $tableau .= '</tbody></table>';
            $content = "<div style='padding:30px;'> 
                    <div style='border:5px double #000; padding:10px; font-size:30px; text-align:center; margin-bottom:10px;'><b>ENGAGEMENT N° </b>" . $res[0]->numEngagement . "</div>
                     <div style='font-size:20px; line-height:1.7;'>
                        <p style='text-align:justify;'> 
                           Je sousigné, <b>" . $res[0]->engagementpriepar . "</b>,  m'engage à payer la totalité des frais de scolarité
                           de  <b>" . $res[0]->nompren . "</b> incrit dans votre etablissemen en <b>" . $res[0]->filiere . "</b> au plustard le <b>" . $res[0]->dateFin . "</b> selon le tableau des écheance ci-dessous.
                        </p>
                        <p style='text-align:justify;'>En foi de quoi, le présent engagement délivré peut servir et valoir ce que de droit. </p>
                        $tableau
                        <p style='text-align:right; margin-top:20px;'>
                            $etablissement_location le, " . $res[0]->dateEngagement . "
                            <br/>
                            <br/>
                            <b>Le responsable</b>
                           <br/>
                           <br/>
                           <br/>
                            " . $res[0]->responsable . "
                        </p>
                     </div>
                     </div>
                    ";
        }
        $this->load->library('koriss_report');
        $this->koriss_report->set_html_header_footer("ex");
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function bilan_recouvrema_detaillee($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5019)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/bilan_recouvrema_detaillee', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function bilan_recouvrema_detaillee_pdf() {
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $option = $this->input->post("option");
        $filiere = $this->input->post("filiere");
        $niveau = $this->input->post("niveau");
        $para = array($filiere, $niveau, $annee);

        $res = $rs->sql("SELECT date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, matricule, CONCAT(nom,' ', prenom) AS etudiant, mntreporter_annee_precedent, totalCharge, totalRemise, netapayer, totalVersement,solde
                                                        FROM dbs_etudiant e, dbs_inscription ins
                                                        WHERE e.isDeleted = 0 and ins.idEtudiant = e.id and ins.idFiliere = ? and ins.idNiveau = ? and ins.idAnnee =  ?
                                                        order by nom,prenom", $para);

        $table = '<table>
                        <thead>
                            <tr><th class="al">' . $this->lang->line('matricule') . '</th><th class="al" style="width:240px;">' . $this->lang->line('nompren') . '</th><th class="ac">' . $this->lang->line('dateinscrit') . '</th><th class="ar">' . $this->lang->line('arriere') . '</th><th class="ar">' . $this->lang->line('charge') .
                 '</th><th class="ar">' . $this->lang->line('reduction') . '</th><th class="ar">' . $this->lang->line('netapayer') . '</th><th class="ar">' . $this->lang->line('versement') . '</th><th class="ar">' . $this->lang->line('solde') . '</th></tr>
                        </thead>
                        <tbody>
            ';
        $tarriere = $tcharge = $tnet = $tsub = $treste = $tversement = $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $tarriere += $row->mntreporter_annee_precedent;
                $tcharge += $row->totalCharge;
                $tnet += $row->netapayer;
                $tsub += $row->totalRemise;
                $treste += $row->solde;
                $tversement += $row->totalVersement;
                $table .= '<tr><td class="al">' . $row->matricule . '</td><td class="al">' . $row->etudiant . '</td><td class="ac">' . $row->dateInscrit . '</td><td class="ar">' . $row->mntreporter_annee_precedent . '</td><td class="ar">' . $row->totalCharge .
                        '</td><td class="ar">' . $row->totalRemise . '</td><td class="ar">' . $row->netapayer . '</td><td class="ar">' . $row->totalVersement . '</td><td class="ar">' . $row->solde . '</td></tr>';
            }
            $table .= '<tr><td colspan="3" class="ar"><b>TOTAL</b></td><td class="ar"><b>' . $tarriere . '</b></td><td class="ar"><b>' . $tcharge . '</b></td><td class="ar"><b>' . $tsub . '</b></td><td class="ar"><b>' . $tnet . '</b></td><td class="ar"><b>' . $tversement . '</b></td><td class="ar"><b>' . $treste . '</b></td></tr>';
        }
        $table .= '</tbody></table>';
        
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt')  . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('effectif') . ' : </b> ' . $n . '</div>
                            </div>';
        
        $this->load->library('koriss_report');
        $rpt = new koriss_report("A4-L");

        $title = $rpt->get_rpt_title($this->lang->line('bilanrecouvrdetaillee'));
        $rpt_date = $rpt->get_rpt_date('<b>Date:</b>' . date('d/m/Y'));

        $rpt->set_html_header_footer();
        $rpt->addContent($rpt_date);
        $rpt->addContent($title);
        $rpt->addContent($top_div);
        $rpt->addContent($table);

        $r = $rpt->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $rpt->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }
    
    public function bilan_recouvrema_syntetique($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5022)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/bilan_recouvrema_syntetique', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function bilan_recouvrema_syntetique_pdf() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('koriss_report');
        $this->load->helper('functions_helper');

        $annee = $this->input->post("annee");

        $note = '<div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>';
        
        $res = $rs->sql('Select CONCAT(f.description, " | ",n.description) as filiere, sum(mntreporter_annee_precedent) as arriere, sum(totalRemise) as tsub, sum(totalCharge) as tcharge, sum(netapayer) as tnet, sum(totalVersement) as tversement, '
                . 'sum(solde) as treste, count(*) as effectif, a.description as annee from dbs_inscription i, dbs_filiere f, dbs_niveau n, dbs_annee_scholaire a '
                . 'where a.id=i.idAnnee and f.id=i.idFiliere and n.id=i.idNiveau Group by i.idFiliere, i.idNiveau, i.idAnnee having i.idAnnee = ? or i.idAnnee = ?  Order by f.code,n.description, a.description', array($annee, $annee - 1));

        $this->load->library('koriss_report');
        $table = '<table></thead><tr><th class="ac">#</th><th class="al">' . $this->lang->line("designation") . '</th><th class="ac">' . $this->lang->line("effectif") . '</th><th class="ar">' . $this->lang->line("arriere") . '</th><th class="ar">' . $this->lang->line("subrem") . '</th>'
                . '<th class="ar">' . $this->lang->line("charge") . '</th><th class="ar">' . $this->lang->line("netapayer") . '</th><th class="ar">' . $this->lang->line("versement") . '</th><th class="ar">' . $this->lang->line("solde") . '</th>'
                . '</tr></thead><tbody>';
        $filiere = '';
        $i = 1;
        $firsttime = TRUE;
        $total = array();

        if ($res) {
            foreach ($res as $row) {
                if ($filiere !== $row->filiere) {
                    $table .= '<tr><td class="ac">' . ($i++) . '</td><td class="al" colspan="9"><b>' . $row->filiere . '</b></td></tr>';
                    $filiere = $row->filiere;
                }
                $table .= '<tr><td class="ar" colspan="2">' . $row->annee . '</td><td class="ac">' . $row->effectif . '</td><td class="ar">' . $row->arriere . '</td><td class="ar">' . $row->tsub . '</td><td class="ar">' . $row->tcharge . '</td>'
                        . '<td class="ar">' . $row->tnet . '</td><td class="ar">' . $row->tversement . '</td><td class="ar">' . $row->treste . '</td></tr>';
                if ($total[$row->annee]['effectif']) {
                    $total[$row->annee]['effectif'] += $row->effectif;
                    $total[$row->annee]['arriere'] += $row->arriere;
                    $total[$row->annee]['tsub'] += $row->tsub;
                    $total[$row->annee]['tcharge'] += $row->tcharge;
                    $total[$row->annee]['tnet'] += $row->tnet;
                    $total[$row->annee]['tversement'] += $row->tversement;
                    $total[$row->annee]['treste'] += $row->treste;
                } else {
                    $total[$row->annee]['effectif'] = $row->effectif;
                    $total[$row->annee]['arriere'] = $row->arriere;
                    $total[$row->annee]['tsub'] = $row->tsub;
                    $total[$row->annee]['tcharge'] = $row->tcharge;
                    $total[$row->annee]['tnet'] = $row->tnet;
                    $total[$row->annee]['tversement'] = $row->tversement;
                    $total[$row->annee]['treste'] = $row->treste;
                }
            }
        }


        $key = array_keys($total);
        if ($key) {
            $table .= '<tr><td class="ar" colspan="2"></td></tr><tr><td class="al" colspan="11"><b>' . $this->lang->line("ttfiliereconf") . '</b></td></td></tr>';
            $table .= '<tr><td class="ar" colspan="2">' . $key[0] . '</td><td class="ac">' . $total[$key[0]]['effectif'] . '</td><td class="ar">' . $total[$key[0]]['arriere'] . '</td><td class="ar">' . $total[$key[0]]['tsub'] . '</td><td class="ar">' . $total[$key[0]]['tcharge'] . '</td>'
                    . '<td class="ar">' . $total[$key[0]]['tnet'] . '</td><td class="ar">' . $total[$key[0]]['tversement'] . '</td><td class="ar">' . $total[$key[0]]['treste'] . '</td></tr>';
            if (isset($key[1])) {
                $table .= '<tr><td class="ar" colspan="2">' . $key[1] . '</td><td class="ac">' . $total[$key[1]]['effectif'] . '</td><td class="ar">' . $total[$key[1]]['arriere'] . '</td><td class="ar">' . $total[$key[1]]['tsub'] . '</td><td class="ar">' . $total[$key[1]]['tcharge'] . '</td>'
                        . '<td class="ar">' . $total[$key[1]]['tnet'] . '</td><td class="ar">' . $total[$key[1]]['tversement'] . '</td><td class="ar">' . $total[$key[1]]['treste'] . '</td></tr>';
            }
        }

        $table .= '<tbody></table>';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('bilanrecouvrsynt'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $bottom_div = '<div style="width:100%; text-align:right; margin-top:60px;">' . $this->lang->line('lacomptabilite') . '</div>';

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($note);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($bottom_div);
        $r = $this->koriss_report->generate_pdf();
        $url = $this->koriss_report->furl . '?' . date('YmdHis');
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }
    
    public function etudiant_a_jrs($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5015)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/etudiant_a_jrs', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function etudiant_a_jrs_search() {
        $rs = new RecordSet();
        $filiere = $this->input->post("filiere");
        $annee = $this->input->post("annee");
        $annee_txt = $this->input->post("annee_txt");
        $niveau = $this->input->post("niveau");
        $soldesup = $this->input->post("soldesup");
        $soldeinf = $this->input->post("soldeinf");
        $filiere_txt = $this->input->post("filiere_txt");
        $niveau_txt = $this->input->post("niveau_txt");
        $and = '';
        $para = array($filiere, $annee, $niveau);
        
        if ($soldesup !=='') {
            $and .= ' and solde  > ?';
            $para [] = $rs->toNumeric($soldesup);
        } 
        if ($soldeinf !=='') {
            $and .= ' and solde  < ?';
            $para[] = $rs->toNumeric($soldeinf);
        } 
        
        if ($soldeinf =='' && $soldesup ==''){
            $and .= ' and solde  <= 0 ';
        }

        $res = $rs->sql("SELECT distinct matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, e.tel, solde, if(en.id is null, 'Non','Oui') as engagement
                         From (dbs_etudiant e, dbs_inscription i) left outer join dbs_finance_engagement en on en.idEtudiant=i.idEtudiant and en.idFiliere =i.idFiliere and en.idAnnee=i.idAnnee 
                         where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idNiveau = ?
                        " . $and . " order by solde, nom, prenom", $para);
        $this->load->library('koriss_report');
        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->solde;
                $row->solde = gl_format_number($row->solde);
            }
        }
        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('nombre') . ' : </b> ' . $n .'</div>
                            </div>';
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td>
                             <td class="ar">' . gl_format_number($total) . '</td>
                         </tr>
                    </table>
                </div>';

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "matricule");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[4] = array("property" => "style='text-align:center;'", "value" => "engagement");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "solde");
        

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('matricule'));
        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
        $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('engagement'));
        $header[5] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('solde'));
        

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('etudnonajour'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($top_div.$note);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }
    
    public function historique_charge_supprimer($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5025)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                    From dbs_filiere
                                                    Where isDeleted = 0 And idInstitution = ?
                                                    Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/historique_charge_supprimer', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function historique_charge_supprimer_pdf() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $para = array($this->input->post('annee'));
        $and = '';
        if ($this->input->post('filiere') > 0) {
            $para[] = $this->input->post('filiere');
            $and .= ' and c.idFiliere= ?';
        }
        if ($this->input->post('niveau') > 0) {
            $para[] = $this->input->post('niveau');
            $and .= ' and c.idNiveau= ?';
        }
        $res = $rs->sql('Select numCharge, t.libelle as charge, matricule, concat(nom, "", prenom) as etudiant, nomPren as user, concat(f.code) as filiere, date_format(updatedOn, "%d/%m/%Y") as dateSuppression, montant '
                . 'from  dbs_finance_etudiant_charge_type t, dbs_finance_etudiant_charge c, dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_sys_user u '
                . 'where t.id=c.idType and c.idEtudiant=e.id and c.idFiliere=f.id and c.idNiveau=n.id and c.updatedBy=u.id and c.isDeleted=1  and c.idAnnee=? ' . $and . ' order by updatedOn desc ', $para);
        
        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->montant;
            }
        }
        
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                        <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('nombre') . ' : </b> ' . $n .'</div>
                            </div>';
        
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td>
                             <td class="ar">' . gl_format_number($total) . '</td>
                         </tr>
                    </table>
                </div>';
        
        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numCharge");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "etudiant");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "filiere");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "dateSuppression");
        $fields[5] = array("property" => "style='text-align:left;'", "value" => "user");
        $fields[6] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numcharge'));
        $header[2] = array("property" => "style='text-align:left;width:200px;'", "value" => $this->lang->line('etudiant'));
        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('filiere'));
        $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datesupp'));
        $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('user'));
        $header[6] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montant'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('histochargeannuller'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($top_div.$note);
        $this->koriss_report->addContent($table.$div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }
    
    public function historique_remise_supprimer($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5027)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                    From dbs_filiere
                                                    Where isDeleted = 0 And idInstitution = ?
                                                    Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/historique_remise_supprimer', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function historique_remise_supprimer_pdf() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $para = array($this->input->post('annee'));
        $and = '';
        if ($this->input->post('filiere') > 0) {
            $para[] = $this->input->post('filiere');
            $and .= ' and c.idFiliere= ?';
        }
        if ($this->input->post('niveau') > 0) {
            $para[] = $this->input->post('niveau');
            $and .= ' and c.idNiveau= ?';
        }
        $res = $rs->sql('Select numRemise, r.description as remise, matricule, concat(nom, "", prenom) as etudiant, nomPren as user, concat(f.code) as filiere, date_format(updatedOn, "%d/%m/%Y") as dateSuppression, montant '
                . 'from dbs_finance_etudiant_remise r, dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_sys_user u '
                . 'where r.idEtudiant=e.id and r.idFiliere=f.id and r.idNiveau=n.id and r.updatedBy=u.id and r.isDeleted=1  and r.idAnnee=? ' . $and . ' order by updatedOn desc ', $para);
        
        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->montant;
            }
        }
        
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                        <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('nombre') . ' : </b> ' . $n .'</div>
                            </div>';
        
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td>
                             <td class="ar">' . gl_format_number($total) . '</td>
                         </tr>
                    </table>
                </div>';
        
        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numRemise");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "etudiant");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "filiere");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "dateSuppression");
        $fields[5] = array("property" => "style='text-align:left;'", "value" => "user");
        $fields[6] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numremise'));
        $header[2] = array("property" => "style='text-align:left;width:200px;'", "value" => $this->lang->line('etudiant'));
        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('filiere'));
        $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datesupp'));
        $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('user'));
        $header[6] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montant'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('historemiseannuller'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($top_div.$note);
        $this->koriss_report->addContent($table.$div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }
    
    public function historique_paiement_supprimer($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5023)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                    From dbs_filiere
                                                    Where isDeleted = 0 And idInstitution = ?
                                                    Order by description", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/historique_paiement_supprimer', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function historique_paiement_supprimer_pdf() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $para = array($this->input->post('annee'));
        $and = '';
        if ($this->input->post('filiere') > 0) {
            $para[] = $this->input->post('filiere');
            $and .= ' and c.idFiliere= ?';
        }
        if ($this->input->post('niveau') > 0) {
            $para[] = $this->input->post('niveau');
            $and .= ' and c.idNiveau= ?';
        }
        $res = $rs->sql('Select numVersement, matricule, concat(nom, "", prenom) as etudiant, nomPren as user, concat(f.code) as filiere, date_format(updatedOn, "%d/%m/%Y") as dateSuppression, montant '
                    . 'from dbs_finance_etudiant_versement v, dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_sys_user u '
                    . 'where v.idEtudiant=e.id and v.idFiliere=f.id and v.idNiveau=n.id and v.updatedBy=u.id and v.isDeleted=1  and v.idAnnee=? ' . $and . ' order by updatedOn desc ', $para);
        
        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->montant;
            }
        }
        
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . '</div>
                                        <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('nombre') . ' : </b> ' . $n .'</div>
                            </div>';
        
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td>
                             <td class="ar">' . gl_format_number($total) . '</td>
                         </tr>
                    </table>
                </div>';
        
        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numVersement");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "etudiant");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "filiere");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "dateSuppression");
        $fields[5] = array("property" => "style='text-align:left;'", "value" => "user");
        $fields[6] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numversement'));
        $header[2] = array("property" => "style='text-align:left;width:200px;'", "value" => $this->lang->line('etudiant'));
        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('filiere'));
        $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datesupp'));
        $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('user'));
        $header[6] = array("property" => "style='text-align:right;'", "value" => $this->lang->line('montant'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('histoversementannuller'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($top_div.$note);
        $this->koriss_report->addContent($table.$div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }
    
      public function certificat_non_redevance($ajax = FALSE) {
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
        $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
        if ($ajax) {
            if ($rs->isAuthorized(5024)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/certificat_non_redevance', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function certificat_non_redevance_pdf($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $res = $rs->sql("SELECT e.id as targetCode, matricule, CONCAT(nom,' ', prenom) AS nompren, DATE_FORMAT(dateNaiss, '%d/%m/%Y')  as dateNaiss,
                    	lieuNaiss as lieuNaiss,email, tel, DATE_FORMAT(dateInscrit, '%d/%m/%Y')  as dateInscrit 
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND ins.idFiliere = ? and ins.idNiveau = ? AND ins.idAnnee = ? and e.idInstitution = $idInstitution 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee")));

        if ($res) {
            $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
            $this->load->library('koriss_report');
            $etudiant = '<b>' . $res[0]->nompren . '</b>';
            $dateNais = '<b>' . $res[0]->dateNaiss . '</b>';
            $lieuNais = '<b>' . $res[0]->lieuNaiss . '</b>';
            $year = '<b>' . $this->input->post('annee_txt') . '</b>';
            $filiere = '<b>' . $this->input->post('filiere_txt') . '</b>';
            $niveau = '<b>' . $this->input->post('niveau_txt') . '</b>';
            $matricule = '<b>' . $res[0]->matricule . '</b>';
            $dateincription = '<b>' . $res[0]->dateInscrit . '</b>';

            $this->koriss_report->set_html_header_footer("ex");
            $nom_directeur_etude = $this->config->item("nom_directeur_etude");
            $titre_directeur_etude = $this->config->item("titre_directeur_etude");
            $etablissement_location = $this->config->item("etablissement_location");
            $etablissement_nom = $this->config->item("etablissement_nom");

            $date = date('d/m/Y');
            $content = "<div style='padding:30px;'> 
                    <div style='border:5px double #000; padding:10px; font-size:30px; text-align:center; margin-bottom:10px;'><b>CERTIFICAT DE NON REDEVANCE</b></div>
                     <div style='font-size:20px; line-height:1.7;'>
                        <p style='text-align:justify;'> 
                           Je sousigné, <b>$nom_directeur_etude</b>,  $titre_directeur_etude de $etablissement_nom, 
                           atteste que l'étudiant(e) $etudiant, née le  $dateNais à $lieuNais, inscrit(e) dans notre établissement le $dateincription au titre de l'année académique $year
                           en  $filiere, $niveau sous le matricule $matricule <b><u>ne doit pas à l'établissement</b></u>.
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
                     </div>
                     </div>
                    ";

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

}

//end of file