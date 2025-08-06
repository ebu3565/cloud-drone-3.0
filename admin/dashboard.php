<?php
// Add this at the VERY TOP of your dashboard.php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login_page.php");
    exit();
}

// Then your existing includes yes
require_once __DIR__ . '/includes/login.inc.php';
require_once __DIR__ . '/includes/admin_db.inc.php'; 
require_once __DIR__ . '/includes/admin_model.inc.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud Drone - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        
        .sidebar {
            background-color: var(--primary-color);
            color: white;
            height: 100vh;
            position: fixed;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 5px;
            margin: 5px 0;
            transition: all 0.2s;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border: none;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--secondary-color);
        }
        
        .stat-card .stat-label {
            color: var(--dark-color);
            font-size: 0.9rem;
        }
        
        .emergency-alert {
            background-color: #fff3cd;
            border-left: 5px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table th {
            background-color: var(--primary-color);
            color: white;
        }
        
        .badge-emergency {
            background-color: var(--accent-color);
        }
        
        .badge-pending {
            background-color: #f39c12;
        }
        
        .badge-completed {
            background-color: #27ae60;
        }
        
        .map-container {
            height: 300px;
            border-radius: 10px;
            overflow: hidden;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3" id="sidebar">
            <div class="d-flex align-items-center mb-4">
                <img src="https://via.placeholder.com/40" alt="Logo" class="me-2">
                <h4 class="m-0">Cloud Drone</h4>
            </div>
            <hr>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#dashboard" data-bs-toggle="tab">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#emergencies" data-bs-toggle="tab">
                        <i class="bi bi-exclamation-triangle"></i> Emergency Requests
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#drones" data-bs-toggle="tab">
                        <i class="bi bi-drone"></i> Drone Management
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#volunteers" data-bs-toggle="tab">
                        <i class="bi bi-people"></i> Volunteers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#forecasts" data-bs-toggle="tab">
                        <i class="bi bi-cloud-sun"></i> Disaster Forecasts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#users" data-bs-toggle="tab">
                        <i class="bi bi-person-lines-fill"></i> User Management
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#reviews" data-bs-toggle="tab">
                        <i class="bi bi-chat-left-text"></i> User Reviews
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#donations" data-bs-toggle="tab">
                        <i class="bi bi-cash-coin"></i> Donations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#settings" data-bs-toggle="tab">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Admin Dashboard</h2>
                <div>
                    <span class="me-3">Welcome, Admin</span>
                    <div class="dropdown d-inline-block">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Emergency Alert -->
            <div class="emergency-alert d-flex justify-content-between align-items-center">
                <div>
                    <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>URGENT:</strong> 
                    New flood warning detected in Dhaka district. 3 emergency requests received in last 15 minutes.
                </div>
                <button class="btn btn-sm btn-danger">View Details</button>
            </div>

            <div class="tab-content">
                <!-- Dashboard Tab -->
                <div class="tab-pane active" id="dashboard">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-value">24</div>
                                <div class="stat-label">Active Emergencies</div>
                                <small class="text-muted">+5 from yesterday</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-value">18</div>
                                <div class="stat-label">Drones Deployed</div>
                                <small class="text-muted">3 available</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-value">42</div>
                                <div class="stat-label">Active Volunteers</div>
                                <small class="text-muted">12 on assignment</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-value">$12,450</div>
                                <div class="stat-label">Recent Donations</div>
                                <small class="text-muted">+$2,150 this week</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Recent Emergency Requests</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Type</th>
                                                    <th>Location</th>
                                                    <th>Status</th>
                                                    <th>Time</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>#ER-1052</td>
                                                    <td>Rescue</td>
                                                    <td>Dhaka, Mirpur</td>
                                                    <td><span class="badge badge-emergency">Emergency</span></td>
                                                    <td>5 min ago</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary">Assign</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#ER-1051</td>
                                                    <td>Medicine</td>
                                                    <td>Sylhet, Zindabazar</td>
                                                    <td><span class="badge badge-pending">Pending</span></td>
                                                    <td>12 min ago</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary">Assign</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#ER-1050</td>
                                                    <td>Food</td>
                                                    <td>Khulna, Khalishpur</td>
                                                    <td><span class="badge badge-completed">Completed</span></td>
                                                    <td>25 min ago</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary">Details</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#ER-1049</td>
                                                    <td>Shelter</td>
                                                    <td>Rangpur, Cantonment</td>
                                                    <td><span class="badge badge-completed">Completed</span></td>
                                                    <td>1 hour ago</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary">Details</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Disaster Alerts</h5>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-warning">
                                        <strong>Flood Warning</strong>
                                        <p>Moderate flood risk in Dhaka division next 48 hours</p>
                                        <small class="text-muted">Updated: 15 min ago</small>
                                    </div>
                                    <div class="alert alert-danger">
                                        <strong>Wildfire Alert</strong>
                                        <p>High temperature and dry conditions in Rajshahi division</p>
                                        <small class="text-muted">Updated: 2 hours ago</small>
                                    </div>
                                    <div class="alert alert-info">
                                        <strong>Weather Update</strong>
                                        <p>Heavy rainfall expected in Chittagong tomorrow</p>
                                        <small class="text-muted">Updated: 4 hours ago</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Requests Tab -->
                <div class="tab-pane" id="emergencies">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Emergency Requests</h5>
                            <div>
                                <button class="btn btn-sm btn-primary me-2">
                                    <i class="bi bi-funnel"></i> Filter
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="bi bi-plus-circle"></i> Add Manual Request
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Request ID</th>
                                            <th>Type</th>
                                            <th>Disaster</th>
                                            <th>Location</th>
                                            <th>Contact</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#ER-1052</td>
                                            <td>Rescue</td>
                                            <td>Flood</td>
                                            <td>Dhaka, Mirpur</td>
                                            <td>+88017XXXXXXX</td>
                                            <td><span class="badge badge-emergency">Emergency</span></td>
                                            <td>2025-05-15 14:32</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary me-1">Assign</button>
                                                <button class="btn btn-sm btn-secondary">Details</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>#ER-1051</td>
                                            <td>Medicine</td>
                                            <td>Flood</td>
                                            <td>Sylhet, Zindabazar</td>
                                            <td>+88018XXXXXXX</td>
                                            <td><span class="badge badge-pending">Pending</span></td>
                                            <td>2025-05-15 14:25</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary me-1">Assign</button>
                                                <button class="btn btn-sm btn-secondary">Details</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>#ER-1050</td>
                                            <td>Food</td>
                                            <td>Wildfire</td>
                                            <td>Khulna, Khalishpur</td>
                                            <td>+88019XXXXXXX</td>
                                            <td><span class="badge badge-completed">Completed</span></td>
                                            <td>2025-05-15 13:42</td>
                                            <td>
                                                <button class="btn btn-sm btn-secondary">Details</button>
                                            </td>
                                        </tr>
                                        <!-- More rows would be loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center mt-3">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Drone Management Tab -->
                <div class="tab-pane" id="drones">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Drone Fleet</h5>
                                    <button class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-circle"></i> Add New Drone
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Drone ID</th>
                                                    <th>Model</th>
                                                    <th>Status</th>
                                                    <th>Current Location</th>
                                                    <th>Battery</th>
                                                    <th>Last Maintenance</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>DR-101</td>
                                                    <td>X8 Rescue</td>
                                                    <td><span class="badge bg-success">Available</span></td>
                                                    <td>Dhaka HQ</td>
                                                    <td>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-success" role="progressbar" style="width: 92%;" aria-valuenow="92" aria-valuemin="0" aria-valuemax="100">92%</div>
                                                        </div>
                                                    </td>
                                                    <td>2025-05-10</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary me-1">Dispatch</button>
                                                        <button class="btn btn-sm btn-secondary">Details</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>DR-102</td>
                                                    <td>MediFly 5000</td>
                                                    <td><span class="badge bg-warning text-dark">On Mission</span></td>
                                                    <td>Sylhet Zone</td>
                                                    <td>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">45%</div>
                                                        </div>
                                                    </td>
                                                    <td>2025-05-12</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary">Track</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>DR-103</td>
                                                    <td>X8 Rescue</td>
                                                    <td><span class="badge bg-danger">Maintenance</span></td>
                                                    <td>Service Center</td>
                                                    <td>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 10%;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">10%</div>
                                                        </div>
                                                    </td>
                                                    <td>2025-05-15</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary">Details</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Drone Deployment Map</h5>
                                </div>
                                <div class="card-body">
                                    <div class="map-container bg-light">
                                        <!-- Map would be rendered here with drone locations -->
                                        <img src="https://maps.googleapis.com/maps/api/staticmap?center=Bangladesh&zoom=7&size=600x300&maptype=roadmap&markers=color:red%7CDhaka&markers=color:blue%7CSylhet&key=YOUR_API_KEY" alt="Drone Deployment Map" class="img-fluid">
                                    </div>
                                    <div class="mt-3">
                                        <h6>Legend:</h6>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-success rounded-circle me-2" style="width: 15px; height: 15px;"></div>
                                            <small>Available Drones</small>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-warning rounded-circle me-2" style="width: 15px; height: 15px;"></div>
                                            <small>Drones on Mission</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle me-2" style="width: 15px; height: 15px;"></div>
                                            <small>Drones in Maintenance</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Volunteers Tab -->
                <div class="tab-pane" id="volunteers">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Volunteer Management</h5>
                                    <div>
                                        <button class="btn btn-sm btn-primary me-2">
                                            <i class="bi bi-funnel"></i> Filter
                                        </button>
                                        <button class="btn btn-sm btn-success">
                                            <i class="bi bi-plus-circle"></i> Add Volunteer
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Volunteer ID</th>
                                                    <th>Name</th>
                                                    <th>Skills</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                    <th>Last Active</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>VOL-205</td>
                                                    <td>Rahim Khan</td>
                                                    <td>First Aid, Rescue</td>
                                                    <td><span class="badge bg-success">Available</span></td>
                                                    <td>Dhaka</td>
                                                    <td>Today</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary me-1">Assign</button>
                                                        <button class="btn btn-sm btn-secondary">Profile</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>VOL-204</td>
                                                    <td>Fatima Begum</td>
                                                    <td>Medical, Counseling</td>
                                                    <td><span class="badge bg-warning text-dark">On Assignment</span></td>
                                                    <td>Sylhet</td>
                                                    <td>Today</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary">Track</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>VOL-203</td>
                                                    <td>Jamal Uddin</td>
                                                    <td>Logistics, Driving</td>
                                                    <td><span class="badge bg-secondary">Unavailable</span></td>
                                                    <td>Khulna</td>
                                                    <td>2 days ago</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary">Profile</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Volunteer Applications</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong>New Applications</strong>
                                            <span>5</span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: 25%;"></div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong>In Screening</strong>
                                            <span>12</span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 60%;"></div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong>In Training</strong>
                                            <span>8</span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 40%;"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong>Active Volunteers</strong>
                                            <span>42</span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%;"></div>
                                        </div>
                                    </div>
                                    <hr>
                                    <button class="btn btn-sm btn-outline-primary w-100">
                                        <i class="bi bi-people-fill me-1"></i> View All Applications
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Other tabs would follow the same pattern -->
                <!-- Forecasts, User Management, Reviews, Donations, Settings -->
               <!-- Inside the tab-content section -->
<div class="tab-pane" id="donations">
  <div class="row mb-4">
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">$12,450</div>
              <div class="stat-label">Total Donations</div>
              <small class="text-muted">+$2,150 this week</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">$8,200</div>
              <div class="stat-label">Credit Card</div>
              <small class="text-muted">65.8% of total</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">$3,000</div>
              <div class="stat-label">bKash</div>
              <small class="text-muted">24.1% of total</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">$1,250</div>
              <div class="stat-label">Bank Transfer</div>
              <small class="text-muted">10.1% of total</small>
          </div>
      </div>
  </div>

  <div class="row">
      <div class="col-md-8">
          <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0">Recent Donations</h5>
                  <div>
                      <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#exportModal">
                          <i class="bi bi-download"></i> Export
                      </button>
                      <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addDonationModal">
                          <i class="bi bi-plus-circle"></i> Add Manual Donation
                      </button>
                  </div>
              </div>
              <div class="card-body">
                  <div class="table-responsive">
                      <table class="table table-hover">
                          <thead>
                              <tr>
                                  <th>Donation ID</th>
                                  <th>Donor</th>
                                  <th>Amount</th>
                                  <th>Payment Method</th>
                                  <th>Status</th>
                                  <th>Date</th>
                                  <th>Actions</th>
                              </tr>
                          </thead>
                          <tbody>
                              <tr>
                                  <td>#DON-3042</td>
                                  <td>Rahim Khan</td>
                                  <td>$500.00</td>
                                  <td><span class="badge bg-primary">Credit Card</span></td>
                                  <td><span class="badge bg-success">Completed</span></td>
                                  <td>2025-05-15</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary">Details</button>
                                      <button class="btn btn-sm btn-danger">Refund</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#DON-3041</td>
                                  <td>Fatima Begum</td>
                                  <td>$200.00</td>
                                  <td><span class="badge bg-info">bKash</span></td>
                                  <td><span class="badge bg-success">Completed</span></td>
                                  <td>2025-05-14</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary">Details</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#DON-3040</td>
                                  <td>Jamal Uddin</td>
                                  <td>$100.00</td>
                                  <td><span class="badge bg-warning">Bank Transfer</span></td>
                                  <td><span class="badge bg-warning">Pending</span></td>
                                  <td>2025-05-14</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary">Details</button>
                                      <button class="btn btn-sm btn-success">Approve</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#DON-3039</td>
                                  <td>Sadia Rahman</td>
                                  <td>$50.00</td>
                                  <td><span class="badge bg-primary">Credit Card</span></td>
                                  <td><span class="badge bg-danger">Failed</span></td>
                                  <td>2025-05-13</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary">Details</button>
                                      <button class="btn btn-sm btn-primary">Retry</button>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
                  <nav aria-label="Page navigation">
                      <ul class="pagination justify-content-center mt-3">
                          <li class="page-item disabled">
                              <a class="page-link" href="#" tabindex="-1">Previous</a>
                          </li>
                          <li class="page-item active"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item">
                              <a class="page-link" href="#">Next</a>
                          </li>
                      </ul>
                  </nav>
              </div>
          </div>
      </div>
      <div class="col-md-4">
          <div class="card">
              <div class="card-header">
                  <h5 class="card-title mb-0">Donation Analytics</h5>
              </div>
              <div class="card-body">
                  <div class="mb-4">
                      <h6>Payment Methods</h6>
                      <div class="chart-container" style="height: 200px;">
                          <!-- Pie chart would be rendered here -->
                          <img src="https://via.placeholder.com/300x200?text=Payment+Method+Breakdown" alt="Payment Methods Chart" class="img-fluid">
                      </div>
                  </div>
                  <div class="mb-4">
                      <h6>Monthly Donations</h6>
                      <div class="chart-container" style="height: 200px;">
                          <!-- Bar chart would be rendered here -->
                          <img src="https://via.placeholder.com/300x200?text=Monthly+Donation+Trends" alt="Monthly Donations Chart" class="img-fluid">
                      </div>
                  </div>
                  <div>
                      <h6>Top Donors</h6>
                      <ul class="list-group">
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                              Rahim Khan
                              <span class="badge bg-primary rounded-pill">$2,450</span>
                          </li>
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                              Fatima Begum
                              <span class="badge bg-primary rounded-pill">$1,800</span>
                          </li>
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                              Jamal Uddin
                              <span class="badge bg-primary rounded-pill">$1,200</span>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<!-- Inside the tab-content section -->
<div class="tab-pane" id="users">
  <div class="row mb-4">
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">1,248</div>
              <div class="stat-label">Total Users</div>
              <small class="text-muted">+42 this week</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">1,032</div>
              <div class="stat-label">Verified Users</div>
              <small class="text-muted">82.7% of total</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">186</div>
              <div class="stat-label">Volunteers</div>
              <small class="text-muted">14.9% of users</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">30</div>
              <div class="stat-label">Admins</div>
              <small class="text-muted">2.4% of users</small>
          </div>
      </div>
  </div>

  <div class="row">
      <div class="col-md-8">
          <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0">User Management</h5>
                  <div>
                      <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#filterUsersModal">
                          <i class="bi bi-funnel"></i> Filter
                      </button>
                      <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
                          <i class="bi bi-plus-circle"></i> Add User
                      </button>
                  </div>
              </div>
              <div class="card-body">
                  <div class="table-responsive">
                      <table class="table table-hover">
                          <thead>
                              <tr>
                                  <th>User ID</th>
                                  <th>Name</th>
                                  <th>Email</th>
                                  <th>Phone</th>
                                  <th>Role</th>
                                  <th>Status</th>
                                  <th>Joined</th>
                                  <th>Actions</th>
                              </tr>
                          </thead>
                          <tbody>
                              <tr>
                                  <td>#USR-1001</td>
                                  <td>Admin User</td>
                                  <td>admin@clouddrone.org</td>
                                  <td>+88017XXXXXXX</td>
                                  <td><span class="badge bg-danger">Admin</span></td>
                                  <td><span class="badge bg-success">Active</span></td>
                                  <td>2025-01-15</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Edit</button>
                                      <button class="btn btn-sm btn-outline-danger">Suspend</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#USR-2042</td>
                                  <td>Rahim Khan</td>
                                  <td>rahim@example.com</td>
                                  <td>+88018XXXXXXX</td>
                                  <td><span class="badge bg-warning">Volunteer</span></td>
                                  <td><span class="badge bg-success">Active</span></td>
                                  <td>2025-03-22</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Edit</button>
                                      <button class="btn btn-sm btn-outline-danger">Suspend</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#USR-3056</td>
                                  <td>Fatima Begum</td>
                                  <td>fatima@example.com</td>
                                  <td>+88019XXXXXXX</td>
                                  <td><span class="badge bg-primary">User</span></td>
                                  <td><span class="badge bg-success">Active</span></td>
                                  <td>2025-04-10</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Edit</button>
                                      <button class="btn btn-sm btn-outline-danger">Suspend</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#USR-4089</td>
                                  <td>Jamal Uddin</td>
                                  <td>jamal@example.com</td>
                                  <td>+88016XXXXXXX</td>
                                  <td><span class="badge bg-primary">User</span></td>
                                  <td><span class="badge bg-secondary">Pending</span></td>
                                  <td>2025-05-05</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Edit</button>
                                      <button class="btn btn-sm btn-success">Approve</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#USR-5023</td>
                                  <td>Sadia Rahman</td>
                                  <td>sadia@example.com</td>
                                  <td>+88015XXXXXXX</td>
                                  <td><span class="badge bg-primary">User</span></td>
                                  <td><span class="badge bg-danger">Suspended</span></td>
                                  <td>2025-05-12</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Edit</button>
                                      <button class="btn btn-sm btn-success">Activate</button>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
                  <nav aria-label="Page navigation">
                      <ul class="pagination justify-content-center mt-3">
                          <li class="page-item disabled">
                              <a class="page-link" href="#" tabindex="-1">Previous</a>
                          </li>
                          <li class="page-item active"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item">
                              <a class="page-link" href="#">Next</a>
                          </li>
                      </ul>
                  </nav>
              </div>
          </div>
      </div>
      <div class="col-md-4">
          <div class="card">
              <div class="card-header">
                  <h5 class="card-title mb-0">User Analytics</h5>
              </div>
              <div class="card-body">
                  <div class="mb-4">
                      <h6>User Roles</h6>
                      <div class="chart-container" style="height: 200px;">
                          <!-- Pie chart would be rendered here -->
                          <img src="https://via.placeholder.com/300x200?text=User+Roles+Breakdown" alt="User Roles Chart" class="img-fluid">
                      </div>
                  </div>
                  <div class="mb-4">
                      <h6>Monthly Signups</h6>
                      <div class="chart-container" style="height: 200px;">
                          <!-- Bar chart would be rendered here -->
                          <img src="https://via.placeholder.com/300x200?text=Monthly+User+Growth" alt="Monthly Signups Chart" class="img-fluid">
                      </div>
                  </div>
                  <div>
                      <h6>Recent Activity</h6>
                      <ul class="list-group">
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                              <span>New volunteer approved</span>
                              <small class="text-muted">2 min ago</small>
                          </li>
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                              <span>User account suspended</span>
                              <small class="text-muted">15 min ago</small>
                          </li>
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                              <span>5 new registrations</span>
                              <small class="text-muted">1 hour ago</small>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="addUserForm">
                  <div class="mb-3">
                      <label for="userFullName" class="form-label">Full Name</label>
                      <input type="text" class="form-control" id="userFullName" required>
                  </div>
                  <div class="mb-3">
                      <label for="userEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="userEmail" required>
                  </div>
                  <div class="mb-3">
                      <label for="userPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="userPhone">
                  </div>
                  <div class="mb-3">
                      <label for="userRole" class="form-label">Role</label>
                      <select class="form-select" id="userRole" required>
                          <option value="">Select Role</option>
                          <option value="admin">Admin</option>
                          <option value="volunteer">Volunteer</option>
                          <option value="user" selected>Regular User</option>
                      </select>
                  </div>
                  <div class="mb-3">
                      <label for="userStatus" class="form-label">Status</label>
                      <select class="form-select" id="userStatus" required>
                          <option value="active" selected>Active</option>
                          <option value="pending">Pending</option>
                          <option value="suspended">Suspended</option>
                      </select>
                  </div>
                  <div class="mb-3">
                      <label for="userPassword" class="form-label">Password</label>
                      <input type="password" class="form-control" id="userPassword" required>
                  </div>
                  <div class="mb-3">
                      <label for="userConfirmPassword" class="form-label">Confirm Password</label>
                      <input type="password" class="form-control" id="userConfirmPassword" required>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="saveUser">Save User</button>
          </div>
      </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="editUserForm">
                  <input type="hidden" id="editUserId">
                  <div class="mb-3">
                      <label for="editUserFullName" class="form-label">Full Name</label>
                      <input type="text" class="form-control" id="editUserFullName" required>
                  </div>
                  <div class="mb-3">
                      <label for="editUserEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="editUserEmail" required>
                  </div>
                  <div class="mb-3">
                      <label for="editUserPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="editUserPhone">
                  </div>
                  <div class="mb-3">
                      <label for="editUserRole" class="form-label">Role</label>
                      <select class="form-select" id="editUserRole" required>
                          <option value="admin">Admin</option>
                          <option value="volunteer">Volunteer</option>
                          <option value="user">Regular User</option>
                      </select>
                  </div>
                  <div class="mb-3">
                      <label for="editUserStatus" class="form-label">Status</label>
                      <select class="form-select" id="editUserStatus" required>
                          <option value="active">Active</option>
                          <option value="pending">Pending</option>
                          <option value="suspended">Suspended</option>
                      </select>
                  </div>
                  <div class="mb-3">
                      <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="changePasswordCheck">
                          <label class="form-check-label" for="changePasswordCheck">
                              Change Password
                          </label>
                      </div>
                  </div>
                  <div class="mb-3 password-fields" style="display: none;">
                      <label for="editUserPassword" class="form-label">New Password</label>
                      <input type="password" class="form-control" id="editUserPassword">
                  </div>
                  <div class="mb-3 password-fields" style="display: none;">
                      <label for="editUserConfirmPassword" class="form-label">Confirm New Password</label>
                      <input type="password" class="form-control" id="editUserConfirmPassword">
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="updateUser">Update User</button>
          </div>
      </div>
  </div>
</div>
<!-- Inside the tab-content section -->
<div class="tab-pane" id="reviews">
  <div class="row mb-4">
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">328</div>
              <div class="stat-label">Total Reviews</div>
              <small class="text-muted">+24 this week</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">4.7</div>
              <div class="stat-label">Average Rating</div>
              <small class="text-muted">(out of 5)</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">278</div>
              <div class="stat-label">Positive Reviews</div>
              <small class="text-muted">84.8% of total</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">18</div>
              <div class="stat-label">Flagged Reviews</div>
              <small class="text-muted">Needs moderation</small>
          </div>
      </div>
  </div>

  <div class="row">
      <div class="col-md-8">
          <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0">User Reviews</h5>
                  <div>
                      <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#filterReviewsModal">
                          <i class="bi bi-funnel"></i> Filter
                      </button>
                      <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addResponseModal">
                          <i class="bi bi-reply"></i> Bulk Respond
                      </button>
                  </div>
              </div>
              <div class="card-body">
                  <div class="table-responsive">
                      <table class="table table-hover">
                          <thead>
                              <tr>
                                  <th>Review ID</th>
                                  <th>User</th>
                                  <th>Rating</th>
                                  <th>Review</th>
                                  <th>Status</th>
                                  <th>Date</th>
                                  <th>Actions</th>
                              </tr>
                          </thead>
                          <tbody>
                              <tr>
                                  <td>#REV-5042</td>
                                  <td>Rahim Khan</td>
                                  <td>
                                      <div class="rating">
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                      </div>
                                  </td>
                                  <td>"Cloud Drone saved my family during the floods. The response time was amazing!"</td>
                                  <td><span class="badge bg-success">Approved</span></td>
                                  <td>2025-05-15</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1" data-bs-toggle="modal" data-bs-target="#viewReviewModal">View</button>
                                      <button class="btn btn-sm btn-outline-danger">Flag</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#REV-5041</td>
                                  <td>Fatima Begum</td>
                                  <td>
                                      <div class="rating">
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                      </div>
                                  </td>
                                  <td>"Great service but the mobile app needs improvement."</td>
                                  <td><span class="badge bg-success">Approved</span></td>
                                  <td>2025-05-14</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1" data-bs-toggle="modal" data-bs-target="#viewReviewModal">View</button>
                                      <button class="btn btn-sm btn-outline-danger">Flag</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#REV-5040</td>
                                  <td>Jamal Uddin</td>
                                  <td>
                                      <div class="rating">
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                      </div>
                                  </td>
                                  <td>"The drone took too long to arrive during emergency."</td>
                                  <td><span class="badge bg-warning">Pending</span></td>
                                  <td>2025-05-14</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1" data-bs-toggle="modal" data-bs-target="#viewReviewModal">View</button>
                                      <button class="btn btn-sm btn-success">Approve</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#REV-5039</td>
                                  <td>Sadia Rahman</td>
                                  <td>
                                      <div class="rating">
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star-half text-warning"></i>
                                      </div>
                                  </td>
                                  <td>"The medical supplies arrived in perfect condition. Thank you!"</td>
                                  <td><span class="badge bg-success">Approved</span></td>
                                  <td>2025-05-13</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1" data-bs-toggle="modal" data-bs-target="#viewReviewModal">View</button>
                                      <button class="btn btn-sm btn-outline-danger">Flag</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#REV-5038</td>
                                  <td>Anonymous</td>
                                  <td>
                                      <div class="rating">
                                          <i class="bi bi-star-fill text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                          <i class="bi bi-star text-warning"></i>
                                      </div>
                                  </td>
                                  <td>"Poor experience. The website crashed when I needed help."</td>
                                  <td><span class="badge bg-danger">Flagged</span></td>
                                  <td>2025-05-12</td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1" data-bs-toggle="modal" data-bs-target="#viewReviewModal">View</button>
                                      <button class="btn btn-sm btn-success">Approve</button>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
                  <nav aria-label="Page navigation">
                      <ul class="pagination justify-content-center mt-3">
                          <li class="page-item disabled">
                              <a class="page-link" href="#" tabindex="-1">Previous</a>
                          </li>
                          <li class="page-item active"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item">
                              <a class="page-link" href="#">Next</a>
                          </li>
                      </ul>
                  </nav>
              </div>
          </div>
      </div>
      <div class="col-md-4">
          <div class="card">
              <div class="card-header">
                  <h5 class="card-title mb-0">Review Analytics</h5>
              </div>
              <div class="card-body">
                  <div class="mb-4">
                      <h6>Rating Distribution</h6>
                      <div class="chart-container" style="height: 200px;">
                          <!-- Pie chart would be rendered here -->
                          <img src="https://via.placeholder.com/300x200?text=Rating+Distribution" alt="Rating Distribution Chart" class="img-fluid">
                      </div>
                  </div>
                  <div class="mb-4">
                      <h6>Monthly Reviews</h6>
                      <div class="chart-container" style="height: 200px;">
                          <!-- Bar chart would be rendered here -->
                          <img src="https://via.placeholder.com/300x200?text=Monthly+Review+Trends" alt="Monthly Reviews Chart" class="img-fluid">
                      </div>
                  </div>
                  <div>
                      <h6>Recent Responses</h6>
                      <ul class="list-group">
                          <li class="list-group-item">
                              <div class="d-flex justify-content-between">
                                  <strong>REV-5041</strong>
                                  <small class="text-muted">2 hours ago</small>
                              </div>
                              <p class="mb-1">"Thanks for your feedback! We're working on app improvements."</p>
                          </li>
                          <li class="list-group-item">
                              <div class="d-flex justify-content-between">
                                  <strong>REV-5038</strong>
                                  <small class="text-muted">1 day ago</small>
                              </div>
                              <p class="mb-1">"We apologize for the inconvenience. Our team will investigate."</p>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<!-- View Review Modal -->
<div class="modal fade" id="viewReviewModal" tabindex="-1" aria-labelledby="viewReviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="viewReviewModalLabel">Review Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="row mb-4">
                  <div class="col-md-2">
                      <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 24px;">
                          RK
                      </div>
                  </div>
                  <div class="col-md-10">
                      <h5>Rahim Khan</h5>
                      <div class="rating mb-2">
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                      </div>
                      <p class="text-muted">Posted on: 2025-05-15</p>
                  </div>
              </div>
              <div class="mb-4">
                  <h6>Review Content</h6>
                  <div class="p-3 bg-light rounded">
                      "Cloud Drone saved my family during the floods. The response time was amazing! The drone arrived with medical supplies within 30 minutes of my request. I can't thank your team enough for this life-saving service."
                  </div>
              </div>
              <div class="mb-4">
                  <h6>Emergency Details</h6>
                  <div class="row">
                      <div class="col-md-6">
                          <p><strong>Emergency Type:</strong> Medical Assistance</p>
                          <p><strong>Location:</strong> Dhaka, Mirpur</p>
                      </div>
                      <div class="col-md-6">
                          <p><strong>Date:</strong> 2025-05-10</p>
                          <p><strong>Request ID:</strong> #ER-2042</p>
                      </div>
                  </div>
              </div>
              <div class="mb-3">
                  <h6>Admin Response</h6>
                  <textarea class="form-control" rows="3" placeholder="Write your response here..."></textarea>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary">Save Response</button>
              <button type="button" class="btn btn-outline-danger">Flag as Inappropriate</button>
          </div>
      </div>
  </div>
</div>

<!-- Bulk Response Modal -->
<div class="modal fade" id="addResponseModal" tabindex="-1" aria-labelledby="addResponseModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="addResponseModalLabel">Bulk Respond to Reviews</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label for="responseType" class="form-label">Response Type</label>
                  <select class="form-select" id="responseType">
                      <option value="generic_thanks">Generic Thank You</option>
                      <option value="feature_request">Response to Feature Request</option>
                      <option value="complaint">Response to Complaint</option>
                      <option value="custom">Custom Response</option>
                  </select>
              </div>
              <div class="mb-3">
                  <label for="bulkResponseText" class="form-label">Response Text</label>
                  <textarea class="form-control" id="bulkResponseText" rows="5">Thank you for your feedback! We appreciate you taking the time to share your experience with Cloud Drone.</textarea>
              </div>
              <div class="mb-3">
                  <label class="form-label">Apply to Reviews</label>
                  <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="allPending" checked>
                      <label class="form-check-label" for="allPending">
                          All pending reviews
                      </label>
                  </div>
                  <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="allFlagged">
                      <label class="form-check-label" for="allFlagged">
                          All flagged reviews
                      </label>
                  </div>
                  <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="customSelection">
                      <label class="form-check-label" for="customSelection">
                          Custom selection (12 selected)
                      </label>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Send Responses</button>
          </div>
      </div>
  </div>
</div>

<!-- Inside the tab-content section -->
<div class="tab-pane" id="settings">
  <div class="row">
      <div class="col-md-3">
          <div class="list-group" id="settings-menu">
              <a href="#general-settings" class="list-group-item list-group-item-action active" data-bs-toggle="tab">
                  <i class="bi bi-gear me-2"></i> General
              </a>
              <a href="#api-settings" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                  <i class="bi bi-plug me-2"></i> API Integrations
              </a>
              <a href="#notification-settings" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                  <i class="bi bi-bell me-2"></i> Notifications
              </a>
              <a href="#disaster-settings" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                  <i class="bi bi-exclamation-triangle me-2"></i> Disaster Config
              </a>
              <a href="#appearance-settings" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                  <i class="bi bi-palette me-2"></i> Appearance
              </a>
              <a href="#security-settings" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                  <i class="bi bi-shield-lock me-2"></i> Security
              </a>
              <a href="#backup-settings" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                  <i class="bi bi-cloud-arrow-down me-2"></i> Backup
              </a>
          </div>
      </div>
      <div class="col-md-9">
          <div class="tab-content">
              <!-- General Settings -->
              <div class="tab-pane fade show active" id="general-settings">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="card-title mb-0"><i class="bi bi-gear me-2"></i>General Settings</h5>
                      </div>
                      <div class="card-body">
                          <form id="generalSettingsForm">
                              <div class="mb-3">
                                  <label for="siteName" class="form-label">Site Name</label>
                                  <input type="text" class="form-control" id="siteName" value="Cloud Drone">
                              </div>
                              <div class="mb-3">
                                  <label for="siteUrl" class="form-label">Site URL</label>
                                  <input type="url" class="form-control" id="siteUrl" value="https://clouddrone.org">
                              </div>
                              <div class="mb-3">
                                  <label for="timezone" class="form-label">Timezone</label>
                                  <select class="form-select" id="timezone">
                                      <option value="Asia/Dhaka" selected>Asia/Dhaka (GMT+6)</option>
                                      <option value="UTC">UTC</option>
                                      <!-- More timezones would be loaded dynamically -->
                                  </select>
                              </div>
                              <div class="mb-3">
                                  <label for="dateFormat" class="form-label">Date Format</label>
                                  <select class="form-select" id="dateFormat">
                                      <option value="Y-m-d">YYYY-MM-DD (2025-05-20)</option>
                                      <option value="d/m/Y">DD/MM/YYYY (20/05/2025)</option>
                                      <option value="m/d/Y">MM/DD/YYYY (05/20/2025)</option>
                                  </select>
                              </div>
                              <div class="mb-3">
                                  <label for="defaultLanguage" class="form-label">Default Language</label>
                                  <select class="form-select" id="defaultLanguage">
                                      <option value="en" selected>English</option>
                                      <option value="bn">Bengali</option>
                                  </select>
                              </div>
                              <div class="mb-3 form-check">
                                  <input type="checkbox" class="form-check-input" id="maintenanceMode">
                                  <label class="form-check-label" for="maintenanceMode">Maintenance Mode</label>
                                  <small class="text-muted d-block">When enabled, only admins can access the site</small>
                              </div>
                              <div class="mb-3">
                                  <label for="contactEmail" class="form-label">Contact Email</label>
                                  <input type="email" class="form-control" id="contactEmail" value="contact@clouddrone.org">
                              </div>
                              <button type="submit" class="btn btn-primary">Save General Settings</button>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- API Settings -->
              <div class="tab-pane fade" id="api-settings">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="card-title mb-0"><i class="bi bi-plug me-2"></i>API Integrations</h5>
                      </div>
                      <div class="card-body">
                          <form id="apiSettingsForm">
                              <div class="mb-4">
                                  <h6>Weather API (OpenWeatherMap)</h6>
                                  <div class="mb-3">
                                      <label for="weatherApiKey" class="form-label">API Key</label>
                                      <div class="input-group">
                                          <input type="password" class="form-control" id="weatherApiKey" value="********">
                                          <button class="btn btn-outline-secondary" type="button" id="toggleWeatherKey">
                                              <i class="bi bi-eye"></i>
                                          </button>
                                      </div>
                                  </div>
                                  <div class="mb-3">
                                      <label for="weatherDefaultCity" class="form-label">Default City</label>
                                      <input type="text" class="form-control" id="weatherDefaultCity" value="Dhaka">
                                  </div>
                                  <div class="form-check mb-3">
                                      <input class="form-check-input" type="checkbox" id="weatherEnabled" checked>
                                      <label class="form-check-label" for="weatherEnabled">Enable Weather Forecast</label>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Flood Monitoring (FFWC)</h6>
                                  <div class="mb-3">
                                      <label for="ffwcApiEndpoint" class="form-label">API Endpoint</label>
                                      <input type="url" class="form-control" id="ffwcApiEndpoint" value="https://api.ffwc.gov.bd/v1/flood-data">
                                  </div>
                                  <div class="mb-3">
                                      <label for="ffwcApiKey" class="form-label">API Key</label>
                                      <div class="input-group">
                                          <input type="password" class="form-control" id="ffwcApiKey" value="********">
                                          <button class="btn btn-outline-secondary" type="button" id="toggleFfwcKey">
                                              <i class="bi bi-eye"></i>
                                          </button>
                                      </div>
                                  </div>
                                  <div class="form-check mb-3">
                                      <input class="form-check-input" type="checkbox" id="ffwcEnabled" checked>
                                      <label class="form-check-label" for="ffwcEnabled">Enable Flood Monitoring</label>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>NASA Earth Data</h6>
                                  <div class="mb-3">
                                      <label for="nasaApiKey" class="form-label">API Key</label>
                                      <div class="input-group">
                                          <input type="password" class="form-control" id="nasaApiKey" value="********">
                                          <button class="btn btn-outline-secondary" type="button" id="toggleNasaKey">
                                              <i class="bi bi-eye"></i>
                                          </button>
                                      </div>
                                  </div>
                                  <div class="form-check mb-3">
                                      <input class="form-check-input" type="checkbox" id="nasaEnabled">
                                      <label class="form-check-label" for="nasaEnabled">Enable Satellite Data</label>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Google Maps</h6>
                                  <div class="mb-3">
                                      <label for="googleMapsKey" class="form-label">API Key</label>
                                      <div class="input-group">
                                          <input type="password" class="form-control" id="googleMapsKey" value="********">
                                          <button class="btn btn-outline-secondary" type="button" id="toggleMapsKey">
                                              <i class="bi bi-eye"></i>
                                          </button>
                                      </div>
                                  </div>
                              </div>

                              <button type="submit" class="btn btn-primary">Save API Settings</button>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Notification Settings -->
              <div class="tab-pane fade" id="notification-settings">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="card-title mb-0"><i class="bi bi-bell me-2"></i>Notification Settings</h5>
                      </div>
                      <div class="card-body">
                          <form id="notificationSettingsForm">
                              <div class="mb-4">
                                  <h6>Email Notifications</h6>
                                  <div class="mb-3">
                                      <label for="smtpHost" class="form-label">SMTP Host</label>
                                      <input type="text" class="form-control" id="smtpHost" value="smtp.clouddrone.org">
                                  </div>
                                  <div class="mb-3">
                                      <label for="smtpPort" class="form-label">SMTP Port</label>
                                      <input type="number" class="form-control" id="smtpPort" value="587">
                                  </div>
                                  <div class="mb-3">
                                      <label for="smtpUsername" class="form-label">SMTP Username</label>
                                      <input type="text" class="form-control" id="smtpUsername" value="notifications@clouddrone.org">
                                  </div>
                                  <div class="mb-3">
                                      <label for="smtpPassword" class="form-label">SMTP Password</label>
                                      <div class="input-group">
                                          <input type="password" class="form-control" id="smtpPassword" value="********">
                                          <button class="btn btn-outline-secondary" type="button" id="toggleSmtpPassword">
                                              <i class="bi bi-eye"></i>
                                          </button>
                                      </div>
                                  </div>
                                  <div class="mb-3">
                                      <label for="smtpEncryption" class="form-label">Encryption</label>
                                      <select class="form-select" id="smtpEncryption">
                                          <option value="tls" selected>TLS</option>
                                          <option value="ssl">SSL</option>
                                          <option value="none">None</option>
                                      </select>
                                  </div>
                                  <div class="form-check mb-3">
                                      <input class="form-check-input" type="checkbox" id="emailEnabled" checked>
                                      <label class="form-check-label" for="emailEnabled">Enable Email Notifications</label>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>SMS Notifications</h6>
                                  <div class="mb-3">
                                      <label for="smsApiProvider" class="form-label">SMS Provider</label>
                                      <select class="form-select" id="smsApiProvider">
                                          <option value="twilio">Twilio</option>
                                          <option value="nexmo">Nexmo</option>
                                          <option value="bkash" selected>bKash SMS</option>
                                      </select>
                                  </div>
                                  <div class="mb-3">
                                      <label for="smsApiKey" class="form-label">API Key</label>
                                      <div class="input-group">
                                          <input type="password" class="form-control" id="smsApiKey" value="********">
                                          <button class="btn btn-outline-secondary" type="button" id="toggleSmsKey">
                                              <i class="bi bi-eye"></i>
                                          </button>
                                      </div>
                                  </div>
                                  <div class="mb-3">
                                      <label for="smsSenderId" class="form-label">Sender ID</label>
                                      <input type="text" class="form-control" id="smsSenderId" value="CLOUDDRONE">
                                  </div>
                                  <div class="form-check mb-3">
                                      <input class="form-check-input" type="checkbox" id="smsEnabled">
                                      <label class="form-check-label" for="smsEnabled">Enable SMS Notifications</label>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Notification Triggers</h6>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="notifyNewEmergency" checked>
                                      <label class="form-check-label" for="notifyNewEmergency">New emergency request</label>
                                  </div>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="notifyDroneDeployed" checked>
                                      <label class="form-check-label" for="notifyDroneDeployed">Drone deployed</label>
                                  </div>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="notifyDisasterAlert" checked>
                                      <label class="form-check-label" for="notifyDisasterAlert">Disaster alert</label>
                                  </div>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="notifyDonationReceived">
                                      <label class="form-check-label" for="notifyDonationReceived">Donation received</label>
                                  </div>
                              </div>

                              <button type="submit" class="btn btn-primary">Save Notification Settings</button>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Disaster Configuration -->
              <div class="tab-pane fade" id="disaster-settings">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="card-title mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Disaster Configuration</h5>
                      </div>
                      <div class="card-body">
                          <form id="disasterSettingsForm">
                              <div class="mb-4">
                                  <h6>Flood Settings</h6>
                                  <div class="mb-3">
                                      <label for="floodWarningLevel" class="form-label">Warning Threshold (mm)</label>
                                      <input type="number" class="form-control" id="floodWarningLevel" value="50">
                                  </div>
                                  <div class="mb-3">
                                      <label for="floodDangerLevel" class="form-label">Danger Threshold (mm)</label>
                                      <input type="number" class="form-control" id="floodDangerLevel" value="100">
                                  </div>
                                  <div class="mb-3">
                                      <label for="floodCheckInterval" class="form-label">Check Interval (minutes)</label>
                                      <input type="number" class="form-control" id="floodCheckInterval" value="30">
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Wildfire Settings</h6>
                                  <div class="mb-3">
                                      <label for="fireTempThreshold" class="form-label">Temperature Threshold (°C)</label>
                                      <input type="number" class="form-control" id="fireTempThreshold" value="35">
                                  </div>
                                  <div class="mb-3">
                                      <label for="fireHumidityThreshold" class="form-label">Humidity Threshold (%)</label>
                                      <input type="number" class="form-control" id="fireHumidityThreshold" value="30">
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Response Protocols</h6>
                                  <div class="mb-3">
                                      <label for="defaultResponseTime" class="form-label">Default Response Time (minutes)</label>
                                      <input type="number" class="form-control" id="defaultResponseTime" value="45">
                                  </div>
                                  <div class="mb-3">
                                      <label for="emergencyPriorityLevels" class="form-label">Priority Levels</label>
                                      <select class="form-select" id="emergencyPriorityLevels" multiple>
                                          <option value="medical" selected>Medical</option>
                                          <option value="rescue" selected>Rescue</option>
                                          <option value="food" selected>Food</option>
                                          <option value="shelter">Shelter</option>
                                          <option value="water">Water</option>
                                      </select>
                                      <small class="text-muted">Hold CTRL to select multiple</small>
                                  </div>
                              </div>

                              <button type="submit" class="btn btn-primary">Save Disaster Settings</button>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Appearance Settings -->
              <div class="tab-pane fade" id="appearance-settings">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="card-title mb-0"><i class="bi bi-palette me-2"></i>Appearance Settings</h5>
                      </div>
                      <div class="card-body">
                          <form id="appearanceSettingsForm">
                              <div class="mb-4">
                                  <h6>Theme Colors</h6>
                                  <div class="row">
                                      <div class="col-md-4 mb-3">
                                          <label for="primaryColor" class="form-label">Primary Color</label>
                                          <input type="color" class="form-control form-control-color" id="primaryColor" value="#2c3e50" title="Primary color">
                                      </div>
                                      <div class="col-md-4 mb-3">
                                          <label for="secondaryColor" class="form-label">Secondary Color</label>
                                          <input type="color" class="form-control form-control-color" id="secondaryColor" value="#3498db" title="Secondary color">
                                      </div>
                                      <div class="col-md-4 mb-3">
                                          <label for="accentColor" class="form-label">Accent Color</label>
                                          <input type="color" class="form-control form-control-color" id="accentColor" value="#e74c3c" title="Accent color">
                                      </div>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Logo & Favicon</h6>
                                  <div class="mb-3">
                                      <label for="siteLogo" class="form-label">Site Logo</label>
                                      <input class="form-control" type="file" id="siteLogo">
                                      <small class="text-muted">Recommended size: 200px × 60px</small>
                                  </div>
                                  <div class="mb-3">
                                      <label for="siteFavicon" class="form-label">Favicon</label>
                                      <input class="form-control" type="file" id="siteFavicon">
                                      <small class="text-muted">Recommended size: 32px × 32px</small>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Custom CSS</h6>
                                  <div class="mb-3">
                                      <label for="customCss" class="form-label">Additional CSS</label>
                                      <textarea class="form-control" id="customCss" rows="5" placeholder="Enter custom CSS rules here..."></textarea>
                                  </div>
                              </div>

                              <button type="submit" class="btn btn-primary">Save Appearance Settings</button>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Security Settings -->
              <div class="tab-pane fade" id="security-settings">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="card-title mb-0"><i class="bi bi-shield-lock me-2"></i>Security Settings</h5>
                      </div>
                      <div class="card-body">
                          <form id="securitySettingsForm">
                              <div class="mb-4">
                                  <h6>Authentication</h6>
                                  <div class="form-check mb-3">
                                      <input class="form-check-input" type="checkbox" id="enable2fa">
                                      <label class="form-check-label" for="enable2fa">Enable Two-Factor Authentication (2FA)</label>
                                  </div>
                                  <div class="mb-3">
                                      <label for="passwordComplexity" class="form-label">Password Complexity</label>
                                      <select class="form-select" id="passwordComplexity">
                                          <option value="low">Low (6+ characters)</option>
                                          <option value="medium" selected>Medium (8+ chars with mix)</option>
                                          <option value="high">High (12+ chars with special)</option>
                                      </select>
                                  </div>
                                  <div class="mb-3">
                                      <label for="failedLoginAttempts" class="form-label">Failed Login Attempts Before Lock</label>
                                      <input type="number" class="form-control" id="failedLoginAttempts" value="5" min="1">
                                  </div>
                                  <div class="mb-3">
                                      <label for="sessionTimeout" class="form-label">Session Timeout (minutes)</label>
                                      <input type="number" class="form-control" id="sessionTimeout" value="30" min="1">
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Security Headers</h6>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="enableCsp" checked>
                                      <label class="form-check-label" for="enableCsp">Content Security Policy (CSP)</label>
                                  </div>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="enableHsts" checked>
                                      <label class="form-check-label" for="enableHsts">HTTP Strict Transport Security (HSTS)</label>
                                  </div>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="enableXssProtection" checked>
                                      <label class="form-check-label" for="enableXssProtection">XSS Protection</label>
                                  </div>
                                  <div class="form-check mb-2">
                                      <input class="form-check-input" type="checkbox" id="enableFrameOptions" checked>
                                      <label class="form-check-label" for="enableFrameOptions">Frame Options (anti-clickjacking)</label>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>IP Restrictions</h6>
                                  <div class="mb-3">
                                      <label for="allowedIps" class="form-label">Allowed Admin IPs (one per line)</label>
                                      <textarea class="form-control" id="allowedIps" rows="3" placeholder="192.168.1.1\n203.0.113.42"></textarea>
                                      <small class="text-muted">Leave empty to allow from any IP</small>
                                  </div>
                              </div>

                              <button type="submit" class="btn btn-primary">Save Security Settings</button>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Backup Settings -->
              <div class="tab-pane fade" id="backup-settings">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="card-title mb-0"><i class="bi bi-cloud-arrow-down me-2"></i>Backup Settings</h5>
                      </div>
                      <div class="card-body">
                          <form id="backupSettingsForm">
                              <div class="mb-4">
                                  <h6>Automatic Backups</h6>
                                  <div class="mb-3">
                                      <label for="backupFrequency" class="form-label">Backup Frequency</label>
                                      <select class="form-select" id="backupFrequency">
                                          <option value="daily">Daily</option>
                                          <option value="weekly" selected>Weekly</option>
                                          <option value="monthly">Monthly</option>
                                      </select>
                                  </div>
                                  <div class="mb-3">
                                      <label for="backupTime" class="form-label">Backup Time</label>
                                      <input type="time" class="form-control" id="backupTime" value="02:00">
                                  </div>
                                  <div class="mb-3">
                                      <label for="backupRetention" class="form-label">Retention Period (days)</label>
                                      <input type="number" class="form-control" id="backupRetention" value="30" min="1">
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Backup Storage</h6>
                                  <div class="mb-3">
                                      <label for="backupLocation" class="form-label">Storage Location</label>
                                      <select class="form-select" id="backupLocation">
                                          <option value="server" selected>Server</option>
                                          <option value="aws">AWS S3</option>
                                          <option value="google">Google Drive</option>
                                          <option value="dropbox">Dropbox</option>
                                      </select>
                                  </div>
                                  <div id="awsCredentials" style="display: none;">
                                      <div class="mb-3">
                                          <label for="awsAccessKey" class="form-label">AWS Access Key</label>
                                          <input type="text" class="form-control" id="awsAccessKey">
                                      </div>
                                      <div class="mb-3">
                                          <label for="awsSecretKey" class="form-label">AWS Secret Key</label>
                                          <input type="password" class="form-control" id="awsSecretKey">
                                      </div>
                                      <div class="mb-3">
                                          <label for="awsBucket" class="form-label">S3 Bucket Name</label>
                                          <input type="text" class="form-control" id="awsBucket">
                                      </div>
                                  </div>
                              </div>

                              <div class="mb-4">
                                  <h6>Manual Backup</h6>
                                  <div class="alert alert-info">
                                      Last backup: 2025-05-15 02:00 (Size: 45.2 MB)
                                  </div>
                                  <button type="button" class="btn btn-primary me-2">
                                      <i class="bi bi-download me-1"></i> Download Latest Backup
                                  </button>
                                  <button type="button" class="btn btn-success">
                                      <i class="bi bi-arrow-repeat me-1"></i> Create Backup Now
                                  </button>
                              </div>

                              <button type="submit" class="btn btn-primary">Save Backup Settings</button>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>
<!-- Inside the tab-content section -->
<div class="tab-pane" id="forecasts">
  <div class="row mb-4">
      <div class="col-md-3">
          <div class="stat-card alert-warning">
              <div class="stat-value">3</div>
              <div class="stat-label">Active Flood Warnings</div>
              <small class="text-muted">Dhaka, Sylhet, Rangpur</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card alert-danger">
              <div class="stat-value">2</div>
              <div class="stat-label">Wildfire Alerts</div>
              <small class="text-muted">Rajshahi, Khulna</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card alert-info">
              <div class="stat-value">5</div>
              <div class="stat-label">Storm Warnings</div>
              <small class="text-muted">Coastal regions</small>
          </div>
      </div>
      <div class="col-md-3">
          <div class="stat-card">
              <div class="stat-value">87%</div>
              <div class="stat-label">Forecast Accuracy</div>
              <small class="text-muted">Last 30 days</small>
          </div>
      </div>
  </div>

  <div class="row">
      <div class="col-md-8">
          <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0">Active Disaster Alerts</h5>
                  <div>
                      <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#newAlertModal">
                          <i class="bi bi-plus-circle"></i> Create Manual Alert
                      </button>
                      <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#syncDataModal">
                          <i class="bi bi-arrow-repeat"></i> Sync Latest Data
                      </button>
                  </div>
              </div>
              <div class="card-body">
                  <div class="table-responsive">
                      <table class="table table-hover">
                          <thead>
                              <tr>
                                  <th>Alert ID</th>
                                  <th>Type</th>
                                  <th>Location</th>
                                  <th>Severity</th>
                                  <th>Start Time</th>
                                  <th>Duration</th>
                                  <th>Status</th>
                                  <th>Actions</th>
                              </tr>
                          </thead>
                          <tbody>
                              <tr class="table-warning">
                                  <td>#FLO-2054</td>
                                  <td>Flood</td>
                                  <td>Sylhet District</td>
                                  <td>
                                      <div class="progress" style="height: 20px;">
                                          <div class="progress-bar bg-warning" role="progressbar" style="width: 75%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">High</div>
                                      </div>
                                  </td>
                                  <td>2025-05-20 14:00</td>
                                  <td>48 hours</td>
                                  <td><span class="badge bg-warning">Active</span></td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Details</button>
                                      <button class="btn btn-sm btn-success">Notify</button>
                                  </td>
                              </tr>
                              <tr class="table-danger">
                                  <td>#FIR-1052</td>
                                  <td>Wildfire</td>
                                  <td>Rajshahi Division</td>
                                  <td>
                                      <div class="progress" style="height: 20px;">
                                          <div class="progress-bar bg-danger" role="progressbar" style="width: 90%;" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100">Critical</div>
                                      </div>
                                  </td>
                                  <td>2025-05-19 09:30</td>
                                  <td>Ongoing</td>
                                  <td><span class="badge bg-danger">Emergency</span></td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Details</button>
                                      <button class="btn btn-sm btn-success">Notify</button>
                                  </td>
                              </tr>
                              <tr class="table-info">
                                  <td>#STM-3056</td>
                                  <td>Cyclone</td>
                                  <td>Bay of Bengal</td>
                                  <td>
                                      <div class="progress" style="height: 20px;">
                                          <div class="progress-bar bg-info" role="progressbar" style="width: 60%;" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">Medium</div>
                                      </div>
                                  </td>
                                  <td>2025-05-22 00:00</td>
                                  <td>72 hours</td>
                                  <td><span class="badge bg-info">Monitoring</span></td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Details</button>
                                      <button class="btn btn-sm btn-success">Notify</button>
                                  </td>
                              </tr>
                              <tr>
                                  <td>#DRO-4021</td>
                                  <td>Drought</td>
                                  <td>Northwest Region</td>
                                  <td>
                                      <div class="progress" style="height: 20px;">
                                          <div class="progress-bar bg-secondary" role="progressbar" style="width: 40%;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100">Low</div>
                                      </div>
                                  </td>
                                  <td>2025-05-01 00:00</td>
                                  <td>30 days</td>
                                  <td><span class="badge bg-secondary">Ongoing</span></td>
                                  <td>
                                      <button class="btn btn-sm btn-secondary me-1">Details</button>
                                      <button class="btn btn-sm btn-success">Notify</button>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
                  <nav aria-label="Page navigation">
                      <ul class="pagination justify-content-center mt-3">
                          <li class="page-item disabled">
                              <a class="page-link" href="#" tabindex="-1">Previous</a>
                          </li>
                          <li class="page-item active"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item">
                              <a class="page-link" href="#">Next</a>
                          </li>
                      </ul>
                  </nav>
              </div>
          </div>
      </div>
      <div class="col-md-4">
          <div class="card">
              <div class="card-header">
                  <h5 class="card-title mb-0">Disaster Map</h5>
              </div>
              <div class="card-body p-0">
                  <div id="disasterMap" style="height: 300px; width: 100%;">
                      <!-- Map will be rendered here -->
                      <img src="https://maps.googleapis.com/maps/api/staticmap?center=Bangladesh&zoom=7&size=600x300&maptype=roadmap&markers=color:red%7CSylhet&markers=color:orange%7CRajshahi&key=YOUR_API_KEY" alt="Disaster Map" class="img-fluid">
                  </div>
                  <div class="p-3">
                      <div class="legend">
                          <div class="d-flex align-items-center mb-2">
                              <div class="legend-color bg-danger me-2" style="width: 15px; height: 15px;"></div>
                              <small>Wildfire</small>
                          </div>
                          <div class="d-flex align-items-center mb-2">
                              <div class="legend-color bg-warning me-2" style="width: 15px; height: 15px;"></div>
                              <small>Flood</small>
                          </div>
                          <div class="d-flex align-items-center mb-2">
                              <div class="legend-color bg-info me-2" style="width: 15px; height: 15px;"></div>
                              <small>Cyclone</small>
                          </div>
                          <div class="d-flex align-items-center">
                              <div class="legend-color bg-secondary me-2" style="width: 15px; height: 15px;"></div>
                              <small>Drought</small>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <div class="card mt-4">
              <div class="card-header">
                  <h5 class="card-title mb-0">Forecast Data Sources</h5>
              </div>
              <div class="card-body">
                  <div class="source-item d-flex align-items-center mb-3">
                      <img src="https://via.placeholder.com/40x40?text=NASA" alt="NASA" class="me-3" style="width: 40px; height: 40px;">
                      <div>
                          <h6 class="mb-0">NASA Earth Data</h6>
                          <small class="text-muted">Satellite imagery & wildfire detection</small>
                          <span class="badge bg-success">Active</span>
                      </div>
                  </div>
                  <div class="source-item d-flex align-items-center mb-3">
                      <img src="https://via.placeholder.com/40x40?text=FFWC" alt="FFWC" class="me-3" style="width: 40px; height: 40px;">
                      <div>
                          <h6 class="mb-0">FFWC Bangladesh</h6>
                          <small class="text-muted">Flood forecasting & water level data</small>
                          <span class="badge bg-success">Active</span>
                      </div>
                  </div>
                  <div class="source-item d-flex align-items-center">
                      <img src="https://via.placeholder.com/40x40?text=OWM" alt="OpenWeather" class="me-3" style="width: 40px; height: 40px;">
                      <div>
                          <h6 class="mb-0">OpenWeatherMap</h6>
                          <small class="text-muted">Weather forecasts & storm alerts</small>
                          <span class="badge bg-warning">Unstable</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<!-- New Alert Modal -->
<div class="modal fade" id="newAlertModal" tabindex="-1" aria-labelledby="newAlertModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="newAlertModalLabel">Create New Disaster Alert</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="newAlertForm">
                  <div class="mb-3">
                      <label for="alertType" class="form-label">Disaster Type</label>
                      <select class="form-select" id="alertType" required>
                          <option value="">Select Type</option>
                          <option value="flood">Flood</option>
                          <option value="wildfire">Wildfire</option>
                          <option value="cyclone">Cyclone</option>
                          <option value="earthquake">Earthquake</option>
                          <option value="drought">Drought</option>
                      </select>
                  </div>
                  <div class="mb-3">
                      <label for="alertLocation" class="form-label">Location</label>
                      <div class="input-group">
                          <input type="text" class="form-control" id="alertLocation" placeholder="District/Division" required>
                          <button class="btn btn-outline-secondary" type="button" id="selectOnMap">
                              <i class="bi bi-map"></i> Select on Map
                          </button>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label for="alertSeverity" class="form-label">Severity Level</label>
                      <select class="form-select" id="alertSeverity" required>
                          <option value="low">Low</option>
                          <option value="medium">Medium</option>
                          <option value="high" selected>High</option>
                          <option value="critical">Critical</option>
                      </select>
                  </div>
                  <div class="row mb-3">
                      <div class="col-md-6">
                          <label for="alertStart" class="form-label">Start Time</label>
                          <input type="datetime-local" class="form-control" id="alertStart" required>
                      </div>
                      <div class="col-md-6">
                          <label for="alertDuration" class="form-label">Duration (hours)</label>
                          <input type="number" class="form-control" id="alertDuration" min="1" value="24">
                      </div>
                  </div>
                  <div class="mb-3">
                      <label for="alertDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="alertDescription" rows="3" required></textarea>
                  </div>
                  <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="sendNotification" checked>
                      <label class="form-check-label" for="sendNotification">Send immediate notification to affected areas</label>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="saveAlert">Create Alert</button>
          </div>
      </div>
  </div>
</div>

<!-- Sync Data Modal -->
<div class="modal fade" id="syncDataModal" tabindex="-1" aria-labelledby="syncDataModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="syncDataModalLabel">Sync Forecast Data</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Select Data Sources</label>
                  <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" id="syncNasa" checked>
                      <label class="form-check-label" for="syncNasa">NASA Earth Data (Wildfire, Satellite)</label>
                  </div>
                  <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" id="syncFfwc" checked>
                      <label class="form-check-label" for="syncFfwc">FFWC (Flood Data)</label>
                  </div>
                  <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" id="syncWeather">
                      <label class="form-check-label" for="syncWeather">OpenWeatherMap (Storms)</label>
                  </div>
              </div>
              <div class="alert alert-info">
                  <i class="bi bi-info-circle"></i> Last sync: 2025-05-15 03:45 (15 minutes ago)
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="startSync">Start Sync</button>
          </div>
      </div>
  </div>
</div>

<!-- Alert Details Modal -->
<div class="modal fade" id="alertDetailsModal" tabindex="-1" aria-labelledby="alertDetailsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="alertDetailsModalLabel">Flood Alert - Sylhet District</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="row mb-4">
                  <div class="col-md-6">
                      <h6>Alert Details</h6>
                      <p><strong>Alert ID:</strong> #FLO-2054</p>
                      <p><strong>Issued:</strong> 2025-05-20 14:00 by FFWC Auto-Detection</p>
                      <p><strong>Severity:</strong> <span class="badge bg-warning">High</span></p>
                      <p><strong>Affected Areas:</strong> Sylhet City, Sunamganj, Habiganj</p>
                  </div>
                  <div class="col-md-6">
                      <h6>Forecast Data</h6>
                      <p><strong>Water Level:</strong> 8.2m (above danger level)</p>
                      <p><strong>Rainfall (24h):</strong> 210mm</p>
                      <p><strong>Predicted Peak:</strong> 8.5m at 2025-05-21 18:00</p>
                      <p><strong>Duration:</strong> 48-72 hours</p>
                  </div>
              </div>
              
              <div class="mb-4">
                  <h6>Historical Context</h6>
                  <div class="chart-container" style="height: 200px;">
                      <!-- Chart would show historical flood levels -->
                      <img src="https://via.placeholder.com/600x200?text=Water+Level+Trend+Chart" alt="Historical Chart" class="img-fluid">
                  </div>
              </div>
              
              <div class="mb-4">
                  <h6>Recommended Actions</h6>
                  <ul>
                      <li>Activate emergency response teams in affected areas</li>
                      <li>Pre-position drones with medical supplies in Sylhet</li>
                      <li>Issue public warning via SMS/email</li>
                      <li>Coordinate with local authorities for evacuation planning</li>
                  </ul>
              </div>
              
              <div class="mb-3">
                  <h6>Send Notification</h6>
                  <textarea class="form-control mb-2" rows="3" placeholder="Custom notification message...">URGENT: Flood warning for Sylhet region. Water levels expected to rise to 8.5m. Prepare for possible evacuation.</textarea>
                  <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" id="notifySms" checked>
                      <label class="form-check-label" for="notifySms">Send SMS alerts</label>
                  </div>
                  <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" id="notifyEmail" checked>
                      <label class="form-check-label" for="notifyEmail">Send Email alerts</label>
                  </div>
                  <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="notifyApp">
                      <label class="form-check-label" for="notifyApp">Push notification to app users</label>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary">Save Updates</button>
              <button type="button" class="btn btn-success">Send Notification</button>
          </div>
      </div>
  </div>
</div>
<!-- Add Donation Modal -->
<div class="modal fade" id="addDonationModal" tabindex="-1" aria-labelledby="addDonationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="addDonationModalLabel">Add Manual Donation</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="addDonationForm">
                  <div class="mb-3">
                      <label for="donorName" class="form-label">Donor Name</label>
                      <input type="text" class="form-control" id="donorName" required>
                  </div>
                  <div class="mb-3">
                      <label for="donorEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="donorEmail">
                  </div>
                  <div class="mb-3">
                      <label for="donorPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="donorPhone">
                  </div>
                  <div class="mb-3">
                      <label for="donationAmount" class="form-label">Amount ($)</label>
                      <input type="number" class="form-control" id="donationAmount" min="1" required>
                  </div>
                  <div class="mb-3">
                      <label for="paymentMethod" class="form-label">Payment Method</label>
                      <select class="form-select" id="paymentMethod" required>
                          <option value="">Select Method</option>
                          <option value="credit_card">Credit Card</option>
                          <option value="bkash">bKash</option>
                          <option value="bank_transfer">Bank Transfer</option>
                          <option value="cash">Cash</option>
                      </select>
                  </div>
                  <div class="mb-3">
                      <label for="transactionId" class="form-label">Transaction ID</label>
                      <input type="text" class="form-control" id="transactionId">
                  </div>
                  <div class="mb-3">
                      <label for="donationNotes" class="form-label">Notes</label>
                      <textarea class="form-control" id="donationNotes" rows="3"></textarea>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="saveDonation">Save Donation</button>
          </div>
      </div>
  </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="exportModalLabel">Export Donations</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label for="exportFormat" class="form-label">Format</label>
                  <select class="form-select" id="exportFormat">
                      <option value="csv">CSV</option>
                      <option value="excel">Excel</option>
                      <option value="pdf">PDF</option>
                  </select>
              </div>
              <div class="mb-3">
                  <label for="exportDateRange" class="form-label">Date Range</label>
                  <select class="form-select" id="exportDateRange">
                      <option value="all">All Time</option>
                      <option value="this_month">This Month</option>
                      <option value="last_month">Last Month</option>
                      <option value="custom">Custom Range</option>
                  </select>
              </div>
              <div class="row mb-3" id="customDateRange" style="display: none;">
                  <div class="col-md-6">
                      <label for="exportStartDate" class="form-label">Start Date</label>
                      <input type="date" class="form-control" id="exportStartDate">
                  </div>
                  <div class="col-md-6">
                      <label for="exportEndDate" class="form-label">End Date</label>
                      <input type="date" class="form-control" id="exportEndDate">
                  </div>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="exportDonations">Export</button>
          </div>
      </div>
  </div>
</div> 
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple script to handle sidebar toggle on mobile
        document.addEventListener('DOMContentLoaded', function() {
            // This would be replaced with actual data fetching in a real application
            console.log('Admin dashboard loaded');
            
          // Handle Export Date Range Toggle
document.getElementById('exportDateRange').addEventListener('change', function() {
    const customRange = document.getElementById('customDateRange');
    if (this.value === 'custom') {
        customRange.style.display = 'flex';
    } else {
        customRange.style.display = 'none';
    }
});

// Save Donation
document.getElementById('saveDonation').addEventListener('click', function() {
    const form = document.getElementById('addDonationForm');
    if (form.checkValidity()) {
        // Simulate AJAX call
        alert('Donation recorded successfully!');
        $('#addDonationModal').modal('hide');
        form.reset();
    } else {
        form.reportValidity();
    }
});

// Export Donations
document.getElementById('exportDonations').addEventListener('click', function() {
    const format = document.getElementById('exportFormat').value;
    const range = document.getElementById('exportDateRange').value;
    let startDate, endDate;
    
    if (range === 'custom') {
        startDate = document.getElementById('exportStartDate').value;
        endDate = document.getElementById('exportEndDate').value;
        if (!startDate || !endDate) {
            alert('Please select a valid date range');
            return;
        }
    }
    
    alert(`Exporting donations (${format}) for ${range} range...`);
    $('#exportModal').modal('hide');
});
        });


    // Toggle password fields in edit modal
document.getElementById('changePasswordCheck').addEventListener('change', function() {
    const passwordFields = document.querySelectorAll('.password-fields');
    passwordFields.forEach(field => {
        field.style.display = this.checked ? 'block' : 'none';
    });
});

// Save new user
document.getElementById('saveUser').addEventListener('click', function() {
    const form = document.getElementById('addUserForm');
    if (form.checkValidity()) {
        if (document.getElementById('userPassword').value !== document.getElementById('userConfirmPassword').value) {
            alert('Passwords do not match!');
            return;
        }
        // Simulate AJAX call
        alert('User created successfully!');
        $('#addUserModal').modal('hide');
        form.reset();
    } else {
        form.reportValidity();
    }
});

// Edit user (would be triggered from table row)
document.querySelectorAll('.btn-edit-user').forEach(btn => {
    btn.addEventListener('click', function() {
        // In real app, fetch user data from server
        const userId = this.getAttribute('data-user-id');
        document.getElementById('editUserId').value = userId;
        // Populate form with user data (simulated)
        document.getElementById('editUserFullName').value = "Sample User";
        document.getElementById('editUserEmail').value = "user@example.com";
        document.getElementById('editUserPhone').value = "+8801XXXXXXXX";
        document.getElementById('editUserRole').value = "user";
        document.getElementById('editUserStatus').value = "active";
        $('#editUserModal').modal('show');
    });
});

// Update user
document.getElementById('updateUser').addEventListener('click', function() {
    const form = document.getElementById('editUserForm');
    if (form.checkValidity()) {
        const changePassword = document.getElementById('changePasswordCheck').checked;
        if (changePassword) {
            if (document.getElementById('editUserPassword').value !== 
                document.getElementById('editUserConfirmPassword').value) {
                alert('Passwords do not match!');
                return;
            }
        }
        // Simulate AJAX call
        alert('User updated successfully!');
        $('#editUserModal').modal('hide');
    } else {
        form.reportValidity();
    }
});    


// Change response template based on type
document.getElementById('responseType').addEventListener('change', function() {
    const responseText = document.getElementById('bulkResponseText');
    switch(this.value) {
        case 'generic_thanks':
            responseText.value = "Thank you for your feedback! We appreciate you taking the time to share your experience with Cloud Drone.";
            break;
        case 'feature_request':
            responseText.value = "Thank you for your suggestion! We've added your feature request to our development roadmap.";
            break;
        case 'complaint':
            responseText.value = "We sincerely apologize for your experience. Our team is looking into this matter and we'll follow up with you directly.";
            break;
        case 'custom':
            responseText.value = "";
            break;
    }
});

// View review modal (would be triggered from table)
document.querySelectorAll('.btn-view-review').forEach(btn => {
    btn.addEventListener('click', function() {
        // In real app, fetch review data from server
        const reviewId = this.getAttribute('data-review-id');
        // Populate modal with review data (simulated)
        $('#viewReviewModal').modal('show');
    });
});

// Save review response
document.querySelector('#viewReviewModal .btn-primary').addEventListener('click', function() {
    const responseText = document.querySelector('#viewReviewModal textarea').value;
    if (responseText.trim() === '') {
        alert('Please enter a response before saving');
        return;
    }
    // Simulate AJAX call
    alert('Response saved successfully!');
    $('#viewReviewModal').modal('hide');
});


document.addEventListener('DOMContentLoaded', function() {
    // Toggle API key visibility
    document.querySelectorAll('[id^="toggle"]').forEach(button => {
        button.addEventListener('click', function() {
            const inputId = this.id.replace('toggle', '').toLowerCase() + 'Key';
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                this.innerHTML = '<i class="bi bi-eye-slash"></i>';
            } else {
                input.type = 'password';
                this.innerHTML = '<i class="bi bi-eye"></i>';
            }
        });
    });

    // Show/hide AWS credentials based on backup location
    document.getElementById('backupLocation').addEventListener('change', function() {
        const awsSection = document.getElementById('awsCredentials');
        awsSection.style.display = this.value === 'aws' ? 'block' : 'none';
    });

    // Form submissions
    document.querySelectorAll('#settings .tab-pane form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formId = this.id;
            // Simulate AJAX save
            alert(`${formId.replace('SettingsForm', '')} settings saved successfully!`);
        });
    });

    // Color preview
    const colorInputs = document.querySelectorAll('input[type="color"]');
    colorInputs.forEach(input => {
        input.addEventListener('input', function() {
            document.documentElement.style.setProperty(`--${this.id.replace('Color', '')}-color`, this.value);
        });
    });
});

