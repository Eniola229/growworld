<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use App\Models\Provider;
use App\Services\CurrencyService;
use App\Traits\LogsAdminActivity;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    use LogsAdminActivity;

    public function index()
    {
        $rates     = CurrencyService::getCachedRates();
        $providers = Provider::orderBy('priority')->get(['id', 'name', 'currency', 'is_active']);

        $this->logActivity('viewed', auth('admin')->user()->name . ' viewed exchange rates', 'ExchangeRate', null);

        return view('admin.exchange-rates.index', compact('rates', 'providers'));
    }

    public function refresh(Request $request)
    {
        $request->validate([
            'from' => 'required|alpha|size:3',
            'to'   => 'nullable|alpha|size:3',
        ]);

        $from = strtoupper($request->from);
        $to   = strtoupper($request->to ?? CurrencyService::PLATFORM_CURRENCY);

        try {
            $rate = CurrencyService::forceRefresh($from, $to);

            if ($rate !== null) {
                $this->logActivity('refreshed',
                    auth('admin')->user()->name . " refreshed exchange rate: 1 {$from} = ₦" . number_format($rate, 2) . " NGN",
                    'ExchangeRate', null
                );

                return back()->with('success', "Rate refreshed: 1 {$from} = ₦" . number_format($rate, 2) . " NGN");
            }

            $this->logActivity('refresh_failed',
                auth('admin')->user()->name . " failed to refresh rate: {$from} → {$to}",
                'ExchangeRate', null
            );

            return back()->with('error', "Both APIs failed for {$from} → {$to}. Check your internet connection or try again.");

        } catch (\Exception $e) {
            $this->logActivity('refresh_error',
                auth('admin')->user()->name . " error refreshing rate {$from} → {$to}: " . $e->getMessage(),
                'ExchangeRate', null
            );

            return back()->with('error', $e->getMessage());
        }
    }

    public function refreshAll()
    {
        $currencies = Provider::active()
            ->pluck('currency')
            ->map(fn($c) => strtoupper(trim($c)))
            ->filter(fn($c) => $c && $c !== CurrencyService::PLATFORM_CURRENCY)
            ->unique()
            ->values()
            ->all();

        if (empty($currencies)) {
            $this->logActivity('refresh_all_skipped',
                auth('admin')->user()->name . ' attempted refresh all — no non-NGN providers found',
                'ExchangeRate', null
            );

            return back()->with('info', 'No non-NGN providers found. Nothing to refresh.');
        }

        $results  = [];
        $failures = 0;

        foreach ($currencies as $currency) {
            $rate = CurrencyService::forceRefresh($currency, CurrencyService::PLATFORM_CURRENCY);
            if ($rate !== null) {
                $results[] = "1 {$currency} = ₦" . number_format($rate, 2);
            } else {
                $results[] = "{$currency}: Failed";
                $failures++;
            }
        }

        $message = implode(' | ', $results);
        $total   = count($currencies);
        $success = $total - $failures;

        $this->logActivity('refresh_all',
            auth('admin')->user()->name . " refreshed all exchange rates — {$success}/{$total} succeeded: {$message}",
            'ExchangeRate', null
        );

        return $failures === 0
            ? back()->with('success', "All rates refreshed: {$message}")
            : back()->with('error', "Some rates failed: {$message}");
    }
}