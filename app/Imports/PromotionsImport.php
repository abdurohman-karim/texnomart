<?php

namespace App\Imports;

use App\Models\Promotion;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PromotionsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['product_name'])) return null;

        return new Promotion([
            'code' => $row['code'] ?? null,
            'start_date' => $row['start_date'] ?? null,
            'end_date' => $row['end_date'] ?? null,
            'product_name' => $row['product_name'],
            'slug' => Str::slug($row['product_name']),
            'installment_months' => $row['installment_months'] ?? null,
            'price' => $row['price'] ?? 0,
            'monthly_payment' => $row['monthly_payment'] ?? 0,
            'cash_discount' => $row['cash_discount'] ?? null,
            'note' => $row['note'] ?? null,
        ]);
    }
}
