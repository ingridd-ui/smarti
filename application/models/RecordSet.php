<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 *
 * =================================================================================================
 * File : RecordSet.php Author : Korgho Issa Last modification: --/--/----
 * Description : this file handle updating, consultation of data of a table )
 * =================================================================================================
 */

class RecordSet extends CI_Model {

    public $tableName;
    public $records = array();
    public $resultObject;
    public $currentRecord = - 1;
    public $numberRecord = 0;
    public $fieldsName = array();
    public $errorMessage = "none";
    public $sqlQuery;
    public $sqlQueryPara;
    public $numberOfPage;
    public $db;
    public $ci;

    function __construct($myQuery = null, $myParam = null, $tName = null) {
        //try {
        $this->ci = & get_instance();
        $this->ci->load->database();
        $this->db = $this->ci->db;

        $this->sqlQuery = $myQuery;
        $this->sqlQueryPara = $myParam;
        $this->tableName = (is_null($tName)) ? "" : $tName;

        if ($myQuery <> null) {
            return $this->sql($myQuery, $myParam);
        }
        // } catch (Exception $e) {
        //   $this->errorMessage = $e->getMessage();
        // }
    }

    public function insert($newData, $tname = NULL, $logActivity = NULL) {
        $table = (is_null($tname)) ? $this->tableName : $tname;
        $sql = $this->ci->db->insert_string($table, $newData);
        $query = $this->ci->db->query($sql);
        if ($query === TRUE) {
            $return = $this->ci->db->insert_id();
            if(is_null($return)|| $return==""){
                $return = TRUE;
            }
            if (!is_null($logActivity)) {
                $this->syslog($logActivity, $this->ci->db->last_query());
            }
            return $return;
        } else {
            return 0;
        }
    }

    public function update($updatData, $where, $tname = NULL, $logActivity = NULL) {

        /*
         * where is passed as a string
         * 
          $tname =   (is_null($tname)) ? $this->tableName : $tname;



          $strSql = $this->ci->db->update_string($tname, $updatData, $where);

          $query = $this->ci->db->query($strSql);
          if($query === TRUE){
          return $this->ci->db->insert_id();
          } else {
          return 0;
          }
         * 
         */

        if (is_array($where)) {
            foreach ($where as $key => $value) {
                $this->ci->db->where($key, $value);
            }
        } else {
            $this->ci->db->where('id', $where);
        }
        $table = (is_null($tname)) ? $this->tableName : $tname;
        $query = $this->ci->db->update($table, $updatData);
        if ($query === TRUE) {
            $return = $query;
            if (!is_null($logActivity)) {
                $this->syslog($logActivity, $this->ci->db->last_query());
            }
            return $return;
        } else {
            return FALSE;
        }
    }

    public function delete($where, $tname = NULL, $logActivity = NULL) {
        if (is_array($where)) {
            foreach ($where as $key => $value) {
                $this->ci->db->where($key, $value);
            }
        } else {
            $this->ci->db->where('id', $where);
        }

        $table = (is_null($tname)) ? $this->tableName : $tname;

        $query = $this->ci->db->delete($table);
        if ($query === TRUE) {
            $return = $query;
            if (!is_null($logActivity)) {
                $this->syslog($logActivity, $this->ci->db->last_query());
            }
            return $return;
        } else {
            return FALSE;
        }
    }

    public function sql($sql = null, $bindData = null) {
        
        $this->currentRecord = 0;
        
        $myquery = (is_null($sql)) ? $this->sqlQuery : $sql;
        // exple   $bindData = array(3, 'live', 'Rick')
        if (!is_null($bindData)) {
            $bindData = (is_array($bindData)) ? $bindData : array($bindData);
        }

        $query = (is_null($bindData)) ? $this->ci->db->query($myquery) : $this->ci->db->query($myquery, $bindData);
        if ($query->num_rows() > 0) {

            $this->numberRecord = $query->num_rows();
            $this->records = $query->result_array();
            $this->fieldsName = array_keys($this->records [0]);
            $this->sqlQuery = $myquery;
            $this->resultObject = $query->result();
            return $this->resultObject;
        } else {
            $this->numberRecord = 0;
            $this->sqlQuery = "";
            $this->fieldsName = FALSE;
            $this->resultObject = FALSE;
            $this->records = FALSE;
            return FALSE;
        }
    }
    
