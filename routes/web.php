<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AchievementReviewController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AlumniExportController;
use App\Http\Controllers\AlumniImportController;
use App\Http\Controllers\AlumniProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\GraduationYearController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MyAchievementController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAchievementController;
use App\Http\Controllers\PublicJobController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\LegalizationRequestController;
use App\Http\Controllers\LegalizationWorkflowController;
use App\Http\Controllers\MyLegalizationController;
use App\Http\Controllers\PublicVerificationController;
use App\Http\Controllers\ExecutiveDashboardController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\TracerStudyAdminController;
use App\Http\Controllers\TracerStudyController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');

Route::middleware(['auth', 'is_active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Alumni Self-Service Profile
Route::middleware(['auth', 'is_active', 'role:Alumni'])->name('alumni-profile.')->group(function () {
    Route::get('/alumni-profile', [AlumniProfileController::class, 'index'])->name('index');
    Route::get('/alumni-profile/edit', [AlumniProfileController::class, 'edit'])->name('edit');
    Route::put('/alumni-profile', [AlumniProfileController::class, 'update'])->name('update');
    Route::post('/alumni-profile/photo', [AlumniProfileController::class, 'uploadPhoto'])->name('upload-photo');
    Route::delete('/alumni-profile/photo', [AlumniProfileController::class, 'removePhoto'])->name('remove-photo');
    Route::post('/alumni-profile/document', [AlumniProfileController::class, 'uploadDocument'])->name('upload-document');
    Route::delete('/alumni-profile/document/{documentId}', [AlumniProfileController::class, 'deleteDocument'])->name('delete-document');
});

// Alumni Management (Admin & Operator)
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view alumni'])->prefix('alumni-management')->name('alumni-management.')->group(function () {
    Route::get('/', [AlumniController::class, 'index'])->name('index');
    Route::get('/create', [AlumniController::class, 'create'])->name('create')->middleware('permission:create alumni');
    Route::post('/', [AlumniController::class, 'store'])->name('store')->middleware('permission:create alumni');
    Route::get('/import', [AlumniImportController::class, 'index'])->name('import')->middleware('permission:import alumni');
    Route::post('/import', [AlumniImportController::class, 'store'])->name('import.store')->middleware('permission:import alumni');
    Route::get('/export/csv', [AlumniExportController::class, 'csv'])->name('export.csv')->middleware('permission:export alumni');
    Route::get('/export/pdf', [AlumniExportController::class, 'pdf'])->name('export.pdf')->middleware('permission:export alumni');
    Route::get('/{alumni}', [AlumniController::class, 'show'])->name('show');
    Route::get('/{alumni}/edit', [AlumniController::class, 'edit'])->name('edit')->middleware('permission:edit alumni');
    Route::put('/{alumni}', [AlumniController::class, 'update'])->name('update')->middleware('permission:edit alumni');
    Route::delete('/{alumni}', [AlumniController::class, 'destroy'])->name('destroy')->middleware('permission:delete alumni');
});

// Master Data: Departments
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view departments'])->prefix('master-data')->name('departments.')->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index'])->name('index');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('create')->middleware('permission:create departments');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('store')->middleware('permission:create departments');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('edit')->middleware('permission:edit departments');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('update')->middleware('permission:edit departments');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('destroy')->middleware('permission:delete departments');
});

// Master Data: Graduation Years
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view graduation years'])->prefix('master-data')->name('graduation-years.')->group(function () {
    Route::get('/graduation-years', [GraduationYearController::class, 'index'])->name('index');
    Route::get('/graduation-years/create', [GraduationYearController::class, 'create'])->name('create')->middleware('permission:create graduation years');
    Route::post('/graduation-years', [GraduationYearController::class, 'store'])->name('store')->middleware('permission:create graduation years');
    Route::get('/graduation-years/{graduation_year}/edit', [GraduationYearController::class, 'edit'])->name('edit')->middleware('permission:edit graduation years');
    Route::put('/graduation-years/{graduation_year}', [GraduationYearController::class, 'update'])->name('update')->middleware('permission:edit graduation years');
    Route::delete('/graduation-years/{graduation_year}', [GraduationYearController::class, 'destroy'])->name('destroy')->middleware('permission:delete graduation years');
});

