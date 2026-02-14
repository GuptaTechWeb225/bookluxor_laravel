<?php

use App\Enums\ViewPaths\Host\Auth;
use App\Enums\ViewPaths\Host\Customer;
use App\Enums\ViewPaths\Host\Dashboard;
use App\Enums\ViewPaths\Host\ForgotPassword;
use App\Enums\ViewPaths\Host\Notification;
use App\Enums\ViewPaths\Host\Review;
use App\Enums\ViewPaths\Host\Profile;
use App\Enums\ViewPaths\Host\Steps;
use App\Enums\ViewPaths\Host\Hotel;
use App\Enums\ViewPaths\Host\Withdraw;
use App\Http\Controllers\Host\Auth\ForgotPasswordController;
use App\Http\Controllers\Host\Auth\LoginController;
use App\Enums\ViewPaths\Host\Order;
use App\Http\Controllers\Host\Auth\RegisterController;
use App\Http\Controllers\Host\DashboardController;
use App\Http\Controllers\Host\CustomerController;
use App\Http\Controllers\Host\NotificationController;
use App\Http\Controllers\Host\ReviewController;
use App\Http\Controllers\Host\SystemController;
use App\Http\Controllers\Host\WithdrawController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Host\Order\OrderController;
use App\Http\Controllers\Host\TransactionReportController;
use App\Http\Controllers\Host\Steps\StepsController;
use App\Http\Controllers\Host\ProfileController;
use App\Http\Controllers\Host\HostHotelController;
use App\Http\Controllers\Host\HostTourController;


