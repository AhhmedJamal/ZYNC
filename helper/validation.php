<?php
// For Register
$action = $_POST['action'] ?? '';
if ($action === "register") {
    function validationName($name): string | null
    {
        if (empty($name) and is_string($name)) return "Name Is Empty";
        elseif (strlen($name) > 250)  return "Name Is > 250 Cher";
        return null;
    }

    function validationEmail($email): string | null
    {
        if (empty($email)) return "Email Is Empty";
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "Email Is Ivalid";
        return null;
    }

    function validationAge($age): string | null
    {
        if (empty($age)) return "Age Is Empty";
        elseif ($age > 100 || $age < 18) return "Age is > 18 or < 100";
        elseif (!is_numeric($age)) return "Age Is Not Number";
        elseif (!filter_var($age, FILTER_VALIDATE_INT)) return "Age Is Ivalid";
        return null;
    }

    function validationPhone($phone): string | null
    {
        if (empty($phone)) return "Phone Is Empty";
        elseif (!preg_match('/^[0-9+\-\s()]+$/', $phone)) return "Phone number must be 10 digits";

        return null;
    }

    function validationPassword($password, $condirmPassword): string | null
    {
        if (empty($password)) return "Password Is Empty";
        elseif (strlen($password) < 8) return "Password < 8 Char";
        elseif ($password !== $condirmPassword) return "Not Mach Password";
        elseif (!preg_match('/[A-Z]/', $password)) return "Password must contain at least one uppercase letter";
        return null;
    }

    function storageData($user, $path)
    {
        $newData = json_decode(file_get_contents($path), true);
        $user['id'] = empty($newData) ? 1 : end($newData)['id'] + 1;
        if (isset($user['password'])) {
            $user['password'] = password_hash($user['password'], PASSWORD_DEFAULT);
        }
        unset($user['confirmPassword']);
        $newData[] = $user;

        file_put_contents($path, json_encode($newData, JSON_PRETTY_PRINT));
    }
}
// For Login
elseif ($action === 'login') {

    function validationLoginEmail(string $email, string $path): ?string
    {
        if (empty($email)) {
            return "Email is required";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Invalid email format";
        }

        if (!file_exists($path)) {
            return "Users file not found";
        }

        $users = json_decode(file_get_contents($path), true);

        if (!is_array($users)) {
            return "Invalid users data";
        }

        foreach ($users as $user) {
            if (isset($user['email']) && $user['email'] === $email) {
                return null;
            }
        }

        return "Email not found";
    }
    function validationLoginPassword(string $email, string $password, string $path): ?string
    {
        if (empty($password)) {
            return "Password is required";
        }

        if (!file_exists($path)) {
            return "Users file not found";
        }

        $users = json_decode(file_get_contents($path), true);

        if (!is_array($users)) {
            return "Invalid users data";
        }

        foreach ($users as $user) {
            if (
                isset($user['email'], $user['password']) &&
                $user['email'] === $email
            ) {
                if (password_verify($password, $user['password'])) {
                    return null;
                } else {
                    return "Incorrect password";
                }
            }
        }

        return "Email not found";
    }
}