// Master Data: Classes
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view classes'])->prefix('master-data')->name('classes.')->group(function () {
    Route::get('/classes', [SchoolClassController::class, 'index'])->name('index');
    Route::get('/classes/create', [SchoolClassController::class, 'create'])->name('create')->middleware('permission:create classes');
    Route::post('/classes', [SchoolClassController::class, 'store'])->name('store')->middleware('permission:create classes');
    Route::get('/classes/{class}/edit', [SchoolClassController::class, 'edit'])->name('edit')->middleware('permission:edit classes');
    Route::put('/classes/{class}', [SchoolClassController::class, 'update'])->name('update')->middleware('permission:edit classes');
    Route::delete('/classes/{class}', [SchoolClassController::class, 'destroy'])->name('destroy')->middleware('permission:delete classes');
});

// Tracer Study: Alumni Self-Service
Route::middleware(['auth', 'is_active', 'role:Alumni'])->name('tracer-study.')->group(function () {
    Route::get('/tracer-study', [TracerStudyController::class, 'index'])->name('index');
    Route::get('/tracer-study/create', [TracerStudyController::class, 'create'])->name('create');
    Route::post('/tracer-study', [TracerStudyController::class, 'store'])->name('store');
});

// Tracer Study: Admin Management
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:manage tracer study'])->prefix('tracer-study-admin')->name('tracer-study-admin.')->group(function () {
    Route::get('/', [TracerStudyAdminController::class, 'index'])->name('index');
    Route::get('/statistics', [TracerStudyAdminController::class, 'statistics'])->name('statistics');
    Route::get('/export/csv', [TracerStudyAdminController::class, 'exportCsv'])->name('export.csv');
    Route::get('/export/pdf', [TracerStudyAdminController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/{tracerStudy}', [TracerStudyAdminController::class, 'show'])->name('show');
    Route::post('/{tracerStudy}/lock', [TracerStudyAdminController::class, 'lock'])->name('lock');
    Route::post('/{tracerStudy}/unlock', [TracerStudyAdminController::class, 'unlock'])->name('unlock');
    Route::delete('/{tracerStudy}', [TracerStudyAdminController::class, 'destroy'])->name('destroy');
});

// Career Portal: Public (All Authenticated Users)
Route::middleware(['auth', 'is_active'])->name('public-jobs.')->group(function () {
    Route::get('/jobs', [PublicJobController::class, 'index'])->name('index');
    Route::get('/jobs/{job}', [PublicJobController::class, 'show'])->name('show');
});

// Career Portal: Admin Management
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view jobs'])->prefix('admin/jobs')->name('jobs.')->group(function () {
    Route::get('/', [JobController::class, 'index'])->name('index');
    Route::get('/create', [JobController::class, 'create'])->name('create')->middleware('permission:create jobs');
    Route::post('/', [JobController::class, 'store'])->name('store')->middleware('permission:create jobs');
    Route::get('/{job}', [JobController::class, 'show'])->name('show');
    Route::get('/{job}/edit', [JobController::class, 'edit'])->name('edit')->middleware('permission:edit jobs');
    Route::put('/{job}', [JobController::class, 'update'])->name('update')->middleware('permission:edit jobs');
    Route::delete('/{job}', [JobController::class, 'destroy'])->name('destroy')->middleware('permission:delete jobs');
    Route::post('/{job}/publish', [JobController::class, 'publish'])->name('publish')->middleware('permission:publish jobs');
    Route::post('/{job}/close', [JobController::class, 'close'])->name('close')->middleware('permission:publish jobs');
    Route::post('/{job}/reopen', [JobController::class, 'reopen'])->name('reopen')->middleware('permission:publish jobs');
});

