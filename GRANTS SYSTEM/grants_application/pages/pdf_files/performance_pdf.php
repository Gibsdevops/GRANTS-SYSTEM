<?php

if (Input::exists() && Input::get('print_form') != "") {
    $class = $_GET['class'];
    $stream = $_GET['stream'];
    $term = $_GET['term'];
    $year = $_GET['year'];
    $set_id = $_GET['set_id'];
    $set_name = $_GET['set_name'];
    $set_passmark = $_GET['set_passmark'];
    if ($set_id == "combined") {
        $student_query_added = "SELECT * FROM student_total WHERE";
    } else {
        $student_query_added = "SELECT SUM(Marks) AS Totals,Pupil_Id FROM marks WHERE Marks_Type='$set_id' AND Subject_Status=1 AND Status=1 AND";
    }
    $class_name = DB::getInstance()->getName('class', $class, 'Class_Name', 'Class_Id');
    $stream_name = DB::getInstance()->getName('stream', $stream, 'Stream_Name', 'Stream_Id');
    $total_subjects = DB::getInstance()->getName("class", $class, "Subjects_Done", "Class_Id");
    $total_subjects_array = unserialize(DB::getInstance()->displayTableColumnValue("SELECT Subjects_Done FROM class WHERE Class_Id='$class'", 'Subjects_Done'));
    $generalTotalSubjects = count($total_subjects_array);
    require("pdf/fpdf.php");
    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->SetTextColor(0, 0, 200);
    try {
        $pdf->Image("logo/{$SCHOOL_LOGO}", 10, 9, 15, 15);
    } catch (Exception $ex) {
        
    }

    $pdf->SetFont("Arial", "B", 18);
    $pdf->Cell(0, 10, "{$SCHOOL_NAME}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 15);
    $pdf->Cell(0, 5, "'{$SCHOOL_MOTTO}'", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(0, 5, "{$SCHOOL_ADDRESS}", 0, 1, "C");
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(0, 5, "{$SCHOOL_SITE}", 0, 1, "C");
    $pdf->Cell(0, 5, "{$SCHOOL_PHONE}", 0, 1, "C");
    $pdf->Cell(0, 5, "", 0, 1, "C");

    $pdf->SetFont("Arial", "U", 18);
    $pdf->Cell(0, 10, "$set_name MARKSHEET FOR $class_name $stream_name $term $year", 0, 1, "C");
    $pdf->SetFont("Arial", "U", 9);
    $pdf->SetTextColor(0, 255, 0);
    $pdf->Cell(0, 3, "BEST FOUR PUPILS IN $class_name .$stream_name", 0, 1, "C");
    $pdf->SetTextColor(0, 0, 200);
    $pdf->SetFont("Arial", "B", 8);

    $pdf->Cell(10, 10, "No:", 1, 0, "C");
    $pdf->Cell(35, 10, "REGNO:", 1, 0, "C");
    $pdf->Cell(80, 10, "NAME:", 1, 0, "C");

    $pdf->Cell(23, 10, "TOTAL", 1, 0, "C");
    $pdf->Cell(23, 10, "AVERAGE", 1, 1, "C");

    $pdf->SetTextColor(0, 0, 0);
    $student_queryfirst = $student_query_added . " Class_Id='$class' AND Stream_Id='$stream' AND Year='$year' AND Term='$term' ORDER BY Totals DESC LIMIT 4";
    $student_list = DB::getInstance()->query($student_queryfirst);
    $number = 1;
    foreach ($student_list->results() as $pupils) {
        $student_totals = $pupils->Totals;
        $student_totals = number_format((($student_totals / $set_passmark) * 100), 2);
        $reg_no = DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Regno', 'Pupil_Id');
        $std_names = DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Fname', 'Pupil_Id') . ' ' . DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Lname', 'Pupil_Id');
        $pdf->Cell(10, 10, "$number", 1, 0, "L");
        $pdf->Cell(35, 10, "$reg_no", 1, 0, "L");
        $pdf->Cell(80, 10, "$std_names", 1, 0, "L");
        $pdf->Cell(23, 10, "" . $student_totals . "", 1, 0, "C");
        $average = round($student_totals / $generalTotalSubjects, 2);
        $pdf->Cell(23, 10, "$average", 1, 1, "C");
        $number++;
    }

    $pdf->Cell(0, 4, "", 0, 1, "C");
    $pdf->SetTextColor(235, 0, 0);
    $pdf->Cell(0, 10, "LAST FOUR PUPILS IN $class_name .$stream_name", 0, 1, "C");
    $pdf->SetTextColor(0, 0, 200);
    $pdf->SetFont("Arial", "B", 9);
//table
    $pdf->SetFont("Arial", "B", 8);

    $pdf->Cell(10, 10, "No:", 1, 0, "C");
    $pdf->Cell(35, 10, "REGNO:", 1, 0, "C");
    $pdf->Cell(80, 10, "NAME:", 1, 0, "C");

    $pdf->Cell(23, 10, "TOTAL", 1, 0, "C");
    $pdf->Cell(23, 10, "AVERAGE", 1, 1, "C");

    $pdf->SetTextColor(0, 0, 0);
    $student_queryfirst = $student_query_added . " Class_Id='$class' AND Stream_Id='$stream' AND Year='$year' AND Term='$term' ORDER BY Totals ASC LIMIT 4";
    $student_list = DB::getInstance()->query($student_queryfirst);
    $number = 1;
    foreach ($student_list->results() as $pupils) {
        $student_totals = $pupils->Totals;
        $student_totals = number_format((($student_totals / $set_passmark) * 100), 2);
        $reg_no = DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Regno', 'Pupil_Id');
        $std_names = DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Fname', 'Pupil_Id') . ' ' . DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Lname', 'Pupil_Id');
        $pdf->Cell(10, 10, "$number", 1, 0, "L");
        $pdf->Cell(35, 10, "$reg_no", 1, 0, "L");
        $pdf->Cell(80, 10, "$std_names", 1, 0, "L");
        $pdf->Cell(23, 10, "" . round($student_totals, 1) . "", 1, 0, "C");
        $average = round($student_totals / $generalTotalSubjects, 2);
        $pdf->Cell(23, 10, "$average", 1, 1, "C");
        $number++;
    }

    $pdf->AddPage();
//    $pdf->Cell(0, 4, "", 0, 1, "C");
    $pdf->SetTextColor(0, 0, 235);
    $pdf->Cell(0, 10, "ALL PUPILS IN $class_name .$stream_name", 0, 1, "C");
    $pdf->SetTextColor(0, 0, 200);
    $pdf->SetFont("Arial", "B", 8);

    $pdf->Cell(10, 10, "No:", 1, 0, "C");
    $pdf->Cell(35, 10, "REGNO:", 1, 0, "C");
    $pdf->Cell(80, 10, "NAME:", 1, 0, "C");

    $pdf->Cell(23, 10, "TOTAL", 1, 0, "C");
    $pdf->Cell(23, 10, "AVERAGE", 1, 1, "C");

    $pdf->SetTextColor(0, 0, 0);
    $student_query_added . " Class_Id='$class' AND Stream_Id='$stream' AND Year='$year' AND Term='$term' ORDER BY Totals DESC";
    $student_list = DB::getInstance()->query($student_queryfirst);
    $number = 1;
    foreach ($student_list->results() as $pupils) {
        $student_totals = $pupils->Totals;
        $student_totals = number_format((($student_totals / $set_passmark) * 100), 2);
        $reg_no = DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Regno', 'Pupil_Id');
        $std_names = DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Fname', 'Pupil_Id') . ' ' . DB::getInstance()->getName('pupil', $pupils->Pupil_Id, 'Lname', 'Pupil_Id');
        $pdf->Cell(10, 10, "$number", 1, 0, "L");
        $pdf->Cell(35, 10, "$reg_no", 1, 0, "L");
        $pdf->Cell(80, 10, "$std_names", 1, 0, "L");
        $pdf->Cell(23, 10, "" . round($student_totals, 1) . "", 1, 0, "C");
        $average = round($student_totals / $generalTotalSubjects, 2);
        $pdf->Cell(23, 10, "$average", 1, 1, "C");
        $number++;
    }




    $pdf->output('D', '' . $class_name . ' ' . $stream_name . ' ' . $term . ' ' . $year . ' class performance.pdf');
}
?>