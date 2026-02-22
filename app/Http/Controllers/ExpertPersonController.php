<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expert_person;
use App\Models\Community;

class ExpertPersonController extends Controller
{
    public function index()
    {
        $expertPersons = Expert_person::with('community')->get();
        return view('expert_person.index', compact('expertPersons'));
    }

    public function create()
    {
        $communities = Community::all();
        return view('expert_person.create', compact('communities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fname' => 'required|max:100',
            'lname' => 'required|max:100',
            'description' => 'required|max:500',
            'community_id' => 'required|exists:community,id',
        ]);

        Expert_person::create($data);
        return redirect()->route('expert_person.index')->with('success', 'Expert person has been added');
    }

    public function show(Expert_person $expertPerson)
    {
        $expertPerson->load('community');
        return view('expert_person.show', compact('expertPerson'));
    }

    public function edit(Expert_person $expertPerson)
    {
        $communities = Community::all();
        return view('expert_person.edit', compact('expertPerson', 'communities'));
    }

    public function update(Request $request, Expert_person $expertPerson)
    {
        $data = $request->validate([
            'fname' => 'required|max:100',
            'lname' => 'required|max:100',
            'description' => 'required|max:500',
            'community_id' => 'required|exists:community,id',
        ]);

        $expertPerson->update($data);
        return redirect()->route('expert_person.index')->with('success', 'Expert person has been updated');
    }

    public function destroy(Expert_person $expertPerson)
    {
        $expertPerson->delete();
        return redirect()->route('expert_person.index')->with('success', 'Expert person has been deleted');
    }
}