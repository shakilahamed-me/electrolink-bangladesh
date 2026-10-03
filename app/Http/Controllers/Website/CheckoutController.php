<?php

namespace App\Http\Controllers\Website;

use Exception;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use App\Services\CartService;
use App\Mail\OrderConfirmation;
use App\Models\ViewDeliveryArea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\CheckoutRequest;
use Illuminate\Routing\Controller as BaseController;

class CheckoutController extends BaseController
{
    use SystemTrait;

    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function addToCart(Request $request)
    {
        $flag = $this->cartService->addToCart($request);

        $responseData = [
            'flag' => $flag,
            'cartInfos' => $this->cartService->getCartInfos(),
            'message' => ($flag) ? 'Added To Cart Successfully.' : 'Failed To Add Product.',
        ];

        return response()->json($responseData, 200);
    }

    public function removeItem(Request $request)
    {
        $flag = $this->cartService->removeProduct($request->stockId);

        $responseData = [
            'flag' => $flag,
            'cartInfos' => $this->cartService->getCartInfos(),
            'message' => 'Remove Product From Cart',
        ];

        return response()->json($responseData, 200);
    }

    public function clearCart(Request $request)
    {
        $flag = $this->cartService->clearCart();

        $responseData = [
            'flag' => $flag,
            'cartInfos' => $this->cartService->getCartInfos(),
            'message' => 'Remove Product From Cart',
        ];

        return response()->json($responseData, 200);
    }

    public function getCartInfo()
    {
        $responseData = [
            'flag' => true,
            'cartInfos' => $this->cartService->getCartInfos(),
            'message' => 'Remove Product From Cart',
        ];

        return response()->json($responseData, 200);
    }

    public function cartInfo()
    {
        $responseData = [
            'flag' => true,
            'cartInfos' => $this->cartService->getCartInfos(),
            'message' => 'Remove Product From Cart',
        ];

        return response()->json($responseData, 200);
    }

    public function cartView(Request $request)
    {
        $cartInfos = $this->cartService->getCartInfos();
        // dd($cartInfos['items']);
        return view('website.pages.cart_view', compact('cartInfos'));
    }

    public function increaseProductQuantity(Request $request)
    {
        $cartInfos = $this->cartService->increaseProductQuantity($request->stockId);

        // return view('website.pages.ajax.cart_view', compact('cartInfos'));
        $view = view('website.pages.ajax.cart_view', compact('cartInfos'))->render();

        return response()->json([
            'html' => $view,
        ]);

    }
    public function reductProductQuantity(Request $request)
    {
        $cartInfos = $this->cartService->reductProductQuantity($request->stockId);

        // return view('website.pages.ajax.cart_view', compact('cartInfos'));
        $view = view('website.pages.ajax.cart_view', compact('cartInfos'))->render();

        return response()->json([
            'html' => $view,
        ]);

    }

    public function checkoutPage()
    {
        $customerId = auth('customer')->user()->id ?? null;

        $cartInfos = $this->cartService->getCartInfos();

        if ($cartInfos['totalItem'] < 1) {
            session()->flush('warningMessage', 'Please Select Some Products First.');
            return redirect()->route('home');
        }

        $lastDeliveryAddress = $this->cartService->customerLastDeliveryAddress($customerId);

        $latestAddresses = $this->cartService->customerAddresses($customerId);

        return view('website.pages.checkout', compact('cartInfos', 'lastDeliveryAddress', 'latestAddresses'));

    }


