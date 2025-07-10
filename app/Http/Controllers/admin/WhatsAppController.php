<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\DB;

class WhatsAppController extends Controller
{

    protected $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    public function send(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'message' => 'required',
        ]);

        $response = $this->whatsAppService->sendMessage($request->phone, $request->message);

        return response()->json($response);
    }

    public function receive(Request $request)
    {
        // Logic to handle received messages
    }


    public function getAllConversations(Request $request)
    {
        
         $data['leadinfo'] =$linfo =  DB::table('leads')->where('id',$request->id)->first();

         if($request->has('withcode')){

            if($request->withcode  == 91){
                $phone = '91'.$linfo->mobile;

            }else{
                $phone = $linfo->mobile;

            }

         }else{
             $phone = $linfo->mobile;

         }
         $conversations = $this->whatsAppService->getAllConversations($phone);
        $datatobesend = [];
        
        if (!empty($conversations)) {

            if ($conversations['result'] == 'success') {
                if (!empty($conversations['messages']['items'])) {
                    $datatobesend= $conversations['messages']['items'];
                }
            }
        }
         $data['conversation'] = $datatobesend;

        return view('admin.leads.chat',$data);

    }
}
