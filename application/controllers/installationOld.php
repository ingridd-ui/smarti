<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Installation extends CI_Controller {

    /**
     * Create on : 21-09-2015
     * By : Korgho Issa
     * For :   
     *
     */
    public function __construct() {
        parent::__construct();

        $this->load->model('sys/license_model');
    }

    public function index($lang = "fr") {
        $this->session->set_userdata('language', $lang);
        $this->load->model('sys/license_model');
        $data["online_activation_url"] = $this->config->item("online_activation_url");
        $data['installation_code'] = $this->license_model->get_host_code();
        $this->lang->load("installation", $lang);
        $this->load->view('espace_admin/installation/setup', $data);
    }

    public function verify_activation_code() {
        $activationCode = $this->input->post('activationCode');
        $installationCode = $this->input->post('installationCode');
        $serialNo = $this->input->post('serialNo');
        echo json_encode($this->license_model->is_installation_valide_activation_code($installationCode, $serialNo, $activationCode));
    }

    public function get_activation_code_online() {
        $url = $this->config->item("online_activation_url");

        $this->load->model('recordSet');

        $login = $this->input->post('login');
        $pwd = $this->input->post('pwd');
        $installationCode = $this->input->post('installationCode');
        $serialNo = $this->input->post('serialNo');
        $para = array(
            "login" => $login,
            'pwd' => $pwd,
            'installationCode' => $installationCode,
            'serialNo' => $serialNo
        );
        $str_post_field = '';
        foreach ($para as $key => $val) {
            $str_post_field .= $key . '=' . $val . '&';
        }
        rtrim($str_post_field, '&');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, count($para));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $str_post_field);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

        $res = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        switch ($status) {
            case '404':
                echo json_encode(array('status' => 'error', 'errorCode' => 'url_404'));
                break;
            case '500':
                echo json_encode(array('status' => 'error', 'errorCode' => 'server_500'));
                break;
            case '200':
                echo $res;
                break;
            default:
                echo json_encode(array('status' => 'error', 'errorCode' => 'server_' . $status));
                break;
        }
        curl_close($ch);
    }

    public function database_pre_setting() {
        $serverurl = $this->input->post('serverurl');
        $serveruser = $this->input->post('serveruser');
        $serveruserpwd = $this->input->post('serveruserpwd');
        $dbname = $this->input->post('dbname');

        $con = @mysqli_connect($serverurl, $serveruser, $serveruserpwd);

        if (!mysqli_connect_errno()) {
            $sql = "CREATE DATABASE IF NOT EXISTS  " . $dbname;
            if (mysqli_query($con, $sql)) {
                echo json_encode(array('status' => 'success'));
                exit();
            } else {
                echo json_encode(array('status' => 'error', 'errorCode' => 'dbNotCreated', 'errorMsg' => mysqli_error()));
                exit();
            }
        } else {
            echo json_encode(array('status' => 'error', 'errorCode' => 'conectionInvalid', 'errorMsg' => mysqli_connect_error()));
            exit();
        }
    }

    public function technical_evaluation() {
        $paths = explode(',', $this->config->item("sys_mendatory_fullaccess_dir"));
        $un_validated_path = '';
        foreach ($paths as $path) {
            if (!$this->is_validate_path($path)) {
                $un_validated_path .=$path . ',';
            }
        }
        rtrim($un_validated_path, ',');
        str_replace(',', '<br/>', $un_validated_path);
        $php = (version_compare(PHP_VERSION, '5.5.11') >= 0) ? 'true' : 'false';
        $apache = (version_compare(preg_replace('#[^0-9\.]#', '', apache_get_version()), '2.4.9') >= 0) ? 'true' : 'false';
        $mysql = (version_compare(preg_replace('#[^0-9\.]#', '', mysqli_get_client_version()), '5.6.16') >= 0) ? 'true' : 'false';

        echo json_encode(array('status' => 'success', 'mysql' => $mysql, 'apache' => $apache, 'un_validated_path' => $un_validated_path, 'php' => $php));
    }

    function is_validate_path($path) {
        if (file_exists($path) && is_writable($path)) {
            return TRUE;
        } else {
            return FALSE;
        }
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

    function execute_query($SqlCmds, $con) {
        $errorCmd = array();
        if ($SqlCmds) {
            foreach ($SqlCmds AS $sql) {
                $query = mysqli_query($con, $sql);
                if (!$query) {
                    $errorCmd [] = $sql;
                }
            }
        }

        return $errorCmd;
    }

    function updateIni($fileName, $pattern, $newValue) {
        // $fileName = "application/config/database.php";
        // $pattern_hostname = '$db[\'default\'][\'hostname\']';
        $out = '';
        $pattern_find = FALSE;

        if (file_exists($fileName)) {
            $file = fopen($fileName, 'r+');
            if (is_array($pattern)) {
                $n = sizeof($pattern);
                while (!feof($file)) {
                    $line = fgets($file);
                    $find_line = false;
                    for ($i = 0; $i < $n; $i++) {
                        if (strpos($line, $pattern[$i]) !== false) {
                            $out .= $newValue[$i] . PHP_EOL;
                            $pattern_find = TRUE;
                            $find_line = true;
                            break;
                        }
                    }
                    if (!$find_line) {
                        $out .= $line;
                    }
                }
            } else {
                while (!feof($file)) {
                    $line = fgets($file);
                    if (strpos($line, $pattern) !== false) {
                        $out .= $newValue . PHP_EOL;
                        $pattern_find = TRUE;
                    } else {
                        $out .= $line;
                    }
                }
            }
            if ($pattern_find) {
                file_put_contents($fileName, $out);
            }
            fclose($file);
        }
        return $pattern_find;
    }

    function send_javascript($content) {
        echo '<script type="text/javascript">' . $content . '</script>';
    }

    function sent_progress($percentage, $msg) {
        $cont = '
        node = document.createElement("div");
        text = document.createTextNode("' . $msg . '");
        node.appendChild(text);
        
        document.getElementById("installing_progress").style.width ="' . $percentage . '%";
                document.getElementById("installing_progress_text").innerHTML ="' . $percentage . '%";
                document.getElementById("installing_task").appendChild(node);
            ';
        $this->send_javascript($cont);
    }

    public function start_installation() {

        set_time_limit(0);
        ob_start();
        ob_end_clean();
        $this->lang->load("installation", $this->session->userdata('language'));

        $body = $this->load->view('espace_admin/installation/setup_progressing', FALSE, TRUE);
        echo $body;

        $this->sent_progress(6, $this->lang->line('collectdata'));
        ob_flush();
        flush();
        sleep(5);


        $license_owner = $this->input->post('license_owner');
        $serialNo = $this->input->post('serialNo');
        $activationCode = str_replace(array(PHP_EOL, "\n", "\r"), "", $this->input->post('activationcode'));

        $serverurl = $this->input->post('serverurl');
        $serveruser = $this->input->post('serveruser');
        $serveruserpwd = $this->input->post('serveruserpwd');
        $dbname = $this->input->post('dbname');

        $this->load->model('sys/license_model');


        $this->sent_progress(8, $this->lang->line('status_ver_license'));
        ob_flush();
        flush();
        sleep(5);

        $installationCode = $this->license_model->get_host_code();
        $start = TRUE;
        if (!$this->license_model->is_valide_code($activationCode, $serialNo)) {
            exit();
        }

        $this->sent_progress(15, $this->lang->line('status_ver_db'));
        ob_flush();
        flush();
        sleep(5);



        $con = @mysqli_connect($serverurl, $serveruser, $serveruserpwd);
        if (mysqli_connect_errno()) {
            $this->sent_progress(15, $this->lang->line('status_ver_db_erro'));
            ob_flush();
            flush();
            exit();
        }



        $sql = "CREATE DATABASE IF NOT EXISTS " . $dbname." default character set utf8";
        mysqli_query($con, $sql);


        $con = @mysqli_connect($serverurl, $serveruser, $serveruserpwd, $dbname);
        if (mysqli_connect_errno()) {
            $this->sent_progress(15, $this->lang->line('status_ver_db_erro'));
            ob_flush();
            flush();
            exit();
        }
        
        mysqli_set_charset($con, "utf8");

        $this->sent_progress(17, $this->lang->line('status_ver_files_acc'));
        ob_flush();
        flush();
        sleep(5);
        $paths = explode(',', $this->config->item("sys_mendatory_fullaccess_dir"));
        $un_validated_path = '';
        foreach ($paths as $path) {
            if (!$this->is_validate_path($path)) {
                $this->sent_progress(18, "... " . $path);
                exit();
            }
        }

        $table = "application/config/dbSetup/dbTable.sql";
        $view = "application/config/dbSetup/dbViews.sql";
        //$trigers = "application/config/dbSetup/dbTrigers.sql";
        $data = "application/config/dbSetup/dbData.sql";

        $this->sent_progress(20, $this->lang->line('status_ver_conf_db'));
        ob_flush();
        flush();
        sleep(5);

        $query_table = $this->_splitQueries(file_get_contents($table));
        $query_view = $this->_splitQueries(file_get_contents($view));
        $query_data = $this->_splitQueries(file_get_contents($data));

        $query_table_error = array();
        $query_view_error = array();
        $query_data_error = array();

        $this->sent_progress(25, $this->lang->line('status_ver_table'));
        ob_flush();
        flush();

        $query_table_error = $this->execute_query($query_table, $con);

        $this->sent_progress(55, $this->lang->line('status_ver_view'));
        ob_flush();
        flush();
        sleep(5);

        $query_view_error = $this->execute_query($query_view, $con);

        $this->sent_progress(63, $this->lang->line('status_ver_data'));
        ob_flush();
        flush();

        $query_data_error = $this->execute_query($query_data, $con);

        $this->sent_progress(81, $this->lang->line('status_ver_config'));
        ob_flush();
        flush();
        sleep(5);
        $fileName = "application/config/config.php";

        $pattern = array(
            '$config[\'sys_license_owner\']',
            '$config[\'sys_serial_no\']',
            '$config[\'sys_license_code\']'
        );

        $newValue = array(
            '$config[\'sys_license_owner\'] = \'' . '' . $license_owner . '\';',
            '$config[\'sys_serial_no\'] = \'' . '' . $serialNo . '\';',
            '$config[\'sys_license_code\'] = \'' . '' . $activationCode . '\';'
        );

        $this->updateIni($fileName, $pattern, $newValue);

        $this->sent_progress(99, $this->lang->line('status_ver_database'));
        ob_flush();
        flush();
        sleep(5);

        $this->load->model('sys/license_model');
        $activationCode = $this->license_model->get_item_license_code(1);

        //set default activation code
        $query = mysqli_query($con, "Update dbs_institution set activationCode = '" . $activationCode . "' where id = 1");
        $query = mysqli_query($con, "Update dbs_sys_admin_users set activationCode = '" . $activationCode . "' where id = 1");


        $fileName = "application/config/database.php";

        $pattern = array(
            '    \'hostname\' =>',
            '    \'username\' =>',
            '    \'password\' =>',
            '    \'database\' =>'
        );
        
        $newValue = array(
            '    \'hostname\' => \''.$serverurl.'\',',
            '    \'username\' => \''.$serveruser.'\',',
            '    \'password\' => \''.$serveruserpwd.'\',',
            '    \'database\' => \''.$dbname.'\',',
        );

        $this->updateIni($fileName, $pattern, $newValue);
        $this->sent_progress(100, $this->lang->line('status_ver_database'));
        $this->sent_progress(100, $this->lang->line('status_do_login_with_default'));
        ob_flush();
        flush();
        sleep(11);

        $this->send_javascript("window.location = '" . base_url() . "installation_closing';");
    }

}
