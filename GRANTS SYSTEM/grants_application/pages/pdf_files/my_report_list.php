<?php
require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_report_list'))) {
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
	$pdf->Cell(110, 5, "Description", 1, 0, "L");
    $pdf->Cell(30, 5, "Expected date", 1, 0, "L");
    $pdf->Cell(30, 5, "Expected time", 1, 0, "L");
    $pdf->Cell(50, 5, "Source", 1, 0, "L");
	$pdf->Cell(40, 5, "Status", 1, 1, "L");
    $pdf->SetFont("Arial", "", 10);
    //table content
  
    
    if (DB::getInstance()->checkRows($querymembers)) {

        $memberList2 = DB::getInstance()->querySample($querymembers);
        $no = 1;
        $total_amount = 0;
        
        
        foreach ($memberList2 as $list) {
            
            $user_id = $list->Source;
            $status = "";
            $source = "select s.* from Staff s, account a WHERE a.user_Id = '$user_id' AND s.System_user_id = a.System_user_id";
            $fname = DB::getInstance()->displayTableColumnValue($source, 'Fname');
            $lname = DB::getInstance()->displayTableColumnValue($source, 'Lname');
            if($list->Status == "0"){
             $status = "Not received";   
            }else if($list->Status == "1"){
             $status = "Pending Approval";   
            }else if($list->Status == "2"){
            $status = "Received & Approved";
            }
            
            $pdf->Cell(10, 5, $no, 1, 0, "L");
            $pdf->Cell(110, 5, $list->Name, 1, 0, "L");
            $pdf->Cell(30, 5, $list->Expected_Date , 1, 0, "L");
            $pdf->Cell(30, 5, $list->Expected_Time, 1, 0, "L");
            $pdf->Cell(50, 5, $fname .' '.$lname, 1, 0, "L");
			$pdf->Cell(40, 5,$status , 1, 1, "L");
            $no++;
        }
       
    }
    $pdf->AutoPrint();
    $pdf->Output();
} 
?>
