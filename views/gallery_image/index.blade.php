@extends('layouts.app')

@section('title','Gallery Images')

@section('header')
    <h1 class="text-center text-4xl font-bold text-blue-600">Gallery Images</h1>
@endsection

@section('content')
    <div class="container mx-auto mt-6">
        <table class="table w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th>ID</th>
                    <th>Gallery</th>
                    <th>Image</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gallery_images as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->gallery->name }}</td>
                    <td><img src="{{ asset($item->image_path) }}" width="100"></td>
                    <td>{{ $item->description }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
