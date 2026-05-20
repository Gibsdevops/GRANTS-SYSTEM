<?php
require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_list'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
    $participants_array = $array_sent[0];
    $headingTitle = $array_sent[1];
    $meeting_date2 = $array_sent[2];
    $today          = $array_sent[3];
    $meeting_id = $array_sent[4];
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
	$pdf->Cell(90, 5, "Name", 1, 0, "L");
    $pdf->Cell(40, 5, "Contact", 1, 0, "L");
	$pdf->Cell(100, 5, "Attendence", 1, 1, "L");
    $pdf->SetFont("Arial", "", 10);
    //table content
  
    $no =0;
    
    for ($i = 0; $i < count($participants_array); $i++) {
     $no++;
    if ($participants_array[$i] != "") {
        $name =  DB::getInstance()->getName("Staff", $participants_array[$i], "Fname", "System_user_id").' '.DB::getInstance()->getName("Staff", $participants_array[$i], "Lname", "System_user_id");
        $phone = DB::getInstance()->getName("Staff", $participants_array[$i], "contact", "System_user_id");
        
        $System_user_id = $participants_array[$i];
                                                                            
        $user = DB::getInstance()->displayTableColumnValue("SELECT * FROM internal_attendance WHERE meeting_id = '$meeting_id' AND System_user_id = '$System_user_id'", 'attendence_option');     
        
        $today2 = date("Y-m-d");
        if($user == 1){
          $status = "Attended";
         }else if($user == 2){
           $status = "Missed with apology";
         }else if($user == 3){
           $status ="Missed with no apology";
         }else if($user =="" &&  $meeting_date2 < $today2){
          $status = "Future meeting";
         } else if($user =="" &&  $meeting_date2 > $today2){
          $status = " ";
         }                                                                                        
        
        
        $pdf->Cell(10, 5, $no, 1, 0, "L");
            $pdf->Cell(90, 5, $name, 1, 0, "L");
            $pdf->Cell(40, 5, $phone, 1, 0, "L");
			$pdf->Cell(100, 5, $status, 1, 1, "L");
           
         }
    
        }
    
    $pdf->AutoPrint();
    $pdf->Output();
} 
?>
