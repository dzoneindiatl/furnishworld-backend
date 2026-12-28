<!DOCTYPE html>
<html lang="en" style="box-sizing: border-box; background: #e8e8e8;">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="favicon.png" type="image/x-icon">
    <link rel="icon" href="favicon.png" type="image/x-icon">
    <title>Tax Invoice</title>
</head>

<body style="box-sizing: border-box; margin-left: auto; margin-right: auto; padding: 0; color: #171717; font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.18;">
    @php
        $bAddress = json_decode($order->billing_address);
        $sAddress = json_decode($order->shipping_address);
    @endphp
    <main class="invoice" aria-label="Tax invoice" style="box-sizing: border-box; width: 100%; max-width: 742px; min-height: 863px; margin: 0 auto; background: #fff; box-shadow: 0 1px 9px rgb(0 0 0 / 16%);">
    <header class="invoice-header" style="box-sizing: border-box; width: 100%; height: 102px;">
      <table role="presentation" style="box-sizing: border-box; width: 100%; border-collapse: collapse; table-layout: fixed;">
        <tr>
          <td aria-label="https://furnishworlds.com/" style="box-sizing: border-box; width: 30%; padding: 0 0 0 2px; vertical-align: top; text-align: left;">
            <img src="https://furnishworlds.com/uploads/settings/SEP2026/1789215045-settings.png" style="box-sizing: border-box; display: block; width: 200px; max-width: 100%;" alt="logo">
          </td>
          <td style="box-sizing: border-box; width: 70%; padding: 5px 0 0; vertical-align: top; text-align: right; font-size: 20px; line-height: 1.3;">
            <strong>Tax Invoice/Bill of Supply/Cash Memo</strong><br>
            <span>(Duplicate for Transporter)</span>
          </td>
        </tr>
      </table>
    </header>
    
    <section class="address-grid" style="box-sizing: border-box; width: 100%; min-height: 258px;">
      <table role="presentation" style="box-sizing: border-box; width: 100%; border-collapse: collapse; table-layout: fixed;">
        <tr>
          <td style="box-sizing: border-box; width: 50%; padding: 22px 10px 0 0; vertical-align: top;">
        <strong>Sold By :</strong>
        <div>Furnish worlds</div><br/>
        <div class="seller-address" style="box-sizing: border-box; width:80%;" >
            <span>{{ $supplySetting->address }}<br/>
            <span>Phone No: {{ $phone_number }}</span></p>
        </div>
        <div class="seller-ids" style="box-sizing: border-box; margin-top: 14px;">
          <div><strong>PAN No:</strong> {{ !empty($PAN) ? $PAN :''  }}</div>
          <div><strong>GST Registration No:</strong> {{ !empty($GSTIN) ? $GSTIN :''  }}</div>
        </div>
          </td>
          <td style="box-sizing: border-box; width: 50%; padding: 10px 0 0 10px; vertical-align: top; text-align: right;">
        <div class="address-block" style="box-sizing: border-box; line-height: 1.2;">
          <strong style="box-sizing: border-box; display: block;">Billing Address :</strong>
          <div>{{ $bAddress->billing_customer_name }}</div>
          <div>{{ $bAddress->billing_address }} {{ $bAddress->billing_landmark }}</div>
          <div>{{ $bAddress->billing_city }}, {{ $bAddress->billing_state }}, {{ $bAddress->billing_pincode }}</div>
          <div>{{ $bAddress->billing_country }}</div>
          <div>{{ $bAddress->billing_phone}}</div>
        </div>
        <div class="address-block shipping" style="box-sizing: border-box; line-height: 1.2; margin-top: 20px;">
          <strong style="box-sizing: border-box; display: block;">Shipping Address:</strong>
          <div>{{ $sAddress->shipping_customer_name }}</div>
          <div>{{ $sAddress->shipping_address }} {{ $sAddress->shipping_landmark }}</div>
          <div>{{ $sAddress->shipping_city }}, {{ $sAddress->shipping_state }}, {{ $sAddress->shipping_pincode }}</div>
          <div>{{ $sAddress->shipping_country }}</div>
          <div>{{ $sAddress->shipping_phone}}</div>
        </div>
          </td>
        </tr>
      </table>
    </section>
    <section class="invoice-meta" aria-label="Order and invoice details" style="box-sizing: border-box; min-height: 69px; padding: 0px 4px 12px;">
      <table role="presentation" style="box-sizing: border-box; width: 100%; border-collapse: collapse; table-layout: fixed;">
        <tr>
          <td class="order-meta" style="box-sizing: border-box; width: 50%; padding: 0; vertical-align: top; text-align: left;">
            <div><strong>Order Number:</strong> {{ !empty($supplySetting->order_prefix) ? $supplySetting->order_prefix . '/' : '' }}{{ $order->order_number }}</div>
            <div><strong>Order Date:</strong> {{ $order?->created_at?->format('d.m.Y') }}</div>
          </td>
          <td class="invoice-meta-right" style="box-sizing: border-box; width: 50%; padding: 0; vertical-align: top; text-align: right;">
            <div><strong>Invoice Number :</strong> {{ $supplySetting->invoice_number }}/{{ $order->id }}</div>
            <div><strong>Invoice Date :</strong> {{ $order?->created_at?->format('d.m.Y') }}</div>
          </td>
        </tr>
      </table>
    </section>
    @php
    $supplyState = strtolower($supplySetting->state->name ?? '');
    $shippingState = strtolower($sAddress->shipping_state ?? '');
    @endphp
    <div class="table-scroll" style="box-sizing: border-box; width: 100%; overflow-x: auto;">
      <table class="items" style="box-sizing: border-box; width: 100%; min-width: 650px; border-collapse: collapse; table-layout: fixed; font-size: 10px; line-height: 1.1;">
        <colgroup>
          <col class="col-sl" style="width: 3%;">
          <col class="col-description" style="width: 43%;">
          <col class="col-price" style="width: 8%;">
          <col class="col-discount" style="width: 8%;">
          <col class="col-qty" style="width: 3%;">
          <col class="col-net" style="width: 9%;">
          <col class="col-rate" style="width: 4%;">
          <col class="col-tax-type" style="width: 4%;">
          <col class="col-tax" style="width: 8%;">
          <col class="col-total" style="width: 10%;">
        </colgroup>
        <thead>
          <tr>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Sl.<br>No.</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Description</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Unit<br>Price<br>(Rs)</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Qty</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Discount<br>(Rs)</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Net<br>Amount<br>(Rs)</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Taxable<br>Amount<br>(Rs)</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Tax<br>Rate</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Tax<br>Type</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Tax<br>Amount<br>(Rs)</th>
            <th style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; background: #f3f3f3; text-align: left; vertical-align: middle;">Total<br>Amount<br>(Rs)</th>
          </tr>
        </thead>
        <tbody>
            @php
        // Initialize all totals
        $taxPrice = 0;
        $cgstTaxTotal = 0;
        $sgstTaxTotal = 0;
        $igstTaxTotal = 0;

        $cgstTax = 0;
        $sgstTax = 0;
        $igstTax = 0;

        $discount = 0;
        $mrpPrice = 0;
        $mrpPriceQty = 0;
        $taxableAmount = 0;
        $totalcoup = 0;

        $finaltotalamount = 0;
        $grossamount = 0;

        $totalvarintprice = 0;
        $totalvaritionsellingprice = 0;
        $totaldiscountvarint = 0;
        $totalQty = 0;

        $serialNumber = 1;

        $supplyState = strtolower(trim($supplySetting->state->name ?? ''));
        $shippingState = strtolower(trim($sAddress->shipping_state ?? ''));

        $isSameState = ($supplyState === $shippingState);
    @endphp

    @if (!empty($checkout_data))
        @foreach ($checkout_data as $checkout)
            
        @php
            // Product details
            $prname = $checkout['product']['name'] ?? '';
            $prsku = $checkout['product']['sku'] ?? '';
            
            $categorHSN = $checkout['product']->mainChildCategory?->hsn
                                    ?? $checkout['product']->mainSubCategory?->hsn
                                    ?? $checkout['product']->mainCategory?->hsn
                                    ?? null;

            $prhsn = $checkout['product']['hsn'] ? $checkout['product']['hsn'] : $categorHSN;

            $varitions = getProductVariantSku(
                $checkout['product_variant_combination_id'] ?? null
            );

            $varitionsku = $varitions->sku ?? '';

            // GST percentage
            $textpreset = (float) ($checkout['itemTax']['tax_val'] ?? 0);

            // Price and quantity
            $varitionprice = is_numeric($varitions->price ?? null)
                ? (float) $varitions->price
                : 0;
            
            $qty = is_numeric($checkout['qty'] ?? null)
                ? (int) $checkout['qty']
                : 0;
                
            $varitionselling_price = is_numeric($varitions->selling_price ?? null)
                ? (float) $varitions->selling_price
                : 0;
                
            
            // Product discount
            $discount = ($varitionprice - $varitionselling_price) * $qty;

            $netAmount = $varitionselling_price * $qty;
            // Taxable amount before GST

            // Calculate GST amount using GST percentage
            $rowTaxableAmount = ($varitionselling_price * $qty) / (1 + ($textpreset / 100));
            $checkoutTax = ($varitionselling_price * $qty) - $rowTaxableAmount;
            
