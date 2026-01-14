<!DOCTYPE html>
<html>
<head>
    <title>Fee Receipt - Vivekanand Defence Academy</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 20px; background-color: #f4f7f6; }
        .receipt-box { 
            border: 2px solid #87CEEB; /* Sky Blue Border */
            background-color: #fff;
            padding: 30px; 
            width: 500px; /* Reduced width */
            margin: 0 auto; 
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            position: relative;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #87CEEB;
            padding-bottom: 10px;
        }
        .header img {
            width: 80px;
            height: auto;
            position: absolute;
            left: 30px;
            top: 25px;
        }
        .header h2 { 
            margin: 0; 
            color: #007bff; /* Primary Blue from theme */
            text-transform: uppercase; 
            font-size: 20px;
            padding-left: 60px; /* Space for logo */
        }
        .header p { 
            margin: 5px 0 0 60px; 
            font-size: 14px; 
            color: #666;
        }
        .receipt-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0;
            text-decoration: underline;
            color: #333;
        }
        .info-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 8px; 
            font-size: 14px;
        }
        .info-row .label { 
            font-weight: bold; 
            color: #555;
            width: 120px;
        }
        .info-row .value {
            flex: 1;
            text-align: right;
            font-weight: 500;
        }
        .amount-box { 
            margin: 20px 0; 
            padding: 15px; 
            background-color: #e0f7fa; /* Light Sky Blue */
            border: 1px dashed #00bcd4; 
            text-align: center; 
            font-size: 20px;
            font-weight: bold;
            color: #006064;
            border-radius: 5px;
        }
        .signature-section { 
            margin-top: 50px; 
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }
        .signature-box {
            text-align: center;
            width: 150px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-bottom: 5px;
        }
        .footer { 
            text-align: center; 
            margin-top: 30px; 
            font-size: 11px; 
            color: #888;
        }
        @media print {
            body { background-color: #fff; }
            .no-print { display: none; }
            .receipt-box { box-shadow: none; border: 2px solid #87CEEB; }
        }
    </style>
</head>
<body>
    <div class="receipt-box">
        <div class="header">
            <img src="<?php echo e(asset('front/img/logo.jpg')); ?>" alt="Logo">
            <h2>Vivekanand Defence Academy</h2>
            <p>Sikar, Rajasthan</p>
        </div>
        
        <div class="receipt-title">FEE RECEIPT</div>
        
        <div class="info-row">
            <span class="label">Receipt No:</span> 
            <span class="value"><?php echo e(str_pad($fee->id, 5, '0', STR_PAD_LEFT)); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Date:</span> 
            <span class="value"><?php echo e(\Carbon\Carbon::parse($fee->payment_date)->format('d M, Y')); ?></span>
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
        
        <div class="info-row">
            <span class="label">Student Name:</span> 
            <span class="value"><?php echo e($fee->student->name); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Father's Name:</span> 
            <span class="value"><?php echo e($fee->student->father_name); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Course:</span> 
            <span class="value"><?php echo e($fee->student->course->title ?? 'N/A'); ?></span>
        </div>
        <div class="info-row">
            <span class="label">DOB:</span> 
            <span class="value"><?php echo e($fee->student->dob ? \Carbon\Carbon::parse($fee->student->dob)->format('d M, Y') : 'N/A'); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Adhar Number:</span> 
            <span class="value"><?php echo e($fee->student->adhar_number ?? 'N/A'); ?></span>
        </div>

        <div class="amount-box">
            Amount Received: ₹<?php echo e(number_format($fee->amount, 2)); ?>

        </div>

        <?php if($fee->remarks): ?>
        <div class="info-row">
            <span class="label">Remarks:</span> 
            <span class="value"><?php echo e($fee->remarks); ?></span>
        </div>
        <?php endif; ?>
        
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                Student Signature
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                Authorized Signature
            </div>
        </div>
        
        <div class="footer">
            <p>Thank you for your payment. <br> This is a computer generated receipt and does not require a physical signature.</p>
        </div>
    </div>

    <div style="text-align: center; margin-top: 20px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 25px; font-size: 16px; cursor: pointer; background: #007bff; color: #fff; border: none; border-radius: 5px;">Print Receipt</button>
        <button onclick="window.close()" style="padding: 10px 25px; font-size: 16px; margin-left: 10px; cursor: pointer; background: #6c757d; color: #fff; border: none; border-radius: 5px;">Close</button>
    </div>

    <script>
        window.onload = function() {
            // setTimeout(function() { window.print(); }, 500); 
        }
    </script>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/admin/fee/receipt.blade.php ENDPATH**/ ?>