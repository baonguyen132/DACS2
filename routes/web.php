<?php

use App\Http\Controllers\Admin\BatteryController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\EmployeerConttroler;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\API\ApiCartController;
use App\Http\Controllers\GreenPoint\AdminGreenPointController;
use App\Http\Controllers\GreenPoint\CollectionController;
use App\Http\Controllers\GreenPoint\LeaderboardController;
use App\Http\Controllers\GreenPoint\QuizController;
use App\Http\Controllers\GreenPoint\RewardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\SignUpController;
use App\Http\Controllers\User\BlogController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\ExchangeController;
use App\Http\Controllers\User\InformationController;
use App\Http\Controllers\User\HistoryUserController;
use App\Http\Controllers\User\HomeControllerUser;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeControllerUser::class, "index"])->name("home");

Route::get("/logout", [SignUpController::class, "logout"])->name("login.logout");



Route::prefix("cart")->middleware(["auth", "checkInformation"])->group(function () {
    Route::get("/", [CartController::class, "index"])->name("cart.index");
    Route::post("/store", [CartController::class, "store"])->name("cart.store");
    Route::get("/qr/{id}", [CartController::class, "viewQR"])->name("cart.qr");


});
Route::prefix("history")->middleware(["auth", "checkInformation"])->group(function () {
    Route::get("page={page}", [HistoryUserController::class, "index"])->name("historyuser.index")->whereNumber("page");
    Route::get("history={id}", [HistoryUserController::class, "detail"])->name("historyuser.detail")->whereNumber("id");

});

Route::prefix("blog")->group(function () {
    Route::get("", [BlogController::class, "index"])->name("blog.index");
    Route::post("/store", [BlogController::class, "store"])->middleware(["auth", "checkInformation"])->name("blog.store");

});

Route::prefix("information")->middleware(["auth", "checkInformation"])->group(function () {
    Route::get("", [InformationController::class, "index"])->name("information.index");
    Route::post("update", [InformationController::class, "update"])->name("information.update");

});

Route::prefix("exchange")->middleware(["auth", "checkInformation"])->group(function () {
    Route::get("", [ExchangeController::class, "getBranch"])->name("exchange.branch");
    Route::get("voucher/{idbranch}-page={page}", [ExchangeController::class, "getVoucher"])->name("exchange.voucher")->whereNumber(["idbranch", "page"]);
    Route::get("voucher{idvoucher}", [ExchangeController::class, "exchange"])->name("exchange.exchangeVoucher");
    Route::get("QR-{image}", [ExchangeController::class, "viewQR"])->name("exchange.viewQR");
    Route::get("listVoucher/page={page}", [ExchangeController::class, "listVoucher"])->name("exchange.listVoucher")->whereNumber("page");

});


Route::prefix("login")->group(function () {
    Route::get("/", [LoginController::class, "getLogin"])->middleware(['login'])->name("login.get");
    Route::post("/", [LoginController::class, "login"])->name("login.post");

    Route::prefix("socialite")->group(function () {
        Route::prefix("gmail")->group(function () {
            Route::get("/", [LoginController::class, "loginGmail"])->name("login.socialite.gmail");
            Route::get("/callback", [LoginController::class, "loginGmailCallback"])->name("login.socialite.gmail.callback");
        });

        Route::get("/updateInformation", [LoginController::class, "updateInformation"])->middleware(["auth", "updateInformation"])->name("login.updateInformation");
        Route::post("/updateInformation", [LoginController::class, "storeInformation"])->middleware(["auth", "updateInformation"])->name("login.updateInformation.post");

    });


    Route::get("/confirm/{token}-{cccd}", [LoginController::class, "confirm"])->name("login.confirm");
    Route::get("/confirmuser/{token}-{cccd}", [LoginController::class, "confirmuser"])->name("login.confirmuser");



    Route::get("/optionLogin", [LoginController::class, "optionLogin"])->middleware(['auth', 'loginOption'])->name("login.optionLogin");
});

Route::prefix("signup")->group(function () {
    Route::get("/", [SignUpController::class, "index"])->name("signup.index");
    Route::post("/", [SignUpController::class, "signUp"])->name("signup.signUp");

});

