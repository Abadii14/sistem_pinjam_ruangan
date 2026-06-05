<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Users and Organizations
        $userData = [
            [
                'username'   => 'admin',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'bem',
                'password'   => password_hash('bem123', PASSWORD_DEFAULT),
                'role'       => 'ormawa',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'hmti',
                'password'   => password_hash('hmti123', PASSWORD_DEFAULT),
                'role'       => 'ormawa',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'ukm_musik',
                'password'   => password_hash('musik123', PASSWORD_DEFAULT),
                'role'       => 'ormawa',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $db = \Config\Database::connect();
        $builderUser = $db->table('users');

        foreach ($userData as $user) {
            $builderUser->insert($user);
            $userId = $db->insertID();

            // Link to organizations if role is ormawa
            if ($user['role'] === 'ormawa') {
                $builderOrg = $db->table('organizations');
                if ($user['username'] === 'bem') {
                    $builderOrg->insert([
                        'user_id'     => $userId,
                        'nama_ormawa' => 'Badan Eksekutif Mahasiswa (BEM)',
                        'ketua'       => 'Ahmad Fauzi',
                        'email'       => 'bem@universitasmulia.ac.id',
                        'created_at'  => date('Y-m-d H:i:s'),
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
                } elseif ($user['username'] === 'hmti') {
                    $builderOrg->insert([
                        'user_id'     => $userId,
                        'nama_ormawa' => 'Himpunan Mahasiswa Teknologi Informasi (HMTI)',
                        'ketua'       => 'Siti Aminah',
                        'email'       => 'hmti@universitasmulia.ac.id',
                        'created_at'  => date('Y-m-d H:i:s'),
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
                } elseif ($user['username'] === 'ukm_musik') {
                    $builderOrg->insert([
                        'user_id'     => $userId,
                        'nama_ormawa' => 'UKM Musik',
                        'ketua'       => 'Rian Hidayat',
                        'email'       => 'ukm.musik@universitasmulia.ac.id',
                        'created_at'  => date('Y-m-d H:i:s'),
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        // 2. Seed Rooms
        $roomsData = [
            // Gedung Putih
            [
                'nama_ruangan' => 'Lab Komputer 1',
                'gedung'       => 'Gedung Putih',
                'tipe_ruangan' => 'Laboratorium',
                'kapasitas'    => 40,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_ruangan' => 'Lab Komputer 2',
                'gedung'       => 'Gedung Putih',
                'tipe_ruangan' => 'Laboratorium',
                'kapasitas'    => 40,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_ruangan' => 'A101',
                'gedung'       => 'Gedung Putih',
                'tipe_ruangan' => 'Ruang Kelas',
                'kapasitas'    => 30,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_ruangan' => 'A102',
                'gedung'       => 'Gedung Putih',
                'tipe_ruangan' => 'Ruang Kelas',
                'kapasitas'    => 30,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // Gedung FEB
            [
                'nama_ruangan' => 'B201',
                'gedung'       => 'Gedung FEB',
                'tipe_ruangan' => 'Ruang Kelas',
                'kapasitas'    => 35,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_ruangan' => 'B202',
                'gedung'       => 'Gedung FEB',
                'tipe_ruangan' => 'Ruang Kelas',
                'kapasitas'    => 35,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // Gedung Cheng Ho
            [
                'nama_ruangan' => 'Ballroom Cheng Ho',
                'gedung'       => 'Gedung Cheng Ho',
                'tipe_ruangan' => 'Aula',
                'kapasitas'    => 300,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_ruangan' => 'C301',
                'gedung'       => 'Gedung Cheng Ho',
                'tipe_ruangan' => 'Ruang Kelas',
                'kapasitas'    => 40,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_ruangan' => 'C302',
                'gedung'       => 'Gedung Cheng Ho',
                'tipe_ruangan' => 'Ruang Kelas',
                'kapasitas'    => 40,
                'status'       => 'tersedia',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $builderRooms = $db->table('rooms');
        $builderRooms->insertBatch($roomsData);
    }
}
