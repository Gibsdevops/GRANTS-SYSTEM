<?php
$sacco_id = $_SESSION['primary_sacco_id'];
require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["type"]) && $_GET["type"] == $crypt->encode('download') && Input::get("data_sent") != "") {

    $pdf = new PDF();
    $pdf->AliasNbPages();

    $array_sent = unserialize($crypt->decode(Input::get("data_sent")));
    $totalSales = 0;
    $totalIncomes = $array_sent[0];
    $fees_paid = $array_sent[1];
    $openingStock = $array_sent[2];
    $closingStock = $array_sent[3];
    $purchasesAmount = $array_sent[4];
    $return_inwards = $array_sent[5];
    $return_outwards = $array_sent[6];
    $cost_of_sales = $array_sent[7];
    $gross_profit = $array_sent[8];
    $bad_debts = $array_sent[9];
    $wages_and_salaries = $array_sent[10];
    $totalOperatingExpenses = $array_sent[11];
    $fixedAssetsQuery = $array_sent[12];
    $currentAssetsQuery = $array_sent[13];
    $nonCurrentLiabilityQuery = $array_sent[14];
    $currentLiabilityQuery = $array_sent[15];
    $expensesQuery = $array_sent[16];
    $headingTitle = $array_sent[17];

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
    $pdf->Cell(80, 5, "PARTICULARS", 1, 0, "L");
    $pdf->Cell(38, 5, "COST", 1, 0, "L");
    $pdf->Cell(38, 5, "Accumulated depreciation", 1, 0, "L");
    $pdf->Cell(38, 5, "Net Book Value (NBV)", 1, 1, "L");

    $totalDepreciation = 0;
    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(80, 5, "Fixed Assets", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");
    $totalFixedAssets = 0;
    $assetsList = DB::getInstance()->querySample($fixedAssetsQuery);
    foreach ($assetsList AS $assets) {
        $totalFixedAssets += $assets->Amount;
        $itemDepreciation = 0;
        $depreciationQuery = "SELECT * FROM asset_and_liability,source_items WHERE asset_and_liability.Sacco_Id ='$sacco_id' AND source_items.Sacco_Id='$sacco_id' AND source_items.Item_Id=asset_and_liability.Item_Id AND asset_and_liability.Depreciation_Rate!='' AND asset_and_liability.Item_Id='$assets->Item_Id'";
        $depreciationList = DB::getInstance()->querySample($depreciationQuery);
        foreach ($depreciationList AS $deplist) {
            $expiry_date = ($deplist->Is_Removed == 1) ? $deplist->Removed_On : $date_today;
            $yearsEllapsed = calculateDateDifference($deplist->Time_Entered, $expiry_date, "years");
            $depreciation = ($deplist->Depreciation_Rate * $deplist->Amount * $yearsEllapsed) / 100;
            $itemDepreciation += $depreciation = ($depreciation > $deplist->Amount) ? $deplist->Amount : $depreciation;
        }
        $totalDepreciation += $itemDepreciation;
        $pdf->SetFont("Arial", "", 8);
        $pdf->Cell(80, 5, $assets->Item_Name, 1, 0, "L");
        $pdf->Cell(38, 5, number_format($assets->Amount), 1, 0, "L");
        $pdf->Cell(38, 5, number_format($itemDepreciation), 1, 0, "L");
        $pdf->Cell(38, 5, number_format($assets->Amount-$itemDepreciation), 1, 1, "L");
    }
    $totalOperatingExpenses += $bad_debts + $wages_and_salaries + $totalDepreciation;

    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(80, 5, "Total Fixed Assets", 1, 0, "L");
    $pdf->Cell(38, 5, number_format($totalFixedAssets), 1, 0, "L");
    $pdf->Cell(38, 5, number_format($totalDepreciation), 1, 0, "L");
    $pdf->Cell(38, 5, number_format($totalFixedAssets-$totalDepreciation), 1, 1, "L");

    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(80, 5, "Current Assets", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");
    $totalCurrentAssets = 0;
    $assetsList = DB::getInstance()->querySample($currentAssetsQuery);
    foreach ($assetsList AS $assets) {
        $totalCurrentAssets += $assets->Amount;
        $pdf->SetFont("Arial", "", 8);
        $pdf->Cell(80, 5, $assets->Item_Name, 1, 0, "L");
        $pdf->Cell(38, 5, number_format($assets->Amount), 1, 0, "L");
        $pdf->Cell(38, 5, "", 1, 0, "L");
        $pdf->Cell(38, 5, "", 1, 1, "L");
    }
    $totalCurrentAssets += $closingStock;
    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(80, 5, "Closing stock", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, number_format($closingStock), 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");
    $pdf->Cell(80, 5, "Total Current Assets", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, number_format($totalCurrentAssets), 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");
    $pdf->Cell(80, 5, "Total Assets", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, number_format($totalCurrentAssets + $totalFixedAssets), 1, 1, "L");

    $pdf->Cell(80, 5, "Liabilities", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");
    $pdf->Cell(80, 5, "Long term liability", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");

    $pdf->SetFont("Arial", "", 8);
    $totalLiabilities = 0;
    $liabilityList = DB::getInstance()->querySample($nonCurrentLiabilityQuery);
    foreach ($liabilityList AS $data_list) {
        $totalLiabilities += $data_list->Amount;
        $pdf->Cell(80, 5, "$data_list->Item_Name", 1, 0, "L");
        $pdf->Cell(38, 5, "", 1, 0, "L");
        $pdf->Cell(38, 5, number_format($data_list->Amount), 1, 0, "L");
        $pdf->Cell(38, 5, "", 1, 1, "L");
    }
    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(80, 5, "Current liability", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");

    $pdf->SetFont("Arial", "", 8);
    $liabilityList = DB::getInstance()->querySample($currentLiabilityQuery);
    foreach ($liabilityList AS $data_list) {
        $totalLiabilities += $data_list->Amount;
        $pdf->Cell(80, 5, "$data_list->Item_Name", 1, 0, "L");
        $pdf->Cell(38, 5, "", 1, 0, "L");
        $pdf->Cell(38, 5, number_format($data_list->Amount), 1, 0, "L");
        $pdf->Cell(38, 5, "", 1, 1, "L");
    }
    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(80, 5, "Equity", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");

    $pdf->SetFont("Arial", "", 8);
    $pdf->Cell(80, 5, "Net profit", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, ($gross_profit + $totalIncomes - $totalOperatingExpenses < 0) ? "(" . number_format(abs($gross_profit + $totalIncomes - $totalOperatingExpenses)) . ")" : number_format($gross_profit + $totalIncomes - $totalOperatingExpenses), 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 1, "L");

    $pdf->SetFont("Arial", "B", 8);
    $pdf->Cell(80, 5, "Total Liability", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, "", 1, 0, "L");
    $pdf->Cell(38, 5, number_format($totalLiabilities), 1, 1, "L");

    $pdf->AutoPrint();
    $pdf->Output();
    //$pdf->output('D', $headingTitle . '.pdf');
}
?>
