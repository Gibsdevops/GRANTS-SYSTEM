<?php
$sacco_id = $_SESSION['primary_sacco_id'];
require ('pages/pdf_files/pdf_header.php');
if (isset($_GET["download"]) && $_GET["download"] == $crypt->encode('cost_of_sales') && ($_GET["array_sent"] != "" || $_GET["$array_sent_single"] != "")) {
    $pdf = new PDF();
    $pdf->AliasNbPages();

    $array_sent = unserialize($crypt->decode($_GET["array_sent"]));
    $yearsQuery = $array_sent[0];

    if (count($array_sent) > 0) {
        $globalPurchasesQuery = $array_sent[1];
        $stockQuery = $array_sent[2];
        //$terms_array = array($term);
        //$globalStockTakingQuery = "SELECT * FROM stock_taking WHERE Year='$year' GROUP BY Year ORDER BY Year DESC";
        //$globalPurchasesQuery = "SELECT DISTINCT(substr(Date_Time,1,4)) AS Year FROM purchases WHERE substr(Date_Time,1,4)='$years_list->Year' ORDER BY Year DESC";
        //$yearsQuery = (DB::getInstance()->countElements($globalPurchasesQuery) > DB::getInstance()->countElements($globalStockTakingQuery)) ? $globalPurchasesQuery : $globalStockTakingQuery;
    }
//    $array_sent_single = unserialize($crypt->decode($_GET["$array_sent_single"]));
//    //for single 
//    $stocking_id = $array_sent_single[1];
//    $yearSent = $array_sent_single[0];
//    $globalPurchasesQuery = $array_sent_single[3];
//    $stockQuery = $array_sent_single[4];
//
//    if ($stocking_id != "") {
//        $stockQuery = "SELECT * FROM stock_taking where Stocking_Id='$stocking_id' order by Stocking_Id desc";
//    } else {
//        $stockTakingQuery = "SELECT * FROM stock_taking WHERE Year='$years_list->Year' AND Term='$terms_array[$i]'";
//    }

    $pdf->AddPage("L");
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


    $pdf->SetFont("Arial", "B", 6);
    $pdf->Cell(10, 8, "YEAR", 1, 0, "L");
    $pdf->Cell(20, 8, "", 1, 0, "L");
    $pdf->Cell(55, 4, "OPENING STOCK", 1, 0, "L");
    $pdf->Cell(15, 8, "DATE", 1, 0, "L");
    $pdf->Cell(28, 8, "", 1, 0, "L");
    $pdf->Cell(55, 4, "ALL PURCHASES", 1, 0, "L");
    $pdf->Cell(55, 4, "CLOSING STOCK", 1, 0, "L");
    $pdf->Cell(15, 8, "DATE", 1, 0, "L");
    $pdf->Cell(28, 8, "", 1, 1, "L");

    $pdf->Cell(30, 0, "", 1, 0, "L");
    $pdf->Cell(35, -4, "Item", 1, 0, "L");
    $pdf->Cell(20, -4, "Amount", 1, 0, "L");
    $pdf->Cell(43, -4, "", 0, 0, "L");
    $pdf->Cell(35, -4, "Item", 1, 0, "L");
    $pdf->Cell(20, -4, "Amount", 1, 0, "L");
    $pdf->Cell(35, -4, "Item", 1, 0, "L");
    $pdf->Cell(20, -4, "Amount", 1, 0, "L");
    $pdf->Cell(43, 0, "", 0, 1, "L");

    $pdf->SetFont("Arial", "", 6);
    $stockList = DB::getInstance()->query($stockQuery);
    $totalpurchases = 0;
    $totalqty = 0;
    $i = 0;
    foreach ($stockList->results() as $stock_list) {
        $purchasesQuery = "SELECT DISTINCT(Item_Id) AS Item_Id , Sacco_Id FROM purchases WHERE Sacco_Id='$sacco_id' AND  substr(Date_Time,1,4)='$stock_list->Year'";
        $opening_ids = unserialize($stock_list->Opening_Ids);
        $closing_ids = unserialize($stock_list->Closing_Ids);
        $opening_amount = unserialize($stock_list->Opening_Amounts);
        $closing_amount = unserialize($stock_list->Closing_Amounts);

        $stockTakingQuery = "SELECT * FROM stock_taking WHERE Year='$stock_list->Year' AND Sacco_Id='$sacco_id'";
        $countPurchases = DB::getInstance()->countElements($purchasesQuery);
        $maximumHeight = (count($opening_ids) > count($closing_ids)) ? count($opening_ids) : count($closing_ids);
        $maximumHeight = ($maximumHeight > $countPurchases) ? $maximumHeight : $countPurchases;

        $pdf->Cell(10, 4 * $maximumHeight, "$stock_list->Year", 1, 0, "L");
        $pdf->Cell(20, 4 * $maximumHeight, "", 1, 0, "L");
        $pdf->Cell(55, 4 * $maximumHeight, "", 1, 0, "L");
        $pdf->Cell(15, 4 * $maximumHeight, (substr($stock_list->Opening_time, 0, 10) != "") ? english_date(substr($stock_list->Opening_time, 0, 10)) : "substr($stock_list->Opening_time, 0, 10)", 1, 0, "L");
        $pdf->Cell(28, 4 * $maximumHeight, ($stock_list->Opened_By)?DB::getInstance()->getName("account",$stock_list->Opened_By,"User_Name","User_Id"):'', 1, 0, "L");
        $pdf->Cell(55, 4 * $maximumHeight, "", 1, 0, "L");
        $pdf->Cell(55, 4 * $maximumHeight, "", 1, 0, "L");
        $pdf->Cell(15, 4 * $maximumHeight, ($stock_list->Closing_Time != "") ? english_date($stock_list->Closing_Time) : "$stock_list->Closing_Time", 1, 0, "L");
        $pdf->Cell(28, 4 * $maximumHeight, ($stock_list->Closed_By)?DB::getInstance()->getName("account",$stock_list->Closed_By,"User_Name","User_Id"):'', 1, 1, "L");
        //Available items
        if (!empty($opening_ids)) {
            $pdf->Cell(30, 4 * $maximumHeight, "", 0, 0, "C");
            for ($id = 0; $id < count($opening_ids); $id++) {
                $pdf->Cell(35, -4, "" . DB::getInstance()->getName("source_items", $opening_ids[$id], "Item_Name", "Item_Id") . "", 1, 0, "L");
                $pdf->Cell(20, -4, "$opening_amount[$id]", 1, 1, "L");
                $pdf->Cell(30, 0, " ", 0, 0, "C");
            }
            $pdf->Cell(0, 4 * count($opening_ids), "  ", 0, 1, "C");
        }
        //Purchases
        $purchasesList = DB::getInstance()->querySample($purchasesQuery);
        if (DB::getInstance()->checkRows($purchasesQuery)) {
            $pdf->Cell(128, 0, " ", 0, 0, "C");
            foreach ($purchasesList AS $purchases) {
                $purchases_got = DB::getInstance()->calculateSum("SELECT (Qty*Price) AS Total_Price , Sacco_Id FROM purchases WHERE Sacco_Id='$sacco_id' AND Item_Id='$purchases->Item_Id' AND substr(Date_Time,1,4)='$stock_list->Year' ", "Total_Price");
                $pdf->Cell(35, -4, "" . DB::getInstance()->getName("source_items", $purchases->Item_Id, "Item_Name", "Item_Id") . "", 1, 0, "L");
                $pdf->Cell(20, -4, "$purchases_got", 1, 1, "L");
                $pdf->Cell(128, 0, " ", 0, 0, "C");
            }
            $pdf->Cell(0, 4 * $countPurchases, " ", 0, 1, "C");
        }
//            //Taken items (Closing stock)
        if (!empty($closing_ids)) {
            $pdf->Cell(183, 0, " ", 0, 0, "C");
            for ($x = 0; $x < count($closing_ids); $x++) {
                $pdf->Cell(35, -4, "" . DB::getInstance()->getName("source_items", $closing_ids[$x], "Item_Name", "Item_Id") . "", 1, 0, "L");
                $pdf->Cell(20, -4, "$closing_amount[$x]", 1, 1, "L");
                $pdf->Cell(183, 0, " ", 0, 0, "C");
            }
            $pdf->Cell(0, 4 * count($closing_ids), " ", 0, 1, "C");
        }

        $i++;
    }
    $pdf->AutoPrint();
    $pdf->Output();
}
?>