    public function escape($value,$is_for_like = FALSE) {
        return ($is_for_like) ? $this->ci->db->escape_like_str($value) : $this->ci->db->escape($value);
    }
    
    public function query($sql, $bindData = null) {
        
        $this->currentRecord = 0;
        
        $myquery = (is_null($sql)) ? $this->sqlQuery : $sql;
        // exple   $bindData = array(3, 'live', 'Rick')
        if (!is_null($bindData)) {
            $bindData = (is_array($bindData)) ? $bindData : array($bindData);
        }

        return (is_null($bindData)) ? $this->ci->db->query($myquery) : $this->ci->db->query($myquery, $bindData);
        
    }

    // find a specific record from records. / return an array containing the
    // row number of corresponding record in the records array
    public function findRecords($field, $value, $recordList = NULL) {

        $listRecord = (is_null($recordList)) ? $this->records : $recordList;
        $matchRecords = array();
        if (is_array($field)) {
            $n = sizeof($field);
            for ($i = 0; $i < sizeof($listRecord); $i ++) {
                $ok = TRUE;
                for ($j = 0; $j < $n; $j ++) {
                    if ($listRecord [$i] [$field [$j]] != $value [$j])
                        $ok = FALSE;
                }
                if ($ok) {
                    $matchRecords [] = $i;
                }
            }
        } else {
            for ($i = 0; $i < sizeof($listRecord); $i ++)
                if ($listRecord [$i] [$field] == $value)
                    $matchRecords [] = $i;
        }
        return $matchRecords;
    }
    
        public function find($field, $value, $returnField, $recordList = NULL) {

        $listRecord = (is_null($recordList)) ? $this->records : $recordList;
        $matchRecords = -2;
        for ($i = 0; $i < sizeof($listRecord); $i ++){
                if ($listRecord [$i] [$field] ==$value){
                    $matchRecords = $i;
                    break;
                }
        }
        if($matchRecords>-2){
            return $this->getFieldValue($returnField, $matchRecords);
        }
        return NULL;
    }

    public function syslog($idLog, $description) {
        try {
            $idIns = element('idInstitution', $this->session->userdata('logdata'));
            $query = $this->ci->db->query("SELECT * FROM dbs_sys_log_setting WHERE idInstitution = ? and idLogactivity = ?", array($idIns, $idLog));
            if ($query->num_rows() > 0) {
                $data = array(
                    "idLogactivity" => $idLog,
                    "description" => $description,
                    "idUser" => element('idUser', $this->session->userdata('logdata')),
                    "idInstitution" => element('idInstitution', $this->session->userdata('logdata')),
                );
                $res = $this->insert($data, "dbs_sys_log");
                if ($res) {
                    return TRUE;
                } else {
                    return FALSE;
                }
            } else {
                return FALSE;
            }
        } catch (Exception $e) {
            return FALSE;
        }
    }