    public function checkout(CheckoutRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $orderInfo = $this->cartService->orderPlace($data);

            if ($orderInfo) {
                foreach ($orderInfo->orderItems as $orderItem) {
                    DB::table('stock_infos')
                        ->where('variation_id', $orderItem->stock_id)
                        ->increment('sales_quantity', $orderItem->quantity);
                }

                $customer = DB::table('customers')
                ->where('id', $orderInfo->customer_id)
                ->first();

                if ($customer) {
                    try {
                        Mail::to($customer->email)->send(new OrderConfirmation($orderInfo, $customer));
                        // Log::info('✅ Email sent successfully to: ' . 'abdullahfardeen.iconic@gmail.com');
                    } catch (\Exception $e) {
                        Log::error('❌ Email sending failed: ' . $e->getMessage());
                        return response()->json(['error' => 'Email not sent. Check logs.'], 500);
                    }
                }

                $this->cartService->clearCart();
                DB::commit();
                $message = "Order Placed Successfully Done.";
                $url=route("customer.orderConfirmation",['order_no'=>$orderInfo->order_no]);
                return response()->json($this->successResponse($message, $url, $orderInfo), 200);

            } else {
                DB::rollBack();
                $message = "Failed To Place Order.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->storeSystemError('Customer', 'CheckoutController', 'checkout', substr($e, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }


    // public function checkout(CheckoutRequest $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $data = $request->validated();
    //         $orderInfo = $this->cartService->orderPlace($data);

    //         if ($orderInfo) {
    //             foreach ($orderInfo->orderItems as $orderItem) {
    //                 DB::table('stock_infos')
    //                     ->where('variation_id', $orderItem->stock_id)
    //                     ->increment('sales_quantity', $orderItem->quantity);
    //             }

    //             $customer = DB::table('customers')
    //             ->where('id', $orderInfo->customer_id)
    //             ->first();

    //             if ($customer) {
    //                 try {
    //                     Mail::to('abdullahfardeen.iconic@gmail.com')->send(new OrderConfirmation($orderInfo));
    //                     Log::info('✅ Email sent successfully to: ' . 'abdullahfardeen.iconic@gmail.com');
    //                 } catch (\Exception $e) {
    //                     Log::error('❌ Email sending failed: ' . $e->getMessage());
    //                     return response()->json(['error' => 'Email not sent. Check logs.'], 500);
    //                 }
    //             }

    //             $this->cartService->clearCart();
    //             DB::commit();
    //             $message = "Order Placed Successfully Done.";
    //             $url=route("customer.orderConfirmation",['order_no'=>$orderInfo->order_no]);
    //             return response()->json($this->successResponse($message, $url, $orderInfo), 200);

    //         } else {
    //             DB::rollBack();
    //             $message = "Failed To Place Order.";
    //             return response()->json($this->warningResponse($message, null, null), 200);
    //         }
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $this->storeSystemError('Customer', 'CheckoutController', 'checkout', substr($e, 0, 1000));
    //         DB::commit();
    //         $message = "Server Errors Occur.Please Try Again.";
    //         $url = null;
    //         return response()->json($this->errorResponse($message, $url, null), 200);
    //     }
    // }

//     public function checkout(CheckoutRequest $request)
// {
//     DB::beginTransaction();
//     try {
//         $data = $request->validated();
//         $orderInfo = $this->cartService->orderPlace($data);

//         if ($orderInfo) {
//             // Clear the cart after successful order placement
//             $this->cartService->clearCart();

//             DB::commit();
//             $message = "Order Placed Successfully Done.";
//             $url = route("customer.orderConfirmation", ['order_no' => $orderInfo->order_no]);
//             return response()->json($this->successResponse($message, $url, $orderInfo), 200);
//         } else {
//             DB::rollBack();
//             $message = "Failed To Place Order.";
//             return response()->json($this->warningResponse($message, null, null), 200);
//         }
//     } catch (Exception $e) {
//         DB::rollBack();
//         $this->storeSystemError('Customer', 'CheckoutController', 'checkout', substr($e, 0, 1000));
//         DB::commit();
//         $message = "Server Errors Occur. Please Try Again.";
//         $url = null;
//         return response()->json($this->errorResponse($message, $url, null), 200);
//     }
// }



    public function loadDeliveryAreas()
    {
        $query = $this->cartService->deliveryAreaList()
            ->orderBy('union_name', 'asc')
            ->orderBy('thana_name', 'asc')
            ->orderBy('district_name', 'asc')
            ->orderBy('division_name', 'asc');

        if (request()->filled('name')) {
            $query->where('union_name', 'like', '%' . request()->name . '%')
                ->orWhere('thana_name', 'like', '%' . request()->name . '%')
                ->orWhere('district_name', 'like', '%' . request()->name . '%')
                ->orWhere('division_name', 'like', '%' . request()->name . '%');
        }

        $dataList = $query->get();

        return response()->json($dataList);

    }

    public function checkVouhcerCode()
    {
        $cartInfos = $this->cartService->getCartInfos();

        $vouhcerInfo = $this->cartService->getVoucherInfo($cartInfos, request()->voucher_code);

        return response()->json($this->successResponse(null, null, $vouhcerInfo), 200);
    }

    public function orderConfirmation()
    {
        try {
            // dd(request()->order_no);
            $orderInfo = $this->cartService->getOrderInfoForCustomer(request()->order_no);
            return view('customers.order_success',compact('orderInfo'));
        } catch (\Exception $e) {
            return abort(404);
        }
    }
}
