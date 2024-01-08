<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produk = [
            [
                'idProduk' => '1',
                'idPengguna' => '1',
                'namaProduk' => 'HP Xiaomi Redmi 10 5G 4/128',
                'idKategori' => '1',
                'hargaProduk' => 2508000,
                'stock' => 10,
                'detailProduk' => 'Size 6.5 inches, 102.0 cm2 (~83.7% screen-to-body ratio)
                Protection Corning Gorilla Glass 3
                PLATFORM OS Android 11, MIUI 12
                Chipset MediaTek MT6833 Dimensity 700 5G (7 nm)
                CPU Octa-core (2x2.2 GHz Cortex-A76 & 6x2.0 GHz Cortex-A55)
                GPU Mali-G57 MC2
                Internal 128GB 4GB RAM,
                MAIN CAMERA Triple 48 MP, f/1.8, 26mm (wide), 1/2.0", 0.8µm, PDAF
                2 MP, f/2.4, (macro)
                2 MP, f/2.4, (depth)
                SELFIE CAMERA Single 8 MP, f/2.0, (wide)
                BATTERY Type Li-Po 5000 mAh, non-removable',
                'imageAsset' => 'Xiaomi.png'
            ],
            [
                'idProduk' => '2',
                'idPengguna' => '1',
                'namaProduk' => 'OPPO A96 8/256GB',
                'idKategori' => '1',
                'hargaProduk' => 4299000,
                'stock' => 10,
                'detailProduk' => 'OPPO A96 8GB/256GB

                Specifications
                
                UKURAN DAN BERAT
                Tinggi 164,4 mm
                Lebar 75.7mm
                Ketebalan 8,4 mm
                Bobot 191 g
                
                PENYIMPANAN
                RAM 8GB
                ROM 256GB
                Tipe RAM: LPDDR4x @ 2133 MHz, 4 x 16-bit
                Kartu Penyimpanan: Didukung
                USB OTG: Didukung
                
                LAYAR
                Ukuran: 6,59 inci (16,73 cm)
                Rasio Layar: 90.80%
                Resolusi: 2412 x 1080 (FHD+)
                Refresh Rate: Opsi: 60 Hz/90 Hz
                Kecerahan:
                Mode normal: 480 nits (Tipikal)
                Mode kecerahan tinggi: 600 nits (Tipikal)
                Panel: LCD (LTPS)
                Kaca Pelindung: PC + papan PMMA
                
                KAMERA
                Belakang
                Kamera Utama: 50MP, f/1.8, FOV 77°, lensa 5P, AF
                Kamera Bokeh: 2MP, f/2.4, FOV 88.8°, lensa 3P, FF
                Depan
                Kamera depan: 16MP, f/2.0, FOV 79.3°, lensa 5P
                
                Mode Pemotretan
                Belakang:
                Foto, Video, Malam, Pro, Panorama, Potret, Selang waktu, Stiker, Gerakan lambat, Pemindai teks, HD Ekstra, dan Google Lens
                Depan:
                Foto, Video, Panorama, Potret, Malam, Selang Waktu, Stiker',
                'imageAsset' => 'Oppo.jpg'
            ],
            [
                'idProduk' => '3',
                'idPengguna' => '1',
                'namaProduk' => 'Apple iPhone 14 512GB',
                'idKategori' => '1',
                'hargaProduk' => 24999000,
                'stock' => 10,
                'detailProduk' => 'Ukuran layar: 6.1 inci, 1179 x 2556 pixels, LTPO Super Retina XDR OLED, 120Hz, HDR10, Dolby Vision, 1000 nits (typ), 2000 nits (HBM)
                Memori: RAM 6 GB, ROM 128 GB/ 256 GB/ 512 GB/ 1 TB
                Sistem operasi: iOS 16
                CPU: Apple A16 Bionic (4 nm), Hexa-core (2x3.46 GHz Everest + 4x2.02 GHz Sawtooth)
                GPU: Apple GPU (5-core graphics)
                Kamera: 48 MP, f/1.8, 24mm (wide), 1/1.28", 1.22µm, dual pixel PDAF, sensor-shift OIS; 12 MP, f/2.8, 77mm (telephoto), 1/3.5", PDAF, OIS, 3x optical zoom; 12 MP, f/2.2, 13mm, 120˚ (ultrawide), 1/2.55", 1.4µm, dual pixel PDAF, TOF 3D LiDAR scanner (depth). Depan 12 MP, f/1.9, 23mm (wide), 1/3.6"
                SIM: Nano-SIM/eSIM
                Baterai: Li-Ion 3200 mAh
                Dimensi: 147.5 x 71.5 x 7.85 mm
                Berat: 206 gr',
                'imageAsset' => 'Iphone.jpg'
            ],
            [
                'idProduk' => '4',
                'idPengguna' => '1',
                'namaProduk' => 'Asus ROG FLOW X13 GV301RA Ryzen 7-6800HS-16GB-512GB SSD-Win 11+OHS',
                'idKategori' => '1',
                'hargaProduk' => 19539000,
                'stock' => 10,
                'detailProduk' => 'Asus ROG FLOW X13 GV301RA-R7RADA6T-O

                Spesifikasi
                
                • Processor : AMD Ryzen™ 7 6800HS Mobile Processor (8-core/16-thread, 20MB cache, up to 4.7 GHz max boost)
                • Display : 13,4" WUXGA (1920 x 1200) 16:10 100% sRGB, 500Nits , 120Hz IPS-Level, Touch Screen
                • Memory : 16GB (8GB*2 LPDDR5 on board)
                • Storage : 512GB M.2 NVMe™ PCIe® 4.0 SSD
                • Graphics : AMD Radeon™ Graphics
                • Operating System : Win 11 Home',
                'imageAsset' => 'Asus.png'
            ],
            [
                'idProduk' => '5',
                'idPengguna' => '1',
                'namaProduk' => 'Apple iMac M3 Chip 2023 24" Inch 4.5K Retina 256GB SSD 8 Core GPU - 256GB',
                'idKategori' => '1',
                'hargaProduk' => 25799000,
                'stock' => 10,
                'detailProduk' => 'Spesification :
                    CPU: Apple M3 (8-Core)
                    RAM: 8GB
                    GPU: 8 CORE
                    Storage: 256 GB SSD
                    Display: 24-inch 4.5K Retina display
                    Webcam: 1080 FaceTime HD Camera
                    Colors: Green, yellow, orange, pink, purple, blue, silver',
                'imageAsset' => 'Imac.png'
            ],
            [
                'idProduk' => '6',
                'idPengguna' => '1',
                'namaProduk' => 'Boneka Banteng Lucu',
                'idKategori' => '2',
                'hargaProduk' => 150000,
                'stock' => 20,
                'detailProduk' => 'Boneka banteng lucu yang siap bermain dengan anak anda',
                'imageAsset' => 'BonekaBanteng.jpg'
            ],
            [
                'idProduk' => '7',
                'idPengguna' => '1',
                'namaProduk' => 'Mainan Gundam Rakit Maichong Soldier Robot Action Figure Toys',
                'idKategori' => '2',
                'hargaProduk' => 200000,
                'stock' => 20,
                'detailProduk' => 'Produk Import - Made in China.

                Rincian 1 set mainan gundam rakit:
                - 1 buah buku petunjuk merakit robot gundam.
                - 1 lembar sticker.
                - 8 buah komponen set, dengan rincian: 1 buah komponen set warna abu, 2 buah komponen set warna putih (1 besar dan 1 kecil), 1 buah komponen set warna merah, 1 buah komponen set warna biru, 1 buah komponen set warna abu, 1 buah komponen set warna kuning cerah, 1 buah komponen set warna kuning gelap.
                ',
                'imageAsset' => 'Gundam.jpg'
            ],
            [
                'idProduk' => '8',
                'idPengguna' => '1',
                'namaProduk' => 'Action Figure One Piece Roronoa Zoro Ashura LX Studio Design LED',
                'idKategori' => '2',
                'hargaProduk' => 300000,
                'stock' => 20,
                'detailProduk' => 'Action Figure One Piece Roronoa Zoro Ashura LX Studio Design

                - tinggi produk : 22 cm
                - bahan : PVC ABS
                -
                
                - lengkap beserta 2 kepala alternatif yg bisa diganti
                - termasuk 3 pedang 
                - lengkap beserta dengan box
                - dimensi box : 24 x 19 x 28 cm
                - terhitung berat volume : 2kg
                - merk : LX Studio design recast                
                ',
                'imageAsset' => 'Zoro.jpg'
            ],
            [
                'idProduk' => '9',
                'idPengguna' => '1',
                'namaProduk' => 'Mainan POP IT Elektronik Push Bubble Fidget toys Popit Elektrik - ASTRONOT',
                'idKategori' => '2',
                'hargaProduk' => 30000,
                'stock' => 20,
                'detailProduk' => 'Fitur: FITUR: RUBRIK:

                1. Ada empat mode permainan (mode terobosan, mode memori, mode skor, dan mode multipemain). Ada empat mode permainan (mode terobosan, mode memori, mode skor, dan mode multipemain).
                
                2. Termasuk 10 kekunci tetikus, kekunci volum, pilih kekunci, dan kekunci konfirmasi belakang/mula.
                
                3. Cocok untuk keluarga, pesta, perjalanan, dan acara lain untuk meningkatkan hubungan orang tua-anak.
                
                4. Terbuat dari bahan ABS berkualitas tinggi, dengan desain beruang lucu dan gaya astronot yang lucu.
                
                5. Menggunakan tiga baterai AA 1.5V, ringan dan portabel. tidak termasuk
                
                Spesifikasi: SPESIFIKASI: SPESIFIKASI:
                
                Nama: POP IT Fridget Toy
                
                Ukuran:kemasan 13 x 12               
                ',
                'imageAsset' => 'Pop.png'
            ],
            [
                'idProduk' => '10',
                'idPengguna' => '1',
                'namaProduk' => 'Revlon Superlustrous Matte Lipstik - Prds Pink',
                'idKategori' => '3',
                'hargaProduk' => 70000,
                'stock' => 15,
                'detailProduk' => 'Superlustrous Series: Ikon Produk Kecantikan Yang Telah Menjadi Favorit Wanita Di Seluruh Dunia Yang Hadir Dalam Beragam Koleksi Warna Dan Finish Yang Berbeda.Superlustrous Matte Lipstick Adalah Lipstick Yang Memberikan Hasil Warna-Warna Matte Yang Indah Tidak Menggumpal Dan Bibir Tetap Terasa Lembab.',
                'imageAsset' => 'Lipstick.jpg'
            ],
            [
                'idProduk' => '11',
                'idPengguna' => '1',
                'namaProduk' => 'Garnier Micellar Water Pink Single - 400 ml',
                'idKategori' => '3',
                'hargaProduk' => 81000,
                'stock' => 15,
                'detailProduk' => 'Garnier Micellar Water Pink Single

                All-in-One Micellar Cleansing Water yang dapat membersihkan dan menghapus kotoran, debu, dan make-up dalam 1 kali usap dengan lembut dan tidak perlu dibilas. Cocok untuk semua jenis kulit, termasuk kulit sensitif. Garnier Micellar Cleansing Water, diperkaya dengan Micelles, dapat mengikat dan mengangkat debu, kotoran, juga make-up dari wajah, mata, dan bibir. Tektsturnya ringan seperti air, sehingga dapat menghilangkan kotoran dan make-up dari wajah secara lembut tanpa perlu dibilas. Formulanya tidak lengket di wajah, tidak berminyak, dan tanpa parfum sehingga cocok untuk semua jenis kulit termasuk kulit sensitif.   ',
                'imageAsset' => 'Micelar.jpg'
            ],
            [
                'idProduk' => '12',
                'idPengguna' => '1',
                'namaProduk' => 'ESQA Goddess Eyeshadow Palette Peach',
                'idKategori' => '3',
                'hargaProduk' => 125000,
                'stock' => 15,
                'detailProduk' => 'The Goddess Eyeshadow Palette captures the alluring everyday colors with 9 highly pigmented shadows in four finishes.',
                'imageAsset' => 'Eyeshadow.jpg'
            ],
            [
                'idProduk' => '13',
                'idPengguna' => '1',
                'namaProduk' => 'PINKFLASH #OhMyWink Volumizing Maskara Tahan Air Eye Makeup PFE08 - PINK (Night)',
                'idKategori' => '3',
                'hargaProduk' => 25000,
                'stock' => 15,
                'detailProduk' => 'PINKFLASH Black for Day Mascara:
                    Maskara ini mengandung serat yang dapat memperpanjang dan melentikan bulu mata. Dengan desain kuas melengkung berbentuk bulan sabit yang sangat pas dengan bentuk mata, dapat mencakup setiap bulu mata dengan mudah dan membuat bulu mata lebih lentik. Sangat cocok untuk pemula dan yang ingin memiliki riasan mata natural khas Korea.
                    
                    PINKFLASH Pink untuk Night Mascara:
                    Sikat gel silika yang lembut yang mengandung serat mikro dan sangat cocok untuk menciptakan efek Party Queen di malam hari.',
                'imageAsset' => 'Mascara.png'
            ],
            [
                'idProduk' => '14',
                'idPengguna' => '1',
                'namaProduk' => 'Studio Tropik DreamSetter Glowy 2.0 Make-up Setting Spray - 30 ml',
                'idKategori' => '3',
                'hargaProduk' => 55000,
                'stock' => 15,
                'detailProduk' => 'Studio Tropik DreamSetter Glowy Pollution Protection Make-up Setting Spray:

                - Membantu make-up bertahan lebih lama dan tidak mudah pudar sepanjang hari hingga 16 jam.
                - Mengandung ekstrak Plant Cell dari tanaman Marrubium vulgare yang dapat melindungi kulit dari
                polusi debu, asap, dan partikel kotoran.
                - Dengan tambahan Glowy Particles Infusion, kulit wajah dan make-up terlihat Fresh dan Glowy
                sepanjang hari.
                - Teknologi Micro Mist: Menggunakan sprayer baru yang menghasilkan butiran lebih halus sehingga
                aplikasi produk pada wajah lebih merata.
                -Teruji secara in vitro oleh Laboratoire Sederma di Perancis.',
                'imageAsset' => 'Spray.png'
            ],
            [
                'idProduk' => '15',
                'idPengguna' => '1',
                'namaProduk' => 'T-Shirt Warna Hitam',
                'idKategori' => '4',
                'hargaProduk' => 199000,
                'stock' => 50,
                'detailProduk' => 'T-Shirt dengan warna hitam',
                'imageAsset' => 'TshirtHitam.jpg'
            ],
            [
                'idProduk' => '16',
                'idPengguna' => '1',
                'namaProduk' => 'Celana Unisex Erigo Chino Pants James Katun Army',
                'idKategori' => '4',
                'hargaProduk' => 139000,
                'stock' => 50,
                'detailProduk' => 'Chino Pants Erigo saat ini merupakan salah satu lini pakaian terbaik dan berkualitas tinggi di antara Local Brand Indonesia. Chino Pants are undoubtedly an essential style! Selain serba guna karena modis, celana ini juga merupakan must-have item bagi para pria. Erigo Chino Pants di design dengan warna indah dengan kain pilihan yang membuatmu nyaman sepanjang hari. Memiliki live-button, resleting, belt loop, dan 4 saku simpel pada bagian pinggul.
                Memiliki Selvedge di bagian bawah, akan terlihat jika celana di lipat. Selvedge di produksi dengan 2 pilihan merah biru dan putih. Selvedge Akan di kirim secara random.
                ',
                'imageAsset' => 'Celana.jpg'
            ],
            [
                'idProduk' => '17',
                'idPengguna' => '1',
                'namaProduk' => 'Aerostreet 37-44 Massive Low Hitam Natural - Sepatu Sneakers Casual',
                'idKategori' => '4',
                'hargaProduk' => 159000,
                'stock' => 50,
                'detailProduk' => 'TIDAK AKAN JEBOL setelah dicuci atau kehujanan karena menggunakan technologi baru Shoes Injection Mould bahan sole dicairkan dengan tekanan tinggi menyatu sempurna dengan bahan kain dari sepatu tanpa menggunakan proses lem.

                Bahan : Kanvas - Mesh - Kulit sintetis
                
                ',
                'imageAsset' => 'Sepatu.jpg'
            ],
            [
                'idProduk' => '18',
                'idPengguna' => '1',
                'namaProduk' => 'Papperdine 2311 Bleach Denim Jacket Jeans Pria 14 OZ Non Stretch',
                'idKategori' => '4',
                'hargaProduk' => 329000,
                'stock' => 50,
                'detailProduk' => 'TPapperdine Jeans 2311 Bleach Denim Jacket 14 OZ Non Stretch

                - Bahan: Non Stretch Denim 14 OZ
                - 2 Pocket Atas, 2 Pocket samping
                - Warna : Raw, Black, Bleach
                - Size : M, L, XL, XXL
                - Model memakai size L: Tinggi 183 cm, Lingk Dada 115 cm.
                
                Size Chart : Panjang x Panjang Lengan x Lingk dada (cm)
                
                M : 68.5 x 62 x 111
                L : 70 x 63.5 x 115
                XL : 74 x 66 x 119
                XXL : 75 x 66 x 122
                ',
                'imageAsset' => 'Denim.jpeg'
            ],
            [
                'idProduk' => '19',
                'idPengguna' => '1',
                'namaProduk' => 'Human Greatness Hoodie Black',
                'idKategori' => '4',
                'hargaProduk' => 229000,
                'stock' => 50,
                'detailProduk' => 'Basic Hoodie Sweater
                - Berbahan 100% Cotton Fleece
                - Ketebalan 280 GSM
                - Permukaan Bagian Dalam Terdapat Bulu Halus Dan Tebal
                - Model Potongan REGULAR
                - Unisex Bisa Dipakai Pria / Wanita
                - Produk Lokal dengan Kualitas International
                - Dibuat Di Indonesia
                ',
                'imageAsset' => 'Hoodie.jpeg'
            ],
            [
                'idProduk' => '20',
                'idPengguna' => '1',
                'namaProduk' => 'Raket Badminton',
                'idKategori' => '5',
                'hargaProduk' => 399000,
                'stock' => 30,
                'detailProduk' => 'Raket super kuat yang tahan banting',
                'imageAsset' => 'RaketBultang.jpg'
            ],
            [
                'idProduk' => '21',
                'idPengguna' => '1',
                'namaProduk' => 'Bola Voli volly Mikasa MV2200 Super Gold Grade Ori',
                'idKategori' => '5',
                'hargaProduk' => 159000,
                'stock' => 30,
                'detailProduk' => 'Bola Volly Mikasa MV2200 Gold SUPER GRADE ORI
                berbahan lembut mirip seperti ori. kuat dan tahan lama 
                warna 100 % mirip ori
                pantulan 90% ori
                tidak panas, lemut dan empuk ditangan
                barang sesuai di gambar.',
                'imageAsset' => 'Voli.jpg'
            ],
            [
                'idProduk' => '22',
                'idPengguna' => '1',
                'namaProduk' => 'Sepatu Futsal Ortuseight Jogosala Rampage V2 Original ',
                'idKategori' => '5',
                'hargaProduk' =>379000,
                'stock' => 30,
                'detailProduk' => '100% Original
                Made In Indonesia
                Dibuat dengan material yang berkualitas sehingga membuat sepatu ini tahan lama dan sangat nyaman dikenakan
                Teknologi pilihan seperti Quick Fit, Ortshox, dan Ortcurve yang menjadikan sepatu ini terasa ringan dan empuk di kaki saat dipakai
                Sepatu ini juga dilengkapi dengan material PU syntetic dibagian ipper dan Rubber hardness 55 di bagian Outsole.
                Ringan & Fleksibel',
                'imageAsset' => 'Futsal.jpg'
            ],
            [
                'idProduk' => '23',
                'idPengguna' => '1',
                'namaProduk' => 'Papan Skor Score Board CIMA / Papan Hitung Skor ScoreBoard 0501',
                'idKategori' => '5',
                'hargaProduk' =>150000,
                'stock' => 30,
                'detailProduk' => 'Papan Skor / Score Board Futsal, Sepak Bola dan Badminton
                Papan Skor Portable dan Bisa Dilipat
                
                Dimensi saat dilipat : 38 x 21 x 3,5 cm
                Posisi Berdiri : 38 x 21 x 19 cm
                
                Angka Kuning : 0 - 31
                Angka Putih : 0 - 7',
                'imageAsset' => 'Scoreboard.jpg'
            ],
            [
                'idProduk' => '24',
                'idPengguna' => '1',
                'namaProduk' => 'Pacific NORIS 2.3 16" Sepeda Lipat',
                'idKategori' => '5',
                'hargaProduk' =>1650000,
                'stock' => 30,
                'detailProduk' => 'PACIFIC NORIS 2.3 16 INCH

                Spesifikasi :
                ➡️ Frame (Rangka) : 16″ Alloy 6061 Folding Frame
                ➡️ Fork (Garpu Depan) : 16" Hi ten steel
                ➡️ Shifter (Pengoper Gigi) : Blackbox 1x8 Speed
                ➡️ Rear Derailleur (Pemindah Gigi Belakang) : Blackbox 8 Speed
                ➡️ Front/Rear Brakes (Rem Depan/Belakang) : Pacific Mechanical Discbrake
                ➡️ Crankset (Poros Engkol) : Pacific Alloy 52 T - 170 mm
                ➡️ Cassette (Gigi Belakang) : 13-28 T
                ➡️ Pedal : Folding Pedal
                ➡️ Bottom bracket (As Engkol) : Cartridge BB Square
                ➡️ Chain (Rantai) : C8
                ➡️ Saddle (Jok) : Pacific saddle
                ➡️ Stem (Leher Stang) : Alloy
                ➡️ Seatpost (Tiang Jok) : Alloy 33.9x560mm
                ➡️ Handlebar (Stang) : Alloy 560mm
                ➡️ Front hub (As Roda Depan) : Alloy 32H
                ➡️ Rear hub (As Roda Belakang) : Alloy 32H
                ➡️ Spokes (Jari-Jari) : 14G
                ➡️ Rim (Velg) : Pacific alloy double wall 16"
                ➡️ Tires (Ban) : 16″x1 3/8"',
                'imageAsset' => 'Sepeda.jpg'
            ],
            [
                'idProduk' => '25',
                'idPengguna' => '1',
                'namaProduk' => 'Satu Set Meja Makan',
                'idKategori' => '6',
                'hargaProduk' => 4000000,
                'stock' => 5,
                'detailProduk' => 'Meja makan terjangkau dengan bahan kayu jati',
                'imageAsset' => 'MejaMakan.jpg'
            ],
            [
                'idProduk' => '26',
                'idPengguna' => '1',
                'namaProduk' => 'Jam Dinding Edison EDW 09 - T18 Timbul Diameter 230mm 230 mm',
                'idKategori' => '6',
                'hargaProduk' => 50000,
                'stock' => 20,
                'detailProduk' => 'Specfication:
                Diameter : 23cm (Angka Timbul)
                Warna: Merah / Hitam / Putih / Biru
                Battery: AA (Tidak Termasuk Battery)
                Mesin: Y888 Step / Y888S Sweep (Silent)
                Made in Indonesia',
                'imageAsset' => 'Jam.jpg'
            ],
            [
                'idProduk' => '27',
                'idPengguna' => '1',
                'namaProduk' => 'lukisan modern art dekorasi hiasan di ding',
                'idKategori' => '6',
                'hargaProduk' => 250000,
                'stock' => 20,
                'detailProduk' => 'Spesifikasi: 

                    * Media Kanvas 
                    * Cat Akrilik/acrylic
                    *UK 50x70cm
                    *plus bingkai
                    
                    * Ukuran yang tercantum adalah ukuran total.
                    * Frame standarnya spanram /rangka kayu
                    
                    
                    * Handmade (Lukisan tidak akan 100% sama percis karena buatan tangan manusia BUKAN HASIL PRINT).',
                'imageAsset' => 'Lukisan.jpg'
            ],
            [
                'idProduk' => '28',
                'idPengguna' => '1',
                'namaProduk' => 'gorden blackout polos L200cm T200cm model ring gorden jendela pintu',
                'idKategori' => '6',
                'hargaProduk' => 50000,
                'stock' => 20,
                'detailProduk' => 'BAHAN BLACKOUT ASLI TIDAK TEMBUS CAHAYA
                POLOS SERAT
                Sangat tebal, halus lembut & tidak luntur
                Penting !!! Harap baca deskripsi secara teliti agar tidak ada salah paham
                Harga yang tertera untuk 1 lembar berikut dengan tali ikat bahan senada
                Batang besi, vitrase & asesoris dijual terpisah',
                'imageAsset' => 'Gorden.jpg'
            ],
            [
                'idProduk' => '29',
                'idPengguna' => '1',
                'namaProduk' => 'Florence Kasur Springbed Savoia Full Set',
                'idKategori' => '6',
                'hargaProduk' => 4080000,
                'stock' => 20,
                'detailProduk' => '- Ukuran kasur single : free Florence Fiber Gel Guling 2pcs + Durasoft Pillow (2 pcs)
                - Ukuran kasur double : free 2 pcs Florence Viro Protect Sarung Bantal 51x76cm + Florence Set Sprei Cotton Sateen / Tencel Printing (random selection. sesuai ukuran kasur) + Kasur Lipat (Travel Bed. Tidak include tas serut)',
                'imageAsset' => 'Kasur.jpg'
            ],
            [
                'idProduk' => '30',
                'idPengguna' => '1',
                'namaProduk' => 'Guise - 3 Seater Sofa Minimalis',
                'idKategori' => '6',
                'hargaProduk' => 3200000,
                'stock' => 20,
                'detailProduk' => 'GUISE - 3 Seater Sofa Minimalis
                Termasuk di dalam:
                1 Sofa 3 Dudukan
                GRATIS Ongkir untuk seluruh wilayah kota Jabodetabek
                (Untuk estimasi ongkir pengiriman di luar wilayah kota Jabodetabek, mohon hubungi Admin via chat)',
                'imageAsset' => 'Sofa.png'
            ],
            [
                'idProduk' => '31',
                'idPengguna' => '1',
                'namaProduk' => 'Spatula Rainbow',
                'idKategori' => '7',
                'hargaProduk' => 10000,
                'stock' => 100,
                'detailProduk' => 'Spatula warna warni yang menarik',
                'imageAsset' => 'SpatulaPelangi.jpg'
            ],
            [
                'idProduk' => '32',
                'idPengguna' => '1',
                'namaProduk' => 'Roschel Thera Knife Set (6pcs)',
                'idKategori' => '7',
                'hargaProduk' => 175000,
                'stock' => 100,
                'detailProduk' => 'isi dalam kemasan :
                1pcs Chef Knife
                1pcs Chopping Knife
                1pcs Santoku Knife
                1pcs Utility Knife
                1pcs Scissors
                1pcs Sharpener',
                'imageAsset' => 'Pisau.png'
            ],
            [
                'idProduk' => '33',
                'idPengguna' => '1',
                'namaProduk' => 'CAROTE Ice Cream 4PCS SET Panci dan Wajan Marble Anti Lengket',
                'idKategori' => '7',
                'hargaProduk' => 800000,
                'stock' => 100,
                'detailProduk' => '4PCSPaket Termasuk:

                1x24cm Wajan Penggorengan
                1x28cm Penggorengan
                1x24cm Sup Panci
                1x16cm Susu Panci
                1x28cm Tutup Panci
                1x24cm Tutup Panci
                1x16cm Tutup Panci',
                'imageAsset' => 'Panci.jpg'
            ],
            [
                'idProduk' => '34',
                'idPengguna' => '1',
                'namaProduk' => 'Hisense Kulkas 4 Pintu 520L lemari es Refrigerator ',
                'idKategori' => '1',
                'hargaProduk' => 11000000,
                'stock' => 100,
                'detailProduk' => 'Total Capacity (litres) : Gross | Net : 520 | 432 L
                Storage capacity (litres) : Freezer Net : 71 + 71 | Refrigerator Net : 290 L
                Net Dimension (mm) : Width x Depth (with handle) x Height : 794 x 700 x 1810
                Weight (kg) Net : 102 kg
                Power Supply : Voltage (V)/ Frequency (Hz) : 220-240 / 50
                Rated Input Power Watt ( W) : 180 Watt
                Cooling System : Frost Free/Fan Cooling : Yes
                Inverter Technology : Yes
                Electronic Control : Yes
                LED Touch Control : Yes
                Holiday Function : Yes',
                'imageAsset' => 'Kulkas.jpg'
            ],
            [
                'idProduk' => '35',
                'idPengguna' => '1',
                'namaProduk' => 'Hock Kompor Gas 2 Tungku Elegant Silver HP-200EV',
                'idKategori' => '7',
                'hargaProduk' => 450000,
                'stock' => 100,
                'detailProduk' => 'Kompor Gas 2 Tungku Hock Elegant Silver HP-200EV
                Harga Hock Kompor Gas 2 Tungku Elegant Silver HP-200EV Rp. 415.000
                
                • Ekonomis
                Harga ekonomis terjangkau dengan produk berkualitas dan bermutu.',
                'imageAsset' => 'Kompor.jpg'
            ],
            [
                'idProduk' => '36',
                'idPengguna' => '1',
                'namaProduk' => 'Rak Dapur Cuci Piring Mangkuk Sendok Stainless Anti Karat Fleksibel - 2 Susun Hitam',
                'idKategori' => '7',
                'hargaProduk' => 150000,
                'stock' => 100,
                'detailProduk' => 'Termasuk tempat Sendok Tempat pisau dan tempat talenan
                Ukuran:
                2 Tingkat:43/53x41x25.5cm
                3 Tingkat:43/53x61x25.5cm
                Berat untuk 2 tingkat: 2.8kg
                Berat untuk 3 tingkat 3.8kg
                Bahan: Baja Tahan Karat
                Fitur:
                - Hemat ruang: Menghemat banyak ruang dan waktu dengan mempermudah akses peralatan dan persediaan, membuat dapur Anda lebih bersih dan rapi.
                - Mudah dirakit dan sangat kokoh serta tahan lama untuk menahan berat piring.',
                'imageAsset' => 'Rak.png'
            ],
            ];

            foreach ($produk as $value){
                Produk::create($value);
            }
    }
}

