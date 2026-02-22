<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Title;
use App\Models\Organization;

class StaffController extends Controller
{
    public function index(){
        $staffs = Staff::all();
        return view('staff.index',compact('staffs'));
    }
    public function create(){
        $titles = Title::all();
        $organizations = Organization::all();
        return view('staff.create',compact('titles','organizations'));
    }
    public function store(Request $request){
        $request->validate([
  'fname'  => 'required',
  'lname'  => 'required',
  'org_id' => 'required|exists:organization,id',
  'tit_id' => 'required|exists:title,id',
]);
        Staff::create($request->only(['fname','lname','org_id','tit_id']));
        return redirect()->route('staff.index')->with('success','Staff has been added');
    }
    public function edit(Staff $staff){
        $titles = Title::all();
        $organizations = Organization::all();
        return view('staff.edit',compact('staff','titles','organizations'));
    }
    public function update(Request $request,Staff $staff){
        $request->validate([
            'fname' => 'required',
            'lname' => 'required',
        ]);
        $staff->fill($request->post())->save();
        return redirect()->route('staff.index')->with('success','Staff has been updated');
    }
    public function destroy(Staff $staff){
        $staff->delete();
        return redirect()->route('staff.index')->with('success','Staff has been deleted');
    }
    public function show(Staff $staff){
    $staff->load(['title','organization']);
    return view('staff.show', compact('staff'));
}
    
}
