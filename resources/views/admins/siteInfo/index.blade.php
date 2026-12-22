@extends('admins.layouts.master')
@section('title', 'Site Info Update')

@section('content')
    <div class="content-body">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Site Info Update</h4>
                {{-- <a href="#" class="btn btn-sm btn-primary">List View</a> --}}
            </div>
            <div class="card-body">
                <form id="ajax_form" action="{{ route('admin.siteInfo.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">

                        {{-- Site Name --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Site Name</strong></label>
                            <input type="text" class="form-control" name="name" value="{{ $dataInfo->name ?? '' }}"
                                placeholder="Enter site name">
                        </div>

                        {{-- Address --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Address</strong></label>
                            <input type="text" class="form-control" name="address" value="{{ $dataInfo->address ?? '' }}"
                                placeholder="Enter address">
                        </div>

                        {{-- Phone --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Phone</strong></label>
                            <input type="text" class="form-control" name="phone" value="{{ $dataInfo->phone ?? '' }}"
                                placeholder="Enter phone number">
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Email</strong></label>
                            <input type="email" class="form-control" name="email" value="{{ $dataInfo->email ?? '' }}"
                                placeholder="Enter primary email">
                        </div>

                        {{-- Email 2 (Optional) --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Email 2 (Optional)</strong></label>
                            <input type="email" class="form-control" name="email_optional" value="{{ $dataInfo->email_optional ?? '' }}"
                                placeholder="Enter secondary email">
                        </div>

                        {{-- WhatsApp Number --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>WhatsApp Number</strong></label>
                            <input type="text" class="form-control" name="whatsapp_number" value="{{ $dataInfo->whatsapp_number ?? '' }}"
                                placeholder="Enter WhatsApp number (e.g., 8801234567890)">
                            <small class="form-text text-muted">Include country code without + (e.g., 8801234567890)</small>
                        </div>

                        {{-- Logo --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Logo</strong></label>
                            <input type="file" class="form-control" name="logo" accept="image/*" id="logoInput"
                                onchange="previewImage('logoInput', 'logoPreview')">
                            <img id="logoPreview" src="{{ $dataInfo->logo ?? '#' }}" class="mt-2 img-thumbnail"
                                style="max-height: 100px; {{ empty($dataInfo->logo) ? 'display:none;' : '' }}">
                        </div>

                        {{-- Favicon --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Favicon</strong></label>
                            <input type="file" class="form-control" name="favicon" accept="image/*" id="faviconInput"
                                onchange="previewImage('faviconInput', 'faviconPreview')">
                            <img id="faviconPreview" src="{{ $dataInfo->favicon ?? '#' }}" class="mt-2 img-thumbnail"
                                style="max-height: 50px; {{ empty($dataInfo->favicon) ? 'display:none;' : '' }}">
                        </div>

                        {{-- Social Media Links --}}
                        <div class="col-md-6 mb-2">
                            <label><strong>Facebook URL</strong></label>
                            <input type="url" class="form-control" name="facebook_url"
                                value="{{ $dataInfo->facebook_url ?? '' }}" placeholder="https://facebook.com/yourpage">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Twitter URL</strong></label>
                            <input type="url" class="form-control" name="twitter_url"
                                value="{{ $dataInfo->twitter_url ?? '' }}" placeholder="https://twitter.com/yourprofile">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>LinkedIn URL</strong></label>
                            <input type="url" class="form-control" name="linkedin_url"
                                value="{{ $dataInfo->linkedin_url ?? '' }}"
                                placeholder="https://linkedin.com/in/yourprofile">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Instagram URL</strong></label>
                            <input type="url" class="form-control" name="instagram_url"
                                value="{{ $dataInfo->instagram_url ?? '' }}" placeholder="https://instagram.com/yourpage">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Pinterest URL</strong></label>
                            <input type="url" class="form-control" name="pinterest_url"
                                value="{{ $dataInfo->pinterest_url ?? '' }}"
                                placeholder="https://pinterest.com/yourprofile">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>YouTube URL</strong></label>
                            <input type="url" class="form-control" name="youtube_url"
                                value="{{ $dataInfo->youtube_url ?? '' }}"
                                placeholder="https://www.youtube.com/@yourchannel">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Portfolio PDF (Company Profile)</strong></label>
                            <input type="file" class="form-control" name="portfolio_url" accept=".pdf">
                            @if(!empty($dataInfo->portfolio_url))
                                <small class="text-success">Current PDF uploaded. <a href="{{ $dataInfo->portfolio_url }}" target="_blank">View PDF</a></small>
                            @endif
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Footer Content</strong></label>
                            <textarea class="form-control" name="footer_content" rows="4"
                                placeholder="Enter footer content">{{ $dataInfo->footer_content ?? '' }}</textarea>
                        </div>

                        {{-- Submit Buttons --}}
                        <div class="col-12 d-flex justify-content-end mt-1">
                            <button type="reset" class="btn btn-warning  mr-2">
                                <i data-feather="refresh-ccw"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary" id="save-btn">
                                <i data-feather="save"></i> Update
                            </button>

                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Preview Image Script --}}
    <script>
        function previewImage(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        }
    </script>
@endsection
