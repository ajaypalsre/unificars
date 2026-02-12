<?php

use App\Http\Controllers\admin\AuctionController;
use App\Http\Controllers\admin\AnalysisController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\IndexController;
use App\Http\Controllers\admin\AppUserController;
use App\Http\Controllers\admin\InspectionController;
use App\Http\Controllers\admin\AdvertisementController;
use App\Http\Controllers\admin\InspectorController;
use App\Http\Controllers\admin\CustomerVisit;
use App\Http\Controllers\admin\WhatsAppController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\MixpanelController;
use App\Http\Controllers\admin\cms\BranchController;
use App\Http\Controllers\AutoCompleteController;

use App\Http\Controllers\admin\VehicalchallanController;
use App\Http\Controllers\admin\StaffController;
use App\Http\Controllers\admin\LeadController;
use App\Http\Controllers\admin\LeadRemarkController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\TeamController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\DealerController;
use App\Http\Controllers\admin\PdfController;
use App\Http\Controllers\admin\CarController;
use App\Models\Auction;
use App\Http\Controllers\front\FrontController;
use App\Http\Controllers\admin\PrRequestController;
use PhpOffice\PhpSpreadsheet\Writer\Pdf;
use App\Http\Controllers\WebsiteImagesController;
use App\Models\Lead;
use App\Models\Assign_lead;
use App\Http\Controllers\admin\MisController;
use App\Http\Controllers\admin\SubadminController;


use App\Http\Controllers\api\DealerController as Dealerenquiry;
use App\Http\Controllers\admin\BlogsController;

use Illuminate\Support\Facades\Session;

Route::get('/test-charge', function () {
    // Force login a Customer for testing
    // Try to find a customer that actually has a wallet, or just the first one
    $customer = \App\Models\Customer::has('wallet')->first() ?? \App\Models\Customer::first();

    if ($customer) {
        \Illuminate\Support\Facades\Auth::guard('web')->login($customer);
        // Note: Check if 'web' guard is correct for customers, often it's 'sanctum' or 'customer' guard.
        // If Customer extends Authenticatable, login() should work on default provider if configured, 
        // but often separate guards are used. For simple testing, we login as the default user instance.
        // Actually best to just set the user on the Request or Auth facade generically.
        \Illuminate\Support\Facades\Auth::login($customer);
        $status = "Logged in as Customer ID: " . $customer->id;
    } else {
        $status = "No Customer found!";
    }

    $service = new \App\Services\WalletTrackingService();
    $service->chargeAdmin(10.00, request(), '/api/test-charge-hit');

    return $status . " - Charged ₹10.00 to Admin Wallet (and ₹20.00 to Customer Wallet if applicable).";
});

Route::get('/', [IndexController::class, 'index']);
Route::get('/personalauth/{slug}', [IndexController::class, 'personalauth']);

// admin panel routes
Route::put('login', [IndexController::class, 'index']);
Route::post('/auth', [IndexController::class, 'check']);
Route::post('/personalauthcheck', [IndexController::class, 'personalauthcheck']);
Route::post('/internelauth', [IndexController::class, 'internelauth']);

