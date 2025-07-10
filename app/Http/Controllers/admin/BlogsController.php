<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Blogs_2;
use App\Models\Common;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BlogsController extends Controller
{
    //
    public function index() {        
        $data['blogs'] = Blogs_2::orderBy('id','desc')->where('flag','!=','2')->cursor();
        return view('admin/blogs/list',$data);
    } 
    
    public function savedata(Request $request) {
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            'slug' => 'required|unique:blogs',
            'blog_image'    => 'required',
            'Key_words'      => 'required',
            'author_name'    => 'required',
            'role'            => 'required',
            'published_date'    => 'required'
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            date_default_timezone_set('Asia/Kolkata');

            if (!empty($request->file('blog_image'))) {
                $file = $request->file('blog_image');

                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/blog'), $filename);
                $savedata['image'] = $filename;
            }

            $savedata['heading']      = $request->title;
            $savedata['slug']       = $request->slug;
            $savedata['description']   = $request->blog_desc;

            $savedata['Key_words']   = $request->Key_words;
            $savedata['author_name']   = $request->author_name;
            $savedata['meta_desc']   = $request->meta_desc ?? '';
            $savedata['page_title']   = $request->page_title ?? '';
            $savedata['role']           = $request->role;
            $savedata['published_date']  = $request->published_date;

            date_default_timezone_set('Asia/Kolkata');
            $savedata['date'] = date('j M, Y');
            $savedata['writer_id'] = getlogindetail('id');

            $query = DB::table('blogs')->insert($savedata);
            
            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Blog added Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
            
        }
    }



    public function geteditdetails($id) {
        $data['blog_detail'] = Blogs_2::where('id',$id)->first();
        return view('admin/blogs/edit',$data);
    }


    public function updateblog(Request $request) {
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            'slug' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            date_default_timezone_set('Asia/Kolkata');

            if (!empty($request->file('blog_image'))) {
                $file = $request->file('blog_image');

                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/blog'), $filename);
                $savedata['image'] = $filename;
            }

            $savedata['heading']      = $request->title;
            $savedata['slug']       = $request->slug;
            $savedata['description']   = $request->blog_desc;
            $savedata['Key_words']   = $request->Key_words;
            $savedata['author_name']   = $request->author_name;
            $savedata['meta_desc']   = $request->meta_desc ?? '';
            $savedata['page_title']   = $request->page_title ?? '';
            $id   = $request->rowid;

            $query = DB::table('blogs')->where('id',$id)->update($savedata);
            
            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Blog updated Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
            
        }
    }

    public function deactive()
    {
        $data['blogs'] = Blogs_2::orderBy('id','desc')->where('flag','!=','2')->cursor();
        return view('admin/deactive/list',$data);
    }


    public function deactivecheck(Request $request) {
        $validate = Validator::make($request->all(), [
            'mobile' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

           
            $savedata['is_active']   = 0;
            $check = DB::table('delears')->where('contact',$request->mobile)->first();

            if(!empty($check)){
                $query = DB::table('delears')->where('contact',$request->mobile)->update($savedata);

                if ($query) {
                    return response()->json(['code' => 200, 'message' => 'Your Account Has Been Deleted Successfully']);
                } else {
                    return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                }
            }else{
                return response()->json(['code' => 400, 'message' => 'You Dont Have any Account Yet']);
            }
            
            
            
        }
    }


}