/*            
            // Calculate CGST, SGST and IGST
            if ($isSameState) {

                // Intra-state: CGST + SGST
                $cgstTaxPrice = $checkoutTax / 2;
                $sgstTaxPrice = $checkoutTax / 2;
                $igstTaxPrice = 0;

                $cgstTaxTotal += $cgstTaxPrice;
                $sgstTaxTotal += $sgstTaxPrice;

                $cgstTax += $cgstTaxPrice;
                $sgstTax += $sgstTaxPrice;

            } else {

                // Inter-state: IGST
                $cgstTaxPrice = 0;
                $sgstTaxPrice = 0;
                $igstTaxPrice = $checkoutTax;

                $igstTaxTotal += $igstTaxPrice;
                $igstTax += $igstTaxPrice;
            }
*/
            // Product total including GST
            $rowTotal = ($rowTaxableAmount + $checkoutTax);

            // Accumulate totals
            $totalvarintprice += ($varitionprice * $qty);
            $totalvaritionsellingprice += ($varitionselling_price * $qty);

            $totaldiscountvarint += $discount;
            $totalQty += $qty;

            $taxableAmount += $rowTaxableAmount;
            $taxPrice += $checkoutTax;

            $grossamount += ($varitionselling_price * $qty);
            $finaltotalamount += $rowTotal;

            $totalcoup += (float) ($checkout['discount_amount'] ?? 0);

            $mrpPrice += (float) ($checkout['mrp'] ?? 0) * $qty;
            $mrpPriceQty = (float) ($checkout['mrp'] ?? 0);

            // Product variation
            $checkoutvarition = !empty($checkout['combination'])
                ? json_decode($checkout['combination'], true)
                : [];

            if (!is_array($checkoutvarition)) {
                $checkoutvarition = [];
            }
        @endphp

            <tr class="product-row">
                <td class="center"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; text-align: left; width:5%;">
                    {{ $serialNumber++ }}
                </td>

                <td class="description"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; overflow-wrap: anywhere; text-align: left; width:50%;">

                    {{ $prname }}<br>

                    @foreach ($checkoutvarition as $key => $value)
                        {{ ucfirst($key) }}: {{ $value }},
                    @endforeach

                    <br>

                    SKU: {{ $varitionsku }},
                    Tax: {{ $textpreset }} %,
                    HSN: {{ $prhsn }}
                </td>

                <td class="number"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap; text-align: left; width:10%;">
                    {{ number_format($varitionprice, 2) }}
                </td>
                
                <td class="center"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;  text-align: left; width:5%;">
                    {{ $qty }}
                </td>

                <td class="number"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap; text-align: left; width:10%;">
                    -{{ number_format($discount, 2) }}
                </td>

                <td class="number"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;  text-align: left; width:10%;">
                    {{ number_format($netAmount, 2) }}
                </td>
                
                <td class="number"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap; text-align: left; width:10%;">
                    {{ number_format($rowTaxableAmount, 2) }}
                </td>

                <td class="center"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;  text-align: left; width:7%;">
                    {{ $textpreset }}%
                </td>

                <td class="center"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;  text-align: left; width:15%;">
                    {{ $isSameState ? 'CGST/SGST' : 'IGST' }}
                </td>

                <td class="number"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap; text-align: left; width:10%;">
                    {{ number_format($checkoutTax, 2) }}
                </td>

                <td class="number"
                    style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap; text-align: left; width:10%;">
                    {{ number_format($rowTotal, 2) }}
                </td>
            </tr>

        @endforeach
    @endif

    {{-- Grand Total --}}
    <tr class="total-row">

        <td colspan="3"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;">
            <strong>TOTAL:</strong>
        </td>

        <td class="center"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; text-align: center;">
            <strong>{{ $totalQty }}</strong>
        </td>
        
        <td colspan="2" class="number"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;">
            <strong>
                -{{ number_format($totaldiscountvarint, 2) }}
            </strong>
        </td>

        <td class="number"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;">
            <strong>
                {{ number_format($taxableAmount, 2) }}
            </strong>
        </td>

        <td colspan="2"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;">
        </td>

        <td class="number"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap;">
            <strong>
                {{ number_format($taxPrice, 2) }}
            </strong>
        </td>

        <td class="number"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap;">
            <strong>
                {{ number_format($grossamount, 2) }}
            </strong>
        </td>

    </tr>
    <tr class="total-row">

        <td colspan="10"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;">
            <strong>Coupon Discount:</strong>
        </td>
        <td class="number"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap;">
            <strong>
                {{ number_format($checkout['discount_amount'] ?? 0, 2) }}
            </strong>
        </td>
    </tr> 
    <tr class="total-row">

        <td colspan="10"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle;">
            <strong>Net Payable:</strong>
        </td>
        <td class="number"
            style="box-sizing: border-box; border: 1px solid #444; padding: 4px 3px; vertical-align: middle; white-space: nowrap;">
            <strong>
                {{ number_format($grossamount - ($checkout['discount_amount'] ?? 0), 2) }}
            </strong>
        </td>
    </tr>  
        </tbody>
      </table>
    </div>
    @php
    if (!function_exists('numberToWords')) {
        function numberToWords($number)
        {
            $ones = [
                '', 'One', 'Two', 'Three', 'Four', 'Five',
                'Six', 'Seven', 'Eight', 'Nine', 'Ten',
                'Eleven', 'Twelve', 'Thirteen', 'Fourteen',
                'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen',
                'Nineteen'
            ];

            $tens = [
                '', '', 'Twenty', 'Thirty', 'Forty',
                'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'
            ];

            $number = (int) $number;

            if ($number < 20) {
                return $ones[$number];
            }

            if ($number < 100) {
                return $tens[(int) ($number / 10)] .
                    (($number % 10) ? ' ' . $ones[$number % 10] : '');
            }

            if ($number < 1000) {
                return $ones[(int) ($number / 100)] . ' Hundred' .
                    (($number % 100) ? ' ' . numberToWords($number % 100) : '');
            }

            foreach ([10000000 => 'Crore', 100000 => 'Lakh', 1000 => 'Thousand'] as $value => $label) {
                if ($number >= $value) {
                    return numberToWords((int) ($number / $value)) . ' ' . $label .
                        (($number % $value) ? ' ' . numberToWords($number % $value) : '');
                }
            }

            return '';
        }
    }

    $amount = round((float) ($finaltotalamount ?? 0) * 100) / 100;
    $rupees = (int) floor($amount);
    $paise = (int) round(($amount - $rupees) * 100);

    if ($paise === 100) {
        $rupees++;
        $paise = 0;
    }

    $words = numberToWords($rupees) . ' Rupees';

    if ($paise > 0) {
        $words .= ' and ' . numberToWords($paise) . ' Paise';
    }

    $words .= ' Only';
