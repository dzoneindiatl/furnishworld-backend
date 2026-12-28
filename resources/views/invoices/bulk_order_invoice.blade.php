<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('Site.title') ?? 'Order' }} Invoice</title>

    <style>
        /*
        |--------------------------------------------------------------------------
        | A4 PDF SETTINGS
        |--------------------------------------------------------------------------
        */
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            color: #111;
            background: #fff;
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.35;
        }

        /*
        |--------------------------------------------------------------------------
        | INVOICE PAGE
        |--------------------------------------------------------------------------
        */
        .invoice {
            width: 100%;
            max-width: 190mm;
            margin: 0 auto;
            padding: 0;
            background: #fff;
        }

        /*
         * Each selected order starts on a new page.
         * The final invoice does not create an extra blank page.
         */
   .invoice {
    width: 100%;
    max-width: 190mm;
    margin: 0 auto;
    padding: 0;
    background: #fff;
}

/* Start every new order on a separate PDF page */
.invoice.new-page {
    page-break-before: always !important;
    break-before: page !important;
}

        .ship-to {
            margin: 0 0 8px;
            line-height: 1.4;
        }

        .ship-to strong {
            font-weight: 700;
        }

        .dashed-line {
            border: 0;
            border-top: 1px dashed #555;
            margin: 8px 0 10px;
            height: 0;
        }

        .order-heading {
            font-size: 11px;
            font-weight: bold;
            margin: 0 0 2px;
        }

        .seller-message {
            font-size: 9px;
            margin: 0 0 4px;
        }

        /*
        |--------------------------------------------------------------------------
        | ORDER INFORMATION TABLE
        |--------------------------------------------------------------------------
        */
        table {
            border-collapse: collapse;
            border-spacing: 0;
        }

        .order-info {
            width: 100%;
            table-layout: fixed;
            border: 1px solid #777;
            margin: 0 0 4px;
            font-size: 9px;
        }

        .order-info td {
            border: 0;
            padding: 6px;
            vertical-align: top;
            line-height: 1.55;
        }

        .order-info .address-column {
            width: 25%;
        }

        .order-info .label-column {
            width: 25%;
        }

        .order-info .value-column {
            width: 50%;
        }

        .delivery-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .info-row {
            margin-bottom: 3px;
        }

        /*
        |--------------------------------------------------------------------------
        | PRODUCT TABLE
        |--------------------------------------------------------------------------
        */
        .items {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin: 0;
            font-size: 9px;
        }

        .items thead {
            display: table-header-group;
        }

        .items tr {
            page-break-inside: avoid;
        }

        .items th,
        .items td {
            border: 1px solid #777;
            padding: 5px;
            vertical-align: top;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .items th {
            background: #f2f2f2;
            font-weight: bold;
            text-align: left;
        }

        .items .quantity {
            width: 10%;
            text-align: center;
        }

        .items .details {
            width: 60%;
            text-align: left;
        }

        .items .unit-price {
            width: 10%;
            text-align: right;
            white-space: normal;
        }

        .items .order-total {
            width: 20%;
            text-align: left;
        }

        .product-name {
            font-weight: bold;
            font-size: 9px;
            line-height: 1.4;
        }

        .product-meta {
            margin-top: 5px;
            font-size: 9px;
            line-height: 1.55;
        }

        .product-meta div {
            margin-bottom: 2px;
        }

        /*
        |--------------------------------------------------------------------------
        | TOTALS INSIDE PRODUCT TABLE
        |--------------------------------------------------------------------------
        */
        .item-totals {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            font-size: 8px;
            line-height: 1.35;
        }

        .item-totals td {
            border: 0 !important;
            padding: 2px 0 !important;
            vertical-align: top;
        }

        .item-totals .total-label {
            width: 53%;
            text-align: left;
            font-weight: bold;
            padding-right: 2px !important;
        }

        .item-totals .total-value {
            width: 47%;
            text-align: right;
            white-space: normal;
        }

        .item-totals .item-final-total td {
            border-top: 1px solid #777 !important;
            border-bottom: 1px solid #777 !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
            font-weight: bold;
        }

        /*
        |--------------------------------------------------------------------------
        | GRAND TOTAL
        |--------------------------------------------------------------------------
        */
        .grand-total {
            width: 100%;
            text-align: right;
            font-weight: bold;
            font-size: 10px;
            margin: 7px 0 0;
        }

        /*
        |--------------------------------------------------------------------------
        | THANK YOU MESSAGE
        |--------------------------------------------------------------------------
        */
        .thank-you {
            margin: 17px 0 12px;
            font-size: 9px;
            line-height: 1.5;
        }

        /*
        |--------------------------------------------------------------------------
        | DECLARATION
        |--------------------------------------------------------------------------
        */
        .declaration-title {
            margin: 11px 0 17px;
            text-align: center;
            font-size: 12px;
            line-height: 1.25;
            font-weight: bold;
        }

        .declaration-title span {
            display: block;
            font-size: 11px;
            font-weight: bold;
        }

        .declaration-label {
            margin: 0 0 6px;
            font-size: 9px;
        }

        .declaration-items {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin: 0;
            font-size: 9px;
        }

        .declaration-items th,
        .declaration-items td {
            border: 1px solid #777;
            padding: 5px;
            vertical-align: top;
        }

        .declaration-items th {
            background: #f2f2f2;
            font-weight: bold;
        }

        .declaration-items .declaration-quantity {
            width: 15%;
            text-align: center;
        }

        .declaration-items .declaration-details {
            width: 85%;
        }

        /*
        |--------------------------------------------------------------------------
        | CLOSING ADDRESS AND DECLARATION
        |--------------------------------------------------------------------------
        */
        .closing {
            margin-top: 11px;
            font-size: 9px;
            line-height: 1.5;
        }

        .closing .order-heading {
            margin-bottom: 3px;
        }

        .closing-address {
            margin: 0 0 9px;
        }

        .closing-statement {
            margin: 0;
            line-height: 1.5;
        }

        /*
        |--------------------------------------------------------------------------
        | PDF PRINT RULES
        |--------------------------------------------------------------------------
        */
        @media print {
            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
                background: #fff;
            }

            .invoice {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .items th {
                background: #f2f2f2 !important;
            }

            .order-info,
            .items,
            .declaration-items {
                page-break-inside: auto;
            }

            .items tr,
            .declaration-items tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

@foreach($all_orders as $order)

    @php
        /*
        |--------------------------------------------------------------------------
        | CURRENCY
        |--------------------------------------------------------------------------
        */
        $currencyCode = $order->currency_code ?? 'INR';

        $currencySymbol = $order->currency_symbol
            ?: ($currencyCode === 'INR' ? '₹' : $currencyCode . ' ');


        /*
        |--------------------------------------------------------------------------
        | SHIPPING ADDRESS
        |--------------------------------------------------------------------------
        */
        $shippingAddress = [];

        if (!empty($order->shipping_address)) {
            $shippingAddress = is_array($order->shipping_address)
                ? $order->shipping_address
                : (json_decode($order->shipping_address, true) ?: []);
        }


        /*
        |--------------------------------------------------------------------------
        | ORDER ITEMS
        |--------------------------------------------------------------------------
        */
        $items = $order->items ?? collect();

        $firstItem = $items->first();


        /*
        |--------------------------------------------------------------------------
        | CUSTOMER DETAILS
        |--------------------------------------------------------------------------
        */
        $customerName = $shippingAddress['shipping_customer_name']
            ?? $order->user_name
            ?? '';

        $customerPhone = $shippingAddress['shipping_phone'] ?? '';

        $customerEmail = $shippingAddress['shipping_email']
            ?? $order->user_email
            ?? '';


        /*
        |--------------------------------------------------------------------------
        | ORDER DETAILS
        |--------------------------------------------------------------------------
        */
        $orderDate = $order->created_at
            ? \Carbon\Carbon::parse($order->created_at)->format('D, M d, Y')
            : '';

        $shippingType = $firstItem->shipping_type ?? 'Standard';

        $sellerName = config('Site.title') ?? '';

        $orderNumber = $order->order_number ?? $order->id;


        /*
        |--------------------------------------------------------------------------
        | ORDER TOTALS
        |--------------------------------------------------------------------------
        */
        $grandTotal = (float) ($order->total ?? 0);

        $orderSubTotal = (float) ($order->sub_total ?? 0);

        $couponDiscount = (float) ($order->coupon_discount ?? 0);

        $shippingCharge = (float) ($order->shippingcharge ?? 0);

        $deliveryCharge = (float) ($order->delivery ?? 0);

        $totalTax = $items->sum(function ($item) {
            return (float) ($item->tax_amount ?? 0);
        });

    @endphp


   <main class="invoice {{ !$loop->first ? 'new-page' : '' }}">

        {{-- SHIPPING ADDRESS --}}

        <section class="ship-to">
            <strong>Ship to:</strong><br>

            <strong>{{ $customerName }}</strong><br>

            {{ $shippingAddress['shipping_address'] ?? '' }}<br>

            @if(!empty($shippingAddress['shipping_landmark']))
                {{ $shippingAddress['shipping_landmark'] }}<br>
            @endif

            {{ $shippingAddress['shipping_city'] ?? '' }}
            {{ !empty($shippingAddress['shipping_city']) && !empty($shippingAddress['shipping_state']) ? ',' : '' }}
            {{ $shippingAddress['shipping_state'] ?? '' }}
            {{ $shippingAddress['shipping_pincode'] ?? '' }}<br>

            {{ $shippingAddress['shipping_country'] ?? '' }}<br>

            @if($customerPhone)
                Phone: {{ $customerPhone }}
            @endif
        </section>


        <hr class="dashed-line">


        {{-- ORDER HEADING --}}

        <p class="order-heading">
            Order ID: {{ $orderNumber }}
        </p>

        <p class="seller-message">
            Thank you for buying from {{ $sellerName }}.
        </p>


        {{-- ORDER INFORMATION --}}

        <table class="order-info">
            <tbody>
                <tr>

                    <td class="address-column">
                        <div class="delivery-title">Delivery address:</div>

                        {{ $customerName }}<br>

                        {{ $shippingAddress['shipping_address'] ?? '' }}<br>

                        @if(!empty($shippingAddress['shipping_landmark']))
                            {{ $shippingAddress['shipping_landmark'] }}<br>
                        @endif

                        {{ $shippingAddress['shipping_city'] ?? '' }}
                        {{ !empty($shippingAddress['shipping_city']) && !empty($shippingAddress['shipping_state']) ? ',' : '' }}
                        {{ $shippingAddress['shipping_state'] ?? '' }}
                        {{ $shippingAddress['shipping_pincode'] ?? '' }}<br>

                        {{ $shippingAddress['shipping_country'] ?? '' }}<br>

                        @if($customerPhone)
                            Phone: {{ $customerPhone }}<br>
                        @endif

                        @if($customerEmail)
                            Email: {{ $customerEmail }}
                        @endif
                    </td>


                    <td class="label-column">
                        <div class="info-row">Order Date:</div>
                        <div class="info-row">Shipping Service:</div>
                        <div class="info-row">Buyer Name:</div>
                        <div class="info-row">Seller Name:</div>
                    </td>


                    <td class="value-column">
                        <div class="info-row">{{ $orderDate }}</div>
                        <div class="info-row">{{ $shippingType }}</div>
                        <div class="info-row">{{ $customerName }}</div>
                        <div class="info-row">{{ $sellerName }}</div>
                    </td>

                </tr>
            </tbody>
        </table>


        {{-- PRODUCT DETAILS AND ITEM TOTALS --}}

        <table class="items">
            <colgroup>
                <col style="width: 10%;">
                <col style="width: 60%;">
                <col style="width: 10%;">
                <col style="width: 20%;">
            </colgroup>

            <thead>
                <tr>
                    <th class="quantity">Quantity</th>
                    <th class="details">Product Details</th>
                    <th class="unit-price">Unit Price</th>
                    <th class="order-total">Order Total</th>
                </tr>
            </thead>

            <tbody>

                @forelse($items as $item)

                    @php
                        $qty = (float) ($item->qty ?? 0);

                        $mrp = (float) ($item->mrp ?? 0);

                        $sellingPrice = (float) ($item->selling_price ?? 0);

                        $discountAmount = (float) ($item->discount_amount ?? 0);

                        $itemTax = (float) ($item->tax_amount ?? 0);

                        $itemSubTotal = (float) ($item->sub_total ?? 0);

                        $itemTotal = (float) ($item->total ?? 0);

                        $product = $item->product ?? null;

                        $productName = $product->name
                            ?? $item->product_name
                            ?? ('Product ID: ' . ($item->product_id ?? ''));

                        $sku = $product->sku ?? $item->sku ?? '';

                        $asin = $product->asin ?? $item->asin ?? '';

                        $condition = $product->condition ?? 'New';

                        $style = $product->style ?? '';

                        $combination = $item->combination ?? [];

                        if (is_string($combination)) {
                            $combination = json_decode($combination, true) ?: [];
                        }

                        if (!is_array($combination)) {
                            $combination = [];
                        }

                        $variantText = '';

                        foreach ($combination as $key => $value) {
                            $variantText .= ucfirst($key) . ': ' . $value . ', ';
                        }

                        $variantText = rtrim($variantText, ', ');
                    @endphp


                    <tr>

                        {{-- QUANTITY --}}

                        <td class="quantity">
                            {{ rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.') }}
                        </td>


                        {{-- PRODUCT DETAILS --}}

                        <td class="details">

                            <div class="product-name">
                                {{ $productName }}
                            </div>

                            <div class="product-meta">

                                @if($sku)
                                    <div>
                                        <strong>SKU:</strong> {{ $sku }}
                                    </div>
                                @endif

                                @if($asin)
                                    <div>
                                        <strong>ASIN:</strong> {{ $asin }}
                                    </div>
                                @endif

                                @if($style)
                                    <div>
                                        <strong>Style:</strong> {{ $style }}
                                    </div>
                                @elseif($variantText)
                                    <div>
                                        <strong>Style:</strong> {{ $variantText }}
                                    </div>
                                @endif

                                <div>
                                    <strong>Condition:</strong> {{ $condition }}
                                </div>

                                <div>
                                    <strong>Order Item ID:</strong> {{ $item->id }}
                                </div>

                                @if(!empty($item->remark))
                                    <div>
                                        <strong>Remark:</strong> {{ $item->remark }}
                                    </div>
                                @endif

                            </div>

                        </td>


                        {{-- UNIT PRICE --}}

                        <td class="unit-price">
                            {{ $currencySymbol }}{{ number_format($sellingPrice, 2) }}
                        </td>


                        {{-- ITEM TOTALS --}}

                        <td class="order-total">

                            <table class="item-totals">
                                <tbody>
 <tr>
                                        <td class="total-label">MRP:</td>
                                        <td class="total-value">
                                            {{ $currencySymbol }}{{ number_format($mrp, 2) }}
                                        </td>
                                    </tr>
                                     <tr>
                                        <td class="total-label">Selling Price:</td>
                                        <td class="total-value">
                                            {{ $currencySymbol }}{{ number_format($sellingPrice, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="total-label">Item subtotal:</td>
                                        <td class="total-value">
                                            {{ $currencySymbol }}{{ number_format($itemSubTotal, 2) }}
                                        </td>
                                    </tr>

                                    @if($itemTax != 0)
                                        <tr>
                                            <td class="total-label">Tax:</td>
                                            <td class="total-value">
                                                {{ $currencySymbol }}{{ number_format($itemTax, 2) }}
                                            </td>
                                        </tr>
                                    @endif

                                    @if($discountAmount > 0)
                                        <tr>
                                            <td class="total-label">Promotion:</td>
                                            <td class="total-value">
                                                -{{ $currencySymbol }}{{ number_format($discountAmount, 2) }}
                                            </td>
                                        </tr>
                                    @endif

                                    <tr class="item-final-total">
                                        <td class="total-label">Order total:</td>
                                        <td class="total-value">
                                            {{ $currencySymbol }}{{ number_format($itemTotal, 2) }}
                                        </td>
                                    </tr>

                                </tbody>
                            </table>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4">No products found.</td>
                    </tr>

                @endforelse

            </tbody>
        </table>


        {{-- ORDER GRAND TOTAL --}}

        <p class="grand-total">
            Grand total:
            {{ $currencySymbol }}{{ number_format($grandTotal, 2) }}
        </p>


        {{-- THANK YOU MESSAGE --}}

        <p class="thank-you">
            <strong>
                Thanks for buying on {{ $sellerName }} Marketplace.
            </strong>

            To provide feedback for the seller please visit
            {{ rtrim(config('app.url'), '/') }}/feedback.

            To contact the seller, go to Your Orders in Your Account.
            Click the seller's name under the appropriate product.
            Then, in the "Further Information" section, click "Contact the Seller."
        </p>


        <hr class="dashed-line">


        {{-- DECLARATION LETTER --}}

        <h2 class="declaration-title">
            {{ $sellerName }} Declaration Letter
            <span>To Whomsoever It May Concern</span>
        </h2>


        <p class="declaration-label">
            {{ $customerName }} has placed the order for:
        </p>


        {{-- DECLARATION PRODUCT TABLE --}}

        <table class="declaration-items">
            <colgroup>
                <col style="width: 15%;">
                <col style="width: 85%;">
            </colgroup>

            <thead>
                <tr>
                    <th class="declaration-quantity">Quantity</th>
                    <th class="declaration-details">Product Details</th>
                </tr>
            </thead>

            <tbody>

                @foreach($items as $item)

                    @php
                        $product = $item->product ?? null;

                        $productName = $product->name
                            ?? $item->product_name
                            ?? ('Product ID: ' . ($item->product_id ?? ''));

                        $style = $product->style ?? '';

                        $combination = $item->combination ?? [];

                        if (is_string($combination)) {
                            $combination = json_decode($combination, true) ?: [];
                        }

                        if (!is_array($combination)) {
                            $combination = [];
                        }

                        $variantText = '';

                        foreach ($combination as $key => $value) {
                            $variantText .= ucfirst($key) . ': ' . $value . ', ';
                        }

                        $variantText = rtrim($variantText, ', ');
                    @endphp

                    <tr>

                        <td class="declaration-quantity">
                            {{ $item->qty ?? 0 }}
                        </td>

                        <td class="declaration-details">

                            <div class="product-name">
                                {{ $productName }}
                            </div>

                            <div class="product-meta">

                                @if($style)
                                    <div>
                                        Style: {{ $style }}
                                    </div>
                                @elseif($variantText)
                                    <div>
                                        Style: {{ $variantText }}
                                    </div>
                                @endif

                                <div>
                                    Condition: <strong>New</strong>
                                </div>

                                <div>
                                    Order item: {{ $item->id }}
                                </div>

                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>
        </table>


        {{-- CLOSING DECLARATION --}}

        <section class="closing">

            <p class="order-heading">
                Order ID: {{ $orderNumber }}
            </p>

            <div class="closing-address">
                {{ $customerName }}<br>

                {{ $shippingAddress['shipping_address'] ?? '' }}<br>

                @if(!empty($shippingAddress['shipping_landmark']))
                    {{ $shippingAddress['shipping_landmark'] }}<br>
                @endif

                {{ $shippingAddress['shipping_city'] ?? '' }}
                {{ !empty($shippingAddress['shipping_city']) && !empty($shippingAddress['shipping_state']) ? ',' : '' }}
                {{ $shippingAddress['shipping_state'] ?? '' }}
                {{ $shippingAddress['shipping_pincode'] ?? '' }}<br>

                {{ $shippingAddress['shipping_country'] ?? '' }}<br>

                @if($customerPhone)
                    Phone: {{ $customerPhone }}
                @endif
            </div>

            <p class="closing-statement">
                I hereby confirm that said goods are being purchased for my
                personal or personal use and not for re-sale. I further understand
                and agree to {{ $sellerName }} Terms and Conditions of Sale
                available on {{ config('app.url') }} on my request.
            </p>

        </section>

    </main>

@endforeach

</body>
</html>