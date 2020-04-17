<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Resultatscholaire extends CI_Controller {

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
    }

    public function index($ajax = FALSE) {
        $this->home($ajax);
    }

    public function examen_fiche_deliberation() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $export = $this->input->post('export');
        if ($export) {
            $this->load->library('koriss_report');
            $rpt = new koriss_report("A4-L");
            $examen = $this->input->post('examen');
            $matiere_etudiant_empty = array();
            $table = '<table><thead><tr><th style="width:230px;" class="al">' . $this->lang->line('etudiant') . '</th>';
            $res_mat = $rs->sql('Select m.code as matiere from dbs_matiere m, dbs_examen_matiere em where em.idMatiere=m.id and em.idExamen = ? order by m.code ', $examen);
            if ($res_mat) {
                foreach ($res_mat as $row) {
                    $table .= '<th style="text-rotate: 83">' . $row->matiere . '</th>';
                    $matiere_etudiant_empty["$row->matiere"] = ' - ';
                }
                $table .= '<th style="text-rotate: 80">' . $this->lang->line('moyexam') . '</th>';
                $table .= '<th style="text-rotate: 80">' . $this->lang->line('moyeval') . '</th>';
                $table .= '<th style="text-rotate: 80">' . $this->lang->line('moyan') . '</th>';
                $table .= '<th style="text-rotate: 80">' . $this->lang->line('mention') . '</th>';
                $table .= '</tr>';
            }
            $table .= '</thead><tbody>';
            $etud = ($this->input->post('anonymat') > 0 ) ? "if(e.id<100000,lpad(e.id,6,'0'),e.id)" : "CONCAT(matricule, ' | ', nom,' ', prenom)";
            $para = array($this->input->post('examen'), $this->input->post('annee'), $this->input->post('filiere'), $this->input->post('niveau'));
            $res = $rs->sql("SELECT e.id, $etud AS etudiant, m.code as matiere,mention, ifnull(round(en.note_final,2),'-') as note, ifnull(round(ma.moy_exam,2),'-') as moy_exam, m.idUe,  ifnull(round(ma.moy_evaluation,2),'-') as moy_evaluation,  ifnull(round(ma.moy_finale,2),'-') as moy_finale
                              From (((dbs_etudiant e left outer join dbs_examen_note en on en.idEtudiant = e.id and en.idExamen=?)
                                    left outer join dbs_moyenne_annuelle ma on ma.idEtudiant = e.id)) left outer join dbs_matiere m on en.idMatiere=m.id, 
                                    dbs_inscription ins
                              where ma.idAnnee=ins.idAnnee and e.id=ins.idEtudiant and ins.idAnnee=? and ins.idFiliere=? and ins.idNiveau=?
                              Order by e.id, m.code
                            ", $para);

            $row_currrent_ = FALSE;
            $tbody = '';
            $currentStudent = '';
            $firstime = TRUE;
            $mat_etud = $matiere_etudiant_empty;
            if ($res && $res_mat) {
                foreach ($res as $row) {
                    if ($currentStudent !== $row->id) {
                        if ($firstime) {
                            $firstime = FALSE;
                            $tbody .= '<tr><td class="al">' . $row->etudiant . '</td>';
                        } else {
                            $mat_etud = array_values($mat_etud);
                            foreach ($mat_etud as $note) {
                                $tbody .= '<td class="ac">' . $note . '</td>';
                            }
                            $tbody .= '<td class="ac">' . $row_currrent_->moy_exam . '</td><td class="ac">' . $row_currrent_->moy_evaluation . '</td><td class="ac">' . $row_currrent_->moy_finale . '</td><td class="ac">' . $row_currrent_->mention . '</td></tr><tr><td class="al">' . $row->etudiant . '</td>';
                            $mat_etud = $matiere_etudiant_empty;
                        }
                        $currentStudent = $row->id;
                        $row_currrent_ = $row;
                    }
                    if (isset($mat_etud["$row->matiere"])) {
                        $mat_etud["$row->matiere"] = $row->note;
                    }
                    //$tbody .= '<td class="ac">' . $row->note . '</td>';
                }
                foreach ($mat_etud as $note) {
                    $tbody .= '<td class="ac">' . $note . '</td>';
                }
                $tbody .= '<td class="ac">' . $row->moy_exam . '</td><td class="ac">' . $row->moy_evaluation . '</td><td class="ac">' . $row->moy_finale . '</td><td class="ac">' . $row->mention . '</td></tr></tbody>';
                $table .= $tbody . '</table>';
            }

            $div = ' <div style="width:100%; text-align:left; margin-top:10px;">
                            <div style="margin-bottom:10px;" ><b>' . $this->lang->line('anneescholaire') . ': </b> ' . $this->input->post('annee_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('filiere') . ': </b> ' . $this->input->post('filiere_txt') . ' | ' . $this->input->post('niveau_txt') . '</div>
                   </div>
                   ';

            $title = $rpt->get_rpt_title($this->lang->line('fichedeliberation'));
            $rpt_date = $rpt->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

            $rpt->set_html_header_footer();
            $rpt->addContent($rpt_date);
            $rpt->addContent($title);
            $rpt->addContent($div);
            $rpt->addContent($table);

            $r = $rpt->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $rpt->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->isAuthorized(4022)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data['rsexamen'] = new RecordSet("Select id, code, idFiliere, idNiveau, idAnnee From dbs_examen where isConfirmed = 1");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                                From dbs_niveau
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/fiche_deliberation', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function examen_bulletin($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();


        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(4021)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order BY status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data['rsexamen'] = new RecordSet("Select id, code, idFiliere, idNiveau, idAnnee From dbs_examen where isConfirmed = 1");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                                From dbs_niveau
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/bulletin', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function examen_bulletin_get_pdf($export = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $examen = $this->input->post('examen');
        $annee = $this->input->post('annee');
        $annee_txt = $this->input->post('annee_txt');
        $filiere = $this->input->post('filiere');
        $filiere_txt = $this->input->post('filiere_txt');
        $niveau = $this->input->post('niveau');
        $niveau_txt = $this->input->post('niveau_txt');
        $etudiant = $this->input->post('etudiant');
        $rs = new RecordSet();

        $and = ($this->input->post("option_all") > 0) ? '' : ' and et.id = ' . $rs->escape($etudiant);
        $list_etudiant = $rs->sql("SELECT et.id, matricule, CONCAT(nom,' ',prenom) as nompren
                                    FROM dbs_etudiant et, dbs_inscription ins 
                                    where et.id = ins.idEtudiant and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ?
                                  " . $and, array($annee, $filiere, $niveau));

        if ($list_etudiant) {
            $i = 0;
            foreach ($list_etudiant as $row_etudiant) {
                $res = $rs->sql('Select m.code, m.description as matiere, m.credit, em.coefficient, round(em.coefficient*en.note_final,2) as pond, round(en.note_final,2) as note
                                 From dbs_matiere m, dbs_examen_note en, dbs_examen_matiere em
                                 Where em.idExamen=en.idExamen and em.idMatiere=m.id and m.id=en.idMatiere and en.idEtudiant=? and en.idExamen=? order by m.description', array($row_etudiant->id, $examen));

                $tbody = '';
                $t_pond = 0;
                $t_coef = 0;
                if ($res) {
                    foreach ($res as $row) {
                        $t_pond += $row->pond;
                        $t_coef += $row->coefficient;
                        $tbody .= '<tr><td class="ac">' . $row->code . '</td><td class="al">' . $row->matiere . '</td><td class="ac">' . $row->coefficient . '</td><td class="ac">' . $row->note . '</td><td class="ac">' . $row->pond . '</td></tr>';
                    }
                    $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('total') . '</b> </td><td class="ac">' . $t_coef . '</td><td class="ac"> - </td><td class="ac">' . $t_pond . '</td></tr>';
                }
                $moy_ex = $rs->sql("Select mention, round(moy_exam,2) as moy_exam, round(moy_evaluation,2) as moy_evaluation, round(moy_finale,2) as moy_finale "
                        . "from dbs_moyenne_annuelle where idEtudiant=? and idAnnee=?", array($row_etudiant->id, $annee));
                $this->load->library('koriss_report');
                $table = '<table> 
                            <thead>
                                <tr>
                                <th class="ac">' . $this->lang->line('code') . '</th>
                                <th style="width:350px;" class="al">' . $this->lang->line('matiere') . '</th>
                                <th class="ac">' . $this->lang->line('coeff') . '</th>
                                <th class="ac">' . $this->lang->line('note') . '</th>
                                <th class="ac">' . $this->lang->line('pond') . '</th>
                               </tr>
                             </thead>
                            <tbody>   
                            ' . $tbody . '
                            </tbody>
                        </table>
                     ';
                $bottomConttent = '
                        <div style="width:100%; border: 1px solid #000; padding:5px; margin-top:5px;">
                            <div style="width:50%; float:left;">
                                 <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('moyenneeval') . ': </b><div style="margin-left:160px;margin-top:-20px; height:0px; width:100px; border-bottom:1px dotted #000; width:100%;" >' . $moy_ex[0]->moy_evaluation . '</div></div>
                                     <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('moyenneexam') . ': </b><div style="margin-left:160px;margin-top:-20px; height:0px; width:100px; border-bottom:1px dotted #000; width:100%;" >' . $moy_ex[0]->moy_exam . '</div></div>
                                         <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('moyannuelle') . ': </b><div style="margin-left:160px;margin-top:-20px; height:0px; width:100px; border-bottom:1px dotted #000; width:100%;" >' . $moy_ex[0]->moy_finale . '</div></div>
                                 <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('mention') . ': </b><div style="margin-top:-20px; margin-left:75px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $moy_ex[0]->mention . '</div></div>
                            </div>
                            <div style="width:50%; float:left;">
                                    <div style="margin-top:35px;margin-left:125px;">' . $this->lang->line('ledirecteur') . '</div>
                            </div>
                        </div>
                      ';
                $etudiant_infos = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                            <div style="float:left;height:15px; width:63%;" ><b>' . $this->lang->line('nompren') . '</b>:' . $row_etudiant->nompren . '</div>
                            <div style="height:20px; margin-top:0px; float:right; width:35%"><b>' . $this->lang->line('matricule') . '</b>:' . $row_etudiant->matricule . '</div>
                                <div style="float:left;height:15px; margin-top:15px; width:63%;" ><b>' . $this->lang->line('filiere') . '</b>:' . $filiere_txt . '</div>
                            <div style="height:20px; float:right; margin-top:0px; width:35%"><b>' . $this->lang->line('niveau') . '</b>: ' . $niveau_txt . '</div>
                    </div>
                   ';

                $title_annee = ' <div style="width:100%; text-align:center; margin-top:0px;">- ' . $this->lang->line('anneescholaire') . ' ' . $annee_txt . ' - </div>';
                $title = $this->koriss_report->get_rpt_title($this->lang->line('bulletin'));

                $this->koriss_report->set_html_header_footer("ex", FALSE);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($title_annee);
                $this->koriss_report->addContent($etudiant_infos);
                $this->koriss_report->addContent($table);
                $this->koriss_report->addContent($bottomConttent);
                $this->koriss_report->addContent('<p style="page-break-after:always"></p>');
            }
            $r = $this->koriss_report->generate_pdf();

            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function examen_moyenne_annuelle_cancel() {
        $rs = new RecordSet();
        $rs->query('Update dbs_moyenne_annuelle  set moy_finale = moy_evaluation where  idAnnee = ? and idEtudiant in '
                . '(Select DISTINCT id from dbs_etudiant e, dbs_inscription i, dbs_examen_note n '
                . 'where n.idEtudiant=e.id and n.idExamen =? and e.id=i.idEtudiant and i.idFiliere = ? and idNiveau = ? and idAnnee = ? )', array($this->input->post("annee"), $this->input->post("examen"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee")));
        $rs->query('Update dbs_examen set calculMoyannuel = 0 where id = ? ', $this->input->post("examen"));
        print json_encode(array("status" => "success"));
    }

    public function examen_moyenne_annuelle_generate() {
        $rs = new RecordSet();
        $coef_ex = $this->input->post("pourcentage") / 100;
        $coef_eva = (100 - $this->input->post("pourcentage")) / 100;
        $para = array($this->input->post("annee"), $this->input->post("examen"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("niveau"));
        $rs->query('Update dbs_moyenne_annuelle ma set moy_finale = round((moy_exam*' . $coef_ex . ')+(moy_evaluation*' . $coef_eva . '),2), '
                . 'mention=(select libelle from dbs_mention where round((moy_exam*' . $coef_ex . ')+(moy_evaluation*' . $coef_eva . '),2) Between noteMini and noteMax order by noteMini,noteMax  limit 0,1) '
                . 'where idAnnee = ? and idEtudiant in (Select DISTINCT i.idEtudiant from dbs_inscription i, dbs_examen_note n '
                . 'where n.idEtudiant=i.idEtudiant and n.idExamen =? and i.idFiliere =? and i.idNiveau =? and i.idAnnee =? )', $para);
        $rs->query('Update dbs_examen set calculMoyannuel = 1 where id = ? ', $this->input->post("examen"));
        print json_encode(array("status" => "success"));
    }

    public function examen_moyenne_cancel() {
        $rs = new RecordSet();
        $rs->query('Update dbs_moyenne_annuelle  set moy_exam = null where  idAnnee = ? and idEtudiant in '
                . '(Select DISTINCT id from dbs_etudiant e, dbs_inscription i, dbs_examen_note n '
                . 'where n.idEtudiant=e.id and n.idExamen =? and e.id=i.idEtudiant and i.idFiliere = ? and idNiveau = ? and idAnnee = ? )', array($this->input->post("examen"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee")));
        $rs->query('Update dbs_examen set calculMoyexam = 0 where id = ? ', $this->input->post("examen"));
        print json_encode(array("status" => "success"));
    }

    public function examen_get_moyenne() {
        $rs = new RecordSet();
        $para = array($this->input->post("examen"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
        $rsMoyenne = $rs->sql("SELECT DISTINCT matricule, tel, CONCAT(nom,' ',prenom) as nompren, round(moy_exam,2) as moy_exam, ins.idEtudiant  
                               FROM dbs_etudiant e, dbs_inscription ins, dbs_moyenne_annuelle m, dbs_examen_note n
                               WHERE n.idEtudiant=e.id and n.idExamen =? and ins.idEtudiant = e.id and e.id = m.idEtudiant and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ? 
                               ", $para);
        print json_encode(array("status" => "success", "records" => $rsMoyenne));
    }

    public function examen_generate_moyenne_form() {
        $rs = new RecordSet();
        $para = array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
        $rsMoyenne = $rs->sql("SELECT matricule, isUpdateable, tel, CONCAT(nom,' ',prenom) as nompren, round(moy_finale,2) as moy_finale, mention, ins.idEtudiant
                               FROM dbs_etudiant e, dbs_inscription ins, dbs_moyenne_annuelle m
                               WHERE ins.idEtudiant = e.id and e.id = m.idEtudiant and m.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ?
                               ", $para);
        if ($rsMoyenne) {
            $para = array($this->input->post("examen"), $this->input->post("examen"));
            $rsmat404 = $rs->sql("SELECT concat(code,' - ', description) as matiere from dbs_matiere m, dbs_examen_matiere em
                                      where em.idMatiere =m.id and em.idExamen = ? and em.idMatiere NOT IN 
                                        (SELECT distinct idMatiere from dbs_examen_note where idExamen = ? )
                                      ", $para);
            if ($rsmat404) {
                print json_encode(array("status" => "note_matiere_404", "records" => $rsmat404));
            } else {
                $this->lang->load("resultatscholaire", $this->session->userdata('language'));
                $para = array($this->input->post("periode"), $this->input->post("filiere"), $this->input->post("niveau"));
                $data["rsdispline"] = $rs->sql("SELECT code, description, em.coefficient
                                      from dbs_examen_matiere em, dbs_matiere m
                                      where em.idMatiere = m.id and em.idExamen = ? ", $this->input->post("examen"));
                $footer = '<button id="btn_generate_moyenne_annuelle" onclick="conf_generate_examen_moyenne(this)" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold"><i class="fa fa-send"></i> ' . $this->lang->line('calcul') . '</button>';
                print json_encode(array("status" => "moyenne_ue_perio_conf", "footer" => $footer, "view" => $this->load->view('espace_admin/resultatscholaire/examen/moyenne_examen_calcul_conf_frm', $data, TRUE)));
            }
        } else {
            print json_encode(array("status" => "moyenne_annuelle_404"));
        }
    }

    public function examen_get_moyenne_annuelle() {
        $rs = new RecordSet();
        $para = array($this->input->post("examen"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
        $rsMoyenne = $rs->sql("SELECT DISTINCT matricule, tel, mention, CONCAT(nom,' ',prenom) as nompren, round(moy_evaluation,2) as moy_evaluation, ifnull(round(moy_exam,2),'-') as moy_exam, ifnull(round(moy_finale,2),'-') as moy_finale, ins.idEtudiant  
                               FROM dbs_etudiant e, dbs_inscription ins, dbs_moyenne_annuelle m, dbs_examen_note n
                               WHERE n.idEtudiant=ins.idEtudiant and n.idExamen= ? and ins.idEtudiant = e.id and e.id = m.idEtudiant and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ?
                               ", $para);
        print json_encode(array("status" => "success", "records" => $rsMoyenne));
    }

    public function examen_generate_moyenne() {
        $rs = new RecordSet();
        $res = $rs->query('Update dbs_moyenne_annuelle ma set '
                . 'moy_exam = (Select round(sum(note_final*coefficient)/sum(coefficient),2) as moy '
                . 'from dbs_examen_note en, dbs_examen_matiere em '
                . 'where em.idMatiere = en.idMatiere and en.idExamen = em.idExamen and en.idEtudiant = ma.idEtudiant and em.idExamen = ? ) '
                . ' where idAnnee = ? and idEtudiant in '
                . '(Select distinct i.idEtudiant from dbs_inscription i, dbs_examen_note n '
                . 'where n.idEtudiant=i.idEtudiant and i.idFiliere = ? and i.idNiveau = ? and i.idAnnee = ? )'
                . ' ', array($this->input->post("examen"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee")));
        $rs->query('Update dbs_examen set calculMoyexam = 1 where id = ? ', $this->input->post("examen"));
        print json_encode(array("status" => "success"));
    }

    public function examen_calcul_moyenne($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                if ($rs->isAuthorized(4020)) {
                    $data['currentYear'] = $currentYear[0];
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data['rsexamen'] = new RecordSet("Select id, code, idFiliere, idNiveau, isUpdateable, calculMoyannuel, calculMoyexam, pourcentage From dbs_examen where isConfirmed = 1 and idAnnee =?", $currentYear[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/calcul_moyenne', $data, TRUE)));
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

    public function examen_note_session_cancel() {
        $rs = new RecordSet();
        $examen = $this->input->post("examen");
        $mat = $this->input->post("matiere");
        $etudiant = json_decode($this->input->post("etudiant"));
        $n = sizeof($etudiant);
        $where = array(
            'idMatiere' => $mat,
            'idExamen' => $examen,
        );
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array('noteSession' => NULL, 'note_final' => $etudiant[$i]->note1);
                $where['idEtudiant'] = $etudiant[$i]->etudiant;
                $rs->update($data, $where, 'dbs_examen_note');
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function examen_note_session_save() {
        $rs = new RecordSet();
        $examen = $this->input->post("examen");
        $mat = $this->input->post("matiere");
        $etudiant = json_decode($this->input->post("etudiant"));
        $n = sizeof($etudiant);
        $where = array(
            'idMatiere' => $mat,
            'idExamen' => $examen,
        );
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array('noteSession' => $etudiant[$i]->note2, 'note_final' => $etudiant[$i]->notefinale);
                $where['idEtudiant'] = $etudiant[$i]->etudiant;
                $rs->update($data, $where, 'dbs_examen_note');
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function examen_note_get_etudiant_session() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $examen = $this->input->post("examen");
        $matiere = $this->input->post("matiere");
        $res = $rs->sql("SELECT n.idExamen,n.idMatiere, n.idEtudiant , CONCAT(e.nom,' ', e.prenom) AS nompren, 
                            e.email, e.tel, if(noteNormal=null, null, round(noteNormal,2)) as note1, if(noteSession=null, null, round(noteSession,2)) as note2, if(note_final=null, null, round(note_final,2)) as note, matricule
                        FROM  dbs_examen_note n, dbs_etudiant e
                        WHERE e.idInstitution = $idInstitution AND 
                            e.id = n.idEtudiant AND n.idMatiere = $matiere and n.idExamen = $examen");

        print json_encode(array("status" => "success", "records" => $res));
    }

    public function examen_note_session($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data['moyenne'] = $this->config->item('moyenne_validation_matiere');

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
        $data['rsexamen'] = new RecordSet("Select id, code, idFiliere, idNiveau, isUpdateable, calculMoyexam From dbs_examen where isConfirmed = 1 and idAnnee =?", $currentYear[0]->id);
        $rs = new RecordSet();
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($rs->isAuthorized(4002)) {
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/gestion_note_session', $data, TRUE)));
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

    public function examen_update_notes() {
        $rs = new RecordSet();
        $examen = $this->input->post("examen");
        $matiere = $this->input->post("matiere");
        $notes = json_decode($this->input->post("notes"));
        if ($notes) {
            $n = sizeof($notes);
            foreach ($notes as $obj) {
                $where["idEtudiant"] = $obj->idEtudiant;
                $where["idExamen"] = $examen;
                $where["idMatiere"] = $matiere;
                $note = ($obj->note == 'null') ? NULL : $obj->note;
                $updatData = array(
                    "noteNormal" => $note,
                    "note_final" => $note,
                    "updatedOn" => date("Y-m-d")
                );
                $rs->update($updatData, $where, "dbs_examen_note");
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function examen_get_note_normal() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $examen = $rs->escape($this->input->post("examen"));
        $matiere = $rs->escape($this->input->post("matiere"));
        $this->load->library('general');
        $year = $this->input->post("annee");
        $sql = "insert into dbs_examen_note (idEtudiant, idExamen, idMatiere, noteNormal, note_final, updatedOn)
                Select ins.idEtudiant, $examen as idExamen, $matiere as idMatiere, 0  as noteNormal, 0 as note_final, '" . date("Y-m-d") . "' as updatedOn
                    FROM dbs_etudiant e, dbs_inscription ins, dbs_etudiant_matiere em
                    WHERE em.idMatiere = $matiere and em.idEtudiant = e.id and em.idAnnee = ins.idAnnee and e.id = ins.idEtudiant and ins.idAnnee = $year and ins.idFiliere = ? and ins.idNiveau = ?
                    and e.id NOT IN 
                        (SELECT idEtudiant from dbs_examen_note where idExamen = $examen and idMatiere = $matiere)
                ";
        $rs->query($sql, array($this->input->post("filiere"), $this->input->post("niveau")));
        $rs->sql("SELECT n.idExamen,n.idMatiere, n.idEtudiant , CONCAT(e.nom,' ', e.prenom) AS nompren, 
                            e.email, e.tel, if(noteNormal=null, null, round(noteNormal,2)) as note, matricule
                  FROM  dbs_examen_note n, dbs_etudiant e
                  WHERE e.idInstitution = $idInstitution AND 
                      e.id = n.idEtudiant AND n.idMatiere = $matiere and n.idExamen = $examen");

        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function examen_get_matiere() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select id, concat(code," | ",description) as matiere from dbs_matiere m, dbs_examen_matiere em where em.idMatiere = m.id and em.idExamen = ?', array($id));
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function examen_note($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(4019)) {
                    $data['annee'] = $currentYear[0];
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, code, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data['rsexamen'] = new RecordSet("Select id, code, idFiliere, idNiveau, isUpdateable,calculMoyexam From dbs_examen where isConfirmed = 1 and idAnnee =?", $currentYear[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/gestion_note', $data, TRUE)));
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

    public function liste_examen($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(4018)) {
                    $data['dataset'] = $rs->sql('Select e.id, e.code, f.code as filiere, n.description as niveau, date_format(datedebut,"%d/%m/%Y") as datedebut, date_format(datefin, "%d/%m/%Y") as datefin, pourcentage, isConfirmed '
                            . 'from dbs_examen e, dbs_filiere f, dbs_niveau n '
                            . 'Where e.idFiliere = f.id and e.idNiveau = n.id and e.idAnnee = ?', $currentYear[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/examen_liste', $data, TRUE)));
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

    public function examen_annuel_new($ajax = FALSE) {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(4018)) {
                    $data['currentYear'] = $currentYear[0];
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description, code
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data['dataset'] = $rs->sql('Select e.code, f.code as filiere, n.description as niveau from dbs_examen e, dbs_filiere f, dbs_niveau n '
                            . 'Where e.idFiliere = f.id and e.idNiveau = n.id and e.idAnnee = ?', $currentYear[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/examen_new', $data, TRUE)));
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

    public function examen_annuel_save($ajax = FALSE) {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data = array(
            'code' => $this->input->post("code"),
            'idFiliere' => $this->input->post("filiere"),
            'idNiveau' => $this->input->post("niveau"),
            'datedebut' => $rs->toDate($this->input->post("datedebut")),
            'datefin' => $rs->toDate($this->input->post("datefin")),
            'pourcentage' => $this->input->post("pourcentage"),
            'idAnnee' => $this->input->post("annee"),
            "idInstitution" => $idInstitution
        );
        $matiere = json_decode($this->input->post("matiere"));
        $n = sizeof($matiere);
        $id = $rs->insert($data, 'dbs_examen');
        if ($id) {
            if ($n > 0) {
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        'idExamen' => $id,
                        'idMatiere' => $matiere[$i]->id,
                        'coefficient' => $matiere[$i]->coef
                    );
                    $rs->insert($data, 'dbs_examen_matiere');
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function examen_annuel_view($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select e.id, e.code, f.code as filiere, n.description as niveau, date_format(datedebut,"%d/%m/%Y") as datedebut, date_format(datefin, "%d/%m/%Y") as datefin, pourcentage, isConfirmed '
                . 'from dbs_examen e, dbs_filiere f, dbs_niveau n '
                . 'Where e.idFiliere = f.id and e.idNiveau = n.id and e.id = ?', $id);
        $data['examen'] = $res[0];
        $data['matiere'] = $rs->sql('Select m.code, m.description, em.coefficient from dbs_matiere m, dbs_examen_matiere em where em.idMatiere =m.id and em.idExamen =?', $id);
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/examen/examen_view', $data, TRUE)));
        }
    }

    public function examen_annuel_confirm() {
        $rs = new RecordSet();
        $res = $rs->update(array('isConfirmed' => 1), array('id' => $this->input->post("id")), 'dbs_examen');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function examen_annuel_delete() {
        $rs = new RecordSet();
        $res = $rs->delete(array('id' => $this->input->post("id")), 'dbs_examen');
        if ($res) {
            $rs->delete(array('idExamen' => $this->input->post("id")), 'dbs_examen_matiere');
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function matiere_examen_by_filiere_niveau() {
        $rs = new RecordSet();
        $filiere = $this->input->post("filiere");
        $niveau = $this->input->post("niveau");
        $res = $rs->sql('Select id, code, description, coefficient from dbs_matiere where idFiliere = ? and idNiveau = ?', array($filiere, $niveau));
        print json_encode(array("status" => "success", "records" => $res));
    }

    /*
     * parameter  mention 
     * 
     */

    public function gestion_mention_list($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(4015)) {
                $data["dataset"] = $rs->sql("Select * from dbs_mention");
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/para/gestion_mention_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_mention_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(4015)) {
                $res = $rs->sql("Select * from dbs_mention where id = ? ", $this->input->post("id"));
                if ($res) {
                    $data['mention'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="mention_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/para/gestion_mention_edit', $data, TRUE), "footer" => $footer));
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

    public function gestion_mention_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(4015)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="mention_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/para/gestion_mention_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_mention_save() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "noteMini" => $this->input->post("notemini"),
            "noteMax" => $this->input->post("notemax"),
        );
        $status = $rs->insert($data, "dbs_mention");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function gestion_mention_update() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "noteMini" => $this->input->post("notemini"),
            "noteMax" => $this->input->post("notemax"),
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_mention");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function gestion_mention_delete() {
        $rs = new RecordSet();
        $result = $rs->delete(array("id" => $this->input->post("id")), "dbs_mention");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * END para mention
     */

    public function gestion_diplome($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data['displaymode'] = 'tabulaire';
        $data['dd'] = $this->input->post("dd");
        $data['df'] = $this->input->post("df");
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['statut'] = $this->input->post("statut");
        if ($this->input->post("search")) {
            $and = '';
            $para = array($idInstitution);
            if ($data['filiere'] > 0) {
                $para[] = $data['filiere'];
                $and .= ' and d.idFiliere = ? ';
            }
            if ($data['niveau'] > 0) {
                $para[] = $data['niveau'];
                $and .= ' and d.idNiveau = ? ';
            }
            if ($data['statut'] > 0) {
                $para[] = $data['statut'];
                $and .= ' and d.idStatut = ? ';
            } else {
                $and .= ' and d.idStatut > 7 ';
            }

            if ($data['dd'] !== '' && $data['df'] !== '') {
                $para[] = $rs->toDate($data['dd']);
                $para[] = $rs->toDate($data['df']);
                $and .= ' and d.dateSoutenance between ? and ? ';
            }

            $data['dataset'] = $rs->sql('Select d.id, rapportsoutenance, round(moy_finale,2) as moy_finale, round(noteSoutenance,2) as noteSoutenance, round(noteClasse,2)  as noteClasse, mention, 
                                            CONCAT(matricule, " | ", nom," ", prenom) AS etudiant, t.libelle as statut, d.idStatut
                                        From dbs_diplome d, dbs_diplome_statut t, dbs_etudiant e
                                        where d.idEtudiant = e.id and d.idStatut = t.id and d.idInstitution = ? and d.idStatut > 7 ' . $and . '
                                        ORDER BY updatedOn DESC', $para);


            if ($this->input->post("displaymode") == 'pdf') {
                $data['displaymode'] = 'pdf';
                $this->load->library('koriss_report');
                $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                $fields[2] = array("property" => "style='text-align:center;'", "value" => "noteSoutenance");
                $fields[3] = array("property" => "style='text-align:center;'", "value" => "noteClasse");
                $fields[4] = array("property" => "style='text-align:center;'", "value" => "moy_finale");
                $fields[5] = array("property" => "style='text-align:left;'", "value" => "mention");

                $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('etudiant'));
                $header[2] = array("property" => "style='text-align:center;width:70px;'", "value" => $this->lang->line('notesoutenance'));
                $header[3] = array("property" => "style='text-align:center;width:70px;'", "value" => $this->lang->line('noteclasse'));
                $header[4] = array("property" => "style='text-align:center;width:80px;'", "value" => $this->lang->line('notefincycle'));
                $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('mention'));

                $table = $this->koriss_report->generate_table($data['dataset'], $fields, $header, 'class = "table table-bordered"');

                $title = $this->koriss_report->get_rpt_title($this->lang->line('diplomeliste'));
                $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                $note = '<div style="width:100%;">
                        <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                    </div>';

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date . $title . $note . $table);
                $r = $this->koriss_report->generate_pdf();
                $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
            }
        } else {
            $data['dataset'] = $rs->sql('Select d.id, rapportsoutenance, round(moy_finale,2) as moy_finale, round(noteSoutenance,2) as noteSoutenance, round(noteClasse,2)  as noteClasse, mention, 
                                            CONCAT(matricule, " | ", nom," ", prenom) AS etudiant, t.libelle as statut, d.idStatut
                                     From dbs_diplome d, dbs_diplome_statut t, dbs_etudiant e
                                     where d.idEtudiant = e.id and d.idStatut = t.id and d.idInstitution = ? and d.idStatut > 7 
                                     ORDER BY updatedOn DESC LIMIT 0,25
                                    ', $idInstitution);
        }
        if ($ajax) {
            if ($rs->isAuthorized(4012)) {
                $data["rsStatut"] = new RecordSet("Select * From dbs_diplome_statut where id > 7");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                $data['rsperiode'] = new RecordSet("Select pa.id, p.description from dbs_annee_scholaire_periode pa, dbs_periode p
                                                        Where pa.idPeriode = p.id and pa.status = 1 
                                                        ");
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/gestion_diplome', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_diplome_change_status() {
        $rs = new RecordSet();
        $diplome = $rs->jsonToArray($this->input->post("diplome"));
        if ($diplome) {
            foreach ($diplome as $row) {
                $updatData = array(
                    "idStatut" => 9,
                    "updatedOn" => date("Y-m-d"),
                    "updatedBy" => element('idUser', $this->session->userdata('logdata'))
                );
                $rs->update($updatData, array('id' => $row->dip), "dbs_diplome");
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function gestion_diplome_attestation() {
        $this->load->library('koriss_report');
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $rs = new RecordSet();
        $etudiant = '';
        $annnee = '';
        $filiere = '';
        $res = $rs->sql("Select matricule, CONCAT(nom,' ', prenom) AS nompren,
                             a.description as annee,
                            f.description as filiere
                            from dbs_diplome d, dbs_filiere f, dbs_inscription i, dbs_annee_scholaire a, dbs_etudiant e
                            where d.idEtudiant = e.id and d.idFiliere = f.id and i.idEtudiant=e.id and i.idFiliere=f.id and i.idAnnee = a.id 
                                and i.idNiveau=d.idNiveau and d.id = ?
                        ", $this->input->post("id"));
        $this->koriss_report->set_html_header_footer("ex");
        $nom_directeur_etude = $this->config->item("nom_directeur_etude");
        $titre_directeur_etude = $this->config->item("titre_directeur_etude");
        $etablissement_location = $this->config->item("etablissement_location");
        $etablissement_nom = $this->config->item("etablissement_nom");
        $date = date('d/m/Y');
        if ($res) {
            $etudiant = '<b>' . $res[0]->nompren . '</b>, matricule <b>' . $res[0]->matricule . '</b>';
            $annnee = '<b>' . $res[0]->annee . '</b>';
            $filiere = $res[0]->filiere;
        }

        $content = "<div style='padding:30px;'> 
                    <div style='border:5px double #000; padding:10px; font-size:30px; text-align:center; margin-bottom:10px;'><b>ATTESTATION D'ADMISSIBILITE</b></div>
                     <div style='font-size:20px; line-height:1.7;'>
                        <p style='text-align:justify;'> 
                           Je sousigné, <b>$nom_directeur_etude</b>,  $titre_directeur_etude de $etablissement_nom, 
                           atteste que l'étudiant(e) $etudiant, inscrit(e) dans notre établissement au titre de l'année académique $annnee
                           en $filiere est <b>admissible.
                        </p>
                        <p style='text-align:justify;'>
                            L'étudiant(e) sera déclaré(e) definitivement admis(e) après la soutenance de son mémoire de fin de cycle.
                        <p style='text-align:justify;'>
                            En foi de quoi, la présente attestation d'admissibilité lui est délivrée pour servir et valoir ce que de droit 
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
        print json_encode(array("status" => "success", "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function gestion_diplome_retrait($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            $res = $rs->sql("SELECT d.id, matricule, CONCAT(nom,' ', prenom) AS nompren, rapportsoutenance, tel, 
                                n.description as niveau, f.description as filiere, date_format(dateSoutenance,'%d/%m/%Y') as dateSoutenance, date_format(dateRetrait,'%d/%m/%Y') as dateRetrait, observation, picture
                        FROM dbs_filiere f, dbs_niveau n, dbs_etudiant e, dbs_diplome d
                    Where f.id = d.idFiliere and d.idNiveau = n.id and d.idEtudiant = e.id  and d.id = ?", $this->input->post("id"));
            if ($ajax) {
                if ($res) {
                    $data['soutenance'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_diplome_retrait_save(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/gestion_diplome_retrait', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_diplome_retrait_save() {
        $rs = new RecordSet();
        $data = array(
            "idStatut" => 10,
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "dateRetrait" => $rs->toDate($this->input->post("datererait")),
            "observation" => $this->input->post("observation_general")
        );
        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_diplome');
        print json_encode(array("status" => "success"));
    }

    public function moyenne_periodiquea($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            $this->load->library('general');
            $currentPeriode = $this->general->get_scholar_periode();
            if ($currentPeriode) {
                if ($rs->isAuthorized(4009)) {
                    $data["periode"] = $currentPeriode[0];
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data['rsperiode'] = new RecordSet("Select pa.id, p.description from dbs_annee_scholaire_periode pa, dbs_periode p
                                                        Where pa.idPeriode = p.id and pa.status = 1 
                                                        ");
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_periodik', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["status"] = "current_periode";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    /*
     * parameter type de note start 
     * 
     */

    public function type_evaluation_list($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(4011)) {
                $rs = new RecordSet("Select * from dbs_evaluation_type where isDeleted = 0 and idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/para/type_evaluation_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_evaluation_get_all() {
        $rs = new RecordSet("Select * from dbs_unite_enseignement where isDeleted = 0 and idInstitution = ?", element('idInstitution', $this->session->userdata('logdata')));
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function type_evaluation_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(4011)) {
                $res = $rs->sql("Select * from dbs_evaluation_type where id = ?", $this->input->post("id"));
                if ($res) {
                    $data['type_evaluation'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="type_evaluation_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/para/type_evaluation_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("Xstatus" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_evaluation_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(4011)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="type_evaluation_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/para/type_evaluation_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_evaluation_save() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("libelle"),
            "pourcentage" => $this->input->post("pourcentage"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->insert($data, "dbs_evaluation_type");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function type_evaluation_update() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "code" => $this->input->post("code"),
            "libelle" => $this->input->post("libelle"),
            "pourcentage" => $this->input->post("pourcentage"),
            "idInstitution" => $idInstitution
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_evaluation_type");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function type_evaluation_delete() {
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
     * parameter type de note end 
     * 
     */

    public function home($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data["currentYear"] = " ... ";
        if ($currentYear) {
            $y1 = date("Y", strtotime($currentYear[0]->datedebut));
            $y2 = date("Y", strtotime($currentYear[0]->datefin));
            $data["currentYear"] = ($y1 == $y2) ? $y1 : $y1 . "-" . $y2;
        }
        $data["currentPeriode"] = " ... ";

        $currentPeriode = $this->general->get_scholar_periode();
        if ($currentPeriode) {
            $data["currentPeriode"] = $currentPeriode[0]->description;
        }
        $this->lang->load("home", $this->session->userdata('language'));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/home/index', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/resultatscholaire/home/index', $data);
        }
    }

    public function soutenance_list($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
        $data["rsStatut"] = new RecordSet("Select * From dbs_diplome_statut where id < 8");
        $data['displaymode'] = 'tabulaire';
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['dd_dmde'] = date('01/m/Y');
        $data['df_dmde'] = date('t/m/Y');
        $data['dd_soutenance'] = $this->input->post("dd_soutenance");
        $data['df_soutenance'] = $this->input->post("df_soutenance");
        $data['statut'] = $this->input->post("statut");
        if ($this->input->post("search")) {
            $data['dd_dmde'] = $this->input->post("dd_dmde");
            $data['df_dmde'] = $this->input->post("df_dmde");
            $and = '';
            $para = array($idInstitution, $rs->toDate($data['dd_dmde']), $rs->toDate($data['df_dmde']));
            if ($data['filiere'] > 0) {
                $para[] = $data['filiere'];
                $and .= ' and d.idFiliere = ? ';
            }
            if ($data['niveau'] > 0) {
                $para[] = $data['niveau'];
                $and .= ' and d.idNiveau = ? ';
            }
            if ($data['statut'] > 0) {
                $para[] = $data['statut'];
                $and .= ' and d.idStatut = ? ';
            }
            if ($this->input->post("dd_soutenance") !== '' && $this->input->post("df_soutenance") !== '') {
                $para[] = $rs->toDate($data['dd_soutenance']);
                $para[] = $rs->toDate($data['df_soutenance']);
                $and .= ' and d.dateSoutenance between ? and ? ';
            }
            $query = 'Select d.id, date_format(dateDemande, "%d/%m/%Y") as dateDemande, date_format(dateSoutenance, "%d/%m/%Y") as dateSoutenance, idStatut, rapportsoutenance, moy_finale, 
                                            CONCAT(matricule, " | ", nom," ", prenom) AS etudiant, if(noteSoutenance is null, "", round(noteSoutenance, 2)) as noteSoutenance, t.libelle as statut
                                     From dbs_diplome d, dbs_diplome_statut t, dbs_etudiant e
                                     where d.idEtudiant = e.id and d.idStatut = t.id and d.idInstitution = ? and dateDemande between ? and ? and d.idStatut < 8 ' . $and . '
                                     ORDER BY updatedOn DESC
                                    ';
            $data['dataset'] = $rs->sql($query, $para);

            if ($this->input->post("displaymode") == 'pdf') {
                $data['displaymode'] = 'pdf';
                $this->load->library('koriss_report');
                $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "dateDemande");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                $fields[3] = array("property" => "style='text-align:left;'", "value" => "dateSoutenance");
                $fields[4] = array("property" => "style='text-align:center;'", "value" => "noteSoutenance");
                $fields[5] = array("property" => "style='text-align:left;'", "value" => "statut");

                $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datedmde'));
                $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('etudiant'));
                $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('datesoutenance'));
                $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('note'));
                $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('statut'));

                $table = $this->koriss_report->generate_table($data['dataset'], $fields, $header, 'class = "table table-bordered"');

                $title = $this->koriss_report->get_rpt_title($this->lang->line('soutenancelist'));
                $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                $note = '<div style="width:100%;">
                        <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                    </div>';

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($note);
                $this->koriss_report->addContent($table . $div);
                $r = $this->koriss_report->generate_pdf();
                $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
            }
        } else {
            $data['dataset'] = $rs->sql('Select d.id, date_format(dateDemande, "%d/%m/%Y") as dateDemande, date_format(dateSoutenance, "%d/%m/%Y") as dateSoutenance, idStatut, rapportsoutenance, moy_finale, 
                                            CONCAT(matricule, " | ", nom," ", prenom) AS etudiant, if(noteSoutenance is null, "", round(noteSoutenance, 2)) as noteSoutenance, t.libelle as statut
                                     From dbs_diplome d, dbs_diplome_statut t, dbs_etudiant e
                                     where d.idEtudiant = e.id and d.idStatut = t.id and d.idInstitution = ? and d.idStatut < 8
                                     ORDER BY updatedOn DESC LIMIT 0,25
                                    ', $idInstitution);
        }
        if ($ajax) {
            if ($rs->isAuthorized(4014)) {
                $rs = new RecordSet();
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/soutenance', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function soutenance_new($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            if ($ajax) {
                $sql = "Select id, status, dateDebut, datefin,  description "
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
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_soutenance_save(this)">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/soutenance_new', $data, TRUE), "footer" => $footer));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function diplome_attestation_parameter($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            $data['nom_directeur_etude'] = $this->config->item("nom_directeur_etude");
            $data['titre_directeur_etude'] = $this->config->item("titre_directeur_etude");
            $data['etablissement_location'] = $this->config->item("etablissement_location");
            $data['etablissement_nom'] = $this->config->item("etablissement_nom");
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_attestation_save_parameter(this)">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/gestion_diplome_attestation_parameter', $data, TRUE), "footer" => $footer));
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function diplome_attestation_parameter_save() {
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

    public function soutenance_edit($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            $res = $rs->sql("SELECT d.id, matricule, CONCAT(nom,' ', prenom) AS nompren, rapportsoutenance, tel,
                                n.description as niveau, f.description as filiere, date_format(dateDemande,'%d/%m/%Y') as dateDemande, observation, picture
                        FROM dbs_filiere f, dbs_niveau n, dbs_etudiant e, dbs_diplome d
                    Where f.id = d.idFiliere and d.idNiveau = n.id and d.idEtudiant = e.id  and d.id = ?", $this->input->post("id"));
            if ($ajax) {
                if ($res) {
                    $data['soutenance'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_soutenance_update(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/soutenance_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function note_soutenance($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            $res = $rs->sql("SELECT d.id, matricule, CONCAT(nom,' ', prenom) AS nompren, rapportsoutenance, tel, round(noteSoutenance,2) as noteSoutenance,
                                n.description as niveau, f.description as filiere, date_format(dateDemande,'%d/%m/%Y') as dateDemande, date_format(dateSoutenance,'%d/%m/%Y') as dateSoutenance, observation, picture
                        FROM dbs_filiere f, dbs_niveau n, dbs_etudiant e, dbs_diplome d
                    Where f.id = d.idFiliere and d.idNiveau = n.id and d.idEtudiant = e.id  and d.id = ?", $this->input->post("id"));
            if ($ajax) {
                if ($res) {
                    $data['soutenance'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_note_soutenance_save(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/note_soutenance', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function soutenance_moyenne_fin_cycle($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            $data['pourcentage_soutenance'] = $this->config->item("pourcentage_soutenance");
            $data['pourcentage_note_classe'] = $this->config->item("pourcentage_note_classe");

            $res = $rs->sql("SELECT d.id, matricule, CONCAT(nom,' ', prenom) AS nompren, rapportsoutenance, tel, d.idEtudiant, d.idFiliere, d.idNiveau,noteSoutenance,
                                n.description as niveau, f.description as filiere, date_format(dateDemande,'%d/%m/%Y') as dateDemande, date_format(dateSoutenance,'%d/%m/%Y') as dateSoutenance, observation, picture
                        FROM dbs_filiere f, dbs_niveau n, dbs_etudiant e, dbs_diplome d
                    Where f.id = d.idFiliere and d.idNiveau = n.id and d.idEtudiant = e.id  and d.id = ?", $this->input->post("id"));
            if ($ajax) {
                if ($res) {
                    $data['lst_moyenne'] = $rs->sql("SELECT i.idNiveau, CONCAT(a.description,' / ', pd.description) as periode, moy_finale
                                                    From dbs_inscription i, dbs_moyenne_periodique m, dbs_annee_scholaire a, dbs_annee_scholaire_periode p, dbs_periode pd 
                                                    where m.idPeriode = p.id and a.id = p.idAnnee and pd.id = p.idPeriode and p.idAnnee = i.idAnnee and m.idEtudiant = i.idEtudiant and m.idEtudiant = ? and i.idFiliere = ? and idNiveau in 
                                                            (Select distinct t.idNiveau from dbs_titre_diplome_niveau tn, dbs_titre_diplome t where tn.idTitre = t.id and t.idFiliere = i.idFiliere and t.idNiveau = ?)", array($res[0]->idEtudiant, $res[0]->idFiliere, $res[0]->idNiveau));
                    $data['soutenance'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_mf_save(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/soutenance_moyenne_fin_cycle', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function soutenance_moyenne_fin_cycle_save() {
        $rs = new RecordSet();
        $mf = $this->input->post("notefincycle");
        $mention = '-';
        $m = $rs->sql("Select libelle from dbs_mention where $mf between noteMini and noteMax order by noteMini,noteMax limit 0,1 ");
        if ($m) {
            $mention = $m[0]->libelle;
        }
        $data = array(
            "idStatut" => 7,
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "noteClasse" => $this->input->post("note_classe"),
            "moy_finale" => $mf,
            "mention" => $mention,
            "observation" => $this->input->post("observation_general")
        );
        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_diplome');
        print json_encode(array("status" => "success"));
    }

    public function soutenance_moyenne_fin_cycle_edit($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            $data['pourcentage_soutenance'] = $this->config->item("pourcentage_soutenance");
            $data['pourcentage_note_classe'] = $this->config->item("pourcentage_note_classe");

            $res = $rs->sql("SELECT d.id, matricule, CONCAT(nom,' ', prenom) AS nompren, rapportsoutenance, tel, d.idEtudiant, d.idFiliere, d.idNiveau,noteSoutenance,
                                n.description as niveau, f.description as filiere, date_format(dateDemande,'%d/%m/%Y') as dateDemande, date_format(dateSoutenance,'%d/%m/%Y') as dateSoutenance, observation,moy_finale, noteClasse, picture
                        FROM dbs_filiere f, dbs_niveau n, dbs_etudiant e, dbs_diplome d
                    Where f.id = d.idFiliere and d.idNiveau = n.id and d.idEtudiant = e.id  and d.id = ?", $this->input->post("id"));
            if ($ajax) {
                if ($res) {
                    $data['soutenance'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_mf_update(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/soutenance_moyenne_fin_cycle_edit', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function soutenance_moyenne_fin_cycle_update() {
        $rs = new RecordSet();
        $mf = $this->input->post("notefincycle");
        $mention = '-';
        $m = $rs->sql("Select libelle from dbs_mention where $mf between noteMini and noteMax order by noteMini,noteMax limit 0,1");
        if ($m) {
            $mention = $m[0]->libelle;
        }
        $data = array(
            "idStatut" => 7,
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "noteClasse" => $this->input->post("note_classe"),
            "moy_finale" => $mf,
            "mention" => $mention,
            "observation" => $this->input->post("observation_general")
        );
        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_diplome');
        print json_encode(array("status" => "success"));
    }

    public function soutenance_programmation($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($rs->isAuthorized(4014)) {
            $res = $rs->sql("SELECT d.id, matricule, CONCAT(nom,' ', prenom) AS nompren, rapportsoutenance, tel, 
                                n.description as niveau, f.description as filiere, date_format(dateDemande,'%d/%m/%Y') as dateDemande, date_format(dateSoutenance,'%d/%m/%Y') as dateSoutenance, observation, picture
                        FROM dbs_filiere f, dbs_niveau n, dbs_etudiant e, dbs_diplome d
                    Where f.id = d.idFiliere and d.idNiveau = n.id and d.idEtudiant = e.id  and d.id = ?", $this->input->post("id"));
            if ($ajax) {
                if ($res) {
                    $data['soutenance'] = $res[0];
                    $data['jury'] = $rs->sql('Select * from dbs_soutenance_jury where idDiplome = ?', $this->input->post("id"));
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="conf_soutenance_programmation_save(this)">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/soutenance_programmation', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function soutenance_update_note() {
        $rs = new RecordSet();
        $data = array(
            "idStatut" => 5,
            "updatedOn" => date('Y-m-d'),
            "noteSoutenance" => $this->input->post("note"),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "observation" => $this->input->post("observation")
        );
        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_diplome');
        $n = sizeof($this->input->post("nompren"));
        if ($this->input->post("nompren") && $n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array(
                    "idDiplome" => $this->input->post("id"),
                    "nompren" => $this->input->post("nompren")[$i],
                    "role" => $this->input->post("role")[$i],
                    "email" => $this->input->post("email")[$i]
                );
                $rs->insert($data, "dbs_soutenance_jury");
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function soutenance_programmation_save() {
        $rs = new RecordSet();
        $data = array(
            "idStatut" => 3,
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "dateSoutenance" => $rs->toDate($this->input->post("datesoutenance")),
            "observation" => $this->input->post("observation_general")
        );
        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_diplome');
        $n = sizeof($this->input->post("nompren"));
        if ($this->input->post("nompren") && $n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array(
                    "idDiplome" => $this->input->post("id"),
                    "nompren" => $this->input->post("nompren")[$i],
                    "role" => $this->input->post("role")[$i],
                    "email" => $this->input->post("email")[$i]
                );
                $rs->insert($data, "dbs_soutenance_jury");
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function soutenance_save() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $data = array(
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau"),
            "idEtudiant" => $this->input->post("etudiant"),
            "dateDemande" => $rs->toDate($this->input->post("datedmde")),
            "observation" => $this->input->post("observation_general"),
            "idInstitution" => $idInstitution,
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata'))
        );
        $id = $rs->insert($data, 'dbs_diplome');
        $n = sizeof($this->input->post("nompren"));
        if (isset($_FILES["fichier"]) && $_FILES["fichier"]["tmp_name"] !== '') {
            $output_dir = "dbfiles/fichier_soutenance/";
            $ext = pathinfo($_FILES["fichier"]["name"], PATHINFO_EXTENSION);
            $fname = "sout_" . $id . "_." . $ext;
            $error = $_FILES["fichier"]["error"];
            @move_uploaded_file($_FILES["fichier"]["tmp_name"], $output_dir . $fname);
            $rs->update(array("rapportsoutenance" => $fname), array("id" => $id), "dbs_diplome");
        }
        print json_encode(array("status" => "success"));
    }

    public function soutenance_update() {
        $rs = new RecordSet();
        $data = array(
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "dateDemande" => $rs->toDate($this->input->post("datedmde")),
            "observation" => $this->input->post("observation_general")
        );
        $rs->update($data, array('id' => $this->input->post("id")), 'dbs_diplome');
        if (isset($_FILES["fichier"]) && $_FILES["fichier"]["tmp_name"] !== '') {
            $output_dir = "dbfiles/fichier_soutenance/";
            $ext = pathinfo($_FILES["fichier"]["name"], PATHINFO_EXTENSION);
            $fname = "sout_" . $this->input->post("id") . "_." . $ext;
            $error = $_FILES["fichier"]["error"];
            move_uploaded_file($_FILES["fichier"]["tmp_name"], $output_dir . $fname);
            $rs->update(array("rapportsoutenance" => $fname), array("id" => $this->input->post("id")), "dbs_diplome");
        }
        print json_encode(array("status" => "success"));
    }

    public function soutenance_recherche() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $dateDebut = date('Y-m-01');
        if ($this->input->post("dateDebut")) {
            $dateDebut = $rs->toDate($this->input->post("dateDebut"));
        }
        $dateFin = date('Y-m-t');
        if ($this->input->post("dateFin")) {
            $dateFin = $rs->toDate($this->input->post("dateFin"));
        }
        $para = array($this->input->post("filiere"), $this->input->post("niveau"), $dateDebut, $dateFin);
        $res = $rs->sql("SELECT s.id, matricule, CONCAT(nom,' ', prenom) AS nompren, note, fichierjoint,
                                n.description as niveau, f.description as filiere, date_format(dateSoutenance,'%d/%m/%Y') as dateSoutenance
                        FROM dbs_filiere f, dbs_niveau n, dbs_etudiant e, dbs_soutenance s
                    Where f.id = s.idFiliere and s.idNiveau = n.id and s.idEtudiant = e.id  and f.id = ? and n.id = ? and dateSoutenance Between ? and ? ", $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function soutenance_delete() {
        $path = "dbfiles/fichier_soutenance/" . $this->input->post("rapport");
        if ($this->input->post("rapport") !== '' && file_exists($path)) {
            unlink($path);
        }
        $rs = new RecordSet();
        $res = $rs->delete(array("id" => $this->input->post("id")), "dbs_diplome");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function soutenance_change_statut() {
        $rs = new RecordSet();
        $rs->update(array(
            'idStatut' => $this->input->post("statut"),
            "updatedOn" => date('Y-m-d'),
            "updatedBy" => element('idUser', $this->session->userdata('logdata'))
                ), array('id' => $this->input->post("id")), 'dbs_diplome');
        print json_encode(array("status" => "success"));
    }

    public function soutenance_jury_delete() {
        $rs = new RecordSet();
        $rs->delete(array('id' => $this->input->post("id")), 'dbs_soutenance_jury');
        print json_encode(array("status" => "success"));
    }

    public function soutenance_download_file() {
        $file = "dbfiles/fichier_soutenance/" . $this->uri->segment(3);
        if ($this->uri->segment(3) !== '' && file_exists($file)) {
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
            exit();
        }
    }

    public function soutenance_fichierjoint_delete() {
        $rs = new RecordSet();
        $path = "dbfiles/fichier_soutenance/" . $this->input->post("rapportsoutenance");
        if ($this->input->post("rapportsoutenance") !== '' && file_exists($path)) {
            unlink($path);
        }
        $where = array("id" => $this->input->post("id"));
        $res = $rs->update(array("rapportsoutenance" => ""), $where, "dbs_diplome");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function get_list_evaluation() {
        $rs = new RecordSet();
        $rs->sql("SELECT id, code  FROM dbs_evaluation
                  WHERE idMatiere = ? AND idAnnee_periode = ? 
                ", array($this->input->post("matiere"), $this->input->post("periode"))
        );
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function etudiant_get_list() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($this->input->post("matricule") == '') {
            $year = ($this->input->post("annee") == 'cancel') ? 0 : $this->input->post("annee");
            $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture
                  FROM dbs_etudiant e, dbs_inscription ins
                  WHERE e.id = ins.idEtudiant AND e.idInstitution = $idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idAnnee = ? 
                ", array($this->input->post("filiere"), $this->input->post("niveau"), $year)
            );
        } else {
            $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture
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

    public function ue_get_etudiant_session() {
        $rs = new RecordSet();
        $ue = $this->input->post("ue");
        $annee = $this->input->post("annee");
        $mat = $this->input->post("matiere");
        $niveau = $this->input->post("niveau");
        $periode = $this->input->post("periode");
        $filiere = $this->input->post("filiere");
        $min_moy_ue = $this->input->post("min_moy_ue");
        $min_moy_mat = $this->input->post("min_moy_mat");
        $para = array($ue, $periode, $mat, $annee, $filiere, $niveau);
        $and = '';
        if ($this->input->post("option") == '1') {
            $and = ' and mue.moy_normal < ? and em.moy_normal < ?';
            $para[] = $min_moy_ue;
            $para[] = $min_moy_mat;
        }
        $query = 'Select mue.idEtudiant, matricule, CONCAT(e.nom," ",e.prenom) as nompren,
                    	mue.moy_normal moy_ue, 	em.moy_normal as note1, ifnull(em.moy_session,"") as note2, em.moy_finale
                  From dbs_moyenne_ue mue, dbs_etudiant e, dbs_etudiant_matiere em, dbs_inscription ins
                  Where mue.idEtudiant = e.id and mue.idUe = ? and mue.idPeriode = ? and e.id = em.idEtudiant and em.idMatiere = ? and em.idAnnee = ? 
                    and ins.idEtudiant =e.id and ins.idFiliere = ? and ins.idNiveau = ? and ins.idAnnee = em.idAnnee
                ' . $and;
        $res = $rs->sql($query, $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function note_session_cancel() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $mat = $this->input->post("matiere");
        $etudiant = json_decode($this->input->post("etudiant"));
        $n = sizeof($etudiant);
        $where = array(
            'idMatiere' => $mat,
            'idAnnee' => $annee,
        );
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array('moy_session' => NULL, 'moy_finale' => $etudiant[$i]->note1);
                $where['idEtudiant'] = $etudiant[$i]->etudiant;
                $rs->update($data, $where, 'dbs_etudiant_matiere');
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function note_session_save() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $mat = $this->input->post("matiere");
        $etudiant = json_decode($this->input->post("etudiant"));
        $n = sizeof($etudiant);
        $where = array(
            'idMatiere' => $mat,
            'idAnnee' => $annee,
        );
        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                $data = array('moy_session' => $etudiant[$i]->note2, 'moy_finale' => $etudiant[$i]->notefinale);
                $where['idEtudiant'] = $etudiant[$i]->etudiant;
                $rs->update($data, $where, 'dbs_etudiant_matiere');
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function session_rattrapage($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentPeriode = $this->general->get_scholar_periode();
        $data['moyenne'] = $this->config->item('moyenne_validation_matiere');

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
            if ($currentPeriode) {
                $data['currentPeriode'] = $currentPeriode[0];
                if ($rs->isAuthorized(4010)) {
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/gestion_note_session', $data, TRUE)));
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

    public function gestion_note_session($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentPeriode = $this->general->get_scholar_periode();
        $data['moyenne'] = $this->config->item('moyenne_validation_matiere');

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
            if ($currentPeriode) {
                $data['currentPeriode'] = $currentPeriode[0];
                if ($rs->isAuthorized(4010)) {
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/gestion_note_session', $data, TRUE)));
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

    public function get_matiere_and_ue() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array($idInstitution, $this->input->post("niveau"), $this->input->post("filiere"));
        $matiere = $rs->sql("Select id,code,description, idUe From dbs_matiere m "
                . " Where idInstitution = ? and idNiveau = ? and idFiliere = ?", $para);

        $para = array($idInstitution, $this->input->post("niveau"), $this->input->post("filiere"));
        $ue = $rs->sql("Select distinct ue.id, ue.description From dbs_matiere m, dbs_unite_enseignement ue "
                . " Where m.idUe = ue.id and m.idInstitution = ? and idNiveau = ? and idFiliere = ?", $para);

        print json_encode(array("status" => "success", "matiere" => $matiere, "ue" => $ue));
    }

    public function cancel_all_moyenne_ue_periodik() {
        $para = array($this->input->post("ue"), $this->input->post("periode"));
        $rs = new RecordSet();
        $res = $rs->query("Delete from dbs_moyenne_ue where idUe = ? and idPeriode =?", $para);
        if ($res) {
            $rs->query('Update dbs_etudiant_matiere set isUpdatable  = 1 where idMatiere in '
                    . '(Select distinct id from dbs_matiere where idUe = ? )', $this->input->post("ue"));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function get_list_ue_by_filiere_niveau() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $periode = $this->input->post("periode");
        $para = array($idInstitution, $this->input->post("niveau"), $this->input->post("filiere"), $periode);
        $res = $rs->sql("Select distinct ue.id, ue.description From dbs_matiere m, dbs_unite_enseignement ue "
                . " Where m.idUe = ue.id and m.idInstitution = ? and idNiveau = ? and idFiliere = ? and m.idPeriode = ?", $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function get_moyenne_ue() {
        $para = array(
            $this->input->post("ue"),
            $this->input->post("periode"),
            $this->input->post("niveau"),
            $this->input->post("annee"),
            $this->input->post("filiere")
        );
        $rs = new RecordSet("SELECT i.idEtudiant, m.isUpdatable, matricule, CONCAT(nom,' ',prenom) as nompren, tel, round(moy_finale,2) as moy_finale
                             FROM dbs_etudiant e, dbs_inscription i, dbs_moyenne_ue m
                             where e.id = i.idEtudiant and m.idEtudiant = e.id and  m.idUe = ? and m.idPeriode = ? and i.idNiveau = ? and i.idAnnee = ? and i.idFiliere = ?
                            ", $para);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            $ue = $this->input->post("ue");
            $periode = $this->input->post("periode");
            $annee = $this->input->post("annee");
            $niveau = $this->input->post("niveau");
            $filiere = $this->input->post("filiere");
            $res = $rs->sql('Select distinct m.id, code, description  from dbs_matiere m, dbs_etudiant_matiere em, dbs_annee_scholaire_periode p
                            where p.idPeriode = m.idPeriode and p.id = ? and m.id = em.idMatiere and m.idUe = ? and m.idFiliere = ? and m.idNiveau = ? and em.idAnnee = ? and em.moy_finale is null
                            ', array($periode, $ue, $filiere, $niveau, $annee));
            if ($res) {
                print json_encode(array("status" => "moyenne_not_calculer", "records" => $res));
            } else {
                $para = array($filiere, $periode, $ue, $niveau);
                $res = $rs->sql('Select m.id, m.description, m.code, coefficient from dbs_matiere m, dbs_annee_scholaire_periode p '
                        . 'where m.idPeriode = p.idPeriode and idFiliere = ? and p.id = ? and idUe = ?  and idNiveau = ?', $para);
                print json_encode(array("status" => "conf_calcul", "records" => $res));
            }
        }
    }
    
    public function cancel_moyenne_ue_all() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $niveau = $this->input->post("niveau");
        $filiere = $this->input->post("filiere");
        $periode = $this->input->post("periode");
        
        $rs->query("Delete from dbs_moyenne_ue where idPeriode = ? and idAnnee = ? and idEtudiant "
                . "IN (Select idEtudiant From dbs_inscription i "
                . " Where i.idAnnee = ? and i.idFiliere = ? and i.idNiveau = ? ) ", 
                array($periode, $annee, $annee, $filiere, $niveau));

        $rs->query('Update dbs_etudiant_matiere set isUpdatable  = 1 where idMatiere in '
                        . '(Select distinct id from dbs_matiere where  idPeriode = ? and idNiveau = ? and idFiliere = ?)', 
                 array($periode, $niveau, $filiere));
        
        print json_encode(array("status" => "success"));
    }

    public function generate_moyenne_ue_all() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $niveau = $this->input->post("niveau");
        $filiere = $this->input->post("filiere");
        $periode = $this->input->post("periode");
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        
        $para = array($idInstitution, $this->input->post("niveau"), $this->input->post("filiere"), $periode);
        $ue_liste = $rs->sql("Select distinct ue.id From dbs_matiere m, dbs_unite_enseignement ue "
                . " Where m.idUe = ue.id and m.idInstitution = ? and idNiveau = ? and idFiliere = ? and m.idPeriode = ?", $para);

        if ($ue_liste) {
            foreach ($ue_liste as $row_ue) {
                $res = $rs->query("Delete from dbs_moyenne_ue where idUe = ? and idPeriode =?", array($row_ue->id, $periode));
                $query = "insert into dbs_moyenne_ue  (idEtudiant, idUe, idPeriode, idAnnee, moy_auto, moy_normal, moy_finale)
                            SELECT em.idEtudiant, $row_ue->id as idUe,  $periode as idPeriode, $annee as idAnnee, 
                                round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_1, 
                                round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_2, 
                                round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_3
                            FROM dbs_etudiant_matiere em, dbs_matiere m, dbs_inscription ins
                            WHERE ins.idEtudiant = em.idEtudiant and ins.idFiliere = m.idFiliere and ins.idNiveau = m.idNiveau and ins.idAnnee = ? and  em.idMatiere = m.id and m.idUe = ? and m.idNiveau = ? and m.idFiliere = ? and m.idPeriode = ?
                            GROUP BY em.idEtudiant
                            ";
                $rs->query($query, array($annee, $row_ue->id, $niveau, $filiere, $periode));
                $rs->query('Update dbs_etudiant_matiere set isUpdatable  = 0 where idMatiere in '
                        . '(Select distinct id from dbs_matiere where idUe = ? )', $row_ue->id);
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function generate_moyenne_ue() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $ue = $this->input->post("ue");
        $niveau = $this->input->post("niveau");
        $filiere = $this->input->post("filiere");
        $periode = $this->input->post("periode");


        $query = "Insert into dbs_moyenne_ue  (idEtudiant, idUe, idPeriode, idAnnee, moy_auto, moy_normal, moy_finale)
                SELECT em.idEtudiant, $ue as idUe,  $periode as idPeriode, $annee as idAnnee, 
                    round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_1, 
                    round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_2, 
                    round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_3
                FROM dbs_etudiant_matiere em, dbs_matiere m, dbs_inscription ins
                WHERE ins.idEtudiant = em.idEtudiant and ins.idFiliere = m.idFiliere and ins.idNiveau = m.idNiveau and ins.idAnnee = ? and  em.idMatiere = m.id and m.idUe = ? and m.idNiveau = ? and m.idFiliere = ? and m.idPeriode = ?
                GROUP BY em.idEtudiant
                ";
        $rs->query($query, array($annee, $ue, $niveau, $filiere, $periode));
        $rs->query('Update dbs_etudiant_matiere set isUpdatable  = 0 where idAnnee = ? and idPeriode = ? and idMatiere in '
                . '(Select distinct id from dbs_matiere where idUe = ? )', array($annee, $periode, $ue));

        $res = $rs->sql("SELECT i.idEtudiant, m.isUpdatable, matricule, CONCAT(nom,' ',prenom) as nompren, tel, round(moy_finale,2) as moy_finale
                             FROM dbs_etudiant e, dbs_inscription i, dbs_moyenne_ue m
                             where e.id = i.idEtudiant and m.idEtudiant = e.id and i.idNiveau = ? and m.idPeriode = ? and i.idAnnee = ? and i.idFiliere = ?
                             and m.idUe = ?
                            ", array($niveau, $periode, $annee, $filiere, $ue));

        print json_encode(array("status" => "success", "records" => $res));
    }

    public function update_moyenne_periodik_ue() {
        //get_object_vars
        $rs = new RecordSet();
        $obj_moy = $rs->jsonToArray($this->input->post("moyenne"));
        if ($obj_moy) {
            $n = sizeof($obj_moy["rs"]);
            //$updatData = array( "updatedOn" => date("Y-m-d"));
            for ($i = 0; $i < $n; $i++) {
                $obj = $obj_moy ['rs'][$i];
                $where["idUe"] = $obj->ue;
                $where["idEtudiant"] = $obj->etudiant;
                $where["idPeriode"] = $this->input->post("periode");
                $updatData["moy_finale"] = $updatData["moy_normal"] = $obj->moyenne;
                $rs->update($updatData, $where, "dbs_moyenne_ue");
            }
        }
        print json_encode(array("status" => "success"));
    }

    /*
     * Transaction start here
     * 
     */

    public function matiere_get_by_niv_filiere() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $para = array($idInstitution, $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("periode"));

        $res = $rs->sql("Select m.*, concat(m.code,' | ',m.description) as description, u.description as ue From dbs_matiere m, dbs_unite_enseignement u "
                . " Where m.idUe = u.id and m.idInstitution = ? and idNiveau = ? and idFiliere = ? and m.idPeriode = ?", $para);

        print json_encode(array("status" => "success", "records" => $res));
    }

    public function evaluation($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['moyenne'] = $this->config->item('moyenne_validation_matiere');

        $rs = new RecordSet();

        $sql = "Select id, datedebut, datefin,  description "
                . "From dbs_annee_scholaire "
                . "Where idInstitution =  $idInstitution  "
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
        $data["rsperiode"] = new RecordSet("Select id, description, idNiveau
                                                        From dbs_periode
                                                        Where idInstitution = ?
                                                        Order by description", $idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(4004)) {
                $rs = new RecordSet();
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/evaluation', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function evaluation_recherche() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array($idInstitution, $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee"), $this->input->post("periode"));
        $and = '';
        $res = $rs->sql("SELECT e.id, e.code, f.description as filiere, n.description as niveau, m.description as matiere, fichierExterne,
                                date_format(dateComposition,'%d/%m/%Y') as dateComposition, isUpdateable, fichierExterne
                        FROM dbs_evaluation e, dbs_filiere f, dbs_niveau n, dbs_matiere m
                        WHERE e.idMatiere = m.id and m.idFiliere = f.id and m.idNiveau = n.id and e.idInstitution = ? and m.idFiliere = ? and m.idNiveau = ? and e.idAnnee = ? and e.idPeriode = ? 
                        ", $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function download_evaluation_file() {
        $file = "dbfiles/evaluation_file/" . $this->uri->segment(3);
        if ($this->uri->segment(3) !== '' && file_exists($file)) {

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
            exit();
        }
    }

    public function edit_evaluation($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            if ($rs->isAuthorized(4004)) {

                $data = $rs->getFormdata(array("target", "datecom", "codeev", "codemat", "clas", "exF"));
                $data["rsclasse"] = new RecordSet("Select id, description, idNiveau, nbreplace
                                            From dbs_classe
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $data["rsMatiere"] = new RecordSet("Select id, code, description
                                            From dbs_matiere
                                            Where isDeleted = 0 And idInstitution = ?
                                            ", $idInstitution);
                $ext = ($this->input->post("exF") == "") ? '<a id="del_link_file" onclick="select_file()" style="float:left;" class="btn btn-primary" hreh="javascript:"> ' . $this->lang->line("addfile") . '</a>' : '<a id="del_link_file" onclick="conf_delete_linked_file(this)"  data-target="' . $this->input->post("exF") . '" style="float:left;" class="btn btn-danger" href="javascript:" >' . $this->lang->line("deletelinkfile") . '</a>';
                $footer = $ext . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateRecord()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/evaluation_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function delete_evaluation_file() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $path = "dbfiles/evaluation_file/" . $this->input->post("target_doc");

        if ($this->input->post("target_doc") !== '' && file_exists($path)) {
            unlink($path);
        }

        $where = array(
            "id" => $this->input->post("target_code"),
            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $res = $rs->update(array("fichierExterne" => ""), $where, "dbs_evaluation");

        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    function evaluation_upload_file_in($target_code) {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $output_dir = "dbfiles/evaluation_file/";

        if (isset($_FILES["avatar_file"]) && $_FILES["avatar_file"]["error"] == 0) {
            $ext = substr(strrchr($_FILES["avatar_file"]["name"], '.'), 1);
            $error = $_FILES["avatar_file"]["error"];
            $fileName = "ev_" . date("YmdHis") . "." . $ext;
            move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $output_dir . $fileName);
            $rs = new RecordSet();
            $where = array(
                "id" => $target_code,
                "idInstitution" => $idInstitution
            );

            $res = $rs->update(array("fichierExterne" => $fileName), $where, "dbs_evaluation");

            //if($res){
            return $fileName;
            //}  else {
            //  print json_encode(array("status" => "fail"));
            //}
        } else {
            return FALSE;
        }
    }

    public function evaluation_upload_file() {
        $res = $this->evaluation_upload_file_in($this->input->post("target_code"));
        if ($res) {
            print json_encode(array("status" => "success", "filename" => $res));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function validate_evaluation_code() {
        $rs = new RecordSet();
        $value = $this->input->post("value");
        $target = $this->input->post("target_code");
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $para[] = $value;
        $sql = "SELECT id FROM dbs_evaluation  
                            WHERE code = ? AND idInstitution = $idInstitution ";
        if ($target != "") {
            $sql = "SELECT id FROM dbs_evaluation  
                            WHERE code = ? AND id != ? AND idInstitution = $idInstitution ";
            $para[] = $target;
        }

        $rs->sql($sql, $para);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    public function new_evaluation($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            if ($rs->isAuthorized(4004)) {
                $this->load->library('general');
                $annee = $this->general->get_scholar_year();
                $data["currentYear"] = " ... ";
                if ($annee) {
                    $data["currentYear"] = $annee[0];
                    $data["rsperiode"] = new RecordSet("Select p.id, p.description, idNiveau 
                                                        From dbs_annee_scholaire_periode ap, dbs_periode p 
                                                        Where p.id = ap.idPeriode and status = 1 and idAnnee = ? 
                                                        ", $annee[0]->id);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["rsniveau"] = new RecordSet("Select id, description
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["rsTypeevaluation"] = new RecordSet("Select *
                                                        From dbs_evaluation_type
                                                        Where idInstitution = ?", $idInstitution);
                    $ext = '<a id="del_link_file" onclick="select_file()" style="float:left;" class="btn btn-warning" hreh="javascript:"> ' . $this->lang->line("addfile") . '</a>';
                    $footer = $ext . ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_evaluation()">' . $this->lang->line('save') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/evaluation_new', $data, TRUE), "footer" => $footer));
                } else {
                    $data["status"] = "current_periode";
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function savenew_evaluation() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data = array(
            "idAnnee" => $this->input->post("annee"),
            "idPeriode" => $this->input->post("periode"),
            "idMatiere" => $this->input->post("matiere"),
            "idType" => $this->input->post("type"),
            "code" => $this->input->post("code"),
            "dateComposition" => $rs->toDate($this->input->post("datecomposition")),
            "idInstitution" => $idInstitution,
            "createdBy" => element('idUser', $this->session->userdata('logdata'))
        );
        $status = $rs->insert($data, "dbs_evaluation");
        if ($status) {
            $res = $rs->sql('Select count(*)+1 as n from dbs_evaluation where idAnnee = ? and idPeriode = ? and idMatiere=?  ', array($this->input->post("annee"), $this->input->post("periode"), $this->input->post("matiere")));
            if ($res) {
                if ($res[0]->n < 10) {
                    $res[0]->n = '0' . $res[0]->n;
                }
                $rs->query('update dbs_evaluation set code = ? where id = ?', array($this->input->post("code_evaluation") . $res[0]->n, $status));
            }
            $this->evaluation_upload_file_in($status);
            print json_encode(array("status" => "success", "id" => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_evaluation() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($this->input->post("doc") != "") {
            $path = "dbfiles/evaluation_file/" . $this->input->post("doc");
            if (file_exists($path)) {
                @unlink($path);
            }
        }
        $where = array(
            "id" => $this->input->post("id"),
            "idInstitution" => $idInstitution
        );
        $rs->delete($where, "dbs_evaluation");
        $where = array(
            "idEvaluation" => $this->input->post("id")
        );
        $rs->delete($where, "dbs_note");
        print json_encode(array("status" => "success"));
    }

    public function gestion_note($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(4007)) {
                    $data['idAnnee'] = $currentYear[0]->id;
                    $data["rsperiode"] = new RecordSet("Select p.id, p.description, idNiveau 
                                                        From dbs_annee_scholaire_periode ap, dbs_periode p 
                                                        Where p.id = ap.idPeriode and status = 1 and idAnnee = ? 
                                                        ", $currentYear[0]->id);
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/gestion_note', $data, TRUE)));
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

    public function note_get_matiere_evaluation() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array($idInstitution, $this->input->post("niveau"), $this->input->post("periode"), $this->input->post("filiere"));
        $matiere = $rs->sql("Select m.*, u.description as ue From dbs_matiere m, dbs_unite_enseignement u "
                . " Where m.idUe = u.id and m.idInstitution = ? and idNiveau = ? and idPeriode = ? and idFiliere = ?  ", $para);
        $evaluation = $rs->sql("Select e.id, e.code, e.idMatiere, isUpdateable From  dbs_evaluation e, dbs_matiere m  "
                . " Where e.idMatiere = m.id and m.idInstitution = ? and m.idNiveau = ? and m.idPeriode = ? and m.idFiliere = ? ", $para);
        print json_encode(array("status" => "success", "matiere" => $matiere, "evaluation" => $evaluation));
    }

    public function saisie_note_get_list_etudiant() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $idEval = $rs->escape($this->input->post("evaluation"));
        $this->load->library('general');
        $year = $this->input->post("idAnnee");
        $sql = "insert into dbs_note (idEtudiant, idEvaluation, note, updatedOn)
                Select ins.idEtudiant, $idEval as idEvaluation, 0  as note, '" . date("Y-m-d") . "' as updatedOn
                    FROM dbs_etudiant e, dbs_inscription ins, dbs_etudiant_matiere em
                    WHERE em.idMatiere = ? and em.idEtudiant = e.id and em.idAnnee = ins.idAnnee and e.id = ins.idEtudiant and ins.idAnnee = $year and ins.idFiliere = ? and ins.idNiveau = ?
                    and e.id NOT IN 
                        (SELECT idEtudiant from dbs_note where idEvaluation = $idEval)
                ";
        $rs->query($sql, array($this->input->post("matiere"), $this->input->post("filiere"), $this->input->post("niveau")));
        $rs->sql("SELECT n.idEvaluation, n.idEtudiant , CONCAT(e.nom,' ', e.prenom) AS nompren, 
                            e.email, e.tel, if(note=null, null, round(note,2)) as note, matricule
                  FROM  dbs_note n, dbs_etudiant e
                  WHERE e.idInstitution = $idInstitution AND n.isUpdateable = 1 AND 
                      e.id = n.idEtudiant AND n.idEvaluation = $idEval");

        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function update_notes() {
        $rs = new RecordSet();
        $obj_note = $rs->jsonToArray($this->input->post("notes"));
        if ($obj_note) {
            $n = sizeof($obj_note["rs"]);
            for ($i = 0; $i < $n; $i++) {
                $obj = $obj_note ['rs'][$i];
                $where["idEtudiant"] = $obj->idEtudiant;
                $where["idEvaluation"] = $obj->idEvaluation;
                $updatData = array("note" => ($obj->note == 'null') ? NULL : $obj->note,
                    "updatedOn" => date("Y-m-d")
                );
                $rs->update($updatData, $where, "dbs_note");
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function moyenne_periodique_ue($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                if ($rs->isAuthorized(4009)) {
                    $data["annee"] = $currentYear[0];
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["rsperiode"] = new RecordSet("Select p.id, p.description, idNiveau 
                                                        From dbs_annee_scholaire_periode ap, dbs_periode p 
                                                        Where p.id = ap.idPeriode and status = 1 and idAnnee = ? 
                                                        ", $currentYear[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_periodique_ue', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["status"] = "current_periode";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function moyenne_periodique_matiere($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                if ($rs->isAuthorized(4009)) {
                    $data["annee"] = $currentYear[0];
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["rsperiode"] = new RecordSet("Select p.id, p.description, idNiveau 
                                                        From dbs_annee_scholaire_periode ap, dbs_periode p 
                                                        Where p.id = ap.idPeriode and status = 1 and idAnnee = ? 
                                                        ", $currentYear[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_periodique_matiere', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["status"] = "current_periode";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function moyenne_periodique($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();
        if ($ajax) {
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                if ($rs->isAuthorized(4009)) {
                    $data["annee"] = $currentYear[0];
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $data["rsperiode"] = new RecordSet("Select p.id, p.description, idNiveau 
                                                        From dbs_annee_scholaire_periode ap, dbs_periode p 
                                                        Where p.id = ap.idPeriode and status = 1 and idAnnee = ? 
                                                        ", $currentYear[0]->id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_periodik', $data, TRUE)));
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

    public function moyenne_matiere_periodique($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $this->load->library('general');
        $currentPeriode = $this->general->get_scholar_periode();

        $rs = new RecordSet();
        if ($ajax) {
            if ($currentPeriode) {
                if ($rs->isAuthorized(4009)) {
                    $data['periode'] = $currentPeriode[0];
                    $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $btn_import = '<div class="btn-group fl">
                      <button disabled type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-file-excel-o"></i> ' . $this->lang->line('importation') . '  <span class="caret"></span>
                      </button>
                      <ul class="dropdown-menu" role="menu">
                          <li><a onclick="mmp_import_select_file()" href="javascript:"><i class="fa fa-upload"></i> ' . $this->lang->line('importer') . '</a></li>
                         <li class="divider"></li>
                         <li><a onclick="download_template_mmp()" href="javascript:"><i class="fa fa-download"></i> ' . $this->lang->line('template') . '</a></li>
                      </ul>
                    </div>';
                    $btn_gen = '<button  onclick="conf_generateallmoyennedis(this)" class="btn vd_btn vd_btn-bevel vd_bg-blue font-semibold fl"><i class="fa fa-magic"></i> ' . $this->lang->line('generateallmoyennedis') . '</button>';
                    $btn_cal = $btn_gen . '<button id="btn_generate_moyenne_matiere" onclick="generate_moyenne_matiere(this)" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold hide"><i class="fa fa-send"></i> ' . $this->lang->line('calcul') . '</button>';
                    $footer = '<button  id="btn_cancel_moyenne" onclick="cancel_all_moyenne(this)" class="btn btn-warning hide"> <i class="fa fa-times"></i> ' . $this->lang->line('cancel_moyenne') . '</button>
                                ' . $btn_cal;

                    print json_encode(array("status" => "success", "footer" => $footer, "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_matiere_periodik', $data, TRUE)));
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

    public function moyenne_ue_periodique($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $this->load->library('general');
        $currentPeriode = $this->general->get_scholar_periode();

        $rs = new RecordSet();
        if ($ajax) {
            if ($currentPeriode) {
                if ($rs->isAuthorized(4009)) {
                    $data['periode'] = $currentPeriode[0];
                    $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                    $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
                    $data["rsfiliere"] = new RecordSet("Select id, description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                    $btn_gen = '<button  onclick="conf_generateallmoyenneue(this)" class="btn vd_btn vd_btn-bevel vd_bg-blue font-semibold fl"><i class="fa fa-magic"></i> ' . $this->lang->line('generateallmoyenneue') . '</button>';
                    $btn_cal = $btn_gen . '<button id="btn_generate_moyenne_ue" onclick="generate_moyenne_ue(this)" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold hide"><i class="fa fa-send"></i> ' . $this->lang->line('calcul') . '</button>';
                    $footer = '<button  id="btn_cancel_moyenne" onclick="cancel_all_moyenne_ue(this)" class="btn btn-warning hide">' . $this->lang->line('cancel_moyenne') . '</button>' . $btn_cal;
                    print json_encode(array("status" => "success", "footer" => $footer, "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_ue', $data, TRUE)));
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

    public function get_moyenne_matiere_periodik() {
        $para = array(
            $this->input->post("niveau"),
            $this->input->post("annee"),
            $this->input->post("filiere"),
            $this->input->post("matiere")
        );
        $rs = new RecordSet("SELECT i.idEtudiant, m.isUpdatable, matricule, CONCAT(nom,' ',prenom) as nompren, tel, round(moy_finale,2) as moy_finale
                             FROM dbs_etudiant e, dbs_inscription i, dbs_etudiant_matiere m
                             where e.id = i.idEtudiant and m.idEtudiant = e.id and i.idNiveau = ? and m.idAnnee = i.idAnnee and m.moy_finale is not null and i.idAnnee = ? and i.idFiliere = ? and m.idMatiere = ? 
                            ", $para);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            $rsNote = $rs->sql("SELECT code FROM dbs_evaluation e
                      WHERE idAnnee = ? and idPeriode = ? AND e.idMatiere = ?
                      ", array($this->input->post("annee"), $this->input->post("periode"), $this->input->post("matiere")));
            print json_encode(array("status" => "noyetcalculated", "records" => $rsNote));
        }
    }
    
    public function cancel_all_moyenne_periodik() {
        $para = array($this->input->post("matiere"), $this->input->post("annee"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
        $rs = new RecordSet();
        $res = $rs->query("Update dbs_etudiant_matiere set moy_finale = null, moy_session = null, moy_auto = null, moy_normal = null "
                . " where idMatiere = ? and idAnnee= ? AND idEtudiant "
                . "IN (SELECT id From dbs_etudiant e, dbs_inscription ins where ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ?) ", $para);
        if ($res) {
            $where = array(
                "idPeriode" => $this->input->post("periode"),
                "idAnnee" => $this->input->post("annee"),
                "idMatiere" => $this->input->post("matiere")
            );
            $rs->update(array("isUpdateable" => 1), $where, "dbs_evaluation");
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function cancel_moyenne_matiere_all() {
        $rs = new RecordSet();
        $para = array($this->input->post("annee"), $this->input->post("annee"),  $this->input->post("filiere"),$this->input->post("niveau"), 
            $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("periode"));
        $rs->query("Update dbs_etudiant_matiere set moy_finale = null, moy_session = null, moy_auto = null, moy_normal = null "
                . " WHERE idAnnee= ? AND "
                . "idEtudiant IN (SELECT id From dbs_etudiant e, dbs_inscription ins where ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ?) and "
                . "idMatiere IN  (Select id From dbs_matiere Where idNiveau = ? and idFiliere = ? and idPeriode = ?) ", $para);
        $rs->query('Update dbs_evaluation set isUpdateable = 1 where idAnnee = ? and idPeriode = ? AND idMatiere IN (SELECT id from dbs_matiere where idPeriode  = ? and idNiveau = ? and idFiliere = ?)', 
                array($this->input->post("annee"), $this->input->post("periode"), $this->input->post("periode"), $this->input->post("niveau"), $this->input->post("filiere")));
        print json_encode(array("status" => "success"));
    }

    public function generate_moyenne_matiere_all() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $periode = $this->input->post("periode");
        $para = array($this->input->post("niveau"), $this->input->post("filiere"), $periode);

        $matiere = $rs->sql("Select id From dbs_matiere Where idNiveau = ? and idFiliere = ? and idPeriode = ?", $para);

        if ($matiere) {
            foreach ($matiere as $mat) {
                $para = array(
                    $mat->id,
                    $this->input->post("annee"),
                    $this->input->post("filiere"),
                    $this->input->post("niveau")
                );
                $rs = new RecordSet("SELECT id FROM dbs_etudiant e, dbs_inscription ins, dbs_etudiant_matiere em "
                        . "WHERE em.idMatiere = ? and em.idEtudiant = e.id and em.idAnnee = ins.idAnnee and ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? AND ins.idNiveau = ?", $para);
                if ($rs->numberRecord > 0) {
                    $data = array(
                        "idMatiere" => $mat->id
                    );
                    $para = array($mat->id, $this->input->post("periode"), $this->input->post("annee"));
                    $rsMoyenne = new RecordSet("SELECT SUM(moyenne*pourcentage/100) AS moyenne, idEtudiant
                                        FROM   (
                                                SELECT round(SUM(ifnull(note,0))/count(note),2) AS moyenne, idEtudiant, idType, pourcentage
                                                FROM dbs_evaluation e, dbs_note n, dbs_evaluation_type t
                                                WHERE t.id = e.idType and e.id = n.idEvaluation AND e.idMatiere = ? AND e.idPeriode = ? and e.idAnnee = ? 
                                                GROUP BY idEtudiant, e.idType
                                                ) AS T
                                                group by idEtudiant
                                       ", $para);
                    foreach ($rs->resultObject as $row) {
                        $find = $rsMoyenne->find("idEtudiant", $row->id, "moyenne");
                        $find = (is_null($find)) ? 0 : $find;
                        $data = array(
                            "moy_auto" => $find,
                            "moy_normal" => $find,
                            "moy_finale" => $find,
                            "idPeriode" => $this->input->post("periode")
                        );
                        $rs->update($data, array('idEtudiant' => $row->id, 'idMatiere' => $mat->id, 'idAnnee' => $this->input->post("annee")), "dbs_etudiant_matiere");
                    }
                    $where = array(
                        "idMatiere" => $this->input->post("matiere"),
                        "idPeriode" => $this->input->post("periode"),
                        "idAnnee" => $this->input->post("annee")
                    );
                    $rs->update(array("isUpdateable" => 0), $where, "dbs_evaluation");
                }
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function generate_moyenne_matiere() {
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array(
            $this->input->post("matiere"),
            $this->input->post("annee"),
            $this->input->post("filiere"),
            $this->input->post("niveau")
        );
        $rs = new RecordSet("SELECT id FROM dbs_etudiant e, dbs_inscription ins, dbs_etudiant_matiere em "
                . "WHERE em.idMatiere = ? and em.idEtudiant = e.id and em.idAnnee = ins.idAnnee and ins.idEtudiant = e.id and "
                . "ins.idAnnee = ? and ins.idFiliere = ? AND ins.idNiveau = ? and idInstitution = $idInstitution", $para);
        if ($rs->numberRecord > 0) {
            $data = array(
                "idMatiere" => $this->input->post("matiere")
            );
            $para = array($this->input->post("matiere"), $this->input->post("periode"), $this->input->post("annee"));
            $rsMoyenne = new RecordSet("SELECT SUM(moyenne*pourcentage/100) AS moyenne, idEtudiant
                                        FROM   (
                                                SELECT round(SUM(ifnull(note,0))/count(note),2) AS moyenne, idEtudiant, idType, pourcentage
                                                FROM dbs_evaluation e, dbs_note n, dbs_evaluation_type t
                                                WHERE t.id = e.idType and e.id = n.idEvaluation AND idMatiere = ? AND idPeriode = ? and idAnnee = ? 
                                                GROUP BY idEtudiant, e.idType
                                                ) AS T
                                                group by idEtudiant
                                       ", $para);
            foreach ($rs->resultObject as $row) {
                $find = $rsMoyenne->find("idEtudiant", $row->id, "moyenne");
                $find = (is_null($find)) ? 0 : $find;
                $data = array(
                    "moy_auto" => $find,
                    "moy_normal" => $find,
                    "moy_finale" => $find,
                    "idPeriode" => $this->input->post("periode")
                );
                $rs->update($data, array('idEtudiant' => $row->id, 'idMatiere' => $this->input->post("matiere"), 'idAnnee' => $this->input->post("annee")), "dbs_etudiant_matiere");
            }
            $where = array(
                "idMatiere" => $this->input->post("matiere"),
                "idPeriode" => $this->input->post("periode"),
                "idAnnee" => $this->input->post("annee")
            );
            $rs->update(array("isUpdateable" => 0), $where, "dbs_evaluation");
            $para = array(
                $this->input->post("matiere"),
                $this->input->post("niveau"),
                $this->input->post("annee"),
                $this->input->post("filiere"),
                $this->input->post("matiere")
            );
            $rs = new RecordSet("SELECT i.idEtudiant, em.isUpdatable, matricule, CONCAT(nom,' ',prenom) as nompren, tel, round(moy_finale, 2) as moy_finale
                             FROM dbs_etudiant e, dbs_inscription i, dbs_etudiant_matiere em
                             where em.idMatiere = ? and em.idEtudiant = e.id and em.idAnnee = i.idAnnee and e.id = i.idEtudiant and i.idNiveau = ? and i.idAnnee = ? and i.idFiliere = ? and em.idMatiere = ? 
                            ", $para);
            print json_encode(array("status" => "success", "records" => $rs->resultObject));
        } else {
            print json_encode(array("status" => "no_record_found"));
        }
    }

    
    public function update_moyenne_periodik_matiere() {
        //get_object_vars
        $rs = new RecordSet();
        $obj_moy = $rs->jsonToArray($this->input->post("moyenne"));
        if ($obj_moy) {
            $n = sizeof($obj_moy["rs"]);
            //$updatData = array( "updatedOn" => date("Y-m-d"));
            for ($i = 0; $i < $n; $i++) {
                $obj = $obj_moy ['rs'][$i];
                $where["idMatiere"] = $obj->matiere;
                $where["idEtudiant"] = $obj->etudiant;
                $where["idAnnee"] = $this->input->post("annee");
                $updatData["moy_finale"] = $updatData["moy_normal"] = $obj->moyenne;
                $rs->update($updatData, $where, "dbs_etudiant_matiere");
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function get_moyenne_periodik_list() {
        $rs = new RecordSet();
        $para = array($this->input->post("annee"), $this->input->post("periode"), $this->input->post("filiere"), $this->input->post("niveau"));
        $rsMoyenne = $rs->sql("SELECT matricule, isUpdateable, tel, CONCAT(nom,' ',prenom) as nompren, round(moy_finale,2) as moy_finale, mention,ins.idEtudiant
                               FROM dbs_etudiant e, dbs_inscription ins, dbs_moyenne_periodique m
                               WHERE ins.idEtudiant = e.id and e.id = m.idEtudiant and ins.idAnnee = m.idAnnee and m.idAnnee = ? and m.idPeriode = ? and ins.idFiliere = ? and ins.idNiveau = ? 
                               ", $para);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rsMoyenne));
        } else {
            $para = array(
                $this->input->post("periode"),
                $this->input->post("filiere"),
                $this->input->post("niveau"),
                $this->input->post("filiere"),
                $this->input->post("niveau"),
                $this->input->post("periode")
            );
            $rsMat404 = $rs->sql("SELECT distinct u.description as ue
                                          FROM dbs_matiere m, dbs_annee_scholaire_periode ap, dbs_unite_enseignement u
                                          WHERE u.id = m.idUe and m.idPeriode = ap.idPeriode and ap.id = ? and m.idFiliere = ? and m.idNiveau = ? and m.idUe not in
                                          (Select distinct m.idUe from dbs_moyenne_ue m, dbs_etudiant e, dbs_inscription ins 
                                           where m.idEtudiant = e.id and ins.idEtudiant = e.id and ins.idFiliere = ? and ins.idNiveau = ? and  m.idPeriode = ?)
                                          ", $para);
            if ($rsMat404) {
                print json_encode(array("status" => "moyenne_ue_404", "records" => $rsMat404));
            } else {
                $this->lang->load("resultatscholaire", $this->session->userdata('language'));
                $para = array($this->input->post("periode"), $this->input->post("filiere"), $this->input->post("niveau"));
                $data["rsUe"] = $rs->sql("SELECT distinct u.description as ue
                                          FROM dbs_matiere m, dbs_annee_scholaire_periode ap, dbs_unite_enseignement u
                                          WHERE u.id = m.idUe and m.idPeriode = ap.idPeriode and ap.id = ? and m.idFiliere = ? and m.idNiveau = ?
                                          ", $para);
                $footer = '<button id="btn_generate_moyenne_matiere" onclick="generate_moyenne_periodik(this)" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold"><i class="fa fa-send"></i> ' . $this->lang->line('calcul') . '</button>';
                print json_encode(array("status" => "moyenne_ue_perio_conf", "footer" => $footer, "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_periodik_conf', $data, TRUE)));
            }
        }
    }

    public function generate_moyenne_periodik() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array(
            $this->input->post("annee"),
            $this->input->post("filiere"),
            $this->input->post("niveau")
        );
        $res = $rs->sql("SELECT ins.idEtudiant FROM dbs_etudiant e, dbs_inscription ins "
                . "WHERE ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? AND ins.idNiveau = ?", $para);
        if ($res) {
            $para = array(
                $this->input->post("annee"),
                $this->input->post("niveau"),
                $this->input->post("filiere"),
                $this->input->post("periode")
            );
            $moyenne = new RecordSet("SELECT sum(ifnull(moy_finale,0))/count(*) as moyenne, m.idEtudiant
                                          FROM dbs_moyenne_ue m, dbs_inscription ins
                                          WHERE m.idEtudiant = ins.idEtudiant and ins.idAnnee = m.idAnnee and m.idAnnee = ? and ins.idNiveau = ? and ins.idFiliere = ? and m.idPeriode = ?
                                          GROUP BY m.idEtudiant
                                        ", $para);
            foreach ($res as $row) {
                $find = $moyenne->find("idEtudiant", $row->idEtudiant, "moyenne");
                $find = (is_null($find)) ? 0 : $find;
                $mention = '-';
                $m = $rs->sql("Select libelle from dbs_mention where $find between noteMini and noteMax order by noteMini,noteMax limit 0,1");
                if ($m) {
                    $mention = $m[0]->libelle;
                }
                $resultat = 'Admis(e)';
                if($find < $this->config->item("moyenne_validation_matiere")){
                    $resultat = 'Ajourné(e)';
                }
                $data = array(
                    'idEtudiant' => $row->idEtudiant,
                    'idPeriode' => $this->input->post("periode"),
                    'idAnnee' => $this->input->post("annee"),
                    'resultat' =>$resultat,
                    'moy_auto' => $find,
                    'moy_finale' => $find,
                    'mention' => $mention
                );
                $res = $rs->insert($data, "dbs_moyenne_periodique");
            }
            $para = array($this->input->post("periode"), $this->input->post("annee"), $this->input->post("annee"), $this->input->post("niveau"), $this->input->post("filiere"));
            $rs->query('Update dbs_moyenne_ue set isUpdatable = 0 where idPeriode = ? and idAnnee = ? and idEtudiant in '
                     . '(Select idEtudiant From dbs_inscription Where idAnnee = ? and idNiveau = ? and idFiliere = ?)', $para);

            $para = array(
                $this->input->post("niveau"),
                $this->input->post("annee"),
                $this->input->post("filiere"),
                $this->input->post("periode")
            );
            $res = $rs->sql("SELECT matricule, CONCAT(nom,' ',prenom) as nompren, tel, moy_auto, moy_finale, mention, isUpdateable
                             FROM dbs_etudiant e, dbs_inscription i, dbs_moyenne_periodique m
                             where e.id = i.idEtudiant and m.idEtudiant = e.id and m.idAnnee = i.idAnnee and i.idNiveau = ?  and i.idAnnee = ? and i.idFiliere = ? and m.idPeriode = ? 
                            ", $para);
            print json_encode(array("status" => "success", "records" => $res));
        } else {
            print json_encode(array("status" => "error_404_matiere_classe"));
        }
    }

    public function update_moyenne_periodik() {
        //get_object_vars
        $rs = new RecordSet();
        $obj_moy = $rs->jsonToArray($this->input->post("moyenne"));
        if ($obj_moy) {
            $n = sizeof($obj_moy["rs"]);
            $updatData = array(
                "updatedOn" => date("Y-m-d")
            );
            for ($i = 0; $i < $n; $i++) {
                $obj = $obj_moy ['rs'][$i];
                $where["idPeriode"] = $obj->periode;
                $where["idEtudiant"] = $obj->etudiant;

                $updatData["moy_finale"] = $obj->moyenne;
                $updatData["mention"] = $obj->mention;

                $rs->update($updatData, $where, "dbs_moyenne_periodique");
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function cancel_moyenne_periodik() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $res = $rs->query("DELETE FROM dbs_moyenne_periodique
                           WHERE idAnnee = ? and idPeriode = ? AND idEtudiant IN 
                           (SELECT id FROM dbs_etudiant e, dbs_inscription ins  
                           WHERE ins.idEtudiant = e.id and ins.idNiveau = ? and ins.idFiliere = ? and idAnnee = ? 
                           )", array($this->input->post("annee"), $this->input->post("periode"), $this->input->post("niveau"), 
                               $this->input->post("filiere"), $this->input->post("annee")));
        if ($res) {
            $para = array($this->input->post("annee"), $this->input->post("periode"), $this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("annee"));
            $rs->query('update dbs_moyenne_ue set isUpdatable = 1 where idAnnee = ? and idPeriode = ? and idEtudiant in '
                    . '(Select idEtudiant from dbs_inscription Where idNiveau = ? and idFiliere = ? and idAnnee = ?)', $para);
            
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function moyenne_annuelle($ajax = FALSE) {
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();
        if ($ajax) {
            if ($currentYear) {
                if ($rs->isAuthorized(4008)) {
                    $sql = "Select id, datedebut, datefin,  description "
                            . "From dbs_annee_scholaire "
                            . "Where idInstitution =  $idInstitution  and status = 1 "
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


                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_annuelle', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["status"] = "current_year_moyenne";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function get_moyenne_annuelle() {
        $rs = new RecordSet();
        $para = array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"));
        $rsMoyenne = $rs->sql("SELECT matricule, isUpdateable, tel, CONCAT(nom,' ',prenom) as nompren, round(moy_finale,2) as moy_finale, mention, ins.idEtudiant
                               FROM dbs_etudiant e, dbs_inscription ins, dbs_moyenne_annuelle m
                               WHERE ins.idEtudiant = e.id and e.id = m.idEtudiant and m.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ?
                               ", $para);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "success", "records" => $rsMoyenne));
        } else {
            $para = array(
                $this->input->post("annee"),
                $this->input->post("filiere"),
                $this->input->post("niveau"),
                $this->input->post("annee")
            );
            $rsPeriode400 = $rs->sql("SELECT p.description as periode 
                                      from dbs_periode p, dbs_annee_scholaire_periode ap
                                      where ap.idPeriode = p.id and ap.idAnnee = ? and ap.id NOT IN 
                                        (SELECT distinct idPeriode
                                         From dbs_moyenne_periodique mp, dbs_inscription ins 
                                         where mp.idEtudiant = ins.idEtudiant and ins.idFiliere = ? and ins.idNiveau  = ? and ins.idAnnee = ? )
                                      ", $para);
            if ($rsPeriode400) {
                print json_encode(array("status" => "moyenne_periode_404", "records" => $rsPeriode400));
            } else {
                $this->lang->load("resultatscholaire", $this->session->userdata('language'));
                $para = array($this->input->post("periode"), $this->input->post("filiere"), $this->input->post("niveau"));
                $data["rsMP"] = $rs->sql("SELECT p.description as periode 
                                      from dbs_periode p, dbs_annee_scholaire_periode ap
                                      where ap.idPeriode = p.id and ap.idAnnee = ?", $this->input->post("annee"));
                $footer = '<button id="btn_generate_moyenne_annuelle" onclick="conf_generate_moyenne_annuelle(this)" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold"><i class="fa fa-send"></i> ' . $this->lang->line('calcul') . '</button>';
                print json_encode(array("status" => "moyenne_ue_perio_conf", "footer" => $footer, "view" => $this->load->view('espace_admin/resultatscholaire/trans/moyenne_annuelle_conf', $data, TRUE)));
            }
        }
    }

    public function generate_moyenne_annuelle() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array(
            $this->input->post("annee"),
            $this->input->post("filiere"),
            $this->input->post("niveau")
        );
        $res = $rs->sql("SELECT ins.idEtudiant FROM dbs_etudiant e, dbs_inscription ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? AND ins.idNiveau = ?", $para);
        if ($res) {
            $para = array(
                $this->input->post("annee"),
                $this->input->post("niveau"),
                $this->input->post("filiere")
            );
            $moyenne = new RecordSet("SELECT sum(ifnull(moy_finale,0))/count(*) as moyenne, m.idEtudiant
                                          FROM dbs_moyenne_periodique m, dbs_inscription ins, dbs_annee_scholaire_periode p
                                          WHERE p.id = m.idPeriode and p.idAnnee = ? and m.idEtudiant = ins.idEtudiant and ins.idNiveau = ? and ins.idFiliere = ? 
                                          GROUP BY m.idEtudiant
                                        ", $para);
            foreach ($res as $row) {
                $find = $moyenne->find("idEtudiant", $row->idEtudiant, "moyenne");
                $find = (is_null($find)) ? 0 : $find;
                $mention = '-';
                $m = $rs->sql("Select libelle from dbs_mention where $find between noteMini and noteMax order by noteMini,noteMax limit 0,1");
                if ($m) {
                    $mention = $m[0]->libelle;
                }
                $data = array(
                    'idEtudiant' => $row->idEtudiant,
                    'idAnnee' => $this->input->post("annee"),
                    'moy_evaluation' => $find,
                    'moy_finale' => $find,
                    'mention' => $mention
                );
                $res = $rs->insert($data, "dbs_moyenne_annuelle");
            }
            $rs->query('update dbs_moyenne_periodique set isUpdateable = 0 where idPeriode in '
                    . '(Select id from dbs_annee_scholaire_periode where idAnnee = ? ) and idEtudiant in '
                    . '(SELECT e.id FROM dbs_etudiant e, dbs_inscription ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? AND ins.idNiveau = ?)', array($this->input->post("annee"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau")));

            $res = $rs->sql("SELECT matricule, CONCAT(nom,' ',prenom) as nompren, tel, round(moy_finale,2) as moy_finale, mention, isUpdateable
                             FROM dbs_etudiant e, dbs_inscription i, dbs_moyenne_annuelle m
                             where e.id = i.idEtudiant and m.idEtudiant = e.id and m.idAnnee = i.idAnnee and i.idNiveau = ?  and i.idFiliere = ? and i.idAnnee = ?
                            ", array($this->input->post("niveau"), $this->input->post("filiere"), $this->input->post("annee")));
            $this->generate_moyenne_ue_annuelle_all();
            print json_encode(array("status" => "success", "records" => $res));
        } else {
            print json_encode(array("status" => "error_404_matiere_classe"));
        }
    }

    public function generate_moyenne_ue_annuelle_all() {
        $rs = new RecordSet();
        $annee = $this->input->post("annee");
        $niveau = $this->input->post("niveau");
        $filiere = $this->input->post("filiere");
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $para = array($idInstitution, $this->input->post("niveau"), $this->input->post("filiere"));
        $ue_liste = $rs->sql("Select distinct ue.id From dbs_matiere m, dbs_unite_enseignement ue "
                . " Where m.idUe = ue.id and m.idInstitution = ? and idNiveau = ? and idFiliere = ?", $para);

        if ($ue_liste) {
            foreach ($ue_liste as $row_ue) {
                $res = $rs->query("Delete from dbs_moyenne_ue_annulle where idUe = ? and idAnnee =?", array($row_ue->id, $annee));
                $query = "insert into dbs_moyenne_ue_annulle  (idEtudiant, idUe, idAnnee, moy_auto, moy_normal, moy_finale)
                            SELECT em.idEtudiant, $row_ue->id as idUe,  $annee as idAnnee, 
                                round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_1, 
                                round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_2, 
                                round(SUM(ifnull(moy_finale*coefficient,0))/sum(coefficient),2) AS moyenne_3
                            FROM dbs_etudiant_matiere em, dbs_matiere m, dbs_inscription ins
                            WHERE ins.idEtudiant = em.idEtudiant and ins.idFiliere = m.idFiliere and ins.idNiveau = m.idNiveau and ins.idAnnee = ? and  em.idMatiere = m.id and m.idUe = ? and m.idNiveau = ? and m.idFiliere = ?
                            GROUP BY em.idEtudiant
                            ";
                $rs->query($query, array($annee, $row_ue->id, $niveau, $filiere));
            }
        }
    }

    public function cancel_moyenne_annuelle() {
        $rs = new RecordSet();
        $res = $rs->query("DELETE FROM dbs_moyenne_annuelle
                           WHERE idAnnee = ? AND idEtudiant IN 
                           (SELECT id FROM dbs_etudiant e, dbs_inscription ins  
                           WHERE ins.idEtudiant = e.id and ins.idNiveau = ? and ins.idFiliere = ?
                           )", array($this->input->post("annee"), $this->input->post("niveau"), $this->input->post("filiere")));
        $res = $rs->query("DELETE FROM dbs_moyenne_ue_annulle
                           WHERE idAnnee = ? AND idEtudiant IN 
                           (SELECT id FROM dbs_etudiant e, dbs_inscription ins  
                           WHERE ins.idEtudiant = e.id and ins.idNiveau = ? and ins.idFiliere = ?
                           )", array($this->input->post("annee"), $this->input->post("niveau"), $this->input->post("filiere")));
        if ($res) {
            $rs->query('Update dbs_moyenne_periodique set isUpdateable = 1 where idPeriode in '
                    . '(Select id from dbs_annee_scholaire_periode where idAnnee = ? ) and idEtudiant in '
                    . '(SELECT e.id FROM dbs_etudiant e, dbs_inscription ins WHERE ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? AND ins.idNiveau = ?)', array($this->input->post("annee"), $this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau")));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * Transaction end here
     * 
     */


    /*
     * Repporting
     * 
     */

    public function rpt_list_evaluation($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();


        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(4005)) {
                $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data['rsPeriode'] = new RecordSet("Select ap.id, p.description, dateDebut, dateFin, idAnnee 
                                                from dbs_annee_scholaire_periode ap, dbs_periode p
                                                where p.id = ap.idPeriode and ap.idInstitution = $idInstitution
                                                order by status,dateDebut
                                                ");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);


                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/report/list_evalution', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function refresh_list_evaluation() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $dd = $this->input->post("dateDebut");
        $df = $this->input->post("dateFin");
        $rsEvaluation = $rs->sql("SELECT code,CONCAT(code,' - ',date_format(dateComposition,'%d/%m/%Y')) as description,
                                                        id, idMatiere, idClasse, isUpdateable as got_avg
                                                FROM dbs_evaluation 
                                                WHERE dateComposition BETWEEN ? AND ? AND  idInstitution = $idInstitution
                                            ", array($dd, $df));
        print json_encode(array("status" => "success", "records" => $rsEvaluation));
    }

    public function rpt_get_list_evaluation($export = FALSE) {
        $rs = new RecordSet();
        $rs->sql("SELECT matricule, CONCAT(nom,' ',prenom) as nompren, tel, email, round(note,2) AS note
                  FROM  dbs_note n, dbs_etudiant e
                  WHERE e.id = n.idEtudiant AND n.idEvaluation = ?"
                , $this->input->post("evaluation"));

        if ($export) {
            $this->lang->load("resultatscholaire", $this->session->userdata('language'));
            $this->load->library('koriss_report');

            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "matricule");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "tel");
            $fields[4] = array("property" => "style='text-align:center;'", "value" => "note");

            $header[0] = array("property" => "", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('matricule'));
            $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('nompren'));
            $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('tel'));
            $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('note'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header);

            $div = ' <div style="width:100%; text-align:left; margin-top:10px;">
                    <div style="margin-bottom:10px;" ><b>' . $this->lang->line('filiere') . ': </b> ' . $this->input->post('filiere') . ' | ' . $this->input->post('niveau') . '</div>
                    <div style="margin-bottom:10px;"><b>' . $this->lang->line('evaluation') . ': </b> ' . $this->input->post('evaluation_desc') . '</div>
                   </div>
                   ';

            $title = $this->koriss_report->get_rpt_title($this->lang->line('note_evaluation'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('m/d/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($div);

            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_list_moyenne($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();

        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(4006)) {
                $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data['rsPeriode'] = new RecordSet("Select ap.id, p.description, dateDebut, dateFin, idAnnee, p.id as idPeriode_desc 
                                                from dbs_annee_scholaire_periode ap, dbs_periode p
                                                where p.id = ap.idPeriode and ap.idInstitution = $idInstitution
                                                order by status,dateDebut
                                                ");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/report/list_moyenne', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_list_moyenne($export = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        $table = '
                        <table> 
                            <thead>
                                <tr>
                                    <th class="al">' . $this->lang->line('etudiant') . '</th>';
        $tbody = '<tbody>';
        $firstime = TRUE;
        $continueCounting = TRUE;
        $currentStudent = '';
        $div = '';
        $n = 0;
        $moy = 0;
        if ($this->input->post("option") == 'mmp') {
            $para = array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("matiere"), $this->input->post("periode"));
            $res = $rs->sql("SELECT matricule, CONCAT(nom,' ',prenom) as nompren, tel, email, round(note,2) as note, round(em.moy_finale,2) as mm, e.code as evaluation
                  FROM  dbs_etudiant et, dbs_inscription ins, dbs_note n, dbs_evaluation e, dbs_etudiant_matiere em
                  WHERE ins.idEtudiant =et.id and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ? AND n.idEvaluation = e.id and n.idEtudiant = et.id and e.idMatiere = ? and e.idAnnee_periode = ? 
                        and em.idEtudiant = et.id and em.idMatiere = e.idMatiere and em.idAnnee = ins.idAnnee  order by matricule, nompren, evaluation  ", $para);

            if ($res) {

                foreach ($res as $row) {
                    if ($currentStudent !== $row->matricule) {
                        if ($firstime) {
                            $tbody .= '<tr><td class="al">' . $row->matricule . ' - ' . $row->nompren . '</td><td class="ac">' . $row->note . '</td>';
                            $firstime = FALSE;
                        } else {
                            $continueCounting = FALSE;
                            $tbody .= '<td class="ac">' . $moy . '</td></tr><tr><td class="al">' . $row->matricule . ' - ' . $row->nompren . '</td><td class="ac">' . $row->note . '</td>';
                        }
                        if ($continueCounting) {
                            $n++;
                        }
                        $moy = $row->mm;
                        $currentStudent = $row->matricule;
                    } else {
                        $tbody .= '<td class="ac">' . $row->note . '</td>';
                        if ($continueCounting) {
                            $n++;
                        }
                    }
                }
                $tbody .= '<td class="ac">' . $moy . '</td></tr></tbody>';
                for ($i == 0; $i < $n; $i++) {
                    $table .= '<th class="ac">' . $this->lang->line('note') . ' ' . ($i + 1) . '</th>';
                }
                $table .= '<th class="ac">' . $this->lang->line('moyenne') . '</th></tr>' . $tbody . '</table>';
            }


            $div = ' <div style="width:100%; text-align:left; margin-top:10px;">
                            <div style="margin-bottom:10px;" ><b>' . $this->lang->line('anneescholaire') . ': </b> ' . $this->input->post('annee_txt') . ' | ' . $this->input->post('periode_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('filiere') . ': </b> ' . $this->input->post('filiere_txt') . ' | ' . $this->input->post('niveau_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('matiere') . ': </b> ' . $this->input->post('matiere_txt') . '</div>
                   </div>
                   ';
        } else {
            $resmatiere = $rs->sql('Select id, code
                                     From dbs_matiere 
                                     where idUe = ? and idFiliere = ? and idNiveau = ? and idPeriode = ?
                                     order by code
                                    ', array($this->input->post("ue"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("periode_id_des")));
            $th = '';
            $matiere_etudiant_empty = array();
            $n_matiere = 0;
            if ($resmatiere) {
                foreach ($resmatiere as $row) {
                    $n_matiere++;
                    $th .= '<th class="ac">' . $row->code . '</th>';
                    $matiere_etudiant_empty[$row->code] = ' - ';
                }
            }

            $table .= $th . '<th class="ac">' . $this->lang->line('moyenne') . '</th></tr></thead>';

            $para = array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("periode"), $this->input->post("periode_id_des"), $this->input->post("ue"));
            $res = $rs->sql("SELECT matricule, CONCAT(nom,' ',prenom) as nompren, tel, email, round(em.moy_finale,2) as mm, round(mue.moy_finale,2) as mf, m.code as matiere
                             FROM  dbs_etudiant et, dbs_inscription ins, dbs_etudiant_matiere em, dbs_matiere m, dbs_moyenne_ue mue
                             WHERE ins.idEtudiant =et.id and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ? AND em.idMatiere = m.id and m.idFiliere = ins.idFiliere and
                             m.idNiveau = ins.idNiveau AND mue.idUe = m.idUe and mue.idPeriode = ? and mue.idEtudiant = et.id and m.idPeriode = ? and m.idUe = ? and em.idEtudiant = et.id 
                             and em.idAnnee = ins.idAnnee  order by matricule, nompren, matiere  ", $para);
            $mat_etud = $matiere_etudiant_empty;
            if ($res && $resmatiere) {
                foreach ($res as $row) {
                    if ($currentStudent !== $row->matricule) {
                        if ($firstime) {
                            $tbody .= '<tr><td class="al">' . $row->matricule . ' - ' . $row->nompren . '</td>';
                            $firstime = FALSE;
                            if (isset($mat_etud["$row->matiere"])) {
                                $mat_etud["$row->matiere"] = $row->mm;
                            }
                        } else {
                            $mat_etud = array_values($mat_etud);
                            foreach ($mat_etud as $m) {
                                $tbody .= '<td class="ac">' . $m . '</td>';
                            }
                            $tbody .= '<td class="ac">' . $moy . '</td></tr><tr><td class="al">' . $row->matricule . ' - ' . $row->nompren . '</td>';
                        }
                        $mat_etud = $matiere_etudiant_empty;
                        if (isset($mat_etud["$row->matiere"])) {
                            $mat_etud["$row->matiere"] = $row->mm;
                        }
                        $moy = $row->mf;
                        $currentStudent = $row->matricule;
                    } else {
                        $mat_etud["$row->matiere"] = $row->mm;
                    }
                }
                $mat_etud = array_values($mat_etud);
                foreach ($mat_etud as $m) {
                    $tbody .= '<td class="ac">' . $m . '</td>';
                }
                $tbody .= '<td class="ac">' . $row->mf . '</td></tr></tbody>';
                $table .= $tbody . '</table>';
            }


            $div = ' <div style="width:100%; text-align:left; margin-top:10px;">
                            <div style="margin-bottom:10px;" ><b>' . $this->lang->line('anneescholaire') . ': </b> ' . $this->input->post('annee_txt') . ' | ' . $this->input->post('periode_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('filiere') . ': </b> ' . $this->input->post('filiere_txt') . ' | ' . $this->input->post('niveau_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('ue') . ': </b> ' . $this->input->post('ue_txt') . '</div>
                   </div>
                   ';
        }

        $rpt = new koriss_report("A4-L");

        $bottomConttent = '
                <div style="width:100%; text-align:right; margin-top:30px;">
                            ' . $this->config->item('responsable_etude') . '
                    </div>
              ';

        $title = $rpt->get_rpt_title($this->lang->line('etatmoyenne'));
        $rpt_date = $rpt->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $rpt->set_html_header_footer('ex');
        $rpt->addContent($rpt_date);
        $rpt->addContent($title);
        $rpt->addContent($div);
        $rpt->addContent($table);
        $rpt->addContent($bottomConttent);
        $r = $rpt->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $rpt->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function etat_validation_matiere($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();


        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(4003)) {

                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order BY datedebut";
                $data["rsAnnee"] = new RecordSet($sql);
                $data['rsperiode'] = new RecordSet("Select pa.id, p.description, pa.idAnnee, pa.idPeriode from dbs_annee_scholaire_periode pa, dbs_periode p
                                                        Where pa.idPeriode = p.id 
                                                        ");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                                From dbs_niveau
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);


                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/report/validation_matiere', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function get_etat_validation_matiere($export = FALSE) {
        $rs = new RecordSet();
        $moyenne = $this->config->item('moyenne_validation_matiere');
        $rs->sql("SELECT CONCAT(matricule, ' | ',nom,' ',prenom) as etudiant, mention, round(ma.moy_finale,2) as moy_finale, if(ma.moy_finale < $moyenne, 'Ajourné(e)', 'Admis(e)') as statut,
                        (Select count(*) from dbs_etudiant_matiere where idEtudiant = e.id and idAnnee = i.idAnnee and moy_finale >= $moyenne) as mv,
                        (Select count(*) from dbs_etudiant_matiere where idEtudiant = e.id and idAnnee = i.idAnnee and (moy_finale < $moyenne or moy_finale is null)) as mnv,
                        (select count(*) from dbs_moyenne_ue_annulle mue WHERE mue.idAnnee=i.idAnnee and mue.idEtudiant = e.id and moy_finale >= $moyenne and idAnnee = i.idAnnee) as uev,
                        (select count(*) from dbs_moyenne_ue_annulle mue WHERE mue.idAnnee=i.idAnnee and mue.idEtudiant = e.id and (moy_finale < $moyenne or moy_finale is null) and idAnnee = i.idAnnee) as uenv
                  FROM  dbs_etudiant e, dbs_inscription i, dbs_moyenne_annuelle ma
                  WHERE ma.idEtudiant = e.id and ma.idAnnee=i.idAnnee and e.id = i.idEtudiant and i.idFiliere = ? and i.idAnnee = ? and idNiveau = ?"
                , array($this->input->post("filiere"), $this->input->post("annee"), $this->input->post("niveau")));

        if ($export) {
            $this->lang->load("resultatscholaire", $this->session->userdata('language'));
            $this->load->library('koriss_report');

            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "etudiant");
            $fields[2] = array("property" => "style='text-align:center;'", "value" => "mv");
            $fields[3] = array("property" => "style='text-align:center;'", "value" => "mnv");
            $fields[4] = array("property" => "style='text-align:center;'", "value" => "uev");
            $fields[5] = array("property" => "style='text-align:center;'", "value" => "uenv");
            $fields[6] = array("property" => "style='text-align:center;'", "value" => "moy_finale");
            $fields[7] = array("property" => "style='text-align:center;'", "value" => "statut");

            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left; width:260px;'", "value" => $this->lang->line('etudiant'));
            $header[2] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('matvalider'));
            $header[3] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('matnonvalider'));
            $header[4] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('uevalider'));
            $header[5] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('uenonvalider'));
            $header[6] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('moyenne'));
            $header[7] = array("property" => "style='text-align:center; '", "value" => $this->lang->line('resultat'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header);

            $div = '<div style="width:100%; text-align:left; margin-top:10px;">
                            <div style="margin-bottom:10px;" ><b>' . $this->lang->line('filiere') . ': </b> ' . $this->input->post('filiere_txt') . ' | ' . $this->input->post('niveau_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('anneescholaire') . ': </b> ' . $this->input->post('annee_txt') . '</div>
                    </div>';

            $title = $this->koriss_report->get_rpt_title($this->lang->line('etatvalmat'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('m/d/Y'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($div);

            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->numberRecord > 0) {
                print json_encode(array("status" => "success", "records" => $rs->resultObject));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function rpt_bulletin($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();


        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(4003)) {

                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order BY id desc";
                $data["rsAnnee"] = new RecordSet($sql);
                $data['rsperiode'] = new RecordSet("Select pa.id, p.description, pa.idAnnee, pa.idPeriode from dbs_annee_scholaire_periode pa, dbs_periode p
                                                        Where pa.idPeriode = p.id 
                                                        ");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                                From dbs_niveau
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);


                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/report/bulletin', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_bulletin($export = FALSE) {
        $this->load->helper('functions_helper');
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $annee = $this->input->post('annee');
        $annee_txt = $this->input->post('annee_txt');
        $filiere = $this->input->post('filiere');
        $filiere_txt = $this->input->post('filiere_txt');
        $niveau = $this->input->post('niveau');
        $niveau_txt = $this->input->post('niveau_txt');
        $etudiant = $this->input->post('etudiant');
        $periode = $this->input->post('periode');
        $periode_des_id = $this->input->post('periode_des_id');
        $periode_txt = $this->input->post('periode_txt');

        $font_size = $this->config->item('font_size');

        $this->load->library('ciqrcode');
        $qr_params['level'] = 'H';
        $qr_params['size'] = 10;

        $moy_pass = $this->config->item('moyenne_validation_matiere');

        $rs = new RecordSet();

        $and = ($this->input->post("option_all") > 0) ? '' : ' and et.id = ' . $rs->escape($etudiant);
        $list_etudiant = $rs->sql("SELECT et.id, matricule, CONCAT(nom,' ',prenom) as nompren
                                    FROM dbs_etudiant et, dbs_inscription ins 
                                    where et.id = ins.idEtudiant and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ?
                                  " . $and, array($annee, $filiere, $niveau));

        $path_qr = "dbfiles/qr_code/qr_code_'" . element('idUser', $this->session->userdata('logdata'));
        if (!file_exists($path_qr)) {
            mkdir($path_qr, 0700);
        }
        // mkdir($path_qr);

        if ($list_etudiant) {
            switch ($this->input->post('option')) {
                case 'p':
                    $i = 0;
                    foreach ($list_etudiant as $row_etudiant) {
                        $mention = '';
                        $resultat = '';
                        $session = 'Normale';
                        $mf = 0;
                        $mat_a_reprendre = '';
                        
                        $res = $rs->sql('Select u.description as ue, m.idUe, m.code as codemat, m.description as matiere, m.credit, m.coefficient, em.moy_session, round(mp.moy_finale,2) as mf,
                                        round(em.moy_finale,2) as mm, round(em.moy_finale*m.coefficient,2) as pond, round(mue.moy_finale,2) as moy_ue, mention, resultat, session
                                 From dbs_etudiant_matiere em, dbs_matiere m, dbs_unite_enseignement u, dbs_moyenne_periodique mp, dbs_moyenne_ue mue
                                 Where mue.idEtudiant = mp.idEtudiant and mue.idPeriode = mp.idPeriode and mue.idUe = u.id and mp.idEtudiant = em.idEtudiant and 
                                       mp.idPeriode = ? and  em.idMatiere = m.id and m.idUe = u.id and m.idPeriode = ? and em.idAnnee = ? and em.idEtudiant = ?
                                       Order by m.idUe, m.id', array($periode, $periode_des_id, $annee, $row_etudiant->id));
                        $current_ue = $tbody = '';
                        $current_ue_val = 0;
                        $first = TRUE;
                        $tcredit = 0;
                        $tcoef = 0;
                        $tpond = 0;
                        $m_pond = 0;
                        $m_coef = 0;
                        if ($res) {
                            foreach ($res as $row) {
                                if ($row->mf < $moy_pass && $row->moy_ue < $moy_pass && $row->mm < $moy_pass) {
                                    $mat_a_reprendre .= $row->codemat . ', ';
                                }
                                $m_pond += $row->pond;
                                $m_coef += $row->coefficient;
                                if ($current_ue !== $row->ue) {
                                    if ($first) {
                                        $first = FALSE;
                                        $mf = $row->mf;
                                    } else {
                                        $tbody .= '<tr><td style="font-size: ' . $font_size . ';" colspan="2" class="al"><b>' . $current_ue . '</b> </td><td style="font-size: ' . $font_size . ';" class="ac" colspan="3"><strong>' . $this->lang->line('coeff') . ':</strong>' . $tcoef .
                                                ' | <strong>' . $this->lang->line('pond') . ':</strong> ' . $tpond . ' <br/>  <strong>' . $this->lang->line('moyenne') . ':</strong> ' . $current_ue_val . '</td><</tr>';
                                        $tcredit = 0;
                                        $tcoef = 0;
                                        $tpond = 0;
                                    }
                                    $current_ue = $row->ue;
                                    $current_ue_val = $row->moy_ue;
                                }
                                $tcredit += $row->credit;
                                $tcoef += $row->coefficient;
                                $tpond += $row->pond;
                                $tbody .= '<tr><td class="ac" style="font-size: ' . $font_size . ';">' . $row->codemat . '</td><td style="font-size: ' . $font_size . ';" class="al">' . $row->matiere . '</td><td style="font-size: ' . $font_size . ';" class="ac">' . $row->coefficient .
                                        '</td><td style="font-size: ' . $font_size . ';" class="ac">' . $row->mm . '</td><td style="font-size: ' . $font_size . ';" class="ac">' . $row->pond . '</td></tr>';
                            }
                            $tbody .= '<tr><td style="font-size: ' . $font_size . ';" colspan="2" class="al"><b>' . $current_ue . '</b> </td><td style="font-size: ' . $font_size . ';" class="ac" colspan="3"><strong>' . $this->lang->line('coeff') . ':</strong>' . $tcoef .
                                    ' | <strong>' . $this->lang->line('pond') . ':</strong> ' . $tpond . ' <br/> <strong>' . $this->lang->line('moyenne') . ':</strong> ' . $current_ue_val . '</td></tr>';
                            if ($mat_a_reprendre !== '') {
                                $tbody .= '<tr><td style="font-size: ' . $font_size . ';" colspan="5"><strong>' . $this->lang->line('disareprendre') . ':</strong> ' . $mat_a_reprendre . '</td></tr>';
                            }
                            $tcredit = 0;
                            $tcoef = 0;
                            $tpond = 0;
                            $mf = $row->mf;
                            $mention = $row->mention;
                            $resultat = $row->resultat;
                            $session = $row->session;
                        }
                        $this->load->library('koriss_report');
                        $table = '<table> 
                            <thead>
                                <tr>
                                    <th class="ac">' . $this->lang->line('code') . '</th>
                                    <th style="width:350px;" class="al">' . $this->lang->line('matiere') . '</th>
                                    <th class="ac">' . $this->lang->line('coeff') . '</th>
                                    <th class="ac">' . $this->lang->line('note') . '</th>
                                    <th class="ac">' . $this->lang->line('pond') . '</th>
                               </tr>
                             </thead>
                            <tbody>   
                            ' . $tbody . '
                            </tbody>
                        </table>
                     ';


                        $qr_params['savename'] = $path_qr . '/qr_stud_' . $row_etudiant->id;

                        $qr_params['data'] = 'Date impression : ' . date('d/m/Y H:i:s') . '| ' . $this->lang->line('etablissement') . ': ' . $this->config->item("etablissement_nom") . '| Etudiant: ' . $row_etudiant->matricule . ' - ' . $row_etudiant->nompren . ' | Filiere : ' . $filiere_txt . ' | Moyenne : ' . (number_format($mf, 2));
                        $qr_path = $this->ciqrcode->generate($qr_params);


                        $etudiant_infos = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:10px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; width:63%;" ><b>' . $this->lang->line('nompren') . '</b>:' . $row_etudiant->nompren . '</div>
                                    <div style="height:20px; margin-top:0px; float:right; width:35%"><b>' . $this->lang->line('matricule') . '</b>:' . $row_etudiant->matricule . '</div>
                                    <div style="float:left;height:15px; margin-top:5px; width:99%;" ><b>' . $this->lang->line('filiere') . '</b>:' . $filiere_txt . '</div>
                            </div>
                           ';

                        $bottomConttent = '
                        <div style="width:100%; border: 1px solid #000; padding:0px 10px; margin-top:10px;">
                            <div style="width:20%; float:left;">
                               <div style="width:95%; text-align:left; margin-top:5px; margin-bottom:5px;"><b>' . $this->lang->line('moyenne') . ': </b><div style="margin-left:75px;margin-top:-20px; height:0px; width:90px; border-bottom:1px dotted #000; width:100%;" >' . (number_format($mf, 2)) . '</div></div>
                            </div>
                            <div style="width:35%; float:left; margin-top:-5px;">
                                 <div style="width:95%; text-align:left; margin-top:10px; margin-bottom:15px;"><b>' . $this->lang->line('decisionjury') . ': </b><div style="margin-top:-20px; margin-left:110px; height:0px; width:90%; border-bottom:1px dotted #000;" >.' . $resultat . '</div></div>
                            </div>
                            <div style="width:42%; float:left; margin-top:-5px;">
                                <div style="width:100%; text-align:left; margin-top:15px; "><b>' . $this->lang->line('mention') . ': </b><div style="margin-top:-20px; margin-left:70px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $mention . '</div></div>
                            </div>
                        </div>
                        
                        <div style="width:100%; padding:5px; margin-top:15px;">
                            <div style="width:50%; float:left;">
                                 <img  style="width:80px; heigh:80px;" src="'.$qr_path.'" />
                            </div>
                            <div style="width:50%; float:left;">
                                    <div style="margin-top:10px;margin-left:125px;"><b>' . $this->config->item('responsable_etude') . '</b></div>
                            </div>
                        </div>
                      ';
                        $title_annee = ' <div style="width:100%; text-align:center; margin-top:0px;">- ' . $this->lang->line('anneescholaire') . ' ' . $annee_txt . ' | ' . $niveau_txt.' - ' . $periode_txt .' | ' . $session. ' - </div>';
                        $title = $this->koriss_report->get_rpt_title($this->lang->line('bulletin'));

                        $this->koriss_report->set_html_header_footer("ex", FALSE);
                        $this->koriss_report->addContent($title);
                        $this->koriss_report->addContent($title_annee);
                        $this->koriss_report->addContent($etudiant_infos);
                        $this->koriss_report->addContent($table);
                        $this->koriss_report->addContent($bottomConttent);
                        $this->koriss_report->addContent('<p style="page-break-after:always"></p>');
                    }
                    $r = $this->koriss_report->generate_pdf();
                    delete_folder_with_content($path_qr);
                    break;
                case 'a':
                    $i = 0;
                    foreach ($list_etudiant as $row_etudiant) {
                        $mf = 0;
                        $areprendre = '';
                        $res = $rs->sql('Select distinct u.description as ue, m.idUe, m.description as matiere, m.code as codemat, m.credit, em.moy_session, m.coefficient,
                                                round(em.moy_finale,2) as mm, round(em.moy_finale*m.coefficient,2) as pond, ma.mention, ma.moy_finale, mue.moy_finale as moyue
                                         From (dbs_etudiant_matiere em, dbs_matiere m, dbs_unite_enseignement u, dbs_moyenne_annuelle ma)
                                            left outer join dbs_moyenne_ue_annulle mue on mue.idEtudiant=em.idEtudiant and mue.idAnnee=em.idAnnee and mue.idUe=m.idUe
                                         Where ma.idEtudiant=em.idEtudiant and ma.idAnnee=em.idAnnee and em.idMatiere = m.id and  m.idUe=u.id and  em.idAnnee = ? and em.idEtudiant = ? and m.idPeriode in (Select idPeriode from dbs_annee_scholaire_periode where idAnnee = em.idAnnee) 
                                         Order by m.idUe, m.id', array($annee, $row_etudiant->id));
                        $current_ue = $tbody = '';
                        $current_ue_val = 0;
                        $first = TRUE;
                        $tcredit = 0;
                        $tcoef = 0;
                        $tpond = 0;
                        $m_pond = 0;
                        $m_coef = 0;
                        $mat_a_reprendre = '';

                        $row = FALSE;
                        if ($res) {
                            foreach ($res as $row) {
                                $m_pond += $row->pond;
                                $m_coef += $row->coefficient;
                                if ($row->moy_finale < $moy_pass && $row->moyue < $moy_pass && $row->mm < $moy_pass) {
                                    $mat_a_reprendre .= $row->codemat . ', ';
                                }
                                if ($current_ue !== $row->ue) {
                                    if ($first) {
                                        $first = FALSE;
                                        // $mf = $row->mf;
                                    } else {
                                        $tbody .= '<tr><td style="font-size: ' . $font_size . ';" colspan="2" class="al"><b>' . $current_ue . '</b> </td><td style="font-size: ' . $font_size . ';" class="ac" colspan="3"><strong>' . $this->lang->line('coeff') . ':</strong> ' . $tcoef .
                                                ' | <strong>' . $this->lang->line('pond') . ':</strong> ' . $tpond . ' <br/>  <strong>' . $this->lang->line('moyenne') . ':</strong> ' . (number_format($tpond / $tcoef, 2)) . '</td><</tr>';
                                        $tcredit = 0;
                                        $tcoef = 0;
                                        $tpond = 0;
                                    }
                                    $current_ue = $row->ue;
                                    //$current_ue_val = $row->moy_ue;
                                }
                                $tcredit += $row->credit;
                                $tcoef += $row->coefficient;
                                $tpond += $row->pond;
                                $tbody .= '<tr><td style="font-size: ' . $font_size . ';" class="ac">' . $row->codemat . '</td><td style="font-size: ' . $font_size . ';" class="al">' . $row->matiere . '</td><td style="font-size: ' . $font_size . ';" class="ac">' . $row->coefficient .
                                        '</td><td style="font-size: ' . $font_size . ';" class="ac">' . $row->mm . '</td><td style="font-size: ' . $font_size . ';" class="ac">' . $row->pond . '</td></tr>';
                                if (!is_null($row->moy_session)) {
                                    $session = $this->lang->line('rattrapage');
                                }
//                                if($row->moy_finale < $this->config->item("moyenne_validation_matiere") &&  ){
//                                    
//                                }
                            }
                            $tbody .= '<tr><td style="font-size: ' . $font_size . ';" colspan="2" class="al"><b>' . $current_ue . '</b> </td><td style="font-size: ' . $font_size . ';" class="ac" colspan="3"><strong>' . $this->lang->line('coeff') . ':</strong> ' . $tcoef .
                                    ' | <strong>' . $this->lang->line('pond') . ':</strong> ' . $tpond . ' <br/> <strong>' . $this->lang->line('moyenne') . ':</strong> ' . (number_format($tpond / $tcoef, 2)) . '</td></tr>';
                            if ($mat_a_reprendre !== '') {
                                $tbody .= '<tr><td style="font-size: ' . $font_size . ';" colspan="5"><strong>' . $this->lang->line('disareprendre') . ':</strong> ' . $mat_a_reprendre . '</td></tr>';
                            }
                            $tcredit = 0;
                            $tcoef = 0;
                            $tpond = 0;
                            // $mf = $row->mf;
                        }

                        $this->load->library('koriss_report');
                        $table = '<table> 
                            <thead>
                                <tr>
                                    <th class="ac">' . $this->lang->line('code') . '</th>
                                    <th style="width:350px;" class="al">' . $this->lang->line('matiere') . '</th>
                                    <th class="ac">' . $this->lang->line('coeff') . '</th>
                                    <th class="ac">' . $this->lang->line('note') . '</th>
                                    <th class="ac">' . $this->lang->line('pond') . '</th>
                               </tr>
                             </thead>
                            <tbody>   
                            ' . $tbody . '
                            </tbody>
                        </table>
                     ';

                        $etudiant_infos = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                                    <div style="float:left;height:15px; width:63%;" ><b>' . $this->lang->line('nompren') . '</b>:' . $row_etudiant->nompren . '</div>
                                                    <div style="height:20px; margin-top:0px; float:right; width:35%"><b>' . $this->lang->line('matricule') . '</b>:' . $row_etudiant->matricule . '</div>
                                                        <div style="float:left;height:15px; margin-top:15px; width:63%;" ><b>' . $this->lang->line('filiere') . '</b>:' . $filiere_txt . '</div>
                                                    <div style="height:20px; float:right; margin-top:0px; width:35%"><b>' . $this->lang->line('niveau') . '</b>: ' . $niveau_txt . '</div>
                                            </div>
                                           ';
                        $decisionjury = 'Admis(e)';
                        if ($row->moy_finale < $this->config->item("moyenne_validation_matiere")) {
                            $decisionjury = 'Ajourné(e)';
                        }
                        $qr_params['savename'] = $path_qr . '/qr_stud_' . $row_etudiant->id;

                        $qr_params['data'] = $this->lang->line('etablissement') . ': ' . $this->config->item("etablissement_nom") . '| Etudiant: ' . $row_etudiant->matricule . ' - ' . $row_etudiant->nompren . ' | Filiere : ' . $filiere_txt . ' | Moyenne : ' . (number_format($mf, 2));
                        $qr_path = $this->ciqrcode->generate($qr_params);

                        $bottomConttent = '
                        <div style="width:100%; border: 1px solid #000; padding:5px; margin-top:5px;">
                            <div style="width:50%; float:left;">
                               <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('moyenne') . ': </b><div style="margin-left:75px;margin-top:-20px; height:0px; width:90px; border-bottom:1px dotted #000; width:100%;" >' . (number_format($row->moy_finale, 2)) . '</div></div>
                                    <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('mention') . ': </b><div style="margin-top:-20px; margin-left:70px; height:0px; width:90%; border-bottom:1px dotted #000;" >.' . $row->mention . '</div></div>
                            </div>
                            <div style="width:50%; float:left;">
                                 <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('session') . ': </b><div style="margin-top:-20px; margin-left:70px; height:0px; width:90%; border-bottom:1px dotted #000;" >.' . $session . '</div></div>
                                 <div style="width:100%; text-align:left; margin-top:15px; margin-bottom:15px;"><b>' . $this->lang->line('decisionjury') . ': </b><div style="margin-top:-20px; margin-left:110px; height:0px; width:90%; border-bottom:1px dotted #000;" >.' . $decisionjury . '</div></div>
                            </div>
                        </div>
                        
                        <div style="width:100%; padding:5px; margin-top:15px;">
                            <div style="width:50%; float:left;">
                                 <img  style="width:50px; heigh:50px;" src="' . $qr_path . '" />
                            </div>
                            <div style="width:50%; float:left;">
                                    <div style="margin-top:10px;margin-left:125px;">' . $this->config->item('responsable_etude') . '</div>
                            </div>
                        </div>
                      ';

                        $title_annee = ' <div style="width:100%; text-align:center; margin-top:0px;">- ' . $this->lang->line('anneescholaire') . ' ' . $annee_txt . ' -</div>';
                        $title = $this->koriss_report->get_rpt_title($this->lang->line('bulletin'));

                        $this->koriss_report->set_html_header_footer("ex", FALSE);
                        $this->koriss_report->addContent($title);
                        $this->koriss_report->addContent($title_annee);
                        $this->koriss_report->addContent($etudiant_infos);
                        $this->koriss_report->addContent($table);
                        $this->koriss_report->addContent($bottomConttent);
                        $this->koriss_report->addContent('<p style="page-break-after:always"></p>');
                    }
                    $r = $this->koriss_report->generate_pdf();
                    break;
                case 'f':
                    break;
            }

            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        }
    }

    public function dowload_template_by_filiere_niveau($filiere = FALSE, $niveau = FALSE, $matiere = FALSE) {
        if ($filiere && $niveau) {
            $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            $para = array($matiere, $currentYear[0]->id, $filiere, $niveau, $idInstitution);
            //lpad(e.id,8,'#')
            $query = "Select matricule, CONCAT(nom,' ',prenom) as nomPren, tel, email, 0,00 as note "
                    . "From dbs_etudiant e, dbs_inscription ins, dbs_etudiant_matiere em "
                    . "Where em.idMatiere = ? and em.idEtudiant = e.id and em.idAnnee = ins.idAnnee and e.id = ins.idEtudiant and ins.idAnnee = ? and ins.idFiliere = ? and ins.idNiveau = ? and e.idInstitution = ?";
            $rs = new RecordSet();
            $res = $rs->sql($query, $para);
            if ($res) {
                $this->load->library('excel');
                $f = $this->excel->create_file();

                $head = array("Matricule", "Nom & prenom", "email", "Tel.", 'Valeur');
                $f->add_sheet($res, array("matricule", "nomPren", "email", "tel", "note"), $head, 65, 4);
                $f->auto_resize_column(array('A', 'B', 'C', 'D', 'E'));

                $f->set_cell_value('A1', 'Vous pouvez modifer le style, mais pas l\'odre des colonnes');
                $f->set_cell_value('A2', 'Ne modifer pa le contenu de la colonne matricule.');
                $f->merge_cell('A1:E1');
                $f->merge_cell('A2:E2');

                $f->save();
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename=template.xls');
                header('Content-Transfer-Encoding: binary');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                ob_clean();
                flush();
                readfile($f->new_file_path);
                exit;
            }
        }
    }

    public function import_data_note() {
        $unthorize_ext = array("php", "html");
        if (isset($_FILES["import_data_note"])) {
            $ext = pathinfo($_FILES["import_data_note"]["name"], PATHINFO_EXTENSION);
            if (!in_array($ext, $unthorize_ext)) {
                $rs = new RecordSet();
                $idEval = $rs->escape($this->input->post("evaluation"));
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $this->load->library('general');
                $year = $this->input->post("annee");

                $sql = "insert into dbs_note (idEtudiant, idEvaluation, note, updatedOn)
                        Select ins.idEtudiant, $idEval as idEvaluation, 0  as note, '" . date("Y-m-d") . "' as updatedOn
                            FROM dbs_etudiant e, dbs_inscription ins, dbs_etudiant_matiere em
                            WHERE em.idMatiere = ? and em.idEtudiant = e.id and em.idAnnee = ins.idAnnee and e.id = ins.idEtudiant and ins.idAnnee = $year and ins.idFiliere = ? and ins.idNiveau = ?
                            and e.id NOT IN 
                                (SELECT idEtudiant from dbs_note where idEvaluation = $idEval)
                        ";
                $rs->query($sql, array($this->input->post("matiere"), $this->input->post("filiere"), $this->input->post("niveau")));

                $rs->sql("SELECT n.idEvaluation, n.idEtudiant , CONCAT(e.nom,' ', e.prenom) AS nompren, e.email, e.tel, note, matricule
                  FROM  dbs_note n, dbs_etudiant e
                  WHERE e.idInstitution = $idInstitution AND n.isUpdateable = 1 AND 
                      e.id = n.idEtudiant AND n.idEvaluation = $idEval");

                if ($rs->numberRecord > 0) {
                    $this->load->library('excel');
                    $xls_data = $this->excel->read_uploadfile('import_data_note');
                    $note = $xls_data->sheets[0];

                    //get_object_vars()

                    foreach ($rs->records AS &$row) {
                        $matricule = $row['matricule'];
                        $cell = array_search($matricule, $note, TRUE);
                        if ($cell) {
                            $rowNumber = preg_replace("/\D/", '', $cell);
                            if (isset($note["E" . $rowNumber]))
                                $row["note"] = $note["E" . $rowNumber];
                        }
                    }
                    print json_encode(array("status" => "success", "records" => $rs->records));
                } else {
                    print json_encode(array("status" => "fail"));
                }
            } else {
                print json_encode(array("status" => "fail", "errorCode" => "Ext.500"));
            }
        } else {
            print json_encode(array("status" => "fail", "errorCode" => "file.404"));
        }
    }

    public function import_data_mmp() {
        $unthorize_ext = array("php", "html");
        if (isset($_FILES["import_data_moyenne"])) {
            $ext = pathinfo($_FILES["import_data_moyenne"]["name"], PATHINFO_EXTENSION);
            if (!in_array($ext, $unthorize_ext)) {
                $rs = new RecordSet();
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

                $filiere = $this->input->post("filiere");
                $niveau = $this->input->post("niveau");
                $matiere = $this->input->post("matiere");

                $para = array(
                    $this->input->post("matiere"),
                    $this->input->post("niveau"),
                    $this->input->post("annee"),
                    $this->input->post("filiere"),
                    $this->input->post("matiere")
                );
                $rs = new RecordSet("SELECT i.idEtudiant, em.isUpdatable, matricule, CONCAT(nom,' ',prenom) as nompren, tel, moy_auto as auto_calculer, moy_finale
                             FROM dbs_etudiant e, dbs_inscription i, dbs_etudiant_matiere em
                             where em.idMatiere = ? and em.idEtudiant = e.id and em.idAnnee = i.idAnnee and e.id = i.idEtudiant and em.idEtudiant = e.id and i.idNiveau = ? and i.idAnnee = ? and i.idFiliere = ? and em.idMatiere = ? 
                            ", $para);

                if ($rs->numberRecord > 0) {
                    $this->load->library('excel');
                    $xls_data = $this->excel->read_uploadfile('import_data_moyenne');
                    $moyenne = $xls_data->sheets[0];

                    //get_object_vars()

                    foreach ($rs->records AS &$row) {
                        $cell = array_search($row['matricule'], $moyenne, TRUE);
                        if ($cell) {
                            $rowNumber = preg_replace("/\D/", '', $cell);
                            if (isset($moyenne["E" . $rowNumber]))
                                $row["moy_finale"] = "" . $moyenne["E" . $rowNumber];
                        }
                    }
                    print json_encode(array("status" => "success", "records" => $rs->records));
                } else {
                    $para = array(
                        $this->input->post("annee"),
                        $this->input->post("filiere"),
                        $this->input->post("niveau")
                    );
                    $rs = new RecordSet("SELECT id FROM dbs_etudiant e, dbs_inscription ins "
                            . "WHERE ins.idEtudiant = e.id and ins.idAnnee = ? and ins.idFiliere = ? AND ins.idNiveau = ? and idInstitution = $idInstitution", $para);

                    if ($rs->numberRecord > 0) {
                        $data = array(
                            "idMatiere" => $this->input->post("matiere")
                        );
                        $para = array($this->input->post("matiere"), $this->input->post("periode"));
                        $rsMoyenne = new RecordSet("SELECT round(SUM(ifnull(note,0))/count(note),2) AS moyenne, idEtudiant
                                        FROM dbs_evaluation e, dbs_note n
                                        WHERE e.id = n.idEvaluation AND idMatiere = ? AND idAnnee_periode = ?
                                        GROUP BY idEtudiant
                                        ", $para);
                        foreach ($rs->resultObject as $row) {
                            $find = $rsMoyenne->find("idEtudiant", $row->id, "moyenne");
                            $data["auto_calculer"] = 0;
                            $data["moy_finale"] = 0;
                            $data["idEtudiant"] = $row->id;
                            if (!is_null($find)) {
                                $data["auto_calculer"] = $find;
                                $data["moy_finale"] = $find;
                            }
                            $rs->insert($data, "dbs_moyenne");
                        }

                        $where = array(
                            "idMatiere" => $this->input->post("matiere"),
                            "idAnnee_periode" => $this->input->post("periode")
                        );
                        $rs->update(array("isUpdateable" => 0), $where, "dbs_evaluation");

                        $para = array(
                            $this->input->post("niveau"),
                            $this->input->post("annee"),
                            $this->input->post("filiere"),
                            $this->input->post("matiere")
                        );

                        $rs = new RecordSet("SELECT i.idEtudiant, m.isUpdatable, matricule, CONCAT(nom,' ',prenom) as nompren, tel, auto_calculer, moy_finale
                             FROM dbs_etudiant e, dbs_inscription i, dbs_moyenne m
                             where e.id = i.idEtudiant and m.idEtudiant = e.id and i.idNiveau = ? and i.idAnnee = ? and i.idFiliere = ? and m.idMatiere = ? 
                            ", $para);

                        if ($rs->numberRecord > 0) {
                            $this->load->library('excel');
                            $xls_data = $this->excel->read_uploadfile('import_data_moyenne');
                            $moyenne = $xls_data->sheets[0];
                            foreach ($rs->records AS &$row) {
                                $cell = array_search($row['matricule'], $moyenne, TRUE);
                                if ($cell) {
                                    $rowNumber = preg_replace("/\D/", '', $cell);
                                    if (isset($moyenne["E" . $rowNumber]))
                                        $row["moyenne_final"] = $moyenne["E" . $rowNumber];
                                }
                            }
                            print json_encode(array("status" => "success", "records" => $rs->records));
                        }else {
                            print json_encode(array("status" => "fail", "errorCode" => "emptylist"));
                        }
                    }
                }
            } else {
                print json_encode(array("status" => "fail", "errorCode" => "Ext.500"));
            }
        } else {
            print json_encode(array("status" => "fail", "errorCode" => "File.404"));
        }
    }

    public function fiche_deliberation($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));

        if (!$export) {
            $this->load->library('koriss_report');
            $rpt = new koriss_report("A4-L");

            $this->load->library('ciqrcode');
            $qr_params['level'] = 'H';
            $qr_params['size'] = 10;

            $para = array($this->input->post('periode'), $this->input->post('filiere'), $this->input->post('niveau'));
            $table = '<table><thead><tr><th class="al" rowspan="2" style="width:200px">' . $this->lang->line('etudiant') . '</th>';
            $resUe = $rs->sql('Select m.code as matiere, ue.code as ue, count(m.code) as n
                            from  dbs_matiere m, dbs_unite_enseignement ue 
                            where ue.id = m.idUe and m.idPeriode = ? and m.idFiliere = ? and m.idNiveau = ? 
                            Group by ue.id
                            order by m.idUe, m.code
                            ', $para);
            $res_mat = $rs->sql('Select m.code as matiere, ue.code as ue
                            from  dbs_matiere m, dbs_unite_enseignement ue 
                            where ue.id = m.idUe and m.idPeriode = ? and m.idFiliere = ? and m.idNiveau = ? 
                            order by m.idUe, m.code
                            ', $para);
            if ($resUe) {
                foreach ($resUe as $row) {
                    $table .= '<th class="ac" colspan="' . ($row->n + 1) . '">' . $row->ue . '</th>';
                }
            }
            $table .= '<th rowspan="2" style="text-rotate: 80">' . $this->lang->line('moygen') . '</th></tr><tr>';
            $matiere_etudiant_empty = array();
            if ($res_mat) {
                $current_ue = '';
                $firstime = TRUE;
                $n = 0;
                foreach ($res_mat as $row) {
                    if ($current_ue !== $row->ue) {
                        if ($firstime) {
                            $firstime = FALSE;
                        } else {
                            $table .= '<th style="text-rotate: 80">' . $this->lang->line('moyenne') . '</th>';
                            $matiere_etudiant_empty["moy___" . $n++] = '-';
                        }
                        $current_ue = $row->ue;
                    }
                    $matiere_etudiant_empty["$row->matiere"] = ' - ';
                    $table .= '<th style="text-rotate: 83">' . $row->matiere . '</th>';
                }
                $matiere_etudiant_empty["moy___" . $n++] = '-';
                $matiere_etudiant_empty["moy___g"] = '-';
                $table .= '<th style="text-rotate: 80">' . $this->lang->line('moyenne') . '</th>';
                $table .= '</tr>';
            }
            $table .= '</thead><tbody>';
            $etud = ($this->input->post('anonymat') > 0 ) ? "if(e.id<100000,lpad(e.id,6,'0'),e.id)" : "CONCAT(matricule, ' | ', nom,' ', prenom)";
            $para = array($this->input->post('filiere'), $this->input->post('niveau'), $this->input->post('annee'), $this->input->post('periode'));
            $res = $rs->sql("SELECT matricule, $etud AS etudiant, ifnull(round(em.moy_finale,2),'-') as mm, ifnull(round(moyue.moy_finale,2),'-') as mue, m.idUe, m.code as matiere, ifnull(round(mp.moy_finale,2),'-') as mop
                             FROM (((dbs_etudiant e, dbs_inscription i, dbs_moyenne_periodique mp)
                                        LEFT OUTER JOIN dbs_etudiant_matiere em ON em.idEtudiant = i.idEtudiant and em.idAnnee = i.idAnnee)
                                    LEFT OUTER JOIN dbs_matiere m ON m.id = em.idMatiere)
                                    LEFT OUTER JOIN dbs_moyenne_ue moyue ON moyue.idEtudiant = i.idEtudiant and moyue.idAnnee = i.idAnnee and moyue.idPeriode = mp.idPeriode and moyue.idUe = m.idUe
                                WHERE em.idPeriode = mp.idPeriode and mp.idEtudiant = e.id and mp.idAnnee = i.idAnnee and 
                                e.id = i.idEtudiant and i.idFiliere = ? and i.idNiveau = ? and i.idAnnee = ? and mp.idPeriode = ?
                                ORDER BY e.id, m.id, m.idUe
                            ",$para);

            $mat_etud = $matiere_etudiant_empty;
            $tbody = '';
            $currentStudent = '';
            $firstime = TRUE;
            $current_ue = '';
            $ue = 0;
            $moy = 0;
            $n_ = 0;
            $first_ue = TRUE;
            if ($res && $res_mat) {
                foreach ($res as $row) {
                    if ($currentStudent !== $row->etudiant) {
                        if ($firstime) {
                            $tbody .= '<tr><td class="al">' . $row->etudiant . '</td>';
                            $firstime = FALSE;
                            if (isset($mat_etud["$row->matiere"])) {
                                $mat_etud["$row->matiere"] = $row->mm;
                            }
                        } else {
                            $mat_etud["moy___" . $n_++] = $moy;
                            $mat_etud = array_values($mat_etud);
                            foreach ($mat_etud as $m) {
                                $tbody .= '<td class="ac">' . $m . '</td>';
                            }
                            $tbody .= '</tr><tr><td class="al">' . $row->etudiant . '</td>';
                        }
                        $mat_etud = $matiere_etudiant_empty;
                        if (isset($mat_etud["$row->matiere"])) {
                            $mat_etud["$row->matiere"] = $row->mm;
                        }
                        $mat_etud["moy___g"] = $row->mop;
                        $moy = $row->mue;
                        $currentStudent = $row->etudiant;
                        $current_ue = $row->idUe;
                        $n_ = 0;
                    } else {
                        if ($current_ue !== $row->idUe) {
                            $mat_etud["moy___" . $n_++] = $moy;
                        }
                        $current_ue = $row->idUe;
                        $moy = $row->mue;
                        $mat_etud["$row->matiere"] = $row->mm;
                    }
                }
                $mat_etud["moy___" . $n_++] = $moy;
                $mat_etud = array_values($mat_etud);
                foreach ($mat_etud as $m) {
                    $tbody .= '<td class="ac">' . $m . '</td>';
                }
                $tbody .= '</tr></tbody>';
                $table .= $tbody . '</table>';
            }

            $qr_params['savename'] = 'dbfiles/qr_code/qr_code_' . element('idUser', $this->session->userdata('logdata')) . '.png';

            $qr_params['data'] = 'Date impression : ' . date('d/m/Y H:i:s') . '| ' . $this->lang->line('anneescholaire') . ' : ' . $this->input->post('annee_txt') . ' | Filiere : ' . $this->input->post('periode_txt') . ' | Niveau : ' . $this->input->post('niveau_txt');
            $qr_path = $this->ciqrcode->generate($qr_params);

            $div = ' <div style="width:100%; text-align:left; margin-top:10px;">
                            <div style="margin-bottom:10px;" ><b>' . $this->lang->line('anneescholaire') . ': </b> ' . $this->input->post('annee_txt') . ' | ' . $this->input->post('periode_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('filiere') . ': </b> ' . $this->input->post('filiere_txt') . ' | ' . $this->input->post('niveau_txt') . '</div>
                   </div>
                   ';
            
            $div = ' <div style="width:100%; text-align:center; margin-top:10px;">
                            <div style="margin-bottom:10px;" ><b>' . $this->lang->line('anneescholaire') . ': </b> ' . $this->input->post('annee_txt') . ' | ' . $this->input->post('periode_txt').' - ' . $this->input->post('niveau_txt')  . ' | 
                            <b>' . $this->lang->line('filiere') . ': </b> ' . $this->input->post('filiere_txt'). ' | ' .$session. ' </div>
                   </div>
                   ';
            $bottom = ' <div style="width:100%; text-align:left; margin-top:40px; margin-bottom:40px;">
                            <div style="width:100%; padding:5px; margin-top:15px;">
                            
                                <div style="width:50%; float:left;">
                                        <div style="width:100%; text-align:left;"><b>' . ( $this->lang->line('presidentjury')) . '</b></div>
                                        <div style="width:100%; text-align:left; margin-top:150px;margin-bottom:150px;"><b>' . ($this->lang->line('membrejury')) . '</b></div>
                                </div>
                                <div style="width:50%; float:left; text-align:right;">
                                     <img  style="width:140px; heigh:140px;" src="' . $qr_path . '" />
                                </div>
                            </div>
                       </div>';



            $title = $rpt->get_rpt_title($this->lang->line('fichedeliberation'));
            $rpt_date = $rpt->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

            $rpt->set_html_header_footer();
            $rpt->addContent($rpt_date);
            $rpt->addContent($title);
            $rpt->addContent($div);
            $rpt->addContent($table . $bottom);
            if ($this->input->post('legend')) {
                $para = array($this->input->post("periode"), $this->input->post("niveau"), $this->input->post("filiere"));
                $res = $rs->sql('Select * from dbs_matiere where idPeriode = ? and idNiveau = ? and idFiliere = ?', $para);

                $legende = '<div><strong><u>Légende</u></strong></div><div>';
                if ($res) {
                    foreach ($res as $row) {
                        $legende .= '<b>' . $row->code . ':</b> ' . $row->description . '; ';
                    }
                }
                $legende .='</div>';
                $rpt->addContent($legende);
            }
            $r = $rpt->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $rpt->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($rs->isAuthorized(4013)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);
                $data['rsperiode'] = new RecordSet("Select id, description from dbs_periode Where idInstitution = ? ", $idInstitution);
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                                From dbs_niveau
                                                                Where isDeleted = 0 And idInstitution = ?
                                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                                From dbs_filiere
                                                                Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/report/fiche_deliberation', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_releve_note($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $this->lang->load("resultatscholaire", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        if ($ajax) {
            if ($rs->isAuthorized(4001)) {
                $sql = "Select id, datedebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $idInstitution "
                        . "Order by status, datedebut";
                $data["rsAnnee"] = new RecordSet($sql);

                $data['rsPeriode'] = new RecordSet("Select ap.id, p.description, dateDebut, dateFin, idAnnee 
                                                from dbs_annee_scholaire_periode ap, dbs_periode p
                                                where p.id = ap.idPeriode and ap.idInstitution = $idInstitution
                                                order by status,dateDebut
                                                ");
                $data["rsniveau"] = new RecordSet("Select id, description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, description
                                                From dbs_filiere
                                                Where isDeleted = 0 And idInstitution = ?
                                                Order by description", $idInstitution);

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/resultatscholaire/report/list_relever_note', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function rpt_get_releve_note($export = FALSE) {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $para = array(
            $this->input->post("etudiant"),
            $this->input->post("periode")
        );
        $tbody = '';
        $option = $this->input->post("option");

        $res = $rs->sql("SELECT round(n.note,2) as note, date_format(e.dateComposition,'%d/%m/%Y') as dateComposition, e.code, m.description as matiere
                  FROM  dbs_note n,dbs_evaluation e, dbs_matiere m 
                  WHERE e.id = idEvaluation and m.id = e.idMatiere AND n.idEtudiant = ? AND e.idAnnee_periode = ? 
                 ORDER BY matiere, dateComposition
                 ", $para);

        if ($res) {
            $matiere = '';
            foreach ($res as $row) {
                if ($matiere != $row->matiere) {
                    $matiere = $row->matiere;
                    $tbody .= '<tr><td class="thead" colspan="3"><b>' . $row->matiere . '</b></td></tr>';
                }
                $tbody .= '<tr><td>' . $row->code . '</td><td class="ac">' . $row->dateComposition . '</td><td class="ac">' . $row->note . '</td></tr>';
            }
        }

        if ($export) {
            $this->lang->load("resultatscholaire", $this->session->userdata('language'));
            $this->load->library('koriss_report');
            $table = ""
            ;
            $table = '
                        <table> 
                            <thead>
                                <tr>
                                <th class="al">' . $this->lang->line('evaluation') . '</th>
                                <th class="ac">' . $this->lang->line('datecomposition') . '</th>
                                <th class="ac">' . $this->lang->line('note') . '</th>
                               </tr>
                             </thead>
                            <tbody>   
                            ' . $tbody . '
                            </tbody>
                        </table>
                     ';

            $div = ' <div style="width:100%; text-align:left; margin-top:10px;">
                            <div style="margin-bottom:10px;" ><b>' . $this->lang->line('anneescholaire') . ': </b> ' . $this->input->post('annee_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('periodescholaire') . ': </b> ' . $this->input->post('periode_txt') . '</div>
                            <div style="margin-bottom:10px;"><b>' . $this->lang->line('etudiant') . ': </b> ' . $this->input->post('etudiant_txt') . '</div>
                   </div>
                   ';

            $title = $this->koriss_report->get_rpt_title($this->lang->line('relevenote'));
            $rpt_date = $this->koriss_report->get_rpt_date('<b>Date:</b> ' . date('d/mY'));

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($div);

            $this->koriss_report->addContent($table);

            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            if ($res) {
                print json_encode(array("status" => "success", "tbody" => $tbody));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    //end
}