@endphp

    <section class="amount-words" style="box-sizing: border-box; display: flex; flex-direction: column; gap: 2px; min-height: 49px; padding: 5px 4px; border: 1px solid #444;border-top:none; font-size: 16px;">
      <strong>Amount in Words:</strong>
      <strong>{{ $words }}</strong>
    </section>

    <section class="signature" style="box-sizing: border-box; min-height: 104px; border: 1px solid #444; border-top: 0;">
      <table role="presentation" style="box-sizing: border-box; width: 100%; height: 102px; border-collapse: collapse; table-layout: fixed;">
        <tr>
          <td style="box-sizing: border-box; width: 100%; padding: 8px 7px 9px; text-align: right; vertical-align: top; font-size: 16px;">
            <strong>For Vimal Handicraft:</strong>
            <div class="signature-mark" style="box-sizing: border-box; width: 190px; height: 35px; margin: 1px 0 1px auto; text-align: center;">
              <img src="<?php echo env('WEBSITE_URL'); ?>uploads/signatures/<?php echo $supplySetting->signature; ?>" style="box-sizing: border-box; width: 100%; height: 100%; object-fit: contain;">
            </div>
            <strong class="authorized">Authorized Signatory</strong>
          </td>
        </tr>
      </table>
    </section>

    <footer class="payment-details" style="box-sizing: border-box; width: 100%; margin-top: 18px; border: 1px solid #444; font-size: 9px; line-height: 1.15;">
      <table role="presentation" style="box-sizing: border-box; width: 100%; border-collapse: collapse; table-layout: fixed;">
        <tr>
          <td style="box-sizing: border-box; width: 38%; padding: 7px 6px; border-right: 1px solid #444; vertical-align: top; overflow-wrap: anywhere;">
            <strong>Payment Transaction ID:</strong><br>
            <span>{{ $order->transaction_id }}</span>
          </td>
          <td style="box-sizing: border-box; width: 25%; padding: 7px 6px; border-right: 1px solid #444; vertical-align: top; overflow-wrap: anywhere;">
            <strong>Date &amp; Time:</strong><br>
            <span>{{ $order?->created_at?->format('d/m/Y') }}, {{ $order?->created_at?->format('h:i:s') }} hrs</span>
          </td>
          <td style="box-sizing: border-box; width: 17%; padding: 7px 6px; border-right: 1px solid #444; vertical-align: top; overflow-wrap: anywhere;">
            <strong>Invoice Value:</strong><br>
            <span>Rs{{ number_format($finaltotalamount ?? 0, 2) }}</span>
          </td>
          <td style="box-sizing: border-box; width: 20%; padding: 7px 6px; vertical-align: top; overflow-wrap: anywhere;">
            <strong>Mode of Payment:</strong><br>
            <span>{{ $order->payment_method }}</span>
          </td>
        </tr>
      </table>
    </footer>
    </main>
</body>
</html>
