<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get("/payments/success", "Payments\PaymentController@success");
Route::get("/payments/fail", "Payments\PaymentController@fail");

Route::get('user/verify/{verification_code}', 'UserController@verifyUser');



Route::get('check_payment_avail', 'Payments\PaymentCheckController@__invoke');
Route::get('register_payment', 'Payments\PaymentRegisterController@__invoke');



Route::get('resize', 'DashboardController@resize');


Route::get('user/change-pass/{token}', 'UserController@changePassRedirect');
Route::post('user/change-request', 'UserController@passwordChangeRequest');
Route::post('user/changePass', 'UserController@changePass');
Route::post('user/changepassword', 'UserController@changePassword');


Route::group(['middleware' => ['jwt.verify']], function () {
    Route::get("artists", "ArtistController@artists");
    Route::post("add-artist", "ArtistController@add_artist");
    Route::put("update-artist/{artist_id}", "ArtistController@update_artist");
    Route::delete("delete-artist/{artist_id}", "ArtistController@delete_artist");
});


#ADD BIOGRAPHY
Route::post("artist/add-history", "ArtistController@addHistory");
Route::post("artist/add-cv", "ArtistController@addCv");

Route::get('artists/biography/{artist_id}', 'ArtistBiographyController@biography');
Route::get('artists/my-biography', 'ArtistBiographyController@myBiography');
Route::post('artists/add-biography', 'ArtistBiographyController@addBiography');
Route::post('artists/edit-biography', 'ArtistBiographyController@editBiography');


#COMMENTS 
Route::post("create-comment", "CommentController@createComment");
Route::get("get-comments/{artwork_id}", "CommentController@getComments");


#GALLERIES

// Route::get("galleries", "GalleryController@galleries");
// Route::get("galleries/{gallery_id}", "GalleryController@gallery");
Route::post("make-me-gallery", "UserController@makeMeGallery");



#DASHBOARD
Route::get('dashboard', "DashboardController@index");
Route::get('dashboard/curator-artworks', "DashboardController@curatorArtworks");
Route::get("mybids", "DashboardController@myBids");
Route::get("mybids/{artwork_id}", "DashboardController@myBidsDetails");


Route::post("mydetails", "UserController@mydetails");
Route::post("update-user", "UserController@updateUser");

#PAGE_SETTINGS
Route::get("settings/pages", "SettingsController@pages");
Route::get("settings/cover-images", "SettingsController@cover_images");

#ORGANIZATION ARTWORKS
Route::get("organization/artworks", "OrganizationController@artworks");


#USER
Route::post("updateAngarishi", "UserController@updateAngarishi");

Route::get("artists", "ArtistController@index");

// Route::get("auctions", "AuctionController@index");

#Auction Places
Route::get("auctions", "AuctionPlaceController@auctions");
Route::get("main-auction", "AuctionPlaceController@mainAuction");
Route::get("previous-auctions", "AuctionPlaceController@previousAuctions");
Route::get("auctions/{auction}", "AuctionPlaceController@auction");


#Artworks
Route::get("artworks", "ArtworkController@artworks");
Route::get("artworks-paginated", "ArtworkController@artworksPaginated");

Route::get("artists/artworks/{artist_id}", "ArtistController@artworks");
Route::get("artists/artworks-paginated/{artist_id}", "ArtistController@artworks_paginated");
Route::get("pride-artworks", "ArtworkController@prideArtworks");

#ArtworksByCategory
Route::get("categories/{category_id}/artworks", "CategoryController@getArtworksByCategory");

Route::get("artworks/my-artworks", "ArtworkController@userArtworks");

#CURATOR ARTWORKS
Route::get("curators", "CuratorsController@curators");
Route::get("curators/{curator_id}/artworks", "CuratorsController@curatorArtworks");


Route::get("artworks/{category}", "ArtworkController@artwork");
Route::get("artworks/{artwork_id}", "ArtworkController@artwork");
Route::post("add-artwork", "ArtworkController@add_artwork");

