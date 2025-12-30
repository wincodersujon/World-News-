<?php
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
{ 
header('location:dashboard.php');
}
else{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="World News Admin Dashboard">
    <meta name="author" content="World News">
    <title>World News | Dashboard</title>
    
    <!-- App css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Custom Dashboard Styles */
        .dashboard-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 25px 0;
            margin-bottom: 30px;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .dashboard-header h2 {
            margin: 0;
            font-weight: 300;
        }
        
        .dashboard-header p {
            margin: 5px 0 0;
            opacity: 0.8;
        }
        
        .stat-card {
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 25px;
            border: none;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
        
        .stat-card a {
            display: block;
            text-decoration: none;
            color: inherit;
        }
        
        .stat-card .card-body {
            padding: 25px;
            position: relative;
        }
        
        .stat-card .icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 36px;
            opacity: 0.2;
        }
        
        .stat-card h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .stat-card p {
            margin: 0;
            text-transform: uppercase;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .stat-card.categories {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stat-card.subcategories {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .stat-card.news {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        
        .stat-card.trash {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        
        .chart-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            padding: 25px;
            margin-bottom: 25px;
            position: relative;
        }
        
        .chart-wrapper {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .chart-controls {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .chart-btn {
            padding: 6px 12px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .chart-btn:hover {
            background: #f8f9fa;
        }
        
        .chart-btn.active {
            background: #4facfe;
            color: white;
            border-color: #4facfe;
        }
        
        .recent-activity {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            padding: 25px;
        }
        
        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .activity-item {
            padding: 12px 0;
            border-bottom: 1px solid #f1f1f1;
            transition: background 0.3s ease;
        }
        
        .activity-item:hover {
            background: #f8f9fa;
            margin: 0 -10px;
            padding: 12px 10px;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            float: left;
            margin-right: 15px;
            font-size: 16px;
        }
        
        .activity-content {
            overflow: hidden;
        }
        
        .activity-title {
            font-weight: 600;
            margin-bottom: 3px;
            font-size: 14px;
        }
        
        .activity-time {
            font-size: 12px;
            color: #999;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            position: relative;
            padding-bottom: 10px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: #4facfe;
        }
        
        .stats-summary {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .stat-item {
            text-align: center;
            padding: 10px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #4facfe;
        }
        
        .stat-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
        }
        
        .topbar {
            background-color: #2c3e50 !important;
            border-bottom: 1px solid #34495e !important;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1) !important;
        }
        
        .topbar-left {
            background-color: #34495e !important;
        }
        
        .topbar-left .logo span {
            color: #ffffff !important;
        }
        
        .topbar-left .logo i {
            background-color: #3498db !important;
            color: #ffffff !important;
        }
        
        .navbar-default {
            background-color: #2c3e50 !important;
            border: none !important;
        }
        
        .navbar-left .button-menu-mobile {
            color: #ecf0f1 !important;
        }
        
        .navbar-left .button-menu-mobile:hover {
            color: #3498db !important;
        }
        
        .user-link {
            color: #ecf0f1 !important;
        }
        
        .user-link:hover {
            color: #3498db !important;
        }
        
        .user-img {
            border: 2px solid #3498db !important;
        }
        
        .dropdown-menu {
            background-color: #34495e !important;
            border: 1px solid #2c3e50 !important;
        }
        
        .dropdown-menu > li > a {
            color: #ecf0f1 !important;
        }
        
        .dropdown-menu > li > a:hover {
            background-color: #2c3e50 !important;
            color: #3498db !important;
        }
        
        .dropdown-menu h5 {
            color: #ecf0f1 !important;
            border-bottom: 1px solid #2c3e50 !important;
            padding-bottom: 10px !important;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .chart-wrapper {
                height: 250px;
            }
            
            .stats-summary {
                flex-direction: column;
            }
            
            .stat-item {
                margin-bottom: 10px;
            }
            
            .chart-controls {
                justify-content: center;
            }
        }
    </style>
</head>

<body class="fixed-left">
    <!-- Begin page -->
    <div id="wrapper">
        <!-- Top Bar Start -->
        <div class="topbar">
            <!-- LOGO -->
            <div class="topbar-left">
                <a href="dashboard.php" class="logo"><span>WN<span>Admin</span></span><i class="mdi mdi-layers"></i></a>
            </div>
            <!-- Button mobile view to collapse sidebar menu -->
            <?php include('includes/topheader.php');?>
        </div>
        <!-- Top Bar End -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php include('includes/leftsidebar.php');?>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Dashboard</h4>
                                <ol class="breadcrumb p-0 m-0">
                                    <li><a href="">World News</a></li>
                                    <li><a href="">Admin</a></li>
                                    <li class="active">Dashboard</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dashboard Header -->
                    <div class="dashboard-header">
                        <h2>Welcome to World News Admin</h2>
                        <p>Manage your news with ease</p>
                    </div>
                    
                    <!-- Stats Cards -->
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card categories">
                                <a href="manage-categories.php">
                                    <div class="card-body">
                                        <i class="mdi mdi-format-list-bulleted icon"></i>
                                        <p>Categories Listed</p>
                                        <?php 
                                        $query=mysqli_query($con,"select * from tblcategory where Is_Active=1");
                                        $countcat=mysqli_num_rows($query);
                                        ?>
                                        <h3><?php echo htmlentities($countcat);?></h3>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card subcategories">
                                <a href="manage-subcategories.php">
                                    <div class="card-body">
                                        <i class="mdi mdi-layers icon"></i>
                                        <p>Listed Subcategories</p>
                                        <?php 
                                        $query=mysqli_query($con,"select * from tblsubcategory where Is_Active=1");
                                        $countsubcat=mysqli_num_rows($query);
                                        ?>
                                        <h3><?php echo htmlentities($countsubcat);?></h3>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card news">
                                <a href="manage-posts.php">
                                    <div class="card-body">
                                        <i class="mdi mdi-newspaper icon"></i>
                                        <p>Live News</p>
                                        <?php 
                                        $query=mysqli_query($con,"select * from tblposts where Is_Active=1");
                                        $countposts=mysqli_num_rows($query);
                                        ?>
                                        <h3><?php echo htmlentities($countposts);?></h3>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card trash">
                                <a href="trash-posts.php">
                                    <div class="card-body">
                                        <i class="mdi mdi-delete icon"></i>
                                        <p>Trash News</p>
                                        <?php 
                                        $query=mysqli_query($con,"select * from tblposts where Is_Active=0");
                                        $counttrash=mysqli_num_rows($query);
                                        ?>
                                        <h3><?php echo htmlentities($counttrash);?></h3>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Charts and Activity -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="chart-container">
                                <h3 class="section-title">Content Statistics</h3>
                                
                                <!-- Chart Type Selector -->
                                <div class="chart-controls">
                                    <button class="chart-btn active" data-type="bar">Bar Chart</button>
                                    <button class="chart-btn" data-type="pie">Pie Chart</button>
                                    <button class="chart-btn" data-type="doughnut">Doughnut</button>
                                    <button class="chart-btn" data-type="line">Line Chart</button>
                                </div>
                                
                                <!-- Stats Summary -->
                                <div class="stats-summary">
                                    <div class="stat-item">
                                        <div class="stat-value"><?php echo $countcat + $countsubcat + $countposts; ?></div>
                                        <div class="stat-label">Total Active</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-value"><?php echo $counttrash; ?></div>
                                        <div class="stat-label">In Trash</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-value"><?php echo round(($countposts / ($countposts + $counttrash)) * 100, 1); ?>%</div>
                                        <div class="stat-label">Active Rate</div>
                                    </div>
                                </div>
                                
                                <!-- Chart Canvas -->
                                <div class="chart-wrapper">
                                    <canvas id="contentChart"></canvas>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="recent-activity">
                                <h3 class="section-title">Recent Activity</h3>
                                <ul class="activity-list">
                                    <?php
                                    // Get recent posts
                                    $query=mysqli_query($con,"select * from tblposts order by PostingDate desc limit 5");
                                    while($row=mysqli_fetch_array($query)) {
                                    ?>
                                    <li class="activity-item">
                                        <div class="activity-icon bg-primary">
                                            <i class="mdi mdi-newspaper text-white"></i>
                                        </div>
                                        <div class="activity-content">
                                            <div class="activity-title">New post: <?php echo htmlentities($row['PostTitle']); ?></div>
                                            <div class="activity-time"><?php echo date("d M Y, h:i A", strtotime($row['PostingDate'])); ?></div>
                                        </div>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div> <!-- container -->
            </div> <!-- content -->
            <?php include('includes/footer.php');?>
        </div>
        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <!-- jQuery  -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/detect.js"></script>
    <script src="assets/js/fastclick.js"></script>
    <script src="assets/js/jquery.blockUI.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/jquery.scrollTo.min.js"></script>

    <!-- App js -->
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>

    <!-- Chart.js Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get the counts from PHP
            const categoriesCount = <?php echo $countcat; ?>;
            const subcategoriesCount = <?php echo $countsubcat; ?>;
            const newsCount = <?php echo $countposts; ?>;
            const trashCount = <?php echo $counttrash; ?>;
            
            // Chart configuration
            const chartData = {
                labels: ['Categories', 'Subcategories', 'Live News', 'Trash News'],
                datasets: [{
                    label: 'Content Count',
                    data: [categoriesCount, subcategoriesCount, newsCount, trashCount],
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.7)',
                        'rgba(240, 147, 251, 0.7)',
                        'rgba(79, 172, 254, 0.7)',
                        'rgba(67, 233, 123, 0.7)'
                    ],
                    borderColor: [
                        'rgba(102, 126, 234, 1)',
                        'rgba(240, 147, 251, 1)',
                        'rgba(79, 172, 254, 1)',
                        'rgba(67, 233, 123, 1)'
                    ],
                    borderWidth: 2,
                    borderRadius: 5,
                    hoverBackgroundColor: [
                        'rgba(102, 126, 234, 0.9)',
                        'rgba(240, 147, 251, 0.9)',
                        'rgba(79, 172, 254, 0.9)',
                        'rgba(67, 233, 123, 0.9)'
                    ]
                }]
            };
            
            // Common chart options
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed.y || context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            };
            
            // Create the chart
            const ctx = document.getElementById('contentChart').getContext('2d');
            let currentChart = new Chart(ctx, {
                type: 'bar',
                data: chartData,
                options: {
                    ...commonOptions,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                font: {
                                    size: 12
                                }
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 12
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
            
            // Chart type switcher
            document.querySelectorAll('.chart-btn').forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    document.querySelectorAll('.chart-btn').forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Get chart type
                    const chartType = this.dataset.type;
                    
                    // Destroy existing chart
                    currentChart.destroy();
                    
                    // Create new chart with selected type
                    let options = {...commonOptions};
                    
                    if (chartType === 'pie' || chartType === 'doughnut') {
                        // Remove scales for pie/doughnut charts
                        delete options.scales;
                        
                        // Add legend for pie/doughnut
                        options.plugins.legend = {
                            display: true,
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                font: {
                                    size: 12
                                }
                            }
                        };
                    } else if (chartType === 'line') {
                        // Configure line chart
                        options.scales = {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    font: {
                                        size: 12
                                    }
                                },
                                grid: {
                                    display: true,
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 12
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        };
                        
                        // Update dataset for line chart
                        chartData.datasets[0].borderWidth = 3;
                        chartData.datasets[0].tension = 0.4;
                        chartData.datasets[0].fill = true;
                        chartData.datasets[0].backgroundColor = 'rgba(79, 172, 254, 0.1)';
                    } else {
                        // Bar chart options
                        options.scales = {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    font: {
                                        size: 12
                                    }
                                },
                                grid: {
                                    display: true,
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 12
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        };
                        
                        // Reset dataset for bar chart
                        chartData.datasets[0].borderWidth = 2;
                        delete chartData.datasets[0].tension;
                        delete chartData.datasets[0].fill;
                    }
                    
                    // Create new chart
                    currentChart = new Chart(ctx, {
                        type: chartType,
                        data: chartData,
                        options: options
                    });
                });
            });
            
            // Handle window resize for responsiveness
            window.addEventListener('resize', function() {
                currentChart.resize();
            });
        });
    </script>
</body>
</html>
<?php } ?>