    public function isAuthorized($idMenu) {
        $para = array(
            'idGroup' => element('idGroup', $this->session->userdata('logdata')),
            'idMenu' => $idMenu
        );

        $this->sql("SELECT * FROM dbs_sys_user_group_menu WHERE idGroup = ? AND idMenu = ?", $para);

        if ($this->numberRecord > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function getTagObject($tag, $html = NULL, $dataAttr = NULL, $otherAttr = NULL) {
        $myTag["tag"] = $tag;
        if (!is_null($html)) {
            $myTag["tagHtml"] = $html;
        }

        if (!is_null($dataAttr)) {
            $myTag["dataAttributes"] = $dataAttr;
        }

        if (!is_null($otherAttr)) {
            $myTag["othersAttributes"] = $otherAttr;
        }

        return (object) $myTag;
    }

    public function contentPaserTD($arraytdContent, $listRecods = NULL, $recordRow = NULL, $closeTD = TRUE) {
        //$arraytdContent = get_object_vars($fieldsContent);
        $td = "";
        switch ($arraytdContent["tag"]) {
            case 'hidden':
            case 'text':
            case 'radio':
            case 'checkbox':
                $td .="&lt;input type='" . $arraytdContent["tag"] . "' ";
                if (isset($arraytdContent["dataAttributes"])) {
                    $arraytdContenAR = (is_array($arraytdContent["dataAttributes"])) ? $arraytdContent["dataAttributes"] : array($arraytdContent["dataAttributes"]);
                    foreach ($arraytdContenAR as $attrField) {
                        $td .= " data-" . $attrField . "='" . $listRecods[$recordRow][$attrField] . "'"; // dataAttributes : single array of field
                    }
                }

                if (isset($arraytdContent["othersAttributes"])) {
                    $td .= $arraytdContent["othersAttributes"]; // othersAttributes : string / ex : "onclick=getLis(this) class='tac' " 
                }

                $td .= " /&gt;";
                break;

            default :
                if ($closeTD) {
                    $var = (isset($arraytdContent["tdAttributes"])) ? " " . $arraytdContent["tdAttributes"] . " &gt;" : "&gt;";
                    $td .= $var;
                }
                $td .= "&lt;" . $arraytdContent["tag"];
                if (isset($arraytdContent["dataAttributes"])) {

                    $arraytdContenAR = (is_array($arraytdContent["dataAttributes"])) ? $arraytdContent["dataAttributes"] : array($arraytdContent["dataAttributes"]);
                    foreach ($arraytdContenAR as $attrField) {
                        $td .= " data-" . $attrField . "='" . $listRecods[$recordRow][$attrField] . "'"; // dataAttributes : single array of field
                    }
                }

                if (isset($arraytdContent["othersAttributes"])) {
                    $td .= $arraytdContent["othersAttributes"]; // othersAttributes : string / ex : "onclick=getLis(this) class='tac' " 
                }

                $td .= "&gt;";
                $var = (isset($arraytdContent["tagHtml"])) ? $arraytdContent["tagHtml"] . "&lt;/" . $arraytdContent["tag"] . "&gt;" : "&lt;/";

                $td .= $var;

                break;
        }

        return $td;
    }

    public function getSelectOption($html, $default = NULL, $data = NULL, $value = "id", $listRecords = NULL) {
        $listRecords = (is_null($listRecords)) ? $this->records : $listRecords;
        $n = sizeof($listRecords);
        // echo "<option></option>";
        for ($i = 0; $i < $n; $i++) {
            $optData = "";
            $selected = "";
            if (!is_null($default)) {
                //for multiple default value : must be separted by ,
                $ar_default = explode(",", $default);
                if(sizeof($ar_default)>1){
                    foreach ($ar_default as $v) {
                        if ($listRecords[$i][$value] == $v)
                            $selected = " selected='selected' ";
                    }
                }else {
                    if ($listRecords[$i][$value] == $default)
                        $selected = " selected='selected' ";
                }
            }
            if (!is_null($data)) {
                if (is_array($data)) {
                    foreach ($data as $val) {
                        $optData .= " data-" . $val . "='" . html_escape($listRecords[$i][$val]) . "'";
                    }
                } else {
                    $optData = " data-" . $data . "='" . html_escape($listRecords[$i][$data]) . "'";
                }
            }
            echo "<option value ='" . $listRecords[$i][$value] . "' " . $optData . $selected . ">" . $listRecords[$i][$html] . "</option>";
        }
    }

    // return a html tbody coontaining records
    public function generateTbody($fields = NULL, $listRecods = NULL, $tdAttributes = NULL, $trAttrubutes = NULL, $include_rowno = TRUE) {

        $htmlRecords = '&lt;tbody&gt;';

        //$tdAttributes FOR OBJECT MUST BE ON FIRST OBJECT IN CASE MULTIPLE
        //
        //use autoRowno  to set $tdAttributes fow auto row number 
        //  
        // by default will take list, if many field should send as array, a field value can be array or object or string
        $listField = (is_null($fields)) ? $this->fieldsName : (is_array($fields) ? $fields : array($fields));

        $listRecods = (is_null($listRecods)) ? $this->records : $listRecods;

        $n = sizeof($listRecods);

        for ($i = 0; $i < $n; $i ++) { //go through records
            $htmlRecords = $htmlRecords . '&lt;tr';
            $trClo = (is_null($trAttrubutes)) ? '&gt;' : " " . $trAttrubutes . ' &gt;';
            $htmlRecords = $htmlRecords . $trClo;
            if ($include_rowno) {
                $var = (isset($tdAttributes["autoRowno"])) ? " " . $tdAttributes["autoRowno"] . " &gt;" : " style='text-align:center;' &gt;";
                $htmlRecords .='<td' . $var . ($i + 1) . "</td>";
            }
            $m = sizeof($listField);
            for ($j = 0; $j < $m; $j++) { // go through fieldName
                $tdContent = $listField[$j];
                $td = "&lt;td";
                //  $var =  (array_key_exists($tdAttributes[$listField[$j]], $tdAttributes)) ? " " . $tdAttributes[$listField[$j]] . " &gt;" : "&gt;";
                // $td .=$var;


                if (is_object($tdContent)) { // single object
                    $td .= $this->contentPaserTD(get_object_vars($tdContent), $listRecods, $i);
                } elseif (is_array($tdContent)) { // array of object : in a td can have many object
                    $closeTD = TRUE;
                    foreach ($tdContent as $obj) {
                        $td .= $this->contentPaserTD(get_object_vars($obj), $listRecods, $i, $closeTD) . "&nbsp;";
                        $closeTD = FALSE;
                    }
                } else { // simple text
                    $var = (isset($tdAttributes[$listField[$j]])) ? " " . $tdAttributes[$listField[$j]] . " &gt;" : "&gt;";
                    $td .=$var;
                    $td .= $listRecods[$i][$tdContent];
                }

                $td .= "&lt;/td&gt;";
                $htmlRecords .= $td;
            }
            $htmlRecords .= "&lt;/tr&gt;";
        }
        $htmlRecords .= "&lt;/tbody&gt;";
        return html_entity_decode($htmlRecords);
    }

    public function getFormdata($inputsName, $fieldsName = NULL, $rules = NULL, $method = "post") {
        $db_field = (is_null($fieldsName) ? $inputsName : $fieldsName);
        $inputsArr = (is_array($inputsName)) ? $inputsName : array($inputsName);
        $dataContent = "";
        $data = array();
        $n = sizeof($inputsArr);

        if ($n > 0) {
            for ($i = 0; $i < $n; $i++) {
                if ($method == "post") {
                    $dataContent = $this->input->post($inputsArr[$i]);
                } else {
                    $dataContent = $this->input->get($inputsArr[$i]);
                }

                if (!is_null($rules) && isset($rules[$db_field[$i]])) {
                    $condition = TRUE;
                    $listRules = explode($rules[$db_field[$i]], ',');

                    foreach ($listRules as $rule) {
                        switch (strtolower($rule)) {
                            case 'notnull':
                                if (is_null($dataContent)) {
                                    $condition = FALSE;
                                }
                                break;
                            case 'notempty':
                                if ($dataContent == "") {
                                    $condition = FALSE;
                                }

                                break;
                            case 'num':
                            case 'numeric':
                                $dataContent = $this->toNumeric($dataContent);
                                if (!is_numeric($dataContent)) {
                                    $condition = FALSE;
                                }
                                break;
                            case 'date' :
                                if ($dataContent == "") {
                                    $condition = FALSE;
                                } else {
                                    $dataContent = $this->toDate($dataContent);
                                }

                                break;
                            default:
                                break;
                        }
                    }
                    if ($condition) {
                        $data [$db_field[$i]] = $dataContent;
                    }
                } else {
                    $data [$db_field[$i]] = $dataContent;
                }
            }
            return $data;
        } else {
            return FALSE;
        }
    }

    // return a xml format of records
    public function getXmlRecords($fields = NULL, $rec = NULL) {

        $listField = (is_null($fields)) ? $this->fieldsName : (is_array($fields) ? $fields : array($fields));
        $listRecord = (is_null($rec)) ? $this->records : $rec;


        $xml = '&lt;records&gt;';
        for ($i = 0; $i < sizeof($listRecord); $i ++) {
            $xml.= '&lt;record&gt;';
            $n = sizeof($listField);
            for ($j = 0; $j < $n; $j ++)
                $xml .= '&lt;' . $listField [$j] . '&gt;' . $listRecord [$i] [$listField [$j]] . '&lt;/' . $listField[$j] . '&gt;';
            $xml .= '&lt;/record&gt;';
        }
        $xml.= '&lt;/records&gt;';
        return $xml;
    }

    // retur a Json format of records
    public function getJsonRecords($fields = NULL, $rec = NULL) {

        $listField = (is_null($fields)) ? $this->fieldsName : (is_array($fields) ? $fields : array($fields));
        $listRecord = (is_null($rec)) ? $this->records : $rec;


        $JsonRecords = '{"records":[';
        for ($i = 0; $i < sizeof($listRecord); $i ++) {
            $JsonRecords .= '{';
            $n = sizeof($listField);
            for ($j = 0; $j < $n; $j ++) {
                $JsonRecords .= '"' . $listField [$j] . '":"' . $listRecord[$i] [$listField [$j]] . '"';
                if ($j < $n - 1)
                    $JsonRecords .= ',';
            }
            $JsonRecords .= '}';
            if ($i < sizeof($listRecord) - 1)
                $JsonRecords .= ',';
        }
        $JsonRecords .= ']}';
        return $JsonRecords;
    }

    // return the value of the given field of the current record
    public function getFieldValue($field, $rowNumber = null) {
        $n = (is_null($rowNumber)) ? $this->currentRecord : $rowNumber;
        return $this->records [$n] [$field];
    }

    // return the value of the given specified record
    public function getRecordValue($rowNumber) {
        return $this->records [$rowNumber];
    }

    public function getPageContent($pageNumber, $contentLengh, $formatarray = null) {
        if($this->numberRecord==0){
            return FALSE;
        }
        if ($pageNumber < 1)
            $pageNumber = 1;
        if ($pageNumber > $this->numberRecord)
            $pageNumber = $this->numberRecord;

        $this->numberOfPage = ceil($this->numberRecord / $contentLengh);

        $from = ($pageNumber - 1) * $contentLengh;
        $to = $contentLengh;
        

        $this->sql($this->sqlQuery . " LIMIT $from, $to ", $this->sqlQueryPara);
        if (is_null($formatarray))
            return $this->getJsonRecords();
        else
            return $this->records;
        // echo $mysqli->error;
    }

    public function getNumberOfPage() {
        return $this->numberOfPage;
    }

    // load data into records
    public function reload($myQuery = null, $myParam = null) {
        $lQuery = (is_null($myQuery)) ? $this->sqlQuery : $myQuery;
        $this->sql($myQuery, $myParam);
    }

    public function nextRecord() {
        if ($this->currentRecord < $this->numberRecord) {
            $this->currentRecord ++;
            return true;
        } else
            return false;
    }

    public function previewtRecord() {
        if ($this->currentRecord > - 1) {
            $this->currentRecord --;
            return true;
        } else
            return false;
    }

    public function lastRecord() {
        if ($this->numberRecord > 0) {
            $this->currentRecord = $this->numberRecord - 1;
            return true;
        } else
            return false;
    }

    public function firstRecord() {
        if ($this->numberRecord > 0) {
            $this->currentRecord = 0;
            return true;
        } else
            return false;
    }

    public function moveToRecord($i) {
        if ($i > - 1 && $i <= $this->numberRecord) {
            $this->currentRecord = $i;
            return true;
        } else
            return false;
    }

    /*
     * generic php function
     * 
     * start
     */

    public function jsonToArray($json) {
        $object = json_decode($json);
        $array = array();
        if (is_object($object)) {
            foreach ($object as $key => $value) {
                $array [$key] = $value;
            }
        } else {
            $array = $object;
        }
        return $array;
    }

   

    public function isDate($date, $format = NULL, $returnFormat = 'Y-m-d') {
        if (is_null($format)) {
            $formatArray = array('d/m/Y', 'd-m-Y', 'm/d/Y', 'm-d-Y', 'Y-m-d', 'Y/m/d');
            $find = FALSE;
            foreach ($formatArray as $value) {
                $dateObj = DateTime::createFromFormat($value, $date);
                if (!($dateObj == FALSE) && (date_format($dateObj, $value) == $date)) {
                    return date_format($dateObj, $returnFormat);
                }
            }
            return FALSE;
        } else {
            $date = DateTime::createFromFormat($format, $date);
            if ($date == FALSE || !(date_format($date, $value) == $date)) {
                return FALSE;
            } else {
                return date_format($date, $returnFormat);
            }
        }
    }

    public function toDate($date, $format="fr") {
        if($date=="" || is_null($date)){
            return FALSE; 
        }
        
        if ($format=="fr"){
            $ar = explode("/", $date);
            if(sizeof($ar)==3)
             $date = trim($ar[0])."-".trim($ar[1])."-".trim($ar[2]);
            else
                return FALSE;
        }
        
        return date("Y-m-d", strtotime($date));
    }
    
    public function toNumeric($value) {
         $a = str_replace(array(' ',), '', $value);
         return str_replace(array(','), '.', $a);
    }
    
    
    

    /*
     * generic php function
     * 
     * end
     */
}

// end of class
?>