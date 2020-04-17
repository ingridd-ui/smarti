<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboad extends CI_Controller {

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
                redirect(base_url());
            }
        }
    }

    public function index($ajax = FALSE) {
        $rs = new RecordSet();          
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->lang->load("dashboad", $this->session->userdata('language'));
        $this->load->helper('functions');
        $data["rsAnnee"] = new RecordSet("Select id, datedebut, datefin,  description "
                . "From dbs_annee_scholaire "
                . "Where idInstitution =  $idInstitution "
                . "Order by status, datedebut");
        
        $annee = $this->input->post('annee');
        $date_debut = date('Y-01-01');
        $date_fin = date('Y-12-31');
        $data["currentYear"] = " ... ";

        $data['annee'] = $annee;

        $annee_1 = 0;
        $date_debut_1 = (date('Y') - 1) . '01-01';
        $date_fin_1 = (date('Y') - 1) . '12-31';
        $data["currentYear_1"] = " ... ";
        
        if ($annee > 0) {
            $res = $rs->sql('Select * from dbs_annee_scholaire where id = ?', $annee);
            if ($res) {
                $date_debut = $res[0]->datedebut;
                $date_fin = $res[0]->datefin;
                $data["currentYear"] = $res[0]->description;
            }
        } else {
            $this->load->library('general');
            $currentYear = $this->general->get_scholar_year();
            $annee = 0;
            if ($currentYear) {
                $annee = $currentYear[0]->id;
                $date_debut = $currentYear[0]->datedebut;
                $date_fin = $currentYear[0]->datefin;
                $data["currentYear"] = $currentYear[0]->description;
                $data['annee'] = $annee;
            }
        }
        
        $res = $rs->sql('Select * from dbs_annee_scholaire where id < ? order by  id desc', $annee);
        if ($res) {
            if ($res) {
                $annee_1 = $res[0]->id;
                $date_debut_1 = $res[0]->datedebut;
                $date_fin_1 = $res[0]->datefin;
                $data["currentYear_1"] = $res[0]->description;
            }
        }
        
        $effectif = array('f' => 0, 'm' => 0);
        $res = $rs->sql('Select sexe, count(*) as n from  dbs_etudiant e, dbs_inscription i where e.id=i.idEtudiant and i.idAnnee = ? and idInstitution = ? and isDeleted = 0 group by sexe', array($annee, $idInstitution));
        if ($res) {
            foreach ($res as $row) {
                if (strtolower($row->sexe) == 'f') {
                    $effectif['f'] = $row->n;
                } else {
                    $effectif['m'] = $row->n;
                }
            }
        }
        $data['effectif'] = $effectif;
        
        $res = $rs->sql('Select f.code as filiere, '
                . '(select count(*) from dbs_etudiant e, dbs_inscription i '
                . '     where i.idEtudiant=e.id and i.idAnnee = ? and i.idFiliere= f.id and e.sexe="f" and e.isDeleted = 0) as nFille, '
                . '(select count(*) from dbs_etudiant e, dbs_inscription i '
                . '     where i.idEtudiant=e.id and i.idAnnee = ? and i.idFiliere= f.id and e.sexe="m" and e.isDeleted = 0) as nGarcon '
                . ' from dbs_filiere f where  f.isDeleted = 0 and f.idInstitution = ? order by f.description ', array($annee, $annee, $idInstitution));

        $json = '';
        $isFirstTime = true;
        if ($res) {
            foreach ($res as $row) {
                if ($isFirstTime) {
                    $isFirstTime = FALSE;
                } else {
                    $json .= ",";
                }
                $json .= '{"filiere":"' . $row->filiere . '","f":' . $row->nFille . ',"m":' . $row->nGarcon . '}';
            }
        }
        $data["effectif_par_filiere"] = $json;
        
        $pay_etudiant = $rs->sql('Select sum(montant) as mnt, date_format(dateVersement,"_%m") as mois  '
                . 'from dbs_finance_etudiant_versement where isConfirmed = 1 and idAnnee = ? Group by date_format(dateVersement,"_%m")', array($annee));


        $autre_pay_recu = $rs->sql('Select sum(montant) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from dbs_finance_paiement_recu_autre where isConfirmed = 1 and idAnnee = ? Group by date_format(datePaie,"_%m") ', array($annee));

        $revenu = array('_01' => 0, '_02' => 0, '_03' => 0, '_04' => 0, '_05' => 0, '_06' => 0, '_07' => 0, '_08' => 0, '_09' => 0, '_10' => 0, '_11' => 0, '_12' => 0);

        if ($pay_etudiant)
            foreach ($pay_etudiant as $row) {
                $revenu[$row->mois] += $row->mnt;
            }
        if ($autre_pay_recu)
            foreach ($autre_pay_recu as $row) {
                $revenu[$row->mois] += $row->mnt;
            }

        $sal_personnel = $rs->sql('Select sum(montantPayer) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from dbs_finance_paiement_effectuer_personnel where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut, $date_fin, $idInstitution));

        $sal_vac = $rs->sql('Select sum(montantPayer) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from  dbs_finance_paiement_effectuer_vacataire where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut, $date_fin, $idInstitution));

        $autre_pay_eff = $rs->sql('Select sum(montant) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from dbs_finance_paiement_recu_autre where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut, $date_fin, $idInstitution));

        $depense = array('_01' => 0, '_02' => 0, '_03' => 0, '_04' => 0, '_05' => 0, '_06' => 0, '_07' => 0, '_08' => 0, '_09' => 0, '_10' => 0, '_11' => 0, '_12' => 0);

        if ($sal_vac)
            foreach ($sal_vac as $row) {
                $depense[$row->mois] += $row->mnt;
            }
        if ($sal_personnel)
            foreach ($sal_personnel as $row) {
                $depense[$row->mois] += $row->mnt;
            }
        if ($autre_pay_eff)
            foreach ($autre_pay_eff as $row) {
                $depense[$row->mois] += $row->mnt;
            }

        $data['depense'] = $depense;

        $sal_personnel_1 = $rs->sql('Select sum(montantPayer) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from dbs_finance_paiement_effectuer_personnel where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut_1, $date_fin_1, $idInstitution));

        $sal_vac_1 = $rs->sql('Select sum(montantPayer) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from  dbs_finance_paiement_effectuer_vacataire where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut_1, $date_fin_1, $idInstitution));

        $autre_pay_eff_1 = $rs->sql('Select sum(montant) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from dbs_finance_paiement_recu_autre where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut_1, $date_fin_1, $idInstitution));

        $depense_1 = array('_01' => 0, '_02' => 0, '_03' => 0, '_04' => 0, '_05' => 0, '_06' => 0, '_07' => 0, '_08' => 0, '_09' => 0, '_10' => 0, '_11' => 0, '_12' => 0);

        if ($sal_vac_1)
            foreach ($sal_vac_1 as $row) {
                $depense_1[$row->mois] += $row->mnt;
            }
        if ($sal_personnel_1)
            foreach ($sal_personnel_1 as $row) {
                $depense_1[$row->mois] += $row->mnt;
            }
        if ($autre_pay_eff_1)
            foreach ($autre_pay_eff_1 as $row) {
                $depense_1[$row->mois] += $row->mnt;
            }

        $data['depense_1'] = $depense_1;

        $data["depense_revenu"] = '{"Mois":"Jan","dep":' . $depense['_01'] . ',"enc":' . $revenu['_01'] . '}, {"Mois":"Fev","dep":' . $depense['_02'] . ',"enc":' . $revenu['_02'] . '},  {"Mois":"Mar","dep":' . $depense['_03'] . ',"enc":' . $revenu['_03'] . '},'
                . '{"Mois":"Avr","dep":' . $depense['_04'] . ',"enc":' . $revenu['_04'] . '}, {"Mois":"Mai","dep":' . $depense['_05'] . ',"enc":' . $revenu['_05'] . '}, {"Mois":"Jui","dep":' . $depense['_06'] . ',"enc":' . $revenu['_06'] . '},'
                . '{"Mois":"Jul","dep":' . $depense['_07'] . ',"enc":' . $revenu['_07'] . '}, {"Mois":"Aou","dep":' . $depense['_08'] . ',"enc":' . $revenu['_08'] . '}, {"Mois":"Sep","dep":' . $depense['_09'] . ',"enc":' . $revenu['_09'] . '},'
                . '{"Mois":"Oct","dep":' . $depense['_10'] . ',"enc":' . $revenu['_10'] . '}, {"Mois":"Nov","dep":' . $depense['_11'] . ',"enc":' . $revenu['_11'] . '}, {"Mois":"Dec","dep":' . $depense['_12'] . ',"enc":' . $revenu['_12'] . '}';


        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/dashboard/index', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/dashboard/index', $data);
        }
    }

}

//end class
