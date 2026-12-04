<?php

namespace App\Console\Commands;

use App\Http\Controllers\SecurityAuditController;
use App\Support\PanelSecurity;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Last resort when an administrator cannot receive the emailed sign-in code:
 * prints a one-time help code (valid 30 minutes) for that account.
 */
class PanelHelpCode extends Command
{
    protected $signature = 'panel:help-code {guard : admin, center or staff} {email : login email of the account}';

    protected $description = 'Make a one-time sign-in help code for a panel account whose emailed code does not arrive';

    public function handle(): int
    {
        $guard = (string) $this->argument('guard');
        if (!isset(SecurityAuditController::ACCOUNTS[$guard])) {
            $this->error('Guard must be admin, center or staff.');
            return self::FAILURE;
        }
        [$table, $col] = SecurityAuditController::ACCOUNTS[$guard];
        $user = DB::table($table)->where($col, trim((string) $this->argument('email')))->first();
        if (!$user) {
            $this->error('No account with that email.');
            return self::FAILURE;
        }
        $code = PanelSecurity::makeHelpCode($guard, $user->id);
        PanelSecurity::audit($guard, $user->id, (string) $this->argument('email'), 'system.security.help_code_made', ['by' => 'server']);
        $this->info("Help code (valid once, " . PanelSecurity::helpMinutes() . " minutes): $code");

        return self::SUCCESS;
    }
}
