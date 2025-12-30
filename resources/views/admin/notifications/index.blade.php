@extends('layouts.admin')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">Send System Notification</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.notifications.send') }}">
        @csrf

        <label class="block mb-2 font-semibold">Message</label>
        <textarea name="message" class="w-full border p-2 rounded" required></textarea>

        <label class="block mt-4 mb-2 font-semibold">Type</label>
        <select name="type" class="w-full border p-2 rounded">
            <option value="success">Success</option>
            <option value="info">Info</option>
            <option value="warning">Warning</option>
            <option value="error">Error</option>
        </select>

        <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">
            Send Notification
        </button>
    </form>

</div>
@endsection
