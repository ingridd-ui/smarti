<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Menu extends RecordSet {

    private $rs;
    public $ci;

    public function __construct($myQuery = null, $myParam = null, $tName = null) {
        parent::__construct($myQuery, $myParam, $tName);
        $this->ci = & get_instance();
       
     ///   $this->load->model('recordSet');
     //   $this->rs = new RecordSet();
    }
    


    public function getModule() {
        return $this->sql("SELECT a.* 
                            FROM dbs_sys_module a, dbs_sys_module_institution b 
                            WHERE a.displayInMenu = 1 AND b.isDisplay = 1 AND b.idModule = a.id AND b.idInstitution = ". element('idInstitution', $this->session->userdata('logdata')) ."
                            order by a.orderBy asc ");
    }

    public function getMenu($idModule = NULL, $type = NULL) {
        if(is_null($idModule)) {
            $strSql=  "SELECT a.* 
                        FROM dbs_sys_menu a, dbs_sys_module_institution b
                        WHERE a.isEnabled = 1 AND b.idModule = a.idModule AND b.idInstitution = ". element('idInstitution', $this->session->userdata('logdata')) ."
                        ORDER BY orderBy";
            if(!is_null($type)){
                $strSql=  "SELECT a.* 
                           FROM dbs_sys_menu a, dbs_sys_module_institution b
                           WHERE a.dbs_sys_menu = 1 AND typeMenu = $type AND b.idModule = a.idModule AND b.idInstitution = ". element('idInstitution', $this->session->userdata('logdata')) ."
                           ORDER BY orderBy";
            }
            return $this->sql($strSql);
        }  else {
            $strSql=  "SELECT a.* 
                       FROM dbs_sys_menu a, dbs_sys_module_institution b
                       WHERE a.dbs_sys_menu =1 AND idModule = ?  AND b.idModule = a.idModule AND b.idInstitution = ". element('idInstitution', $this->session->userdata('logdata')) ."
                       ORDER BY orderBy";
            $para = array($idModule);
            if(!is_null($type)){
               $strSql=  "SELECT a.* 
                          FROM dbs_sys_menu a, dbs_sys_module_institution b
                          WHERE a.dbs_sys_menu = 1 AND idModule = ? and typeMenu = $type AND b.idModule = a.idModule AND b.idInstitution = ". element('idInstitution', $this->session->userdata('logdata')) ."
                          ORDER BY orderBy";
            }
            return $this->sql($strSql, $para);
        }
        
        
    }

}
