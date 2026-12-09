<?php

/**
 * Create on : 18-11-2014
 * By : Korgho Issa
 * For :  making easy the creation of form 
 *
 */
class Sms_gateway {

    private $CI;
    private $from;

    public function __construct() {
        $this->CI = & get_instance();
        $this->from = $this->CI->config->item("setting_sms_from");
    }
    
    public function cm_response_code($code) {
        $mapped = '';
        switch (trim(str_replace('.', '', (string) $code))) {
            case '(empty)':
                $mapped = 'S-01';
                break;
            case "Error: ERROR Parameter 'producttoken' contains an invalid value: '<producttoken>'":
            case 'Error: ERROR Invalid product token.':
            case 'Error: ERROR No account found for the given authentication':
                $mapped = 'E201';
                break;
            case 'Error: ERROR Insufficient balance':
                $mapped = 'E202';
                break;
            case 'Error: ERROR No phonenumbers found. Message will not be sent':
            case "Error: ERROR Rejected: Gsm '<msisdn>' is not a number":
            case "Error: ERROR Parameter 'to' contains an invalid value: '<msisdn>'":
                $mapped = 'E203';
                break;
            case "Error: ERROR Parameter 'body' is required":
                $mapped = 'E204';
                break;
            case 'Error: ERROR No sender name provided':
                $mapped = 'E207';
                break;
            
            case 'Error: ERROR A MESSAGES node requires at least one MSG node':
            case 'Error: ERROR No FROM field found in a MSG node':
            case 'Error: ERROR Message is unroutable':
            case 'Error: ERROR Unknown error':
            case '(none)':
            default:
                $mapped = 'E205';
                break;
        }
        return $mapped;
        
    }
    public function cm_buildMessageXml($recipient, $message) {
        $xml = new SimpleXMLElement('<MESSAGES/>');

        $authentication = $xml->addChild('AUTHENTICATION');
        $authentication->addChild('PRODUCTTOKEN', $this->CI->config->item("setting_gateway_cm_authentification"));

        $msg = $xml->addChild('MSG');
        $msg->addChild('FROM', $this->from);
        $to = str_replace(' ', '', (string) $recipient);
        $_to = explode(',', $to);
        foreach ($_to as $no) {
            if ($no !== '') {
                $msg->addChild('TO', $no);
            }
        }
        $msg->addChild('BODY', $message);

        return $xml->asXML();
    }
    

    public function cm_sendMessage($recipient, $message) {
        $xml = $this->cm_buildMessageXml($recipient, $message);

        $ch = curl_init(); // cURL v7.18.1+ and OpenSSL 0.9.8j+ are required
        curl_setopt_array($ch, array(
            CURLOPT_URL => $this->CI->config->item("setting_gateway_cm_url"),
            CURLOPT_HTTPHEADER => array('Content-Type: application/xml'),
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $xml,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => TRUE,
            CURLOPT_SSL_VERIFYHOST => 2
                )
        );

        $response = curl_exec($ch);

        curl_close($ch);

        return $this->cm_response_code($response);
    }
    
    public function infobip_buildMessage($recipient, $message) {
        $to = str_replace(' ', '', $recipient);
        $_to = explode(',', $to);
        $post_msg = array(
            'from'=> $this->from,
            'to'=> $_to,
            'text'=>$message
        );
        return json_encode($post_msg);
    }
    
    public function infobip_sendMessage($recipient, $message) {
        $curl = curl_init();
        $POSTFIELDS = $this->infobip_buildMessage($recipient, $message);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->CI->config->item("setting_gateway_infobip_url"),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $POSTFIELDS,
            CURLOPT_HTTPHEADER => array(
                "accept: application/json",
                "authorization: Basic ".$this->CI->config->item("setting_gateway_infobip_authentification"),
                "content-type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);

        if ($err) {
            return 0;
        } else {
            return 1;
        }
    }

}
