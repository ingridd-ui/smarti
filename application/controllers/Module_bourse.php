<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Module_bourse extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : 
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
        $this->lang->load("module_bourse", $this->session->userdata('language'));
        $this->load->helper('functions_helper');
        $this->idInstitution = $this->session->userdata('idInstitution');
    }
    
    ///
    public function datatable_facture() {
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $rs = new RecordSet();
        $para = array();
        $and = '';
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and f.dateFact between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }
        if ($this->input->post("partenaire") > 0) {
            $para[] = $this->input->post("partenaire");
            $and .= ' and f.idClient = ? ';
        }
        if ($this->input->post("transaction") !== '') {
            $para[] = $this->input->post("transaction");
            $and .= ' and f.isConfirmed = ? ';
        }
        if ($this->input->post("optionreglement") == 'facimpayer') {
            $and .= ' and f.montantNet  > montantPayer ';
        } elseif ($this->input->post("optionreglement") == 'facpayer') {
            $and .= ' and f.montantNet  = montantPayer ';
        }
        
        $select = ' numFacture, (f.montantNet -f.montantPayer) as reste, f.montantPayer, p.nom as client, date_format(f.dateFact,"%d/%m/%Y") as dateFact, f.id, f.montantNet,f.isConfirmed ';
        $from_where = ' from dbs_facture_client f, dbs_bourse_partenaire p
                      where f.idClient = p.id ' . $and . ' order by f.id DESC ';
       
        if (!empty($this->input->post('search')['value'])) {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $from_where = ' from dbs_facture_client f, dbs_bourse_partenaire p
                      where f.idClient = p.id ' . $and . ' and (numFacture like ? or p.nom like ? or date_format(f.dateFact,"%d/%m/%Y") like ?) order by f.id DESC ';
        }

        $data = array();
        $dt = $rs->getDatatable($start, $length, $select, $from_where, $para);
        if ($dt['res']) {
            $i = 1;
            foreach ($dt['res'] as $r) {
                $edit = ' onclick="facture_edit(' . $r->id . ')" ';
                $valider = ' onclick="conf_facture_confirm(this)" ';
                $delete = ' onclick="facture_conf_delete(this)" ';
                $statut = '<span class="label vd_bg-red append-icon fr">A VALIDE</span>';
                if ($r->isConfirmed) {
                    $statut = '<span class="label vd_bg-green append-icon fr">VALIDE</span>';
                    $edit = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                    $valider = ' class="disabled" ';
                } 
                if ($r->montantPayer != 0) {
                    $edit = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                }

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a data-id="' . $r->id . '" onclick="etatfacture_getpdf(' . $r->id . ')" href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('impression') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a data-id="' . $r->id . '" onclick="factutre_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('viewdetail') . '</a></li>
                                    <li><a data-id="' . $r->id . '" href="javascript:" ' . $edit . '><i class="fa fa-edit"></i> ' . $this->lang->line('modification') . '</a></li>
                                    <li><a data-id="' . $r->id . '" id="btn_conf_facture_' . $r->id . '"  href="javascript:" ' . $valider . '><i class="fa fa-thumbs-up"></i> ' . $this->lang->line('validation') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a data-montant ="' . $r->montantNet . '" data-id ="' . $r->id . '" title="' . $this->lang->line('delete') . '" id="btn_del_facture_' . $r->id . '"  href="javascript:" ' . $delete . '><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->dateFact,
                    $r->numFacture . $statut,
                    $r->client,
                    '<div class="ar">' . gl_format_number($r->montantPayer) . '</div>',
                    '<div class="ar">' . gl_format_number($r->reste) . '</div>',
                    '<div class="ar">' . gl_format_number($r->montantNet) . '</div>',
                    '<div class="ac">' . $btn . '</div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $dt['recordsTotal'],
            "recordsFiltered" => $dt['recordsTotal'],
            "data" => $data
        );
        echo json_encode($output);
    }

    public function facture_excel() {
        $this->load->library('excel');
        $f = $this->excel->create_file();
        $rs = new RecordSet();
        $para = array();
        $and = '';
        if ($this->input->get("dd") != '' && $this->input->get("df") != '') {
            $and .= ' and f.dateFact between ? and ? ';
            $para[] = $rs->toDate($this->input->get("dd"));
            $para[] = $rs->toDate($this->input->get("df"));
        }
        if ($this->input->get("partenaire") > 0) {
            $para[] = $this->input->get("partenaire");
            $and .= ' and f.idClient = ? ';
        }
        if ($this->input->get("transaction") !== '') {
            $para[] = $this->input->get("transaction");
            $and .= ' and f.isConfirmed = ? ';
        }
        if ($this->input->get("optionreglement") == 'facimpayer') {
            $and .= ' and f.montantNet  > montantPayer ';
        } elseif ($this->input->get("optionreglement") == 'facpayer') {
            $and .= ' and f.montantNet  = montantPayer ';
        }
        $dataset = $rs->sql('Select f.*, (f.montantNet -f.montantPayer) as restePayer, p.nom as client, date_format(f.dateFact,"%d/%m/%Y") as dateFact
                                         from dbs_facture_client f, dbs_bourse_partenaire p where f.idClient = p.id ' . $and . ' order by f.id DESC ', $para);
            
        $head = array($this->lang->line("date"), $this->lang->line('numfacture'), 'IFU', 'RS', 'Tel.', 'Email', 'Adresse', $this->lang->line('montanttotal'), $this->lang->line('montantremise'), $this->lang->line('netcommercial'), $this->lang->line('montanttva'), $this->lang->line('montantttc'), $this->lang->line('montantbic'), $this->lang->line('montantnetpayer'), 'Montant payé', 'Reste à payé');
        $f->add_sheet($dataset, array("dateFact", "numFacture", 'numReg', 'client', 'tel', 'email', 'adresse', 'montantBrut', 'montantRemise', 'montantHT', 'montantTVA', 'montantTTC', 'montantBic', 'montantNet', 'montantPayer', 'restePayer'), $head, 65, 1);
        $f->save();
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=export_list' . '.xls');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        ob_clean();
        flush();
        readfile($f->new_file_path);
        exit;
    }

    public function facturation($ajax = FALSE) {
        $this->load->helper('functions_helper');
        $data['displaymode'] = 'tabulaire';
        $rs = new RecordSet();
        $data['dd'] = $this->input->post("dd");
        $data['df'] = $this->input->post("df");
        if (!$this->input->post("df")) {
            $data['dd'] = date('d/m/Y', strtotime("-1 year"));
            $data['df'] = gmdate('d/m/Y');
        }
        $data['partenaire'] = $this->input->post("partenaire");
        $data['transaction'] = $this->input->post("transaction");
        $data['optionreglement'] = $this->input->post("optionreglement");
        $data['responsable'] = $this->input->post("responsable");
        $data['rsPartenaire'] = new RecordSet("Select id, nom, tel  from dbs_bourse_partenaire where isDeleted = 0 ");

        if ($this->input->post("displaymode") == 'pdf') {
            $para = array();
            $and = '';
            if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
                $and .= ' and f.dateFact between ? and ? ';
                $para[] = $rs->toDate($this->input->post("dd"));
                $para[] = $rs->toDate($this->input->post("df"));
            }
            if ($this->input->post("client") > 0) {
                $para[] = $this->input->post("client");
                $and .= ' and f.idClient = ? ';
            }
            if ($this->input->post("partenaire") > 0) {
                $para[] = $this->input->post("partenaire");
                $and .= ' and clt.idPartenaire = ? ';
            }
            if ($this->input->post("transaction") !== '') {
                $para[] = $this->input->post("transaction");
                $and .= ' and f.isConfirmed = ? ';
            }
            if ($this->input->post("optionreglement") == 'facimpayer') {
                $and .= ' and f.montantNet  > montantPayer ';
            } elseif ($this->input->post("optionreglement") == 'facpayer') {
                $and .= ' and f.montantNet  = montantPayer ';
            }
            $data['dataset'] = $rs->sql('Select numFacture, (f.montantNet -f.montantPayer) as restePayer, montantRemise, f.montantPayer, p.nom as client, date_format(f.dateFact,"%d/%m/%Y") as dateFact, f.id, f.montantNet,f.isConfirmed
                                         from dbs_facture_client f, dbs_bourse_partenaire p where f.idClient = p.id ' . $and . ' order by f.id DESC ', $para);
            
            $data['displaymode'] = 'pdf';
            $this->load->library('koriss_report');
            $amounttotal = 0;
            $totalpayer = 0;
            $totalreste = 0;
            $totalremise = 0;
            $this->load->helper('functions_helper');
            if ($data['dataset']) {
                foreach ($data['dataset'] as $row) {
                    $amounttotal += $row->montantNet;
                    $totalpayer += $row->montantPayer;
                    $totalreste += $row->restePayer;
                    $totalremise += $row->montantRemise;
                    $row->montantPayer = gl_format_number($row->montantPayer);
                    $row->montantNet = gl_format_number($row->montantNet);
                    $row->restePayer = gl_format_number($row->restePayer);
                    $row->montantRemise = gl_format_number($row->montantRemise);
                }
            }
            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "dateFact");
            $fields[2] = array("property" => "style='text-align:left;'", "value" => "numFacture");
            $fields[3] = array("property" => "style='text-align:left;'", "value" => "client");
            $fields[4] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montantRemise");
            $fields[5] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "restePayer");
            $fields[6] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montantPayer");
            $fields[7] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montantNet");

            $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
            $header[1] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line("date"));
            $header[2] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('numfacture'));
            $header[3] = array("property" => "style='text-align:left;width:250px;'", "value" => $this->lang->line('client'));
            $header[4] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('montantremise'));
            $header[5] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('resteapayer'));
            $header[6] = array("property" => "style='text-align:right;width:100px;'", "value" => $this->lang->line('montantrecu'));
            $header[7] = array("property" => "style='text-align:right;width:100px; '", "value" => $this->lang->line('montanttotal'));

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $div = '<div style="width:305px; float:right; margin-top:10px; background:#f5f5f5;">
                                <table style="width:100%;">
                                     <tr>
                                         <td class="ar"><b>MONTANT TOTAL</b></td>
                                         <td style="width: 120px;" class="ar"><b>' . gl_format_number($amounttotal) . '</b></td>
                                     </tr>
                                     <tr>
                                         <td class="ar"><b>TOTAL VERSEMENT</b></td>
                                         <td class="ar"><b>' . gl_format_number($totalpayer) . '</b></td>
                                     </tr>
                                     <tr>
                                         <td class="ar"><b>TOTAL CREANCE</b></td>
                                         <td class="ar"><b>' . gl_format_number($totalreste) . '</b></td>
                                     </tr>
                                     <tr>
                                         <td class="ar"><b>TOTAL REMISE</b></td>
                                         <td class="ar"><b>' . gl_format_number($totalremise) . '</b></td>
                                     </tr>
                                </table>
                            </div>
                         ';
            $divpara = '
                <table style="width:100%;  margin-top:10px; background:#f5f5f5; margin-bottom: 10px; ">
                    <tr>
                        <td colspan="4">PARAMETRE DE RECHERCHE UTILISE</td>
                    </tr>
                    <tr>
                        <td style="width: 150px;">Période</td><td style="width: 300px;">' . $this->input->post("dd") . ' - ' . $this->input->post("df") . '</td > <td style="width: 150px;">Transaction</td><td style="width: 400px;">' . $this->input->post("transactiontxt") . '</td>
                    </tr>
                    <tr>
                        <td>Option règlement</td><td>' . $this->input->post("optionreglementtxt") . '</td> <td>Responsable</td><td>' . $this->input->post("responsabletxt") . '</td>
                    </tr>
                </table>';
            $title = $this->koriss_report->get_rpt_title($this->lang->line("listefacture") . '<br/> ' . gmdate('d/m/Y H:i'));
            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($divpara . $table);
            $this->koriss_report->addContent($div);
            $r = $this->koriss_report->generate_pdf();
            $data['url'] = $this->koriss_report->furl . '?' . date('Ymdhis');
        }
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/facture_list', $data, TRUE)));
        }
    }

    public function facture_new($ajax = FALSE) {
        $rs = new RecordSet();
        $data['antidater'] = ($rs->isAuthorized(4)) ? '' : 'readonly';
        $data['disable_dp'] = ($rs->isAuthorized(4)) ? 'datepicker' : '';
        $data['tva'] = 18;
        $data['bic'] = 2;
        $data['rsPartenaire'] = new RecordSet("Select id, nom, tel  from dbs_bourse_partenaire where isDeleted = 0 ");
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/facture_new', $data, TRUE)));
        }
    }

    public function facture_confirm() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "updatedBy" => $this->session->userdata('idUser'),
            "isConfirmed" => 1
        );
        $res = $rs->update($data, array("id" => $id), "dbs_facture_client");
        if ($res) {
           // $this->load->model('journal_model');
           // $this->journal_model->facture_client_auto_gen($id);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function facture_view($ajax = FALSE) {
        $rs = new RecordSet();
        $this->load->helper('functions_helper');
        $id = $this->input->post("id");
        $res = $rs->sql('Select f.*, p.nom as client, date_format(f.dateFact,"%d/%m/%Y") as dateFact from dbs_facture_client f, dbs_bourse_partenaire p
                      where f.idClient = p.id and f.id = ? order by f.id DESC ', $id);
        if ($ajax) {
            if ($res) {
                $data['facture'] = $res[0];
                $data['facture_detail'] = $rs->sql('SELECT i.*, be.montant as bem, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, bc.montantSubvention as montant, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe
                         from ((dbs_inscription i, dbs_bourse b,  dbs_bourse_classe bc, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite) left outer join dbs_facture_bourse_etudiant be on be.idFiliere = i.idFiliere and be.idEtudiant  = i.idEtudiant and be.idAnnee = i.idAnnee
                         Where i.idFacture = ? and bc.idBourse = b.id and bc.idFiliere = i.idFiliere and bc.idNiveau = i.idNiveau and bc.idSpecialite = i.idSpecialite and bc.idTypeinscription = i.idTypeinscription and b.idPartenaire = ? and i.idBourse = b.id and n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id  ORDER BY i.createdOn DESC', 
                        array($data['facture']->id, $data['facture']->idClient));
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/facture_view', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('general/edit_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function facture_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $data['antidater'] = ($rs->isAuthorized(4)) ? '' : 'readonly';
        $data['disable_dp'] = ($rs->isAuthorized(4)) ? 'datepicker' : '';
        $this->load->helper('functions_helper');
        $data['tva'] = 18;
        $data['bic'] = 2;
        $id = $this->input->post("id");
        $res = $rs->sql('Select f.*, p.nom as client, date_format(f.dateFact,"%d/%m/%Y") as dateFact from dbs_facture_client f, dbs_bourse_partenaire p
                      where f.idClient = p.id and f.id = ? order by f.id DESC ', $id);
        if ($ajax) {
            if ($res) {
                $data['facture'] = $res[0];
                $data['facture_detail'] = $rs->sql('SELECT i.*, be.montant as bem, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, bc.montantSubvention as montant, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe
                         from ((dbs_inscription i, dbs_bourse b,  dbs_bourse_classe bc, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite) left outer join dbs_facture_bourse_etudiant be on be.idFiliere = i.idFiliere and be.idEtudiant  = i.idEtudiant and be.idAnnee = i.idAnnee
                         Where (i.idFacture is null or i.idFacture = ?) and bc.idBourse = b.id and bc.idFiliere = i.idFiliere and bc.idNiveau = i.idNiveau and bc.idSpecialite = i.idSpecialite and bc.idTypeinscription = i.idTypeinscription and b.idPartenaire = ? and i.idBourse = b.id and n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id  ORDER BY i.createdOn DESC', 
                        array($data['facture']->id, $data['facture']->idClient));
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/facture_edit', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('general/edit_404', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    function generate_num_facture() {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_institution where id = ? ", $this->idInstitution);
        $numero = '';
        $mois = ($res[0]->prefixeMois) ? '/' . date('m') : '';
        $annee = ($res[0]->prefixeAnnee) ? '/' . date('Y') : '';
        if ($tva > 0 || $res[0]->num_serie_facture_client_unique) {
            $rs->query("Update dbs_institution set num_serie_facture_client_tva = num_serie_facture_client_tva + 1");
            $numero = str_pad($res[0]->num_serie_facture_client_tva, $res[0]->str_pad, '0', STR_PAD_LEFT) . '/' . $res[0]->frmFacttva . $mois . $annee;
        } else {
            $rs->query("Update dbs_institution set num_serie_facture_client_sans_tva = num_serie_facture_client_sans_tva + 1");
            $numero = str_pad($res[0]->num_serie_facture_client_sans_tva, $res[0]->str_pad, '0', STR_PAD_LEFT) . '/' . $res[0]->frmFactsanstva . $mois . $annee;
        }
        return $numero;
    }
    
    public function facture_save() {
        $rs = new RecordSet();
        $etudiant = $this->input->post("etudiant");
        $filiere = $this->input->post("filiere");
        $annee = $this->input->post("annee");
        $montant = $this->input->post("montant");

        $data = array(
            "numFacture" => $rs->auto_gen_serial_number('prefixeFctclt', 'numFctclt'),
            "dateFact" => $rs->toDate($this->input->post("date")),
            "idClient" => $this->input->post("partenaire"),
            "objetFacture" => $this->input->post("objet"),
            "montantBrut" => $rs->toNumeric($this->input->post("montantBrut")),
            "montantRemise" => $rs->toNumeric($this->input->post("montantRemise")),
            "montantHT" => $rs->toNumeric($this->input->post("montantHT")),
            "montantTVA" => $rs->toNumeric($this->input->post("montantTVA")),
            "montantBic" => $rs->toNumeric($this->input->post("montantBIC")),
            "montantNet" => $rs->toNumeric($this->input->post("montantNet")),
            "createdBy" => $this->session->userdata('idUser'),
            "createdOn" => gmdate('Y-m-d H:i:s')
        );
        $res = $rs->insert($data, "dbs_facture_client");
        if ($res) {
            if ($etudiant) {
                $n = sizeof($etudiant);
                for ($i = 0; $i < $n; $i++) {
                    $data = array (
                        "idFacture" => $res,
                        "idAnnee" => $annee[$i],
                        "idEtudiant" => $etudiant[$i],
                        "idFiliere" => $filiere[$i],
                        "montant" => $rs->toNumeric($montant[$i])
                    );
                    $rs->insert($data, "dbs_facture_bourse_etudiant");
                    $rs->query('Update dbs_inscription set idFacture = ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array($res, $etudiant[$i], $annee[$i], $filiere[$i]));
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function facture_update() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $etudiant = $this->input->post("etudiant");
        $filiere = $this->input->post("filiere");
        $annee = $this->input->post("annee");
        $montant = $this->input->post("montant");

        $data = array(
            "dateFact" => $rs->toDate($this->input->post("date")),
            "objetFacture" => $this->input->post("objet"),
            "montantBrut" => $rs->toNumeric($this->input->post("montantBrut")),
            "montantRemise" => $rs->toNumeric($this->input->post("montantRemise")),
            "montantHT" => $rs->toNumeric($this->input->post("montantHT")),
            "montantTVA" => $rs->toNumeric($this->input->post("montantTVA")),
            "montantBic" => $rs->toNumeric($this->input->post("montantBIC")),
            "montantNet" => $rs->toNumeric($this->input->post("montantNet")),
            "updatedBy" => $this->session->userdata('idUser'),
            "createdOn" => gmdate('Y-m-d H:i:s')
        );
        $res = $rs->update($data, array('id' => $id), "dbs_facture_client");
        if ($res) {
            $rs->delete(array('idFacture' => $id), 'dbs_facture_bourse_etudiant');
            $rs->query('Update dbs_inscription set idFacture = NULL where idFacture = ? ', array($id));
            if ($etudiant) {
                $n = sizeof($etudiant);
                for ($i = 0; $i < $n; $i++) {
                    $data = array (
                        "idFacture" => $id,
                        "idAnnee" => $annee[$i],
                        "idEtudiant" => $etudiant[$i],
                        "idFiliere" => $filiere[$i],
                        "montant" => $rs->toNumeric($montant[$i])
                    );
                    $rs->insert($data, "dbs_facture_bourse_etudiant");
                    $rs->query('Update dbs_inscription set idFacture = ? where idEtudiant = ? and idAnnee = ? and idFiliere = ? ', array($id, $etudiant[$i], $annee[$i], $filiere[$i]));
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function facture_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->delete(array("id" => $id), "dbs_facture_client");
        if ($res) {
            $rs->delete(array('idFacture' => $id), 'dbs_facture_bourse_etudiant');
            $rs->query('Update dbs_inscription set idFacture = NULL where idFacture = ? ', array($id));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function facture_get_etudiant() {
        $rs = new RecordSet();
        $param = array($this->input->post("partenaire"));
        $res = $rs->sql('SELECT i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, bc.montantSubvention as montant, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe
                         from (dbs_inscription i, dbs_bourse b,  dbs_bourse_classe bc, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite 
                         Where i.idFacture is null and bc.idBourse = b.id and bc.idFiliere = i.idFiliere and bc.idNiveau = i.idNiveau and bc.idSpecialite = i.idSpecialite and bc.idTypeinscription = i.idTypeinscription and b.idPartenaire = ? and i.idBourse = b.id and n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id  ORDER BY i.createdOn DESC', $param);
        print json_encode(array("status" => "success", "records" =>$res));
    }
    
    public function facture_pdf() {
        $this->load->helper('functions_helper');
        $this->load->library('koriss_report');
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $rs = new RecordSet();
        $id = $this->input->post("idfacture");
        $interligne = $this->input->post("interligne");
        $res = $rs->sql('Select p.*, f.*,  CONCAT(e.nom, " ", e.prenom) as user, p.nom as client, date_format(f.dateFact,"%d/%m/%Y") as dateFact 
                        from dbs_facture_client f, dbs_bourse_partenaire p, dbs_sys_user u, dbs_rh_personnel e
                      where f.createdBy = u.id and u.idPersonnel = e.id and f.idClient = p.id and f.id = ? order by f.id DESC ', $id);
        if ($res) {
            $master = $res[0];
            $nrow = 2;
            $refcmd = '';

            $objetFacture = '';
            if ($master->objetFacture != '') {
                $objetFacture = '<div style="margin-bottom: 20px;"><u><b>OBJET:</b></u> <pre class="client_info" style="margin-top: -20px; margin-left: 60px;">' . $master->objetFacture . '</pre></div>';
            }
            $detail = $rs->sql('SELECT i.*, be.montant as bem, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, bc.montantSubvention as montant, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as classe
                         from ((dbs_inscription i, dbs_bourse b,  dbs_bourse_classe bc, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite) left outer join dbs_facture_bourse_etudiant be on be.idFiliere = i.idFiliere and be.idEtudiant  = i.idEtudiant and be.idAnnee = i.idAnnee
                         Where i.idFacture = ? and bc.idBourse = b.id and bc.idFiliere = i.idFiliere and bc.idNiveau = i.idNiveau and bc.idSpecialite = i.idSpecialite and bc.idTypeinscription = i.idTypeinscription and b.idPartenaire = ? and i.idBourse = b.id and n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id  ORDER BY i.idAnnee, i.idFiliere, i.idNiveau, i.idSpecialite, i.idTypeinscription ', 
                        array($master->id, $master->idClient));
            $table = '
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="ac">N°Ordre</th>
                            <th style="width: 350px;" class="al">Description</th>
                            <th style="width: 50px;" class="ac">Quantité</th>
                            <th style="width: 100px;" class="ar">P.Unitaire</th>
                            <th style="width: 100px;" class="ar">P.Total</th>
                        </tr>
                    </thead>
                    <tbody>';
            if($detail){
                $classe = '';
                $i =1;
                $first = true;
                $q = 1;
                $prix = 0;
                foreach ($detail as $row) {
                    if($row->classe != $classe){
                        $classe = $row->classe;
                        $prix = $row->bem;
                        if($first){
                            $first = false;
                        } else {
                            $table .= '</td><td class="ac">'.$q.'</td><td class="ar">'. gl_format_number($prix).'</td><td class="ar">'. gl_format_number($q*$prix).'</td></tr>';
                            $q = 1;
                        }
                        $table .= '
                            <tr>
                                <td style="'.$interligne.'" class="ac">'.$i++.'</td>
                                <td class="al"><b>'.$classe.'</b><br/>
                                 &nbsp;&nbsp;&nbsp;- &nbsp; '.$row->nompren.'<br/>
                            ';
                    } else {
                        $q++;
                        $table .= '&nbsp;&nbsp;&nbsp;- &nbsp; '.$row->nompren.'<br/>';
                    }
                }
                $table .= '</td><td class="ac">'.$q.'</td><td class="ar">'. gl_format_number($prix).'</td><td class="ar">'. gl_format_number($q*$prix).'</td></tr>';
            }
            $table .='</tbody></table>';
            $doita = '';
            if ($this->input->post("affichageclient") < 1) {
                $ville = ($master->ville !== '') ? '<b>' . $this->lang->line('ville') . ' : </b> ' . $master->ville : '';
                $top_div_1 = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                                <div style="float:left;height:15px; width:55%;" ><b>' . $this->lang->line('nomrs') . ' : </b> ' . $master->client . '</div>
                                <div style="height:20px; margin-top:0px; float:right; width:40%">' . $ville . '</div>
                               </div>';
                $doita = '<div style="width:100%; text-align:left;  margin-bottom:10px;"><b>' . $this->lang->line('doita') . ' </b> </div>' . $top_div_1;
            } else {
                $line2 = ($master->regimeimposition == '' || $master->devisionfiscale == '') ? '' : '<div class="client_info"><b>' . $this->lang->line('regimeimposition') . ' : </b> ' . $master->regimeimposition . ' / <b>' . $this->lang->line('devisionfiscale') . ' : </b> ' . $master->devisionfiscale . '</div>';
                $line1 = ($master->numReg == '' || $master->rccm == '') ? '' : '<div class="client_info" ><b>' . $this->lang->line('numreg') . ' : </b> ' . $master->numReg . ' / <b> ' . $this->lang->line('numrccm') . ' : </b> ' . $master->rccm . '</div>';
                $doita = '<div class="client_info" style="width:100%; text-align:left;  margin-bottom:10px; margin-top:20px;"><b><u>' . $this->lang->line('doita') . '</u></b> <b>' . $master->client . '</b></div>'
                        . '<div class="client_info" style="width:100%; text-align:left; padding-left:55px; padding-top:-10px; padding-bottom:10px;">'
                        . $line1 . $line2
                        . '<div class="client_info" >' . $master->bp . '</div>'
                        . '<pre class="client_info" style="margin-top:2px;">' . $master->adresse . '</pre></div>
                          ';
            }

            $top_div = '<div style="width:100%; text-align:right; margin-top:5px; margin-bottom:10px;">' . $this->config->item('etablissement_location').' le, ' . $master->dateFact . '</div>'
                    . '<div style="width:100%; text-align:center; margin-bottom:10px;"><b>FACTURE N°</b> ' . $master->numFacture . '</div>' . $refcmd
                    . $doita;
            $remise = '';
            if ($master->montantRemise > 0) {
                $nrow += 2;
                $remise = '
                    <tr>
                        <td class="ar"><b>' . mb_strtoupper($this->lang->line('montantremise')) . '</b></td>
                        <td class="ar"><b>' . gl_format_number($master->montantRemise) . '</b></td>
                    </tr>
                    <tr>
                        <td class="ar"><b>' . mb_strtoupper($this->lang->line('montantnet')) . '</b></td>
                        <td class="ar"><b>' . gl_format_number($master->montantHT) . '</b></td>
                    </tr>
                    ';
            }

            $tva = '';
            if ($master->montantTVA > 0) {
                $nrow += 2;
                $tva = '
                    <tr>
                        <td class="ar"><b>' . mb_strtoupper($this->lang->line('montanttva')) . '</b></td>
                        <td class="ar"><b>' . gl_format_number($master->montantTVA) . '</b></td>
                    </tr>
                    <tr>
                        <td class="ar"><b>' . mb_strtoupper($this->lang->line('montantttc')) . '</b></td>
                        <td class="ar"><b>' . gl_format_number($master->montantHT + $master->montantTVA) . '</b></td>
                    </tr>
                    ';
            }
            $bic = '';
            if ($master->montantBic > 0) {
                $nrow += 2;
                $bic = '
                    <tr>
                        <td class="ar"><b>' . mb_strtoupper($this->lang->line('montantbic')) . '</b></td>
                        <td class="ar"><b>' . gl_format_number($master->montantBic) . '</b></td>
                    </tr>
                    <tr>
                        <td class="ar"><b>' . mb_strtoupper($this->lang->line('montantnetpayer')) . '</b></td>
                        <td class="ar"><b>' . gl_format_number($master->montantNet) . '</b></td>
                    </tr>
                    ';
            }

            $bottom_div = '<div style="width:270px; float:right; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td class="ar"><b>' . mb_strtoupper($this->lang->line('montanttotal')) . '</b></td>
                            <td class="ar" style="width:122px;"><b>' . gl_format_number($master->montantBrut) . '</b></td>
                        </tr>
                        ' . $remise . $tva . $bic . '
                   </table>
               </div>
               <div style="width:100%; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td>' . $this->lang->line('arreterpresentefac') . '<b>' . strtoupper(num_to_word(round($master->montantNet), $this->lang->line("dictionary"))) . ' (' . round($master->montantNet) . ') ' . $this->config->item("devise") . '</b></td>
                        </tr>
                   </table>
               </div>
               <div style="width:100%; text-align:right; margin-top:20px;"><b>LA COMPTABILITE</b></div> 
               <div style="width:100%; text-align:right; margin-top:60px; margin-bottom:30px;;">' . $master->user . '</div>
            ';
            
            $font_size = $this->input->post("font_size");
            $this->koriss_report->set_html_header_footer("compta");
            $this->koriss_report->addContent($font_size . $top_div . $objetFacture);
            $this->koriss_report->addContent($table);

            $this->koriss_report->addContent($bottom_div);
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('Ymdhis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('general/edit_404', FALSE, TRUE), "footer" => $footer));
        }
    }
    ///
    public function datatable_partenaire() {
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $rs = new RecordSet();
        $select = ' * ';
        $from_where = ' from dbs_bourse_partenaire where isDeleted = 0 order by id desc ';
        $para = array();
        if (!empty($this->input->post('search')['value'])) {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $from_where = 'from dbs_bourse_partenaire where isDeleted = 0  '
                    . 'and (nom like ? or numReg like ? or rccm like ? or bp like ? or tel like ? or email like ? or numeroCarte like ? or ville like ?) order by id desc';
        }

        $data = array();
        $dt = $rs->getDatatable($start, $length, $select, $from_where, $para);
        if ($dt['res']) {
            $i = 1;
            foreach ($dt['res'] as $r) {
                $edit = ' onclick="partenaire_edit(' . $r->id . ')" ';
                $delete = ' onclick="partenaire_conf_delete(this)" ';

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li class="divider"></li>
                                    <li><a data-id="' . $r->id . '" ' . $edit . ' href="javascript:"><i class="fa fa-edit"></i> ' . $this->lang->line('modification') . '</a></li>
                                    <li class="divider"></li>
                                   <li><a data-id ="' . $r->id . '"  title="' . $this->lang->line('delete') . '" id="btn_del_' . $r->id . '"  href="javascript:" ' . $delete . '><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->nom,
                    $r->ville,
                    $r->tel,
                    $r->email,
                    '<div class="ac">' . $btn . '</div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $dt['recordsTotal'],
            "recordsFiltered" => $dt['recordsTotal'],
            "data" => $data
        );
        echo json_encode($output);
    }

    public function partenaire($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/partenaire', FALSE, TRUE)));
        }
    }

    public function partenaire_new($ajax = FALSE) {
        $rs = new RecordSet();
        $data['callbackfct'] = $this->input->post("callbackfct");
        if ($ajax) {
            $res = $rs->sql('Select cci.idCompte from dbs_compta_correspondance_compte cc, dbs_compta_correspondance_compte_institution cci '
                    . 'where cc.id = cci.idCorrespondance and cci.idInstitution = ? and cc.id = 1', $this->idInstitution);
            $data['compteClient'] = $res[0]->idCompte;
            $data['rsCompte'] = new RecordSet('Select cpt.id, concat(numero, " | ", intitule) as compte '
                    . 'from dbs_compta_compte cpt, dbs_compta_compte_classe cl where cl.id=cpt.idClasse');
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="partenaire_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/partenaire_new', $data, TRUE), "footer" => $footer,));
        }
    }

    public function partenaire_check_if_exist() {
        $rs = new RecordSet();
        $value = $this->input->post("value");
        $id = $this->input->post("id");
        if ($id > 0) {
            $rs->sql('Select nom from dbs_bourse_partenaire where nom = ? and id != ? ', array($value, $id));
        } else {
            $rs->sql('Select nom from dbs_bourse_partenaire where nom = ? ', $value);
        }
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    public function partenaire_save() {
        $rs = new RecordSet();
        $data = array(
            "nom" => $this->input->post("nom"),
            "numReg" => $this->input->post("numreg"),
            "rccm" => $this->input->post("numrccm"),
            "regimeimposition" => $this->input->post("regimeimposition"),
            "devisionfiscale" => $this->input->post("devisionfiscale"),
            "tel" => $this->input->post("tel"),
            "email" => $this->input->post("email"),
            "bp" => $this->input->post("bp"),
            "ville" => $this->input->post("ville"),
            "montantCreditLimit" => $this->input->post("creditLimit"),
            "adresse" => $this->input->post("adresse"),
            "idCompte" => $this->input->post("numero_compte"),
            "numeroCarte" => $this->input->post("cartefidelite"),
            "createdBy" => $this->session->userdata('idUser'),
            "idInstitution" => $this->idInstitution
        );
        $status = $rs->insert($data, "dbs_bourse_partenaire");
        $this->load->model('journal_model');
        if ($status) {
            print json_encode(array("status" => "success", 'id' => $status, 'nom' => $this->input->post("nom")));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function partenaire_update() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "nom" => $this->input->post("nom"),
            "numReg" => $this->input->post("numreg"),
            "rccm" => $this->input->post("numrccm"),
            "regimeimposition" => $this->input->post("regimeimposition"),
            "devisionfiscale" => $this->input->post("devisionfiscale"),
            "tel" => $this->input->post("tel"),
            "email" => $this->input->post("email"),
            "bp" => $this->input->post("bp"),
            "ville" => $this->input->post("ville"),
            "montantCreditLimit" => $this->input->post("creditLimit"),
            "adresse" => $this->input->post("adresse"),
            "idCompte" => $this->input->post("numero_compte"),
            "numeroCarte" => $this->input->post("cartefidelite"),
            "updatedBy" => $this->session->userdata('idUser')
        );
        $status = $rs->update($data, array('id' => $id), "dbs_bourse_partenaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function partenaire_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "isDeleted" => 1,
            "updatedBy" => $this->session->userdata('idUser')
        );
        $status = $rs->update($data, array('id' => $id), "dbs_bourse_partenaire");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function partenaire_edit() {
        $rs = new RecordSet();
        $res = $rs->sql('Select cci.idCompte from dbs_compta_correspondance_compte cc, dbs_compta_correspondance_compte_institution cci '
                . 'where cc.id = cci.idCorrespondance and cci.idInstitution = ? and cc.id = 1', $this->idInstitution);
        $data['compteClient'] = $res[0]->idCompte;
        $data['rsCompte'] = new RecordSet('Select cpt.id, concat(numero, " | ", intitule) as compte '
                . 'from dbs_compta_compte cpt, dbs_compta_compte_classe cl where cl.id=cpt.idClasse');
        $id = $this->input->post("id");
        $res = $rs->sql('Select * from dbs_bourse_partenaire where id = ?', $id);
        if ($res) {
            $data['partenaire'] = $res[0];
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="partenaire_conf_update()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/partenaire_edit', $data, TRUE), "footer" => $footer,));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('general/edit_404', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function partenaire_get_all() {
        $rs = new RecordSet("Select id, nom, tel from dbs_bourse_partenaire where isDeleted = 0 and idInstitution =  " . $this->idInstitution);
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    ///
    public function datatable_boursier() {
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $rs = new RecordSet();
        $select = ' i.*, date_format(dateInscrit, "%d/%m/%Y") as dateInscrit, e.matricule, concat(e.nom, " ",e.prenom) as nompren, e.tel, concat(n.code, " - ",f.code,if(s.code is null,"",concat(" | ",s.code))) as classe, concat(n.description, " - ",f.description,if(s.code is null,"",concat(" | ",s.libelle))) as titleClasse, creditSms ';
        $from_where = ' from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                    . 'Where i.idBourse = ? and n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id  ORDER BY i.createdOn DESC';
        $para = array($this->input->post("bourse"));
        if (!empty($this->input->post('search')['value'])) {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $from_where = ' from (dbs_inscription i, dbs_etudiant e, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id =i.idSpecialite '
                    . 'Where i.idBourse = ? and n.id = i.idNiveau and e.id=i.idEtudiant and i.idFiliere = f.id and (concat(e.nom, " ",e.prenom) like ? OR e.matricule like ?) ORDER BY i.createdOn DESC';
        }

        $data = array();
        $dt = $rs->getDatatable($start, $length, $select, $from_where, $para);
        if ($dt['res']) {
            $i = 1;
            foreach ($dt['res'] as $r) {
                $btn ='<input type="checkbox" name="inscription[]" value="" />';
                $facturer ='<span class="badge vd_bg-red">Non facturer</span>';
                if($r->idFacture > 0){
                    $facturer ='<span class="badge vd_bg-green">Facturer</span>';
                    $btn ='<input disabled type="checkbox" value="" />';
                }
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->dateInscrit.$facturer,
                    $r->classe,
                    $r->matricule,
                    $r->nompren,
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $dt['recordsTotal'],
            "recordsFiltered" => $dt['recordsTotal'],
            "data" => $data
        );
        echo json_encode($output);
    }

    public function datatable_bourse() {
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $rs = new RecordSet();
        $select = ' b.*, date_format(dateDebut, "%d/%m/%Y") as dateDebut, date_format(dateFin, "%d/%m/%Y") as dateFin, p.nom as partenaire ';
        $from_where = ' from dbs_bourse b, dbs_bourse_partenaire p where p.id = b.idPartenaire and b.isDeleted = 0 order by b.id desc ';
        $para = array();
        if (!empty($this->input->post('search')['value'])) {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $from_where = 'from dbs_bourse b, dbs_bourse_partenaire p where p.id = b.idPartenaire and b.isDeleted = 0 and (b.code like ? or b.libelle like ? or p.nom like ? or p.numReg like ? or p.rccm like ? or p.bp like ? or p.tel like ? or p.email like ? or p.numeroCarte like ? or p.ville like ?) order by b.id desc';
        }

        $data = array();
        $dt = $rs->getDatatable($start, $length, $select, $from_where, $para);
        if ($dt['res']) {
            $i = 1;
            foreach ($dt['res'] as $r) {
                $edit = ' onclick="bourse_edit(' . $r->id . ')" ';
                $delete = ' onclick="bourse_conf_delete(this)" ';
                $validate = ' onclick="bourse_conf_validate(this)" ';
                $filiere = ' onclick="bourse_filiere(' . $r->id . ')" ';
                $activatation = '<li><a data-id="' . $r->id . '" class="disabled" href="javascript:"><i class="fa fa-unlock"></i> Ouvrir</a></li> ';
                $statut='<span class="badge vd_bg-green">OUVERTE</span>';
                if ($r->isValidated) {
                    $edit = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                    $validate = ' class="disabled" ';
                    $filiere = ' class="disabled" ';
                    if ($r->isActivated) {
                        $activatation = '<li><a id="btn_act_' . $r->id . '" data-id="' . $r->id . '" data-val="0" onclick="bourse_conf_activation(this)" href="javascript:"><i class="fa fa-lock"></i> Cloturer</a></li> ';
                    } else {
                        $statut='<span class="badge vd_bg-red">FERMER</span>';
                        $activatation = '<li><a id="btn_act_' . $r->id . '" data-id="' . $r->id . '" data-val="1" onclick="bourse_conf_activation(this)" href="javascript:"><i class="fa fa-unlock"></i> Ouvrir</a></li> ';
                    }
                }
                

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a data-id="' . $r->id . '" onclick="bourse_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> Afficher details</a></li>
                                    <li class="divider"></li>
                                    <li><a id="btn_val_' . $r->id . '"  data-id="' . $r->id . '" ' . $validate . ' href="javascript:"><i class="fa fa-check-square-o"></i> Validation</a></li>
                                    ' . $activatation . '
                                    <li class="divider"></li>
                                    <li><a data-id="' . $r->id . '" ' . $filiere . ' href="javascript:"><i class="fa fa-list"></i> Filiere / Mention</a></li>
                                    <li><a data-id="' . $r->id . '" ' . $edit . ' href="javascript:"><i class="fa fa-edit"></i> ' . $this->lang->line('modification') . '</a></li>
                                    <li class="divider"></li>
                                   <li><a data-id ="' . $r->id . '"  title="' . $this->lang->line('delete') . '" id="btn_del_' . $r->id . '" href="javascript:" ' . $delete . '><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . ($i++) . '</div>',
                    $r->code,
                    $r->libelle.$statut,
                    $r->partenaire,
                    //$r->dateDebut.' - '.$r->dateFin,
                    '<div class="ar">' . gl_format_number($r->montantMaxprevu) . '</div>',
                    '<div class="ac">' . $r->nombreMaxprevu . '</div>',
                    //$r->cumulPriseencharge,
                    //$r->nbBoursier,
                    '<div class="ac">' . $btn . '</div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $dt['recordsTotal'],
            "recordsFiltered" => $dt['recordsTotal'],
            "data" => $data
        );
        echo json_encode($output);
    }

    public function bourse($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse', FALSE, TRUE)));
        }
    }

    public function bourse_new($ajax = FALSE) {
        $rs = new RecordSet();
        $data['callbackfct'] = $this->input->post("callbackfct");
        if ($ajax) {
            $data['rsPartenaire'] = new RecordSet('Select id, nom from dbs_bourse_partenaire where isDeleted =0');
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="bourse_conf_save()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse_new', $data, TRUE), "footer" => $footer,));
        }
    }

    public function bourse_check_if_exist() {
        $rs = new RecordSet();
        $value = $this->input->post("value");
        $id = $this->input->post("id");
        if ($id > 0) {
            $rs->sql('Select code from dbs_bourse where code = ? and id != ? ', array($value, $id));
        } else {
            $rs->sql('Select code from dbs_bourse where code = ? ', $value);
        }
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    public function bourse_save() {
        $rs = new RecordSet();
        $data = array(
            "code" => $this->input->post("bourse_code"),
            "libelle" => $this->input->post("bourse_designation"),
            "idPartenaire" => $this->input->post("partenaire"),
            "montantMaxprevu" => $rs->toNumeric($this->input->post("maxprise")),
            "nombreMaxprevu" => $this->input->post("maxboursier"),
            "dateDebut" => $rs->toDate($this->input->post("periode_dd")),
            "dateFin" => $rs->toDate($this->input->post("periode_df")),
            "updatedBy" => $this->session->userdata('idUser'),
            "updatedOn" => gmdate('Y-m-d H:i:s')
        );
        $status = $rs->insert($data, "dbs_bourse");
        if ($status) {
            print json_encode(array("status" => "success", 'id' => $status, 'code' => $this->input->post("code")));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function bourse_update() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "code" => $this->input->post("bourse_code"),
            "libelle" => $this->input->post("bourse_designation"),
            "idPartenaire" => $this->input->post("partenaire"),
            "montantMaxprevu" => $rs->toNumeric($this->input->post("maxprise")),
            "nombreMaxprevu" => $this->input->post("maxboursier"),
            "dateDebut" => $rs->toDate($this->input->post("periode_dd")),
            "dateFin" => $rs->toDate($this->input->post("periode_df")),
            "updatedBy" => $this->session->userdata('idUser'),
            "updatedOn" => gmdate('Y-m-d H:i:s')
        );
        $status = $rs->update($data, array('id' => $id), "dbs_bourse");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function bourse_validate() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "isValidated" => 1,
            "updatedBy" => $this->session->userdata('idUser'),
            "updatedOn" => gmdate('Y-m-d H:i:s')
        );
        $status = $rs->update($data, array('id' => $id), "dbs_bourse");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function bourse_activation() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "isActivated" => $this->input->post("value"),
            "updatedBy" => $this->session->userdata('idUser'),
            "updatedOn" => gmdate('Y-m-d H:i:s')
        );
        $status = $rs->update($data, array('id' => $id), "dbs_bourse");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function bourse_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "isDeleted" => 1,
            "updatedBy" => $this->session->userdata('idUser'),
            "updatedOn" => gmdate('Y-m-d H:i:s')
        );
        $status = $rs->update($data, array('id' => $id), "dbs_bourse");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function bourse_view() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select p.nom as partenaire, b.*, date_format(dateDebut, "%d/%m/%Y") as dateDebut, date_format(dateFin, "%d/%m/%Y") as dateFin '
                      . 'from dbs_bourse b, dbs_bourse_partenaire p where p.id = b.idPartenaire and b.id = ?', $id);
        $data['bourse'] = $res[0];
        $data['filiere'] = $rs->sql("Select bc.*, t.libelle typeins, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ',s.code))) as classe "
                    . 'From (dbs_bourse_classe bc, dbs_filiere f, dbs_niveau n, dbs_type_inscription t) left outer join dbs_filiere_specialite s on s.id = bc.idSpecialite '
                    . 'Where t.id = bc.idTypeinscription and bc.idFiliere = f.id and bc.idNiveau = n.id and bc.idBourse = ?', $id);
        print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse_view', $data, TRUE)));
    }
    
    public function bourse_edit() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data['rsPartenaire'] = new RecordSet('Select id, nom from dbs_bourse_partenaire where isDeleted =0');
        $res = $rs->sql('Select *, date_format(dateDebut, "%d/%m/%Y") as dateDebut, date_format(dateFin, "%d/%m/%Y") as dateFin from dbs_bourse where id = ?', $id);
        if ($res) {
            $data['bourse'] = $res[0];
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="bourse_conf_update()">' . $this->lang->line('save') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse_edit', $data, TRUE), "footer" => $footer,));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('general/edit_404', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function bourse_get_all() {
        $rs = new RecordSet("Select id, nom, tel from dbs_bourse where isDeleted = 0 and idInstitution =  " . $this->idInstitution);
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    public function bourse_filiere($ajax = FALSE) {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select p.nom as partenaire, b.*, date_format(dateDebut, "%d/%m/%Y") as dateDebut, date_format(dateFin, "%d/%m/%Y") as dateFin '
                . 'from dbs_bourse b, dbs_bourse_partenaire p where p.id = b.idPartenaire and b.id = ?', $id);
        if ($ajax) {
            $data['bourse'] = $res[0];
            $data['filiere'] = $rs->sql("Select bc.*, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ',s.code))) as classe "
                    . 'From (dbs_bourse_classe bc, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id = bc.idSpecialite '
                    . 'Where bc.idFiliere = f.id and bc.idNiveau = n.id and bc.idBourse = ?', $id);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse_filiere', $data, TRUE)));
        }
    }

    public function bourse_filiere_new($ajax = FALSE) {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select p.nom as partenaire, b.*, date_format(dateDebut, "%d/%m/%Y") as dateDebut, date_format(dateFin, "%d/%m/%Y") as dateFin '
                . 'from dbs_bourse b, dbs_bourse_partenaire p where p.id = b.idPartenaire and b.id = ?', $id);
        if ($ajax) {
            $data['bourse'] = $res[0];
            $data["rstype"] = new RecordSet("Select id, concat(code,': ', libelle) as libelle From dbs_type_inscription Where isDeleted = 0", array($this->idInstitution));
            $data["rsniveau"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_niveau Where isDeleted = 0 And idInstitution = ? ", $this->idInstitution);
            $data["rsfiliere"] = new RecordSet("Select id, concat(code, ': ', description) as description From dbs_filiere Where isDeleted = 0 And idInstitution = ?  Order by description", $this->idInstitution);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse_filiere_new', $data, TRUE)));
        }
    }

    public function bourse_filiere_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql("Select bc.*, concat(b.code, ' - ', b.libelle) as bourse, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ',s.code))) as classe "
                . 'From (dbs_bourse_classe bc, dbs_bourse b, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id = bc.idSpecialite '
                . 'Where b.id = bc.idBourse and bc.idFiliere = f.id and bc.idNiveau = n.id and bc.id = ?', $id);
        if ($ajax) {
            $data['bf'] = $res[0];
            $data['detail'] = $rs->sql('Select cc.*, t.libelle as charge FROM  dbs_bourse_classe_charge cc, dbs_finance_etudiant_charge_type t where t.id = cc.idCharge and idBourseclasse =?  ', $id);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse_filiere_edit', $data, TRUE)));
        }
    }
    
    public function bourse_filiere_view($ajax = FALSE) {
        $rs = new RecordSet();
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql("Select bc.*, concat(b.code, ' - ', b.libelle) as bourse, concat(n.code, ' - ',f.code,if(s.code is null,'',concat(' | ',s.code))) as classe "
                . 'From (dbs_bourse_classe bc, dbs_bourse b, dbs_filiere f, dbs_niveau n) left outer join dbs_filiere_specialite s on s.id = bc.idSpecialite '
                . 'Where b.id = bc.idBourse and bc.idFiliere = f.id and bc.idNiveau = n.id and bc.id = ?', $id);
        if ($ajax) {
            $data['bf'] = $res[0];
            $data['detail'] = $rs->sql('Select cc.*, t.libelle as charge FROM  dbs_bourse_classe_charge cc, dbs_finance_etudiant_charge_type t where t.id = cc.idCharge and idBourseclasse =?  ', $id);
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/bourse_filiere_view', $data, TRUE)));
        }
    }
    
    public function bourse_filiere_save() {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_bourse_classe where idBourse = ? and idFiliere = ? and idNiveau = ? and idTypeinscription = ?',
                array($this->input->post("bourse"), $this->input->post("filiere"), $this->input->post("niveau"), $this->input->post("inscription_type")));
        if ($res) {
            print json_encode(array("status" => "fail-exist"));
            return 0;
        }
        $data = array(
            "idBourse" => $this->input->post("bourse"),
            "idFiliere" => $this->input->post("filiere"),
            "idNiveau" => $this->input->post("niveau"),
            "idTypeinscription" => $this->input->post("type"),
            "montantTotalfrais" => $rs->toNumeric($this->input->post("chargetotal")),
            "montantTotalremise" => $rs->toNumeric($this->input->post("totalremise")),
            "montantSubvention" => $rs->toNumeric($this->input->post("priseencharge")),
            "montantNonprisencpt" => $rs->toNumeric($this->input->post("partetudiant")),
            "updatedBy" => $this->session->userdata('idUser'),
            "updatedOn" => gmdate('Y-m-d H:i:s')
        );
        if ($this->input->post("specialite") > 0) {
            $data['idSpecialite'] = $this->input->post("specialite");
        }
        $status = $rs->insert($data, "dbs_bourse_classe");
        if ($status) {
            $ch = $this->input->post("charge");
            $montantcharge = $this->input->post("montantcharge");
            $mntetudiant = $this->input->post("mntetudiant");
            $mntprisencharge = $this->input->post("mntprisencharge");
            $mntremise = $this->input->post("mntremise");
            if ($ch) {
                $n = sizeof($ch);
                for ($i = 0; $i < $n; $i++) {
                    $rs->insert(array(
                        "idBourseclasse" => $status,
                        "idCharge" => $ch[$i],
                        "montantCharge" => $rs->toNumeric($montantcharge[$i]),
                        "montantSubvention" => $rs->toNumeric($mntprisencharge[$i]),
                        "montantPartetudiant" => $rs->toNumeric($mntetudiant[$i]),
                        "montantRemise" => $rs->toNumeric($mntremise[$i]),
                        "updatedBy" => $this->session->userdata('idUser'),
                        "updatedOn" => gmdate('Y-m-d H:i:s')
                            ), "dbs_bourse_classe_charge");
                }
            }
            print json_encode(array("status" => "success", 'id' => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function bourse_filiere_update() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "montantTotalremise" => $rs->toNumeric($this->input->post("totalremise")),
            "montantTotalfrais" => $rs->toNumeric($this->input->post("chargetotal")),
            "montantSubvention" => $rs->toNumeric($this->input->post("priseencharge")),
            "montantNonprisencpt" => $rs->toNumeric($this->input->post("partetudiant")),
            "updatedBy" => $this->session->userdata('idUser'),
            "updatedOn" => gmdate('Y-m-d H:i:s')
        );
        $status = $rs->update($data, array('id' => $id), "dbs_bourse_classe");
        if ($status) {
            $rs->delete(array('idBourseclasse' => $id), 'dbs_bourse_classe_charge');
            $ch = $this->input->post("charge");
            $montantcharge = $this->input->post("montantcharge");
            $mntetudiant = $this->input->post("mntetudiant");
            $mntprisencharge = $this->input->post("mntprisencharge");
            $mntremise = $this->input->post("mntremise");
            if ($ch) {
                $n = sizeof($ch);
                for ($i = 0; $i < $n; $i++) {
                    $rs->insert(array(
                        "idBourseclasse" => $id,
                        "idCharge" => $ch[$i],
                        "montantCharge" => $rs->toNumeric($montantcharge[$i]),
                        "montantSubvention" => $rs->toNumeric($mntprisencharge[$i]),
                        "montantPartetudiant" => $rs->toNumeric($mntetudiant[$i]),
                        "montantRemise" => $rs->toNumeric($mntremise[$i]),
                        "updatedBy" => $this->session->userdata('idUser'),
                        "updatedOn" => gmdate('Y-m-d H:i:s')
                            ), "dbs_bourse_classe_charge");
                }
            }
            print json_encode(array("status" => "success", 'id' => $status));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function bourse_filiere_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $rs->delete(array('id' => $id), 'dbs_bourse_classe');
        $rs->delete(array('idBourseclasse' => $id), 'dbs_bourse_classe_charge');
        print json_encode(array("status" => "success"));
    }
    
    //reglement client
    public function datatable_reglement_client() {
        $this->lang->load("finance", $this->session->userdata('language'));
        $this->load->helper('functions_helper');
        $draw = $this->input->post("draw") * 1;
        $start = $this->input->post("start") * 1;
        $length = $this->input->post("length") * 1;
        $rs = new RecordSet();
        $para = array($this->idInstitution);
        $and = '';
        if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
            $and .= ' and p.datePaie between ? and ? ';
            $para[] = $rs->toDate($this->input->post("dd"));
            $para[] = $rs->toDate($this->input->post("df"));
        }
        if ($this->input->post("methodepaie") > 0) {
            $para[] = $this->input->post("methodepaie");
            $and .= ' and p.methodePaie = ? ';
        }
        if ($this->input->post("compte") > 0) {
            $para[] = $this->input->post("compte");
            $and .= ' and p.idComptebank = ? ';
        }
        if ($this->input->post("responsable") > 0) {
            $para[] = $this->input->post("responsable");
            $and .= ' and p.createdBy = ? ';
        }
        if ($this->input->post("client") > 0) {
            $para[] = $this->input->post("client");
            $and .= ' and p.idClient = ? ';
        }
        if ($this->input->post("transaction") !== '') {
            $para[] = $this->input->post("transaction");
            $and .= ' and p.isConfirmed = ? ';
        }
        $select = ' p.id, p.methodePaie, p.idClient, date_format(p.datePaie,"%d/%m/%Y") as datePaie, numPaie, '
                . 'c.nom as client, remarque, montant, idComptebank, p.isConfirmed ';
        $from_where = ' from dbs_paiement_client p, dbs_bourse_partenaire c '
                . 'where c.id = p.idClient and p.idInstitution = ?  ' . $and . ' order by p.id desc ';

        if (!empty($this->input->post('search')['value'])) {
            $search = '%' . $this->input->post('search')['value'] . '%';
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $para[] = $search;
            $from_where = 'from dbs_paiement_client p, dbs_bourse_partenaire c '
                    . 'where c.id = p.idClient and p.idInstitution = ? ' . $and . ' and (numPaie like ? or c.nom like ? or remarque like ? or date_format(p.datePaie,"%d/%m/%Y") like ? or montant like ?)  order by p.id desc  ';
        }

        $data = array();
        $dt = $rs->getDatatable($start, $length, $select, $from_where, $para);
        if ($dt['res']) {
            $i = 1;
            $action = $rs->isAuthorized(9003);
            foreach ($dt['res'] as $r) {
                $edit = ' onclick="facture_edit(' . $r->id . ')" ';
                $valider = ' onclick="conf_reglerclt_confirm(this)" ';
                $delete = ' onclick="reglerclt_conf_delete(this)" ';
                $statut = '<span class="label vd_bg-red append-icon fr">A VALIDE</span>';
                if ($r->isConfirmed) {
                    $statut = '<span class="label vd_bg-green append-icon fr">VALIDE</span>';
                    $edit = ' class="disabled" ';
                    $valider = ' class="disabled" ';
                    $delete = ' class="disabled" ';
                }

                $btn = '<div class="ac width-100">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-gear"></i> <i class="fa fa-caret-down prepend-icon"></i> </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    <li><a data-id="' . $r->id . '" onclick="etatreglerclt_getpdf(' . $r->id . ')" href="javascript:"><i class="fa fa-print"></i> ' . $this->lang->line('impression') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a data-id="' . $r->id . '" onclick="reglement_view(' . $r->id . ')" href="javascript:"><i class="fa fa-eye"></i> ' . $this->lang->line('viewdetail') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a data-id="' . $r->id . '" id ="btn_conf_fact_' . $r->id . '" href="javascript:" ' . $valider . '><i class="fa fa-thumbs-up"></i> ' . $this->lang->line('validation') . '</a></li>
                                    <li class="divider"></li>
                                    <li><a data-numPaie ="' . $r->numPaie . '" data-client ="' . $r->idClient . '" data-modePayment ="' . $r->methodePaie . '"data-id="' . $r->id . '" data-bank="' . $r->idComptebank . '" data-montant="' . $r->montant . '" id="btn_del_' . $r->id . '" href="javascript:" ' . $delete . '><i class="fa fa-trash-o"></i> ' . $this->lang->line('delete') . '</a></li>
                                </ul>
                            </div>
                        </div>';
                $data[] = array(
                    '<div class="ac">' . $i++ . '</div>',
                    $r->datePaie,
                    $r->numPaie . $statut,
                    $r->client,
                    $r->remarque,
                    '<div class="ar">' . gl_format_number($r->montant) . '</div>',
                    '<div class="ac">' . $btn . '</div>'
                );
            }
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $dt['recordsTotal'],
            "recordsFiltered" => $dt['recordsTotal'],
            "data" => $data
        );
        echo json_encode($output);
    }
    
    public function reglement_client_excel() {
        $this->lang->load("finance", $this->session->userdata('language'));
        $rs = new RecordSet();
            $content = '';
            $para = array();
            $and = '';
            if ($this->input->get("dd") != '' && $this->input->get("df") != '') {
                $and .= ' and datePaie between ? and ? ';
                $para[] = $rs->toDate($this->input->get("dd"));
                $para[] = $rs->toDate($this->input->get("df"));
            }
            if ($this->input->get("methodepaie") > 0) {
                $para[] = $this->input->get("methodepaie");
                $and .= ' and methodePaie = ? ';
            }
            if ($this->input->get("compte") > 0) {
                $para[] = $this->input->get("compte");
                $and .= ' and idComptebank = ? ';
            }

            if ($this->input->get("client") > 0) {
                $para[] = $this->input->get("client");
                $and .= ' and idClient = ? ';
            }
            if ($this->input->get("transaction") !== '') {
                $para[] = $this->input->get("transaction");
                $and .= ' and isConfirmed = ? ';
            }
            if ($this->input->get("option") == 'detail') {
                if ($this->input->get("responsable") > 0) {
                    $para[] = $this->input->get("responsable");
                    $and .= ' and createdBy = ? ';
                }
                if ($this->input->get("fdd") != '' && $this->input->get("fdf") != '') {
                    $and .= ' and dateF between ? and ? ';
                    $para[] = $rs->toDate($this->input->get("fdd"));
                    $para[] = $rs->toDate($this->input->get("fdf"));
                }
                if ($this->input->get("fno") != '') {
                    $and .= ' and  description = ? ';
                    $para[] = $this->input->get("fno");
                }
                $data['dataset'] = $rs->sql('SELECT *, date_format(datePaie, "%d/%m/%Y") as datePaiement, date_format(dateF, "%d/%m/%Y") as dateFacture FROM ('
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, c.nom as client, numFacture as description, r.numPaie, r.datePaie, f.dateFact as dateF, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                        . 'from dbs_bourse_partenaire c, dbs_paiement_client r, dbs_paiement_client_facture p, dbs_facture_client f '
                        . 'Where c.id = r.idClient and r.id = p.idPaie and f.id = p.idFacture '
                        . 'UNION '
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, c.nom as client, numFacture as description, r.numPaie, r.datePaie, f.dateFact as dateF, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                        . 'FROM dbs_bourse_partenaire c, dbs_paiement_client r, dbs_paiement_client_facture_service p, dbs_facture_service_client f '
                        . 'Where c.id = r.idClient and r.id = p.idPaie and f.id = p.idFacture '
                        . 'UNION '
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, c.nom as client, numVente as description, r.numPaie, r.datePaie, f.dateVente as dateF, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                        . 'FROM dbs_bourse_partenaire c, dbs_paiement_client r, dbs_paiement_client_vente_comptoir p, dbs_vente f '
                        . 'Where c.id = r.idClient and r.id = p.idPaie and f.id = p.idFacture  '
                        . 'UNION '
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, clt.nom as client, c.description, r.numPaie, r.datePaie, c.dateCredit as dateF, p.montant, montantCredit as montantNet, montantCredit - reste as montantPayer, reste as restePayer '
                        . 'from dbs_bourse_partenaire clt, dbs_paiement_client r, dbs_bourse_partenaire_autre_credit c, dbs_paiement_client_credit p '
                        . 'Where clt.id = r.idClient and r.id = p.idPaie and p.idCredit = c.id ) t '
                        . 'WHERE 1 ' . $and, $para);

                $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "client");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateFacture");
                $fields[3] = array("property" => "style='text-align:left;'", "value" => "description");
                $fields[4] = array("property" => "style='text-align:left;'", "value" => "montantNet");
                $fields[5] = array("property" => "style='text-align:left;'", "value" => "montantPayer");
                $fields[6] = array("property" => "style='text-align:left;'", "value" => "restePayer");
                $fields[7] = array("property" => "style='text-align:left;'", "value" => "datePaiement");
                $fields[8] = array("property" => "style='text-align:left;'", "value" => "numPaie");
                $fields[9] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montant");

                $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left; width:300px;'", "value" => $this->lang->line('client'));
                $header[2] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('datefacture'));
                $header[3] = array("property" => "style='text-align:left;width:170px;'", "value" => 'N°facture');
                $header[4] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Mont. facture');
                $header[5] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Cumul paie.');
                $header[6] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Reste ');
                $header[7] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Date paie.');
                $header[8] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('numpaie'));
                $header[9] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montant'));
            } else {
                if ($this->input->get("responsable") > 0) {
                    $para[] = $this->input->get("responsable");
                    $and .= ' and c.createdBy = ? ';
                }
                $query = 'Select p.id, date_format(p.datePaie,"%d/%m/%Y") as datePaie, numPaie, p.methodePaie, p.idComptebank, '
                        . 'c.nom as client, remarque, montant, idComptebank, p.reference, p.isConfirmed '
                        . 'from dbs_paiement_client p, dbs_bourse_partenaire c '
                        . 'where c.id = p.idClient ' . $and;
                $data['dataset'] = $rs->sql($query, $para);
                $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "datePaie");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "numPaie");
                $fields[3] = array("property" => "style='text-align:left;'", "value" => "client");
                $fields[4] = array("property" => "style='text-align:left;'", "value" => "remarque");
                $fields[5] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montant");

                $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;width:80px;'", "value" => $this->lang->line("date"));
                $header[2] = array("property" => "style='text-align:left;width:150px;'", "value" => $this->lang->line('numpaie'));
                $header[3] = array("property" => "style='text-align:left; width:230px;'", "value" => $this->lang->line('client'));
                $header[4] = array("property" => "style='text-align:left; width:160px;'", "value" => $this->lang->line('remarque'));
                $header[5] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montant'));
            }


            $this->load->library('koriss_report');
            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $content = '
                <table style="width:100%;  margin-top:10px; background:#f5f5f5; margin-bottom: 10px; ">
                    <tr>
                        <td colspan="4">PARAMETRE DE RECHERCHE UTILISE</td>
                    </tr>
                    <tr>
                        <td style="width: 150px;">Période</td><td style="width: 300px;">' . $this->input->get("dd") . ' - ' . $this->input->get("df") . '</td > <td style="width: 150px;">Transaction</td><td style="width: 400px;">' . $this->input->get("transactiontxt") . '</td>
                    </tr>
                    <tr>
                        <td style="width: 150px;">Methode paiement</td><td style="width: 300px;">' . $this->input->get("methodepaietxt") . '</td > <td style="width: 150px;">Compte</td><td style="width: 400px;">' . $this->input->get("comptetxt") . '</td>
                    </tr>
                    <tr>
                        <td style="width: 150px;">Client</td><td style="width: 300px;">' . $this->input->get("clienttxt") . '</td > <td style="width: 150px;">Responsable</td><td style="width: 400px;">' . $this->input->get("responsabletxt") . '</td>
                    </tr>
                    <tr>
                        <td>Option</td> <td>' . $this->input->get("optiontxt") . '</td><td>Periode facturation</td> <td>' . $this->input->get("fdd") . ' - ' . $this->input->get("fdf") . '</td>
                    </tr>
                </table>'.$table;
            
        header('Content-type: application/excel');
        header('Content-Encoding: UTF-8');
        echo "\xEF\xBB\xBF"; // UTF-8 BOM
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
        ' . $content . '
        </body></html>';
        echo $data;
    }

    public function paiement($ajax = FALSE) {
        $rs = new RecordSet();
        $data['addAction'] = ($rs->isAuthorized(9003, 'addAction')) ? '' : 'hide';
        $this->lang->load("finance", $this->session->userdata('language'));
        $this->load->helper('functions_helper');
        $data['displaymode'] = 'tabulaire';
        $data['rsmethodepaie'] = new RecordSet('Select * from dbs_finance_methode_paiement');
        $data['rsBank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte,  solde  from dbs_finance_compte_bank ");
        $data['rsClt'] = new RecordSet("Select id, nom, tel  from dbs_bourse_partenaire where isDeleted = 0 and idInstitution =" . $this->idInstitution);
        $data['rsUser'] = new RecordSet("Select distinct u.id, concat(p.matricule, ' - ', p.nom, ' ',p.prenom) as nomPren from dbs_sys_user u, dbs_rh_personnel p where p.id=u.idPersonnel and p.idInstitution = $this->idInstitution  and u.isDeleted = 0 ");
        $data['methodepaie'] = $this->input->post("methodepaie");
        $data['compte'] = $this->input->post("compte");
        $data['dd'] = $this->input->post("dd");
        $data['df'] = $this->input->post("df");
        if (!$this->input->post("df")) {
            $data['dd'] = date('d/m/Y', strtotime("-1 year"));
            $data['df'] = gmdate('d/m/Y');
        }
        $data['responsable'] = $this->input->post("responsable");
        $data['client'] = $this->input->post("client");
        $data['transaction'] = $this->input->post("transaction");
        $fields = $header = array();
        if ($this->input->post("displaymode") == 'pdf' || $this->input->post("option") == 'detail') {
            $para = array();
            $and = '';
            if ($this->input->post("dd") != '' && $this->input->post("df") != '') {
                $and .= ' and datePaie between ? and ? ';
                $para[] = $rs->toDate($this->input->post("dd"));
                $para[] = $rs->toDate($this->input->post("df"));
            }
            if ($this->input->post("methodepaie") > 0) {
                $para[] = $this->input->post("methodepaie");
                $and .= ' and methodePaie = ? ';
            }
            if ($this->input->post("compte") > 0) {
                $para[] = $this->input->post("compte");
                $and .= ' and idComptebank = ? ';
            }

            if ($this->input->post("client") > 0) {
                $para[] = $this->input->post("client");
                $and .= ' and idClient = ? ';
            }
            if ($this->input->post("transaction") !== '') {
                $para[] = $this->input->post("transaction");
                $and .= ' and isConfirmed = ? ';
            }
            if ($this->input->post("option") == 'detail') {
                if ($this->input->post("responsable") > 0) {
                    $para[] = $this->input->post("responsable");
                    $and .= ' and createdBy = ? ';
                }
                if ($this->input->post("fdd") != '' && $this->input->post("fdf") != '') {
                    $and .= ' and dateF between ? and ? ';
                    $para[] = $rs->toDate($this->input->post("fdd"));
                    $para[] = $rs->toDate($this->input->post("fdf"));
                }
                if ($this->input->post("fno") != '') {
                    $and .= ' and  description = ? ';
                    $para[] = $this->input->post("fno");
                }
                $data['dataset'] = $rs->sql('SELECT *, date_format(datePaie, "%d/%m/%Y") as datePaiement, date_format(dateF, "%d/%m/%Y") as dateFacture FROM ('
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, c.nom as client, numFacture as description, r.numPaie, r.datePaie, f.dateFact as dateF, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                        . 'from dbs_bourse_partenaire c, dbs_paiement_client r, dbs_paiement_client_facture p, dbs_facture_client f '
                        . 'Where c.id = r.idClient and r.id = p.idPaie and f.id = p.idFacture '
                        . 'UNION '
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, c.nom as client, numFacture as description, r.numPaie, r.datePaie, f.dateFact as dateF, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                        . 'FROM dbs_bourse_partenaire c, dbs_paiement_client r, dbs_paiement_client_facture_service p, dbs_facture_service_client f '
                        . 'Where c.id = r.idClient and r.id = p.idPaie and f.id = p.idFacture '
                        . 'UNION '
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, c.nom as client, numVente as description, r.numPaie, r.datePaie, f.dateVente as dateF, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                        . 'FROM dbs_bourse_partenaire c, dbs_paiement_client r, dbs_paiement_client_vente_comptoir p, dbs_vente f '
                        . 'Where c.id = r.idClient and r.id = p.idPaie and f.id = p.idFacture  '
                        . 'UNION '
                        . 'Select r.methodePaie, r.idComptebank, r.remarque, r.reference, r.createdBy, r.isConfirmed, r.idClient, clt.nom as client, c.description, r.numPaie, r.datePaie, c.dateCredit as dateF, p.montant, montantCredit as montantNet, montantCredit - reste as montantPayer, reste as restePayer '
                        . 'from dbs_bourse_partenaire clt, dbs_paiement_client r, dbs_bourse_partenaire_autre_credit c, dbs_paiement_client_credit p '
                        . 'Where clt.id = r.idClient and r.id = p.idPaie and p.idCredit = c.id ) t '
                        . 'WHERE 1 ' . $and, $para);

                $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "client");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateFacture");
                $fields[3] = array("property" => "style='text-align:left;'", "value" => "description");
                $fields[4] = array("property" => "style='text-align:left;'", "value" => "montantNet");
                $fields[5] = array("property" => "style='text-align:left;'", "value" => "montantPayer");
                $fields[6] = array("property" => "style='text-align:left;'", "value" => "restePayer");
                $fields[7] = array("property" => "style='text-align:left;'", "value" => "datePaiement");
                $fields[8] = array("property" => "style='text-align:left;'", "value" => "numPaie");
                $fields[9] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montant");

                $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left; width:300px;'", "value" => $this->lang->line('client'));
                $header[2] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('datefacture'));
                $header[3] = array("property" => "style='text-align:left;width:170px;'", "value" => 'N°facture');
                $header[4] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Mont. facture');
                $header[5] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Cumul paie.');
                $header[6] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Reste ');
                $header[7] = array("property" => "style='text-align:left;width:100px;'", "value" => 'Date paie.');
                $header[8] = array("property" => "style='text-align:left;width:100px;'", "value" => $this->lang->line('numpaie'));
                $header[9] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montant'));
            } else {
                if ($this->input->post("responsable") > 0) {
                    $para[] = $this->input->post("responsable");
                    $and .= ' and c.createdBy = ? ';
                }
                $query = 'Select p.id, date_format(p.datePaie,"%d/%m/%Y") as datePaie, numPaie, p.methodePaie, p.idComptebank, '
                        . 'c.nom as client, remarque, montant, idComptebank, p.reference, p.isConfirmed '
                        . 'from dbs_paiement_client p, dbs_bourse_partenaire c '
                        . 'where c.id = p.idClient ' . $and;
                $data['dataset'] = $rs->sql($query, $para);
                $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
                $fields[1] = array("property" => "style='text-align:left;'", "value" => "datePaie");
                $fields[2] = array("property" => "style='text-align:left;'", "value" => "numPaie");
                $fields[3] = array("property" => "style='text-align:left;'", "value" => "client");
                $fields[4] = array("property" => "style='text-align:left;'", "value" => "remarque");
                $fields[5] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montant");

                $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => "#");
                $header[1] = array("property" => "style='text-align:left;width:80px;'", "value" => $this->lang->line("date"));
                $header[2] = array("property" => "style='text-align:left;width:150px;'", "value" => $this->lang->line('numpaie'));
                $header[3] = array("property" => "style='text-align:left; width:230px;'", "value" => $this->lang->line('client'));
                $header[4] = array("property" => "style='text-align:left; width:160px;'", "value" => $this->lang->line('remarque'));
                $header[5] = array("property" => "style='text-align:right; width:130px;'", "value" => $this->lang->line('montant'));
            }


            $data['displaymode'] = 'pdf';
            $this->load->library('koriss_report');
            $amounttotal = 0;
            $this->load->helper('functions_helper');
            if ($data['dataset']) {
                foreach ($data['dataset'] as $row) {
                    $amounttotal += $row->montant;
                    $row->montant = gl_format_number($row->montant);
                }
            }
            $amounttotal = gl_format_number($amounttotal);

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $title = 'REGLEMENT CLIENT  <br/>' . gmdate('d/m/Y H:i');

            $title = $this->koriss_report->get_rpt_title($title);
            $rpt_date = $this->koriss_report->get_rpt_date(gmdate('d/m/Y'));

            $divpara = '
                <table style="width:100%;  margin-top:10px; background:#f5f5f5; margin-bottom: 10px; ">
                    <tr>
                        <td colspan="4">PARAMETRE DE RECHERCHE UTILISE</td>
                    </tr>
                    <tr>
                        <td style="width: 150px;">Période</td><td style="width: 300px;">' . $this->input->post("dd") . ' - ' . $this->input->post("df") . '</td > <td style="width: 150px;">Transaction</td><td style="width: 400px;">' . $this->input->post("transactiontxt") . '</td>
                    </tr>
                    <tr>
                        <td style="width: 150px;">Methode paiement</td><td style="width: 300px;">' . $this->input->post("methodepaietxt") . '</td > <td style="width: 150px;">Compte</td><td style="width: 400px;">' . $this->input->post("comptetxt") . '</td>
                    </tr>
                    <tr>
                        <td style="width: 150px;">Client</td><td style="width: 300px;">' . $this->input->post("clienttxt") . '</td > <td style="width: 150px;">Responsable</td><td style="width: 400px;">' . $this->input->post("responsabletxt") . '</td>
                    </tr>
                    <tr>
                        <td>Option</td> <td>' . $this->input->post("optiontxt") . '</td><td>Periode facturation</td> <td>' . $this->input->post("fdd") . ' - ' . $this->input->post("fdf") . '</td>
                    </tr>
                </table>';
            $div = '<div style="width:250px; float:right; margin-top:10px; background:#f5f5f5;">
                                <table style="width:100%;">
                                     <tr>
                                         <td class="ar">TOTAL</td>
                                         <td class="ar" style="width: 110px;">' . $amounttotal . '</td>
                                     </tr>
                                </table>
                            </div>
                         ';

            $this->koriss_report->set_html_header_footer();
            $this->koriss_report->addContent($rpt_date);
            $this->koriss_report->addContent($title);
            $this->koriss_report->addContent($divpara . $table);
            $this->koriss_report->addContent($div);
            $r = $this->koriss_report->generate_pdf();
            $data['url'] = $this->koriss_report->furl . '?' . date('YmdHis');
        }
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/paiement', $data, TRUE)));
        }
    }

    public function reglement_client_confirm() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "updatedBy" => $this->session->userdata('idUser'),
            "isConfirmed" => 1
        );
        $res = $rs->update($data, array("id" => $id), "dbs_paiement_client");
        if ($res) {
            //$this->load->model('journal_model');
            //$this->journal_model->reglement_client_auto_gen($id);
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function reglement_client_search() {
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
            $from, $to, '%' . $this->input->post("remarque") . '%', $this->idInstitution
        );

        $client = ($this->input->post("client") > 0 ) ? " and p.idClient = " . $rs->escape($this->input->post("client")) : "";

        $res = $rs->sql('Select p.id, date_format(p.datePaie,"%d/%m/%Y") as datePaie, CONCAT(p.formNo, if(p.id<100000,lpad(p.id,6,"0"),p.id)) as numPaie, '
                . 'c.nom as client, remarque, montant, idComptebank '
                . 'from dbs_paiement_client p, dbs_bourse_partenaire c '
                . 'where c.id = p.idClient and p.datePaie BETWEEN ? AND ? AND p.remarque like ? and p.idInstitution = ? and p.isConfirmed = 0 ' . $client, $para);
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function reglement_client_new($ajax = FALSE) {
        $rs = new RecordSet();
        $data['antidater'] = ($rs->isAuthorized(4)) ? '' : 'readonly';
        $data['disable_dp'] = ($rs->isAuthorized(4)) ? 'datepicker' : '';

        $this->lang->load("finance", $this->session->userdata('language'));
        $data['methodepaie'] = new RecordSet('Select * from dbs_finance_methode_paiement');
        $data['rsBank'] = new RecordSet("Select id, CONCAT(bank,' / ',compteNumber) as compte,  solde  from dbs_finance_compte_bank ");
        $data['rsClt'] = new RecordSet("Select id, nom, tel, totalEwallet from dbs_bourse_partenaire where isDeleted = 0 and idInstitution =" . $this->idInstitution);
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/paiement_new', $data, TRUE)));
        }
    }

    public function reglement_client_view($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("finance", $this->session->userdata('language'));
        $id = $this->input->post("id");
        $res = $rs->sql('Select p.*, date_format(datePaie, "%d/%m/%Y") as datePaie, c.nom as client, m.libelle as methopaie, CONCAT(bank," / ",compteNumber) as compte '
                . 'from (dbs_paiement_client p, dbs_bourse_partenaire c, dbs_finance_methode_paiement m) left outer join dbs_finance_compte_bank b on b.id = p.idComptebank '
                . 'where m.id = p.methodePaie and p.id = ? ', $id);
        $data['reglement'] = $res[0];
        $data['reglement_detail'] = $rs->sql('Select numFacture as description, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                . 'from dbs_paiement_client_facture p, dbs_facture_client f '
                . 'Where f.id = p.idFacture and p.idPaie = ? ', array($id));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bourse/paiement_view', $data, TRUE)));
        }
    }

    public function reglement_client_get_facture_credit_impayer() {
        $client = $this->input->post("client");
        $rs = new RecordSet();
        $facture = $rs->sql('Select id, date_format(dateFact,"%d/%m/%Y") as dateFact, numFacture, 
                                    montantNet, montantPayer, montantNet - montantPayer as restePayer
                             From dbs_facture_client
                             where idClient = ? and montantPayer < montantNet
                        ', $client);
        print json_encode(array("status" => "success", 'facture' => $facture));
    }

    public function reglement_client_save() {
        $rs = new RecordSet();
        $date = $rs->toDate($this->input->post("date"));

        $client = $this->input->post("client");
        $remarque = $this->input->post("remarque");
        $reference = $this->input->post("reference");
        $montant = $rs->toNumeric($this->input->post("montant"));
        $methodePaie = $this->input->post("methodePaie");
        $bank = $this->input->post("bank");

        $facture = $this->input->post("facture");
        $facture_montant = $this->input->post("facture_montant");
        $facture_reste = $this->input->post("facture_reste");

        $data = array(
            "numPaie" => $rs->auto_gen_serial_number('prefixeNumautrepaierecu', 'numAutrepaierecu'),
            "datePaie" => $date,
            "idClient" => $client,
            "remarque" => $remarque,
            "reference" => $reference,
            "methodePaie" => $methodePaie,
            "montant" => $montant,
            "idComptebank" => $bank,
            "createdBy" => $this->session->userdata('idUser'),
            "idInstitution" => $this->idInstitution
        );
        $idPaie = $rs->insert($data, "dbs_paiement_client");
        if ($idPaie) {
            if ($facture) {
                $n = sizeof($facture);
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        "idPaie" => $idPaie,
                        "idFacture" => $facture[$i],
                        "montant" => $rs->toNumeric($facture_montant[$i]),
                        "reste" => $rs->toNumeric($facture_reste[$i])
                    );
                    $res = $rs->insert($data, "dbs_paiement_client_facture");
                    if ($res) {
                        $rs->query('update dbs_facture_client set montantPayer = montantPayer + ? where id = ? ', array($rs->toNumeric($facture_montant[$i]), $facture[$i]));
                    }
                }
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function reglement_client_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->delete(array('id' => $id), 'dbs_paiement_client');
        if ($res) {
            if ($this->input->post("bank") > 0) {
                $rs->query(
                    "Update dbs_finance_compte_bank set solde = solde - ? where id = ?",
                    array((float) $this->input->post("montant"), $this->input->post("bank"))
                );
            }
            $res = $rs->sql('Select * from dbs_paiement_client_facture where idPaie = ?', $id);
            if ($res) {
                foreach ($res as $row) {
                    $rs->query('update dbs_facture_client set montantPayer = montantPayer - ? where id = ?', array($row->montant, $row->idFacture));
                }
            }
            $rs->query('delete  from dbs_paiement_client_facture where idPaie = ?', $id);

            
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function etatreglement_client_getpdf() {
        $this->load->helper('functions_helper');
        $this->load->library('koriss_report');
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $this->lang->load("finance", $this->session->userdata('language'));
        $rs = new RecordSet();
        $id = $this->input->post("idreglement");
        $res = $rs->sql('Select p.id, p.reference, m.libelle as modepaie, date_format(p.datePaie,"%d/%m/%Y") as datePaie, numPaie, '
                . 'c.nom as client, remarque, montant, idComptebank, ville, rccm, numReg, concat(pers.nom, " ", pers.prenom) as user '
                . 'from (dbs_paiement_client p, dbs_bourse_partenaire c, dbs_sys_user u, dbs_rh_personnel pers) left outer join dbs_finance_methode_paiement m on m.id = p.methodePaie '
                . 'where pers.id = u.idPersonnel and u.id=p.createdBy and c.id = p.idClient and p.id = ? ', $id);

        if ($res) {
            $master = $res[0];
            $detail = $rs->sql('Select numFacture as description, p.montant, montantNet, montantNet - reste as montantPayer, reste as restePayer '
                    . 'from dbs_paiement_client_facture p, dbs_facture_client f '
                    . 'Where f.id = p.idFacture and p.idPaie = ?', array($id));
            $totalres = 0;
            if ($detail) {
                foreach ($detail as $row) {
                    $row->montant = gl_format_number($row->montant);
                    $totalres += $row->restePayer;
                }
            }
            $ref = ($master->reference == '') ? '' : '<div style="float:left; width:200px; padding-top:15px;"><b>' . $this->lang->line('reference') . ':</b> ' . $master->reference . '</div>';
            $modepaie = '<div style="float:left; width:200px; padding-top:15px;"><b>' . $this->lang->line('modepayment') . ':</b> ' . $master->modepaie . $ref . '</div>';
            $bottom_div = $modepaie . '<div style="width:360px;; float:right; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td class="ar"><b>TOTAL RESTANT A PAYER</b></td>
                            <td  style="width:130px; background:#f5f5f5;" class="ar"><b>' . gl_format_number($totalres) . '</b></td>
                        </tr>
                        <tr>
                            <td class="ar"><b>TOTAL VERSE<b></td>
                            <td style="width:130px; background:#f5f5f5;" class="ar"><b>' . gl_format_number($master->montant) . '</b></td>
                        </tr>
                   </table>
               </div>
               <div style="width:100%; margin-top:10px;">
                   <table style="width:100%;">
                        <tr>
                            <td><b>Arreter le présent réçu de paiement à la somme de: </b>' . num_to_word(round($master->montant), $this->lang->line("dictionary")) . ' (<b>' . gl_format_number($master->montant) . '</b>) ' . $this->config->item("devise") . '</td>
                        </tr>
                   </table>
               </div>
            ';

            $ville = ($master->ville !== '') ? '<b>' . $this->lang->line('ville') . ' : </b> ' . $master->ville : '';

            $top_div_1 = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #000;">
                            <div style="float:left;height:15px; width:55%;" ><b>' . $this->lang->line('nomrs') . ' : </b> ' . $master->client . '</div>
                            <div style="height:20px; margin-top:0px; float:right; width:40%">' . $ville . '</div>
                          </div>';
            $top_div = '<div style="width:100%; text-align:right; margin-top:5px; margin-bottom:10px;"><b>' . $this->lang->line('date') . ': </b> ' . $master->datePaie . '</div>'
                    . '<div style="width:100%; text-align:center; margin-bottom:10px;"><b>' . $this->lang->line('paiecltnum') . ': </b> ' . $master->numPaie . '</div>'
                    . '<div style="width:100%; text-align:left;  margin-bottom:10px;"><b>' . $this->lang->line('doita') . ' </b> </div>
                     ' . $top_div_1;

            $fields[0] = array("property" => "style='text-align:center;'", "value" => "_lineNo_");
            $fields[1] = array("property" => "style='text-align:left;'", "value" => "description");
            $fields[2] = array("property" => "style='text-align:right;'", "value" => "montantNet");
            $fields[3] = array("property" => "style='text-align:right;'", "value" => "montantPayer");
            $fields[4] = array("property" => "style='text-align:right;'", "value" => "restePayer");
            $fields[5] = array("property" => "style='text-align:right; background:#f5f5f5;'", "value" => "montant");
            $header[0] = array("property" => "style='text-align:center;width:50px;'", "value" => '#');
            $header[1] = array("property" => "style='text-align:left;'", "value" => 'Désignation');
            $header[2] = array("property" => "style='text-align:right;width:120px;'", "value" => 'Montant net');
            $header[3] = array("property" => "style='text-align:right;width:120px;'", "value" => 'Cumul versement');
            $header[4] = array("property" => "style='text-align:right;width:120px;'", "value" => 'Reste à payer');
            $header[5] = array("property" => "style='text-align:right; width:120px;'", "value" => 'Montant versé');

            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

            $responsable = '<div style="width:100%; text-align:right; margin-top:10px; margin-bottom:30px;"><b>' . $this->lang->line('lacomptabilite') . '</b></div><div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;;">' . $master->user . '</div>';
            if ($this->session->userdata('signature_numerique')) {
                $responsable = '<div style="text-align: right;margin-top: 5px; width: 100%;"><img src="dbfiles/signature_numerique/' . $this->session->userdata('signature_numerique') . '" alt="No signature found" /></div>';
            }

            $this->koriss_report->set_html_header_footer("compta");
            $this->koriss_report->addContent($top_div);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent($bottom_div . $responsable);
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "rpt_status" => $r, "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . '?' . date('YmdHis') . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('general/edit_404', FALSE, TRUE), "footer" => $footer));
        }
    }
}

//end class
