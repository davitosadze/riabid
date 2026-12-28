<?php

use App\Http\Controllers\Admin\AuctionPlaceController;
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

Route::get("/payments/success", "Payments\PaymentController@success");
Route::get("/payments/check-signature", "Payments\PaymentController@checkSignature");
Route::get("/payments/fail", "Payments\PaymentController@fail");
Route::get('payorder/{order_id}', 'Payments\PaymentController@__invoke');

Route::get("/socials/gmail/redirect", "SocialController@gmailRedirect");
Route::get("/socials/gmail/callback", "SocialController@gmailCallback");


Route::get('/admin/login', 'Admin\AuthController@login');
Route::get('/admin', 'Admin\AuthController@login');
Route::post('/admin/auth', 'Admin\AuthController@auth');
Route::get('/admin/logout', 'Admin\AuthController@logout');

Route::get('/test-emails', 'Admin\OrderController@test');

Route::group(['middleware' => ['admin']], function () {


    #ORDERS
    Route::get('admin/orders', "Admin\OrderController@index");
    Route::get("admin/order/{order_id}", "Admin\OrderController@details");

    #USERS
    Route::get('admin/users', 'Admin\UserController@index');
    Route::get('admin/user/edit/{user_id}', 'Admin\UserController@edit');
    Route::get('admin/user/remove/{user_id}', 'Admin\UserController@remove');

    Route::post('admin/user/update/{user_id}', 'Admin\UserController@update');
    Route::post('admin/user/change_password/{user_id}', 'Admin\UserController@changePassword');

    // Packages
    Route::resource("packages", "Admin\PackageController");

    #ARTWORKS
    Route::get('admin/artworks', 'Admin\ArtworkController@index');
    Route::get('admin/artwork/edit/{artwork_id}', 'Admin\ArtworkController@edit');
    Route::post('admin/artwork/update/{artwork_id}', 'Admin\ArtworkController@update');
    Route::get('admin/artwork/delete/{artwork_id}', 'Admin\ArtworkController@delete');
    Route::get('admin/artwork/special/{artwork_id}', 'Admin\ArtworkController@makeSpecial');
    Route::get('admin/artwork/for-organization/{artwork}', 'Admin\ArtworkController@forOrganization');

    Route::put('admin/artwork/makesold/{artwork}', 'Admin\ArtworkController@makeSold')->name('artworks.makeSold');

    Route::get('admin/artwork/add-to-gallery/{artwork}', 'Admin\ArtworkController@addToGallery')->name('artworks.add-to-gallery');

    Route::get('admin/artwork/add', 'Admin\ArtworkController@add');
    Route::post('admin/artwork/insert', 'Admin\ArtworkController@insert');

    #AUCTION REQUESTS
    Route::get('admin/auctions', 'Admin\AuctionController@auctionRequests');
    Route::get('admin/auctions/approve/{auction_id}', 'Admin\AuctionController@approve');
    Route::get('admin/auctions/decline/{auction_id}', 'Admin\AuctionController@decline');

    #HIDE
    Route::get("admin/user/hide/{user_id}", "UserController@hideGallery");

    #ACTIVE
    Route::get("admin/user/activate/{user_id}", "UserController@activate");

    # AUCTION PLACES
    Route::resource("admin/auction-places", "Admin\AuctionPlaceController");
    Route::get("admin/auction-places/{auction}/delete", "Admin\AuctionPlaceController@destroy");

    #ARTISTS
    Route::get('admin/artists', 'Admin\ArtistController@index');
    Route::get('admin/artist/add', 'Admin\ArtistController@add');
    Route::post('admin/artist/insert', 'Admin\ArtistController@insert');

    Route::get('admin/artist/edit/{artist_id}', 'Admin\ArtistController@edit');
    Route::post('admin/artist/update/{artist_id}', 'Admin\ArtistController@update');
    Route::get('admin/artist/remove/{artist_id}', 'Admin\ArtistController@delete');
    Route::get('admin/artist/approve/{artist_id}', 'Admin\ArtistController@approve');

    #PRESS
    Route::get('admin/press', "Admin\PressController@index");
    Route::get('admin/press/add', "Admin\PressController@add");
    Route::post('admin/press/insert', "Admin\PressController@insert");
    Route::get('admin/press/{press_id}', "Admin\PressController@press");
    Route::post('admin/press/update/{press_id}', "Admin\PressController@update");
    Route::get('admin/press/remove/{press_id}', "Admin\PressController@delete");


    #CURATOR BIOGRAPHIES
    Route::get('admin/curator-biographies', "Admin\CuratorBiographyController@index");
    Route::get('admin/curator-biographies/add', "Admin\CuratorBiographyController@create");
    Route::post('admin/curator-biographies/insert', "Admin\CuratorBiographyController@store");
    Route::get('admin/curator-biographies/{biography}', "Admin\CuratorBiographyController@edit");
    Route::post('admin/curator-biographies/update/{biography}', "Admin\CuratorBiographyController@update");
    Route::get('admin/curator-biographies/remove/{biography}', "Admin\CuratorBiographyController@destroy");


    #SUBSCRIPTIONS 
    Route::get("admin/subscriptions", "Admin\SubscriptionController@index");


    #CONTACT
    Route::get("admin/contact", "Admin\ContactController@index");

    #SETTINGS
    Route::get("admin/settings", "Admin\SettingsController@index");
    Route::post("admin/settings/update", "Admin\SettingsController@update")->name('updateSettings');
    Route::post("admin/settings/updateMainArtworks", "Admin\SettingsController@updateMainArtworks")->name('updateMainArtworks');

    #COVER_IMAGES
    Route::get("admin/cover-images/add", "Admin\CoverImageController@add");
    Route::post("admin/cover-images/insert", "Admin\CoverImageController@insert");
    Route::get("admin/cover-images/{id}", "Admin\CoverImageController@edit");
    Route::put("admin/cover-images/{id}", "Admin\CoverImageController@update");
    Route::get("admin/cover-images/delete/{image_id}", "Admin\CoverImageController@delete");

    #PAGE_CONTENTS
    Route::get("admin/pages/{page_id}", "Admin\PageContentController@edit");
    Route::post("admin/pages/update/{page_id}", "Admin\PageContentController@update");
    Route::post('ckeditor/upload', 'Admin\PageContentController@upload')->name('ckeditor.image-upload');


    #AUTCION
    Route::get('admin/artwork/auction/{artwork_id}', 'Admin\AuctionController@index');
    Route::get('admin/artwork/auction/edit/{artwork_id}', 'Admin\AuctionController@edit_auction');
    Route::post('admin/artwork/auction/update/{artwork_id}', 'Admin\AuctionController@update_auction');
    Route::get('admin/artwork/auction/disable/{artwork_id}', 'Admin\AuctionController@disable_auction');
    Route::post('admin/artwork/make_auction/{artwork_id}', 'Admin\AuctionController@make_auction');

    #BLOG
    Route::get("admin/blog", 'Admin\BlogController@index');
    Route::get("admin/blog/add", 'Admin\BlogController@add');
    Route::post("admin/blog/insert", 'Admin\BlogController@insert');

    Route::get("admin/blog/{post}", 'Admin\BlogController@post');
    Route::post("admin/blog/update/{post}", 'Admin\BlogController@update');

    Route::get("admin/blog/delete/{post}", 'Admin\BlogController@delete');

    #ROLES
    Route::get("admin/roles", "Admin\RoleController@index")->name('admin.roles.index');
    Route::get("admin/roles/{role}", "Admin\RoleController@edit")->name('admin.roles.edit');
    Route::put("admin/roles/{role}", "Admin\RoleController@update")->name('admin.roles.update');

    #CURATORS
    Route::get("admin/curators/artworks/{artwork}/make-choice", "Admin\CuratorsController@makeChoice")->name("admin.curators.makeChoice");
    Route::get("admin/curators/artworks/{artwork}/remove-choice", "Admin\CuratorsController@removeChoice")->name("admin.curators.removeChoice");
    Route::get("admin/curators/information", "Admin\CuratorsController@myInformation")->name("admin.curators.myInformation");
    Route::post("admin/curators/update-information", "Admin\CuratorsController@updateInformation")->name("admin.curators.updateInformation");



    #COLLECTIONS
    Route::get("admin/collections", "Admin\CollectionController@index");
    Route::get("admin/collections/add", "Admin\CollectionController@add");
    Route::post("admin/collections/store", "Admin\CollectionController@store");
    Route::get("admin/collections/edit/{collection}", "Admin\CollectionController@edit");
    Route::put("admin/collections/update/{collection}", "Admin\CollectionController@update");
    Route::get("admin/collections/delete/{collection}", "Admin\CollectionController@delete");
});