Route::post('/adminveriifyotp', [IndexController::class, 'adminveriifyotp']);
Route::get('/admins', [IndexController::class, 'index']);
Route::group(['middleware' => 'auth', 'prefix' => '/admin'], function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/car-stats', [DashboardController::class, 'carStats'])->name('admin.car_stats');
    Route::get('/analysis/dashboard', [AnalysisController::class, 'index'])->name('admin.analysis.dashboard');
    Route::get('/analysis/customers', [AnalysisController::class, 'customers'])->name('admin.analysis.customers');
    Route::get('/analysis/customers/{id}', [AnalysisController::class, 'customerDetail'])->name('admin.analysis.customer_detail');
    Route::post('/customer/updatepassword', [StaffController::class, 'updatepassword']);
    // dealers
    Route::resource('dealers', DealerController::class);
    Route::get('dealers-view/{status}', [DealerController::class, 'status']);
    Route::get('dealers/admin/assign-by-admin', [DealerController::class, 'assignadmin']);
    Route::get('dealers/profile/{id}', [DealerController::class, 'profile']);
    Route::get('dealers/categories/assigned', [DealerController::class, 'assigned']);
    Route::get('dealers/categories/assigned/{status}', [DealerController::class, 'assignedstatus']);
    Route::post('deleteitem', [DealerController::class, 'deleteitem']);
    // direct login
    Route::get('direct-login/{id}', [IndexController::class, 'directLogin']);


    Route::get('chats/{id}', [WhatsAppController::class, 'getAllConversations']);


    // search section leads
    Route::get('/autocomplete-search/unces', [AutoCompleteController::class, 'autocompleteSearch']);
    Route::get('auctionlmultiplesectioneads/multpleauction', [AuctionController::class, 'multpleauction']);
    Route::post('leads/multiplesection', [AuctionController::class, 'multiplesection']);
    Route::get('/send-message', [WhatsAppController::class, 'send']);


    // inspector
    // Route::resource('inspectors', InspectorController::class);
    // Route::get('/inspectors/changepassworddiv/{id}/{table}', [InspectorController::class, 'changepassworddiv']);
    // Route::post('/inspector/updatepassword', [InspectorController::class, 'updatepassword']);
    Route::post('/filterleads', [LeadController::class, 'filterleads']);

    // Car Listings Routes
    Route::get('listings', [CarController::class, 'index'])->name('admin.listings.index');
    Route::post('listings/status/{id}', [CarController::class, 'updateStatus'])->name('admin.listings.updateStatus');
    Route::post('listings/update-details/{id}', [CarController::class, 'updateDetails'])->name('admin.listings.updateDetails');
    Route::post('listings/update-status-reason/{id}', [CarController::class, 'updateStatusWithReason'])->name('admin.listings.updateStatusReason');
    Route::delete('listings/{car}', [CarController::class, 'destroy'])->name('admin.listings.destroy');

    // Website Users Routes
    Route::get('website-users/all', [App\Http\Controllers\admin\CustomerController::class, 'allUsers']);
    Route::get('website-users/listing', [App\Http\Controllers\admin\CustomerController::class, 'carListingUsers']);
    Route::get('website-users/inquiry', [App\Http\Controllers\admin\CustomerController::class, 'inquiryUsers']);


    Route::group(['middleware' => 'role'], function () {

        ############################ CMS ################################
        //  ROLES
        Route::resource('roles', RoleController::class);
        Route::get('/webhook', [DashboardController::class, 'webhook']);

        //  SOURCES
        Route::resource('sources', SourceController::class);
        //  status
        Route::resource('status', StatusController::class);


        // branches


        Route::resource('branch', BranchController::class);


        ###################  subadmins  #####################
        // Protect routes so only 'admin' role can access
        Route::group(['middleware' => 'admin'], function () {
            // Manage Subadmins Routes
            Route::get('subadmins', [SubadminController::class, 'index'])->name('admin.subadmins.index');
            Route::get('subadmins/create', [SubadminController::class, 'create'])->name('admin.subadmins.create');
            Route::post('subadmins/store', [SubadminController::class, 'store'])->name('admin.subadmins.store');
            Route::get('subadmins/{id}/edit', [SubadminController::class, 'edit'])->name('admin.subadmins.edit');
            Route::put('subadmins/{id}/update', [SubadminController::class, 'update'])->name('admin.subadmins.update');
            Route::delete('subadmins/{id}/destroy', [SubadminController::class, 'destroy'])->name('admin.subadmins.destroy');
        });



        ############################ END CMS ################################
        // Users
        Route::resource('users', UserController::class);
        // -- ROLE BASE FILTER
        Route::get('users/department/{role}', [UserController::class, 'roles']);
        Route::post('depaertments/alloteam', [UserController::class, 'allotMemberToSupervisior']);
        Route::get('users/departments/{teamId}/roles/{role}', [UserController::class, 'particularTeamMember']);
        Route::resource('teams', TeamController::class);
        //  Leads
        Route::get('/users/changepassworddiv/{id}/{table}', [UserController::class, 'changepassworddiv']);
        Route::post('/users/updatepassword', [UserController::class, 'updatepassword']);
    });
    Route::post('users/assignteam', [UserController::class, 'assignteam']);
    Route::get('loginhistory', [LeadController::class, 'loginhistory']);
    Route::get('pricerelease/{status}', [LeadController::class, 'pricerelease']);

    Route::resource('leads', LeadController::class);
    Route::get('pdi', [LeadController::class, 'pdi']);
    Route::get('track-agents', [LeadController::class, 'trackagents']);
    Route::post('getagents', [LeadController::class, 'getagents'])->name('getagents');
    // lead status
    Route::get('leads/dashboard/{status}/{date}', [LeadController::class, 'dashboardstatus']);
    Route::get('leads/dashboard/{status}/{date}/{type}', [LeadController::class, 'dashboardstatustype']);
    Route::get('leads/status/{status}', [LeadController::class, 'indexstatus']);
    Route::get('leads/status/{request_for}/{status}', [LeadController::class, 'indexstatusrequestfor']);
    Route::post('leadsindex', [LeadController::class, 'leadsindex']);

    Route::get('admin-lead-status/{status}', [LeadController::class, 'status']);
    Route::get('lead/history', [LeadController::class, 'history']);
    Route::get('leads/inventory-manage/{id}', [LeadController::class, 'inventoryManage']);
    Route::post('sellthiscar', [LeadController::class, 'sellthiscar']);
    Route::post('updaterctransferstatus', [LeadController::class, 'updaterctransferstatus'])->name('updaterctransferstatus');

    Route::get('show/{status}', [LeadController::class, 'assignleads']);

    Route::post('lead-srasort', [LeadController::class, 'assignleads']);
    Route::get('delear-wallet/{id}', [DealerController::class, 'wallet']);

    Route::post('show/assigned-leads', [LeadController::class, 'assignleads'])->name('lead-sort1');
    Route::post('scrapstatus', [LeadController::class, 'updatescrapstatus'])->name('leads.scrapstatus');
    Route::get('your-leads', [LeadController::class, 'userLeads']);
    Route::get('qc-leads', [LeadController::class, 'qcleads']);
    Route::get('lead-status/{status}', [LeadController::class, 'today']);

    Route::get('assignedbyyou/{id}', [LeadController::class, 'assignedbyyou']);
    // qc lead status
    Route::get('qc/lead-status/{status}', [LeadController::class, 'qctoday']);
    Route::get('leads/details/{id}', [LeadController::class, 'details']);
    Route::get('leads/info/{id}/{second}', [LeadController::class, 'detailsinfo']);
    Route::post('inspectedsearchbar', [LeadController::class, 'inspectedsearchbar']);
    Route::post('fromandtoinspectionto', [LeadController::class, 'fromandtoinspectionto']);
    Route::get('auction/exportfilterdata/{id}', [MisController::class, 'exportdealer']);
    Route::post('auction/exportdata', [MisController::class, 'exportdataauction'])->name('export.auction.data');

    // pd status
    Route::get('lead-status/pd/{status}', [LeadController::class, 'today']);
    Route::get('live-auctions', [LeadController::class, 'live']);
    Route::get('live-auctions/{status}', [AuctionController::class, 'statuswiseauction']);
    Route::post('searchauction', [AuctionController::class, 'searchauction']);
    Route::post('getauctionbids', [AuctionController::class, 'getauctionbids']);
    Route::get('liveauction/status/{id}', [LeadController::class, 'auctionstatusmanagement']);
    Route::get('liveauction/ocb', [LeadController::class, 'ocbpanel']);
    Route::get('liveauction/ocbpannelstaging', [LeadController::class, 'ocbpannelstaging']);
    Route::post('liveauction/getdatewiseocbdata', [LeadController::class, 'getdatewiseocbdata'])->name("datewiseocb");

    Route::post('liveauction/updateauctionstatus', [LeadController::class, 'updateauctionstatus']);
    Route::post('liveauction/amountchangeinnegotiation', [LeadController::class, 'amountchangeinnegotiation']);

    Route::post('liveauction/sendtoocb', [LeadController::class, 'sendtoocb']);


    Route::get('live-auction/{auction_id}', [LeadController::class, 'detail']);
    Route::get('live-auction-detail', [LeadController::class, 'detail']);

    Route::post('admin/inventory/manage', [LeadController::class, 'storeInventory'])->name('inventory.manage');

    Route::post('load-more', [InspectionController::class, 'loadMore']);
    Route::post('getlatesthighestbid', [AuctionController::class, 'gethighestcurrentvalue']);


    Route::post('callnowfunction', [UserController::class, 'callnow']);
    // Route::post('leads', [LeadController::class, 'index'])->name('lead-sort');
    // Route::post('leads', [LeadController::class, 'index'])->name('lead-sortdatewise');
    Route::post('leads/store', [LeadController::class, 'store']);

    Route::post('fectchedleadsrecords', [LeadController::class, 'fectechedleadsrecored']);

    // Lead Remarks
    Route::resource('lead-remarks', LeadRemarkController::class);
    Route::get('/change_password', [DashboardController::class, 'change_password']);
    Route::post('/update_password', [DashboardController::class, 'update_password']);
    // Staff Routes
    Route::group(['prefix' => '/staff'], function () {
        Route::get('', [StaffController::class, 'index']);
        Route::post('/addstaff', [StaffController::class, 'addstaff']);
        Route::post('/editstaffdetails', [StaffController::class, 'editstaffdetails']);
        Route::get('/getstaffside/{id}', [StaffController::class, 'getstaffside']);
        Route::get('/geteditdetails/{id}', [StaffController::class, 'geteditdetails']);
        Route::get('/edit', [StaffController::class, 'edit']);
        Route::post('/update', [StaffController::class, 'updatestaff']);
        Route::post('/updatepassword', [StaffController::class, 'updatepassword']);
        Route::post('/deletes', [StaffController::class, 'deletes']);

        Route::post('/delete', [StaffController::class, 'delete']);
        Route::get('/changepassworddiv/{id}/{table}', [StaffController::class, 'changepassworddiv']);
    });
    Route::get('trackdealer/{id}/{table}', [DealerController::class, 'trackdealer']);

    Route::get('/websiteleads/{id}/{table}', [LeadController::class, 'sentowebsite']);

    Route::get('/cjhistroy/{id}/{table}', [LeadController::class, 'cjhistroy']);

    Route::get('generate-pr/{leadid}', [LeadController::class, 'pr']);
    Route::get('pr/qclist/{pr_id}', [PrRequestController::class, 'qcapproval']);
    Route::get('pr-requests', [PrRequestController::class, 'qcprrequest']);
    Route::post('praccepetencebyra', [LeadController::class, 'praccepetencebyra']);
    Route::post('submitpaymentsection', [LeadController::class, 'submitpaymentsection']);
    Route::post('pr/qcacceptence', [PrRequestController::class, 'qcacceptence']);
    Route::get('requestforclienttoken/{lead_id}', [LeadController::class, 'requestforclienttoken']);
    Route::post('notifiedcustomer', [LeadController::class, 'notifiedcustomer']);
    Route::post('latestnotifiedcustomer', [LeadController::class, 'latestnotifiedcustomer']);


    Route::post('requestlocation', [LeadController::class, 'requestlocation']);
    Route::post('requestfile', [LeadController::class, 'requestfile']);
    Route::post('requestdocuments', [LeadController::class, 'requestdocuments']);
    Route::post('requestavailibility', [LeadController::class, 'requestavailibility']);



    //MIS



    //  mix pannel integration
    Route::group(['prefix' => 'mixpanel'], function () {

        Route::get('/integrate', [IntegrationController::class, 'integrate']);
        Route::get('/event', [MixpanelController::class, 'getEventData']);
        Route::get('/getalldata', [MixpanelController::class, 'fetchMixpanelEventData']);
    });


    Route::group(['prefix' => '/mis'], function () {
        Route::get('/', [MisController::class, 'index']);
        Route::post('/getraconversation', [MisController::class, 'getraconversation']);
        Route::get('/dealers/{id}', [MisController::class, 'dealer']);
        Route::get('/customervisits/{id}', [MisController::class, 'customervisits']);
        Route::get('/particular/{role}', [MisController::class, 'particular']);
        Route::get('/leads/{id}', [MisController::class, 'leads']);
        Route::post('/fectchedleadsrecords', [MisController::class, 'filter']);
        Route::get('/dealer_reporting', [MisController::class, 'dealer_reporting']);
        Route::post('/sendfilterdata', [MisController::class, 'sendfilterdata']);
        Route::post('/fiterdealers', [MisController::class, 'fiterdealers']);
    });




    //MIS END



    //APPUSER

    Route::group(['prefix' => '/app'], function () {

        Route::get('/users', [AppUserController::class, 'index']);
    });






    // webcars


    Route::get('webcars/{webcars}', [LeadController::class, 'webcars']);
    Route::get('webcars/features/{lead_id}', [LeadController::class, 'webcarsfeatures']);


    Route::post('submitcomfort', [LeadController::class, 'submitcomfort']);
    Route::post('submitinterior', [LeadController::class, 'submitinterior']);
    Route::post('submitexterior', [LeadController::class, 'submitexterior']);
    Route::post('submitsafety', [LeadController::class, 'submitsafety']);
    Route::post('submitengineandtransmission', [LeadController::class, 'submitengineandtransmission']);
    Route::post('submit-dimension', [LeadController::class, 'submitDimension']);
    Route::post('misinieus', [LeadController::class, 'misinieus']);



    // customer remarks history

    Route::post('submitremarks', [LeadController::class, 'submitremarks']);
    Route::post('checkremarks', [LeadController::class, 'checkremarks']);
    Route::post('statusupdate', [LeadController::class, 'statusupdate']);
    Route::post('searchwebenquiry', [LeadController::class, 'searchwebenquiry']);
    Route::post('assigntoce', [LeadController::class, 'assigntoce']);
    Route::post('getstatusdata', [LeadController::class, 'getstatusdata']);
    Route::post('getassigntostatus', [LeadController::class, 'getassigntostatus']);

    // drm assign
    Route::post('assigntodrm', [AdvertisementController::class, 'assigntodrm']);
    Route::post('assigntoca', [AdvertisementController::class, 'assigntoca']);
    Route::post('assignto_fbca', [AdvertisementController::class, 'assignto_fbca']);

    Route::post('drmstatusupdate', [LeadController::class, 'drmstatusupdate']);
    // customer remark history end



    Route::get('/blogs', [BlogsController::class, 'index']);
    Route::post('blogs/savedata', [BlogsController::class, 'savedata']);
    Route::get('blogs/geteditdetails/{id}', [BlogsController::class, 'geteditdetails']);
    Route::post('blogs/update', [BlogsController::class, 'updateblog']);
    Route::get('/challans', [LeadController::class, 'challans']);
    Route::get('/get/challaninfo/{id}', [LeadController::class, 'challansinfo']);
    Route::post('challaninfostore', [LeadController::class, 'challaninfostore'])->name('settlement.store');



    // FURTHER ASSIGNED LEADS
    Route::post('assignedFurther', [LeadController::class, 'assignedFurther']);
    Route::post('assigndealer', [DealerController::class, 'assigndealer']);
    Route::post('assignetodrm', [LeadController::class, 'assignetodrm']);

    Route::post('assignedsra', [LeadController::class, 'assignedsra']);
    Route::post('assignedFurtherQc', [LeadController::class, 'assignedFurtherQC']);
    Route::post('assignedFurtherCJ', [LeadController::class, 'assignedFurtherCJ']);
    Route::post('assignedFurtherCJ1', [LeadController::class, 'assignedFurtherCJ1']);
    Route::post('assignedFurtherDepartment', [LeadController::class, 'assignedFurtherDepartment']);
    Route::get('cj/cjrejcted', [InspectionController::class, 'cjrejcted']);

    // INSPECTIONS I.E CAR JOCKEY
    Route::group(['prefix' => '/inspections/'], function () {
        Route::get('{condition}', [InspectionController::class, 'index']);
        Route::post('review', [InspectionController::class, 'inspectionreview']);
        Route::post('ucpupdate', [InspectionController::class, 'ucpupdate']);
        Route::post('updateprocess', [InspectionController::class, 'updateprocess']);
        Route::post('rejectorapprove', [InspectionController::class, 'rejectOrImporve']);
        Route::get('create/{id}', [InspectionController::class, 'create']);

        Route::post('image-upload', [InspectionController::class, 'InspectedImage']);
        Route::post('image-upload2', [InspectionController::class, 'InspectedImage2']);
        Route::get('report/{id}', [InspectionController::class, 'report']);
        Route::get('edit/{id}', [InspectionController::class, 'edit']);
        Route::put('update/{id}', [InspectionController::class, 'update']);
        Route::post('book-appointment', [InspectionController::class, 'bookAppointment']);

        Route::get('create2/{id}', [InspectionController::class, 'create2']);
        Route::post('review2', [InspectionController::class, 'inspectionreview2']);
    });
    Route::post('sent-to-department', [InspectorController::class, 'sent'])->name('senttoDepartment');
    Route::get('vizpanel', [LeadController::class, 'viz']);
    Route::post('updategoogleaddress', [LeadController::class, 'updategoogleaddress']);
    Route::post('inspections/assigntora', [LeadController::class, 'assigntora']);
    Route::post('assigntora2', [LeadController::class, 'assigntora2']);
    Route::get('leads/vahaan_verify/details/{id}', [LeadController::class, 'verify']);
    Route::get('leads/buy/web-enquiry', [LeadController::class, 'buywebenquiry']);



    Route::get('leads/vahaan_verify/{id}', [LeadController::class, 'verify']);
    Route::get('leads/vahaan_verify/list', [LeadController::class, 'index']);
    Route::post('leads/vahaan/updatestatus', [LeadController::class, 'updatestatus']);
    Route::post('leads/vahaan/reframe', [LeadController::class, 'reframe']);
    Route::post('leads/vahaan/pdupdateTCP', [LeadController::class, 'updatepdstatus']);
    Route::get('advertisement/buy', [AdvertisementController::class, 'buy']);
    Route::get('advertisement/buy/edit/{id}', [AdvertisementController::class, 'edit']);
    Route::post('advertisement/buy/update', [AdvertisementController::class, 'update']);
    Route::get('advertisement/buy/exportexcel', [AdvertisementController::class, 'exportexcel']);
    Route::get('advertisement/blogenquiries', [AdvertisementController::class, 'blogenquiries']);
    Route::get('advertisement/contact-us', [AdvertisementController::class, 'ContactUs']);
    Route::get('advertisement/reportdownload', [AdvertisementController::class, 'reportdownload']);
    Route::get('reframprice-request', [LeadController::class, 'reframprice']);
    Route::get('currentdrmdeals/{status}', [VehicalchallanController::class, 'currentdrmdeals']);
    Route::post('uploadprchallan', [LeadController::class, 'uploadprchallan']);
    Route::post('addblacklist', [LeadController::class, 'addblacklist']);


    // auction
    Route::get('leads/auction/{lead_id}', [AuctionController::class, 'setauction']);
    Route::get('status/reauction/{lead_id}', [AuctionController::class, 'reauction']);
    // Route::get('21212121212', [AuctionController::class, 'reauction']);
    // 

    // drm assign
    Route::post('assigntodrm', [AdvertisementController::class, 'assigntodrm']);
    Route::post('drmstatusupdate', [LeadController::class, 'drmstatusupdate']);

    Route::post('leads/anchor-info', [AuctionController::class, 'store']);
    Route::post('leads/set-auction-info', [AuctionController::class, 'auctiondate']);
    Route::post('getlist', [LeadController::class, 'getlist']);


    Route::get('lead/export/{status}', [LeadController::class, 'export'])->name('export');
    Route::post('lead/import', [LeadController::class, 'importexcel'])->name('excel-import');

    Route::get('/downloadPDF/inspection-report/{id}', [PdfController::class, 'download']);
    Route::get('/download/{rfc}/{id}', [PdfController::class, 'invoices']);
    Route::post('/post/deliverynote', [PdfController::class, 'invoices1']);

    Route::get('/uploadwebsitephotos/{id}', [LeadController::class, 'websitephotos']);
    Route::post('uploadgalleryimages', [WebsiteImagesController::class, 'store'])->name('website.store');

    // kyc 
    Route::post('/auction-settlement', [AuctionController::class, 'settlementamount']);
    // admin accounts 

    Route::post('raisedtokenrequest', [AuctionController::class, 'raisedtokenrequest']);


    Route::get('carsettlement/{id}', [LeadController::class, 'carsettlement']);
    Route::get('realeasecustomerprice/{id}', [LeadController::class, 'realeasecustomerprice']);

    // customer visit
    Route::post('/customerpriceoffer', [LeadController::class, 'storeCustomerPriceOffer'])->name('customerpriceoffer');

    Route::group(['prefix' => '/customer-visits'], function () {
        Route::get('/', [CustomerVisit::class, 'index']);
        Route::get('/add', [CustomerVisit::class, 'create']);
        Route::post('/store', [CustomerVisit::class, 'store']);
        Route::get('/edit/{id}', [CustomerVisit::class, 'edit']);
        Route::post('/update/{id}', [CustomerVisit::class, 'update']);
        Route::post('/followups/{id}', [CustomerVisit::class, 'followups']);
    });

    Route::post('raisedlegalcheck', [LeadController::class, 'raisedlegalcheck']);
    Route::group(['prefix' => 'legal-request'], function () {
        Route::get('/{status}', [LeadController::class, 'legalrequest']);
    });

    Route::group(['prefix' => 'ra-deals'], function () {
        Route::get('/{status}', [LeadController::class, 'raDeals']);
    });

    Route::get('tracecall/{status}', [LeadController::class, 'tracecall']);
    Route::post('/filter-route', [LeadController::class, 'filterData'])->name('filter.route');

    // token confirmation token request
    Route::get('/deals/{status}', [VehicalchallanController::class, 'deals']);
    Route::get('/customer/deals/{status}', [VehicalchallanController::class, 'token']);
    Route::get('/clienttoken/verify/{status}', [VehicalchallanController::class, 'verifytoken']);
    Route::post('/clienttoken/update/status', [VehicalchallanController::class, 'verifytokenupdate']);
    Route::post('clienttoken/deals/update/status', [VehicalchallanController::class, 'delasstatus1']);
    Route::post('clienttoken/upload/token', [VehicalchallanController::class, 'clienttokenrelease']);
    Route::post('clienttoken/upload/receipts', [VehicalchallanController::class, 'clienttokenreceipts']);

    Route::post('clienttokenverify', [VehicalchallanController::class, 'clienttokenverify']);
    Route::get('/yourdeals/{status}', [VehicalchallanController::class, 'yourdeals']);
    Route::get('/deals/verify/{id}', [VehicalchallanController::class, 'verify']);
    Route::post('/deals/update/status', [VehicalchallanController::class, 'delasstatus']);
    Route::post('/uploadremaingbalance', [VehicalchallanController::class, 'uploadremaingbalance']);


    Route::get('raleads/{slug}', [LeadController::class, 'raleads']);


    Route::post('addkycinfo', [LeadController::class, 'addkycinfo']);
    // formsection
    Route::post('formsection', [LeadController::class, 'formsection']);
    Route::post('otherdocs', [LeadController::class, 'otherdocs']);

    // Inspection Requests (New)
    Route::get('/inspection-requests', [App\Http\Controllers\admin\InspectionRequestController::class, 'index'])->name('admin.inspection-requests.index');
    Route::post('/inspection-requests/{id}/upload', [App\Http\Controllers\admin\InspectionRequestController::class, 'uploadReport'])->name('admin.inspection-requests.upload');
    // Add this new route
    Route::get('/lead-analytics', [LeadController::class, 'leadAnalytics'])->name('admin.lead_analytics');
});

