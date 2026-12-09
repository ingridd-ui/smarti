<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Create on : 17-05-2015
 * By : Korgho Issa
 * For :  custom function 
 *
 */


if (!function_exists('truncate')) {
    function truncate($number, $precision = 2) {
        $prec = 10 ** $precision;
        return intdiv(round($number * $prec), 1) / $prec;
    }
}

if (!function_exists('gl_format_number')) {

    function gl_format_number($number, $lang = NULL) {
        $ci = & get_instance();
        $lg = (is_null($lang)) ? $ci->session->userdata('language') : $lang;
        $nb = (is_null($number) || $number == "") ? 0 : $number;
        if ($lg == "en") {
            return @number_format($nb, 0);
        } else {
            return @number_format($nb, 0, ",", " ");
        }
    }

}

if (!function_exists('diff_time')) {

    function gl_diff_time($t1, $t2) {
        //Heures au format (hh:mm:ss) la plus grande puis le plus petite 

        $tab = explode(":", $t1);
        $tab2 = explode(":", $t2);

        $h = $tab[0];
        $m = $tab[1];
        $s = $tab[2];
        $h2 = $tab2[0];
        $m2 = $tab2[1];
        $s2 = $tab2[2];

        if ($h2 > $h) {
            $h = $h + 24;
        }
        if ($m2 > $m) {
            $m = $m + 60;
            $h2++;
        }
        if ($s2 > $s) {
            $s = $s + 60;
            $m2++;
        }

        $ht = $h - $h2;
        $mt = $m - $m2;
        $st = $s - $s2;
        if (strlen($ht) == 1) {
            $ht = "0" . $ht;
        }
        if (strlen($mt) == 1) {
            $mt = "0" . $mt;
        }
        if (strlen($st) == 1) {
            $st = "0" . $st;
        }
        return $ht . ":" . $mt . ":" . $st;
    }

}
if (!function_exists('convert_filesize')) {

    function convert_filesize($bytes, $decimals = 2) {
        $factor = floor((strlen($bytes) - 1) / 3);
        if ($factor > 0)
            $sz = 'KMGT';
        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$sz[$factor - 1] . 'B';
    }

}

if (!function_exists('zip_folder')) {
    function zip_folder($source, $destination) {

        $rootPath = realpath($source);
        $zip = new ZipArchive();
        $zip->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($rootPath), RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
        $zip->close();
    }
}
//if (!function_exists('delete_folder_with_content')) {
//    function delete_folder_with_content($directory) {
//        $directory = $directory;
//        $res = glob("{$directory}/*");
//        foreach ($res as $file) {
//            if (is_dir($file)) {
//                delete_folder_with_content($file);
//            } else {
//                unlink($file);
//            }
//        }
//        @rmdir($directory);
//    }
//}

if (!function_exists('gl_date_diff')) {

    function gl_date_diff($dateDebut, $dateFin) {

        $formatArray = array('Y-m-d', 'Y-m-d H:i:s', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'm-d-Y', 'Y/m/d');
        foreach ($formatArray as $format) {
            $dateObj = DateTime::createFromFormat($format, $dateDebut);
            if (!($dateObj == FALSE) && (date_format($dateObj, $format) == $dateDebut)) {
                $d = date_create(date_format($dateObj, 'Y-m-d'));
                $dateObj = DateTime::createFromFormat($format, $dateFin);
                $f = date_create(date_format($dateObj, 'Y-m-d'));
                $k = date_diff($f, $d);
                if ($k) {
                    return abs($k->format("%R%a"));
                }
            }
        }
        return 0;
    }

}

if (!function_exists('gl_date_add')) {

    function gl_date_add($date, $add) {
        $rFormat = '';
        $formatArray = array('Y-m-d', 'Y-m-d H:i:s', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'm-d-Y', 'Y/m/d');
        foreach ($formatArray as $format) {
            $dateObj = DateTime::createFromFormat($format, $date);
            if (!($dateObj == FALSE) && (date_format($dateObj, $format) == $date)) {
                $rFormat = $format;
                $date = date_create(date_format($dateObj, 'Y-m-d'));
                date_add($date, date_interval_create_from_date_string($add));

                return date_format($date, $format);
            }
        }
        return $date;
    }

}

