<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\News;
use App\Models\Story;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class MdAdminController extends Controller
{
    public function dashboard()
    {
        $today = now()->startOfDay();

        $todayLeadsCount = Order::where('created_at', '>=', $today)->count();
        $newLeadsCount = Order::where('status', Order::STATUS_NEW)->count();
        $calledLeadsCount = Order::where('status', Order::STATUS_CALLED)->count();
        $approvedLeadsCount = Order::where('status', Order::STATUS_APPROVED)->count();
        $rejectedLeadsCount = Order::where('status', Order::STATUS_REJECTED)->count();

        $totalLeadsCount = Order::count();

        $conversionRate = $totalLeadsCount > 0
            ? round(($approvedLeadsCount / $totalLeadsCount) * 100, 1)
            : 0;

        $topProducts = Order::select(
                DB::raw('COALESCE(product_title, "Unknown Product") as product_title'),
                DB::raw('COUNT(*) as leads_count'),
                DB::raw('SUM(CASE WHEN type = "order" THEN 1 ELSE 0 END) as orders_count'),
                DB::raw('SUM(CASE WHEN type = "installment" THEN 1 ELSE 0 END) as installments_count')
            )
            ->groupBy('product_title')
            ->orderByDesc('leads_count')
            ->take(10)
            ->get();

        $latestLeads = Order::latest('id')->take(8)->get();

        return view('mdadmin.dashboard', [
            'productsCount' => Product::count(),
            'newsCount' => News::count(),
            'storiesCount' => Story::count(),
            'reviewsCount' => Review::count(),

            'todayLeadsCount' => $todayLeadsCount,
            'newLeadsCount' => $newLeadsCount,
            'calledLeadsCount' => $calledLeadsCount,
            'approvedLeadsCount' => $approvedLeadsCount,
            'rejectedLeadsCount' => $rejectedLeadsCount,
            'totalLeadsCount' => $totalLeadsCount,
            'conversionRate' => $conversionRate,

            'topProducts' => $topProducts,
            'latestLeads' => $latestLeads,
        ]);
    }
}
