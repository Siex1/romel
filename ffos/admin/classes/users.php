<?php
require_once('../config.php');

ob_clean(); // clear any accidental output buffer
ob_start();

if(isset($_GET['f']) && $_GET['f'] == 'save'){
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $firstname = $conn->real_escape_string($_POST['firstname']);
    $middlename = $conn->real_escape_string($_POST['middlename']);
    $lastname = $conn->real_escape_string($_POST['lastname']);
    $username = $conn->real_escape_string($_POST['username']);
    $type = $conn->real_escape_string($_POST['type']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '';

    // Check username exists
    $check = $conn->query("SELECT id FROM users WHERE username = '$username' AND id != '$id'");
    if($check && $check->num_rows > 0){
        ob_end_clean();
        echo 2;
        exit;
    }

    // Handle image upload safely
    $avatar = '';
    if(isset($_FILES['img']) && is_uploaded_file($_FILES['img']['tmp_name'])){
        $upload_dir = '../uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $ext = pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
        $fname = 'uploads/'.time().'_'.uniqid().'.'.$ext;
        $destination = '../'.$fname;

        // Validate file type
        $allowed_types = ['image/jpeg', 'image/png'];
        $file_mime = mime_content_type($_FILES['img']['tmp_name']);
        if(in_array($file_mime, $allowed_types)){
            if(move_uploaded_file($_FILES['img']['tmp_name'], $destination)){
                $avatar = $fname;
            }
        }
    }

    // Insert or update
    if(empty($id)){
        $sql = "INSERT INTO users (firstname, middlename, lastname, username, password, type, avatar)
                VALUES ('$firstname', '$middlename', '$lastname', '$username', '$password', '$type', '$avatar')";
    } else {
        $password_sql = $password ? ", password = '$password'" : '';
        $avatar_sql = $avatar ? ", avatar = '$avatar'" : '';
        $sql = "UPDATE users SET 
                    firstname = '$firstname',
                    middlename = '$middlename',
                    lastname = '$lastname',
                    username = '$username',
                    type = '$type'
                    $password_sql
                    $avatar_sql
                WHERE id = '$id'";
    }

    $save = $conn->query($sql);

    ob_end_clean();
    if($save){
        echo 1;
    } else {
        echo 0;
    }
    exit;
}
?>
