<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #111;
        }
        .header p {
            margin: 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            color: #444;
        }
        tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .empty-col {
            background-color: #f4f4f4;
            width: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        @if($description)
            <p>{{ $description }}</p>
        @endif
        <p>Generated Date: {{ $generatedDate }} | Total Records: {{ count($data) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>IC</th>
                <th>Matric</th>
                <th>Course / Program</th>
                <th>Faculty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    <td>{{ $row['no'] }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['ic'] }}</td>
                    <td>{{ $row['matric'] }}</td>
                    <td>{{ $row['course'] }}</td>
                    <td>{{ $row['faculty'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>