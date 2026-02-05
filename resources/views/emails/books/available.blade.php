<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: white;
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }
        .book-info {
            background-color: #f0f0f0;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #4CAF50;
        }
        .cta-button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📚 Book Now Available!</h2>
        </div>
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            
            <p>Great news! The book you were waiting for has been returned and is now available for reservation.</p>
            
            <div class="book-info">
                <h3>{{ $book->title }}</h3>
                <p><strong>Author:</strong> {{ $book->author }}</p>
                <p><strong>Description:</strong> {{ $book->description }}</p>
            </div>
            
            <p>Your queue status has been automatically converted to a reservation. You can now pick up the book!</p>
            
            <p>Please visit the library to collect your reserved book.</p>
            
            <a href="{{ url('/reservations') }}" class="cta-button">View My Reservations</a>
            
            <p style="margin-top: 20px; color: #666; font-size: 14px;">
                If you no longer need this book, please return it so others in the queue can access it.
            </p>
        </div>
    </div>
</body>
</html>