Route::group(['middleware' => ['maintenance_mode']], function () {

    Route::group(['prefix' => 'host', 'as' => 'host.'], function () {
        Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
            Route::controller(LoginController::class)->group(function () {
                Route::get('login', 'getLoginView');
                Route::get('recaptcha/{tmp}', 'generateReCaptcha')->name('recaptcha');
                Route::post('login', 'login')->name('login');
                Route::get('vendor.auth.login', 'logout')->name('logout');
            });
            Route::group(['prefix' => 'forgot-password', 'as' => 'forgot-password.'], function () {
                Route::controller(ForgotPasswordController::class)->group(function () {
                    Route::get(ForgotPassword::INDEX[URI], 'index')->name('index');
                    Route::post(ForgotPassword::INDEX[URI], 'getPasswordResetRequest');
                    Route::get(ForgotPassword::OTP_VERIFICATION[URI], 'getOTPVerificationView')->name('otp-verification');
                    Route::post(ForgotPassword::OTP_VERIFICATION[URI], 'submitOTPVerificationCode');
                    Route::get(ForgotPassword::RESET_PASSWORD[URI], 'getPasswordResetView')->name('reset-password');
                    Route::post(ForgotPassword::RESET_PASSWORD[URI], 'resetPassword');
                });
            });
            Route::group(['prefix' => 'registration', 'as' => 'registration.'], function () {
                Route::controller(RegisterController::class)->group(function () {
                    Route::get(Auth::VENDOR_REGISTRATION[URI], 'index')->name('index');
                    Route::post(Auth::VENDOR_REGISTRATION[URI], 'add');
                });
            });
        });


        Route::group(['middleware' => ['host']], function () {
            Route::group(['prefix' => 'add', 'as' => 'add.'], function () {
                Route::controller(StepsController::class)->group(function () {
                    Route::get(Steps::INDEX[URI], 'index')->name('index');
                    Route::get(Steps::ROOM[URI], 'hotelRooms')->name('room');
                    Route::get(Steps::PHOTOS[URI], 'hotelPhotos')->name('photos');
                    Route::get(Steps::FINAL_DETAILS[URI], 'hostDetails')->name('final.details');
                    Route::get(Steps::NEXT_STEP[URI] . '/{id}', 'nextStep')->name('next.step');
                    Route::get(Steps::HOTEL[URI], 'addHotels')->name('hotel');
                    Route::get(Steps::TOUR[URI], 'addTour')->name('tour');
                    Route::post(Steps::HOTEL_STORE[URI], 'storeHotels')->name('hotels.store');
                    Route::post(Steps::TOURS_STORE[URI], 'storeTours')->name('tours.store');
                    Route::post(Steps::ROOMS_STORE[URI], 'storeRooms')->name('rooms.store');
                    Route::post(Steps::SUBMIT_APPROVE_REQ[URI], 'submitApprovalRequest')->name('submitApprovalRequest');
                    Route::post(Steps::PHOTOS_STORE[URI], 'storePhotos')->name('photos.store');
                    Route::post(Steps::FINAL_DETAILS_STORE[URI], 'storeFinalDetails')->name('final.details.store');
                    Route::put(Steps::HOTEL_UPDATE[URI] . '/{id}', 'updateHotels')->name('hotels.update');
                });
            });

            Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
                Route::controller(DashboardController::class)->group(function () {
                    Route::get(Dashboard::INDEX[URI], 'index')->name('index');
                    Route::get(Dashboard::ORDER_STATUS[URI] . '/{type}', 'getOrderStatus')->name('order-status');
                    Route::get(Dashboard::EARNING_STATISTICS[URI], 'getEarningStatistics')->name('earning-statistics');
                    Route::post(Dashboard::WITHDRAW_REQUEST[URI], 'getWithdrawRequest')->name('withdraw-request');
                    Route::get(Dashboard::WITHDRAW_REQUEST[URI], 'getMethodList')->name('method-list');
                });
            });

            Route::group(['prefix' => 'hotel', 'as' => 'hotel.'], function () {
                Route::controller(HostHotelController::class)->group(function () {
                    Route::get(Hotel::INDEX[URI], 'myHotel')->name('index');
                    Route::get(Hotel::EDIT_HOTEL[URI], 'editHotel')->name('edit');
                    Route::put(Hotel::UPDATE_HOTEL[URI] . '/{id}', 'updateHotel')->name('update');
                    Route::get(Hotel::MY_ROOMS[URI], 'myRooms')->name('rooms.index');
                    Route::get(Hotel::ROOMS_CREATE[URI], 'roomCreate')->name('rooms.create');
                    Route::post(Hotel::ROOMS_STORE[URI], 'roomStore')->name('rooms.store');
                    Route::get(Hotel::ROOMS_EDIT[URI] . '/{room}', 'roomEdit')->name('rooms.edit');
                    Route::put(Hotel::ROOMS_UPDATE[URI] . '/{room}', 'roomUpdate')->name('rooms.update');
                    Route::get(Hotel::ROOMS_SHOW[URI] . '/{room}', 'roomShow')->name('rooms.show');
                    Route::delete(Hotel::ROOMS_DELETE[URI],  'roomDestroy')->name('rooms.destroy');
                    Route::post(Hotel::STATUS[URI], 'updateStatus')->name('status-update');

                });
            });
            Route::group(['prefix' => 'tours', 'as' => 'tours.'], function () {
                Route::controller(HostTourController::class)->group(function () {
                    Route::get('/', 'index')->name('index'); 
                    Route::get('/list', 'tourLists')->name('list'); 
                    Route::get('/create', 'create')->name('create');
                    Route::post('/store', 'store')->name('store');
                    Route::post('/status-update', 'updateStatus')->name('status-update');
                    Route::put('/update/{tour}', 'update')->name('update');
                    Route::get('/{tour}/edit', 'edit')->name('edit');
                    Route::get('/{tour}',  'show')->name('show');
                    Route::delete('/destroy', 'destroy')->name('destroy');
                });
            });
            Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
                Route::controller(ProfileController::class)->group(function () {
                    Route::get(Profile::INDEX[URI], 'index')->name('index');
                    Route::get(Profile::UPDATE[URI] . '/{id}', 'getUpdateView')->name('update');
                    Route::post(Profile::UPDATE[URI] . '/{id}', 'update');
                    Route::patch(Profile::UPDATE[URI] . '/{id}', 'updatePassword');
                    Route::get(Profile::BANK_INFO_UPDATE[URI] . '/{id}', 'getBankInfoUpdateView')->name('update-bank-info');
                    Route::post(Profile::BANK_INFO_UPDATE[URI] . '/{id}', 'updateBankInfo');
                });
            });

            Route::group(['prefix' => 'orders', 'as' => 'orders.'], function () {
                Route::controller(OrderController::class)->group(function () {
                    Route::get(Order::LIST[URI] . '/{status}', 'index')->name('list');
                    Route::get(Order::CUSTOMERS[URI], 'getCustomers')->name('customers');
                    Route::get(Order::EXPORT_EXCEL[URI] . '/{status}', 'exportList')->name('export-excel');
                    Route::get(Order::GENERATE_INVOICE[URI] . '/{id}', 'generateInvoice')->name('generate-invoice');
                    Route::get(Order::VIEW[URI] . '/{id}', 'getView')->name('details');
                    Route::post(Order::UPDATE_ADDRESS[URI], 'updateAddress')->name('address-update'); // update address from order details
                    Route::post(Order::PAYMENT_STATUS[URI], 'updatePaymentStatus')->name('payment-status');
                    Route::post(Order::UPDATE_DELIVERY_INFO[URI], 'updateDeliverInfo')->name('update-deliver-info');
                    Route::get(Order::ADD_DELIVERY_MAN[URI] . '/{order_id}/{d_man_id}', 'addDeliveryMan')->name('add-delivery-man');
                    Route::post(Order::UPDATE_AMOUNT_DATE[URI], 'updateAmountDate')->name('amount-date-update');
                    Route::post(Order::DIGITAL_FILE_UPLOAD_AFTER_SELL[URI], 'uploadDigitalFileAfterSell')->name('digital-file-upload-after-sell');
                    Route::post(Order::UPDATE_STATUS[URI], 'updateStatus')->name('status');
                });
            });

            Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {
                Route::controller(CustomerController::class)->group(function () {
                    Route::get(Customer::LIST[URI], 'getList')->name('list');
                    Route::post(Customer::ADD[URI], 'add')->name('add');
                });
            });

            Route::group(['prefix' => 'reviews', 'as' => 'reviews.'], function () {
                Route::controller(ReviewController::class)->group(function () {
                    Route::get(Review::INDEX[URI], 'index')->name('index');
                    Route::get(Review::UPDATE_STATUS[URI] . '/{id}/{status}', 'updateStatus')->name('update-status');
                    Route::get(Review::EXPORT[URI], 'exportList')->name('export');
                    Route::post(Review::REVIEW_REPLY[URI], 'addReviewReply')->name('add-review-reply');
                });
            });



            Route::group(['prefix' => 'notification', 'as' => 'notification.'], function () {
                Route::post(Notification::INDEX[URI], [NotificationController::class, 'getNotificationModalView'])->name('index');
            });



            Route::group(['prefix' => 'business-settings', 'as' => 'business-settings.'], function () {

                Route::group(['prefix' => 'withdraw', 'as' => 'withdraw.'], function () {
                    Route::controller(WithdrawController::class)->group(function () {
                        Route::get(Withdraw::INDEX[URI], 'index')->name('index');
                        Route::post(Withdraw::INDEX[URI], 'getListByStatus');
                        Route::get(Withdraw::CLOSE_REQUEST[URI] . '/{id}', 'closeWithdrawRequest')->name('close');
                        Route::get(Withdraw::EXPORT[URI], 'exportList')->name('export-withdraw-list');
                    });
                });
            });

            Route::controller(SystemController::class)->group(function () {
                Route::get('/get-order-data', 'getOrderData')->name('get-order-data');
            });



            Route::group(['prefix' => 'transaction', 'as' => 'transaction.'], function () {
                Route::controller(TransactionReportController::class)->group(function () {
                    Route::get('order-list', 'order_transaction_list')->name('order-list');
                    Route::get('pdf-order-wise-transaction', 'pdf_order_wise_transaction')->name('pdf-order-wise-transaction');
                    Route::get('order-transaction-export-excel', 'orderTransactionExportExcel')->name('order-transaction-export-excel');
                    Route::get('order-transaction-summary-pdf', 'order_transaction_summary_pdf')->name('order-transaction-summary-pdf');
                    Route::get('expense-list', 'expense_transaction_list')->name('expense-list');
                    Route::get('pdf-order-wise-expense-transaction', 'pdf_order_wise_expense_transaction')->name('pdf-order-wise-expense-transaction');
                    Route::get('expense-transaction-summary-pdf', 'expense_transaction_summary_pdf')->name('expense-transaction-summary-pdf');
                    Route::get('expense-transaction-export-excel', 'expenseTransactionExportExcel')->name('expense-transaction-export-excel');
                });
            });
        });
    });
});
