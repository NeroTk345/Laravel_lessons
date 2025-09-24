<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Arr;
use App\Models\job;


Route::get('/', function () {
    return view('home');
});


Route::get('/job', function () {
    return view('jobs', 
    ['jobs' => job::all()]);
});


Route::get('/job/{id}', function ($id) {
    $job = Arr::first(job::all(), fn($job) => $job['id'] == $id);
    return view('job', ['job' => $job]);
});


Route::get('/contact', function () {
    return view('contact');
});
