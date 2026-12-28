<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('user/register', 'AuthController@register');
Route::post('user/login', 'AuthController@login');

Route::post("user/checkMobile", "AuthController@checkMobile");
Route::post("user/checkCode", "AuthController@checkCode");

Route::post("user/updateDetails", "AuthController@updateDetails");
Route::post("user/checkUsername", "AuthController@checkUsername");

Route::post("user/updatePassword", "AuthController@updatePassword");
Route::post("user/checkPassword", "AuthController@checkPassword");

Route::get("user/details", "UserController@userInfo");
Route::post("user/changeGasrialeba", "UserController@changeGasrialeba");
Route::post("user/changeTextSize", "UserController@changeTextSize");

Route::post("user/saveItem", "SaveController@saveItem");
Route::post("user/unsaveItem", "SaveController@unsaveItem");


Route::get("lexikoni", "LexikoniController@index");

#ESE
Route::post("eseebi/add", "EseebiController@insert");
Route::get("eseebi/{id}", "EseebiController@getEse");

#getIpInfo
Route::get("/getIpInfo", "AuthController@getIpInfo");

#SEND TWILIO SMS
Route::post("/sendTwilio", "AuthController@sendTwilio");
Route::post("/sendTwilioTest", "AuthController@sendTwilioTest");

#CONTENT

Route::get("getTexti", "ContentController@getTextebi");
Route::get("getEseebi", "ContentController@getEseebi");
Route::get("getTavebi", "ContentController@getTavebi");

Route::get("getLiteratura/{nawarmoebis_id}", "ContentController@getLiteraturaByNaw");

Route::get("getAporizmebi/tavi", "ContentController@getAporizmebiTavi");
Route::get("getAporizmebi/tema", "ContentController@getAporizmebiTema");
Route::get("getAporizmebi/all", "ContentController@getAporizmebiAll");

Route::get("getAporizmebi/anbani", "ContentController@getAporizmebiAnbani");
Route::get("getLexikoni", "ContentController@getLexikoni");
Route::get("getShinaarsi/{category_id}", "ContentController@getShinaarsi");

#CATEGORIES
Route::get("getNawarmoebi", "CategoryController@index");

#LITERATURIS NAWARMOEBEBI
Route::get("getLiteratura", "LiteraturaController@getLiteraturaNawarmoebi");
Route::get("getLiteratura/nawarmoebi/{nawarmoebi_id}", "LiteraturaController@getNawarmoebiData");
Route::get("getNawarmoebiTavebi/{nawarmoebis_id}", "LiteraturaController@getTavebi");


#SAVED ITEMS
Route::get("user/getSavedItems", "SaveController@getItems");

#SEARCH
Route::get("search", "SearchController@search");

#SUPPORT 
Route::post("support", "SupportController@support");


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