if (!function_exists('gl_format_date')) {

    function gl_format_date($date, $formatOrigine = NULL, $_returnFormat = NULL) {
        //var_dump($date);
        if (is_null($date) || $date == "") {
            return FALSE;
        }

        $ci = & get_instance();
        $returnFormat = (is_null($_returnFormat)) ? ($ci->session->userdata('language') == "fr") ? 'd/m/Y' : 'm/d/Y' : $_returnFormat;

        if (is_null($formatOrigine)) {
            $formatArray = array('Y-m-d', 'Y-m-d H:i:s', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'm-d-Y', 'Y/m/d');
            foreach ($formatArray as $format) {
                $dateObj = DateTime::createFromFormat($format, $date);
                if (!($dateObj == FALSE) && (date_format($dateObj, $format) == $date)) {
                    return date_format($dateObj, $returnFormat);
                    exit();
                }
            }
            return FALSE;
        } else {
            $date = DateTime::createFromFormat($formatOrigine, $date);
            if ($date == FALSE || !(date_format($date, $value) == $date)) {
                return FALSE;
            } else {
                return date_format($date, $returnFormat);
            }
        }
    }

}

if (!function_exists('gl_toDate')) {

    function gl_toDate($date, $format = "fr") {
        if ($date == "" || is_null($date)) {
            return FALSE;
        }

        if ($format == "fr") {
            $ar = explode("/", $date);
            $date = $ar[0] . "-" . $ar[1] . "-" . $ar[2];
        }

        return date("Y-m-d", strtotime($date));
    }

}

if (!function_exists('gl_toNumeric')) {

    function gl_toNumeric($value) {
        return str_replace(array(' '), '', str_replace(array(','), '.', $value));
    }

}

if (!function_exists('gl_format_number')) {

    function gl_format_number($number, $lang = NULL) {
        $ci = & get_instance();
        $lg = (is_null($lang)) ? $ci->session->userdata('language') : $lang;
        $nb = (is_null($number) || $number == "") ? 0 : $number;
        if ($lg == "en") {
            return @number_format($nb, 2);
        } else {
            return @number_format($nb, 2, ",", " ");
        }
    }

}

if (!function_exists('gl_get_file_type')) {

    function gl_get_file_type($fname) {
        $type = array(
            "pdf" => "PDF",
            "doc" => "Ms Office",
            "docx" => "Ms Office",
            "xls" => "Ms Excel",
            "xlsx" => "Ms Excel",
            "txt" => "Text",
            "jpeg" => "Image",
            "png" => "Image",
            "mbp" => "Image",
            "ico" => "Image",
        );
        $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
        if (isset($type[$ext])) {
            return $type[$ext];
        } else {
            return $ext;
        }
    }

}

if (!function_exists('gl_get_file_icon_class')) {

    function gl_get_file_icon_class($fname) {
        $type = array(
            "pdf" => "fa fa-file-pdf-o",
            "doc" => "fa fa-file-word-o",
            "docx" => "fa fa-file-word-o",
            "xls" => "fa fa-file-excel-o",
            "xlsx" => "fa fa-file-excel-o",
            "txt" => "fa fa-file-text-o",
            "jpeg" => "fa fa-file-picture-o",
            "png" => "fa fa-file-picture-o",
            "mbp" => "fa fa-file-picture-o",
            "ico" => "fa fa-file-picture-o",
        );
        $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
        if (isset($type[$ext])) {
            return $type[$ext];
        } else {
            return "fa fa-file-o";
        }
    }

}

if (!function_exists('gl_html_parser')) {

    function gl_html_parser($html) {
        preg_match_all('#<(?!meta|img|br|hr|input\b)\b([a-z]+)(?: .*)?(?<![/|/ ])>#iU', $html, $result);
        $openedtags = $result[1];
        preg_match_all('#</([a-z]+)>#iU', $html, $result);
        $closedtags = $result[1];
        $len_opened = count($openedtags);
        if (count($closedtags) == $len_opened) {
            return $html;
        }
        $openedtags = array_reverse($openedtags);
        for ($i = 0; $i < $len_opened; $i++) {
            if (!in_array($openedtags[$i], $closedtags)) {
                $html .= '</' . $openedtags[$i] . '>';
            } else {
                unset($closedtags[array_search($openedtags[$i], $closedtags)]);
            }
        }
        return $html;
    }

}

