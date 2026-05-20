<?php
require ('pages/pdf_files/pdf_header.php');

if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_general_summary'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
    $distQuery = $array_sent[0];
	$condition = $array_sent[1];
	$meeting_condition = $array_sent[2];
	$report_condition = $array_sent[3];
    $headingTitle = $array_sent[4];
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
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(20, 10, "SN", 1, 0, "L");
    $pdf->Cell(25, 10, "Vote Code", 1, 0, "L");
    $pdf->Cell(110, 10, "Local Government", 1, 0, "L");
	$pdf->Cell(30, 10, "Pending Rec", 1, 0, "L");
	$pdf->Cell(25, 10, "Done Rec", 1, 0, "L");
	$pdf->Cell(20, 10, "Reports", 1, 0, "L");
	$pdf->Cell(37, 10, "LGPAC Meetings", 1, 1, "L");
    $pdf->SetFont("Arial", "", 12);
    //table content
    if (DB::getInstance()->checkRows($distQuery)) {
		$x = 0;
		$dist_list = DB::getInstance()->querySample($distQuery);						
         foreach ($dist_list as $data) {
             $x++;
            
             $district_id = $data->district_id;
                                                    
            $pending_query = DB::getInstance()->countElements("SELECT * FROM Audit_query WHERE district_id = '$district_id' AND Completion != 'Done' AND status=1 $condition ");
                                                    
            $done_query = DB::getInstance()->countElements("SELECT * FROM Audit_query WHERE district_id = '$district_id' AND Completion = 'Done' AND status=1 $condition ");
                                                    
            $reports =   DB::getInstance()->countElements("SELECT * FROM report WHERE district_id = '$district_id' AND status=1 $report_condition  ");              
                                                    
            $meetings =   DB::getInstance()->countElements("SELECT * FROM Meeting WHERE district_id = '$district_id' $meeting_condition  ");              
                                                    
			
            $pdf->Cell(20, 10, $x, 1, 0, "L");
            $pdf->Cell(25, 10, $data->vote_number, 1, 0, "L");
            $pdf->Cell(110, 10, $data->name, 1, 0, "L");
            $pdf->Cell(30, 10, $pending_query, 1, 0, "L");
            $pdf->Cell(25, 10, $done_query, 1, 0, "L");
			$pdf->Cell(20, 10, $reports, 1, 0, "L");
            $pdf->Cell(37, 10, $meetings, 1, 1, "L");
           
        }
       
    }
    $pdf->AutoPrint();
    $pdf->Output();
   // $pdf->output('D', ' ' . $headingTitle . '.pdf');
} 
?>
