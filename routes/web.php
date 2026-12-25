<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ServicePackageController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientAssignmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkLogController;
use App\Http\Controllers\WorkSubmissionController;
use App\Http\Controllers\CompanyController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/subscription-expired', function () {
    return view('errors.subscription_expired');
})->middleware('auth')->name('subscription.expired');

Route::middleware(['auth:client'])->group(function () {
    Route::get('/client/dashboard', [ClientPortalController::class, 'index'])->name('client.dashboard');
    Route::get('/client/invoices/{invoice}/pdf', [ClientPortalController::class, 'downloadPdf'])->name('client.invoices.pdf');
    Route::get('/client/payments/{payment}/receipt', [ClientPortalController::class, 'downloadReceipt'])->name('client.payments.receipt');
    Route::patch('/client/submissions/{submission}/feedback', [ClientPortalController::class, 'submitFeedback'])->name('client.submissions.feedback');
    Route::get('/client/profile', [ProfileController::class, 'editClient'])->name('client.profile');
    Route::put('/client/profile', [ProfileController::class, 'updateClient'])->name('client.profile.update');
    Route::post('/client/notifications/read', [NotificationController::class, 'markClientRead'])->name('client.notifications.read');
});

Route::middleware(['auth:web', 'company.subscription'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'editStaff'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'updateStaff'])->name('profile.update');
    Route::post('/notifications/read', [NotificationController::class, 'markStaffRead'])->name('notifications.read');

    Route::get('/my-work', [WorkLogController::class, 'staffWork'])->name('work.staff');
    Route::post('/my-work/submit', [WorkLogController::class, 'submitWork'])->name('work.submit');
    Route::post('/my-work/{workLog}/accept', [WorkLogController::class, 'acceptWork'])->name('work.accept');
    Route::post('/my-work/{workLog}/done', [WorkLogController::class, 'doneWork'])->name('work.done');
    Route::post('/my-work/{workLog}/clients/{workLogClient}/toggle-done', [WorkLogController::class, 'toggleClientDone'])->name('work.clients.toggle');
Route::post('/my-work/{workLog}/clients/{workLogClient}/upload', [WorkLogController::class, 'uploadClientWork'])->name('work.clients.upload');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
    Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');
    Route::get('/companies/{company}/enter', [CompanyController::class, 'enter'])->name('companies.enter');
    Route::post('/companies/exit', [CompanyController::class, 'exit'])->name('companies.exit');
    Route::post('/profile/documents', [ProfileController::class, 'uploadDocument'])->name('profile.documents.store');
    Route::delete('/profile/documents/{document}', [ProfileController::class, 'deleteDocument'])->name('profile.documents.destroy');
    Route::post('/profile/sign-bond', [ProfileController::class, 'signBond'])->name('profile.bond.sign');
    Route::get('/staff/{staff}/bond-pdf', [ProfileController::class, 'downloadBondPdf'])->name('staff.bond.pdf');

    Route::middleware(['role:Super Admin'])->group(function () {
        Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
        Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
        Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');
        Route::get('/branches/{branch}/enter', [BranchController::class, 'enter'])->name('branches.enter');
        Route::post('/branches/exit', [BranchController::class, 'exit'])->name('branches.exit');
    });

    Route::middleware(['role:Super Admin,Admin'])->group(function () {
        Route::resource('departments', DepartmentController::class)->except(['show', 'create', 'edit']);
        Route::resource('packages', ServicePackageController::class)->except(['show', 'create', 'edit']);
        Route::resource('staff', StaffController::class);
        Route::patch('/staff/documents/{document}/verify', [ProfileController::class, 'verifyDocument'])->name('staff.documents.verify');
    });

    Route::middleware(['role:Super Admin,Admin,Manager'])->group(function () {
        Route::get('/admin/work-logs', [WorkLogController::class, 'adminIndex'])->name('work.admin');
        Route::post('/admin/work-logs/save', [WorkLogController::class, 'adminStoreOrUpdate'])->name('work.admin.save');
        Route::patch('/admin/work-logs/{staff}/salary', [WorkLogController::class, 'adminUpdateSalary'])->name('work.admin.salary');
        Route::delete('/admin/work-logs/{workLog}', [WorkLogController::class, 'adminDestroy'])->name('work.admin.destroy');

        Route::resource('clients', ClientController::class);
        Route::resource('assignments', ClientAssignmentController::class)->except(['show', 'create', 'edit']);
        Route::resource('invoices', InvoiceController::class);
        Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
        Route::post('/invoices/generate-recurring', [InvoiceController::class, 'generateRecurring'])->name('invoices.recurring');
        Route::resource('payments', PaymentController::class)->only(['index', 'store', 'destroy']);
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'downloadReceipt'])->name('payments.receipt');
        Route::patch('/submissions/{submission}/review', [WorkSubmissionController::class, 'review'])->name('submissions.review');
    });

    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
    Route::get('/submissions', [WorkSubmissionController::class, 'index'])->name('submissions.index');
    Route::post('/submissions', [WorkSubmissionController::class, 'store'])->name('submissions.store');
    Route::delete('/submissions/{submission}', [WorkSubmissionController::class, 'destroy'])->name('submissions.destroy');
});