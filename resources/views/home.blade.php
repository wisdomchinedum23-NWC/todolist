@extends('extend.wrapper')

@section('content')

<div class="max-w-5xl mx-auto mt-10 bg-white rounded-xl shadow-lg overflow-hidden">

    <div class="bg-blue-600 px-6 py-4">
        <h2 class="text-2xl font-bold text-white">
            Todo Activities
        </h2>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                        Activity
                    </th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                        Action
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @if(count($datas) > 0)

                    @foreach($datas as $data)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                {{ $data->id }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $data->name }}
                            </td>

                            <td class="px-6 py-4 text-center space-x-2">

                                <a href="/edit/{{ $data->id }}"
                                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                    Edit
                                </a>

                                <a href="/delete/{{ $data->id }}"
                                   class="inline-block bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    @endforeach

                @else

                    <tr>
                        <td colspan="3" class="px-6 py-6 text-center text-gray-500">
                            No activities found.
                        </td>
                    </tr>

                @endif

            </tbody>

        </table>
    </div>

</div>

  <form action="/" method="POST" class="w-full max-w-md">
        @csrf

        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

            <div class="bg-blue-600 text-white py-5">
                <h1 class="text-3xl font-bold text-center">
                    TODO LIST
                </h1>
            </div>

            <div class="p-6 space-y-4">
                <label for="name" class="block text-gray-700 font-semibold">
                    Add Activity
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    placeholder="Enter your activity..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold"
                >
                    ADD
                </button>
            </div>

            <div class="bg-gray-100 text-center py-4 text-gray-600">
                Thanks for your patronage
            </div>

        </div>
    </form>

@endsection