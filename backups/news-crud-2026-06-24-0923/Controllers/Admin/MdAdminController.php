<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\News;
use App\Models\Story;
use App\Models\Review;

class MdAdminController extends Controller
{
    public function dashboard()
    {
        return view('mdadmin.dashboard', [
            'productsCount' => Product::count(),
            'newsCount' => News::count(),
            'storiesCount' => Story::count(),
            'reviewsCount' => Review::count(),
        ]);
    }
}
