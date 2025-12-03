<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubjectModel;
use Auth;   

class SubjectController extends Controller
{
    public function list()
    {
        $data['getRecord'] = SubjectModel::getRecord();
        $data['header_title'] = "Subject List";
        return view('admin.subject.list',$data);
    }

    public function add()
    {   
        $data['header_title'] = "Add Subject";
        return view('admin.subject.add', $data);
    }

    public function insert(Request $request)
    {   //dd($request->all());
        $save = new SubjectModel;

        $save->name = $request->name;
        $save->type = $request->type;
        $save->status = $request->status;
        $save->created_by = Auth::user()->id;
        $save->save();
            return redirect('admin/subject/list')->with('success', 'New type added successfully');
    }

    public function edit($id)
    {   
        $data['getRecord'] = SubjectModel::getSingle($id);
        if(!empty($data['getRecord']))
        {
            $data['header_title'] = "Edit Subject";
            return view('admin.subject.edit', $data);
        }
        else{
            abort(404);
        }

    }

    public function update($id, Request $request)
    {
        $save = SubjectModel::getSingle($id);
        $save->name = $request->name;
        $save->type = $request->type;
        $save->status = $request->status;
        $save->save();
            return redirect('admin/subject/list')->with('success', 'Subject updated successfully');
    }

    public function delete($id)
    {   
        $save = SubjectModel::getSingle($id);
        $save->is_delete=1;
        $save->save();

        return redirect()->back()->with('success', 'Subject deleted successfully');
 
    }

    public function tlist()
    {
        $data['getRecord'] = SubjectModel::getRecord();
        $data['header_title'] = "Subject List";
        return view('teacher.subject.list',$data);
    }
    
    public function slist()
    {
        $data['getRecord'] = SubjectModel::getRecord();
        $data['header_title'] = "Subject List";
        return view('student.subject.list',$data);
    }
    
    public function plist()
    {
        $data['getRecord'] = SubjectModel::getRecord();
        $data['header_title'] = "Subject List";
        return view('parent.subject.list',$data);
    }

}
