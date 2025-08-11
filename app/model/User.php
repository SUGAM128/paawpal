<?php 
require_once(ROOT . "app/model/Base.php");

class User extends Base
{
    // Login user by checking plain text password (not secure)
    function login($email, $password)
    {
        $email = mysqli_real_escape_string($this->connection, $email);
        $password = mysqli_real_escape_string($this->connection, $password);

        $sql = "SELECT * FROM user WHERE email = '$email'";
        $result = mysqli_query($this->connection, $sql);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Check plain text password match
            if ($user['password'] === $password) {
                return $user;
            } else {
                return "incorrect_password";
            }
        } else {
            return "email_not_found";
        }
    }

    // Signup new user with plain text password (not secure)
    function signup($name, $email, $password, $phone, $state, $city)
    {
        $name = mysqli_real_escape_string($this->connection, $name);
        $email = mysqli_real_escape_string($this->connection, $email);
        $password = mysqli_real_escape_string($this->connection, $password);
        $phone = mysqli_real_escape_string($this->connection, $phone);
        $state = mysqli_real_escape_string($this->connection, $state);
        $city = mysqli_real_escape_string($this->connection, $city);

        // Check duplicates
        if (mysqli_num_rows(mysqli_query($this->connection, "SELECT email FROM user WHERE email='$email'")) > 0) {
            return "email_exists";
        }
        if (mysqli_num_rows(mysqli_query($this->connection, "SELECT phone FROM user WHERE phone='$phone'")) > 0) {
            return "phone_exists";
        }

        // Insert with plain text password
        $sql = "INSERT INTO user (name, email, password, phone, state, city) 
                VALUES ('$name', '$email', '$password', '$phone', '$state', '$city')";

        if (mysqli_query($this->connection, $sql)) {
            return true;
        } else {
            return "db_error";
        }
    }
}
