<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">

    <title>{{ __('Invoice') }} #{{ $id }}</title>
    <style>
        html, body {
            height: 100%;
        }

        body {
            background: rgb(204, 204, 204);
            font-size: 12px;
            margin: 20px;
            /*display: flex;*/
            /*flex-direction: column;*/
            /*height: 100vh; !* Avoid the IE 10-11 `min-height` bug. *!*/
        }

        /*.content {*/
        /*flex: 1 0 auto; !* Prevent Chrome, Opera, and Safari from letting these items shrink to smaller than their content's default minimum size. *!*/
        /*padding: 20px;*/
        /*}*/
        /*.footer {*/
        /*flex-shrink: 0; !* Prevent Chrome, Opera, and Safari from letting these items shrink to smaller than their content's default minimum size. *!*/
        /*padding: 20px;*/
        /*}*/

        .content {
            min-height: calc(100vh - 450px);
            padding: 20px 20px 0 20px;
        }

        .footer {
            padding: 20px;
            bottom: -20px;
        }

        @page {
            size: A4;
            width: 794px;
            min-height: 1123px;
        }

        @media print {

            .content {
                padding: 0;
                margin: 0 auto;
            }

            html, body {
                margin: 0;
                box-shadow: none;
            }

            div.footer {
                page-break-after: always;
            }
        }

        * {
            box-sizing: border-box;
            font-size: 12px;
        }

        .A4 {
            width: 794px;
            min-height: 1123px;
            background: white;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);
        }

        page {
            background: white;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);
        }

        page[size="A4"] {
            width: 794px;
            min-height: 1123px;
        }

        page[size="Letter"] {
            width: 794px;
            min-height: 1123px;
        }

        page[size="A4"][layout="portrait"] {
            width: 29.7cm;
            min-height: 21cm;
        }

        .total {
            font-size: 1.2em;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .mt-30 {
            margin-top: 30px;
        }

        .mt-40 {
            margin-top: 40px;
        }

        .mt-50 {
            margin-top: 50px;
        }

        /* components */
        .htContextMenu td, .navbar-nav > .active > a:after, .ranges ul li, .sidebar-user-material-menu > a, .table td, .table th, .table tr {
            -webkit-transition: background-color ease-in-out .15s;
            -o-transition: background-color ease-in-out .15s;
            transition: background-color ease-in-out .15s;
        }

        .no-border {
            border: 0 !important;
        }

        .mt-10 {
            margin-top: 10px !important;
        }

        .content-group {
            margin-bottom: 20px !important;
        }

        /* end components */

        /* core */

        .table .table {
            background-color: #fff;
        }

        .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {
            vertical-align: middle;
        }

        th {
            font-weight: 500;
        }

        .table > thead > tr > th {
            border-bottom: 1px solid #bbb;
        }

        .text-semibold {
            font-weight: 700;
        }

        .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
            letter-spacing: -.015em;
        }

        ol, ul {
            padding-left: 25px;
        }

        .list-condensed > li, .list-condensed > li .list > li {
            margin-top: 4px;
        }

        .text-semibold {
            font-weight: 500;
        }

        /* end core */

        .table {
            margin-bottom: 0;
        }

        .table-responsive + .table-responsive > .table:not(.table-bordered):not(.table-framed), .table:not(.table-bordered):not(.table-framed) + .table:not(.table-bordered):not(.table-framed) {
            border-top: 1px solid #ddd;
        }

        .table-xs > tbody > tr > td, .table-xs > tbody > tr > th, .table-xs > tfoot > tr > td, .table-xs > tfoot > tr > th, .table-xs > thead > tr > td, .table-xs > thead > tr > th {
            padding: 8px 10px;
        }

        .v-align-top > tbody > tr > td, .v-align-top > tbody > tr > th, .v-align-top > tfoot > tr > td, .v-align-top > tfoot > tr > th, .v-align-top > thead > tr > td, .v-align-top > thead > tr > th {
            vertical-align: top;
        }

        .no-border > tbody > tr > td, .no-border > tbody > tr > th, .no-border > tfoot > tr > td, .no-border > tfoot > tr > th, .no-border > thead > tr > td, .no-border > thead > tr > th {
            border-top: none;
        }

    </style>
</head>

