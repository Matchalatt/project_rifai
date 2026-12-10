<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'legacy_names' => ['Keychron K2 Pro Wireless Mechanical Keyboard'],
                'product_name' => 'Keychron K2 Pro QMK/VIA Wireless Mechanical Keyboard',
                'category' => 'Keyboard',
                'price' => 1899000,
                'stock' => 14,
                'picture_path' => 'images/products/keychron-k2-pro.jpg',
                'description' => 'Keyboard mekanikal 75% (84 tombol) yang mendukung pemetaan ulang tombol lewat QMK/VIA. Menggunakan keycaps PBT double-shot profil OSA, stabilizer screw-in pada PCB, serta lapisan peredam suara dan bantalan silikon di bagian dalam bodi.',
                'specifications' => "Layout: 75% Compact (84 tombol + baris F-Row)\nKonektivitas: Bluetooth 5.1 (hingga 3 perangkat) & USB-C Wired\nSwitch: Keychron K Pro Red Linear (Hot-Swappable 3/5-pin)\nKeycaps: Double-shot PBT profil OSA (South-facing LED)\nBaterai: 4000 mAh Li-Polymer (hingga 100 jam backlight aktif)\nKompatibilitas: macOS, Windows, Linux",
            ],
            [
                'legacy_names' => [],
                'product_name' => 'Logitech MX Keys Mini Wireless Illuminated Keyboard',
                'category' => 'Keyboard',
                'price' => 1949000,
                'stock' => 9,
                'picture_path' => 'images/products/logitech-mx-keys-mini.png',
                'description' => 'Keyboard wireless ringkas tanpa numpad dengan tombol cekung Perfect Stroke yang senyap dan stabil. Dilengkapi lampu latar otomatis yang menyala saat tangan mendekat serta Easy-Switch untuk berpindah antar 3 perangkat.',
                'specifications' => "Layout: Compact Minimalist (Graphite, US-Intl)\nKonektivitas: Bluetooth Low Energy (kompatibel Logi Bolt Receiver)\nBacklight: Smart Illumination otomatis dengan sensor jarak\nMulti-Device: Easy-Switch hingga 3 perangkat\nBaterai: Isi ulang USB-C (10 hari backlight aktif / 5 bulan nonaktif)\nKompatibilitas: Windows, macOS, Linux, ChromeOS, iPadOS, Android",
            ],
            [
                'legacy_names' => ['Logitech MX Master 3S Wireless Mouse'],
                'product_name' => 'Logitech MX Master 3S Wireless Performance Mouse',
                'category' => 'Mouse',
                'price' => 1549000,
                'stock' => 18,
                'picture_path' => 'images/products/logitech-mx-master-3s.png',
                'description' => 'Mouse wireless ergonomis berwarna Graphite dengan sensor Darkfield 8000 DPI yang tetap melacak di atas permukaan kaca minimal 4 mm. Dilengkapi klik senyap Quiet Clicks, roda gulir elektromagnetik MagSpeed, dan thumbwheel horizontal.',
                'specifications' => "Sensor: Darkfield High Precision 200 – 8000 DPI\nScroll Wheel: MagSpeed Electromagnetic (hingga 1000 baris/detik)\nTombol: 7 tombol (Quiet Clicks 90% lebih senyap + Thumbwheel)\nKonektivitas: Bluetooth Low Energy & Logi Bolt USB Receiver\nBaterai: Li-Po 500 mAh USB-C (hingga 70 hari, 1 menit cas = 3 jam)\nBerat: 141 gram",
            ],
            [
                'legacy_names' => [],
                'product_name' => 'Logitech G304 Lightspeed Wireless Gaming Mouse',
                'category' => 'Mouse',
                'price' => 549000,
                'stock' => 24,
                'picture_path' => 'images/products/logitech-g304-lightspeed.png',
                'description' => 'Mouse gaming wireless ringan berbobot 99 gram dengan sensor optik HERO 12.000 DPI dan koneksi LIGHTSPEED 1 ms tanpa jeda. Menggunakan 1 baterai AA yang bertahan hingga 250 jam pemakaian di mode performa.',
                'specifications' => "Sensor: HERO Optical 200 – 12.000 DPI\nKonektivitas: LIGHTSPEED Wireless USB Nano Receiver (1 ms / 1000 Hz)\nTombol: 6 tombol dapat diprogram lewat Logitech G HUB\nDaya: 1x baterai AA (hingga 250 jam mode Performance)\nDimensi: 116,6 x 62,15 x 38,2 mm\nBerat: 99 gram (termasuk baterai)",
            ],
            [
                'legacy_names' => [],
                'product_name' => 'UGREEN Nexode 100W GaN 4-Port Fast Charger',
                'category' => 'Charger',
                'price' => 649000,
                'stock' => 22,
                'picture_path' => 'images/products/ugreen-nexode-100w.webp',
                'description' => 'Adaptor pengisi daya 4 port berteknologi GaN II dengan output total hingga 100W. Cukup untuk mengisi MacBook Pro 14 inci atau laptop USB-C bersamaan dengan tablet dan ponsel, dilengkapi pemantau suhu Thermal Guard.',
                'specifications' => "Total Output: 100W Max (Smart Power Distribution)\nPort: 3x USB-C PD 3.0 + 1x USB-A QC 3.0\nOutput 1 Port: USB-C1/C2 hingga 100W\nProtokol: PD 3.0, PPS, QC 4+, Samsung SFC 45W, SCP\nInput: 100-240V ~ 50/60Hz 2.5A Max\nKeamanan: Thermal Guard + proteksi arus pendek & tegangan berlebih",
            ],
            [
                'legacy_names' => [],
                'product_name' => 'Anker 735 Nano II 65W 3-Port GaN Charger',
                'category' => 'Charger',
                'price' => 699000,
                'stock' => 15,
                'picture_path' => 'images/products/anker-735-nano-ii-65w.png',
                'description' => 'Charger dinding ringkas 3 port berteknologi GaN II dengan output maksimal 65W pada satu port USB-C. Mudah dimasukkan ke tas kerja untuk menggantikan adaptor bawaan laptop, tablet, dan ponsel sekaligus.',
                'specifications' => "Model: Anker 735 Charger (A2667) GaN II\nTotal Output: 65W Max\nPort: 2x USB-C PowerIQ 3.0 + 1x USB-A (22.5W Max)\nDistribusi 3 Port: USB-C1 40W + USB-C2 12W + USB-A 12W\nKeamanan: ActiveShield pemantau suhu otomatis\nKompatibilitas: MacBook Air/Pro, Dell XPS, iPad, iPhone, Android",
            ],
            [
                'legacy_names' => ['Sony WF-1000XM5 Active Noise Cancelling TWS'],
                'product_name' => 'Sony WF-1000XM5 Truly Wireless Noise Cancelling TWS',
                'category' => 'TWS',
                'price' => 3599000,
                'stock' => 4,
                'picture_path' => 'images/products/sony-wf-1000xm5.png',
                'description' => 'Earbuds TWS dengan prosesor ganda Integrated Processor V2 dan QN2e serta 3 mikrofon di tiap sisi untuk peredaman bising aktif yang akurat. Menggunakan Dynamic Driver X 8,4 mm, mendukung codec LDAC, dan multipoint Bluetooth 5.3.',
                'specifications' => "Driver: 8,4 mm Dynamic Driver X\nProsesor: Integrated Processor V2 + HD Noise Cancelling QN2e\nCodec Audio: SBC, AAC, LDAC, LC3 (Hi-Res Audio Wireless)\nBaterai: 8 jam ANC aktif + 16 jam casing (Qi Wireless Charging)\nKetahanan: Sertifikasi IPX4 tahan percikan air\nBerat: 5,9 gram per earbud / 39 gram casing",
            ],
            [
                'legacy_names' => [],
                'product_name' => 'Soundcore by Anker Liberty 4 NC ANC TWS',
                'category' => 'TWS',
                'price' => 999000,
                'stock' => 19,
                'picture_path' => 'images/products/soundcore-liberty-4-nc.png',
                'description' => 'TWS harian dengan Adaptive ANC 2.0 yang menyesuaikan tingkat peredaman bising secara otomatis terhadap kondisi sekitar. Dibekali driver 11 mm berdukungan LDAC, 6 mikrofon untuk rapat online, serta total daya tahan baterai hingga 50 jam.',
                'specifications' => "Peredam Bising: Adaptive ANC 2.0 (hingga 98,5% reduksi bising)\nDriver: 11 mm Custom Tuned Dynamic Driver\nCodec & Koneksi: Bluetooth 5.3, Multipoint, Hi-Res LDAC\nBaterai: Hingga 10 jam earbud / 50 jam total dengan casing\nPengisian: USB-C Fast Charging & Wireless Charging\nMikrofon: 6 mikrofon dengan peredam bising panggilan",
            ],
            [
                'legacy_names' => ['Anker PowerExpand 8-in-1 USB-C PD Hub'],
                'product_name' => 'Anker 555 USB-C Hub (8-in-1) 10Gbps PD',
                'category' => 'USB Hub',
                'price' => 1099000,
                'stock' => 16,
                'picture_path' => 'images/products/anker-555-usb-c-hub.png',
                'description' => 'Hub ekspansi USB-C berbodi aluminium untuk laptop dengan port terbatas. Menyediakan output monitor HDMI 4K 60Hz, port LAN Gigabit Ethernet, pembaca kartu SD/microSD, transfer data 10 Gbps, dan pass-through daya 85W.',
                'specifications' => "Model: Anker 555 (A8383) 8-in-1 USB-C Hub\nOutput Video: 1x HDMI hingga 4K @ 60Hz (DP 1.4)\nPower Delivery: USB-C PD Input 100W (hingga 85W ke laptop)\nTransfer Data: 2x USB-A 3.2 Gen 2 (10 Gbps) + 1x USB-C 10 Gbps\nJaringan & Media: 1x RJ45 Gigabit Ethernet + Slot SD & microSD\nKompatibilitas: macOS, Windows, iPadOS (USB-C DP Alt Mode)",
            ],
            [
                'legacy_names' => [],
                'product_name' => 'HyperX Cloud III Wired Gaming Headset',
                'category' => 'Headset',
                'price' => 1199000,
                'stock' => 11,
                'picture_path' => 'images/products/hyperx-cloud-iii.jpg',
                'description' => 'Headset berkabel berkerangka aluminium dengan driver miring 53 mm dan bantalan memory foam yang tetap nyaman dipakai berjam-jam. Dilengkapi mikrofon 10 mm lepas-pasang dengan indikator lampu mute serta adaptor USB-C dan USB-A.',
                'specifications' => "Driver: 53 mm Angled Dynamic Neodymium\nSpatial Audio: DTS Headphone:X (aktivasi permanen via PC)\nMikrofon: Detachable 10 mm Noise-Cancelling + LED Mute\nKonektivitas: Jack 3,5 mm + Dongle USB-C & USB-A\nMaterial: Rangka full aluminum + bantalan memory foam\nKompatibilitas: PC, Mac, PS5, Xbox Series X|S, Switch, Mobile",
            ],
            [
                'legacy_names' => [],
                'product_name' => 'Logitech Brio 4K Ultra HD Pro Webcam',
                'category' => 'Webcam',
                'price' => 3199000,
                'stock' => 5,
                'picture_path' => 'images/products/logitech-brio-4k.png',
                'description' => 'Webcam 4K Ultra HD dengan teknologi RightLight 3 dan HDR untuk menjaga pencahayaan wajah tetap jelas meski membelakangi jendela. Mendukung sudut pandang yang bisa dipilih, sensor inframerah Windows Hello, dan penutup lensa fisik.',
                'specifications' => "Resolusi: 4K Ultra HD @ 30 fps / 1080p @ 60 fps / 720p @ 90 fps\nTeknologi Cahaya: RightLight 3 dengan HDR otomatis\nSudut Pandang (dFoV): 65°, 78°, dan 90° (dapat diatur)\nZoom: 5x Digital HD Zoom\nMikrofon: Dual omni-directional terintegrasi dengan noise reduction\nFitur Keamanan: Privacy shutter fisik & sensor IR Windows Hello",
            ],
            [
                'legacy_names' => ['Moft Ergonomic Aluminum Laptop Stand'],
                'product_name' => 'UGREEN LP451 Foldable Aluminum Laptop Stand',
                'category' => 'Aksesoris',
                'price' => 369000,
                'stock' => 28,
                'picture_path' => 'images/products/ugreen-lp451-laptop-stand.webp',
                'description' => 'Stand laptop lipat berbahan paduan aluminium kokoh dengan bantalan silikon anti-selip di seluruh titik kontak. Membantu menaikkan layar laptop sejajar mata dengan 5 tingkat ketinggian sekaligus melancarkan aliran udara di bawah bodi.',
                'specifications' => "Model: UGREEN LP451 (40289)\nMaterial: Aluminum Alloy + bantalan silikon anti-selip\nUkuran Laptop: 13 inci hingga 17,3 inci (termasuk tablet)\nKapasitas Beban: Hingga 5 kg\nPenyesuaian: 5 tingkat ketinggian ergonomis\nKelengkapan: Desain lipat portabel + pouch penyimpanan",
            ],
        ];

        foreach ($products as $item) {
            $legacyNames = $item['legacy_names'];
            unset($item['legacy_names']);

            $existing = Product::withTrashed()
                ->where('product_name', $item['product_name'])
                ->when(!empty($legacyNames), fn ($q) => $q->orWhereIn('product_name', $legacyNames))
                ->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update($item);
            } else {
                Product::create($item);
            }
        }
    }
}
