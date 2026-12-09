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
        $this->idInstitution = $this->session->userdata('idInstitution');
        $this->load->helper('functions_helper');
        $this->lang->load("finance_lang", $this->session->userdata('language'));
    }

    public function datatable_autre_paiement_effectuer() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;

        $and = ' ';
        $para = array();
        if ($this->input->post("annee") > 0) {
            $and .= ' and d.idAnnee = ? ';
            $para[] = $this->input->post("annee");
        }
        if ($this->input->post("typedepense") > 0) {
            $and .= ' and d.idTypedepense = ? ';
            $para[] = $this->input->post("typedepense");
        }
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and d.dateDepense between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }

        if (empty($this->input->post('search')['value'])) {
            $query = 'Select id, numDepense, date_format(dateDepense, "%d/%m/%Y") as dateDepense, libelle, beneficiaire, montant, reference, isConfirmed
                        from dbs_finance_paiement_effectuer_autre_depense d
                        where d.isDeleted = 0 ' . $and . ' order by id desc
                    ';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'Select id, numDepense, date_format(dateDepense, "%d/%m/%Y") as dateDepense, libelle, beneficiaire, montant, reference, isConfirmed
                        from dbs_finance_paiement_effectuer_autre_depense d
                        where d.isDeleted = 0 ' . $and . ' and (numDepense like ? OR libelle like ? OR beneficiaire like ? OR reference LIKE ?) order by id desc
                    ';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $delete = ' onclick="conf_gestion_depense_delete(' . $r->id . ')" ';
                $edit = ' onclick="gestion_depense_edit(' . $r->id . ')" ';
                $conf = ' onclick="gestion_depense_confirm(' . $r->id . ')" ';
                if ($r->isConfirmed) {
                    $edit = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                    $conf = ' class="disabled" ';
                }
                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a onclick="generate_bon_caisse(' . $r->id . ')" href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('bondecaisse') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a onclick="gestion_depense_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('viewdetail') . '</a></li>
                                    <li><a ' . $conf . ' href="javascript:"><i class="icon-thumbs-up"></i> ' . $this->lang->line('confirm') . '</a></li>
                                    <li><a ' . $edit . ' href="javascript:"><i class="fa fa-edit"></i> ' . $this->lang->line('modifier') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a id="btn_del_' . $r->id . '" data-id="' . $r->id . '" ' . $delete . ' href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->numDepense,
                    $r->dateDepense,
                    $r->libelle,
                    $r->beneficiaire,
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

    public function datatable_salaire_personnel() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;

        $and = ' and pay.idAnnee = ? ';
        $para = array($this->input->post("annee"));
        if ($this->input->post("month") != '') {
            $para[] = $this->input->post("month");
            $para[] = $this->input->post("month");
            $para[] = $this->input->post("month");
            $and .= ' and (date_format(pay.datePaie, "%m") = ? OR  date_format(s.dateDebut, "%m") = ? OR  date_format(s.dateFin, "%m") = ?) ';
        }

        if (empty($this->input->post('search')['value'])) {
            $query = "Select pay.id, numPaie, pay.isConfirmed, CONCAT(nom, ' ', prenom) AS nompren,  tel, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, Concat(DATE_FORMAT(dateDebut, '%d/%m/%Y'),'-', DATE_FORMAT(dateFin, '%d/%m/%Y')) as periode,
                      pay.montantPayer, pay.idComptebank, idSalaire, reference from dbs_finance_paiement_effectuer_personnel pay, dbs_rh_personnel p, dbs_rh_personnel_salaire s
                      where s.id = pay.idSalaire and s.idPersonnel = p.id " . $and . " ORDER BY pay.id desc ";
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = "Select pay.id, numPaie, pay.isConfirmed, CONCAT(nom, ' ', prenom) AS nompren,  tel, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, Concat(DATE_FORMAT(dateDebut, '%d/%m/%Y'),'-', DATE_FORMAT(dateFin, '%d/%m/%Y')) as periode,
                      pay.montantPayer, pay.idComptebank, idSalaire, reference from dbs_finance_paiement_effectuer_personnel pay, dbs_rh_personnel p, dbs_rh_personnel_salaire s
                      where s.id = pay.idSalaire and s.idPersonnel = p.id " . $and . " AND (numPaie like ? or date_format(datePaie, '%d/%m/%Y') LIKE ? OR p.matricule like ? or CONCAT(nom, ' ', prenom) LIKE ? OR tel like ?) ORDER BY pay.id desc ";
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $ck = '<input class="paiement_ck" type="checkbox" name="salaire[]" value="' . $r->id . '" />';
                $delete = ' onclick="confdelete_payeffectuer_salaire(this)" ';
                $edi = ' onclick="autre_paiement_recu_edit(' . $r->id . ')" ';
                if ($r->isConfirmed) {
                    $edi = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                    $ck = '<input disabled type="checkbox"  />';
                }
                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a onclick="pay_employe_print(' . $r->id . ')" href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('print') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a onclick="persobulletin_getbulletinpdf(' . $r->idSalaire . ')" href="javascript:"><i class="fa fa-file-pdf-o"></i> Bulletin de paie</a></li>
                                    <li><a onclick="paiment_personnel_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('viewdetail') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a id="btn_del_' . $r->id . '" data-id="' . $r->id . '" ' . $delete . ' href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . $ck . '</div>',
                    $r->numPaie,
                    $r->datePaie,
                    $r->nompren,
                    '<div class="ac">' . $r->periode . '</div>',
                    '<div class="ar">' . gl_format_number($r->montantPayer) . '</div>',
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

    public function datatable_salaire_vacataire() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;

        $and = ' pay.idAnnee = ? ';
        $para = array($this->input->post("annee"));
        if ($this->input->post("month") != '') {
            $para[] = $this->input->post("month");
            $para[] = $this->input->post("month");
            $para[] = $this->input->post("month");
            $para[] = $this->input->post("month");
            $and .= ' and (date_format(pay.datePaie, "%m") = ? OR  date_format(s.dateDebut, "%m") = ? OR  date_format(s.dateFin, "%m") = ? OR  date_format(d.dateDcpte, "%m") = ?) ';
        }

        if (empty($this->input->post('search')['value'])) {
            $query = "Select pay.id, numPaie, pay.isConfirmed, if(pay.idDecompte is null, CONCAT(ens.matricule, ': ', ens.nom, ' ', ens.prenom), CONCAT(e1.matricule, ': ', e1.nom, ' ', e1.prenom)) AS nompren, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, if(pay.idDecompte is null,s.numSalaire, d.numDecompte) as ref,
                      pay.montantPayer, pay.idComptebank, pay.idSalaire, pay.idDecompte, reference 
                      from (((dbs_finance_paiement_effectuer_vacataire pay left outer join dbs_enseignant_salaire s ON s.id = pay.idSalaire) LEFT OUTER JOIN dbs_enseignant ens ON s.idEnseignant = ens.id)
                            LEFT OUTER JOIN dbs_planning_cours_decompte d on d.id = pay.idDecompte) left outer join dbs_enseignant e1 ON e1.id = d.idEnseignant
                      where " . $and . " ORDER BY pay.id desc ";
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = "Select pay.id, numPaie, pay.isConfirmed, if(pay.idDecompte is null, CONCAT(ens.matricule, ': ', ens.nom, ' ', ens.prenom), CONCAT(e1.matricule, ': ', e1.nom, ' ', e1.prenom)) AS nompren, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, if(pay.idDecompte is null,s.numSalaire, d.numDecompte) as ref,
                      pay.montantPayer, pay.idComptebank, pay.idSalaire, pay.idDecompte, reference 
                      from (((dbs_finance_paiement_effectuer_vacataire pay left outer join dbs_enseignant_salaire s ON s.id = pay.idSalaire) LEFT OUTER JOIN dbs_enseignant ens ON s.idEnseignant = ens.id)
                            LEFT OUTER JOIN dbs_planning_cours_decompte d on d.id = pay.idDecompte) left outer join dbs_enseignant e1 ON e1.id = d.idEnseignant
                      where " . $and . " and (numPaie like ? or if(pay.idDecompte is null, CONCAT(ens.matricule, ' - ', ens.nom, ' ', ens.prenom, ' ', s.numSalaire), CONCAT(e1.matricule, ' - ', e1.nom, ' ', e1.prenom, ' ', d.numDecompte)) like ? OR date_format(datePaie, '%d/%m/%Y') LIKE ?) ORDER BY pay.id desc ";
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $ck = '<input class="paiement_ck" type="checkbox" name="salaire[]" value="' . $r->id . '" />';
                $delete = ' onclick="confdelete_payeffectuer_salaire(this)" ';
                $edi = ' onclick="autre_paiement_recu_edit(' . $r->id . ')" ';
                $sal_dcpte = '<li><a onclick="fiche_decompte(' . $r->idDecompte . ')" href="javascript:"><i class="fa fa-file-pdf-o"></i> Decompte</a></li>';
                if ($r->idSalaire > 0) {
                    $sal_dcpte = '<li><a onclick="etatbulletin_getbulletinpdf(' . $r->idSalaire . ')" href="javascript:"><i class="fa fa-file-pdf-o"></i> Bulletin de paie</a></li>';
                }
                if ($r->isConfirmed) {
                    $edi = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                    $ck = '<input disabled type="checkbox"  />';
                }
                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a onclick="pay_vac_print(' . $r->id . ')" href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('print') . '</a></li>
                                    <li class="divider"></li>
                                    ' . $sal_dcpte . '
                                    <li class="divider"></li>
                                    <li><a id="btn_del_' . $r->id . '" data-id="' . $r->id . '" ' . $delete . ' href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . $ck . '</div>',
                    $r->numPaie,
                    $r->datePaie,
                    $r->nompren,
                    $r->ref,
                    '<div class="ar">' . gl_format_number($r->montantPayer) . '</div>',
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

    public function datatable_autre_paiement_recu() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;

        $and = ' and p.idAnnee = ? ';
        $para = array($this->input->post("annee"));

        if ($this->input->post("typepaie") > 0) {
            $and .= ' and p.idType = ?';
            $para[] = $this->input->post("typepaie");
        }

        if (empty($this->input->post('search')['value'])) {
            $query = "SELECT *, date_format(datePaie, '%d/%m/%Y') as datePaie FROM dbs_finance_paiement_recu_autre p WHERE idInstitution = $this->idInstitution $and ORDER BY p.id desc ";
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = "SELECT *, date_format(datePaie, '%d/%m/%Y') as datePaie FROM dbs_finance_paiement_recu_autre p WHERE idInstitution = $this->idInstitution $and "
                    . " and (numPaie like ? or date_format(datePaie, '%d/%m/%Y') like ? or payeur like ? or description like ?) ORDER BY p.id desc ";
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $ck = '<input class="etudiant_ck" type="checkbox" name="apr[]" value="' . $r->id . '" />';
                $delete = ' onclick="confdelete_payeffectuer_salaire(this)" ';
                $edi = ' onclick="autre_paiement_recu_edit(' . $r->id . ')" ';
                if ($r->isConfirmed) {
                    $edi = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                    $ck = '<input disabled class="etudiant_ck" type="checkbox"  />';
                }
                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a onclick="autre_paiement_recu_print(' . $r->id . ')" href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('print') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a onclick="autre_paiement_recu_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('viewdetail') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a ' . $edi . ' href="javascript:"><i class="fa fa-edit"></i> ' . $this->lang->line('modifier') . '</a></li>
                                    <li><a id="btn_del_' . $r->id . '" data-id="' . $r->id . '" ' . $delete . ' href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . $ck . '</div>',
                    $r->numPaie,
                    $r->datePaie,
                    $r->payeur,
                    $r->description,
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

    public function datatable_engagement_etudiant() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;

        $and = ' and e.idAnnee = ? ';
        $para = array($this->input->post("annee"));

        if ($this->input->post("filiere") > 0) {
            $and .= ' and e.idFiliere = ?';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and e.idNiveau = ?';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and e.idSpecialite = ?';
            $para[] = $this->input->post("specialite");
        }

        if (empty($this->input->post('search')['value'])) {
            $query = "Select  e.*, concat(matricule, ' | ', nom, ' ', prenom) as etudiant, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, date_format(dateFin, '%d/%m/%Y') as dateFin, solde "
                    . "From (dbs_etudiant et, dbs_inscription ins, dbs_finance_engagement e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite "
                    . "Where et.id=ins.idEtudiant and ins.idFiliere=f.id and ins.idNiveau=n.id and e.idEtudiant=et.id and e.idFiliere=f.id and e.idNiveau=n.id and e.idAnnee=ins.idAnnee $and order by e.id desc";
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = "Select  e.*, concat(matricule, ' | ', nom, ' ', prenom) as etudiant, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, date_format(dateFin, '%d/%m/%Y') as dateFin, solde "
                    . "From (dbs_etudiant et, dbs_inscription ins, dbs_finance_engagement e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite "
                    . "Where et.id=ins.idEtudiant and ins.idFiliere=f.id and ins.idNiveau=n.id and e.idEtudiant=et.id and e.idFiliere=f.id and e.idNiveau=n.id and e.idAnnee=ins.idAnnee $and "
                    . "and (numEngagement like ? or date_format(e.dateEngagement, '%d/%m/%Y') like ? or CONCAT(matricule, ' | ', nom,' ', prenom) like ?) order by e.id desc";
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
                                     <li><a onclick="print_engagement(' . $r->id . ')" href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('print') . '</a></li>
                                     <li class="divider"></li>
                                     <li><a onclick="engagement_etudiant_edit(' . $r->id . ')" href="javascript:"><i class="fa fa-edit"></i> ' . $this->lang->line('modifier') . '</a></li>
                                     <li class="divider"></li>
                                    <li><a id="btn_Del_' . $r->id . '" onclick="conf_delete_engagement(this)" data-id="' . $r->id . '" href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';

                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->numEngagement,
                    $r->etudiant,
                    $r->classe,
                    '<div class="ac">' . $r->dateFin . '</div>',
                    '<div class="ar">' . gl_format_number($r->solde) . '</div>',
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

    public function datatable_remise_etudiant() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and r.idAnnee = ? ';
        $para = array($this->input->post("annee"));

        if ($this->input->post("filiere") > 0) {
            $and .= ' and r.idFiliere = ?';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and r.idNiveau = ?';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and r.idSpecialite = ?';
            $para[] = $this->input->post("specialite");
        }
        if ($this->input->post("etudiant") > 0) {
            $and .= ' and r.idEtudiant = ?';
            $para[] = $this->input->post("etudiant");
        }
        if (empty($this->input->post('search')['value'])) {
            $query = "SELECT r.*, date_format(dateRemise, '%d/%m/%Y') as dateRemise, CONCAT(matricule,' | ', nom,' ', prenom) AS etudiant, email, tel
                                            FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_remise r
                                            WHERE r.isDeleted = 0 and  r.idEtudiant = e.id and r.idFiliere = ins.idFiliere and r.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                            Order by r.id desc";
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = "SELECT r.*, date_format(dateRemise, '%d/%m/%Y') as dateRemise, CONCAT(matricule,' | ', nom,' ', prenom) AS etudiant, email as email, tel
                                            FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_remise r
                                            WHERE r.isDeleted = 0  and r.idEtudiant = e.id and r.idFiliere = ins.idFiliere and r.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                                and (numRemise like ? or date_format(r.dateRemise, '%d/%m/%Y') like ? or CONCAT(matricule, ' | ', nom,' ', prenom) like ?) 
                                            Order by r.id desc";
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $ck = '<input class="etudiant_ck" type="checkbox" name="remise[]" value="' . $r->id . '" />';
                $delete = ' onclick="conf_delete_remise(this)" ';
                if ($r->isConfirmed) {
                    $delete = ' class="disabled" ';
                    $ck = '<input disabled class="etudiant_ck" type="checkbox"  />';
                }
                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                     <li><a onclick="remise_etudiant_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('viewdetail') . '</a></li>
                                     <li class="divider"></li>
                                     <li><a id="btn_' . $r->id . '" data-charge="' . $r->idCharge . '" data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-remise="' . $r->id . '" data-etudiant="' . $r->idEtudiant . '" data-montant="' . $r->montant . '" ' . $delete . ' href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';

                $data[] = array(
                    '<div class="ac">' . $ck . '</div>',
                    $r->dateRemise,
                    $r->numRemise,
                    $r->description,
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

    public function datatable_charge_etudiant() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $createdBy = $this->session->userdata('idUser');
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and c.idAnnee = ? ';
        $para = array($this->input->post("annee"));

        if ($this->input->post("filiere") > 0) {
            $and .= ' and c.idFiliere = ?';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and c.idNiveau = ?';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and c.idSpecialite = ?';
            $para[] = $this->input->post("specialite");
        }
        if ($this->input->post("etudiant") > 0) {
            $and .= ' and c.idEtudiant = ?';
            $para[] = $this->input->post("etudiant");
        }
        if ($this->input->post("typeCharge") > 0) {
            $and .= ' and c.idType = ?';
            $para[] = $this->input->post("typeCharge");
        }
        if (empty($this->input->post('search')['value'])) {
            $query = "SELECT c.*, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, (c.montant - c.montantPayer) as restePayer, date_format(dateCharge, '%d/%m/%Y') as dateCharge, CONCAT(matricule,' | ', nom,' ', prenom) AS etudiant, email as email, tel, concat(numCharge, ' - ',t.libelle) as charge
                                            FROM (dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite 
                                            WHERE ins.idFiliere=f.id and ins.idNiveau=n.id  and c.isDeleted = 0 and t.id = c.idType and c.idEtudiant = e.id and c.idFiliere = ins.idFiliere and c.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                            Order by c.id desc";
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = "SELECT c.*, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, (c.montant - c.montantPayer) as restePayer, date_format(dateCharge, '%d/%m/%Y') as dateCharge, CONCAT(matricule,' | ', nom,' ', prenom) AS etudiant, email as email, tel, concat(numCharge, ' - ',t.libelle) as charge
                                            FROM (dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite 
                                            WHERE ins.idFiliere=f.id and ins.idNiveau=n.id  and c.isDeleted = 0 and t.id = c.idType and c.idEtudiant = e.id and c.idFiliere = ins.idFiliere and c.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                                and (numCharge like ? or date_format(c.dateCharge, '%d/%m/%Y') like ? or CONCAT(matricule, ' | ', nom,' ', prenom) like ?) 
                                            Order by c.id desc";
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $ck = '<input class="etudiant_ck" type="checkbox" name="charge[]" value="' . $r->id . '" />';
                $delete = ' onclick="conf_delete_charge(this)" ';
                if ($r->isConfirmed) {
                    $delete = ' class="disabled" ';
                    $ck = '<input disabled class="etudiant_ck" type="checkbox"  />';
                }
                if ($r->montantPayer > 0) {
                    $delete = ' class="disabled" ';
                }
                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                     <li><a onclick="charge_etudiant_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('viewdetail') . '</a></li>
                                     <li class="divider"></li>
                                     <li><a id="btn_' . $r->id . '" data-annee="' . $r->idAnnee . '" data-filiere="' . $r->idFiliere . '" data-charge="' . $r->id . '" data-etudiant="' . $r->idEtudiant . '" data-montant="' . $r->montant . '" ' . $delete . ' href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';

                $data[] = array(
                    '<div class="ac">' . $ck . '</div>',
                    $r->dateCharge,
                    $r->etudiant,
                    $r->classe,
                    $r->charge,
                    '<div class="ar">' . gl_format_number($r->montant) . '</div>',
                    '<div class="ar">' . gl_format_number($r->montantPayer) . '</div>',
                    '<div class="ar">' . gl_format_number($r->restePayer) . '</div>',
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

    public function datatable_versement_etudiant() {
        $rs = new RecordSet();
        $this->lang->load("finance_lang", $this->session->userdata('language'));
        $this->load->library('general');
        $createdBy = $this->session->userdata('idUser');

        if ($this->input->post("user") > 0) {
            $createdBy = $this->input->post("user");
        }
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $and = ' and v.idAnnee = ?';
        $para = array($this->input->post("annee"));

        if ($this->input->post("methodepaie") > 0) {
            $and .= ' and v.idMethode = ?';
            $para[] = $this->input->post("methodepaie");
        }
        if ($this->input->post("compte") > 0) {
            $and .= ' and v.idComptebank = ?';
            $para[] = $this->input->post("compte");
        }
        if ($this->input->post("filiere") > 0) {
            $and .= ' and v.idFiliere = ?';
            $para[] = $this->input->post("filiere");
        }
        if ($this->input->post("niveau") > 0) {
            $and .= ' and v.idNiveau = ?';
            $para[] = $this->input->post("niveau");
        }
        if ($this->input->post("specialite") > 0) {
            $and .= ' and v.idSpecialite = ?';
            $para[] = $this->input->post("specialite");
        }
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and v.dateVersement between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }
        if (empty($this->input->post('search')['value'])) {
            $query = 'SELECT v.*, numVersement, date_format(v.dateVersement, "%d/%m/%Y") as dateVersement, CONCAT(matricule," | ",nom," ", prenom) AS etudiant, email as email, tel
                                 FROM dbs_etudiant e, dbs_finance_etudiant_versement v
                                 WHERE v.isDeleted = 0 and v.idEtudiant =e.id ' . $and . ' and v.createdBy = ' . $createdBy . ' order by v.id desc ';
            $rs = new RecordSet($query, $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $query = 'SELECT v.*, numVersement, date_format(v.dateVersement, "%d/%m/%Y") as dateVersement,  CONCAT(matricule, " | ", nom," ", prenom) AS etudiant, email as email, tel  '
                    . 'FROM dbs_etudiant e, dbs_finance_etudiant_versement v '
                    . 'Where v.isDeleted = 0 and v.idEtudiant =e.id and  v.createdBy =' . $createdBy . ' '
                    . $and . ' and (numVersement like ? or date_format(v.dateVersement, "%d/%m/%Y") like ? or CONCAT(matricule, " | ", nom," ", prenom) like ?) order by v.id desc ';
            $rs = new RecordSet($query, $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $recu = '<li><a title="' . $this->lang->line('recu') . '" id="ve_btn_recu_' . $r->id . '" data-versement=' . $r->id . ' onclick="recu_versement(this)"  href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('print') . '</a></li>';
                $ck = '<input class="etudiant_ck" type="checkbox" name="versement[]" value="' . $r->id . '" />';
                $delete = ' onclick="conf_delete_versement(this)" ';
                if ($r->isConfirmed) {
                    $delete = ' class="disabled" ';
                    $ck = '<input disabled class="etudiant_ck" type="checkbox"  />';
                }
                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">'
                        . $recu .
                        '<li class="divider"></li>
                                     <li><a onclick="view_versement_etudiant(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('detailverse') . '</a></li>
                                     <li class="divider"></li>
                                     <li><a id="btn_' . $r->id . '" data-id="' . $r->id . '" data-id="' . $r->id . '" data-id="' . $r->id . '" data-id="' . $r->id . '" ' . $delete . ' href="javascript:"><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';

                $data[] = array(
                    '<div class="ac">' . $ck . '</div>',
                    $r->numVersement,
                    $r->dateVersement,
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

    public function salaire_vacataire_confirm() {
        $rs = new RecordSet();
        $salaire = $this->input->post('salaire');
        $n = sizeof($salaire);
        for ($i = 0; $i < $n; $i++) {
            $res = $rs->sql('Select * from dbs_finance_paiement_effectuer_vacataire where id = ? ', $salaire[$i]);
            if ($res[0]->idComptebank > 0) {
                $data_ = array(
                    'idComptebank' => $res[0]->idComptebank,
                    'reference' => $res[0]->reference,
                    'libelle' => 'Suppresstion versement salaire personel [Salaire ID: ' . $res[0]->idSalaire . ']',
                    'montantDebit' => $res[0]->montantPayer
                );
                $rs->insert($data_, 'dbs_finance_transaction_bank');
                $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($res[0]->montantPayer, $res[0]->idComptebank));
            }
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
        $idInstitution = $this->session->userdata('idInstitution');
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
            $res = $rs->sql('Select matricule, pt.libelle as profession, CONCAT(e.nom," ", e.prenom) as nompren, date_format(datePaie, "%d/%m/%Y") as datePaie, elSB.montant AS sb, elUTS.montant as iuts
                        from (dbs_rh_personnel_salaire s, dbs_finance_paiement_effectuer_personnel ps,  dbs_rh_personnel_salaire_element elSB, dbs_rh_personnel_salaire_element elUTS, dbs_rh_personnel e, dbs_institution ins )
                            left outer join dbs_rh_personnel_poste pt on pt.id = e.idPoste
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
                $data['rsUser'] = new RecordSet("Select distinct u.id, concat(p.matricule, ' - ', p.nom, ' ',p.prenom) as nomPren from dbs_sys_user u, dbs_rh_personnel p where p.id=u.idPersonnel and p.idInstitution = $this->idInstitution  and u.isDeleted = 0 ");
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);
                $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
                $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
                $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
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
        $specialite = $this->input->post("specialite");
        $title = $this->koriss_report->get_rpt_title($this->lang->line('recetteperiodik'));

        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:100%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($specialite > 0 ? "<b> Option</b>" . $this->input->post('specialite_txt') : '') . '</div>
                            </div>';
        $amounttotal = 0;
        switch ($option) {
            case 'detailler':
                $and = '';
                $para = array('%' . $remarque . '%', $annee);
                if ($filiere > 0) {
                    $para[] = $filiere;
                    $and .= ' and v.idFiliere = ? ';
                }
                if ($niveau > 0) {
                    $para[] = $niveau;
                    $and .= ' and v.idNiveau = ? ';
                }
                if ($specialite > 0) {
                    $para[] = $specialite;
                    $and .= ' and v.idSpecialite = ? ';
                }
                if ($dd !== '' && $df !== '') {
                    $title = $this->koriss_report->get_rpt_title($this->lang->line('recettedu') . $dd . ' ' . $this->lang->line('au') . $df);
                    $para[] = $rs->toDate($dd);
                    $para[] = $rs->toDate($df);
                    $and .= ' and v.dateVersement  Between ? and ? ';
                }
                if ($this->input->post("methodepaie") > 0) {
                    $and .= ' and v.idMethode = ?';
                    $para[] = $this->input->post("methodepaie");
                }
                if ($this->input->post("compte") > 0) {
                    $and .= ' and v.idComptebank = ?';
                    $para[] = $this->input->post("compte");
                }
                if ($user > 0) {
                    $para[] = $user;
                    $and .= ' and v.createdBy = ? ';
                }
                $res = $rs->sql("SELECT v.*, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, date_format(dateVersement, '%d/%m/%Y') as  dateVersement, CONCAT(e.matricule, ' | ', e.nom,' ', e.prenom) AS etudiant, e.email as email, e.tel, CONCAT(p.matricule, ' - ', p.nom,' ', p.prenom) AS user
                                 FROM (((dbs_etudiant e, dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id = v.idSpecialite) left outer join dbs_sys_user u on u.id = v.createdBy) left outer join dbs_rh_personnel p ON p.id = u.idPersonnel
                                 WHERE v.idFiliere = f.id and v.idNiveau = n.id and v.isDeleted = 0 and v.idEtudiant =e.id  AND e.idInstitution = $this->idInstitution and v.remarque like ? and v.idAnnee = ?
                                 $and order by v.createdBy, v.id desc", $para);

                $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

                $table = '<table><thead><tr><th class="ac">#</th><th class="al">' . $this->lang->line('numversement') . '</th><th class="al">' . $this->lang->line('date') . '</th><th style="width:350px;" class="al">' . $this->lang->line('etudiant') . '</th><th  style="width:150px;" class="al">' . $this->lang->line('classe') . '</th><th  style="width:200px;" class="al">' . $this->lang->line('remarque') . '</th><th  style="width:100px; background: #ededf0;" class="ar">' . $this->lang->line('montantverser') . '</th></tr></thead><tbody>';

                if ($res) {
                    $first = TRUE;
                    $current_user = '--';
                    $st = 0;
                    $i = 1;
                    $j = 1;
                    foreach ($res as $row) {
                        if ($row->user != $current_user) {
                            if ($first) {
                                $table .= '<tr><td style="background:#f9f9fa;" colspan="7">' . $row->user . '</td></tr>';
                                $first = FALSE;
                            } else {
                                $table .= '<tr><td class="ar" colspan="6"><b>SOUS TOTAL ' . ($j++) . '</td><td class="ar"><b>' . gl_format_number($st) . '</b></td></tr><tr><td style="background:#f9f9fa;" colspan="7">' . $row->user . '</td></tr>';
                            }
                            $st = 0;
                            $current_user = $row->user;
                        }
                        $st += $row->montant;
                        $amounttotal += $row->montant;
                        $row->montant = gl_format_number($row->montant);
                        $table .= '<tr><td class="ac">' . ($i++) . '</td><td>' . $row->numVersement . '</td><td>' . $row->dateVersement . '</td><td>' . $row->etudiant . '</td><td class="al">' . $row->classe . '</td><td>' . $row->remarque . '</td><td style="text-align:right;width:130px; background: #ededf0;">' . $row->montant . '</td></tr>';
                    }
                    $table .= '<tr><td class="ar" colspan="6"><b>SOUS TOTAL ' . ($j++) . '</b></td><td class="ar"><b>' . gl_format_number($st) . '</b></td></tr>'
                            . '<tr><td class="ar" colspan="7"></td></tr>'
                            . '<tr><td  style="background:#f9f9fa;" class="ar" colspan="6"><b>GRAND TOTAL</b></td><td style="background:#f9f9fa;" class="ar"><b>' . gl_format_number($amounttotal) . '</b></td></tr>';
                }
                $table .= '</tbody></table>';
                $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                $note = '<div style="width:100%;">
                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                </div>';

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($top_div . $note);
                $this->koriss_report->addContent($table);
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
                if ($this->input->post("methodepaie") > 0) {
                    $and .= ' and v.idMethode = ?';
                    $para[] = $this->input->post("methodepaie");
                }
                if ($this->input->post("compte") > 0) {
                    $and .= ' and v.idComptebank = ?';
                    $para[] = $this->input->post("compte");
                }
                if ($user > 0) {
                    $para[] = $user;
                    $and .= ' and v.createdBy = ? ';
                }
                $res = $rs->sql("SELECT f.description as filiere, if(s.id is null, n.description, concat(n.description, ' <b> option </b> ', s.code)) as niveau, sum(v.montant) as montant
                                 FROM (((dbs_etudiant e, dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id = v.idSpecialite) left outer join dbs_sys_user u on u.id = v.createdBy) left outer join dbs_rh_personnel p ON p.id = u.idPersonnel
                                 WHERE v.isDeleted = 0 and v.idEtudiant = e.id and v.idFiliere = f.id and v.idNiveau = n.id and e.idInstitution = $this->idInstitution and v.remarque like ? and v.idAnnee = ?
                                 $and Group by v.idFiliere, v.idNiveau Order by v.createdBy, f.description, n.description", $para);

                $table = '<table><thead><tr><th style="width:100px;" class="ac">#</th><th class="al">' . $this->lang->line('libelle') . '</th><th style="width:120px;" class="ar">' . $this->lang->line('montant') . '</th></tr></thead><tbody>';
                $total = 0;
                $filiere = '';
                $i = 1;
                $firsttime = TRUE;
                $total_gen = 0;
                if ($res) {
                    foreach ($res as $row) {
                        if ($filiere !== $row->filiere) {
                            if ($firsttime) {
                                $firsttime = FALSE;
                            } else {
                                $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('subtotal') . '</b></td><td class="ar"><b>' . gl_format_number($total) . '</b></td></tr>';
                            }
                            $table .= '<tr><td class="ac">' . ($i++) . '</td><td colspan="2" class="al"><b>' . $row->filiere . '</b></td></tr>';
                            $filiere = $row->filiere;
                            $total = 0;
                        }
                        $table .= '<tr><td class="ar" colspan="2">' . $row->niveau . '</td><td class="ar">' . gl_format_number($row->montant) . '</td></tr>';
                        $total += $row->montant;
                        $total_gen += $row->montant;
                    }
                    $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('subtotal') . '</b></td><td class="ar"><b>' . gl_format_number($total) . '</b></td></tr><tr><td colspan="3"></td></tr>';
                }
                $table .= '<tr><td class="ar" colspan="2"><b>' . $this->lang->line('totalversement') . '</b></td><td class="ar"><b>' . gl_format_number($total_gen) . '</b></td></tr></tbody></table>';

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
                $r = $this->koriss_report->generate_pdf();
                print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
                break;
            default:
                break;
        }
    }

    public function versement_etudiant_etat_search_excel() {
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $dd = $this->input->get("dd");
        $df = $this->input->get("df");
        $remarque = $this->input->get("remarque");
        $annee = $this->input->get("annee");
        $option = $this->input->get("option");
        $user = $this->input->get("user");
        $filiere = $this->input->get("filiere");
        $niveau = $this->input->get("niveau");
        $specialite = $this->input->get("specialite");
        $title = $this->koriss_report->get_rpt_title($this->lang->line('recetteperiodik'));
        $table = '';
        switch ($option) {
            case 'detailler':
                $and = '';
                $para = array('%' . $remarque . '%', $annee);
                if ($filiere > 0) {
                    $para[] = $filiere;
                    $and .= ' and v.idFiliere = ? ';
                }
                if ($niveau > 0) {
                    $para[] = $niveau;
                    $and .= ' and v.idNiveau = ? ';
                }
                if ($specialite > 0) {
                    $para[] = $specialite;
                    $and .= ' and v.idSpecialite = ? ';
                }
                if ($dd !== '' && $df !== '') {
                    $title = $this->koriss_report->get_rpt_title($this->lang->line('recettedu') . $dd . ' ' . $this->lang->line('au') . $df);
                    $para[] = $rs->toDate($dd);
                    $para[] = $rs->toDate($df);
                    $and .= ' and v.dateVersement  Between ? and ? ';
                }
                if ($this->input->get("methodepaie") > 0) {
                    $and .= ' and v.idMethode = ?';
                    $para[] = $this->input->get("methodepaie");
                }
                if ($this->input->get("compte") > 0) {
                    $and .= ' and v.idComptebank = ?';
                    $para[] = $this->input->get("compte");
                }
                if ($user > 0) {
                    $para[] = $user;
                    $and .= ' and v.createdBy = ? ';
                }
                $res = $rs->sql("SELECT v.*, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, date_format(dateVersement, '%d/%m/%Y') as  dateVersement, CONCAT(e.matricule, ' | ', e.nom,' ', e.prenom) AS etudiant, e.email as email, e.tel, CONCAT(p.matricule, ' - ', p.nom,' ', p.prenom) AS user
                                 FROM (((dbs_etudiant e, dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id = v.idSpecialite) left outer join dbs_sys_user u on u.id = v.createdBy) left outer join dbs_rh_personnel p ON p.id = u.idPersonnel
                                 WHERE v.idFiliere = f.id and v.idNiveau = n.id and v.isDeleted = 0 and v.idEtudiant =e.id and e.id = v.idEtudiant AND e.idInstitution = $this->idInstitution and v.remarque like ? and v.idAnnee = ?
                                 $and order by v.createdBy, v.id desc", $para);

                $table = '<table><thead><tr><th class="ac">#</th><th class="al">' . $this->lang->line('numversement') . '</th><th class="al">' . $this->lang->line('date') . '</th><th style="width:350px;" class="al">' . $this->lang->line('etudiant') . '</th><th  style="width:150px;" class="al">' . $this->lang->line('classe') . '</th><th  style="width:200px;" class="al">' . $this->lang->line('remarque') . '</th><th  style="width:100px; background: #ededf0;" class="ar">' . $this->lang->line('montantverser') . '</th></tr></thead><tbody>';

                if ($res) {
                    $first = TRUE;
                    $current_user = '--';
                    $st = 0;
                    $i = 1;
                    $j = 1;
                    foreach ($res as $row) {
                        if ($row->user != $current_user) {
                            if ($first) {
                                $table .= '<tr><td style="background:#f9f9fa;" colspan="7">' . $row->user . '</td></tr>';
                                $first = FALSE;
                            } else {
                                $table .= '<tr><td class="ar" colspan="6"><b>SOUS TOTAL ' . ($j++) . '</td><td class="ar"><b>' . gl_format_number($st) . '</b></td></tr><tr><td style="background:#f9f9fa;" colspan="7">' . $row->user . '</td></tr>';
                            }
                            $st = 0;
                            $current_user = $row->user;
                        }
                        $st += $row->montant;
                        $amounttotal += $row->montant;
                        $row->montant = gl_format_number($row->montant);
                        $table .= '<tr><td class="ac">' . ($i++) . '</td><td>' . $row->numVersement . '</td><td>' . $row->dateVersement . '</td><td>' . $row->etudiant . '</td><td class="al">' . $row->classe . '</td><td>' . $row->remarque . '</td><td style="text-align:right;width:130px; background: #ededf0;">' . $row->montant . '</td></tr>';
                    }
                    $table .= '<tr><td class="ar" colspan="6"><b>SOUS TOTAL ' . ($j++) . '</b></td><td class="ar"><b>' . gl_format_number($st) . '</b></td></tr>'
                            . '<tr><td class="ar" colspan="7"></td></tr>'
                            . '<tr><td  style="background:#f9f9fa;" class="ar" colspan="6"><b>GRAND TOTAL</b></td><td style="background:#f9f9fa;" class="ar"><b>' . gl_format_number($amounttotal) . '</b></td></tr>';
                }
                $table .= '</tbody></table>';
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
                if ($this->input->get("methodepaie") > 0) {
                    $and .= ' and v.idMethode = ?';
                    $para[] = $this->input->get("methodepaie");
                }
                if ($this->input->get("compte") > 0) {
                    $and .= ' and v.idComptebank = ?';
                    $para[] = $this->input->get("compte");
                }
                if ($user > 0) {
                    $para[] = $user;
                    $and .= ' and v.createdBy = ? ';
                }
                $res = $rs->sql("SELECT f.description as filiere, if(s.id is null, n.description, concat(n.description, ' <b> option </b> ', s.code)) as niveau, sum(v.montant) as montant
                                 FROM (((dbs_etudiant e,  dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id = ins.idSpecialite) left outer join dbs_sys_user u on u.id = v.createdBy) left outer join dbs_rh_personnel p ON p.id = u.idPersonnel
                                 WHERE v.idFiliere = f.id and v.idNiveau = n.id and v.isDeleted = 0 and v.idEtudiant =e.id and  e.id = v.idEtudiant AND e.idInstitution = $this->idInstitution and v.remarque like ? and v.idAnnee = ?
                                 $and Group by v.idFiliere, v.idNiveau Order by v.createdBy, f.description, n.description", $para);

                $table = '<table><thead><tr><th style="width:100px;" class="ac">#</th><th class="al">' . $this->lang->line('libelle') . '</th><th style="width:120px;" class="ar">' . $this->lang->line('montant') . '</th></tr></thead><tbody>';
                $total = 0;
                $filiere = '';
                $i = 1;
                $firsttime = TRUE;
                $total_gen = 0;
                if ($res) {
                    foreach ($res as $row) {
                        if ($filiere !== $row->filiere) {
                            if ($firsttime) {
                                $firsttime = FALSE;
                            } else {
                                $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('subtotal') . '</b></td><td class="ar"><b>' . gl_format_number($total) . '</b></td></tr>';
                            }
                            $table .= '<tr><td class="ac">' . ($i++) . '</td><td colspan="2" class="al"><b>' . $row->filiere . '</b></td></tr>';
                            $filiere = $row->filiere;
                            $total = 0;
                        }
                        $table .= '<tr><td class="ar" colspan="2">' . $row->niveau . '</td><td class="ar">' . gl_format_number($row->montant) . '</td></tr>';
                        $total += $row->montant;
                        $total_gen += $row->montant;
                    }
                    $table .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('subtotal') . '</b></td><td class="ar"><b>' . gl_format_number($total) . '</b></td></tr><tr><td colspan="3"></td></tr>';
                }
                $table .= '<tr><td class="ar" colspan="2"><b>' . $this->lang->line('totalversement') . '</b></td><td class="ar"><b>' . gl_format_number($total_gen) . '</b></td></tr></tbody></table>';

                break;
            default:
                break;
        }

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function etat_compte_etudiant($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5014)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY id desc";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);

                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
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
        $reste = $rs->sql('Select sum(montant - cumlRemise - montantPayer) as montant from dbs_finance_etudiant_charge where isDeleted = 0 and idEtudiant = ? and idAnnee != ? ', array($idEtudiant, $annee));
        $res = $rs->sql("Select * from ((SELECT t.libelle, date_format(dateCharge, '%d/%m/%Y') as dateTrans, (c.montant + cumlRemise) as charge, ' - ' as versement, cumlRemise 
                        from dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t where c.isDeleted=0 and t.id = c.idType and idAnnee = ? and idEtudiant = ? and idFiliere = ?)
                            UNION
                        (SELECT CONCAT('Versement ',numVersement, ' / Charge ', c.numCharge) as libelle, date_format(dateVersement, '%d/%m/%Y') as dateTrans,
                              ' - ' as charge, vc.montantPayer as versement, 0 as cumlRemise 
                              from dbs_finance_etudiant_versement v, dbs_finance_etudiant_versement_charge vc, dbs_finance_etudiant_charge c where c.id = vc.idCharge and vc.idVersement = v.id and  v.isDeleted = 0 and c.idAnnee = ? and v.idEtudiant = ? and v.idFiliere = ?)
                              ) as t order by dateTrans, libelle
                        ", array($annee, $idEtudiant, $filiere, $annee, $idEtudiant, $filiere));
        $this->load->library('koriss_report');

        $vers_ant = 0;
        /* $versant = $rs->sql('Select sum(vc.montantPayer) as montant '
          . 'from dbs_finance_etudiant_versement_charge vc, dbs_finance_etudiant_versement ev, dbs_finance_etudiant_charge ec '
          . 'where ev.isDeleted = 0 and vc.idVersement = ev.id and ec.id = vc.idCharge and ec.idAnnee != ev.idAnnee and ev.idAnnee = ?  and ec.idEtudiant = ? ', array($annee, $idEtudiant));
          if($versant){
          $vers_ant = $versant[0]->montant;
          }
         *  
         * 
         */

        $totalversement = 0;
        $totalcharge = 0;
        $totalRemise = 0;

        if ($res) {
            foreach ($res as $row) {
                $totalRemise += $row->cumlRemise;
                $totalversement += (is_numeric($row->versement)) ? $row->versement : 0;
                $row->versement = ($row->versement == ' - ') ? $row->versement : gl_format_number($row->versement);
                $totalcharge += (is_numeric($row->charge)) ? $row->charge : 0;
                $row->charge = ($row->charge == ' - ') ? $row->charge : gl_format_number($row->charge);
            }
        }
        $solde = $totalcharge + $vers_ant - $totalversement - $totalRemise;
        $div = '<div style="width:100%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . mb_strtoupper($this->lang->line('totalcharge')) . '</b></td>
                             <td style="width:195px;" class="ar">' . gl_format_number($totalcharge) . '</td>
                         </tr>
                         <tr>
                             <td class="ar"><b>' . mb_strtoupper($this->lang->line('cumremise')) . '</b></td>
                             <td class="ar">' . gl_format_number($totalRemise) . '</td>
                         </tr>
                         <tr>
                             <td class="ar"><b>' . mb_strtoupper($this->lang->line('netapayer')) . '</b></td>
                             <td class="ar">' . gl_format_number($totalcharge - $totalRemise) . '</td>
                         </tr>
                         <tr>
                             <td colspan="2"></td>
                         </tr>
                         <tr>
                             <td class="ar"><b>CUMUL VERSEMENT ' . $annee_txt . '</b></td>
                             <td class="ar"><b>' . gl_format_number($totalversement) . '</b></td>
                         </tr>
                         <tr>
                             <td colspan="2"></td>
                         </tr>
                         <tr>
                             <td class="ar"><b>' . mb_strtoupper($this->lang->line('solde')) . ' ' . $annee_txt . '</b></td>
                             <td class="ar">' . gl_format_number($solde) . '</td>
                         </tr>
                         <tr>
                             <td class="ar"><b>' . mb_strtoupper($this->lang->line('soldeanterieur')) . '</b></td>
                             <td class="ar">' . gl_format_number($reste[0]->montant) . '</td>
                         </tr>
                         <tr>
                             <td class="ar"><b>' . mb_strtoupper($this->lang->line('solde')) . '</b></td>
                             <td class="ar"><b>' . gl_format_number($solde + $reste[0]->montant) . '</b></td>
                         </tr>
                    </table>
                </div>';
        $fields[0] = array("property" => "style='text-align:center; '", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:center; '", "value" => "dateTrans");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "libelle");
        $fields[3] = array("property" => "style='text-align:right;'", "value" => "charge");
        $fields[4] = array("property" => "style='text-align:right;'", "value" => "versement");

        $header[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:center; width:80px;'", "value" => $this->lang->line('date'));
        $header[2] = array("property" => "style='text-align:left; width:450px;'", "value" => $this->lang->line('libelle'));
        $header[3] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('charge'));
        $header[4] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('versement'));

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
        $this->koriss_report->addContent($etudiant_infos);
        $this->koriss_report->addContent($table);
        $this->koriss_report->addContent($div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function etudiant_non_a_jrs($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5017)) {
                $data["rstranche"] = new RecordSet("Select id, libelle, date_format(dateDebut, '%d/%m/%Y') as dateDebut, date_format(dateFin, '%d/%m/%Y') as dateFin  from dbs_frais_periode_tranche");
                $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where status = 1 and idInstitution =  $this->idInstitution Order by id desc ");
                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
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
        $tranche = $this->input->post("tranche");
        $filiere = $this->input->post("filiere");
        $annee = $this->input->post("annee");
        $annee_txt = $this->input->post("annee_txt");
        $niveau = $this->input->post("niveau");
        $soldesup = $this->input->post("soldesup");
        $soldeinf = $this->input->post("soldeinf");
        $filiere_txt = $this->input->post("filiere_txt");
        $niveau_txt = $this->input->post("niveau_txt");
        $specialite = $this->input->post("specialite");
        $specialite_txt = $this->input->post("specialite_txt");
        $and = '';
        $para = array($filiere, $annee, $niveau, $specialite);

        if ($soldesup !== '') {
            $and .= ' and solde  > ?';
            $para [] = $rs->toNumeric($soldesup);
        }
        if ($soldeinf !== '') {
            $and .= ' and solde  < ?';
            $para[] = $rs->toNumeric($soldeinf);
        }

        if ($tranche > 0) {
            $para [] = $tranche;
            $and .= ' and totalVersement < ifnull((select ct.montantCumul from dbs_frais_classe_tranche ct, dbs_frais_classe cf where cf.id = ct.idFraisclasse and cf.idFiliere = i.idFiliere and cf.idNiveau = i.idNiveau and cf.idType = i.idTypeinscription and ct.idTranche = ?), '
                    . 'ifnull((select cc.montant from dbs_frais_classe cc where cc.idFiliere = i.idFiliere and cc.idNiveau = i.idNiveau and cc.idType = i.idTypeinscription),0)) ';
        } else {
            if ($soldeinf == '' && $soldesup == '') {
                $and .= ' and solde  > 0 ';
            }
        }
        $res = $rs->sql("SELECT distinct matricule, e.id, CONCAT(matricule, ' - ', nom,' ', prenom) AS nompren, email as email, e.tel, netapayer, totalVersement, solde, if(en.id is null, 'Non','Oui') as engagement
                         From (dbs_etudiant e, dbs_inscription i) left outer join dbs_finance_engagement en on en.idEtudiant=i.idEtudiant and en.idFiliere =i.idFiliere and en.idAnnee=i.idAnnee 
                         where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idNiveau = ? and i.idSpecialite = ?
                        " . $and . " order by solde, nom, prenom", $para);
        $this->load->library('koriss_report');
        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->solde;
                $row->solde = gl_format_number($row->solde);
                $row->netapayer = gl_format_number($row->netapayer);
                $row->totalVersement = gl_format_number($row->totalVersement);
            }
        }
        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:100%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($this->input->post('specialite') > 0 ? '<b> Option</b> ' . $this->input->post('specialite_txt') : '') . '</div>
                            </div>';
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td>
                             <td class="ar">' . gl_format_number($total) . '</td>
                         </tr>
                    </table>
                </div>';

        $fields[0] = array("property" => "style='text-align:center; '", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[3] = array("property" => "style='text-align:right;'", "value" => "netapayer");
        $fields[4] = array("property" => "style='text-align:right;'", "value" => "totalVersement");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "solde");
        $fields[6] = array("property" => "style='text-align:center;'", "value" => "engagement");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;width:350px;'", "value" => $this->lang->line('etudiant'));
        $header[2] = array("property" => "style='text-align:left;width:130px;'", "value" => $this->lang->line('tel'));
        $header[3] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('netapayer'));
        $header[4] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('totalversementrecu'));
        $header[5] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('solde'));
        $header[6] = array("property" => "style='text-align:center;width:50px;'", "value" => 'Enga.');

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('etudnonajour'));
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
    }

    public function etudiant_non_a_jrs_search_excel() {
        $rs = new RecordSet();
        $tranche = $this->input->get("tranche");
        $filiere = $this->input->get("filiere");
        $annee = $this->input->get("annee");
        $annee_txt = $this->input->get("annee_txt");
        $niveau = $this->input->get("niveau");
        $soldesup = $this->input->get("soldesup");
        $soldeinf = $this->input->get("soldeinf");
        $filiere_txt = $this->input->get("filiere_txt");
        $niveau_txt = $this->input->get("niveau_txt");
        $specialite = $this->input->get("specialite");
        $specialite_txt = $this->input->get("specialite_txt");
        $and = '';
        $para = array($filiere, $annee, $niveau);

        if ($specialite > 0) {
            $and .= ' and i.idSpecialite > ? ';
            $para[] = $specialite;
        }

        if ($soldesup !== '') {
            $and .= ' and solde  > ?';
            $para [] = $rs->toNumeric($soldesup);
        }
        if ($soldeinf !== '') {
            $and .= ' and solde  < ?';
            $para[] = $rs->toNumeric($soldeinf);
        }

        if ($tranche > 0) {
            $para [] = $tranche;
            $and .= ' and totalVersement < ifnull((select ct.montant from dbs_frais_classe_tranche ct, dbs_frais_classe cf where cf.id = ct.idFraisclasse and cf.idFiliere = i.idFiliere and cf.idNiveau = i.idNiveau and cf.idType = i.idTypeinscription and ct.idTranche = ?), '
                    . 'ifnull((select cc.montant from dbs_frais_classe cc where cc.idFiliere = i.idFiliere and cc.idNiveau = i.idNiveau and cc.idType = i.idTypeinscription),0)) ';
        } else {
            if ($soldeinf == '' && $soldesup == '') {
                $and .= ' and solde  > 0 ';
            }
        }
        $res = $rs->sql("SELECT distinct matricule, nomTuteur, contactTuteur, e.id, CONCAT(matricule, ' - ', nom,' ', prenom) AS nompren, email as email, e.tel, netapayer, totalVersement, solde, if(en.id is null, 'Non','Oui') as engagement
                         From (dbs_etudiant e, dbs_inscription i) left outer join dbs_finance_engagement en on en.idEtudiant=i.idEtudiant and en.idFiliere =i.idFiliere and en.idAnnee=i.idAnnee 
                         where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idNiveau = ? 
                        " . $and . " order by solde, nom, prenom", $para);
        $this->load->library('koriss_report');

        $fields[0] = array("property" => "style='text-align:center; '", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "nomTuteur");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "contactTuteur");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "netapayer");
        $fields[6] = array("property" => "style='text-align:right;'", "value" => "totalVersement");
        $fields[7] = array("property" => "style='text-align:right;'", "value" => "solde");
        $fields[8] = array("property" => "style='text-align:center;'", "value" => "engagement");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;width:350px;'", "value" => $this->lang->line('etudiant'));
        $header[2] = array("property" => "style='text-align:left;width:130px;'", "value" => 'Contact etudiant');
        $header[3] = array("property" => "style='text-align:left;width:130px;'", "value" => 'Tuteur');
        $header[4] = array("property" => "style='text-align:left;width:130px;'", "value" => 'Contact Tuteur');
        $header[5] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('netapayer'));
        $header[6] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('totalversementrecu'));
        $header[7] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('solde'));
        $header[8] = array("property" => "style='text-align:center;width:50px;'", "value" => 'Enga.');
        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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
        $rs->sql("Select id from dbs_finance_type_depense where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), $this->session->userdata('idInstitution')));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                'idInstitution' => $this->session->userdata('idInstitution')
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
        $rs->sql("Select id from dbs_finance_type_depense where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), $this->session->userdata('idInstitution')));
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
        $rs->sql("Select id from dbs_finance_type_paiement where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), $this->session->userdata('idInstitution')));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                'idInstitution' => $this->session->userdata('idInstitution')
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
        $rs->sql("Select id from dbs_finance_type_paiement where libelle = ? and idInstitution = ?", array($this->input->post("libelle"), $this->session->userdata('idInstitution')));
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
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $data['rsTypedepense'] = new RecordSet("Select id, libelle from dbs_finance_type_depense where idInstitution = ?", array($this->session->userdata('idInstitution')));
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");

        $data['typedepense'] = $this->input->post("typedepense");
        $data['dd'] = $this->input->post("dd");
        $data['df'] = $this->input->post("df");
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }

        if ($this->input->post('viewmode') == 'pdf') {
            $and = ' ';
            $para = array();
            if ($this->input->post("annee") > 0) {
                $and .= ' and d.idAnnee = ? ';
                $para[] = $this->input->post("annee");
            }
            if ($this->input->post("typedepense") > 0) {
                $and .= ' and d.idTypedepense = ? ';
                $para[] = $this->input->post("typedepense");
            }
            if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
                $and .= ' and d.dateDepense between ? and ? ';
                $para[] = $rs->toDate($this->input->post("dd"));
                $para[] = $rs->toDate($this->input->post("df"));
            }

            $query = 'Select id, numDepense, date_format(dateDepense, "%d/%m/%Y") as dateDepense, libelle, beneficiaire, montant, reference, isConfirmed
                        from dbs_finance_paiement_effectuer_autre_depense d
                        where d.isDeleted = 0 ' . $and . ' order by id desc';
            $res = $rs->sql($query, $para);
            $this->load->library('koriss_report');
            $data['displaymode'] = 'pdf';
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

            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "numDepense");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateDepense");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "libelle");
            $fields[4] = array("property" => "style='text-align:left;'", "value" => "beneficiaire");
            $fields[5] = array("property" => "style='text-align:left;'", "value" => "reference");
            $fields[6] = array("property" => "style='text-align:right;'", "value" => "montant");

            $header[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left; width:140px;'", "value" => $this->lang->line('numpaie'));
            $header[2] = array("property" => "style='text-align:left; width:100px;'", "value" => $this->lang->line('datedepense'));
            $header[3] = array("property" => "style='text-align:left; width:250px;'", "value" => $this->lang->line('libelle'));
            $header[4] = array("property" => "style='text-align:left; width:200px;'", "value" => $this->lang->line('beneficiaire'));
            $header[5] = array("property" => "style='text-align:left; width:150px;'", "value" => $this->lang->line('reference'));
            $header[6] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('montant'));

            $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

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

        if ($ajax) {
            if ($rs->isAuthorized(5010)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/gestion_depense', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_depense_excel() {
        $rs = new RecordSet();
        $and = ' ';
        $para = array();
        if ($this->input->get("annee") > 0) {
            $and .= ' and d.idAnnee = ? ';
            $para[] = $this->input->get("annee");
        }
        if ($this->input->get("typedepense") > 0) {
            $and .= ' and d.idTypedepense = ? ';
            $para[] = $this->input->get("typedepense");
        }
        if ($this->input->get("dd") != '' && $this->input->get("df") != '') {
            $and .= ' and d.dateDepense between ? and ? ';
            $para[] = $rs->toDate($this->input->get("dd"));
            $para[] = $rs->toDate($this->input->get("df"));
        }

        $query = 'Select id, numDepense, date_format(dateDepense, "%d/%m/%Y") as dateDepense, libelle, beneficiaire, montant, reference, isConfirmed
                        from dbs_finance_paiement_effectuer_autre_depense d
                        where d.isDeleted = 0 ' . $and . ' order by id desc';
        $res = $rs->sql($query, $para);
        $this->load->library('koriss_report');

        $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numDepense");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateDepense");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "libelle");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "beneficiaire");
        $fields[5] = array("property" => "style='text-align:left;'", "value" => "reference");
        $fields[6] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; width:140px;'", "value" => $this->lang->line('numpaie'));
        $header[2] = array("property" => "style='text-align:left; width:100px;'", "value" => $this->lang->line('datedepense'));
        $header[3] = array("property" => "style='text-align:left; width:250px;'", "value" => $this->lang->line('libelle'));
        $header[4] = array("property" => "style='text-align:left; width:200px;'", "value" => $this->lang->line('beneficiaire'));
        $header[5] = array("property" => "style='text-align:left; width:150px;'", "value" => $this->lang->line('reference'));
        $header[6] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('montant'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');
        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function gestion_depense_new($ajax = FALSE) {
        $rs = new RecordSet();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by status, id desc ");
        $data['typedepense'] = new RecordSet("Select id, libelle from dbs_finance_type_depense where idInstitution = ?", array($this->session->userdata('idInstitution')));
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
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");
        $res = $rs->sql('Select * from dbs_finance_paiement_effectuer_autre_depense where id = ?', $this->input->post('id'));
        $data['depense'] = $res[0];
        $data['typedepense'] = new RecordSet("Select id, libelle from dbs_finance_type_depense where idInstitution = ?", array($this->session->userdata('idInstitution')));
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

    public function gestion_depense_view($ajax = FALSE) {
        $rs = new RecordSet();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");
        $res = $rs->sql('Select * from dbs_finance_paiement_effectuer_autre_depense where id = ?', $this->input->post('id'));
        $data['depense'] = $res[0];
        $data['typedepense'] = new RecordSet("Select id, libelle from dbs_finance_type_depense where idInstitution = ?", array($this->session->userdata('idInstitution')));
        $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
        $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
        if ($ajax) {
            if ($rs->isAuthorized(5010)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/gestion_depense_view', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', $data, TRUE), "footer" => $footer));
            }
        }
    }

    public function gestion_depense_save() {
        $rs = new RecordSet();
        $data = array(
            "numDepense" => $rs->auto_gen_serial_number('prefixeDep', 'numDep'),
            "idAnnee" => $this->input->post("annee"),
            "idMethode" => $this->input->post("methodePaie"),
            "idComptebank" => $this->input->post("compte"),
            "reference" => $this->input->post("reference"),
            "libelle" => $this->input->post("libelle"),
            "beneficiaire" => $this->input->post("beneficiaire"),
            "dateDepense" => $rs->toDate($this->input->post("datedepense")),
            "montant" => $this->input->post("montant"),
            "idTypedepense" => $this->input->post("type"),
            'idInstitution' => $this->session->userdata('idInstitution')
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
            "idAnnee" => $this->input->post("annee"),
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
            $res = $rs->sql('Select * from dbs_finance_paiement_effectuer_autre_depense where id = ? ', $this->input->post("id"));
            if ($res[0]->idComptebank > 0) {
                $data_ = array(
                    'idComptebank' => $res[0]->idComptebank,
                    'reference' => $res[0]->reference,
                    'libelle' => $res[0]->libelle . ': ' . $res[0]->numDepense,
                    'montantDebit' => $res[0]->montant
                );
                $rs->insert($data_, 'dbs_finance_transaction_bank');
                $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($res[0]->montantPayer, $res[0]->idComptebank));
            }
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

        $res = $rs->sql('Select numDepense, d.libelle, d.montant, date_format(dateDepense, "%d/%m/%Y") as dateDepense, m.libelle as methode, reference, beneficiaire, a.description as annee '
                . 'From (dbs_finance_paiement_effectuer_autre_depense d, dbs_annee_scholaire a) left outer join dbs_finance_methode_paiement m on m.id=d.idMethode '
                . 'Where a.id=d.idAnnee and d.id = ?', $this->input->post('id'));
        $montant = num_to_word($res[0]->montant, $this->lang->line("dictionary")) . ' (' . gl_format_number($res[0]->montant) . ') F CFA';
        $content = '
                <div style="width:100%;margin-top:20px; margin-bottom:5px; ">
                   <div style="float:left; width:50%;"><b>N°' . $res[0]->numDepense . '</b></div>
                   <div style="float:right; width:50%; text-align:right;"><b>Année universitaire:</b> ' . $res[0]->annee . '</div>
                </div>
                <div style="width:100%; border-top:5px double #7F7F7F;">
                    <div style="width:100%; margin-top:20px;">
                            <div style="float:left;height:15px; width:100%;" ><b>' . $this->lang->line('libelle') . ': </b> <div style="margin-left:55px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->libelle . '</div></div>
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
        $this->load->helper('functions_helper');
        $rs = new RecordSet();
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");
        $data['month'] = $this->input->post("month");
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }
        if ($ajax) {
            if ($rs->isAuthorized(5009)) {
                if ($this->input->post("modeaffichage") == 'pdf') {
                    $and = ' and pay.idAnnee = ? ';
                    $para = array($this->input->post("annee"));
                    if ($this->input->post("month") != '') {
                        $para[] = $this->input->post("month");
                        $para[] = $this->input->post("month");
                        $para[] = $this->input->post("month");
                        $and .= ' and (date_format(pay.datePaie, "%m") = ? OR  date_format(s.dateDebut, "%m") = ? OR  date_format(s.dateFin, "%m") = ?) ';
                    }

                    $query = "Select pay.id, numPaie, pay.isConfirmed, CONCAT(nom, ' ', prenom) AS nompren,  tel, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, Concat(DATE_FORMAT(dateDebut, '%d/%m/%Y'),'-', DATE_FORMAT(dateFin, '%d/%m/%Y')) as periode,
                                  pay.montantPayer, pay.idComptebank, idSalaire, reference from dbs_finance_paiement_effectuer_personnel pay, dbs_rh_personnel p, dbs_rh_personnel_salaire s
                                  where s.id = pay.idSalaire and s.idPersonnel = p.id " . $and . " ORDER BY pay.id desc ";

                    $res = $rs->sql($query, $para);

                    $data['displaymode'] = 'pdf';
                    $this->load->library('koriss_report');
                    $amounttotal = 0;
                    if ($res) {
                        foreach ($res as $row) {
                            $amounttotal += $row->montantPayer;
                            $row->montantPayer = gl_format_number($row->montantPayer);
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
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "numPaie");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "reference");
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "datePaie");
                    $fields[5] = array("property" => "style='text-align:right;'", "value" => "montantPayer");

                    $header[0] = array("property" => "style='text-align:center;width:70px;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numpaie'));
                    $header[2] = array("property" => "style='text-align:left;width:250px;'", "value" => $this->lang->line('nompren'));
                    $header[3] = array("property" => "style='text-align:left;width:120px;'", "value" => $this->lang->line('reference'));
                    $header[4] = array("property" => "style='text-align:left;width:80px;'", "value" => $this->lang->line('datepaie'));
                    $header[5] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('mntpayer'));

                    $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('versementsalaire_personnel'));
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

    public function payment_effectuer_salaire_personnel_excel($ajax = FALSE) {
        $rs = new RecordSet();
        $and = ' and pay.idAnnee = ? ';
        $para = array($this->input->get("annee"));
        if ($this->input->get("month") != '') {
            $para[] = $this->input->get("month");
            $para[] = $this->input->get("month");
            $para[] = $this->input->get("month");
            $and .= ' and (date_format(pay.datePaie, "%m") = ? OR  date_format(s.dateDebut, "%m") = ? OR  date_format(s.dateFin, "%m") = ?) ';
        }

        $query = "Select pay.id, numPaie, pay.isConfirmed, CONCAT(nom, ' ', prenom) AS nompren,  tel, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, Concat(DATE_FORMAT(dateDebut, '%d/%m/%Y'),'-', DATE_FORMAT(dateFin, '%d/%m/%Y')) as periode,
                                  pay.montantPayer, pay.idComptebank, idSalaire, reference from dbs_finance_paiement_effectuer_personnel pay, dbs_rh_personnel p, dbs_rh_personnel_salaire s
                                  where s.id = pay.idSalaire and s.idPersonnel = p.id " . $and . " ORDER BY pay.id desc ";

        $res = $rs->sql($query, $para);

        $this->load->library('koriss_report');

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numPaie");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "reference");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "datePaie");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "montantPayer");

        $header[0] = array("property" => "style='text-align:center;width:70px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numpaie'));
        $header[2] = array("property" => "style='text-align:left;width:250px;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left;width:120px;'", "value" => $this->lang->line('reference'));
        $header[4] = array("property" => "style='text-align:left;width:80px;'", "value" => $this->lang->line('datepaie'));
        $header[5] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('mntpayer'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');
        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function payment_effectuer_salaire_personnel_view($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        $res = $rs->sql("Select pay.id, numPaie, pay.isConfirmed, matricule, email, picture, CONCAT(nom, ' ', prenom) AS nompren,  tel, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, Concat(DATE_FORMAT(s.dateDebut, '%d/%m/%Y'),'-', DATE_FORMAT(s.dateFin, '%d/%m/%Y')) as periode,
                         a.description as annee, m.libelle as methode, pay.montantPayer, pay.idComptebank, idSalaire, reference from dbs_finance_paiement_effectuer_personnel pay, dbs_rh_personnel p, dbs_rh_personnel_salaire s, dbs_finance_methode_paiement m, dbs_annee_scholaire a
                         where a.id = pay.idAnnee and m.id=pay.idMethode and s.id = pay.idSalaire and s.idPersonnel = p.id and pay.id = ? ", $this->input->post("id"));
        if ($ajax) {
            $data['paiement'] = $res[0];
            $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/payment_effectuer_salaire_vacataire_view', $data, TRUE), "footer" => $footer));
        }
    }

    public function payment_effectuer_salaire_personnel_new($ajax = false) {
        $rs = new RecordSet();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by status, id desc ");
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
        $createdby = $this->session->userdata('idUser');
//        var_dump($paiement);
//        return 0;
        if ($paiement) {
            $data = array(
                "numPaie" => $rs->auto_gen_serial_number('prefixePaiepers', 'numPaiepers'),
                "idAnnee" => $this->input->post("annee"),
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
                    $rs->query(
                        "Update dbs_rh_personnel_salaire set montantPayer = montantPayer + ? where id = ?",
                        array((float) $paiement[$i]->montant, $paiement[$i]->salaire)
                    );
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function payment_effectuer_salaire_personnel_delete() {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_finance_paiement_effectuer_personnel where id = ? ', $this->input->post('id'));
        $rs->delete(array('id' => $this->input->post('id')), 'dbs_finance_paiement_effectuer_personnel');
        $rs->query("Update dbs_rh_personnel_salaire set montantPayer = montantPayer - ? where id = ?", array($res[0]->montantPayer, $res[0]->idSalaire));
        print json_encode(array("status" => "success"));
    }

    public function payment_effectuer_salaire_personnel_print($export = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        $this->load->helpers('functions');

        $res = $rs->sql("Select pay.id, m.libelle as methodePaie, numPaie,a.description as annee,  pay.isConfirmed, CONCAT(nom, ' ', prenom, ' <b>Matricule </b> ', matricule) AS nompren,  tel, DATE_FORMAT(pay.datePaie, '%d/%m/%Y') as datePaie, s.numSalaire, Concat(DATE_FORMAT(s.dateDebut, '%d/%m/%Y'),' - ', DATE_FORMAT(s.dateFin, '%d/%m/%Y')) as periode,
                                  pay.montantPayer, pay.idComptebank, idSalaire, reference 
                                  from dbs_annee_scholaire a, dbs_finance_paiement_effectuer_personnel pay, dbs_rh_personnel p, dbs_rh_personnel_salaire s, dbs_finance_methode_paiement m
                                  where m.id = pay.idMethode and a.id = pay.idAnnee and s.id = pay.idSalaire and s.idPersonnel = p.id and pay.id = ? ", $this->input->post('id'));

        $montant = num_to_word($res[0]->montantPayer, $this->lang->line("dictionary")) . ' (' . $res[0]->montantPayer . ') F CFA';
        $content = '
                <div style="width:100%;margin-top:20px; margin-bottom:5px; ">
                   <div style="float:left; width:50%;"><b>N°' . $res[0]->numPaie . '</b></div>
                   <div style="float:right; width:50%; text-align:right;"><b>Année universitaire:</b> ' . $res[0]->annee . '</div>
                </div>
                <div style="width:100%; border-top:5px double #7F7F7F;">
                    <div style="width:100%; margin-top:20px;">
                         <div style="width:100%; text-align:left; margin-bottom:10px;"><b>' . $this->lang->line('beneficiaire') . ' : </b><div style="margin-left:100px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->nompren . '</div></div>
                         <div style="float:left;height:15px; width:48%; margin-bottom:10px;" ><b>' . $this->lang->line('numsal') . ': </b> <div style="margin-left:80px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->numSalaire . '</div></div>
                         <div style="height:20px; margin-top:0px; float:right; width:50%; margin-bottom:10px;"><b>' . $this->lang->line('periode') . ': </b> <div style="margin-left:60px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->periode . '</div></div>
                         <div style="float:left;height:15px; width:48%; " ><b>' . $this->lang->line('methodepaie') . ': </b> <div style="margin-left:135px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->methodePaie . '</div></div>
                         <div style="height:20px; margin-top:0px; float:right; width:50%"><b>' . $this->lang->line('reference') . ': </b> <div style="margin-left:80px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->reference . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:15px;"><b>' . $this->lang->line('montant') . ' : </b><div style="margin-top:-20px; margin-left:70px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $montant . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px;"><b>' . $this->lang->line('remarque') . ' : </b><div style="margin-top:-20px; margin-left:85px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                         <div style="margin-top:30px;  height:0px; width:100%; border-bottom:1px dotted #000;" ></div>
                    </div>
                    <div style="width:100%;"><div style="width:40%; text-align:center; margin-top:20px; margin-bottom:30px;"><b>Signature enseignant</b><br/><u>(précédée de la mention pour acquit le) </u></div><div style="width:100%; text-align:right; margin-top:-65px; margin-bottom:30px; float:right;"><b>Cachet et signature</b></div></div>
                </div>
              ';
        $title = $this->koriss_report->get_rpt_title('REMUNERATION PERSONNEL');
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . $res[0]->datePaie);
        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    // paie salaire vacataire

    public function payment_effectuer_salaire_vacataire($ajax = FALSE) {
        $rs = new RecordSet();
        $this->load->library('general');
        $data['displaymode'] = 'tabulaire';
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");
        $data['month'] = $this->input->post("month");
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }
        if ($ajax) {
            if ($rs->isAuthorized(5008)) {
                if ($this->input->post("modeaffichage") == 'pdf') {
                    $data['displaymode'] = 'pdf';
                    $this->load->helper('functions_helper');
                    $this->load->library('koriss_report');

                    $and = ' pay.idAnnee = ? ';
                    $para = array($this->input->post("annee"));
                    if ($this->input->post("month") != '') {
                        $para[] = $this->input->post("month");
                        $para[] = $this->input->post("month");
                        $para[] = $this->input->post("month");
                        $para[] = $this->input->post("month");
                        $and .= ' and (date_format(pay.datePaie, "%m") = ? OR  date_format(s.dateDebut, "%m") = ? OR  date_format(s.dateFin, "%m") = ? OR  date_format(d.dateDcpte, "%m") = ?) ';
                    }

                    $res = $rs->sql("Select pay.id, numPaie, pay.isConfirmed, if(pay.idDecompte is null, CONCAT(ens.matricule, ': ', ens.nom, ' ', ens.prenom), CONCAT(e1.matricule, ': ', e1.nom, ' ', e1.prenom)) AS nompren, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, if(pay.idDecompte is null,s.numSalaire, d.numDecompte) as ref,
                                        pay.montantPayer, pay.idComptebank, pay.idSalaire, pay.idDecompte, reference 
                                        from (((dbs_finance_paiement_effectuer_vacataire pay left outer join dbs_enseignant_salaire s ON s.id = pay.idSalaire) LEFT OUTER JOIN dbs_enseignant ens ON s.idEnseignant = ens.id)
                                              LEFT OUTER JOIN dbs_planning_cours_decompte d on d.id = pay.idDecompte) left outer join dbs_enseignant e1 ON e1.id = d.idEnseignant
                                        where " . $and . " ORDER BY pay.id desc ", $para);

                    $amounttotal = 0;
                    if ($res) {
                        foreach ($res as $row) {
                            $amounttotal += $row->montantPayer;
                            $row->montantPayer = gl_format_number($row->montantPayer);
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
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "numPaie");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "ref");
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "datePaie");
                    $fields[5] = array("property" => "style='text-align:right;'", "value" => "montantPayer");

                    $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;width:150px;'", "value" => $this->lang->line('numpaie'));
                    $header[2] = array("property" => "style='text-align:left;width:300px;'", "value" => $this->lang->line('nompren'));
                    $header[3] = array("property" => "style='text-align:left;width:160px;'", "value" => $this->lang->line('reference'));
                    $header[4] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('datepaie'));
                    $header[5] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('mntpayer'));

                    $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('versementsalaire_vacataire'));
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

    public function payment_effectuer_salaire_vacataire_excel() {
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $and = ' pay.idAnnee = ? ';
        $para = array($this->input->get("annee"));
        if ($this->input->get("month") != '') {
            $para[] = $this->input->get("month");
            $para[] = $this->input->get("month");
            $para[] = $this->input->get("month");
            $para[] = $this->input->get("month");
            $and .= ' and (date_format(pay.datePaie, "%m") = ? OR  date_format(s.dateDebut, "%m") = ? OR  date_format(s.dateFin, "%m") = ? OR  date_format(d.dateDcpte, "%m") = ?) ';
        }

        $res = $rs->sql("Select pay.id, numPaie, pay.isConfirmed, if(pay.idDecompte is null, CONCAT(ens.matricule, ': ', ens.nom, ' ', ens.prenom), CONCAT(e1.matricule, ': ', e1.nom, ' ', e1.prenom)) AS nompren, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, if(pay.idDecompte is null,s.numSalaire, d.numDecompte) as ref,
                                        pay.montantPayer, pay.idComptebank, pay.idSalaire, pay.idDecompte, reference 
                                        from (((dbs_finance_paiement_effectuer_vacataire pay left outer join dbs_enseignant_salaire s ON s.id = pay.idSalaire) LEFT OUTER JOIN dbs_enseignant ens ON s.idEnseignant = ens.id)
                                              LEFT OUTER JOIN dbs_planning_cours_decompte d on d.id = pay.idDecompte) left outer join dbs_enseignant e1 ON e1.id = d.idEnseignant
                                        where " . $and . " ORDER BY pay.id desc ", $para);

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numPaie");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "ref");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "datePaie");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "montantPayer");

        $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;width:150px;'", "value" => $this->lang->line('numpaie'));
        $header[2] = array("property" => "style='text-align:left;width:300px;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left;width:160px;'", "value" => $this->lang->line('reference'));
        $header[4] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('datepaie'));
        $header[5] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('mntpayer'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function payment_effectuer_salaire_vacataire_view($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        $res = $rs->sql("Select pay.id, numPaie, a.description as annee, m.libelle as methodePaie, pay.isConfirmed, if(pay.idDecompte is null, CONCAT(ens.nom, ' ', ens.prenom, ' <b>Matricule </b>', ens.matricule), CONCAT(e1.nom, ' ', e1.prenom, ' <b>Matricule </b>', e1.matricule)) AS enseignant, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, vhTotal,
                            if(pay.idDecompte is null,date_format(s.dateFin, '%d/%m/%Y'), date_format(dateDcpte, '%d/%m/%Y')) as dateDcpte, if(pay.idDecompte is null,s.numSalaire, d.numDecompte) as numDcompte, pay.montantPayer, pay.idComptebank, pay.idSalaire, pay.idDecompte, reference 
                          from ((((dbs_finance_paiement_effectuer_vacataire pay, dbs_annee_scholaire a, dbs_finance_methode_paiement m) left outer join dbs_enseignant_salaire s ON s.id = pay.idSalaire) LEFT OUTER JOIN dbs_enseignant ens ON s.idEnseignant = ens.id)
                                LEFT OUTER JOIN dbs_planning_cours_decompte d on d.id = pay.idDecompte) left outer join dbs_enseignant e1 ON e1.id = d.idEnseignant
                          where a.id = pay.idAnnee and m.id = pay.idMethode and pay.id = ? ", $this->input->post('id'));

        if ($ajax) {
            $data['paiement'] = $res[0];
            $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/payment_effectuer_salaire_vacataire_view', $data, TRUE), "footer" => $footer));
        }
    }

    public function payment_effectuer_salaire_vacataire_new($ajax = false) {
        $rs = new RecordSet();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by status, id desc ");
        $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
        $data['dataset'] = $rs->sql("Select s.id, s.numSalaire as ref, CONCAT(matricule,' - ', nom, ' ', prenom) AS nompren,  tel, montantPayer, montantNet, montantNet - montantPayer as reste, s.idEnseignant, 's' as type
                                     from dbs_enseignant_salaire s, dbs_enseignant ens
                                     where montantNet > montantPayer and s.isConfirmed = 1 and s.idEnseignant = ens.id  and s.idInstitution = ? 
                                     UNION 
                                     Select d.id, d.numDecompte as ref, CONCAT(matricule,' - ', nom, ' ', prenom) AS nompren, tel, montantPayer, montantNet,  montantNet - montantPayer as reste, d.idEnseignant, 'd' as type
                                     from dbs_planning_cours_decompte d, dbs_enseignant ens
                                     where montantNet > montantPayer and d.isConfirmed = 1 and d.idEnseignant = ens.id  and ens.idInstitution = ?
                                    ", array($this->idInstitution, $this->idInstitution));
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
        $createdby = $this->session->userdata('idUser');
        if ($paiement) {
            $data = array(
                "numPaie" => $rs->auto_gen_serial_number('prefixePaievac', 'numPaievac'),
                "idAnnee" => $this->input->post("annee"),
                "reference" => $this->input->post("reference"),
                "datePaie" => $rs->toDate($this->input->post("datePaie")),
                "idMethode" => $this->input->post("methode"),
                "idComptebank" => $this->input->post("compte"),
                "idInstitution" => $this->idInstitution,
                "createdBy" => $createdby
            );
            $n = sizeof($paiement);
            for ($i = 0; $i < $n; $i++) {
                if ($paiement[$i]->type == 's') {
                    $data['idDecompte'] = NULL;
                    $data['idSalaire'] = $paiement[$i]->id;
                    $data['montantPayer'] = $paiement[$i]->montant;
                    $rs->insert($data, 'dbs_finance_paiement_effectuer_vacataire');
                    $rs->query(
                        "Update dbs_enseignant_salaire set montantPayer = montantPayer + ? where id = ?",
                        array((float) $paiement[$i]->montant, $paiement[$i]->id)
                    );
                } else {
                    $data['idSalaire'] = NULL;
                    $data['idDecompte'] = $paiement[$i]->id;
                    $data['montantPayer'] = $paiement[$i]->montant;
                    $rs->insert($data, 'dbs_finance_paiement_effectuer_vacataire');
                    $rs->query(
                        "Update dbs_planning_cours_decompte set montantPayer = montantPayer + ? where id = ?",
                        array((float) $paiement[$i]->montant, $paiement[$i]->id)
                    );
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function payment_effectuer_salaire_vacataire_delete() {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_finance_paiement_effectuer_vacataire where id = ? ', $this->input->post('id'));
        $rs->delete(array('id' => $this->input->post('id')), 'dbs_finance_paiement_effectuer_vacataire');
        if ($res[0]->idSalaire > 0) {
            $rs->query(
                "Update dbs_enseignant_salaire set montantPayer = montantPayer - ? where id = ?",
                array((float) $res[0]->montantPayer, $res[0]->idSalaire)
            );
        }
        if ($res[0]->idDecompte > 0) {
            $rs->query(
                "Update dbs_planning_cours_decompte set montantPayer = montantPayer - ? where id = ?",
                array((float) $res[0]->montantPayer, $res[0]->idDecompte)
            );
        }
        print json_encode(array("status" => "success"));
    }

    public function payment_effectuer_salaire_vacataire_print($export = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        $this->load->helpers('functions');

        $res = $rs->sql("Select pay.id, numPaie, a.description as annee, m.libelle as methodePaie, pay.isConfirmed, if(pay.idDecompte is null, CONCAT(ens.nom, ' ', ens.prenom, ' <b>Matricule </b>', ens.matricule), CONCAT(e1.nom, ' ', e1.prenom, ' <b>Matricule </b>', e1.matricule)) AS enseignant, DATE_FORMAT(datePaie, '%d/%m/%Y') as datePaie, vhTotal,
                            if(pay.idDecompte is null,date_format(s.dateFin, '%d/%m/%Y'), date_format(dateDcpte, '%d/%m/%Y')) as dateDcpte, if(pay.idDecompte is null,s.numSalaire, d.numDecompte) as numDcompte, pay.montantPayer, pay.idComptebank, pay.idSalaire, pay.idDecompte, reference 
                          from ((((dbs_finance_paiement_effectuer_vacataire pay, dbs_annee_scholaire a, dbs_finance_methode_paiement m) left outer join dbs_enseignant_salaire s ON s.id = pay.idSalaire) LEFT OUTER JOIN dbs_enseignant ens ON s.idEnseignant = ens.id)
                                LEFT OUTER JOIN dbs_planning_cours_decompte d on d.id = pay.idDecompte) left outer join dbs_enseignant e1 ON e1.id = d.idEnseignant
                          where a.id = pay.idAnnee and m.id = pay.idMethode and pay.id = ? ", $this->input->post('id'));

        $montant = num_to_word($res[0]->montantPayer, $this->lang->line("dictionary")) . ' (' . $res[0]->montantPayer . ') F CFA';
        $content = '
                <div style="width:100%;margin-top:20px; margin-bottom:5px; ">
                   <div style="float:left; width:50%;"><b>N°' . $res[0]->numPaie . '</b></div>
                   <div style="float:right; width:50%; text-align:right;"><b>Année universitaire:</b> ' . $res[0]->annee . '</div>
                </div>
                <div style="width:100%; border-top:5px double #7F7F7F;">
                    <div style="width:100%; margin-top:20px;">
                         <div style="width:100%; text-align:left; margin-bottom:10px;"><b>' . $this->lang->line('beneficiaire') . ' : </b><div style="margin-left:100px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->enseignant . '</div></div>
                         <div style="float:left;height:15px; width:35%; margin-bottom:10px;" ><b>' . $this->lang->line('numdecpt') . ': </b> <div style="margin-left:90px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->numDcompte . '</div></div>
                         <div style="height:20px; margin-top:0px; float:right; width:30%; margin-bottom:10px;"><b>' . $this->lang->line('datedcpt') . ': </b> <div style="margin-left:110px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->dateDcpte . '</div></div>
                         <div style="height:20px; margin-top:0px; float:right; width:35%"><b>' . $this->lang->line('volhor') . ': </b> <div style="margin-left:120px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->vhTotal . ' H</div></div>
                         <div style="float:left;height:15px; width:48%; " ><b>' . $this->lang->line('methodepaie') . ': </b> <div style="margin-left:135px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->methodePaie . '</div></div>
                         <div style="height:20px; margin-top:0px; float:right; width:50%"><b>' . $this->lang->line('reference') . ': </b> <div style="margin-left:80px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->reference . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:15px;"><b>' . $this->lang->line('montant') . ' : </b><div style="margin-top:-20px; margin-left:70px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $montant . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px;"><b>' . $this->lang->line('remarque') . ' : </b><div style="margin-top:-20px; margin-left:85px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                         <div style="margin-top:30px;  height:0px; width:100%; border-bottom:1px dotted #000;" ></div>
                    </div>
                    <div style="width:100%;"><div style="width:40%; text-align:center; margin-top:20px; margin-bottom:30px;"><b>Signature enseignant</b><br/><u>(précédée de la mention pour acquit le) </u></div><div style="width:100%; text-align:right; margin-top:-65px; margin-bottom:30px; float:right;"><b>Cachet et signature</b></div></div>
                </div>
              ';
        $title = $this->koriss_report->get_rpt_title('REMUNERATION ENSEIGNANT');
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . $res[0]->datePaie);
        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function remise_load_etudiant() {
        $rs = new RecordSet();
        $res = $rs->sql("SELECT matricule, c.id, c.idEtudiant, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, c.montant as solde
                        FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_charge c
                        WHERE c.isDeleted = 0 and e.id = ins.idEtudiant and c.idEtudiant = ins.idEtudiant and c.idAnnee = ins.idAnnee and c.idFiliere = ins.idFiliere and c.idType = ? AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                    ", array($this->input->post("type_charge"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $this->input->post("annee"))
        );
        print json_encode(array("status" => "success", "records" => $res));
    }

    // generalite

    public function etudiant_get_list() {
        $rs = new RecordSet();
        if ($this->input->post("matricule") == '') {
            $year = ($this->input->post("annee") == 'cancel') ? 0 : $this->input->post("annee");
            $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, solde
                        FROM dbs_etudiant e, dbs_inscription ins
                        WHERE e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                    ", array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite"), $year)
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
        $data["dataset"] = FALSE;
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $data['etudiant'] = $this->input->post("etudiant");
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle From dbs_filiere_specialite Where isDeleted = 0 and idFiliere = ? and idNiveau = ? ", array($this->input->post("filiere"), $this->input->post("niveau")));
        $data["rsetudiant"] = new RecordSet("Select e.id, concat(matricule,' | ', nom,' ',prenom) as nompren  From dbs_etudiant e, dbs_inscription i Where i.idEtudiant =e.id and i.idAnnee = ? and i.idFiliere = ? and i.idNiveau = ? and i.idSpecialite = ? ", array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite")));
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($rs->isAuthorized(5021)) {
                    if ($this->input->post("viewmode") == 'pdf') {
                        $this->load->library('koriss_report');
                        $data['displaymode'] = 'pdf';

                        $and = ' and r.idAnnee = ? ';
                        $para = array($this->input->post("annee"));

                        if ($this->input->post("filiere") > 0) {
                            $and .= ' and r.idFiliere = ?';
                            $para[] = $this->input->post("filiere");
                        }
                        if ($this->input->post("niveau") > 0) {
                            $and .= ' and r.idNiveau = ?';
                            $para[] = $this->input->post("niveau");
                        }
                        if ($this->input->post("specialite") > 0) {
                            $and .= ' and r.idSpecialite = ?';
                            $para[] = $this->input->post("specialite");
                        }
                        if ($this->input->post("etudiant") > 0) {
                            $and .= ' and r.idEtudiant = ?';
                            $para[] = $this->input->post("etudiant");
                        }
                        $res = $rs->sql("SELECT r.*, date_format(dateRemise, '%d/%m/%Y') as dateRemise, CONCAT(nom,' ', prenom) AS etudiant, email, tel
                                            FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_remise r
                                            WHERE r.isDeleted = 0 and  r.idEtudiant = e.id and r.idFiliere = ins.idFiliere and r.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                            Order by r.id desc", $para);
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
                                <div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div></div>
                             ';
                        $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numRemise");
                        $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateRemise");
                        $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                        $fields[4] = array("property" => "style='text-align:left;'", "value" => "description");
                        $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

                        $header[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left; width:150px;'", "value" => $this->lang->line('numremise'));
                        $header[2] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('date'));
                        $header[3] = array("property" => "style='text-align:left; width:250px;'", "value" => $this->lang->line('etudiant'));
                        $header[4] = array("property" => "style='text-align:left; width:200px;'", "value" => $this->lang->line('description'));
                        $header[5] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montant'));

                        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

                        $title = $this->koriss_report->get_rpt_title($this->lang->line('listeremise'));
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

    public function remise_etudiant_excel() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $and = ' and r.idAnnee = ? ';
        $para = array($this->input->get("annee"));

        if ($this->input->get("filiere") > 0) {
            $and .= ' and r.idFiliere = ?';
            $para[] = $this->input->get("filiere");
        }
        if ($this->input->get("niveau") > 0) {
            $and .= ' and r.idNiveau = ?';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and r.idSpecialite = ?';
            $para[] = $this->input->get("specialite");
        }
        if ($this->input->get("etudiant") > 0) {
            $and .= ' and r.idEtudiant = ?';
            $para[] = $this->input->get("etudiant");
        }
        $res = $rs->sql("SELECT r.*, date_format(dateRemise, '%d/%m/%Y') as dateRemise, CONCAT(nom,' ', prenom) AS etudiant, email, tel
                                            FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_remise r
                                            WHERE r.isDeleted = 0 and  r.idEtudiant = e.id and r.idFiliere = ins.idFiliere and r.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                            Order by r.id desc", $para);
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
                                <div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div></div>
                             ';
        $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numRemise");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateRemise");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "description");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; width:150px;'", "value" => $this->lang->line('numremise'));
        $header[2] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('date'));
        $header[3] = array("property" => "style='text-align:left; width:250px;'", "value" => $this->lang->line('etudiant'));
        $header[4] = array("property" => "style='text-align:left; width:200px;'", "value" => $this->lang->line('description'));
        $header[5] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montant'));

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function remise_etudiant_view($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        $res = $rs->sql("SELECT r.*, date_format(dateRemise, '%d/%m/%Y') as dateRemise, CONCAT(nom,' ', prenom) AS nompren, matricule, email, tel, picture
                                            FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_remise r
                                            WHERE r.isDeleted = 0 and  r.idEtudiant = e.id and r.idFiliere = ins.idFiliere and r.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant 
                                             and r.id = ? ", $this->input->post('id'));
        if ($ajax) {
            $data['remise'] = $res[0];
            $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/remise_etudiant_view', $data, TRUE), "footer" => $footer));
        }
    }

    public function remise_etudiant_affectation($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution = ? Order by id desc ", $this->idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        $data["rscharge"] = new RecordSet("Select id, libelle From dbs_finance_etudiant_charge_type Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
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

    public function remise_etudiant_affectation_par_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        if ($ajax) {
            $currentYear = $this->general->get_scholar_year();
            $data['annee'] = $currentYear[0];
            $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
            $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ?  Order by description", $this->idInstitution);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/remise_etudiant_affectation_par_etudiant', $data, TRUE)));
        }
    }

    public function affectationremise_etudiant_load_charge() {
        $response = array("status" => "success");
        $rs = new RecordSet();
        $etudiant = $this->input->post("etudiant");
        $annee = $this->input->post("annee");
        if ($this->input->post("bymatricule")) {
            $this->load->library('general');
            $matricule = $this->input->post("matricule");
            $currentYear = $this->general->get_scholar_year();
            $res = $rs->sql('Select idNiveau, idFiliere, idSpecialite, idEtudiant, idAnnee from dbs_etudiant e, dbs_inscription i '
                    . 'Where i.idEtudiant = e.id and e.matricule = ? and idAnnee = ?  order by i.createdOn desc', array($matricule, $currentYear[0]->id));
            if ($res) {
                $response['specialite'] = $rs->sql("Select id, concat(code, ': ',libelle) as libelle from dbs_filiere_specialite where isDeleted = 0 and idNiveau = ? and idFiliere = ? ", array($res[0]->idNiveau, $res[0]->idFiliere));
                $response['etudiants'] = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, solde
                                                        FROM dbs_etudiant e, dbs_inscription ins
                                                        WHERE e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                                                        ", array($res[0]->idFiliere, $res[0]->idNiveau, $res[0]->idSpecialite, $res[0]->idAnnee));
                $response['idNiveau'] = $res[0]->idNiveau;
                $response['idFiliere'] = $res[0]->idFiliere;
                $response['idSpecialite'] = $res[0]->idSpecialite;
                $response['idEtudiant'] = $res[0]->idEtudiant;
                $response['idAnnee'] = $res[0]->idAnnee;
                $etudiant = $res[0]->idEtudiant;
                $annee = $res[0]->idAnnee;
            } else {
                $response['status'] = "mat-404";
            }
        }
        $para = array($etudiant, $annee);
        $charge = $rs->sql('Select c.id, c.idType, concat(numCharge," - ", t.libelle) as libcharge, montant, montantPayer, cumlRemise, montant - montantPayer as reste
                             From dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t
                             where c.isDeleted = 0 and c.montantPayer < c.montant and t.id = c.idType and c.idEtudiant = ? and c.idAnnee = ? ', $para);
        $response['charge'] = $charge;

        print json_encode($response);
    }

    public function remise_etudiant_affectation_save() {
        $rs = new RecordSet();

        $etudiant = $this->input->post('etudiant');
        $charge = $this->input->post('charge');
        $montant_remise = $this->input->post('montant_remise');

        $n = sizeof($etudiant);
        $data = array(
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'dateRemise' => $rs->toDate($this->input->post('date')),
            'description' => $this->input->post('description'),
            'createdBy' => $this->session->userdata('idUser')
        );
        if ($this->input->post('specialite') > 0) {
            $data['idSpecialite'] = $this->input->post('specialite');
        }
        for ($i = 0; $i < $n; $i++) {
            $montant = $rs->toNumeric($montant_remise[$i]);
            if ($montant > 0) {
                $data['numRemise'] = $rs->auto_gen_serial_number('prefixeNumremise', 'numRemise');
                $data['montant'] = $montant;
                $data['idEtudiant'] = $etudiant[$i];
                $data['idCharge'] = $charge[$i];
                $rs->insert($data, 'dbs_finance_etudiant_remise');
                $para = array($montant, $montant, $montant, $etudiant[$i], $this->input->post('annee'), $this->input->post('filiere'));
                $rs->query('Update dbs_inscription set totalRemise = totalRemise + ?, solde = solde - ?, netapayer = netapayer - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', $para);
                $rs->query('Update dbs_finance_etudiant_charge set cumlRemise = cumlRemise + ?, montant = montant - ? where id = ?', array($montant, $montant, $charge[$i]));
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function remise_multiple_etudiant_affectation_save() {
        $rs = new RecordSet();
        $charge = $this->input->post('charge');
        $montant_remise = $this->input->post('montant');

        $n = sizeof($charge);
        $data = array(
            'idEtudiant' => $this->input->post('etudiant'),
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'dateRemise' => $rs->toDate($this->input->post('date')),
            'description' => $this->input->post('remarque'),
            'createdBy' => $this->session->userdata('idUser')
        );
        if ($this->input->post('specialite') > 0) {
            $data['idSpecialite'] = $this->input->post('specialite');
        }
        for ($i = 0; $i < $n; $i++) {
            $montant = $rs->toNumeric($montant_remise[$i]);
            if ($montant > 0) {
                $data['numRemise'] = $rs->auto_gen_serial_number('prefixeNumremise', 'numRemise');
                $data['montant'] = $montant;
                $data['idCharge'] = $charge[$i];
                $rs->insert($data, 'dbs_finance_etudiant_remise');
                $para = array($montant, $montant, $montant, $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
                $rs->query('Update dbs_inscription set totalRemise = totalRemise + ?, solde = solde - ?, netapayer = netapayer - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', $para);
                $rs->query('Update dbs_finance_etudiant_charge set cumlRemise = cumlRemise + ?, montant = montant - ? where id = ?', array($montant, $montant, $charge[$i]));
            }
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
            'createdBy' => $this->session->userdata('idUser')
        );
        $res = $rs->insert($data, 'dbs_finance_etudiant_remise');
        if ($res) {
            $para = array($this->input->post('montant'), $this->input->post('montant'), $this->input->post('montant'), $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalRemise = totalRemise + ?, solde = solde - ?, netapayer = netapayer - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', $para);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function remise_etudiant_delete() {
        $rs = new RecordSet();
        $montant = $rs->toNumeric($this->input->post('montant'));
        $data = array(
            'updatedOn' => date('Y-m-d'),
            'updatedBy' => $this->session->userdata('idUser'),
            'isDeleted' => 1
        );
        $res = $rs->update($data, array('id' => $this->input->post('remise')), 'dbs_finance_etudiant_remise');
        if ($res) {
            $para = array($montant, $montant, $montant, $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalRemise = totalRemise - ?, solde = solde + ?, netapayer = netapayer + ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', $para);
            $rs->query('Update dbs_finance_etudiant_charge set cumlRemise = cumlRemise - ?, montant = montant + ? where id = ?', array($montant, $montant, $this->input->post('charge')));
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
        $data['displaymode'] = 'tabulaire';
        $data["dataset"] = FALSE;
        $data["rstype"] = new RecordSet("Select * From dbs_finance_etudiant_charge_type");
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $data['typeCharge'] = $this->input->post("typeCharge");
        $data['etudiant'] = $this->input->post("etudiant");
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle From dbs_filiere_specialite Where isDeleted = 0 and idFiliere = ? and idNiveau = ? ", array($this->input->post("filiere"), $this->input->post("niveau")));
        $data["rsetudiant"] = new RecordSet("Select e.id, concat(matricule,' | ', nom,' ',prenom) as nompren  From dbs_etudiant e, dbs_inscription i Where i.idEtudiant =e.id and i.idAnnee = ? and i.idFiliere = ? and i.idNiveau = ? and i.idSpecialite = ? ", array($this->input->post("annee"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("specialite")));
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                $para = array($this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("annee"));
                $and = '';
                if ($rs->isAuthorized(5007)) {
                    if ($this->input->post("viewmode") == 'pdf') {
                        $and = ' and c.idAnnee = ? ';
                        $para = array($this->input->post("annee"));

                        if ($this->input->post("filiere") > 0) {
                            $and .= ' and c.idFiliere = ?';
                            $para[] = $this->input->post("filiere");
                        }
                        if ($this->input->post("niveau") > 0) {
                            $and .= ' and c.idNiveau = ?';
                            $para[] = $this->input->post("niveau");
                        }
                        if ($this->input->post("specialite") > 0) {
                            $and .= ' and c.idSpecialite = ?';
                            $para[] = $this->input->post("specialite");
                        }
                        if ($this->input->post("etudiant") > 0) {
                            $and .= ' and c.idEtudiant = ?';
                            $para[] = $this->input->post("etudiant");
                        }
                        if ($this->input->post("typeCharge") > 0) {
                            $and .= ' and c.idType = ?';
                            $para[] = $this->input->post("typeCharge");
                        }
                        $res = $rs->sql("SELECT c.*, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, (c.montant - c.montantPayer) as restePayer,  date_format(dateCharge, '%d/%m/%Y') as dateCharge, CONCAT(matricule,' | ', nom,' ', prenom) AS etudiant, email as email, tel, concat(t.libelle) as charge
                                            FROM (dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite 
                                            WHERE ins.idFiliere=f.id and ins.idNiveau=n.id AND c.isDeleted = 0 and t.id = c.idType and c.idEtudiant = e.id and c.idFiliere = ins.idFiliere and c.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                            Order by id desc", $para);

                        $this->load->library('koriss_report');
                        $data['displaymode'] = 'pdf';
                        $amounttotal = 0;
                        $montantPayer = 0;
                        $restePayer = 0;
                        $cumlRemise = 0;
                        if ($res) {
                            foreach ($res as $row) {
                                $cumlRemise += $row->cumlRemise;
                                $montantPayer += $row->montantPayer;
                                $amounttotal += $row->montant;
                                $restePayer += $row->restePayer;
                                $row->cumlRemise = gl_format_number($row->cumlRemise);
                                $row->montant = gl_format_number($row->montant);
                                $row->montantPayer = gl_format_number($row->montantPayer);
                                $row->restePayer = gl_format_number($row->restePayer);
                            }
                        }
                        $div = '<div style="width:50%; float:right; margin-top:10px;">
                                    <table style="width:100%;">
                                         <tr>
                                             <td class="ar">TOTAL CHARGE</td>
                                             <td class="ar">' . gl_format_number($amounttotal) . '</td>
                                         </tr>
                                         <tr>
                                             <td class="ar">TOTAL PAIEMENT</td>
                                             <td class="ar">' . gl_format_number($montantPayer) . '</td>
                                         </tr>
                                         <tr>
                                             <td class="ar">TOTAL RESTE A PAYER</td>
                                             <td class="ar">' . gl_format_number($restePayer) . '</td>
                                         </tr>
                                    </table>
                                </div>
                                <div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div></div>
                             ';
                        $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                        $fields[1] = array("property" => "style='text-align:left;'", "value" => "dateCharge");
                        $fields[2] = array("property" => "style='text-align:left;'", "value" => "charge");
                        $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                        $fields[4] = array("property" => "style='text-align:left;'", "value" => "classe");
                        $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");
                        $fields[6] = array("property" => "style='text-align:right;'", "value" => "montantPayer");
                        $fields[7] = array("property" => "style='text-align:right;'", "value" => "restePayer");

                        $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('date'));
                        $header[2] = array("property" => "style='text-align:left;width:250px;'", "value" => $this->lang->line('charge'));
                        $header[3] = array("property" => "style='text-align:left;width:330px;'", "value" => $this->lang->line('etudiant'));
                        $header[4] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('classe'));
                        $header[5] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('montant'));
                        $header[6] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('montantpaid'));
                        $header[7] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('resteapayer'));

                        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

                        $title = $this->koriss_report->get_rpt_title($this->lang->line('listecharges'));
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

    public function charge_etudiant_excel() {
        $rs = new RecordSet();
        $and = ' and c.idAnnee = ? ';
        $para = array($this->input->get("annee"));

        if ($this->input->get("filiere") > 0) {
            $and .= ' and c.idFiliere = ?';
            $para[] = $this->input->get("filiere");
        }
        if ($this->input->get("niveau") > 0) {
            $and .= ' and c.idNiveau = ?';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and c.idSpecialite = ?';
            $para[] = $this->input->get("specialite");
        }
        if ($this->input->get("etudiant") > 0) {
            $and .= ' and c.idEtudiant = ?';
            $para[] = $this->input->get("etudiant");
        }
        if ($this->input->get("typeCharge") > 0) {
            $and .= ' and c.idType = ?';
            $para[] = $this->input->get("typeCharge");
        }
        $res = $rs->sql("SELECT c.*, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, (c.montant - c.montantPayer) as restePayer,  date_format(dateCharge, '%d/%m/%Y') as dateCharge, CONCAT(matricule,' | ', nom,' ', prenom) AS etudiant, email as email, tel, concat(t.libelle) as charge
                                            FROM (dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite 
                                            WHERE ins.idFiliere=f.id and ins.idNiveau=n.id AND c.isDeleted = 0 and t.id = c.idType and c.idEtudiant = e.id and c.idFiliere = ins.idFiliere and c.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant $and
                                            Order by id desc", $para);

        $this->load->library('koriss_report');
        $data['displaymode'] = 'pdf';
        $amounttotal = 0;

        $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "dateCharge");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "charge");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "etudiant");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "classe");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "cumlRemise");
        $fields[6] = array("property" => "style='text-align:right;'", "value" => "montant");
        $fields[7] = array("property" => "style='text-align:right;'", "value" => "montantPayer");
        $fields[8] = array("property" => "style='text-align:right;'", "value" => "restePayer");

        $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('date'));
        $header[2] = array("property" => "style='text-align:left;width:250px;'", "value" => $this->lang->line('charge'));
        $header[3] = array("property" => "style='text-align:left;width:330px;'", "value" => $this->lang->line('etudiant'));
        $header[4] = array("property" => "style='text-align:left;width:330px;'", "value" => $this->lang->line('classe'));
        $header[5] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('cumremise'));
        $header[6] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('montant'));
        $header[7] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('montantpaid'));
        $header[8] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('resteapayer'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function charge_etudiant_view($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        $res = $rs->sql("SELECT c.*, date_format(dateCharge, '%d/%m/%Y') as dateCharge, matricule, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, concat(numCharge, ' - ',t.libelle) as charge
                                            FROM dbs_etudiant e, dbs_inscription ins, dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t
                                            WHERE c.isDeleted = 0 and t.id = c.idType and c.idEtudiant = e.id and c.idFiliere = ins.idFiliere and c.idAnnee = ins.idAnnee and  e.id = ins.idEtudiant AND c.id=?
                                            ", $this->input->post('id'));
        if ($ajax) {
            $data['charge'] = $res[0];
            $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/charge_etudiant_view', $data, TRUE), "footer" => $footer));
        }
    }

    public function charge_etudiant_affectation($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $data["rstype"] = new RecordSet("Select * From dbs_finance_etudiant_charge_type");
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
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

    public function charge_etudiant_affectation_par_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        if ($ajax) {
            $currentYear = $this->general->get_scholar_year();
            $data['annee'] = $currentYear[0];
            $data["rstype"] = new RecordSet("Select * From dbs_finance_etudiant_charge_type");
            $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
            $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ?  Order by description", $this->idInstitution);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/charge_etudiant_affectation_par_etudiant', $data, TRUE)));
        }
    }

    public function charge_etudiant_load_charge_by_matricule() {
        $this->load->library('general');
        $matricule = $this->input->post("matricule");
        $rs = new RecordSet();
        $currentYear = $this->general->get_scholar_year();
        $res = $rs->sql('Select idNiveau, idFiliere, idSpecialite, idEtudiant, idAnnee from dbs_etudiant e, dbs_inscription i '
                . 'Where i.idEtudiant = e.id and e.matricule = ? and idAnnee = ?  order by i.createdOn desc', array($matricule, $currentYear[0]->id));
        if ($res) {
            $specialite = $rs->sql("Select id, concat(code, ': ',libelle) as libelle from dbs_filiere_specialite where isDeleted = 0 and idNiveau = ? and idFiliere = ? ", array($res[0]->idNiveau, $res[0]->idFiliere));
            $charge = $rs->sql('Select c.id, t.libelle as charge, montant, montantPayer, montant - montantPayer as reste
                                    From dbs_finance_etudiant_charge_type t left outer join dbs_finance_etudiant_charge c on c.isDeleted = 0 and t.id = c.idType and c.idEtudiant = ? 
                               ', array($res[0]->idEtudiant));
            $etudiants = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, solde
                                   FROM dbs_etudiant e, dbs_inscription ins
                                   WHERE e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                                   ", array($res[0]->idFiliere, $res[0]->idNiveau, $res[0]->idSpecialite, $res[0]->idAnnee));
            print json_encode(array("status" => "success", "charge" => $charge, "specialite" => $specialite, "etudiants" => $etudiants, "idNiveau" => $res[0]->idNiveau, "idFiliere" => $res[0]->idFiliere, "idSpecialite" => $res[0]->idSpecialite, "idEtudiant" => $res[0]->idEtudiant, "idAnnee" => $res[0]->idAnnee));
        } else {
            print json_encode(array("status" => "mat-404"));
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
            'createdBy' => $this->session->userdata('idUser')
        );
        if ($this->input->post('specialite') > 0) {
            $data['idSpecialite'] = $this->input->post('specialite');
        }
        for ($i = 0; $i < $n; $i++) {
            $data['numCharge'] = $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge');
            $data['idEtudiant'] = $etudiant[$i];
            $rs->insert($data, 'dbs_finance_etudiant_charge');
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
            'createdBy' => $this->session->userdata('idUser')
        );
        $res = $rs->insert($data, 'dbs_finance_etudiant_charge');
        if ($res) {
            $rs->update(array('numCharge' => $this->format_num_charge($res)), array('id' => $res), 'dbs_finance_etudiant_charge');
            $para = array($montant, $montant, $montant, $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalCharge = totalCharge + ?, solde = solde + ?, netapayer = netapayer + ? where idEtudiant = ? and idAnnee = ? and idFiliere = ?', $para);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function charge_mulitple_etudiant_save() {
        $rs = new RecordSet();
        $mnt = $this->input->post('montant');
        $typecharge = $this->input->post('typecharge');
        $n = sizeof($typecharge);

        $data = array(
            'idEtudiant' => $this->input->post('etudiant'),
            'idFiliere' => $this->input->post('filiere'),
            'idNiveau' => $this->input->post('niveau'),
            'idAnnee' => $this->input->post('annee'),
            'idType' => $this->input->post('type'),
            'dateCharge' => $rs->toDate($this->input->post('date')),
            'remarque' => $this->input->post('remarque'),
            'createdBy' => $this->session->userdata('idUser')
        );
        if ($this->input->post('specialite') > 0) {
            $data['idSpecialite'] = $this->input->post('specialite');
        }
        for ($i = 0; $i < $n; $i++) {
            $data['numCharge'] = $rs->auto_gen_serial_number('prefixeNumcharge', 'numCharge');
            $data['idType'] = $typecharge[$i];
            $data['montant'] = $rs->toNumeric($mnt[$i]);
            $rs->insert($data, 'dbs_finance_etudiant_charge');
            $para = array($rs->toNumeric($mnt[$i]), $rs->toNumeric($mnt[$i]), $rs->toNumeric($mnt[$i]), $this->input->post('etudiant'), $this->input->post('annee'), $this->input->post('filiere'));
            $rs->query('Update dbs_inscription set totalCharge = totalCharge + ?, solde = solde + ?, netapayer = netapayer+? where idEtudiant = ? and idAnnee = ? and idFiliere = ?', $para);
        }

        print json_encode(array("status" => "success"));
    }

    public function charge_etudiant_delete() {
        $rs = new RecordSet();
        $res_ver = $rs->sql('Select idCharge from dbs_finance_etudiant_versement_charge c, dbs_finance_etudiant_versement v where v.id=c.idVersement and idCharge = ? and v.isDeleted = 0 ', $this->input->post('charge'));
        if (!$res_ver) {
            if ($rs->isAuthorized(5026)) {
                $data = array(
                    'updatedOn' => date('Y-m-d'),
                    'updatedBy' => $this->session->userdata('idUser'),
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
        } else {
            print json_encode(array("status" => "fail-versement"));
        }
    }

    // versement etudiant

    public function versement_etudiant($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();

        $createdBy = $this->session->userdata('idUser');
        $data['displaymode'] = 'tabulaire';
        $data["dataset"] = FALSE;
        $data['methodepaie'] = $this->input->post("methodepaie");
        $data['compte'] = $this->input->post("compte");
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");
        $username = $this->session->userdata('userName');
        if ($this->input->post("user") > 0) {
            $createdBy = $this->input->post("user");
            $username = $this->input->post("username");
        }
        $data['user'] = $createdBy;
        $data['df'] = '';
        $data['dd'] = '';

        $data['disabled_user'] = ($rs->isAuthorized(5029)) ? '' : 'hide';

        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }

        if ($this->input->post("dd")) {
            $data['dd'] = $this->input->post("dd");
        } else {
            $data['dd'] = date('d/m/Y');
        }
        if ($this->input->post("df")) {
            $data['df'] = $this->input->post("df");
        } else {
            $data['df'] = date('d/m/Y');
        }

        $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
        $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
        $data['rsUser'] = new RecordSet("Select distinct u.id, concat(p.matricule, ' - ', p.nom, ' ',p.prenom) as nomPren from dbs_sys_user u, dbs_rh_personnel p where p.id=u.idPersonnel and p.idInstitution = $this->idInstitution  and u.isDeleted = 0 ");
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle
                                                        From dbs_filiere_specialite
                                                        Where isDeleted = 0 and idFiliere = ? and idNiveau = ? 
                                                ", array($this->input->post("filiere"), $this->input->post("niveau")));
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($this->input->post("displaymode") == 'pdf' || $this->input->post("option") == 'grouper') {
                    $data['displaymode'] = 'pdf';
                    $and = ' and v.idAnnee = ?  and v.createdBy = ? ';
                    $para = array($this->input->post("annee"), $createdBy);

                    if ($this->input->post("methodepaie") > 0) {
                        $and .= ' and v.idMethode = ?';
                        $para[] = $this->input->post("methodepaie");
                    }
                    if ($this->input->post("compte") > 0) {
                        $and .= ' and v.idComptebank = ?';
                        $para[] = $this->input->post("compte");
                    }
                    if ($this->input->post("filiere") > 0) {
                        $and .= ' and v.idFiliere = ?';
                        $para[] = $this->input->post("filiere");
                    }
                    if ($this->input->post("niveau") > 0) {
                        $and .= ' and v.idNiveau = ?';
                        $para[] = $this->input->post("niveau");
                    }
                    if ($this->input->post("specialite") > 0) {
                        $and .= ' and v.idSpecialite = ?';
                        $para[] = $this->input->post("specialite");
                    }
                    if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
                        $and .= ' and v.dateVersement between ? and ? ';
                        $para[] = $rs->toDate($this->input->post("dd"));
                        $para[] = $rs->toDate($this->input->post("df"));
                    }
                    $top_div = '<div style="width:100%; text-align:left; margin-top:0px; margin-bottom:5px; padding-left:10px; padding-top:5px; padding-bottom:5px; border: 1px solid #000; font-size:12px;">
                                    <div style="float:left;height:10px; margin-top:0px; width:63%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:10px; float:right; margin-top:0px; width:36%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:10px; width:63%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($this->input->post('specialite') > 0 ? '<b> Option</b> ' . $this->input->post('specialite_txt') : '') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:36%"><b>' . $this->lang->line('user') . ' : </b> ' . $username . '</div>
                            </div>';
                    if ($this->input->post("option") == 'grouper') {
                        $data["dataset"] = $rs->sql("SELECT f.description as filiere, n.description as niveau, sum(v.montant) as montant
                                                        FROM dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n
                                                        Where v.isDeleted = 0 and v.idFiliere=f.id and v.idNiveau=n.id and v.createdBy = $createdBy
                                                        $and  Group by v.idFiliere, v.idNiveau order by f.description, n.description", $para);
                    } else {
                        $data["dataset"] = $rs->sql("SELECT v.*, numVersement, CONCAT(matricule, ' | ', nom,' ', prenom) AS etudiant, email as email, tel
                                                        FROM dbs_etudiant e, dbs_finance_etudiant_versement v
                                                        WHERE v.isDeleted = 0 and v.idEtudiant =e.id and e.id = v.idEtudiant and v.createdBy = $createdBy
                                                        $and order by v.id desc", $para);
                    }

                    $this->load->library('koriss_report');

                    $amounttotal = 0;
                    $table = '';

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

                        $header[0] = array("property" => "style='text-align:center;width:80px;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('numversement'));
                        $header[2] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('date'));
                        $header[3] = array("property" => "style='text-align:left;width:250px;'", "value" => $this->lang->line('etudiant'));
                        $header[4] = array("property" => "style='text-align:left;width:200px;'", "value" => $this->lang->line('remarque'));
                        $header[5] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('montantverser'));
                        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
                    }
                    $title = $this->koriss_report->get_rpt_title($this->lang->line('recettedu') . $this->input->post("dd") . $this->lang->line('au') . $this->input->post("df"));
                    $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                    $this->koriss_report->set_html_header_footer();
                    $this->koriss_report->addContent($rpt_date);
                    $this->koriss_report->addContent($title);
                    $this->koriss_report->addContent($top_div);
                    $this->koriss_report->addContent($table);
                    $this->koriss_report->addContent($div);
                    $r = $this->koriss_report->generate_pdf();
                    $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/versement_etudiant', $data, TRUE)));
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
                $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
                $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ?  Order by description", $this->idInstitution);
                $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
                $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/versement_etudiant_new', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function versement_etudiant_view($ajax = FALSE) {
        $this->load->library('general');
        $this->load->helper('functions_helper');
        $rs = new RecordSet();
        if ($ajax) {
            $res = $rs->sql("SELECT v.*, date_format(dateVersement, '%d/%m/%Y') as dateVersement, matricule, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, m.libelle as methodePaie, concat(compteNumber,' - ',bank) as compteBank
                                                        FROM (dbs_etudiant e, dbs_finance_etudiant_versement v, dbs_finance_methode_paiement m) left outer join dbs_finance_compte_bank b on b.id = v.idComptebank 
                                                        WHERE  v.isDeleted = 0 and m.id = v.idMethode and v.idEtudiant = e.id and v.id = ?
                                                         ", $this->input->post("id"));
            $data['versement'] = $res[0];
            $data['charge'] = $rs->sql('Select c.id, concat(numCharge," - ", t.libelle) as charge, montant, vc.montantPayer, vc.restePayer, vc.echeance
                             From dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_finance_etudiant_versement_charge vc
                             where t.id = c.idType and c.id = vc.idCharge and vc.idVersement = ?
                        ', $this->input->post("id"));
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/versement_etudiant_view', $data, TRUE)));
        }
    }

    public function affectationcharge_etudiant_load_charge() {
        $response = array("status" => "success");
        $rs = new RecordSet();
        $etudiant = $this->input->post("etudiant");
        $annee = $this->input->post("annee");
        if ($this->input->post("bymatricule")) {
            $this->load->library('general');
            $matricule = $this->input->post("matricule");
            $currentYear = $this->general->get_scholar_year();
            $res = $rs->sql('Select idNiveau, idFiliere, idSpecialite, idEtudiant, idAnnee from dbs_etudiant e, dbs_inscription i '
                    . 'Where i.idEtudiant = e.id and e.matricule = ? and idAnnee = ?  order by i.createdOn desc', array($matricule, $currentYear[0]->id));
            if ($res) {
                $response['specialite'] = $rs->sql("Select id, concat(code, ': ',libelle) as libelle from dbs_filiere_specialite where isDeleted = 0 and idNiveau = ? and idFiliere = ? ", array($res[0]->idNiveau, $res[0]->idFiliere));
                $response['etudiants'] = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, solde
                                                        FROM dbs_etudiant e, dbs_inscription ins
                                                        WHERE e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                                                        ", array($res[0]->idFiliere, $res[0]->idNiveau, $res[0]->idSpecialite, $res[0]->idAnnee));
                $response['idNiveau'] = $res[0]->idNiveau;
                $response['idFiliere'] = $res[0]->idFiliere;
                $response['idSpecialite'] = $res[0]->idSpecialite;
                $response['idEtudiant'] = $res[0]->idEtudiant;
                $response['idAnnee'] = $res[0]->idAnnee;
                $etudiant = $res[0]->idEtudiant;
                $annee = $res[0]->idAnnee;
            } else {
                $response['status'] = "mat-404";
            }
        }
        $para = array($etudiant, $annee);
        $charge = $rs->sql('Select c.id, c.idType, concat(numCharge," - ", t.libelle) as charge, montant, montantPayer, montant - montantPayer as reste
                             From dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t
                             where c.isDeleted = 0 and t.id = c.idType and c.idEtudiant = ? and c.idAnnee = ? ', $para);
        $response['charge'] = $charge;

        print json_encode($response);
    }

    public function versement_etudiant_load_charge() {
        $and = '';
        $para = array($this->input->post("etudiant"));
        if ($this->input->post("annee") > 0) {
            $and .= ' and c.idAnnee = ? ';
            $para[] = $this->input->post("annee");
        }
        $rs = new RecordSet();
        $charge = $rs->sql('Select c.id, c.idType, concat(numCharge," - ", t.libelle) as charge, montant, montantPayer, montant - montantPayer as reste
                             From dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t
                             where c.isDeleted = 0 and montantPayer < montant and t.id = c.idType and c.idEtudiant = ? 
                        ' . $and, $para);

        print json_encode(array("status" => "success", 'charge' => $charge));
    }

    public function versement_etudiant_load_charge_by_matricule() {
        $this->load->library('general');
        $matricule = $this->input->post("matricule");
        $rs = new RecordSet();
        $currentYear = $this->general->get_scholar_year();
        $res = $rs->sql('Select idNiveau, idFiliere, idSpecialite, idEtudiant, idAnnee from dbs_etudiant e, dbs_inscription i '
                . 'Where i.idEtudiant = e.id and e.matricule = ? and idAnnee = ?  order by i.createdOn desc', array($matricule, $currentYear[0]->id));
        if ($res) {
            $specialite = $rs->sql("Select id, concat(code, ': ',libelle) as libelle from dbs_filiere_specialite where isDeleted = 0 and idNiveau = ? and idFiliere = ? ", array($res[0]->idNiveau, $res[0]->idFiliere));
            $charge = $rs->sql('Select c.id, concat(numCharge," - ", t.libelle) as charge, montant, montantPayer, montant - montantPayer as reste
                                    From dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t
                                    where c.isDeleted = 0 and montantPayer < montant and t.id = c.idType and c.idEtudiant = ? 
                               ', $res[0]->idEtudiant);
            $etudiants = $rs->sql("SELECT matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, tel, picture, solde
                                   FROM dbs_etudiant e, dbs_inscription ins
                                   WHERE e.id = ins.idEtudiant AND e.idInstitution = $this->idInstitution AND ins.idFiliere = ? AND ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee = ? 
                                   ", array($res[0]->idFiliere, $res[0]->idNiveau, $res[0]->idSpecialite, $res[0]->idAnnee));
            print json_encode(array("status" => "success", "charge" => $charge, "specialite" => $specialite, "etudiants" => $etudiants, "idNiveau" => $res[0]->idNiveau, "idFiliere" => $res[0]->idFiliere, "idSpecialite" => $res[0]->idSpecialite, "idEtudiant" => $res[0]->idEtudiant, "idAnnee" => $res[0]->idAnnee));
        } else {
            print json_encode(array("status" => "mat-404"));
        }
    }

    public function versement_etudiant_save() {
        $rs = new RecordSet();

        $filiere = $this->input->post('filiere');
        $niveau = $this->input->post('niveau');
        $specialite = $this->input->post('specialite');
        $annee_inscrit = $this->input->post('annee_inscrit');

        $res1 = $rs->sql("Select idAnnee, idFiliere, idNiveau, idSpecialite from dbs_inscription where idEtudiant = ?  order by createdOn desc", array($this->input->post('etudiant')));
        if ($res1) {
            $filiere = $res1[0]->idFiliere;
            $niveau = $res1[0]->idNiveau;
            $annee_inscrit = $res1[0]->idAnnee;
            $specialite = $res1[0]->idSpecialite;
        }

        $numVersement = $rs->auto_gen_serial_number('prefixeNumversement', 'numVersement');
        $montant = $rs->toNumeric($this->input->post('montant'));
        $data = array(
            "numVersement" => $numVersement,
            'idEtudiant' => $this->input->post('etudiant'),
            'idFiliere' => $filiere,
            'idNiveau' => $niveau,
            'idAnneeinscrit' => $annee_inscrit,
            'idAnnee' => $this->input->post('annee'),
            'idComptebank' => $this->input->post('compte'),
            'idMethode' => $this->input->post('methodepaie'),
            'dateVersement' => $rs->toDate($this->input->post('date')),
            'remarque' => $this->input->post('remarque'),
            'reference' => $this->input->post('reference'),
            'montant' => $montant,
            'createdBy' => $this->session->userdata('idUser')
        );
        if ($specialite > 0) {
            $data['idSpecialite'] = $specialite;
        }
        $res = $rs->insert($data, 'dbs_finance_etudiant_versement');
        if ($res) {
            if ($this->input->post('compte') > 0) {
                $data = array(
                    'idComptebank' => $this->input->post('compte'),
                    'reference' => $this->input->post('reference'),
                    'libelle' => 'Versement etudiant N°: ' . $numVersement,
                    'montantDebit' => $montant
                );
                $rs->insert($data, 'dbs_finance_transaction_bank');
                $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($montant, $this->input->post('compte')));
            }

            $charge = $this->input->post('charge');
            $montant_verse = $this->input->post('montant_verse');
            $reste = $this->input->post('reste');
            $n = sizeof($reste);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idVersement' => $res,
                    'idCharge' => $charge[$i],
                    'montantPayer' => $rs->toNumeric($montant_verse[$i]),
                    'restePayer' => $rs->toNumeric($reste[$i])
                        ), 'dbs_finance_etudiant_versement_charge');
                $currentcharge = $rs->sql('Select * from dbs_finance_etudiant_charge where id = ? ', array($charge[$i]));
                $rs->query('Update dbs_inscription set totalVersement = totalVersement + ?, solde = solde - ? where idEtudiant = ? and idAnnee = ? and idFiliere = ?',
                        array($rs->toNumeric($montant_verse[$i]), $rs->toNumeric($montant_verse[$i]), $currentcharge[0]->idEtudiant, $currentcharge[0]->idAnnee, $currentcharge[0]->idFiliere));
                $rs->query('Update dbs_finance_etudiant_charge set montantPayer = montantPayer + ? where id = ?', array($rs->toNumeric($montant_verse[$i]), $charge[$i]));
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function versement_etudiant_delete() {
        $rs = new RecordSet();
        $ver = $rs->sql('Select * from dbs_finance_etudiant_versement where id = ?', $this->input->post('versement'));
        if ($rs->isAuthorized(5011) && $ver) {
            $user = $this->session->userdata('idUser');
            $res = $rs->update(array('updatedOn' => date('Y-m-d'), 'updatedBy' => $user, 'isDeleted' => 1), array('id' => $this->input->post('versement')), 'dbs_finance_etudiant_versement');
            if ($res) {
                if ($ver[0]->idComptebank > 0) {
                    $data = array(
                        'idComptebank' => $ver[0]->idComptebank,
                        'reference' => $ver[0]->reference,
                        'libelle' => 'Annulation du versement etudiant N°: ' . $ver[0]->numVersement,
                        'montantCredit' => $ver[0]->montant
                    );
                    $rs->insert($data, 'dbs_finance_transaction_bank');
                    $rs->query('Update dbs_finance_compte_bank set solde = solde - ? where id = ? ', array($ver[0]->montant, $ver[0]->idComptebank));
                }
                $charge = $rs->sql('Select vc.montantPayer, vc.idCharge, c.idEtudiant, c.idFiliere, c.idAnnee from dbs_finance_etudiant_versement_charge vc, dbs_finance_etudiant_charge c '
                        . 'where vc.idCharge = c.id and vc.idVersement = ? ', $ver[0]->id);
                if ($charge) {
                    foreach ($charge as $row) {
                        $rs->query('Update dbs_inscription set totalVersement = totalVersement - ?, solde = solde + ? where idEtudiant = ? and idFiliere = ? and idAnnee = ? ',
                                array($row->montantPayer, $row->montantPayer, $row->idEtudiant, $row->idFiliere, $row->idAnnee));
                        $rs->query('Update dbs_finance_etudiant_charge set montantPayer = montantPayer - ? where id = ? ', array($row->montantPayer, $row->idCharge));
                    }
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
        $res = $rs->sql("SELECT v.*, i.totalVersement, i.idTypeinscription, if(reference='' OR reference is null, met.libelle, concat(met.libelle,'<b> Ref. </b>', reference)) as methodePaie, date_format(v.createdOn, '%d/%m/%Y %h:%i') as dateVersement, e.matricule, CONCAT(e.nom,' ', e.prenom) AS nompren, f.description as filiere, CONCAT(p.nom,' ', p.prenom) as user, solde, 
                        (Select sum(montant - montantPayer) from dbs_finance_etudiant_charge isa where isa.isDeleted = 0 and isa.idEtudiant = v.idEtudiant and isa.idAnnee != v.idAnneeinscrit) as soldeAnterieur,
                        concat(f.description,if(s.code is null,'',concat(' <b> Option </b> ',s.libelle))) as classe, a.description as annee, arel.description as anneeReliquat, montantTranche, fc.id as fcid
                                                    FROM (((dbs_etudiant e, dbs_inscription i, dbs_finance_etudiant_versement v, dbs_filiere f, dbs_sys_user u, dbs_rh_personnel p,  dbs_annee_scholaire a, dbs_finance_methode_paiement met) 
                                                        Left outer join dbs_filiere_specialite s on s.id = i.idSpecialite) left outer join dbs_frais_classe fc on fc.idNiveau = v.idNiveau and fc.idFiliere = v.idFiliere and fc.idType = i.idTypeinscription)
                                                        left outer join dbs_annee_scholaire arel on v.idAnneeinscrit = arel.id
                                                    WHERE met.id = v.idMethode AND v.isDeleted = 0 and  u.idPersonnel = p.id and u.id=v.createdBy and 
                                                    i.idEtudiant=v.idEtudiant and 
                                                    i.idFiliere=v.idFiliere and 
                                                    i.idAnnee = v.idAnneeinscrit and 
                                                    v.idEtudiant = e.id and 
                                                    v.idFiliere = f.id and 
                                                    v.idAnnee = a.id and
                                                    v.id = ?
                                                    ", array($this->input->post('versement'))
        );
        $chargetranche = false;
        $and = '';
        if ($this->input->post('ck_tranche_paiement') > 0 && $res[0]->montantTranche) {
            $cumchargetranche = $rs->sql('Select SUM(c.montantPayer) AS cumulVersementtranche, sum(cumlRemise) as cumlRemise
                                        From dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_finance_etudiant_versement_charge vc, dbs_frais_classe_charge fcc
                                        where t.id = c.idType and fcc.idFraisclasse = ? and fcc.idCharge = t.id and t.id = c.idType and c.id = vc.idCharge and vc.idVersement = ? and fcc.isDispatchable = 1
                                      ', array($res[0]->fcid, $this->input->post("versement")));
            if ($cumchargetranche) {
                $cumulVersementtranche = $cumchargetranche[0]->cumulVersementtranche;
                $cumlRemise = $cumchargetranche[0]->cumlRemise;
                $chargetranche = $rs->sql('Select p.libelle, t.montant, 0 as montantPayer, date_format(dateFin,"%d/%m/%Y") as dateFin FROM dbs_frais_classe_tranche t, dbs_frais_periode_tranche p '
                        . 'Where t.idFraisclasse = ? and p.id=t.idTranche order by p.id ',
                        array($res[0]->fcid));
                if ($chargetranche && $cumulVersementtranche > 0) {
                    $ntranche = sizeof($chargetranche);
                    $mntdispatremise = round($cumlRemise / $ntranche);
                    $and = ' and fcc.isDispatchable = 0 ';
                    foreach ($chargetranche as $row) {
                        $row->montant = $row->montant - $mntdispatremise;
                        if ($cumulVersementtranche > 0) {
                            if ($cumulVersementtranche >= $row->montant) {
                                $row->montantPayer = $row->montant;
                                $cumulVersementtranche -= $row->montant;
                            } else {
                                $row->montantPayer = $cumulVersementtranche;
                                $cumulVersementtranche = 0;
                            }
                        }
                    }
                }
            }
        }

        $charge = $rs->sql('Select c.id, t.libelle as charge, c.montant, vc.montantPayer, vc.restePayer, vc.echeance 
                             From (dbs_finance_etudiant_charge c, dbs_finance_etudiant_charge_type t, dbs_finance_etudiant_versement_charge vc) left outer join dbs_frais_classe_charge fcc ON fcc.idFraisclasse = ? and fcc.idCharge = t.id 
                             where t.id = c.idType and c.id = vc.idCharge and vc.idVersement = ? ' . $and, array($res[0]->fcid, $this->input->post("versement")));

        $table = '<table style="font-size: 10px;"><thead><tr><th class="ac">#</th><th style="width:250px;" class="al">' . $this->lang->line('designation') . '</th><th style="width:100px;" class="ar">Montant dû</th><th style="width:100px;" class="ar">Versement</th><th style="width:100px;" class="ar">Reliquat</th><th style="width:80px;" class="al">Date limite</th></tr></thead><tbody>';
        $i = 1;
        if ($charge) {
            foreach ($charge as $row) {
                $table .= '<tr><td>' . ($i++) . '</td><td class="al">' . $row->charge . '</td><td class="ar">' . gl_format_number($row->montant) . '</td><td class="ar">' . gl_format_number($row->montantPayer) . '</td><td class="ar">' . gl_format_number($row->restePayer) . '</td><td style="text-align:right;background:#f5f5f5;">-</td></tr>';
            }
        }

        if ($chargetranche) {
            foreach ($chargetranche as $row) {
                $table .= '<tr><td>' . ($i++) . '</td><td class="al">' . $row->libelle . '</td><td class="ar">' . gl_format_number($row->montant) . '</td><td class="ar">' . gl_format_number($row->montantPayer) . '</td><td class="ar">' . gl_format_number($row->montant - $row->montantPayer) . '</td><td style="text-align:right;background:#f5f5f5;">' . $row->dateFin . '</td></tr>';
            }
        }
        $table .= '</tbody></table>';

        $content = '
            <div style="font-size:12px; margin-left:0' . $this->config->item('padding_left_recu') . 'px;">
                <div style="width: 100%; font-size:18px; text-align:center; margin-bottom:10px; border: 1px solid #000;"><b>RECU DE VERSEMENT</b></div>
                <div style="width:100%;margin-top:5px; margin-bottom:5px; ">
                   <div style="float:left; width:50%;"><b>N°' . $res[0]->numVersement . '</b></div>
                   <div style="float:right; width:50%; text-align:right;"><b>Année universitaire:</b> ' . $res[0]->annee . '</div>
                </div>
                <div style="width:100%; border-top:5px double #7F7F7F;">
                    <div style="width:100%; margin-top:5px; margin-bottom:0px;">
                        <div style="width:100%; text-align:left; margin-top:0px; margin-bottom:0px;"><b>' . $this->lang->line('aucomptede') . ' :</b><div style="margin-top:-16px; margin-left:95px; height:0px; width:100%; border-bottom:1px dotted #000;" >' . $res[0]->nompren . ' <b> Matricule </b> ' . $res[0]->matricule . '</div></div>
                        <div style="float:left;height:10px; width:100%;" ><b>' . $this->lang->line('programme') . '</b><div style="margin-top:-16px; margin-left:75px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $res[0]->classe . '</div></div>
                        <div style="float:left;height:10px;margin-top:0px; width:100%;" ><b>' . $this->lang->line('mntoper') . '</b><div style="margin-top:-16px; margin-left:115px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . num_to_word(round($res[0]->montant), $this->lang->line("dictionary")) . ' (<b>' . $res[0]->montant . '</b>) ' . $this->config->item("devise") . '</div></div>
                        <div style="float:left;height:10px; margin-top:0px; width:60%;" ><b>Montant total reliquat  ' . $res[0]->anneeReliquat . '</b> <div style="margin-top:-16px; margin-left: 205px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . gl_format_number($res[0]->solde) . ' ' . $this->config->item("devise") . '</div></div>
                        <div style="height:10px; margin-top:0px; float:right; width:40%"><b> Reliquat antérieur:</b> <div style="margin-top:-16px; margin-left:120px; height:0px; width:100%; border-bottom:1px dotted #000;" >' . gl_format_number($res[0]->soldeAnterieur) . ' ' . $this->config->item("devise") . '</div></div>
                        <div style="float:left;height:10px; margin-top:0px; width:65%;" ><b>Mode règlement </b> <div style="margin-top:-16px; margin-left:100px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $res[0]->methodePaie . ' </div></div>
                        <div style="height:10px; margin-top:0px; float:right; width:35%"><b> Date paiement:</b> <div style="margin-top:-16px; margin-left:95px; height:0px; width:100%; border-bottom:1px dotted #000;" >' . $res[0]->dateVersement . '</div></div>
                        <div style="float:left;height:10px; margin-top:0px; margin-bottom:5px; width:63%;" ><b>Caissier(e)</b> <div style="margin-top:-16px; margin-left:65px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $res[0]->user . ' </div></div>
                        <div style="height:10px; margin-top:0px; float:right; width:37%"><b> Date impression:</b> <div style="margin-top:-16px; margin-left:105px; height:0px; width:100%; border-bottom:1px dotted #000;" >' . gmdate('d/m/Y H:i') . '</div></div>
                    </div>
                    ' . $table . '
                </div>
                <div style = "width:100%; margin-top:0px; text-align:left;">
                    <div style="float:left; margin-top:15px; width:50%;">
                        <div style="text-align:left;"><b>SIGNATURE REMETTANT</b></div>
                    </div>
                    <div style="float:right;width:50%;">
                        <div style="text-align:right;"><b>VISA & SIGNATURE </b></div>
                    </div>
                </div>
                </div>
              ';

        $this->koriss_report->set_html_header_footer('compta');
        $this->koriss_report->addContent($content);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function versement_etudiant_recu_mini() {
        $rs = new RecordSet();
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->load->library('koriss_report');

        $this->load->library('ciqrcode');
        $qr_params['level'] = 'H';
        $qr_params['size'] = 10;

        $qr_params['savename'] = 'dbfiles/qr_code/qr_code_' . $this->session->userdata('idUser') . '.png';

        // $title_annee = ' <div style="width:100%; text-align:center; margin-top:0px;">- ' . $this->lang->line('anneescholaire') . ' :  2002 -2000' . $annee_txt . ' - </div>';

        $res = $rs->sql("SELECT v.*, e.matricule, CONCAT(e.nom,' ', e.prenom) AS nompren, f.description as filiere, CONCAT(p.nom,' ', p.prenom) as user, n.description as niveau, solde, montant 
                                                    FROM dbs_etudiant e, dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n, dbs_sys_user u, dbs_rh_personnel p
                                                    WHERE v.isDeleted = 0 and u.idPersonnel = p.id and v.idEtudiant =e.id and u.id=v.createdBy and v.idFiliere = f.id and v.idNiveau=n.id and v.id = ?
                                                    ", array($this->input->post('versement'))
        );

        $montant = num_to_word($res[0]->montant, $this->lang->line("dictionary")) . ' (' . gl_format_number($res[0]->montant) . ')';

        $qr_params['data'] = 'Date impression : ' . date('d/m/Y H:i:s') . 'Recu numero : ' . $res[0]->numVersement . ' | Etudiant' . $res[0]->matricule . ' - ' . $res[0]->nompren . ': ' . ' | Filiere : ' . $res[0]->filiere . '- ' . $res[0]->niveau . ' | Montant : ' . (number_format($res[0]->montant, 0));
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
                             <img style="width:110px; heigh:110px;" src="' . $qr_path . '" />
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

    public function versement_etudiant_excel() {

        $rs = new RecordSet();
        $createdBy = $this->session->userdata('idUser');
        $and = ' and v.idAnnee = ?';
        $para = array($this->input->get("annee"));

        if ($this->input->get("methodepaie") > 0) {
            $and .= ' and v.idMethode = ?';
            $para[] = $this->input->get("methodepaie");
        }
        if ($this->input->get("compte") > 0) {
            $and .= ' and v.idComptebank = ?';
            $para[] = $this->input->get("compte");
        }
        if ($this->input->get("filiere") > 0) {
            $and .= ' and v.idFiliere = ?';
            $para[] = $this->input->get("filiere");
        }
        if ($this->input->get("niveau") > 0) {
            $and .= ' and v.idNiveau = ?';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and v.idSpecialite = ?';
            $para[] = $this->input->get("specialite");
        }
        if ($this->input->get("dd") != '' && $this->input->get("df") != '') {
            $and .= ' and v.dateVersement between ? and ? ';
            $para[] = $rs->toDate($this->input->get("dd"));
            $para[] = $rs->toDate($this->input->get("df"));
        }
        if ($this->input->get("remarque") != '') {
            $and .= ' and v.remarque like ? ';
            $para[] = $this->input->get("remarque") . '%';
        }
        $top_div = '<div style="width:100%; text-align:left; margin-top:0px; margin-bottom:5px; padding-left:10px; padding-top:5px; padding-bottom:5px; border: 1px solid #000; font-size:12px;">
                                    <div style="float:left;height:10px; margin-top:0px; width:63%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->get('filiere_txt') . '</div>
                                    <div style="height:10px; float:right; margin-top:0px; width:36%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->get('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:10px; width:63%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->get('niveau_txt') . ($this->input->get('specialite') > 0 ? '<b> Option</b> ' . $this->input->get('specialite_txt') : '') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:36%"><b>' . $this->lang->line('user') . ' : </b> ' . $this->session->userdata('userName') . '</div>
                            </div>';
        if ($this->input->get("option") == 'grouper') {
            $data["dataset"] = $rs->sql("SELECT f.description as filiere, n.description as niveau, sum(v.montant) as montant
                                                        FROM dbs_finance_etudiant_versement v, dbs_filiere f, dbs_niveau n
                                                        Where v.isDeleted = 0 and v.idFiliere=f.id and v.idNiveau=n.id and v.createdBy = $createdBy
                                                        $and  Group by v.idFiliere, v.idNiveau order by f.description, n.description", $para);
        } else {
            $data["dataset"] = $rs->sql("SELECT v.*, numVersement, CONCAT(matricule, ' | ', nom,' ', prenom) AS etudiant, email as email, tel
                                                        FROM dbs_etudiant e, dbs_finance_etudiant_versement v
                                                        WHERE v.isDeleted = 0 and v.idEtudiant =e.id and e.id = v.idEtudiant and v.createdBy = $createdBy
                                                        $and order by v.id desc", $para);
        }

        $this->load->library('koriss_report');

        $amounttotal = 0;
        $table = '';

        $this->load->library('excel');
        $f = $this->excel->create_file();

        if ($this->input->get("option") == 'grouper') {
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

            $header[0] = array("property" => "style='text-align:center;width:80px;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('numversement'));
            $header[2] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('date'));
            $header[3] = array("property" => "style='text-align:left;width:250px;'", "value" => $this->lang->line('etudiant'));
            $header[4] = array("property" => "style='text-align:left;width:200px;'", "value" => $this->lang->line('remarque'));
            $header[5] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('montantverser'));
            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
        }

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    // Autre paiement recu

    public function autre_paiement_recu($ajax = FALSE) {
        $this->load->library('general');
        $currentYear = $this->general->get_scholar_year();
        $rs = new RecordSet();
        $data['displaymode'] = 'tabulaire';
        $data['typepaie'] = $this->input->post("typepaie");
        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }
        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
        $data['rstypepaie'] = new RecordSet("Select id, libelle  from dbs_finance_type_paiement where idInstitution =" . $this->idInstitution);
        if ($ajax) {
            if ($currentYear) {
                $data['currentYear'] = $currentYear[0];
                if ($rs->isAuthorized(5002)) {
                    if ($this->input->post("displaymode") == 'pdf') {
                        $this->load->library('koriss_report');
                        $data['displaymode'] = 'pdf';

                        $and = ' and p.idAnnee = ? ';
                        $para = array($this->input->post("annee"));

                        if ($this->input->post("typepaie") > 0) {
                            $and .= ' and p.idType = ?';
                            $para[] = $this->input->post("typepaie");
                        }
                        $amounttotal = 0;
                        $res = $rs->sql("SELECT *, date_format(datePaie, '%d/%m/%Y') as datePaie FROM dbs_finance_paiement_recu_autre p WHERE idInstitution = $this->idInstitution $and ORDER BY p.id desc ", $para);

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
                                <div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('leresponsable') . '</div></div>
                             ';
                        $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numPaie");
                        $fields[2] = array("property" => "style='text-align:left;'", "value" => "datePaie");
                        $fields[3] = array("property" => "style='text-align:left;'", "value" => "payeur");
                        $fields[4] = array("property" => "style='text-align:left;'", "value" => "description");
                        $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

                        $header[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left; width:150px;'", "value" => $this->lang->line('numpaie'));
                        $header[2] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('date'));
                        $header[3] = array("property" => "style='text-align:left; width:250px;'", "value" => $this->lang->line('payeur'));
                        $header[4] = array("property" => "style='text-align:left; width:300px;'", "value" => $this->lang->line('description'));
                        $header[5] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montantrecu'));

                        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

                        $title = $this->koriss_report->get_rpt_title($this->lang->line('listeautrepaie'));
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

    public function autre_paiement_recu_excel() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');

        $and = ' and p.idAnnee = ? ';
        $para = array($this->input->get("annee"));

        if ($this->input->get("typepaie") > 0) {
            $and .= ' and p.idType = ?';
            $para[] = $this->input->post("typepaie");
        }
        $res = $rs->sql("SELECT *, date_format(datePaie, '%d/%m/%Y') as datePaie FROM dbs_finance_paiement_recu_autre p WHERE idInstitution = $this->idInstitution $and ORDER BY p.id desc ", $para);

        $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numPaie");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "datePaie");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "payeur");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "description");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; width:150px;'", "value" => $this->lang->line('numpaie'));
        $header[2] = array("property" => "style='text-align:left; width:80px;'", "value" => $this->lang->line('date'));
        $header[3] = array("property" => "style='text-align:left; width:250px;'", "value" => $this->lang->line('payeur'));
        $header[4] = array("property" => "style='text-align:left; width:300px;'", "value" => $this->lang->line('description'));
        $header[5] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montantrecu'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function autre_paiement_recu_view($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select *, date_format(datePaie, "%d/%m/%Y") as datePaie from dbs_finance_paiement_recu_autre where id = ? ', $this->input->post('id'));
        if ($ajax) {
            if ($rs->isAuthorized(5002)) {
                $data['paiement'] = $res[0];
                $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
                $data['rstypepaie'] = new RecordSet("Select id, libelle  from dbs_finance_type_paiement where idInstitution =" . $this->idInstitution);
                $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
                $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/autre_paiement_recu_view', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function autre_paiement_recu_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select *, date_format(datePaie, "%d/%m/%Y") as datePaie from dbs_finance_paiement_recu_autre where id = ? ', $this->input->post('id'));
        if ($ajax) {
            if ($rs->isAuthorized(5002)) {
                $data['paiement'] = $res[0];
                $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by id desc ");
                $data['rstypepaie'] = new RecordSet("Select id, libelle  from dbs_finance_type_paiement where idInstitution =" . $this->idInstitution);
                $data['rsmethodepaie'] = new RecordSet("Select * From dbs_finance_methode_paiement  Order by id");
                $data['rsbank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte, solde  from dbs_finance_compte_bank where idInstitution =" . $this->idInstitution);
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_upd_autre_paiement()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/autre_paiement_recu_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function autre_paiement_recu_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5002)) {
                $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where idInstitution =  $this->idInstitution Order by status, id desc ");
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
            $res = $rs->sql('Select * from dbs_finance_paiement_recu_autre where id = ? ', $apr[$i]);
            $rs->update(array('isConfirmed' => 1), array('id' => $apr[$i]), 'dbs_finance_paiement_recu_autre');
            if ($res[0]->idComptebank > 0) {
                $data = array(
                    'idComptebank' => $res[0]->idComptebank,
                    'reference' => $res[0]->reference,
                    'libelle' => 'Autre paiement recu N°: ' . $res[0]->numPaie,
                    'montantDebit' => $res[0]->montant
                );
                $rs->insert($data, 'dbs_finance_transaction_bank');
                $rs->query('Update dbs_finance_compte_bank set solde = solde + ? where id = ? ', array($res[0]->montant, $res[0]->idComptebank));
            }
            $this->load->model('journal_model');
            $this->journal_model->paiement_recu_auto_gen($apr[$i]);
        }
        print json_encode(array("status" => "success"));
    }

    public function autre_paiement_recu_save() {
        $rs = new RecordSet();
        $this->load->library('general');
        $montant = $rs->toNumeric($this->input->post('montant'));
        $data = array(
            'numPaie' => $rs->auto_gen_serial_number('prefixeNumautrepaierecu', 'numAutrepaierecu'),
            'idAnnee' => $this->input->post('annee'),
            'idType' => $this->input->post('idType'),
            'payeur' => $this->input->post('payeur'),
            'description' => $this->input->post('description'),
            'idMethode' => $this->input->post('methodepaie'),
            'idComptebank' => $this->input->post('compte'),
            'datePaie' => $rs->toDate($this->input->post('date')),
            'reference' => $this->input->post('reference'),
            'montant' => $montant,
            'createdBy' => $this->session->userdata('idUser'),
            'idInstitution' => $this->idInstitution
        );
        $res = $rs->insert($data, 'dbs_finance_paiement_recu_autre');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function autre_paiement_recu_update() {
        $rs = new RecordSet();
        $this->load->library('general');
        $montant = $rs->toNumeric($this->input->post('montant'));
        $data = array(
            'idAnnee' => $this->input->post('annee'),
            'idType' => $this->input->post('idType'),
            'payeur' => $this->input->post('payeur'),
            'description' => $this->input->post('description'),
            'idMethode' => $this->input->post('methodepaie'),
            'idComptebank' => $this->input->post('compte'),
            'datePaie' => $rs->toDate($this->input->post('date')),
            'reference' => $this->input->post('reference'),
            'montant' => $montant,
            'createdBy' => $this->session->userdata('idUser'),
        );
        $res = $rs->update($data, array('id' => $this->input->post('id')), 'dbs_finance_paiement_recu_autre');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function autre_paiement_recu_delete() {
        $rs = new RecordSet();
        $res = $rs->delete(array('id' => $this->input->post('id')), 'dbs_finance_paiement_recu_autre');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function autre_paiement_recu_recu() {
        $rs = new RecordSet();
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->load->library('koriss_report');
        $res = $rs->sql("SELECT p.*, m.libelle as methode, CONCAT(nom, ' ', prenom) as user, a.description as annee 
                        FROM (dbs_finance_paiement_recu_autre p, dbs_sys_user u, dbs_rh_personnel e, dbs_annee_scholaire a) 
                                left outer join dbs_finance_methode_paiement m on m.id = p.idMethode WHERE a.id = p.idAnnee and e.id=u.idPersonnel and u.id=p.createdBy and p.id = ? ", $this->input->post('paiement'));
        $montant = num_to_word($res[0]->montant, $this->lang->line("dictionary")) . ' (' . gl_format_number($res[0]->montant) . ')';
        $content = '
                <div style="width:100%;margin-top:20px; margin-bottom:5px; ">
                   <div style="float:left; width:50%;"><b>N°' . $res[0]->numPaie . '</b></div>
                   <div style="float:right; width:50%; text-align:right;"><b>Année universitaire:</b> ' . $res[0]->annee . '</div>
                </div>
                <div style="width:100%; border-top:5px double #7F7F7F;">
                    <div style="width:100%;">
                         <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px;"><b>' . $this->lang->line('recude') . ' : </b><div style="margin-left:70px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->payeur . '</div></div>
                         <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px;"><b>' . $this->lang->line('autirede') . ' : </b><div style="margin-top:-20px; margin-left:85px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->description . '</div></div>
                             <div style="float:left;height:10px; width:48%;" ><b>' . $this->lang->line('methodepaie') . ': </b> <div style="margin-left:135px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $res[0]->methode . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:50%"><b>' . $this->lang->line('reference') . ': </b> <div style="margin-left:80px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $res[0]->reference . '</div></div>
                        <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px;"><b>' . $this->lang->line('lasommede') . ' : </b><div style="margin-top:-20px; margin-left:105px; height:0px; width:100%; border-bottom:1px dotted #000;" >.' . $montant . '</div></div>
                    </div>
                    <div style = " width:95%; margin-top:25px; text-align:right; margin-bottom:10px;">
                         <div style="float:right; width:50% text-align:left;"> 
                            <div><b><u>Le caissier(e)</b></u></div>
                            <div style="margin-top:60px;">' . $res[0]->user . '</div>
                         </div>
                         <div style="float:left; widht:50%; text-align:left;"><b><u>Le remettant</b></u></div>
                    </div>
                </div>
              ';

        $title = $this->koriss_report->get_rpt_title($this->lang->line("recupaienum"));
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
                "updatedBy" => $this->session->userdata('idUser')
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

    public function engagement_paiement($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');

        $data["dataset"] = FALSE;
        $data['filiere'] = $this->input->post("filiere");
        $data['niveau'] = $this->input->post("niveau");
        $data['specialite'] = $this->input->post("specialite");

        if ($this->input->post("annee") > 0) {
            $data['annee'] = $this->input->post("annee");
        } else {
            $currentYear = $this->general->get_scholar_year();
            if ($currentYear) {
                $data["annee"] = $currentYear[0]->id;
            } else {
                $data["annee"] = 0;
            }
        }

        $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where  idInstitution =  $this->idInstitution Order by id desc ");
        $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
        $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
        $data["rsspecialite"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle From dbs_filiere_specialite Where isDeleted = 0 and idFiliere = ? and idNiveau = ? ", array($this->input->post("filiere"), $this->input->post("niveau")));

        $data['displaymode'] = 'tabulaire';
        if ($ajax) {
            if ($rs->isAuthorized(5004)) {
                $this->load->helper('functions_helper');
                if ($this->input->post("displaymode") == 'pdf') {

                    $this->load->library('koriss_report');
                    $data['displaymode'] = 'pdf';

                    $and = ' and e.idAnnee = ? ';
                    $para = array($this->input->post("annee"));

                    if ($this->input->post("filiere") > 0) {
                        $and .= ' and e.idFiliere = ?';
                        $para[] = $this->input->post("filiere");
                    }
                    if ($this->input->post("niveau") > 0) {
                        $and .= ' and e.idNiveau = ?';
                        $para[] = $this->input->post("niveau");
                    }
                    if ($this->input->post("specialite") > 0) {
                        $and .= ' and e.idSpecialite = ?';
                        $para[] = $this->input->post("specialite");
                    }

                    $res = $rs->sql("Select  e.*, concat(matricule, ' | ', nom, ' ', prenom) as etudiant, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, date_format(dateFin, '%d/%m/%Y') as dateFin, solde "
                            . "From (dbs_etudiant et, dbs_inscription ins, dbs_finance_engagement e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite "
                            . "Where et.id=ins.idEtudiant and ins.idFiliere=f.id and ins.idNiveau=n.id and e.idEtudiant=et.id and e.idFiliere=f.id and e.idNiveau=n.id and e.idAnnee=ins.idAnnee $and order by id desc", $para);
                    $amounttotal = 0;

                    if ($res) {
                        foreach ($res as $row) {
                            $amounttotal += $row->solde;
                            $row->solde = gl_format_number($row->solde);
                        }
                    }
                    $note = '<div style="width:100%;">
                                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                                </div>';

                    $amounttotal = gl_format_number($amounttotal);
                    $div = '<div style="width:50%; float:right; margin-top:10px;">
                                            <table style="width:100%;">
                                                 <tr>
                                                     <td class="ar">' . $this->lang->line('total') . '</td>
                                                     <td class="ar">' . $amounttotal . '</td>
                                                 </tr>
                                            </table>
                                        </div>
                                     ';

                    $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "numEngagement");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "dateFin");
                    $fields[4] = array("property" => "style='text-align:right;'", "value" => "solde");

                    $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;width:140px; '", "value" => $this->lang->line('numengagement'));
                    $header[2] = array("property" => "style='text-align:left;width:300px;'", "value" => $this->lang->line('etudiant'));
                    $header[3] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('datefinengagement'));
                    $header[4] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('resteapayer'));

                    $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('listeengagement'));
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
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/engagement_paiement', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function engagement_paiement_excel() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $data['displaymode'] = 'pdf';

        $and = ' and e.idAnnee = ? ';
        $para = array($this->input->get("annee"));

        if ($this->input->get("filiere") > 0) {
            $and .= ' and e.idFiliere = ?';
            $para[] = $this->input->get("filiere");
        }
        if ($this->input->get("niveau") > 0) {
            $and .= ' and e.idNiveau = ?';
            $para[] = $this->input->get("niveau");
        }
        if ($this->input->get("specialite") > 0) {
            $and .= ' and e.idSpecialite = ?';
            $para[] = $this->input->get("specialite");
        }

        $res = $rs->sql("Select  e.*, concat(matricule, ' | ', nom, ' ', prenom) as etudiant, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, date_format(dateFin, '%d/%m/%Y') as dateFin, solde "
                . "From (dbs_etudiant et, dbs_inscription ins, dbs_finance_engagement e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite "
                . "Where et.id=ins.idEtudiant and ins.idFiliere=f.id and ins.idNiveau=n.id and e.idEtudiant=et.id and e.idFiliere=f.id and e.idNiveau=n.id and e.idAnnee=ins.idAnnee $and order by id desc", $para);
        $amounttotal = 0;

        if ($res) {
            foreach ($res as $row) {
                $amounttotal += $row->solde;
                $row->solde = gl_format_number($row->solde);
            }
        }

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "numEngagement");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "etudiant");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "dateFin");
        $fields[4] = array("property" => "style='text-align:right;'", "value" => "solde");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;width:140px; '", "value" => $this->lang->line('numengagement'));
        $header[2] = array("property" => "style='text-align:left;width:300px;'", "value" => $this->lang->line('etudiant'));
        $header[3] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('datefinengagement'));
        $header[4] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('resteapayer'));

        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function engagement_etudiant_delete() {
        $rs = new RecordSet();
        $res = $rs->delete(array('id' => $this->input->post("id")), 'dbs_finance_engagement');
        $rs->delete(array('idEngagement' => $this->input->post("id")), 'dbs_finance_engagement_details');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function engagement_paiement_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(5004)) {
            $data["rsAnnee"] = new RecordSet("Select id, status, datedebut, datefin,  description From dbs_annee_scholaire  Where status = 1 and idInstitution =  $this->idInstitution Order by id desc ");
            $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ? Order by description", $this->idInstitution);
            $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ?  ", $this->idInstitution);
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
        $rs = new RecordSet();
        $res = $rs->sql("Select  e.*, concat(matricule, ' | ', nom, ' ', prenom) as etudiant, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ', s.code))) as classe, date_format(dateEngagement, '%d/%m/%Y') as dateEngagement, date_format(dateFin, '%d/%m/%Y') as dateFin, solde "
                . "From (dbs_etudiant et, dbs_inscription ins, dbs_finance_engagement e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =ins.idSpecialite "
                . "Where et.id=ins.idEtudiant and ins.idFiliere=f.id and ins.idNiveau=n.id and e.idEtudiant=et.id and e.idFiliere=f.id and e.idNiveau=n.id and e.idAnnee=ins.idAnnee and e.id = ? ", $this->input->post("id"));
        if ($ajax) {
            $data['engagement'] = $res[0];
            $data['details'] = $rs->sql('Select *, date_format(echeance,"%d/%m/%Y") as echeance from dbs_finance_engagement_details where idEngagement = ? ', $res[0]->id);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/trans/engagement_paiement_edit', $data, TRUE)));
        }
    }

    public function engagement_save() {
        $rs = new RecordSet();
        $libelle = $this->input->post("libelle");
        $echeance = $this->input->post("echeance");
        $mnt_tranche = $this->input->post("montant");
        $data = array(
            "numEngagement" => $rs->auto_gen_serial_number('prefixeNumengagement', 'numEngagement'),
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
            "createdBy" => $this->session->userdata('idUser'),
            "dateEngagement" => DATE('Y-m-d'),
            'idInstitution' => $this->session->userdata('idInstitution')
        );
        if ($this->input->post("specialite") > 0) {
            $data['idSpecialite'] = $this->input->post("specialite");
        }
        $idEngagement = $rs->insert($data, "dbs_finance_engagement");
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
            "dateFin" => $rs->toDate($this->input->post("datefinengagement")),
            "remarque" => $this->input->post("remarque"),
            "mntNet" => $rs->toNumeric($this->input->post("mnt_net")),
            "createdBy" => $this->session->userdata('idUser'),
            "dateEngagement" => date('Y-m-d')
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
        $res = $rs->sql('Select e.*, concat(et.nom, " ", et.prenom) as nompren, concat(n.description, " en ",f.description,if(s.libelle is null,"",concat(" option  ",s.libelle))) as classe, date_format(dateFin,"%d/%m/%Y") as dateFin, date_format(e.dateEngagement,"%d/%m/%Y") as dateEngagement, engagementpriepar '
                . 'from (dbs_finance_engagement e, dbs_filiere f, dbs_niveau n, dbs_etudiant et) left outer join dbs_filiere_specialite s on s.id =e.idSpecialite   '
                . 'where e.idNiveau=n.id and e.idFiliere=f.id and e.idEtudiant=et.id and e.id = ?', $this->input->post("id"));
        $content = '-';
        if ($res) {
            $content = '';
            $detail = $rs->sql('Select *, date_format(echeance,"%d/%m/%Y") as echeance from dbs_finance_engagement_details where idEngagement = ? ', $res[0]->id);
            $tableau = '<table class="table"><thead><tr><th colspan="3">Tableau des echéances</th></tr><tr><th class="al" style="width:300px;">' . $this->lang->line('libelle') . '</th><th class="al">' . $this->lang->line('echeance') . '</th><th class="ar">' . $this->lang->line('montant') . '</th></tr></thead><tbody>';
            if ($detail) {
                foreach ($detail as $row) {
                    $tableau .= '<tr><td class="al">' . $row->libelle . '</td><td class="al">' . $row->echeance . '</td><td class="ar">' . $row->montant . '</td></tr>';
                }
            }

            $etablissement_location = $this->config->item("etablissement_location");

            $tableau .= '</tbody></table>';
            if (is_null($res[0]->engagementpriepar)) {
                $content = "<div style='padding:30px;'> 
                    <div style='border:5px double #000; padding:10px; font-size:30px; text-align:center; margin-bottom:10px;'><b>ENGAGEMENT N° </b>" . $res[0]->numEngagement . "</div>
                     <div style='font-size:20px; line-height:1.7;'>
                        <p style='text-align:justify;'> 
                           Je sousigné, <b>" . $res[0]->nompren . "</b>, étudiant en classe de <b>" . $res[0]->classe . "</b>, m'engage à payer la totalité de mes frais de scolarité
                           au plustard le <b>" . $res[0]->dateFin . "</b> selon le tableau des écheance ci-dessous.
                        </p>
                        $tableau
                        <p style='text-align:justify;'>En foi de quoi, le présent engagement délivré peut servir et valoir ce que de droit. </p>
                        <p style='text-align:right; margin-top:20px;'>
                            $etablissement_location le, " . $res[0]->dateEngagement . "
                            <br/>
                            <br/>
                            <b>L'intéressé</b>
                            <br/>
                            <br/>
                        </p>
                     </div>
                     </div>
                    ";
            } else {
                $content = "<div style='padding:30px;'> 
                    <div style='border:5px double #000; padding:10px; font-size:30px; text-align:center; margin-bottom:10px;'><b>ENGAGEMENT N° </b>" . $res[0]->numEngagement . "</div>
                     <div style='font-size:20px; line-height:1.7;'>
                        <p style='text-align:justify;'> 
                           Je sousigné, <b>" . $res[0]->engagementpriepar . "</b>,   m'engage à payer la totalité des frais de scolarité
                           de  <b>" . $res[0]->nompren . "</b> incrit dans votre etablissement en classe de <b>" . $res[0]->classe . "</b> au plustard le <b>" . $res[0]->dateFin . "</b> selon le tableau des écheance ci-dessous.
                        </p>
                        $tableau
                        <p style='text-align:justify;'>En foi de quoi, le présent engagement délivré peut servir et valoir ce que de droit. </p>
                        <p style='text-align:right; margin-top:20px;'>
                            $etablissement_location le, " . $res[0]->dateEngagement . "
                            <br/>
                            <br/>
                            <b>L'intéressé</b>
                           <br/>
                           <br/>
                        </p>
                     </div>
                     </div>
                    ";
            }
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
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);
                $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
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
        $specialite = $this->input->post("specialite");
        $para = array($filiere, $niveau, $specialite, $annee);

        $res = $rs->sql("SELECT date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, matricule, CONCAT(nom,' ', prenom) AS etudiant, mntreporter_annee_precedent, totalCharge, totalRemise, netapayer, totalVersement,solde
                                                        FROM dbs_etudiant e, dbs_inscription ins
                                                        WHERE e.isDeleted = 0 and ins.idEtudiant = e.id and ins.idFiliere = ? and ins.idNiveau = ? and ins.idSpecialite = ? and ins.idAnnee =  ?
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
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:100%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($this->input->post('specialite') > 0 ? '<b> Option</b> ' . $this->input->post('specialite_txt') : '') . '</div>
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

    public function bilan_recouvrema_detaillee_excel() {
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $annee = $this->input->get("annee");
        $filiere = $this->input->get("filiere");
        $niveau = $this->input->get("niveau");
        $specialite = $this->input->get("specialite");

        $para = array($filiere, $niveau, $annee);
        $and = '';
        if ($specialite > 0) {
            $para[] = $specialite;
            $and .= ' and ins.idSpecialite = ? ';
        }
        $res = $rs->sql("SELECT date_format(dateInscrit, '%d/%m/%Y') as dateInscrit, matricule, CONCAT(nom,' ', prenom) AS etudiant, mntreporter_annee_precedent, totalCharge, totalRemise, netapayer, totalVersement,solde
                                                        FROM dbs_etudiant e, dbs_inscription ins
                                                        WHERE e.isDeleted = 0 and ins.idEtudiant = e.id and ins.idFiliere = ? and ins.idNiveau = ? and  ins.idAnnee =  ? " . $and . "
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

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function bilan_recouvrema_syntetique($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5022)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY id desc ";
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
        $idInstitution = $this->session->userdata('idInstitution');
        $this->load->library('koriss_report');
        $this->load->helper('functions_helper');

        $annee = $this->input->post("annee");

        $note = '<div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>';

        $res = $rs->sql('Select CONCAT(f.description, " | ",n.description) as filiere, sum(mntreporter_annee_precedent) as arriere, sum(totalRemise) as tsub, sum(totalCharge) as tcharge, sum(netapayer) as tnet, sum(totalVersement) as tversement, '
                . 'sum(solde) as treste, count(*) as effectif, a.description as annee from dbs_inscription i, dbs_filiere f, dbs_niveau n, dbs_annee_scholaire a '
                . 'where a.id=i.idAnnee and f.id=i.idFiliere and n.id=i.idNiveau Group by i.idFiliere, i.idNiveau, i.idAnnee having i.idAnnee = ? or i.idAnnee = ?  Order by f.code,n.description, a.description', array($annee, $annee - 1));

        $this->load->library('koriss_report');
        $table = '<table><thead><tr><th class="ac">#</th><th class="al">' . $this->lang->line("designation") . '</th><th class="ac">' . $this->lang->line("effectif") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("arriere") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("subrem") . '</th>'
                . '<th style="width:120px;" class="ar">' . $this->lang->line("charge") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("netapayer") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("versement") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("solde") . '</th>'
                . '</tr></thead><tbody>';
        $filiere = '';
        $i = 1;
        $firsttime = TRUE;
        $total = array();

        if ($res) {
            foreach ($res as $row) {
                if ($filiere !== $row->filiere) {
                    $table .= '<tr><td class="ac">' . ($i++) . '</td><td class="al" colspan="8"><b>' . $row->filiere . '</b></td></tr>';
                    $filiere = $row->filiere;
                }
                $table .= '<tr><td class="ar" colspan="2">' . $row->annee . '</td><td class="ac">' . $row->effectif . '</td><td class="ar">' . $row->arriere . '</td><td class="ar">' . gl_format_number($row->tsub) . '</td><td class="ar">' . gl_format_number($row->tcharge) . '</td>'
                        . '<td class="ar">' . gl_format_number($row->tnet) . '</td><td class="ar">' . gl_format_number($row->tversement) . '</td><td class="ar">' . gl_format_number($row->treste) . '</td></tr>';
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
            $table .= '<tr><td class="ar" colspan="2"></td></tr><tr><td class="al" colspan="8"><b>' . $this->lang->line("ttfiliereconf") . '</b></td></td></tr>';
            $table .= '<tr><td class="ar" colspan="2">' . $key[0] . '</td><td class="ac">' . $total[$key[0]]['effectif'] . '</td><td class="ar">' . $total[$key[0]]['arriere'] . '</td><td class="ar">' . gl_format_number($total[$key[0]]['tsub']) . '</td><td class="ar">' . gl_format_number($total[$key[0]]['tcharge']) . '</td>'
                    . '<td class="ar">' . gl_format_number($total[$key[0]]['tnet']) . '</td><td class="ar">' . gl_format_number($total[$key[0]]['tversement']) . '</td><td class="ar">' . gl_format_number($total[$key[0]]['treste']) . '</td></tr>';
            if (isset($key[1])) {
                $table .= '<tr><td class="ar" colspan="2">' . $key[1] . '</td><td class="ac">' . $total[$key[1]]['effectif'] . '</td><td class="ar">' . gl_format_number($total[$key[1]]['arriere']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['tsub']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['tcharge']) . '</td>'
                        . '<td class="ar">' . gl_format_number($total[$key[1]]['tnet']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['tversement']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['treste']) . '</td></tr>';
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

    public function bilan_recouvrema_syntetique_excel() {
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $this->load->library('koriss_report');
        $this->load->helper('functions_helper');

        $annee = $this->input->get("annee");

        $res = $rs->sql('Select CONCAT(f.description, " | ",n.description) as filiere, sum(mntreporter_annee_precedent) as arriere, sum(totalRemise) as tsub, sum(totalCharge) as tcharge, sum(netapayer) as tnet, sum(totalVersement) as tversement, '
                . 'sum(solde) as treste, count(*) as effectif, a.description as annee from dbs_inscription i, dbs_filiere f, dbs_niveau n, dbs_annee_scholaire a '
                . 'where a.id=i.idAnnee and f.id=i.idFiliere and n.id=i.idNiveau Group by i.idFiliere, i.idNiveau, i.idAnnee having i.idAnnee = ? or i.idAnnee = ?  Order by f.code,n.description, a.description', array($annee, $annee - 1));

        $this->load->library('koriss_report');
        $table = '<table><thead><tr><th class="ac">#</th><th class="al">' . $this->lang->line("designation") . '</th><th class="ac">' . $this->lang->line("effectif") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("arriere") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("subrem") . '</th>'
                . '<th style="width:120px;" class="ar">' . $this->lang->line("charge") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("netapayer") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("versement") . '</th><th style="width:120px;" class="ar">' . $this->lang->line("solde") . '</th>'
                . '</tr></thead><tbody>';
        $filiere = '';
        $i = 1;
        $firsttime = TRUE;
        $total = array();

        if ($res) {
            foreach ($res as $row) {
                if ($filiere !== $row->filiere) {
                    $table .= '<tr><td class="ac">' . ($i++) . '</td><td class="al" colspan="8"><b>' . $row->filiere . '</b></td></tr>';
                    $filiere = $row->filiere;
                }
                $table .= '<tr><td class="ar" colspan="2">' . $row->annee . '</td><td class="ac">' . $row->effectif . '</td><td class="ar">' . $row->arriere . '</td><td class="ar">' . gl_format_number($row->tsub) . '</td><td class="ar">' . gl_format_number($row->tcharge) . '</td>'
                        . '<td class="ar">' . gl_format_number($row->tnet) . '</td><td class="ar">' . gl_format_number($row->tversement) . '</td><td class="ar">' . gl_format_number($row->treste) . '</td></tr>';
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
            $table .= '<tr><td class="ar" colspan="2"></td></tr><tr><td class="al" colspan="8"><b>' . $this->lang->line("ttfiliereconf") . '</b></td></td></tr>';
            $table .= '<tr><td class="ar" colspan="2">' . $key[0] . '</td><td class="ac">' . $total[$key[0]]['effectif'] . '</td><td class="ar">' . $total[$key[0]]['arriere'] . '</td><td class="ar">' . gl_format_number($total[$key[0]]['tsub']) . '</td><td class="ar">' . gl_format_number($total[$key[0]]['tcharge']) . '</td>'
                    . '<td class="ar">' . gl_format_number($total[$key[0]]['tnet']) . '</td><td class="ar">' . gl_format_number($total[$key[0]]['tversement']) . '</td><td class="ar">' . gl_format_number($total[$key[0]]['treste']) . '</td></tr>';
            if (isset($key[1])) {
                $table .= '<tr><td class="ar" colspan="2">' . $key[1] . '</td><td class="ac">' . $total[$key[1]]['effectif'] . '</td><td class="ar">' . gl_format_number($total[$key[1]]['arriere']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['tsub']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['tcharge']) . '</td>'
                        . '<td class="ar">' . gl_format_number($total[$key[1]]['tnet']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['tversement']) . '</td><td class="ar">' . gl_format_number($total[$key[1]]['treste']) . '</td></tr>';
            }
        }

        $table .= '<tbody></table>';

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function etudiant_a_jrs($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5015)) {
                $sql = "Select id,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);
                $data["rstranche"] = new RecordSet("Select id, libelle, date_format(dateDebut, '%d/%m/%Y') as dateDebut, date_format(dateFin, '%d/%m/%Y') as dateFin  from dbs_frais_periode_tranche");
                $data["rsniveau"] = new RecordSet("Select id,  concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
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
        $tranche = $this->input->post("tranche");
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

        if ($tranche > 0) {
            $para [] = $tranche;
            $and .= ' and totalVersement >= ifnull((select ct.montantCumul from dbs_frais_classe_tranche ct, dbs_frais_classe cf where cf.id = ct.idFraisclasse and cf.idFiliere = i.idFiliere and cf.idNiveau = i.idNiveau and cf.idType = i.idTypeinscription and ct.idTranche = ?), '
                    . 'ifnull((select cc.montant from dbs_frais_classe cc where cc.idFiliere = i.idFiliere and cc.idNiveau = i.idNiveau and cc.idType = i.idTypeinscription),0)) ';
        } else {
            if ($soldeinf == '' && $soldesup == '') {
                $and .= ' and solde  <= 0 ';
            }
        }

        $res = $rs->sql("SELECT distinct matricule, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, e.tel, netapayer, totalVersement, solde, if(en.id is null, 'Non','Oui') as engagement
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
                $row->netapayer = gl_format_number($row->netapayer);
                $row->totalVersement = gl_format_number($row->totalVersement);
            }
        }
        $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';
        $top_div = '<div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                    <div style="float:left;height:15px; margin-top:0px; width:53%;" ><b>' . $this->lang->line('filiere') . ' : </b> ' . $this->input->post('filiere_txt') . '</div>
                                    <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('anneescholaire') . ' : </b> ' . $this->input->post('annee_txt') . '</div>
                                    <div style="float:left;height:15px; margin-top:15px; width:100%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($this->input->post('specialite') > 0 ? '<b> Option</b> ' . $this->input->post('specialite_txt') : '') . '</div>
                            </div>';
        $div = '<div style="width:50%; float:right; margin-top:10px;">
                    <table style="width:100%;">
                         <tr>
                             <td class="ar"><b>' . $this->lang->line('montanttotal') . '</b></td>
                             <td class="ar">' . gl_format_number($total) . '</td>
                         </tr>
                    </table>
                </div>';

        $fields[0] = array("property" => "style='text-align:center; '", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[3] = array("property" => "style='text-align:right;'", "value" => "netapayer");
        $fields[4] = array("property" => "style='text-align:right;'", "value" => "totalVersement");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "solde");
        $fields[6] = array("property" => "style='text-align:center;'", "value" => "engagement");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;width:350px;'", "value" => $this->lang->line('etudiant'));
        $header[2] = array("property" => "style='text-align:left;width:130px;'", "value" => $this->lang->line('tel'));
        $header[3] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('netapayer'));
        $header[4] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('totalversementrecu'));
        $header[5] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('solde'));
        $header[6] = array("property" => "style='text-align:center;width:50px;'", "value" => 'Enga.');

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('etudnonajour'));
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
    }

    public function etudiant_a_jrs_search_excel() {
        $rs = new RecordSet();
        $tranche = $this->input->get("tranche");
        $filiere = $this->input->get("filiere");
        $annee = $this->input->get("annee");
        $annee_txt = $this->input->get("annee_txt");
        $niveau = $this->input->get("niveau");
        $soldesup = $this->input->get("soldesup");
        $soldeinf = $this->input->get("soldeinf");
        $filiere_txt = $this->input->get("filiere_txt");
        $niveau_txt = $this->input->get("niveau_txt");
        $specialite = $this->input->get("specialite");
        $specialite_txt = $this->input->get("specialite_txt");
        $and = '';
        $para = array($filiere, $annee, $niveau);

        if ($specialite > 0) {
            $and .= ' and i.idSpecialite > ? ';
            $para[] = $specialite;
        }
        if ($tranche > 0) {
            $para [] = $tranche;
            $and .= ' and totalVersement >= ifnull((select ct.montant from dbs_frais_classe_tranche ct, dbs_frais_classe cf where cf.id = ct.idFraisclasse and cf.idFiliere = i.idFiliere and cf.idNiveau = i.idNiveau and cf.idType = i.idTypeinscription and ct.idTranche = ?), '
                    . 'ifnull((select cc.montant from dbs_frais_classe cc where cc.idFiliere = i.idFiliere and cc.idNiveau = i.idNiveau and cc.idType = i.idTypeinscription),0)) ';
        } else {
            if ($soldeinf == '' && $soldesup == '') {
                $and .= ' and solde  <= 0 ';
            }
        }

        $res = $rs->sql("SELECT distinct matricule, nomTuteur, contactTuteur, e.id, CONCAT(nom,' ', prenom) AS nompren, email as email, e.tel, netapayer, totalVersement, solde, if(en.id is null, 'Non','Oui') as engagement
                         From (dbs_etudiant e, dbs_inscription i) left outer join dbs_finance_engagement en on en.idEtudiant=i.idEtudiant and en.idFiliere =i.idFiliere and en.idAnnee=i.idAnnee 
                         where i.idEtudiant = e.id and i.idFiliere = ? and i.idAnnee = ? and i.idNiveau = ?
                        " . $and . " order by solde, nom, prenom", $para);
        $this->load->library('koriss_report');

        $this->load->library('koriss_report');

        $fields[0] = array("property" => "style='text-align:center; '", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left;'", "value" => "nompren");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "tel");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "nomTuteur");
        $fields[4] = array("property" => "style='text-align:left;'", "value" => "contactTuteur");
        $fields[5] = array("property" => "style='text-align:right;'", "value" => "netapayer");
        $fields[6] = array("property" => "style='text-align:right;'", "value" => "totalVersement");
        $fields[7] = array("property" => "style='text-align:right;'", "value" => "solde");
        $fields[8] = array("property" => "style='text-align:center;'", "value" => "engagement");

        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left;width:350px;'", "value" => $this->lang->line('etudiant'));
        $header[2] = array("property" => "style='text-align:left;width:130px;'", "value" => 'Contact etudiant');
        $header[3] = array("property" => "style='text-align:left;width:130px;'", "value" => 'Tuteur');
        $header[4] = array("property" => "style='text-align:left;width:130px;'", "value" => 'Contact Tuteur');
        $header[5] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('netapayer'));
        $header[6] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('totalversementrecu'));
        $header[7] = array("property" => "style='text-align:right;width:120px;'", "value" => $this->lang->line('solde'));
        $header[8] = array("property" => "style='text-align:center;width:50px;'", "value" => 'Enga.');
        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function historique_charge_supprimer($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5025)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ', description) as description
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
        if ($this->input->post('specialite') > 0) {
            $para[] = $this->input->post('specialite');
            $and .= ' and c.idSpecialite= ?';
        }
        $res = $rs->sql('Select numCharge, t.libelle as charge, e.matricule, concat(e.nom, " ", e.prenom) as etudiant, concat(p.nom," ",p.prenom) as user, concat(f.code) as filiere, date_format(updatedOn, "%d/%m/%Y") as dateSuppression, montant '
                . 'from  dbs_finance_etudiant_charge_type t, dbs_finance_etudiant_charge c, dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_sys_user u, dbs_rh_personnel p '
                . 'where p.id=u.idPersonnel and t.id=c.idType and c.idEtudiant=e.id and c.idFiliere=f.id and c.idNiveau=n.id and c.updatedBy=u.id and c.isDeleted=1  and c.idAnnee=? ' . $and . ' order by updatedOn desc ', $para);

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
                                    <div style="float:left;height:15px; margin-top:15px; width:100%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($this->input->post('specialite') > 0 ? '<b> Option</b> ' . $this->input->post('specialite_txt') : '') . '</div>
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
        $this->koriss_report->addContent($top_div . $note);
        $this->koriss_report->addContent($table . $div);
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
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ',description) as description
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
            $and .= ' and r.idFiliere= ?';
        }
        if ($this->input->post('niveau') > 0) {
            $para[] = $this->input->post('niveau');
            $and .= ' and r.idNiveau= ?';
        }
        if ($this->input->post('specialite') > 0) {
            $para[] = $this->input->post('specialite');
            $and .= ' and r.idSpecialite= ?';
        }
        $res = $rs->sql('Select numRemise, r.description as remise, e.matricule, concat(e.nom, " ", e.prenom) as etudiant, concat(p.nom, " ", p.prenom) as user, concat(f.code) as filiere, date_format(updatedOn, "%d/%m/%Y") as dateSuppression, montant '
                . 'from dbs_finance_etudiant_remise r, dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_sys_user u, dbs_rh_personnel p '
                . 'where p.id=u.idPersonnel and r.idEtudiant=e.id and r.idFiliere=f.id and r.idNiveau=n.id and r.updatedBy=u.id and r.isDeleted=1  and r.idAnnee=? ' . $and . ' order by updatedOn desc ', $para);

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
                                    <div style="float:left;height:15px; margin-top:15px; width:100%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($this->input->post('specialite') > 0 ? '<b> Option</b> ' . $this->input->post('specialite_txt') : '') . '</div>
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
        $this->koriss_report->addContent($top_div . $note);
        $this->koriss_report->addContent($table . $div);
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
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, concat(code,': ',description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code,': ',description) as description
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
            $and .= ' and v.idFiliere= ?';
        }
        if ($this->input->post('niveau') > 0) {
            $para[] = $this->input->post('niveau');
            $and .= ' and v.idNiveau= ?';
        }
        if ($this->input->post('specialite') > 0) {
            $para[] = $this->input->post('specialite');
            $and .= ' and v.idSpecialite= ?';
        }
        $res = $rs->sql('Select numVersement, e.matricule, concat(e.nom, " ", e.prenom) as etudiant, concat(p.nom, " ", p.prenom) as user, concat(f.code) as filiere, date_format(updatedOn, "%d/%m/%Y") as dateSuppression, montant '
                . 'from dbs_finance_etudiant_versement v, dbs_etudiant e, dbs_filiere f, dbs_niveau n, dbs_sys_user u, dbs_rh_personnel p '
                . 'where p.id = u.idPersonnel and v.idEtudiant=e.id and v.idFiliere=f.id and v.idNiveau=n.id and v.updatedBy=u.id and v.isDeleted=1  and v.idAnnee=? ' . $and . ' order by updatedOn desc ', $para);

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
                                    <div style="float:left;height:15px; margin-top:15px; width:100%;" ><b>' . $this->lang->line('niveau') . ' : </b> ' . $this->input->post('niveau_txt') . ($this->input->post('specialite') > 0 ? '<b> Option</b> ' . $this->input->post('specialite_txt') : '') . '</div>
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
        $this->koriss_report->addContent($top_div . $note);
        $this->koriss_report->addContent($table . $div);
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "rpt" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function certificat_non_redevance($ajax = FALSE) {
        $this->lang->load("gestion_etudiant", $this->session->userdata('language'));
        $rs = new RecordSet();
        $idInstitution = $this->session->userdata('idInstitution');
        $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $idInstitution);
        $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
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
        $idInstitution = $this->session->userdata('idInstitution');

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

    public function cout_enseignement($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5003)) {
                $sql = "Select id, status, dateDebut, datefin,  description "
                        . "From dbs_annee_scholaire "
                        . "Where idInstitution =  $this->idInstitution "
                        . "Order BY id desc ";
                $data["rsAnnee"] = new RecordSet($sql);

                $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description 
                                                        From dbs_niveau
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        ", $this->idInstitution);
                $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description
                                                        From dbs_filiere
                                                        Where isDeleted = 0 And idInstitution = ?
                                                        Order by description", $this->idInstitution);

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/cout_enseignement', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function cout_enseignement_pdf() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $this->load->helper('functions_helper');
        $and = '';
        $para = array();
        $q = $this->input->post('option_vh');
        if ($this->input->post('filiere') > 0) {
            $and .= ' and p.idFiliere = ? ';
            $para[] = $this->input->post('filiere');
        }
        if ($this->input->post('niveau') > 0) {
            $and .= ' and p.idNiveau = ? ';
            $para[] = $this->input->post('niveau');
        }
        if ($this->input->post('specialiate') > 0) {
            $and .= ' and p.idSpecialite = ? ';
            $para[] = $this->input->post('specialiate');
        }
        if ($this->input->post('annee') > 0) {
            $and .= ' and p.idAnnee = ? ';
            $para[] = $this->input->post('annee');
        }

        $note = '<div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>';

        $res = $rs->sql('Select concat(nom, " ",prenom) as prof, ' . $q . ' as vh, p.tauxHoraire, (p.tauxHoraire*' . $q . ') as montant, e.tel,  concat(date_format(dateDebut, "%d/%m/%Y")," - ", date_format(dateFin,"%d/%m/%Y")) as periode,  concat(m.code, ": ",m.description) as matiere, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" <b> Option </b> ",s.libelle))) as titleClasse '
                . 'from (dbs_planning_cours p, dbs_enseignant e, dbs_matiere m, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =p.idSpecialite '
                . 'Where n.id = p.idNiveau and e.id=p.idEnseignant and p.idMatiere=m.id and p.idFiliere = f.id ' . $and . ' order by p.idFiliere, p.idNiveau, p.idSpecialite, m.description ', $para);

        $table = '<table><thead><tr><th style="width:50px;" class="ac">#</th><th style="width:200px;" class="al">' . $this->lang->line("module") . '</th><th style="width:250px;" class="al">' . $this->lang->line("enseignant") . '</th><th style="width:50px;" class="ac">' . $this->lang->line("vh") . '</th>'
                . '<th style="width:100px;" class="ar">' . $this->lang->line("tauxhoraire") . '</th><th style="width:100px;" class="ar">' . $this->lang->line("mnt") . '</th></tr></thead><tbody>';
        $classe = '';
        $i = 1;
        $j = 1;
        $firsttime = TRUE;
        $total = 0;
        $sub_total = 0;
        if ($res) {
            foreach ($res as $row) {
                if ($classe !== $row->classe) {
                    if (!$firsttime) {
                        $table .= '<tr><td class="ar" colspan="5"><b>' . mb_strtoupper($this->lang->line("subtotal") . ' ' . ($j++)) . '</b></td><td  class="ar">' . gl_format_number($sub_total) . '</td></tr>';
                    }
                    $sub_total = 0;
                    $table .= '<tr><td class="al" colspan="6"><b>' . $row->titleClasse . '</b></td></tr>';
                    $classe = $row->classe;

                    $firsttime = FALSE;
                }
                $table .= '<tr><td class="ac">' . ($i++) . '</td><td class="al">' . $row->matiere . '</td><td  class="al">' . $row->prof . '</td><td  class="ac">' . $row->vh . '</td><td  class="ar">' . gl_format_number($row->tauxHoraire) . '</td><td  class="ar">' . gl_format_number($row->montant) . '</td></tr>';
                $sub_total += $row->montant;
                $total += $row->montant;
            }
            $table .= '<tr><td class="ar" colspan="5"><b>' . mb_strtoupper($this->lang->line("subtotal")) . ' ' . ($j++) . '</b></td><td  class="ar">' . gl_format_number($sub_total) . '</td></tr>';
        }

        $table .= '<tr><td colspan="6"></td></tr><tr><td class="ar" colspan="5"><b>' . mb_strtoupper($this->lang->line("grdtotal")) . '</b></td><td  class="ar">' . gl_format_number($total) . '</td></tr><tbody></table>';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('coutens'));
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

    public function cout_enseignement_excel() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $this->load->helper('functions_helper');
        $and = '';
        $para = array();
        $q = $this->input->get('option_vh');
        if ($this->input->get('filiere') > 0) {
            $and .= ' and p.idFiliere = ? ';
            $para[] = $this->input->get('filiere');
        }
        if ($this->input->get('niveau') > 0) {
            $and .= ' and p.idNiveau = ? ';
            $para[] = $this->input->get('niveau');
        }
        if ($this->input->get('specialiate') > 0) {
            $and .= ' and p.idSpecialite = ? ';
            $para[] = $this->input->get('specialiate');
        }
        if ($this->input->get('annee') > 0) {
            $and .= ' and p.idAnnee = ? ';
            $para[] = $this->input->get('annee');
        }

        $res = $rs->sql('Select concat(nom, " ",prenom) as prof, ' . $q . ' as vh, p.tauxHoraire, (p.tauxHoraire*' . $q . ') as montant, e.tel,  concat(date_format(dateDebut, "%d/%m/%Y")," - ", date_format(dateFin,"%d/%m/%Y")) as periode,  concat(m.code, ": ",m.description) as matiere, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" <b> Option </b> ",s.libelle))) as titleClasse '
                . 'from (dbs_planning_cours p, dbs_enseignant e, dbs_matiere m, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =p.idSpecialite '
                . 'Where n.id = p.idNiveau and e.id=p.idEnseignant and p.idMatiere=m.id and p.idFiliere = f.id ' . $and . ' order by p.idFiliere, p.idNiveau, p.idSpecialite, m.description ', $para);

        $table = '<table><thead><tr><th style="width:50px;" class="ac">#</th><th style="width:200px;" class="al">' . $this->lang->line("module") . '</th><th style="width:250px;" class="al">' . $this->lang->line("enseignant") . '</th><th style="width:50px;" class="ac">' . $this->lang->line("vh") . '</th>'
                . '<th style="width:100px;" class="ar">' . $this->lang->line("tauxhoraire") . '</th><th style="width:100px;" class="ar">' . $this->lang->line("mnt") . '</th></tr></thead><tbody>';
        $classe = '';
        $i = 1;
        $j = 1;
        $firsttime = TRUE;
        $total = 0;
        $sub_total = 0;
        if ($res) {
            foreach ($res as $row) {
                if ($classe !== $row->classe) {
                    if (!$firsttime) {
                        $table .= '<tr><td class="ar" colspan="5"><b>' . mb_strtoupper($this->lang->line("subtotal") . ' ' . ($j++)) . '</b></td><td  class="ar">' . gl_format_number($sub_total) . '</td></tr>';
                    }
                    $sub_total = 0;
                    $table .= '<tr><td class="al" colspan="6"><b>' . $row->titleClasse . '</b></td></tr>';
                    $classe = $row->classe;

                    $firsttime = FALSE;
                }
                $table .= '<tr><td class="ac">' . ($i++) . '</td><td class="al">' . $row->matiere . '</td><td  class="al">' . $row->prof . '</td><td  class="ac">' . $row->vh . '</td><td  class="ar">' . gl_format_number($row->tauxHoraire) . '</td><td  class="ar">' . gl_format_number($row->montant) . '</td></tr>';
                $sub_total += $row->montant;
                $total += $row->montant;
            }
            $table .= '<tr><td class="ar" colspan="5"><b>' . mb_strtoupper($this->lang->line("subtotal")) . ' ' . ($j++) . '</b></td><td  class="ar">' . gl_format_number($sub_total) . '</td></tr>';
        }

        $table .= '<tr><td colspan="6"></td></tr><tr><td class="ar" colspan="5"><b>' . mb_strtoupper($this->lang->line("grdtotal")) . '</b></td><td  class="ar">' . gl_format_number($total) . '</td></tr><tbody></table>';
        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

    public function remuneration_impayee($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(5028)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/finance/report/remuneration_impayee', false, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function remuneration_impayee_pdf() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $res = false;
        if ($this->input->post('option') == 'enseignant') {
            $res = $rs->sql('Select id, nompren, matricule, tel, sum(solde) as montant FROM  '
                    . '(Select e.id, concat(e.nom, " ", e.prenom) as nompren, e.matricule, e.tel,  montantNet - montantPayer as solde '
                    . 'from dbs_enseignant e, dbs_planning_cours_decompte d where e.id = d.idEnseignant and montantNet != montantPayer '
                    . 'UNION '
                    . 'Select e.id, concat(e.nom, " ", e.prenom) as nompren, e.matricule, e.tel,  montantNet - montantPayer as solde '
                    . 'From dbs_enseignant e, dbs_enseignant_salaire s Where e.id = s.idEnseignant and montantNet != montantPayer) as t '
                    . 'Group by id');
        } else {
            $res = $rs->sql('Select e.id, concat(e.nom, " ", e.prenom) as nompren, e.matricule, e.tel,  sum(montantNet - montantPayer) as montant '
                    . 'From dbs_rh_personnel e, dbs_rh_personnel_salaire s Where e.id = s.idPersonnel and montantNet != montantPayer '
                    . 'Group by e.id  ');
        }

        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->montant;
                $row->montant = gl_format_number($row->montant);
            }
        }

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
        $fields[4] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center; width: 60px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; width: 120px;'", "value" => $this->lang->line('matricule'));
        $header[2] = array("property" => "style='text-align:left; width: 320px;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left; width: 120px;'", "value" => $this->lang->line('tel'));
        $header[4] = array("property" => "style='text-align:right; width: 100px;'", "value" => $this->lang->line('montant'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('remunerationimpa') . ': ' . $this->input->post('option_txt'));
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
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "?" . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    public function remuneration_impayee_excel() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $res = false;
        if ($this->input->post('option') == 'enseignant') {
            $res = $rs->sql('Select id, nompren, matricule, tel, sum(solde) as montant FROM  '
                    . '(Select e.id, concat(e.nom, " ", e.prenom) as nompren, e.matricule, e.tel,  montantNet - montantPayer as solde '
                    . 'from dbs_enseignant e, dbs_planning_cours_decompte d where e.id = d.idEnseignant and montantNet != montantPayer '
                    . 'UNION '
                    . 'Select e.id, concat(e.nom, " ", e.prenom) as nompren, e.matricule, e.tel,  montantNet - montantPayer as solde '
                    . 'From dbs_enseignant e, dbs_enseignant_salaire s Where e.id = s.idEnseignant and montantNet != montantPayer) as t '
                    . 'Group by id');
        } else {
            $res = $rs->sql('Select e.id, concat(e.nom, " ", e.prenom) as nompren, e.matricule, e.tel,  sum(montantNet - montantPayer) as montant '
                    . 'From dbs_rh_personnel e, dbs_rh_personnel_salaire s Where e.id = s.idPersonnel and montantNet != montantPayer '
                    . 'Group by e.id  ');
        }

        $total = 0;
        $n = 0;
        if ($res) {
            foreach ($res as $row) {
                $n++;
                $total += $row->montant;
                $row->montant = gl_format_number($row->montant);
            }
        }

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
        $fields[4] = array("property" => "style='text-align:right;'", "value" => "montant");

        $header[0] = array("property" => "style='text-align:center; width: 60px;'", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; width: 120px;'", "value" => $this->lang->line('matricule'));
        $header[2] = array("property" => "style='text-align:left; width: 320px;'", "value" => $this->lang->line('nompren'));
        $header[3] = array("property" => "style='text-align:left; width: 120px;'", "value" => $this->lang->line('tel'));
        $header[4] = array("property" => "style='text-align:right; width: 100px;'", "value" => $this->lang->line('montant'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        header('Content-Encoding: UTF-8');
        echo "é\xEF\xBB\xBF"; // UTF-8 BOM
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

}

//end of file