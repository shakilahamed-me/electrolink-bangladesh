<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\SiteInfoRepository;
use App\Http\Requests\SiteInfoRequest;
use App\Traits\SystemTrait;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Schema;

class SiteInfoController extends BaseController
{
    use SystemTrait;
    protected $repository;

    public function __construct(SiteInfoRepository $repository)
    {
        $this->repository = $repository;
    }
    /**
     * Adds site_infos.youtube_url if the migration has not been run on this database.
     */
    private function ensureYoutubeColumn(): void
    {
        if (!Schema::hasColumn('site_infos', 'youtube_url')) {
            Schema::table('site_infos', function ($table) {
                $table->string('youtube_url')->nullable();
            });
        }
        if (!Schema::hasColumn('site_infos', 'email_optional')) {
            Schema::table('site_infos', function ($table) {
                $table->string('email_optional')->nullable()->after('email');
            });
        }
    }
    function index(): View
    {

        $dataInfo = $this->repository->find();

        return view('admins.siteInfo.index', compact('dataInfo'));
    }

    public function store(SiteInfoRequest $request): JsonResponse
    {
        $this->ensureYoutubeColumn();
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logo', 'public');
                $data['logo'] = $logoPath;
            } else {
                unset($data['logo']);
            }

            if ($request->hasFile('favicon')) {
                $faviconPath = $request->file('favicon')->store('favicon', 'public');
                $data['favicon'] = $faviconPath;
            } else {
                unset($data['favicon']);
            }

            if ($request->hasFile('portfolio_url')) {
                $portfolioPath = $this->pdfUpload($request->file('portfolio_url'), 'portfolio');
                $data['portfolio_url'] = $portfolioPath;
            } else {
                unset($data['portfolio_url']); // prevent overwriting with null if nothing uploaded
            }

            $dataInfo = $this->repository->createOrUpdate($data);

            if ($dataInfo) {
                session()->forget('siteInfo');
                $message = 'Company Info ' . (($dataInfo->wasChanged()) ? 'Updated' : 'Created') . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'site_infos', $message);
                $url = route('admin.siteInfo.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Siteminfo.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'SiteInfoController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
