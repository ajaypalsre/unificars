<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DataTrait;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    use DataTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        {
            $data['teams']=$this->callprocedeure('teams');
            return view('admin.teams.list',$data);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.teams.add');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|unique:teams',

        ]);

     
        if(Team::insert(array_merge($request->except('_token'),['created_at'=>now()]))){
            $message = ['message'=>'Department Added Succesfully'];
            return back()->with('message',$message);
        }else{
            return back()->with('error','Something Wnet Wrong');

        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function show(Team $team)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function edit(Team $team)
    {
        $data['team'] =$team;
        return view('admin.teams.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Team $team)
    {
            
        
       if( Team::where('id',$request->id)->update(array_merge($request->except('_token','_method','id'),['updated_at'=>now()]))){
        $message = ['message'=>'Department Updated Succesfully'];

       }else{
        $message = ['message'=>'Something Went Wrong'];

       }
       return back()->with('message',$message);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function destroy(Team $team)
    {
        //
    }
}
