<?php
$header_image = isset($_SESSION['header_image']) ? $_SESSION['header_image'] : '';
$footer_image = isset($_SESSION['footer_image']) ? $_SESSION['footer_image'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            margin: 10px;
        }
        
        .header-image, .footer-image {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto 10px auto;
        }
        
        .invoice-wrapper {
            border: 2px solid #000;
            margin: 10px 0;
        }
        
        .info-section {
            border-bottom: 2px solid #000;
        }
        
        .info-section table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-section td {
            vertical-align: top;
        }
        
        .customer-info {
            width: 50%;
            border-right: 2px solid #000;
        }
        
        .account-info {
            width: 50%;
            padding: 15px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-table td {
            border-bottom: 1px solid #000;
            padding: 10px;
        }
        
        .info-label {
            width: 180px;
            border-right: 1px solid #000;
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .invoice-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .invoice-details {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .invoice-number {
            color: #dc3545;
        }
        
        .account-title {
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: bold;
            color: #dc3545;
        }
        
        .account-row {
            margin-bottom: 3px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .items-table th {
            background-color: #f0f0f0;
            padding: 8px;
            border: 1px solid #000;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
        }
        
        .items-table td {
            padding: 8px;
            border: 1px solid #000;
            text-align: center;
            font-size: 11px;
        }
        
        .text-left {
            text-align: left;
        }
        
        .text-right {
            text-align: right;
        }
        
        .tax-summary-title {
            text-align: center;
            font-weight: bold;
            padding: 10px 0 5px 0;
            font-size: 13px;
        }
        
        .tax-summary {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .tax-summary th {
            background-color: #f0f0f0;
            padding: 8px;
            border: 1px solid #000;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
        }
        
        .tax-summary td {
            padding: 8px;
            border: 1px solid #000;
            text-align: center;
            font-size: 11px;
        }
        
        .note-section {
            background-color: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            margin: 15px 0;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <!-- Header Image -->
    <?php if ($header_image && file_exists($header_image)): ?>
        <img src="<?php echo $header_image; ?>" class="header-image" alt="Header">
    <?php endif; ?>

    <!-- Invoice Content -->
    <div class="invoice-wrapper">
        <!-- Top Section -->
        <div class="info-section">
            <table>
                <tr>
                    <td class="customer-info">
                        <table class="info-table">
                            <tr>
                                <td class="info-label">Customer Name & Address</td>
                                <td>Cash Customer</td>
                            </tr>
                            <tr>
                                <td class="info-label">Date</td>
                                <td>03/01/2026</td>
                            </tr>
                            <tr>
                                <td class="info-label">PO No</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="info-label">Payment Terms</td>
                                <td>2025-02-02</td>
                            </tr>
                            <tr>
                                <td class="info-label">Customer TRN</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="info-label" style="border-bottom: none;">Currency</td>
                                <td style="border-bottom: none;">Dirham | AED</td>
                            </tr>
                        </table>
                    </td>
                    <td class="account-info">
                        <div class="invoice-title">TAX INVOICE</div>
                        <div class="invoice-details">
                            <span class="invoice-number">Invoice No: AMSB/NV/2025/S/400</span><br>
                            <span>TRN NO : 104175675000003</span>
                        </div>
                        
                        <div class="account-title">ACCOUNT DETAILS:</div>
                        <div class="account-row"><strong>Bank Name</strong> : ADCB</div>
                        <div class="account-row"><strong>Branch</strong> : Ajman</div>
                        <div class="account-row"><strong>Account Title</strong> : AL Amaq Marine Diving Services LLC</div>
                        <div class="account-row"><strong>Account No</strong> : 10334602001</div>
                        <div class="account-row"><strong>IBAN</strong> : AE300030001833046020001</div>
                        <div class="account-row"><strong>SWIFT / BIC</strong> : ADCBAEAAXXX</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item<br>البند</th>
                    <th>Description<br>وصف</th>
                    <th>Qty<br>كمية</th>
                    <th>Amount<br>كمية</th>
                    <th>VAT Code<br>قانون الضرائب</th>
                    <th>Tax Amount<br>مبلغ الضريبة</th>
                    <th>Grand Total<br>المجموع الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td class="text-left">Laptop</td>
                    <td>50</td>
                    <td>75000</td>
                    <td>5%</td>
                    <td>3,750.00</td>
                    <td>78,750.00</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td class="text-left">Dell Latitude</td>
                    <td>20</td>
                    <td>34000</td>
                    <td>5%</td>
                    <td>1,700.00</td>
                    <td>35,700.00</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td class="text-left">Other products</td>
                    <td>15</td>
                    <td>27000</td>
                    <td>5%</td>
                    <td>1,350.00</td>
                    <td>28,350.00</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-right" style="font-weight: bold;">Sub Total</td>
                    <td style="font-weight: bold;">136,000.00</td>
                    <td style="font-weight: bold;">6,800.00</td>
                    <td style="font-weight: bold;">142,800.00</td>
                </tr>
                <tr>
                    <td colspan="6" class="text-right" style="font-weight: bold;">Advance Amount</td>
                    <td style="font-weight: bold;">0.00</td>
                </tr>
                <tr>
                    <td colspan="6" class="text-right" style="font-weight: bold;">Total</td>
                    <td style="font-weight: bold;">142,800.00</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Tax Summary -->
    <div class="tax-summary-title">TAX SUMMARY</div>
    <table class="tax-summary">
        <thead>
            <tr>
                <th>Exempted(EXE)</th>
                <th>Out Of Scope<br>Supplies(OSCS)</th>
                <th>Zero Rated(Zero)</th>
                <th>Disbursement(DISB)</th>
                <th>Taxable Supplies</th>
                <th>NA(NA)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>0.00</td>
                <td>0.00</td>
                <td>0.00</td>
                <td>0.00</td>
                <td>136,000.00</td>
                <td>0.00</td>
            </tr>
        </tbody>
    </table>

    <!-- Note Section -->
    <div class="note-section">
        <strong>Note:</strong> "This is a system generated invoice and does not require a hard copy. You are requested to print the same for your administrative handling."
    </div>

    <!-- Footer Image -->
    <?php if ($footer_image && file_exists($footer_image)): ?>
        <img src="<?php echo $footer_image; ?>" class="footer-image" alt="Footer">
    <?php endif; ?>
</body>
</html>