Route::get('/admin/showwww', [LeadController::class, 'ac']);


Route::post('admin/websiteleads/statusentowebsite', [LeadController::class, 'sentWebsite']);
Route::get('admin/webenquiries', [LeadController::class, 'webenquiries']);
Route::get('admin/missedcalls', [LeadController::class, 'missedcalls']);



Route::get('admin/dealerenquiries', [Dealerenquiry::class, 'dealerenquiries']);


Route::get('admin/dealerexcelenquiry/{status}', [Dealerenquiry::class, 'dealerexcelenquiry']);
Route::post('admin/dealer/importexcel', [Dealerenquiry::class, 'dealerimportexcel']);
Route::post('admin/dealerremarks', [Dealerenquiry::class, 'dealerremarks']);
Route::post('admin/checkdealerremarks', [Dealerenquiry::class, 'checkdealerremarks']);
Route::post('admin/updatedealerstatus', [Dealerenquiry::class, 'updatedealerstatus']);
Route::post('admin/updaterastatus', [Dealerenquiry::class, 'updaterastatus']);

Route::post('admin/updatedealerleadstatus', [Dealerenquiry::class, 'updatedealerleadstatus']);
Route::post('admin/updatefbleadsstatus', [Dealerenquiry::class, 'updatefbleadsstatus']);
Route::get('admin/users/{status}/{id}', [LeadController::class, 'showuserdata']);




