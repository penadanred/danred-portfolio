<?php

use Illuminate\Support\Facades\Route;

Route::get(uri:'/red' , action: function (): string {
    return view('red');
    
});
