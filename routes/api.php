<?php

use App\Http\Controllers\Account\UserController;
use App\Http\Controllers\AgoraController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Cue\RiderController;
use App\Http\Controllers\Cue\CueTripController;
use App\Http\Controllers\Cue\RiderSOSController;
use App\Http\Controllers\CueDriver\DriverController;
use App\Http\Controllers\CueDriver\DriverSOSController;
use App\Http\Controllers\CueDriver\TripController;
use App\Http\Controllers\Flip\CartController;
use App\Http\Controllers\Flip\ConsumerController;
use App\Http\Controllers\Flip\JobController;
use App\Http\Controllers\Flip\MerchantController;
use App\Http\Controllers\Flip\OrderController;
use App\Http\Controllers\Flip\ProductController;
use App\Http\Controllers\Flip\ProposalController;
use App\Http\Controllers\Flip\RequestServiceController;
use App\Http\Controllers\Flip\ServiceController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\GeneralSOSController;
use App\Http\Controllers\MessagingController;
use App\Http\Controllers\WalletController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => ['json.response']], function () {

    // Unauthenticated Routes
    Route::group(['prefix' => 'auth', 'middleware' => ['json.response']], function () {
        Route::post('login/{application_name}', [AuthController::class, 'login'])->where('application_name', 'flip|cue|cueDriver|admin');
        Route::post('register', [AuthController::class, 'register']);
        Route::post('verify-email/{application_name}', [VerificationController::class, 'verifyEmail'])->where('application_name', 'flip|cue|cueDriver|admin');
        Route::post('resend-verify-code/{application_name}', [VerificationController::class, 'resendVerifyCode'])->where('application_name', 'flip|cue|cueDriver|admin');
        Route::post('request-reset-password/{application_name}', [PasswordController::class, 'sendResetPasswordCode'])->where('application_name', 'flip|cue|cueDriver|admin');
        Route::post('reset-password/{application_name}', [PasswordController::class, 'resetPassword'])->where('application_name', 'flip|cue|cueDriver|admin');
        Route::post('verify-otp', [VerificationController::class, 'verifyPasswordOtp']);
        Route::get('redirect/{provider}', [AuthController::class, 'redirectSocial'])->where('provider', 'google|facebook');
        Route::get('callback/{provider}', [AuthController::class, 'callbackSocial'])->where('provider', 'google|facebook');
    });
    Route::get('account/user-profile/{user}', [UserController::class, 'getUserProfile']);
    Route::get('flip/product/categories', [ProductController::class, 'allCategories']);
    Route::get('flip/product/all-products', [ProductController::class, 'allProducts']);
    Route::get('flip/product/products-by-category/{category}', [ProductController::class, 'productsByCategory']);
    Route::get('flip/product/single-product/{product}', [ProductController::class, 'singleProduct']);
    Route::get('flip/product/get-product-reviews-stats/{product}', [ProductController::class, 'getProductReviews']);
    Route::get('flip/product/product-by-merchant/{merchant}', [ProductController::class, 'productByMerchant']);
    Route::get('flip/product/all-brands', [ProductController::class, 'getAllBrands']);
    Route::get('flip/product/single-brand/{brand}', [ProductController::class, 'getSingleBrand']);
    Route::get('flip/product/products-by-brand/{brand}', [ProductController::class, 'getProductByBrand']);
    Route::get('flip/product/brands-by-category/{category}', [ProductController::class, 'getBrandsByCategory']);
    Route::get('flip/merchant/single-merchant/{merchant}', [MerchantController::class, 'singleMerchant']);
    Route::get('flip/merchant/business-merchants', [MerchantController::class, 'allBusinessMerchants']);
    Route::get('flip/merchant/personal-merchants', [MerchantController::class, 'allPersonalMerchants']);
    Route::get('flip/merchant/merchant-categories', [MerchantController::class, 'getMerchantCategories']);
    Route::get('flip/merchant/merchant-by-category/{category}', [MerchantController::class, 'getMerchantByCategories']);
    Route::get('flip/job/all-job-posts', [JobController::class, 'allJobs']);
    Route::get('flip/job/job-posts-by-userID/{user}', [JobController::class, 'jobsByUserID']);
    Route::get('flip/job/single-job-posts/{job}', [JobController::class, 'singleJob']);
    Route::get('flip/service/categories', [ServiceController::class, 'allCategories']);
    Route::get('flip/service/all-services', [ServiceController::class, 'allServices']);
    Route::get('flip/service/single-service/{service}', [ServiceController::class, 'singleService']);
    Route::get('flip/service/get-service-reviews-stats/{service}', [ServiceController::class, 'getServiceReviews']);
    Route::get('flip/service/service-by-merchant/{merchant}', [ServiceController::class, 'serviceByMerchant']);
    Route::get('flip/service/service-by-category/{category}', [ServiceController::class, 'serviceByCategory']);
    Route::get('countries', [GeneralController::class, 'getAllCountries']);
    Route::get('single-country/{country}', [GeneralController::class, 'singleCountry']);
    Route::get('states/{country}', [GeneralController::class, 'getStates']);
    Route::get('single-state/{state}', [GeneralController::class, 'singleState']);
    Route::get('lgas/{state}', [GeneralController::class, 'getAllLgas']);
    Route::get('single-lga/{lga}', [GeneralController::class, 'getSingleLga']);
    Route::get('banks', [GeneralController::class, 'getBanks']);
    Route::get('single-bank/{bank}', [GeneralController::class, 'getSingleBank']);
    Route::get('cars', [GeneralController::class, 'getCars']);
    Route::get('manufacturers', [GeneralController::class, 'getManufacturers']);
    Route::get('models', [GeneralController::class, 'getModels']);
    Route::get('driver/driver-reviews/{driver}', [DriverController::class, 'getDriverReviews']);
    Route::get('rider/rider-reviews/{rider}', [RiderController::class, 'getRiderReviews']);
    Route::get('trip-pricing', [GeneralController::class, 'getTripPricing']);
    Route::get('trip-location-pricing/{status}', [GeneralController::class, 'getTripLocationPricing'])->where('status', 'essential|luxury|economy');
    Route::get('trip-location-pricing-by-id/{status}/{id}', [GeneralController::class, 'getTripLocationPricingByID'])->where('status', 'essential|luxury|economy');
    Route::get('trip-location-pricing-by-state/{status}/{state}', [GeneralController::class, 'getTripLocationPricingByState'])->where('status', 'essential|luxury|economy');


    //Authenticated routes
    Route::group(['prefix' => 'account', 'middleware' => ['auth:api', 'json.response', 'active']], function () {
        //Profile Management
        Route::get('my-profile', [UserController::class, 'getProfile']);
        Route::post('change-password', [UserController::class, 'changePassword']);
        Route::post('update-profile-picture', [UserController::class, 'updateProfilePicture']);
        Route::post('update-bank-info', [UserController::class, 'updateBankInfo']);

        //Card Management
        Route::get('card/all', [UserController::class, 'allCards']);
        Route::post('card/store', [UserController::class, 'storeCard']);
        Route::get('card/show/{card}', [UserController::class, 'singleCard']);
        Route::delete('card/remove/{card}', [UserController::class, 'removeCard']);

        Route::get('notifications', [UserController::class, 'getNotifications']);
        Route::post('toggle-notification/{status}', [UserController::class, 'toggleNotification']);
        Route::delete('delete', [UserController::class, 'deleteAccount']);

        // Wallet Management
        Route::get('get-wallet-balance', [WalletController::class, 'getWalletBalance']);
        Route::post('top-up-wallet', [WalletController::class, 'topUpWallet']);

        //Transactions
        Route::get('my-transactions', [WalletController::class, 'myTransactions']);
        Route::get('single-transaction/{transaction}', [WalletController::class, 'singleTransaction']);
        Route::delete('delete-transaction/{transaction}', [WalletController::class, 'deleteTransaction']);

        // Withdrawal 
        Route::post('request-withdrawal', [WalletController::class, 'requestWithdrawal']);
        Route::get('withdrawal-requests', [WalletController::class, 'withdrawalRequests']);
        Route::get('single-withdrawal-request/{withdraw}', [WalletController::class, 'singleWithdrawalRequest']);
        Route::delete('delete-withdrawal-request/{withdraw}', [WalletController::class, 'deleteWithdrawalRequest']);

        //Messaging
        Route::post('send-message/{user}', [MessagingController::class, 'sendMessage']);
        Route::post('reply-message/{chatID}', [MessagingController::class, 'replyMessage']);
        Route::get('all-chats', [MessagingController::class, 'getChats']);
        Route::get('chat-with-user/{user}', [MessagingController::class, 'chatWithUser']);

        //Agoracontroller
        Route::post('generate-voice-token', [AgoraController::class, 'generateCallToken']);

        //Community Chat Routes
        Route::group(['prefix' => 'community'], function () {
            Route::post('create', [CommunityController::class, 'createPost']);
            Route::get('all-posts', [CommunityController::class, 'allPosts']);
            Route::get('single-post/{post}', [CommunityController::class, 'singlePost']);
            Route::delete('delete-post/{post}', [CommunityController::class, 'deletePost']);
            Route::get('posts-by-me', [CommunityController::class, 'postsByMe']);
            Route::post('like-post/{post}', [CommunityController::class, 'likePost']);
            Route::post('unlike-post/{post}', [CommunityController::class, 'unLikePost']);
            Route::post('dislike-post/{post}', [CommunityController::class, 'disLikePost']);
            Route::get('reaction-to-post/{post}', [CommunityController::class, 'reactionToPost']);
            Route::post('comment/{post}', [CommunityController::class, 'comment']);
            Route::delete('remove-comment/{comment}', [CommunityController::class, 'removeComment']);
        });
    });

    //Flip Routes
    Route::group(['prefix' => 'flip', 'middleware' => ['auth:api', 'json.response', 'active']], function () {
        // Both Consumer and Merchants
        Route::group(['middleware' => ['consumer_or_merchant']], function () {

            //Cart Managment
            Route::get('cart/get-cart', [CartController::class, 'getCart']);
            Route::post('cart/create-cart/{product}', [CartController::class, 'createCart']);
            Route::post('cart/update-cart/{cart}/{action}', [CartController::class, 'updateCart'])->where('action', 'add|remove');
            Route::delete('cart/remove-cart-item/{cart}', [CartController::class, 'removeCart']);

            // Order Management
            Route::post('order/place-order', [OrderController::class, 'placeOrder']);
            Route::get('order/single-order/{order}', [OrderController::class, 'getSingleOrder']);
            Route::get('order/orders-by-me', [OrderController::class, 'ordersByMe']);
            Route::post('product/review-product/{product}', [ProductController::class, 'reviewProduct']);

            // Services Request Management
            Route::post('service/service-request/{service}', [RequestServiceController::class, 'serviceRequest']);
            Route::post('service/pay-for-service/{serviceRequest}', [RequestServiceController::class, 'payForService']);
            Route::post('service/mark-as-completed/{serviceRequest}', [RequestServiceController::class, 'markAsCompleted']);
            Route::get('service/my-service-requests', [RequestServiceController::class, 'getClientServiceRequests']);
            Route::get('service/single-service-request/{serviceRequest}', [RequestServiceController::class, 'singleServiceRequest']);
            Route::post('service/review-service/{serviceRequest}', [RequestServiceController::class, 'reviewService']);

            // Job Management
            Route::post('job/create-job', [JobController::class, 'createJob']);
            Route::post('job/update-job/{job}', [JobController::class, 'updateJob']);
            Route::get('job/job-posts-by-me', [JobController::class, 'jobsByMe']);
            Route::post('job/deactivate-job-post/{job}', [JobController::class, 'deactivateJobPost']);
            Route::post('job/activate-job-post/{job}', [JobController::class, 'activateJobPost']);

            //Proposal Management
            Route::get('proposal/all-received-proposals', [ProposalController::class, 'receivedProposals']);
            Route::get('proposal/single-proposal/{proposal}', [ProposalController::class, 'singleProposal']);
            Route::get('proposal/proposals-by-job/{job}', [ProposalController::class, 'proposalsByJob']);
            Route::post('proposal/accept-proposal/{proposal}', [ProposalController::class, 'acceptProposal']);
            Route::post('proposal/review-proposal/{proposal}', [ProposalController::class, 'reviewProposal']);
            Route::post('proposal/reject-proposal/{proposal}', [ProposalController::class, 'rejectProposal']);
            Route::post('proposal/pay-for-project/{proposal}', [ProposalController::class, 'payForProject']);
        });

        // Consumer Management
        Route::group(['prefix' => 'consumer', 'middleware' => ['consumer']], function () {
            Route::post('update-consumer', [ConsumerController::class, 'updateConsumer']);
        });

        // Merchant Management
        Route::group(['prefix' => 'merchant', 'middleware' => ['merchant']], function () {
            //Business merchants only
            Route::group(['middleware' => ['business_merchants']], function () {
                // Business Merchant Profile Management
                Route::post('/update-merchant-business', [MerchantController::class, 'updateMerchantBusiness']);

                //Merchant Product Management
                Route::get('/product/products-by-logged-merchant', [ProductController::class, 'productByLoggedMerchant']);
                Route::post('/product/create-product', [ProductController::class, 'createProduct']);
                Route::post('/product/update-product/{product}', [ProductController::class, 'updateProduct']);
                Route::post('/product/add-product-feature/{product}', [ProductController::class, 'addProductFeature']);
                Route::post('/product/edit-product-feature/{feature}', [ProductController::class, 'editProductFeature']);
                Route::delete('/product/remove-product-feature/{feature}', [ProductController::class, 'removeProductFeature']);
                Route::post('/product/add-product-specs/{product}', [ProductController::class, 'addProductSpecs']);
                Route::post('/product/edit-product-spec/{spec}', [ProductController::class, 'editProductSpec']);
                Route::delete('/product/remove-product-spec/{spec}', [ProductController::class, 'removeProductSpec']);
                Route::post('/product/add-product-images/{product}', [ProductController::class, 'addProductImages']);
                Route::post('/product/edit-product-image/{image}', [ProductController::class, 'editProductImage']);
                Route::delete('/product/remove-product-image/{image}', [ProductController::class, 'removeProductImage']);
                Route::post('/product/set-primary-image/{product}/{image}', [ProductController::class, 'setPrimaryImage']);
                Route::get('/product/deactivate-product/{product}', [ProductController::class, 'deactivateProduct']);
                Route::get('/product/activate-product/{product}', [ProductController::class, 'activateProduct']);
                Route::get('/product/my-products', [ProductController::class, 'myProducts']);

                //Merchant Service Management
                Route::get('/service/services-by-logged-merchant', [ServiceController::class, 'serviceByLoggedMerchant']);
                Route::post('/service/create-service', [ServiceController::class, 'createService']);
                Route::post('/service/update-service/{service}', [ServiceController::class, 'updateService']);
                Route::post('/service/add-service-images/{service}', [ServiceController::class, 'addServiceImages']);
                Route::post('/service/edit-service-image/{image}', [ServiceController::class, 'editServiceImage']);
                Route::delete('/service/remove-service-image/{image}', [ServiceController::class, 'removeServiceImage']);
                Route::post('/service/set-primary-image/{service}/{image}', [ServiceController::class, 'setPrimaryImage']);
                Route::get('/service/deactivate-service/{service}', [ServiceController::class, 'deactivateService']);
                Route::get('/service/activate-service/{service}', [ServiceController::class, 'activateService']);
                Route::get('/service/my-services', [ServiceController::class, 'myServices']);
                Route::get('/service/all-service-requests', [RequestServiceController::class, 'merchantServiceRequests']);
                Route::get('service/single-service-request/{serviceRequest}', [RequestServiceController::class, 'singleServiceRequest']);
                Route::post('/service/accept-request/{service}', [RequestServiceController::class, 'acceptRequest']);
                Route::post('/service/reject-request/{service}', [RequestServiceController::class, 'rejectRequest']);

                // Business Merchant Order Management
                Route::get('order/orders-for-merchants', [OrderController::class, 'ordersForMerchants']);
                Route::post('order/accept-order/{order}', [OrderController::class, 'acceptOrder']);
                Route::post('order/reject-order/{order}', [OrderController::class, 'rejectOrder']);
            });

            //Personal merchants only
            Route::group(['middlware' => ['personal_merchants']], function () {
                // Personal Merchant Profession management
                Route::post('/update-merchant-personal', [MerchantController::class, 'updateMerchantPersonal']);
                Route::post('/add-merchant-skills', [MerchantController::class, 'addMerchantSkills']);
                Route::post('/edit-merchant-skill/{skill}', [MerchantController::class, 'editMerchantSkill']);
                Route::delete('/remove-merchant-skill/{skill}', [MerchantController::class, 'removeMerchantSkill']);
                Route::post('/add-merchant-languages', [MerchantController::class, 'addMerchantLanguages']);
                Route::post('/edit-merchant-language/{language}', [MerchantController::class, 'editMerchantLanguage']);
                Route::delete('/remove-merchant-language/{language}', [MerchantController::class, 'removeMerchantLanguage']);
                Route::post('/add-merchant-work', [MerchantController::class, 'addMerchantWorkHistory']);
                Route::post('/edit-merchant-work/{work}', [MerchantController::class, 'editMerchantWork']);
                Route::delete('/remove-merchant-work/{work}', [MerchantController::class, 'removeMerchantWork']);
                Route::post('/add-merchant-education', [MerchantController::class, 'addMerchantEducationHistory']);
                Route::post('/edit-merchant-education/{education}', [MerchantController::class, 'editMerchantEducation']);
                Route::delete('/remove-merchant-education/{education}', [MerchantController::class, 'removeMerchantEducation']);
                Route::post('/add-merchant-project', [MerchantController::class, 'addMerchantProject']);
                Route::post('/edit-merchant-project/{project}', [MerchantController::class, 'editMerchantProject']);
                Route::delete('/remove-merchant-project/{project}', [MerchantController::class, 'removeMerchantProject']);

                // Proposal Management
                Route::post('proposal/create-proposal/{job}', [ProposalController::class, 'createProposal']);
                Route::get('proposal/my-proposals', [ProposalController::class, 'myProposals']);
                Route::get('proposal/my-proposals-by-job/{job}', [ProposalController::class, 'myProposalsByJob']);
                Route::get('proposal/single-proposal/{proposal}', [ProposalController::class, 'singleProposal']);
                Route::post('proposal/update-proposal/{proposal}', [ProposalController::class, 'updateProposal']);
                Route::delete('proposal/withdraw-proposal/{proposal}', [ProposalController::class, 'withdrawProposal']);
            });
        });
    });

    Route::group(['middleware' => ['auth:api', 'json.response', 'active', 'driver_or_merchant']], function () {
        Route::post('update-trip-driver/{trip}', [CueTripController::class, 'updateDriverForTrip']);

        //INTIATE SOS EMERGENCY
        Route::post('sos/create/{trip}', [GeneralSOSController::class, 'initiate']);
        Route::post('sos/resolve/{sos}', [GeneralSOSController::class, 'resolve']);

        //REACT TO SOS EMERGENCY
        Route::post('sos/accept/{sos}', [GeneralSOSController::class, 'acceptSOS']);
        Route::post('sos/report/{sos}', [GeneralSOSController::class, 'reportSOS']);
        Route::get('sos/show/{sos}', [GeneralSOSController::class, 'sosDetails']);
    });

    //Cue Driver Management Routes
    Route::group(['prefix' => 'cueDriver', 'middleware' => ['auth:api', 'json.response', 'active', 'driver']], function () {

        //Driver profile management
        Route::post('update-driver', [DriverController::class, 'updateDriver']);
        Route::post('verify-driver', [DriverController::class, 'verifyDriver']);

        //Driver earing routes
        Route::get('trip-earnings', [DriverController::class, 'tripEarnings']);
        Route::get('single-earning/{earning}', [DriverController::class, 'singleEarning']);

        //Driver online presence management
        Route::post('go-online', [DriverController::class, 'goOnline']);
        Route::post('go-offline', [DriverController::class, 'goOffline']);

        //Vehicle Management
        Route::post('add-vehicle', [DriverController::class, 'addVehicle']);
        Route::post('edit-vehicle/{vehicle}', [DriverController::class, 'editVehicle']);
        Route::delete('delete-vehicle/{vehicle}', [DriverController::class, 'deleteVehicle']);
        Route::post('update-status/{vehicle}/{status}', [DriverController::class, 'updateStatus'])->where('status', 'economy|business|luxury');

        //Trip Management
        Route::get('my-trips', [TripController::class, 'myTrips']);
        Route::get('single-trip/{trip}', [TripController::class, 'singleTrip']);
        Route::post('accept-trip/{trip}', [TripController::class, 'acceptTrip']);
        Route::post('reject-trip/{trip}', [TripController::class, 'rejectTrip']);
        Route::post('cancel-trip/{trip}', [TripController::class, 'cancelTrip']);
        Route::post('arrived-pickup/{trip}', [TripController::class, 'driverArrivedPickup']);
        Route::post('start-trip/{trip}', [TripController::class, 'startTrip']);
        Route::post('end-trip/{trip}', [TripController::class, 'endTrip']);
        Route::post('confirm-cash-payment/{trip}', [TripController::class, 'confirmCashPayment']);
        Route::post('review-rider/{user}', [TripController::class, 'reviewRider']);
        Route::delete('delete-trip/{trip}', [TripController::class, 'deleteTrip']);
    });

    //Cue Management Routes
    Route::group(['prefix' => 'cue', 'middleware' => ['auth:api', 'json.response', 'active', 'rider']], function () {

        //Rider profile Management
        Route::post('update-rider', [RiderController::class, 'updateRider']);
        Route::post('favourite-address', [RiderController::class, 'favouriteAddress']);
        Route::delete('remove-favourite-address/{location}', [RiderController::class, 'removeFavouriteAddress']);

        //Trip Management
        Route::post('request-trip/{driver}', [CueTripController::class, 'requestTrip']);
        Route::post('update-destination/{trip}', [CueTripController::class, 'updateDestination']);
        Route::post('cancel-trip/{trip}', [CueTripController::class, 'cancelTrip']);
        Route::get('my-trips', [CueTripController::class, 'myTrips']);
        Route::get('single-trip/{trip}', [CueTripController::class, 'singleTrip']);
        Route::delete('delete-trip/{trip}', [CueTripController::class, 'deleteTrip']);
        Route::post('pay-for-trip/{trip}', [CueTripController::class, 'payForTrip']);
        Route::post('review-driver/{user}', [CueTripController::class, 'reviewDriver']);
    });

    //General Admin Routes
    include('admin.php');
});
