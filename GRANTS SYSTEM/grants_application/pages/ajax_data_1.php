<?php
if (isset($_POST["returnStaffExpectedSalary"]) && $_POST['staff_id'] != "") 
    {
    $staff_id = Input::get("staff_id");
    $station_id = Input::get("station_id");
    $payment_date = Input::get("payment_date");
    $payment_type = Input::get("payment_type");   
    $salary_structure = DB::getInstance()->calculateSum("SELECT Structure_Amount from salary_structure where Staff_Id='$staff_id'","Structure_Amount");
    $total_salaries_paid = DB::getInstance()->calculateSum("SELECT Amount FROM expenses WHERE Paid_To='$staff_id'", "Amount");
//    $total_salaries_paid = DB::getInstance()->calculateSum("SELECT Amount FROM expenses WHERE Paid_To='$staff_id'", "Amount");
    //dummy expected
    $total_salary_expected = 0;
//    $start_date = DB::getInstance()->displayTableColumnValue("SELECT Date_From FROM salary_structure WHERE Staff_Id='$staff_id' ORDER BY Date_From ASC LIMIT 1", "Date_From");
//    $end_date = $payment_date;
//    $begin = new DateTime($start_date);
//    $end = new DateTime($end_date);
//    $interval = new DateInterval('P1M');
//    $daterange = new DatePeriod($begin, $interval, $end);
//    foreach ($daterange as $date) {
//        $actual_date = $date->format("Y-m-d");
//        $current_month_and_year = $date->format("Y-m");
//        $monthly_salary = DB::getInstance()->displayTableColumnValue("SELECT Amount FROM expenses WHERE Paid_To='$staff_id' ORDER BY Date_Submitted DESC LIMIT 1", "Amount");
//        $monthly_salary = ($monthly_salary != "") ? $monthly_salary : 0;
//        $total_salary_expected += $monthly_salary;
//    }
    $total_salary_expected= $salary_structure-$total_salaries_paid;
//    if ($payment_type == "Advance") {
//        $date_diff = calculateDateDifference($actual_date, $payment_date);
//        $date_diff = ($date_diff == 31) ? 30 : $date_diff;
//        $monthly_salary = DB::getInstance()->displayTableColumnValue("SELECT Amount FROM expenses WHERE Staff_Id='$staff_id' ORDER BY Expenses_Id DESC LIMIT 1", "Amount");
//        $total_salary_expected += round(($monthly_salary / 30) * $date_diff);
//    }
    $total_salaries_not_paid = $salary_structure - ($total_salaries_paid );
    $total_salaries_not_paid = ($total_salaries_not_paid > 0) ? $total_salaries_not_paid : 0;
    echo $salary_structure . '#' . $total_salaries_paid . '#' . $total_salary_expected.'#'.$total_salaries_not_paid;
//    echo "Structure: ".$salary_structure."Totalpaid: ".$total_salaries_paid.' Not'.$total_salary_expected;
} 
else 
if (Input::exists() && Input::get("submitNurseryMarks") == "submitNurseryMarks") {
    $submission_type = Input::get("submission_type");
    $marks = Input::get('marks_selected');
    $pupil_id = Input::get('pupil_id');
    $exam_set = Input::get('set_id');
    $class = Input::get('class_id');
    $stream = Input::get('stream_id');
    $term = Input::get('term');
    $year = Input::get('year');
    $subject = Input::get('subject_id');
    $dataInserted = 0;
    if ($submission_type == "insert") {
        $search_marks = "SELECT * FROM nursery_marks WHERE Pupil_Id='$pupil_id' AND Subject_Id='$subject' AND Marks_Type='$exam_set' AND Year='$year' AND Term='$term' AND Class_Id='$class' AND Stream_Id='$stream' AND Status=1";
        if (DB::getInstance()->checkRows($search_marks)) {
            $action = "Updated to " . $marks;
            $dataInserted = DB::getInstance()->query("UPDATE nursery_marks SET Marks='$marks' WHERE Pupil_Id='$pupil_id' AND Subject_Id='$subject' AND Marks_Type='$exam_set' AND Year='$year' AND Term='$term' AND Class_Id='$class' AND Stream_Id='$stream'");
        } else {
            $action = "Registered " . $marks;
            $dataInserted = DB::getInstance()->insert('nursery_marks', array(
                'Pupil_Id' => $pupil_id,
                'Subject_Id' => $subject,
                'Marks_Type' => $exam_set,
                'Year' => $year,
                'Term' => $term,
                'Class_Id' => $class,
                'Stream_Id' => $stream,
                'Marks' => $marks
            ));
        }
    } else {
        $action = "marks deleted";
        $dataInserted = DB::getInstance()->query("DELETE FROM nursery_marks WHERE Pupil_Id='$pupil_id' AND Subject_Id='$subject' AND Marks_Type='$exam_set' AND Year='$year' AND Term='$term' AND Class_Id='$class' AND Stream_Id='$stream'");
    }
    if ($dataInserted) {
        echo $action;
    } else {
        echo 'Error';
    }
}
if (Input::exists() && Input::get("displayClassSubjects") == "displayClassSubjects" && Input::get("class_id") != "") {
    $class_id = Input::get("class_id");
    $subjects_done_array = unserialize(DB::getInstance()->getName("class", $class_id, "Subjects_Done", "Class_Id"));
    for ($i = 0; $i < count($subjects_done_array); $i++) {
        if ($subjects_done_array[$i] != "") {
            $subject_name = DB::getInstance()->getName("subject", $subjects_done_array[$i], "Subject_Name", "Subject_Id");
            echo '<option value="' . $subjects_done_array[$i] . '">' . $subject_name . '</option>';
        }
    }
}
if (Input::get("DisplayMySponsorships") == "DisplayMySponsorships" && Input::get("sponsor_id") != "") {
    $sponsor_id = Input::get("sponsor_id");
    $sponsorship_type = Input::get("sponsorship_type");
    if ($sponsorship_type == "pupils") {
        $pupilsQuery = "SELECT * FROM pupil WHERE Sponsor_Id='$sponsor_id'";
        if (DB::getInstance()->checkRows($pupilsQuery)) {
            ?>
            <label>Select Pupils (<small style="color:red">Select at least one item</small>)</label>
            <select class="chosen-select" name="pupil_ids[]" style="width:100%" multiple required>
                <?php
                $pupilsList = DB::getInstance()->querySample($pupilsQuery);
                foreach ($pupilsList AS $pupils) {
                    echo '<option value="' . $pupils->Pupil_Id . '">' . $pupils->Fname . ' ' . $pupils->Lname . '</option>';
                }
            }
            ?>
        </select>
        <?php
    }
    if ($sponsorship_type == "students") {
        $studentsQuery = "SELECT * FROM student WHERE Sponsor_Id='$sponsor_id'";
        if (DB::getInstance()->checkRows($studentsQuery)) {
            ?>
            <label>Select Students (<small style="color:red">Select at least one item</small>)</label>
            <select class="chosen-select" name="student_ids[]" style="width:100%" multiple required>
                <?php
                $studentList = DB::getInstance()->querySample($studentsQuery);
                foreach ($studentList AS $students) {
                    echo '<option value="' . $students->Student_Id . '">' . $students->Fname . ' ' . $students->Lname . '</option>';
                }
            }
            ?>
        </select>
        <?php
    }
    if ($sponsorship_type == "secondary_schools") {
        $schoolsQuery = "SELECT * FROM secondary_school";
        if (DB::getInstance()->checkRows($schoolsQuery)) {
            ?>
            <label>Select Schools (<small style="color:red">Select at least one item</small>)</label>
            <select class="chosen-select" name="school_ids[]" data-placeholder="" style="width:100%" multiple required>
                <?php
                $schoolsList = DB::getInstance()->querySample($schoolsQuery);
                foreach ($schoolsList AS $schools) {
                    echo '<option value="' . $schools->School_Id . '">' . $schools->School_Name . '</option>';
                }
            }
            ?>
        </select>
        <?php
    }
    if ($sponsorship_type == "projects") {
        $projectsQuery = "SELECT * FROM project_info WHERE Project_Status=1";
        if (DB::getInstance()->checkRows($projectsQuery)) {
            ?>
            <label>Select Project(s) (<small style="color:red">Select at least one item</small>)</label>
            <select class="chosen-select" name="project_ids[]" data-placeholder="" style="width:100%" multiple required>
                <?php
                $projectsList = DB::getInstance()->querySample($projectsQuery);
                foreach ($projectsList AS $projects) {
                    echo '<option value="' . $projects->Project_Id . '">' . $projects->Project_Name . '</option>';
                }
            }
            ?>
        </select>
        <?php
    }
}
if (isset($_POST["submitStudentMarks"]) && Input::exists() && Input::get("submitStudentMarks") == "submitStudentMarks") {
    $submission_type = Input::get("submission_type");
    $marks = Input::get('marks_entered');
    $pupil_id = Input::get('pupil_id');
    $exam_set = Input::get('set_id');
    $class = Input::get('class_id');
    $stream = Input::get('stream_id');
    $term = Input::get('term');
    $year = Input::get('year');
    $subject = Input::get('subject_id');
    $dataInserted = 0;
    if ($submission_type == "insert") {
        $search_marks = "SELECT * FROM marks WHERE Pupil_Id='$pupil_id' AND Subject_Id='$subject' AND Marks_Type='$exam_set' AND Year='$year' AND Term='$term' AND Class_Id='$class' AND Stream_Id='$stream' AND Status=1";
        if (DB::getInstance()->checkRows($search_marks)) {
            $action = "Updated to " . $marks;
            $dataInserted = DB::getInstance()->query("UPDATE marks SET Marks='$marks' WHERE Pupil_Id='$pupil_id' AND Subject_Id='$subject' AND Marks_Type='$exam_set' AND Year='$year' AND Term='$term' AND Class_Id='$class' AND Stream_Id='$stream'");
        } else {
            $action = "Registered " . $marks;
            $dataInserted = DB::getInstance()->insert('marks', array(
                'Pupil_Id' => $pupil_id,
                'Subject_Id' => $subject,
                'Marks_Type' => $exam_set,
                'Year' => $year,
                'Term' => $term,
                'Class_Id' => $class,
                'Stream_Id' => $stream,
                'Marks' => $marks
            ));
        }
    } else {
        $action = "marks deleted";
        $dataInserted = DB::getInstance()->query("DELETE FROM marks WHERE Pupil_Id='$pupil_id' AND Subject_Id='$subject' AND Marks_Type='$exam_set' AND Year='$year' AND Term='$term' AND Class_Id='$class' AND Stream_Id='$stream'");
    }
    if ($dataInserted) {
        echo $action;
    } else {
        echo 'Error';
    }
}
if (isset($_POST["submitComment"]) && Input::get("comment") != "") {
    //child_id: id, child_type: type, comment: comment, sponsor_id
    $child_type = Input::get("child_type");
    $comment = Input::get("comment");
    $child_id = Input::get("child_id");
    $sponsor_id = (Input::get("sponsor_id") != "") ? Input::get("sponsor_id") : NULL;
    $pupil_id = ($child_type == "pupil") ? $child_id : NULL;
    $student_id = ($child_type == "student") ? $child_id : NULL;

    DB::getInstance()->insert("sponser_comment", array(
        'Pupil_Id' => $pupil_id,
        'Student_Id' => $student_id,
        'Sponser_Id' => $sponsor_id,
        'Comment' => $comment
    ));

    if ($sponsor_id != "") {
        $column_id = ($child_type == "pupil") ? "Pupil_Id" : "Student_Id";
        $comments = DB::getInstance()->query("SELECT * from sponser_comment where Sponser_Id='$sponsor_id' AND $column_id='$child_id' order by Date");
        foreach ($comments->results() as $comments) {
            $alignment = ($comments->User_Id == "") ? "right" : "left";
            $bg_color = ($comments->User_Id == "") ? "success" : "info";
            ?>
            <div class="content row" style="color:blue;" >
                <div class=" col-md-10 pull-<?php echo $alignment; ?>">
                    <div class="alert alert-<?php echo $bg_color; ?>" style="text-align:<?php echo $alignment; ?>">
                        <span class="badge"><?php echo english_date_time($comments->Date) ?></span>
                        <div style="text-align:justify;white-space: pre-line"><?php echo $comments->Comment ?></div>
                    </div>
                </div>
            </div>
            <?php
        }
    }
}
if (isset($_POST['view_photos']) && $_POST['child_id'] != "" && $_POST['photo_year'] != "" && $_POST['photo_term'] != "") {
    $child_id = Input::get("child_id");
    $year = Input::get("photo_year");
    $term = Input::get("photo_term");
    $class = Input::get("child_class");
    $type = Input::get("child_type");
    ?>
    <div class="row" style="font-weight: bold">
        <div class="col-md-4 table-bordered">Letter</div>
        <div class="col-md-4 table-bordered">Photos</div>
        <?php
        if ($type == "pupil" || $type == "student") {
            if ($type == "pupil") {
                $query = "select * from pupil_photos where Pupil_Id=$child_id AND Year='$year' AND Class_Id=$class AND Term='$term'";
            } else if ($type == "student") {
                ?>
                <div class="col-md-4 table-bordered">Report Card</div>
                <?php
                $query = "select * from student_upload where Student_Id=$child_id AND Year='$year' AND Class_Name='$class' AND Term='$term'";
            }
            ?>
        </div>
        <?php
        $leter = DB::getInstance()->displayTableColumnValue($query, "Letter");
        $images = unserialize(DB::getInstance()->displayTableColumnValue($query, "Photo_Name"));
        $color = ($leter == '') ? 'red' : 'green';
        $bootstrap_class = ($leter == '') ? '' : 'fa fa-download';
        ?>
        <div class="row" style="color:<?php echo $color; ?>">
            <div class="col-md-4 table-bordered">&nbsp;<a href="letter/<?php echo $leter ?>" target="_blank" class="<?php $bootstrap_class ?>"><?php echo $leter ?></a></div>
            <div class="col-md-4 table-bordered">&nbsp;
                <?php
                for ($i = 0; $i < sizeof($images); $i++) {
                    if ($images[$i] != '') {
                        $cls = 'fa fa-download';
                        $ni = $i + 1;
                    } else {
                        $ni = '';
                        $cls = '';
                    }
                    ?>
                    <a href="<?php echo $images[$i]; ?>" target="_blank" class="<?php echo $cls; ?>"> <?php echo $ni; ?></a>&nbsp;&nbsp;
                    <?php
                }
                ?>
            </div>
            <?php
            if ($type == "student") {
                $report_card = DB::getInstance()->displayTableColumnValue($query, "Report");
                ?>
                <div class="col-md-4 table-bordered">&nbsp;
                    <?php
                    if ($report_card != "") {
                        echo'<a href="student_report/' . $report_card . '" target="_blank" class="btn btn-success btn-xs"><i class="fa fa-download"></i> Download</a>';
                    }
                    ?> 
                </div>
            <?php } ?>
        </div>
        <?php
    } else {
        echo '<h4 style="color:red">Some error occured while viewing students data</h4>';
    }
}


