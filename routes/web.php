<?php

use Illuminate\Support\Facades\Route;
use App\Services\Bnr;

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

Route::get('/', function () {
    $curs=new Bnr("http://www.bnro.ro/nbrfxrates.xml");
     
    print $curs->date;
     
    print "<hr>";
    print "USD: ".$curs->getExchangeRate("USD");
    print "<hr>";
    print "EUR: ".$curs->getExchangeRate("EUR");
    print "<hr>";
});
