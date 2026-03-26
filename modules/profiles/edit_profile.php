<?php
session_start();
include "../../config/database.php";

// Check if ID is provided
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Invalid profile ID.";
    header("Location: view_profiles.php");
    exit();
}

$id = $_GET['id'];

// Get profile data
$profile_query = $conn->prepare("SELECT * FROM persons WHERE id = ?");
$profile_query->bind_param("i", $id);
$profile_query->execute();
$result = $profile_query->get_result();
$profile = $result->fetch_assoc();

if(!$profile) {
    $_SESSION['error'] = "Profile not found.";
    header("Location: view_profiles.php");
    exit();
}

// Parse additional data if exists
$additional_data = [];
if($profile['additional_data']) {
    $additional_data = json_decode($profile['additional_data'], true);
}

// Handle form submission
$error_message = '';
$success_message = '';

if(isset($_POST['update'])) {
    // Get form data
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $alias = mysqli_real_escape_string($conn, $_POST['alias']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $birthdate = !empty($_POST['birthdate']) ? $_POST['birthdate'] : null;
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $barangay = mysqli_real_escape_string($conn, $_POST['barangay']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Additional data
    $additional_data_updated = [
        'age' => mysqli_real_escape_string($conn, $_POST['age'] ?? ''),
        'pob' => mysqli_real_escape_string($conn, $_POST['pob'] ?? ''),
        'civil_status' => mysqli_real_escape_string($conn, $_POST['civil_status'] ?? ''),
        'citizenship' => mysqli_real_escape_string($conn, $_POST['citizenship'] ?? ''),
        'religion' => mysqli_real_escape_string($conn, $_POST['religion'] ?? ''),
        'educational_attainment' => mysqli_real_escape_string($conn, $_POST['educational_attainment'] ?? ''),
        'occupation' => mysqli_real_escape_string($conn, $_POST['occupation'] ?? ''),
        'company_office' => mysqli_real_escape_string($conn, $_POST['company_office'] ?? ''),
        'technical_skills' => mysqli_real_escape_string($conn, $_POST['technical_skills'] ?? ''),
        'ethnic_group' => mysqli_real_escape_string($conn, $_POST['ethnic_group'] ?? ''),
        'language_dialect' => mysqli_real_escape_string($conn, $_POST['language_dialect'] ?? ''),
        'provincial_address' => mysqli_real_escape_string($conn, $_POST['provincial_address'] ?? ''),
        'height' => mysqli_real_escape_string($conn, $_POST['height'] ?? ''),
        'weight' => mysqli_real_escape_string($conn, $_POST['weight'] ?? ''),
        'eyes_color' => mysqli_real_escape_string($conn, $_POST['eyes_color'] ?? ''),
        'hair_color' => mysqli_real_escape_string($conn, $_POST['hair_color'] ?? ''),
        'complexion' => mysqli_real_escape_string($conn, $_POST['complexion'] ?? ''),
        'distinguishing_marks' => mysqli_real_escape_string($conn, $_POST['distinguishing_marks'] ?? ''),
        'built' => mysqli_real_escape_string($conn, $_POST['built'] ?? ''),
        'group_affiliation' => mysqli_real_escape_string($conn, $_POST['group_affiliation'] ?? ''),
        'position' => mysqli_real_escape_string($conn, $_POST['position'] ?? ''),
        'previous_arrest_record' => mysqli_real_escape_string($conn, $_POST['previous_arrest_record'] ?? ''),
        'specific_charge' => mysqli_real_escape_string($conn, $_POST['specific_charge'] ?? ''),
        'date_time_place_arrest' => mysqli_real_escape_string($conn, $_POST['date_time_place_arrest'] ?? ''),
        'arresting_officer' => mysqli_real_escape_string($conn, $_POST['arresting_officer'] ?? ''),
        'arresting_officer_unit' => mysqli_real_escape_string($conn, $_POST['arresting_officer_unit'] ?? ''),
        'father_name' => mysqli_real_escape_string($conn, $_POST['father_name'] ?? ''),
        'father_address' => mysqli_real_escape_string($conn, $_POST['father_address'] ?? ''),
        'father_dob' => !empty($_POST['father_dob']) ? $_POST['father_dob'] : null,
        'father_pob' => mysqli_real_escape_string($conn, $_POST['father_pob'] ?? ''),
        'father_age' => mysqli_real_escape_string($conn, $_POST['father_age'] ?? ''),
        'father_occupation' => mysqli_real_escape_string($conn, $_POST['father_occupation'] ?? ''),
        'mother_name' => mysqli_real_escape_string($conn, $_POST['mother_name'] ?? ''),
        'mother_address' => mysqli_real_escape_string($conn, $_POST['mother_address'] ?? ''),
        'mother_dob' => !empty($_POST['mother_dob']) ? $_POST['mother_dob'] : null,
        'mother_pob' => mysqli_real_escape_string($conn, $_POST['mother_pob'] ?? ''),
        'mother_age' => mysqli_real_escape_string($conn, $_POST['mother_age'] ?? ''),
        'mother_occupation' => mysqli_real_escape_string($conn, $_POST['mother_occupation'] ?? ''),
        'spouse_name' => mysqli_real_escape_string($conn, $_POST['spouse_name'] ?? ''),
        'spouse_age' => mysqli_real_escape_string($conn, $_POST['spouse_age'] ?? ''),
        'spouse_occupation' => mysqli_real_escape_string($conn, $_POST['spouse_occupation'] ?? ''),
        'spouse_address' => mysqli_real_escape_string($conn, $_POST['spouse_address'] ?? ''),
        'drugs_involved' => mysqli_real_escape_string($conn, $_POST['drugs_involved'] ?? ''),
        'vehicles_used' => mysqli_real_escape_string($conn, $_POST['vehicles_used'] ?? ''),
        'armaments' => mysqli_real_escape_string($conn, $_POST['armaments'] ?? ''),
        'companions_during_arrest' => mysqli_real_escape_string($conn, $_POST['companions_during_arrest'] ?? '')
    ];
    
    $additional_json = json_encode($additional_data_updated);
    
    // Update query
    $update_query = $conn->prepare("UPDATE persons SET 
        first_name = ?, 
        last_name = ?, 
        alias = ?, 
        gender = ?, 
        birthdate = ?, 
        address = ?, 
        barangay = ?, 
        status = ?,
        additional_data = ?
        WHERE id = ?");
    
    $update_query->bind_param("sssssssssi", 
        $first_name, 
        $last_name, 
        $alias, 
        $gender, 
        $birthdate, 
        $address, 
        $barangay, 
        $status,
        $additional_json,
        $id
    );
    
    if($update_query->execute()) {
        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: view_profiles.php");
        exit();
    } else {
        $error_message = "Error updating profile: " . $conn->error;
    }
}

// Get active session user
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// Barangay list
$barangays = [
    'Agusan Canyon', 'Alae', 'Dahilayan', 'Dalirig', 'Damilag', 'Dicklum',
    'Guilang-guilang', 'Kalugmanan', 'Lindaban', 'Lurugan', 'Manolo Fortich Poblacion',
    'Mambatangan', 'Mampayag', 'Minsuro', 'Mantibugao', 'Sankanan', 'San Miguel',
    'Santo Niño', 'Tankulan', 'Ticala'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../assets/images/PNP logo.png">
    <link rel="stylesheet" href="../../assets/css/edit_profile.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Edit Profile | PNP Profiling System</title>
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
        <a href="../profiles/add_profile.php">
            <i class="fas fa-user-plus"></i>
            <span>Add Profile</span>
        </a>
        <a href="view_profiles.php">
            <i class="fas fa-users"></i>
            <span>View Profiles</span>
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
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-left">
                <h1><i class="fas fa-edit"></i> Edit Profile</h1>
                <p>Update profile information for <strong><?php echo htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']); ?></strong></p>
            </div>
            <div class="header-right">
                <a href="view_profiles.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Profiles
                </a>
            </div>
        </div>

        <?php if($error_message): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="edit-form" id="editForm">
            <!-- Basic Information Section -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-user"></i>
                    Basic Information
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Profiling ID</label>
                            <input type="text" value="<?php echo htmlspecialchars($profile['profiling_id']); ?>" disabled class="disabled-input">
                            <small class="form-text">ID cannot be changed</small>
                        </div>
                        <div class="form-group">
                            <label>First Name *</label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($profile['first_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name *</label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($profile['last_name']); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Alias/Nickname</label>
                            <input type="text" name="alias" value="<?php echo htmlspecialchars($profile['alias']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Gender *</label>
                            <select name="gender" required>
                                <option value="Male" <?php echo $profile['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo $profile['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" name="birthdate" value="<?php echo $profile['birthdate']; ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" name="age" value="<?php echo htmlspecialchars($additional_data['age'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Place of Birth</label>
                            <input type="text" name="pob" value="<?php echo htmlspecialchars($additional_data['pob'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Civil Status</label>
                            <select name="civil_status">
                                <option value="">Select Status</option>
                                <option value="Single" <?php echo ($additional_data['civil_status'] ?? '') == 'Single' ? 'selected' : ''; ?>>Single</option>
                                <option value="Married" <?php echo ($additional_data['civil_status'] ?? '') == 'Married' ? 'selected' : ''; ?>>Married</option>
                                <option value="Divorced" <?php echo ($additional_data['civil_status'] ?? '') == 'Divorced' ? 'selected' : ''; ?>>Divorced</option>
                                <option value="Widowed" <?php echo ($additional_data['civil_status'] ?? '') == 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
                                <option value="Separated" <?php echo ($additional_data['civil_status'] ?? '') == 'Separated' ? 'selected' : ''; ?>>Separated</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Citizenship</label>
                            <input type="text" name="citizenship" value="<?php echo htmlspecialchars($additional_data['citizenship'] ?? ''); ?>" placeholder="e.g., Filipino">
                        </div>
                        <div class="form-group">
                            <label>Religion</label>
                            <input type="text" name="religion" value="<?php echo htmlspecialchars($additional_data['religion'] ?? ''); ?>" placeholder="Enter religion">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Information -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-map-marker-alt"></i>
                    Address Information
                </div>
                <div class="section-content">
                    <div class="form-group">
                        <label>Present Address</label>
                        <textarea name="address" rows="2"><?php echo htmlspecialchars($profile['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Barangay *</label>
                            <select name="barangay" required>
                                <option value="">Select Barangay</option>
                                <?php foreach($barangays as $barangay): ?>
                                    <option value="<?php echo $barangay; ?>" <?php echo ($profile['barangay'] ?? '') == $barangay ? 'selected' : ''; ?>>
                                        <?php echo $barangay; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Provincial Address</label>
                            <select name="provincial_address">
                                <option value="">Select Province</option>
                                <option value="Bukidnon" <?php echo ($additional_data['provincial_address'] ?? '') == 'Bukidnon' ? 'selected' : ''; ?>>Bukidnon</option>
                                <option value="Misamis Oriental" <?php echo ($additional_data['provincial_address'] ?? '') == 'Misamis Oriental' ? 'selected' : ''; ?>>Misamis Oriental</option>
                                <option value="Misamis Occidental" <?php echo ($additional_data['provincial_address'] ?? '') == 'Misamis Occidental' ? 'selected' : ''; ?>>Misamis Occidental</option>
                                <option value="Lanao del Norte" <?php echo ($additional_data['provincial_address'] ?? '') == 'Lanao del Norte' ? 'selected' : ''; ?>>Lanao del Norte</option>
                                <option value="Lanao del Sur" <?php echo ($additional_data['provincial_address'] ?? '') == 'Lanao del Sur' ? 'selected' : ''; ?>>Lanao del Sur</option>
                                <option value="Cotabato" <?php echo ($additional_data['provincial_address'] ?? '') == 'Cotabato' ? 'selected' : ''; ?>>Cotabato</option>
                                <option value="Agusan del Sur" <?php echo ($additional_data['provincial_address'] ?? '') == 'Agusan del Sur' ? 'selected' : ''; ?>>Agusan del Sur</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Physical Characteristics -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-ruler-combined"></i>
                    Physical Characteristics
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Height (ft/in)</label>
                            <input type="text" name="height" value="<?php echo htmlspecialchars($additional_data['height'] ?? ''); ?>" placeholder="e.g., 5'5&quot;">
                        </div>
                        <div class="form-group">
                            <label>Weight (kg)</label>
                            <input type="number" name="weight" value="<?php echo htmlspecialchars($additional_data['weight'] ?? ''); ?>" placeholder="Enter weight in kg">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Eyes Color</label>
                            <select name="eyes_color">
                                <option value="">Select Eye Color</option>
                                <option value="Black" <?php echo ($additional_data['eyes_color'] ?? '') == 'Black' ? 'selected' : ''; ?>>Black</option>
                                <option value="Brown" <?php echo ($additional_data['eyes_color'] ?? '') == 'Brown' ? 'selected' : ''; ?>>Brown</option>
                                <option value="Dark Brown" <?php echo ($additional_data['eyes_color'] ?? '') == 'Dark Brown' ? 'selected' : ''; ?>>Dark Brown</option>
                                <option value="Light Brown" <?php echo ($additional_data['eyes_color'] ?? '') == 'Light Brown' ? 'selected' : ''; ?>>Light Brown</option>
                                <option value="Hazel" <?php echo ($additional_data['eyes_color'] ?? '') == 'Hazel' ? 'selected' : ''; ?>>Hazel</option>
                                <option value="Blue" <?php echo ($additional_data['eyes_color'] ?? '') == 'Blue' ? 'selected' : ''; ?>>Blue</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Hair Color</label>
                            <select name="hair_color">
                                <option value="">Select Hair Color</option>
                                <option value="Black" <?php echo ($additional_data['hair_color'] ?? '') == 'Black' ? 'selected' : ''; ?>>Black</option>
                                <option value="Brown" <?php echo ($additional_data['hair_color'] ?? '') == 'Brown' ? 'selected' : ''; ?>>Brown</option>
                                <option value="Dark Brown" <?php echo ($additional_data['hair_color'] ?? '') == 'Dark Brown' ? 'selected' : ''; ?>>Dark Brown</option>
                                <option value="Blonde" <?php echo ($additional_data['hair_color'] ?? '') == 'Blonde' ? 'selected' : ''; ?>>Blonde</option>
                                <option value="Gray" <?php echo ($additional_data['hair_color'] ?? '') == 'Gray' ? 'selected' : ''; ?>>Gray</option>
                                <option value="White" <?php echo ($additional_data['hair_color'] ?? '') == 'White' ? 'selected' : ''; ?>>White</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Complexion</label>
                            <input type="text" name="complexion" value="<?php echo htmlspecialchars($additional_data['complexion'] ?? ''); ?>" placeholder="e.g., Fair, Dark, Medium">
                        </div>
                        <div class="form-group">
                            <label>Built</label>
                            <select name="built">
                                <option value="">Select Built</option>
                                <option value="Small" <?php echo ($additional_data['built'] ?? '') == 'Small' ? 'selected' : ''; ?>>Small</option>
                                <option value="Medium" <?php echo ($additional_data['built'] ?? '') == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="Large" <?php echo ($additional_data['built'] ?? '') == 'Large' ? 'selected' : ''; ?>>Large</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Distinguishing Marks/Tattoo</label>
                        <textarea name="distinguishing_marks" rows="2" placeholder="Any visible marks, scars, or tattoos"><?php echo htmlspecialchars($additional_data['distinguishing_marks'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Occupation & Education -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-briefcase"></i>
                    Occupation & Education
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Occupation/Profession</label>
                            <input type="text" name="occupation" value="<?php echo htmlspecialchars($additional_data['occupation'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Company/Office</label>
                            <input type="text" name="company_office" value="<?php echo htmlspecialchars($additional_data['company_office'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Educational Attainment</label>
                            <input type="text" name="educational_attainment" value="<?php echo htmlspecialchars($additional_data['educational_attainment'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Technical Skills</label>
                            <input type="text" name="technical_skills" value="<?php echo htmlspecialchars($additional_data['technical_skills'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-chart-line"></i>
                    Status / Classification
                </div>
                <div class="section-content">
                    <div class="form-group">
                        <label>Current Status *</label>
                        <select name="status" required>
                            <option value="Under Monitoring" <?php echo $profile['status'] == 'Under Monitoring' ? 'selected' : ''; ?>>Under Monitoring</option>
                            <option value="Rehabilitation" <?php echo $profile['status'] == 'Rehabilitation' ? 'selected' : ''; ?>>Rehabilitation</option>
                            <option value="Cleared" <?php echo $profile['status'] == 'Cleared' ? 'selected' : ''; ?>>Cleared</option>
                            <option value="Arrested" <?php echo $profile['status'] == 'Arrested' ? 'selected' : ''; ?>>Arrested</option>
                            <option value="Wanted" <?php echo $profile['status'] == 'Wanted' ? 'selected' : ''; ?>>Wanted</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Group/Gang Affiliation</label>
                            <input type="text" name="group_affiliation" value="<?php echo htmlspecialchars($additional_data['group_affiliation'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Position/Role</label>
                            <input type="text" name="position" value="<?php echo htmlspecialchars($additional_data['position'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="view_profiles.php" class="btn-cancel">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" name="update" class="btn-update">
                    <i class="fas fa-save"></i> Update Profile
                </button>
            </div>
        </form>
    </div>
</div>

<script src="../../assets/js/main.js"></script>
<script>
// Update date and time
function updateDateTime() {
    const dateTimeElement = document.getElementById('currentDateTime');
    if(dateTimeElement) {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        dateTimeElement.textContent = now.toLocaleDateString('en-US', options);
    }
}
updateDateTime();
setInterval(updateDateTime, 1000);

// Sidebar toggle
const toggleBtn = document.getElementById('menu-toggle');
const sidebar = document.getElementById('sidebar');
const mainContent = document.querySelector('.main-content');

if(toggleBtn && sidebar) {
    const sidebarState = localStorage.getItem('sidebarCollapsed');
    if(sidebarState === 'true') {
        sidebar.classList.add('collapsed');
        if(mainContent) mainContent.style.marginLeft = '70px';
    }
    
    toggleBtn.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        const isCollapsed = sidebar.classList.contains('collapsed');
        localStorage.setItem('sidebarCollapsed', isCollapsed);
        if(mainContent) {
            mainContent.style.marginLeft = isCollapsed ? '70px' : '260px';
        }
    });
}
</script>

</body>
</html>