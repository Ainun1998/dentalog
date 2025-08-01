<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once(APPPATH . 'libraries/phpqrcode/qrcode/qrlib.php');

class Qr_code {

    public function __construct() {
        // Constructor
    }

    public function generate($text, $filename = false, $ecc = 'L', $size = 3, $margin = 4) {
        $tempDir = FCPATH . 'assets/images/qrcodes/';
        
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        if ($filename) {
            $filePath = $tempDir . $filename;
        } else {
            $filePath = false;
        }

        QRcode::png($text, $filePath, $ecc, $size, $margin);

        if (!$filename) {
            header('Content-Type: image/png');
            readfile($filePath);
        }
    }
}
