<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'getProducts']);
Route::get('/products/{id}', [ProductController::class, 'getProduct']);
Route::post('/products', [ProductController::class, 'addProduct']);
Route::get('/products/category/{category}', [ProductController::class, 'getByCategory']);
Route::get('/products/filter/topRated', [ProductController::class, 'getTopRated']);
Route::get('/products/filter/bestSellers', [ProductController::class, 'getBestSellers']);
Route::get('/product/search', [ProductController::class, 'searchProducts']);
Route::get('/product/filterBy', [ProductController::class, 'filterProducts']);
Route::get('/products/list/{type}', [ProductController::class, 'listOfProducts']);