Route::any('admin/webenquiriesfrom', [LeadController::class, 'webenquiriesfrom'])->name('webenquiriesFromTo');
Route::get('admin/webenquiries/{status}', [LeadController::class, 'webenquiriesstatus']);
Route::get('admin/subcribes', [LeadController::class, 'subcribes']);

Route::get('/admin/legal-staus/verify/{lead_id}', [VehicalchallanController::class, 'vehicalchallan']);
Route::post('/admin/getchallan', [VehicalchallanController::class, 'getchallan']);
Route::post('/admin/submitchallan', [VehicalchallanController::class, 'submitchallan']);
Route::post('/admin/submitchallandetails', [VehicalchallanController::class, 'submitchallandetails']);
Route::post('/admin/saveservicecharge', [VehicalchallanController::class, 'saveservicecharge']);
Route::post('/admin/customerexpected', [VehicalchallanController::class, 'customerexpected']);
Route::post('/admin/finalsettlement', [VehicalchallanController::class, 'finalsettlement']);
Route::post('/admin/totalamountsubmit', [VehicalchallanController::class, 'totalamountsubmit']);
Route::post('/admin/notifyaccounts', [VehicalchallanController::class, 'notifyaccounts']);

Route::post('/admin/submitcarsettlement', [LeadController::class, 'submitcarsettlement']);


