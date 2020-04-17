<?php

class ImageResizer extends CI_Model {

    private $data;
    private $type;
    private $src;
    public $msg;

    function __construct($dst  = null, $data = null,$file = null) {
        $this->setData($data);
        $this->setFile($file);
        $this->msg = '';
        $this->crop($this->src, $dst, $this->data);
    }

    private function setData($data) {
        if (!empty($data)) {
            $this->data = json_decode(stripslashes($data));
        }
    }

    private function setFile($file) {
        $errorCode = $file['error'];
        
        if ($errorCode === UPLOAD_ERR_OK) {
             $type= @exif_imagetype($file['tmp_name']);
            if ($type) {
                $dir = 'assets/img_resizer/avatar_temp';

                if (!file_exists($dir)) {
                    mkdir($dir, 0777);
                }

                $extension = image_type_to_extension($type);
                $src = 'assets/img_resizer/avatar_temp/avatar_original' . $extension;
                $this->src = $src;

                if ($type == IMAGETYPE_GIF || $type == IMAGETYPE_JPEG || $type == IMAGETYPE_PNG) {

                    if (file_exists($src)) {
                        unlink($src);
                    }

                    $result = move_uploaded_file($file['tmp_name'], $src);

                    if ($result) {
                        $this->type = $type;
                        $this->extension = $extension;
                    } else {
                        $this->msg = 'Failed to save file';
                    }
                } else {
                    $this->msg = 'Please upload image with the following types: JPG, PNG, GIF';
                }
            } else {
                $this->msg = 'Please upload image file';
            }
        } else {
            $this->msg = $this->codeToMessage($errorCode);
        }
    }

    private function crop($src, $dst, $data) {
        $src_img = FALSE;
        if (!empty($src) && !empty($dst) && !empty($data)) {
            switch ($this->type) {
                case IMAGETYPE_GIF:
                    $src_img = imagecreatefromgif($src);
                    break;

                case IMAGETYPE_JPEG:
                    $src_img = imagecreatefromjpeg($src);
                    break;

                case IMAGETYPE_PNG:
                    $src_img = imagecreatefrompng($src);
                    break;
            }

            if (!$src_img) {
                $this->msg = "Failed to read the image file";
                return FALSE;
            }

            $dst_img = imagecreatetruecolor($data->width, $data->height);
            $result = imagecopyresampled($dst_img, $src_img, 0, 0, $data->x, $data->y, $data->width, $data->height, $data->width, $data->height);

            if ($result) {
//                    if(!is_writable($dst)){
//                        $this -> msg = "perimission denied";
//                        return 0;
//                    }
                switch ($this->type) {
                    case IMAGETYPE_GIF:
                        $result = imagegif($dst_img, $dst);
                        break;

                    case IMAGETYPE_JPEG:
                        $result = imagejpeg($dst_img, $dst);
                        break;

                    case IMAGETYPE_PNG:
                        $result = imagepng($dst_img, $dst);
                        break;
                }

                if (!$result) {
                    $this->msg = "Failed to save the cropped image file";
                    return FALSE;
                }
            } else {
                $this->msg = "Failed to crop the image file";
                return FALSE;
            }

            imagedestroy($src_img);
            imagedestroy($dst_img);
        } else {
            return FALSE;
        }
        return TRUE;
    }

    private function codeToMessage($code) {
        switch ($code) {
            case UPLOAD_ERR_INI_SIZE:
                $message = 'The uploaded file exceeds the upload_max_filesize directive in php.ini';
                break;

            case UPLOAD_ERR_FORM_SIZE:
                $message = 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
                break;

            case UPLOAD_ERR_PARTIAL:
                $message = 'The uploaded file was only partially uploaded';
                break;

            case UPLOAD_ERR_NO_FILE:
                $message = 'No file was uploaded';
                break;

            case UPLOAD_ERR_NO_TMP_DIR:
                $message = 'Missing a temporary folder';
                break;

            case UPLOAD_ERR_CANT_WRITE:
                $message = 'Failed to write file to disk';
                break;

            case UPLOAD_ERR_EXTENSION:
                $message = 'File upload stopped by extension';
                break;

            default:
                $message = 'Unknown upload error';
        }

        return $message;
    }

    public function getMsg() {
        return $this->msg;
    }

}

?>
