<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\DashboardRepository;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    use SystemTrait;
    protected $repository;
    public function __construct(DashboardRepository $repository)
    {
        $this->repository = $repository;
    }

    function index() : View {

        return view('admins.dashboard.index');

    }

    function analytics(Request $req) {

        $ActiveCustomers = $this->dateFilter($this->repository->activeCustomers(), $req->start, $req->end);
        $InactiveCustomers = $this->dateFilter($this->repository->inactiveCustomers(), $req->start, $req->end);
        $Products = $this->dateFilter($this->repository->products(), $req->start, $req->end);

        $data = [

            'ActiveCustomers'   => $ActiveCustomers->count(),
            'InactiveCustomers' => $InactiveCustomers->count(),
            'Products'          => $Products->count(),
        ];

        // dd($data);
        return view('admins.dashboard.__dashboard_analytics', $data);

    }

    private function dateFilter( $query, $start = null, $end = null){
        if (isset($start)) {
            $query->where('created_at', '>=', $start . ' 00:00:00');
        }

        if (isset($end)) {
            $query->where('created_at', '<=', $end . ' 23:59:59');
        }
        return $query;
    }

    // public function imgUpload(Request $request)
    // {
    //     $request->validate([
    //         'upload' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //     ],
    //     [
    //         'upload.required' => "An image file is required to process this request.",
    //         'upload.image' => "uploaded file must be a valid image format.",
    //         'upload.mimes' => "Supported Image Format are jpeg,png,gif,svg",
    //         'upload.max' => "Image file can't be more than 2 MB.",
    //     ]);


    //     if($request->hasFile('upload')) {

    //         $url=$this->imageUpload($request->file('upload'), 'images');
    //         $url=env('APP_URL').'/public/storage/'.$url;
    //         $CKEditorFuncNum = $request->input('CKEditorFuncNum');
    //         $msg = 'Image successfully uploaded';
    //         // $response = "<script>window.parent.CKEDITOR.tools.callFunction('', '$url', '$msg')</script>";
    //         $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

    //         @header('Content-type: text/html; charset=utf-8');

    //         echo $response;

    //         // return response()->json($url);
    //     }
    // }


    public function imgUpload(Request $request)
{
    // Validate file type: images + pdf + doc + docx + xls + xlsx
    $request->validate([
        'upload' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,doc,docx,xls,xlsx|max:5120', // max 5 MB
    ],
    [
        'upload.required' => "A file is required to process this request.",
        'upload.file' => "Uploaded file must be valid.",
        'upload.mimes' => "Supported formats: jpeg, png, jpg, gif, svg, pdf, doc, docx, xls, xlsx",
        'upload.max' => "File can't be more than 5 MB.",
    ]);

    if($request->hasFile('upload')) {
        $file = $request->file('upload');
        $extension = $file->getClientOriginalExtension();

        // Folder for images or documents
        $folder = in_array($extension, ['jpeg','png','jpg','gif','svg']) ? 'images' : 'files';

        // Upload function (reuse your existing imageUpload method)
        $url = $this->imageUpload($file, $folder);
        $url = env('APP_URL').'/public/storage/'.$url;

        $CKEditorFuncNum = $request->input('CKEditorFuncNum');
        $msg = ucfirst($extension) . ' file successfully uploaded';

        // Return CKEditor compatible response
        $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
        @header('Content-type: text/html; charset=utf-8');
        echo $response;
    }
}

}
