<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\SystemSetting; // Assuming this model exists
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminFinanceController extends Controller
{
    public function index(Request $request)
    {
        // DASHBOARD VIEW
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // 1. Stats based on date range
        $stats = $this->getStats($startDate, $endDate);

        // 2. Chart Data (Daily/Monthly based on range)
        $chartData = $this->getChartData($startDate, $endDate);

        // 3. Transactions List
        $transactions = Transaction::with(['payer', 'recipient'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        // 4. Custom Settings (Cost & Fee)
        $settings = SystemSetting::where('group', 'finance')->get();

        // 5. Recent Transactions (for the widget)
        $recent_transactions = Transaction::latest()->take(5)->get();

        $menuItems = $this->getFinanceMenu();
        $activeSection = 'dashboard';
        return view('admin.finance.index', compact('stats', 'chartData', 'transactions', 'settings', 'startDate', 'endDate', 'recent_transactions', 'menuItems', 'activeSection'));
    }

    public function report(Request $request)
    {
        // DETAILED REPORT VIEW (Unified with Index)
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Identify current section based on route name
        $routeName = $request->route()->getName(); // e.g., admin.finance.revenue
        $activeSection = str_replace('admin.finance.', '', $routeName);
        
        // Handle case where route might be just 'admin.finance.index' (dashboard)
        if ($routeName === 'admin.finance.index') {
            $activeSection = 'dashboard';
        }

        // 1. Stats based on date range
        $stats = $this->getStats($startDate, $endDate);

        // 2. Chart Data & Transactions (Filtered by Section)
        $chartData = $this->getChartData($startDate, $endDate, $activeSection);
        
        $transactionsQuery = Transaction::with(['payer', 'recipient'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Filter transactions based on section
        switch ($activeSection) {
            case 'revenue':
                $transactionsQuery->where('type', 'income');
                break;
            case 'cost':
                $transactionsQuery->where('type', 'expense');
                break;
            case 'profit':
                // Profit usually implies all income and expense to calculate difference, 
                // but for a transaction list, maybe show both? Or just income?
                // Let's show all for profit context to see the net flow.
                break;
            case 'tax':
                // Assuming tax is a separate transaction type or just show all but highlight tax?
                // Or maybe filter where tax > 0?
                // If tax is a column in transaction, we might want to show all transactions that have tax.
                $transactionsQuery->where('tax', '>', 0);
                break;
            case 'payout':
                $transactionsQuery->where('type', 'payout'); // Assuming 'payout' type exists
                break;
            case 'transactions':
                // Show all
                break;
        }

        $transactions = $transactionsQuery->latest()->get();

        // 4. Custom Settings (Cost & Fee)
        $settings = SystemSetting::where('group', 'finance')->get();

        $menuItems = $this->getFinanceMenu();
        return view('admin.finance.index', compact('stats', 'chartData', 'transactions', 'settings', 'startDate', 'endDate', 'activeSection', 'menuItems'));
    }

    private function getStats($startDate, $endDate)
    {
        $query = Transaction::whereBetween('created_at', [$startDate, $endDate]);

        $revenue = (clone $query)->where('type', 'income')->sum('amount');
        $cost = (clone $query)->where('type', 'expense')->sum('amount');
        
        // Tax (sum of tax column)
        $tax = (clone $query)->sum('tax');

        // Profit (Revenue - Cost)
        $profit = $revenue - $cost;

        // System Payment (e.g., Payouts to partners)
        // Assuming type 'payout' or similar
        $systemPayment = (clone $query)->where('type', 'payout')->sum('amount');

        return [
            'revenue' => $revenue,
            'profit' => $profit,
            'cost' => $cost,
            'tax' => $tax,
            'system_payment' => $systemPayment,
        ];
    }

    private function getChartData($startDate, $endDate, $activeSection = 'dashboard')
    {
        // Determine grouping (Daily if range <= 31 days, Monthly otherwise)
        $diffInDays = $startDate->diffInDays($endDate);
        $groupBy = $diffInDays <= 31 ? 'date' : 'month';
        $format = $groupBy === 'date' ? '%Y-%m-%d' : '%Y-%m';
        $displayFormat = $groupBy === 'date' ? 'd M' : 'M Y';

        $data = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '$format') as period"),
                DB::raw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense"),
                DB::raw("SUM(tax) as tax")
            )
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '$format')"))
            ->orderBy('period')
            ->get()
            ->keyBy('period');

        $labels = [];
        $incomeData = [];
        $expenseData = [];
        $profitData = [];
        $taxData = [];

        // Generate all periods in range to ensure continuous line
        $period = $startDate->copy();
        while ($period <= $endDate) {
            $key = $period->format($format);
            $labels[] = $period->format($displayFormat);
            
            $dayData = $data[$key] ?? null;
            $inc = $dayData ? $dayData->income : 0;
            $exp = $dayData ? $dayData->expense : 0;
            $tx = $dayData ? $dayData->tax : 0;

            $incomeData[] = $inc;
            $expenseData[] = $exp;
            $profitData[] = $inc - $exp;
            $taxData[] = $tx;

            if ($groupBy === 'date') {
                $period->addDay();
            } else {
                $period->addMonth();
            }
        }

        // Filter datasets based on activeSection
        $datasets = [];

        // Common styles
        $styleIncome = [
            'label' => 'Revenue',
            'borderColor' => '#2ecc71',
            'backgroundColor' => 'rgba(46, 204, 113, 0.1)',
            'fill' => true
        ];
        $styleExpense = [
            'label' => 'Cost',
            'borderColor' => '#e74c3c',
            'backgroundColor' => 'rgba(231, 76, 60, 0.1)',
            'fill' => true
        ];
        $styleProfit = [
            'label' => 'Profit',
            'borderColor' => '#3498db',
            'borderDash' => [5, 5],
            'fill' => false
        ];
        $styleTax = [
            'label' => 'Tax',
            'borderColor' => '#f1c40f',
            'backgroundColor' => 'rgba(241, 196, 15, 0.1)',
            'fill' => true
        ];

        switch ($activeSection) {
            case 'revenue':
                $datasets[] = array_merge($styleIncome, ['data' => $incomeData]);
                break;
            case 'cost':
                $datasets[] = array_merge($styleExpense, ['data' => $expenseData]);
                break;
            case 'profit':
                $datasets[] = array_merge($styleIncome, ['data' => $incomeData]);
                $datasets[] = array_merge($styleExpense, ['data' => $expenseData]);
                $datasets[] = array_merge($styleProfit, ['data' => $profitData]);
                break;
            case 'tax':
                $datasets[] = array_merge($styleTax, ['data' => $taxData]);
                break;
            default: // dashboard or transactions or others
                $datasets[] = array_merge($styleIncome, ['data' => $incomeData]);
                $datasets[] = array_merge($styleExpense, ['data' => $expenseData]);
                $datasets[] = array_merge($styleProfit, ['data' => $profitData]);
                break;
        }

        return [
            'labels' => $labels,
            'datasets' => $datasets
            // 'income' => $incomeData, // Keep legacy for fallback if needed, or just rely on datasets
            // 'expense' => $expenseData,
            // 'profit' => $profitData
        ];
    }
    
    // Methods for saving custom settings
    public function updateSettings(Request $request)
    {
        // Implementation for updating cost/fee settings
        // Expects key-value pairs
        $data = $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($data['settings'] as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'finance']
            );
        }

        return back()->with('success', 'Pengaturan keuangan diperbarui.');
    }

    private function getFinanceMenu()
    {
        $setting = SystemSetting::where('group', 'finance')->where('key', 'finance_menu')->first();
        if (!$setting || !$setting->value) {
            $default = [
                ['key' => 'revenue', 'title' => 'Revenue', 'route' => 'admin.finance.revenue', 'icon' => 'fas fa-hand-holding-usd'],
                ['key' => 'profit', 'title' => 'Profit', 'route' => 'admin.finance.profit', 'icon' => 'fas fa-percentage'],
                ['key' => 'transactions', 'title' => 'Transaksi Divisi', 'route' => 'admin.finance.transactions', 'icon' => 'fas fa-list-alt'],
                ['key' => 'cost', 'title' => 'Cost / Pengeluaran', 'route' => 'admin.finance.cost', 'icon' => 'fas fa-file-invoice-dollar'],
                ['key' => 'tax', 'title' => 'Tax / Pajak', 'route' => 'admin.finance.tax', 'icon' => 'fas fa-file-contract'],
                ['key' => 'payout', 'title' => 'Sistem Payout', 'route' => 'admin.finance.payout', 'icon' => 'fas fa-university'],
                ['key' => 'custom-cost', 'title' => 'Custom Cost Setting', 'route' => 'admin.finance.custom-cost', 'icon' => 'fas fa-cog'],
                ['key' => 'custom-fee', 'title' => 'Custom Fee Divisi', 'route' => 'admin.finance.custom-fee', 'icon' => 'fas fa-sliders-h'],
            ];
            SystemSetting::updateOrCreate(
                ['group' => 'finance', 'key' => 'finance_menu'],
                ['value' => json_encode($default)]
            );
            return $default;
        }
        $items = json_decode($setting->value, true);
        return is_array($items) ? $items : [];
    }

    public function addMenuItem(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
            'title' => 'required|string',
            'route' => 'required|string',
            'icon' => 'nullable|string',
        ]);
        $items = $this->getFinanceMenu();
        foreach ($items as $it) {
            if ($it['key'] === $data['key']) {
                return back()->with('error', 'Key sudah digunakan.');
            }
        }
        $items[] = [
            'key' => $data['key'],
            'title' => $data['title'],
            'route' => $data['route'],
            'icon' => $data['icon'] ?: 'fas fa-circle',
        ];
        SystemSetting::updateOrCreate(
            ['group' => 'finance', 'key' => 'finance_menu'],
            ['value' => json_encode($items)]
        );
        return back()->with('success', 'Menu ditambahkan.');
    }

    public function updateMenuItem(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
            'title' => 'required|string',
            'route' => 'required|string',
            'icon' => 'nullable|string',
        ]);
        $items = $this->getFinanceMenu();
        $updated = false;
        foreach ($items as &$it) {
            if ($it['key'] === $data['key']) {
                $it['title'] = $data['title'];
                $it['route'] = $data['route'];
                $it['icon'] = $data['icon'] ?: ($it['icon'] ?? 'fas fa-circle');
                $updated = true;
                break;
            }
        }
        if (!$updated) {
            return back()->with('error', 'Menu tidak ditemukan.');
        }
        SystemSetting::updateOrCreate(
            ['group' => 'finance', 'key' => 'finance_menu'],
            ['value' => json_encode($items)]
        );
        return back()->with('success', 'Menu diperbarui.');
    }

    public function deleteMenuItem(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
        ]);
        $items = $this->getFinanceMenu();
        $items = array_values(array_filter($items, function ($it) use ($data) {
            return $it['key'] !== $data['key'];
        }));
        SystemSetting::updateOrCreate(
            ['group' => 'finance', 'key' => 'finance_menu'],
            ['value' => json_encode($items)]
        );
        return back()->with('success', 'Menu dihapus.');
    }
}
