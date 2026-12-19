<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\SystemLogRepository;
use App\Http\Requests\SystemLogRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class SystemLogController extends BaseController
{

    protected $repository;
    public function __construct(SystemLogRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $dbTables=$this->getDbTables();
        // dd($dbTables);
        $query=$this->repository->list()->orderBy('id','desc');

        if(request()->filled('reference_table'))
            $query->where('reference_table','like',request()->reference_table.'%');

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

        return view('admins.systems.system_logs',compact('datas','dbTables'));
    }

    private function getDbTables()
    {
        // return Schema::getConnection()->getDoctrineSchemaManager()->listTableNames();

        $tables = [];

        try {
            $tables = DB::select('SHOW TABLES');
        } catch (\Exception $e) {
            // Handle the exception if necessary
            return [];
        }

        return $tables;
    }
}
