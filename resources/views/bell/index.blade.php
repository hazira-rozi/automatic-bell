<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Automatic School Bell</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function playSound(file) {
            const audio = new Audio('/sounds/' + file);
            audio.play();
        }

        function checkBell() {
            const now = new Date();
            const current = now.getHours().toString().padStart(2, '0') + ':' +
                            now.getMinutes().toString().padStart(2, '0');

            document.querySelectorAll('[data-time]').forEach(row => {
                if (row.dataset.time === current) {
                    playSound(row.dataset.sound);
                }
            });
        }

        setInterval(checkBell, 1000 * 30); // check every 30s
    </script>
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="text-center mb-3">🔔 Automatic School Bell</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('bell.store') }}" class="row g-2 mb-3">
        @csrf
        <div class="col-md-4">
            <input type="text" name="label" class="form-control" placeholder="Event name" required>
        </div>
        <div class="col-md-3">
            <input type="time" name="time" class="form-control" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="sound" class="form-control" placeholder="sound.mp3" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Add</button>
        </div>
    </form>

    <a href="{{ route('bell.updateAzan') }}" class="btn btn-warning mb-3">⏰ Update Azan Automatically</a>

    <table class="table table-striped bg-white shadow-sm">
        <thead>
            <tr>
                <th>Label</th>
                <th>Time</th>
                <th>Sound</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
                <tr data-time="{{ $event->time }}" data-sound="{{ $event->sound }}">
                    <td>{{ $event->label }}</td>
                    <td>{{ $event->time }}</td>
                    <td>{{ $event->sound }}</td>
                    <td>
                        <form method="POST" action="{{ route('bell.destroy', $event->id) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
