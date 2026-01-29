<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Sekolah - SIMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .navbar-simas { 
            background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%); 
        }
        .container-main { 
            max-width: 1200px; 
            margin: 30px auto; 
            padding: 0 20px; 
        }
        .card-simas { 
            border-radius: 10px; 
            box-shadow: 0 3px 15px rgba(0,0,0,0.08); 
            border: none; 
        }
        .status-paid { background-color: #d1e7dd; color: #0f5132; border-color: #badbcc; }
        .status-pending { background-color: #fff3cd; color: #664d03; border-color: #ffecb5; }
        .status-overdue { background-color: #f8d7da; color: #842029; border-color: #f5c2c7; }
        .payment-method { border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; margin-bottom: 10px; cursor: pointer; }
        .payment-method:hover { border-color: #10B981; background-color: rgba(16, 185, 129, 0.05); }
        .payment-method.selected { border-color: #10B981; background-color: rgba(16, 185, 129, 0.1); }
        .progress-payment { height: 10px; border-radius: 5px; }
        .invoice-item:hover { background-color: rgba(16, 185, 129, 0.05); }
    </style>
</head>
<body>
    <!-- Navbar Konsisten -->
    <nav class="navbar navbar-simas navbar-expand-lg text-white shadow">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="{{ route('orangtua.dashboard') }}">
                <i class="fas fa-school me-2"></i> SIMAS - Portal Orang Tua
            </a>
            <div class="d-flex align-items-center">
                <span class="me-3"><i class="fas fa-user me-1"></i> Sri Wahyuni</span>
                <a href="{{ route('orangtua.dashboard') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container-main">
        <!-- HEADER KONSISTEN -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-primary mb-1"><i class="fas fa-credit-card me-2"></i> Pembayaran Sekolah</h2>
                <p class="text-muted">Kelas X IPA 3 | Tahun Ajaran 2025/2026</p>
            </div>
            <a href="{{ route('orangtua.dashboard') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- Ringkasan Keuangan -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card card-simas h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-wallet fa-2x text-primary"></i>
                        </div>
                        <h5 class="card-title text-muted">Total Tagihan</h5>
                        <h2 class="text-primary fw-bold">Rp 8.5 Jt</h2>
                        <p class="text-muted mb-0">Semester 1 2025/2026</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <h5 class="card-title text-muted">Sudah Dibayar</h5>
                        <h2 class="text-success fw-bold">Rp 6.2 Jt</h2>
                        <p class="text-muted mb-0">73% terbayar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                        <h5 class="card-title text-muted">Tunggakan</h5>
                        <h2 class="text-warning fw-bold">Rp 2.3 Jt</h2>
                        <p class="text-muted mb-0">Jatuh tempo: 30 Jan 2026</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-simas h-100">
                    <div class="card-body text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-calendar-alt fa-2x text-info"></i>
                        </div>
                        <h5 class="card-title text-muted">Angsuran</h5>
                        <h2 class="text-info fw-bold">5/8</h2>
                        <p class="text-muted mb-0">5 dari 8 angsuran lunas</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Pembayaran -->
        <div class="card card-simas mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i> Progress Pembayaran Semester 1</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Status Pembayaran</span>
                        <span class="fw-bold">73% (Rp 6.200.000 / Rp 8.500.000)</span>
                    </div>
                    <div class="progress progress-payment">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 73%;"></div>
                    </div>
                </div>
                
                <div class="row text-center mt-4">
                    <div class="col-md-3">
                        <div class="p-3 border rounded">
                            <h5 class="text-success">4</h5>
                            <small>Lunas</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 border rounded">
                            <h5 class="text-warning">1</h5>
                            <small>Menunggu</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 border rounded">
                            <h5 class="text-danger">1</h5>
                            <small>Terlambat</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 border rounded">
                            <h5 class="text-info">2</h5>
                            <small>Akan Datang</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Siswa -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card card-simas h-100">
                    <div class="card-header bg-info text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i> Informasi Siswa & Tagihan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <td width="140"><strong>Nama Siswa</strong></td>
                                        <td>: Andika Pratama</td>
                                    </tr>
                                    <tr>
                                        <td><strong>NIS</strong></td>
                                        <td>: 20230045</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kelas</strong></td>
                                        <td>: X IPA 3</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <td width="140"><strong>Tahun Ajaran</strong></td>
                                        <td>: 2025/2026</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Tagihan</strong></td>
                                        <td>: Rp 8.500.000</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Bendahara</strong></td>
                                        <td>: Ibu Ani Wijaya</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Penting:</strong> Pembayaran setelah tanggal jatuh tempo dikenakan denda keterlambatan sebesar 0.1% per hari.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card card-simas h-100">
                    <div class="card-header bg-warning text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i> Tagihan Mendesak</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-clock me-2"></i> Uang Gedung</h6>
                            <p class="mb-1"><strong>Jumlah:</strong> Rp 2.000.000</p>
                            <p class="mb-1"><strong>Jatuh Tempo:</strong> 30 Jan 2026</p>
                            <p class="mb-0"><strong>Status:</strong> <span class="badge bg-danger">BELUM LUNAS</span></p>
                        </div>
                        <button class="btn btn-danger w-100" onclick="showPaymentModal()">
                            <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Tagihan -->
        <div class="card card-simas mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i> Daftar Tagihan Semester 1 2025/2026</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="10%">No</th>
                                <th width="25%">Jenis Tagihan</th>
                                <th width="15%">Jumlah</th>
                                <th width="15%">Jatuh Tempo</th>
                                <th width="15%">Tanggal Bayar</th>
                                <th width="10%">Status</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="invoice-item">
                                <td>1</td>
                                <td><strong>SPP Januari 2026</strong></td>
                                <td>Rp 500.000</td>
                                <td>10 Jan 2026</td>
                                <td>5 Jan 2026</td>
                                <td><span class="badge status-paid">LUNAS</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="showInvoice(1)">
                                        <i class="fas fa-receipt"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="invoice-item">
                                <td>2</td>
                                <td><strong>SPP Februari 2026</strong></td>
                                <td>Rp 500.000</td>
                                <td>10 Feb 2026</td>
                                <td>-</td>
                                <td><span class="badge status-pending">MENUNGGU</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning" onclick="showPaymentModal()">
                                        <i class="fas fa-credit-card"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="invoice-item">
                                <td>3</td>
                                <td><strong>Uang Gedung</strong></td>
                                <td>Rp 2.000.000</td>
                                <td>30 Jan 2026</td>
                                <td>-</td>
                                <td><span class="badge status-overdue">TERLAMBAT</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" onclick="showPaymentModal()">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="invoice-item">
                                <td>4</td>
                                <td><strong>Uang Praktikum</strong></td>
                                <td>Rp 750.000</td>
                                <td>15 Des 2025</td>
                                <td>10 Des 2025</td>
                                <td><span class="badge status-paid">LUNAS</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="showInvoice(4)">
                                        <i class="fas fa-receipt"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="invoice-item">
                                <td>5</td>
                                <td><strong>Uang OSIS</strong></td>
                                <td>Rp 250.000</td>
                                <td>30 Nov 2025</td>
                                <td>25 Nov 2025</td>
                                <td><span class="badge status-paid">LUNAS</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="showInvoice(5)">
                                        <i class="fas fa-receipt"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="invoice-item">
                                <td>6</td>
                                <td><strong>Uang Buku Paket</strong></td>
                                <td>Rp 1.500.000</td>
                                <td>15 Okt 2025</td>
                                <td>10 Okt 2025</td>
                                <td><span class="badge status-paid">LUNAS</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="showInvoice(6)">
                                        <i class="fas fa-receipt"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="2" class="text-end"><strong>TOTAL:</strong></td>
                                <td><strong>Rp 8.500.000</strong></td>
                                <td colspan="4"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Metode Pembayaran -->
        <div class="card card-simas mb-4">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0"><i class="fas fa-university me-2"></i> Metode Pembayaran Tersedia</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="payment-method" onclick="selectPaymentMethod('transfer')" id="method-transfer">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-exchange-alt fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Transfer Bank</h6>
                                    <p class="text-muted mb-0 small">BCA, Mandiri, BNI, BRI</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="payment-method" onclick="selectPaymentMethod('virtual-account')" id="method-virtual-account">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-mobile-alt fa-2x text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Virtual Account</h6>
                                    <p class="text-muted mb-0 small">Bayar via ATM/Mobile Banking</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="payment-method" onclick="selectPaymentMethod('qris')" id="method-qris">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-qrcode fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">QRIS</h6>
                                    <p class="text-muted mb-0 small">Scan QR Code via E-Wallet</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Pembayaran akan diproses maksimal 1x24 jam pada hari kerja. Simpan bukti transfer untuk konfirmasi.
                </div>
            </div>
        </div>

        <!-- History Pembayaran -->
        <div class="card card-simas">
            <div class="card-header bg-info text-white py-3">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i> Riwayat Pembayaran Terakhir</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card border-success h-100">
                            <div class="card-body">
                                <h6 class="text-success">SPP Januari 2026</h6>
                                <p class="mb-1"><strong>Rp 500.000</strong></p>
                                <p class="mb-1"><small>Tanggal: 5 Jan 2026</small></p>
                                <p class="mb-0"><small>Metode: Transfer BCA</small></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-success h-100">
                            <div class="card-body">
                                <h6 class="text-success">Uang Praktikum</h6>
                                <p class="mb-1"><strong>Rp 750.000</strong></p>
                                <p class="mb-1"><small>Tanggal: 10 Des 2025</small></p>
                                <p class="mb-0"><small>Metode: Virtual Account</small></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-success h-100">
                            <div class="card-body">
                                <h6 class="text-success">Uang OSIS</h6>
                                <p class="mb-1"><strong>Rp 250.000</strong></p>
                                <p class="mb-1"><small>Tanggal: 25 Nov 2025</small></p>
                                <p class="mb-0"><small>Metode: QRIS</small></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Note untuk Presentasi -->
        <div class="alert alert-info mt-4">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-info-circle fa-2x"></i>
                </div>
                <div>
                    <h6 class="alert-heading mb-2">Fitur Pembayaran untuk Orang Tua</h6>
                    <ul class="mb-0">
                        <li><strong>Dashboard keuangan</strong> dengan ringkasan tagihan dan tunggakan</li>
                        <li><strong>Daftar tagihan lengkap</strong> dengan status pembayaran real-time</li>
                        <li><strong>Multiple payment methods</strong>: transfer bank, virtual account, QRIS</li>
                        <li><strong>Notifikasi otomatis</strong> untuk tagihan mendesak dan jatuh tempo</li>
                        <li><strong>Riwayat pembayaran</strong> dengan bukti transaksi digital</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran (Sederhana) -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-credit-card me-2"></i> Konfirmasi Pembayaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jenis Tagihan</label>
                        <input type="text" class="form-control" value="Uang Gedung" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="text" class="form-control" value="Rp 2.000.000" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="paymentMethodSelect">
                            <option value="transfer">Transfer Bank</option>
                            <option value="virtual-account">Virtual Account</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Pastikan jumlah transfer sesuai dengan tagihan. Selisih atau kekurangan akan mengakibatkan pembayaran tidak diproses.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="processPayment()">Konfirmasi Pembayaran</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedMethod = 'transfer';
        
        function selectPaymentMethod(method) {
            selectedMethod = method;
            
            // Remove selected class from all
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Add selected class to clicked method
            document.getElementById(`method-${method}`).classList.add('selected');
        }
        
        function showPaymentModal() {
            const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
            modal.show();
        }
        
        function showInvoice(invoiceId) {
            alert(`Menampilkan invoice #${invoiceId} (simulasi: invoice akan ditampilkan dalam PDF)`);
            // In real implementation, this would open a PDF or detail view
        }
        
        function processPayment() {
            const method = document.getElementById('paymentMethodSelect').value;
            alert(`Pembayaran diproses dengan metode: ${method}. Anda akan diarahkan ke halaman pembayaran.`);
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
            modal.hide();
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Select first payment method by default
            selectPaymentMethod('transfer');
            
            // Highlight overdue items
            document.querySelectorAll('.status-overdue').forEach(el => {
                el.closest('tr').style.backgroundColor = 'rgba(220, 53, 69, 0.1)';
            });
        });
    </script>
</body>
</html>