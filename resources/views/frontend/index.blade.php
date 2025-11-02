{{-- @extends('frontend/layout')

@section('meta_title', 'Starter Template')
@section('meta_description', '')
@section('meta_keywords', '')
@section('meta_tags')
@endsection

@section('custom_css')
@endsection

@section('content')
    <!-- Hero Section -->
    <div class="row align-items-center mb-5 py-4">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-3">Welcome to Laravel 11</h1>
            <p class="lead text-muted mb-2">
                Experience the latest features of Laravel 11 with Breeze authentication,
                designed for modern web development.
            </p>
            <p class="text-muted small">
                <i class="fab fa-bootstrap me-1"></i> Bootstrap 5.3 &nbsp; | &nbsp;
                <i class="fab fa-js me-1"></i> jQuery 3.7
            </p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="#features" class="btn btn-primary btn-lg px-4">Explore Features</a>
                <a href="https://laravel.com/docs/11.x" target="_blank"
                    class="btn btn-outline-secondary btn-lg px-4">Documentation</a>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <img src="https://picsum.photos/600/400" alt="Laravel 11" class="img-fluid rounded-3 shadow">
        </div>
    </div>

    <!-- Laravel 11 Features -->
    <div class="row g-4 mb-5" id="features">
        <div class="col-12">
            <h2 class="text-center mb-5">Laravel 11 Features</h2>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-bolt fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Performance</h5>
                    <p class="card-text text-muted">Optimized for speed with improved caching and faster response
                        times.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Security</h5>
                    <p class="card-text text-muted">Enhanced security features with Breeze authentication
                        integration.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-code fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Developer Experience</h5>
                    <p class="card-text text-muted">Improved tooling and simplified configuration for better DX.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-mobile-alt fa-3x text-info mb-3"></i>
                    <h5 class="card-title">API First</h5>
                    <p class="card-text text-muted">Built with API development in mind, perfect for modern
                        applications.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Getting Started Section -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <h2 class="text-center mb-5">Getting Started</h2>
        </div>

        <div class="col-md-10 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Project Setup and Development Workflow</h4>
                        <div>
                            <button id="copy-all" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fas fa-copy me-1"></i> Copy All
                            </button>
                            <button id="expand-all" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-expand me-1"></i> Expand All
                            </button>
                        </div>
                    </div>

                    <div class="accordion" id="setupAccordion">
                        <!-- Step 1 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step1">
                                    <span class="badge bg-primary me-2">1</span> Clone the Repository
                                </button>
                            </h2>
                            <div id="step1" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>git clone https://github.com/your-repo-url.git</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="git clone https://github.com/your-repo-url.git">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step2">
                                    <span class="badge bg-primary me-2">2</span> Navigate to the Project Directory
                                </button>
                            </h2>
                            <div id="step2" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>cd your-project-directory</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="cd your-project-directory">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step3">
                                    <span class="badge bg-primary me-2">3</span> Create and Switch to a New Feature
                                    Branch
                                </button>
                            </h2>
                            <div id="step3" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>git checkout -b your-branch-name</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="git checkout -b your-branch-name">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step4">
                                    <span class="badge bg-primary me-2">4</span> Set Up the Environment File
                                </button>
                            </h2>
                            <div id="step4" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>cp .env.example .env</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="cp .env.example .env">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 5 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step5">
                                    <span class="badge bg-primary me-2">5</span> Configure Your Database
                                </button>
                            </h2>
                            <div id="step5" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <p class="text-muted mb-3">Open the <code>.env</code> file and update the
                                        database credentials. Create the database manually in phpMyAdmin or your
                                        preferred MySQL interface.</p>
                                    <div class="bg-dark text-light p-3 rounded mb-2">
                                        <small>DB_CONNECTION=mysql<br>
                                            DB_HOST=127.0.0.1<br>
                                            DB_PORT=3306<br>
                                            DB_DATABASE=your_database_name<br>
                                            DB_USERNAME=your_username<br>
                                            DB_PASSWORD=your_password</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-secondary copy-btn"
                                        data-code="DB_CONNECTION=mysql
                                                DB_HOST=127.0.0.1
                                                DB_PORT=3306
                                                DB_DATABASE=your_database_name
                                                DB_USERNAME=your_username
                                                DB_PASSWORD=your_password">
                                        <i class="fas fa-copy me-1"></i> Copy DB Config
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 6 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step6">
                                    <span class="badge bg-primary me-2">6</span> Install PHP Dependencies
                                </button>
                            </h2>
                            <div id="step6" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>composer install</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="composer install">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 7 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step7">
                                    <span class="badge bg-primary me-2">7</span> Generate Application Key
                                </button>
                            </h2>
                            <div id="step7" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>php artisan key:generate</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="php artisan key:generate">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 8 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step8">
                                    <span class="badge bg-primary me-2">8</span> Run Migrations and Seed the
                                    Database
                                </button>
                            </h2>
                            <div id="step8" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>php artisan migrate:fresh --seed</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="php artisan migrate:fresh --seed">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 9-14 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step9-14">
                                    <span class="badge bg-primary me-2">9-14</span> Git Workflow and Pull Request
                                </button>
                            </h2>
                            <div id="step9-14" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="mb-3">
                                        <h6>Stage Your Changes</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git add .</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git add .">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Commit Your Changes</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git commit -m "Add: feature description"</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code='git commit -m "Add: feature description"'>
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Sync with Develop Branch</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git checkout develop<br>git fetch --all<br>git pull origin
                                                develop</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git checkout develop
                                                                git fetch --all
                                                                git pull origin develop">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Merge Develop into Your Branch</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git checkout your-branch-name<br>git merge develop</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git checkout your-branch-name
                                                    git merge develop">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Push Your Feature Branch</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git push origin your-branch-name</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git push origin your-branch-name">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <h6>Submit a Pull Request</h6>
                                        <p class="text-muted">Go to the GitHub repository. Open a Pull Request from
                                            your branch to the <code>develop</code> branch. Add a descriptive title
                                            and summary of your changes.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <button id="mark-completed" class="btn btn-success me-2">
                            <i class="fas fa-check-circle me-1"></i> Mark All as Completed
                        </button>
                        <button id="reset-steps" class="btn btn-outline-secondary">
                            <i class="fas fa-redo me-1"></i> Reset Progress
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('custom_js')
    <script>
        $(document).ready(function() {
            // Copy button functionality
            $('.copy-btn').click(function() {
                const code = $(this).data('code');
                navigator.clipboard.writeText(code).then(function() {
                    const originalText = $(this).html();
                    $(this).html('<i class="fas fa-check"></i>');
                    setTimeout(() => {
                        $(this).html(originalText);
                    }, 2000);
                }.bind(this));
            });

            // Copy all commands
            $('#copy-all').click(function() {
                let allCommands = '';
                $('.copy-btn').each(function() {
                    allCommands += $(this).data('code') + '\n\n';
                });

                navigator.clipboard.writeText(allCommands).then(function() {
                    const originalText = $(this).html();
                    $(this).html('<i class="fas fa-check me-1"></i> Copied!');
                    setTimeout(() => {
                        $(this).html(originalText);
                    }, 2000);
                }.bind(this));
            });

            // Expand all accordion items
            $('#expand-all').click(function() {
                if ($(this).data('expanded')) {
                    $('.accordion-collapse').removeClass('show');
                    $(this).html('<i class="fas fa-expand me-1"></i> Expand All');
                    $(this).data('expanded', false);
                } else {
                    $('.accordion-collapse').addClass('show');
                    $(this).html('<i class="fas fa-compress me-1"></i> Collapse All');
                    $(this).data('expanded', true);
                }
            });

            // Mark all as completed
            $('#mark-completed').click(function() {
                $('.accordion-button').addClass('completed');
                $('.badge').addClass('bg-success').removeClass('bg-primary');
                $(this).html('<i class="fas fa-check-circle me-1"></i> All Completed!').addClass(
                    'disabled');
                $('#reset-steps').show();
            });

            // Reset progress
            $('#reset-steps').click(function() {
                $('.accordion-button').removeClass('completed');
                $('.badge').addClass('bg-primary').removeClass('bg-success');
                $('#mark-completed').html('<i class="fas fa-check-circle me-1"></i> Mark All as Completed')
                    .removeClass('disabled');
                $(this).hide();
            }).hide();

            // Step completion tracking
            $('.accordion-button').click(function() {
                $(this).addClass('completed');
                const badge = $(this).find('.badge');
                badge.addClass('bg-success').removeClass('bg-primary');

                // Check if all steps are completed
                if ($('.accordion-button.completed').length === $('.accordion-button').length) {
                    $('#mark-completed').click();
                }
            });
        });
    </script>
@endSection --}}

