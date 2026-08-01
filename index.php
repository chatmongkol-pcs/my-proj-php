<?php
@session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Enterprise Management System</title>

    <?php include 'center/linkcss.php'; ?>
    
    <!-- Custom inline style เพื่อยกระดับ Bootstrap ให้ดูแพงขึ้น -->
    <style>
        :root {
            --erp-primary: #0f172a;
            --erp-accent: #2563eb;
            --erp-bg-soft: #f8fafc;
        }
        body {
            background-color: var(--erp-bg-soft);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .navbar-brand-badge {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }
        .hero-section {
            background: linear-gradient(180deg, #ffffff 0%, var(--erp-bg-soft) 100%);
            border-bottom: 1px solid #e2e8f0;
        }
        .card-hover {
            transition: all 0.25s ease-in-out;
            border: 1px solid #e2e8f0;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.1) !important;
            border-color: #cbd5e1;
        }
        .icon-box {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-3 shadow-sm" style="background-color: var(--erp-primary) !important;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold gap-2" href="#">
            <span class="navbar-brand-badge text-white p-2 rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-layers-fill fs-6"></i>
            </span>
            <span>ERP <span class="text-primary-emphasis fw-light">Enterprise</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-1 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link active px-3" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="#modules">Modules</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="#features">Features</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-outline-light btn-sm px-3 rounded-pill" href="#contact">Contact</a>
                </li>
                <li class="nav-item ms-lg-1">
                    <a class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm" href="user/login.php">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container py-4 text-center">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-semibold mb-3">
                    <i class="bi bi-shield-check me-1"></i> Next-Gen Enterprise Solution
                </span>
                <h1 class="display-5 fw-bold text-dark tracking-tight">
                    Centralized Business Intelligence & Resource Planning
                </h1>
                <p class="lead text-secondary mt-3 mx-auto" style="max-width: 680px;">
                    Streamline operations, optimize inventory, track purchasing, and gain real-time sales visibility—all within a single secure ecosystem.
                </p>
                <div class="mt-4 d-flex justify-content-center gap-2">
                    <a href="user/login.php" class="btn btn-primary btn-lg px-4 shadow-sm rounded-3">
                        Access Dashboard
                    </a>
                    <a href="#modules" class="btn btn-outline-secondary btn-lg px-4 rounded-3">
                        Explore Modules
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Grid -->
<section class="container my-5">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card card-hover border-0 rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem;">Employees</span>
                        <div class="icon-box bg-primary-subtle text-primary fs-5">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1">128</h2>
                    <span class="text-success small fw-semibold"><i class="bi bi-arrow-up-short"></i> Active Users</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-hover border-0 rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem;">Products</span>
                        <div class="icon-box bg-success-subtle text-success fs-5">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1">5,430</h2>
                    <span class="text-muted small">Inventory Items</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-hover border-0 rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem;">Orders</span>
                        <div class="icon-box bg-warning-subtle text-warning fs-5">
                            <i class="bi bi-cart-check-fill"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1">1,254</h2>
                    <span class="text-muted small">Completed Orders</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-hover border-0 rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem;">Revenue</span>
                        <div class="icon-box bg-danger-subtle text-danger fs-5">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1">$82K</h2>
                    <span class="text-success small fw-semibold"><i class="bi bi-arrow-up-short"></i> +12% this month</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modules Section -->
<section class="container py-5" id="modules">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Core Enterprise Modules</h2>
        <p class="text-secondary mx-auto" style="max-width: 500px;">Integrated solutions designed to streamline every business unit.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card card-hover h-100 border-0 rounded-3 bg-white p-2">
                <div class="card-body">
                    <div class="icon-box bg-primary text-white mb-3 shadow-sm">
                        <i class="bi bi-boxes fs-5"></i>
                    </div>
                    <h5 class="card-title fw-bold text-dark">Inventory</h5>
                    <p class="card-text text-secondary small">
                        Manage products, track real-time stock levels, and automate multi-warehouse inventory.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-hover h-100 border-0 rounded-3 bg-white p-2">
                <div class="card-body">
                    <div class="icon-box bg-success text-white mb-3 shadow-sm">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </div>
                    <h5 class="card-title fw-bold text-dark">Sales & CRM</h5>
                    <p class="card-text text-secondary small">
                        Track customer orders, manage pipeline, generate invoices, and analyze revenue metrics.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-hover h-100 border-0 rounded-3 bg-white p-2">
                <div class="card-body">
                    <div class="icon-box bg-warning text-white mb-3 shadow-sm">
                        <i class="bi bi-truck fs-5"></i>
                    </div>
                    <h5 class="card-title fw-bold text-dark">Purchasing</h5>
                    <p class="card-text text-secondary small">
                        Streamline supplier management, purchase orders, receiving, and procurement workflows.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-hover h-100 border-0 rounded-3 bg-white p-2">
                <div class="card-body">
                    <div class="icon-box bg-info text-white mb-3 shadow-sm">
                        <i class="bi bi-bar-chart-line-fill fs-5"></i>
                    </div>
                    <h5 class="card-title fw-bold text-dark">Analytics</h5>
                    <p class="card-text text-secondary small">
                        Generate comprehensive executive reports and monitor KPIs across all operations.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="bg-white py-5 border-top border-bottom" id="features">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Why Choose Our ERP?</h2>
            <p class="text-secondary">Enterprise-grade infrastructure built for scalability and performance.</p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="icon-box bg-light text-dark mb-3 rounded-circle border">
                        <i class="bi bi-shield-lock-fill fs-5 text-primary"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Enterprise Security</h6>
                    <p class="text-secondary small mb-0">Role-based access controls & data encryption.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="icon-box bg-light text-dark mb-3 rounded-circle border">
                        <i class="bi bi-lightning-charge-fill fs-5 text-warning"></i>
                    </div>
                    <h6 class="fw-bold text-dark">High Performance</h6>
                    <p class="text-secondary small mb-0">Real-time data synchronization with zero lag.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="icon-box bg-light text-dark mb-3 rounded-circle border">
                        <i class="bi bi-phone-fill fs-5 text-success"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Responsive Design</h6>
                    <p class="text-secondary small mb-0">Seamless experience across Desktop, Tablet & Mobile.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="icon-box bg-light text-dark mb-3 rounded-circle border">
                        <i class="bi bi-diagram-3-fill fs-5 text-info"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Flexible Scalability</h6>
                    <p class="text-secondary small mb-0">Adapts smoothly as your enterprise grows.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="container py-5" id="contact">
    <div class="rounded-4 p-5 text-center text-white shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <div class="position-relative z-1">
            <h2 class="fw-bold display-6">Ready to Transform Your Operations?</h2>
            <p class="text-light opacity-75 mt-3 mx-auto" style="max-width: 550px;">
                Empower your organization with real-time business insights and automated workflows today.
            </p>
            <a href="user/login.php" class="btn btn-primary btn-lg px-5 mt-2 rounded-pill shadow">
                Get Started Now <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4 border-top border-secondary-subtle" style="background-color: var(--erp-primary) !important;">
    <div class="container text-center">
        <p class="mb-1 fw-medium">ERP Enterprise Management System</p>
        <small class="text-secondary">© 2026 All Rights Reserved.</small>
    </div>
</footer>

<script src="center/linkjs.php"></script>

</body>
</html>