<!DOCTYPE html>
<html>

<head>
    <title>Receipt #{{ $customer->id }}</title>
    <style>
        /* Thermal Printer Style */
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .dotted-line {
            border-top: 1px dotted #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .fw-bold {
            font-weight: bold;
        }

        @media print {
            @page {
                margin: 0;
            }

            body {
                margin: 0.5cm;
            }
        }
    </style>
</head>

<body>
    <div class="text-center">
        <h3>CARSHOP</h3>
        <p>Customer ID: #{{ $customer->id }}</p>
    </div>

    <div class="dotted-line"></div>

    <div class="receipt-container">
        <div class="text-center">
            <h5>CONSOLIDATED RECEIPT</h5>
            <p>Customer: {{ $customer->name ?? 'N/A' }}</p>
        </div>

        <div class="dotted-line"></div>

        <table>
            <thead>
                <tr>
                    <th align="left">Date</th>
                    <th align="center">Qty</th>
                    <th align="right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                    <td align="center">{{ $sale->qty }}</td>
                    <td align="right">${{ number_format($sale->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="dotted-line"></div>

        {{-- Use sum() to get the total of all rows in the collection --}}
        <div class="d-flex justify-content-between fw-bold">
            <span>TOTAL DUE:</span>
            <span>${{ number_format($sales->sum('total'), 2) }}</span>
        </div>
    </div>

    <div class="text-center" style="margin-top: 20px;">
        <p>THANK YOU!</p>
    </div>

    <script type="text/javascript">
        window.onload = function() {
            window.print();
            
            // This event closes the tab once printing is done or cancelled
            window.onafterprint = function() {
                window.close();
            };
        };
    </script>
</body>

</html>