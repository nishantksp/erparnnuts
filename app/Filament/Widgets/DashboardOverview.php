<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Payment;
use App\Models\Quote;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class DashboardOverview extends BaseWidget
{
    protected static string $view = 'filament.widgets.dashboard';

    public static function canView(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    protected function getViewData(): array
    {
        $invoiceQuery = Invoice::query()
            ->where('status', '!=', Invoice::DRAFT);

        // counts
        $totalInvoices  = (clone $invoiceQuery)->count();
        $paidInvoices   = (clone $invoiceQuery)->where('status', Invoice::PAID)->count();
        $unpaidInvoices = (clone $invoiceQuery)->where('status', Invoice::UNPAID)->count();
$pendingOrders = Quote::where('status', Quote::PENDING)->count();        // other counts
        $totalClients  = Client::count();
        $totalProducts = Product::count();

        // amounts (REAL columns)
        $totalAmount = (clone $invoiceQuery)->sum('final_amount'); // ✅
        $totalPaid   = Payment::sum('amount');                     // ✅
        $totalDue    = max($totalAmount - $totalPaid, 0);          // ✅ calculated

        return [
            'totalInvoices'  => formatTotalAmount($totalInvoices),
            'totalClients'   => formatTotalAmount($totalClients),
            'totalProducts'  => formatTotalAmount($totalProducts),
            'paidInvoices'   => formatTotalAmount($paidInvoices),
            'unpaidInvoices' => formatTotalAmount($unpaidInvoices),
'pendingOrders' => formatTotalAmount($pendingOrders),

           'totalAmount' => '₹ ' . number_format($totalAmount, 2),
'totalPaid'   => '₹ ' . number_format($totalPaid, 2),
'totalDue'    => '₹ ' . number_format($totalDue, 2),

        ];
    }
}
