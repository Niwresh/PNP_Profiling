<?php
session_start();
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
    
    // Status
    $status = $_POST['status'];
    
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
        echo "<div class='alert alert-success'>
                <i class='fas fa-check-circle'></i>
                Profile Successfully Added! 
                <strong>ID: $pid</strong>
              </div>";
    } else {
        echo "<div class='alert alert-danger'>
                <i class='fas fa-exclamation-triangle'></i>
                Error: " . $conn->error . "
              </div>";
    }
}

// Get active session user
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../assets/images/PNP logo.png">
    <link rel="stylesheet" href="../../assets/css/add_profile.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Add Profile | PNP Biographical Profile Form | Manolo Fortich Police Station</title>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>PNP Profiling</span>
        </div>
        <button class="menu-toggle" id="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    <div class="sidebar-menu">
        <a href="../../dashboard/dashboard.php">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="add_profile.php" class="active">
            <i class="fas fa-user-plus"></i>
            <span>Add Profile</span>
        </a>
        <a href="../profiles/view_profiles.php">
            <i class="fas fa-users"></i>
            <span>View Profiles</span>
        </a>
        <a href="../../reports/generate_report.php">
            <i class="fas fa-chart-bar"></i>
            <span>Reports</span>
        </a>
        <a href="../../logout.php" class="logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="top-bar">
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
        </div>
        <div class="date-time" id="currentDateTime"></div>
    </div>

    <div class="container">
        <!-- Header with Police Seal and Logo -->
        <div class="header">
            <div class="header-content">
                <div class="police-badge">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="header-text">
                    <h1>Republic of the Philippines</h1>
                    <h2>PHILIPPINE NATIONAL POLICE</h2>
                    <h3>BUKIDNON POLICE PROVINCIAL OFFICE</h3>
                    <h4>MANOLO FORTICH POLICE STATION</h4>
                    <p>Poblacion, Manolo Fortich, Bukidnon, 8703</p>
                    <p class="phone"><i class="fas fa-phone-alt"></i> (088) 228-2244 | <i class="fas fa-envelope"></i> mfs.pnp@pgmail.com</p>
                </div>
            </div>
            <div class="form-title">
                <h2>BIOGRAPHICAL PROFILE FORM</h2>
                <p>PNP Form No. 2024-001 | Personal Data Sheet</p>
            </div>
        </div>

        <form method="POST" id="profileForm">
            <!-- Section I: Personal Data -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-user"></i>
                    I. PERSONAL DATA
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-user-tag"></i> First Name *</label>
                            <input type="text" name="first_name" required placeholder="Enter first name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user-tag"></i> Last Name *</label>
                            <input type="text" name="last_name" required placeholder="Enter last name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user-secret"></i> Alias/Nickname</label>
                            <input type="text" name="alias" placeholder="Enter alias if any">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-users"></i> Group/Gang Affiliation</label>
                            <input type="text" name="group_affiliation" placeholder="Enter group affiliation">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user-graduate"></i> Position/Role</label>
                            <select name="position">
                                <option value="">Select Position</option>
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
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Age</label>
                            <input type="number" name="age" placeholder="Enter age">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-venus-mars"></i> Sex *</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-birthday-cake"></i> Date of Birth</label>
                            <input type="date" name="birthdate">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Place of Birth</label>
                            <input type="text" name="pob" placeholder="Enter place of birth">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-graduation-cap"></i> Educational Attainment</label>
                            <input type="text" name="educational_attainment" placeholder="Highest educational level">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-briefcase"></i> Occupation/Profession</label>
                            <input type="text" name="occupation" placeholder="Current occupation">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-building"></i> Company/Office</label>
                            <input type="text" name="company_office" placeholder="Company name">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-tools"></i> Technical Skills</label>
                            <input type="text" name="technical_skills" placeholder="Special skills/training">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-globe"></i> Ethnic Group</label>
                            <input type="text" name="ethnic_group" placeholder="Ethnic affiliation">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-language"></i> Language/Dialect</label>
                            <input type="text" name="language_dialect" placeholder="Spoken languages">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-home"></i> Present Address</label>
                            <textarea name="present_address" placeholder="Complete present address"></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-map-pin"></i> Provincial Address</label>
                            <select name="provincial_address">
                                <option value="">Select Province</option>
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
                            <label><i class="fas fa-location-dot"></i> Barangay (Manolo Fortich) *</label>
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
                            <label><i class="fas fa-heart"></i> Civil Status</label>
                            <select name="civil_status">
                                <option value="">Select Status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                                <option value="Separated">Separated</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-passport"></i> Citizenship</label>
                            <input type="text" name="citizenship" placeholder="e.g., Filipino">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-church"></i> Religion</label>
                            <div class="religion-group">
                                <select name="religion_select" id="religion_select">
                                    <option value="">-- Select Religion --</option>
                                    <option value="Roman Catholic">Roman Catholic</option>
                                    <option value="Iglesia ni Cristo (INC)">Iglesia ni Cristo (INC)</option>
                                    <option value="Muslim/Islam">Muslim/Islam</option>
                                    <option value="Seventh-day Adventist">Seventh-day Adventist</option>
                                    <option value="Born Again Christian">Born Again Christian</option>
                                    <option value="Jehovah's Witnesses">Jehovah's Witnesses</option>
                                    <option value="Philippine Independent Church (Aglipayan)">Philippine Independent Church (Aglipayan)</option>
                                    <option value="UCCP">UCCP (United Church of Christ)</option>
                                    <option value="Baptist">Baptist</option>
                                    <option value="Mormon (LDS)">Mormon (LDS)</option>
                                    <option value="Other">-- Other (type below) --</option>
                                </select>
                                <input type="text" name="religion" id="religion_manual" placeholder="Or type religion here">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-ruler"></i> Height (ft/in)</label>
                            <input type="text" name="height" placeholder="e.g., 5'5&quot;">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-weight-hanging"></i> Weight (kg)</label>
                            <input type="number" name="weight" placeholder="Enter weight in kg">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-eye"></i> Eyes Color</label>
                            <select name="eyes_color">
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
                            <label><i class="fas fa-hand-peace"></i> Hair Color</label>
                            <select name="hair_color">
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

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-palette"></i> Complexion</label>
                            <input type="text" name="complexion" placeholder="e.g., Fair, Dark, Medium">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-tattoo"></i> Distinguishing Marks/Tattoo</label>
                            <textarea name="distinguishing_marks" placeholder="Any visible marks, scars, or tattoos"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-user-friends"></i> Built</label>
                        <div class="radio-group">
                            <label><input type="radio" name="built" value="Small"> Small</label>
                            <label><input type="radio" name="built" value="Medium"> Medium</label>
                            <label><input type="radio" name="built" value="Large"> Large</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Arrest Information -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-gavel"></i>
                    ARREST INFORMATION
                </div>
                <div class="section-content">
                    <div class="form-group">
                        <label><i class="fas fa-file-alt"></i> Previous Arrest Record</label>
                        <textarea name="previous_arrest_record" placeholder="List any previous arrests"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-balance-scale"></i> Specific Charge</label>
                            <input type="text" name="specific_charge" placeholder="Nature of charge">
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Date/Time/Place of Arrest</label>
                        <textarea name="date_time_place_arrest" placeholder="When and where the arrest took place"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-user-shield"></i> Name of Arresting Officer</label>
                            <input type="text" name="arresting_officer" placeholder="Full name of arresting officer">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-building"></i> Unit/Office of Arresting Officer</label>
                            <input type="text" name="arresting_officer_unit" placeholder="Police station/unit">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section II: Family Background -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-family"></i>
                    II. FAMILY BACKGROUND
                </div>
                <div class="section-content">
                    <div class="family-grid">
                        <div class="family-card">
                            <h4><i class="fas fa-user-tie"></i> Father's Information</h4>
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="father_name" placeholder="Father's full name">
                            </div>
                            <div class="form-group">
                                <label>Known Address</label>
                                <input type="text" name="father_address" placeholder="Current address">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Date of Birth</label>
                                    <input type="date" name="father_dob">
                                </div>
                                <div class="form-group">
                                    <label>Place of Birth</label>
                                    <input type="text" name="father_pob" placeholder="Place of birth">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Age</label>
                                    <input type="number" name="father_age" placeholder="Age">
                                </div>
                                <div class="form-group">
                                    <label>Occupation</label>
                                    <input type="text" name="father_occupation" placeholder="Occupation">
                                </div>
                            </div>
                        </div>

                        <div class="family-card">
                            <h4><i class="fas fa-user-female"></i> Mother's Information</h4>
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="mother_name" placeholder="Mother's full name">
                            </div>
                            <div class="form-group">
                                <label>Known Address</label>
                                <input type="text" name="mother_address" placeholder="Current address">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Date of Birth</label>
                                    <input type="date" name="mother_dob">
                                </div>
                                <div class="form-group">
                                    <label>Place of Birth</label>
                                    <input type="text" name="mother_pob" placeholder="Place of birth">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Age</label>
                                    <input type="number" name="mother_age" placeholder="Age">
                                </div>
                                <div class="form-group">
                                    <label>Occupation</label>
                                    <input type="text" name="mother_occupation" placeholder="Occupation">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="spouse-section">
                        <h4><i class="fas fa-heart"></i> Spouse Information</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Spouse Name</label>
                                <input type="text" name="spouse_name" placeholder="Spouse's full name">
                            </div>
                            <div class="form-group">
                                <label>Age</label>
                                <input type="text" name="spouse_age" placeholder="Age">
                            </div>
                            <div class="form-group">
                                <label>Occupation</label>
                                <input type="text" name="spouse_occupation" placeholder="Occupation">
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" name="spouse_address" placeholder="Current address">
                            </div>
                        </div>
                    </div>

                    <h4><i class="fas fa-children"></i> Siblings Information</h4>
                    <div class="table-responsive">
                        <table class="siblings-table">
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
                                    <td><input type="text" name="sibling1_name" placeholder="Sibling name"></td>
                                    <td><input type="text" name="sibling1_age" placeholder="Age"></td>
                                    <td><input type="text" name="sibling1_occupation" placeholder="Occupation"></td>
                                    <td><input type="text" name="sibling1_status" placeholder="Status"></td>
                                    <td><input type="text" name="sibling1_address" placeholder="Address"></td>
                                </tr>
                                <tr>
                                    <td><input type="text" name="sibling2_name" placeholder="Sibling name"></td>
                                    <td><input type="text" name="sibling2_age" placeholder="Age"></td>
                                    <td><input type="text" name="sibling2_occupation" placeholder="Occupation"></td>
                                    <td><input type="text" name="sibling2_status" placeholder="Status"></td>
                                    <td><input type="text" name="sibling2_address" placeholder="Address"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section III: Tactical Information -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-skull"></i>
                    III. TACTICAL INFORMATION
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-capsules"></i> Drugs Involved</label>
                            <input type="text" name="drugs_involved" placeholder="Type of drugs involved">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-car"></i> Vehicles Used</label>
                            <input type="text" name="vehicles_used" placeholder="Vehicles used in activities">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-gun"></i> Armaments</label>
                            <input type="text" name="armaments" placeholder="Weapons used">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-users"></i> Companions During Arrest</label>
                            <input type="text" name="companions_during_arrest" placeholder="Names of companions">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Section -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-chart-line"></i>
                    STATUS / CLASSIFICATION
                </div>
                <div class="section-content">
                    <div class="form-group">
                        <label>Current Status *</label>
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

            <!-- Additional Information -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-info-circle"></i>
                    ADDITIONAL INFORMATION
                </div>
                <div class="section-content">
                    <div class="form-group">
                        <label>Name of Company/Organization</label>
                        <input type="text" name="company_name" placeholder="Company or organization name">
                    </div>
                    <div class="form-group">
                        <label>Address of Company/Organization</label>
                        <input type="text" name="company_address" placeholder="Company address">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City, State, ZIP</label>
                            <input type="text" name="company_city" placeholder="City, State, ZIP">
                        </div>
                        <div class="form-group">
                            <label>Telephone Number</label>
                            <input type="text" name="company_phone" placeholder="Contact number">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Fax Number</label>
                        <input type="text" name="company_fax" placeholder="Fax number">
                    </div>
                    <div class="note">
                        <i class="fas fa-info-circle"></i>
                        For additional information about this document, please contact the PNP Manolo Fortich Police Station at (088) 228-2244.
                    </div>
                    <div class="form-group">
                        <label>Influence by Hispanic or Latino Americans and Other Immigrants</label>
                        <textarea name="influence_info" placeholder="Any cultural influences"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Other Significant Developments</label>
                        <div class="radio-group">
                            <label><input type="radio" name="significant_developments" value="NONE"> NONE</label>
                            <label><input type="radio" name="significant_developments" value="ONE"> ONE</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Recommendation</label>
                        <input type="text" name="recommendation" value="FOR DELISTING" readonly>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="reset" class="btn-reset">
                    <i class="fas fa-undo-alt"></i> Reset Form
                </button>
                <button type="submit" name="save" class="btn-save">
                    <i class="fas fa-save"></i> Save Profile
                </button>
            </div>
        </form>
    </div>
</div>

<script src="../../assets/js/main.js"></script>
</body>
</html>