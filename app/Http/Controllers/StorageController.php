<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StorageController extends Controller
{
    //-----Show Forms------------
    public function dropboxForm()       { return view('storage.dropbox'); }
    public function googleDriveForm()   { return view('storage.google-drive'); }
    public function awsForm()           { return view('storage.aws'); }
    public function sftpForm()          { return view('storage.sftp'); }
    public function oneDriveForm()      { return view('storage.microsoft-onedrive'); }
    public function sharePointForm()    { return view('storage.microsoft-sharepoint'); }
    public function zohoForm()          { return view('storage.zoho-work'); }

    //------------------Node API ----------------------------

    // JSON request 
    private function sendToNodeJson($endpoint, Request $request)  // to be discussed 
    {
        $nodeUrl = env('NODE_API_URL') . '/' . $endpoint;

        $response = Http::withoutVerifying()
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($nodeUrl, $request->all());

        if ($response->successful()) {
            return back()->with('success', $response->json('message'));
        }

        return back()
            ->withErrors(['general' => 'Node API Error: ' . ($response->body() ?: $response->status())])
            ->withInput();
    }

   

    //--------------------Dropbox-------------------------
  public function storeDropbox(Request $request)
{
    $request->validate([
        'app_key' => 'required|string|max:150',
        'app_secret' => 'required|string|max:150',
        'refresh_token' => 'required|string|max:150',
        'redirect_url' => 'nullable|url',
    ]);

    $request->merge(['select_storage_type' => 'dropbox']);

     $request->merge(['select_storage_type' => 'dropbox']);
        return $this->sendToNodeJson('storage/test-operations', $request);
}


    //--------------------Google Drive-------------------------
    public function storeGoogleDrive(Request $request)
    {
        $request->validate([
            'client_id'  =>'required|string|max:150',
            'client_secret'=>'required|string|max:150',
            'refresh_token' =>'required|string|max:150',
            
        ]);

        $request->merge(['select_storage_type' => 'google_drive']);
        return $this->sendToNodeJson('storage/test-operations', $request);
    }

    //--------------------SFTP-------------------------
    public function storeSftp(Request $request)
    {
        $request->validate([
            'username'=>'required|string|max:100',
            'password'=>'required|string|max:50',
            'pem_key'=>'required|file|mimes:pem',
            'host'=>'required|string|max:200',
            'port'=>'required|string|min:1',
            'path'=>'required|string|max:200',
           
        ]);

        $request->merge(['select_storage_type' => 'sftp']);
        return $this->sendToNodeMultipart('storage/test-upload', $request);
    }

    //--------------------OneDrive-------------------------
    public function storeOneDrive(Request $request)
    {
        $request->validate([
            'client_id'=>'required|string|max:100',
            'refresh_token' =>'required|string|max:100',
            'client_secret'=>'required|string|max:100',
            'redirect_url'=>'required|url',
            'tenant_id'=>'required|string|max:100',
           
        ]);

        $request->merge(['select_storage_type' => 'one_drive']);
        return $this->sendToNodeJson('storage/test-operations', $request);
    }

    //--------------------SharePoint-------------------------
    public function storeSharePoint(Request $request)
    {
        $request->validate([
            'client_id'=>'required|string|max:100',
            'refresh_token'=>'required|string|max:100',
            'client_secret'=>'required|string|max:100',
            'site_url'=>'required|string|max:50',
            'tenant_id'=>'required|string|max:100',
            'drive_name'=>'required|string|max:100',
            
        ]);

        $request->merge(['select_storage_type' => 'sharepoint']);
        return $this->sendToNodeJson('storage/test-operations', $request);
    }

    //--------------------Zoho Work-------------------------
    public function storeZoho(Request $request)
    {
        $request->validate([
            'client_id'=>'required|string|max:100',
            'client_secret'=>'required|string|max:100',
            'refresh_token'=>'required|string|max:100',
            'zoho_team'=>'required|string|max:100',
            'domain'=>'required|string|max:100',
           
        ]);

        $request->merge(['select_storage_type' => 'zoho']);
        return $this->sendToNodeJson('storage/test-operations', $request);
    }

    //--------------------AWS-------------------------
    public function storeAws(Request $request)
    {
        $request->validate([
            'access_key'=>'required|string|max:100',
            'secret_access_key'=>'required|string|max:100',
            'bucket_name'=>'required|string|max:100',
            'region'=>'required|string|max:100',
            'api_endpoint'=>'nullable|url',
            
        ]);

        $request->merge(['select_storage_type' => 's3']);
        return $this->sendToNodeJson('storage/test-operations', $request);
    }
}
