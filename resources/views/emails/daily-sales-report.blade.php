<h2>Daily Sales Report — {{ now()->toDateString() }}</h2>

<table cellpadding="8" cellspacing="0" border="1">
    <thead>
    <tr>
        <th align="left">Product</th>
        <th align="right">Qty</th>
        <th align="right">Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td align="right">{{ $item->quantity }}</td>
            <td align="right">${{ number_format($item->total, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<p><strong>Total revenue:</strong> ${{ number_format($total, 2) }}</p>
