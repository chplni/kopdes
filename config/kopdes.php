<?php

return [
    'units' => [
        'sembako' => [
            'tables' => [
                'sembako' => [
                    'fields' => [
                        'gambar' => 'img', 'nama_produk' => 's', 'kategori' => 's',
                        'harga_beli' => 'i', 'harga_jual' => 'i', 'stok' => 'i', 'satuan' => 's',
                    ]
                ]
            ]
        ],
        'simpanpinjam' => [
            'tables' => [
                'simpanpinjam' => [
                    'fields' => [
                        'gambar' => 'img', 'nama_anggota' => 's', 'tanggal_pinjam' => 'date',
                        'jumlah_pinjaman' => 'd', 'sisa_pinjaman' => 'd', 'bunga_persen' => 'i',
                        'tenor_bulan' => 'i', 'status' => 's',
                    ]
                ]
            ]
        ],
        'klinik' => [
            'tables' => [
                'klinik' => [
                    'fields' => [
                        'gambar' => 'img', 'nama_pasien' => 's', 'umur' => 'i',
                        'keluhan' => 't', 'diagnosis' => 't', 'tindakan' => 't', 'tanggal_kunjungan' => 'date',
                    ]
                ]
            ]
        ],
        'apotek' => [
            'tables' => [
                'apotek' => [
                    'fields' => [
                        'gambar' => 'img', 'nama_obat' => 's', 'jenis' => 's',
                        'harga' => 'i', 'stok' => 'i', 'tanggal_expired' => 'date',
                    ]
                ]
            ]
        ],
        'gudang' => [
            'tables' => [
                'gudang' => [
                    'fields' => [
                        'gambar' => 'img', 'nama_barang' => 's', 'jenis_penyimpanan' => 's',
                        'jumlah_kg' => 'i', 'tanggal_masuk' => 'date', 'tanggal_keluar' => 'date',
                    ]
                ]
            ]
        ],
        'logistik' => [
            'tables' => [
                'logistik' => [
                    'fields' => [
                        'gambar' => 'img', 'no_resi' => 's', 'tujuan' => 's',
                        'nama_sopir' => 's', 'plat_nomor' => 's', 'status' => 's',
                    ]
                ]
            ]
        ],
        'administrasi' => [
            'tables' => [
                'administrasi' => [
                    'fields' => [
                        'gambar' => 'img', 'agenda_rapat' => 's', 'laporan_keuangan' => 't', 'inventaris' => 't',
                    ]
                ]
            ]
        ],
    ],
];