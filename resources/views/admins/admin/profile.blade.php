@extends('admins.layouts.master')
@section('title', 'User Profile')
@push('css')
    <style>
        .table th,
        .table td {
            padding: 0.2rem 0.2rem;
            !important;
        }

        .img-fluid {
            max-width: 280px;
            height: auto;
            border-radius: 10px;
            border: 1px solid #405189;
        }
    </style>
@endpush
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="row match-height">


                <div class="col-xl-8 col-md-8 col-12">
                    <div class="card-body">
                        <form id="ajax_form" action="{{ route('admin.profile.update') }}" method="POST">
                            @csrf
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <h2>Profile Information</h2>
                                </div>

                            </div>

                            <div class="row mt-1" id="profileData">
                                <div class="col-md-6 form-group">
                                    <strong>First Name:</strong>
                                    <input type="text" name="first_name" placeholder="Enter first name"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->first_name }}"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Last Name:</strong>
                                    <input type="text" name="last_name" placeholder="Enter last name"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->last_name }}"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Phone:</strong>
                                    <input type="text" name="phone" placeholder="Enter phone number"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->phone }}"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Email:</strong>
                                    <input type="email" name="email" placeholder="Enter email address"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->email }}"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-12 form-group">
                                    <strong>Address:</strong>
                                    <textarea class="form-control custom-input" name="address" rows="3" readonly>{{ auth('admin')->user()->address ?? 'Update your address' }}</textarea>
                                    <span class="text-danger"></span>
                                </div>

                                <div class="col-md-12 profile-actions" style="text-align: right;">
                                    <button type="button" class="btn btn-primary" id="eidtProfile">
                                        <i data-feather="edit-2" class="me-50"></i> Edit Profile
                                    </button>
                                    <button type="submit" class="btn btn-primary" style="display: none;" id="save-btn">
                                        <i data-feather="save" class="me-50"></i> Update Profile
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-4 col-md-4 col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <img id="profile-avatar-preview" src="{{ auth('admin')->user()->photo }}" class="mb-3 img-fluid" alt="User Avatar"
                                onerror="this.onerror=null;this.src='https://thinksport.com.au/wp-content/uploads/2020/01/avatar-.jpg';">
                            <form id="profileAvater" action="{{ route('admin.profile.update.avater') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <input id="upload" name="photo" hidden type="file" accept="image/*" />
                                <label for="upload" class="btn btn-primary waves-effect waves-float waves-light col-12"
                                    tabindex="0">
                                    <i data-feather="upload" class="me-50"></i> Upload New Photo
                                </label>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $("#eidtProfile").click(function() {
            $("#profileData textarea").attr("readonly", false);
            $("#profileData input").attr("readonly", false);
            $('#save-btn').show();
            $('#eidtProfile').hide();
        });

        $("#save-btn").click(function() {
            $("#profileData textarea").attr("readonly", true);
            $("#profileData input").attr("readonly", true);
            $('#eidtProfile').hide();
        });

        $("#upload").change(function() {
            var form = $("#profileAvater")[0];
            if (!form || !this.files || !this.files[0]) return;
            var formData = new FormData(form);
            $.ajax({
                type: 'POST',
                url: $("#profileAvater").attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status) {
                        successMessage(res.message);
                        if (res.photo) {
                            $('#profile-avatar-preview, .user-nav + .avatar img').attr('src', res.photo);
                        }
                    } else if (res.warningMessage) {
                        warningMessage(res.warningMessage);
                    }
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to upload photo.';
                    errorMessage(msg);
                }
            });
        });
    </script>
@endpush
