<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Manuel extends RecordSet {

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
                            FROM dbs_ug_module a
                            WHERE a.displayInMenu = 1
                            order by a.orderBy asc ");
    }

    public function getTopic($idModule = NULL) {
        $lang  = $this->session->userdata('language');
        $para = array($lang);
         $strSql=  "SELECT * 
                        FROM dbs_ug_topic 
                        WHERE langue = ?
                        ORDER BY orderBy, description";
         
        if(!is_null($idModule)) {
          $strSql=  "SELECT * 
                        FROM dbs_ug_topic 
                        WHERE langue = ? and idUgmodule = ?
                        ORDER BY description";
          $para[] = $idModule;
        }
        return $this->sql($strSql, $para);
    }

}
