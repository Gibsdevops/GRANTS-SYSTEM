<?php
require ('pages/pdf_files/pdf_header.php');
$sacco_id = $_SESSION['primary_sacco_id'];
if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_shares'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
    $queryMembers = $array_sent[0];
    $Title = $array_sent[1];
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage('L');

    $pdf->SetTextColor(0, 0, 0);
    try {
        $pdf->Image("logo/{$SACCO_LOGO}", 10, 20, 15, 15);
    } catch (Exception $ex) {
        
    }
    $pdf->createHeader("", 185);
    $pdf->SetFont("Arial", "B", 15);
    $pdf->Cell(0, 10, "{$SACCO_NAME}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(0, 5, "'{$SACCO_MOTTO}'", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(0, 5, "{$SACCO_ADDRESS}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(0, 5, "{$SACCO_SITE}", 0, 1, "C");
    $pdf->Cell(0, 5, "{$SACCO_PHONE}", 0, 1, "C");

    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(0, 5, "", 0, 1, "C");
    $pdf->Cell(0, 5, "$Title", 0, 1, "C");
    $pdf->SetFont("Arial", "U", 10);
    //add body
    //headings
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(25, 5, "Member ID", 1, 0, "L");
    $pdf->Cell(30, 5, "Names", 1, 0, "L");
    $pdf->Cell(35, 5, "Share capital", 1, 0, "L");
    $pdf->Cell(40, 5, "Share capital amount", 1, 0, "L");
    $pdf->Cell(35, 5, "Saved shares", 1, 0, "L");
    $pdf->Cell(65, 5, "Saved share amount", 1, 0, "L");
    $pdf->Cell(30, 5, "Social fund", 1, 0, "L");
	$pdf->Cell(65, 5, "Dividends", 1, 0, "L");
    $pdf->Cell(30, 5, "Total amount", 1, 1, "L");
    $pdf->SetFont("Arial", "", 10);
    //table content
    if (DB::getInstance()->checkRows($queryMembers)) {

        $savingList = DB::getInstance()->querySample($queryMembers);
        $no = 1;
        $total_amount = 0;
        foreach ($savingList as $list) {
			$x=$list->Enrollment_Id;
			$savings_query = "SELECT Amount_saved,Item_Name, Sacco_Id FROM member_savings,enrolled_members WHERE member_savings.Sacco_Id='$sacco_id' AND enrolled_members.Sacco_Id='$sacco_id' AND enrolled_members.Enrollment_Id='$x' AND member_savings.Enrollment_Id='$x' AND enrolled_members.Year='$year' AND Item_Name='Weekly savings'";
			$savings = DB::getInstance()->calculateSum($savings_query, "Amount_saved");
			$social_query = "SELECT Amount_saved,Item_Name , Sacco_Id FROM member_savings,enrolled_members WHERE member_savings.Sacco_Id='$sacco_id' AND enrolled_members.Sacco_Id='$sacco_id' AND  enrolled_members.Enrollment_Id='$x' AND member_savings.Enrollment_Id='$x' AND enrolled_members.Year='$year' AND Item_Name='Social fund'";
			$social_fund = DB::getInstance()->calculateSum($social_query, "Amount_saved");
			$loan_interest = "SELECT Total_Interest FROM loan WHERE Year='$year'";
			$total_interest = DB::getInstance()->calculateSum($loan_interest, "Total_Interest");
			//Total share capatal
			$total_capital = DB::getInstance()->calculateSum($queryMembers, "Start_Amount");
			$individual_contribution = ($list->Start_Amount/$total_capital)*100;
			$interest_per_person = ($individual_contribution/100)*$total_interest ;
            $total_amount += ($list->Start_Amount + $savings + $social_fund + $interest_per_person);
            $pdf->Cell(25, 5, $list->Regno, 1, 0, "L");
            $pdf->Cell(30, 5, $list->Fname .' '.$list->Lname, 1, 0, "L");
            $pdf->Cell(35, 5, ($list->Start_Amount/$list->Share_cost), 1, 0, "L");
            $pdf->Cell(40, 5, number_format($list->Start_Amount), 1, 0, "L");
            $pdf->Cell(35, 5, ($savings / $list->Share_cost), 1, 0, "L");
            $pdf->Cell(65, 5, number_format($savings), 1, 0, "L");
            $pdf->Cell(30, 5, number_format($social_fund), 1, 1, "L");
			$pdf->Cell(65, 5, number_format($interest_per_person), 1, 0, "L");
            $pdf->Cell(30, 5, number_format($list->Start_Amount + $savings + $social_fund + $interest_per_person), 1, 1, "L");
            $no++;
        }
        //add footer
        $pdf->SetFont("Arial", "B", 10);
        $pdf->Cell(55, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, "Total", 1, 0, "L");
        $pdf->Cell(30, 5, number_format($total_amount), 1, 0, "L");
        $pdf->Cell(130, 5, "", 1, 1, "L");
    }
    $pdf->AutoPrint();
    $pdf->Output();
    //$pdf->output('D', ' ' . $headingTitle . '.pdf');
} 
?>
