<?php

use App\Http\Controllers\ApiController;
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

/* Authenticated Routes */
Route::group(['middleware' => ['auth:sanctum']], static function () {

    Route::post('update-profile',               [ ApiController::class, 'updateProfile']        );
    Route::get ('get-package',                  [ ApiController::class, 'getPackage']           );
    Route::post('assign-free-package',          [ ApiController::class, 'assignFreePackage']    );
    Route::get ('get-limits',                   [ ApiController::class, 'getLimits']            );
    Route::get ('get-payment-settings',         [ ApiController::class, 'getPaymentSettings']   );
    Route::delete('delete-user',                [ApiController::class, 'deleteUser']            );
    Route::post('block-user',                   [ApiController::class, 'blockUser']             );
    Route::post('unblock-user',                 [ApiController::class, 'unblockUser']           );
    Route::get ('blocked-users',                [ApiController::class, 'getBlockedUsers']       );
    
    Route::post('add-item',                     [ ApiController::class, 'addItem']              );
    Route::get ('my-items',                     [ ApiController::class, 'getItem']              );
    Route::get ('get-favourite-item',           [ ApiController::class, 'getFavouriteItem']     );
    Route::post('update-item',                  [ApiController::class, 'updateItem']            );
    Route::post('delete-item',                  [ApiController::class, 'deleteItem']            );
    Route::post('update-item-status',           [ApiController::class, 'updateItemStatus']      );
    Route::get ('item-buyer-list',              [ApiController::class, 'getItemBuyerList']      );
    Route::post('renew-item',                   [ApiController::class, 'renewItem']             );
    Route::post('make-item-featured',           [ApiController::class, 'makeFeaturedItem']      );
    Route::post('manage-favourite',             [ApiController::class, 'manageFavourite']       );

    Route::post('add-reports',                  [ApiController::class, 'addReports']            );
    Route::get ('get-notification-list',        [ApiController::class, 'getNotificationList']   );
    Route::post('item-offer',                   [ApiController::class, 'createItemOffer']       );
    Route::get ('chat-list',                    [ApiController::class, 'getChatList']           );
    Route::post('send-message',                 [ApiController::class, 'sendMessage']           );
    Route::get ('chat-messages',                [ApiController::class, 'getChatMessages']       );
    Route::post('add-item-review',              [ApiController::class, 'addItemReview']         );

    Route::post('payment-intent',               [ApiController::class, 'getPaymentIntent']      );
    Route::get ('payment-transactions',         [ApiController::class, 'getPaymentTransactions']);
    Route::post('in-app-purchase',              [ApiController::class, 'inAppPurchase']         );
    
    Route::get ('verification-fields',          [ApiController::class, 'getVerificationFields'] );
    Route::post('send-verification-request',    [ApiController::class,'sendVerificationRequest']);
    Route::get ('verification-request',         [ApiController::class,'getVerificationRequest'] );
});


/* Non Authenticated Routes */

Route::get ('get-system-settings',              [ ApiController::class, 'getSystemSettings']    );
Route::get ('get-languages',                    [ ApiController::class, 'getLanguages']         );
Route::get ('get-slider',                       [ ApiController::class, 'getSlider']            );
Route::get ('get-featured-section',             [ ApiController::class, 'getFeaturedSection']   );

Route::get ('countries',                        [ ApiController::class, 'getCountries']         );
Route::get ('states',                           [ ApiController::class, 'getStates']            );
Route::get ('cities',                           [ ApiController::class, 'getCities']            );
Route::get ('areas',                            [ ApiController::class, 'getAreas']             );

Route::get ('get-seller',                       [ ApiController::class, 'getSeller']            );
Route::post('user-signup',                      [ ApiController::class, 'userSignup']           );
Route::get ('get-report-reasons',               [ ApiController::class, 'getReportReasons']     );

Route::get ('get-categories',                   [ ApiController::class, 'getSubCategories']     );
Route::get ('get-parent-categories',            [ ApiController::class, 'getParentCategoryTree']);
Route::get ('get-item',                         [ ApiController::class, 'getItem']              );
Route::post('set-item-total-click',             [ ApiController::class, 'setItemTotalClick']    );
Route::get ('get-customfields',                 [ ApiController::class, 'getCustomFields']      );

Route::get ('app-payment-status',               [ ApiController::class, 'appPaymentStatus']     );
Route::get ('get-package',                      [ ApiController::class, 'getPackage']           );

Route::get ('blogs',                            [ ApiController::class, 'getBlog']              );
Route::get ('blog-tags',                        [ ApiController::class, 'getAllBlogTags']       );
Route::get ('faq',                              [ ApiController::class, 'getFaqs']              );
Route::get ('tips',                             [ ApiController::class, 'getTips']              );
Route::post('contact-us',                       [ ApiController::class, 'storeContactUs']       );
Route::get ('seo-settings',                     [ ApiController::class, 'seoSettings']          );
