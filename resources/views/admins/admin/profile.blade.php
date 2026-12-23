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
                                <div class="col-md-12">
                                    <h2 class="mb-0">Profile Information</h2>
                                </div>
                            </div>

                            <div class="row mt-1" id="profileData">
                                <div class="col-md-6 form-group">
                                    <strong>First Name:</strong>
                                    <input type="text" name="first_name" placeholder="Enter first name"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->first_name }}" required>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Last Name:</strong>
                                    <input type="text" name="last_name" placeholder="Enter last name"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->last_name }}" required>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Phone:</strong>
                                    <input type="text" name="phone" placeholder="Enter phone number"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->phone }}" required>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Email:</strong>
                                    <input type="email" name="email" placeholder="Enter email address"
                                        class="form-control custom-input" value="{{ auth('admin')->user()->email }}" required>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-12 form-group">
                                    <strong>Address:</strong>
                                    <textarea class="form-control custom-input" name="address" rows="3" placeholder="Enter address">{{ auth('admin')->user()->address ?? '' }}</textarea>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-4 form-group">
                                    <strong>Current Password:</strong>
                                    <div class="input-group">
                                        <input type="password" name="current_password" id="profile_current_password" class="form-control custom-input" autocomplete="current-password" placeholder="Required if changing password">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-pw-btn" data-target="#profile_current_password" aria-label="Show or hide password">
                                                <i data-feather="eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 form-group">
                                    <strong>New Password (Optional):</strong>
                                    <div class="input-group">
                                        <input type="password" name="password" id="profile_new_password" class="form-control custom-input" autocomplete="new-password" minlength="8" placeholder="Leave blank to keep current">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-pw-btn" data-target="#profile_new_password" aria-label="Show or hide password">
                                                <i data-feather="eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted">Minimum 8 characters.</small>
                                </div>
                                <div class="col-md-4 form-group">
                                    <strong>Confirm New Password:</strong>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" id="profile_confirm_password" class="form-control custom-input" autocomplete="new-password" minlength="8" placeholder="Confirm new password">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-pw-btn" data-target="#profile_confirm_password" aria-label="Show or hide password">
                                                <i data-feather="eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 profile-actions" style="text-align: right;">
                                    <button type="submit" class="btn btn-primary" id="save-btn">
                                        <i data-feather="save" class="me-50"></i> Update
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

        $(document).on('click', '.toggle-pw-btn', function() {
            var $btn = $(this);
            var $input = $($btn.data('target'));
            var show = $input.attr('type') === 'password';
            $input.attr('type', show ? 'text' : 'password');
            if (window.feather && feather.icons) {
                $btn.html(feather.icons[show ? 'eye-off' : 'eye'].toSvg({ width: 16, height: 16 }));
            }
        });
    </script>
@endpush