Route::post('admin/showinspectionImages', [InspectionController::class, 'showImage']);
Route::get("admin/testnotifications", [LeadController::class, 'testnotifications']);
Route::get("admin/testpusher", [LeadController::class, 'testpusher']);

Route::post('admin/customer-negotitation', [LeadController::class, 'customernegogiation']);
Route::post('admin/customer-negotitation2', [LeadController::class, 'customernegogiation2']);
Route::post('admin/getcustomernegociationhistory', [LeadController::class, 'getcustomernegociationhistory']);
Route::post('admin/ce/getcommenttshistory', [LeadController::class, 'getcommenttshistory']);

Route::post('admin/getdescriptionhistory', [LeadController::class, 'getdescriptionhistory']);
Route::post('admin/callrecordings', [UserController::class, 'callrecords']);
Route::get('/admins/logout', function () {
    Session::forget('session_admin');
    // session()->flush();
    return redirect('/admins');
});

Route::post('admin/markassold', [LeadController::class, 'markassold']);
Route::get('admin/takeimagetoaws', [LeadController::class, 'takeimagetoaws']);



Route::get('/deactiveuser', [BlogsController::class, 'deactive']);
Route::post('/deactiveuser/check', [BlogsController::class, 'deactivecheck']);
Route::get('/testingevent', [LeadController::class, 'testingevent']);



// Customer routes here

Route::get('admin/leads/assign-view/{id}', [LeadController::class, 'assignView']);




require __DIR__ . '/userapp.php';
