<?php

namespace App\Http\Controllers\Blade;

use App\Http\Controllers\Controller;
use App\Imports\PromotionsImport;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $query = Promotion::query();

        $search = $request->input('product_name');

        if (!empty($search)) {
            $slug = Str::slug($search, '-');
            $query->where(function ($q) use ($search, $slug) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$slug}%");
            });
        }

        $promotions = $query->orderByDesc('id')->paginate(15);

        return view('pages.promotion.index', compact('promotions', 'search'));
    }

    public function create()
    {
        return view('pages.promotion.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'nullable|string',
            'start_date' => 'required|string',
            'end_date' => 'required|string',
            'product_name' => 'required|string',
            'installment_months' => 'nullable|string',
            'price' => 'required|numeric',
            'monthly_payment' => 'nullable|numeric',
            'cash_discount' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        Promotion::create($validated);
        return redirect()->route('promotions.index')->with('success', 'Акция добавлена!');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return redirect()->route('promotions.index')->with('success', 'Акция удалена!');
    }

    public function importForm()
    {
        return view('pages.promotion.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new PromotionsImport, $request->file('file'));

        return redirect()->route('promotions.index')->with('success', 'Данные успешно импортированы!');
    }

    public function downloadTemplate()
    {
        return response()->download(public_path('promotions_template.xlsx'));
    }
}
