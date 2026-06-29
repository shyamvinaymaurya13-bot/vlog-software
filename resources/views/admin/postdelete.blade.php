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
                        <h1>post id: </h1>{{ $post->id }}
                        <form action="{{ route('admin.postdelete', $post->id) }}" method="POST">
                            @csrf
                            <input type="text" name="id" placeholder="Enter Post id here! " required><br><br>

                            <button style="border: 1px solid blue; text-align:center; padding:10px;">delete
                                post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
