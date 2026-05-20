<?php

require 'pdf/fpdf_ids.php';

class PDF extends FPDF {

    const DPI = 100;
    const MM_IN_INCH = 25.4;
    const A4_HEIGHT = 57;
    const A4_WIDTH = 210;
    const MAX_WIDTH = 120;
    const MAX_HEIGHT = 100;

    /* Start of Printing lib functions */

    protected $javascript;
    protected $n_js;

    function IncludeJS($script, $isUTF8 = false) {
        if (!$isUTF8)
            $script = utf8_encode($script);
        $this->javascript = $script;
    }

    function _putjavascript() {
        $this->_newobj();
        $this->n_js = $this->n;
        $this->_put('<<');
        $this->_put('/Names [(EmbeddedJS) ' . ($this->n + 1) . ' 0 R]');
        $this->_put('>>');
        $this->_put('endobj');
        $this->_newobj();
        $this->_put('<<');
        $this->_put('/S /JavaScript');
        $this->_put('/JS ' . $this->_textstring($this->javascript));
        $this->_put('>>');
        $this->_put('endobj');
    }

    function AutoPrint($printer = '') {
        // Open the print dialog
        if ($printer) {
            $printer = str_replace('\\', '\\\\', $printer);
            $script = "var pp = getPrintParams();";
            $script .= "pp.interactive = pp.constants.interactionLevel.full;";
            $script .= "pp.printerName = '$printer'";
            $script .= "print(pp);";
        } else
            $script = 'print(true);';
        $this->IncludeJS($script);
    }

    function _putresources() {
        parent::_putresources();
        if (!empty($this->javascript)) {
            $this->_putjavascript();
        }
    }

    function _putcatalog() {
        parent::_putcatalog();
        if (!empty($this->javascript)) {
            $this->_put('/Names <</JavaScript ' . ($this->n_js) . ' 0 R>>');
        }
    }

    /* End of Printing lib functions */

    function pixelsToMM($val) {
        return $val * self::MM_IN_INCH / self::DPI;
    }

    function resizeToFit($imgFilename) {
        list($width, $height) = getimagesize($imgFilename);
        $widthScale = self::MAX_WIDTH / $width;
        $heightScale = self::MAX_HEIGHT / $height;
        $scale = min($widthScale, $heightScale);
        return array(
            round($this->pixelsToMM($scale * $width)),
            round($this->pixelsToMM($scale * $height))
        );
    }

    function centreImage($img) {
        list($width, $height) = $this->resizeToFit($img);
        // you will probably want to swap the width/height
        // around depending on the page's orientation

        $this->Image($img, (self::A4_WIDTH - $width) / 2, (self::A4_HEIGHT - $height) / 2, $width, $height
        );
    }

    function Header() {
//        $this->centreImage('images/icon.png');
//        $this->Ln(32);
//        $this->SetTextColor(180, 0, 16);
//        $this->SetFont("Arial", "B", 16);
//        $this->Cell(0, 10, "$hospital_name ", 0, 1, "C");
    }

    function Footer() {
        if (NO_FOOTER == TRUE) {
            $this->SetXY(0, -5);
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(0, 0, 0);
            $this->Write(0, "Holder's signature ");
            $this->SetXY(30, -5);
            $this->Write(0, "Chairperson signature");
            $this->SetXY(75, -5);          
            $total_years = calculateDateDifference(VALID_FROM, VALID_TO, "years");
            $this->Write(0, "  Validity ");
            $this->Ln(5);
            $this->SetFont('Arial', 'I', 5);
            $this->SetXY(62,-7);
            if($total_years<=2){
            $this->Write(0, VALID_FROM . "   to   " . VALID_TO);
            }else{
                $this->Write(0, VALID_FROM . "   to   " .VALID_TO_MAX);
            }
            $this->SetFont('Arial', 'B', 5);
            $this->SetXY(62, -17);           
            $this->Write(0, "YEAR  TERM I TERM II TERM III");
            $this->SetXY(62, -14.5);
            $year_to_added= substr(VALID_FROM, -4);
            //for($yrs=0;$yrs<$total_years;$yrs++){
             //   if($yrs<2){
            //$this->SetX(62);
            //$this->SetFont('Arial', '', 5);            
           // $this->Write(3, ($year_to_added+$yrs));
            //$this->SetFont('Arial', '', 10); 
            //$this->Write(3, "    O    O    O \n");
            //    }
            //}
            $this->SetFont('Arial', '', 5);
        } else {
            $this->SetXY(35, -10);
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(0, 0, 0);
            $this->Write(0, SCHOOL_MOTTO);
             $this->SetXY(0, -8);
           $this->Cell(102, 1, "", 0, 0, "", 1);
           
           $this->SetXY(20, -5);
           $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(0, 0, 0);
            $this->Write(0, "If found, please return to the above address");
            }
    }

    function createFooter($date_from, $date_to) {
//        $this->Ln(5);
    }
}

?>