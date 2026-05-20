<?php
require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && ($_GET["type"] == $crypt->encode('download_loan_payment_receipt'))) {
    $array_sent = unserialize($crypt->decode($_GET["data_sent"]));
	$amount_paid_array   = $array_sent[0];
	$debt_array          = $array_sent[1];
	$paid_by_array       = $array_sent[2];
	$reciept_number    = $array_sent[3];
	$date_taken          = $array_sent[4];
	//$return_date         = $array_sent[5];
	$received_by         = $array_sent[6];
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
    $pdf->Cell(70, 5, "Reciept No. $reciept_number ", 0, 0, "L");
    $pdf->Cell(50, 5, "LOAN PAYMENT RECEIPT", 1, 0, "C");
    $pdf->Cell(70, 5, "Date: " . english_date($date_today), 0, 1, "C");
    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "\nReceived with thanks from ");
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Write(5, "  $paid_by_array ");
   
    $pdf->SetFont("Arial", "", 10);
	$pdf->Write(5, "paid the sum of   ");
	
    $pdf->SetFont("Arial", "B", 10);
	$pdf->Write(5, ugandan_shillings($amount_paid_array));
    $pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "  for payment of  ");
	
	$pdf->SetFont("Arial", "B", 10);
	$pdf->Write(5, " a loan ");
	
	$pdf->SetFont("Arial", "", 10);
    $pdf->Write(5, "taken on  ");
	
	$pdf->SetFont("Arial", "B", 10);
	$pdf->Write(5, "  $date_taken .");
	
	$pdf->Write(5, "\n\n");
	
	$pdf->SetFont("Arial", "", 10);
	$pdf->Write(5, "Amount (paid) in words: ");
	
	$pdf->SetFont("Arial", "B", 10);
	$pdf->Write(5, " " . NumberToWord::getInstance()->toText($amount_paid_array) . " shillings only ");
	
	$pdf->SetFont("Arial", "", 10);
	$pdf->Write(5, "\n\nLoan balance: ");
	$pdf->SetFont("Arial", "B", 10);
	$pdf->Write(5, ugandan_shillings($debt_array).". ");
	
	$pdf->Write(5, "\n\n\n");
	$pdf->SetFont("Arial", "", 10);
	$pdf->Write(5, "Received by ");
	$pdf->SetFont("Arial", "B", 10);
	$pdf->Write(5, $_SESSION['primary_fname'] . " " . $_SESSION['primary_lname']);
    $pdf->Write(5, "     Sign:...............................        Stamp: .............................");
    $pdf->AutoPrint();
    $pdf->Output();
    $pdf->AutoPrint();
    $pdf->Output();
    //$pdf->output('D', 'PAYMENT VOUCHER ' . date("YmdHis") . '.pdf');
}
?>
