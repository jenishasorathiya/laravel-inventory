<!DOCTYPE html>
<html>
<head>
    <title>Stock Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Sales Report</h2>

    <table>
        <thead>
            <tr>
                <th>Category Name</th>
                <th>Total Products</th>
                <th>Total Stock</th>
                <th>Total Sales</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report as $key => $data)
                <tr>
                    <td>{{ $data['name'] }}</td>
                    <td>{{ $data['total_products'] }}</td>
                    <td>{{ $data['total_stock'] }}</td>
                    <td>{{ number_format($data['total_sales'] ) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th> Grand total: </th>
                <th>{{ collect($report)->sum('total_products') }}</th>
                <th>{{ collect($report)->sum('total_stock') }}</th>
                <th>₹ {{ number_format(collect($report)->sum('total_sales')) }}</th>
            </tr>
        </tfoot>
    </table>

</body>
</html>
