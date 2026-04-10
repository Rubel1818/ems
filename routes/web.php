<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Types\Relations\Role;
use App\Http\Controllers\NormalUserController;
use App\Http\Controllers\EmployeeHistoryController;
use App\Http\Controllers\NormalUserPersonalFormController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\Employee\Job\BasicJobInfoController;
use App\Http\Controllers\Employee\Job\JobPositionController;
use App\Http\Controllers\Employee\Job\PromotionController;
use App\Http\Controllers\Employee\Job\HigherScaleController;
use App\Http\Controllers\Employee\Job\LeaveInfoController;
use App\Http\Controllers\Employee\Job\PersonalInfoController;


Route::get('/', function () {
    return view('welcome');
});
//profile view route for stuff users
Route::middleware(['role:stuff|admin|employee|Ictadmin'])->group(function () {
    Route::get('/NormalUserProfile', [NormalUserController::class, 'index'])->name('NormalUser.Profile');
    Route::get('/NormalUserProfile/{id}', [NormalUserController::class, 'viewProfile'])->name('NormalUser.viewProfile');
    Route::get('/NormalUserCreate', [NormalUserController::class, 'create'])->name('NormalUser.create');
    Route::post('/NormalUserStore', [NormalUserController::class, 'store'])->name('NormalUser.store');
   // Route::get('/user/profile/download', [NormalUserController::class, 'downloadDataSheet'])->name('NormalUser.Profile.Download');
    Route::get('/NormalUserJobInfoFormCreate', [NormalUserPersonalFormController::class, 'jobInfoFormCreate'])->name('NormalUser.jobInfoFormCreate');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboardView', [DashboardController::class, 'index'])->name('dashboardView');
    Route::get('/dashboardChart', [DashboardController::class, 'dashboard'])->name('dashboardChart');
    Route::get('/lockdashboardView', [DashboardController::class, 'lockView'])->name('lockdashboardView');

    // Employee CRUD (Protected)
    Route::resource('employees', EmployeeController::class); // Full CRUD routes
    Route::get('employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    //Route::get('employees/pending', [EmployeeController::class, 'pending']);
    Route::post('employees/{id}/approve', [EmployeeController::class, 'approve'])->name('employees.approve');
    Route::get('/employee/download-pdf/{id}', [EmployeeController::class, 'downloadPDF'])->name('employees.download-pdf');
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'verified'])->group(function () {

    // শুধুমাত্র অ্যাডমিনদের জন্য ইউজার ম্যানেজমেন্ট
    Route::middleware(['role:admin|Ictadmin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminUserController::class, 'userIndex'])->name('users.index');
        Route::post('/users/{id}/approve', [AdminUserController::class, 'approveUser'])->name('users.approve');
        Route::post('/users/{id}/role', [AdminUserController::class, 'changeRole'])->name('users.role');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});



// Employee History Routes

// Route::prefix('employees/{employee}')
//     ->middleware(['auth'])
//     ->group(function () {
//         Route::get('/histories', [EmployeeHistoryController::class, 'index'])
//             ->name('employees.histories.index');

//         Route::get('/histories/create', [EmployeeHistoryController::class, 'create'])
//             ->name('employees.histories.create');

//         Route::post('/histories', [EmployeeHistoryController::class, 'store'])
//             ->name('employees.histories.store');

//         Route::get('/histories/{history}/edit', [EmployeeHistoryController::class, 'edit'])
//             ->name('employees.histories.edit');

//         Route::put('/histories/{history}', [EmployeeHistoryController::class, 'update'])
//             ->name('employees.histories.update');

//         Route::delete('/histories/{history}', [EmployeeHistoryController::class, 'destroy'])
//             ->name('employees.histories.destroy');
//     });

Route::middleware('auth', 'CheckIfLocked')->group(function () {
    Route::get('/NormalUserBankInfoFormCreate', [BankAccountController::class, 'create'])->name('NormalUser.bankInfoFormCreate');
    Route::post('/NormalUserBankInfoFormStore', [BankAccountController::class, 'store'])->name('NormalUser.bankInfoFormStore');
    Route::delete('/employee/job/bank-info/{id}', [BankAccountController::class, 'destroy'])->name('employee.job.bank-info.delete');
});



Route::middleware('auth', 'CheckIfLocked')->group(function () {

    Route::get('/job/basic/create', [BasicJobInfoController::class, 'create'])
        ->name('employee.job.basic.create');
    Route::post('/job/basic', [BasicJobInfoController::class, 'store'])
        ->name('employee.job.basic.store');
    // তথ্য আপডেট করার জন্য (এডিট মোড)
    Route::put('/personal-info/update/{id}', [BasicJobInfoController::class, 'update'])
        ->name('employee.job.personal-info.update');
    Route::delete('/job/basic/{id}', [BasicJobInfoController::class, 'destroy'])
        ->name('employee.job.basic.destroy');

    Route::get('/job/positions/create', [JobPositionController::class, 'create'])
        ->name('employee.job.positions.create');
    Route::post('/job/positions', [JobPositionController::class, 'store'])
        ->name('employee.job.positions.store');
    Route::delete('/job/positions/{id}', [JobPositionController::class, 'destroy'])
        ->name('employee.job.positions.destroy');

    Route::get('/job/promotions/create/{user}', [PromotionController::class, 'create'])
        ->name('employee.job.promotions.create');
    Route::post('/job/promotions', [PromotionController::class, 'store'])
        ->name('employee.job.promotions.store');
    Route::delete('/job/promotions/{id}', [PromotionController::class, 'destroy'])
        ->name('employee.job.promotions.destroy');

    Route::get('/job/higher-scale/create', [HigherScaleController::class, 'create'])
        ->name('employee.job.higher-scale.create');
    Route::post('/job/higher-scale', [HigherScaleController::class, 'store'])
        ->name('employee.job.higher-scale.store');
    Route::delete('/job/higher-scale/{id}', [HigherScaleController::class, 'destroy'])
        ->name('employee.job.higher-scale.destroy');


    Route::get('/job/leave/create', [LeaveInfoController::class, 'create'])
        ->name('employee.job.leave.create');
    Route::post('/job/leave', [LeaveInfoController::class, 'store'])
        ->name('employee.job.leave.store');
    Route::delete('/job/leave/{id}', [LeaveInfoController::class, 'destroy'])
        ->name('employee.job.leave.destroy');
});
// Pay Scale Management Routes
use App\Http\Controllers\PayScaleController;

Route::get('/pay-scales/index', [PayScaleController::class, 'index'])->name('pay-scales.index');
Route::post('/pay-scales', [PayScaleController::class, 'store'])->name('pay-scales.store');
Route::get('/pay-scales/edit/{payScale}', [PayScaleController::class, 'edit'])->name('pay-scales.edit');
Route::put('/pay-scales/update/{payScale}', [PayScaleController::class, 'update'])->name('pay-scales.update');
Route::delete('/pay-scales/delete/{payScale}', [PayScaleController::class, 'destroy'])->name('pay-scales.destroy');

//section management routes
use App\Http\Controllers\SectionController;

Route::get('/sections/index', [SectionController::class, 'index'])->name('sections.index');
Route::post('/sections', [SectionController::class, 'store'])->name('sections.store');
Route::get('/sections/edit/{section}', [SectionController::class, 'edit'])->name('sections.edit');

Route::put('/sections/{section}', [SectionController::class, 'update'])->name('sections.update');
Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy');

//use App\Http\Controllers\Employee\Job\PersonalInfoController;

Route::middleware('auth', 'CheckIfLocked')->group(function () {

    // Step 1
    Route::get('/personal-info', [PersonalInfoController::class, 'create'])
        ->name('employee.job.personal-info.create');

    Route::post('/personal-info', [PersonalInfoController::class, 'store'])
        ->name('employee.job.personal-info.store');

    // Route::put('/personal-info/update/{id}', [PersonalInfoController::class, 'update'])
    //     ->name('employee.job.personal-info.update');

    Route::delete('/personal-info/{id}', [PersonalInfoController::class, 'destroy'])
        ->name('employee.job.personal-info.delete');

    //Route::delete('/personal-info', [PersonalInfoController::class, 'destroy'])
    //  ->name('employee.job.personal-info.delete');
});

use App\Http\Controllers\Employee\Job\FamilyInfoController;

Route::middleware('auth', 'CheckIfLocked')->group(function () {
    // Step 2 - Family Info
    Route::get('/family-info', [FamilyInfoController::class, 'create'])
        ->name('employee.job.family-info.create');
    Route::post('/family-info', [FamilyInfoController::class, 'store'])
        ->name('employee.job.family-info.store');
    Route::delete('/family-info/{id}', [FamilyInfoController::class, 'destroy'])->name('employee.job.family-info.destroy');
    //Route::delete('/family-info', [FamilyInfoController::class, 'destroy'])
    //  ->name('employee.job.family-info.delete');
});

use App\Http\Controllers\Employee\Job\childrenInfoController;

Route::middleware('auth', 'CheckIfLocked')->group(function () {

    // Step 3 - Children Info
    Route::get('/children-info', [ChildrenInfoController::class, 'create'])
        ->name('employee.job.children-info.create');
    Route::post('/children-info', [ChildrenInfoController::class, 'store'])
        ->name('employee.job.children-info.store');
    Route::delete('/children-info/{id}', [ChildrenInfoController::class, 'destroy'])
        ->name('employee.job.children-info.delete');
    // Route::delete('/children-info', [ChildrenInfoController::class, 'destroy'])
    //     ->name('employee.job.children-info.delete');
});

use App\Http\Controllers\Admin\stuffListController;

Route::middleware('auth')->group(function () {

    // Step 4 - Education Info
    Route::get('/stuff-list/index', [stuffListController::class, 'index'])
        ->name('stuff.list.index');
    Route::get('/stuff-list/final', [stuffListController::class, 'final'])
        ->name('stuff.list.final');
    Route::get('/stuff-list', [stuffListController::class, 'create'])
        ->name('stuff.list.create');
    Route::post('/stuff-list', [stuffListController::class, 'store'])
        ->name('stuff.list.store');

    Route::delete('/stuff-list', [stuffListController::class, 'destroy'])
        ->name('stuff.list.delete');
});

use App\Http\Controllers\EmployeePresentAddressController;
use App\Http\Controllers\User_FinalSubmisstionController;

Route::middleware('auth', 'CheckIfLocked')->group(function () {
    Route::get('/stuff-present-address/create', [EmployeePresentAddressController::class, 'create'])->name('stuff.present.address.create');
    //Route::post('/stuff-present-address/store', [EmployeePresentAddressController::class, 'store'])->name('stuff.present.address.store');
    Route::match(['post', 'put'], 'stuff-present-address/update', [EmployeePresentAddressController::class, 'update'])->name('stuff.present.address.update');
    Route::delete('/stuff-present-address/{id}', [EmployeePresentAddressController::class, 'destroy'])->name('stuff.present.address.delete');
});
// Route::get(
//     '/stuff-present-address/create',
//     [EmployeePresentAddressController::class, 'create']
// )->name('stuff.present.address.create');
// Route::post(
//     '/stuff-present-address/store',
//     [EmployeePresentAddressController::class, 'store']
// )->name('stuff.present.address.store');
// Route::match(['post', 'put'], 'stuff-present-address/update', [EmployeePresentAddressController::class, 'update'])
//     ->name('stuff.present.address.update');
// Route::delete(
//     '/stuff-present-address/{id}',
//     [EmployeePresentAddressController::class, 'destroy']
// )->name('stuff.present.address.delete');

Route::get('/get-upazilas/{district_id}', function ($district_id) {
    $upazilas = App\Models\Upazilas::where('district_id', $district_id)->get();
    return response()->json($upazilas);
});
// ইউজারের জন্য
Route::post('/final-submit', [User_FinalSubmisstionController::class, 'userFinalSubmit'])->name('user.final.submit');
Route::post('/admin/checked/{id}', [User_FinalSubmisstionController::class, 'checked'])->name('user.checked');
Route::post('/admin/addFile/{id}', [User_FinalSubmisstionController::class, 'addFile'])->name('user.add.file');

Route::post('/admin/approve/{id}', [User_FinalSubmisstionController::class, 'approve'])->name('user.approve');
Route::post('/admin/reject/{id}', [User_FinalSubmisstionController::class, 'reject'])->name('user.reject');

use App\Http\Controllers\Admin\adminSettingController; // আপনার কন্ট্রোলারের নাম অনুযায়ী পরিবর্তন করুন

// এডমিন গ্রুপ (যদি মিডলওয়্যার ব্যবহার করেন তবে তার ভেতরে রাখুন)
Route::middleware(['auth'])->group(function () {

    // সেটিংস পেজ দেখানোর রাউট
    Route::get('/admin/settings', [adminSettingController::class, 'settings'])
        ->name('admin.settings');

    // সেটিংস আপডেট করার রাউট (POST মেথড)
    Route::post('/admin/settings/update', [adminSettingController::class, 'updateSettings'])
        ->name('admin.settings.update');
});

use App\Http\Controllers\Employee\job\ServiceBookController;
use App\Http\Controllers\Employee\job\DisciplinaryActionController;

Route::middleware(['auth'])->group(function () {
    // Route to store the service book
    Route::post('/employee/service-book/store', [ServiceBookController::class, 'store'])
        ->name('employee.service_book.store');
    Route::post('/employee/disciplinary-action/store', [DisciplinaryActionController::class, 'store'])
        ->name('employee.disciplinary.store');
});


use App\Http\Controllers\EmployeeReportController;

Route::get('/report', [EmployeeReportController::class, 'index'])
    ->name('report.index');

Route::get('/report/search', [EmployeeReportController::class, 'search'])
    ->name('report.search');


    use App\Http\Controllers\CreateStaffController;


// ইউজার লিস্ট দেখার জন্য (ঐচ্ছিক)
Route::get('/staff', [CreateStaffController::class, 'index'])->name('staff.index');

// ইউজার তৈরির ফর্ম এবং স্টোর রাউট
Route::get('/staff/create', [CreateStaffController::class, 'create'])->name('staff.create');
Route::post('/staff/store', [CreateStaffController::class, 'store'])->name('staff.store');

require __DIR__ . '/auth.php';