@extends('frontend/layout')

@section('meta_title', 'Starter Template')
@section('meta_description',
    'Laravel 11 Starter with Spatie packages & Multi-Tenant Subdomain Architecture. Developed
    by Mr RAAN.')
@section('meta_keywords', 'Laravel 11, Spatie, Multi-Tenant, Subdomain, Starter Template, Mr RAAN')
@section('meta_tags')
@endsection

@section('custom_css')
@endsection

@section('content')
    <!-- Hero Section -->
    <div class="row align-items-center mb-5 py-4">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-3">Welcome to Laravel 11</h1>
            <p class="lead text-muted mb-2">
                Experience the latest features of Laravel 11 with Breeze authentication,
                Spatie packages, and multi-tenant subdomain support.
            </p>
            <p class="text-muted small">
                Developed by <a href="https://github.com/hiafraan" target="_blank">Mr RAAN</a> &nbsp; | &nbsp;
                <i class="fab fa-bootstrap me-1"></i> Bootstrap 5.3 &nbsp; | &nbsp;
                <i class="fab fa-js me-1"></i> jQuery 3.7
            </p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="#features" class="btn btn-primary btn-lg px-4">Explore Features</a>
                <a href="https://laravel.com/docs/11.x" target="_blank"
                    class="btn btn-outline-secondary btn-lg px-4">Documentation</a>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <img src="https://picsum.photos/600/400" alt="Laravel 11" class="img-fluid rounded-3 shadow">
        </div>
    </div>

    <!-- Project Features -->
    <div class="row g-4 mb-5" id="features">
        <div class="col-12">
            <h2 class="text-center mb-5">Project Features</h2>
        </div>

        <!-- Breeze Authentication -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Breeze Auth</h5>
                    <p class="text-muted small">Login, registration, and password reset ready.</p>
                </div>
            </div>
        </div>

        <!-- Spatie Roles & Permissions -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Spatie RBAC</h5>
                    <p class="text-muted small">Roles and permissions for secure access control.</p>
                </div>
            </div>
        </div>

        <!-- Multi-Tenant Shared DB -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-network-wired fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Multi-Tenant</h5>
                    <p class="text-muted small">Subdomain-based tenants using a shared database.</p>
                </div>
            </div>
        </div>

        <!-- Developer Experience -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-code fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Developer Friendly</h5>
                    <p class="text-muted small">Clean, modular code ready for rapid development.</p>
                </div>
            </div>
        </div>
    </div>



    <!-- Getting Started Section -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <h2 class="text-center mb-5">Getting Started</h2>
        </div>

        <div class="col-md-10 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Project Setup and Development Workflow</h4>
                        <div>
                            <button id="copy-all" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fas fa-copy me-1"></i> Copy All
                            </button>
                            <button id="expand-all" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-expand me-1"></i> Expand All
                            </button>
                        </div>
                    </div>

                    <div class="accordion" id="setupAccordion">
                        <!-- Step 1 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step1">
                                    <span class="badge bg-primary me-2">1</span> Clone the Repository
                                </button>
                            </h2>
                            <div id="step1" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>git clone https://github.com/your-repo-url.git</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="git clone https://github.com/your-repo-url.git">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step2">
                                    <span class="badge bg-primary me-2">2</span> Navigate to Project Directory
                                </button>
                            </h2>
                            <div id="step2" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>cd your-project-directory</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="cd your-project-directory">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step3">
                                    <span class="badge bg-primary me-2">3</span> Create and Switch to a New Feature Branch
                                </button>
                            </h2>
                            <div id="step3" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>git checkout -b your-branch-name</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="git checkout -b your-branch-name">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step4">
                                    <span class="badge bg-primary me-2">4</span> Set Up the Environment File
                                </button>
                            </h2>
                            <div id="step4" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>cp .env.example .env</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="cp .env.example .env">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 5 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step5">
                                    <span class="badge bg-primary me-2">5</span> Configure Your Database
                                </button>
                            </h2>
                            <div id="step5" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <p class="text-muted mb-3">Update your <code>.env</code> with database credentials and
                                        create the database.</p>
                                    <div class="bg-dark text-light p-3 rounded mb-2">
                                        <small>DB_CONNECTION=mysql<br>
                                            DB_HOST=127.0.0.1<br>
                                            DB_PORT=3306<br>
                                            DB_DATABASE=your_database_name<br>
                                            DB_USERNAME=your_username<br>
                                            DB_PASSWORD=your_password</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-secondary copy-btn"
                                        data-code="DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password">
                                        <i class="fas fa-copy me-1"></i> Copy DB Config
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 6 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step6">
                                    <span class="badge bg-primary me-2">6</span> Install PHP Dependencies
                                </button>
                            </h2>
                            <div id="step6" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>composer install</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="composer install">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 7 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step7">
                                    <span class="badge bg-primary me-2">7</span> Generate Application Key
                                </button>
                            </h2>
                            <div id="step7" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>php artisan key:generate</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="php artisan key:generate">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 8 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step8">
                                    <span class="badge bg-primary me-2">8</span> Run Migrations and Seed the Database
                                </button>
                            </h2>
                            <div id="step8" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <code>php artisan migrate:fresh --seed</code>
                                        <button class="btn btn-sm btn-outline-secondary copy-btn"
                                            data-code="php artisan migrate:fresh --seed">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 9-14: Git Workflow and Pull Request -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#step9-14">
                                    <span class="badge bg-primary me-2">9-14</span> Git Workflow and Pull Request
                                </button>
                            </h2>
                            <div id="step9-14" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                <div class="accordion-body">
                                    <div class="mb-3">
                                        <h6>Stage Your Changes</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git add .</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git add .">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Commit Your Changes</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git commit -m "Add: feature description"</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code='git commit -m "Add: feature description"'>
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Sync with Develop Branch</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git checkout develop<br>git fetch --all<br>git pull origin develop</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git checkout develop
git fetch --all
git pull origin develop">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Merge Develop into Your Branch</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git checkout your-branch-name<br>git merge develop</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git checkout your-branch-name
git merge develop">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <h6>Push Your Feature Branch</h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <code>git push origin your-branch-name</code>
                                            <button class="btn btn-sm btn-outline-secondary copy-btn"
                                                data-code="git push origin your-branch-name">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <h6>Submit a Pull Request</h6>
                                        <p class="text-muted">Go to the GitHub repository. Open a Pull Request from your
                                            branch to the <code>develop</code> branch. Add a descriptive title and summary
                                            of your changes.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mt-4 text-center">
                        <button id="mark-completed" class="btn btn-success me-2">
                            <i class="fas fa-check-circle me-1"></i> Mark All as Completed
                        </button>
                        <button id="reset-steps" class="btn btn-outline-secondary">
                            <i class="fas fa-redo me-1"></i> Reset Progress
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer / Developed By -->
    <div class="row mt-5">
        <div class="col-12 text-center text-muted">
            <small>
                Developed by
                <a href="https://github.com/hiafraan" target="_blank" class="text-decoration-none">
                    Mr RAAN
                </a>
            </small>
        </div>
    </div>
@endsection

@section('custom_js')
    <script>
        $(document).ready(function() {
            // Copy button functionality
            $('.copy-btn').click(function() {
                const code = $(this).data('code');
                navigator.clipboard.writeText(code).then(function() {
                    const originalText = $(this).html();
                    $(this).html('<i class="fas fa-check"></i>');
                    setTimeout(() => {
                        $(this).html(originalText);
                    }, 2000);
                }.bind(this));
            });

            // Copy all commands
            $('#copy-all').click(function() {
                let allCommands = '';
                $('.copy-btn').each(function() {
                    allCommands += $(this).data('code') + '\n\n';
                });

                navigator.clipboard.writeText(allCommands).then(function() {
                    const originalText = $(this).html();
                    $(this).html('<i class="fas fa-check me-1"></i> Copied!');
                    setTimeout(() => {
                        $(this).html(originalText);
                    }, 2000);
                }.bind(this));
            });

            // Expand all accordion items
            $('#expand-all').click(function() {
                if ($(this).data('expanded')) {
                    $('.accordion-collapse').removeClass('show');
                    $(this).html('<i class="fas fa-expand me-1"></i> Expand All');
                    $(this).data('expanded', false);
                } else {
                    $('.accordion-collapse').addClass('show');
                    $(this).html('<i class="fas fa-compress me-1"></i> Collapse All');
                    $(this).data('expanded', true);
                }
            });

            // Mark all as completed
            $('#mark-completed').click(function() {
                $('.accordion-button').addClass('completed');
                $('.badge').addClass('bg-success').removeClass('bg-primary');
                $(this).html('<i class="fas fa-check-circle me-1"></i> All Completed!').addClass(
                    'disabled');
                $('#reset-steps').show();
            });

            // Reset progress
            $('#reset-steps').click(function() {
                $('.accordion-button').removeClass('completed');
                $('.badge').addClass('bg-primary').removeClass('bg-success');
                $('#mark-completed').html('<i class="fas fa-check-circle me-1"></i> Mark All as Completed')
                    .removeClass('disabled');
                $(this).hide();
            }).hide();

            // Step completion tracking
            $('.accordion-button').click(function() {
                $(this).addClass('completed');
                const badge = $(this).find('.badge');
                badge.addClass('bg-success').removeClass('bg-primary');

                // Check if all steps are completed
                if ($('.accordion-button.completed').length === $('.accordion-button').length) {
                    $('#mark-completed').click();
                }
            });
        });
    </script>
@endsection
