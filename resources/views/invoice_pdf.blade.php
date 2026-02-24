<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Invoice PDF</title>
    <style>
        body {
            font-family: sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .company {
            font-size: 20px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        .status {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="company">Quest Global Technologies Ltd.</div>
        <div>Invoice ID: {{ $invoice->id }}</div>
        <div>Date: {{ $invoice->invoice_date->format('Y-m-d') }}</div>
    </div>

    <table>
        <tr>
            <th>Customer Name</th>
            <td>{{ $invoice->customer_name }}</td>
        </tr>
        <tr>
            <th>Customer Email</th>
            <td>{{ $invoice->customer_email }}</td>
        </tr>
        <tr>
            <th>Total Amount</th>
            <td>{{ number_format($invoice->total_amount, 2) }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td class="status">{{ $invoice->status }}</td>
        </tr>
    </table>

</body>

</html>