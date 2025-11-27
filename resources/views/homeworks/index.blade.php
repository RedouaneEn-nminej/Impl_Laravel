<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HomeWork</title>
</head>
<body>
    @foreach ($homeworks as $hm )
        <div>
            <h2>{{ $hm->title }}</h2>
            <p>{{ $hm->description }}</p>
            <p>Due Date: {{ $hm->due_date }}</p>
        </div>
        
    @endforeach
</body>
</html>