@if(!empty($print))
    <body onload="window.print();">
    @endif
    <div class="A4">
        <div class="content">
            <table class="table table-xs no-border">
                <tr>
                    <td>
                        <div class="text-end">
                            <p class="text-uppercase text-semibold fs-4">{{ __('Invoice') }}
                                / {{ __('Invoice', [], $defaultLanguage) }} #{{ $batch }}{{ $id }}</p>
                            <ul class="list-condensed list-unstyled fs-5">
                                <li>{{ __('Issue date') }} ({{ __('Issue date', [], $defaultLanguage) }}): <span
                                        class="text-semibold">{{ $issueDate }}</span></li>
                                <li>{{ __('Due date') }} ({{ __('Due date', [], $defaultLanguage) }}): <span
                                        class="text-semibold">{{ $dueDate }}</span></li>
                            </ul>
                        </div>
                    </td>
                </tr>
            </table>
            <table class="table table-xs v-align-top">
                <tr>
                    <td>
                        <span
                            class="text-muted">{{ __('Supplier') }} / {{ __('Supplier', [], $defaultLanguage) }}</span>
                        <ul class="list-condensed list-unstyled">
                            <li><span class="fw-semibold">{{ $supplier->name }}</span></li>
                            <li>{{ $supplier->vat_id ?? $supplier->code }}</li>
                            <li>{{ $supplier->registration }}</li>
                            <li><span
                                    class="text-muted">{{ __('Address') }} / {{ __('Address', [], $defaultLanguage) }}</span>
                            </li>
                            <li style="word-break: break-word">{{ $supplier->address->displayInline() }}</li>
                            @foreach($supplier->bank_accounts as $bankAccount)
                                <li>{{ $bankAccount['bank'] }}</li>
                                <li>{{ $bankAccount['swift'] }}</li>
                                @foreach($bankAccount['iban'] as $ibanCurrency => $iban)
                                    <li>{{ $ibanCurrency }}:&nbsp;{{ $iban }}</li>
                                @endforeach
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <span
                            class="text-muted">{{ __('Customer') }} / {{ __('Customer', [], $defaultLanguage) }}</span>
                        <ul class="list-condensed list-unstyled">
                            <li><span class="fw-semibold">{{ $customer->name }}</span></li>
                            <li>{{ $customer->vat_id ?? $customer->code }}</li>
                            <li>{{ $customer->registration }}</li>
                            <li><span
                                    class="text-muted">{{ __('Address') }} / {{ __('Address', [], $defaultLanguage) }}</span>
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
                    <th>{{ __('Product or service name') }}<br><span
                            class="text-muted">{{ __('Product or service name', [], $defaultLanguage) }}</span></th>
                    <th>{{ __('Unit type') }}<br><span
                            class="text-muted">{{ __('Unit type', [], $defaultLanguage) }}</span></th>
                    <th>{{ __('Quantity') }}<br><span
                            class="text-muted">{{ __('Quantity', [], $defaultLanguage) }}</span></th>
                    <th class="text-center">{{ __('Unit price VAT excl.') }}<br><span
                            class="text-muted">{{ __('Unit price VAT excl.', [], $defaultLanguage) }}</span></th>
                    <th class="text-center">{{ __('VAT') }}<br><span
                            class="text-muted"> {{ __('VAT', [], $defaultLanguage) }}</span><br>-%-
                    </th>
                    <th class="text-center">{{ __('Value') }}<br><span
                            class="text-muted">{{ __('Value', [], $defaultLanguage) }}</span></th>
                    <th class="text-center">{{ __('Total VAT') }}<br><span
                            class="text-muted">{{ __('Total VAT', [], $defaultLanguage) }}</span></th>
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
                        <td colspan="3"><p>{{ __('BNR exchange rate') }} / <span
                                    class="text-muted">{{ __('BNR exchange rate', [], $defaultLanguage) }}</span>
                                1{{ $currency->symbol }} - {{ ($currencyRate) }}</p></td>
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
                    <td>
                        <p>
                            {{ __('Signature and stamp of the supplier') }}
                            <br>
                            <span
                                class="text-muted">{{ __('Signature and stamp of the supplier', [], $defaultLanguage) }}</span>
                        </p>
                    </td>
                    <td>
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
                    <td>
                        <table class="table table-xs">
                            <tr>
                                <th style="border-top:none;" class="fs-6">{{ __('Subtotal') }}<br><span
                                        class="text-muted">{{ __('Subtotal') }}</span></th>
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
    @if(!empty($print))
    </body>
@endif
</html>
