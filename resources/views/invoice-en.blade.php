<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/invoice.css?v=22', true) }}">
    <title>{{ $batch }}{{ $id }} {{ $customer->name }}</title>
</head>
    <body>
        <div class="A4">
            @if($status == \App\Models\Invoice::STATUS_CANCELED)
                <p class="canceled">{{ __('Canceled') }}</p>
                <p class="canceled">{{ __('Canceled', [], $defaultLanguage) }}</p>
            @endif
            <div class="content">
                <table class="table table-xs">
                    <tr>
                        <td>
                            <p class="company-title">{{ $supplier->market_name }}</p>
                        </td>
                        <td>
                            <div class="text-end">
                                <p class="text-uppercase text-semibold fs-4">{{ __('Invoice') }} / {{ __('Invoice', [], $defaultLanguage) }} #{{ $batch }}{{ $id }}</p>
                                <ul class="list-condensed list-unstyled fs-5">
                                    <li>{{ __('Issue date') }} ({{ __('Issue date', [], $defaultLanguage) }}): <span class="text-semibold">{{ $issueDate }}</span></li>
                                    <li>{{ __('Due date') }} ({{ __('Due date', [], $defaultLanguage) }}): <span class="text-semibold">{{ $dueDate }}</span></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </table>
                <table class="table table-xs v-align-top">
                    <tr>
                        <td>
                            <span class="text-muted">{{ __('Supplier') }} / {{ __('Supplier', [], $defaultLanguage) }}</span>
                            <ul class="list-condensed list-unstyled">
                                <li><span class="fw-semibold">{{ $supplier->name }}</span></li>
                                <li>{{ $supplier->vat_id ?? $supplier->code }}</li>
                                <li>{{ $supplier->registration }}</li>
                                <li><span class="text-muted">{{ __('Address') }} / {{ __('Address', [], $defaultLanguage) }}</span></li>
                                <li style="word-break: break-word">{{ $supplier->address->displayInline() }}</li>
                                @foreach($supplier->bank_accounts as $bankAccount)
                                    <li>{{ __('Bank') }}:&nbsp;{{ $bankAccount['bank'] }}</li>
                                    <li>{{ __('SWIFT') }}:&nbsp;{{ $bankAccount['swift'] }}</li>
                                    @foreach($bankAccount['iban'] as $ibanCurrency => $iban)
                                        <li>{{ $ibanCurrency }}:&nbsp;{{ $iban }}</li>
                                    @endforeach
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <span class="text-muted">{{ __('Customer') }} / {{ __('Customer', [], $defaultLanguage) }}</span>
                            <ul class="list-condensed list-unstyled">
                                <li><span class="fw-semibold">{{ $customer->name }}</span></li>
                                <li>{{ $customer->vat_id ?? $customer->code }}</li>
                                <li>{{ $customer->registration }}</li>
                                <li>
                                    <span class="text-muted">{{ __('Address') }} / {{ __('Address', [], $defaultLanguage) }}</span>
                                </li>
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
                    <th>{{ __('No.') }}<br/><span class="text-muted">{{ __('No.',[], $defaultLanguage) }}</span></th>
                    <th>{{ __('Product or service name') }}<br><span class="text-muted">{{ __('Product or service name', [], $defaultLanguage) }}</span></th>
                    <th>{{ __('Unit type') }}<br><span class="text-muted">{{ __('Unit type', [], $defaultLanguage) }}</span></th>
                    <th>{{ __('Quantity') }}<br><span class="text-muted">{{ __('Quantity', [], $defaultLanguage) }}</span></th>
                    <th class="text-center">{{ __('Unit price VAT excl.') }}<br><span class="text-muted">{{ __('Unit price VAT excl.', [], $defaultLanguage) }}</span></th>
                    <th class="text-center">{{ __('VAT') }}<br><span class="text-muted"> {{ __('VAT', [], $defaultLanguage) }}</span><br>-%-</th>
                    <th class="text-center">{{ __('Value') }}<br><span class="text-muted">{{ __('Value', [], $defaultLanguage) }}</span></th>
                    <th class="text-center">{{ __('Total VAT') }}<br><span class="text-muted">{{ __('Total VAT', [], $defaultLanguage) }}</span></th>
                </tr>
                </thead>
                <tbody>
                @foreach($products as $k => $item)
                    <tr>
                        <td>{{ ($loop->index + 1) }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['um'] }}</td>
                        <td>{{ $item['qty'] }}</td>
                        <td>
                            @if($defaultCurrencyDiffersFromLocal)
                                {{ $item['unitPriceContract'] }}
                                <br>
                                <small class="text-secondary">{{ $item['unitPriceLocal'] }}</small>
                            @else
                                {{ $item['unitPriceLocal'] }}
                                <br>
                                <small class="text-secondary">{{ $item['unitPriceContract'] }}</small>
                            @endif
                        </td>
                        <td>{{ $item['vat'] ?? '-' }}</td>
                        <td>
                            @if($defaultCurrencyDiffersFromLocal)
                                {{ $item['valueWithoutTaxInContractCurrency'] }}
                                <br>
                                <small class="text-secondary">{{ $item['valueWithoutTaxInLocalCurrency'] }}</small>
                            @else
                                {{ $item['valueWithoutTaxInLocalCurrency'] }}
                                <br>
                                <small class="text-secondary">{{ $item['valueWithoutTaxInContractCurrency'] }}</small>
                            @endif

                        </td>
                        <td>
                            @if($item['vat'])
                                {{ $item['totalTaxInLocalCurrency'] }}
                                <br>
                                <small class="text-secondary">{{ $item['totalTaxInContractCurrency'] }}</small>
                            @else
                                {{ __('Transaction exempt with credit') }}
                                /
                                {{ __('Transaction exempt with credit', [], $defaultLanguage) }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
            <div class="footer">
                <table class="table table-xs v-align-top">
                @if($multiCurrency)
                    <tr>
                        <td colspan="3"><p>{{ __('BNR exchange rate') }} / <span class="text-muted">{{ __('BNR exchange rate', [], $defaultLanguage) }}</span>&nbsp;1{{ $currency->symbol }} - {{ ($currencyRate) }}</p></td>
                    </tr>
                @endif
                    <tr>
                        <td colspan="3">
                            <p class="text-muted">
                                {{ __('According to art. 319 para. (29) from Law no. 227/2015 regarding the Fiscal Code, the invoice is valid without signature and stamp') }}
                                <br>
                                {{ __('According to art. 319 para. (29) from Law no. 227/2015 regarding the Fiscal Code, the invoice is valid without signature and stamp', [], $defaultLanguage) }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                    <td style="border-bottom: none;">
                        <p>
                            {{ __('Signature and stamp of the supplier') }}
                            <br>
                            <span class="text-muted">{{ __('Signature and stamp of the supplier', [], $defaultLanguage) }}</span>
                        </p>
                    </td>
                    <td style="border-bottom: none;">
                        <span>{{ __('The name of the delegate') }}<br>
                            <span class="text-muted">{{ __('The name of the delegate', [], $defaultLanguage) }}</span>
                        </span>
                        <br>
                        <br>
                        <span>{{ __('CNP') }} / <span class="text-muted">{{ __('CNP', [], $defaultLanguage) }}</span>
                        :</span>
                        <br>
                        <br>
                        <span>{{ __('Signatures') }} / <span class="text-muted">{{ __('Signatures', [], $defaultLanguage) }}</span>:</span>
                    </td>
                    <td style="border-bottom: none;">
                        <table class="table table-xs">
                            <tr>
                                <th style="border-top:none;" class="fs-6">{{ __('Subtotal') }}<br><span class="text-muted">{{ __('Subtotal') }}</span></th>
                                <td style="border-top:none;" class="text-right">
                                    @if($defaultCurrencyDiffersFromLocal)
                                        <span class="fs-6">{{ $totalInContractCurrency }}</span>
                                        <br>
                                        <span class="fs-6 text-secondary">{{ $totalInLocalCurrency }}</span>
                                    @else
                                        <span class="fs-6">{{ $totalInLocalCurrency }}</span>
                                        <br>
                                        <span class="fs-6 text-secondary">{{ $totalInContractCurrency }}</span>
                                    @endif
                                </td>
                            </tr>
                            @if($tax)
                                <tr>
                                    <th class="fs-6">{{ __('Total tax') }}
                                        <br>{{ __('Total tax', [], $defaultLanguage) }}</th>
                                    <td class="text-right">
                                        @if($defaultCurrencyDiffersFromLocal)
                                            <span class="fs-6">{{ $totalTaxInContractCurrency }}</span>
                                            <br>
                                            <span class="fs-6 text-secondary">{{ $totalTaxInLocalCurrency }}</span>
                                        @else
                                            <span class="fs-6">{{ $totalTaxInLocalCurrency }}</span>
                                            <br>
                                            <span class="fs-6 text-secondary">{{ $totalTaxInContractCurrency }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <th class="fs-5" style="border-bottom: none">
                                    {{ __('Total due') }}
                                    <br>
                                    <span class="text-muted">{{ __('Total due', [], $defaultLanguage) }}</span>
                                </th>
                                <td class="text-right" style="border-bottom: none;">
                                    @if($defaultCurrencyDiffersFromLocal)
                                        <span class="fs-5">{{ $totalInContractCurrency }}</span>
                                        <br>
                                        <span class="fs-6 text-secondary">{{ $totalInLocalCurrency }}</span>
                                    @else
                                        <span class="fs-5">{{ $totalInLocalCurrency }}</span>
                                        <br>
                                        <span class="fs-6 text-secondary">{{ $totalInContractCurrency }}</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                </table>
            </div>
        </div>
    </body>
</html>
