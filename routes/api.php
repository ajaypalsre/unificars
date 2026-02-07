<?php

use App\Events\NewTrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\ApiController;
use App\Http\Controllers\api\DealerController;
use App\Http\Controllers\admin\PdfController;
use App\Http\Controllers\admin\customerappApi\UserAppController;
use App\Http\Controllers\admin\CarController;
use App\Http\Controllers\admin\CustomerController;
use App\Http\Controllers\api\CustomerAuthController;
use App\Http\Controllers\api\MemberController;
use App\Http\Controllers\api\RcDataController;
use App\Http\Controllers\api\CarControllerr;
use App\Http\Controllers\api\RcVerificationController;
use App\Http\Controllers\api\ListingReportController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\api\CarLeadController;
use App\Http\Controllers\api\WalletController;
use App\Http\Controllers\api\NotificationController;
use App\Http\Controllers\api\SurePassController;



/*s
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get(
    '/admin/wishlists',
    [WishlistController::class, 'adminIndex']
);

Route::get(
    '/leads',
    [CustomerController::class, 'apiIndex']
);

// Car Lead Management APIs

// Public API - Create a car lead
Route::post('car-leads/create', [CarLeadController::class, 'createCarLead']);
// Public API - Verify OTP
Route::post('car-leads/verify-otp', [CarLeadController::class, 'verifyCarLeadOtp']);

Route::middleware('auth:sanctum')->group(function () {

    // Public API - Get verified car leads (read-only)
    Route::get('car-leads', [CarLeadController::class, 'publicGetCarLeads']);

});

// Admin API - Get all car leads with filters
Route::get('admin/car-leads', [CarLeadController::class, 'adminGetCarLeads']);

// Admin API - Get Interested Users for a specific car
Route::get(
    'admin/cars/{id}/interested-users',
    [CarController::class, 'getInterestedUsers']
);


// Admin API - Inspection Requests
Route::get('admin/inspection-requests', [App\Http\Controllers\api\InspectionRequestController::class, 'index']);
Route::post('admin/inspection-requests/{id}/upload', [App\Http\Controllers\api\InspectionRequestController::class, 'uploadReport']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/favourites', [WishlistController::class, 'toggle'])
        ->name('favourites');

    Route::get('/favourites', [WishlistController::class, 'index'])
        ->name('favourites.index');
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('login', [ApiController::class, 'login']);
Route::post('auctiondetail', [ApiController::class, 'auctiondetail']);
Route::post('register-delear', [UserAppController::class, 'registerDelear']);
Route::post('cardetail', [ApiController::class, 'cardetail']);
Route::post('carimages', [ApiController::class, 'carimages']);
Route::post('setbid', [ApiController::class, 'setbid']);
Route::post('filterauction', [ApiController::class, 'filterauction']);

Route::post('live-auctions', [ApiController::class, 'liveauctions']);
Route::post('mybids', [ApiController::class, 'mybids']);

Route::get('fetch-ocb-data', [ApiController::class, 'fetch_ocb_data']);
Route::post('dealer-profile', [ApiController::class, 'dealerProfile']);
Route::get('/downloadPDF/inspection-report/{id}', [PdfController::class, 'download']);
Route::post('delaer/update-password', [ApiController::class, 'updatepassword']);
Route::post('updateauctionstatus', [ApiController::class, 'updateauctionstatus']);
Route::get('winnerauction', [ApiController::class, 'gethighestbiddealer']);
Route::post('submittokenamount', [ApiController::class, 'submittokenamount']);
Route::post('auctionstatus', [ApiController::class, 'auctionstatus']);
Route::post('rcimage', [ApiController::class, 'upload']);
Route::post('newhash', [ApiController::class, 'newhash']);
Route::post('responsehash', [ApiController::class, 'responsehash']);
Route::post('ocbwinner', [ApiController::class, 'ocbwinner']);
Route::post('makeuserwinner', [ApiController::class, 'makeuserWinner']);

Route::post('states', [ApiController::class, 'allstates']);
Route::post('updatestates', [ApiController::class, 'updatestates']);

Route::post('searchauction', [ApiController::class, 'searchauction']);
Route::post('auctionstatusoverview', [ApiController::class, 'auctionstatusoverview']);


// api for websites

Route::get('/getcustomercars', [ApiController::class, 'getcustomercars']);
Route::get('/assured-cars', [ApiController::class, 'assuredcars']);


Route::post('/getcustomerrelatedcars', [ApiController::class, 'getcustomerrelatedcars']);
Route::post('/getassuredrelatedcars', [ApiController::class, 'getassuredrelatedcars']);

Route::post('/filterswebpricesidebar', [ApiController::class, 'filterswebpricesidebar']);
Route::post('/filterswebpricesidebar2', [ApiController::class, 'filterswebpricesidebar2']);
Route::post('/filtersassuredsidebar', [ApiController::class, 'filtersassuredsidebar']);
Route::post('/brandsapi', [ApiController::class, 'getallbrandsdropdown2']);

Route::post('/webcardetail', [ApiController::class, 'cardetailweb']);
Route::post('/featuredcars', [ApiController::class, 'featuredcars']);

Route::post('/webcardetail1', [ApiController::class, 'cardetailweb1']);
Route::post('/assuredcardetail', [ApiController::class, 'cardetailassuredweb']);
Route::post('webotp', [ApiController::class, 'webotp']);
Route::post('webotpverify', [ApiController::class, 'webotpverify']);
Route::post('webbrands', [ApiController::class, 'getbrandsss']);
Route::post('todayinspectioncount', [ApiController::class, 'todayinspectioncount']);

// booktestdrive
Route::post('booktestdrive', [ApiController::class, 'booktestsendotp']);
Route::post('verifybooktestdrive', [ApiController::class, 'verifybooktestdrive']);
Route::post('customerdocumensts', [ApiController::class, 'customerdocumensts']);
Route::post('customerdocumensts2', [ApiController::class, 'customerdocumensts2']);


// otp login
Route::post('otplogin', [ApiController::class, 'otplogin']);
Route::post('otplogintest', [ApiController::class, 'otplogintest']);
Route::post('otpverify', [ApiController::class, 'otpverify']);
Route::post('otpverifytest', [ApiController::class, 'otpverifytest']);

Route::get('currentbids', function () {
    return event(new NewTrade([]));
});


// CAR JOCKEY 
Route::post('cjlogin', [ApiController::class, 'cjlogin']);
Route::post('todayinspection', [ApiController::class, 'todayinspection']);
Route::post('inspectionappbar', [ApiController::class, 'inspectionappbar']);
Route::post('cjprofile', [ApiController::class, 'cjprofile']);
Route::post('cjinspection', [ApiController::class, 'cjinspection']);
Route::post('cjinspection1', [ApiController::class, 'cjinspection1']);
Route::post('submitbyinspection', [ApiController::class, 'submitbyinspection']);
Route::post('testapi', [ApiController::class, 'testapi']);
Route::post('checktoken', [ApiController::class, 'checktoken']);
Route::post('submitFitnessForm', [ApiController::class, 'submitFitnessForm']);
Route::post('checktoken2', [ApiController::class, 'checktoken2']);


Route::post('mobileotpsend', [DealerController::class, 'mobileotpsend']);
Route::post('verifyotp', [DealerController::class, 'verifyotp']);
Route::post('devicetoken', [ApiController::class, 'verifytokenAlongwithDeviceID']);
Route::post('verifydeviceid', [ApiController::class, 'verifydeviceid']);
Route::post('getnumberofdrm', [ApiController::class, 'getnumberofdrm']);
Route::post('testfcm', [ApiController::class, 'testfcm']);
Route::post('getdealerinfousingmobile', [ApiController::class, 'getdealerinfousingmobile']);
Route::post('nulldeviceiD', [ApiController::class, 'nulldeviceiD']);

############### wallet api ################
Route::post('delear/get-wallet', [ApiController::class, 'DelearWallet']);
Route::post('delear/store-transactions', [ApiController::class, 'updateTransactions']);
Route::post('delear/transactions', [ApiController::class, 'gettransactions']);
Route::post('delear/withdrawelrequest', [ApiController::class, 'withdrawel']);
Route::post('delear/fetch-withdrawelrequest', [ApiController::class, 'fetechwithdrawel']);
Route::post('delear/usermybids', [ApiController::class, 'usermybids']);
################## wallet api end ###########


##################################### USER APP API ##################################
Route::post('userlogin', [UserAppController::class, 'userlogin']);
Route::post('userotpverify', [UserAppController::class, 'userotpverify']);
Route::post('updateprofile', [UserAppController::class, 'updateprofile']);
Route::post('getcustomercar', [UserAppController::class, 'getcustomercar']);
Route::post('acceptorrejectedPrice', [UserAppController::class, 'acceptorrejectedPrice']);
Route::post('enquiryforparticularcar', [UserAppController::class, 'enquiryforparticularcar']);
Route::post('getcustomerbuyenquirylist', [UserAppController::class, 'getcustomerbuyenquirylist']);

// save the object  of the data
Route::post('vehiclenumber', [UserAppController::class, 'savevahandata']);
Route::post('checkvehiclnumber', [UserAppController::class, 'checkvehiclnumber']);
Route::post('getBrandVariantresponse', [UserAppController::class, 'getBrandVariantresponse']);
Route::post('carhealthenquiry', [UserAppController::class, 'carhealthenquiry']);


Route::post('storedBrandData', [UserAppController::class, 'storedBrandData']);

Route::post('challaninfo', [UserAppController::class, 'challaninfo']);
Route::post('paychallan', [UserAppController::class, 'paychallan']);

Route::post('customeracceptorreject', [UserAppController::class, 'customeracceptorreject']);
Route::post('check-delear-exist', [UserAppController::class, 'checkdeleraExist']);
Route::post('updateDeviceInfo', [UserAppController::class, 'updateDeviceInfo']);


Route::post('applecallback', [UserAppController::class, 'applecallback']);
Route::post('googlecallback', [UserAppController::class, 'googlecallback']);
Route::post('updatecarhealthkorder', [UserAppController::class, 'updatecarhealthkorder']);
Route::get('bloggs/all', [UserAppController::class, 'getallblogs']);
Route::post('bloggs/detail', [UserAppController::class, 'detailblogs']);

Route::post('/webhookforlivecall', [UserAppController::class, 'webhookforlivecall']);
Route::post('/missed-calls-by-agents', [UserAppController::class, 'missedAgentsCalls']);
Route::post('/getuserscrapcar', [UserAppController::class, 'getuserscrapcar']);
Route::post('/getchallanlist', [UserAppController::class, 'getchallanlist']);
Route::post('/mycars', [UserAppController::class, 'mycars']);
Route::post('/chr', [UserAppController::class, 'chr']);
Route::post('/profilepic', [UserAppController::class, 'profilepic']);
Route::post('/mychallan', [UserAppController::class, 'mychallan']);
Route::post('/getwinnersauction', [ApiController::class, 'getwinnersauction']);
Route::get('/testWatiMessage', [ApiController::class, 'testWatiMessage']);


Route::get('getbrands', [ApiController::class, 'brands']);
Route::post('sendotp', [ApiController::class, 'sendotp']);
Route::post('customerrequestverify', [ApiController::class, 'customerrequestverify']);
Route::post('getwebrands', [ApiController::class, 'brands']);
Route::post('getbrandsmodel', [ApiController::class, 'getbrandsmodel']);
Route::post('states', [ApiController::class, 'states']);
Route::post('getvarientofmodel', [ApiController::class, 'getvarientofmodel']);
Route::post('getvarientmodelamount', [ApiController::class, 'getvarientmodelamount']);
Route::post('downloadenquiry', [ApiController::class, 'downloadenquiry']);
Route::post('getallbrandsdropdown2', [ApiController::class, 'getallbrandsdropdown2']);
Route::post('appointmentenquiry', [ApiController::class, 'appointmentenquiry']);
Route::post('enquiry', [ApiController::class, 'enquiry']);

// customer routes 
Route::post('/customer/send-otp', [CustomerAuthController::class, 'sendOtp']);
Route::post('/customer/verify-otp', [CustomerAuthController::class, 'verifyOtp']);

Route::middleware('auth:sanctum')->get('/customer/profile', function (Request $request) {
    return $request->user();
});


//xxxxxxxxxxxxxxxxxx customer routes  xxxxxxxxxxxxxxxxxx
Route::middleware('auth:customer')->group(function () {

    Route::post('/cars', [CarController::class, 'store']);
    Route::put('/cars/{id}', [CarController::class, 'update']);
    Route::delete('/cars/{car}', [CarController::class, 'destroy']);
    Route::post('/cars/{id}/mark-sold', [CarController::class, 'markAsSold']);
    Route::post('/customer/update-profile', [CustomerAuthController::class, 'updateProfile']);
    Route::post('/customer/logout', [CustomerAuthController::class, 'logout']);
    Route::post('/listings/{listing}/report', [ListingReportController::class, 'store']);

    // Wallet System Routes (Add inside the existing Route::middleware('auth:customer')->group)
    Route::post('/wallet/balance', [WalletController::class, 'getWalletBalance']);
    Route::post('/wallet/recharge/create-order', [WalletController::class, 'createRechargeOrder']);
    Route::post('/wallet/recharge/verify-payment', [WalletController::class, 'verifyRechargePayment']);
    Route::post('/wallet/transactions', [WalletController::class, 'getTransactionHistory']);

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

    // Inspection Request Route
    Route::post('/inspection-request', [App\Http\Controllers\api\InspectionRequestController::class, 'store']);
    Route::get('/inspection-requests', [App\Http\Controllers\api\InspectionRequestController::class, 'userIndex']);
    Route::get('/inspection-requests/{id}', [App\Http\Controllers\api\InspectionRequestController::class, 'show']);

});
//xxxxxxxxxxxxxxxxxx customer routes  xxxxxxxxxxxxxxxxxx


Route::middleware('auth:sanctum')->get('/member/my-cars', [MemberController::class, 'myCars']);
Route::get('/rc-data/{regNo}', [RcDataController::class, 'getByRegNo']);


// public routes
Route::get('/cars', [CarControllerr::class, 'index']);
Route::get('/cars/{id}', [CarControllerr::class, 'show']);

Route::post('/rc/send-otp', [RcVerificationController::class, 'sendOtp']);
Route::post('/rc/verify-otp', [RcVerificationController::class, 'verifyOtp']);


##################################### END USER APP API ##################################
Route::middleware(['auth:customer'])->prefix('surepass')->group(function () {
    Route::post('service-history', [SurePassController::class, 'serviceHistory']);
    Route::post('bank-verification', [SurePassController::class, 'bankVerification']);
    Route::post('rc-full', [SurePassController::class, 'rcFull']);
    Route::post('pan', [SurePassController::class, 'pan']);
    Route::post('ocr-aadhaar', [SurePassController::class, 'ocrAadhaar']);
    Route::post('challan', [SurePassController::class, 'challan']);
});