// Save new alert
document.getElementById('saveAlert').addEventListener('click', function() {
    const form = document.getElementById('newAlertForm');
    if (form.checkValidity()) {
        // Simulate AJAX call
        alert('Disaster alert created successfully!');
        $('#newAlertModal').modal('hide');
        form.reset();
    } else {
        form.reportValidity();
    }
});

// Sync data from sources
document.getElementById('startSync').addEventListener('click', function() {
    const sources = [];
    if (document.getElementById('syncNasa').checked) sources.push('NASA');
    if (document.getElementById('syncFfwc').checked) sources.push('FFWC');
    if (document.getElementById('syncWeather').checked) sources.push('OpenWeather');
    
    if (sources.length === 0) {
        alert('Please select at least one data source');
        return;
    }
    
    // Simulate sync process
    const syncBtn = this;
    syncBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Syncing...';
    syncBtn.disabled = true;
    
    setTimeout(function() {
        syncBtn.innerHTML = 'Start Sync';
        syncBtn.disabled = false;
        alert(`Successfully synced data from: ${sources.join(', ')}`);
        $('#syncDataModal').modal('hide');
    }, 2000);
});

// View alert details (would be triggered from table)
document.querySelectorAll('.btn-view-alert').forEach(btn => {
    btn.addEventListener('click', function() {
        // In real app, fetch alert data from server
        const alertId = this.getAttribute('data-alert-id');
        // Populate modal with alert data (simulated)
        $('#alertDetailsModal').modal('show');
    });
});

// Initialize map (simplified example)
function initDisasterMap() {
    // In a real implementation, this would use Google Maps/Leaflet API
    console.log('Map would be initialized here with disaster data');
}
document.addEventListener('DOMContentLoaded', initDisasterMap);

    </script>
</body>
</html>