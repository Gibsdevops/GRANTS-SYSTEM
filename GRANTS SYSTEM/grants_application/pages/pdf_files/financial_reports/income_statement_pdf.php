<?php

require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && $_GET["type"] == $crypt->encode('download') && Input::get("data_sent") != "") {
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $array_sent = unserialize($crypt->decode(Input::get("data_sent")));
    $incomeQuery = $array_sent[0];
    $totalSales = 0;
    $return_inwards = 0;
    $totalSales += $fees_paid = $array_sent[1];
    $bad_debts = $array_sent[2];
    $purchasesAmount = $array_sent[3];
    $operatingExpensesQuery = $array_sent[4];
    $openingStock = $array_sent[5];
    $closingStock = $array_sent[6];
    $return_outwards = $array_sent[7];
    $cost_of_sales = $array_sent[8];
    $gross_profit = $array_sent[9];
    $wages_and_salaries = $array_sent[10];
    $headingTitle = $array_sent[11];
   // $depreciationQuery = $array_sent[12];

    $pdf->AddPage();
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
    $pdf->Cell(180, 5, $headingTitle, 0, 1, "C");
    $pdf->SetFont("Arial", "B", 8);

    $pdf->Cell(90, 5, "Particular (Details/ Items)", 1, 0, "L");
    $pdf->Cell(35, 5, "Amount", 1, 0, "L");
    $pdf->Cell(35, 5, "Amount", 1, 0, "L");
    $pdf->Cell(35, 5, "Amount", 1, 1, "L");
    //9

    $pdf->Cell(90, 5, "Total acculated interest", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($totalSales), 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $pdf->Cell(90, 5, "Less return inwards", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($return_inwards), 1, 0, "L");
    $pdf->Cell(35, 5, ($totalSales - $return_inwards < 0) ? "(" . number_format(abs($totalSales - $return_inwards)) . ")" : number_format($totalSales - $return_inwards), 1, 1, "L");

    $pdf->Cell(90, 5, "Purchases & Stock", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $pdf->Cell(90, 5, "Opening stock", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($openingStock), 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $pdf->Cell(90, 5, "Purchases", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($purchasesAmount), 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $pdf->Cell(90, 5, "Less return outwards", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($return_outwards), 1, 0, "L");
    $pdf->Cell(35, 5, number_format($cost_of_sales - $return_outwards), 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $pdf->Cell(90, 5, "Less closing stock", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($closingStock), 1, 0, "L");
    $pdf->Cell(35, 5, ($cost_of_sales - ($return_inwards + $closingStock) < 0) ? "(" . number_format(abs($cost_of_sales - ($return_inwards + $closingStock))) . ")" : number_format($cost_of_sales - ($return_inwards + $closingStock)), 1, 1, "L");

    $pdf->Cell(90, 5, "Gross profit", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, ($gross_profit < 0) ? "(" . number_format(abs($gross_profit)) . ")" : number_format($gross_profit), 1, 1, "L");

    $pdf->Cell(90, 5, "Add other incomes", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $totalIncomes = 0;
    $incomeList = DB::getInstance()->querySample($incomeQuery);
    $x = 0;
    foreach ($incomeList as $income_list) {
        $totalIncomes += $incomeAmount = $income_list->Income_Amount;
        $pdf->Cell(90, 5, "$income_list->Item_Name", 1, 0, "L");
        $pdf->Cell(35, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, number_format($income_list->Income_Amount), 1, 0, "L");
        $pdf->Cell(35, 5, ($x == count($incomeList)) ? number_format($totalIncomes) : "", 1, 1, "L");
        $x++;
    }

    $pdf->Cell(90, 5, "Gross income", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, ($gross_profit + $totalIncomes < 0) ? "(" . number_format(abs($gross_profit + $totalIncomes)) . ")" : number_format($gross_profit + $totalIncomes), 1, 1, "L");

    $pdf->Cell(90, 5, "Less Operating Expenses", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $pdf->Cell(90, 5, "Bad debts", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($bad_debts), 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");

    $operatingExpensesList = DB::getInstance()->querySample($operatingExpensesQuery);
    foreach ($operatingExpensesList as $expenses_list) {
        $totalOperatingExpenses += $expenses_list->Expense_Amount;
        $pdf->Cell(90, 5, $expenses_list->Item_Name, 1, 0, "L");
        $pdf->Cell(35, 5, number_format($expenses_list->Expense_Amount), 1, 0, "L");
        $pdf->Cell(35, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, "", 1, 1, "L");
    }

    $pdf->Cell(90, 5, "Wages and salries", 1, 0, "L");
    $pdf->Cell(35, 5, number_format($wages_and_salaries), 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 0, "L");
    $pdf->Cell(35, 5, "", 1, 1, "L");
   // $totalDepreciation = 0;
   // $pdf->Cell(90, 5, "Depreciation", 1, 0, "L");
   // $pdf->Cell(35, 5, "", 1, 0, "L");
   // $pdf->Cell(35, 5, "", 1, 0, "L");
   // $pdf->Cell(35, 5, "", 1, 1, "L");
   // $depreciationList = DB::getInstance()->querySample($depreciationQuery);
   // $x = 0;
    //foreach ($depreciationList AS $deplist) {
    //    $x++;
    //    $expiry_date = ($deplist->Is_Removed == 1) ? $deplist->Removed_On : $date_today;
    //    $yearsEllapsed = calculateDateDifference($deplist->Time_Entered, $expiry_date, "years");
    //    $depreciation = ($deplist->Depreciation_Rate * $deplist->Amount * $yearsEllapsed) / 100;
    //    $depreciation_display = ($depreciation > $deplist->Amount) ? "Depreciation Exceeded " . $deplist->Amount : "(" . ($deplist->Depreciation_Rate . "/100)" . "x" . $deplist->Amount) . "x" . $yearsEllapsed . "=" . $depreciation;
    //    $totalDepreciation += $depreciation = ($depreciation > $deplist->Amount) ? $deplist->Amount : $depreciation;
        
    //    $pdf->SetFont("Arial", "", 6);
    //    $pdf->Cell(90, 5, $deplist->Item_Name . "(" . substr($deplist->Time_Entered,0,10) . "  " . $deplist->Term . ")", 1, 0, "L");
    //    $pdf->Cell(35, 5, "$depreciation_display", 1, 0, "L");
    //    $pdf->SetFont("Arial", "B", 8);
    //    $pdf->Cell(35, 5, number_format($depreciation), 1, 0, "L");
    //    $pdf->Cell(35, 5, ($x == count($depreciationList)) ? number_format($totalDepreciation) : "", 1, 1, "L");
    //}

        $totalOperatingExpenses += $bad_debts + $wages_and_salaries + $totalDepreciation;
        $pdf->Cell(90, 5, "Total expenses", 1, 0, "L");
        $pdf->Cell(35, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, number_format($totalOperatingExpenses), 1, 1, "L");

        $pdf->Cell(90, 5, "Net profit", 1, 0, "L");
        $pdf->Cell(35, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, "", 1, 0, "L");
        $pdf->Cell(35, 5, ($gross_profit + $totalIncomes - $totalOperatingExpenses < 0) ? "(" . number_format(abs($gross_profit + $totalIncomes - $totalOperatingExpenses)) . ")" : number_format($gross_profit + $totalIncomes - $totalOperatingExpenses), 1, 1, "L");

        $pdf->AutoPrint();
        $pdf->Output();
        //$pdf->output('D', 'Income statement ' . date("Y-m-d Hms") . '.pdf');
    }
?>
