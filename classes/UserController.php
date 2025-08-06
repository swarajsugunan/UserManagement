<?php
require_once 'User.php';
require_once 'UserRepository.php';
require_once 'Helper.php';

class UserController {

    public function list() {
        $users = UserRepository::getAll();
        include 'views/user_list.php';
    }

    public function listUsers()
    {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $users = UserRepository::getAll();

        if ($search !== '') {
            $users = array_filter($users, function ($user) use ($search) {
                $searchLower = strtolower($search);
                return strpos(strtolower($user['name']), $searchLower) !== false ||
                    strpos(strtolower($user['email']), $searchLower) !== false;
            });
        }

        include 'views/user_list.php';
    }


    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = Helper::sanitize($_POST['name'] ?? '');
            $email = Helper::sanitize($_POST['email'] ?? '');
            $password = Helper::sanitize($_POST['password'] ?? '');

            if (!User::isValidEmail($email)) {
                echo "Invalid email format."; return;
            }

            if (UserRepository::emailExists($email)) {
                echo "Email already exists."; return;
            }

            if (!empty($password) && !User::isValidPassword($password)) {
                        echo "Password must be at least 6 characters.";
                        return;
            }

            UserRepository::add([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);
            header("Location: index.php");
            return;
        }

        $isEdit = false;
        include 'views/add_user_form.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        $user = UserRepository::findById($id);
        if (!$user) {
            echo "User not found."; return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = Helper::sanitize($_POST['name'] ?? '');
            $email = Helper::sanitize($_POST['email'] ?? '');
            $password = Helper::sanitize($_POST['password'] ?? '');

            if (!User::isValidEmail($email)) {
                echo "Invalid email format."; return;
            }

            if (UserRepository::emailExists($email, $id)) {
                echo "Email already exists."; return;
            }

            if (!empty($password) && !User::isValidPassword($password)) {
                        echo "Password must be at least 6 characters.";
                        return;
                }

            UserRepository::update($id, [
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);
            header("Location: index.php");
            return;
        }

        $isEdit = true;
        include 'views/add_user_form.php';
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) UserRepository::delete($id);
        header("Location: index.php");
    }
}
