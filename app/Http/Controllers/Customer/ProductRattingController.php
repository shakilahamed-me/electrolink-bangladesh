<?php

namespace App\Http\Controllers\Customer;

use App\Http\Requests\ProductRatingRequest;
use App\Repositories\ProductRatingRepository;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Support\Facades\DB;

class ProductRattingController extends BaseController
{
    use SystemTrait;

    protected $ProductRatingRepository;

    public function __construct(ProductRatingRepository $ProductRatingRepository)
    {
        $this->ProductRatingRepository = $ProductRatingRepository;
    }

    public function store(ProductRatingRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();

            $data['customer_id'] = auth('customer')->user()->id ?? null;
            $data['status'] = 'Inactive';

            $dataInfo = $this->ProductRatingRepository->create($data);

            if ($dataInfo) {
                $message = 'Thank you! Your review has been submitted and is pending approval.';
                DB::commit();
                return redirect()->back()->with('review_success', $message);
            } else {
                DB::rollBack();
                return redirect()->back()->with('review_error', 'Failed to submit review. Please try again.');
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Website', 'ProductRattingController', 'store', substr($err, 0, 1000));
            DB::commit();
            return redirect()->back()->with('review_error', 'Server error. Please try again.');
        }
    }
}
