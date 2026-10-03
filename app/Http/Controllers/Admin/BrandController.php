<?php

namespace App\Http\Controllers\Admin;

use App\Traits\SystemTrait;
use Illuminate\Routing\Controller as BaseController;
use App\Repositories\BrandRepository;
use App\Http\Requests\BrandRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Models\Faq;
use DB;
class BrandController extends BaseController
{
    use SystemTrait;
    protected $repository;
    public function __construct(BrandRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Logo','Brand Name','Slug','Status','Action'];

        $dataFields=[
            ['fieldName'=>'logo','class'=>'text-center','isImage'=>true,'height'=>30,'width'=>30],
            ['fieldName'=>'name','class'=>'text-center'],
            ['fieldName'=>'slug','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list();

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.brand.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.brand.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.brand.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.brand.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create()
    {
        return view('admins.brand.create');
    }
    public function store(BrandRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('logo'))
                $data['logo']     = $this->imageUpload($request->file('logo'), 'brand');

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {
                // save faqs
                if ($request->has('question')) {
                    foreach ($request->question as $key => $question) {
                        if ($question) {
                            Faq::create([
                                'brand_id' => $dataInfo->id,
                                'module' => 'Brand',
                                'question' => $question,
                                'answer' => $request->answer[$key] ?? null,
                            ]);
                        }
                    }
                }

                $message = 'Brand Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'brands',$message);
                $url = (auth('admin')->user()->can('Brand-List')) ? route('admin.brand.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();

                $message = "Failed To Create Brand.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (\Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','AdminController','store',substr($err,0,1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again. " . $err->getMessage();

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    public function edit():View
    {
        $dataInfo=$this->repository->find(request()->id);
        $faqs = Faq::where('brand_id', request()->id)->get();

        return view('admins.brand.edit',compact('dataInfo', 'faqs'));
    }
    public function update(BrandRequest $request)
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            if ($request->hasFile('logo'))
                $data['logo']     = $this->imageUpload($request->file('logo'), 'brand');

            $dataInfo = $this->repository->update($data,request()->id);

            if ($dataInfo) {

                Faq::where('brand_id', request()->id)->delete();
                if ($request->has('question')) {
                    foreach ($request->question as $key => $question) {
                        if ($question) {
                            Faq::create([
                                'brand_id' => request()->id,
                                'module' => 'Brand',
                                'question' => $question,
                                'answer' => $request->answer[$key] ?? null,
                            ]);
                        }
                    }
                }

                $message = 'Brand Updated Successfully';

                $this->storeAdminWorkLog($dataInfo->id,'brands',$message);

                $url = (auth('admin')->user()->can('Brand-List')) ? route('admin.brand.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Update Brand.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','BrandController','update',substr($err,0,1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id):JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id))
            {
                $message = 'Brand Deleted Successfully';
                $this->storeAdminWorkLog($id,'Brands',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Brand.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','BrandController','destroy',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }

    }

    function changeStatus() : JsonResponse {

        DB::beginTransaction();
        try {

            $dataInfo = $this->repository->changeStatus(request());

            if ($dataInfo->wasChanged())
            {
                $message = 'Brand '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Brands',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Brand.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','BrandController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
