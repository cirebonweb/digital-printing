<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;
use App\Models\UserProfilModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Dapatkan provider user Shield (default UserModel)
        $users = auth()->getProvider();

        // Membuat user baru
        $user = new User([
            'username' => 'admin satu',
            'active'   => '1',
            'email'    => 'admin1@mail.com',
            'password' => '12345678',
        ]);

        // Simpan user ke database
        $users->save($user);
        $userId = $users->getInsertID();
        $user = $users->findById($userId);
        $user->addGroup('admin');
        $userProfilModel = new UserProfilModel();
        $userProfilModel->insert(['user_id' => $userId]);
    }
}
// php spark db:seed UserSeeder