Route::prefix('/admin')->middleware(['auth', 'status'])->group(function () {
    Route::get('/', [HomeController::class, "index"])->name("admin.index");
    Route::get('/logout', [HomeController::class, "logout"])->name("admin.logout");

    Route::middleware(['register'])->group(function () {
        Route::prefix('register')->group(function () {
            Route::get('/detail-{detail}', [EmployeerConttroler::class, "index"])->name('register.index')->whereIn("detail", ["employee", "customer", "unconfirmed"]);

            Route::get('/create', [EmployeerConttroler::class, "create"])->name('register.create');
            Route::post('/create', [EmployeerConttroler::class, "store"])->name('register.store');

            Route::get('/profile/{detail}-{id}', [EmployeerConttroler::class, "show"])->name('register.show');

            Route::post('/{type}/{id}', [EmployeerConttroler::class, "update"])->name('register.update');
            Route::post('/profile/delete/{detail}-{id}', [EmployeerConttroler::class, "destroy"])->name('register.destroy');
        });


    });

    Route::prefix('battery')->group(function () {
        Route::get('/', [BatteryController::class, "index"])->name("battery.index");
        Route::get('/create', [BatteryController::class, "create"])->name("battery.create");

        Route::post('/create', [BatteryController::class, "store"])->name("battery.store");

        Route::post('/update', [BatteryController::class, "update"])->name("battery.update");

        Route::post('/delete', [BatteryController::class, "delete"])->name("battery.delete");
    });

    Route::prefix('voucher')->group(function () {
        Route::get('/', [BranchController::class, "index"])->name("voucher.index");
        Route::get('/branch{id}-page={page}', [VoucherController::class, "index"])->name("voucher.index.battery")->whereNumber(["id", "page"]);

        Route::get('/createBranch', [BranchController::class, "createBranch"])->name("voucher.createBranch");
        Route::post('/createBranch', [BranchController::class, "storeBranch"])->name("voucher.storeBranch");

        Route::get('/createVoucher', [VoucherController::class, "createVoucher"])->name("voucher.createVoucher");
        Route::post('/createVoucher', [VoucherController::class, "storeVoucher"])->name("voucher.storeVoucher");

        Route::post('/updateVoucher{id}', [VoucherController::class, "updateVoucher"])->name("voucher.updateVoucher");
        Route::post('/deleteVoucher{id}', [VoucherController::class, "deleteVoucher"])->name("voucher.deleteVoucher");

        Route::get("/editBranch{id}", [BranchController::class, "editBranch"])->name("voucher.editBranch")->whereNumber("id");
        Route::post("/editBranch{id}", [BranchController::class, "updateBranch"])->name("voucher.updateBranch");

        Route::get("/deleteBranch{id}", [BranchController::class, "deleteBranch"])->name("voucher.deleteBranch")->whereNumber("id");

    });

    Route::prefix('setting')->group(function () {
        Route::get('/', [SettingController::class, "index"])->name('setting.index');
        Route::post('/uploadAvataPage', [SettingController::class, "uploadAvataPage"])->name("setting.uploadAvataPage");

        Route::post('/updatePassword', [SettingController::class, "updatePassword"])->name("setting.updatePassword");
        Route::post('/updateInformation', [SettingController::class, "updateInformation"])->name("setting.updateInformation");
    });

    Route::prefix("history")->group(function () {
        Route::get("/", [HistoryController::class, "index"])->name("history.index");
        Route::get("delete/{id}", [HistoryController::class, "deleteCart"])->name("history.deleteCart")->whereNumber("id");

        Route::get("/selectCart/{id}-{imageCart}", [HistoryController::class, "selectCart"])->name("history.selectCart");
        Route::get("/confirm/{token}", [HistoryController::class, "confirm"])->name("history.confirm");
    });


});

Route::prefix("api/cart")->group(function () {
    Route::get('/', [ApiCartController::class, "index"])->name("api.cart");
    Route::get('/edit/{id}-{count}', [ApiCartController::class, "editCart"])->name("api.editCart");
    Route::get('/delete/{id}', [ApiCartController::class, "deleteCart"])->name("api.deleteCart");
    Route::get('/add/{id}-{count}', [ApiCartController::class, "addCart"])->name("api.addCart");
});

