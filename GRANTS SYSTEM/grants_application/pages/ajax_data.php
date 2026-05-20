<?php
 if (Input::exists() && Input::get("returnDepartments") == "returnDepartments") {
    $faculty_id = Input::get("faculty_id");
    echo '<option value="">Choose</option>';
    $departmentsList = DB::getInstance()->querySample("SELECT * FROM department WHERE faculty_id='$faculty_id' AND status=1 ORDER BY name");
    foreach ($departmentsList AS $item) {
        echo '<option value="' . $item->department_id . '">' . $item->name . '</option>';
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

 if (isset($_POST['user_type'])) {
    ?>
    <div class="form-group">
        <label>Member Names:</label>
        <select name="member_id" class="form-control" required>
            <option value="">Select...</option>
            <?php
			$sacco_id = $_SESSION['primary_sacco_id'];
            $memberList = DB::getInstance()->querySample("SELECT * FROM member WHERE Status=1 AND Sacco_Id ='$sacco_id'");
            foreach ($memberList AS $members) {
                echo '<option value="' . $members->Member_Id . '">(' . $members->Regno . ') ' . $members->Fname . " " . $members->Lname . '</option>';
            }
            ?>
        </select>
    </div>      
    <?php
}
if (isset($_POST['user_type_admin'])) {
    ?>
    <div class="form-group">
        <label>Member Names:</label>
        <select name="member_id" class="form-control" required>
            <option value="">Select...</option>
            <?php
            $memberList = DB::getInstance()->querySample("SELECT * FROM member WHERE Status=1");
            foreach ($memberList AS $members) {
                echo '<option value="' . $members->Member_Id . '">(' . $members->Regno . ') ' . $members->Fname . " " . $members->Lname . '</option>';
            }
            ?>
        </select>
    </div>      
    <?php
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