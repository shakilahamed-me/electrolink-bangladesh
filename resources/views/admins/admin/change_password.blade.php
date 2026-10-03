<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Change Password</h5>
            <button type="button" class="close cp-close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form id="change_password_form" autocomplete="off">
            @csrf
            <div class="modal-body">
                <div id="cp_message" class="mb-1"></div>
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>New Password (min 8 characters)</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary cp-close">Cancel</button>
                <button type="submit" class="btn btn-primary" id="cp_submit">Update Password</button>
            </div>
        </form>
    </div>
</div>

<script>
    function cpCloseModal() {
        $('#common_modal').removeClass('show').hide().attr('aria-hidden', 'true');
        $('body').removeClass('modal-open').css('padding-right', '');
        $('.modal-backdrop').remove();
        $('#common_modal').html('');
    }
    $(document).off('click.cp').on('click.cp', '.cp-close', cpCloseModal);
    $('#change_password_form').on('submit', function(e) {
        e.preventDefault();
        var $msg = $('#cp_message');
        var $btn = $('#cp_submit').prop('disabled', true);
        $msg.html('');
        $.ajax({
            type: 'POST',
            url: "{{ route('admin.profile.password.update') }}",
            data: $(this).serialize(),
            success: function(res) {
                if (res.status) {
                    $msg.html('<div class="alert alert-success p-1">' + res.message + '</div>');
                    setTimeout(cpCloseModal, 1200);
                } else {
                    $msg.html('<div class="alert alert-danger p-1">' + (res.warningMessage || 'Failed.') + '</div>');
                    $btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                var text = 'Something went wrong.';
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    text = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                $msg.html('<div class="alert alert-danger p-1">' + text + '</div>');
                $btn.prop('disabled', false);
            }
        });
    });
</script>
