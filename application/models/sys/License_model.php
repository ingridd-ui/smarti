<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class License_model extends CI_Model {

    protected $cipher = 'AES-128-CBC';
    private $key = "KORISS";


    function __construct() {
       
    }
    
    function is_sys_function_enabled($function = "shell_exec") {
        return is_callable($function) && stripos(ini_get('disable_functions'), $function) === FALSE;
    }

    function get_host_code() {
        $code = '';
        $shell = '';
        switch (PHP_OS) {
            case 'Darwin': //for mac
                $shell = "ioreg -l | awk '/IOPlatformSerialNumber/ {print $4;}'";
                break;
            case 'Linux':
                break;
            case 'WINNT':
            case 'WIN32':
            case 'Windows':
                $shell = 'wmic bios get serialnumber 2>&1';
                break;
            default:
                break;
        }
        if ($this->is_sys_function_enabled("shell_exec")) {
            $code = str_replace(array("|", " ", ":", "\n", "\r", "'", "_", "SerialNumber", "serialnumber"), "", shell_exec($shell), $count);
            $code = "SG-" . strrev(str_replace(array('"', '\''), '', $code));
        } else {
            $code = "SHELL-404"; //date("msYidh");
        }
        return $code;
    }

    function decrypt_license_code($license_code) {
        $res = $this->decrypt($license_code);
        $encode = explode('|', $res);
        $key = array();
        if (!sizeof($encode) > 4) {
            return FALSE;
        } else {
            foreach ($encode as $value) {
                $de = explode(':', $value);
                if (sizeof($de) > 1) {
                    $key[$de[0]] = $de[1];
                }
            }
        }

        return $key;
    }

    function is_valide_code($code = NULL, $serial = NULL) {
        $license_code = (is_null($code)) ? $this->config->item("sys_license_code") : $code;
        $serialNo = (is_null($serial)) ? $this->config->item("sys_serial_no") : $serial;
        $hostNo = $this->get_host_code();

        $array = $this->decrypt_license_code($license_code);

        if (!$array || sizeof($array) < 4) {
            return FALSE;
        }

        if ($array['dateEx'] < date('Y-m-d')) {
            return 'expired';
        }

        if ($array['hostCode'] !== $hostNo) {
            return FALSE;
        }

        if ($array['serialNo'] !== $serialNo) {
            return FALSE;
        }

        return TRUE;
    }

    function get_license_item($item) {
        $license_code = $this->config->item("sys_license_code");
        $serialNo = $this->config->item("sys_serial_no");
        $hostNo = $this->get_host_code();

        $array = $this->decrypt_license_code($license_code);


        if (!$array || sizeof($array) < 5 || $array['serialNo'] !== $serialNo || $array['hostCode'] !== $hostNo) {
            return array('status' => 'error', 'errorCode' => '501-licenseCode');
        }

        return array('status' => 'success', "$item" => $array[$item]);
    }

    function get_license_item_status($item) {
        $license_code = $this->config->item("sys_license_code");
        $serialNo = $this->config->item("sys_serial_no");
        $hostNo = $this->get_host_code();

        $array = $this->decrypt_license_code($license_code);


        if (!$array || sizeof($array) < 5 || $array['serialNo'] !== $serialNo || $array['hostCode'] !== $hostNo) {
            return array('status' => 'error', 'errorCode' => '501-licenseCode');
        }

        $table = array('noIns' => 'dbs_institution', 'noUser' => 'dbs_sys_user', 'noYear' => 'dbs_annee_scholaire');

        $return = array('status' => 'success', 'actual_value' => 0, 'license_value' => $array[$item]);
        $this->load->model('recordSet');
        $rs = new RecordSet();
        $res = $rs->sql("Select count(*) as actual_value from " . $table[$item]);
        if ($res) {
            $return['actual_value'] = $res[0]->actual_value;
        }

        return $return;
    }

    function is_installation_valide_activation_code($codeInstallation, $serialNo, $codeActivation) {
        $array = $this->decrypt_license_code($codeActivation);
        if (!$array) {
            return array('status' => 'error', 'codeError' => 'codeInvalid');
        }

        //verify host code
        if (!isset($array['hostCode']) || $array['hostCode'] !== $codeInstallation || $codeInstallation !== $this->get_host_code()) {
            return array('status' => 'error', 'codeError' => 'codeInvalid');
        }

        //verify serial no
        if (!isset($array['serialNo']) || $array['serialNo'] !== $serialNo) {
            return array('status' => 'error', 'codeError' => 'codeInvalid');
        }

        //nombre utilisateur minimum requis es 3
        if (!isset($array['noUser']) || $array['noUser'] < 1) {
            return array('status' => 'error', 'codeError' => '501-noUser');
        }

        //nombre annee minimum requis es 1
        if (!isset($array['noYear']) || $array['noYear'] < 1) {
            return array('status' => 'error', 'codeError' => '501-noYear');
        }

        //nombre institution minimum requis es 2 incluant demo
        if (!isset($array['noIns']) || $array['noIns'] < 1) {
            return array('status' => 'error', 'codeError' => '501-noIns');
        }

        return array('status' => 'success', 'noUser' => $array['noUser'], 'noYear' => $array['noYear'], 'noIns' => $array['noIns'], 'codeError' => '0');
    }

    function encrypt($plaintext) {
        $ivlen = openssl_cipher_iv_length($this->cipher);
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext_raw = openssl_encrypt($plaintext, $this->cipher, $this->key, $options=OPENSSL_RAW_DATA, $iv);
        $hmac = hash_hmac('sha256', $ciphertext_raw, $this->key, $as_binary=true);
        return base64_encode($iv.$hmac.$ciphertext_raw );
    }

    function decrypt($ciphertext) {
        $c = base64_decode($ciphertext);
        $ivlen = openssl_cipher_iv_length($this->cipher);
        $iv = substr($c, 0, $ivlen);
        $hmac = substr($c, $ivlen, $sha2len=32);
        $ciphertext_raw = substr($c, $ivlen+$sha2len);
        $original_plaintext = openssl_decrypt($ciphertext_raw, $this->cipher, $this->key, $options=OPENSSL_RAW_DATA, $iv);
        $calcmac = hash_hmac('sha256', $ciphertext_raw, $this->key, $as_binary=true);
        if (hash_equals($hmac, $calcmac)){
            return  $original_plaintext;
        }  else {
            return FALSE;
        }
    }

    function get_item_license_code($itemID) {
        $input = $itemID . $this->config->item("sys_serial_no");
        $code = $this->encrypt($input);
        return substr($code, 0, 128);
    }

    function is_valid_item_code($item_license_code, $itemID) {
        $code = $this->get_item_license_code($itemID);
        if ($code == $item_license_code) {
            return true;
        } else {
            return FALSE;
        }
    }

}

?>