<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regenerative Agrotech Ltd.| New Inquiry Received</title>
</head>
<body style="font-family: Arial, sans-serif; font-size: 14px; margin: 0; padding: 0; color: #333;">
    <div style="width: 95%; max-width: 600px; margin: 10px auto; background-color: #fff; border: 1px solid #ddd; padding: 20px;">

        <!-- Header -->
        <div style="text-align: center; margin-bottom: 20px;">
             <h1 style="text-align: center;font-size: 40px;"><?php echo e($siteInfo->name ?? 'Kyoritsu Bangladesh'); ?></h1>
            <h1 style="height: 2px; background-color: #16f0d3; margin: 10px 0 0 0; font-size: 0;"></h1>
            <h2 style="color: #58595b; font-size: 20px; margin-top: 10px;">New Inquiry Received</h2>
        </div>

        <!-- Customer Details -->
        <div style="border: 1px solid #ddd; padding: 15px; background-color: #fff;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 12px; border: 1px solid #ddd; background-color: #f2f2f2; font-weight: bold;">Full Name:</td>
                    <td style="padding: 8px 12px; border: 1px solid #ddd;"><?php echo e($data['contact_name'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 12px; border: 1px solid #ddd; background-color: #f2f2f2; font-weight: bold;">Email:</td>
                    <td style="padding: 8px 12px; border: 1px solid #ddd;"><?php echo e($data['contact_email'] ?? 'N/A'); ?></td>
                </tr>

                <tr>
                    <td style="padding: 8px 12px; border: 1px solid #ddd; background-color: #f2f2f2; font-weight: bold;">Phone:</td>
                    <td style="padding: 8px 12px; border: 1px solid #ddd;"><?php echo e($data['contact_telephone'] ?? 'N/A'); ?></td>
                </tr>

                <tr>
                    <td style="padding: 8px 12px; border: 1px solid #ddd; background-color: #f2f2f2; font-weight: bold;">Subject:</td>
                    <td style="padding: 8px 12px; border: 1px solid #ddd;"><?php echo e($data['contact_subject'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 12px; border: 1px solid #ddd; background-color: #f2f2f2; font-weight: bold;">Message:</td>
                    <td style="padding: 8px 12px; border: 1px solid #ddd;"><?php echo e($data['inquiry_message'] ?? 'N/A'); ?></td>
                </tr>
            </table>
        </div>

        <!-- Footer Contact Info -->
        <div style="background-color: #f2f2f2; padding: 15px 0; margin-top: 20px; text-align: center;">
            <table style="width: 100%; border-collapse: collapse;">
                 <tr>
                    <td style="text-align: center; padding: 0 5px;">
                        <table style="display: inline-block; border-collapse: collapse;">
                            <tr>
                                <td>📞</td>
                                <td style="padding-left: 5px; font-size: 12px; color: #555;"><?php echo e($siteInfo->phone ?? 'N/A'); ?></td>
                            </tr>
                        </table>
                    </td>
                    <td style="text-align: center; padding: 0 5px;">
                        <table style="display: inline-block; border-collapse: collapse;">
                            <tr>
                                <td>🌐</td>
                                <td style="padding-left: 5px; font-size: 12px; color: #555;">farm.com.bd<br><?php echo e($siteInfo->email ?? 'N/A'); ?></td>
                            </tr>
                        </table>
                    </td>
                    <td style="text-align: center; padding: 0 5px;">
                        <table style="display: inline-block; border-collapse: collapse;">
                            <tr>
                                <td>📍</td>
                                <td style="padding-left: 5px; font-size: 12px; color: #555;"><?php echo e($siteInfo->address ?? 'N/A'); ?></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <div style="background-color:#1cc761; height:40px; margin-top: 10px;"></div>
    </div>
</body>
</html>
<?php /**PATH /home/uniqtahg/public_html/resources/views/website/layouts/email/contact_customer_reply.blade.php ENDPATH**/ ?>