if (isset($_POST['user_type']) && $_POST['user_type'] == "Sponsor") {
    ?>
    <div class="form-group">
        <label>Sponsor Names:</label>
        <select name="sponsor_id" class="form-control" required>
            <?php echo DB::getInstance()->dropDowns('sponsor', 'Sponsor_Id', 'Names'); ?>
        </select>
    </div>
    <?php
} else if (isset($_POST['user_type']) && $_POST['user_type'] != "Sponsor") {
    ?>
    <div class="form-group">
        <label>Staff Names:</label>
        <select name="staff_id" class="form-control" required>
            <option value="">Select...</option>
            <?php
            $staffList = DB::getInstance()->querySample("SELECT * FROM staff WHERE Staff_Status=1");
            foreach ($staffList AS $staffs) {
                echo '<option value="' . $staffs->Staff_Id . '">(' . $staffs->Code . ') ' . $staffs->Fname . " " . $staffs->Lname . '</option>';
            }
            ?>
        </select>
    </div>      
    <?php
}
if (isset($_POST['currency_id']) && $_POST['currency_id'] != "") {
    $currency_id = Input::get("currency_id");
    ?>
    <div class="form-group" id="amountDiv">
        <label>Select Amount</label>
        <select id="amount" name="amount" class="form-control" required>
            <option value="">Select..</option>
            <?php
            $amountbase = DB::getInstance()->query("SELECT * FROM payment_base WHERE Currency_Id=$currency_id");
            foreach ($amountbase->results() as $amount) {
                echo '<option value="' . $amount->Currency_Id . '">' . $amount->Amount . '</option>';
            }
            ?>
        </select>
    </div>
    <?php
}
if (isset($_POST['base_currency']) && $_POST['base_currency'] != "") {
    $currency_id = Input::get("base_currency");
    ?>
    <div class="form-group">
        <table class="table table-striped table-bordered">
            <thead><tr><th>Currency</th><th>Exchange Rate</th></tr></thead>
            <tbody>
                <?php
                $currencyList = DB::getInstance()->query("SELECT * FROM currency WHERE Currency_Id!=$currency_id");
                foreach ($currencyList->results() as $currency_list) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $currency_list->Currency_Name ?>
                            <input type="hidden" class="form-control" name="currency_id[]" value="<?php echo $currency_list->Currency_Id; ?>">
                        </td>
                        <td>
                            <input type="number" step="0.0001" class="form-control" name="exchange_rate[]" required>
                        </td>
                    </tr> 
                <?php }
                ?>
            </tbody>
        </table>
    </div>
    <?php
}
if (isset($_POST["viewALLSponsorPayments"]) && ( ($_POST['viewALLSponsorPayments'] == "viewALLSponsorPayments"))) {

    $query_added = "";
    $year = Input::get("year");
    $year = ($year == "") ? date("Y") : $year;
    $sponsor_id = Input::get("payment_sponsor_id");
    $payment_mode = Input::get("payment_mode");
    $payment_method = Input::get("payment_method");
    $sponsor_type = Input::get("sponsor_type");
    if ($payment_method != "" && $payment_method != "Others") {
        $query_added .= " AND Payment_Method='$payment_method'";
    }
    if ($payment_mode != "") {
        $query_added .= " AND Payment_Mode='$payment_mode'";
    }
    if ($sponsor_type != "") {
        $query_added .= " AND Status=$sponsor_type";
    }
    if ($sponsor_id != "") {
        $query_added .= " AND Sponsor_Id=$sponsor_id";
    }
    $sponsorQuery = "SELECT * FROM sponsor WHERE Sponsor_Id!=0 $query_added";
    if (DB::getInstance()->checkRows($sponsorQuery)) {
        ?>
        <h2>Payments made in <?php echo $year; ?></h2>
        <label class="label label-primary">&nbsp;</label> Fully Paid&nbsp;&nbsp;&nbsp;&nbsp;
        <label class="label label-warning">&nbsp;</label> Not fully Paid&nbsp;&nbsp;&nbsp;&nbsp;
        <label class="label label-danger">&nbsp;</label> Not Paid&nbsp;&nbsp;&nbsp;&nbsp;
        <table class="table table-bordered" id="editable">
            <thead>
                <tr>
                    <th>Sponsor Names</th>
                    <th>Start of Sponsorship</th>
                    <th>Payment Method</th>
                    <th>Payment Mode</th>
                    <th>Frequency</th>
                    <th>Payment Status</th>
                    <th>Last Payment date</th>
                    <th>Next Payment Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $querySponsors = DB::getInstance()->query($sponsorQuery);
                foreach ($querySponsors->results() as $sponsors) {
                    $payment_mode = $sponsors->Payment_Mode;
                    $queryPayments = "SELECT * FROM payment WHERE Sponsor_Id=$sponsors->Sponsor_Id AND Sponsorship_Year='$year'";
                    $amount_payments = DB::getInstance()->calculatePayments($queryPayments, $year, $sponsors->Sponsor_Id, "Amount");
                    $color = "green";
                    if (!DB::getInstance()->checkRows($queryPayments)) {
                        $color = "red";
                    } else {
                        if ($amount_payments[0] == "Fully Paid") {
                            $color = "green";
                        }
                    }
                    if ($amount_payments[0] == "Not Fully Paid") {
                        $color = "orange";
                    }
                    ?>
                    <tr style="color: <?php echo $color; ?>">
                        <td><?php echo $sponsors->Names; ?></td>
                        <td><?php echo ($sponsors->Sponsorship_Start_Date == "") ? '--' : english_date($sponsors->Sponsorship_Start_Date); ?></td>
                        <td><?php echo $sponsors->Payment_Method; ?></td>
                        <td><?php echo ( $payment_mode == 12) ? 'Annually' : (($payment_mode == 1) ? 'Monthly' : (($payment_mode == 3) ? 'Termly' : 'Others')); ?></td>
                        <td><?php echo (( $payment_mode == 12) ? '1' : (($payment_mode == 1) ? '12' : (($payment_mode == 3) ? '3' : 'Other'))) . ' times a year'; ?></td>
                        <td><?php echo $amount_payments[0]; ?></td><!--payment status-->
                        <td><?php echo ($amount_payments[1] == "") ? '--' : english_date($amount_payments[1]); ?></td>
                        <td><?php echo ($amount_payments[2] == "") ? '--' : english_date($amount_payments[2]); ?></td>
                    </tr>
                    <?php
                    //}
//                else {echo '<tr style="color:red"><td>'.$sponsors->Names.'</td><td>No search results</td></tr>';}
                }
                ?>
            </tbody>
        </table>
        <button class="btn btn-primary" name="generate_payment_report" value="generate_payment_report" type="submit">Generate Report</button>
        <?php
    } else {
        echo '<div class="alert alert-danger">No sponsor payment details matching your search</div>';
    }
}

