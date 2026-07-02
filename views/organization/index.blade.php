@extends('layouts.app')

@section('title','Organization')

@section('header')
    <h1 class="text-center text-4xl font-bold text-purple-600">Organization</h1>
@endsection

@section('content')
    <div class="container mx-auto mt-6">
        <table class="table w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($organizations as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
