<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <!-- Header -->
        <div class="text-center mb-5">
            <div class="d-flex justify-content-center align-items-center mb-3">
                <i class="fas fa-cube fa-2x text-primary me-3"></i>
                <h1 class="h2 text-dark mb-0">ERP Dashboard</h1>
            </div>
            <h2 class="h4 text-muted fw-normal">Welcome, {{ Auth::user()->name }}</h2>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Subscription Card -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="card-title text-dark mb-2">Subscription Plan</h5>
                                <p class="card-text text-muted mb-3">
                                    {{ Auth::user()->tenant?->subscription?->plan->name ?? 'No plan yet' }}
                                </p>
                                <div class="d-flex gap-2">
                                    @if (Auth::user()->tenant?->subscription)
                                        <span class="badge bg-success">Active</span>
                                        <span class="badge bg-secondary">
                                            Renews:
                                            {{ \Carbon\Carbon::parse(Auth::user()->tenant->subscription->end_date)->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-rocket me-2"></i>Upgrade Plan
                                    </button>
                                    <button class="btn btn-outline-secondary">
                                        Manage Billing
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Action Card -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-building fa-3x text-primary mb-3"></i>
                            <h3 class="h4 text-dark mb-2">Access Your Workspace</h3>
                            <p class="text-muted mb-4">
                                Continue to your business management dashboard
                            </p>
                        </div>

                        @if (Auth::user()->tenant)
                            <a href="{{ route('dashboard', ['tenant' => Auth::user()->tenant->subdomain]) }}"
                                class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-arrow-right me-2"></i>Go to Dashboard
                            </a>
                        @else
                            <div class="alert alert-warning mb-0">
                                No workspace available. Please contact administrator.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Activity Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-clock text-primary me-2"></i>
                            Recent Activity
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Example Activity Items -->
                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">Subscription payment received</p>
                                <small class="text-muted">Today, 09:24 AM</small>
                            </div>
                        </div>

                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">New team member added</p>
                                <small class="text-muted">Yesterday, 03:15 PM</small>
                            </div>
                        </div>

                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">Security settings updated</p>
                                <small class="text-muted">Dec 8, 02:30 PM</small>
                            </div>
                        </div>

                        <div class="d-flex">
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">Invoice #INV-7842 generated</p>
                                <small class="text-muted">Dec 5, 11:20 AM</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <div class="card border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-cog fa-2x text-primary mb-3"></i>
                        <h6 class="card-title">Account Settings</h6>
                        <p class="card-text text-muted small">Update your profile and preferences</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-file-invoice fa-2x text-primary mb-3"></i>
                        <h6 class="card-title">Billing</h6>
                        <p class="card-text text-muted small">View invoices and payment history</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-question-circle fa-2x text-primary mb-3"></i>
                        <h6 class="card-title">Support</h6>
                        <p class="card-text text-muted small">Get help and documentation</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