if ( ! function_exists('num_to_word')){
	
	 function num_to_word($number,$dictionary) {		
		
	 	$hyphen      = $dictionary['seperator']['hyphen'];
	 	$conjunction = $dictionary['seperator']['and'];
	 	$separator   = $dictionary['seperator']['separator'];
	 	$negative    = $dictionary['seperator']['negative'];
	 	$decimal     = $dictionary['seperator']['decimal'];
		
	 	if (!is_numeric($number)) {
	 		return false;
	 	}
		
	 	if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
	 		// overflow
	 		trigger_error(
	 			'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
	 			E_USER_WARNING
	 		);
	 		return false;
	 	}
	
	 	if ($number < 0) {
	 		return $negative . num_to_word(abs($number),$dictionary);
	 	}
		
	 	$string = $fraction = null;
		
	 	if (strpos($number, '.') !== false) {
	 		list($number, $fraction) = explode('.', $number);
	 	}
		
	 	switch (true) {
	 		case $number < 21:
	 			$string = $dictionary[$number];
	 			break;
	 		case $number < 70:
	 			$tens   = ((int) ($number / 10)) * 10;
	 			$units  = $number % 10;
	 			$string = $dictionary[$tens];
	 			if ($units) {
	 				$string .= $hyphen . $dictionary[$units];
	 			}
	 			break;
                        case $number < 80:
	 			$string = $dictionary[$number];
	 			break;
                        case $number < 90:
	 			$tens   = ((int) ($number / 10)) * 10;
	 			$units  = $number % 10;
	 			$string = $dictionary[$tens];
	 			if ($units) {
	 				$string .= $hyphen . $dictionary[$units];
	 			}
	 			break;
                        case $number < 100:
	 			$string = $dictionary[$number];
	 			break;
	 		case $number < 1000:
	 			$hundreds  = $number / 100;
	 			$remainder = $number % 100;
	 			$string = $dictionary[$hundreds] . ' ' . $dictionary[100];
	 			if ($remainder) {
	 				$string .= $conjunction . num_to_word($remainder,$dictionary);
	 			}
	 			break;
	 		default:
	 			$baseUnit = pow(1000, floor(log($number, 1000)));
	 			$numBaseUnits = (int) ($number / $baseUnit);
	 			$remainder = $number % $baseUnit;
	 			$string = num_to_word($numBaseUnits,$dictionary) . ' ' . $dictionary[$baseUnit];
	 			if ($remainder) {
	 				$string .= $remainder < 100 ? $conjunction : $separator;
	 				$string .= num_to_word($remainder,$dictionary);
	 			}
	 			break;
	 	}
		
	 	if (null !== $fraction && is_numeric($fraction)) {
                        $string .= $decimal.  num_to_word($fraction,$dictionary);
	 	}
		$string = str_replace("Un Mille", "Mille", $string);
                $string = str_replace("Un Cent", "Cent", $string);
	 	return $string;
	 }
}

if (!function_exists('smarti_validate_upload_ext')) {
    /**
     * Valide l'extension d'un fichier téléversé contre une liste blanche.
     *
     * @param string $filename
     * @param array  $allowed_extensions
     * @return string|false Extension en minuscules si valide, FALSE sinon.
     */
    function smarti_validate_upload_ext($filename, array $allowed_extensions) {
        $ext = strtolower(pathinfo((string) $filename, PATHINFO_EXTENSION));
        if ($ext === '' || !in_array($ext, $allowed_extensions, TRUE)) {
            return FALSE;
        }
        return $ext;
    }
}

if (!function_exists('smarti_safe_unlink')) {
    /**
     * Supprime un fichier en restreignant le chemin au répertoire cible (anti path-traversal).
     *
     * @param string $directory
     * @param string $filename
     * @return bool
     */
    function smarti_safe_unlink($directory, $filename) {
        $base = basename((string) $filename);
        if ($base === '' || $base === '.' || $base === '..') {
            return FALSE;
        }
        $target = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $base;
        if (is_file($target)) {
            return @unlink($target);
        }
        return FALSE;
    }
}

?>