// News: Public (All Authenticated Users)
Route::middleware(['auth', 'is_active'])->name('public-news.')->group(function () {
    Route::get('/news', [PublicNewsController::class, 'index'])->name('index');
    Route::get('/news/{news:slug}', [PublicNewsController::class, 'show'])->name('show');
});

// Alumni Achievements: Public (No Auth Required for Landing Page)
Route::name('public-achievements.')->group(function () {
    Route::get('/achievements', [PublicAchievementController::class, 'index'])->name('index');
    Route::get('/achievements/{achievement:slug}', [PublicAchievementController::class, 'show'])->name('show');
});

// News: Admin Management
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view news'])->prefix('admin/news')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/create', [NewsController::class, 'create'])->name('create')->middleware('permission:create news');
    Route::post('/', [NewsController::class, 'store'])->name('store')->middleware('permission:create news');
    Route::get('/{news}', [NewsController::class, 'show'])->name('show');
    Route::get('/{news}/edit', [NewsController::class, 'edit'])->name('edit')->middleware('permission:edit news');
    Route::put('/{news}', [NewsController::class, 'update'])->name('update')->middleware('permission:edit news');
    Route::delete('/{news}', [NewsController::class, 'destroy'])->name('destroy')->middleware('permission:delete news');
    Route::post('/{news}/publish', [NewsController::class, 'publish'])->name('publish')->middleware('permission:publish news');
    Route::post('/{news}/unpublish', [NewsController::class, 'unpublish'])->name('unpublish')->middleware('permission:publish news');
    Route::post('/{news}/archive', [NewsController::class, 'archive'])->name('archive')->middleware('permission:publish news');
});

// Alumni Achievements: Alumni Self-Service (Submit & Manage Own Achievements)
Route::middleware(['auth', 'is_active', 'role:Alumni'])->name('my-achievements.')->prefix('my-achievements')->group(function () {
    Route::get('/', [MyAchievementController::class, 'index'])->name('index');
    Route::get('/create', [MyAchievementController::class, 'create'])->name('create');
    Route::post('/', [MyAchievementController::class, 'store'])->name('store');
    Route::get('/{myAchievement}', [MyAchievementController::class, 'show'])->name('show');
    Route::get('/{myAchievement}/edit', [MyAchievementController::class, 'edit'])->name('edit');
    Route::put('/{myAchievement}', [MyAchievementController::class, 'update'])->name('update');
    Route::post('/{myAchievement}/submit', [MyAchievementController::class, 'submit'])->name('submit');
    Route::delete('/{myAchievement}', [MyAchievementController::class, 'destroy'])->name('destroy');
});

// Alumni Achievements: Admin Management (Full CRUD + Publish)
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view achievements'])->prefix('admin/achievements')->name('achievements.')->group(function () {
    Route::get('/', [AchievementController::class, 'index'])->name('index');
    Route::get('/create', [AchievementController::class, 'create'])->name('create')->middleware('permission:create achievements');
    Route::post('/', [AchievementController::class, 'store'])->name('store')->middleware('permission:create achievements');
    Route::get('/{achievement}', [AchievementController::class, 'show'])->name('show');
    Route::get('/{achievement}/edit', [AchievementController::class, 'edit'])->name('edit')->middleware('permission:edit achievements');
    Route::put('/{achievement}', [AchievementController::class, 'update'])->name('update')->middleware('permission:edit achievements');
    Route::delete('/{achievement}', [AchievementController::class, 'destroy'])->name('destroy')->middleware('permission:delete achievements');
    Route::post('/{achievement}/toggle-featured', [AchievementController::class, 'toggleFeatured'])->name('toggle-featured')->middleware('permission:edit achievements');
    Route::post('/{achievement}/toggle-published', [AchievementController::class, 'togglePublished'])->name('toggle-published')->middleware('permission:publish achievements');
    Route::post('/{achievement}/archive', [AchievementController::class, 'archive'])->name('archive')->middleware('permission:publish achievements');
});

