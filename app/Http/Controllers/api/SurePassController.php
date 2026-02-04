<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Services\SurePassService;
use Illuminate\Http\Request;
class SurePassController extends Controller
{
    protected $service;
    public function __construct(SurePassService $service)
    {
        $this->service = $service;
    }
    /**
     * Handle generic SurePass requests dynamically or via specific methods.
     * We will map the specific endpoints requested.
     */

    public function serviceHistory(Request $request)
    {
        $request->validate(['id_number' => 'required', 'maker' => 'required']);
        return $this->service->sendRequest('rc/vehicle-service-history', $request->all());
    }
    public function bankVerification(Request $request)
    {
        $request->validate(['id_number' => 'required', 'ifsc' => 'required']);
        return $this->service->sendRequest('bank-verification/pennyless', $request->all());
    }
    public function rcFull(Request $request)
    {
        $request->validate(['id_number' => 'required']);
        return $this->service->sendRequest('rc/rc-full', $request->all());
    }
    public function pan(Request $request)
    {
        $request->validate(['id_number' => 'required']);
        return $this->service->sendRequest('pan/pan', $request->all());
    }
    public function ocrAadhaar(Request $request)
    {
        $request->validate(['file' => 'required|file']);
        // Pass the file object directly to the service
        return $this->service->sendRequest('ocr/aadhaar', [], $request->file('file'));
    }
    public function challan(Request $request)
    {
        $request->validate(['rc_number' => 'required']);
        return $this->service->sendRequest('rc/rc-related/challan-advanced', $request->all());
    }
}