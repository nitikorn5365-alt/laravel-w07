@extends('layouts.app')

@section('title','ebd-w07')

@section('header')
<div class="flex items-center justify-between gap-4">
  <h1 class="text-2xl md:text-3xl font-bold text-red-600">Expert Person</h1>
  <a href="{{ route('expert_person.create') }}"
     class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700 transition">
    + Create Expert Person
  </a>
</div>
@endsection

@section('content')
@if (session('success'))
  <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">
    {{ session('success') }}
  </div>
@endif

<x-table :headers="[
  ['label' => 'ID', 'class' => 'w-1/12'],
  ['label' => 'Name', 'class' => 'w-4/12'],
  ['label' => 'Description', 'class' => 'w-4/12'],
  ['label' => 'Actions', 'class' => 'w-3/12'],
]">
 @forelse ($expertPersons as $item)
<tr>
  <td class="border px-4 py-2 text-center">{{ $item->id }}</td>

  <td class="border px-4 py-2">
    {{ $item->title?->tit_name }}
    {{ $item->fname }} {{ $item->lname }}
  </td>
  <td class="border px-4 py-2 text-center">
    {{ $item->description }}
  </td>

  <td class="border border-gray-400 px-4 py-2">
  <div class="flex items-center justify-center gap-2">
    <a href="{{ route('expert_person.edit', $item->id) }}"
       class="px-3 py-1 rounded bg-yellow-500 text-white hover:bg-yellow-600 transition">
      แก้ไข
    </a>

    <a href="{{ route('expert_person.show', $item->id) }}"
       class="px-3 py-1 rounded bg-blue-500 text-white hover:bg-blue-600 transition">
      แสดง
    </a>

    <form action="{{ route('expert_person.destroy', $item->id) }}" method="POST"
          onsubmit="return confirm('ยืนยันลบรายการนี้?');">
      @csrf
      @method('DELETE')
      <button type="submit"
              class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700 transition">
        ลบ
      </button>
    </form>
  </div>
</td>
@empty
<tr>
  <td colspan="4" class="border px-4 py-2 text-center text-red-600">
    No staff members found.
  </td>
</tr>
@endforelse
</x-table>
@endsection