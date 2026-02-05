<!DOCTYPE html>
<html>
<head>
    <title>Reservation Confirmed</title>
</head>
<body>
    <h1>Hello, {{ $reservation->user->name }}</h1>
    <p>Your reservation for <strong>{{ $reservation->book->title }}</strong> has been confirmed.</p>
    <p>Status: {{ $reservation->status }}</p>
    <p>Thank you!</p>
</body>
</html>
