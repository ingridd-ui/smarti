<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Comptabilite extends CI_Controller {

    /**
     * Module: comptabilite
     * Created on : 28-03-2017
     * By : Korgho Issa
     * */
    public $idInstitution;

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
        $this->lang->load("comptabilite", $this->session->userdata('language'));
    }
    
    public function compte_download_exemplaire($option = 'error_404') {
        $path = "dbfiles/template/tpl_compta_import_compte.xls";
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($path));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        ob_clean();
        flush();
        readfile($path);
        exit;
    }
    
    public function compte_import_preview() {
        if (isset($_FILES["file_import_compte"])) {
            $ext = pathinfo($_FILES["file_import_compte"]["name"], PATHINFO_EXTENSION);
            if ($ext == 'xls') {
                $this->load->library('excel');
                $xls_data = $this->excel->read_uploadfile('file_import_compte');
                $data["table_content"] = $xls_data->format_table($xls_data->sheets[0], 5);
                print json_encode(array("status" => "success", "content" => $this->load->view('espace_admin/comptabilite/plan/compte_import_preview', $data, TRUE)));
            } else {
                print json_encode(array("status" => "fail", "errorCode" => "Ext.500"));
            }
        } else {
            print json_encode(array("status" => "fail", "errorCode" => "file.404"));
        }
    }
    
    public function compte_import_save() {
        $rs = new RecordSet();
        $list_compte = $rs->jsonToArray($this->input->post("compte"));
        $data = array();
        $ar_classe = array();
        $n = sizeof($list_compte["rs"]);
        if ($list_compte) {
            $list_compte = $list_compte["rs"];
            for ($i = 0; $i < $n; $i++) {
                $res = $rs->sql("Select id from dbs_compta_compte where idInstitution = ? and numero = ?", array($this->idInstitution, $list_compte[$i]->numero));
                if (!$res) {
                    $idClasse = 0;
                    if (isset($ar_classe[$list_compte[$i]->classe])) {
                        $idClasse = $ar_classe[$list_compte[$i]->classe];
                    } else {
                        $res = $rs->sql('Select id from dbs_compta_compte_classe where libelle  like ? and idInstitution = ?', array($list_compte[$i]->classe, $this->idInstitution));
                        if($res){
                            $idClasse = $res[0]->id;
                        } else {
                            $idClasse = $rs->insert(array('libelle'=>$list_compte[$i]->classe, 'idInstitution'=> $this->idInstitution), 'dbs_compta_compte_classe');
                        }
                        $ar_classe[$list_compte[$i]->classe] = $idClasse;
                    }
                    
                    $data = array(
                        'idClasse' => $idClasse,
                        "intitule" => $list_compte[$i]->intitule,
                        "numero" => $list_compte[$i]->numero,
                        "repportNouveau" => (strtoupper($list_compte[$i]->reportNouveau) ==  'O') ? 1:0,
                        "createdBy" => element('idUser', $this->session->userdata('logdata')),
                        "idInstitution" => $this->idInstitution
                    );
                    
                    if($list_compte[$i]->compteParent !== ''){
                        $res = $rs->sql("Select id from dbs_compta_compte where idInstitution = ? and numero = ?", array($this->idInstitution, $list_compte[$i]->compteParent));
                        if($res){
                            $data['idParent'] = $res[0]->id;
                        }
                    }
                    
                    $res = $rs->insert($data, "dbs_compta_compte");
                }
            }
        }
        print json_encode(array("status" => "success"));
    }
    
    public function journal($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(9011)) {
            $data['rsExo'] = new RecordSet("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
            $data["rsTypeop"] = new RecordSet("Select id, libelle, code From dbs_compta_type_operation where idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/journal', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function journal_search($output = 'pdf') {
        $rs = new RecordSet();
        $and = '';
        $exercice = $this->input->post("exercice");
        $dd = $rs->toDate($this->input->post("dateDebut"));
        $df = $rs->toDate($this->input->post("dateFin"));
        $ldd = $this->input->post("dateDebut");
        $ldf = $this->input->post("dateFin");
        $libtypeop = $this->input->post("libtypeop");
        if($this->input->get("exercice")){
            $exercice = $this->input->get("exercice");
            $dd = $rs->toDate($this->input->get("dateDebut"));
            $df = $rs->toDate($this->input->get("dateFin"));
            $ldd = $this->input->get("dateDebut");
            $ldf = $this->input->get("dateFin");
            $libtypeop = $this->input->get("libtypeop");
        }
        $para = array($this->idInstitution, $exercice, $dd, $df);
        if ($this->input->post("typeop") > 0) {
            $and .= ' AND j.idTypeoperation = ? ';
            $para[] = $this->input->post("typeop");
        }
        $res = $rs->sql('Select date_format(dateOperation, "%d/%m/%Y") as dateOperation,numpiece, libelle, numero, debit, credit
                         from dbs_compta_journal_detail d, dbs_compta_journal j, dbs_compta_compte c
                         where d.idJournal=j.id and d.idCompte=c.id and j.isConfirmed = 1 and c.idInstitution = ? and j.idAnnee = ? and j.dateOperation between ? and ? ' . $and . ' order by dateOperation DESC', $para);
        $this->load->library('koriss_report');

        switch ($output) {
            case 'pdf':
                $tdebit = 0;
                $tcredit = 0;
                $this->load->helper('functions_helper');
                $table = '<table><thead><tr><th class="al" rowspan="2">' . $this->lang->line("date") . '</th><th class="al" rowspan="2">' . $this->lang->line("numpiece") . '</th><th class="al" rowspan="2">' . $this->lang->line("numcompte") . '</th><th class="al" rowspan="2">' . $this->lang->line("libecriture") . '</th><th colspan="2" class="ac">' .
                        $this->lang->line("mouvement") . '</th><tr><th class="ar">' . $this->lang->line("debit") . '</th><th class="ar">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                if ($res) {
                    foreach ($res as $row) {
                        $table .= '<tr><td>' . $row->dateOperation . '</td><td>' . $row->numpiece . '</td><td>' . $row->numero . '</td><td>' . $row->libelle . '</td><td class="ar">' . $row->debit . '</td><td class="ar">' . $row->credit . '</td></tr>';
                        $tdebit += $row->debit;
                        $tcredit += $row->credit;
                    }
                    $table .= '<tr><td class="ar" colspan="4">' . $this->lang->line("total") . '</td><td class="ar">' . $tdebit . '</td><td class="ar">' . $tcredit . '</td></tr>';
                }

                $table .= '</tbody></table>';

                $title = $this->koriss_report->get_rpt_title($this->lang->line("journal"));
                $rpt_date = $this->koriss_report->get_rpt_date('<b>' . $this->lang->line("datetirage") . '</b>' . date('d/m/Y'));

                $div = ' <div style="width:100%;"><div style="width:100%; text-align:right; margin-top:30px; margin-bottom:30px; float:right;">' . $this->lang->line('leresponsable') . '</div></div>';
                $ob = '<div style="width:100%; margin-top:10px;">
                            <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';

                $top_div = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                            <div style="float:left;height:15px; width:55%;" ><b>' . $this->lang->line('exercice') . ' : </b> ' . $this->input->post("lib_exo") . '</div>
                            <div style="height:20px; margin-top:0px; float:right; width:40%"><b>' . $this->lang->line('operationdu') . '</b>' . $ldd . '</div>
                            <div style="float:left;height:15px; margin-top:15px; width:69%;" ><b>' . $this->lang->line('typeop') . ' : </b> ' . $libtypeop . '</div>
                            <div style="height:20px; float:right; margin-top:0px; width:29.5%"><b>' . $this->lang->line('au') . ' </b>' . $ldf . '</div>
                     </div>';

                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($rpt_date);
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($top_div . $table . $ob);
                $this->koriss_report->addContent($div);
                $r = $this->koriss_report->generate_pdf();
                print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object id='journal_search' style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
                break;
            case 'excel':
                $this->load->library('excel');
                $f = $this->excel->create_file();
                $head = array($this->lang->line("date"), $this->lang->line("numpiece"), $this->lang->line("numcompte"), $this->lang->line("libecriture"),$this->lang->line("debit"), $this->lang->line("credit"));
                $f->add_sheet($res, array('dateOperation', 'numpiece', 'numero', 'libelle', 'debit', 'credit'), $head, 65, 5);
                $f->auto_resize_column(array('A','B','C','D','E','F'));
                $f->set_tab_border();
                $f->set_cell_value('A2', 'Journal: '.$libtypeop);
                $f->set_cell_value('A3', 'Operation du '.$ldd.' au '.$ldf);
                $f->merge_cell('A1:C1');
                $f->merge_cell('A2:C2');
                $f->merge_cell('A3:C3');

                $f->save();
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename=journal_'.date('dmY') . '.xlsx');
                header('Content-Transfer-Encoding: binary');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                ob_clean();
                flush();
                readfile($f->new_file_path);
                exit;
            default:
                break;
        }
    }
    
    //opening balance
    public function solde_ouverture_save() {
        $rs = new RecordSet();
        $exo = $rs->sql("Select id, libelle , isClosed From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
        $compte = $this->input->post('compte');
        $debit = $this->input->post('debit');
        $credit = $this->input->post('credit');
        $idUser = element('idUser', $this->session->userdata('logdata'));
        $n = sizeof($compte);
        $rs->delete(array('idAnnee'=>$exo[0]->id, 'isOpened'=>1), 'dbs_compta_compte_ob');
        for($i=0; $i<$n; $i++){
            $data = array(
                'idAnnee' => $exo[0]->id,
                'idCompte' => $compte[$i],
                'debit' => $debit[$i],
                'credit' => $credit[$i],
                'updatedBy' => $idUser
            );
            $rs->insert($data, 'dbs_compta_compte_ob');
        }
        print json_encode(array("status" => "success"));
    }
    
    public function solde_ouverture_setting($ajax = false) {
        $rs = new RecordSet();
        $exo = $rs->sql("Select id, libelle , isClosed From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
        if ($exo) {
            $para = array($exo[0]->id, $this->idInstitution);
            $data['exercice'] = $exo[0]->libelle;
            $data['isClosed'] = $exo[0]->isClosed;
            $data['dataset'] = $rs->sql('Select cp.id, intitule, numero, cl.libelle as classe, ifnull(debit,0) as debit, ifnull(credit,0) as credit '
                    . 'from (dbs_compta_compte cp, dbs_compta_compte_classe cl) left outer join dbs_compta_compte_ob ob on ob.idCompte=cp.id and ob.idAnnee = ? '
                    . 'where  repportNouveau = 1 and cp.idClasse =cl.id and cp.idInstitution = ?  order by numero, cp.intitule', $para);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/solde_ouverture_setting', $data, TRUE)));
        } else {
            print json_encode(array("status" => "success"));
        }
    }

    public function solde_ouverture($ajax = FALSE) {
        $rs = new RecordSet();
        $data['exercice'] = '';
        $data['isClosed'] = 1;
        $exo = $rs->sql("Select id, libelle , isClosed From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
        if ($exo) {
            $data['exercice'] = $exo[0]->libelle;
            $data['isClosed'] = $exo[0]->isClosed;
        }
        if ($ajax) {
            if ($rs->isAuthorized(9010)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/solde_ouverture', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function solde_ouverture_datatable_get_compte() {
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $rs = new RecordSet();
        $idAnnee = 0;
        $exercice = $rs->sql("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
        if ($exercice) {
            $idAnnee = $exercice[0]->id;
        }
        $para = array($this->idInstitution, $idAnnee);
        if (empty($this->input->post('search')['value'])) {
            $rs = new RecordSet('Select cp.id, intitule, numero, cl.libelle as classe, debit, credit  from dbs_compta_compte cp, dbs_compta_compte_classe cl, dbs_compta_compte_ob ob  '
                    . 'where ob.idCompte=cp.id and cp.idClasse =cl.id and cp.idInstitution = ? and ob.idAnnee = ?  order by numero, cp.intitule', $para);
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $rs = new RecordSet('Select cp.id, intitule, numero, cl.libelle as classe, debit, credit  from dbs_compta_compte cp, dbs_compta_compte_classe cl, dbs_compta_compte_ob ob  '
                    . 'where ob.idCompte=cp.id and cp.idClasse =cl.id and cp.idInstitution = ? and ob.idAnnee = ? and (numero like ? or intitule like ?) order by numero, cp.intitule', $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $data[] = array(
                    '<div class="ac">' . $i++ . '</div>',
                    $r->numero,
                    $r->intitule,
                    '<div class="ar">' . $r->debit . '</div>',
                    '<div class="ar">' . $r->credit . '</div>',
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

    //
    public function compte_datatable_get_compte() {
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $rs;
        $para = array($this->idInstitution);
        if (empty($this->input->post('search')['value'])) {
            $rs = new RecordSet('Select cp.id, intitule, numero, cl.libelle as classe  from dbs_compta_compte cp, dbs_compta_compte_classe cl  '
                    . 'where cp.idClasse =cl.id and cp.idInstitution = ?  order by numero, cp.intitule', $para);
            ;
        } else {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $rs = new RecordSet('Select cp.id, intitule, numero, cl.libelle as classe  from dbs_compta_compte cp, dbs_compta_compte_classe cl  '
                    . 'where cp.idClasse =cl.id and cp.idInstitution = ? and (numero like ? or intitule like ?) order by numero, cp.intitule', $para);
        }

        $data = array();
        $n = $rs->numberRecord;
        $rs->getPageContent((($start / $length) + 1), $length);
        if ($rs->resultObject) {
            $i = 1;
            foreach ($rs->resultObject as $r) {
                $data[] = array(
                    '<div class="ac">' . $i++ . '</div>',
                    $r->numero,
                    $r->intitule,
                    $r->classe,
                    '<div class="ac"><button title="' . $this->lang->line('edit') . '" id="ve_btn_edit_' . $r->id . '"  onclick="compte_edit(' . $r->id . ')" type="button" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i></button></div>'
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

    public function balance($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(9007)) {
            $data['rsExo'] = new RecordSet("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/balance', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function balance_search($output = 'pdf') {
        $rs = new RecordSet();
        $and = '';
        $having = '';
        $exercice = $this->input->post("exercice");
        $dd = $rs->toDate($this->input->post("dateDebut"));
        $df = $rs->toDate($this->input->post("dateFin"));
        $ldd = $this->input->post("dateDebut");
        $ldf = $this->input->post("dateFin");
        $libtypeop = $this->input->post("libtypeop");
        $compteDu = $this->input->post("compteDu");
        $compteAu = $this->input->post("compteAu");
        if($this->input->get("exercice")){
            $exercice = $this->input->get("exercice");
            $dd = $rs->toDate($this->input->get("dateDebut"));
            $df = $rs->toDate($this->input->get("dateFin"));
            $ldd = $this->input->get("dateDebut");
            $ldf = $this->input->get("dateFin");
            $libtypeop = $this->input->get("libtypeop");
        }
        
        $para = array($exercice, $dd, $df, $exercice, $this->idInstitution);
        if ($compteDu > 0 && $compteAu > 0) {
            $and .= ' AND c.numero*1 between ? and ? ';
            $para[] = $compteDu;
            $para[] = $compteAu;
        } elseif ($compteDu > 0 && !$compteAu > 0) {
            $and .= ' AND c.numero like ? ';
            $para[] = $compteDu . '%';
        }

        $res = $rs->sql('Select numero, intitule, ifnull(round(sum(d.debit),0),0) as debit, ifnull(round(sum(d.credit),0),0) as credit, if(ob.debit is null or ob.debit = 0,"-",ob.debit) as odebit, if(ob.credit is null or ob.credit = 0,"-", ob.credit) as ocredit, ifnull(ob.debit,0) - ifnull(ob.credit,0) as osolde
                 from (dbs_compta_compte c  left outer join (dbs_compta_journal_detail d inner join dbs_compta_journal j on d.idJournal=j.id and j.idAnnee = ? and j.isConfirmed = 1 and j.dateOperation between ? and ?) on d.idCompte=c.id )
                 left outer join dbs_compta_compte_ob ob on ob.idCompte = c.id and ob.idAnnee =  ?
                 where c.idInstitution = ? ' . $and . ' 
                 Group By c.id
               ' . $having, $para);
        switch ($output) {
            case 'pdf':

                $this->load->library('koriss_report');

                $tdebit = 0;
                $tcredit = 0;
                $this->load->helper('functions_helper');
                $table = '';
                $rpt = new koriss_report();
                switch ($this->input->post("ncol")) {
                    case '6':
                        $rpt = new koriss_report("A4-L");
                        $table = '<table><thead><tr><th class="al" rowspan="2">' . $this->lang->line("numero") . '</th><th class="al" rowspan="2">' . $this->lang->line("intitule") . '</th><th colspan="2" class="ac">' . $this->lang->line("openingbalance") . '</th><th colspan="2" class="ac">' . $this->lang->line("mouvement") . '</th><th colspan="2" class="ac">' .
                                $this->lang->line("closingbalance") . '</th></tr><tr><th class="ar">' . $this->lang->line("debit") . '</th><th class="ar">' . $this->lang->line("credit") . '</th><th class="ar">' . $this->lang->line("debit") . '</th><th class="ar">' . $this->lang->line("credit") .
                                '</th><th class="ar">' . $this->lang->line("debit") . '</th><th class="ar">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                        if ($res) {
                            $solde = 0;
                            $sc = 0;
                            $sd = 0;
                            foreach ($res as $row) {
                                $debit = '-';
                                $credit = '-';
                                $s = $row->debit - $row->credit + $row->osolde;
                                if ($s > 0) {
                                    $debit = $s;
                                    $sd += $s;
                                } elseif ($s < 0) {
                                    $credit = -$s;
                                    $sc += $s;
                                }
                                $table .= '<tr><td>' . $row->numero . '</td><td>' . $row->intitule . '</td><td class="ar">' . $row->odebit . '</td><td class="ar">' . $row->ocredit . '</td><td class="ar">' . $row->debit . '</td><td class="ar">' . $row->credit . '</td><td class="ar">' . $debit . '</td><td class="ar">' . $credit . '</td></tr>';
                                $tdebit += $row->debit;
                                $tcredit += $row->credit;
                            }
                            $sfc = '-';
                            $sfd = '-';
                            $sf = $sd + $sc;
                            if ($sf < 0) {
                                $sfc = -$sf;
                            } else {
                                $sfd = $sf;
                            }
                            $table .= '<tr><td class="ar" colspan="2">' . $this->lang->line("total") . '</td><td class="ar">-</td><td class="ar">-</td><td class="ar">' . $tdebit . '</td><td class="ar">' . $tcredit . '</td><td class="ar">' . $sd . '</td><td class="ar">' . -$sc . '</td></tr>';
                            $table .= '<tr><td class="ar" colspan="2">' . $this->lang->line("solde") . '</td><td class="ar">-</td><td class="ar">-</td><td class="ar">-</td><td class="ar">-</td><td class="ar">' . $sfd . '</td><td class="ar">' . $sfc . '</td></tr>';
                        }
                        $table .= '</tbody></table>';
                        break;
                    case '4':
                        $table = '<table><thead><tr><th class="al" rowspan="2">' . $this->lang->line("numero") . '</th><th class="al" rowspan="2">' . $this->lang->line("intitule") . '</th><th rowspan="2" class="ac">' . $this->lang->line("openingbalance") . '</th><th colspan="2" class="ac">' . $this->lang->line("mouvement") . '</th><th rowspan="2" class="ac">' .
                                $this->lang->line("closingbalance") . '</th></tr><tr><th class="ar">' . $this->lang->line("debit") . '</th><th class="ar">' . $this->lang->line("credit") . '</th></tr></thead><tbody>';
                        if ($res) {
                            $solde = 0;
                            $sc = 0;
                            $sd = 0;
                            foreach ($res as $row) {
                                $debit = '-';
                                $credit = '-';
                                $s = $row->debit - $row->credit + $row->osolde;
                                if ($s > 0) {
                                    $debit = $s;
                                    $sd += $s;
                                } elseif ($s < 0) {
                                    $credit = -$s;
                                    $sc += $s;
                                }
                                $table .= '<tr><td>' . $row->numero . '</td><td>' . $row->intitule . '</td><td class="ar">' . $row->osolde . '</td><td class="ar">' . $row->debit . '</td><td class="ar">' . $row->credit . '</td><td class="ar">' . ($debit - $credit) . '</td></tr>';
                                $tdebit += $row->debit;
                                $tcredit += $row->credit;
                            }
                            $sf = $sd + $sc;
                            $table .= '<tr><td class="ar" colspan="2">' . $this->lang->line("total") . '</td><td class="ar">-</td><td class="ar">' . $tdebit . '</td><td class="ar">' . $tcredit . '</td><td class="ar">' . $sf . '</td></tr>';
                        }

                        $table .= '</tbody></table>';
                        break;
                    default:
                        break;
                }

                $title = $this->koriss_report->get_rpt_title($this->lang->line("balancecompte"));
                $div = ' <div style="width:100%;"><div style="width:100%; text-align:right; margin-top:30px; margin-bottom:30px; float:right;">' . $this->lang->line('leresponsable') . '</div></div>';
                $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';
                $top_div = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                            <div style="float:left;height:15px; width:55%;" ><b>' . $this->lang->line('exercice') . ' : </b> ' . $this->input->post("lib_exo") . '</div>
                            <div style="height:20px; margin-top:0px; float:right; width:40%"><b>' . $this->lang->line('operationdu') . '</b>' . $dd . '</div>
                            <div style="float:left;height:15px; margin-top:15px; width:69%;" ><b>' . $this->lang->line('datetirage') . '</b>' . date('d/m/Y') . '</div>
                            <div style="height:20px; float:right; margin-top:0px; width:28.5%"><b>' . $this->lang->line('au') . ' </b>' . $df . '</div>
                     </div>';

                $rpt->set_html_header_footer();
                $rpt->addContent($title);
                $rpt->addContent($top_div . $note . $table);
                $rpt->addContent($div);
                $r = $rpt->generate_pdf();
                print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object id='balance_search' style='width: 100%; height: 100%;' data='" . $rpt->furl . "' type='application/pdf'> <p>Not found</p></object> "));
                break;
            case 'excel':
                $this->load->library('excel');
                $f = $this->excel->create_file();
                $f->new_sheet_obj = new PHPExcel();
                $f->new_sheet_obj->setActiveSheetIndex(0);
                $current_row = 7;
                $tdebit = 0;
                $tcredit = 0;
                switch ($this->input->get("ncol")) {
                    case '6':
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('A5', $this->lang->line("numero"));
                        $f->merge_cell('A5:A6');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('B5', $this->lang->line("intitule"));
                        $f->merge_cell('B5:B6');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('C5', $this->lang->line("openingbalance"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('C6', $this->lang->line("debit"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('D6', $this->lang->line("credit"));
                        $f->merge_cell('C5:D5');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('E5', $this->lang->line("mouvement"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('E6', $this->lang->line("debit"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('F6', $this->lang->line("credit"));
                        $f->merge_cell('E5:F5');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('G5', $this->lang->line("closingbalance"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('G6', $this->lang->line("debit"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('H6', $this->lang->line("credit"));
                        $f->merge_cell('G5:H5');
                        if ($res) {
                            $solde = 0;
                            $sc = 0;
                            $sd = 0;
                            foreach ($res as $row) {
                                $debit = '-';
                                $credit = '-';
                                $s = $row->debit - $row->credit + $row->osolde;
                                if ($s > 0) {
                                    $debit = $s;
                                    $sd += $s;
                                } elseif ($s < 0) {
                                    $credit = -$s;
                                    $sc += $s;
                                }
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $row->numero);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('B' . $current_row, $row->intitule);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('C' . $current_row, $row->odebit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('D' . $current_row, $row->ocredit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $row->debit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $row->credit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, $debit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('H' . $current_row, $credit);
                                $tdebit += $row->debit;
                                $tcredit += $row->credit;
                                $current_row++;
                            }
                            $sfc = '-';
                            $sfd = '-';
                            $sf = $sd + $sc;
                            if ($sf < 0) {
                                $sfc = -$sf;
                            } else {
                                $sfd = $sf;
                            }
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $this->lang->line("total"));
                            $f->merge_cell('A' . $current_row . ':B' . $current_row);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('C' . $current_row, '-');
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('D' . $current_row, '-');
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $tdebit);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $tcredit);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, $sd);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('H' . $current_row, -$sc);
                            $current_row++;
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $this->lang->line("total"));
                            $f->merge_cell('A' . $current_row . ':B' . $current_row);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('C' . $current_row, '-');
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('D' . $current_row, '-');
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, '-');
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, '-');
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, $sfd);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('H' . $current_row, $sfc);
                            $f->auto_resize_column(array('A','B','C','D','E','F','G','H'));
                            $f->tab =  'A5:H'. ($current_row);
                            $f->set_tab_border();
                        }
                        break;
                    case '4':
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('A5', $this->lang->line("numero"));
                        $f->merge_cell('A5:A6');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('B5', $this->lang->line("intitule"));
                        $f->merge_cell('B5:B6');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('C5', $this->lang->line("openingbalance"));
                        $f->merge_cell('C5:C6');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('D5', $this->lang->line("mouvement"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('D6', $this->lang->line("debit"));
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('E6', $this->lang->line("credit"));
                        $f->merge_cell('D5:E5');
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('F5', $this->lang->line("closingbalance"));
                        $f->merge_cell('F5:F6');
                        $current_row = 7;
                        if ($res) {
                            $solde = 0;
                            $sc = 0;
                            $sd = 0;
                            foreach ($res as $row) {
                                $debit = '-';
                                $credit = '-';
                                $s = $row->debit - $row->credit + $row->osolde;
                                if ($s > 0) {
                                    $debit = $s;
                                    $sd += $s;
                                } elseif ($s < 0) {
                                    $credit = -$s;
                                    $sc += $s;
                                }
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $row->numero);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('B' . $current_row, $row->intitule);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('C' . $current_row, $row->osolde);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('D' . $current_row, $row->debit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $row->credit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, ($debit - $credit));
                                $current_row++;
                                $tdebit += $row->debit;
                                $tcredit += $row->credit;
                            }
                            $sf = $sd + $sc;
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $this->lang->line("total"));
                            $f->merge_cell('A' . $current_row . ':B' . $current_row);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('C' . $current_row, '-');
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('D' . $current_row, $tdebit);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $tcredit);
                            $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $sf);
                            $f->auto_resize_column(array('A','B','C','D','E','F'));
                            $f->tab =  'A5:F'. ($current_row);
                            $f->set_tab_border();
                        }
                        break;
                    default:
                        break;
                }

                $f->last_row = $current_row;
                $f->set_cell_value('A2', $this->lang->line("balancecompte"));
                $f->set_cell_value('A3', 'Operation du ' . $ldd . ' au ' . $ldf);
                $f->merge_cell('A1:G1');
                $f->merge_cell('A2:G2');
                $f->merge_cell('A3:G3');

                $f->save();
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename=balance_' . date('dmY') . '.xlsx');
                header('Content-Transfer-Encoding: binary');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                ob_clean();
                flush();
                readfile($f->new_file_path);
                exit;
            default:
                break;
        }
    }

    public function grand_livre($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(9008)) {
            $data['rsExo'] = new RecordSet("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/grand_livre', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function grand_livre_search($output = 'pdf') {
        $rs = new RecordSet();
        $and = '';
        $exercice = $this->input->post("exercice");
        $dd = $rs->toDate($this->input->post("dateDebut"));
        $df = $rs->toDate($this->input->post("dateFin"));
        $ldd = $this->input->post("dateDebut");
        $ldf = $this->input->post("dateFin");
        $compteDu = $this->input->post("compteDu");
        $compteAu = $this->input->post("compteAu");
        if($this->input->get("exercice")){
            $exercice = $this->input->get("exercice");
            $dd = $rs->toDate($this->input->get("dateDebut"));
            $df = $rs->toDate($this->input->get("dateFin"));
            $ldd = $this->input->get("dateDebut");
            $ldf = $this->input->get("dateFin");
            $compteDu = $this->input->get("compteDu");
            $compteAu = $this->input->get("compteAu");
        }
        $para = array($this->idInstitution, $dd, $df);
        if ($compteDu > 0 && $compteAu > 0) {
            $and = ' AND c.numero*1 between ? and ? ';
            $para[] = $compteDu;
            $para[] = $compteAu;
        } elseif ($compteDu > 0 && !$compteAu > 0) {
            $and = ' AND c.numero like ? ';
            $para[] = $compteDu . '%';
        }

        $res = $rs->sql('Select numero, intitule, date_format(dateOperation,"%d/%m/%y") as dateOperation, j.numjournal, j.libelle as libelle_ecriture,numpiece, j.code as code_journal, debit, credit
                         from dbs_compta_journal_detail d, dbs_compta_journal j, dbs_compta_compte c
                         where d.idJournal=j.id and d.idCompte=c.id and c.idInstitution = ? and j.dateOperation between ? and ?
                        order by numero, dateOperation
                       ', $para);
        $this->load->library('koriss_report');
        switch ($output) {
            case 'pdf':
                $tdebit = 0;
                $tcredit = 0;
                $this->load->helper('functions_helper');
                $table = '<table><thead><tr><th class="al">' . $this->lang->line("date") . '</th><th class="al">' . $this->lang->line("cj") . '</th><th class="al">' . $this->lang->line("numpiece") . '</th><th class="al">' .
                        $this->lang->line("libelle") . '</th><th class="ar">' . $this->lang->line("debit") . '</th><th class="ar">' . $this->lang->line("credit") . '</th><th style="width:100px;" class="ar">' . $this->lang->line("soldeprogressif") . '</th></tr></thead><tbody>';
                if ($res) {
                    $crow = FALSE;
                    $tc = $td = 0;
                    $soldeAnterieur = 0;
                    foreach ($res as $row) {
                        if ($crow) {
                            if ($crow->numero !== $row->numero) {
                                $table .= '<tr><td class="al" colspan="4"><b>' . $crow->numero . ' - ' . $crow->intitule . '</b></td><td class="ar"><b>' . $tdebit . '</b></td><td class="ar"><b>' . $tcredit . '</b></td><td class="ar"><b>' . ($tdebit - $tcredit) . '</b></td></tr>';
                                $crow = $row;
                                $tdebit = 0;
                                $tcredit = 0;
                            }
                        } else {
                            $crow = $row;
                        }
                        $soldeAnterieur = $soldeAnterieur + $row->debit - $row->credit;
                        $table .= '<tr><td class="al">' . $row->dateOperation . '</td><td class="al">' . $row->code_journal . '</td><td class="al">' . $row->numpiece . '</td><td class="al">' . $row->libelle_ecriture .
                                '</td><td class="ar">' . $row->debit . '</td><td class="ar">' . $row->credit . '</td><td class="ar">' . $soldeAnterieur . '</td></tr>';
                        $tdebit += $row->debit;
                        $tcredit += $row->credit;
                        $td += $row->debit;
                        $tc += $row->credit;
                    }
                    $table .= '<tr><td class="al" colspan="4"><b>' . $row->numero . ' - ' . $row->intitule . '</b></td><td class="ar"><b>' . $tdebit . '</b></td><td class="ar"><b>' . $tcredit . '</b></td><td class="ar"><b>' . ($tdebit - $tcredit) . '</b></td></tr>';
                    $table .= '<tr><td colspan="7"></td></tr><tr><td class="ar" colspan="4"><b>' . $this->lang->line("total") . '</b></td><td class="ar"><b>' . $td . '</b></td><td class="ar"><b>' . $tc . '</b></td><td class="ar"><b>' . ($td - $tc) . '</b></td></tr>';
                }

                $table .= '</tbody></table>';

                $title = $this->koriss_report->get_rpt_title($this->lang->line("granslivrcompte"));

                $div = ' <div style="width:100%;"><div style="width:100%; text-align:right; margin-top:30px; margin-bottom:30px; float:right;">' . $this->lang->line('leresponsable') . '</div></div>';
                $note = '<div style="width:100%;">
                            <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                        </div>';
                $top_div = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                            <div style="float:left;height:15px; width:55%;" ><b>' . $this->lang->line('exercice') . ' : </b> ' . $this->input->post("lib_exo") . '</div>
                            <div style="height:20px; margin-top:0px; float:right; width:40%"><b>' . $this->lang->line('operationdu') . '</b>' . $ldd . '</div>
                            <div style="float:left;height:15px; margin-top:15px; width:69%;" ><b>' . $this->lang->line('datetirage') . '</b>' . date('d/m/Y') . '</div>
                            <div style="height:20px; float:right; margin-top:0px; width:28.5%"><b>' . $this->lang->line('au') . ' </b>' . $ldf . '</div>
                     </div>';
                $this->koriss_report->set_html_header_footer();
                $this->koriss_report->addContent($title);
                $this->koriss_report->addContent($top_div . $note . $table);
                $this->koriss_report->addContent($div);
                $r = $this->koriss_report->generate_pdf();
                print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object id='grand_livre_search' style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
                break;
            case 'excel':
                $this->load->library('excel');
                $f = $this->excel->create_file();
                $f->new_sheet_obj = new PHPExcel();
                $f->new_sheet_obj->setActiveSheetIndex(0);
                $current_row = 5;
                $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $this->lang->line("date"));
                $f->new_sheet_obj->getActiveSheet()->SetCellValue('B' . $current_row, $this->lang->line("cj"));
                $f->new_sheet_obj->getActiveSheet()->SetCellValue('C' . $current_row, $this->lang->line("numpiece"));
                $f->new_sheet_obj->getActiveSheet()->SetCellValue('D' . $current_row, $this->lang->line("libelle"));
                $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $this->lang->line("debit"));
                $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $this->lang->line("credit"));
                $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, $this->lang->line("soldeprogressif"));
                $current_row++;
                
                if ($res) {
                    $crow = FALSE;
                    $tc = $td = 0;
                    $soldeAnterieur = 0;
                    foreach ($res as $row) {
                        if ($crow) {
                            if ($crow->numero !== $row->numero) {
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $crow->numero . ' - ' . $crow->intitule);
                                $f->merge_cell('A'.$current_row.':D'.$current_row);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $tdebit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $tcredit);
                                $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, $soldeAnterieur);
                                $crow = $row;
                                $tdebit = 0;
                                $tcredit = 0;
                                $current_row++;
                            }
                        } else {
                            $crow = $row;
                        }
                        $soldeAnterieur = $soldeAnterieur + $row->debit - $row->credit;
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $row->dateOperation);
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('B' . $current_row, $row->code_journal);
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('C' . $current_row, $row->numpiece);
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('D' . $current_row, $row->libelle_ecriture);
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $row->debit);
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $row->credit);
                        $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, $soldeAnterieur);
                        
                        $tdebit += $row->debit;
                        $tcredit += $row->credit;
                        $td += $row->debit;
                        $tc += $row->credit;
                        $current_row++;
                    }
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $row->numero . ' - ' . $row->intitule);
                    $f->merge_cell('A'.$current_row.':D'.$current_row);
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $tdebit);
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $tcredit);
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, ($tdebit - $tcredit));
                    $current_row++;
                    $current_row++;
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('A' . $current_row, $this->lang->line("total"));
                    $f->merge_cell('A'.$current_row.':D'.$current_row);
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('E' . $current_row, $td);
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('F' . $current_row, $tc);
                    $f->new_sheet_obj->getActiveSheet()->SetCellValue('G' . $current_row, ($td - $tc));
                    
                    $f->auto_resize_column(array('A', 'B', 'C', 'D', 'E','F', 'G'));
                    $f->tab =  'A5:G'. ($current_row);
                    $f->set_tab_border();
                }
                
                $f->last_row = $current_row;

                
                $f->set_cell_value('A2', $this->lang->line("granslivrcompte"));
                $f->set_cell_value('A3', 'Operation du ' . $ldd . ' au ' . $ldf);
                $f->merge_cell('A1:G1');
                $f->merge_cell('A2:G2');
                $f->merge_cell('A3:G3');

                $f->save();
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename=gl_' . date('dmY') . '.xlsx');
                header('Content-Transfer-Encoding: binary');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                ob_clean();
                flush();
                readfile($f->new_file_path);
                exit;
            default:
                break;
        }
    }

    //classe
    public function parametrage($ajax = FALSE) {
        $rs = new RecordSet();
        $data['option'] = 'gc';
        $data["rsTypeop"] = new RecordSet("Select id, libelle From dbs_compta_type_operation where idInstitution = ?", $this->idInstitution);
        $rs->query('INSERT INTO dbs_compta_correspondance_compte_institution (idInstitution, idCorrespondance) '
                . 'SELECT ' . $this->idInstitution . ' AS idInstitution, id as idCorespondance from dbs_compta_correspondance_compte '
                . 'where id not in (select idCorrespondance from  dbs_compta_correspondance_compte_institution where idInstitution = ?)', $this->idInstitution);
        $data['dataset'] = $rs->sql('Select id as idOption, libelle, idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution ci '
                . 'where c.id =ci.idCorrespondance and ci.idInstitution = ?', $this->idInstitution);
        $data['rscompte'] = new RecordSet('Select cpt.id, idClasse, concat(numero, " | ", intitule) as compte, cl.libelle as classe '
                . 'from dbs_compta_compte cpt, dbs_compta_compte_classe cl where cl.id=cpt.idClasse and cpt.idInstitution = ?', $this->idInstitution);
        $rs->query('INSERT INTO dbs_compta_activation_auto_institution (idInstitution, idAuto) '
                . 'SELECT ' . $this->idInstitution . ' AS idInstitution, id as idAuto from dbs_compta_activation_auto '
                . 'where id not in (select idAuto from  dbs_compta_activation_auto_institution where idInstitution = ?)', $this->idInstitution);
        $data['para_auto'] = $rs->sql('Select id, libelle, idTypeoperation, isActivated from dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'Where ai.idAuto=a.id and idInstitution = ? ', $this->idInstitution);
        $ins = $rs->sql('select autogenCompteetudiant, 	autogenComptepersonnel from dbs_institution where id = ?', $this->idInstitution);
        $data['gencompteetud'] = $ins[0]->autogenCompteetudiant;
        $data['gencomptepers'] = $ins[0]->autogenComptepersonnel;
        if ($this->input->post("reload") > 0) {
            switch ($this->input->post("option")) {
                case 'gc':
                    $data['option'] = 'gc';
                    $data['dataset'] = $rs->sql('Select id as idOption, libelle, idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution ci '
                            . 'where c.id =ci.idCorrespondance and ci.idInstitution = ?', $this->idInstitution);
                    break;
                case 'methodepaie':
                    $data['option'] = 'methodepaie';
                    $data['dataset'] = $rs->sql('Select id as idOption, libelle, idCompte from dbs_finance_methode_paiement');
                    break;
                case 'bank':
                    $data['option'] = 'bank';
                    $data['dataset'] = $rs->sql('Select id as idOption, concat(bank, " ",compteNumber) as libelle, idCompte from dbs_finance_compte_bank where idInstitution = ? ', $this->idInstitution);
                    break;
                case 'typedepense':
                    $data['option'] = 'typedepense';
                    $data['dataset'] = $rs->sql('Select id as idOption, libelle, idCompte from dbs_finance_type_depense where  idInstitution = ? ', $this->idInstitution);
                    break;
                case 'typepaierecu':
                    $data['option'] = 'typepaierecu';
                    $data['dataset'] = $rs->sql('Select id as idOption, libelle, idCompte from dbs_finance_type_paiement where  idInstitution = ? ', $this->idInstitution);
                    break;
                case 'elementsalaire':
                    $data['option'] = 'elementsalaire';
                    $data['dataset'] = $rs->sql('Select id as idOption, description as libelle, idCompte from dbs_salaire_element where  idInstitution = ? ', $this->idInstitution);
                    break;
                default:
                    break;
            }
        }
        if ($ajax) {
            if ($rs->isAuthorized(9009)) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/parametrage', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function parametrage_autre_config_save() {
        $rs = new RecordSet();
        $rs->update(array('autogenComptepersonnel' => $this->input->post("gencomptepers"),
            'autogenCompteetudiant' => $this->input->post("gencompteetud")), array('id' => $this->idInstitution), 'dbs_institution');
        print json_encode(array("status" => "success"));
    }

    public function parametrage_auto_generate_compte_etudiant() {
        $rs = new RecordSet();
        $res = $rs->sql('Select id, CONCAT(matricule, " | ",nom, " ",prenom) as etud from dbs_etudiant where idInstitution = ? and (idCompte = 0 or idCompte is null) ', $this->idInstitution);
        $this->load->model('journal_model');
        if ($res) {
            foreach ($res as $row) {
                $this->journal_model->etudiant_generate_compte($row->id, $row->etud);
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function parametrage_auto_generate_compte_personnel() {
        $rs = new RecordSet();
        $res = $rs->sql('Select id, concat(nom, " ", prenom) as personel from dbs_rh_personnel where idInstitution = ? and (idCompte = 0 or idCompte is null) ', $this->idInstitution);
        $this->load->model('journal_model');
        if ($res) {
            foreach ($res as $row) {
                $this->journal_model->personnel_generate_compte($row->id, $row->personel);
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function parametrage_ecriture_auto_save() {
        $rs = new RecordSet();
        $rs->update(array('compta_ecriture_auto' => $this->input->post("compta_ecriture_auto")), array('id' => $this->idInstitution), 'dbs_institution');
        print json_encode(array("status" => "success"));
    }

    public function parametrage_save($ajax = false) {
        $rs = new RecordSet();
        switch ($this->input->post("option")) {
            case 'cg':
                $gc = $this->input->post("idOption");
                $compte = $this->input->post("compte");
                $n = sizeof($gc);
                for ($i = 0; $i < $n; $i++) {
                    $data['idCompte'] = $compte[$i];
                    $rs->update(array('idCompte' => $compte[$i]), array('idCorrespondance' => $gc[$i], 'idInstitution' => $this->idInstitution), 'dbs_compta_correspondance_compte_institution');
                }
                break;
            case 'methodepaie':
                $gc = $this->input->post("idOption");
                $compte = $this->input->post("compte");
                $n = sizeof($gc);
                for ($i = 0; $i < $n; $i++) {
                    $data['idCompte'] = $compte[$i];
                    $rs->update(array('idCompte' => $compte[$i]), array('id' => $gc[$i]), 'dbs_finance_methode_paiement');
                }
                break;
            case 'bank':
                $gc = $this->input->post("idOption");
                $compte = $this->input->post("compte");
                $n = sizeof($gc);
                for ($i = 0; $i < $n; $i++) {
                    $data['idCompte'] = $compte[$i];
                    $rs->update(array('idCompte' => $compte[$i]), array('id' => $gc[$i]), 'dbs_finance_compte_bank');
                }
                break;
            case 'typedepense':
                $gc = $this->input->post("idOption");
                $compte = $this->input->post("compte");
                $n = sizeof($gc);
                for ($i = 0; $i < $n; $i++) {
                    $data['idCompte'] = $compte[$i];
                    $rs->update(array('idCompte' => $compte[$i]), array('id' => $gc[$i]), 'dbs_finance_type_depense');
                }
                break;
            case 'typepaierecu':
                $gc = $this->input->post("idOption");
                $compte = $this->input->post("compte");
                $n = sizeof($gc);
                for ($i = 0; $i < $n; $i++) {
                    $data['idCompte'] = $compte[$i];
                    $rs->update(array('idCompte' => $compte[$i]), array('id' => $gc[$i]), 'dbs_finance_type_paiement');
                }
                break;
            case 'elementsalaire':
                $gc = $this->input->post("idOption");
                $compte = $this->input->post("compte");
                $n = sizeof($gc);
                for ($i = 0; $i < $n; $i++) {
                    $data['idCompte'] = $compte[$i];
                    $rs->update(array('idCompte' => $compte[$i]), array('id' => $gc[$i]), 'dbs_salaire_element');
                }
                break;
            default:
                break;
        }
        print json_encode(array("status" => "success"));
    }

    public function parametrage_auto_gen_save($ajax = false) {
        $rs = new RecordSet();
        $idAuto = $this->input->post("idAuto");
        $isActivated = $this->input->post("isActivated");
        $typeop = $this->input->post("typeop");
        $n = sizeof($idAuto);
        for ($i = 0; $i < $n; $i++) {
            $data = array('isActivated' => $isActivated[$i], 'idTypeoperation' => $typeop[$i]);
            $rs->update($data, array('idAuto' => $idAuto[$i], 'idInstitution' => $this->idInstitution), 'dbs_compta_activation_auto_institution');
        }
        print json_encode(array("status" => "success"));
    }

    //ecriture comptable
    public function ecriture_comptable($ajax = FALSE) {
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $data['dd'] = date('01/m/Y');
        $data['df'] = date('t/m/Y');
        $data['option'] = '';
        $data['numpiece'] = $this->input->post("exercice");
        $data['numjournal'] = $this->input->post("numjournal");
        $data['codejournal'] = $this->input->post("codejournal");
        $data['typejournal'] = $this->input->post("typejournal");
        $data['exercice'] = $this->input->post("exercice");
        $data['typeop'] = $this->input->post("typeop");
        $data['reference'] = $this->input->post("reference");
        $data["rsTypeop"] = new RecordSet("Select id, libelle From dbs_compta_type_operation where idInstitution = ?", $this->idInstitution);
        $exercice = new RecordSet("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
        if ($ajax) {
            if ($exercice->numberRecord) {
                $data['rsExercice'] = $exercice;
                $obj = $exercice->resultObject;
                $data['exercice_en_cours'] = $obj[0];
                if ($rs->isAuthorized(9001)) {
                    if ($this->input->post("search") > 0) {
                        $data['dd'] = $this->input->post("dd");
                        $data['df'] = $this->input->post("df");
                        $data['option'] = $this->input->post("option");
                        $para = array($this->idInstitution, $this->input->post("exercice"), $rs->toDate($this->input->post("dd")), $rs->toDate($this->input->post("df")), '%' . $this->input->post("numjournal") . '%',
                            '%' . $this->input->post("codejournal") . '%', '%' . $this->input->post("numpiece") . '%', '%' . $this->input->post("reference") . '%', '%' . $this->input->post("typejournal") . '%');
                        $and = '';
                        if ($this->input->post("typeop") > 0) {
                            $para[] = $this->input->post("typeop");
                            $and .= ' and idTypeoperation = ? ';
                        }
                        if($this->input->post("option") =='nonconfirmer'){
                            $and .= ' and isConfirmed = 0 ';
                        }elseif ($this->input->post("option") =='confirmer') {
                            $and .= ' and isConfirmed = 1 ';
                        }
                        $data["dataset"] = $rs->sql('Select id, date_format(dateOperation,"%d/%m/%Y") as dateOperation, numjournal, libelle, code, montant, isConfirmed
                                                     from dbs_compta_journal where idInstitution = ? and idAnnee = ? and dateOperation between ? and ? and  numjournal like ? 
                                                     and code like ? and numpiece like ? and reference like  ? and typeJournal like ? 
                                                    ' . $and . ' order by id desc', $para);
                    } else {
                        $data["dataset"] = $rs->sql('Select id, date_format(dateOperation,"%d/%m/%Y") as dateOperation, numjournal, libelle, code, montant, isConfirmed
                                                     from dbs_compta_journal where idInstitution = ? order by id desc limit 0,50
                                                    ', $this->idInstitution);
                    }
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/ecriture_comptable', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["status"] = "current_exercice";
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/year_incorrect', $data, TRUE)));
            }
        }
    }

    public function ecriture_comptable_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(9001)) {
            $data["typeop"] = new RecordSet("Select id, libelle, code From dbs_compta_type_operation where idInstitution = ?", $this->idInstitution);
            $exercice = new RecordSet("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
            $data['rscompte'] = new RecordSet('Select cpt.id, idClasse, concat(numero, " | ", intitule) as compte, cl.libelle as classe '
                    . 'from dbs_compta_compte cpt, dbs_compta_compte_classe cl where cl.id=cpt.idClasse and cpt.idInstitution = ?', $this->idInstitution);
            $data['exercice'] = $exercice;
            $obj = $exercice->resultObject;
            $data['exercice_en_cours'] = $obj[0];
//            $frm = $rs->sql('select compta_journalFormno from dbs_institution where id = ?', $this->idInstitution);
//            $data['formNo'] = $frm[0]->compta_journalFormno;
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/ecriture_comptable_new', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ecriture_comptable_save() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "numjournal" => $this->input->post("formno"),
            "montant" => $rs->toNumeric($this->input->post("totaldebit")),
            "code" => $this->input->post("code"),
            "reference" => $this->input->post("reference"),
            "numpiece" => $this->input->post("numpiece"),
            "dateOperation" => $rs->toDate($this->input->post("dateoperation")),
            "idTypeoperation" => $this->input->post("typejournal"),
            "typeJournal" => $this->lang->line('manuel'),
            "idAnnee" => $this->input->post("anneefiscale"),
            'createdBy' => element('idUser', $this->session->userdata('logdata')),
            "idInstitution" => $this->idInstitution
        );
        $id = $rs->insert($data, "dbs_compta_journal");
        if ($id) {
            $numjournal = $this->input->post("formno") . str_pad($id, 7, '0', STR_PAD_LEFT);
            $data = array('numjournal' => $numjournal);
            if ($this->input->post("numpiece") == '') {
                $data['numpiece'] = $id;
            }

            $rs->update($data, array('id' => $id), 'dbs_compta_journal');
            $compte = $this->input->post("compte");
            $debit = $this->input->post("debit");
            $credit = $this->input->post("credit");
            $n = sizeof($compte);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $compte[$i],
                    'debit' => $rs->toNumeric($debit[$i]),
                    'credit' => $rs->toNumeric($credit[$i])
                        ), 'dbs_compta_journal_detail');
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function ecriture_comptable_delete() {
        $rs = new RecordSet();
        $journal = $this->input->post("journal");
        if (sizeof($journal)) {
            $del_list = implode(',', $journal);
            $rs->query("Delete from dbs_compta_journal_trash where id in ($del_list)");
            $rs->query("Delete from dbs_compta_journal_detail_trash where idJournal in ($del_list)");

            $rs->query("Insert into dbs_compta_journal_trash (`id`,`numjournal`,`libelle`,`montant`,`code`,`reference`,`numpiece`,
                                                               `dateOperation`,`idTypeoperation`,`typeJournal`,`idAnnee`,`isConfirmed`,`createdBy`,
                                                               `createdOn`,`idInstitution`) 
                                                             SELECT `id`,`numjournal`,`libelle`,`montant`,`code`,`reference`,`numpiece`,
                                                                `dateOperation`,`idTypeoperation`,`typeJournal`,`idAnnee`,`isConfirmed`,`createdBy`,
                                                                `createdOn`,`idInstitution` from dbs_compta_journal where id in ($del_list)");
            $rs->query("Insert into dbs_compta_journal_detail_trash SELECT `idJournal`,`idCompte`,`debit`,`credit` FROM `dbs_compta_journal_detail` where idJournal in ($del_list)");

            $rs->query("Delete from dbs_compta_journal where id in ($del_list)");
            $rs->query("Delete from dbs_compta_journal_detail where idJournal in ($del_list)");
        }

        print json_encode(array("status" => "success"));
    }

    public function ecriture_comptable_edit($ajax = FALSE) {
        $this->load->helper('functions_helper');
        $rs = new RecordSet();
        if ($rs->isAuthorized(9001)) {
            $data["typeop"] = new RecordSet("Select id, libelle, code From dbs_compta_type_operation where idInstitution = ?", $this->idInstitution);
            $exercice = new RecordSet("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
            $data['rscompte'] = new RecordSet('Select cpt.id, idClasse, concat(numero, " | ", intitule) as compte, cl.libelle as classe '
                    . 'from dbs_compta_compte cpt, dbs_compta_compte_classe cl where cl.id=cpt.idClasse and cpt.idInstitution = ?', $this->idInstitution);
            $data['exercice'] = $exercice;
            $obj = $exercice->resultObject;
            $data['exercice_en_cours'] = $obj[0];
            $res = $rs->sql('Select * from dbs_compta_journal where id =?', $this->input->post("id"));
            $data['journal'] = $res[0];
            $data['journaldetail'] = $rs->sql('Select cpt.id, idClasse, concat(numero, " | ", intitule) as compte, cl.libelle as classe, debit, credit '
                    . 'From dbs_compta_journal_detail d, dbs_compta_compte cpt, dbs_compta_compte_classe cl '
                    . 'Where d.idCompte =cpt.id and cpt.idClasse = cl.id and d.idJournal = ?', $this->input->post("id"));
            $frm = $rs->sql('select compta_journalFormno from dbs_institution where id = ?', $this->idInstitution);
            $data['formNo'] = $frm[0]->compta_journalFormno;
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/ecriture_comptable_edit', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ecriture_comptable_view($ajax = FALSE) {
        $this->load->helper('functions_helper');
        $rs = new RecordSet();
        if ($rs->isAuthorized(9001)) {
            $data["typeop"] = new RecordSet("Select id, libelle From dbs_compta_type_operation where idInstitution = ?", $this->idInstitution);
            $exercice = new RecordSet("Select id, libelle From dbs_compta_annee_fiscale where idInstitution = ? and isActif = 1", $this->idInstitution);
            $data['rscompte'] = new RecordSet('Select cpt.id, idClasse, concat(numero, " | ", intitule) as compte, cl.libelle as classe '
                    . 'from dbs_compta_compte cpt, dbs_compta_compte_classe cl where cl.id=cpt.idClasse and cpt.idInstitution = ?', $this->idInstitution);
            $data['exercice'] = $exercice;
            $obj = $exercice->resultObject;
            $data['exercice_en_cours'] = $obj[0];
            $res = $rs->sql('Select j.id, j.numjournal, j.libelle, j.montant, j.code, j.reference, j.numpiece, date_format(j.dateOperation,"%d/%m/%Y") as dateOperation,'
                    . 'date_format(j.createdOn,"%d/%m/%Y") as createdOn, a.libelle as annee, t.libelle as typeop, u.nomPren as user, typeJournal '
                    . 'from dbs_compta_journal j, dbs_compta_type_operation t, dbs_compta_annee_fiscale a, dbs_sys_user u '
                    . 'where j.idTypeoperation =t.id and j.idAnnee =a.id and j.createdBy =u.id and j.id =?', $this->input->post("id"));
            $data['journal'] = $res[0];
            $data['journaldetail'] = $rs->sql('Select cpt.id, idClasse, concat(numero, " | ", intitule) as compte, cl.libelle as classe, debit, credit '
                    . 'From dbs_compta_journal_detail d, dbs_compta_compte cpt, dbs_compta_compte_classe cl '
                    . 'Where d.idCompte =cpt.id and cpt.idClasse = cl.id and d.idJournal = ?', $this->input->post("id"));
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/ecriture_comptable_view', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function ecriture_comptable_confirm() {
        $rs = new RecordSet();
        $journal = $this->input->post("journal");
        if (sizeof($journal)) {
            $idUser = element('idUser', $this->session->userdata('logdata'));
            $conf_list = implode(',', $journal);
            $rs->query("Update dbs_compta_journal set isConfirmed = 1, updatedBy = $idUser where id in ($conf_list)");
        }
        print json_encode(array("status" => "success"));
    }

    public function ecriture_comptable_update() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "montant" => $rs->toNumeric($this->input->post("totaldebit")),
            "code" => $this->input->post("code"),
            "reference" => $this->input->post("reference"),
            "numpiece" => $this->input->post("numpiece"),
            "dateOperation" => $rs->toDate($this->input->post("dateoperation")),
            "idTypeoperation" => $this->input->post("typejournal"),
            "typeJournal" => $this->lang->line('manuel'),
            "idAnnee" => $this->input->post("anneefiscale"),
            'updatedBy' => element('idUser', $this->session->userdata('logdata')),
        );
        $id = $this->input->post("id");
        $status = $rs->update($data, array('id' => $id), "dbs_compta_journal");
        if ($status) {
            $rs->query('Delete from dbs_compta_journal_detail where idJournal = ?', $id);
            $compte = $this->input->post("compte");
            $debit = $this->input->post("debit");
            $credit = $this->input->post("credit");
            $n = sizeof($compte);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $compte[$i],
                    'debit' => $rs->toNumeric($debit[$i]),
                    'credit' => $rs->toNumeric($credit[$i])
                        ), 'dbs_compta_journal_detail');
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function ecriture_comptable_fiche_imputation() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $this->load->helper('functions_helper');
        $res = $rs->sql('Select j.id, j.numjournal, j.libelle, j.montant, j.code, j.reference, j.numpiece, date_format(j.dateOperation,"%d/%m/%Y") as dateOperation,'
                . 'date_format(j.createdOn,"%d/%m/%Y") as createdOn, a.libelle as annee, t.libelle as typeop, u.nomPren as user, typeJournal '
                . 'from dbs_compta_journal j, dbs_compta_type_operation t, dbs_compta_annee_fiscale a, dbs_sys_user u '
                . 'where j.idTypeoperation =t.id and j.idAnnee =a.id and j.createdBy =u.id and j.id =?', $this->input->post("id"));
        $journal = $res[0];
        $journal_detail = $rs->sql('Select numero, intitule, debit, credit From dbs_compta_journal_detail d, dbs_compta_compte cpt Where d.idCompte =cpt.id and d.idJournal = ?', $this->input->post("id"));
        $table = $tbody = '';

        if ($journal_detail) {
            $td = $tc = 0;
            foreach ($journal_detail as $row) {
                $d = '-';
                $c = '-';
                if ($row->debit > 0) {
                    $td += $row->debit;
                    $d = gl_format_number($row->debit);
                } else {
                    $tc += $row->credit;
                    $c = gl_format_number($row->credit);
                }

                $tbody .= '<tr><td class="al">' . $row->numero . '</td><td class="al">' . $row->intitule . '</td><td class="ar">' . $d . '</td><td class="ar">' . $c . '</td></tr>';
            }
            $tbody .= '<tr><td colspan="2" class="ar"><b>' . $this->lang->line('total') . '</b> </td><td class="ar" ><b>' . gl_format_number($td) . '</b></td><td class="ar" ><b>' . gl_format_number($tc) . '</b></td></tr>';
        }
        $table = '<table> 
                    <thead>
                        <tr>
                            <th class="al">' . $this->lang->line('numero') . '</th>
                            <th style="width:300px;" class="al">' . $this->lang->line('intitule') . '</th>
                            <th style="width:140px;" class="ar">' . $this->lang->line('montantdebit') . '</th>
                            <th style="width:150px;" class="ar">' . $this->lang->line('montantcredit') . '</th>
                       </tr>
                    </thead>
                    <tbody>   
                    ' . $tbody . '
                    </tbody>
                </table>
                     ';
        $journal_header = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #777777;">
                            <div style="float:left;height:15px; width:63%;" ><b>' . $this->lang->line('numjournal') . '</b><div style="margin-top:-20px; margin-left:80px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->numjournal . '</div></div>
                            <div style="height:20px; margin-top:0px; float:right; width:35%"><b>' . $this->lang->line('exercice') . '</b><div style="margin-top:-20px; margin-left:70px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->annee . '</div></div>
                                <div style="float:left;height:15px; margin-top:15px; width:63%;" ><b>' . $this->lang->line('libelle') . '</b><div style="margin-top:-20px; margin-left:50px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->libelle . '</div></div>
                            <div style="height:20px; float:right; margin-top:0px; width:35%"><b>' . $this->lang->line('dateenreg') . '</b><div style="margin-top:-20px; margin-left:90px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->createdOn . '</div></div>
                                <div style="float:left;height:15px; margin-top:15px; width:63%;" ><b>' . $this->lang->line('reference') . '</b><div style="margin-top:-20px; margin-left:80px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->reference . '</div></div>
                            <div style="height:20px; float:right; margin-top:0px; width:35%"><b>' . $this->lang->line('dateoperation') . '</b><div style="margin-top:-20px; margin-left:115px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->dateOperation . '</div></div>
                                <div style="float:left;height:15px; margin-top:15px; width:63%;" ><b>' . $this->lang->line('enregby') . '</b><div style="margin-top:-20px; margin-left:120px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->user . '</div></div>
                            <div style="height:20px; float:right; margin-top:0px; width:35%"><b>' . $this->lang->line('numpiece') . '</b><div style="margin-top:-20px; margin-left:60px; height:0px; width:100%; border-bottom:1px dotted #000;" >: ' . $journal->numpiece . '</div></div>
                    </div>
                   ';

        $title = $this->koriss_report->get_rpt_title($this->lang->line('ficheimputa'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));
        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($journal_header);
        $this->koriss_report->addContent($table . '<div style = " width:100%; margin-top:45px; text-align:right; margin-bottom:100px;">' . $this->lang->line('leresponsable') . ' </div>');
        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    //compte
    public function compte_list($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9004)) {
                $data['classe'] = new RecordSet('Select id, concat(libelle, " : ", description) as classe from dbs_compta_compte_classe where idInstitution = ?', $this->idInstitution);
                $data["compte"] = $rs->sql('Select cp.id, intitule, numero, cl.libelle as classe  from dbs_compta_compte cp, dbs_compta_compte_classe cl  where cp.idClasse =cl.id AND cp.idInstitution=? order by numero', $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/compte_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function compte_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9004)) {
                $data['classe'] = new RecordSet('Select id, concat(libelle, " : ", description) as classe from dbs_compta_compte_classe where idInstitution = ?', $this->idInstitution);
                $data['compte'] = new RecordSet('Select id, idClasse, concat(numero, " | ", intitule) as compte from dbs_compta_compte where idInstitution = ?', $this->idInstitution);
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="compte_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/compte_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function compte_validate() {
        $rs = new RecordSet();
        $res = $rs->sql('select id from dbs_compta_compte where numero = ? and id != ? and idInstitution= ?', array($this->input->post("numero"), $this->input->post("id"), $this->idInstitution));
        if ($res) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    public function compte_save() {
        $rs = new RecordSet();
        $data = array(
            "numero" => $this->input->post("numero"),
            "intitule" => $this->input->post("intitule"),
            "idClasse" => $this->input->post("classe"),
            "repportNouveau" => $this->input->post("repportNouveau"),
            "idInstitution" => $this->idInstitution
        );
        if ($this->input->post("compte_parent") > 0) {
            $data['idParent'] = $this->input->post("compte_parent");
        }
        $status = $rs->insert($data, "dbs_compta_compte");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function compte_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9004)) {
                $res = $rs->sql("Select * from dbs_compta_compte where id = ? ", $this->input->post("id"));
                if ($res) {
                    $data['classe'] = new RecordSet('Select id, concat(libelle, " : ", description) as classe from dbs_compta_compte_classe where idInstitution =?', $this->idInstitution);
                    $data['rscompte'] = new RecordSet('Select id, idClasse, concat(numero, " | ", intitule) as compte from dbs_compta_compte where idInstitution = ?', $this->idInstitution);
                    $data['compte'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="compte_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/compte_edit', $data, TRUE), "footer" => $footer));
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

    public function compte_update() {
        $rs = new RecordSet();
        $idInstitution = $this->idInstitution;
        $data = array(
            "numero" => $this->input->post("numero"),
            "intitule" => $this->input->post("intitule"),
            "repportNouveau" => $this->input->post("repportNouveau"),
            "idClasse" => $this->input->post("classe"),
        );
        if ($this->input->post("compte_parent") > 0) {
            $data['idParent'] = $this->input->post("compte_parent");
        }
        $status = $rs->update($data, array('id' => $this->input->post("id")), "dbs_compta_compte");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function compte_pdf() {
        $rs = new RecordSet();
        $this->load->library('koriss_report');
        $para = array($this->idInstitution);
        if ($this->input->post("compteDu") > 0 && $this->input->post("compteAu") > 0) {
            $and = ' AND cp.numero*1 between ? and ? ';
            $para[] = $this->input->post("compteDu");
            $para[] = $this->input->post("compteAu");
        } elseif ($this->input->post("compteDu") > 0 && !$this->input->post("compteAu") > 0) {
            $and = ' AND cp.numero like ? ';
            $para[] = $this->input->post("compteDu") . '%';
        }

        $res = $rs->sql('Select cp.id, intitule, numero, cl.libelle as classe  from dbs_compta_compte cp, dbs_compta_compte_classe cl  '
                . 'where cp.idClasse =cl.id and cp.idInstitution = ? ' . $and . ' order by numero, cp.intitule ', $para);

        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
        $fields[1] = array("property" => "style='text-align:left; width:150px;'", "value" => "numero");
        $fields[2] = array("property" => "style='text-align:left;'", "value" => "intitule");
        $fields[3] = array("property" => "style='text-align:left;'", "value" => "classe");

        $header[0] = array("property" => "", "value" => "#");
        $header[1] = array("property" => "style='text-align:left; '", "value" => $this->lang->line('numero'));
        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('intitule'));
        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('classe'));

        $table = $this->koriss_report->generate_table($res, $fields, $header, 'class = "table table-bordered"');

        $title = $this->koriss_report->get_rpt_title($this->lang->line('plancomptable'));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));


        $title = $this->koriss_report->get_rpt_title($this->lang->line("plancomptable"));
        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

        $this->koriss_report->set_html_header_footer();
        $this->koriss_report->addContent($rpt_date);
        $this->koriss_report->addContent($title);
        $this->koriss_report->addContent($table);

        $r = $this->koriss_report->generate_pdf();
        print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
    }

    //classe
    public function classe_list($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9005)) {
                $data["dataset"] = $rs->sql("Select * from dbs_compta_compte_classe where idInstitution = ?", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/classe_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function classe_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9005)) {
                $res = $rs->sql("Select * from dbs_compta_compte_classe where id = ? ", $this->input->post("id"));
                if ($res) {
                    $data['classe'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="classe_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/classe_edit', $data, TRUE), "footer" => $footer));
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

    public function classe_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9005)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="classe_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/plan/classe_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function classe_save() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "description" => $this->input->post("description"),
            "idInstitution" => $this->idInstitution
        );
        $status = $rs->insert($data, "dbs_compta_compte_classe");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function classe_update() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "description" => $this->input->post("description")
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_compta_compte_classe');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    //annee fiscale ou exercice
    public function annee_fiscale_list($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9002)) {
                $data['dataset'] = $rs->sql("Select id,isActif, libelle, date_format(dateDebut,'%d/%m/%Y') as dateDebut, date_format(dateFin,'%d/%m/%Y') as dateFin from dbs_compta_annee_fiscale where idInstitution = ?", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/annee_fiscale_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function annee_fiscale_change_status() {
        $rs = new RecordSet();
        $rs->query('Update dbs_compta_annee_fiscale set isActif = 0 where isActif = 1');
        $status = $rs->update(array('isActif' => $this->input->post("status")), array('id' => $this->input->post("id")), 'dbs_compta_annee_fiscale');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function annee_fiscale_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9002)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                           <button class="btn btn-primary" onclick="anneefiscale_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/annee_fiscale_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function annee_fiscale_save() {
        $rs = new RecordSet();
        $res = $rs->sql('Select id from dbs_compta_annee_fiscale where libelle = ?', $this->input->post("libelle"));
        if ($res) {
            print json_encode(array("status" => "fail"));
        } else {
            $idInstitution = $this->idInstitution;
            $data = array(
                "libelle" => $this->input->post("libelle"),
                "dateDebut" => $rs->toDate($this->input->post("datedebut")),
                "dateFin" => $rs->toDate($this->input->post("datefin")),
                "idInstitution" => $idInstitution
            );
            $status = $rs->insert($data, "dbs_compta_annee_fiscale");
            if ($status) {
                if ($this->input->post("closecurrentyear") > 0) {
                    $idAnnee = $this->close_annee_fiscal();
                    if ($idAnnee) {
                        if ($this->input->post("reportnouveau") > 0) {
                            $res = $this->exec_report_a_nouveau($idAnnee, $status);
                        }
                    }
                }
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    function close_annee_fiscal(){
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_compta_annee_fiscale where isClosed = 0 and isActif = 1 order by id desc ');
        if($res){
            $idAnnee = $res[0]->id;
            $data = array(
                'isClosed' => 1,
                'updatedOn' => date('Y-m-d'),
                'updatedBy' => element('idUser', $this->session->userdata('logdata'))
            );
            $rs->update($data, array('id'=>$idAnnee), 'dbs_compta_annee_fiscale');
            return $idAnnee;
        } else {
            return 0;
        }
    }
    
    function exec_report_a_nouveau($oldYear, $newYear){
        $rs = new RecordSet();
        $iduser = element('idUser', $this->session->userdata('logdata'));
        $sql = 'Insert  Into dbs_compta_compte_ob(idAnnee, idCompte, updatedBy, debit, credit)
                  select '.$newYear.' as idAnnee, idCompte, '.$iduser.' as updatedBy, if(solde>0,solde,0) as debit, if(solde<0,-solde,0) as credit
                    from  (SELECT sum(debit)-sum(credit)+ ifnull((Select ob.debit-ob.credit from dbs_compta_compte_ob ob where ob.idAnnee=j.idAnnee And ob.idCompte = d.idCompte),0) as solde, idCompte
                            from dbs_compta_journal_detail d, dbs_compta_journal j
                            where j.isConfirmed= 1 and d.idJournal=j.id and j.idAnnee = ?
                            Group By idCompte) as tab
                ';
        return $rs->query($sql, array($oldYear));
    }

    //type operation
    public function type_operation_list($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9006)) {
                $data['dataset'] = $rs->sql("Select * from dbs_compta_type_operation where  idInstitution = ?", $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/type_operation_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_operation_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9006)) {
                $para = array($this->input->post("id"));
                $res = $rs->sql("Select * from dbs_compta_type_operation where id = ?", $para);
                if ($res) {
                    $data['typeop'] = $res[0];
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="typeop_conf_update()">' . $this->lang->line('save') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/type_operation_edit', $data, TRUE), "footer" => $footer));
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

    public function type_operation_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(9006)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="typeop_conf_save()">' . $this->lang->line('save') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/comptabilite/type_operation_new', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function type_operation_save() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "code" => $this->input->post("code"),
            "idInstitution" => $this->idInstitution
        );
        $status = $rs->insert($data, "dbs_compta_type_operation");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function type_operation_update() {
        $rs = new RecordSet();
        $data = array(
            "libelle" => $this->input->post("libelle"),
            "code" => $this->input->post("code"),
        );
        $status = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_compta_type_operation');
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

}

//end of class