// Alumni Achievements: Review Panel (Operator/Admin)
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view achievements'])->prefix('admin/achievement-reviews')->name('achievement-reviews.')->group(function () {
    Route::get('/', [AchievementReviewController::class, 'index'])->name('index');
    Route::get('/{achievement}', [AchievementReviewController::class, 'show'])->name('show');
    Route::post('/{achievement}/start-review', [AchievementReviewController::class, 'startReview'])->name('start-review');
    Route::post('/{achievement}/request-revision', [AchievementReviewController::class, 'requestRevision'])->name('request-revision');
    Route::post('/{achievement}/approve', [AchievementReviewController::class, 'approve'])->name('approve');
    Route::post('/{achievement}/reject', [AchievementReviewController::class, 'reject'])->name('reject');
});

// Online Legalization: Alumni Self-Service
Route::middleware(['auth', 'is_active', 'role:Alumni'])->name('my-legalizations.')->prefix('my-legalizations')->group(function () {
    Route::get('/', [MyLegalizationController::class, 'index'])->name('index');
    Route::get('/create', [MyLegalizationController::class, 'create'])->name('create');
    Route::post('/', [MyLegalizationController::class, 'store'])->name('store');
    Route::get('/{myLegalization}', [MyLegalizationController::class, 'show'])->name('show');
    Route::get('/{myLegalization}/edit', [MyLegalizationController::class, 'edit'])->name('edit');
    Route::put('/{myLegalization}', [MyLegalizationController::class, 'update'])->name('update');
    Route::post('/{myLegalization}/submit', [MyLegalizationController::class, 'submit'])->name('submit');
    Route::post('/{myLegalization}/cancel', [MyLegalizationController::class, 'cancel'])->name('cancel');
    Route::delete('/{myLegalization}', [MyLegalizationController::class, 'destroy'])->name('destroy');
});

// Online Legalization: Workflow Panel (Operator/Admin)
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view legalizations'])->prefix('admin/legalization-workflow')->name('legalization-workflow.')->group(function () {
    Route::get('/', [LegalizationWorkflowController::class, 'index'])->name('index');
    Route::get('/processing', [LegalizationWorkflowController::class, 'processing'])->name('processing');
    Route::get('/{legalization}', [LegalizationWorkflowController::class, 'show'])->name('show');
    Route::post('/{legalization}/start-review', [LegalizationWorkflowController::class, 'startReview'])->name('start-review');
    Route::post('/{legalization}/verify', [LegalizationWorkflowController::class, 'verify'])->name('verify');
    Route::post('/{legalization}/request-revision', [LegalizationWorkflowController::class, 'requestRevision'])->name('request-revision');
    Route::post('/{legalization}/reject', [LegalizationWorkflowController::class, 'reject'])->name('reject');
    Route::post('/{legalization}/start-processing', [LegalizationWorkflowController::class, 'startProcessing'])->name('start-processing');
    Route::post('/{legalization}/mark-ready', [LegalizationWorkflowController::class, 'markReady'])->name('mark-ready');
    Route::post('/{legalization}/complete', [LegalizationWorkflowController::class, 'complete'])->name('complete');
    Route::post('/{legalization}/archive', [LegalizationWorkflowController::class, 'archive'])->name('archive');
    Route::post('/{legalization}/reopen', [LegalizationWorkflowController::class, 'reopen'])->name('reopen');
});

// Online Legalization: Admin Management
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view legalizations'])->prefix('admin/legalizations')->name('admin-legalizations.')->group(function () {
    Route::get('/', [LegalizationRequestController::class, 'index'])->name('index');
    Route::get('/{legalization}', [LegalizationRequestController::class, 'show'])->name('show');
    Route::delete('/{legalization}', [LegalizationRequestController::class, 'destroy'])->name('destroy');
});

// Online Legalization: Public Verification (Future QR)
Route::get('/verify/legalization/{code}', [PublicVerificationController::class, 'verify'])->name('public-verification.verify');

// Statistics Dashboard
Route::middleware(['auth', 'is_active', 'role:Administrator', 'permission:view legalizations'])->prefix('admin/statistics')->name('admin.statistics.')->group(function () {
    Route::get('/', [\App\Http\Controllers\StatisticsController::class, 'admin'])->name('index');
});

