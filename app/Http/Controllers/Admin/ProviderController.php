<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use App\Services\ProviderService;
use App\Traits\LogsAdminActivity;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    use LogsAdminActivity;

    protected ProviderService $providerService;

    public function __construct(ProviderService $providerService)
    {
        $this->providerService = $providerService;
    }

    public function index()
    {
        $providers = Provider::orderBy('priority')->orderBy('name')->get();

        foreach ($providers as $provider) {
            if ($provider->is_active && $provider->isBalanceStale()) {
                try {
                    $this->providerService->refreshBalance($provider);
                    $provider->refresh();
                } catch (\Exception $e) {}
            }
        }

        $this->logActivity('viewed', auth('admin')->user()->name . ' viewed providers list', 'Provider', null);

        return view('admin.providers.index', compact('providers'));
    }

    public function create()
    {
        return view('admin.providers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'api_url'   => 'required|url|max:255',
            'api_key'   => 'required|string|max:255',
            'priority'  => 'required|integer|min:1|max:100',
            'is_active' => 'boolean',
            'notes'     => 'nullable|string|max:500',
        ]);

        $provider = Provider::create([
            'name'      => $request->name,
            'api_url'   => $request->api_url,
            'api_key'   => $request->api_key,
            'priority'  => $request->priority,
            'is_active' => $request->boolean('is_active', true),
            'notes'     => $request->notes,
        ]);

        try {
            $this->providerService->refreshBalance($provider);
        } catch (\Exception $e) {}

        $this->logActivity('created',
            auth('admin')->user()->name . ' added provider [' . $provider->name . ']',
            'Provider', $provider->id
        );

        return redirect()->route('admin.providers.index')
            ->with('success', "Provider [{$provider->name}] added successfully.");
    }

    public function edit(Provider $provider)
    {
        return view('admin.providers.edit', compact('provider'));
    }

    public function update(Request $request, Provider $provider)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'api_url'   => 'required|url|max:255',
            'api_key'   => 'required|string|max:255',
            'priority'  => 'required|integer|min:1|max:100',
            'is_active' => 'boolean',
            'notes'     => 'nullable|string|max:500',
        ]);

        $old = $provider->only(['name', 'api_url', 'priority', 'is_active', 'notes']);

        $provider->update([
            'name'      => $request->name,
            'api_url'   => $request->api_url,
            'api_key'   => $request->api_key,
            'priority'  => $request->priority,
            'is_active' => $request->boolean('is_active'),
            'notes'     => $request->notes,
        ]);

        $this->logUpdated('Provider', $provider->id,
            auth('admin')->user()->name . ' updated provider [' . $provider->name . ']',
            [
                'name'      => ['old' => $old['name'],      'new' => $provider->name],
                'api_url'   => ['old' => $old['api_url'],   'new' => $provider->api_url],
                'priority'  => ['old' => $old['priority'],  'new' => $provider->priority],
                'is_active' => ['old' => $old['is_active'], 'new' => $provider->is_active],
            ]
        );

        return redirect()->route('admin.providers.index')
            ->with('success', "Provider [{$provider->name}] updated.");
    }

    public function destroy(Provider $provider)
    {
        $name = $provider->name;

        $this->logDeleted('Provider', $provider->id,
            auth('admin')->user()->name . ' deleted provider [' . $name . ']'
        );

        $provider->delete();

        return redirect()->route('admin.providers.index')
            ->with('success', "Provider [{$name}] deleted.");
    }

    public function toggle(Provider $provider)
    {
        $old = $provider->is_active;
        $provider->update(['is_active' => !$provider->is_active]);
        $state = $provider->is_active ? 'enabled' : 'disabled';

        $this->logUpdated('Provider', $provider->id,
            auth('admin')->user()->name . ' ' . $state . ' provider [' . $provider->name . ']',
            ['is_active' => ['old' => $old, 'new' => $provider->is_active]]
        );

        return redirect()->route('admin.providers.index')
            ->with('success', "Provider [{$provider->name}] {$state}.");
    }

    public function refreshBalance(Provider $provider)
    {
        try {
            $balance = $this->providerService->refreshBalance($provider);

            if ($balance !== null) {
                $this->logActivity('balance_refreshed',
                    auth('admin')->user()->name . ' refreshed balance for [' . $provider->name . '] — ₦' . number_format($balance, 2),
                    'Provider', $provider->id
                );

                return redirect()->route('admin.providers.index')
                    ->with('success', "[{$provider->name}] balance refreshed: ₦" . number_format($balance, 2));
            }

            return redirect()->route('admin.providers.index')
                ->with('error', "Could not fetch balance for [{$provider->name}]. Check the API URL and key.");

        } catch (\Exception $e) {
            return redirect()->route('admin.providers.index')
                ->with('error', "Error refreshing [{$provider->name}]: " . $e->getMessage());
        }
    }

    public function refreshAllBalances()
    {
        $results = $this->providerService->refreshAllBalances();
        $count   = count(array_filter($results, fn($b) => $b !== null));

        $this->logActivity('all_balances_refreshed',
            auth('admin')->user()->name . " refreshed all provider balances — {$count}/" . count($results) . ' succeeded',
            'Provider', null
        );

        return redirect()->route('admin.providers.index')
            ->with('success', "Balances refreshed for {$count}/" . count($results) . " provider(s).");
    }
}