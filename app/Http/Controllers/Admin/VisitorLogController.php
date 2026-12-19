<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\VisitorLogRepository;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class VisitorLogController extends BaseController
{

    protected $repository;
    public function __construct(VisitorLogRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {
        $tableHeaders = [
            'Sl/No',
            'Date',
            'User IP',
          //  'User Agent',
            'Browser Name',
            'Device Type',
           // 'Platform Name',
          //  'Platform Version',
         //   'Country Name',
            'Country Code',
            'Region Name',
         //   'Region Code',
          //  'Zip Code',
         //   'ISO Code',
          //  'Postal Code',
            'Latitude',
            'Longitude',
        //    'Metro Code',
            'Is Bot',
            'Visited URL'
        ];

        $dataFields = [
            ['fieldName' => 'date_time', 'class' => 'text-center'],
            ['fieldName' => 'user_ip', 'class' => 'text-center'],
         //   ['fieldName' => 'user_agent', 'class' => 'text-center'],
            ['fieldName' => 'browser_name', 'class' => 'text-center'],
            ['fieldName' => 'device_type', 'class' => 'text-center'],
         //   ['fieldName' => 'platform_name', 'class' => 'text-center'],
         //   ['fieldName' => 'platform_version', 'class' => 'text-center'],
       //     ['fieldName' => 'country_name', 'class' => 'text-center'],
            ['fieldName' => 'country_code', 'class' => 'text-center'],
            ['fieldName' => 'region_name', 'class' => 'text-center'],
        //    ['fieldName' => 'region_code', 'class' => 'text-center'],
         //   ['fieldName' => 'zip_code', 'class' => 'text-center'],
        //    ['fieldName' => 'iso_code', 'class' => 'text-center'],
            // ['fieldName' => 'postal_code', 'class' => 'text-center'],
            ['fieldName' => 'latitude', 'class' => 'text-center'],
            ['fieldName' => 'longitude', 'class' => 'text-center'],
         //   ['fieldName' => 'metro_code', 'class' => 'text-center'],
            ['fieldName' => 'is_bot', 'class' => 'text-center'],
            ['fieldName' => 'visited_url', 'class' => 'text-center'],
        ];

        $query = $this->repository->list()->orderBy('id', 'desc');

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

        $datas = $query->paginate(50);

        $formattedDatas = $datas->map(function ($data) {
            return $data;
        });

        $datas = regeneratePagination($formattedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.systems.visitor_logs', compact('datas', 'dataFields', 'tableHeaders'));
    }
}
