<?php
require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_member_savings'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
    $member_savingsQuery = $array_sent[0];
    $headingTitle = $array_sent[1];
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
    $pdf->Cell(0, 5, "$headingTitle", 0, 1, "C");
    $pdf->SetFont("Arial", "U", 10);
    //add body
    //headings
    $pdf->SetFont("Arial", "B", 8);
	$pdf->Cell(30, 5, "DATE", 1, 0, "L");
    $pdf->Cell(30, 5, "Member ID", 1, 0, "L");
    $pdf->Cell(65, 5, "Names", 1, 0, "L");
    $pdf->Cell(35, 5, "Source", 1, 0, "L");
    $pdf->Cell(35, 5, "Amount(Ugx)", 1, 0, "L");
    $pdf->Cell(40, 5, "Payment type", 1, 0, "L");
    $pdf->Cell(30, 5, "Submitted By", 1, 1, "L");
    $pdf->SetFont("Arial", "", 8);
    //table content
    if (DB::getInstance()->checkRows($member_savingsQuery)) {

        $expensesList = DB::getInstance()->querySample($member_savingsQuery);
        $no = 1;
        $total_amount = 0;
        foreach ($expensesList as $list) {
            $total_amount += $list->Amount_saved;
            $pdf->Cell(30, 5, english_date($list->Date_Submitted), 1, 0, "L");
			$pdf->Cell(30, 5, $list->Regno, 1, 0, "L");
            $pdf->Cell(65, 5, $list->Fname .' '. $list->Lname, 1, 0, "L");
            $pdf->Cell(35, 5, $list->Item_Name, 1, 0, "L");
            $pdf->Cell(35, 5, number_format($list->Amount_saved), 1, 0, "L");
            $pdf->Cell(40, 5, $list->Payment_Method, 1, 0, "L");
            $pdf->Cell(30, 5, $list->User_Name, 1, 1, "L");
            $no++;
        }
        //add footer
        $pdf->SetFont("Arial", "B", 8);
        $pdf->Cell(125, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, "Total", 1, 0, "L");
        $pdf->Cell(35, 5, number_format($total_amount), 1, 0, "L");
        $pdf->Cell(70, 5, "", 1, 1, "L");
    }
    $pdf->AutoPrint();
    $pdf->Output();
    //$pdf->output('D', ' ' . $headingTitle . '.pdf');
} else if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_payment_voucher'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
    $item_array = $array_sent[0];
    $amount_array = $array_sent[1];
    $delivered_to_array = $array_sent[2];
    $paid_by = $array_sent[3];
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();

    $pdf->createHeader("", 185);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont("Arial", "B", 15);
    $pdf->Cell(0, 10, "{$SACCO_NAME}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(0, 5, "{$SACCO_ADDRESS}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(0, 5, "{$SACCO_SITE}", 0, 1, "C");
    $pdf->Cell(0, 5, "{$SACCO_PHONE}", 0, 1, "C");
    $pdf->Cell(0, 5, "", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(70, 5, "No. ______      ", 0, 0, "L");
    $pdf->Cell(50, 5, "PAYMENT VOUCHER", 1, 0, "C");
    $pdf->Cell(70, 5, "Date: " . english_date($date_today), 0, 1, "C");
    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "\nTo: ");
    $pdf->SetFont("Arial", "U", 10);
    $pdf->Write(5, " $delivered_to_array[0]         ");
    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "A/C: ");
    $pdf->SetFont("Arial", "U", 10);
    $pdf->Write(5, "              \n\n");
    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(20, 5, "No.", 1, 0, "L");
    $pdf->Cell(100, 5, "PARTICULARS", 1, 0, "L");
    $pdf->Cell(50, 5, "AMOUNT", 1, 1, "L");
    $total_expenses = array_sum($amount_array);
    $pdf->SetFont("Arial", "", 7);
    //Loop through the array data brought
    for ($i = 0; $i < count($item_array); $i++) {
        $pdf->Cell(20, 5, ($i + 1), 1, 0, "L");
        $pdf->Cell(100, 5, "$item_array[$i]", 1, 0, "L");
        $pdf->Cell(50, 5, "$amount_array[$i]", 1, 1, "L");
    }

    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(20, 5, "", 1, 0, "L");
    $pdf->Cell(100, 5, "TOTAL", 1, 0, "L");
    $pdf->Cell(50, 5, number_format($total_expenses), 1, 1, "L");

    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "\nAmount in words: ");
    $pdf->SetFont("Arial", "U", 10);
    $pdf->Write(5, " " . NumberToWord::getInstance()->toText($total_expenses) . " shillings only        \n\n");
    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "Prepared by:   ");
    $pdf->SetFont("Arial", "U", 10);
    $pdf->Write(5, $_SESSION['fname'] . " " . $_SESSION['lname'] . "   ");

    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "   Paid by:   ");
    $pdf->SetFont("Arial", "U", 10);
    $pdf->Write(5, "$paid_by     ");

    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "  sign:..............   Received by: ....................");
    $pdf->AutoPrint();
    $pdf->Output();
    //$pdf->output('D', 'PAYMENT VOUCHER ' . date("YmdHis") . '.pdf');
}
?>
