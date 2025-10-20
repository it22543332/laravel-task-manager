@extends('layouts.app')
@section('content')
<h1 class="text-3xl font-bold">User Dashboard</h1>
<p>Welcome, {{ auth()->user()->name }}</p>
@endsection


<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>You are logged in as a regular user ✅</p>
    <a href="/logout">Logout</a>
</body>
</html>
