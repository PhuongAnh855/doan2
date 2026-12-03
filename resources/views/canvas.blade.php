<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nội Thất 2D Studio - Dự toán thiết kế</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; color: #0f172a; }

        .navbar-custom { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }

        /* Segment Filter Compact */
        .room-filter-container { background: #e2e8f0; padding: 3px; border-radius: 8px; }
        .btn-filter {
            border: none; background: transparent; color: #475569; font-weight: 600; font-size: 11.5px;
            padding: 4px 6px; border-radius: 6px; transition: all 0.2s ease;
        }
        .btn-filter.active { background: #ffffff; color: #2563eb; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }

        /* Furniture Card Compact */
        .furniture-card {
            cursor: pointer; transition: all 0.2s ease; border: 1px solid #e2e8f0; border-radius: 8px; background: #ffffff;
        }
        .furniture-card:hover {
            transform: translateY(-1px); border-color: #3b82f6; box-shadow: 0 3px 8px rgba(59,130,246,0.12);
        }

        /* Canvas Styles */
        #canvas-container {
            width: 380px !important; height: 380px !important;
            border: 3px solid #2563eb; background-color: #ffffff; position: relative;
            overflow: hidden !important;
            background-image: radial-gradient(#94a3b8 1.5px, transparent 1.5px); background-size: 20px 20px;
            border-radius: 12px; box-shadow: 0 6px 12px -2px rgba(0,0,0,0.06); box-sizing: border-box; flex-shrink: 0;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        .canvas-item {
            position: absolute; border: 2px solid #1e40af; background-color: #dbeafe; color: #1e3a8a;
            cursor: move; display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 600; user-select: none; box-sizing: border-box;
            border-radius: 6px; text-align: center; padding: 2px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.1s ease;
        }

        .canvas-item.selected {
            border: 2.5px solid #ef4444 !important; color: #7f1d1d !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.3); z-index: 10;
        }

        /* Toolbar Action Buttons Compact & Clean */
        .btn-action {
            display: inline-flex; align-items: center; gap: 5px; font-weight: 600; font-size: 12px;
            padding: 6px 11px; border-radius: 7px; border: none; white-space: nowrap; transition: all 0.2s ease;
        }
        .btn-action-rotate { background: #fef3c7; color: #92400e; }
        .btn-action-rotate:hover { background: #fde68a; color: #78350f; }
        
        .btn-action-delete { background: #ffe4e6; color: #be123c; }
        .btn-action-delete:hover { background: #fecdd3; color: #9f1239; }

        .btn-action-save { background: #dcfce7; color: #15803d; }
        .btn-action-save:hover { background: #bbf7d0; color: #166534; }

        .btn-action-print { background: #2563eb; color: #ffffff; }
        .btn-action-print:hover { background: #1d4ed8; color: #ffffff; }

        /* Custom Color Swatch Inputs Compact */
        .color-control-badge {
            display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px;
            background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 11.5px; font-weight: 600; color: #334155;
        }
        .color-picker-input {
            width: 20px; height: 20px; border: none; padding: 0; background: none; cursor: pointer; border-radius: 50%;
        }

        .print-only { display: none !important; }

        /* ÉP CỨNG ĐỊNH DẠNG IN A4 CHUẨN ĐỒ ÁN */
        @media print {
            @page { size: A4 portrait; margin: 10mm; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; box-sizing: border-box !important; }
            html, body { background: white !important; font-size: 10pt !important; color: #000 !important; margin: 0 !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .print-only { display: block !important; }

            .print-header-box { border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 16px; }
            .print-info-row { display: flex !important; justify-content: space-between !important; align-items: center !important; white-space: nowrap !important; font-size: 9.5pt !important; margin-top: 6px !important; }
            .print-grid-layout { display: flex !important; flex-direction: row !important; justify-content: space-between !important; align-items: flex-start !important; gap: 20px !important; width: 100% !important; }
            .print-col-left { width: 360px !important; flex: 0 0 360px !important; }
            .print-col-right { flex: 1 !important; width: auto !important; }

            #canvas-container {
                width: 360px !important; height: 360px !important;
                border: 2px solid #0f172a !important; background-color: #ffffff !important;
                overflow: hidden !important; position: relative !important; box-shadow: none !important; border-radius: 4px !important;
            }

            .table-print { width: 100% !important; border-collapse: collapse !important; font-size: 10pt !important; border: 1px solid #cbd5e1 !important; }
            .table-print th { background-color: #f1f5f9 !important; border-bottom: 2px solid #94a3b8 !important; padding: 8px !important; text-align: left !important; }
            .table-print td { border-bottom: 1px solid #e2e8f0 !important; padding: 8px !important; }

            .total-print-box {
                background-color: #fef2f2 !important; border: 1px solid #fecaca !important; border-radius: 4px !important; padding: 10px 14px !important; margin-top: 14px !important; display: flex !important; justify-content: space-between !important; align-items: center !important;
            }

            .signature-box { margin-top: 30px !important; display: flex !important; justify-content: flex-end !important; }
            .signature-inner { text-align: center !important; width: 220px !important; }
        }
    </style>
</head>
<body>

<!-- Navbar Màn hình -->
<nav class="navbar navbar-dark navbar-custom shadow-sm mb-3 no-print py-2.5">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold fs-5 d-flex align-items-center">
            <i class="bi bi-box-seam-fill me-2 text-primary fs-5"></i>NỘI THẤT 2D STUDIO
        </span>
        <div class="d-flex align-items-center gap-3">
            <a href="/designs" class="btn btn-outline-light btn-sm px-3 py-1.5 rounded-2"><i class="bi bi-folder2-open me-1"></i>Bản Vẽ Đã Lưu</a>
            <span class="badge bg-secondary bg-opacity-50 text-white font-monospace px-3 py-2 rounded-2 border border-secondary">
                Sinh viên: Lê Phương Anh | MSSV: 236530 | Lớp: DH23TIN08
            </span>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    
    <!-- HEADER BÁO CÁO IN -->
    <div class="print-only print-header-box">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="text-uppercase fw-bold text-dark mb-0" style="font-size: 15pt;">BÁO CÁO DỰ TOÁN THIẾT KẾ NỘI THẤT 2D</h3>
            <span class="badge bg-dark text-white px-2 py-1" style="font-size: 8.5pt;">ĐỒ ÁN NỘI THẤT 2D</span>
        </div>
        <div class="print-info-row">
            <span><strong>Sinh viên:</strong> Lê Phương Anh</span>
            <span><strong>MSSV:</strong> 236530</span>
            <span><strong>Lớp:</strong> DH23TIN08</span>
            <span><strong>Ngày xuất:</strong> <span id="print-date"></span></span>
        </div>
    </div>

    <div class="print-grid-layout row g-3">
        
        <!-- Cột trái: Thư viện nội thất (col-md-3 - Gọn gàng) -->
        <div class="col-md-3 no-print">
            <div class="card shadow-sm border-0 rounded-3 mb-3">
                <div class="card-header bg-white py-2.5 border-0">
                    <h6 class="mb-0 fw-bold text-dark fs-6"><i class="bi bi-grid-fill text-primary me-2"></i>Thư Viện Nội Thất</h6>
                </div>
                <div class="card-body p-2.5 pt-0">
                    <!-- Tab lọc loại phòng gọn -->
                    <div class="room-filter-container d-flex flex-wrap gap-1 mb-2.5">
                        <button class="btn-filter active flex-fill" onclick="filterRoom('all', this)">Tất cả</button>
                        <button class="btn-filter flex-fill" onclick="filterRoom('khach', this)">Khách</button>
                        <button class="btn-filter flex-fill" onclick="filterRoom('bep', this)">Bếp</button>
                        <button class="btn-filter flex-fill" onclick="filterRoom('ngu', this)">Ngủ</button>
                        <button class="btn-filter flex-fill" onclick="filterRoom('tam', this)">Tắm</button>
                    </div>

                    <div id="furniture-list" class="d-flex flex-column gap-2" style="max-height: 500px; overflow-y: auto;">
                        @foreach($categories as $category)
                            @foreach($category->furnitureItems as $item)
                                @php
                                    $roomType = 'khach';
                                    $catName = mb_strtolower($category->name);
                                    if(str_contains($catName, 'bếp') || str_contains($catName, 'ăn')) $roomType = 'bep';
                                    elseif(str_contains($catName, 'giường') || str_contains($catName, 'ngủ')) $roomType = 'ngu';
                                    elseif(str_contains($catName, 'tắm') || str_contains($catName, 'vệ sinh')) $roomType = 'tam';
                                @endphp
                                <div class="furniture-card p-2 furniture-item-node" data-room="{{ $roomType }}" onclick="addItemToCanvas({{ json_encode($item) }})">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-semibold text-dark" style="font-size: 13px;">{{ $item->name }}</div>
                                            <small class="text-muted" style="font-size: 11px;"><i class="bi bi-aspect-ratio me-1"></i>{{ $item->width }}×{{ $item->length }} cm</small>
                                        </div>
                                        <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1" style="font-size: 11px;">{{ number_format($item->price) }} đ</span>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột giữa: Canvas 2D Studio (col-md-6 - Rộng rãi & Cân đối) -->
        <div class="col-md-6 print-col-left d-flex flex-column align-items-center">
            <div class="card shadow-sm border-0 rounded-3 w-100 p-3 align-items-center">
                
                <!-- Thanh công cụ chính đầy đủ nút bấm không ngắt hàng -->
                <div class="d-flex justify-content-between align-items-center w-100 mb-2.5 no-print">
                    <h6 class="mb-0 fw-bold text-dark text-nowrap me-2 fs-6">
                        <i class="bi bi-bounding-box me-1.5 text-primary"></i>Mặt Bằng Phòng 2D
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn-action btn-action-rotate" onclick="rotateSelected()"><i class="bi bi-arrow-clockwise fs-6"></i> Xoay 90°</button>
                        <button class="btn-action btn-action-delete" onclick="clearSelected()"><i class="bi bi-trash3 fs-6"></i> Xóa món</button>
                        <button class="btn-action btn-action-save" onclick="saveDesign()"><i class="bi bi-cloud-arrow-up fs-6"></i> Lưu</button>
                        <button class="btn-action btn-action-print" onclick="printReport()"><i class="bi bi-printer fs-6"></i> In báo cáo</button>
                    </div>
                </div>

                <!-- Thanh công cụ phụ gọn màu -->
                <div class="d-flex justify-content-between align-items-center w-100 mb-2.5 no-print p-2 bg-light rounded-2 border">
                    <div class="color-control-badge">
                        <i class="bi bi-palette-fill text-primary"></i>
                        <span>Màu món:</span>
                        <input type="color" id="item-color-picker" class="color-picker-input" value="#dbeafe" onchange="changeSelectedItemColor(this.value)">
                    </div>
                    <div class="color-control-badge">
                        <i class="bi bi-layers-fill text-secondary"></i>
                        <span>Màu sàn:</span>
                        <input type="color" id="floor-color-picker" class="color-picker-input" value="#ffffff" onchange="changeFloorColor(this.value)">
                    </div>
                    <div class="color-control-badge">
                        <i class="bi bi-square-fill text-info"></i>
                        <span>Màu tường:</span>
                        <input type="color" id="wall-color-picker" class="color-picker-input" value="#2563eb" onchange="changeWallColor(this.value)">
                    </div>
                </div>

                <div class="print-only mb-2 fw-bold text-dark" style="font-size: 11pt;">
                    <i class="bi bi-bounding-box me-1"></i>MẶT BẰNG PHÒNG 2D
                </div>
                
                <div id="canvas-container"></div>
            </div>
        </div>

        <!-- Cột phải: Dự toán chi phí (col-md-3 - Nhỏ gọn) -->
        <div class="col-md-3 print-col-right">
            <div class="card shadow-sm border-0 rounded-3 cost-print-card">
                <div class="card-header bg-white py-2.5 border-0 no-print">
                    <h6 class="mb-0 fw-bold text-dark fs-6"><i class="bi bi-calculator-fill text-success me-2"></i>Dự Toán Chi Phí</h6>
                </div>
                <div class="card-body p-0">
                    
                    <div class="mb-2.5 no-print px-3 pt-1">
                        <label class="form-label small font-weight-bold text-muted mb-1" style="font-size: 11px;">TÊN BẢN VẼ</label>
                        <input type="text" id="design-title" class="form-control form-control-sm rounded-2" value="Mặt bằng thiết kế mẫu" oninput="syncTitle()">
                    </div>

                    <div class="print-only mb-2 fw-bold text-dark" style="font-size: 10.5pt; border-bottom: 1px dashed #cbd5e1; padding-bottom: 4px;">
                        <i class="bi bi-file-text me-1"></i>Bản vẽ: <span id="print-title-text">Mặt bằng thiết kế mẫu</span>
                    </div>

                    <div class="table-responsive px-3">
                        <table class="table table-hover align-middle table-print mb-0">
                            <thead>
                                <tr>
                                    <th class="small text-uppercase text-muted" style="font-size: 11px;">Tên món</th>
                                    <th class="small text-uppercase text-muted" style="text-align: right !important; font-size: 11px;">Đơn giá</th>
                                </tr>
                            </thead>
                            <tbody id="cost-table-body">
                                <tr><td colspan="2" class="text-center text-muted py-3" style="font-size: 13px;">Chưa chọn nội thất</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="total-print-box mx-3 my-3">
                        <span class="fw-bold text-dark" style="font-size: 13px;">TỔNG CHI PHÍ:</span>
                        <span class="fw-bold text-danger fs-6" id="total-cost">0 đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KHUNG CHỮ KÝ BẢN IN -->
    <div class="print-only signature-box">
        <div class="signature-inner">
            <p class="mb-1 fw-bold">Người lập báo cáo</p>
            <p class="text-muted small mb-4" style="font-size: 8.5pt;">(Ký và ghi rõ họ tên)</p>
            <p class="fw-bold text-uppercase mb-0" style="font-size: 11pt;">Lê Phương Anh</p>
        </div>
    </div>

</div>

<script>
    const CANVAS_SIZE = 380;
    let canvasItems = [];
    let selectedIndex = null;
    let currentFloorColor = '#ffffff';
    let currentWallColor = '#2563eb';

    function filterRoom(room, btn) {
        document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('.furniture-item-node').forEach(item => {
            if (room === 'all' || item.getAttribute('data-room') === room) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function changeSelectedItemColor(color) {
        if (selectedIndex !== null) {
            canvasItems[selectedIndex].color = color;
            renderCanvas();
        }
    }

    function changeFloorColor(color) {
        currentFloorColor = color;
        document.getElementById('canvas-container').style.backgroundColor = color;
    }

    function changeWallColor(color) {
        currentWallColor = color;
        document.getElementById('canvas-container').style.borderColor = color;
    }

    function syncTitle() {
        document.getElementById('print-title-text').innerText = document.getElementById('design-title').value;
    }

    function getItemDimensions(item) {
        const isRotated = (item.rotation % 180 !== 0);
        return {
            w: isRotated ? item.length : item.width,
            h: isRotated ? item.width : item.length
        };
    }

    function addItemToCanvas(item) {
        const widthPx = Math.max(Math.round(item.width * 0.45), 36);
        const lengthPx = Math.max(Math.round(item.length * 0.45), 36);

        const newItem = {
            id: Date.now(),
            furniture_item_id: item.id,
            name: item.name,
            price: parseFloat(item.price),
            width: widthPx,
            length: lengthPx,
            pos_x: 20 + (canvasItems.length * 15) % 120,
            pos_y: 20 + (canvasItems.length * 15) % 120,
            rotation: 0,
            color: '#dbeafe'
        };

        canvasItems.push(newItem);
        selectedIndex = canvasItems.length - 1;
        renderCanvas();
        updateCostTable();
    }

    function renderCanvas() {
        const container = document.getElementById('canvas-container');
        container.innerHTML = '';

        canvasItems.forEach((item, index) => {
            const dims = getItemDimensions(item);
            
            item.pos_x = Math.max(0, Math.min(CANVAS_SIZE - dims.w, item.pos_x));
            item.pos_y = Math.max(0, Math.min(CANVAS_SIZE - dims.h, item.pos_y));

            const el = document.createElement('div');
            el.className = 'canvas-item' + (selectedIndex === index ? ' selected' : '');
            el.style.width = item.width + 'px';
            el.style.height = item.length + 'px';
            el.style.left = item.pos_x + 'px';
            el.style.top = item.pos_y + 'px';
            el.style.backgroundColor = item.color || '#dbeafe';
            el.style.transform = `rotate(${item.rotation}deg)`;
            el.innerText = item.name;

            el.onmousedown = (e) => {
                e.stopPropagation();
                selectedIndex = index;
                document.getElementById('item-color-picker').value = item.color || '#dbeafe';
                
                document.querySelectorAll('.canvas-item').forEach((node, i) => {
                    node.classList.toggle('selected', i === index);
                });

                let startX = e.clientX - item.pos_x;
                let startY = e.clientY - item.pos_y;

                function moveAt(e) {
                    const currentDims = getItemDimensions(item);
                    const maxX = CANVAS_SIZE - currentDims.w;
                    const maxY = CANVAS_SIZE - currentDims.h;

                    item.pos_x = Math.max(0, Math.min(maxX, e.clientX - startX));
                    item.pos_y = Math.max(0, Math.min(maxY, e.clientY - startY));

                    el.style.left = item.pos_x + 'px';
                    el.style.top = item.pos_y + 'px';
                }

                document.onmousemove = moveAt;
                document.onmouseup = () => {
                    document.onmousemove = null;
                    document.onmouseup = null;
                };
            };

            container.appendChild(el);
        });
    }

    function rotateSelected() {
        if (selectedIndex !== null) {
            const item = canvasItems[selectedIndex];
            item.rotation = (item.rotation + 90) % 360;
            
            const dims = getItemDimensions(item);
            if (item.pos_x + dims.w > CANVAS_SIZE) item.pos_x = Math.max(0, CANVAS_SIZE - dims.w);
            if (item.pos_y + dims.h > CANVAS_SIZE) item.pos_y = Math.max(0, CANVAS_SIZE - dims.h);

            renderCanvas();
        } else {
            alert('Vui lòng chọn một vật dụng trên mặt bằng để xoay!');
        }
    }

    function clearSelected() {
        if (selectedIndex !== null) {
            canvasItems.splice(selectedIndex, 1);
            selectedIndex = null;
            renderCanvas();
            updateCostTable();
        }
    }

    function updateCostTable() {
        const tbody = document.getElementById('cost-table-body');
        const totalEl = document.getElementById('total-cost');
        
        if (canvasItems.length === 0) {
            tbody.innerHTML = '<tr><td colspan="2" class="text-center text-muted py-3" style="font-size: 13px;">Chưa chọn nội thất</td></tr>';
            totalEl.innerText = '0 đ';
            return;
        }

        let html = '';
        let total = 0;

        canvasItems.forEach(item => {
            total += item.price;
            html += `<tr>
                <td class="fw-semibold text-dark" style="font-size: 12.5px;">${item.name}</td>
                <td class="text-end fw-bold text-dark" style="text-align: right !important; font-size: 12.5px;">${new Intl.NumberFormat('vi-VN').format(item.price)} đ</td>
            </tr>`;
        });

        tbody.innerHTML = html;
        totalEl.innerText = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
    }

    function printReport() {
        selectedIndex = null;
        renderCanvas();
        document.getElementById('print-date').innerText = new Date().toLocaleDateString('vi-VN');
        syncTitle();
        window.print();
    }

    function saveDesign() {
        if (canvasItems.length === 0) {
            alert('Vui lòng thêm ít nhất một món nội thất vào bản vẽ!');
            return;
        }

        const title = document.getElementById('design-title').value;
        const totalCost = canvasItems.reduce((sum, item) => sum + item.price, 0);

        fetch('/designs/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                title: title,
                room_width: 5.0,
                room_length: 5.0,
                total_cost: totalCost,
                floor_color: currentFloorColor,
                wall_border_color: currentWallColor,
                items: canvasItems
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
            }
        });
    }
</script>

</body>
</html>
