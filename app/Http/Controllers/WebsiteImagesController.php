<?php

namespace App\Http\Controllers;

use App\Models\Website;
use Illuminate\Http\Request;
use App\Http\Traits\DataTrait;
use App\Models\Lead;

class WebsiteImagesController extends Controller
{
    use DataTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      $amount= $request->post('amount');
        $lead_id= $request->post('lead_id');
        // return $request->all();
        if (!empty($_FILES['interior'])) {
            $this->imageUpload($lead_id, 'interior', 'interior',  $amount);
        }
        if (!empty($_FILES['exterior'])) {
            $this->imageUpload($lead_id, 'exterior', 'exterior',  $amount);
        }
        if (!empty($request->file('frontimage'))) {
            $file = $request->file('frontimage');

            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/website'), $filename);
            Website::insert(['lead_id'=>$lead_id,'title' => 'Front Main','image' => $filename,'created_at'=>now()]);


        }

            
        $query=Lead::where('id',$lead_id)->update(['website_price'=>$amount,'website_sent_date'=>now(),'website_sent_status'=>1]);
        
        if ($query) {
            return response()->json(['code' => 200, 'message' => 'Image Added and sent to website succussfully!']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
       
        // if (!empty($_FILES['frontimage'])) {
        //     $this->imageUpload($lead_id, 'Front Main', 'frontimage',  $amount);
        // }

        





    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Website  $website
     * @return \Illuminate\Http\Response
     */
    public function show(Website $website)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Website  $website
     * @return \Illuminate\Http\Response
     */
    public function edit(Website $website)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Website  $website
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Website $website)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Website  $website
     * @return \Illuminate\Http\Response
     */
    public function destroy(Website $website)
    {
        //
    }
}