/*
|--------------------------------------------------------------------------
| GREEN POINT v1.0 – Tích pin xanh, nhận đặc quyền thật
|--------------------------------------------------------------------------
*/
Route::get('/thu-gom', [CollectionController::class, 'index'])->name('collection.index');
Route::get('/xep-hang', [LeaderboardController::class, 'index'])->name('leaderboard.index');

Route::prefix('green-quiz')->group(function () {
    Route::get('/', [QuizController::class, 'index'])->name('quiz.index');
    Route::post('/start', [QuizController::class, 'start'])->middleware('auth')->name('quiz.start');
    Route::get('/play', [QuizController::class, 'start'])->middleware('auth')->name('quiz.play');
    Route::post('/submit/{attempt}', [QuizController::class, 'submit'])->middleware('auth')->name('quiz.submit');
    Route::get('/result/{attempt}', [QuizController::class, 'result'])->middleware('auth')->name('quiz.result');
});

Route::prefix('doi-thuong')->group(function () {
    Route::get('/', [RewardController::class, 'index'])->name('rewards.index');
    Route::post('/request/{reward}', [RewardController::class, 'requestReward'])->middleware('auth')->name('rewards.request');
    Route::post('/cancel/{redemption}', [RewardController::class, 'cancel'])->middleware('auth')->name('rewards.cancel');
});

Route::prefix('/admin/green-point')->middleware(['auth', 'status'])->name('gp.admin.')->group(function () {
    Route::get('/', [AdminGreenPointController::class, 'dashboard'])->name('dashboard');

    Route::get('/thu-gom', [AdminGreenPointController::class, 'collections'])->name('collections');
    Route::post('/thu-gom', [AdminGreenPointController::class, 'storeCollection'])->name('collections.store');
    Route::post('/thu-gom/{transaction}/confirm', [AdminGreenPointController::class, 'confirmCollection'])->name('collections.confirm');
    Route::post('/thu-gom/{transaction}/reject', [AdminGreenPointController::class, 'rejectCollection'])->name('collections.reject');
    Route::post('/thu-gom/{transaction}/revoke', [AdminGreenPointController::class, 'revokeCollection'])->name('collections.revoke');

    Route::get('/quiz', [AdminGreenPointController::class, 'quiz'])->name('quiz');
    Route::post('/quiz/seed-pack', [AdminGreenPointController::class, 'seedQuizPack'])->name('quiz.seed');
    Route::post('/quiz/questions', [AdminGreenPointController::class, 'storeQuestion'])->name('quiz.questions.store');
    Route::delete('/quiz/questions/{question}', [AdminGreenPointController::class, 'deleteQuestion'])->name('quiz.questions.delete');
    Route::post('/quiz/weeks', [AdminGreenPointController::class, 'createQuizWeek'])->name('quiz.weeks.store');
    Route::post('/quiz/weeks/{week}/toggle', [AdminGreenPointController::class, 'toggleQuizWeek'])->name('quiz.weeks.toggle');
    Route::post('/quiz/attempts/{attempt}/retake', [AdminGreenPointController::class, 'grantRetake'])->name('quiz.attempts.retake');

    Route::get('/doi-thuong', [AdminGreenPointController::class, 'rewards'])->name('rewards');
    Route::post('/doi-thuong', [AdminGreenPointController::class, 'storeReward'])->name('rewards.store');
    Route::post('/doi-thuong/{redemption}/approve', [AdminGreenPointController::class, 'approveRedemption'])->name('rewards.approve');
    Route::post('/doi-thuong/{redemption}/deliver', [AdminGreenPointController::class, 'deliverRedemption'])->name('rewards.deliver');
    Route::post('/doi-thuong/{redemption}/reject', [AdminGreenPointController::class, 'rejectRedemption'])->name('rewards.reject');

    Route::get('/thi-dua', [AdminGreenPointController::class, 'emulation'])->name('emulation');
    Route::post('/thi-dua/class', [AdminGreenPointController::class, 'awardClass'])->name('emulation.class');
    Route::post('/thi-dua/student', [AdminGreenPointController::class, 'awardStudentActivity'])->name('emulation.student');
    Route::post('/thi-dua/lock-week', [AdminGreenPointController::class, 'lockWeek'])->name('emulation.lock');

    Route::get('/nhat-ky', [AdminGreenPointController::class, 'audit'])->name('audit');
});
