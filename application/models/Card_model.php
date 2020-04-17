<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Card_model extends RecordSet {

    private $rs;
    public $ci;

    public function __construct($myQuery = null, $myParam = null, $tName = null) {
        parent::__construct($myQuery, $myParam, $tName);

        $this->ci = & get_instance();
        $this->idInstitution = element('idInstitution', $this->ci->session->userdata('logdata'));
        $this->user = element('idUser', $this->ci->session->userdata('logdata'));
    }

    public function generate_student_card_by_id($id, $fname = null) {
        $template_exemplaire = $this->get_current_template();

        if (!$template_exemplaire)
            return FALSE;

        if (!function_exists('ImageCreate'))
            return FALSE;



        $year = $this->input->post('annee');
        $annee_txt = $this->input->post('annee_txt');
        $filiere = $this->input->post('filiere');

        $para = array($year, $id, $filiere);
        $res = $this->sql('Select matricule, nom, prenom, code as filiere, n.description as niveau, picture, na.description as nationalite, date_format(dateNaiss, "%d/%m/%Y") as dateNaiss, lieuNaiss '
                . 'From (dbs_filiere f, dbs_etudiant e, dbs_inscription i, dbs_niveau n) left outer join dbs_nationalite na on na.id = e.idNation '
                . 'where i.idEtudiant = e.id and i.idFiliere = f.id and n.id=i.idNiveau and i.idAnnee =? and i.idEtudiant = ? and i.idFiliere = ?', $para);
        if (!$res)
            return FALSE;

        putenv('GDFONTPATH=' . realpath('.'));

        $matricule = $res[0]->matricule;
        $nom = $res[0]->nom;
        $prenom = $res[0]->prenom;
        $filiere = $res[0]->filiere;
        $niveau = $res[0]->niveau;
        $datenaiss = $res[0]->dateNaiss;
        $lieunaiss = $res[0]->lieuNaiss;
        $nationalite = $res[0]->nationalite;
        $annee = $annee_txt;
        $photo_path = 'dbfiles/etudiant_profile/' . $res[0]->picture;
        ;
        if (!file_exists($photo_path))
            return FALSE;

        $font_file = 'dbfiles/card/font/' . $template_exemplaire->font_style;
        $font_size = $template_exemplaire->font_size;
        $template_path = 'dbfiles/card/examplaire/' . $template_exemplaire->recto;
        $template = NULL;
        $photo = NULL;
        $ext_template = pathinfo($template_path, PATHINFO_EXTENSION);
        $fname = (is_null($fname)) ? 'img_' . $this->user . '.' . $ext_template : $fname . $ext_template;
        $output_path = 'dbfiles/card/output/' . $fname;
        switch ($ext_template) {
            case 'png':
                $template = @imagecreatefrompng($template_path);
                break;
            case 'jpg':
            case 'jped':
                $template = @imagecreatefromjpeg($template_path);
                break;
            default:
                break;
        }
        //var_dump($template_path) ;
        $ext = pathinfo($photo_path, PATHINFO_EXTENSION);
        switch ($ext) {
            case 'png':
                $photo = @imagecreatefrompng($photo_path);
                break;
            case 'jpg':
            case 'jped':
                $photo = @imagecreatefromjpeg($photo_path);
                break;
            default:
                break;
        }

        $finale_pic = @imagecreatetruecolor(@imagesx($template), @imagesy($template));

        @imagecopyresampled($finale_pic, $template, 0, 0, 0, 0, @imagesx($template), @imagesy($template), @imagesx($template), @imagesy($template));

        @imagecopyresampled($finale_pic, $photo, $template_exemplaire->photo_x, $template_exemplaire->photo_y, 0, 0, $template_exemplaire->photo_w, $template_exemplaire->photo_h, @imagesx($photo), @imagesy($photo));

        $font_color = @imagecolorallocate($finale_pic, $template_exemplaire->font_color, $template_exemplaire->font_color, $template_exemplaire->font_color);

        $x_matricule = $template_exemplaire->matricule_x;
        $y_matricule = $template_exemplaire->matricule_y;

        $x_nom = $template_exemplaire->nom_x;
        $y_nom = $template_exemplaire->nom_y;

        $x_prenom = $template_exemplaire->prenom_x;
        $y_prenom = $template_exemplaire->prenom_y;

        $x_filiere = $template_exemplaire->filiere_x;
        $y_filiere = $template_exemplaire->filiere_y;

        $x_niveau = $template_exemplaire->niveau_x;
        $y_niveau = $template_exemplaire->niveau_y;

        $x_annee = $template_exemplaire->annee_scolaire_x;
        $y_annee = $template_exemplaire->annee_scolaire_y;

        $x_date_naiss = $template_exemplaire->dateNaiss_x;
        $y_date_naiss = $template_exemplaire->dateNaiss_y;

        $x_lieu_naiss = $template_exemplaire->lieu_naiss_x;
        $y_lieu_naiss = $template_exemplaire->lieu_naiss_y;

        $x_nationalite = $template_exemplaire->nationalite_x;
        $y_nationalite = $template_exemplaire->nationalite_y;

//$font_color = ImageColorAllocate($template,0,0,0) ;
// Write the NAME text to the image
        
         

        switch ($template_exemplaire->template) {
            
            case 1:
            case 2:
                @imagettftext($finale_pic, $font_size, 0, $x_matricule, $y_matricule, $font_color, $font_file, $matricule);
                @imagettftext($finale_pic, $font_size, 0, $x_nom, $y_nom, $font_color, $font_file, $nom);
                @imagettftext($finale_pic, $font_size, 0, $x_prenom, $y_prenom, $font_color, $font_file, $prenom);
                @imagettftext($finale_pic, $font_size, 0, $x_filiere, $y_filiere, $font_color, $font_file, $filiere);
                @imagettftext($finale_pic, $font_size, 0, $x_niveau, $y_niveau, $font_color, $font_file, $niveau);
                @imagettftext($finale_pic, $font_size, 0, $x_annee, $y_annee, $font_color, $font_file, $annee);
                break;
            case 3:
                @imagettftext($finale_pic, $font_size, 0, $x_matricule, $y_matricule, $font_color, $font_file, $matricule);
                @imagettftext($finale_pic, $font_size, 0, $x_nom, $y_nom, $font_color, $font_file, $nom);
                @imagettftext($finale_pic, $font_size, 0, $x_prenom, $y_prenom, $font_color, $font_file, $prenom);
                @imagettftext($finale_pic, $font_size, 0, $x_date_naiss, $y_date_naiss, $font_color, $font_file, $datenaiss);
                @imagettftext($finale_pic, $font_size, 0, $x_lieu_naiss, $y_lieu_naiss, $font_color, $font_file, $lieunaiss);
                @imagettftext($finale_pic, $font_size, 0, $x_nationalite, $y_nationalite, $font_color, $font_file, $nationalite);
                @imagettftext($finale_pic, $font_size, 0, $x_filiere, $y_filiere, $font_color, $font_file, $filiere);
                @imagettftext($finale_pic, $font_size, 0, $x_niveau, $y_niveau, $font_color, $font_file, $niveau);
                break;
            default:
                break;
        }
//Declare header content type in PNG
//Output the generated PNG image with the text to the browser
        switch ($ext_template) {
            case 'png':
                @imagepng($finale_pic, $output_path);
                break;
            case 'jpg':
            case 'jpeg':
                @imagejpeg($finale_pic, $output_path);
                break;
            default:
                break;
        }
        @ImageDestroy($finale_pic);

        return $output_path;
    }

    public function get_current_template() {
        $res = $this->sql('Select *, t.id as template from dbs_card_examplaire e, dbs_card_template t where t.id=e.idTemplate and e.isSelected = 1');
        if ($res) {
            return $res[0];
        } else {
            return FALSE;
        }
    }

}
