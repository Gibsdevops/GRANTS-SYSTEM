<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo $title . 'Proposal submission'; ?></title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
        <!-- Data Tables -->
        <link href="css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.responsive.css" rel="stylesheet">
        <link href="css/plugins/dataTables/dataTables.tableTools.min.css" rel="stylesheet">

        <link href="css/animate.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">

    </head>
	

    <body>

        <div id="wrapper">

            <!--Menu links-->
            <?php include 'includes/adminlink.php'; ?>

            <div id="page-wrapper" class="gray-bg">
                <div class="row border-bottom">
                    <!--Header link-->
                    <?php include 'includes/adminheader.php'; ?>
                </div>
                <div class="row wrapper border-bottom white-bg page-heading">
                    <div class="col-sm-8">
                        <h2><strong>Proposal Application Form</strong></h2>
                    </div>
                </div>

                <div class="wrapper wrapper-content">
                    <div class="row">
                        <?php
                        if (isset($_GET['error']) && $_GET['error'] != "") {
                            $error = $_GET['error'];
                            echo '<div class="alert alert-danger col-md-6"><strong>Error: </strong>' . $error . '</div>';
                        }

                        if (isset($_GET['message']) && $_GET['message'] != "") {
                            $message = $_GET['message'];
                            if (message != '') {
                                echo '<div class="alert alert-success col-md-6"><strong>Success: </strong>' . $message . '</div>';
                            }
                        }
                        ?>
                        <div class="col-md-12">

                            <div class="panel panel-info">
                                
                                <div class="panel-body">
                                    <ul class="nav nav-pills">
                                        <li class="active"><a href="#new" data-toggle="tab">Fill the form below</a></li>
                                    </ul>
									
                                    <br/>
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="new">
                                            <div class="row">
                                                <?php
                                                $year = date("Y");
                                                if (Input::exists() && Input::get('submit_data') == "submit_data"){
                                                    
                                                    $research_title = Input::get('research_title');
													$fname = Input::get('fname');
                                                    $lname = Input::get('lname');
													$qualification = Input::get('qualification');
                                                    $gender = Input::get('gender');
													$designation = Input::get('designation');
													$faculty_id = Input::get('faculty_id');
													$department = Input::get('department');
													$research_spec = Input::get('research_spec');
													$email_address = Input::get('email_address');
													$phone_number = Input::get('phone_number');
													$type_of_research = Input::get('type_of_research');
													$proposal_summary = Input::get('proposal_summary');
													$problem_statement = Input::get('problem_statement');
													$proposed_solution = Input::get('proposed_solution');
													$relevance = Input::get('relevance');
													$innovativeness = Input::get('innovativeness');
													$research_objectives = Input::get('research_objectives');
													$specific_objectives = Input::get('specific_objectives');
													$methodology = Input::get('methodology');
													$research_outcomes = Input::get('research_outcomes');
													$dissemination_plan = Input::get('dissemination_plan');
													$policy_impact = Input::get('policy_impact');
													$scalability = Input::get('scalability');
													$sustainability = Input::get('sustainability');
													$gender_considerations = Input::get('gender_considerations');
													$ethical_issues = Input::get('ethical_issues');
													$capacity_building = Input::get('capacity_building');
													$conflict_of_interest = Input::get('conflict_of_interest');
													$references = Input::get('references');
													$budget_total = Input::get('budget_total');

													$proposal_status = "Saved Draft, Missing attachments";
                                                    
													$staff_id = $_SESSION['system_staff_id'];
                                                    
                                                    $submitted = 0;
                                                    $not_submitted = 0;
                                                    
                                                    $message = "";
                                                    $error = "";
                                                    
                                                    $proposal_dup = DB::getInstance()->checkRows(" SELECT * FROM proposal WHERE proposal_title='$research_title' AND status =1");
                                                    if($proposal_dup){
                                                        
                                                        $error = "A research proposal with similat title was submited, please change the title";
                                                        header("location:index.php?page=" . $crypt->encode("submit_proposal") . "&error=$error");
                                                        
                                                    } else{
                                                        
                                                    if ($research_title !="") {
                                                            $last_proposal_id = DB::getInstance()->displayTableColumnValue("SELECT * FROM proposal ORDER BY proposal_id DESC LIMIT 1", "proposal_id");
                                                            
                                                            $number = $last_proposal_id + 1;
															$serial_number = "PR".$year.$number;
                                                            $proposal_no = $year . "/"."PROPOSAL". ""."/" . str_pad($number, 3, '0', STR_PAD_LEFT);
															
															$insert_proposal = DB::getInstance()->insert('proposal', array(
                                                                'System_user_id' => $staff_id,
																'serial_id' => $serial_number,
                                                                'proposal_title' => $research_title,
																'fname' =>strtoupper($fname),
																'lname' => strtoupper($lname),
																'gender' =>$gender,
																'qualification' =>$qualification,
																'designation' =>$designation,
																'faculty_id' =>$faculty_id,
																'department' =>$department,
																'research_spec' =>$research_spec,
																'email_address' =>$email_address,
																'phone_number' =>$phone_number,
																'Type' =>$type_of_research,
																'proposal_summary'=> $proposal_summary,
																'problem_statement' =>$problem_statement,
																'proposed_solution' =>$proposed_solution,
																'relevance' =>$relevance,
																'innovativeness' =>$innovativeness,
																'dissemination_plan' =>$dissemination_plan,
																'policy_impact' =>$policy_impact,
																'scalability' =>$scalability,
																'sustainability' =>$sustainability,
																'gender_considerations' =>$gender_considerations,
																'ethical_issues' =>$ethical_issues,
																'capacity_building' =>$capacity_building,
																'conflict_of_interest' =>$conflict_of_interest,
																'references_list' =>$references,
																'budget_total' =>$budget_total,
																'research_objectives' =>$research_objectives,
																'specific_objectives'=>$specific_objectives,
																'methodology'=>$methodology,
																'research_outcomes' =>$research_outcomes,
																'proposal_status' =>$proposal_status
																));
                                                            
                                                            if($insert_proposal){
                                                                 $sender_email = "grants@kab.ac.ug";
                                                            	 $subject = "Proposal submission";
                                                            	 $message_tosend = "Your proposal titled: ".$research_title." has been submited to KAB Fund for Innovation and Research (KAB-FIR) Committee";
                                                            	 $messageToSend = "Dear ".$fname.' '.$lname.",\n" .$message_tosend ;
                                                            	 $headers = "From: ".$sender_email;
                                                            	 
                                                            	 mail($email,$subject,$messageToSend,$headers);
                                                            	 
                                                                $message = "" . $research_title . " successfully saved to draft";
                                                                header("location:index.php?page=" . $crypt->encode("staff_dashboard") . "&message=$message");
                                                                
                                                        }else{
                                                            $error = "Error while submiting proposal! Please try again";
                                                            header("location:index.php?page=" . $crypt->encode("submit_proposal") . "&error=$error");
                                                        }
                                                    
                                                    header("Location:index.php?page=" . $crypt->encode("submit_proposal") . "& message=$message& error=$error ");
                                                    
                                                }
                                                    
                                                }
                                                
												}
                                                ?>
                                            </div>
                                            <form role="form" action="" method="POST" enctype="multipart/form-data">
                                             <div id="add_element">
                                                <div>
													<table class="table table-responsive table-bordered table-striped">
														  	<tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Title of the Research/Innovation Project:<span style="color: red;">*</span></label>
                                                                        <input type="text" name="research_title" id="research_title" class="form-control" required>
                                                                    </div>
                                                                </td>
																 <td>
                                                                    <div class="form-group">
                                                                        <label>Principal Investigator(PI) First Name:<span style="color: red;">*</span></label>
                                                                        <input type="text" name="fname" id="fname" class="form-control" required>
                                                                    </div>
                                                                </td>
																
																
															</tr>

															
															<tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <label>Principal Investigator(PI) Last Name:<span style="color: red;">*</span></label>
                                                                        <input type="text" name="lname" id="lname" class="form-control" required>
                                                                    </div>
                                                                </td>
																<td>
                                                                    <div class="form-group">
                                                                        <label>Highest Qualifactions:<span style="color: red;">*</span></label>
                                                                        <select id="qualification" name="qualification" class="form-control" required>
                                                                            <option value="">Select..</option>
                                                                            <option value="PhD">PhD</option>
                                                                            <option value="Masters Degree">Masters Degree</option>
																			<option value="Bachelors Degree">Bachelors Degree</option>
																			<option value="Others">Others</option>
                                                                        </select>
                                                                    </div>
                                                                </td>
																
															</tr>
															
															<tr>
																<td>
                                                                    <div class="form-group">
                                                                        <label>Sex of PI:<span style="color: red;">*</span></label>
                                                                        <select id="gender" name="gender" class="form-control" required>
                                                                            <option value="">Select..</option>
                                                                            <option value="Male">Male</option>
                                                                            <option value="Female">Female</option>
                                                                        </select>
                                                                    </div>
                                                                </td>
																<td>
                                                                    <div class="form-group">
                                                                        <label>Designation of PI:<span style="color: red;">*</span></label>
                                                                        <select id="designation" name="designation" class="form-control" required>
                                                                            <option value="">Select..</option>
                                                                            <option value="Professor">Professor</option>
                                                                            <option value="Assoc. Professor">Assoc. Professor</option>
																			<option value="Snr. Lecturer">Snr. Lecturer</option>
																			<option value="Lecturer">Lecturer</option>
																			<option value="Teaching Ass.">Teaching Ass.</option>
																			<option value="Ass. Lecturer">Ass. Lecturer</option>
																			<option value="Snr. Administrator">Snr. Administrator</option>
																			<option value="Administrator">Administrator</option>
																			<option value="Ass. Administrator">Ass. Administrator</option>
																			<option value="Others">Others</option>
                                                                        </select>
                                                                    </div>
                                                                </td>
																
															</tr>
															<tr>
															<td>
															<div class="form-group">
                                                                        <label>Faculty:<span style="color: red;">*</span></label>
                                                                        <select name="faculty_id" id="faculty_id_default" required class="form-control" onchange="returnDepartments('default', this.value)">
                                                                        <option value="">Choose</option>
                                                                        <?php
																		 $facultiesList = DB::getInstance()->querySample("SELECT * FROM faculty WHERE status=1 ORDER BY name ASC");
                                   
                                                                        foreach ($facultiesList AS $item) {
                                                                            echo '<option value="' . $item->faculty_id . '">' . $item->name . '</option>';
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    </div>
															</td>
															    <td>
                                                                    <div class="form-group">
                                                                        <label>Department:<span style="color: red;">*</span></label>
																		 <input type="text" name="department" id="department" class="form-control" required>
                                                                    </div>
                                                                </td>
															</tr>
															<tr>
															<td>
															<div class="form-group">
                                                                        <label>Research specialization:<span style="color: red;">*</span></label>
                                                                        <input type="text" name="research_spec" id="research_spec" class="form-control" required>
                                                                    </div>
                                                                </td>
																<td>
															<div class="form-group">
                                                                        <label>E-Mail of PI/Primary point of contact:<span style="color: red;">*</span></label>
                                                                        <input type="email" name="email_address" id="email_address" class="form-control" required>
                                                                    </div>
                                                                </td>
															</tr>
															
														    <tr>
                                                               <td>
                                                                   <div class="form-group">
                                                                        <label>Telephone number of PI/Primary point of contact:<span style="color: red;">*</span></label>
                                                                        <input type="text" name="phone_number" id="phone_number" class="form-control" required>
                                                                    </div>
                                                                </td>
																<td>
                                                                    <div class="form-group">
                                                                        <label>Type of Research:<span style="color: red;">*</span></label>
                                                                        <select id="type_of_research" name="type_of_research" class="form-control" required>
                                                                            <option value="">Select..</option>
                                                                            <option value="Primarily Research-based">Primarily Research-based</option>
                                                                            <option value="Primarily Innovation-based">Primarily Innovation-based</option>
																			<option value="Primarily Innovation-based">Hybrid of both Research and Innovation</option>
																			<option value="Primarily Capacity building based">Primarily Capacity building based</option>
                                                                        </select>
                                                                    </div>
                                                                </td>
															</tr>
															
															<tr>
														
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Project summary: A concise summary of what the project is about (maximum 200 words)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="proposal_summary" name="proposal_summary" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															
															
															<tr>
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="problem_statement" name="problem_statement" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
														
															</tr>
															
															
															<tr>
														
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>What is the proposed solution? Provide a summary of the proposed solution to address the problem described. This could be a research and innovation (R&I) ecosystem-building idea. (200 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="proposed_solution" name="proposed_solution" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															
															<tr>
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Relevance: Clearly articulate the relevance of your proposed solution to the national priorities in the National Development Plan IV and/or the SDGs. (300 Words Max.) <span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="relevance" name="relevance" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															
															
															<tr>
												
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Innovativeness: For innovators, what is the innovation in your idea? What is the uniqueness of your proposed idea compared to the way things are currently being done? For researchers, what innovation will come from your research? (200 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="innovativeness" name="innovativeness" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															
															
															<tr>
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Main Objective: What is the overall objective of this project?<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="research_objectives" name="research_objectives" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															<tr>
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Specific Objectives: What are the specific objectives?<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="specific_objectives" name="specific_objectives" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label>Description of the Methods: Describe the methods you will use to achieve the set objectives. For research-based projects, describe with sufficient detail but concisely stated: The (1) study entities/population, (2) Study design, (3) Sample size and Sampling considerations if any, (4) Data collection methods and tools, (5) the Variables to be assessed, (6) the Analysis to be conducted.(750 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="methodology" name="methodology" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															
															<tr>
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Outcomes/Impact/Outreach: State the primary (Direct) and secondary (Indirect) beneficiaries of this project. State the anticipated outputs of the project (the immediate outputs of the activities of the project) and the outcomes (the outcomes of achieving the results). State the anticipated impact of the project (Note: Impact might not be achievable in one year, in which case your one-year project only contributes to it). (250 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="research_outcomes" name="research_outcomes" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															
															<tr>
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Translation/Dissemination plan: Clearly articulate the knowledge management and dissemination plan for your project. Briefly describe the anticipated knowledge products/solutions to be developed from the project and the engagements to be undertaken to promote their uptake by the key audiences. For capacity enhancement projects, describe how the installed capacity will translate into increased/improved research services (250 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="dissemination_plan" name="dissemination_plan" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															
															<tr>
															<td colspan ="2">
															<div class="form-group">
                                                                        <label>Potential impact on policy or programs: Briefly state the potential impact of your project on policy or how programs are implemented or how research is conducted. (250 Words max) <span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="policy_impact" name="policy_impact" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															</tr>
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label>Scalability: Describe the potential for scalability of your solution (either scalability as a social venture or public good, a policy, a technical approach, a technology for use, or a commercially viable product). Describe the scaling plan and potential scaling partners (industry linkage, implementing partners, and target user communities or how such linkages will be forged and expanded. (200 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="scalability" name="scalability" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label>Sustainability: If your project requires multi-year funding (beyond 1 year) or maintenance of equipment, indicate how the funding will be sustained after the initial year of funding. Indicate how you will leverage resources to take this work and the products from it further (150 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="sustainability" name="sustainability" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label>Gender Considerations: Briefly explain how your project will address gender issues and gender balance at all stages. (150 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="gender_considerations" name="gender_considerations" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label>Ethical implications/Environmental Impact: Does your research involve human subjects? In what ways are human participants involved? What ethical issues are likely to arise from the study, and how will they be addressed or monitored? What protections are available for vulnerable groups? What certifications do you intend to attain, or have you attained? If your research involves animal subjects, in what ways are animal subjects involved, and how will the animals be protected? How will animal welfare be ensured? For research that involves changes to the physical environment, researchers should explain the measures to ensure minimal damage to the environment and to monitor and act on such damage. (200 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="ethical_issues" name="ethical_issues" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label> Provision for capacity building: Describe briefly whether and how your project will build capacity for your unit or team members (250 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="capacity_building" name="capacity_building" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label> Declaration of conflict of interest: Declare if there are any competing interests or conflicts of interest. Describe the sources of conflict, if any. If there is no conflict of interest, indicate: ‘None’. (150 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="conflict_of_interest" name="conflict_of_interest" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															<tr>
															<td colspan="2">
															<div class="form-group">
                                                                        <label>References: List any key references used (250 Words max)<span style="color: red;">*</span></label>
																		<br>
                                                                        <textarea id="references" name="references" rows="7" cols="135" required oninput="checkWordSummaryCount(this)"></textarea>
                                                                    </div>
															</td>
															
															</tr>
															
															
															<tr>
															<td colspan ="2">
                                                                   <div class="form-group">
                                                                        <label>Total Budget:What is your total budget?<span style="color: red;">*</span></label>
                                                                        <input type="number" name="budget_total" id="budget_total" class="form-control" required>
                                                                    </div>
                                                            </td>
															</tr>
															
															<tr>
															<td required colspan = "2">
                                                             <div class="form-group">
															 <strong>NOTE: After saving this draft, you will be required to upload all necessary attachments to complete your submission. Please ensure that your proposal fully complies with the required format.</strong> <br><br> 
															
															<input type="checkbox" id="terms" name="terms" required>
															I confirm that the proposal being submited complies to the <a href="https://research.kab.ac.ug/downloads/" target="_blank">KAB Research standard proposal format</a>. <span style="color: red;">Submission of proposal which does not compy to the said proposal format is an automatic disqualification</span>  
															</div>
															</td>
															
                                                            </tr>
														
                                                               
														 </table>
                                                    </div>
                                                </div>
                                                <button type="submit" name="submit_data" value="submit_data" class="btn btn-primary">SAVE AND PROCEED</button>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="view">
										
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Footer-->
                    <?php include_once 'includes/footer.php'; ?>
                </div>
            </div>
        </div>
        <!-- Mainly scripts -->
        <script src="js/jquery-2.1.1.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
        <script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
        <!-- Data Tables -->
        <script src="js/plugins/dataTables/jquery.dataTables.js"></script>
        <script src="js/plugins/dataTables/dataTables.bootstrap.js"></script>
        <script src="js/plugins/dataTables/dataTables.responsive.js"></script>
        <script src="js/plugins/dataTables/dataTables.tableTools.min.js"></script>

        <!-- Custom and plugin javascript -->
        <script src="js/inspinia.js"></script>
        <script src="js/plugins/pace/pace.min.js"></script>

        <script type="text/javascript">
		function checkWordSummaryCount(textarea) {
            const maxWords = 250;
            const words = textarea.value.split(/\s+/).filter(word => word.length > 0);
            if (words.length > maxWords) {
                textarea.value = words.slice(0, maxWords).join(' ');
                alert("You can only enter up to 250 words.");
            }
        }
                                                                                            function returnStream(classData, id) {
                                                                                                var ClassName = classData.value;
                                                                                                if (ClassName && ClassName != "") {
                                                                                                    $.ajax({
                                                                                                        type: 'POST',
                                                                                                        url: 'index.php?page=<?php echo $crypt->encode("ajax_data") ?>',
                                                                                                        data: 'class_name_model=' + ClassName,
                                                                                                        success: function (html) {
                                                                                                            $('#' + id).html(html);
                                                                                                        }
                                                                                                    });
                                                                                                } else {
                                                                                                    $('#' + id).html('');
                                                                                                }
                                                                                            }
                                                                                            $(document).ready(function () {
                                                                                                /* Init DataTables */
                                                                                                var oTable = $('#editable').dataTable();
                                                                                            });
        </script>
       
    </body>
</html>
