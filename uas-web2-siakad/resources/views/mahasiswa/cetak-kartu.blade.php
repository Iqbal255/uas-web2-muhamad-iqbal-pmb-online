<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>KARTU PESERTA PMB - {{ $mhs->nama }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #000; line-height: 1.2; font-size: 11px; margin: 0; padding: 0; }
        .wrapper { padding: 40px; }
        
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 16px; text-transform: uppercase; letter-spacing: 1px; }
        
        /* Bingkai Utama */
        .main-border { border: 1.5px solid #000; padding: 20px; min-height: 600px; position: relative; }

        /* Tata Letak Data & Foto */
        .content-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .data-col { width: 65%; vertical-align: top; }
        .side-col { width: 35%; vertical-align: top; text-align: center; }

        /* Tabel Detail Data */
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 5px 0; vertical-align: top; }
        .label { width: 110px; text-transform: uppercase; font-weight: bold; }
        .semi { width: 10px; }

        /* Foto Box */
        .photo-box { border: 1px solid #000; display: inline-block; margin-bottom: 15px; background: #fff; }
        .photo-box img { width: 120px; height: 160px; display: block; object-fit: cover; }

        /* QR Code */
        .qr-box { margin-top: 10px; }
        .qr-box img { width: 85px; height: 85px; }

        /* Instruksi Verifikasi */
        .verification-box { margin-top: 40px; width: 100%; }
        .verif-title { font-weight: bold; text-transform: uppercase; margin-bottom: 10px; display: inline-block; border-bottom: 1px solid #000; }
        .verif-content { display: table; width: 100%; }
        .verif-label { display: table-cell; width: 150px; font-weight: bold; vertical-align: top; }
        .verif-text { display: table-cell; vertical-align: top; padding-left: 10px; }
        .verif-list { margin: 0; padding-left: 15px; }
        .verif-list li { margin-bottom: 5px; }

        /* Area Tanda Tangan */
        .signature-table { width: 100%; margin-top: 50px; text-align: center; }
        .sig-col { width: 50%; }
        .sig-space { height: 70px; }
        .sig-text { font-weight: bold; text-transform: uppercase; text-decoration: underline; }

        /* Footer Note */
        .footer-note { font-style: italic; font-size: 9px; margin-top: 80px; border-top: 1px solid #000; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h2>KARTU PESERTA PMB JALUR MANDIRI UNIVERSITAS MA'SOEM</h2>
        </div>

        <div class="main-border">
            <table class="content-table">
                <tr>
                    <td class="data-col">
                        <table class="info-table">
                            <tr>
                                <td class="label">Jalur Masuk</td>
                                <td class="semi">:</td>
                                <td>MANDIRI</td>
                            </tr>
                            <tr>
                                <td class="label">Tahun</td>
                                <td class="semi">:</td>
                                <td>{{ $mhs->angkatan }}</td>
                            </tr>
                            <tr>
                                <td class="label">No. Peserta</td>
                                <td class="semi">:</td>
                                <td style="font-weight: bold; font-size: 13px;">{{ $mhs->nim }}</td>
                            </tr>
                            <tr>
                                <td class="label">Nama</td>
                                <td class="semi">:</td>
                                <td style="text-transform: uppercase; font-weight: bold;">{{ $mhs->nama }}</td>
                            </tr>
                            <tr>
                                <td class="label">Pilihan Prodi</td>
                                <td class="semi">:</td>
                                <td>{{ $mhs->prodi->nama_prodi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Lokasi Ujian</td>
                                <td class="semi">:</td>
                                <td>Daring (Online) melalui sistem PMB Apps</td>
                            </tr>
                        </table>
                    </td>
                    <td class="side-col">
                        <div class="photo-box">
                            @if($mhs->foto)
                                <img src="{{ public_path('storage/mahasiswa/' . $mhs->foto) }}">
                            @else
                                <div style="width: 120px; height: 160px; background: #ccc; line-height: 160px;">FOTO 3X4</div>
                            @endif
                        </div>
                        <div class="qr-box">
                            <img src="data:image/svg+xml;base64,{{ $qrcode }}">
                        </div>
                    </td>
                </tr>
            </table>

            <div class="verification-box">
                <div class="verif-content">
                    <div class="verif-label">PROSES VERIFIKASI UNTUK YANG UJIAN</div>
                    <div class="semi">:</div>
                    <div class="verif-text">
                        <ul class="verif-list">
                            <li>Proses verifikasi/pengesahan pendaftaran akan dilaksanakan setengah jam sebelum ujian.</li>
                            <li>Persyaratan untuk verifikasi: kartu ujian, kartu identitas, FC Ijazah/Surat Keterangan Lulus.</li>
                            <li>Verifikasi/pengesahan pendaftaran dilakukan di ruang ujian setelah peserta duduk sesuai nomor kursi.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <table class="signature-table">
                <tr>
                    <td class="sig-col">
                        <div>TANDA TANGAN PESERTA</div>
                        <div class="sig-space"></div>
                        <div class="sig-text">..................................</div>
                    </td>
                    <td class="sig-col">
                        <div>TANDA TANGAN PENGAWAS</div>
                        <div class="sig-space"></div>
                        <div class="sig-text">..................................</div>
                    </td>
                </tr>
            </table>

            <div class="footer-note">
                Waspadalah terhadap segala bentuk penipuan yang mengatasnamakan Panitia PMB. Univesitas Ma'soem tidak menarik biaya pendidikan selain yang diumumkan melalui website resmi.
            </div>
        </div>
    </div>
</body>
</html>