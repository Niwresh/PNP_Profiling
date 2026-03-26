<?php
include "../../config/database.php";

if(isset($_POST['save'])) {
    
    // Generate profiling ID (PNP-YEAR-RANDOM)
    $pid = "PNP-".date("Y")."-".rand(1000, 9999);
    
    // Personal Data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $alias = $_POST['alias'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $pob = $_POST['pob'];
    $civil_status = $_POST['civil_status'];
    $citizenship = $_POST['citizenship'];
    $religion = $_POST['religion'];
    $educational_attainment = $_POST['educational_attainment'];
    $occupation = $_POST['occupation'];
    $company_office = $_POST['company_office'];
    $technical_skills = $_POST['technical_skills'];
    $ethnic_group = $_POST['ethnic_group'];
    $language_dialect = $_POST['language_dialect'];
    $present_address = $_POST['present_address'];
    $provincial_address = $_POST['provincial_address'];
    $barangay = $_POST['barangay'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $eyes_color = $_POST['eyes_color'];
    $hair_color = $_POST['hair_color'];
    $complexion = $_POST['complexion'];
    $distinguishing_marks = $_POST['distinguishing_marks'];
    $built = $_POST['built'];
    
    // Group Affiliation
    $group_affiliation = $_POST['group_affiliation'];
    $position = $_POST['position'];
    
    // Arrest Information
    $previous_arrest_record = $_POST['previous_arrest_record'];
    $specific_charge = $_POST['specific_charge'];
    $date_time_place_arrest = $_POST['date_time_place_arrest'];
    $arresting_officer = $_POST['arresting_officer'];
    $arresting_officer_unit = $_POST['arresting_officer_unit'];
    
    // Family Background - Parents
    $father_name = $_POST['father_name'];
    $father_address = $_POST['father_address'];
    $father_dob = $_POST['father_dob'];
    $father_pob = $_POST['father_pob'];
    $father_age = $_POST['father_age'];
    $father_occupation = $_POST['father_occupation'];
    
    $mother_name = $_POST['mother_name'];
    $mother_address = $_POST['mother_address'];
    $mother_dob = $_POST['mother_dob'];
    $mother_pob = $_POST['mother_pob'];
    $mother_age = $_POST['mother_age'];
    $mother_occupation = $_POST['mother_occupation'];
    
    // Spouse Information
    $spouse_name = $_POST['spouse_name'];
    $spouse_age = $_POST['spouse_age'];
    $spouse_occupation = $_POST['spouse_occupation'];
    $spouse_address = $_POST['spouse_address'];
    
    // Tactical Information
    $drugs_involved = $_POST['drugs_involved'];
    $vehicles_used = $_POST['vehicles_used'];
    $armaments = $_POST['armaments'];
    $companions_during_arrest = $_POST['companions_during_arrest'];
    
    // Status (from your existing table)
    $status = $_POST['status'];
    
    // Since your table doesn't have all these fields, we'll store additional data in a JSON column
    // or you can alter your table to include these fields. For now, I'll create a separate
    // table for biographical data or store as JSON in address field (temporary solution)
    
    // Prepare additional data as JSON
    $additional_data = json_encode([
        'age' => $age,
        'pob' => $pob,
        'civil_status' => $civil_status,
        'citizenship' => $citizenship,
        'religion' => $religion,
        'educational_attainment' => $educational_attainment,
        'occupation' => $occupation,
        'company_office' => $company_office,
        'technical_skills' => $technical_skills,
        'ethnic_group' => $ethnic_group,
        'language_dialect' => $language_dialect,
        'provincial_address' => $provincial_address,
        'height' => $height,
        'weight' => $weight,
        'eyes_color' => $eyes_color,
        'hair_color' => $hair_color,
        'complexion' => $complexion,
        'distinguishing_marks' => $distinguishing_marks,
        'built' => $built,
        'group_affiliation' => $group_affiliation,
        'position' => $position,
        'previous_arrest_record' => $previous_arrest_record,
        'specific_charge' => $specific_charge,
        'date_time_place_arrest' => $date_time_place_arrest,
        'arresting_officer' => $arresting_officer,
        'arresting_officer_unit' => $arresting_officer_unit,
        'father_name' => $father_name,
        'father_address' => $father_address,
        'father_dob' => $father_dob,
        'father_pob' => $father_pob,
        'father_age' => $father_age,
        'father_occupation' => $father_occupation,
        'mother_name' => $mother_name,
        'mother_address' => $mother_address,
        'mother_dob' => $mother_dob,
        'mother_pob' => $mother_pob,
        'mother_age' => $mother_age,
        'mother_occupation' => $mother_occupation,
        'spouse_name' => $spouse_name,
        'spouse_age' => $spouse_age,
        'spouse_occupation' => $spouse_occupation,
        'spouse_address' => $spouse_address,
        'drugs_involved' => $drugs_involved,
        'vehicles_used' => $vehicles_used,
        'armaments' => $armaments,
        'companions_during_arrest' => $companions_during_arrest
    ]);
    
    // Insert into your existing table
    $sql = "INSERT INTO persons (
        profiling_id, 
        first_name, 
        last_name, 
        alias, 
        gender, 
        birthdate, 
        address, 
        barangay, 
        status,
        additional_data
    ) VALUES (
        '$pid',
        '$first_name',
        '$last_name',
        '$alias',
        '$gender',
        '$birthdate',
        '$present_address',
        '$barangay',
        '$status',
        '$additional_data'
    )";
    
    if($conn->query($sql)) {
        echo "<div style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px;'>Profile Successfully Added with ID: $pid</div>";
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 4px;'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/add_profile.css">
    <title>PNP Biographical Profile Form</title>
    <style>
        /* Additional styles for dropdowns */
        select[name="barangay"], select[name="provincial_address"] {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #999;
            border-radius: 3px;
            font-size: 13px;
            background-color: white;
        }
        select[name="barangay"]:focus, select[name="provincial_address"]:focus {
            outline: 1px solid #003366;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Department of the Interior and Local Government</h1>
            <h2>PHILIPPINE NATIONAL POLICE</h2>
            <h3>BUKIDNON POLICE PROVINCIAL OFFICE</h3>
            <h3>MANOLO FORTICH POLICE STATION</h3>
            <p>Manolo Fortich, Bukidnon, 8703</p>
            <p class="phone">☎️ (088-228) 2244</p>
            <h2 style="margin-top: 20px;">BIOGRAPHICAL PROFILE FORM</h2>
        </div>

        <form method="POST">
            <!-- Section I: Personal Data -->
            <div class="section">
                <div class="section-title">I. PERSONAL DATA</div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name:</label>
                            <input type="text" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name:</label>
                            <input type="text" name="last_name" required>
                        </div>
                        <div class="form-group">
                            <label>Alias:</label>
                            <input type="text" name="alias">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Group/Gang Affiliation:</label>
                            <input type="text" name="group_affiliation">
                        </div>
                        <div class="form-group">
    <label>Position/Role:</label>
    <select name="position">
        <option value="" style="font-size: larger; font-weight: bold; font-style:italic;">Select Position</option>
        <option value="Mariyana Victor">Mariyana Victor</option>
        <option value="Shabu Victor">Shabu Victor</option>
        <option value="Runner">Runner</option>
        <option value="Lookout">Lookout</option>
        <option value="Financier">Financier</option>
        <option value="Drug Courier">Drug Courier</option>
        <option value="Drug Pusher">Drug Pusher</option>
        <option value="Drug User">Drug User</option>
        <option value="Member">Member</option>
        <option value="Leader">Leader</option>
        <option value="Other">Other (please specify)</option>
    </select>
    <!-- Optional: Add text input for "Other" if needed -->
    <!-- <input type="text" name="position_other" placeholder="If Other, please specify" style="margin-top: 5px;"> -->
</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Age:</label>
                            <input type="number" name="age">
                        </div>
                        <div class="form-group">
                            <label>Sex:</label>
                            <select name="gender">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date of Birth:</label>
                            <input type="date" name="birthdate">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Place of Birth:</label>
                            <input type="text" name="pob">
                        </div>
                        <div class="form-group">
                            <label>Educational Attainment:</label>
                            <input type="text" name="educational_attainment">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Occupation/Profession:</label>
                            <input type="text" name="occupation">
                        </div>
                        <div class="form-group">
                            <label>Company/Office:</label>
                            <input type="text" name="company_office">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Technical Skills:</label>
                            <input type="text" name="technical_skills">
                        </div>
                        <div class="form-group">
                            <label>Ethnic Group:</label>
                            <input type="text" name="ethnic_group">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Language/Dialect:</label>
                            <input type="text" name="language_dialect">
                        </div>
                        <div class="form-group">
                            <label>Present Address:</label>
                            <textarea name="present_address"></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Provincial Address (Province):</label>
                            <select name="provincial_address">
                                <option value="Bukidnon">Bukidnon</option>
                                <option value="Misamis Oriental">Misamis Oriental</option>
                                <option value="Misamis Occidental">Misamis Occidental</option>
                                <option value="Lanao del Norte">Lanao del Norte</option>
                                <option value="Lanao del Sur">Lanao del Sur</option>
                                <option value="Cotabato">Cotabato</option>
                                <option value="Agusan del Sur">Agusan del Sur</option>
                                <option value="Other">Other (Please specify in Present Address)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Barangay (Manolo Fortich):</label>
                            <select name="barangay" required>
                                <option value="">Select Barangay</option>
                                <option value="Agusan Canyon">Agusan Canyon</option>
                                <option value="Alae">Alae</option>
                                <option value="Dahilayan">Dahilayan</option>
                                <option value="Dalirig">Dalirig</option>
                                <option value="Damilag">Damilag</option>
                                <option value="Dicklum">Dicklum</option>
                                <option value="Guilang-guilang">Guilang-guilang</option>
                                <option value="Kalugmanan">Kalugmanan</option>
                                <option value="Lindaban">Lindaban</option>
                                <option value="Lurugan">Lurugan</option>
                                <option value="Manolo Fortich Poblacion">Manolo Fortich Poblacion</option>
                                <option value="Mambatangan">Mambatangan</option>
                                <option value="Mampayag">Mampayag</option>
                                <option value="Minsuro">Minsuro</option>
                                <option value="Mantibugao">Mantibugao</option>
                                <option value="Sankanan">Sankanan</option>
                                <option value="San Miguel">San Miguel</option>
                                <option value="Santo Niño">Santo Niño</option>
                                <option value="Tankulan">Tankulan</option>
                                <option value="Ticala">Ticala</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Civil Status:</label>
                            <select name="civil_status">
                                <option value="">Select</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                                <option value="Separated">Separated</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Citizenship:</label>
                            <input type="text" name="citizenship">
                        </div>
                        <div class="form-group">
    <label>Religion:</label>
    <div style="display: flex; gap: 10px; align-items: center;">
        <select name="religion_select" id="religion_select" style="flex: 1; padding: 6px 8px; border: 1px solid #999; border-radius: 3px; font-size: 13px;">
            <option value="">-- Select from list --</option>
            <option value="Roman Catholic">Roman Catholic</option>
            <option value="Iglesia ni Cristo (INC)">Iglesia ni Cristo (INC)</option>
            <option value="Muslim/Islam">Muslim/Islam</option>
            <option value="Seventh-day Adventist">Seventh-day Adventist</option>
            <option value="Born Again Christian">Born Again Christian</option>
            <option value="Jehovah's Witnesses">Jehovah's Witnesses</option>
            <option value="Philippine Independent Church (Aglipayan)">Philippine Independent Church (Aglipayan)</option>
            <option value="UCCP (United Church of Christ in the Philippines)">UCCP (United Church of Christ in the Philippines)</option>
            <option value="Baptist">Baptist</option>
            <option value="Mormon (LDS)">Mormon (LDS)</option>
            <option value="Other">-- Other (type below) --</option>
        </select>
        <span style="font-weight: bold; color: #003366;">OR</span>
        <input type="text" name="religion" id="religion_manual" placeholder="Type religion here" style="flex: 1; padding: 6px 8px; border: 1px solid #999; border-radius: 3px; font-size: 13px;">
    </div>
    <small style="color: #666; display: block; margin-top: 5px;">You can either select from the dropdown OR type your own religion</small>
</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Height (ft/in):</label>
                            <input type="text" name="height" placeholder="e.g., 5'5&quot;">
                        </div>
                        <div class="form-group">
                            <label>Weight (kg):</label>
                            <input type="number" name="weight">
                        </div>
                    </div>
                    <div class="form-row">
    <div class="form-group">
        <label>Eyes Color:</label>
        <select name="eyes_color" style="width: 100%; padding: 6px 8px; border: 1px solid #999; border-radius: 3px; font-size: 13px;">
            <option value="">Select Eye Color</option>
            <option value="Black">Black</option>
            <option value="Brown">Brown</option>
            <option value="Dark Brown">Dark Brown</option>
            <option value="Light Brown">Light Brown</option>
            <option value="Hazel">Hazel</option>
            <option value="Blue">Blue</option>
            <option value="Green">Green</option>
            <option value="Gray">Gray</option>
            <option value="Amber">Amber</option>
        </select>
    </div>
    <div class="form-group">
        <label>Hair Color:</label>
        <select name="hair_color" style="width: 100%; padding: 6px 8px; border: 1px solid #999; border-radius: 3px; font-size: 13px;">
            <option value="">Select Hair Color</option>
            <option value="Black">Black</option>
            <option value="Brown">Brown</option>
            <option value="Dark Brown">Dark Brown</option>
            <option value="Light Brown">Light Brown</option>
            <option value="Blonde">Blonde</option>
            <option value="Gray">Gray</option>
            <option value="White">White</option>
            <option value="Red">Red</option>
            <option value="Auburn">Auburn</option>
        </select>
    </div>
</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Complexion:</label>
                            <input type="text" name="complexion">
                        </div>
                        <div class="form-group">
                            <label>Distinguishing Marks/Tattoo:</label>
                            <textarea name="distinguishing_marks"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Built:</label>
                        <div style="display: flex; gap: 20px;">
                            <label><input type="radio" name="built" value="Small"> Small</label>
                            <label><input type="radio" name="built" value="Medium"> Medium</label>
                            <label><input type="radio" name="built" value="Large"> Large</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Arrest Information -->
            <div class="section">
                <div class="section-title">ARREST INFORMATION</div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Previous Arrest Record:</label>
                            <textarea name="previous_arrest_record"></textarea>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Specific Charge:</label>
                            <input type="text" name="specific_charge">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date/Time/Place of Arrest:</label>
                            <textarea name="date_time_place_arrest"></textarea>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Name of Arresting Officer:</label>
                            <input type="text" name="arresting_officer">
                        </div>
                        <div class="form-group">
                            <label>Unit/Office of Arresting Officer:</label>
                            <input type="text" name="arresting_officer_unit">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section II: Family Background -->
            <div class="section">
                <div class="section-title">II. FAMILY BACKGROUND</div>
                <div class="section-content">
                    <h4>Parents</h4>
                    <div class="two-column">
                        <div class="sub-section">
                            <h4>Father</h4>
                            <div class="form-group">
                                <label>Name:</label>
                                <input type="text" name="father_name">
                            </div>
                            <div class="form-group">
                                <label>Known Address:</label>
                                <input type="text" name="father_address">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>DOB:</label>
                                    <input type="date" name="father_dob">
                                </div>
                                <div class="form-group">
                                    <label>POB:</label>
                                    <input type="text" name="father_pob">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Age:</label>
                                    <input type="number" name="father_age">
                                </div>
                                <div class="form-group">
                                    <label>Occupation:</label>
                                    <input type="text" name="father_occupation">
                                </div>
                            </div>
                        </div>

                        <div class="sub-section">
                            <h4>Mother</h4>
                            <div class="form-group">
                                <label>Name:</label>
                                <input type="text" name="mother_name">
                            </div>
                            <div class="form-group">
                                <label>Known Address:</label>
                                <input type="text" name="mother_address">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>DOB:</label>
                                    <input type="date" name="mother_dob">
                                </div>
                                <div class="form-group">
                                    <label>POB:</label>
                                    <input type="text" name="mother_pob">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Age:</label>
                                    <input type="number" name="mother_age">
                                </div>
                                <div class="form-group">
                                    <label>Occupation:</label>
                                    <input type="text" name="mother_occupation">
                                </div>
                            </div>
                        </div>
                    </div>

                    <h4>Spouse</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Occupation</th>
                                <th>Provincial Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="spouse_name" placeholder="None"></td>
                                <td><input type="text" name="spouse_age" placeholder="None"></td>
                                <td><input type="text" name="spouse_occupation" placeholder="None"></td>
                                <td><input type="text" name="spouse_address" placeholder="None"></td>
                            </tr>
                        </tbody>
                    </table>

                    <h4>Siblings</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Occupation</th>
                                <th>Status</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="sibling1_name" placeholder="None"></td>
                                <td><input type="text" name="sibling1_age" placeholder="None"></td>
                                <td><input type="text" name="sibling1_occupation" placeholder="None"></td>
                                <td><input type="text" name="sibling1_status" placeholder="None"></td>
                                <td><input type="text" name="sibling1_address" placeholder="None"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="sibling2_name" placeholder="None"></td>
                                <td><input type="text" name="sibling2_age" placeholder="None"></td>
                                <td><input type="text" name="sibling2_occupation" placeholder="None"></td>
                                <td><input type="text" name="sibling2_status" placeholder="None"></td>
                                <td><input type="text" name="sibling2_address" placeholder="None"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Section III: Tactical Information -->
            <div class="section">
                <div class="section-title">III. TACTICAL INFORMATION</div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Drugs Involved:</label>
                            <input type="text" name="drugs_involved">
                        </div>
                        <div class="form-group">
                            <label>Vehicles Used:</label>
                            <input type="text" name="vehicles_used">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Armaments:</label>
                            <input type="text" name="armaments">
                        </div>
                        <div class="form-group">
                            <label>Comparison/s During Arrest:</label>
                            <input type="text" name="companions_during_arrest">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Section -->
            <div class="section">
                <div class="section-title">STATUS / CLASSIFICATION</div>
                <div class="section-content">
                    <div class="form-group">
                        <label>Current Status:</label>
                        <select name="status" required>
                            <option value="Under Monitoring">Under Monitoring</option>
                            <option value="Rehabilitation">Rehabilitation</option>
                            <option value="Cleared">Cleared</option>
                            <option value="Arrested">Arrested</option>
                            <option value="Wanted">Wanted</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Additional Information from first image -->
            <div class="section">
                <div class="section-title">ADDITIONAL INFORMATION</div>
                <div class="section-content">
                    <div class="form-group">
                        <label>Name of Company/Organization:</label>
                        <input type="text" name="company_name">
                    </div>
                    <div class="form-group">
                        <label>Address of Company/Organization:</label>
                        <input type="text" name="company_address">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City, State, ZIP:</label>
                            <input type="text" name="company_city">
                        </div>
                        <div class="form-group">
                            <label>Telephone Number:</label>
                            <input type="text" name="company_phone">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Fax Number:</label>
                        <input type="text" name="company_fax">
                    </div>
                    <div class="note">
                        For additional information about this document, please contact the U.S. Department of Justice (DOJ) at 1-800-225-5328.
                    </div>
                    <div class="form-group">
                        <label>Influence by Hispanic or Latino Americans and Other Immigrants:</label>
                        <textarea name="influence_info"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Other Significant Developments:</label>
                        <div style="display: flex; gap: 20px;">
                            <label><input type="radio" name="significant_developments" value="NONE"> NONE</label>
                            <label><input type="radio" name="significant_developments" value="ONE"> ONE</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Recommendation:</label>
                        <input type="text" name="recommendation" value="FOR DELISTING" readonly style="background: #f0f0f0;">
                    </div>
                </div>
            </div>

            <div style="text-align: center;">
                <button type="submit" name="save" class="btn-save">SAVE PROFILE</button>
            </div>
        </form>
    </div>
</body>
</html>