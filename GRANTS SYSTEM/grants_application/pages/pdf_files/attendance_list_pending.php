<?php
require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_attending'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
    $querymembers = $array_sent[0];
    $headingTitle = $array_sent[1];
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage('L');

    $pdf->SetTextColor(0, 0, 0);
    try {
        $pdf->Image("backgroundlogo/{$SYSTEM_LOGO}", 10, 20, 15, 15);
    } catch (Exception $ex) {
        
    }
    $pdf->createHeader("", 185);
    $pdf->SetFont("Arial", "B", 15);
    $pdf->Cell(0, 10, "{$SYSTEM_NAME}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(0, 5, "'{$SYSTEM_MOTO}'", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(0, 5, "{$SYSTEM_ADDRESS}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(0, 5, "{$SYSTEM_EMAIL}", 0, 1, "C");
    $pdf->Cell(0, 5, "{$SYSTEM_PHONE}", 0, 1, "C");

    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(0, 5, "", 0, 1, "C");
    $pdf->Cell(0, 5, "$headingTitle", 0, 1, "C");
    $pdf->SetFont("Arial", "U", 10);
    //add body
    //headings
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(10, 5, "SN", 1, 0, "L");
	$pdf->Cell(70, 5, "Name", 1, 0, "L");
    $pdf->Cell(30, 5, "Phone", 1, 0, "L");
    $pdf->Cell(50, 5, "Email", 1, 0, "L");
    $pdf->Cell(50, 5, "Organisation", 1, 0, "L");
	$pdf->Cell(40, 5, "Status", 1, 1, "L");
    $pdf->SetFont("Arial", "", 10);
    //table content
  
    
    if (DB::getInstance()->checkRows($querymembers)) {
       

        $memberList2 = DB::getInstance()->querySample($querymembers);
        $no = 1;
        $total_amount = 0;
        foreach ($memberList2 as $list) {
            
        $status1 = "";
        
            if($list->status == "0"){
            $status1 = "Meeting pending";   
            }else if($list->status == "1"){
            $status1 = "Missed";
            }else if($list->status == "2"){
            $status1 = "Missed with apology";
            }
            
            $pdf->Cell(10, 5, $no, 1, 0, "L");
            $pdf->Cell(70, 5, $list->FName .' '. $list->LName, 1, 0, "L");
            $pdf->Cell(30, 5, $list->Phone , 1, 0, "L");
            $pdf->Cell(50, 5, $list->Email, 1, 0, "L");
            $pdf->Cell(50, 5, $list->Organisation, 1, 0, "L");
			$pdf->Cell(40, 5, $status1, 1, 1, "L");
            $no++;
        }
       
    }
    $pdf->AutoPrint();
    $pdf->Output();
} 
?>
