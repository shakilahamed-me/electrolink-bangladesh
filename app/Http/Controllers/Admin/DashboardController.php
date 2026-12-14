<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ContactUs;
use App\Models\Industry;
use App\Models\Product;
use App\Models\Service;
use App\Models\Solution;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use SystemTrait;

    public function index(): View
    {
        $stats = [
            'products'   => Product::whereNull('deleted_at')->count(),
            'industries' => Industry::count(),
            'solutions'  => Solution::count(),
            'services'   => Service::count(),
            'brands'     => Brand::count(),
            'inquiries'  => ContactUs::count(),
        ];

        $recentProducts = Product::with(['category', 'subCategory', 'normalCategory'])
            ->whereNull('deleted_at')
            ->latest('id')
            ->take(6)
            ->get();

        $recentInquiries = ContactUs::latest('id')
            ->take(5)
            ->get();

        return view('admins.dashboard.index', compact('stats', 'recentProducts', 'recentInquiries'));
    }

    public function imgUpload(Request $request)
    {
        $request->validate([
            'upload' => 'required|file|mimes:jpeg,png,jpg,gif,webp,pdf,doc,docx,xls,xlsx|max:5120',
        ], [
            'upload.required' => 'A file is required to process this request.',
            'upload.file' => 'Uploaded file must be valid.',
            'upload.mimes' => 'Supported formats: jpeg, png, jpg, gif, webp, pdf, doc, docx, xls, xlsx',
            'upload.max' => "File can't be more than 5 MB.",
        ]);

        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $extension = strtolower($file->getClientOriginalExtension());
            $folder = in_array($extension, ['jpeg', 'png', 'jpg', 'gif', 'webp'], true) ? 'images' : 'files';

            $storedPath = $folder === 'images'
                ? $this->imageUpload($file, $folder)
                : $this->pdfUpload($file, $folder);

            $url = storageFileUrl($storedPath);
            $funcNum = (int) $request->input('CKEditorFuncNum');
            $msg = ucfirst($extension) . ' file successfully uploaded';

            $script = '<script>window.parent.CKEDITOR.tools.callFunction('
                . $funcNum . ', '
                . json_encode($url) . ', '
                . json_encode($msg)
                . ');</script>';

            return response($script, 200)->header('Content-Type', 'text/html; charset=utf-8');
        }

        return response('', 400);
    }
}
