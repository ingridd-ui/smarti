<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Administration extends CI_Controller {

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
    
    public function dashboard($ajax = FALSE) {
        $this->lang->load("home", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $rs = new RecordSet();

        $sql = "Select id, status, dateDebut, datefin, description "
                . "From dbs_annee_scholaire "
                . "Where idInstitution =  $idInstitution "
                . "Order BY datedebut";
        $data["rsAnnee"] = new RecordSet($sql);

        $annee = $this->input->post('annee');
        $date_debut = date('Y-01-01');
        $date_fin = date('Y-12-31');
        $data["currentYear"] = " ... ";

        $data['annee'] = $annee;

        $annee_1 = 0;
        $date_debut_1 = (date('Y') - 1) . '01-01';
        $date_fin_1 = (date('Y') - 1) . '12-31';
        $data["currentYear_1"] = " ... ";

        $data['type_bilan'] = 'ae';
        if ($this->input->post('type_bilan') !== '') {
            $data['type_bilan'] = $this->input->post('type_bilan');
        }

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
        $res = $rs->sql('Select sexe, count(*) as n from dbs_etudiant e, dbs_inscription i where e.id=i.idEtudiant and i.idAnnee = ? and idInstitution = ? and isDeleted = 0 group by sexe', array($annee, $idInstitution));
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

        $res = $rs->sql('Select f.description as filiere, '
                . '(select count(*) from dbs_etudiant e, dbs_inscription i '
                . '     where i.idEtudiant=e.id and i.idAnnee = ? and i.idFiliere=f.id and e.sexe="f" and e.isDeleted = 0) as nFille, '
                . '(select count(*) from dbs_etudiant e, dbs_inscription i '
                . '     where i.idEtudiant=e.id and i.idAnnee = ? and i.idFiliere=f.id and e.sexe="f" and e.isDeleted = 0) as nGarcon '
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
                . 'from dbs_finance_etudiant_versement where isDeleted = 0 and idAnnee = ? Group by date_format(dateVersement,"_%m")', array($annee));


        $autre_pay_recu = $rs->sql('Select sum(montant) as mnt, date_format(datePaie,"_%m") as mois  '
                . 'from dbs_finance_paiement_recu_autre where idAnnee = ? and idInstitution = ? Group by date_format(datePaie,"_%m") ', array($annee, $idInstitution));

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
                . 'from dbs_finance_paiement_effectuer_vacataire where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut, $date_fin, $idInstitution));

        $autre_pay_eff = $rs->sql('Select sum(montant) as mnt, date_format(dateDepense,"_%m") as mois  '
                . 'from dbs_finance_paiement_effectuer_autre_depense where isConfirmed = 1 and dateDepense between ? and ? and idInstitution = ? Group by date_format(dateDepense,"_%m")', array($date_debut, $date_fin, $idInstitution));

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
                . 'from dbs_finance_paiement_effectuer_vacataire where isConfirmed = 1 and datePaie between ? and ? and idInstitution = ? Group by date_format(datePaie,"_%m")', array($date_debut_1, $date_fin_1, $idInstitution));

        $autre_pay_eff_1 = $rs->sql('Select sum(montant) as mnt, date_format(dateDepense,"_%m") as mois  '
                . 'from dbs_finance_paiement_effectuer_autre_depense where isConfirmed = 1 and dateDepense between ? and ? and idInstitution = ? Group by date_format(dateDepense,"_%m")', array($date_debut_1, $date_fin_1, $idInstitution));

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
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/home/dashboard', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/home/dashboard', $data);
        }
    }

    public function home($ajax = FALSE) {
        $this->load->model('recordSet');
        
        $this->lang->load("home", $this->session->userdata('language'));
        $this->load->helper('functions');
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
       
        $idUser = element('idUser', $this->session->userdata('logdata'));
        $res = $rs->sql(" Select * 
                                                from dbs_sys_fullcalendar 
                                                where  idInstitution = $idInstitution AND (createdBy = $idUser OR isPublic = 1)
                                                order BY dateDebut DESC
                                              ");
        $json = '';
        $isFirstTime = true;
        if ($res) {
            foreach ($res as $row) {
                if ($isFirstTime) {
                    $isFirstTime = FALSE;
                } else {
                    $json .=",";
                }
                $d = $row->dateDebut;
                $f = $row->dateFin;
                if ($row->isRepetitive) {
                    $row->description = "[r] " . $row->description;
                    $f = date('Y-m-d'); //gl_date_add(date('Y-m-d'), gl_date_diff($d, $f)." days");
                    $d = date('Y-m-d');
                }
                $json .= '{id:' . $row->id . ',title:"' . $row->description . '",start:"' . $d . '",end:"' . $f . '"}';
            }
        }
         $data["defaultDate"] = date("Y-m-d");
        $data["jsonEvents"] = $json;
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/home/index', $data, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/home/index', $data);
        }
    }

    public function sys_admin($ajax = FALSE) {

        $this->lang->load("home", $this->session->userdata('language'));
        if ($ajax) {
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/home/index', FALSE, TRUE)));
        } else {
            $this->load->library('viewloader');
            $this->viewloader->backOffice('espace_admin/admin/home/index', FALSE);
        }
    }

    public function admin_home($ajax = FALSE) {
        $this->home($ajax);
    }

    public function login() {
        redirect('user/adminLogin');
    }

    public function logout() {
        redirect('user/logout');
    }

    /*     * *********************************************************************************************************
     *  User group start
     */

    public function userGroup($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1000)) {
                $rs = new RecordSet("Select * from dbs_sys_user_group where isDeleted = 0");
                $data["rsUserGroup"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/user_group_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function editGroup($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("admin", $this->session->userdata('language'));
        $this->lang->load("sys_menu", $this->session->userdata('language'));



        if ($ajax) {
            if ($rs->isAuthorized(1000)) {


                //get list of all right belonging to an instution
                $sqlCmd = "SELECT module.id as moduleId, menu.id as menuId, module.code as moduleCode, menu.code as menuCode, typeMenu
                      FROM dbs_sys_module_institution mod_ins, dbs_sys_menu menu, dbs_sys_module module
                      WHERE module.id = mod_ins.idModule AND module.id = menu.idModule 
                            AND mod_ins.idInstitution = ? ";

                $data ["rightList"] = $rs->sql($sqlCmd, element('idInstitution', $this->session->userdata('logdata')));

                $sqlCmd = "SELECT idMenu 
                       FROM dbs_sys_user_group_menu rt  
                       WHERE rt.idGroup = ?";
                $rs->sql($sqlCmd, $this->input->post("idGroup"));
                $data["rs"] = $rs;
                $data["description"] = $this->input->post("description");
                $data["idGroup"] = $this->input->post("idGroup");

                $footer = '<div  style="float: left;" class="checkbox"><label><input onclick="showCheckedElement(this)" type="checkbox" /> Afficher Uniquement Ma selection </label></div>
                <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confUpdateGroupRight()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/user_group_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function newGroup($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $this->lang->load("sys_menu", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1000)) {


                //get list of all right belonging to an instution
                $sqlCmd = "SELECT module.id as moduleId, menu.id as menuId, module.code as moduleCode, menu.code as menuCode, typeMenu
                      FROM dbs_sys_module_institution mod_ins, dbs_sys_menu menu, dbs_sys_module module
                      WHERE module.id = mod_ins.idModule AND module.id = menu.idModule 
                            AND mod_ins.idInstitution = ? ";

                $data ["rightList"] = $rs->sql($sqlCmd, element('idInstitution', $this->session->userdata('logdata')));


                $footer = '<div  style="float: left;" class="checkbox"><label><input onclick="showCheckedElement(this)" type="checkbox" /> Afficher Uniquement Ma selection </label></div>
                <button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="confSaveUserGroupRight()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/user_group_new', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function update_userGroupName() {
        $rs = new RecordSet();
        $rs->sql("Select * from dbs_sys_user_group where description = ? AND id != ?", array($this->input->post("groupName"), $this->input->post("code")));

        if ($rs->numberRecord == 0) {
            $where = array(
                "id" => $this->input->post("code")
            );
            $status = $rs->update(array("description" => $this->input->post("groupName")), $where, "dbs_sys_user_group");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    public function update_userGroupRight() {
        //get_object_vars

        $rs = new RecordSet();

        $objRights = $rs->jsonToArray($this->input->post("rights"));
        $idGroup = $this->input->post("groupCode");



        $rs->delete(array("idGroup" => $idGroup), "dbs_sys_user_group_menu");
        $n = sizeof($objRights["rs"]);
        if ($objRights) {
            for ($i = 0; $i < $n; $i++) {
                $data = array("idGroup" => $idGroup,
                    "idMenu" => $objRights ['rs'] [$i]->code,
                    "idGroup" => $idGroup
                );
                $rs->insert($data, "dbs_sys_user_group_menu");
            }
            $rs->syslog(10, "-");
        }
        print json_encode(array("status" => "success"));
    }

    public function updateUserGroupState() {
        $rs = new RecordSet();
        $state = ($this->input->post("state") == "true") ? 1 : 0;

        $where = array(
            "id" => $this->input->post("code")
        );

        $result = $rs->update(array("isActif" => $state), $where, "dbs_sys_user_group");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    function deleteUserGroup() {
        $rs = new RecordSet();
        $state = ($this->input->post("state") == "true") ? 1 : 0;

        $where = array(
            "id" => $this->input->post("code")
        );

        $result = $rs->update(array("isActif" => 0, "isDeleted" => 1), $where, "dbs_sys_user_group");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function savenew_userGroupRight() {
        $rs = new RecordSet();
        $rs->sql("Select * from dbs_sys_user_group where description = ?", array($this->input->post("groupName")));

        if ($rs->numberRecord == 0) {
            $objRights = $rs->jsonToArray($this->input->post("rights"));
            $newData = array(
                "description" => $this->input->post("groupName")
            );

            $idGroup = $rs->insert($newData, "dbs_sys_user_group");

            $n = sizeof($objRights["rs"]);

            if ($objRights) {
                for ($i = 0; $i < $n; $i++) {
                    $data = array(
                        "idGroup" => $idGroup,
                        "idMenu" => $objRights ['rs'] [$i]->code
                    );
                    $rs->insert($data, "dbs_sys_user_group_menu");
                }
                print json_encode(array("status" => "success", "code" => $idGroup));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail-duplicate"));
        }
    }

    /**
     * user group end
     * ******************************************************************************************************** */
    /////



    /*
     * user compte start
     */

    public function userAccount($ajax = FALSE) {

        $this->lang->load("admin", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1001)) {
                $rs = new RecordSet("Select a.*
                                 FROM dbs_sys_user a
                                 WHERE  a.isDeleted = 0 AND a.id != ?", array(element('idUser', $this->session->userdata('logdata'))));
                $data["rsUsers"] = $rs->resultObject;
                if ($ajax) {
                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/account_list', $data, TRUE)));
                }
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function updateUserAccountGroupState() {
        $rs = new RecordSet();
        $state = ($this->input->post("state") == "true") ? 1 : 0;

        $where = array(
            "id" => $this->input->post("code")
        );

        $result = $rs->update(array("isActif" => $state), $where, "dbs_sys_user");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    function deleteUserAccount() {
        $rs = new RecordSet();
        $state = ($this->input->post("state") == "true") ? 1 : 0;

        $where = array(
            "id" => $this->input->post("code")
        );

        $result = $rs->update(array("isActif" => 0, "isDeleted" => 1), $where, "dbs_sys_user");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function editUserAccount($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1001)) {
                $data ["rs"] = $rs->sql("SELECT u.*
                                     FROM dbs_sys_user u 
                                     WHERE u.id = ?", array($this->input->post("code")));

                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnCpteUpdate" id="btnCpteUpdate"class="btn btn-primary" onclick="confupdateData()">' . $this->lang->line('save') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/account_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function resetUserPwd() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("user_code")
        );

        $result = $rs->update(array("pwd" => md5($this->input->post("pwd"))), $where, "dbs_sys_user");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function updateUserInfos() {
        $rs = new RecordSet();
        $where = array(
            "id" => $this->input->post("user_code")
        );
        $data = $rs->getFormdata(array("nomPren", "email", "contact"));
        $result = $rs->update($data, $where, "dbs_sys_user");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function newAccount($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("admin", $this->session->userdata('language'));
        $this->load->model('sys/license_model');
        $ar = $this->license_model->get_license_item_status("noUser");
        if ($ajax) {
            if ($ar && $ar['actual_value'] < $ar['license_value'] || $ar['license_value'] == 99) {
                if ($rs->isAuthorized(1001)) {
                    $data["rsInstitution"] = new RecordSet("Select * from dbs_institution ORDER BY nom");
                    $data ["rsGroup"] = new RecordSet("SELECT *
                              FROM dbs_sys_user_group
                              WHERE isDeleted = 0 ");

                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnCpteUpdate" id="btnCpteUpdate"class="btn btn-primary" onclick="confsaveData()">' . $this->lang->line('save') . '</button>';

                    print json_encode(array("status" => "success", "footer" => $footer, "view" => $this->load->view('espace_admin/admin/account_new', $data, TRUE)));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["errorCode"] = "noUser";
                $data["number"] = $ar['license_value'];
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/systeme/license_limited', $data, TRUE)));
            }
        }
    }

    public function saveNewUser() {
        $rs = new RecordSet();
        $state = ($this->input->post("isActif") == "true") ? 1 : 0;
        $data = $rs->getFormdata(array("nomPren", "email", "contact"));
        $data["isActif"] = $state;
        $data["pwd"] = md5($this->input->post("pwd"));

        $result = $rs->insert($data, "dbs_sys_user");
        if ($result) {
            $rs->insert(array('idUser'=>$result, 'idInstitution'=>$this->input->post("institut"), 'idGroup'=>$this->input->post("groupUtilisateur")), 'dbs_sys_user_institution');
            $this->load->model('sys/license_model');
            $activationCode = $this->license_model->get_item_license_code($result);
            $rs->query("Update dbs_sys_user set activationCode = '" . $activationCode . "' where id = $result");

            print json_encode(array("status" => "success", "code" => $result));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function get_user_access_right($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1001)) {
                $data ["rsGroup"] = new RecordSet("SELECT *
                              FROM dbs_sys_user_group
                              WHERE isDeleted = 0 ");
                $data["userName"] = $this->input->post("userName");
                $data["userID"] = $this->input->post("code");
                $data ["rsCompagnie"] = $rs->sql("SELECT c.nom, c.numReg, g.description as groupAccess, ui.idInstitution
                                     FROM dbs_institution c, dbs_sys_user_institution ui, dbs_sys_user_group g 
                                     WHERE ui.idInstitution = c.id and idGroup = g.id and ui.idUser = ?", array($this->input->post("code")));

                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button onclick="insert_new_row(this)" name="btn_new_ar_" id="btn_new_ar_"class="btn btn-primary" onclick="confupdateData()">' . $this->lang->line('addaccess') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/account_access_right', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function get_unthorized_company() {
        $rs = new RecordSet();
        $res = $rs->sql("SELECT c.nom, c.numReg, c.id as idInstitution 
                         FROM dbs_institution c
                         WHERE c.id NOT IN (SELECT ui.idInstitution 
                                            FROM dbs_institution c, dbs_sys_user_institution ui 
                                            WHERE ui.idInstitution = c.id and ui.idUser = ?)", array($this->input->post("userID")));
        print json_encode(array("status" => "success", "records" => $res));
    }

    public function save_user_access_right() {
        $rs = new RecordSet();
        $data = array(
            "idUser" => $this->input->post("idUser"),
            "idInstitution" => $this->input->post("idInstitution"),
            "idGroup" => $this->input->post("idGroup")
        );

        $result = $rs->insert($data, "dbs_sys_user_institution");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_comp_user_access() {
        $rs = new RecordSet();
        $uid = $this->input->post("userID");
        $cid = $this->input->post("compID");
        $where = array("idUser" => $uid, "idInstitution" => $cid);
        $res = $rs->delete($where, "dbs_sys_user_institution");
        if ($res) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    function checkeEmailDB($email, $userID) {
        $rs = new RecordSet();
        $where = array($email);
        $sql = "SELECT email FROM dbs_sys_user  WHERE email = ?";
        if ($this->input->post("code") > 0) {
            $where[] = $userID;
            $sql = "SELECT email FROM dbs_sys_user  WHERE email = ? AND id <> ? ";
        }
        return $result = $rs->sql($sql, $where);
    }

    public function verifyEmailExist() {
        $result = $this->checkeEmailDB($this->input->post("email"), $this->input->post("code"));
        if ($result) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    /*
     * user compte end
     */


    /*
     * module start
     */

    public function modules($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $this->lang->load("sys_menu", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1003)) {
                $rs = new RecordSet("Select * from dbs_sys_module Order By orderBy");
                $data["rsModules"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/module_list', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function module_update_status() {
        $rs = new RecordSet();
        $state = ($this->input->post("state") == "true") ? 1 : 0;

        $where = array(
            "id" => $this->input->post("module")
        );

        $result = $rs->update(array("displayInMenu" => $state), $where, "dbs_sys_module");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function module_edit($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("admin", $this->session->userdata('language'));
        $this->lang->load("sys_menu", $this->session->userdata('language'));

        if ($ajax) {
            if ($rs->isAuthorized(1003)) {


                //get list of all right belonging to an instution
                $sqlCmd = "SELECT  menu.id as menuId, module.code as moduleCode, menu.code as menuCode, typeMenu, isEnabled
                      FROM dbs_sys_module_institution mod_ins, dbs_sys_menu menu, dbs_sys_module module
                      WHERE module.id = mod_ins.idModule AND module.id = menu.idModule 
                            AND mod_ins.idInstitution = ? and module.id = ? ";

                $data ["menuList"] = $rs->sql($sqlCmd, array(element('idInstitution', $this->session->userdata('logdata')), $this->input->post("idModule")));

                $data["description"] = $this->input->post("description");
                $data["idGroup"] = $this->input->post("idModule");

                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/module_edit', $data, TRUE), "footer" => $footer));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function menu_update_status() {
        $rs = new RecordSet();
        $state = ($this->input->post("state") == "true") ? 1 : 0;

        $where = array(
            "id" => $this->input->post("menu")
        );

        $result = $rs->update(array("isEnabled" => $state), $where, "dbs_sys_menu");
        if ($result) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    /*
     * module end
     */

    //institution

    public function maj_institution($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1002)) {
                $rs = new RecordSet("Select *
                                    from dbs_institution ORDER BY nom");
                $data["dataset"] = $rs->resultObject;
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/institution/institution_maj', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function savenew_institution() {
        $rs = new RecordSet();

        //control license
        //control if doublon

        $data = array(
            "nom" => $this->input->post("nom"),
            "numReg" => $this->input->post("numregistration"),
            "dateReg" => $rs->toDate($this->input->post("dateregistration")),
            "tel" => $this->input->post("tel")
        );
        
        $createdBy = element('idUser', $this->session->userdata('logdata'));

        $idInstitution = $rs->insert($data, "dbs_institution");
        $query =  'insert into dbs_sys_module_institution (idInstitution,idModule,createdBy,isDisplay) '
                . 'select '.$idInstitution.' as idInstitution, id as idModule, '.$createdBy.' as createdBy, displayInMenu as isDisplay from dbs_sys_module';
        $rs->query($query);
        $this->load->model('sys/license_model');
        $activationCode = $this->license_model->get_item_license_code($idInstitution);
        $rs->query("Update dbs_institution set activationCode = '" . $activationCode . "' where id = $idInstitution");


        print json_encode(array("status" => "success"));
    }

    public function edit_institution($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("sys_institution", $this->session->userdata('language'));
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));
        $data['title'] = $this->lang->line('edit_institution');
        $this->load->helper("functions");
        $data ["imgFolder"] = "sys_logo";
        if ($ajax) {
            $footer = FALSE;
            $res = $rs->sql("Select * from dbs_institution
                      where id = ?", $idInstitution);
            if ($rs->numberRecord > 0) {
                $data["record"] = $res[0];

                if ($rs->isAuthorized(1002)) {
                    $data["autorized_user"] = TRUE;
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button name="btnUpdate" id="btnUpdate"class="btn btn-primary" onclick="inst_conf_UpdateRecord()">' . $this->lang->line('save') . '</button>';
                }
            }
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/institution/institution_edit', $data, TRUE), "footer" => $footer));
        }
    }

    public function new_institution($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("admin", $this->session->userdata('language'));
        $data['title'] = $this->lang->line('new_institution');
        $this->load->model('sys/license_model');
        $ar = $this->license_model->get_license_item_status("noIns");

        if ($ajax) {
            if ($ar && $ar['actual_value'] < $ar['license_value'] || $ar['license_value'] == 99) {
                if ($rs->isAuthorized(1002)) {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>
                               <button class="btn btn-primary" onclick="confSavenewrecord_institution(this)">' . $this->lang->line('save') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/institution/institution_new', $data, TRUE), "footer" => $footer));
                } else {
                    $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                    print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
                }
            } else {
                $data["errorCode"] = "noIns";
                $data["number"] = $ar['license_value'];
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/systeme/license_limited', $data, TRUE)));
            }
        }
    }

    public function update_institution() {
        $rs = new RecordSet();
        $where = array(
            "id" => element('idInstitution', $this->session->userdata('logdata'))
        );

        $data = $rs->getFormdata(array("nom", "numReg", "email", "tel", "devise", "tva", "ville", "bp", "adrLigne1", "adrLigne2", "adrLigne3", "logo"));
        $data["dateReg"] = $rs->toDate($this->input->post("dateReg"));
        $status = $rs->update($data, $where, "dbs_institution");
        if ($status) {
            $this->session->set_userdata("logo", $this->input->post("logo"));
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function delete_institution_logo() {
        $rs = new RecordSet();
        $idInstitution = element('idInstitution', $this->session->userdata('logdata'));

        $fName = $this->input->post("picture");
        $file = "public/db_pictures/sys_logo/" . $fName;
        $res = true;
        if (file_exists($file)) {
            $res = unlink($file);
        }
        if ($res) {
            $where = array(
                "id" => $idInstitution
            );
            $status = $rs->update(array("logo" => ""), $where, "dbs_institution");
            if ($status) {
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        } else {
            print json_encode(array("status" => "fail"));
        }
    }

    public function validate_evaluation_email() {
        $rs = new RecordSet();
        $email = $this->input->post("email");
        $res = $rs->sql('Select id from dbs_sys_admin_users where email = ?', $email);
        if ($rs->numberRecord > 0) {
            print json_encode(array("status" => "exist"));
        } else {
            print json_encode(array("status" => "noexist"));
        }
    }

    //license
    public function license($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("admin", $this->session->userdata('language'));
        if ($ajax) {
            if ($rs->isAuthorized(1006)) {
                $this->load->model('sys/license_model');
                $noUser = $this->license_model->get_license_item_status("noUser");
                $noIns = $this->license_model->get_license_item_status("noIns");
                $data['noUser'] = $noUser["actual_value"] . "/" . $noUser["license_value"];
                $data['noIns'] = $noIns["actual_value"] . "/" . $noIns["license_value"];
                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/systeme/license_text', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    //upgrade

    public function upgrade($ajax = FALSE) {
        $rs = new RecordSet();
        $this->lang->load("admin", $this->session->userdata('language'));
        if ($rs->isAuthorized(1007)) {
            $this->load->model('sys/license_model');
            $data['currentVersion'] = $this->config->item("sys_version");

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/systeme/maj_sys', $data, TRUE)));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function local_upgrade() {
        if (!isset($_FILES["sg_upgrator_file"])) {
            echo '<script>
                 window.location = "' . base_url() . 'general/error_displayer/error_not_zip_file"
                </script>';
            exit();
        }

        $ext = pathinfo($_FILES["sg_upgrator_file"]["name"], PATHINFO_EXTENSION);
        if ($ext !== "zip") {
            echo '<script>
                 window.location = "' . base_url() . 'general/error_displayer/error_not_zip_file"
                </script>';
            exit();
        }

        if (file_exists("upgradation/latestversion/zipcontent")) {
            $this->deletefileordir("upgradation/latestversion/zipcontent");
        }

        if (!file_exists("upgradation/latestversion")) {
            mkdir("upgradation/latestversion");
        }

        if (!file_exists("upgradation/latestversion/zipcontent")) {
            mkdir("upgradation/latestversion/zipcontent");
        }



        @move_uploaded_file($_FILES["sg_upgrator_file"]["tmp_name"], "upgradation/latestversion/unzipme.zip") or die("Couldn't upload. Check permissions and retry.");

        $zip = new ZipArchive;
        $zip->open('upgradation/latestversion/unzipme.zip');
        $zip->extractTo('upgradation/latestversion/zipcontent');
        $zip->close();

        if (file_exists("application/controllers/sys_upgrator.php")) {
            $this->deletefileordir(base_url() . "application/controllers/sys_upgrator.php");
        }

        copy("upgradation/latestversion/zipcontent/sys_upgrator.php", "application/controllers/sys_upgrator.php") or die("controller lock or not find. Check permissions and retry.");

        redirect(base_url() . "sys_upgrator", 'refresh');
    }

    public function online_upgrade() {
        $online_update_file_link = $this->config->item("online_update_file_link");
        // if (!file_exists($next_version_set)){
        //      echo '<script>
        //         window.location.replace("' . base_url() . '");
        //         </script>';   
        //         exit(); 
        // }

        $online_upadte_setting = json_decode(str_replace("\r", "", file_get_contents($online_update_file_link)));

        $sys_version = $this->config->item("sys_version");

        if (!$online_upadte_setting) {
            echo '<script>
                window.location.replace("' . base_url() . '");
                </script>';
            exit();
        }

        if ($sys_version == $online_upadte_setting->current_version) {
            echo '<script>
                window.location.replace("' . base_url() . '");
                </script>';
            exit();
        }

        $ar_setting = get_object_vars($online_upadte_setting);


        $v = "update_link_for_version_" . str_replace(".", "_", $this->config->item("sys_version"));

        if (!isset($ar_setting[$v])) {
            echo '<script>
                window.location.replace("' . base_url() . '");
                </script>';
            exit();
        }


        $next_version_download_link = $ar_setting[$v];


        if (file_exists("upgradation/latestversion/zipcontent")) {
            $this->deletefileordir("upgradation/latestversion/zipcontent");
        }

        if (!file_exists("upgradation/latestversion")) {
            mkdir("upgradation/latestversion");
        }

        if (!file_exists("upgradation/latestversion/zipcontent")) {
            mkdir("upgradation/latestversion/zipcontent");
        }

        echo "<p><strong>Status : </strong> downloading upgrator .... </p> <br>";
        flush();
        ob_flush();
        @copy($next_version_download_link, "upgradation/latestversion/unzipme.zip") or die('Server Down! <a href="' . base_url() . '">Back to system</a>');


        if (!file_exists("upgradation/latestversion/unzipme.zip")) {
            echo '<script>
                 window.location = "' . base_url() . 'general/error_displayer/error_online_file_404"
                </script>';
            exit();
        }

        $zip = new ZipArchive;
        $zip->open('upgradation/latestversion/unzipme.zip');
        $zip->extractTo('upgradation/latestversion/zipcontent');
        $zip->close();

        if (file_exists(base_url() . "application/controllers/sys_upgrator.php")) {
            $this->deletefileordir(base_url() . "application/controllers/sys_upgrator.php");
        }

        @copy("upgradation/latestversion/zipcontent/sys_upgrator.php", "application/controllers/sys_upgrator.php") or die("controller lock. Check permissions and retry.");

        echo '<script>
                window.location.replace("' . base_url() . 'sys_upgrator");
                </script>';
    }

    public function deletefileordir($directory) {
        $directory = $directory;
        $res = glob("{$directory}/*");
        foreach ($res as $file) {
            if (is_dir($file)) {
                $this->deletefileordir($file);
            } else {
                unlink($file);
            }
        }
        @rmdir($directory);
    }

    public function database($ajax = FALSE) {
        $this->lang->load("admin", $this->session->userdata('language'));
        $rs = new RecordSet();
        if ($ajax) {
            if ($rs->isAuthorized(1008)) {
                $this->load->dbutil();
                $dbs = $this->dbutil->list_databases();
                $tbody = '<tbody>';
                $n = 0;

                foreach ($dbs as $db) {
                    if (substr($db, 0, 3) == "dbs" && $db !== $this->db->database) {
                        $tbody .= '<tr><td class="ac">' . ++$n . '</td><td>' . $db . '</td>'
                                . '<td class="ac"><button onclick="exchange_database(this)"  data-dbname="' . $db . '" type="button" class="btn btn-xs btn-primary"><i class="fa fa-exchange"></i></buttton>
                                   </td></tr>';
                    }
                }
                $tbody .='</tbody>';
                $data["tbody_installed_db"] = $tbody;

                $tbody = '<tbody>';
                $n = 0;
                $rootPath = realpath('db_back_up');
                // Create recursive directory iterator
                /** @var SplFileInfo[] $files */
                $files = new RecursiveIteratorIterator(
                        new RecursiveDirectoryIterator($rootPath), RecursiveIteratorIterator::LEAVES_ONLY
                );

                foreach ($files as $name => $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $fn = pathinfo($filePath, PATHINFO_BASENAME);
                        $tbody .= '<tr><td class="ac">' . ++$n . '</td><td>' . $fn . '</td>'
                                . '<td class="ac">
                                    <a  href="' . base_url() . 'administration/database_download_backup/' . $fn . '" class="btn btn-xs btn-primary"><i class="fa fa-download"></i></a> <a title="Install" onclick="install_backup(this)" data-dbname="' . $fn . '" class="btn btn-xs btn-danger"><i class="fa fa-cogs"></i></a>
                                   </td></tr>';
                    }
                }
                $tbody .='</tbody>';
                $data["tbody_noinstalled_db"] = $tbody;

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/database', $data, TRUE)));
            } else {
                $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

                print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
            }
        }
    }

    public function database_shift_to() {
        $rs = new RecordSet();
        $this->lang->load("admin", $this->session->userdata('language'));
        if ($rs->isAuthorized(1008)) {
            $data["currentdb"] = $this->db->database;
            $data["selecteddb"] = $this->input->post('selecteddb');
            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/admin/database_shifting', $data, TRUE)));
        } else {
            $footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true">' . $this->lang->line('close') . '</button>';

            print json_encode(array("status" => "success", "view" => $this->load->view('espace_admin/general/notauthorize', FALSE, TRUE), "footer" => $footer));
        }
    }

    public function database_verify_user() {
        $serverurl = $this->db->hostname;
        $serveruser = $this->db->username;
        $serveruserpwd = $this->db->password;
        $dbname = $this->input->post('dbname');
        $login = $this->input->post('username');
        $pwd = $this->input->post('pwd');
        $con = @mysqli_connect($serverurl, $serveruser, $serveruserpwd, $dbname);
        if ($con) {
            print json_encode(array("status" => "success"));
        } else {
            print json_encode(array("status" => "fail","message"=>"Invalid connection"));
        }
    }

    public function updateIni($fileName, $pattern, $newValue) {
        // $fileName = "application/config/database.php";
        // $pattern_hostname = '$db[\'default\'][\'hostname\']';
        $out = '';
        $pattern_find = FALSE;
        if (file_exists($fileName)) {
            $file = fopen($fileName, 'r+');
            while (!feof($file)) {
                $line = fgets($file);

                if (strpos($line, $pattern) !== false) {
                    $out .= $newValue . PHP_EOL;
                    $pattern_find = TRUE;
                } else {
                    $out .= $line;
                }
            }
            if ($pattern_find) {
                file_put_contents($fileName, $out);
            }

            fclose($file);
        }
        return $pattern_find;
    }

    public function database_shift_db() {
        $dbname = $this->input->post('dbname');
        $fileName = "application/config/database.php";

        $pattern = '\'database\'';
        $newValue = $pattern . '  => \''. $dbname .'\',';

        if (!$this->updateIni($fileName, $pattern, $newValue)) {
            print json_encode(array("status" => "fail"));
        } else {
            print json_encode(array("status" => "success"));
        }
    }

    public function database_backup() {
        $this->load->dbutil();
        $this->load->helper('functions');
        $this->load->helper('file');
        
        $fn = 'db_back_up/bk_'.date("Y_m_d");
        if (!file_exists($fn)) {
            mkdir($fn);
        }
        zip_folder('dbfiles', $fn.'/dbfiles.zip');
        $path = $fn.'/db.sql';
        $backup = $this->dbutil->backup(array("format" => "txt",'filename' => $path));
        
        $res = write_file($path, $backup);
        zip_folder($fn, $fn.'.zip');
        
        delete_folder_with_content($fn);
        
        if($res){
            print json_encode(array("status" => "success"));
        }  else {
            print json_encode(array("status" =>$res));
        }
    }

    public function database_download_backup($file = 'error_404.txt') {
        $path = "db_back_up/" . $file;

        if (!file_exists($path)) {
            $path = "dbfiles/error_404.txt";
        }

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

    function _splitQueries($query) {
        $buffer = array();
        $queries = array();
        $in_string = false;

        // Trim any whitespace.
        $query = trim($query);

        // Remove comment lines.
        $query = preg_replace("/\n\#[^\n]*/", '', "\n" . $query);

        // Remove PostgreSQL comment lines.
        $query = preg_replace("/\n\--[^\n]*/", '', "\n" . $query);

        // Find function
        $funct = explode('CREATE OR REPLACE FUNCTION', $query);

        // Save sql before function and parse it
        $query = $funct[0];

        // Parse the schema file to break up queries.
        for ($i = 0; $i < strlen($query) - 1; $i++) {
            if ($query[$i] == ";" && !$in_string) {
                $queries[] = substr($query, 0, $i);
                $query = substr($query, $i + 1);
                $i = 0;
            }

            if ($in_string && ($query[$i] == $in_string) && $buffer[1] != "\\") {
                $in_string = false;
            } elseif (!$in_string && ($query[$i] == '"' || $query[$i] == "'") && (!isset($buffer[0]) || $buffer[0] != "\\")) {
                $in_string = $query[$i];
            }
            if (isset($buffer[1])) {
                $buffer[0] = $buffer[1];
            }
            $buffer[1] = $query[$i];
        }

        // If the is anything left over, add it to the queries.
        if (!empty($query)) {
            $queries[] = $query;
        }

        // Add function part as is
        for ($f = 1; $f < count($funct); $f++) {
            $queries[] = 'CREATE OR REPLACE FUNCTION ' . $funct[$f];
        }

        return $queries;
    }

    public function database_install_backup() {
        $this->load->helper('functions');
        $this->load->helper('file');
        
        $serverurl = $this->db->hostname;
        $serveruser = $this->db->username;
        $serveruserpwd = $this->db->password;
        $con = @mysqli_connect($serverurl, $serveruser, $serveruserpwd);
        $dbname = 'dbs_' . pathinfo($this->input->post('dbname'), PATHINFO_FILENAME);

        $con = @mysqli_connect($serverurl, $serveruser, $serveruserpwd, $dbname);
        if ($con) {
            print json_encode(array("status" => "fail_exist"));
        } else {
            $con = @mysqli_connect($serverurl, $serveruser, $serveruserpwd);
            $sql = "CREATE DATABASE IF NOT EXISTS " . $dbname . " default character set utf8";
            @mysqli_query($con, $sql);
            $con = mysqli_connect($serverurl, $serveruser, $serveruserpwd, $dbname);
            if ($con) {
                $import = "db_back_up/" . $this->input->post('dbname');
                
                $zip = new ZipArchive;
                $zip->open($import);
                $zip->extractTo('db_back_up/install');
                $zip->close();
                $import = 'db_back_up/install/db.sql';
                
                
                //db.sql
                $query_table = $this->_splitQueries(file_get_contents($import));
                if ($query_table) {
                    foreach ($query_table AS $sql) {
                        $query = mysqli_query($con, $sql);
                    }
                }
                
                //dbfiles
                delete_folder_with_content('dbfiles');
                $zip = new ZipArchive;
                $zip->open('db_back_up/install/dbfiles.zip');
                $zip->extractTo('dbfiles');
                $zip->close();
                delete_folder_with_content('db_back_up/install');
                
                print json_encode(array("status" => "success"));
            } else {
                print json_encode(array("status" => "fail"));
            }
        }
    }
    
}

//end class