if (isset($_POST['term_name']) && isset($_POST['class_id']) && $_POST['display_type'] == "termly_sets") {
    $year = Input::get("year");
    $term = Input::get("term_name");
    $class = Input::get("class_id");
    $query_sets = "select Sets FROM exam_setting WHERE Class_Id='$class' AND Term='$term' AND Year='$year'";
    if (DB::getInstance()->checkRows($query_sets)) {
        ?>
        <table class="table table-bordered">
            <thead><th>Set Name</th><th>Passmark</th></thead>
        <?php
        $sets = explode(',', DB::getInstance()->displayTableColumnValue($query_sets, 'Sets'));
        for ($i = 0; $i < sizeof($sets); $i++) {
            ?>
            <tr>
                <td><?php echo DB::getInstance()->getName("exam_set", $sets[$i], "Set_Name", "Set_Id") ?></td>
                <td>
                    <input type="number" class="form-control" name="marks[]" min='1' max='100' required>
                    <input type="hidden"value='<?php echo $sets[$i] ?>'name='markstype[]'>
                </td>
            </tr>
        <?php }
        ?>
        <tr>
            <td><label>Select main set</label></td>
            <td>
                <select class="form-control" name="main_set" required>
                    <option value="">Choose...</option>
                    <?php
                    for ($i = 0; $i < sizeof($sets); $i++) {
                        ?>
                        <option value="<?php echo $sets[$i] ?>"><?php echo DB::getInstance()->getName("exam_set", $sets[$i], "Set_Name", "Set_Id") ?></option>
                    <?php }
                    ?>
                </select>
            </td>
        </tr>
        </table>
        <button type="submit" class="btn btn-primary">SUBMIT</button>
        <?php
    } else {
        redirect('No Sets found in your select', "index.php?page=" . $crypt->encode("exam_setting"));
    }
}

