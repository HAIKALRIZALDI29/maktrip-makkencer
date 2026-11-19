<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $latestItems = Item::latest()->take(4)->get();

        return view('front.home', compact('latestItems'));
    }
}
