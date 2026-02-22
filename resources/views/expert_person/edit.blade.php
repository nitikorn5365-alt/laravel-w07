@extends('layouts.app')
@if ($errors->any())
  <div class="alert alert-danger mb-3">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@section('content')

<div class="w-2/3 mx-auto my-10">
    <div class="row">
        <div class="">
            <div class="my-4 text-center font-bold">
                <h2>Edit Expert Person</h2>
            </div>
            <div class="pull-right">
                <a class="my-4 font-bold rounded text-xs bg-green-500 hover:bg-green-500/80 text-white p-4" href="{{ route('expert_person.index') }}" enctype="multipart/form-data">
                    Back</a>
            </div>
        </div>
    </div>
    @if ($message = Session::get('success'))
    <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md" role="alert">
        <div class="flex">
          <div class="py-1"><svg class="fill-current h-6 w-6 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/></svg></div>
          <div>
            <p class="font-bold">{{ $message }}</p>
          </div>
        </div>
      </div>
    @endif
<div class="bg-white rounded my-6">
    <form action="{{ route('expert_person.update',$expertPerson->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
          <div class="col-xs-12 col-sm-12 col-md-12">
              <div class="form-group">
                  <strong>Firstname :</strong>
                  <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   name="fname"
                   type="text"
                   placeholder="Fullname"
                   value="{{$expertPerson->fname}}">
                  @error('fname')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                  <strong>Lastname :</strong>
                  <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   name="lname"
                   type="text"
                   placeholder="Lastname"
                   value="{{$expertPerson->lname}}">
                  @error('lname')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                  <strong>Description:</strong>
                  <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   name="description"
                   type="text"
                   placeholder="Description"
                   value="{{$expertPerson->description}}">
                  @error('description')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                  <strong>Community:</strong>
                  <select name="community_id" id="community_id" class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                      @foreach ($communities as $item)
                          <option value="{{ $item->id}}"
                            @if ($item->id == $expertPerson->community_id)
                                @selected(true)
                            @endif
                          >
                              {{ $item->name}}
                          </option>
                      @endforeach
                  </select>
                  @error('community_id')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>


          </div>
          <button type="submit" class="btn btn-primary ml-3">Submit</button>
      </div>
            </form>
          </div>
@endsection
