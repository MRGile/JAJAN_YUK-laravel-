<?php

namespace App\Http\Controllers;

use App\Models\FinancialTransaction;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinancialReportController extends Controller
{
    private function filtered(Request $request)
    {
        return FinancialTransaction::query()->with('tenant:id,name')
            ->when($request->filled('tenant_id'), fn ($q) => $q->where('tenant_id', $request->integer('tenant_id')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('transaction_date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('transaction_date', '<=', $request->input('to')))
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($sub) => $sub->where('category', 'like', '%'.$request->input('search').'%')->orWhere('description', 'like', '%'.$request->input('search').'%')));
    }

    public function index(Request $request)
    {
        $request->validate(['tenant_id' => ['nullable', 'integer', 'exists:tenants,id'], 'type' => ['nullable', Rule::in(['income', 'expense'])], 'from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $transactions = $this->filtered($request)->orderByDesc('transaction_date')->orderByDesc('id')->paginate(15)->withQueryString();
        $totals = (clone $this->filtered($request))->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income, COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense")->first();
        return view('admin.laporan.report', ['tenants' => Tenant::orderBy('name')->get(), 'transactions' => $transactions, 'income' => $totals->income, 'expense' => $totals->expense]);
    }

    public function store(Request $request)
    {
        FinancialTransaction::create($this->validated($request));
        return back()->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, FinancialTransaction $transaction)
    {
        $transaction->update($this->validated($request));
        return back()->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(FinancialTransaction $transaction)
    {
        $transaction->delete();
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->orderBy('transaction_date')->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'Tenant', 'Jenis', 'Kategori', 'Keterangan', 'Jumlah']);
            foreach ($rows as $row) fputcsv($out, [$row->transaction_date->format('Y-m-d'), $row->tenant->name, $row->type, $row->category, $row->description, $row->amount]);
            fclose($out);
        }, 'laporan-keuangan.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request): array
    {
        return $request->validate(['tenant_id' => ['required', 'exists:tenants,id'], 'type' => ['required', Rule::in(['income', 'expense'])], 'category' => ['required', 'string', 'max:100'], 'description' => ['nullable', 'string', 'max:255'], 'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'], 'transaction_date' => ['required', 'date']]);
    }
}
