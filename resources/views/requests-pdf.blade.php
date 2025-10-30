<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Blood Requests Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Blood Requests Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Hospital</th>
                <th>Blood Group</th>
                <th>Urgency</th>
                <th>Status</th>
                <th>Date</th>
                <th>Requested By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->patient_name }}</td>
                    <td>{{ $req->hospital }}</td>
                    <td>{{ $req->blood_group }}</td>
                    <td>{{ ucfirst($req->urgency) }}</td>
                    <td>{{ ucfirst($req->status) }}</td>
                    <td>{{ $req->needed_date }}</td>
                    <td>{{ $req->user->name ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
