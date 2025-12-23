<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Update User</h1>

    <form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method("PUT")
    <input type="text" name="name" placeholder="Name" value="{{$user->name}}">
    <input type="text" name="email" placeholder="email" value="{{$user->email}}">
    <input type="text" name="password" placeholder="password" >
    <button type="submit">Save</button>
    </form>

</body>
</html>
