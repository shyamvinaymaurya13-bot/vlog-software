@extends('layouts.app')
@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if (session('status'))
                    <div style="background: lightgreen;" class="alert alert-success">{{ session('status') }}</div>
                @endif
                <div class="p-6 text-gray-900 text-center" style="border: 1px solid blue">
                    <form action="{{ route('admin.createpost') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="title" placeholder="Enter Post Title here!"><br><br>
                        <textarea style="height: 300px; width:300px;" name="description">write post here!</textarea><br><br>
                        <input type="file" name="image"><br><br>
                        <button style="border: 1px solid blue; text-align:center; padding:10px;">add post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
