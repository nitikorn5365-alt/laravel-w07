@props([
  'headers' => [],
  'empty' => 'ไม่มีข้อมูล',
])

<div class="overflow-x-auto">
  <table class="w-full border border-gray-400 border-collapse bg-white">
    <thead class="bg-gray-300">
      <tr>
        @foreach ($headers as $h)
          <th class="border border-gray-400 px-4 py-2 text-center {{ $h['class'] ?? '' }}">
            {{ $h['label'] ?? '' }}
          </th>
        @endforeach
      </tr>
    </thead>

    <tbody>
      {{ $slot }}

      @isset($emptyRow)
        {{ $emptyRow }}
      @endisset
    </tbody>
  </table>
</div>