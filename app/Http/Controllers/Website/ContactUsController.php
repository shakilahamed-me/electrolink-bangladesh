<?php

namespace App\Http\Controllers\Website;

use Mockery\Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Repositories\BannerRepository;
use App\Http\Requests\ContactUsRequest;
use App\Repositories\ContactUsRepository;
use App\Http\Requests\SubscriptionRequest;
use App\Repositories\SubscriptionsRepository;
use Illuminate\Routing\Controller as BaseController;

class ContactUsController extends BaseController
{
    use SystemTrait;
    protected $repository;
    protected $subscriptionRepository;
    protected $bannerRepository;

    public function __construct(ContactUsRepository $repository, SubscriptionsRepository $subscriptionRepository, BannerRepository $bannerRepository)
    {
        $this->repository = $repository;
        $this->subscriptionRepository = $subscriptionRepository;
        $this->bannerRepository = $bannerRepository;
    }

    public function contactUs(): View
    {
        $banner = $this->bannerRepository->activeList()
            ->where('target_url', 'contact') // match target_url
            ->first(); // only one banner
        return view('website.pages.contact_us', compact('banner'));
    }

    public function store(ContactUsRequest $request): JsonResponse
    {

        DB::beginTransaction();
        try {

         // ✅ reCAPTCHA validation
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (!$recaptchaResponse) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Please verify that you are not a robot.',
                    'url'     => url()->previous()
                ], 422);
            }

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => env('RECAPTCHA_SECRET_KEY'),
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip(),
            ]);

            $body = $response->json();
            if (!($body['success'] ?? false)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'reCAPTCHA verification failed!',
                    'url'     => url()->previous()
                ], 422);
            }

            $data = $request->validated();
            $dataInfo = $this->repository->create($data);
            if ($dataInfo) {

                /* -------------------------
             * 1) ADMIN RECEIVES MAIL
             * -------------------------
             */
                Mail::send('website.layouts.email.contact_admin', ['data' => $data], function ($message) {
                    $message->to('info@uniqueprime.com.bd')
                        ->subject('New Contact Inquiry Received');
                });

                /* -------------------------
             * 2) AUTO REPLY TO CUSTOMER
             * -------------------------
             */
                Mail::send('website.layouts.email.contact_customer_reply', ['data' => $data], function ($message) use ($data) {
                    $message->to($data['contact_email'])
                        ->subject('Thank you for contacting Unique Prime Engineering Solutions');
                });


                $message = 'You sent your message successfully';
                $url = route('contactUs');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::Rollback();
                $message = 'Failed to send message';
                return response()->json($this->successResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::Rollback();
            $this->storeSystemError('Admin', 'ContactUsController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

     public function subscriptionStore(SubscriptionRequest $request): JsonResponse
    {

        DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo = $this->subscriptionRepository->create($data);
            if ($dataInfo) {
                $message = 'Subscription created successfully';
                $url = route('home');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::Rollback();
                $message = 'Failed to send message';
                return response()->json($this->successResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::Rollback();
            $this->storeSystemError('Admin', 'ContactUsController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
