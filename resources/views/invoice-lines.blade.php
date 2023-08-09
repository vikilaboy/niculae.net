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
                @if($isLocalCurrency)
                    {{ $item['unitPriceLocal'] }}
                @else
                    {{ $item['unitPriceLocal'] }}
                    <br>
                    <small class="text-secondary">{{ $item['unitPriceContract'] }}</small>
                @endif
            @endif
        </td>
        <td>{{ $item['vat'] ?? '-' }}</td>
        <td>
            @if($defaultCurrencyDiffersFromLocal)
                {{ $item['valueWithoutTaxInContractCurrency'] }}
                <br>
                <small class="text-secondary">{{ $item['valueWithoutTaxInLocalCurrency'] }}</small>
            @else
                @if($isLocalCurrency)
                    {{ $item['valueWithoutTaxInLocalCurrency'] }}
                @else
                    {{ $item['valueWithoutTaxInLocalCurrency'] }}
                    <br>
                    <small class="text-secondary">{{ $item['valueWithoutTaxInContractCurrency'] }}</small>
                @endif
            @endif

        </td>
        <td>
            @if($item['vat'])
                @if($isLocalCurrency)
                    {{ $item['totalTaxInLocalCurrency'] }}
                @else
                    {{ $item['totalTaxInLocalCurrency'] }}
                    <br>
                    <small class="text-secondary">{{ $item['totalTaxInContractCurrency'] }}</small>
                @endif
            @else
                {{ __('Transaction exempt with credit') }}
                /
                {{ __('Transaction exempt with credit', [], $defaultLanguage) }}
            @endif
        </td>
    </tr>
@endforeach
</tbody>
