<!DOCTYPE html>
<html>
<head>
    <title>Messages Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 30px auto;
            background-color: #fff;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        h1, h2 {
            text-align: center;
            color: #333;
        }

        form p {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        input[type="text"], textarea {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #218838;
        }

        .success-message {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error-message {
            color: #721c24;
            font-size: 13px;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

    </style>
</head>
<body>
<div class="container">
    <h1>Send a Message</h1>

    <!-- Сообщение об успехе -->
    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <!-- Форма -->
    <form action="{{ route('messages.store') }}" method="POST">
        @csrf
        <p>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" value="{{ old('email') }}">
            @error('email') <span class="error-message">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="message">Message:</label>
            <textarea name="message" id="message" rows="4">{{ old('message') }}</textarea>
            @error('message') <span class="error-message">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Send</button>
    </form>

    <h2>All Messages</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Created At</th>
        </tr>
        @foreach($messages as $msg)
            <tr>
                <td>{{ $msg->name }}</td>
                <td>{{ $msg->email }}</td>
                <td>{{ $msg->message }}</td>
                <td>{{ $msg->created_at }}</td>
            </tr>
        @endforeach
    </table>
</div>
</body>
</html>
