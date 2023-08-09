<x-invoice.layout>
    <x-slot:tile>
        {{ $batch }}{{ $id }} {{ $customer->name }}
    </x-slot:tile>
    @if($status == \App\Models\Invoice::STATUS_CANCELED)
        <p class="canceled">{{ __('Anulată', [], $defaultLanguage) }}</p>
    @endif
    <div class="content">
        <table class="table table-xs">
            <tr>
                <td>
                    <p class="company-title">{{ $supplier->market_name }}</p>
                </td>
                <td>
                    <div class="text-end">
                        <p class="text-uppercase text-semibold fs-4">{{ __('Invoice') }} #{{ $batch }}{{ $id }}</p>
                        <ul class="list-condensed list-unstyled fs-5">
                            <li>{{ __('Issue date') }}: <span class="text-semibold">{{ $issueDate }}</span></li>
                            <li>{{ __('Due date') }}: <span class="text-semibold">{{ $dueDate }}</span></li>
                        </ul>
                    </div>
                </td>
            </tr>
        </table>
        <table class="table table-xs v-align-top">
            <tr>
                <td>
                    <span class="text-muted">{{ __('Supplier') }}</span>
                    <ul class="list-condensed list-unstyled">
                        <li><span class="fw-semibold">{{ $supplier->name }}</span></li>
                        <li>{{ $supplier->vat_id ?? $supplier->code }}</li>
                        <li>{{ $supplier->registration }}</li>
                        <li><span class="text-muted">{{ __('Address') }}</span></li>
                        <li style="word-break: break-word">{{ $supplier->address->displayInline() }}</li>
                        @foreach($supplier->bank_accounts as $bankAccount)
                            <li>{{ $bankAccount['bank'] }}</li>
                            @foreach($bankAccount['iban'] as $ibanCurrency => $iban)
                                <li>{{ $ibanCurrency }}:&nbsp;{{ $iban }}</li>
                            @endforeach
                        @endforeach
                    </ul>
                </td>
                <td>
                    <span class="text-muted">{{ __('Customer') }}</span>
                    <ul class="list-condensed list-unstyled">
                        <li><span class="fw-semibold">{{ $customer->name }}</span></li>
                        <li>{{ $customer->vat_id ?? $customer->code }}</li>
                        <li>{{ $customer->registration }}</li>
                        <li><span class="text-muted">{{ __('Address') }}</span></li>
                        <li style="word-break: break-word">{{ $customer->address->displayInline() }}</li>
                        @if($customer->bank_accounts)
                            @foreach($customer->bank_accounts as $bankAccount)
                                <li>{{ $bankAccount['bank'] }}</li>
                                @foreach($bankAccount['iban'] as $ibanCurrency => $iban)
                                    <li>{{ $ibanCurrency }}:&nbsp;{{ $iban }}</li>
                                @endforeach
                            @endforeach
                        @endif
                    </ul>
                </td>
            </tr>
        </table>
        <table class="table table-xs">
            <thead>
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Product or service name') }}</th>
                <th>{{ __('Unit type') }}</th>
                <th>{{ __('Quantity') }}</th>
                <th class="text-center">{{ __('Unit price VAT excl.') }}</th>
                <th class="text-center">{{ __('VAT') }}<br>-%-</th>
                <th class="text-center">{{ __('Value') }}</th>
                <th class="text-center">{{ __('Total VAT') }}</th>
            </tr>
            </thead>
            @include('invoice-lines')
        </table>
    </div>
    <div class="footer">
        <table class="table table-xs v-align-top">
            @if($multiCurrency)
                <tr>
                    <td colspan="3"><p>Curs BNR 1{{ $currency->symbol }} - {{ $currencyRate }}</p></td>
                </tr>
            @endif
            <tr>
                <td colspan="3"><p class="text-muted">{{ __('According to art. 319 para. (29) from Law no. 227/2015 regarding the Fiscal Code, the invoice is valid without signature and stamp') }}</p></td>
            </tr>
            <tr>
                <td style="border-bottom: none;"><p>{{ __('Signature and stamp of the supplier') }}</p></td>
                <td style="border-bottom: none;">
                    <span>Numele delegatului:</span><br>
                    <span>CNP:</span><br>
                    <span>B.I./C.I. seria: Nr. Eliberat(a)</span><br>
                    <span>Nr. mijloc de transport:</span><br>
                    <span>Expedierea s-a facut in <br>prezenta noastra la data de:</span><br>
                    <span>Semnaturile ..............................</span>
                </td>
                @include('invoice-footer')
            </tr>
        </table>
    </div>
</x-invoice.layout>
