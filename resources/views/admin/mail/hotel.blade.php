

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Career Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .content {
            margin-top: 20px;
        }
        .content p {
            font-size: 16px;
            line-height: 1.6;
        }
        .content table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .content th, .content td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .content th {
            background-color: #f1f1f1;
            color: #555;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #888;
        }
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>{{ env('APP_NAME') }} -Hotel Enquiry Details</h2>
        </div>

        <div class="content">
            <p><strong>Dear Admin,</strong></p>
            <p>You have received a new enquiry from <strong>{{ $name ?? '' }}</strong>.</p>

            <table>
                <tr>
                    <th>Full Name</th>
                    <td>{{ $name ?? '' }}</td>
                </tr>
                <tr>
                    <th> Email </th>
                    <td>{{ $email ?? '' }}</td>
                </tr>
                <tr>
                    <th>Phone Number</th>
                    <td>{{ $phone ?? '' }}</td>
                </tr>
                <tr>
                    <th>Location</th>
                    <td>{{ $location ?? '' }}</td>
                </tr>
                <tr>
                    <th>Checkin Date</th>
                    <td>{{ $checkin_date ?? '' }}</td>
                </tr>
                <tr>
                    <th>Checkout Date</th>
                    <td>{{ $checkout_date ?? '' }}</td>
                </tr>
                <tr>
                    <th>Adult</th>
                    <td>{{ $adult ?? '' }}</td>
                </tr>
                <tr>
                    <th>Child</th>
                    <td>{{ $child ?? '' }}</td>
                </tr>
                <tr>
                    <th>Room Type</th>
                    <td>{{ $room_type ?? '' }}</td>
                </tr>

                <tr>
                    <th>Enquiry For</th>
                    <td>{{ $booking_title ?? '' }}</td>
                </tr>
                <tr>
                    <th>Page url</th>
                    <td>{{ $page_url ?? '' }}</td>
                </tr>
                <tr>
                    <th>Message</th>
                    <td>{!! $enq_message ?? '' !!}</td>
                </tr>

                <tr>
                    <th>Submitted At</th>
                    <td>{{ \Carbon\Carbon::now()->format('d-m-Y h:i A') }}</td>
                </tr>

            </table>

            <h4>Kind regards,</p>
            <h6>{{ env('APP_NAME') }} Team</p>
        </div>

        <div class="footer">
            <p>This email was sent by {{ env('APP_NAME') }}.</p>
            <p>&copy; {{ date('Y') }} {{ env('APP_NAME') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>


