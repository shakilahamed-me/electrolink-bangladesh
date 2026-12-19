<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\SystemErrorLogRepository;
use App\Http\Requests\SystemErrorLogRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
class SystemErrorLogController extends BaseController
{
    protected $repository;
    public function __construct(SystemErrorLogRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','date','namespace','controller','function','log'];

        $dataFields=[
            ['fieldName'=>'date_time','class'=>'text-center'],
            ['fieldName'=>'namespace','class'=>'text-center'],
            ['fieldName'=>'controller','class'=>'text-center'],
            ['fieldName'=>'function','class'=>'text-center'],
            ['fieldName'=>'log','class'=>'text-center'],
        ];


        $query=$this->repository->list()->orderBy('id','desc');

        if (request()->filled('start_date') && request()->filled('end_date')) {
            $query->whereBetween(DB::raw("date(created_at)"), [request()->start_date, request()->end_date]);
        } elseif (request()->filled('start_date')) {
            $query->where(DB::raw("date(created_at)"), request()->start_date);
        } elseif (request()->filled('end_date')) {
            $query->where(DB::raw("date(created_at)"), '<=', request()->end_date);
        } else {
            $query->where(DB::raw("year(created_at)"), date("Y"))
                ->where(DB::raw("month(created_at)"), date("m"));
        }

        $datas=$query->paginate(50);

        $formatedDatas = $datas->map(function ($data) {
           return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.systems.system_errors',compact('datas','dataFields','tableHeaders'));
    }

}
