<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Menu_etudiant extends RecordSet {

    private $rs;
    public $ci;

    public function __construct($myQuery = null, $myParam = null, $tName = null) {
        parent::__construct($myQuery, $myParam, $tName);
        $this->ci = & get_instance();
        
    }
    
    public function getModule() {
        return $this->sql("SELECT a.* 
                            FROM dbs_sys_etudiant_module a
                            WHERE a.displayInMenu = 1
                            order by a.orderBy asc ");
    }

    public function getMenu($idModule = NULL, $type = NULL) {
        if(is_null($idModule)) {
            $strSql=  "SELECT a.* 
                        FROM dbs_sys_etudiant_menu a 
                        WHERE a.isEnabled = 1 
                        ORDER BY orderBy";
            if(!is_null($type)){
                $strSql=  "SELECT a.* 
                           FROM dbs_sys_etudiant_menu a
                           WHERE a.dbs_sys_etudiant_menu = 1 AND typeMenu = $type
                           ORDER BY orderBy";
            }
            return $this->sql($strSql);
        }  else {
            $strSql=  "SELECT a.* 
                       FROM dbs_sys_etudiant_menu a
                       WHERE a.dbs_sys_etudiant_menu =1 AND idModule = ? 
                       ORDER BY orderBy";
            $para = array($idModule);
            if(!is_null($type)){
               $strSql=  "SELECT a.* 
                          FROM dbs_sys_etudiant_menu a, dbs_sys_etudiant_module_institution b
                          WHERE a.dbs_sys_etudiant_menu = 1 AND idModule = ? and typeMenu = $type 
                          ORDER BY orderBy";
            }
            return $this->sql($strSql, $para);
        }
        
        
    }

}
