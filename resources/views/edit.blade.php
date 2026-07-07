@extends('extend.wrapper')

@section('content')

      <form action="/edit/{{ $id }}" method="POST" class="w-full max-w-md">
        @csrf

        <div class="bg-white rounded-xl shadow-xl overflow-hidden">

            <div class="bg-green-600 py-5">
                <h1 class="text-3xl font-bold text-center text-white">
                    EDIT LIST
                </h1>
            </div>

            <div class="p-6 space-y-4">

                <label for="edit-name" class="block text-gray-700 font-semibold">
                    Edit Activity
                </label>

                <input
                    type="text"
                    id="edit-name"
                    name="edit-name"
                    value="{{ $name }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                >

                <input
                    type="hidden"
                    name="edit-id"
                    value="{{ $id }}"
                >

                <button
                    type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300"
                >
                    UPDATE
                </button>

            </div>

            <div class="bg-gray-100 py-4 text-center text-gray-600">
                May take a minute to reflect
            </div>

        </div>

    </form>

@endsection