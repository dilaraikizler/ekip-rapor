<?php
use App\Http\Workbench;
use Illuminate\Support\Facades\Route;
Route::prefix('islemler')->group(function(){
    Route::post('proje/{project}/rapor',[Workbench::class,'run']);
    Route::post('proje/{project}/{action}',[Workbench::class,'update']);
    Route::post('rapor/{id}/{action}',[Workbench::class,'report'])->whereNumber('id');
    Route::get('durum/{id}',[Workbench::class,'status'])->whereNumber('id');
});
