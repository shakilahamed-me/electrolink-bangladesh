<script src="<?php echo e(asset('frontend/js/plugins/jquery-3.7.1.min.js')); ?>"></script>
    <!--====== Bootstrap js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/popper.min.js')); ?>"></script>
    <!--====== Bootstrap js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/bootstrap.min.js')); ?>"></script>
    <!--====== Waypoint js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/jquery.waypoints.js')); ?>"></script>
    <!--====== CounterUp js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/jquery.counterup.min.js')); ?>"></script>
    <!--====== Slick js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/slick.min.js')); ?>"></script>
    <!--====== Magnific js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/jquery.magnific-popup.min.js')); ?>"></script>
    <!--====== Nice Select js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/jquery.nice-select.min.js')); ?>"></script>
    <!--====== AOS js ======-->
    <script src="<?php echo e(asset('frontend/js/plugins/aos.js')); ?>"></script>
    <!--====== Main js ======-->
    <script src="<?php echo e(asset('frontend/js/common.js')); ?>"></script>
    <!--====== Page specific js ======-->
    <script src="<?php echo e(asset('frontend/js/home-one.js')); ?>"></script>

    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


    <script>
        function searchProduct(search_box_id) {
            var search = $("#" + search_box_id).val();
            if (search.length > 2) {
                window.open("<?php echo e(env('APP_URL')); ?>/search/" + search, "_self");
            }
        }
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            storeVisitLog();
            $(document).on('submit', 'form#ajax_form', function(e) {
                // alert("okay");
                e.preventDefault();
                $('span.textdanger').text('');
                var url = $(this).attr('action');
                var method = $(this).attr('method');
                var formData = new FormData($(this)[0]);

                document.getElementById("submit-btn").disabled = true;
                setTimeout(function() {
                    document.getElementById("submit-btn").disabled = false;
                }, 1500);
                $.ajax({
                    type: method,
                    url: url,
                    data: formData,
                    async: false,
                    processData: false,
                    contentType: false,
                    success: function(responseData) {
                        if (responseData.status == true) {
                            successMessage(responseData.message);
                            if (responseData.redirectUrl)
                                setTimeout(function() {
                                    document.location.href = responseData.redirectUrl;
                                }, 1500);

                        } else if (responseData.status == false) {
                            if (responseData.errorMessage)
                                errorMessage(responseData.errorMessage);
                            if (responseData.warningMessage)
                                warningMessage(responseData.warningMessage)
                            if (responseData.redirectUrl)
                                setTimeout(function() {
                                    document.location.href = responseData.redirectUrl;
                                }, 1500)

                        }
                    },
                    error: function(response) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            // $(document).find('[name='+field_name+'] span').remove();
                            // $(document).find('[name='+field_name+']').after('<span class="text-danger">' +error+ '</span>');
                            errorMessage(error);
                        })
                    }
                });
            });
        });

        <?php if(session()->has('message')): ?>
            successMessage("<?php echo e(session()->get('message')); ?>");
        <?php endif; ?>
        <?php if(session()->has('errorMessage')): ?>
            errorMessage("<?php echo e(session()->get('errorMessage')); ?>");
        <?php endif; ?>
        <?php if(session()->has('warningMessage')): ?>
            warningMessage("<?php echo e(session()->get('warningMessage')); ?>");
        <?php endif; ?>

        function successMessage(msg) {
            toastr.success(msg);
        }

        function warningMessage(msg) {
            toastr.warning(msg);
        }

        function errorMessage(msg) {
            toastr.error(msg);
        }


        function storeVisitLog() {
            $.ajax({
                url: "<?php echo e(route('ajax.storeVisitLog')); ?>",
                type: 'GET',
                data: {
                    visited_url: window.location.href,
                },
                success: function(data) {

                },
                error: function(err) {
                    console.log('Error:', err);
                }
            });
        }
    </script>

<?php /**PATH C:\Users\user\Downloads\app\resources\views/website/layouts/partials/script.blade.php ENDPATH**/ ?>