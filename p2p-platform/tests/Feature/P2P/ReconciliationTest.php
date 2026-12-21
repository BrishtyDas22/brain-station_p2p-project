<?php

namespace Tests\Feature\P2P;

use App\Models\User;
use App\Services\LedgerPostingService;
use App\Services\WalletProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class ReconciliationTest extends TestCase
{
    use RefreshDatabase;

    public function test_system_accounts_without_a_wallet_are_not_violations()
    {
        $admin = User::factory()->admin()->create();
        app(WalletProvisioningService::class)->provisionForEligibleUser($admin);

        $ledger = app(LedgerPostingService::class);
        $ledger->sandboxFundingAccount();
        $ledger->escrowAccount();
        $ledger->sandboxPayoutAccount();

        $this->actingAs($admin)
            ->get(route('admin.reconciliation'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('summary.status', 'PASSED')
                ->where('mapping.accountsWithoutWallet', 0));
    }
}