Route::middleware(['auth', 'is_active', 'role:Operator', 'permission:view legalizations'])->prefix('operator/statistics')->name('operator.statistics.')->group(function () {
    Route::get('/', [\App\Http\Controllers\StatisticsController::class, 'operator'])->name('index');
});

Route::middleware(['auth', 'is_active', 'role:Kepala Sekolah'])->prefix('principal/statistics')->name('principal.statistics.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ExecutiveDashboardController::class, 'index'])->name('index');
});

Route::middleware(['auth', 'is_active', 'role:Alumni'])->prefix('statistics')->name('alumni.statistics.')->group(function () {
    Route::get('/', [\App\Http\Controllers\StatisticsController::class, 'alumni'])->name('index');
});

// Audit Logs: Admin Only
Route::middleware(['auth', 'is_active', 'role:Administrator'])->prefix('admin/audit-logs')->name('admin.audit-logs.')->group(function () {
    Route::get('/', [AuditLogController::class, 'index'])->name('index');
    Route::get('/{auditLog}', [AuditLogController::class, 'show'])->name('show');
});

// Reports: Admin
Route::middleware(['auth', 'is_active', 'role:Administrator', 'permission:view alumni'])->prefix('admin/reports')->name('admin.reports.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ReportController::class, 'admin'])->name('index');
    Route::get('/executive', [\App\Http\Controllers\ReportController::class, 'executive'])->name('executive');
    Route::get('/preview/{type}', [\App\Http\Controllers\ReportController::class, 'preview'])->name('preview');
});

// Reports: Operator
Route::middleware(['auth', 'is_active', 'role:Operator', 'permission:view alumni'])->prefix('operator/reports')->name('operator.reports.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ReportController::class, 'operator'])->name('index');
    Route::get('/preview/{type}', [\App\Http\Controllers\ReportController::class, 'preview'])->name('preview');
});

// Reports: Principal
Route::middleware(['auth', 'is_active', 'role:Kepala Sekolah'])->prefix('principal/reports')->name('principal.reports.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ReportController::class, 'principal'])->name('index');
    Route::get('/executive', [\App\Http\Controllers\ReportController::class, 'executive'])->name('executive');
    Route::get('/preview/{type}', [\App\Http\Controllers\ReportController::class, 'preview'])->name('preview');
});

// Reports: Alumni Personal Reports
Route::middleware(['auth', 'is_active', 'role:Alumni'])->prefix('my-reports')->name('alumni.reports.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ReportController::class, 'alumni'])->name('index');
});

// Export: PDF & CSV (Admin/Operator)
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view alumni'])->group(function () {
    Route::get('/export/{type}/{format}', [\App\Http\Controllers\ExportController::class, 'export'])
        ->where('type', 'alumni|tracer|legalization|achievement|career|news')
        ->where('format', 'csv|pdf')
        ->name('export.download');
});

// Export: Personal (Alumni only — own records)
Route::middleware(['auth', 'is_active', 'role:Alumni'])->group(function () {
    Route::get('/my-export/{type}', [\App\Http\Controllers\ExportController::class, 'personalExport'])
        ->where('type', 'profile|tracer|achievements|legalization')
        ->name('export.personal');
});

// Notifications
Route::middleware(['auth', 'is_active'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
    Route::get('/dropdown', [\App\Http\Controllers\NotificationController::class, 'dropdown'])->name('dropdown');
    Route::post('/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('read');
    Route::post('/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('mark-all-read');
    Route::delete('/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('destroy');
});

// TinyMCE Image Upload
Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:create news'])->post('/admin/news/tinymce-upload', function () {
    if (! request()->hasFile('file')) {
        return response()->json(['error' => 'No file uploaded'], 400);
    }

    $file = request()->file('file');
    $path = $file->store('news/tinymce', 'public');

    return response()->json([
        'location' => \Storage::disk('public')->url($path),
    ]);
})->name('tinymce.upload');

require __DIR__.'/auth.php';
