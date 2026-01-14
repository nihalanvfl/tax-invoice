<?php
session_start();

// Handle PDF generation with mPDF (Manual Installation - No Composer)
if (isset($_GET['generate_pdf'])) {
    // Include mPDF manually
    require_once __DIR__ . '/vendor/autoload.php';
    
    try {
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_header' => 0,
            'margin_footer' => 0
        ]);
        
        // Get the HTML content
        ob_start();
        include 'invoice_template.php';
        $html = ob_get_clean();
        
        $mpdf->WriteHTML($html);
        $mpdf->Output('Tax_Invoice_' . time() . '.pdf', 'D');
        exit;
        
    } catch (\Mpdf\MpdfException $e) {
        die('PDF Generation Error: ' . $e->getMessage());
    }
}

// Handle image uploads
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['header_image']) && $_FILES['header_image']['error'] === 0) {
        $header = $_FILES['header_image'];
        $header_ext = pathinfo($header['name'], PATHINFO_EXTENSION);
        $header_path = 'uploads/header.' . $header_ext;
        
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        
        if (move_uploaded_file($header['tmp_name'], $header_path)) {
            $_SESSION['header_image'] = $header_path;
        }
    }
    
    if (isset($_FILES['footer_image']) && $_FILES['footer_image']['error'] === 0) {
        $footer = $_FILES['footer_image'];
        $footer_ext = pathinfo($footer['name'], PATHINFO_EXTENSION);
        $footer_path = 'uploads/footer.' . $footer_ext;
        
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        
        if (move_uploaded_file($footer['tmp_name'], $footer_path)) {
            $_SESSION['footer_image'] = $footer_path;
        }
    }
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Get uploaded images
$header_image = isset($_SESSION['header_image']) ? $_SESSION['header_image'] : '';
$footer_image = isset($_SESSION['footer_image']) ? $_SESSION['footer_image'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice Generator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .upload-section {
            margin-bottom: 20px;
            padding: 20px;
            background: #f9f9f9;
            border: 2px dashed #ccc;
            text-align: center;
        }
        
        .upload-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin: 5px;
        }
        
        .upload-btn:hover {
            background: #218838;
        }
        
        .upload-info {
            margin-top: 10px;
            font-size: 12px;
            color: #666;
        }
        
        .header-image, .footer-image {
            max-width: 100%;
            height: auto;
            margin: 10px 0;
            cursor: move;
            border: 2px dashed transparent;
            transition: border 0.3s;
        }
        
        .header-image:hover, .footer-image:hover {
            border: 2px dashed #007bff;
        }
        
        .image-container {
            position: relative;
            display: inline-block;
            margin: 10px 0;
        }
        
        .image-wrapper {
            position: relative;
            display: inline-block;
        }
        
        .resize-handle {
            position: absolute;
            width: 15px;
            height: 15px;
            background: #007bff;
            border: 2px solid white;
            border-radius: 50%;
            z-index: 10;
        }
        
        .resize-handle:hover {
            background: #0056b3;
            transform: scale(1.2);
        }
        
        .resize-br {
            cursor: nwse-resize;
            right: -7px;
            bottom: -7px;
        }
        
        .resize-bl {
            cursor: nesw-resize;
            left: -7px;
            bottom: -7px;
        }
        
        .resize-tr {
            cursor: nesw-resize;
            right: -7px;
            top: -7px;
        }
        
        .resize-tl {
            cursor: nwse-resize;
            left: -7px;
            top: -7px;
        }
        
        .resize-r {
            cursor: ew-resize;
            right: -7px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .resize-l {
            cursor: ew-resize;
            left: -7px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .resize-t {
            cursor: ns-resize;
            top: -7px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .resize-b {
            cursor: ns-resize;
            bottom: -7px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .image-controls {
            position: absolute;
            top: -35px;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            padding: 5px 10px;
            border-radius: 4px;
            display: none;
        }
        
        .image-container:hover .image-controls {
            display: block;
        }
        
        .control-btn {
            background: white;
            border: none;
            padding: 3px 8px;
            margin: 0 2px;
            cursor: pointer;
            border-radius: 3px;
            font-size: 11px;
        }
        
        .control-btn:hover {
            background: #f0f0f0;
        }
        
        /* Invoice Styles - Exact Match */
        .invoice-wrapper {
            border: 2px solid #000;
            padding: 0;
            margin: 20px 0;
        }
        
        .invoice-header {
            text-align: center;
            padding: 15px;
            border-bottom: 2px solid #000;
        }
        
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .invoice-details {
            font-size: 11px;
            color: #666;
        }
        
        .invoice-number {
            color: #dc3545;
        }
        
        .info-section {
            display: flex;
            border-bottom: 2px solid #000;
        }
        
        .customer-info {
            flex: 1;
            border-right: 2px solid #000;
        }
        
        .account-info {
            flex: 1;
            padding: 15px;
        }
        
        .info-row {
            display: flex;
            border-bottom: 1px solid #000;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            width: 180px;
            padding: 10px;
            border-right: 1px solid #000;
            background: #f9f9f9;
            font-weight: bold;
            font-size: 11px;
        }
        
        .info-value {
            flex: 1;
            padding: 10px;
            font-size: 11px;
        }
        
        .account-title {
            margin-bottom: 15px;
            font-size: 13px;
            font-weight: bold;
            color: #dc3545;
        }
        
        .account-row {
            display: flex;
            padding: 3px 0;
            font-size: 11px;
        }
        
        .account-label {
            width: 120px;
            font-weight: bold;
        }
        
        .account-value {
            flex: 1;
        }
        
        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        .items-table th {
            background: #f0f0f0;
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
        
        .items-table td:nth-child(2) {
            text-align: left;
        }
        
        /* Tax Summary */
        .tax-summary {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .tax-summary th {
            background: #f0f0f0;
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
        
        .tax-summary-title {
            text-align: center;
            font-weight: bold;
            padding: 10px 0 5px 0;
            font-size: 13px;
        }
        
        .note-section {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            margin: 20px 0;
            font-size: 11px;
        }
        
        .note-section strong {
            font-weight: bold;
        }
        
        .action-buttons {
            text-align: center;
            margin: 20px 0;
        }
        
        .btn {
            padding: 12px 30px;
            margin: 0 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        @media print {
            .no-print,
            .upload-section,
            .action-buttons,
            .btn,
            .image-controls,
            .resize-handle {
                display: none !important;
            }
            
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Upload Section -->
        <div class="upload-section no-print">
            <form method="POST" enctype="multipart/form-data" id="headerUploadForm">
                <div>
                    <label for="header_image" class="upload-btn">
                        📤 Upload Header Image
                    </label>
                    <input type="file" id="header_image" name="header_image" accept="image/*" style="display: none;" onchange="handleFileSelect(this, 'header')">
                    <div class="upload-info">Recommended: 210mm width × 3.5cm height</div>
                </div>
            </form>
        </div>

        <!-- Header Image -->
        <?php if ($header_image && file_exists($header_image)): ?>
            <div style="text-align: center; margin-bottom: 20px;">
                <div class="image-container">
                    <div class="image-controls">
                        <button class="control-btn" onclick="resetImageSize('header')">Reset Size</button>
                        <button class="control-btn" onclick="centerImage('header')">Center</button>
                    </div>
                    <div class="image-wrapper" id="header-wrapper">
                        <img src="<?php echo htmlspecialchars($header_image); ?>" 
                             alt="Header" 
                             class="header-image" 
                             id="header-img"
                             draggable="false">
                        <div class="resize-handle resize-tl" data-direction="tl"></div>
                        <div class="resize-handle resize-tr" data-direction="tr"></div>
                        <div class="resize-handle resize-bl" data-direction="bl"></div>
                        <div class="resize-handle resize-br" data-direction="br"></div>
                        <div class="resize-handle resize-t" data-direction="t"></div>
                        <div class="resize-handle resize-b" data-direction="b"></div>
                        <div class="resize-handle resize-l" data-direction="l"></div>
                        <div class="resize-handle resize-r" data-direction="r"></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Invoice Content -->
        <div class="invoice-wrapper">
            <!-- Top Section with Customer Info and Account Details -->
            <div class="info-section">
                <div class="customer-info">
                    <div class="info-row">
                        <div class="info-label">Customer Name & Address</div>
                        <div class="info-value">Cash Customer</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Date</div>
                        <div class="info-value">03/01/2026</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">PO No</div>
                        <div class="info-value"></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Payment Terms</div>
                        <div class="info-value">2025-02-02</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Customer TRN</div>
                        <div class="info-value"></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Currency</div>
                        <div class="info-value">Dirham | AED</div>
                    </div>
                </div>

                <div class="account-info">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <div class="invoice-title">TAX INVOICE</div>
                        <div class="invoice-details">
                            <span class="invoice-number">Invoice No: AMSB/NV/2025/S/400</span><br>
                            <span>TRN NO : 104175675000003</span>
                        </div>
                    </div>
                    
                    <div class="account-title">ACCOUNT DETAILS:</div>
                    <div class="account-row">
                        <div class="account-label">Bank Name</div>
                        <div class="account-value">: ADCB</div>
                    </div>
                    <div class="account-row">
                        <div class="account-label">Branch</div>
                        <div class="account-value">: Ajman</div>
                    </div>
                    <div class="account-row">
                        <div class="account-label">Account Title</div>
                        <div class="account-value">: AL Amaq Marine Diving Services LLC</div>
                    </div>
                    <div class="account-row">
                        <div class="account-label">Account No</div>
                        <div class="account-value">: 10334602001</div>
                    </div>
                    <div class="account-row">
                        <div class="account-label">IBAN</div>
                        <div class="account-value">: AE300030001833046020001</div>
                    </div>
                    <div class="account-row">
                        <div class="account-label">SWIFT / BIC</div>
                        <div class="account-value">: ADCBAEAAXXX</div>
                    </div>
                </div>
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
                        <td style="text-align: left;">Laptop</td>
                        <td>50</td>
                        <td>75000</td>
                        <td>5%</td>
                        <td>3,750.00</td>
                        <td>78,750.00</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td style="text-align: left;">Dell Latitude</td>
                        <td>20</td>
                        <td>34000</td>
                        <td>5%</td>
                        <td>1,700.00</td>
                        <td>35,700.00</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td style="text-align: left;">Other products</td>
                        <td>15</td>
                        <td>27000</td>
                        <td>5%</td>
                        <td>1,350.00</td>
                        <td>28,350.00</td>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align: right; font-weight: bold;">Sub Total</td>
                        <td style="font-weight: bold;">136,000.00</td>
                        <td style="font-weight: bold;">6,800.00</td>
                        <td style="font-weight: bold;">142,800.00</td>
                    </tr>
                    <tr>
                        <td colspan="6" style="text-align: right; font-weight: bold;">Advance Amount</td>
                        <td style="font-weight: bold;">0.00</td>
                    </tr>
                    <tr>
                        <td colspan="6" style="text-align: right; font-weight: bold;">Total</td>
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
                    <th>Out Of Scope Supplies(OSCS)</th>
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

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn btn-primary" onclick="generatePDF()">Generate PDF</button>
            <button class="btn btn-success" onclick="window.print()">Print</button>
            <button class="btn btn-danger" onclick="clearImages()">Remove Images</button>
        </div>

        <!-- Footer Image -->
        <?php if ($footer_image && file_exists($footer_image)): ?>
            <div style="text-align: center; margin-top: 20px;">
                <div class="image-container">
                    <div class="image-controls">
                        <button class="control-btn" onclick="resetImageSize('footer')">Reset Size</button>
                        <button class="control-btn" onclick="centerImage('footer')">Center</button>
                    </div>
                    <div class="image-wrapper" id="footer-wrapper">
                        <img src="<?php echo htmlspecialchars($footer_image); ?>" 
                             alt="Footer" 
                             class="footer-image" 
                             id="footer-img"
                             draggable="false">
                        <div class="resize-handle resize-tl" data-direction="tl"></div>
                        <div class="resize-handle resize-tr" data-direction="tr"></div>
                        <div class="resize-handle resize-bl" data-direction="bl"></div>
                        <div class="resize-handle resize-br" data-direction="br"></div>
                        <div class="resize-handle resize-t" data-direction="t"></div>
                        <div class="resize-handle resize-b" data-direction="b"></div>
                        <div class="resize-handle resize-l" data-direction="l"></div>
                        <div class="resize-handle resize-r" data-direction="r"></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer Upload Section -->
        <div class="upload-section no-print" style="margin-top: 30px;">
            <form method="POST" enctype="multipart/form-data" id="footerUploadForm">
                <div>
                    <label for="footer_image" class="upload-btn">
                        📤 Upload Footer Image
                    </label>
                    <input type="file" id="footer_image" name="footer_image" accept="image/*" style="display: none;" onchange="handleFileSelect(this, 'footer')">
                    <div class="upload-info">Click to upload or drag and drop</div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Draggable functionality
        function makeDraggable(imgId) {
            const img = document.getElementById(imgId);
            if (!img) return;
            
            let isDragging = false;
            let startX, startY, startLeft, startTop;
            
            img.addEventListener('mousedown', function(e) {
                isDragging = true;
                startX = e.clientX;
                startY = e.clientY;
                
                const rect = img.getBoundingClientRect();
                startLeft = rect.left;
                startTop = rect.top;
                
                img.style.position = 'relative';
                img.style.cursor = 'grabbing';
                e.preventDefault();
            });
            
            document.addEventListener('mousemove', function(e) {
                if (!isDragging) return;
                
                const deltaX = e.clientX - startX;
                const deltaY = e.clientY - startY;
                
                img.style.left = deltaX + 'px';
                img.style.top = deltaY + 'px';
            });
            
            document.addEventListener('mouseup', function() {
                if (isDragging) {
                    isDragging = false;
                    img.style.cursor = 'move';
                }
            });
        }
        
        // Resizable functionality
        function makeResizable(wrapperId, imgId) {
            const wrapper = document.getElementById(wrapperId);
            const img = document.getElementById(imgId);
            if (!wrapper || !img) return;
            
            const handles = wrapper.querySelectorAll('.resize-handle');
            
            handles.forEach(handle => {
                let isResizing = false;
                let startX, startY, startWidth, startHeight, startLeft, startTop;
                let direction;
                
                handle.addEventListener('mousedown', function(e) {
                    isResizing = true;
                    direction = this.getAttribute('data-direction');
                    startX = e.clientX;
                    startY = e.clientY;
                    startWidth = img.offsetWidth;
                    startHeight = img.offsetHeight;
                    
                    const rect = img.getBoundingClientRect();
                    const parentRect = img.parentElement.getBoundingClientRect();
                    startLeft = rect.left - parentRect.left;
                    startTop = rect.top - parentRect.top;
                    
                    e.preventDefault();
                    e.stopPropagation();
                    
                    document.addEventListener('mousemove', onMouseMove);
                    document.addEventListener('mouseup', onMouseUp);
                });
                
                function onMouseMove(e) {
                    if (!isResizing) return;
                    
                    const deltaX = e.clientX - startX;
                    const deltaY = e.clientY - startY;
                    
                    let newWidth = startWidth;
                    let newHeight = startHeight;
                    let newLeft = startLeft;
                    let newTop = startTop;
                    
                    switch(direction) {
                        case 'br':
                            newWidth = startWidth + deltaX;
                            newHeight = startHeight + deltaY;
                            break;
                        case 'bl':
                            newWidth = startWidth - deltaX;
                            newHeight = startHeight + deltaY;
                            newLeft = startLeft + deltaX;
                            break;
                        case 'tr':
                            newWidth = startWidth + deltaX;
                            newHeight = startHeight - deltaY;
                            newTop = startTop + deltaY;
                            break;
                        case 'tl':
                            newWidth = startWidth - deltaX;
                            newHeight = startHeight - deltaY;
                            newLeft = startLeft + deltaX;
                            newTop = startTop + deltaY;
                            break;
                        case 'r':
                            newWidth = startWidth + deltaX;
                            break;
                        case 'l':
                            newWidth = startWidth - deltaX;
                            newLeft = startLeft + deltaX;
                            break;
                        case 't':
                            newHeight = startHeight - deltaY;
                            newTop = startTop + deltaY;
                            break;
                        case 'b':
                            newHeight = startHeight + deltaY;
                            break;
                    }
                    
                    if (newWidth > 50) {
                        img.style.width = newWidth + 'px';
                        if (direction.includes('l')) {
                            img.style.left = newLeft + 'px';
                        }
                    }
                    if (newHeight > 50) {
                        img.style.height = newHeight + 'px';
                        if (direction.includes('t')) {
                            img.style.top = newTop + 'px';
                        }
                    }
                    
                    img.style.maxWidth = 'none';
                }
                
                function onMouseUp() {
                    isResizing = false;
                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('mouseup', onMouseUp);
                }
            });
        }
        
        function resetImageSize(type) {
            const img = document.getElementById(type + '-img');
            if (img) {
                img.style.width = '';
                img.style.height = '';
                img.style.maxWidth = '100%';
                img.style.left = '0';
                img.style.top = '0';
                img.style.position = 'relative';
            }
        }
        
        function centerImage(type) {
            const img = document.getElementById(type + '-img');
            if (img) {
                img.style.left = '0';
                img.style.top = '0';
            }
        }
        
        // Initialize draggable and resizable for both images
        window.addEventListener('load', function() {
            makeDraggable('header-img');
            makeDraggable('footer-img');
            makeResizable('header-wrapper', 'header-img');
            makeResizable('footer-wrapper', 'footer-img');
        });
        
        function handleFileSelect(input, type) {
            if (input.files && input.files[0]) {
                if (type === 'header') {
                    document.getElementById('headerUploadForm').submit();
                } else {
                    document.getElementById('footerUploadForm').submit();
                }
            }
        }

        async function generatePDF() {
            // Show loading message
            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = 'Generating PDF...';
            btn.disabled = true;
            
            // Redirect to generate PDF
            window.location.href = '?generate_pdf=1';
            
            // Re-enable button after redirect
            setTimeout(() => {
                btn.textContent = originalText;
                btn.disabled = false;
            }, 3000);
        }

        function clearImages() {
            if (confirm('Are you sure you want to remove uploaded images?')) {
                window.location.href = '?clear=1';
            }
        }

        <?php
        if (isset($_GET['clear'])) {
            unset($_SESSION['header_image']);
            unset($_SESSION['footer_image']);
            echo "window.location.href = '" . $_SERVER['PHP_SELF'] . "';";
        }
        ?>
    </script>
</body>
</html>