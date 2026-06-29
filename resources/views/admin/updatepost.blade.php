@extends('layouts.app')
@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">


                    @if (session('status'))
                        <div style="background: lightgreen;" class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    <div class="p-6 text-gray-900 text-center" style="border: 1px solid blue">
                        <form action="{{ route('admin.postupdate',$post->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="text" name="title" value="{{ $post->title }}"><br><br>
                            <textarea style="height: 300px; width:300px;" name="description">{{ $post->description }}</textarea><br><br>
                            <label style="background:lightgreen;">Old Image</label>
                            <img src="{{ asset('img/' . $post->image) }}" alt="{{ $post->image }}"
                                style="height: 100px; width:100px; margin-left:450px; margin-bottom:20px;">
                            <label style="background:lightgreen;">New Image</label>
                            <input type="file" name="image"><br><br>
                            <button style="border: 1px solid blue; text-align:center; padding:10px;">update
                                post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
