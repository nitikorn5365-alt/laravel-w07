@extends('layouts.app')

@section('title', 'Staff Detail')

@section('header')
<div class="flex items-center justify-between gap-4">
  <h1 class="text-2xl md:text-3xl font-bold text-red-600"> Expert Person Detail</h1>

  <a href="{{ route('expert_person.index') }}"
     class="px-4 py-2 rounded bg-gray-600 text-white hover:bg-gray-700 transition">
    ← Back
  </a>
</div>
@endsection

@section('content')
@if (session('success'))
  <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">
    {{ session('success') }}
  </div>
@endif

<div class="max-w-3xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm">
  <div class="p-6 space-y-4">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="text-gray-500 font-semibold">ID</div>
      <div class="md:col-span-2">{{ $expertPerson->id }}</div>

      <div class="text-gray-500 font-semibold">Name</div>
      <div class="md:col-span-2">
        {{ $expertPerson->fname }} {{ $expertPerson->lname }}
      </div>

      <div class="text-gray-500 font-semibold">Description</div>
      <div class="md:col-span-2">{{ $expertPerson->description }}</div>

      <div class="text-gray-500 font-semibold">Community</div>
      <div class="md:col-span-2">{{ $expertPerson->community?->name ?? '-' }}</div>

      <div class="text-gray-500 font-semibold">Created at</div>
      <div class="md:col-span-2">{{ $expertPerson->created_at }}</div>

      <div class="text-gray-500 font-semibold">Updated at</div>
      <div class="md:col-span-2">{{ $expertPerson->updated_at }}</div>
    </div>

    <div class="pt-4 border-t flex flex-wrap gap-2 justify-end">
      <a href="{{ route('expert_person.edit', $expertPerson->id) }}"
         class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition">
        Edit
      </a>

      <form action="{{ route('expert_person.destroy', $expertPerson->id) }}" method="POST"
            onsubmit="return confirm('Are you sure?')">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
          Delete
        </button>
      </form>
    </div>

  </div>
</div>
@endsection