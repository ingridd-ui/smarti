<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Userguide extends CI_Controller {

    /**
     * Module: Gestion de stock
     * Created on : 23-06-2016
     * By : Korgho Issa
     **/
    
    public function __construct() {
        parent::__construct();
        $this->load->model('recordSet');
        $this->lang->load("sys_userguide", $this->session->userdata('language'));
    }
    
    public function manuel_fr($ajax = FALSE) {
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/userguide/manuel', FALSE, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/general/userguide/manuel', FALSE);
        }
    }

    public function index($ajax = FALSE) {
        $this->lang->load("sys_userguide", $this->session->userdata('language'));
        $this->load->library('viewloader');
        $this->viewloader->user_guide("index");
    }

    public function home($ajax = FALSE) {
        
    }

    public function execute_search($ajax = FALSE) {
        $option = $this->input->post("option");
        $seach_content = $this->input->post("seach_content");
        $rs = new RecordSet();
        $this->load->helper("functions");
        $from = '';
        switch ($option) {
            case "eleve":
                $from = 'dbs_view_search_eleve';
                break;
            case "prof":
                $from = 'dbs_view_search_professeur';
                break;
            case "livre":
                $from = 'dbs_view_search_livre';
                break;
            default:
                $from = 'dbs_view_search_userguide';
                break;
        }
        $data["option"] = $option;
        $data["seach_content"] = $seach_content;
        $this->lang->load("sys_general", $this->session->userdata('language'));
        $data["search_result"] = $rs->sql("SELECT * FROM $from WHERE content LIKE " . $rs->escape("%" . $seach_content . "%"));
        if ($data["search_result"]) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search/search_result', $data, TRUE)));
        } else {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
        }
    }
    
    public function get_search_content_by_target() {
        $option = $this->input->post("option");
        $target = $this->input->post("target");
        $this->lang->load("sys_general", $this->session->userdata('language'));
        $rs = new RecordSet();
        switch ($option) {
            case "userguide":
                $res = $rs->sql("Select * from dbs_ug_content where idTopic = ?", $target);
                if ($res) {
                    echo json_encode(array("status" => "success", "content" => $res[0]->contenu, "title" => $res[0]->titre));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            case "eleve":
                $currentYear = $this->get_scholar_year();
                $idAnnee = 0;
                if($currentYear)
                    $idAnnee = $currentYear[0]->id;
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["rsEleve"] = $rs->sql("SELECT e.*, DATE_FORMAT(dateNaissEleve, '%d/%m/%Y') as dateNaissEleve, IFNULL(c.description, 'noclasse') as classe
                          FROM dbs_eleve e, dbs_classe c 
                          WHERE e.idClasse = c.id AND e.idInstitution = $idInstitution AND e.id = ?
                    ", $target);
                if ($data["rsEleve"]) {
                    //Planifie de filtrer en fonction de l'annee en cours 
                    //Planifie ajouter discipline, retard ...
                    $data["rsPayment"] = $rs->sql("Select payeur,  DATE_FORMAT(datePayment, '%d/%m/%Y') as datePayment, montant
                                                    From dbs_compte_payment_eleve p
                                                    Where p.idAnnee = $idAnnee and p.idEleve = ?", $target);
                    $data["rsBiblio"] = $rs->sql("Select l.titre as livre,  DATE_FORMAT(dateEmpr, '%d/%m/%Y') as dateEmpr, remark
                                                    From dbs_biblio_emprunt_eleve e, dbs_biblio_livre l
                                                    Where l.id = e.idLivre and (e.dateRetourEffec is null or e.dateRetourEffec='') and e.idEleve = ?", $target);
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search/eleve', $data, TRUE)));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            case "prof":
                $this->load->helper("functions");
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["rsProfesseur"] = $rs->sql("SELECT * from dbs_professeur where idInstitution = $idInstitution AND id = ?
                    ", $target);
                if ($data["rsProfesseur"]) {
                    //Planifie de filtrer en fonction de l'annee en cours 
                    //Planifie ajouter discipline, retard ...
                    $data["rsTimetable"] = $rs->sql("Select s.*,  CONCAT(s.heureDebut,' - ', s.heureFin) AS heure, c.description AS classe, m.description AS matiere 
                                    from dbs_professeur_schedule s, dbs_matiere m, dbs_classe c
                                    where s.idClasse = c.id AND s.idMatiere = m.id AND c.idInstitution = $idInstitution AND s.idProf = ? ORDER BY m.description", $target);
                    $data["rsAbscense"] = $rs->sql(" Select dateAbs, totalHeure from dbs_professeur_abscense where idProf = ? and dateAbs >= ?
                                                   ", array($target, date("Y-m-d")));
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search/professeur', $data, TRUE)));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            case "livre":
                $this->load->helper("functions");
                $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
                $data["rsLivre"] = $rs->sql("Select l.*, GROUP_CONCAT(a.nompren SEPARATOR ', ') as auteurs, m.description as matiere, 
                                        c.description as categorie, e.nom as editeur,
                                        (IFNULL((select sum(ee.id) from dbs_biblio_emprunt_eleve ee where ee.idLivre = l.id and (ee.dateRetourEffec is null or ee.dateRetourEffec= '')),0)
                                            + 
                                         IFNULL((select sum(eemp.id) from dbs_biblio_emprunt_employee eemp where eemp.idLivre = l.id and (eemp.dateRetourEffec is null or eemp.dateRetourEffec= '')),0)
                                         +
                                         IFNULL((select sum(ep.id) from dbs_biblio_emprunt_professeur ep where ep.idLivre = l.id and (ep.dateRetourEffec is null or ep.dateRetourEffec= '')),0)
                                                ) as quantiteSortie
                                            from (((dbs_biblio_livre l left outer join dbs_matiere m ON m.id = l.idMatiere)
                                            left outer join dbs_biblio_livre_auteur_list al ON al.idLivre = l.id LEFT OUTER JOIN dbs_biblio_livre_auteur a
                                              ON a.id = al.idAuteur) left outer join dbs_biblio_livre_categorie c ON c.id = l.idCategorie)
                                              left outer join dbs_biblio_livre_editeur e on e.id = l.idEditeur
                                            where l.idInstitution = ? and l.id = ?
                                    group by l.id
                                    ", array($idInstitution, $target));
                if ($data["rsLivre"]) {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search/livre', $data, TRUE)));
                } else {
                    print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
                }
                break;
            default:
                break;
        }
    }

    public function get_topic_content() {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_content where idTopic = ?", $this->input->post("topic"));
        if ($res) {
            $t = $rs->sql("Select t.id as target, description
                           FROM dbs_ug_related_topic x, dbs_ug_topic t
                           WHERE x.idUg_related_y = t.id AND x.idUg_related_x = ? 
                                UNION
                           Select t.id as target, description
                           FROM dbs_ug_related_topic y, dbs_ug_topic t
                           WHERE y.idUg_related_x = t.id AND y.idUg_related_y = ? 
                            ", array($this->input->post("topic"), $this->input->post("topic")));
            $v = $rs->sql(" SELECT id as target, titre, vname
                            FROM dbs_ug_video 
                            WHERE idUgtopic = ?
                            ", $this->input->post("topic"));

            echo json_encode(array("status" => "success", "content" => $res[0]->contenu, "target" => $res[0]->id, "title" => $res[0]->titre, "video" => $v, "related_topic" => $t));
        } else {
            print json_encode(array("status" => "fail", "content" => $this->load->view('espace_admin/general/search_404', FALSE, TRUE)));
        }
    }

    public function customize_userguide($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_userguide", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        if ($ajax) {
            if ($rs->isAuthorized(20)) {

                $data["list_topic"] = $rs->sql("Select t.*, m.code as moduleCode
                                                From dbs_ug_topic t, dbs_ug_module m
                                                where t.idUgmodule = m.id
                                        ");
                $data["moduleList"] = $rs->sql("select id, code from dbs_ug_module where displayInMenu = 1");


                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/userguide/customize_ug', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function getpdf_userguide($target = 1) {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_content where id = ?", $target);
        $content = "";
        $title = '';
        if ($res) {
            $content = $res[0]->contenu;
            $title = $res[0]->titre;
        }

        $this->load->library('koriss_report');
        $this->koriss_report->set_html_header_footer();

        $header = '';
        $footer = '<div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; ">Page {PAGENO} / {nb}</div>';
        $this->koriss_report->set_html_header_footer($header . '<|>' . $footer);
        $this->koriss_report->addContent('<div style="width:50%; text-align:left; margin-top:-20px;"><img width="100px" height="50px" src="public/img/sys/logo_green_ug.png"></div> <hr/><h1 style="width:100%; text-align:center; margin-top:10px; margin-bottom:10px;">' . $title . '</h1>');
        $this->koriss_report->addContent($content);
        $r = $this->koriss_report->generate_pdf();
        $file = $this->koriss_report->furl;

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename=guide.pdf');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        readfile($file);
    }

    public function save_new_topic() {
        $rs = new RecordSet();
        $data = array(
            "langue" => $this->input->post("langue"),
            "description" => $this->input->post("description"),
            "idUgmodule" => $this->input->post("module")
        );
        $res = $rs->insert($data, "dbs_ug_topic");
        if ($res) {
            echo json_encode(array("status" => "success", "target" => $res));
        } else {
            echo json_encode(array("status" => "fail"));
        }
    }

    public function del_ug_topic() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code")
        );
        $res = $rs->delete($where, "dbs_ug_topic");
        if ($res) {

            //del video
            $res = $rs->sql("Select id,vname from dbs_ug_video where idUgtopic = ?", $this->input->post("target_code"));
            if ($res) {
                foreach ($res as $row) {
                    $vname = "public/ug_video/" . $row->vname;


                    if ($row->vname !== "" && file_exists($vname)) {
                        unlink($vname);
                    }
                    $rs->query("delete from dbs_ug_video where id= ?", $row->id);
                }
            }

            //del related toppic
            $rs->query("Delete from dbs_ug_related_topic where idUg_related_y = ? OR idUg_related_x = ?", array($this->input->post("target_code"), $this->input->post("target_code")));

            //del content
            $rs->query("Delete from dbs_ug_content where idTopic = ?", $this->input->post("target_code"));
            echo json_encode(array("status" => "success"));
        } else {
            echo json_encode(array("status" => "fail"));
        }
    }

    public function update_ug_topic() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("target_code")
        );
        $data = array(
            "langue" => $this->input->post("langue"),
            "description" => $this->input->post("description"),
            "idUgmodule" => $this->input->post("module")
        );
        $res = $rs->update($data, $where, "dbs_ug_topic");
        if ($res) {
            echo json_encode(array("status" => "success", "target" => $res));
        } else {
            echo json_encode(array("status" => "fail"));
        }
    }

    public function save_new_related_topic() {
        $rs = new RecordSet();
        $para = array(
            $this->input->post("topic_x"),
            $this->input->post("topic_y"),
            $this->input->post("topic_y"),
            $this->input->post("topic_x")
        );
        $res = $rs->sql("Select * from dbs_ug_related_topic where (idUg_related_y = ? and idUg_related_x = ?)
                            or (idUg_related_y = ? and idUg_related_x = ?)
                ", $para);
        if (!$res) {
            $data = array(
                "idUg_related_y" => $this->input->post("topic_y"),
                "idUg_related_x" => $this->input->post("topic_x")
            );
            $res = $rs->insert($data, "dbs_ug_related_topic");
            if ($res) {
                echo json_encode(array("status" => "success"));
            } else {
                echo json_encode(array("status" => "fail"));
            }
        } else {
            echo json_encode(array("status" => "success"));
        }
    }

    function get_related_topic() {
        $rs = new RecordSet();
        $t = $rs->sql("Select t.id as target, description
                           FROM dbs_ug_related_topic x, dbs_ug_topic t
                           WHERE x.idUg_related_y = t.id AND x.idUg_related_x = ? 
                                UNION
                           Select t.id as target, description
                           FROM dbs_ug_related_topic y, dbs_ug_topic t
                           WHERE y.idUg_related_x = t.id AND y.idUg_related_y = ? 
                            ", array($this->input->post("topic"), $this->input->post("topic")));
        echo json_encode(array("status" => "success", "recordSet" => $t));
    }

    public function delete_releted_topic() {
        $rs = new RecordSet();
        $where = array(
            "idUg_related_x" => $this->input->post("topic_x"),
            "idUg_related_y" => $this->input->post("topic_y")
        );
        $res = $rs->delete($where, "dbs_ug_related_topic");

        $where = array(
            "idUg_related_y" => $this->input->post("topic_x"),
            "idUg_related_x" => $this->input->post("topic_y")
        );
        $res = $rs->delete($where, "dbs_ug_related_topic");

        echo json_encode(array("status" => "success"));
    }

    public function get_video_list() {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_video where idUgtopic = ?
                         ", $this->input->post("topic"));
        echo json_encode(array("status" => "success", "recordSet" => $res));
    }

    public function ug_delete_video() {
        $rs = new RecordSet();
        $vname = "public/ug_video/" . $this->input->post("vname");

        if ($this->input->post("target") !== "" && file_exists($vname)) {
            unlink($vname);
        }
        $rs->query("delete from dbs_ug_video where id= ?", $this->input->post("target"));
        echo json_encode(array("status" => "success"));
    }

    public function save_new_video() {
        $output_dir = "public/ug_video/";
        $rs = new RecordSet();
        $ext = substr(strrchr($_FILES["select_video"]["name"], '.'), 1);
        $error = $_FILES["select_video"]["error"];
        $data = array(
            "titre" => $this->input->post("ug_video_title"),
            "idUgtopic" => $this->input->post("related_list_topic_video")
        );
        $res = $rs->insert($data, "dbs_ug_video");
        if ($res) {
            $fileName = "ug_v_" . $res . "." . $ext;
            move_uploaded_file($_FILES["select_video"]["tmp_name"], $output_dir . $fileName);
            $re = $rs->query("update dbs_ug_video set vname = ? where id = ?", array($fileName, $res));
        }

        echo json_encode(array("status" => "success"));
    }

    public function get_ug_content() {
        $rs = new RecordSet();
        $res = $rs->sql("Select * from dbs_ug_content where idTopic = ?", $this->input->post("topic"));
        if ($res) {
            echo json_encode(array("status" => "success", "title" => $res[0]->titre, "content" => $res[0]->contenu, "target" => $res[0]->id));
        } else {
            echo json_encode(array("status" => "success", "title" => "", "content" => "", "target" => "-1"));
        }
    }

    public function save_ug_content() {
        $rs = new RecordSet();
        $target = $this->input->post("target");
        if ($target > 0) {
            $where = array(
                "id" => $this->input->post("target")
            );
            $data = array(
                "contenu" => $this->input->post("content"),
                "titre" => $this->input->post("title")
            );
            $rs->update($data, $where, "dbs_ug_content");
        } else {
            $data = array(
                "contenu" => $this->input->post("content"),
                "titre" => $this->input->post("title"),
                "idTopic" => $this->input->post("topic")
            );
            $rs->insert($data, "dbs_ug_content");
        }
        echo json_encode(array("status" => "success"));
    }
    
    //Parameters 
  

}//end of class
