<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bibliotheque extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : 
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
        $this->load->model('recordSet');
        $this->lang->load("bibliotheque", $this->session->userdata('language'));
        $this->idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $this->load->helper('functions_helper');
    }

    // mise_au_rebut

    public function mise_au_rebut($ajax = FALSE) {
        $data['displaymode'] = 'tabualaire';
        $rs = new RecordSet();
        $para = array();
        if ($rs->isAuthorized(8007)) {
            if ($this->input->post("search") > 0) {
                $para = array($this->idInstitution, $rs->toDate($this->input->post("dd")), $rs->toDate($this->input->post("df")), '%' . $this->input->post("observation") . '%');
                $and = '';
                if ($this->input->post("option") !== '') {
                    $para[] = $this->input->post("option");
                    $and .= ' and isConfirmed = ? ';
                }

                $data['dataset'] = $rs->sql('Select r.id,  CONCAT(if(r.id<100000,lpad(r.id,5,"0"),r.id), r.formNo) as numrebut, date_format(dateRebut, "%d/%m/%Y") as dateRebut, observation, montantNet, isConfirmed '
                        . 'From dbs_biblio_mise_au_rebut r where idInstitution = ?  and dateRebut between ? and ? and observation like ? ' . $and, $para);

                if ($this->input->post("displaymode") == 'pdf') {
                    $data['displaymode'] = 'pdf';
                    $this->load->library('koriss_report');
                    $amounttotal = 0;
                    if ($data['dataset']) {
                        foreach ($data['dataset'] as $row) {
                            $amounttotal += $row->montantNet;
                            $row->montantNet = gl_format_number($row->montantNet);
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
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "dateRebut");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "numrebut");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "observation");
                    $fields[4] = array("property" => "style='text-align:right;'", "value" => "montantNet");

                    $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('date'));
                    $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numrebut'));
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('observation'));
                    $header[4] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('montanttotal'));

                    $table = $this->koriss_report->generate_table($data['dataset'], $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('listrebut'));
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
                    $data['url'] =  $this->koriss_report->furl.'?'.date('YmdHis');
                }
            } else {
                $data['dataset'] = $rs->sql('Select r.id,  CONCAT(if(r.id<100000,lpad(r.id,5,"0"),r.id), r.formNo) as numrebut, date_format(dateRebut, "%d/%m/%Y") as dateRebut, observation, montantNet, isConfirmed '
                        . 'From dbs_biblio_mise_au_rebut r where idInstitution = ?  order by id desc limit 0,5 ', $this->idInstitution);
            }
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/mise_au_rebut_liste', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function mise_au_rebut_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8007)) {
            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 And qte > 0 and l.idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/mise_au_rebut_new', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function mise_au_rebut_save() {
        $rs = new RecordSet();
        $date = $rs->toDate($this->input->post("date"));
        $formNo = $this->input->post("formNo");
        $observation = $this->input->post("observation");
        $montantTotal = $this->input->post("montantTotal");
        $detail = $rs->jsonToArray($this->input->post("detail"));
        $n = sizeof($detail);
        if ($detail) {
            $data = array(
                "dateRebut" => $date,
                "formNo" => $formNo,
                "observation" => $observation,
                "montantNet" => $montantTotal,
                "createdBy" => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $res = $rs->insert($data, "dbs_biblio_mise_au_rebut");
            if ($res) {
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        "idLivre" => $detail[$i]->livre,
                        "idRebut" => $res,
                        "qte" => $detail[$i]->qte,
                        "prixUnit" => $detail[$i]->prixunit
                    );
                    $rs->insert($data, "dbs_biblio_mise_au_rebut_livre");
                }
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function mise_au_rebut_update() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $date = $rs->toDate($this->input->post("date"));
        $formNo = $this->input->post("formNo");
        $observation = $this->input->post("observation");
        $montantTotal = $this->input->post("montantTotal");
        $detail = $rs->jsonToArray($this->input->post("detail"));
        $n = sizeof($detail);
        if ($detail) {
            $data = array(
                "dateRebut" => $date,
                "formNo" => $formNo,
                "observation" => $observation,
                "montantNet" => $montantTotal
            );
            $res = $rs->update($data, array('id' => $id), "dbs_biblio_mise_au_rebut");
            $rs->query('delete from dbs_biblio_mise_au_rebut_livre where idRebut =? ', $id);
            if ($res) {
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        "idLivre" => $detail[$i]->livre,
                        "idRebut" => $id,
                        "qte" => $detail[$i]->qte,
                        "prixUnit" => $detail[$i]->prixunit
                    );
                    $rs->insert($data, "dbs_biblio_mise_au_rebut_livre");
                }
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function mise_au_rebut_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8007)) {
            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 and qte > 0 And l.idInstitution = ?", $this->idInstitution);
            $id = $this->input->post("id");
            $res = $rs->sql('Select * from dbs_biblio_mise_au_rebut where id = ?', $id);
            if ($ajax) {
                if ($res) {
                    $data['rebut'] = $res[0];
                    $data['rebut_detail'] = $rs->sql('Select idLivre, concat(reference," - ", titre) as livre, a.qte, prixUnit, prixUnit*a.qte as total '
                            . 'From dbs_biblio_mise_au_rebut_livre a, dbs_biblio_livre l '
                            . 'Where a.idLivre = l.id and idRebut = ?', $id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/mise_au_rebut_edit', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/edit_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function mise_au_rebut_confirm() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "isConfirmed" => 1
        );
        $rs->update($data, array("id" => $id), "dbs_biblio_mise_au_rebut");
        $res = $rs->sql('select idLivre, qte from dbs_biblio_mise_au_rebut_livre where idRebut = ? ', $id);
        if ($res) {
            foreach ($res as $row) {
                $rs->query('update dbs_biblio_livre set qte = qte - ? where id = ? ', array($row->qte, $row->idLivre));
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function mise_au_rebut_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->delete(array("id" => $id, "idInstitution" => $this->idInstitution), "dbs_biblio_mise_au_rebut");
        if ($res) {
            $rs->delete(array("idRebut" => $id), "dbs_biblio_mise_au_rebut_livre");
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function mise_au_rebut_print() {
        $this->load->library('koriss_report');
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select r.id,  CONCAT(if(r.id<100000,lpad(r.id,5,"0"),r.id), r.formNo) as numrebut, date_format(dateRebut, "%d/%m/%Y") as dateRebut, observation, montantNet, isConfirmed '
                        . 'From dbs_biblio_mise_au_rebut r where id ', $id);
        if ($res) {
            $master = $res[0];
           $detail = $rs->sql('Select idLivre, concat(reference," - ", titre) as livre, a.qte, prixUnit, prixUnit*a.qte as total '
                                        . 'From dbs_biblio_mise_au_rebut_livre a, dbs_biblio_livre l '
                                        . 'Where a.idLivre = l.id and idRebut = ?', $id);
            if ($detail) {
                foreach ($detail as $row) {
                    $row->total = gl_format_number($row->total);
                    $row->prixUnit = gl_format_number($row->prixUnit);
                }
            }
            $bottom_div = '<div style="width:50%; float:right; margin-top:10px;">
                                <table style="width:100%;">
                                     <tr>
                                         <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                                         <td class="ar">' . gl_format_number($master->montantNet) . '</td>
                                     </tr>
                                </table>
                            </div>
                         ';
            $top_div = '<div style="width:100%; text-align:right; margin-top:5px; margin-bottom:10px;"><b>' . $this->lang->line('date') . ': </b> ' . $master->dateRebut . '</div>'
                    . '<div style="width:100%; text-align:center; margin-bottom:10px;"><b>' . $this->lang->line('numrebut') . ': </b> ' . $master->numrebut . '</div>';
                    
            $note = '<div style="width:100%;">
                        <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:100px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $master->observation . '</div></div>
                    </div>';
            $fields[0] = array("property" => "style='text-align:left;'", "value" => "livre");
            $fields[1] = array("property" => "style='text-align:center;'", "value" => "qte");
            $fields[2] = array("property" => "style='text-align:right;'", "value" => "prixUnit");
            $fields[3] = array("property" => "style='text-align:right;'", "value" => "total");
            $header[0] = array("property" => "style='text-align:left;'", "value" => $this->lang->line("livre"));
            $header[1] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('qte'));
            $header[2] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('prixunit'));
            $header[3] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('prixtotal'));
            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
            $this->koriss_report->set_html_header_footer("ex");
            $this->koriss_report->addContent($top_div . $note);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent($bottom_div . '<div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('ledirecteur') . '</div>');
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            print 'fail';
        }
    }

    //Approvisionnement

    public function approvisionnement($ajax = FALSE) {
        $data['displaymode'] = 'tabualaire';
        $rs = new RecordSet();
        $para = array();
        if ($rs->isAuthorized(8006)) {
            if ($this->input->post("search") > 0) {
                $para = array($rs->toDate($this->input->post("dd")), $rs->toDate($this->input->post("df")), '%' . $this->input->post("remarque") . '%', $this->idInstitution);
                $and = '';
                if ($this->input->post("fournisseur") > 0) {
                    $para[] = $this->input->post("fournisseur");
                    $and .= ' and idFournisseur = ? ';
                }

                if ($this->input->post("option") !== '') {
                    $para[] = $this->input->post("option");
                    $and .= ' and isConfirmed = ? ';
                }

                $data['dataset'] = $rs->sql('Select appro.id, date_format(dateAppro, "%d/%m/%Y") as dateAppro, CONCAT(if(appro.id<100000,lpad(appro.id,5,"0"),appro.id), appro.formNo) as numappro, f.nom as fournisseur, remarque, montantNet , isConfirmed
                    from dbs_biblio_approvisionnement appro, dbs_biblio_fournisseur f where f.id=appro.idFournisseur and dateAppro Between ? and ? and remarque like ? and appro.idInstitution = ?' . $and, $para);

                if ($this->input->post("displaymode") == 'pdf') {
                    $data['displaymode'] = 'pdf';
                    $this->load->library('koriss_report');
                    $amounttotal = 0;
                    if ($data['dataset']) {
                        foreach ($data['dataset'] as $row) {
                            $amounttotal += $row->montantNet;
                            $row->montantNet = gl_format_number($row->montantNet);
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
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "dateAppro");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "numappro");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "fournisseur");
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "remarque");
                    $fields[5] = array("property" => "style='text-align:right;'", "value" => "montantNet");

                    $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('date'));
                    $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numapprovisionnement'));
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('fournisseur'));
                    $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));
                    $header[5] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('montanttotal'));

                    $table = $this->koriss_report->generate_table($data['dataset'], $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('listeapprovisionnement'));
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
                    $data['url'] =  $this->koriss_report->furl.'?'.date('YmdHis');
                }
            } else {
                $data['dataset'] = $rs->sql('Select appro.id, date_format(dateAppro, "%d/%m/%Y") as dateAppro, CONCAT(if(appro.id<100000,lpad(appro.id,5,"0"),appro.id), appro.formNo) as numappro, f.nom as fournisseur, remarque, montantNet , isConfirmed
                    from dbs_biblio_approvisionnement appro, dbs_biblio_fournisseur f where f.id=appro.idFournisseur and appro.idInstitution = ? ORDER BY appro.id DESC limit 0,10', $this->idInstitution);
            }
            $data['rsFsr'] = new RecordSet("Select id, nom, tel  from dbs_biblio_fournisseur where isDeleted = 0 and idInstitution =" . $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/approvisionnement_list', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function approvisionnement_print() {
        $this->load->library('koriss_report');
        $this->lang->load("num_to_word", $this->session->userdata('language'));
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->sql('Select appro.id, date_format(dateAppro, "%d/%m/%Y") as dateAppro, CONCAT(if(appro.id<100000,lpad(appro.id,5,"0"),appro.id), appro.formNo) as numappro, f.nom as fournisseur, remarque, montantNet ,numReg, rccm, ville
                    from dbs_biblio_approvisionnement appro, dbs_biblio_fournisseur f where f.id=appro.idFournisseur and appro.id = ?', $id);
        if ($res) {
            $master = $res[0];
            $detail = $rs->sql('Select idLivre, concat(reference," - ", titre) as livre, a.qte, prixUnit, prixUnit*a.qte as total '
                    . 'From dbs_biblio_approvisionnement_livre a, dbs_biblio_livre l '
                    . 'Where a.idLivre = l.id and idAppro = ?', $id);
            if ($detail) {
                foreach ($detail as $row) {
                    $row->total = gl_format_number($row->total);
                    $row->prixUnit = gl_format_number($row->prixUnit);
                }
            }
            $bottom_div = '<div style="width:50%; float:right; margin-top:10px;">
                                <table style="width:100%;">
                                     <tr>
                                         <td class="ar">' . $this->lang->line('montanttotal') . '</td>
                                         <td class="ar">' . gl_format_number($master->montantNet) . '</td>
                                     </tr>
                                </table>
                            </div>
                         ';
            $ville = ($master->ville !== '') ? '<b>' . $this->lang->line('ville') . ' : </b> ' . $master->ville : '';
            $top_div_1 = ' <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #777777;">
                            <div style="float:left;height:15px; width:55%;" ><b>' . $this->lang->line('nomrs') . ' : </b> ' . $master->fournisseur . '</div>
                            <div style="height:20px; margin-top:0px; float:right; width:40%">' . $ville . '</div>
                   ';
            if ($master->numReg !== '' && $master->rccm !== '') {
                $top_div_1 .= '<div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('numreg') . ' : </b> ' . $master->numReg . '</div>
                 <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('numrccm') . ' : </b> ' . $master->rccm . '</div>
                 ';
            }
            $top_div_1 .= '</div>';
            $top_div = '<div style="width:100%; text-align:right; margin-top:5px; margin-bottom:10px;"><b>' . $this->lang->line('date') . ': </b> ' . $master->dateAppro . '</div>'
                    . '<div style="width:100%; text-align:center; margin-bottom:10px;"><b>' . $this->lang->line('numapprovisionnement') . ': </b> ' . $master->numappro . '</div>'
                    . '<div style="width:100%; text-align:left;  margin-bottom:10px;"><b>' . $this->lang->line('doita') . ' </b> </div>
                     ' . $top_div_1;
            $note = '<div style="width:100%;">
                        <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:100px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >. ' . $master->remarque . '</div></div>
                    </div>';
            $fields[0] = array("property" => "style='text-align:left;'", "value" => "livre");
            $fields[1] = array("property" => "style='text-align:center;'", "value" => "qte");
            $fields[2] = array("property" => "style='text-align:right;'", "value" => "prixUnit");
            $fields[3] = array("property" => "style='text-align:right;'", "value" => "total");
            $header[0] = array("property" => "style='text-align:left;'", "value" => $this->lang->line("livre"));
            $header[1] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('qte'));
            $header[2] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('prixunit'));
            $header[3] = array("property" => "style='text-align:right; width:120px;'", "value" => $this->lang->line('prixtotal'));
            $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');
            $this->koriss_report->set_html_header_footer("ex");
            $this->koriss_report->addContent($top_div . $note);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent($bottom_div . '<div style="width:100%; text-align:right; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('ledirecteur') . '</div>');
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            print 'fail';
        }
    }

    public function approvisionnement_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8006)) {
            $data['rsFsr'] = new RecordSet("Select id, nom, tel  from dbs_biblio_fournisseur where isDeleted = 0 and idInstitution =" . $this->idInstitution);
            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 And l.idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/approvisionnement_new', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function approvisionnement_confirm() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "updatedBy" => element('idUser', $this->session->userdata('logdata')),
            "isConfirmed" => 1
        );
        $rs->update($data, array("id" => $id), "dbs_biblio_approvisionnement");
        $res = $rs->sql('select idLivre, qte from dbs_biblio_approvisionnement_livre where idAppro = ? ', $id);
        if ($res) {
            foreach ($res as $row) {
                $rs->query('update dbs_biblio_livre set qte = qte + ? where id = ? ', array($row->qte, $row->idLivre));
            }
        }
        print json_encode(array("status" => "success"));
    }

    public function approvisionnement_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8006)) {
            $data['rsFsr'] = new RecordSet("Select id, nom, tel  from dbs_biblio_fournisseur where isDeleted = 0 and idInstitution =" . $this->idInstitution);
            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 And l.idInstitution = ?", $this->idInstitution);
            $id = $this->input->post("id");
            $res = $rs->sql('Select * from dbs_biblio_approvisionnement where id = ?', $id);
            if ($ajax) {
                if ($res) {
                    $data['appro'] = $res[0];
                    $data['appro_detail'] = $rs->sql('Select idLivre, concat(reference," - ", titre) as livre, a.qte, prixUnit, prixUnit*a.qte as total '
                            . 'From dbs_biblio_approvisionnement_livre a, dbs_biblio_livre l '
                            . 'Where a.idLivre = l.id and idAppro = ?', $id);
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/approvisionnement_edit', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/edit_404', FALSE, TRUE), "footer" => $footer));
                }
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function approvisionnement_save() {
        $rs = new RecordSet();
        $date = $rs->toDate($this->input->post("date"));
        $formNo = $this->input->post("formNo");
        $fournisseur = $this->input->post("fournisseur");
        $remarque = $this->input->post("remarque");
        $montantTotal = $this->input->post("montantTotal");
        $detail = $rs->jsonToArray($this->input->post("detail"));
        $n = sizeof($detail);
        if ($detail) {
            $data = array(
                "dateAppro" => $date,
                "formNo" => $formNo,
                "idFournisseur" => $fournisseur,
                "remarque" => $remarque,
                "montantNet" => $montantTotal,
                "createdBy" => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $res = $rs->insert($data, "dbs_biblio_approvisionnement");
            if ($res) {
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        "idLivre" => $detail[$i]->livre,
                        "idAppro" => $res,
                        "qte" => $detail[$i]->qte,
                        "prixUnit" => $detail[$i]->prixunit
                    );
                    $rs->insert($data, "dbs_biblio_approvisionnement_livre");
                }
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function approvisionnement_update() {
        $rs = new RecordSet();
        $date = $rs->toDate($this->input->post("date"));
        $formNo = $this->input->post("formNo");
        $fournisseur = $this->input->post("fournisseur");
        $remarque = $this->input->post("remarque");
        $montantTotal = $this->input->post("montantTotal");
        $detail = $rs->jsonToArray($this->input->post("detail"));
        $n = sizeof($detail);
        if ($detail) {
            $data = array(
                "dateAppro" => $date,
                "formNo" => $formNo,
                "idFournisseur" => $fournisseur,
                "remarque" => $remarque,
                "montantNet" => $montantTotal
            );
            $res = $rs->update($data, array('id' => $this->input->post("id")), "dbs_biblio_approvisionnement");
            $rs->query('Delete from dbs_biblio_approvisionnement_livre where idAppro = ?', $this->input->post("id"));
            if ($res) {
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        "idLivre" => $detail[$i]->livre,
                        "idAppro" => $this->input->post("id"),
                        "qte" => $detail[$i]->qte,
                        "prixUnit" => $detail[$i]->prixunit
                    );
                    $rs->insert($data, "dbs_biblio_approvisionnement_livre");
                }
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function approvisionnement_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $res = $rs->delete(array("id" => $id, "idInstitution" => $this->idInstitution), "dbs_biblio_approvisionnement");
        if ($res) {
            $rs->delete(array("idAppro" => $id), "dbs_biblio_approvisionnement_livre");
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    ///ajustement
    
    public function ajustement($ajax = FALSE) {
        $data['displaymode'] = 'tabualaire';
        $rs = new RecordSet();
        $para = array();
        if ($rs->isAuthorized(8008)) {
            if ($this->input->post("search") > 0) {
                $para = array($rs->toDate($this->input->post("dd")), $rs->toDate($this->input->post("df")), '%' . $this->input->post("description") . '%', $this->idInstitution);
                $data['dataset'] = $rs->sql('Select a.id, numAjustement, a.isConfirmed, date_format(dateAjustement,"%d/%m/%Y") as dateAjustement, description, u.nomPren as user '
                        . 'From dbs_sys_user u, dbs_biblio_ajustement a where a.createdBy=u.id and a.isDeleted = 0 and dateAjustement between ? and ?  and description like ? and a.idInstitution = ? order by id desc', $para);
                
            } else {
                $data['dataset'] = $rs->sql('Select a.id, numAjustement, a.isConfirmed, date_format(dateAjustement,"%d/%m/%Y") as dateAjustement, description, u.nomPren as user '
                        . 'From dbs_sys_user u, dbs_biblio_ajustement a where a.createdBy=u.id and a.isDeleted = 0 and idInstitution = ? order by id desc limit 0,100', $this->idInstitution);
            }
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/ajustement_list', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function ajustement_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8008)) {
            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement, qte from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 And l.idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/ajustement_new', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function ajustement_view($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select *, date_format(dateAjustement,"%d/%m/%Y") as dateAjustement from dbs_biblio_ajustement where id = ?', $this->input->post('id'));
        if ($rs->isAuthorized(8008) && $res) {
            $data['ajustement']= $res[0];
            $data['details'] = $rs->sql('Select d.*, concat(reference," - ", titre) as livre from dbs_biblio_livre l, dbs_biblio_ajustement_livres d '
                    . 'Where d.idLivre=l.id and d.idAjustement = ? ', $this->input->post('id'));
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/ajustement_view', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function ajustement_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $res = $rs->sql('Select *, date_format(dateAjustement,"%d/%m/%Y") as dateAjustement from dbs_biblio_ajustement where id = ?', $this->input->post('id'));
        if ($rs->isAuthorized(8008) && $res) {
            $data['ajustement']= $res[0];
            $data['details'] = $rs->sql('Select d.*, concat(reference," - ", titre) as livre from dbs_biblio_livre l, dbs_biblio_ajustement_livres d '
                    . 'Where d.idLivre=l.id and d.idAjustement = ? ', $this->input->post('id'));
            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement, qte from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 And l.idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/ajustement_edit', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }
    
    public function ajustement_save() {
        $rs = new RecordSet();
        $data = array(
            "description" => $this->input->post("adjust_description"),
            "dateAjustement" => $rs->toDate($this->input->post("adjust_date")),
            'createdBy' => element('idUser', $this->session->userdata('logdata')),
            "idInstitution" => $this->idInstitution
        );
        $id = $rs->insert($data, "dbs_biblio_ajustement");
        if ($id) {
            $num =  'A' . str_pad($id, 7, '0', STR_PAD_LEFT);
            $data = array('numAjustement' => $num);
            
            $rs->update($data, array('id' => $id), 'dbs_biblio_ajustement');
            
            $livre = $this->input->post("livre");
            $actuelle = $this->input->post("qteActuelle");
            $ajuster = $this->input->post("qteAjuste");
            $n = sizeof($livre);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idAjustement' => $id,
                    'idLivre' => $livre[$i],
                    'qteActuelle' => $rs->toNumeric($actuelle[$i]),
                    'qteAjuster' => $rs->toNumeric($ajuster[$i])
                        ), 'dbs_biblio_ajustement_livres');
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function ajustement_update() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "description" => $this->input->post("adjust_description"),
            "dateAjustement" => $rs->toDate($this->input->post("adjust_date")),
            'createdBy' => element('idUser', $this->session->userdata('logdata')),
            "idInstitution" => $this->idInstitution
        );
        $res = $rs->update($data, array('id'=>$id), "dbs_biblio_ajustement");
        if ($res) {
            $rs->delete(array('idAjustement' => $id), 'dbs_biblio_ajustement_livres');
            
            $livre = $this->input->post("livre");
            $actuelle = $this->input->post("qteActuelle");
            $ajuster = $this->input->post("qteAjuste");
            $n = sizeof($livre);
            for ($i = 0; $i < $n; $i++) {
                $rs->insert(array(
                    'idAjustement' => $id,
                    'idLivre' => $livre[$i],
                    'qteActuelle' => $rs->toNumeric($actuelle[$i]),
                    'qteAjuster' => $rs->toNumeric($ajuster[$i])
                        ), 'dbs_biblio_ajustement_livres');
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function ajustement_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array('isDeleted'=>1);
        $res = $rs->update($data, array('id'=>$id), "dbs_biblio_ajustement");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }
    
    public function ajustement_confirm() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "isConfirmed" => 1,
            'createdBy' => element('idUser', $this->session->userdata('logdata')),
        );
        $res = $rs->update($data, array('id'=>$id), "dbs_biblio_ajustement");
        if ($res) {
            $rs->query('Update dbs_biblio_livre set qte = (select qteAjuster from dbs_biblio_ajustement_livres where id = idLivre and idAjustement = ?) '
                    . 'where id in (select idLivre from dbs_biblio_ajustement_livres where idAjustement = ?)', array($id, $id));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    
    //para fournisseur start

    public function fournisseur($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8005)) {
            if ($ajax) {
                $data['list_fsr'] = $rs->sql('Select * from dbs_biblio_fournisseur where isDeleted = 0 and idInstitution = ' . $this->idInstitution);
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/fsr_list', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function fournisseur_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8005)) {
            if ($ajax) {

                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="fsr_conf_save()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/fsr_new', FALSE, TRUE), "footer" => $footer,));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function fournisseur_check_if_exist() {
        $rs = new RecordSet();
        $value = $this->input->post("value");
        $id = $this->input->post("id");
        if ($id > 0) {
            $rs->sql('Select nom from dbs_biblio_fournisseur where nom = ? and id != ? and idInstitution = ' . $this->idInstitution, array($value, $id));
        } else {
            $rs->sql('Select nom from dbs_biblio_fournisseur where nom = ? and idInstitution = ' . $this->idInstitution, $value);
        }

        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    public function fournisseur_save() {
        $rs = new RecordSet();
        $data = array(
            "nom" => $this->input->post("nom"),
            "numReg" => $this->input->post("numreg"),
            "rccm" => $this->input->post("rccm"),
            "tel" => $this->input->post("tel"),
            "email" => $this->input->post("email"),
            "bp" => $this->input->post("bp"),
            "ville" => $this->input->post("ville"),
            "adresse" => $this->input->post("adresse"),
            "createdBy" => element('idUser', $this->session->userdata('logdata')),
            "idInstitution" => $this->idInstitution
        );
        $status = $rs->insert($data, "dbs_biblio_fournisseur");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function fournisseur_update() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "nom" => $this->input->post("nom"),
            "numReg" => $this->input->post("numreg"),
            "rccm" => $this->input->post("rccm"),
            "tel" => $this->input->post("tel"),
            "email" => $this->input->post("email"),
            "bp" => $this->input->post("bp"),
            "ville" => $this->input->post("ville"),
            "adresse" => $this->input->post("adresse"),
            "updatedBy" => element('idUser', $this->session->userdata('logdata'))
        );
        $status = $rs->update($data, array('id' => $id), "dbs_biblio_fournisseur");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function fournisseur_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $data = array(
            "isDeleted" => 1,
            "updatedBy" => element('idUser', $this->session->userdata('logdata'))
        );
        $status = $rs->update($data, array('id' => $id), "dbs_biblio_fournisseur");
        if ($status) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function fournisseur_edit() {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8005)) {
            $id = $this->input->post("id");
            $res = $rs->sql('Select * from dbs_biblio_fournisseur where id = ?', $id);
            if ($res) {
                $data['fsr'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="fsr_conf_update()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/fsr_edit', $data, TRUE), "footer" => $footer,));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/edit_404', FALSE, TRUE), "footer" => $footer));
            }
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function fournisseur_get_all() {
        $rs = new RecordSet("Select id, nom, tel from dbs_biblio_fournisseur where isDeleted = 0 and idInstitution =  " . $this->idInstitution);
        print json_encode(array("status" => "success", "records" => $rs->resultObject));
    }

    // gestion des emprunt

    public function gestion_emprunt($ajax = FALSE) {
        $data['displaymode'] = 'tabualaire';
        $rs = new RecordSet();
        $para = array();
        if ($rs->isAuthorized(8004)) {
            if ($this->input->post("search") > 0) {
                $para = array($this->idInstitution, '%' . $this->input->post("matricule") . '%', '%' . $this->input->post("remarque") . '%');
                $and = '';

                if ($this->input->post("numemprunt") == '') {
                    $and .= ' and dateEmprunt between ? and ? ';
                    $para[] = $rs->toDate($this->input->post("dateEmprunt_dd"));
                    $para[] = $rs->toDate($this->input->post("dateEmprunt_df"));

                    if ($this->input->post("dateRetour_dd") !== '' && $this->input->post("dateRetour_df") !== '') {
                        $and .= ' and dateRetour between ? and ? ';
                        $para[] = $rs->toDate($this->input->post("dateRetour_dd"));
                        $para[] = $rs->toDate($this->input->post("dateRetour_df"));
                    }

                    if ($this->input->post("option") > 0) {
                        $and .= ' and (select count(*) from dbs_biblio_emprunt_etudiant_livre where idEmprunt = empr.id and dateRetour is null) > 0 ';
                    }
                } else {
                    $para[] = '%' . $this->input->post("numemprunt") . '%';
                    $and .= ' and CONCAT(if(empr.id<100000,lpad(empr.id,6,"0"),empr.id),empr.formNo) like ? ';
                }

                $data['dataset'] = $rs->sql('Select empr.id, date_format(dateEmprunt,"%d/%m/%Y") as dateEmprunt, date_format(dateRetour,"%d/%m/%Y") as dateRetour, 
                                                    CONCAT(if(empr.id<100000,lpad(empr.id,6,"0"),empr.id),empr.formNo) as numemprunt, empr.remarque,
                                                    CONCAT(e.nom, " ", e.prenom) AS etudiant, empr.isConfirmed
                                             From dbs_biblio_emprunt_etudiant empr, dbs_etudiant e
                                             where e.id = empr.idEtudiant and empr.idInstitution = ? and matricule like ? and empr.remarque like ?
                                            ' . $and, $para);

                if ($this->input->post("displaymode") == 'pdf') {
                    $data['displaymode'] = 'pdf';
                    $this->load->library('koriss_report');
                    $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                    $fields[1] = array("property" => "style='text-align:left;'", "value" => "dateEmprunt");
                    $fields[2] = array("property" => "style='text-align:left;'", "value" => "dateRetour");
                    $fields[3] = array("property" => "style='text-align:left;'", "value" => "numemprunt");
                    $fields[4] = array("property" => "style='text-align:left;'", "value" => "etudiant");
                    $fields[5] = array("property" => "style='text-align:left;'", "value" => "remarque");

                    $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                    $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('dateemprunt'));
                    $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('dateretourprevu'));
                    $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('numemprunt'));
                    $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('etudiant'));
                    $header[5] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('remarque'));

                    $table = $this->koriss_report->generate_table($data['dataset'], $fields, $header, 'class = "table table-bordered"');

                    $title = $this->koriss_report->get_rpt_title($this->lang->line('listeemprunt'));
                    $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                    $note = '<div style="width:100%;">
                        <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                    </div>';

                    $this->koriss_report->set_html_header_footer();
                    $this->koriss_report->addContent($rpt_date);
                    $this->koriss_report->addContent($title);
                    $this->koriss_report->addContent($note);
                    $this->koriss_report->addContent($table);
                    $r = $this->koriss_report->generate_pdf();
                    $data['url'] =  $this->koriss_report->furl.'?'.date('YmdHis');
                }
            } else {
                $data['dataset'] = $rs->sql('Select empr.id, date_format(dateEmprunt,"%d/%m/%Y") as dateEmprunt, date_format(dateRetour,"%d/%m/%Y") as dateRetour, 
                                                    CONCAT(if(empr.id<100000,lpad(empr.id,6,"0"),empr.id),empr.formNo) as numemprunt, empr.remarque,
                                                    CONCAT(e.nom, " ", e.prenom) AS etudiant, empr.isConfirmed
                                             From dbs_biblio_emprunt_etudiant empr, dbs_etudiant e
                                             where e.id = empr.idEtudiant and empr.idInstitution = ? order by empr.id DESC LIMIT 0,5
                                            ', $this->idInstitution);
            }
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/gestion_emprunt', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emprunt_new($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8004)) {
            $sql = "Select id, status, dateDebut, datefin, description "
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

            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 and qte > 0 And l.idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/gestion_emprunt_new', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emprunt_edit($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8004)) {
            $res = $rs->sql("select empr.*, matricule, CONCAT(nom,' ', prenom) AS nompren, email as email, tel "
                    . "from dbs_biblio_emprunt_etudiant empr, dbs_etudiant e where e.id = empr.idEtudiant and empr.id = ?", $this->input->post("id"));
            $data['emprunt'] = $res[0];
            $data['emprunt_livre'] = $rs->sql('select idLivre, reference, titre, e.libelle as emplacement from dbs_biblio_emprunt_etudiant_livre eel, '
                    . 'dbs_biblio_livre l LEFT OUTER JOIN dbs_biblio_emplacement e on e.id=l.idEmplacement '
                    . 'where eel.idLivre = l.id and idEmprunt = ?', $this->input->post("id"));
            $sql = "Select id, status, dateDebut, datefin, description "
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

            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 and qte > 0 And l.idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/gestion_emprunt_edit', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emprunt_save() {
        $rs = new RecordSet();
        $livre = json_decode($this->input->post("detail"));
        $createdby = element('idUser', $this->session->userdata('logdata'));
        if ($livre) {
            $data = array(
                "formNo" => $this->input->post("formNo"),
                "dateEmprunt" => $rs->toDate($this->input->post("dateEmprunt")),
                "dateRetour" => $rs->toDate($this->input->post("dateRetourprevu")),
                "idEtudiant" => $this->input->post("etudiant"),
                "remarque" => $this->input->post("remarque"),
                "isConfirmed" => $this->input->post("isConfirmed"),
                "idInstitution" => $this->idInstitution,
                "createdBy" => $createdby
            );
            $id = $rs->insert($data, 'dbs_biblio_emprunt_etudiant');
            $n = sizeof($livre);
            for ($i = 0; $i < $n; $i++) {
                $data_ = array(
                    'idEmprunt' => $id,
                    'idLivre' => $livre[$i]->livre
                );
                $rs->insert($data_, 'dbs_biblio_emprunt_etudiant_livre');
                $rs->query('Update dbs_biblio_livre set qte = qte - 1 where id = ? ', array($livre[$i]->livre));
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function emprunt_update() {
        $rs = new RecordSet();
        $livre = json_decode($this->input->post("detail"));
        $id = $this->input->post("id");
        if ($livre) {
            $data = array(
                "formNo" => $this->input->post("formNo"),
                "dateEmprunt" => $rs->toDate($this->input->post("dateEmprunt")),
                "dateRetour" => $rs->toDate($this->input->post("dateRetourprevu")),
                "remarque" => $this->input->post("remarque"),
                "isConfirmed" => $this->input->post("isConfirmed"),
            );
            $res = $rs->update($data, array('id' => $this->input->post("id")), 'dbs_biblio_emprunt_etudiant');
            $n = sizeof($livre);
            $rs->query('Update dbs_biblio_livre set qte = qte + 1 '
                    . 'where id in (select idLivre from dbs_biblio_emprunt_etudiant_livre where idEmprunt = ? )', $id);
            $rs->query('Delete from dbs_biblio_emprunt_etudiant_livre where idEmprunt = ?', $id);
            for ($i = 0; $i < $n; $i++) {
                $data_ = array(
                    'idEmprunt' => $id,
                    'idLivre' => $livre[$i]->livre
                );
                $rs->insert($data_, 'dbs_biblio_emprunt_etudiant_livre');
                $rs->query('Update dbs_biblio_livre set qte = qte - 1 where id = ? ', array($livre[$i]->livre));
            }
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function emprunt_confirm() {
        $rs = new RecordSet();
        $res = $rs->update(array('isConfirmed' => 1), array('id' => $this->input->post("id")), 'dbs_biblio_emprunt_etudiant');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function emprunt_print() {
        $this->load->library('koriss_report');
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $emprunt = $rs->sql('Select empr.id,CONCAT(matricule, " | ", e.nom, " ", e.prenom) AS etudiant, date_format(dateEmprunt,"%d/%m/%Y") as dateEmprunt, date_format(dateRetour,"%d/%m/%Y") as dateRetour, 
                                    CONCAT(if(empr.id<100000,lpad(empr.id,6,"0"),empr.id),empr.formNo) as numemprunt, empr.remarque, empr.isConfirmed
                             From dbs_biblio_emprunt_etudiant empr, dbs_etudiant e
                             where e.id = empr.idEtudiant and empr.id = ? 
                            ', $this->input->post("id"));
        if ($emprunt) {
            $master = $emprunt[0];
            $livre_emprunt = $rs->sql('select idLivre, reference, titre, e.libelle as emplacement from dbs_biblio_emprunt_etudiant_livre eel, '
                    . 'dbs_biblio_livre l LEFT OUTER JOIN dbs_biblio_emplacement e on e.id=l.idEmplacement '
                    . 'where eel.idLivre = l.id and idEmprunt = ?', $this->input->post("id"));

            $top_div = '<div style="width:100%; text-align:right; margin-top:5px; margin-bottom:10px;"><b>' . $this->lang->line('date') . ': </b> ' . date('d/m/Y') . '</div>'
                    . '<div style="width:100%; text-align:center; margin-bottom:10px;"><b>' . $this->lang->line('numemprunt') . ' : </b> ' . $master->numemprunt . '</div>'
                    . '<div style="width:100%; text-align:left;  margin-bottom:10px;"><b>' . $this->lang->line('doita') . ' </b> </div>
                     <div style="width:100%; text-align:left; margin-top:10px; margin-bottom:10px; padding-left:10px; padding-top:15px; padding-bottom:10px; border: 1px solid #777777;">
                            <div style="float:left;height:15px; width:100%;" ><b>' . $this->lang->line('etudiant') . ' : </b> ' . $master->etudiant . '</div>
                           <div style="float:left;height:15px; margin-top:15px; width:53%;" ><b>' . $this->lang->line('dateemprunt') . ' : </b> ' . $master->dateEmprunt . '</div>
                            <div style="height:20px; float:right; margin-top:0px; width:46%"><b>' . $this->lang->line('dateretour') . ' : </b> ' . $master->dateRetour . '</div>
                    </div>';


            $fields[0] = array("property" => "style='text-align:left;'", "value" => "reference");
            $fields[1] = array("property" => "style='text-align:center;'", "value" => "titre");
            $header[0] = array("property" => "style='text-align:left;'", "value" => $this->lang->line("reference"));
            $header[1] = array("property" => "style='text-align:center;'", "value" => $this->lang->line('titre'));
            $header[2] = array("property" => "style='text-align:left; width:200px'", "value" => $this->lang->line('observation'));
            $table = $this->koriss_report->generate_table($livre_emprunt, $fields, $header, 'class = "table table-bordered"');
            $this->koriss_report->set_html_header_footer("ex");
            $this->koriss_report->addContent($top_div);
            $this->koriss_report->addContent($table);
            $this->koriss_report->addContent('<div style="width:100%;"><div style="width:100%; text-align:left; margin-top:50px; margin-bottom:30px;">' . $this->lang->line('etudiant') . '</div><div style="width:100%; text-align:right; margin-top:-50px; margin-bottom:30px; float:right;">' . $this->lang->line('leresponsable') . '</div></div>');
            $r = $this->koriss_report->generate_pdf();
            print json_encode(array("status" => "success", "view" => "<object style='width: 100%; height: 100%;' data='" . $this->koriss_report->furl . "' type='application/pdf'> <p>Not found</p></object> "));
        } else {
            print 'fail';
        }
    }

    public function emprunt_delete() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $rs->query('Update dbs_biblio_livre set qte = qte + 1 '
                . 'where id in (select idLivre from dbs_biblio_emprunt_etudiant_livre where idEmprunt = ? )', $id);
        $rs->query('Delete from dbs_biblio_emprunt_etudiant_livre where idEmprunt = ?', $id);
        $rs->query('Delete from dbs_biblio_emprunt_etudiant where id = ? ', $id);
        print json_encode(array("status" => "success"));
    }

    public function emprunt_retour($ajax = FALSE) {
        $rs = new RecordSet();
        if ($rs->isAuthorized(8004)) {
            $res = $rs->sql("select empr.*, CONCAT(if(empr.id<100000,lpad(empr.id,6,'0'),empr.id),empr.formNo) as numemprunt, matricule, CONCAT(nom,' ', prenom) AS nompren, email as email, tel "
                    . "from dbs_biblio_emprunt_etudiant empr, dbs_etudiant e where e.id = empr.idEtudiant and empr.id = ?", $this->input->post("id"));
            $data['emprunt'] = $res[0];
            $data['emprunt_livre'] = $rs->sql('select idLivre, dateRetour, reference, titre, e.libelle as emplacement from dbs_biblio_emprunt_etudiant_livre eel, '
                    . 'dbs_biblio_livre l LEFT OUTER JOIN dbs_biblio_emplacement e on e.id=l.idEmplacement '
                    . 'where eel.idLivre = l.id and idEmprunt = ?', $this->input->post("id"));
            $sql = "Select id, status, dateDebut, datefin, description "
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

            $data["rsLivre"] = new RecordSet("Select l.id, concat(reference,' - ', titre) as livre, titre, reference, e.libelle as emplacement from dbs_biblio_livre l 
                                                 left outer join dbs_biblio_emplacement e on e.id = l.idEmplacement
                                                Where l.isDeleted = 0 and qte > 0 And l.idInstitution = ?", $this->idInstitution);
            if ($ajax) {
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/gestion_emprunt_retour', $data, TRUE)));
            }
        } else {
            if ($ajax) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emprunt_retour_save() {
        $rs = new RecordSet();
        $id = $this->input->post("id");
        $livre = json_decode($this->input->post("detail"));
        $n = sizeof($livre);
        for ($i = 0; $i < $n; $i++) {
            $data_ = array(
                'idEmprunt' => $id,
                'idLivre' => $livre[$i]->livre
            );
            if ($livre[$i]->date_retour !== '' && $livre[$i]->retourner == 'non') {
                $rs->query('Update dbs_biblio_livre set qte = qte + 1 where id = ? ', array($livre[$i]->livre));
            } elseif ($livre[$i]->date_retour == '' && $livre[$i]->retourner == 'oui') {
                $rs->query('Update dbs_biblio_livre set qte = qte - 1 where id = ? ', array($livre[$i]->livre));
            }
            $rs->update(array('dateRetour' => ($livre[$i]->date_retour == '') ? NULL : $rs->toDate($livre[$i]->date_retour)), array('idLivre' => $livre[$i]->livre, 'idEmprunt' => $id), 'dbs_biblio_emprunt_etudiant_livre');
        }
        $rs->update(array('remarque' => $this->input->post("remarque")), array('id' => $id), 'dbs_biblio_emprunt_etudiant');
        print json_encode(array("status" => "success"));
    }

    // ajax list etudiant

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

    // Livre

    public function livre($ajax = FALSE) {
        $rs = new RecordSet();
        $data['displaymode'] = 'tabulaire';
        $data["dataset"] = FALSE;
        $data["rsCategorie"] = new RecordSet("Select * from  dbs_biblio_categorie where idInstitution = ? ", $this->idInstitution);
        $data["rsEmplacement"] = new RecordSet("Select * from  dbs_biblio_emplacement where idInstitution = ? ", $this->idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(8003)) {
                if ($this->input->post("search") > 0) {
                    $and = '';
                    $para = array('%' . $this->input->post("auteurs") . '%', '%' . $this->input->post("reference") . '%', '%' . $this->input->post("titre") . '%');
                    if ($this->input->post("categorie") > 0) {
                        $para[] = $this->input->post("categorie");
                        $and .= ' and idCategorie = ? ';
                    }
                    if ($this->input->post("emplacement") > 0) {
                        $para[] = $this->input->post("emplacement");
                        $and .= ' and idEmplacement = ? ';
                    }

                    $data["dataset"] = $rs->sql("SELECT l.id, reference, titre, e.libelle as emplacement, auteurs, qte, document_electro,
                                                        ifnull((select count(*) from dbs_biblio_emprunt_etudiant_livre where idLivre = l.id),0) as qteSortie
                                                     from dbs_biblio_livre l, dbs_biblio_emplacement e
                                                     where l.isDeleted = 0 and e.id = l.idEmplacement and auteurs like ? and reference like ? and titre like ? and l.idInstitution = $this->idInstitution
                                                  " . $and, $para);
                    if ($this->input->post("viewmode") == 'pdf') {
                        $this->load->library('koriss_report');
                        $data['displaymode'] = 'pdf';
                        $fields[0] = array("property" => "style='text-align:center; width:50px;'", "value" => "_lineNo_");
                        $fields[1] = array("property" => "style='text-align:left;'", "value" => "reference");
                        $fields[2] = array("property" => "style='text-align:left;'", "value" => "titre");
                        $fields[3] = array("property" => "style='text-align:left;'", "value" => "auteurs");
                        $fields[4] = array("property" => "style='text-align:left;'", "value" => "emplacement");
                        $fields[5] = array("property" => "style='text-align:center;'", "value" => "qte");
                        $fields[6] = array("property" => "style='text-align:center;'", "value" => "qteSortie");

                        $header[0] = array("property" => "style='text-align:center;'", "value" => "#");
                        $header[1] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('reference'));
                        $header[2] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('titre'));
                        $header[3] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('auteurs'));
                        $header[4] = array("property" => "style='text-align:left;'", "value" => $this->lang->line('emplacement'));
                        $header[5] = array("property" => "style='text-align:center;width:50px;'", "value" => $this->lang->line('qtedispo'));
                        $header[6] = array("property" => "style='text-align:center;width:50px;'", "value" => $this->lang->line('qtesortie'));

                        $table = $this->koriss_report->generate_table($rs->resultObject, $fields, $header, 'class = "table table-bordered"');

                        $title = $this->koriss_report->get_rpt_title($this->lang->line('listedeslivre'));
                        $rpt_date = $this->koriss_report->get_rpt_date('<b>Date: </b>' . date('d/m/Y'));

                        $note = '<div style="width:100%;">
                                    <div style="width:100%; text-align:left; margin-top:5px; margin-bottom:15px;"><b>' . $this->lang->line('observation') . ' : </b><div style="margin-left:95px;margin-top:-20px; height:0px; width:100%; border-bottom:1px dotted #000;" >.</div></div>
                                </div>';

                        $this->koriss_report->set_html_header_footer();
                        $this->koriss_report->addContent($rpt_date);
                        $this->koriss_report->addContent($title);
                        $this->koriss_report->addContent($note);
                        $this->koriss_report->addContent($table);
                        $r = $this->koriss_report->generate_pdf();
                        $data['url'] =  $this->koriss_report->furl.'?'.date('YmdHis');
                    }
                }
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/livre', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function livre_new($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        $data["rsCategorie"] = new RecordSet("Select * from  dbs_biblio_categorie where idInstitution = ? ", $this->idInstitution);
        $data["rsEmplacement"] = new RecordSet("Select * from  dbs_biblio_emplacement where idInstitution = ? ", $this->idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(8003)) {
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_livre_save()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/livre_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function livre_edit($ajax = FALSE) {
        $this->load->library('general');
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_biblio_livre where id = ? ', $this->input->post("id"));
        $data['livre'] = $res[0];
        $data["rsCategorie"] = new RecordSet("Select * from  dbs_biblio_categorie where idInstitution = ? ", $this->idInstitution);
        $data["rsEmplacement"] = new RecordSet("Select * from  dbs_biblio_emplacement where idInstitution = ? ", $this->idInstitution);
        if ($ajax) {
            if ($rs->isAuthorized(8003)) {
                $footer = ' <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_livre_update()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/livre_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function livre_save() {
        $rs = new RecordSet();
        $res = $rs->sql('Select id  from dbs_biblio_livre where reference = ? and idInstitution = ? ', array($this->input->post('reference'), $this->idInstitution));
        if (!$res) {
            $data = array(
                'reference' => $this->input->post('reference'),
                'titre' => $this->input->post('titre'),
                'idCategorie' => $this->input->post('categorie'),
                'idEmplacement' => $this->input->post('emplacement'),
                'auteurs' => $this->input->post('auteurs'),
                'editeur' => $this->input->post('editeur'),
                'qte' => $this->input->post('qte'),
                'idInstitution' => $this->idInstitution,
                'createdBy' => element('idUser', $this->session->userdata('logdata'))
            );
            $res = $rs->insert($data, 'dbs_biblio_livre');
            if ($res) {
                $this->biblio_upload_files($res, 'livre_electronique');
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function livre_update() {
        $rs = new RecordSet();
        $res = $rs->sql('Select id  from dbs_biblio_livre where reference = ? and idInstitution = ? and id != ?', array($this->input->post('reference'), $this->idInstitution, $this->input->post('id')));
        if (!$res) {
            $data = array(
                'reference' => $this->input->post('reference'),
                'titre' => $this->input->post('titre'),
                'idCategorie' => $this->input->post('categorie'),
                'idEmplacement' => $this->input->post('emplacement'),
                'auteurs' => $this->input->post('auteurs'),
                'editeur' => $this->input->post('editeur'),
            );
            $res = $rs->update($data, array('id' => $this->input->post('id')), 'dbs_biblio_livre');
            if ($res) {
                $this->biblio_upload_files($this->input->post('id'), 'livre_electronique');
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function livre_delete() {
        $rs = new RecordSet();
        $res = $rs->update(array('isDeleted' => 1), array('id' => $this->input->post('id')), 'dbs_biblio_livre');
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function biblio_upload_files($id, $folder) {
        $rs = new RecordSet();
        $output_dir = "dbfiles/biblio/$folder/";
        $error = $_FILES["myfile"]["error"];
        if (isset($_FILES["myfile"]) && !$error) {
            $ext = pathinfo($_FILES["myfile"]["name"], PATHINFO_EXTENSION);
            $error = $_FILES["myfile"]["error"];
            $fileName = "biblio_" . "_" . $id . "_" . "." . $ext;
            move_uploaded_file($_FILES["myfile"]["tmp_name"], $output_dir . $fileName);
            switch ($folder) {
                case 'livre_electronique':
                    $rs->query('Update dbs_biblio_livre set document_electro = ? where id = ? ', array($fileName, $id));
                    break;
                default:
                    break;
            }
        }
    }

    public function biblio_download_livre() {
        $path = "dbfiles/biblio/livre_electronique/" . $this->uri->segment(3);
        if (file_exists($path)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($path));
            ob_clean();
            flush();
            readfile($path);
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

    public function livre_document_electronique_delete() {
        if ($this->input->post('fname')) {
            $rs = new RecordSet();
            $path = "dbfiles/biblio/livre_electronique/" . $this->input->post('fname');
            unlink($path);
            $rs->query('Update dbs_biblio_livre set document_electro = "" where id = ? ', array($this->input->post('id')));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * parameter categorie start
     * 
     */

    public function categorie($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(8002)) {
                $rs = new RecordSet("Select * from dbs_biblio_categorie where idInstitution = ?", $this->idInstitution);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/categorie_liste', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function categorie_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(8002)) {
                $res = $rs->sql('Select * from dbs_biblio_categorie where id = ?', $this->input->post("id"));
                $data['record'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button type="button" class="btn btn-primary" onclick="conf_update_categorie()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/categorie_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function categorie_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(8002)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_categorie()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/categorie_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function categorie_update() {
        $rs = new RecordSet();
        $rs->sql("Select * from dbs_biblio_categorie where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), $this->idInstitution));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("id")
            );
            $status = $rs->update(array("libelle" => $this->input->post("libelle")), $where, "dbs_biblio_categorie");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function categorie_save() {
        $rs = new RecordSet();
        $rs->sql("Select id from dbs_biblio_categorie where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), $this->idInstitution));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                "idInstitution" => $this->idInstitution
            );
            $status = $rs->insert($data, "dbs_biblio_categorie");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function categorie_get_all() {
        $rs = new RecordSet();
        $res = $rs->sql('Select * from dbs_biblio_categorie where idInstitution = ?', $this->idInstitution);
        print json_encode(array("status" => "success", "records" => $res));
    }

    /*
     * parameter categorie end
     * 
     */

    /*
     * parameter emplacement start
     * 
     */

    public function emplacement($ajax = FALSE) {
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(8001)) {
                $rs = new RecordSet("Select * from dbs_biblio_emplacement where idInstitution = ?", $this->idInstitution);
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/emplacement_liste', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emplacement_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(8001)) {
                $res = $rs->sql('Select * from dbs_biblio_emplacement where id = ?', $this->input->post("id"));
                $data['record'] = $res[0];
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button type="button" class="btn btn-primary" onclick="conf_update_emplacement()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/emplacement_trans', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emplacement_new($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("generalite", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(8001)) {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="conf_save_emplacement()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/bibliotheque/para/emplacement_trans', FALSE, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function emplacement_update() {
        $rs = new RecordSet();
        $rs->sql("Select * from dbs_biblio_emplacement where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), $this->idInstitution));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("id")
            );
            $status = $rs->update(array("libelle" => $this->input->post("libelle")), $where, "dbs_biblio_emplacement");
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
        $rs->sql("Select id from dbs_biblio_emplacement where libelle = ? AND idInstitution = ? ", array($this->input->post("libelle"), $this->idInstitution));
        if ($rs->numberRecord == 0) {
            $data = array(
                "libelle" => $this->input->post("libelle"),
                "idInstitution" => $this->idInstitution
            );
            $status = $rs->insert($data, "dbs_biblio_emplacement");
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
        $res = $rs->sql('Select * from dbs_biblio_emplacement where idInstitution = ?', $this->idInstitution);
        print json_encode(array("status" => "success", "records" => $res));
    }

    /*
     * parameter emplacement end
     * 
     */
}

//end class
