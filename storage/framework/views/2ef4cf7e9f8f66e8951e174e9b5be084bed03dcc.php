<!DOCTYPE html>
<html>

<head>
    <title>Tools Bangladesh-Quotation</title>
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style type="text/css">
        /* Basic Styles */
body {
    font-family: Arial, sans-serif !important;
    font-size: 14px !important;
    margin: 0 !important;
    padding: 0 !important;
    color: #000 !important;
}

.container {
    width: 80% !important;
    margin: auto !important;
    padding: 20px !important;
}

table {
    border-collapse: collapse !important;
    width: 100% !important;
}

/* Table Styles */
.data-table thead th, .data-table tbody td, .data-table tbody th {
    border: 1px solid #333 !important;
    padding: 5px !important;
    text-align: left !important;
}

/* Header and Footer */
@page {
    header: page-header;
    footer: page-footer;
}

.footer {
    background-color: #f2f2f2 !important;
    padding: 10px 20px !important;
    text-align: center !important;
}

.footer-container {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 50px !important;
}

.footer-item {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

.footer-item i {
    font-size: 20px !important;
    color: #333 !important;
}

/* Lower Red Strip */
.lower-part {
    height: 60px !important;
    background-color: #ff0000 !important;
    width: 100% !important;
}

/* Table Wrapper */
.table-wrapper {
    display: flex !important;
    justify-content: space-between !important;
    gap: 20px !important;
    margin-top: 20px !important;
}

.table-wrapper table {
    width: 48% !important;
    border-collapse: collapse !important;
}

/* Terms and Conditions */
.terms-conditions {
    width: 100% !important;
    margin-top: 20px !important;
    padding: 10px !important;
}

.terms-conditions h2 {
    font-size: 14px !important;
    font-weight: bold !important;
    text-decoration: underline !important;
}

.terms-conditions td {
    padding: 5px !important;
}

.terms-conditions td:first-child {
    width: 10% !important;
    font-weight: bold !important;
}

/* ========================== */
/*        Print Styles        */
/* ========================== */
@media print {
    body {
    font-family: Arial, sans-serif !important;
    font-size: 14px !important;
    margin: 0 !important;
    padding: 0 !important;
    color: #000 !important;
}

.container {
    width: 80% !important;
    margin: auto !important;
    padding: 20px !important;
}

table {
    border-collapse: collapse !important;
    width: 100% !important;
}

/* Table Styles */
.data-table thead th, .data-table tbody td, .data-table tbody th {
    border: 1px solid #333 !important;
    padding: 5px !important;
    text-align: left !important;
}

/* Header and Footer */
@page {
    header: page-header;
    footer: page-footer;
}

.footer {
    background-color: #f2f2f2 !important;
    padding: 10px 20px !important;
    text-align: center !important;
}

.footer-container {
    display: flex !important ;
    justify-content: center !important ;
    align-items: center !important ;
    gap: 50px !important ;
}

.footer-item {
    display: flex !important ;
    align-items: center !important ;
    gap: 10px !important ;
}

.footer-item i {
    font-size: 20px !important ;
    color: #333 !important ;
}

/* Lower Red Strip */
.lower-part {
    height: 60px !important ;
    background-color: #ff0000 !important ;
    width: 100% !important ;
}

/* Table Wrapper */
.table-wrapper {
    display: flex !important ;
    justify-content: space-between !important ;
    gap: 20px !important ;
    margin-top: 20px !important ;
}

.table-wrapper table {
    width: 48% !important ;
    border-collapse: collapse !important;
}

/* Terms and Conditions */
.terms-conditions {
    width: 100% !important !important;
    margin-top: 20px !important !important;
    padding: 10px !important;
}

.terms-conditions h2 {
    font-size: 14px !important;
    font-weight: bold !important;
    text-decoration: underline !important;
}

.terms-conditions td {
    padding: 5px !important;
}

.terms-conditions td:first-child {
    width: 10% !important;
    font-weight: bold !important;
}
img {
        max-width: 100% !important;
        height: auto !important;
        display: block !important;
    }
}

    </style>
</head>

<body>
    <div class="container">

        <htmlpageheader name="page-header">
            <div class="showroom-name" align="center">
                <img src="<?php echo e($siteInfo->logo ?? 'N/A'); ?>" height="100%" width="150px">
                
            </div>
        </htmlpageheader>

        <hr align="center" style="border: 2px solid black; position: absolute ; width: 300px ; left: 42% ;">

        <hr align="center" style="border: 1px solid #ff0000 ;">

        <h2 align="center"> QUOTATION</h2>
        <center>

            <div class="table-wrapper" style="display: flex; justify-content: space-between ; margin-top: 20px ; ">
                <!-- First Table (Left Side) -->
                <table style="width: 48% ;">
                    <tr>
                        <th align="left" width="60%">To:</th>
                        <th align="left"></th>
                    </tr>
                    <tr>
                        <td><strong>Name : </strong> <?php echo e($orderInfo->customerInfo?->name ?? 'N/A'); ?></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><strong>Phone : </strong> <?php echo e($orderInfo->deliveryAddress?->phone ?? 'N/A'); ?></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><strong>Address :</strong> <?php echo e($orderInfo->deliveryAddress?->address ?? 'N/A'); ?></td>
                        <td></td>
                    </tr>

                </table>

                <!-- Second Table (Right Side) -->
                <table style="width: 48% ; text-align:end;">
                    <tr>
                        <td><strong>Order Id : </strong> <?php echo e($orderInfo->order_no ?? 'N/A'); ?></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><strong>Order Date :</strong> <?php echo e($orderInfo->order_date ?? 'N/A'); ?></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><strong>Print Date : </strong> <?php echo e(date('d F,Y h:i A')); ?></td>
                        <td></td>
                    </tr>
                </table>
            </div>
            <hr align="center" style=" border: 1px solid black;">
        </center>

        <center>
            <table class="data-table" style="width:100%;margin-top: 20px;">
                <thead>
                    <tr>
                        <th align="center" width="5%">Sl/No</th>
                        <th align="center" width="40%">Brand</th>
                        <th align="center" width="40%">Product Description</th>
                        <th align="center" width="10%">Quantity</th>
                        <th align="center" width="15%">Rate</th>
                        <th align="center" width="15%">Discount</th>
                        <th align="center" width="15%">Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $orderInfo->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $orderItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td align="center"><?php echo e(++$key); ?></td>
                            <td><?php echo e($orderItem->brand_name ?? 'N/A'); ?></td>
                            <td><?php echo e($orderItem->product_name ?? 'N/A'); ?></td>
                            <td align="center"><?php echo e($orderItem->quantity ?? '0'); ?></td>
                            <td align="right"><?php echo e(priceFormat($orderItem->sell_rate ?? '0.00')); ?></td>
                            <td align="right"><?php echo e(priceFormat($orderItem->discount ?? '0.00')); ?></td>
                            <td align="right"><?php echo e(priceFormat($orderItem->sell_price ?? '0.00')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <th align="right" colspan="6">Sub Total :</th>
                        <th align="right"><?php echo e(priceFormat($orderInfo->product_price ?? '0.00')); ?></th>
                    </tr>
                    <tr>
                        <th align="right" colspan="6">Product Discount :</th>
                        <th align="right"><?php echo e(priceFormat($orderInfo->product_discount ?? '0.00')); ?></th>
                    </tr>
                    <tr>
                        <th align="right" colspan="6">Invoice Discount :</th>
                        <th align="right"><?php echo e(priceFormat($orderInfo->invoice_discount ?? '0.00')); ?></th>
                    </tr>
                    <tr>
                        <th align="right" colspan="6">Shiping Charge :</th>
                        <th align="right"><?php echo e(priceFormat($orderInfo->delivery_charge ?? '0.00')); ?></th>
                    </tr>
                    <tr>
                        <th align="right" colspan="6">Grand Total :</th>
                        <th align="right"><?php echo e(priceFormat($orderInfo->total_amount ?? '0.00')); ?></th>
                    </tr>
                </tbody>
            </table>
        </center>
        <div class="terms-container">

            <div class="terms-conditions">
                <h2>Terms & Conditions:</h2>
                <table>
                    <tr>
                        <td>1. Manufacturer</td>
                        <td>: As per the products</td>
                    </tr>
                    <tr>
                        <td>2. Country of Origin</td>
                        <td>: Following the product</td>
                    </tr>
                    <tr>
                        <td>3. Warranty</td>
                        <td>: 12 months against any manufacturing defects</td>
                    </tr>
                    <tr>
                        <td>4. Payment</td>
                        <td>: 100% advanced along with the work order</td>
                    </tr>
                    <tr>
                        <td>5. Delivery Time</td>
                        <td>: Ready Stock</td>
                    </tr>
                    <tr>
                        <td>6. VAT</td>
                        <td>: Excluding</td>
                    </tr>
                    <tr>
                        <td>7. Training</td>
                        <td>: If required</td>
                    </tr>
                </table>
            </div>

            <div class="">
                <p>Hope our offer will fulfil your requirements. If you have any query, please feel free to contact us.
                    <br>We are looking forward to receive your queries & interest.
                </p>


            </div>
        </div>

        <htmlpagefooter name="page-footer">

            <table style="width:100%;margin-top:100px; margin-bottom: 20px;">
                <tr>
                    <th align="left">
                        <span style="border-top:1px solid black; padding: 5px;">Customer</span>
                    </th>
                    <th align="right">
                        <span style="border-top:1px solid black; padding: 5px;">Authorised</span>
                    </th>
                </tr>
            </table>
        </htmlpagefooter>

        <footer class="footer">
            <div class="footer-container">
                <div class="footer-item">
                    <i class="fa-solid fa-phone"></i>
                    <span><?php echo e($siteInfo->phone ?? 'N/A'); ?></span>
                </div>
                <div class="footer-item">
                    <i class="fa-solid fa-globe"></i>
                    <span>www.tools.com.bd<br><?php echo e($siteInfo->email ?? 'N/A'); ?></span>
                </div>
                <div class="footer-item" style="width: 300px;">
                    <i class="fa-solid fa-location-dot"></i>
                    <span> <?php echo e($siteInfo->address ?? 'N/A'); ?></span>
                </div>
            </div>
        </footer>

        <div class="lower-part"></div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"
        integrity="sha512-b+nQTCdtTBIRIbraqNEwsjB6UvL3UEMkXnhzd8awtCYh0Kcsjl9uEgwVFVbhoj3uu1DO1ZMacNvLoyJJiNfcvg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>

</html>
<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/order/invoice.blade.php ENDPATH**/ ?>