Route::post("update-artwork/{artwork_id}", "ArtworkController@update_artwork");


Route::delete("delete-artwork/{artwork_id}", "ArtworkController@delete_artwork");

Route::get("artworks/priceFilter", "ArtworkController@priceFilter");
Route::get("artworks/typeFilter", "ArtworkController@typeFilter");
Route::get("artworks/formatFilter", "ArtworkController@formatFilter");
Route::get("artworks/yearFilter", "ArtworkController@yearFilter");

Route::get("artworks/search/{keyword}", "ArtworkController@search");

Route::post("artworks/request-price/{artwork_id}", "ArtworkController@requestPrice");

#Bid
Route::post("bid/{artwork_id}", "BidController@bid");


#FAVORITES
Route::get("favorites", "FavoriteController@index");
Route::get("favorites/list", "FavoriteController@favoriteIds");
Route::post("favorites/add/{artwork_id}", "FavoriteController@insert");
Route::post("favorites/delete/{artwork_id}", "FavoriteController@delete");


#BID HISTORY
Route::get("artworks/bid-history/{artwork_id}", "BiddingHistoryController@artwork_bids");

#PROFILE
Route::get("my-artists", "ProfileController@myArtists");
Route::get("bid/history", "ProfileController@biddingHistory");
Route::get("user-details", "ProfileController@userDetails");
Route::get("myorders", "ProfileController@myOrders");
Route::get("allorders", "ProfileController@allOrders");


#ORDERS
Route::post("create-order", "OrderController@createOrder");
Route::get("orders", "OrderController@orders");
Route::get("order-items/{order_id}", "OrderController@orderItems");

#ARTWORK WITH ARTISTS
Route::get("artworkWithArtists/{artwork_id}", "ArtworkController@artworkWithArtists");

#PRESS
Route::get("press", "PressController@index");

#BLOG
Route::get("blog", "BlogController@index");
Route::get("blog/{post}", "BlogController@details");

#BAG
Route::group(['middleware' => ['jwt.verify']], function () {

    Route::get("bag", "BagController@index");
    Route::post("bag/add/{item_id}", "BagController@insert");
    Route::post("bag/delete/{item_id}", "BagController@delete");
});
#Subscription
Route::post("subscribe", "SubscriptionController@add");

#CONTACT
Route::post("contact", "ContactController@send");


#AUCTION
Route::post("request-auction/{artwork_id}", "AuctionRequestController@requestAuction");
Route::post("cancel-auction/{artwork_id}", "AuctionRequestController@cancelAuction");
Route::get("myrequests", "AuctionRequestController@index");

#ADDRESSES
Route::get("myaddresses", "AddressController@myAddresses");

Route::post("address/add", "AddressController@add");
Route::post("address/delete/{address_id}", "AddressController@delete");
Route::post("address/edit/{address_id}", "AddressController@edit");
Route::post("address/makeDefault/{address_id}", "AddressController@makeDefault");

#COLLECTIONS
Route::get("/collections", "CollectionController@collections");
Route::get("/collections/artworks", "CollectionController@artworkWithCollection");
Route::get("/collections/{collection}", "CollectionController@collection");


#Galleries
Route::get("/galleries", "GalleryController@galleries");
Route::get("/galleries/{gallery}", "GalleryController@gallery");


#SEARCH
Route::get("search", "SearchController@search");
Route::get("get-lowest-year", "ArtworkController@getLowestYear");


Route::post('user/register', 'UserController@register');
Route::post('user/login', 'UserController@authenticate');

// Socials
Route::post("/socials/google", "SocialController@registerToken");


// Packages
Route::get("packages", "PackageController@index");

Route::post("packages/orders/create/{package}", "PackageController@createTransaction");
Route::get("packages/payorder/{transaction}", "PackageController@createPayment");
