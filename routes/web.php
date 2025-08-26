<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\StudyGroupController;
use App\Http\Controllers\IncomingLetterController;
use App\Http\Controllers\OutgoingLetterController;
use App\Http\Controllers\LetterClassificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StudentSavingController;
use App\Http\Controllers\SchoolFinanceController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () { return redirect('/dashboard'); });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Settings
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset-branding', [SettingsController::class, 'resetBranding'])->name('settings.reset-branding');

    // Read routes open to all authenticated roles
    Route::resources([
        'schools' => SchoolController::class,
        'teachers' => TeacherController::class,
        'students' => StudentController::class,
        'academic-years' => AcademicYearController::class,
        'study-groups' => StudyGroupController::class,
        'incoming-letters' => IncomingLetterController::class,
        'outgoing-letters' => OutgoingLetterController::class,
        'letter-classifications' => LetterClassificationController::class,
        'payments' => PaymentController::class,
        'student-savings' => StudentSavingController::class,
        'school-finances' => SchoolFinanceController::class,
        'announcements' => AnnouncementController::class,
        'agendas' => AgendaController::class,
        'galleries' => GalleryController::class,
    ]);

    // Restrict write actions and exports to admin and petugas
    Route::middleware('role:admin,petugas')->group(function () {
        // Login Histories
        Route::get('login-histories', [LoginHistoryController::class, 'index'])->name('login-histories.index');
        Route::get('login-histories/print', [LoginHistoryController::class, 'print'])->name('login-histories.print');

        // Letters export/print
        Route::get('incoming-letters/export', [IncomingLetterController::class, 'export'])->name('incoming-letters.export');
        Route::get('incoming-letters/print', [IncomingLetterController::class, 'print'])->name('incoming-letters.print');
        Route::get('outgoing-letters/export', [OutgoingLetterController::class, 'export'])->name('outgoing-letters.export');
        Route::get('outgoing-letters/print', [OutgoingLetterController::class, 'print'])->name('outgoing-letters.print');

        // Export/Print routes
        Route::get('payments/export', [PaymentController::class, 'export'])->name('payments.export');
        Route::get('payments/print', [PaymentController::class, 'print'])->name('payments.print');
        Route::get('school-finances/export', [SchoolFinanceController::class, 'export'])->name('school-finances.export');
        Route::get('school-finances/print', [SchoolFinanceController::class, 'print'])->name('school-finances.print');

        // Write routes for CRUD ... (unchanged)
        Route::get('schools/create', [SchoolController::class, 'create'])->name('schools.create');
        Route::post('schools', [SchoolController::class, 'store'])->name('schools.store');
        Route::get('schools/{school}/edit', [SchoolController::class, 'edit'])->name('schools.edit');
        Route::put('schools/{school}', [SchoolController::class, 'update'])->name('schools.update');
        Route::delete('schools/{school}', [SchoolController::class, 'destroy'])->name('schools.destroy');

        Route::get('teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
        Route::post('teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        Route::get('students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('students', [StudentController::class, 'store'])->name('students.store');
        Route::get('students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        Route::get('academic-years/create', [AcademicYearController::class, 'create'])->name('academic-years.create');
        Route::post('academic-years', [AcademicYearController::class, 'store'])->name('academic-years.store');
        Route::get('academic-years/{academic_year}/edit', [AcademicYearController::class, 'edit'])->name('academic-years.edit');
        Route::put('academic-years/{academic_year}', [AcademicYearController::class, 'update'])->name('academic-years.update');
        Route::delete('academic-years/{academic_year}', [AcademicYearController::class, 'destroy'])->name('academic-years.destroy');

        Route::get('study-groups/create', [StudyGroupController::class, 'create'])->name('study-groups.create');
        Route::post('study-groups', [StudyGroupController::class, 'store'])->name('study-groups.store');
        Route::get('study-groups/{study_group}/edit', [StudyGroupController::class, 'edit'])->name('study-groups.edit');
        Route::put('study-groups/{study_group}', [StudyGroupController::class, 'update'])->name('study-groups.update');
        Route::delete('study-groups/{study_group}', [StudyGroupController::class, 'destroy'])->name('study-groups.destroy');

        Route::get('incoming-letters/create', [IncomingLetterController::class, 'create'])->name('incoming-letters.create');
        Route::post('incoming-letters', [IncomingLetterController::class, 'store'])->name('incoming-letters.store');
        Route::get('incoming-letters/{incoming_letter}/edit', [IncomingLetterController::class, 'edit'])->name('incoming-letters.edit');
        Route::put('incoming-letters/{incoming_letter}', [IncomingLetterController::class, 'update'])->name('incoming-letters.update');
        Route::delete('incoming-letters/{incoming_letter}', [IncomingLetterController::class, 'destroy'])->name('incoming-letters.destroy');

        Route::get('outgoing-letters/create', [OutgoingLetterController::class, 'create'])->name('outgoing-letters.create');
        Route::post('outgoing-letters', [OutgoingLetterController::class, 'store'])->name('outgoing-letters.store');
        Route::get('outgoing-letters/{outgoing_letter}/edit', [OutgoingLetterController::class, 'edit'])->name('outgoing-letters.edit');
        Route::put('outgoing-letters/{outgoing_letter}', [OutgoingLetterController::class, 'update'])->name('outgoing-letters.update');
        Route::delete('outgoing-letters/{outgoing_letter}', [OutgoingLetterController::class, 'destroy'])->name('outgoing-letters.destroy');

        Route::get('letter-classifications/create', [LetterClassificationController::class, 'create'])->name('letter-classifications.create');
        Route::post('letter-classifications', [LetterClassificationController::class, 'store'])->name('letter-classifications.store');
        Route::get('letter-classifications/{letter_classification}/edit', [LetterClassificationController::class, 'edit'])->name('letter-classifications.edit');
        Route::put('letter-classifications/{letter_classification}', [LetterClassificationController::class, 'update'])->name('letter-classifications.update');
        Route::delete('letter-classifications/{letter_classification}', [LetterClassificationController::class, 'destroy'])->name('letter-classifications.destroy');

        Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

        Route::get('student-savings/create', [StudentSavingController::class, 'create'])->name('student-savings.create');
        Route::post('student-savings', [StudentSavingController::class, 'store'])->name('student-savings.store');
        Route::get('student-savings/{student_saving}/edit', [StudentSavingController::class, 'edit'])->name('student-savings.edit');
        Route::put('student-savings/{student_saving}', [StudentSavingController::class, 'update'])->name('student-savings.update');
        Route::delete('student-savings/{student_saving}', [StudentSavingController::class, 'destroy'])->name('student-savings.destroy');

        Route::get('school-finances/create', [SchoolFinanceController::class, 'create'])->name('school-finances.create');
        Route::post('school-finances', [SchoolFinanceController::class, 'store'])->name('school-finances.store');
        Route::get('school-finances/{school_finance}/edit', [SchoolFinanceController::class, 'edit'])->name('school-finances.edit');
        Route::put('school-finances/{school_finance}', [SchoolFinanceController::class, 'update'])->name('school-finances.update');
        Route::delete('school-finances/{school_finance}', [SchoolFinanceController::class, 'destroy'])->name('school-finances.destroy');
    });

    // Admin only: users management
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
