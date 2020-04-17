<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trash extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : administration controler 
     *
     */
    
    public $update_sql_after_delete = "";
    public $update_bind_data = FALSE;
    
    public function __construct() {
        parent::__construct();
        
        if (!$this->session->userdata('logdata')) {
            if($this->input->is_ajax_request()){
               show_error("Session Expired", 401);
            }  else {
               $this->login(); 
            }
        }
        
        $this->load->model('recordSet');
    }

    public function index() {

    }
    
    
    /*
     * Trash start
     */

    public function trashList($ajax = FALSE) {
        $this->lang->load("sys_general_trash", $this->session->userdata('language'));
        $data["nUserGroup"] = 0;
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/trash_list', $data, TRUE)));
        }
    }

    private function trashGetSql($code, $returnSql = TRUE) {
        $return = "";
        $rs = new RecordSet();
        switch ($code) {

            case md5("useraccount"):
                // should verify right b4 process

                if ($rs->isAuthorized(74)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                                    CONCAT(nomPren,'; ',email, '; ', contact ) as tDescription
                        FROM dbs_sys_admin_users
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_sys_admin_users";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("usergroup"):
                if ($rs->isAuthorized(72)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, description as tDescription
                        FROM dbs_sys_user_group
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_sys_user_group";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("nationalite"):
                if ($rs->isAuthorized(84)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, description as tDescription
                        FROM dbs_nationalite
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_nationalite";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("typedocument"):
                if ($rs->isAuthorized(83)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, description as tDescription
                        FROM dbs_type_document
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_type_document";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("niveauclasse"):
                if ($rs->isAuthorized(79)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, description as tDescription
                        FROM dbs_niveau
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_niveau";
                    }
                } else {
                    return "99_no_right";
                }
                break;
             case md5("classe"):
                if ($rs->isAuthorized(80)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, description as tDescription
                        FROM dbs_classe
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_classe";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("ecole"):
                if ($rs->isAuthorized(81)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, CONCAT (description, ' tel: ', tel) as tDescription
                        FROM dbs_ecoles
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_ecoles";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("categoryBudget"):
                if ($rs->isAuthorized(93)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                            CONCAT(description, IF(type=1,' (+) ',' (-) ')) as tDescription
                        FROM dbs_budget_category
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_budget_category";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("sanction"):
                if ($rs->isAuthorized(96)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                            brefDesc as tDescription
                        FROM dbs_discipline_sanction
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_discipline_sanction";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            default:
                $return = FALSE;
                break;
            case md5("matiere"):
                if ($rs->isAuthorized(98)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                           description as tDescription
                        FROM dbs_matiere
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_matiere";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("prof"):
                if ($rs->isAuthorized(100)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                           CONCAT(nom,' ', prenom, ' | ', tel ) AS tDescription
                        FROM dbs_professeur
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_professeur";
                    }
                } else {
                    return "99_no_right";
                }
                break;
             case md5("personnelle"):
                if ($rs->isAuthorized(16)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                           CONCAT(nom,' ', prenom, ' | ', tel ) AS tDescription
                        FROM dbs_employee
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_employee";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("elementsalaire"):
                if ($rs->isAuthorized(54)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          description AS tDescription
                        FROM dbs_salaire_element
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_salaire_element";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("biblio_author"):
                if ($rs->isAuthorized(101)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          nompren AS tDescription
                        FROM dbs_biblio_livre_auteur
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_livre_auteur";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("biblio_editeur"):
                if ($rs->isAuthorized(102)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          nom AS tDescription
                        FROM dbs_biblio_livre_editeur
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_livre_editeur";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("biblio_categorie"):
                if ($rs->isAuthorized(104)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          description AS tDescription
                        FROM dbs_biblio_livre_categorie
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_livre_categorie";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("biblio_emplacement"):
                if ($rs->isAuthorized(106)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          CONCAT(description, ' (',code,')') as tDescription
                        FROM dbs_biblio_emplacement
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_emplacement";
                    }
                } else {
                    return "99_no_right";
                }
                break;
                
            case md5("biblio_fournisseur"):
                if ($rs->isAuthorized(105)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          CONCAT(nom, ' (No.:',contact,')') as tDescription
                        FROM dbs_biblio_fournisseur
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_fournisseur";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("fraischolaire"):
                if ($rs->isAuthorized(82)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          CONCAT('[',code,'] ', description) as tDescription
                        FROM dbs_fraischolaire
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_fraischolaire";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("biblio_livre"):
                if ($rs->isAuthorized(103)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                          titre as tDescription
                        FROM dbs_biblio_livre
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_livre";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("approdirecte"):
                if ($rs->isAuthorized(38)) {
                    if ($returnSql) {
                        $return = "SELECT ap.id as tID, date_format(dateAppro,'%d/%m/%Y') AS tDateCreate,
                                            CONCAT(ap.noFacturefsr,' - ', f.nom )as tDescription
                        FROM dbs_biblio_appro_directe ap 
                            left outer join dbs_biblio_fournisseur f ON f.id = ap.idFournisseur
                        WHERE ap.isDeleted = 1 AND ap.idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_appro_directe";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("adjuststock"):
                if ($rs->isAuthorized(34)) {
                    if ($returnSql) {
                        $return = "SELECT a.id as tID, date_format(dateAdjust,'%d/%m/%Y') AS tDateCreate, motif as tDescription
                        FROM dbs_biblio_adjusment_stock a
                        WHERE a.isDeleted = 1 AND a.idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_biblio_adjusment_stock";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("comptebank"):
                if ($rs->isAuthorized(78)) {
                    if ($returnSql) {
                        $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                            CONCAT(bank,' [',compteNumber,']') as tDescription
                        FROM dbs_compte_bank
                        WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                    } else {
                        $return = "dbs_compte_bank";
                    }
                } else {
                    return "99_no_right";
                }
                break;
            case md5("mycontacts"):
                if ($returnSql) {
                    $return = "SELECT id as tID, date_format(createdOn,'%d/%m/%Y') AS tDateCreate, 
                        CONCAT(nompren,' [',tel,']') as tDescription
                    FROM dbs_sys_contact
                    WHERE isDeleted = 1 AND idInstitution = " . element('idInstitution', $this->session->userdata('logdata'));
                } else {
                    $return = "dbs_sys_contact";
                }
                break;
            default:
                $return = FALSE;
                break;
        }
        return $return;
    }

    private function trashIsDeletable($code, $parameter) {
        switch ($code) {
            case md5("usergroup"):
                $rs = new RecordSet();
                $rs->sql("SELECT id 
                          FROM dbs_sys_admin_users 
                          WHERE idGroup = ?
                          UNION
                          SELECT id
                          FROM dbs_eleve
                          WHERE idGroup = ?
                          UNION
                          SELECT id
                          FROM dbs_professeur
                          WHERE idGroup = ?
                          ", array($parameter, $parameter, $parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("useraccount"):
                return FALSE;
                break;
            case md5("nationalite"):
                $rs = new RecordSet();
                $rs->sql("SELECT id 
                          FROM dbs_eleve 
                          WHERE idNation = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("typedocument"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_documenteleve 
                          WHERE iddoc = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("niveauclasse"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_fraisniveau 
                          WHERE idNiveau = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("classe"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_eleve 
                          WHERE idClasse = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("ecole"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_eleve 
                          WHERE idExecole = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("categoryBudget"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_budget 
                          WHERE idCategory = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
             case md5("sanction"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_discipline 
                          WHERE idSanction = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("matiere"):
                return FALSE;
                break;
            case md5("prof"):
                return FALSE;
                break;
            case md5("personnelle"):
                return FALSE;
                break;
            case md5("elementsalaire"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_salaire_employee_element 
                          WHERE idElement = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("biblio_author"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_biblio_livre 
                          WHERE idAuteur = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("biblio_editeur"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_biblio_livre 
                          WHERE idEditeur = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("biblio_categorie"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_biblio_livre 
                          WHERE idCategorie = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("biblio_emplacement"):
                return FALSE;
                break;
            case md5("biblio_fournisseur"):
                return FALSE;
                break;
            case md5("biblio_livre"):
                return FALSE;
                break;
            case md5("approdirecte"):
                $rs = new RecordSet();
                if ($rs->isAuthorized(37)) {
                    $this->update_bind_data = TRUE;
                    $this->update_sql_after_delete = "Delete from dbs_biblio_appro_directe_livre 
                                                 where idAppro = ".$rs->escape($parameter);
                    return TRUE; 
                    return TRUE; 
                }  else {
                    return FALSE;
                }
                break;
            case md5("adjuststock"):
                $rs = new RecordSet();
                if ($rs->isAuthorized(58)) {
                    $this->update_bind_data = TRUE;
                    $this->update_sql_after_delete = "Delete from dbs_biblio_adjusment_stock_livres 
                                                 where idAdjust = ".$rs->escape($parameter);
                    return TRUE; 
                }  else {
                    return FALSE;
                }
                break;
            case md5("fraischolaire"):
                $rs = new RecordSet();
                $rs->sql("SELECT *
                          FROM dbs_fraisniveau 
                          WHERE idFrais = ?
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return FALSE;
                } else {
                    return TRUE;
                }
                break;
            case md5("comptebank"):
                return FALSE;
                break;
            case md5("mycontacts"):
                $rs = new RecordSet();
                //can only delete wht u have created
                $createdBy = element('idUser', $this->session->userdata('logdata'));
                $rs->sql("SELECT *
                          FROM dbs_sys_contact 
                          WHERE id = ? and createdBy = $createdBy
                          ", array($parameter));
                if ($rs->numberRecord > 0) {
                    return TRUE;
                } else {
                    return FALSE;
                }
                break;
            default:
                return FALSE;
                break;
        }
    }

    public function editTrash($ajax = FALSE) {
        $this->lang->load("sys_general_trash", $this->session->userdata('language'));
        if ($ajax) {
            $sqlStatement = $this->trashGetSql($this->input->post("action"));
            if ($sqlStatement) {
                if ($sqlStatement !== "99_no_right") {
                    $rs = new RecordSet();
                    $data["dataset"] = $rs->sql($sqlStatement);
                    $data["target"] = $this->input->post("action");
                    $data["view_title"] = $this->input->post("viewTitle");
                    $footer = '<div  style="float: left;" class="checkbox"><label><input onclick="showCheckedElement(this)" type="checkbox" /> Afficher Uniquement Ma selection </label></div>
                    <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                    <button name="btnconfTrashAction" id="btnconfTrashAction"class="btn btn-danger" onclick="confTrashAction(\'delete\')">' . $this->lang->line('delete') . '</button>
                               <button name="btnconfTrashAction" id="btnconfTrashAction"class="btn btn-primary" onclick="confTrashAction(\'restor\')">' . $this->lang->line('restor') . '</button>';

                    print json_encode(array("status" => "success", "footer" => $footer, "view" => $this->load->view('espace_admin/general/trash_edit', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }

    public function trash_execute() {
        $rs = new RecordSet();
        $rows = $rs->jsonToArray($this->input->post("rows"));

        $n = sizeof($rows["rs"]);

        $tName = $this->trashGetSql($this->input->post("target"), FALSE);
        $action = $this->input->post("action");
        $success = 0;
        if ($rows) {
            if ($action == "restor") {
                for ($i = 0; $i < $n; $i++) {
                    $data = array("isDeleted" => 0);
                    $where = array(
                        "id" => $rows ['rs'][$i]->code,
                        "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
                    );

                    $res = $rs->update($data, $where, $tName);
                    if ($res) {
                        $success++;
                    }
                }
                if ($success == $n) {
                    print json_encode(array("status" => "success"));
                } else {
                    print json_encode(array("status" => "fail", "nFail" => $n - $success));
                }
            } elseif ($action == "delete") {
                for ($i = 0; $i < $n; $i++) {
                    if ($this->trashIsDeletable($this->input->post("target"), $rows ['rs'][$i]->code)) {
                        $where = array(
                            "id" => $rows ['rs'][$i]->code,
                            "idInstitution" => element('idInstitution', $this->session->userdata('logdata'))
                        );
                        $res = $rs->delete($where, $tName);
                        if($this->update_bind_data){
                           $rs->query($this->update_sql_after_delete);
                           $this->update_bind_data  = FALSE;
                        }
                        if ($res) {
                            $success++;
                        }
                    }
                }
                if ($success == $n) {
                    print json_encode(array("status" => "success"));
                } else {
                    print json_encode(array("status" => "fail", "nFail" => $n - $success));
                }
            }
        } else {
            print json_encode(array("status" => "fail", "nFail" => -1));
        }
    }
    
    

    /*
     * Trash end
     */


    
} //end of file