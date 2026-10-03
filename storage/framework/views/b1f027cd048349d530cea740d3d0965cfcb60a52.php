
<?php $__env->startSection('description', 'Tools E-commerce'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('customer_content'); ?>
    <div class="dashboard_main_content">
        <style media="screen">
            .alert {
                background: #f8d7da;
                padding: 5px 10px;
                border-radius: 8px;
            }

            .animation-ctn {
                text-align: center;
                margin: 5em auto;
            }

            @-webkit-keyframes checkmark {
                0% {
                    stroke-dashoffset: 100px
                }

                100% {
                    stroke-dashoffset: 200px
                }
            }

            @-ms-keyframes checkmark {
                0% {
                    stroke-dashoffset: 100px
                }

                100% {
                    stroke-dashoffset: 200px
                }
            }

            @keyframes checkmark {
                0% {
                    stroke-dashoffset: 100px
                }

                100% {
                    stroke-dashoffset: 0px
                }
            }

            @-webkit-keyframes checkmark-circle {
                0% {
                    stroke-dashoffset: 480px
                }

                100% {
                    stroke-dashoffset: 960px;

                }
            }

            @-ms-keyframes checkmark-circle {
                0% {
                    stroke-dashoffset: 240px
                }

                100% {
                    stroke-dashoffset: 480px
                }
            }

            @keyframes checkmark-circle {
                0% {
                    stroke-dashoffset: 480px
                }

                100% {
                    stroke-dashoffset: 960px
                }
            }

            @keyframes colored-circle {
                0% {
                    opacity: 0
                }

                100% {
                    opacity: 100
                }
            }

            /* other styles */
            /* .svg svg {
                      display: none
                      }
                      */
            .inlinesvg .svg svg {
                display: inline
            }

            /* .svg img {
                      display: none
                      } */

            .icon--order-success svg polyline {
                -webkit-animation: checkmark 0.3s ease-in-out 0.9s backwards;
                animation: checkmark 0.3s ease-in-out 0.9s backwards
            }

            .icon--order-success svg circle {
                -webkit-animation: checkmark-circle 0.6s ease-in-out backwards;
                animation: checkmark-circle 0.6s ease-in-out backwards;
            }

            .icon--order-success svg circle#colored {
                -webkit-animation: colored-circle 0.6s ease-in-out 0.7s backwards;
                animation: colored-circle 0.6s ease-in-out 0.7s backwards;
            }
        </style>

        <div class="animation-ctn">
            <div class="icon icon--order-success svg">
                <svg xmlns="http://www.w3.org/2000/svg" width="154px" height="154px">
                    <g fill="none" stroke="#22AE73" stroke-width="2">
                        <circle cx="77" cy="77" r="72"
                            style="stroke-dasharray:480px, 480px; stroke-dashoffset: 960px;"></circle>
                        <circle id="colored" fill="#22AE73" cx="77" cy="77" r="72"
                            style="stroke-dasharray:480px, 480px; stroke-dashoffset: 960px;"></circle>
                        <polyline class="st0" stroke="#fff" stroke-width="10" points="43.5,77.8 63.7,97.9 112.2,49.4 "
                            style="stroke-dasharray:100px, 100px; stroke-dashoffset: 200px;" />
                    </g>
                </svg>
            </div>
            <br />
            <h2>Order Success</h2>
            <p>Order No: <?php echo e($orderInfo->order_no); ?></p>
            <p>Order Date: <?php echo e($orderInfo->order_date); ?></p>
            <p>Order Amount: BDT. <?php echo e($orderInfo->total_amount); ?></p>
            <span class="alert">Please Press <a
                    href="<?php echo e(route('customer.orders')); ?>?order_no=<?php echo e($orderInfo->order_no); ?>"><b>Goto Order List</b></a> To
                Go Order List.</span><br>
            <a class="btn btn-primary" href="<?php echo e(route('customer.invoicePrint',['order_no'=>$orderInfo->order_no])); ?>">
              <i class="fa fa-print"></i>  Print Invoice </a>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customers.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/order_success.blade.php ENDPATH**/ ?>