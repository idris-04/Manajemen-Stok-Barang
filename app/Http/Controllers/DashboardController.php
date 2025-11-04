<?php

namespace App\Http\Controllers;

use App\Models\Items;
use App\Models\Stock_Movements;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $items = Items::with('category')
            ->withSum(['movements as in_sum' => fn($q) => $q->where('type', 'IN')], 'qty')
            ->withSum(['movements as out_sum' => fn($q) => $q->where('type', 'OUT')], 'qty')
            ->get();

        $inventory = $items->sum(function ($i) {
            $in = ($i->in_sum ?? 0);
            $out = ($i->out_sum ?? 0);
            $stock = $in - $out;
            $cost = $i->cost;
            return max($stock, 0) * $cost;
        });

        return view('pages.dashboard.index', [
            'data' => Stock_Movements::get(),
            'item' => $items,
            'inToday' => Stock_Movements::where('type', 'IN')->whereDate('created_at', Carbon::today())->sum('qty'),
            'inMonth' => Stock_Movements::where('type', "IN")->whereMonth('created_at', Carbon::now()->month)->sum('qty'),
            'inYear' => Stock_Movements::where('type', 'IN')->whereYear('created_at', Carbon::now()->year)->sum('qty'),
            'outToday' => Stock_Movements::where('type', 'OUT')->whereDate('created_at', Carbon::today())->sum('qty'),
            'outMonth' => Stock_Movements::where('type', "OUT")->whereMonth('created_at', Carbon::now()->month)->sum('qty'),
            'outYear' => Stock_Movements::where('type', 'OUT')->whereYear('created_at', Carbon::now()->year)->sum('qty'),
            'dataTables' => Items::with('category')
                ->withSum(['movements as in_sum' => fn($q) => $q->where('type', 'IN')], 'qty')
                ->withSum(['movements as out_sum' => fn($q) => $q->where('type', 'OUT')], 'qty')
                ->get()
                ->map(fn($i) => [
                    'productName' => $i->name,
                    'cost' => $i->cost,
                    'category' => $i->category->name ?? "-",
                    'totalMasuk' => $i->in_sum ?? 0,
                    'totalKeluar' => $i->out_sum ?? 0,
                    'stok' => ($i->in_sum ?? 0) - ($i->out_sum ?? 0)
                ])
                ->shuffle()->take(5),
            'inventoryValue' => $inventory
        ]);
    }
}
