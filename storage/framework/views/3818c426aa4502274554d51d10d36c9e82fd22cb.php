<!DOCTYPE html>
<html>

<head>
    <title>Invoice - <?php echo e($orderInfo->order_no); ?></title>

</head>

<body style="font-family: Arial, sans-serif; font-size: 14px; margin: 0; padding: 0; color: #333;">
    <div style="width: 95%; margin: 10px auto; background-color: #fff;">
        <!-- Header -->
       <div style="text-align: center; margin-bottom: 20px;">
    <img src="<?php echo e($siteInfo->logo ?? 'N/A'); ?>" alt="Company Logo" style="max-width: 150px; height: auto;">
       <h1 style="height: 2px; background-color: #ff0000; margin-bottom: -3px;"></h1>
        <h1 style="height: 4px; background-color: #58595b; width: 250px; display: inline-block; text-align: center !important; margin:0 auto;"></h1>

    <h2 style="text-align: center; color: #58595b; margin-bottom: 0; margin-top: 0;">QUOTATION</h2>
</div>
        <!-- Customer and Order Details -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">To:</th>
                        </tr>
                        <tr>
                            <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><strong>Name:</strong> <?php echo e($orderInfo->customerInfo?->name ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><strong>Phone:</strong> <?php echo e($orderInfo->deliveryAddress?->phone ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><strong>Address:</strong> <?php echo e($orderInfo->deliveryAddress?->address ?? 'N/A'); ?></td>
                        </tr>
                    </table>
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <table style="width: 100%; border-collapse: collapse; text-align: right;">
                        <tr>
                            <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><strong>Order ID:</strong> <?php echo e($orderInfo->order_no ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><strong>Order Date:</strong> <?php echo e($orderInfo->order_date ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><strong>Print Date:</strong> <?php echo e(date('d F, Y h:i A')); ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <hr style="border: 0; height: 1px; background: #ddd; margin: 20px 0;">

        <!-- Order Items Table -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <thead>
                <tr>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Sl/No</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Brand</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Product Description</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Quantity</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Rate</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Discount</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Price</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $orderInfo->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $orderItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: center; font-size: 14px;"><?php echo e(++$key); ?></td>
                        <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><?php echo e($orderItem->brand_name ?? 'N/A'); ?></td>
                        <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: left; font-size: 14px;"><?php echo e($orderItem->product_name ?? 'N/A'); ?></td>
                        <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: center; font-size: 14px;"><?php echo e($orderItem->quantity ?? '0'); ?></td>
                        <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px;"><?php echo e(priceFormat($orderItem->sell_rate ?? '0.00')); ?></td>
                        <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px;"><?php echo e(priceFormat($orderItem->discount ?? '0.00')); ?></td>
                        <td style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px;"><?php echo e(priceFormat($orderItem->sell_price ?? '0.00')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Sub Total:</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;"><?php echo e(priceFormat($orderInfo->product_price ?? '0.00')); ?></th>
                </tr>
                <tr>
                    <th colspan="6" style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Product Discount:</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;"><?php echo e(priceFormat($orderInfo->product_discount ?? '0.00')); ?></th>
                </tr>
                <tr>
                    <th colspan="6" style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Invoice Discount:</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;"><?php echo e(priceFormat($orderInfo->invoice_discount ?? '0.00')); ?></th>
                </tr>
                <tr>
                    <th colspan="6" style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Shipping Charge:</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;"><?php echo e(priceFormat($orderInfo->delivery_charge ?? '0.00')); ?></th>
                </tr>
                <tr>
                    <th colspan="6" style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;">Grand Total:</th>
                    <th style="padding: 5px 10px; border: 1px solid #ddd; text-align: right; font-size: 14px; background-color: #f2f2f2; font-weight: bold;"><?php echo e(priceFormat($orderInfo->total_amount ?? '0.00')); ?></th>
                </tr>
            </tfoot>
        </table>

        <!-- Terms and Conditions -->
        <div style="margin-top: 7px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">
            <strong>In Word : </strong>
            
        </div>
        <!-- Terms and Conditions -->
<div style="margin-top: 7px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">
    <h2 style="font-size: 16px; color: #333; margin-bottom: 0; text-decoration: underline;">Terms & Conditions:</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 2px; width: 30%; font-weight: bold;">1. Manufacturer</td>
            <td style="padding: 2px;">: As per the products</td>
        </tr>
        <tr>
            <td style="padding: 2px; width: 30%; font-weight: bold;">2. Country of Origin</td>
            <td style="padding: 2px;">: Following the product</td>
        </tr>
        <tr>
            <td style="padding: 2px; width: 30%; font-weight: bold;">3. Warranty</td>
            <td style="padding: 2px;">: 12 months against any manufacturing defects</td>
        </tr>
        <tr>
            <td style="padding: 2px; width: 30%; font-weight: bold;">4. Payment</td>
            <td style="padding: 2px;">: 100% advanced along with the work order</td>
        </tr>
        <tr>
            <td style="padding: 2px; width: 30%; font-weight: bold;">5. Delivery Time</td>
            <td style="padding: 2px;">: Ready Stock</td>
        </tr>
        <tr>
            <td style="padding: 2px; width: 30%; font-weight: bold;">6. VAT</td>
            <td style="padding: 2px;">: Excluding</td>
        </tr>
        <tr>
            <td style="padding: 2px; width: 30%; font-weight: bold;">7. Training</td>
            <td style="padding: 2px;">: If required</td>
        </tr>
    </table>
</div>

      <!-- Footer -->
<div style="margin-top: 10px; padding: 15px; background-color: #f2f2f2; text-align: center; border-top: 1px solid #ddd;">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <!-- Phone -->
            <td style="text-align: center; vertical-align: middle;">
                <table style="display: inline-block; border-collapse: collapse;">
                    <tr>
                        <td style="vertical-align: middle;">
                            <img src="<?php echo e(asset('/images/call.png')); ?>" style="height: 30px; width: 30px;">
                        </td>
                        <td style="vertical-align: middle; padding-left: 10px;">
                            <span style="font-size: 14px;"><?php echo e($siteInfo->phone ?? 'N/A'); ?></span>
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Website & Email -->
            <td style="text-align: center; vertical-align: middle;">
                <table style="display: inline-block; border-collapse: collapse;">
                    <tr>
                        <td style="vertical-align: middle;">
                            <img src="<?php echo e(asset('/images/global.png')); ?>" style="height: 30px; width: 30px;">
                        </td>
                        <td style="vertical-align: middle; padding-left: 10px;">
                            <span style="font-size: 14px;">www.tools.com.bd<br><?php echo e($siteInfo->email ?? 'N/A'); ?></span>
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Address -->
            <td style="text-align: center; vertical-align: middle;">
                <table style="display: inline-block; border-collapse: collapse;">
                    <tr>
                        <td style="vertical-align: middle;">
                            <img src="<?php echo e(asset('/images/location.png')); ?>" style="height: 30px; width: 30px; border-radius: 52px;">
                        </td>
                        <td style="vertical-align: middle; padding-left: 10px;">
                            <span style="font-size: 14px;"><?php echo e($siteInfo->address ?? 'N/A'); ?></span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>
<div style="background-color:red; height:40px;"></div>
    </div>
</body>

</html>
<?php /**PATH /home/uniqtahg/public_html/resources/views/customers/invoice.blade.php ENDPATH**/ ?>