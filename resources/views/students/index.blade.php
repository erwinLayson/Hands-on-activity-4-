@extends('layouts.app')

@section('title', 'Activity 4')

@section('content')
  <div class="flex flex-col gap-2 p-2 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-4">Students List</h1>
  <table class="table-auto">
    <thead class="bg-gray-200">
      <tr>
        <th class="px-4 py-2 border">Name</th>
        <th class="px-4 py-2 border">Status</th>
        <th class="px-4 py-2 border">Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($students as $student)
        <tr class="hover:bg-gray-100 text-center">
          <td class="border px-4 py-2">{{ $student['name'] }}</td>
          <td class="border px-4 py-2 flex justify-center">
            <p class="px-2 py-1 font-semibold rounded-full text-white {{ $student['status'] === 'active' ? 'bg-green-500' : 'bg-red-500' }}">
              {{ $student['status'] }}
            </p>
          </td>
          <td class="border px-4 py-2">
            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">Delete</button>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  
   
</div>

<div class="flex gap-2 w-full shadow-lg p-2">
  <x-alert type="success" message="Students list loaded successfully!"/>
  <x-alert type="error" message="Failed to load students list."/>
  <x-alert type="info" message="Some students may be missing data."/>
</div>

@endsection