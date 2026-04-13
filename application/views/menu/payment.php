<!-- Begin Page Content -->
<div class="container-fluid pt-3">
    <h2 class="mb-4 text-center">Choose Your Payment Method</h2>
    <div class="row justify-content-center">
        <!-- E-Wallet Options -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title text-center">E-Wallet</h4>
                </div>
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-4">
                            <img src="<?= base_url('assets/img/ewallet/gopay.png'); ?>" alt="GoPay" class="img-fluid"
                                style="max-height: 80px;">
                            <p>GoPay</p>
                        </div>
                        <div class="col-4">
                            <img src="<?= base_url('assets/img/ewallet/ovo.png'); ?>" alt="OVO" class="img-fluid"
                                style="max-height: 80px;">
                            <p>OVO</p>
                        </div>
                        <div class="col-4">
                            <img src="<?= base_url('assets/img/ewallet/dana.png'); ?>" alt="DANA" class="img-fluid"
                                style="max-height: 80px;">
                            <p>DANA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bank Transfer Options -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title text-center">Bank Transfer</h4>
                </div>
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-4">
                            <img src="<?= base_url('assets/img/banks/bca.png'); ?>" alt="BCA" class="img-fluid"
                                style="max-height: 80px;">
                            <p>BCA</p>
                        </div>
                        <div class="col-4">
                            <img src="<?= base_url('assets/img/banks/mandiri.png'); ?>" alt="Mandiri" class="img-fluid"
                                style="max-height: 80px;">
                            <p>Mandiri</p>
                        </div>
                        <div class="col-4">
                            <img src="<?= base_url('assets/img/banks/bni.png'); ?>" alt="BNI" class="img-fluid"
                                style="max-height: 80px;">
                            <p>BNI</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- QRIS Payment -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title text-center">QRIS</h4>
                </div>
                <div class="card-body text-center">
                    <p>Scan the QR Code below to complete your payment:</p>
                    <img src="<?= base_url('assets/img/qris/qris_sample.png'); ?>" alt="QRIS" class="img-fluid"
                        style="max-height: 200px;">
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="<?= base_url('menu'); ?>" class="btn btn-secondary">Back to Menu</a>
        <a href="<?= base_url('menu/confirm_payment'); ?>" class="btn btn-primary">Confirm Payment</a>
    </div>
</div>
<!-- End Page Content -->

<style>
    .card img {
        transition: transform 0.3s ease;
    }

    .card img:hover {
        transform: scale(1.1);
    }
</style>