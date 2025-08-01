<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});









Route::get('/home', function () {
    return view('home');
});


Route::get('/team', function () {
    return view('team');
});

Route::get('/hakathon', function () {
    return view('hakathon');
});

Route::get('/contact', function () {
    return view('contact');
});


Route::get('/dashborad', function () {
    return view('dashborad');
});


Route::get('/mangeteam', function () {
    return view('mangeteam');
});



Route::get('/mangehakahon', function () {
    return view('mangehakahon');
});



Route::get('/indexdashborad', function () {
    return view('indexdashborad');
});



Route::get('/login', function () {
    return view('login');
});






