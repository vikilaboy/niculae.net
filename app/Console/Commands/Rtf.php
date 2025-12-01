<?php

namespace App\Console\Commands;

use App\Models\Contract;
use App\Notifications\InvoiceNotification;
use App\Services\InvoiceService;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use App\Models\Invoice as InvoiceModel;
use Illuminate\Support\Facades\Notification;

class Rtf extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:rtf {--qty=80}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate invoice for RealtimeFeedback automatically';

    public function handle(): int
    {
        /** @var Contract $contract */
        $contract = Contract::query()->find(5);

        $lastIssuedInvoice = InvoiceService::getLastIssuedInvoiceByContract($contract);

        if ( ! $lastIssuedInvoice instanceof InvoiceModel) {
            // this is the first invoice
            return parent::INVALID;
        }

        $lastIssueDate = $lastIssuedInvoice->issue_date;

        if ($lastIssueDate->diffInDays() < 14) {
            return parent::INVALID;
        }

        $endWorkingDate = $lastIssueDate->copy()->addDays(13);
        $newIssueDate = $lastIssueDate->copy()->addWeeks(2);
        $productName = __($contract->default_item_text,
            ['startDate' => $lastIssueDate->toDateString(), 'endDate' => $endWorkingDate->toDateString()]);

        $request = Request::create('/', 'GET', [
            'contract' => $contract->id,
            'invoice-batch' => $lastIssuedInvoice->batch_id,
            'qty' => $this->option('qty'),
            'lang' => 'en',
            'issue-date' => $newIssueDate->toDateString(),
            'product' => $productName,
        ]);

        $url = 'https://crm.niculae.net'.$request->getRequestUri();

        Notification::route('mail', 'victor@niculae.net')->notify(new InvoiceNotification($url, 'RealtimeFeedback'));

        return parent::SUCCESS;
    }
}
