<?php

/*
 * One page per service area: /cuci-karpet-{slug} (resources/views/area.blade.php).
 * Google treats pages that differ only in the place name as spam, so each area needs its own advice,
 * example and questions. Only list places the team really collects from.
 *
 *   places   neighbourhoods named on the page
 *   topic    [heading, paragraphs]: the advice only this page gives
 *   source   optional [name, URL] for a claim that needs one
 *   example  carpets priced at the current rates: [type code, width ft, length ft]
 *   faq      [[question, answer], …]
 */
return [
    'kuala-lumpur' => [
        'name' => 'Kuala Lumpur',
        'type' => 'City',
        'description' => 'Cuci karpet di Kuala Lumpur dengan pickup & hantar, termasuk kondo dan apartmen. Harga ikut keluasan, siap 5–7 hari bekerja. Tempah slot online.',
        'intro' => 'Tak perlu angkut karpet ke kedai. Team kami ambil karpet dari rumah atau kondo anda di Kuala Lumpur, cuci, keringkan dan hantar balik.',
        'places' => ['Cheras', 'Setapak', 'Wangsa Maju', 'Sentul', 'Kepong', 'Segambut', 'Mont Kiara', 'Bangsar', 'Bukit Jalil', 'Sri Petaling'],
        'topic' => ['Tinggal di kondo? Sediakan tiga perkara ini', [
            'Daftarkan team kami sebagai pelawat dengan pengawal atau aplikasi kondo anda sebelum slot pickup. Tulis nama blok, tingkat dan nombor unit penuh dalam alamat.',
            'Kalau pihak pengurusan mahu lif servis atau ruang memunggah digunakan, beritahu kami dalam ruangan Nota semasa menempah.',
            'Alihkan perabot dari atas karpet dan gulung karpet kalau boleh. Karpet yang sudah digulung lebih mudah dibawa melalui lif dan koridor.',
        ]],
        'example' => [['shaggy', 5, 7]],
        'faq' => [
            ['Boleh ambil karpet dari kondo atau apartmen?', 'Boleh. Pastikan pelawat dibenarkan masuk pada slot yang anda pilih, dan tulis blok, tingkat serta nombor unit dalam alamat pickup.'],
            ['Ada slot pickup selepas waktu kerja?', 'Ada slot malam, 8–10 malam. Slot yang masih kosong ditunjukkan bila anda pilih tarikh dalam borang tempahan.'],
        ],
    ],

    'shah-alam' => [
        'name' => 'Shah Alam',
        'type' => 'City',
        'description' => 'Cuci karpet di Shah Alam: kami ambil, cuci & hantar balik. Sesuai untuk karpet besar ruang tamu. Pickup percuma dari RM150, siap 5–7 hari bekerja.',
        'intro' => 'Karpet ruang tamu yang besar berat dan sukar dikeringkan di rumah. Kami ambil dari pintu rumah anda di Shah Alam dan hantar balik bila sudah bersih dan kering.',
        'places' => ['Seksyen 7', 'Seksyen 13', 'Setia Alam', 'Bukit Jelutong', 'Denai Alam', 'Kota Kemuning', 'Alam Impian', 'Glenmarie'],
        'topic' => ['Karpet besar: ukur dahulu, kemudian tempah awal', [
            'Ukur lebar dan panjang karpet dalam kaki, tidak termasuk rumbai. Kalau pita ukur anda dalam sentimeter, bahagikan dengan 30.5 untuk dapat kaki.',
            'Karpet 8 × 10 kaki sudah 80 kaki persegi. Untuk karpet Standard, satu karpet sebesar ini sudah melepasi RM150, jadi pickup dan penghantaran percuma.',
            'Mahu karpet siap sebelum kenduri atau hari raya? Kira 5–7 hari bekerja dari tarikh pickup dan tinggalkan beberapa hari lebih, terutamanya untuk karpet tebal.',
        ]],
        'example' => [['standard', 8, 10]],
        'faq' => [
            ['Berapa kos cuci karpet 8 × 10 kaki?', 'Darabkan 80 kaki persegi dengan kadar jenis karpet anda dalam senarai harga di atas. Ukuran akhir diambil oleh team kami semasa pickup.'],
            ['Saya hanya tahu saiz dalam meter. Macam mana?', 'Darabkan meter dengan 3.28. Contohnya, karpet 2 × 3 meter lebih kurang 6.6 × 9.8 kaki. Masukkan anggaran dalam kalkulator; kami ukur semula semasa pickup.'],
        ],
    ],

    'petaling-jaya' => [
        'name' => 'Petaling Jaya',
        'type' => 'City',
        'description' => 'Cuci karpet di Petaling Jaya untuk karpet wool, Turki, shaggy dan velvet. Dicuci ikut jenis fabrik, dengan pickup & hantar. Kira harga dan tempah online.',
        'intro' => 'Karpet wool, Turki, shaggy atau velvet dicuci dengan cara yang berbeza. Kami ambil karpet dari rumah anda di Petaling Jaya, semak jenisnya dan sahkan harga sebelum mencuci.',
        'places' => ['SS2', 'Seksyen 14', 'Damansara Utama', 'Damansara Jaya', 'Bandar Utama', 'Mutiara Damansara', 'Kota Damansara', 'Ara Damansara', 'Kelana Jaya', 'Taman Megah'],
        'topic' => ['Cara kenal jenis karpet anda', [
            'Mula dengan label di belakang karpet. "Wool" atau "silk" bermaksud karpet itu masuk kategori Handmade / Wool / Silk.',
            'Tiada label? Lihat bahagian belakang. Simpulan yang kecil dan tidak sekata, dengan corak yang jelas dari belakang, biasanya tanda tenunan tangan. Jahitan yang sangat seragam biasanya karpet mesin.',
            'Bulu panjang yang boleh dileraikan dengan jari ialah shaggy. Permukaan nipis dan licin biasanya velvet. Kalau masih tak pasti, pilih yang paling hampir; team kami sahkan semasa pickup.',
        ]],
        'example' => [['wool', 6, 9]],
        'faq' => [
            ['Karpet saya diperbuat daripada wool. Boleh dicuci?', 'Boleh. Pilih Handmade / Wool / Silk dalam kalkulator supaya anggaran harga betul. Karpet jenis ini dicuci dengan lebih teliti.'],
            ['Bagaimana kalau saya tersalah pilih jenis karpet?', 'Tiada masalah. Team kami semak karpet semasa pickup dan sahkan jenis serta harga dengan anda sebelum ia dicuci.'],
        ],
    ],

    'subang-jaya' => [
        'name' => 'Subang Jaya',
        'type' => 'City',
        'description' => 'Cuci karpet di Subang Jaya & USJ, termasuk karpet kecil dan rumah sewa. Kami ambil, cuci & hantar balik. Lihat contoh harga dan tempah slot online.',
        'intro' => 'Satu karpet kecil pun kami ambil. Team kami datang ke rumah atau apartmen anda di Subang Jaya, dan karpet dihantar balik dalam 5–7 hari bekerja.',
        'places' => ['SS12', 'SS14', 'SS15', 'SS18', 'SS19', 'USJ', 'Bandar Sunway', 'Putra Heights'],
        'topic' => ['Karpet kecil: cara jimatkan caj pickup', [
            'Tiada bilangan minimum. Untuk tempahan bawah RM150, kami caj RM15, dan itu sudah termasuk ambil dan hantar balik.',
            'Kumpulkan karpet ruang tamu, bilik dan pelapik kaki dalam satu tempahan. Bila jumlah cucian mencapai RM150, caj RM15 itu tidak dikenakan.',
            'Tinggal dengan rakan serumah? Satukan karpet semua orang dalam satu tempahan dengan satu alamat. Setiap karpet ditag, jadi ia tidak tertukar.',
        ]],
        'example' => [['velvet', 4, 6]],
        'faq' => [
            ['Ada caj minimum?', 'Tiada caj minimum untuk cucian. Tempahan bawah RM150 dikenakan RM15 untuk pickup dan penghantaran.'],
            ['Siapa perlu ada di rumah semasa pickup?', 'Seseorang perlu serahkan karpet kepada team kami. Kalau bukan anda, tulis nama dan nombor telefon orang itu dalam ruangan Nota.'],
        ],
    ],

    'klang' => [
        'name' => 'Klang',
        'type' => 'City',
        'description' => 'Cuci karpet di Klang dengan pickup & hantar. Karpet lembap, berbau atau kotor dicuci dan dikeringkan sepenuhnya. Kira harga dan tempah slot online.',
        'intro' => 'Karpet lembap atau berbau perlu dicuci dan dikeringkan sampai ke bahagian dalam. Kami ambil karpet dari rumah anda di Klang, dan hantar balik bila sudah kering sepenuhnya.',
        'places' => ['Bandar Bukit Tinggi', 'Bandar Botanic', 'Bandar Bukit Raja', 'Taman Sri Andalas', 'Pandamaran', 'Pelabuhan Klang', 'Meru', 'Kapar'],
        'topic' => ['Karpet basah atau berbau? Bertindak dalam 24–48 jam', [
            'Keringkan karpet yang basah secepat mungkin. Agensi alam sekitar Amerika Syarikat (EPA) menasihatkan bahan yang basah dikeringkan dalam 24–48 jam untuk elak kulat tumbuh.',
            'Angkat karpet dari lantai supaya udara lalu di kedua-dua belah. Jangan gulung atau simpan karpet yang masih lembap.',
            'Karpet yang terendam air banjir atau air kumbahan mungkin tidak selamat untuk disimpan. Hantar gambar kepada kami di WhatsApp dahulu, sebelum anda menempah.',
        ]],
        'source' => ['US EPA, A Brief Guide to Mold, Moisture and Your Home', 'https://www.epa.gov/mold/brief-guide-mold-moisture-and-your-home'],
        'example' => [['standard', 6, 9], ['shaggy', 5, 7]],
        'faq' => [
            ['Karpet saya berbau hapak. Boleh hilang selepas dicuci?', 'Bergantung pada puncanya. Bau daripada kotoran dan lembap biasanya berkurang selepas dicuci dan dikeringkan, tetapi kami tidak boleh jamin untuk karpet yang sudah lama berkulat. Hantar gambar kepada kami dahulu.'],
            ['Adakah karpet betul-betul kering bila dihantar?', 'Ya. Karpet dikeringkan sepenuhnya dan diperiksa sebelum digulung. Karpet tebal boleh ambil masa lebih lama, terutamanya bila cuaca hujan.'],
        ],
    ],
];
