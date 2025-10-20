@extends('layouts.app')
@section('content')
<h1 class="text-3xl font-bold">Admin Dashboard</h1>
<p>Welcome, {{ auth()->user()->name }}</p>
@endsection


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Admin Panel</h1>
    <p>Welcome {{ auth()->user()->name }}</p>
    <a href="/logout">Logout</a>
</body>
</html>
