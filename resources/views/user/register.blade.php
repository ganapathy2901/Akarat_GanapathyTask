<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>{{ isset($user) ? 'Edit' : 'Register' }} User</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <div class="container">
        <h2>{{ isset($user) ? 'Edit' : 'Register' }} user</h2>
        <form method="POST" action="{{ isset($user) ? url('user/update/' . $user->id) : url('user/store') }}">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" value="{{ old('password') }}">
            </div>

            <button type="submit">{{ isset($user) ? 'Update' : 'Register' }}</button>
        </form>

        <a class="back-link" href="{{ route('/') }}">← Back</a>
    </div>
</body>
</html>
