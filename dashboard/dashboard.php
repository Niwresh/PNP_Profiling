<?php
session_start();
include "../config/database.php";

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch statistics with error handling
$total = $conn->query("SELECT COUNT(*) as total FROM persons");
$total_count = $total ? $total->fetch_assoc()['total'] : 0;

// Check if created_at column exists, if not use alternative
$has_created_at = false;
$result = $conn->query("SHOW COLUMNS FROM persons LIKE 'created_at'");
if ($result && $result->num_rows > 0) {
    $has_created_at = true;
}

// Fetch recent profiles - check what columns are available
$recent = null;
if ($has_created_at) {
    $recent = $conn->query("SELECT id, first_name, last_name, created_at FROM persons ORDER BY created_at DESC LIMIT 5");
} else {
    // If no created_at, try to get any date column or just get recent by id
    $recent = $conn->query("SELECT id, first_name, last_name FROM persons ORDER BY id DESC LIMIT 5");
}

// Fetch gender distribution
$gender_stats = $conn->query("SELECT gender, COUNT(*) as count FROM persons WHERE gender IS NOT NULL AND gender != '' GROUP BY gender");

// Check if barangay column exists
$has_barangay = false;
$result = $conn->query("SHOW COLUMNS FROM persons LIKE 'barangay'");
if ($result && $result->num_rows > 0) {
    $has_barangay = true;
}

// Fetch barangay distribution if column exists
$barangay_stats = null;
if ($has_barangay) {
    $barangay_stats = $conn->query("SELECT barangay, COUNT(*) as count FROM persons WHERE barangay IS NOT NULL AND barangay != '' GROUP BY barangay ORDER BY count DESC LIMIT 5");
}

// Get today's added profiles (if created_at exists)
$today_count = ['total' => 0];
if ($has_created_at) {
    $today = date('Y-m-d');
    $today_result = $conn->query("SELECT COUNT(*) as total FROM persons WHERE DATE(created_at) = '$today'");
    if ($today_result) {
        $today_count = $today_result->fetch_assoc();
    }
}

// Get active session user
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// Calculate gender statistics
$male = 0;
$female = 0;
if ($gender_stats) {
    while($row = $gender_stats->fetch_assoc()) {
        if(strtolower($row['gender']) == 'male') $male = $row['count'];
        if(strtolower($row['gender']) == 'female') $female = $row['count'];
    }
}
$total_people = $male + $female;
$male_percent = $total_people > 0 ? round(($male / $total_people) * 100) : 0;

// Reset gender_stats pointer for potential reuse
if ($gender_stats) $gender_stats->data_seek(0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../assets/images/PNP logo.png">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>PNP Profiling Dashboard | Philippine National Police</title>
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
        <a href="dashboard.php" class="active">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="../modules/profiles/add_profile.php">
            <i class="fas fa-user-plus"></i>
            <span>Add Profile</span>
        </a>
        <a href="../modules/profiles/view_profiles.php">
            <i class="fas fa-users"></i>
            <span>View Profiles</span>
        </a>
        <a href="../reports/generate_report.php">
            <i class="fas fa-chart-bar"></i>
            <span>Reports</span>
        </a>
        <a href="../logout.php" class="logout">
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
        <!-- Statistics Cards -->
        <div class="dashboard-grid">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-content">
                    <h3>Total Profiled</h3>
                    <div class="number"><?php echo number_format($total_count); ?></div>
                    <div class="trend">
                        <i class="fas fa-chart-line"></i>
                        <span>All time records</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="card-content">
                    <h3>Today's Additions</h3>
                    <div class="number"><?php echo number_format($today_count['total']); ?></div>
                    <div class="trend">
                        <i class="fas fa-clock"></i>
                        <span>Added today</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-venus-mars"></i>
                </div>
                <div class="card-content">
                    <h3>Gender Ratio</h3>
                    <div class="number">
                        <?php echo $male_percent; ?>% Male
                    </div>
                    <div class="trend">
                        <i class="fas fa-chart-pie"></i>
                        <span><?php echo $female; ?> Female / <?php echo $male; ?> Male</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Profiles -->
        <div class="dashboard-row">
            <div class="card full-width">
                <div class="card-header">
                    <h3><i class="fas fa-history"></i> Recent Profiles Added</h3>
                    <a href="../modules/profiles/view_profiles.php" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <?php if($has_created_at): ?>
                                <th>Date Added</th>
                                <?php endif; ?>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($recent && $recent->num_rows > 0): ?>
                                <?php while($row = $recent->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                    <?php if($has_created_at): ?>
                                    <td><?php echo isset($row['created_at']) ? date('M d, Y', strtotime($row['created_at'])) : 'N/A'; ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <a href="../modules/profiles/view_profile.php?id=<?php echo $row['id']; ?>" class="btn-sm btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo $has_created_at ? 4 : 3; ?>" class="text-center">No profiles found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Additional Stats -->
        <div class="dashboard-row">
            <?php if($has_barangay && $barangay_stats && $barangay_stats->num_rows > 0): ?>
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-map-marker-alt"></i> Top Barangays</h3>
                </div>
                <div class="barangay-list">
                    <?php 
                    $barangay_stats->data_seek(0);
                    while($row = $barangay_stats->fetch_assoc()): 
                        $percentage = $total_count > 0 ? ($row['count'] / $total_count) * 100 : 0;
                    ?>
                    <div class="barangay-item">
                        <div class="barangay-name">
                            <i class="fas fa-location-dot"></i>
                            <span><?php echo htmlspecialchars($row['barangay']); ?></span>
                        </div>
                        <div class="barangay-stats">
                            <span class="count"><?php echo $row['count']; ?> persons</span>
                            <div class="progress-bar">
                                <div class="progress" style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-line"></i> System Statistics</h3>
                </div>
                <div class="stats-list">
                    <div class="stat-item">
                        <div class="stat-label">Total Records</div>
                        <div class="stat-value">
                            <?php echo number_format($total_count); ?> profiles
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">Database Size</div>
                        <div class="stat-value">
                            <?php
                            $size_query = $conn->query("SHOW TABLE STATUS LIKE 'persons'");
                            if($size_query && $size_query->num_rows > 0) {
                                $row = $size_query->fetch_assoc();
                                $size = ($row['Data_length'] + $row['Index_length']);
                                echo round($size / 1024, 2) . " KB";
                            } else {
                                echo "N/A";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">System Status</div>
                        <div class="stat-value">
                            <i class="fas fa-circle" style="color: #27ae60; font-size: 12px;"></i>
                            Operational
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> Philippine National Police Profiling System. All rights reserved.</p>
        <p>Version 2.0 | Secured System</p>
    </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>