<!-- Begin Page Content -->
<div class="container-fluid pt-3">
    <h2 class="mb-4">Your Cart</h2>
    <?php if (!empty($cart)): ?>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Process</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($cart as $index => $item):
                    $price = floatval(str_replace(['Rp.', ','], '', $item['price'])); // Parse price to number
                    $total += $price;
                    ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><img src="<?= $item['image']; ?>" alt="<?= $item['name']; ?>" style="width: 100px;"></td>
                        <td><?= $item['name']; ?></td>
                        <td><?= $item['price']; ?></td>
                        <td>
                            <button class="btn btn-success btn-sm" disabled>Awaiting Confirm</button>
                        </td>
                        <td>
                            <a href="<?= base_url('menu/remove_from_cart/' . $index); ?>"
                                class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-right mr-5">
            <h4>Total: Rp. <?= number_format($total, 0, ',', '.'); ?></h4>
        </div>
        <div class="text-right mt-3">
            <button class="btn btn-primary" id="nextBtn">Next</button>
        </div>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
</div>

<!-- Modal for User Data Form -->
<div class="modal fade" id="userDataModal" tabindex="-1" aria-labelledby="userDataModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userDataModalLabel">Fill Your Personal Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="userDataForm">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="nik">NIK</label>
                        <input type="text" class="form-control" id="nik" name="nik" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="photo">Photo</label>
                        <input type="file" class="form-control-file" id="photo" name="photo" accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label for="photoWithId">Photo with ID Card</label>
                        <input type="file" class="form-control-file" id="photoWithId" name="photoWithId"
                            accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label for="signature">Signature</label>
                        <input type="file" class="form-control-file" id="signature" name="signature" accept="image/*"
                            required>
                    </div>
                    <!-- Rental Details -->
                    <div class="form-group">
                        <label for="rentalDate">Rental Date</label>
                        <input type="date" class="form-control" id="rentalDate" name="rentalDate" required>
                    </div>
                    <div class="form-group">
                        <label for="rentalDuration">Duration (Days)</label>
                        <input type="number" class="form-control" id="rentalDuration" name="rentalDuration" required>
                    </div>
                    <div class="form-group">
                        <label for="returnDate">Return Date</label>
                        <input type="date" class="form-control" id="returnDate" name="returnDate" required>
                    </div>
                    <!-- Payment Options -->
                    <div class="form-group">
                        <label for="paymentMethod">Payment Method</label>
                        <select class="form-control" id="paymentMethod" name="paymentMethod" required>
                            <option value="">Select Payment Method</option>
                            <optgroup label="Bank Transfer">
                                <option value="BRI">BRI</option>
                                <option value="BCA">BCA</option>
                            </optgroup>
                            <optgroup label="E-Wallet">
                                <option value="Gopay">Gopay</option>
                                <option value="Shopeepay">Shopeepay</option>
                            </optgroup>
                        </select>
                    </div>
                    <!-- Rental Terms & Conditions -->
                    <ul>
                        <li>Penyewa wajib menyerahkan salinan identitas resmi (KTP, SIM, atau paspor) yang masih
                            berlaku.</li>
                        <li>Durasi penyewaan kamera sesuai dengan waktu yang disepakati antara penyewa dan penyedia.
                        </li>
                        <li>Biaya penyewaan kamera ditentukan sesuai daftar harga yang berlaku dan dibayarkan di awal
                            sebelum kamera diserahkan.</li>
                        <li>Penyewa bertanggung jawab atas penggunaan kamera selama masa penyewaan dan wajib menjaga
                            kamera dalam kondisi baik.</li>
                        <li>Keterlambatan pengembalian akan dikenakan denda.</li>
                        <li>Segala kerusakan, kehilangan, atau pencurian menjadi tanggung jawab penyewa.</li>
                        <li>Penyewa dilarang menggunakan kamera untuk tujuan ilegal atau melanggar hukum.</li>
                        <li>Jika terjadi kerusakan atau kehilangan, penyewa wajib mengganti biaya perbaikan atau
                            mengganti unit yang hilang.</li>
                        <li>Pembatalan penyewaan harus dilakukan dengan pemberitahuan minimal [jumlah waktu] sebelum
                            waktu penyewaan.</li>
                        <li>Biaya yang telah dibayarkan tidak dapat dikembalikan kecuali dalam kondisi tertentu yang
                            disepakati bersama.</li>
                    </ul>
                    <div class="form-group">
                        <label><input type="checkbox" id="agreeTerms" name="agreeTerms" required> I have read and agree
                            to the rental terms and conditions.</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" form="userDataForm">Submit</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Pastikan tombol "Next" ada sebelum menambahkan event listener
    const nextBtn = document.getElementById('nextBtn');
    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            console.log('Next button clicked'); // Debug
            $('#userDataModal').modal('show');

            // Ambil data dari tabel
            const tableRows = document.querySelectorAll('table tbody tr');
            const cartData = [];

            tableRows.forEach(row => {
                const name = row.cells[2].textContent.trim();
                const price = row.cells[3].textContent.trim();
                const image = row.cells[1].querySelector('img').getAttribute('src');

                cartData.push({ name, price, image });
            });

            // Kirim data ke server
            fetch('<?= base_url("menu/save_order"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(cartData)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Data saved successfully:', data);
                    } else {
                        console.error('Failed to save data:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    } else {
        console.error('Next button not found');
    }

    document.getElementById('userDataForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const paymentMethod = formData.get('paymentMethod');

        fetch('<?= base_url("menu/process_user_data"); ?>', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())

            .then(data => {
                console.log('Server Response:', data); // Debug
                if (data.success) {
                    alert(data.message);

                    let paymentDetails = '';

                    switch (paymentMethod) {
                        case 'BRI':
                        case 'BCA':
                            paymentDetails = `<p>Bank Account Number: <strong>138992382011</strong></p>`;
                            break;
                        case 'Gopay':
                            paymentDetails = `
                                <p>Scan the QR code below to complete your payment with Gopay:</p>
                                <img src="<?= base_url('assets/payment/gopay.png'); ?>" alt="Gopay QR Code" style="width: 200px; height: 200px;">
                            `;
                            break;
                        case 'Shopeepay':
                            paymentDetails = `
                                <p>Scan the QR code below to complete your payment with Shopeepay:</p>
                                <img src="<?= base_url('assets/payment/shopeepay.jpeg'); ?>" alt="Shopeepay QR Code" style="width: 200px; height: 200px;">
                            `;
                            break;
                        default:
                            alert('Invalid payment method selected.');
                            return;
                    }

                    // Tampilan pembayaran
                    const paymentModal = document.createElement('div');
                    paymentModal.className = 'modal fade';
                    paymentModal.id = 'paymentModal';
                    paymentModal.tabIndex = -1;
                    paymentModal.setAttribute('aria-labelledby', 'paymentModalLabel');
                    paymentModal.setAttribute('aria-hidden', 'true');

                    paymentModal.innerHTML = `
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="paymentModalLabel">Payment Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>You have selected <strong>${paymentMethod}</strong> as your payment method.</p>
                                    ${paymentDetails}
                                    <p><strong>Total Amount:</strong> Rp ${data.totalAmount}</p>
                                    <p>Please scan the QR code and confirm the payment on your mobile device.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    `;

                    document.body.appendChild(paymentModal);
                    $('#paymentModal').modal('show');

                    // Simulasi konfirmasi otomatis (opsional untuk keperluan demo)
                    setTimeout(() => {
                        $('#paymentModal').modal('hide');
                        alert('Payment has been successfully processed!');
                        window.location.href = "<?= base_url('admin/index'); ?>";
                    }, 10000); // Proses selesai setelah 10 detik (simulasi)

                } else {
                    alert(data.message);
                }
            })
    });
</script>