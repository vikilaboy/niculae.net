<td style="border-bottom: none;">
    <table class="table table-xs">
        <tr>
            <th style="border-top:none;" class="fs-6">{{ __('Subtotal') }}</th>
            <td style="border-top:none;" class="text-right">
                @if($defaultCurrencyDiffersFromLocal)
                    <span class="fs-6">{{ $subtotalInContractCurrency }}</span>
                    <br>
                    <span class="fs-6 text-secondary">{{ $subtotalInLocalCurrency }}</span>
                @else
                    @if($isLocalCurrency)
                        <span class="fs-6">{{ $subtotalInLocalCurrency }}</span>
                    @else
                        <span class="fs-6">{{ $subtotalInLocalCurrency }}</span>
                        <br>
                        <span class="fs-6 text-secondary">{{ $subtotalInContractCurrency }}</span>
                    @endif
                @endif
            </td>
        </tr>
        @if($tax)
            <tr>
                <th class="fs-6">{{ __('Total tax') }}:</th>
                <td class="text-right">
                    @if($defaultCurrencyDiffersFromLocal)
                        <span class="fs-6">{{ $totalTaxInContractCurrency }}</span>
                        <br>
                        <span class="fs-6 text-secondary">{{ $totalTaxInLocalCurrency }}</span>
                    @else
                        @if($isLocalCurrency)
                            <span class="fs-6">{{ $totalTaxInLocalCurrency }}</span>
                        @else
                            <span class="fs-6">{{ $totalTaxInLocalCurrency }}</span>
                            <br>
                            <span class="fs-6 text-secondary">{{ $totalTaxInContractCurrency }}</span>
                        @endif
                    @endif
                </td>
            </tr>
        @endif
        <tr>
            <th class="fs-5" style="border-bottom: none">
                {{ __('Total due') }}
            </th>
            <td class="text-right" style="border-bottom: none;">
                @if($defaultCurrencyDiffersFromLocal)
                    <span class="fs-5">{{ $totalInContractCurrency }}</span>
                    <br>
                    <span class="fs-6 text-secondary">{{ $totalInLocalCurrency }}</span>
                @else
                    @if($isLocalCurrency)
                        <span class="fs-5">{{ $totalInLocalCurrency }}</span>
                    @else
                        <span class="fs-5">{{ $totalInLocalCurrency }}</span>
                        <br>
                        <span class="fs-6 text-secondary">{{ $totalInContractCurrency }}</span>
                    @endif
                @endif
            </td>
        </tr>
    </table>
</td>
