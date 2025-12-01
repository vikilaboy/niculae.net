<?php

namespace App\Console\Commands;

use App\Models\Contract;
use App\Models\Invoice as InvoiceModel;
use App\Notifications\InvoiceNotification;
use App\Services\InvoiceService;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class SubmitAndGo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:submitandgo {--qty=60}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate SubmitAndGo invoice automatically';

    public function handle(): int
    {
        /** @var Contract $contract */
        $contract = Contract::query()->find(15);

        $lastIssuedInvoice = InvoiceService::getLastIssuedInvoiceByContract($contract);

        if (!$lastIssuedInvoice instanceof InvoiceModel) {
            return parent::INVALID;
        }

        $startDate = now()->startOfMonth();
        $endWorkingDate = now()->endOfMonth();
        $productName = __($contract->default_item_text,['startDate' => $startDate->toDateString(), 'endDate' => $endWorkingDate->toDateString()]);

        $request = Request::create('/', 'GET', [
            'contract' => $contract->id,
            'invoice-batch' => $lastIssuedInvoice->batch_id,
            'qty' => $this->option('qty'),
            'lang' => 'ro',
            'issue-date' => $endWorkingDate->toDateString(),
            'due-date' => $endWorkingDate->addDays(15)->toDateString(),
            'product' => $productName,
        ]);

        $url = 'https://crm.niculae.net'.$request->getRequestUri();

        Notification::route('mail', 'victor@niculae.net')->notify(new InvoiceNotification($url, 'SubmitAndGo'));

        return parent::SUCCESS;
    }
}
