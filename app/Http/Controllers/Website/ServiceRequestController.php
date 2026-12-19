<?php

namespace App\Http\Controllers\Website;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\ServiceRequestRepository;

class ServiceRequestController extends Controller
{
    use SystemTrait;
    protected $repository;
    /**
     * ServiceRequestController constructor.
     *
     * @param  \App\Repositories\ServiceRequestRepository  $repository
     */
    // Constructor to inject the repository
    // and initialize the repository property

    public function __construct(ServiceRequestRepository  $repository)
    {
        $this->repository = $repository;
    }

    public function requestForServices(): View
    {
        try {

            return view('website.pages.request_service');
        } catch (Exception $err) {
            $this->storeSystemError('Website', 'ServiceRequestController', 'requestForServices', substr($err->getMessage(), 0, 1000));
            abort(404);
        }
    }
    /**
     * Store a new service request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'problem_details' => 'required|string|max:1000',
            'problem_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data['status'] = 'Inactive';
        if ($request->hasFile('problem_image')) {
            $data['problem_image'] = $request->file('problem_image')->store('service-requests', 'public');
        }

        $this->repository->create($data);

        return redirect()->back()->with('success', 'Service request submitted successfully.');
    }
}
