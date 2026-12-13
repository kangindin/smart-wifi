<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal WiFi pengunjung Laboratorium Klinik Kang Idin.">
    <title>WiFi Pengunjung | Kang Idin</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #173c3d;
            background: #f3f8f6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
        }

        header,
        main,
        footer {
            width: min(1120px, calc(100% - 40px));
            margin-inline: auto;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 84px;
            border-bottom: 1px solid #dce9e5;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: inherit;
            text-decoration: none;
        }

        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 13px;
            background: #087c72;
            color: white;
            font-size: 20px;
            font-weight: 700;
        }

        .brand-name {
            display: block;
            font-size: 12px;
            line-height: 1.4;
        }

        .brand-name strong {
            display: block;
            font-size: 15px;
            letter-spacing: 0.08em;
        }

        .product-name {
            color: #087c72;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
        }

        main {
            padding-block: clamp(44px, 9vw, 104px);
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.8fr);
            gap: clamp(32px, 7vw, 88px);
            align-items: center;
        }

        .side-content {
            display: grid;
            gap: 20px;
            align-content: start;
        }

        .age-selection {
            padding: 24px;
            border: 1px solid #deebe6;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 50px rgb(22 66 59 / 7%);
        }

        .age-selection h2 {
            margin: 0;
            color: #173c3d;
            font-size: 19px;
        }

        .age-selection-copy {
            margin: 10px 0 0;
            color: #526a69;
            font-size: 14px;
            line-height: 1.55;
        }

        .age-selection form {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .age-selection label {
            color: #244747;
            font-size: 13px;
            font-weight: 700;
        }

        .age-selection select {
            width: 100%;
            min-height: 44px;
            padding: 9px 11px;
            border: 1px solid #cbd9d5;
            border-radius: 8px;
            background: #fff;
            color: #173c3d;
            font: inherit;
        }

        .age-selection select:focus {
            border-color: #087c72;
            outline: 0;
            box-shadow: 0 0 0 3px rgb(8 124 114 / 16%);
        }

        .portal-button {
            min-height: 44px;
            padding: 10px 16px;
            border: 0;
            border-radius: 8px;
            background: #087c72;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
        }

        .portal-button:hover:not(:disabled) {
            background: #06665e;
        }

        .portal-button:disabled {
            background: #aab9b6;
            cursor: not-allowed;
        }

        .selected-range {
            margin: 14px 0 0;
            color: #526a69;
            font-size: 13px;
        }

        .field-error {
            margin: 0;
            color: #a32929;
            font-size: 12px;
        }

        .promotions {
            padding: 24px;
            border: 1px solid #deebe6;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 50px rgb(22 66 59 / 7%);
        }

        .promotions h2 {
            margin: 0;
            color: #173c3d;
            font-size: 19px;
        }

        .promotion-list {
            display: grid;
            gap: 16px;
            margin-top: 18px;
        }

        .promotion-card {
            overflow: hidden;
            border: 1px solid #deebe6;
            border-radius: 14px;
            background: #fff;
        }

        .promotion-card video {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            background: #15252a;
            object-fit: contain;
        }

        .promotion-details {
            padding: 14px 16px;
        }

        .promotion-details h3 {
            margin: 0;
            color: #244747;
            font-size: 15px;
            line-height: 1.45;
        }

        .promotion-details p {
            margin: 7px 0 0;
            color: #526a69;
            font-size: 13px;
            line-height: 1.55;
        }

        .promotion-empty {
            margin: 16px 0 0;
            color: #526a69;
            font-size: 14px;
            line-height: 1.6;
        }

        .watch-gate {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .watch-progress {
            margin: 0;
            color: #526a69;
            font-size: 13px;
            line-height: 1.5;
        }

        .watch-gate progress {
            width: 100%;
            height: 10px;
            accent-color: #087c72;
        }

        .connection-notice {
            margin: 0;
            padding: 12px;
            border: 1px solid #ead8a8;
            border-radius: 10px;
            background: #fffaf0;
            color: #665c45;
            font-size: 13px;
            line-height: 1.5;
        }

        .eyebrow {
            margin: 0 0 18px;
            color: #087c72;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        h1 {
            max-width: 640px;
            margin: 0;
            color: #123b3c;
            font-size: clamp(38px, 6vw, 68px);
            font-weight: 650;
            letter-spacing: -0.045em;
            line-height: 1.06;
        }

        .intro {
            max-width: 570px;
            margin: 24px 0 0;
            color: #50696a;
            font-size: 17px;
            line-height: 1.7;
        }

        .status {
            max-width: 570px;
            margin-top: 32px;
            padding: 20px 22px;
            border: 1px solid #ead8a8;
            border-radius: 16px;
            background: #fffaf0;
        }

        .status-label {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: #76520c;
            font-size: 14px;
            font-weight: 700;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #d29b24;
        }

        .status-copy {
            margin: 9px 0 0 18px;
            color: #665c45;
            font-size: 14px;
            line-height: 1.6;
        }

        .steps {
            padding: 30px;
            border: 1px solid #deebe6;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 50px rgb(22 66 59 / 7%);
        }

        .steps h2 {
            margin: 0;
            color: #173c3d;
            font-size: 19px;
        }

        .steps ol {
            display: grid;
            gap: 22px;
            margin: 26px 0 0;
            padding: 0;
            list-style: none;
        }

        .steps li {
            display: grid;
            grid-template-columns: 34px 1fr;
            gap: 13px;
            align-items: start;
            color: #526a69;
            font-size: 14px;
            line-height: 1.55;
        }

        .step-number {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 11px;
            background: #e8f4f0;
            color: #087c72;
            font-size: 13px;
            font-weight: 700;
        }

        .steps strong {
            display: block;
            margin-bottom: 3px;
            color: #244747;
        }

        footer {
            padding-block: 22px 34px;
            border-top: 1px solid #dce9e5;
            color: #718382;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 760px) {
            header,
            main,
            footer {
                width: min(100% - 32px, 560px);
            }

            header {
                min-height: 72px;
            }

            .layout {
                grid-template-columns: 1fr;
            }

            .steps {
                padding: 24px;
            }
        }

        @media (max-width: 380px) {
            .product-name {
                font-size: 10px;
                letter-spacing: 0.08em;
            }
        }
    </style>
</head>
<body>
    <header>
        <a class="brand" href="/" aria-label="Laboratorium Klinik Kang Idin">
            <span class="brand-mark" aria-hidden="true">K</span>
            <span class="brand-name">Laboratorium Klinik<strong>KANG IDIN</strong></span>
        </a>
        <span class="product-name">SMART WIFI</span>
    </header>

    <main>
        <div class="layout">
            <section aria-labelledby="welcome-title">
                <p class="eyebrow">WiFi Pengunjung</p>
                <h1 id="welcome-title">Selamat datang di Kang Idin.</h1>
                <p class="intro">
                    Kami sedang menyiapkan akses WiFi pengunjung yang mudah digunakan,
                    dengan informasi layanan Kang Idin.
                </p>

                <div class="status" role="status">
                    <p class="status-label"><span class="status-dot" aria-hidden="true"></span>Portal masih dalam tahap persiapan</p>
                    <p class="status-copy">Pilih rentang usia dan tonton video informasi selama 20 detik. Akses internet akan tersedia setelah integrasi captive portal UniFi diaktifkan.</p>
                </div>
            </section>

            <div class="side-content">
                <section class="age-selection" aria-labelledby="age-selection-title">
                    <h2 id="age-selection-title">1. Pilih rentang usia</h2>
                    <p class="age-selection-copy">Pilih kategori yang sesuai. Kami tidak meminta tanggal lahir lengkap.</p>
                    @if ($ageGroups->isEmpty())
                        <p class="promotion-empty">Pilihan rentang usia belum tersedia.</p>
                    @else
                        <form method="POST" action="{{ route('portal.age-group') }}">
                            @csrf
                            <label for="ageGroupId">Rentang usia</label>
                            <select id="ageGroupId" name="age_group_id" required>
                                <option value="">Pilih rentang usia</option>
                                @foreach ($ageGroups as $ageGroup)
                                    <option value="{{ $ageGroup->id }}" @selected(old('age_group_id', $selectedAgeGroup?->id) == $ageGroup->id)>
                                        {{ $ageGroup->name }} ·
                                        @if ($ageGroup->min_age === null && $ageGroup->max_age === null)
                                            Semua usia
                                        @elseif ($ageGroup->min_age === null)
                                            Maksimal {{ $ageGroup->max_age }} tahun
                                        @elseif ($ageGroup->max_age === null)
                                            {{ $ageGroup->min_age }} tahun ke atas
                                        @else
                                            {{ $ageGroup->min_age }}–{{ $ageGroup->max_age }} tahun
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('age_group_id')
                                <p class="field-error" role="alert">{{ $message }}</p>
                            @enderror
                            <button class="portal-button" type="submit">{{ $selectedAgeGroup ? 'Ganti rentang usia' : 'Lihat video' }}</button>
                        </form>
                    @endif
                    @if ($selectedAgeGroup)
                        <p class="selected-range">Rentang terpilih: <strong>{{ $selectedAgeGroup->name }}</strong></p>
                    @endif
                </section>

                <section class="promotions" aria-labelledby="promotions-title">
                    <h2 id="promotions-title">2. Video informasi</h2>
                    @if (! $selectedAgeGroup)
                        <p class="promotion-empty">Pilih rentang usia terlebih dahulu untuk melihat video yang sesuai.</p>
                    @elseif ($advertisements->isEmpty())
                        <p class="promotion-empty">Belum ada video aktif untuk rentang usia ini. Koneksi WiFi belum dapat dilanjutkan.</p>
                    @else
                        <p class="promotion-empty">Putar salah satu video minimal 20 detik. Penghitung berhenti saat video dijeda atau menunggu jaringan.</p>
                        <div class="promotion-list">
                            @foreach ($advertisements as $advertisement)
                                <article class="promotion-card">
                                    <video data-promo-video controls playsinline preload="metadata">
                                        <source src="{{ route('portal.advertisements.video', $advertisement) }}" type="video/mp4">
                                        Browser Anda tidak mendukung pemutaran video.
                                    </video>
                                    <div class="promotion-details">
                                        <h3>{{ $advertisement->title }}</h3>
                                        @if ($advertisement->description)
                                            <p>{{ $advertisement->description }}</p>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <div class="watch-gate">
                            <p class="watch-progress" id="watchProgress">Durasi ditonton: 0 dari 20 detik.</p>
                            <progress id="watchProgressBar" max="20" value="0" aria-label="Durasi tontonan"></progress>
                            <button class="portal-button" id="connectWifi" type="button" disabled>Sambungkan WiFi</button>
                            <p class="connection-notice" id="connectionNotice" role="status" hidden></p>
                        </div>
                    @endif
                </section>

                <aside class="steps" aria-labelledby="steps-title">
                    <h2 id="steps-title">3. Sambungkan ke WiFi</h2>
                    <ol>
                        <li>
                            <span class="step-number">1</span>
                            <span><strong>Pilih rentang usia</strong>Kategori pilihan tanpa tanggal lahir lengkap.</span>
                        </li>
                        <li>
                            <span class="step-number">2</span>
                            <span><strong>Tonton video informasi</strong>Minimal 20 detik saat video diputar.</span>
                        </li>
                        <li>
                            <span class="step-number">3</span>
                            <span><strong>Akses internet</strong>Aktif setelah integrasi captive portal UniFi selesai.</span>
                        </li>
                    </ol>
                </aside>
            </div>
        </div>
    </main>

    <footer>
        Kang Idin Smart WiFi · Portal ini tidak meminta nama, nomor telepon, atau informasi kesehatan.
    </footer>
    @if ($selectedAgeGroup && $advertisements->isNotEmpty())
        <script>
            (() => {
                const videos = [...document.querySelectorAll('[data-promo-video]')];
                const connectButton = document.getElementById('connectWifi');
                const progressText = document.getElementById('watchProgress');
                const progressBar = document.getElementById('watchProgressBar');
                const connectionNotice = document.getElementById('connectionNotice');
                const requiredSeconds = 20;
                let watchedSeconds = 0;
                let activeVideo = null;
                let isPlaying = false;

                const updateProgress = () => {
                    const displayedSeconds = Math.min(Math.floor(watchedSeconds), requiredSeconds);
                    progressBar.value = displayedSeconds;
                    connectButton.disabled = watchedSeconds < requiredSeconds;
                    progressText.textContent = watchedSeconds >= requiredSeconds
                        ? '20 detik tercapai. Tombol Sambungkan WiFi sudah aktif.'
                        : `Durasi ditonton: ${displayedSeconds} dari ${requiredSeconds} detik.`;
                };

                videos.forEach((video) => {
                    video.addEventListener('play', () => {
                        activeVideo = video;
                        isPlaying = false;
                        videos.forEach((otherVideo) => {
                            if (otherVideo !== video) otherVideo.pause();
                        });
                    });
                    video.addEventListener('playing', () => {
                        activeVideo = video;
                        isPlaying = true;
                    });
                    ['pause', 'waiting', 'ended', 'error'].forEach((eventName) => {
                        video.addEventListener(eventName, () => {
                            if (activeVideo === video) isPlaying = false;
                        });
                    });
                });

                window.setInterval(() => {
                    if (!activeVideo || !isPlaying || activeVideo.paused || activeVideo.ended) return;

                    watchedSeconds += 1;
                    updateProgress();
                }, 1000);

                connectButton.addEventListener('click', () => {
                    if (watchedSeconds < requiredSeconds) return;

                    connectionNotice.hidden = false;
                    connectionNotice.textContent = 'Durasi menonton terpenuhi. Akses internet belum dapat diberikan sebelum integrasi captive portal UniFi diaktifkan.';
                });

                updateProgress();
            })();
        </script>
    @endif
</body>
</html>
