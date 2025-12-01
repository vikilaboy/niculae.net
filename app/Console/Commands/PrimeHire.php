<?php

namespace App\Console\Commands;

use App\Models\Contract;
use App\Models\Invoice as InvoiceModel;
use App\Notifications\InvoiceNotification;
use App\Services\InvoiceService;
use Carbon\CarbonPeriod;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class PrimeHire extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:prime-hire {--qty=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate PrimeHire invoice automatically';

    public function handle(): int
    {
        /** @var Contract $contract */
        $contract = Contract::query()->find(16);

        $lastIssuedInvoice = InvoiceService::getLastIssuedInvoiceByContract($contract);

        if ( ! $lastIssuedInvoice instanceof InvoiceModel) {
            // this is the first invoice
            $lastIssuedInvoice = InvoiceService::getLastIssuedInvoiceBySupplier($contract->supplier);
        }

        if ( ! $lastIssuedInvoice instanceof InvoiceModel) {
            return parent::INVALID;
        }

        $startDate = now()->subMonth()->startOfMonth();
        $endWorkingDate = now()->subMonth()->endOfMonth();
        $productName = __($contract->default_item_text,
            [
                'startDate' => $startDate->toDateString(),
                'endDate' => $endWorkingDate->toDateString(),
            ]
        );

        $workingDays = CarbonPeriod::create($startDate, $endWorkingDate)
            ->filter(fn (Carbon $date) => ! $date->isWeekend())
            ->count();

        $qty = $this->option('qty') ?? $workingDays * 8;

        $request = Request::create('/', 'GET', [
            'contract' => $contract->id,
            'invoice-batch' => $lastIssuedInvoice->batch_id,
            'qty' => $qty,
            'lang' => 'ro',
            'issue-date' => $endWorkingDate->toDateString(),
            'due-date' => $endWorkingDate->addDays(15)->toDateString(),
            'product' => $productName,
        ]);

        $url = 'https://crm.niculae.net'.$request->getRequestUri();

        Notification::route('mail', 'victor@niculae.net')->notify(new InvoiceNotification($url,
            $contract->customer->name));

        return parent::SUCCESS;
    }
}
