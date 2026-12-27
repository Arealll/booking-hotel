                    <!-- Info boxes -->
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon text-bg-primary shadow-sm">
                                    <i class="bi bi-people-fill"></i>
                                </span>

                                <div class="info-box-content">
                                    <span class="info-box-text">Tamu</span>
                                    <span class="info-box-number">{{ $jumlahTamu ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon text-bg-success shadow-sm">
                                    <i class="bi bi-door-open-fill"></i>
                                </span>

                                <div class="info-box-content">
                                    <span class="info-box-text">Kamar</span>
                                    <span class="info-box-number">{{ $jumlahKamar ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon text-bg-warning shadow-sm">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </span>

                                <div class="info-box-content">
                                    <span class="info-box-text">Reservasi</span>
                                    <span class="info-box-number">{{ $jumlahReservasi ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon text-bg-danger shadow-sm">
                                    <i class="bi bi-cash-stack"></i>
                                </span>

                                <div class="info-box-content">
                                    <span class="info-box-text">Pembayaran</span>
                                    <span class="info-box-number">{{ $jumlahPembayaran ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.row -->