//Getting the streams in the specific class
if (isset($_POST['class_name'])) {
    $ClassID = $_POST['class_name'];
    $select_streams = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID'";
    if (!DB::getInstance()->checkRows($select_streams)) {
        echo '<h4 style="color:red">No streams in that class</h4>';
    } else {
        ?>
        <div class="form-group">
            <label>Stream:</label>
            <select name="stream" class="form-control" required>
                <?php
                $query2 = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID' AND Stream_Name!=''";
                if (!DB::getInstance()->checkRows($query2)) {
                    $query2 = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID' AND Stream_Name=''";
                }
                if (DB::getInstance()->countElements($query2) > 1) {
                    echo '<option value="">Select ....</option>';
                }
                $stream_list = DB::getInstance()->querySample($query2);
                foreach ($stream_list as $streams) {
                    $stream_name = ($streams->Stream_Name != "") ? $streams->Stream_Name : "No Stream";
                    echo '<option value="' . $streams->Stream_Id . '">' . $stream_name . '</option>';
                }
                ?>
            </select>
        </div>
        <?php
    }
}
if (isset($_POST['class_name_model'])) {
    $ClassID = $_POST['class_name_model'];
    $select_streams = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID'";
    if (!DB::getInstance()->checkRows($select_streams)) {
        echo '<h4 style="color:red">No streams in that class</h4>';
    } else {
        $query2 = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID' AND Stream_Name!=''";
        if (!DB::getInstance()->checkRows($query2)) {
            $query2 = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID' AND Stream_Name=''";
        }
        $stream_list = DB::getInstance()->query($query2);
        foreach ($stream_list->results() as $streams) {
            ?>
            <option value='<?php echo $streams->Stream_Id; ?>'><?php
                if ($streams->Stream_Name != "") {
                    echo $streams->Stream_Name;
                } else {
                    echo 'No stream';
                }
                ?></option>
            <?php
        }
    }
}
if (isset($_POST["Class_Names"]) && !empty($_POST["Class_Names"])) {
    $ClassID = $_POST["Class_Names"];
    $query = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID'";
    if (DB::getInstance()->checkRows($query)) {
        ?>
        <div class="form-group">
            <label>Stream:</label>
            <select name="stream" class="form-control" required id="streamAssign">
                <?php
                $query2 = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID' AND Stream_Name!=''";
                if (!DB::getInstance()->checkRows($query2)) {
                    $query2 = "select * from stream,class WHERE class.Class_Id=stream.Class_Id and class.Class_Id='$ClassID' AND Stream_Name=''";
                }
                if (DB::getInstance()->countElements($query2) > 1) {
                    echo '<option value="">Select ....</option>';
                }
                $streams = DB::getInstance()->querySample($query2);
                foreach ($streams as $stream) {
                    $stream_name = ($stream->Stream_Name != "") ? $stream->Stream_Name : "No Stream";
                    echo '<option value="' . $stream->Stream_Id . '">' . $stream_name . '</option>';
                }
                ?>
            </select>
        </div>
        <?php
    } else {
        echo'<h5 style="color:red">Please select class first</h5>';
    }
    $Name = DB::getInstance()->displayTableColumnValue("select * from class Where Class_Id='$ClassID'", 'Class_Name');
    if ($Name == "S3" || $Name == "S4" || $Name == "S1" || $Name == "S2") {
        $subject_query = "select distinct(subject.Subject_Name),subject.Subject_Id,subject.Subject_Code from subject,class where subject.Level_Name=class.Level_Name and class.Class_Id='$ClassID'";
        if (DB::getInstance()->checkRows($subject_query)) {
            ?>
            <div class="form-group">
                <label>Subject:</label>
                <select name="sub" class="form-control" required>
                    <option value="">Select..</option>
                    <?php
                    $subject_list = DB::getInstance()->query($subject_query);
                    foreach ($subject_list->results() as $subjects) {
                        echo"<option value='" . $subjects->Subject_Id . "'>" . $subjects->Subject_Code . " " . $subjects->Subject_Name . "</option>";
                    }
                    ?>
                </select>
            </div>
            <?php
        }
    }
    if ($Name == "S5" || $Name == "S6") {
        $subject_query = "select distinct(subject.Subject_Name),subject.Subject_Id,subject.Subject_Code from subject,class,paper
where subject.Level_Name=class.Level_Name and subject.Subject_Id=paper.Subject_Id and class.Class_Id='$ClassID'";
        if (DB::getInstance()->checkRows($subject_query)) {
            ?>
            <div class="form-group">
                <label>Subject :</label>
                <select name="sub" class="form-control" required id="sub">
                    <option value="">Select..</option>
                    <?php
                    $subject_list = DB::getInstance()->query($subject_query);
                    foreach ($subject_list->results() as $subjects) {
                        echo"<option value='" . $subjects->Subject_Id . "'>" . $subjects->Subject_Code . " " . $subjects->Subject_Name . "</option>";
                    }
                    ?>	
                </select>
            </div>
            <div class="form-group">
                <label><br/>Paper:</label>
                <select name="paper" class="form-control" required id="paper" required>
                    <option value="">Select..</option>
                </select>
            </div>
            <?php
        }
    }
}
if (isset($_POST['className']) && $_POST['yearName'] != "" && $_POST['termName'] != "" && $_POST['display_mode'] == "add_combined_option") {
    $query_sets = "select Sets FROM exam_setting WHERE Class_Id=" . $_POST['className'] . " AND Term='" . $_POST['termName'] . "' AND Year='" . $_POST['yearName'] . "'";
    $level = DB::getInstance()->getName('class', $_POST['className'], 'Level_Name', 'Class_Id');
    ?>
    <label>Exam Set:</label>
    <select name="set_name" class="form-control">
        <?php
        echo ($level == "nursery" && $USE_NURSERY_REPORT == 1) ? '' : '<option value="combined">Combined</option>';
        if (DB::getInstance()->checkRows($query_sets)) {
            $sets = explode(',', DB::getInstance()->displayTableColumnValue($query_sets, 'Sets'));
            for ($i = 0; $i < count($sets); $i++) {
                ?>
                <option value="<?php echo $sets[$i] ?>"><?php echo DB::getInstance()->getName("exam_set", $sets[$i], "Set_Name", "Set_Id"); ?></option>
                <?php
            }
        }
        ?>

    </select>
    <?php
}
if (isset($_POST["subjectName"]) && !empty($_POST["subjectName"])) {
    $subjectID = $_POST["subjectName"];
    $trid = mysql_query("select * from paper WHERE Subject_Id='$subjectID'");
    echo'<option value="">Select Paper</option>';
    $paper_list = DB::getInstance()->query("select * from paper WHERE Subject_Id='$subjectID'");
    foreach ($paper_list->results() as $papers) {
        echo"<option value='" . $papers->Paper_Id . "'>" . $papers->Paper . "</option>";
    }
}
?>