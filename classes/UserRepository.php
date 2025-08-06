<?php

class UserRepository {
    private static $file = __DIR__ . '/../data/users.json';

    public static function getAll() {
        if (!file_exists(self::$file)) return [];
        return json_decode(file_get_contents(self::$file), true) ?? [];
    }

    public static function saveAll($users) {
        file_put_contents(self::$file, json_encode($users, JSON_PRETTY_PRINT));
    }

    public static function findById($id) {
        foreach (self::getAll() as $user) {
            if ($user['id'] == $id) return $user;
        }
        return null;
    }

    public static function emailExists($email, $excludeId = null) {
        foreach (self::getAll() as $user) {
            if ($user['email'] === $email && $user['id'] != $excludeId) return true;
        }
        return false;
    }

    public static function add($user) {
        $users = self::getAll();
        $user['id'] = time();
        $user['created_at'] = date('Y-m-d H:i:s');
        $users[] = $user;
        self::saveAll($users);
    }

    public static function update($id, $updatedData) {
        $users = self::getAll();
        foreach ($users as &$user) {
            if ($user['id'] == $id) {
                $user['name'] = $updatedData['name'];
                $user['email'] = $updatedData['email'];
                $user['password'] = $updatedData['password'];
                break;
            }
        }
        self::saveAll($users);
    }

    public static function delete($id) {
        $users = array_filter(self::getAll(), fn($u) => $u['id'] != $id);
        self::saveAll($users);
    }
}
