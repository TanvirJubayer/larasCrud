<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>Users List</h1>

    <a href="{{ route('users.create') }}">Create User</a>



    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>name</th>
                <th>Email</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
             @forelse ($users as $user )
             <tr>
                <th>{{$user->id}}</th>
                <th>{{$user->name}}</th>
                <th>{{$user->email}}</th>
                <th>
                    <a href="{{route("users.edit", $user->id)}}"> <button>Edit</button>  </a>

                    <form action="{{route("users.destroy", $user->id)}}" method="POST">
                        @csrf
                        @method("delete")
                        <button>Delete</button>
                    </form>

                </th>

              </tr>
             @empty
                <tr>
                <th></th>
                <th> User Not Found </th>
                <th></th>
            </tr>
             @endforelse

        </tbody>
    </table>


</body>

</html>
