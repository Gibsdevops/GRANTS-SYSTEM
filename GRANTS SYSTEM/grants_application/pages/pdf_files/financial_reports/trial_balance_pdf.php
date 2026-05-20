<?php

require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && $_GET["type"] == $crypt->encode('download_trial_balance')) {
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $headingTitle = $crypt->decode($_GET["headingTitle"]);
    
    $incomeQuery = $crypt->decode($_GET["incomequery"]);
    $interestQuery = $crypt->decode($_GET["interestquery"]);
    $purchasesQuery = $crypt->decode($_GET["purchasesquery"]);
    $expensesQuery = $crypt->decode($_GET["expensesquery"]);

    $pdf->AddPage();
    $pdf->SetTextColor(0, 0, 0);
    try {
        $pdf->Image("logo/{$SACCO_LOGO}", 15, 10, 15, 15);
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
    $pdf->Cell(180, 5, $headingTitle, 0, 1, "C");
    $pdf->SetFont("Arial", "B", 9);
    
    ////headers


    if (DB::getInstance()->checkRows($incomeQuery) || DB::getInstance()->checkRows($interestQuery) || DB::getInstance()->checkRows($purchasesQuery) || DB::getInstance()->checkRows($expensesQuery)) {
        
        $pdf->Cell(15, 7, "No", 1, 0, "C");
        $pdf->Cell(85, 7, "Particular (Details/ Items)", 1, 0, "C");
        $pdf->Cell(40, 7, "Dr (UGx)", 1, 0, "C");
        $pdf->Cell(40, 7, "Cr (UGx)", 1, 1, "C");
        $no = 1;
        $total_credit_amount = 0;
        $total_debit_amount = 0;
        $purchasesList = DB::getInstance()->querySample($purchasesQuery);
        foreach ($purchasesList as $purchases_list) {
            $total_debit_amount += $purchases_list->Price;
            
            $pdf->Cell(15, 6, $no, 1, 0, "C");
            $pdf->Cell(85, 6, $purchases_list->Item_Name, 1, 0, "L");
            $pdf->Cell(40, 6, number_format($purchases_list->Price), 1, 0, "R");
            $pdf->Cell(40, 6, "", 1, 1, "R");
            $no++;
        }
        $total_credit_amount += $interest_paid = DB::getInstance()->calculateSum($interestQuery, "Total_Interest");
        
        $pdf->Cell(15, 6, $no++, 1, 0, "C");
        $pdf->Cell(85, 6, "LOAN INTEREST", 1, 0, "L");
        $pdf->Cell(40, 6, "", 1, 0, "R");
        $pdf->Cell(40, 6, number_format($interest_paid), 1, 1, "R");

        $incomeList = DB::getInstance()->querySample($incomeQuery);
        foreach ($incomeList as $income_list) {
            $total_credit_amount += $income_list->Income_Amount;
            $pdf->Cell(15, 6, $no++, 1, 0, "C");
            $pdf->Cell(85, 6, $income_list->Item_Name, 1, 0, "L");
            $pdf->Cell(40, 6, "", 1, 0, "R");
            $pdf->Cell(40, 6, number_format($income_list->Income_Amount), 1, 1, "R");
        }
        $expensesList = DB::getInstance()->querySample($expensesQuery);
        foreach ($expensesList as $expenses_list) {
            $total_debit_amount += $expenses_list->Expense_Amount;
            $pdf->Cell(15, 6, $no, 1, 0, "C");
            $pdf->Cell(85, 6, $expenses_list->Item_Name, 1, 0, "L");
            $pdf->Cell(40, 6, number_format($expenses_list->Expense_Amount), 1, 0, "R");
            $pdf->Cell(40, 6, "", 1, 1, "R");

            $no++;
        }
        
        $pdf->Cell(15, 6, "", 1, 0, "C");
        $pdf->Cell(85, 6, "TOTAL", 1, 0, "C");
        $pdf->Cell(40, 6, number_format($total_debit_amount), 1, 0, "R");
        $pdf->Cell(40, 6, number_format($total_credit_amount), 1, 1, "R");
    }
    $pdf->AutoPrint();
    $pdf->Output();
    //$pdf->output('D', 'Income statement ' . date("Y-m-d Hms") . '.pdf');
}
?>
