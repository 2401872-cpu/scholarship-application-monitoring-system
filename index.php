<?php
/**
 * 1. Landing Page
 * University of Batangas - Scholarship Application and Monitoring System
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Home';

$stmt = $conn->prepare(
    "SELECT Program_ID, Program_Name, Provider_Type, Provider_Name, Description, Application_Deadline, Academic_Term
     FROM scholarship_programs
     WHERE Program_Status = 'Open'
     ORDER BY Application_Deadline ASC
     LIMIT 4"
);
$stmt->execute();
$openPrograms = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar_public.php';
?>

<!-- Hero Banner -->
<section class="ub-hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="ub-hero-badge mb-3">
                    <i class="bi bi-shield-check me-1"></i> University of Batangas Scholarship Office
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Scholarship Application &amp; Monitoring System
                </h1>
                <p class="lead text-white-50 mb-4">
                    A centralized digital platform for University of Batangas students to view scholarship
                    checklists, submit validated online applications, upload required documents, and track
                    real-time status updates without repeated office visits.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= e(BASE_URL . '/public/scholarships.php') ?>" class="btn btn-accent btn-lg px-4">
                        <i class="bi bi-award me-2"></i>Browse Scholarships
                    </a>
                    <?php if (!is_logged_in()): ?>
                        <a href="<?= e(BASE_URL . '/public/register.php') ?>" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-person-plus me-2"></i>Register as Student
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-white text-dark rounded-4 p-4 shadow">
                    <h5 class="fw-bold text-navy mb-3">
                        <i class="bi bi-check2-circle text-primary me-2"></i>How the Process Works
                    </h5>
                    <ol class="list-group list-group-numbered list-group-flush small">
                        <li class="list-group-item px-0">Create your student account and complete your profile.</li>
                        <li class="list-group-item px-0">Review open internal or external scholarship checklists.</li>
                        <li class="list-group-item px-0">Fill out the application form and upload PDF/JPG/PNG requirements.</li>
                        <li class="list-group-item px-0">Receive your unique <code>Application ID</code> and track coordinator verification in real time.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key System Highlights -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="ub-card p-4 h-100">
                    <div class="stat-icon mb-3"><i class="bi bi-card-checklist"></i></div>
                    <h5 class="fw-bold text-navy">Clear Requirement Checklists</h5>
                    <p class="text-muted small mb-0">
                        View mandatory documents and signature notes upfront per internal or external scholarship to prevent incomplete submissions.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ub-card p-4 h-100">
                    <div class="stat-icon mb-3"><i class="bi bi-file-earmark-lock"></i></div>
                    <h5 class="fw-bold text-navy">Secure Document Uploads</h5>
                    <p class="text-muted small mb-0">
                        Upload Certificate of Indigency, ITR, TOR, and Endorsements securely (up to 10 MB) in compliance with RA 10173.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ub-card p-4 h-100">
                    <div class="stat-icon mb-3"><i class="bi bi-activity"></i></div>
                    <h5 class="fw-bold text-navy">Real-Time Status Tracking</h5>
                    <p class="text-muted small mb-0">
                        Monitor whether your application is Pending, Incomplete, Shortlisted, Approved, or Disapproved directly from your portal.
                    </p>
                </div>
            </div>
        </div>

        <!-- Featured Open Scholarships -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-navy mb-1">Open Scholarship Programs</h3>
                <p class="text-muted small mb-0">Currently accepting applications at the UB Scholarship Office</p>
            </div>
            <a href="<?= e(BASE_URL . '/public/scholarships.php') ?>" class="btn btn-outline-navy btn-sm">
                View All Scholarships <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if (empty($openPrograms)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No open scholarship programs are listed right now. Please check back later.</div>
                </div>
            <?php else: ?>
                <?php foreach ($openPrograms as $program): ?>
                    <div class="col-md-6">
                        <div class="ub-card p-4 h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge <?= $program['Provider_Type'] === 'Internal' ? 'bg-primary' : 'bg-info text-dark' ?>">
                                    <?= e($program['Provider_Type']) ?> Scholarship
                                </span>
                                <small class="text-muted">
                                    <i class="bi bi-calendar-event me-1"></i>Deadline: <?= e(date('M d, Y', strtotime($program['Application_Deadline']))) ?>
                                </small>
                            </div>
                            <h5 class="fw-bold text-navy mb-1"><?= e($program['Program_Name']) ?></h5>
                            <div class="small text-muted mb-2"><?= e($program['Provider_Name']) ?> &bull; <?= e($program['Academic_Term']) ?></div>
                            <p class="small text-secondary flex-grow-1"><?= e($program['Description']) ?></p>
                            <div class="mt-2">
                                <a href="<?= e(BASE_URL . '/public/scholarships.php?program_id=' . (int) $program['Program_ID']) ?>" class="btn btn-sm btn-navy">
                                    View Requirements &amp; Apply
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
