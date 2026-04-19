<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Load Dompdf manual (bukan dari composer)
require_once APPPATH . 'libraries/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf {
    private $dompdf;
    
    public function __construct() {
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        
        $this->dompdf = new Dompdf($options);
    }
    
    public function loadHtml($html) {
        return $this->dompdf->loadHtml($html);
    }
    
    public function setPaper($paper, $orientation = 'portrait') {
        return $this->dompdf->setPaper($paper, $orientation);
    }
    
    public function render() {
        return $this->dompdf->render();
    }
    
    public function stream($filename, $options = array()) {
        return $this->dompdf->stream($filename, $options);
    }
    
    public function output() {
        return $this->dompdf->output();
    }
    
    public function generate($html, $filename = 'laporan', $paper = 'A4', $orientation = 'portrait', $download = true) {
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper($paper, $orientation);
        $this->dompdf->render();
        
        if ($download) {
            $this->dompdf->stream($filename . '.pdf', array('Attachment' => 1));
        } else {
            $this->dompdf->stream($filename . '.pdf', array('Attachment' => 0));
        }
    }
    
    public function generateFromView($view, $data = [], $filename = 'laporan', $paper = 'A4', $orientation = 'portrait', $download = true) {
        $html = get_instance()->load->view($view, $data, true);
        $this->generate($html, $filename, $paper, $orientation, $download);
    }
}
?>