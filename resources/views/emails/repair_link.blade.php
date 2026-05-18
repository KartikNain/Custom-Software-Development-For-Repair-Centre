<!DOCTYPE html>
<html>
<head>
    <title>Repair Details</title>
</head>
<body>
    <p>Dear {{ $customerName }},</p>
    <p>Please click the link below to view your repair details:</p>

    <p>
        <a href="{{ $repairLink }}" target="_blank">View Repair Details</a>
    </p>

    <p>Thank you!</p>
</body>
</html>
