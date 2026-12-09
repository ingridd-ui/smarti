<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Phpmyadmin extends CI_Controller {

    /**
     * Create on : 08-11-2014
     * By : Korgho Issa
     * For : administration controler 
     *
     */
    public function __construct() {
        parent::__construct();
        // Désactivé pour raisons de sécurité : exposition SQL non authentifiée (AUD-01)
        show_error('Accès interdit.', 403);
        exit();
    }

    public function index() {
        $this->load->view('phpmyadmin/header');
        $this->load->view('phpmyadmin/leftContent');
        $this->load->view('phpmyadmin/index');
        $this->load->view('phpmyadmin/footer');
    }

    
    public function load_table(){
        $data['tables'] = $this->db->list_tables();
        echo json_encode(['status' => 'success', 'view' => $this->load->view('phpmyadmin/load_table', $data, true)]);
    }
    
    public function preview_table(){
        $data['meta'] = $this->db->field_data($this->input->post('tname')); 
        echo json_encode(['status' => 'success', 'view' => $this->load->view('phpmyadmin/preview_table', $data, true)]);
    }
    
    public function get_table_data(){
        $data['tname'] = $this->input->post('tname');
        $data['head'] = $this->db->field_data($this->input->post('tname'));
        echo json_encode(['status' => 'success', 'view' => $this->load->view('phpmyadmin/get_table_data', $data, true)]);
    }
    
    public function datatatable_select(){
        $draw = $this->input->post('draw') * 1;
        $start = $this->input->post('start') * $this->input->post('length') ;
        $length = $this->input->post('length');
        $data = [];
        $result = [];
        $output = [
            'draw' => $draw,
        ];
        
        if (empty($this->input->post('search')['value'])) {
            $query = $this->db->query('SELECT count(*) as n FROM '.$this->input->post('tname'));
            $res = $query->result_array();
            $output['recordsTotal'] = $res[0]['n'];
            $output['recordsFiltered'] = $res[0]['n'];
            $query1 = $this->db->query('SELECT * FROM '.$this->input->post('tname'). " LIMIT $start, $length");
            $result = $query1->result_array();
        } else {
            $search = $this->input->post('search')['value'];
        }
        if ($result) {
            foreach ($result as $row) {
                $r = [];
                foreach ($row as $key => $value) {
                    $r[] = $row[$key];
                }
                $data[] = $r;
            }
        }
        $output['data'] = $data;
        echo json_encode($output);
    }

    public function execute_cmd() {
        $content = '';
        $cmd_array = $this->_splitQueries($this->input->post("sql"));
        if ($cmd_array) {
            foreach ($cmd_array as $cmd) {
                $query = $this->db->query($cmd);
                if ($query) {
                    if (is_bool($query)) {
                        $content .= '<div class="alert alert-' . (($query) ? 'error' : 'success') . '"> <span class="vd_alert-icon"><i class="fa fa-exclamation-circle vd_red"></i></span><strong>Resultat: ' . (($query) ? 'OK' : 'NOK') . ': </strong> Nombre de ligne affectée:  ' . $this->db->affected_rows() . '</div>';
                    } else {
                        $data['fields'] = $query->list_fields();
                        $data['dataset'] = $query->result();
                        $content .= $this->load->view('phpmyadmin/select_result', $data, TRUE);
                    }
                } else {
                    $content .= '<div class="alert alert-danger"> <span class="vd_alert-icon"><i class="fa fa-exclamation-circle vd_red"></i></span><strong>Error: ' . $query->getErrorCode . '</strong> ' . $query->getErrorMessage . ' </div>';
                }
            }
        }

        print json_encode(array("status" => "success", "content" => $content));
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

}