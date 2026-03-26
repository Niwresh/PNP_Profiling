<?php
session_start();
include "../../config/database.php";

// Get selected barangay
$selected_barangay = isset($_GET['barangay']) ? $_GET['barangay'] : '';

// Get all barangays with profile counts
$barangay_query = $conn->query("
    SELECT barangay, COUNT(*) as count 
    FROM persons 
    WHERE barangay IS NOT NULL AND barangay != '' 
    GROUP BY barangay 
    ORDER BY barangay
");

// If a barangay is selected, get profiles from that barangay
$profiles = null;
if($selected_barangay) {
    $profiles_query = $conn->prepare("SELECT * FROM persons WHERE barangay = ? ORDER BY last_name ASC");
    $profiles_query->bind_param("s", $selected_barangay);
    $profiles_query->execute();
    $profiles = $profiles_query->get_result();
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
    <link rel="stylesheet" href="../../assets/css/view_profiles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>View Profiles by Barangay | PNP Profiling System</title>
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
        <a href="view_profiles.php" class="active">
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
                <h1><i class="fas fa-map-marker-alt"></i> Profiles by Barangay</h1>
                <p>Select a barangay to view all profiled individuals</p>
            </div>
            <div class="header-right">
                <a href="../profiles/add_profile.php" class="btn-add">
                    <i class="fas fa-user-plus"></i> Add New Profile
                </a>
            </div>
        </div>

        <?php if(!$selected_barangay): ?>
            <!-- Barangay Cards Grid -->
            <div class="barangay-grid">
                <?php if($barangay_query && $barangay_query->num_rows > 0): ?>
                    <?php while($barangay = $barangay_query->fetch_assoc()): ?>
                        <a href="?barangay=<?php echo urlencode($barangay['barangay']); ?>" class="barangay-card">
                            <div class="barangay-icon">
                                <i class="fas fa-location-dot"></i>
                            </div>
                            <div class="barangay-info">
                                <h3><?php echo htmlspecialchars($barangay['barangay']); ?></h3>
                                <p><?php echo $barangay['count']; ?> profile(s)</p>
                            </div>
                            <div class="barangay-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-folder-open"></i>
                        <p>No barangays found</p>
                        <span>Add profiles to see barangay data</span>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Back Button and Barangay Header -->
            <div class="back-button">
                <a href="view_profiles.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Barangay List
                </a>
                <div class="selected-barangay-header">
                    <i class="fas fa-map-marker-alt"></i>
                    <h2><?php echo htmlspecialchars($selected_barangay); ?></h2>
                    <span class="profile-count"><?php echo $profiles ? $profiles->num_rows : 0; ?> profile(s)</span>
                </div>
            </div>

            <!-- Profiles Table -->
            <div class="table-container">
                <div class="table-responsive">
                    <table class="profiles-table" id="profilesTable">
                        <thead>
                            <tr>
                                <th>Profiling ID</th>
                                <th>Full Name</th>
                                <th>Alias</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </thead>
                        <tbody>
                            <?php if($profiles && $profiles->num_rows > 0): ?>
                                <?php while($row = $profiles->fetch_assoc()): ?>
                                <tr id="row-<?php echo $row['id']; ?>">
                                    <td data-label="Profiling ID">
                                        <span class="badge-id"><?php echo htmlspecialchars($row['profiling_id']); ?></span>
                                    </td>
                                    <td data-label="Full Name">
                                        <strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong>
                                    </td>
                                    <td data-label="Alias"><?php echo htmlspecialchars($row['alias'] ?: '—'); ?></td>
                                    <td data-label="Gender">
                                        <span class="gender-badge <?php echo strtolower($row['gender']); ?>">
                                            <i class="fas <?php echo $row['gender'] == 'Male' ? 'fa-mars' : 'fa-venus'; ?>"></i>
                                            <?php echo $row['gender']; ?>
                                        </span>
                                    </td>
                                    <td data-label="Status">
                                        <?php
                                        $status_class = '';
                                        switch($row['status']) {
                                            case 'Under Monitoring':
                                                $status_class = 'status-monitoring';
                                                break;
                                            case 'Rehabilitation':
                                                $status_class = 'status-rehab';
                                                break;
                                            case 'Cleared':
                                                $status_class = 'status-cleared';
                                                break;
                                            case 'Arrested':
                                                $status_class = 'status-arrested';
                                                break;
                                            case 'Wanted':
                                                $status_class = 'status-wanted';
                                                break;
                                        }
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td data-label="Actions" class="actions">
                                        <button class="action-btn view" onclick="viewProfile(<?php echo $row['id']; ?>)" title="View Profile">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="action-btn certificate" onclick="generateCOC(<?php echo $row['id']; ?>)" title="Generate COC">
                                            <i class="fas fa-file-alt"></i>
                                        </button>
                                        <button class="action-btn edit" onclick="editProfile(<?php echo $row['id']; ?>)" title="Edit Profile">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn delete" onclick="deleteProfile(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>')" title="Delete Profile">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="no-results">
                                        <i class="fas fa-folder-open"></i>
                                        <p>No profiles found in <?php echo htmlspecialchars($selected_barangay); ?></p>
                                        <span>Add profiles to this barangay to see them here</span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal for View Profile -->
<div id="viewProfileModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user-circle"></i> Profile Details</h2>
            <div class="modal-actions">
                <button class="modal-btn print" onclick="printProfile()" title="Print Profile">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="modal-btn download" onclick="downloadProfile()" title="Download as PDF">
                    <i class="fas fa-download"></i> Download
                </button>
                <span class="close">&times;</span>
            </div>
        </div>
        <div class="modal-body" id="profileDetails">
            <div class="loading">Loading profile details...</div>
        </div>
    </div>
</div>

<script src="../../assets/js/main.js"></script>
</body>
</html>