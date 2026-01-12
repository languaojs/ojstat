<?php

namespace App\Models;

if (basename($_SERVER['PHP_SELF']) == 'Account_model.php') {
    exit("Direct access to this file is not allowed.");
}

use System\Database;
use System\Libraries\Hasher;
use System\Libraries\Session;
use Config\Config;

class Account_model
{

    private $con;
    public function __construct()
    {
        $this->con = new Database();
    }

    public function validateLogin($login_data)
    {
        $check_username = $this->isUsername($login_data['username']);
        $validate_password = Hasher::dehashIt($check_username['userpass'], $login_data['userpass']);
        if ($validate_password == false) {
            go_to('/home', 'warning', 'Login Failed', 'Invalid password!');
        } else {
            if ($check_username['userstatus'] !== 'active') {
                go_to('/home', 'error', 'Login Failed', 'Account deactivated');
            } else {
                $set_session_data = [
                    'user_fullname' => $check_username['user_fullname'],
                    'userrole' => $check_username['userrole'],
                    'uid' => $check_username['userid'],
                    'user_img' => $check_username['user_img_url'],
                    'user_link' => $check_username['user_link'],
                    'user_desc' => $check_username['user_desc'],
                    'user_email' => $check_username['user_email'],
                    'roleid' => $check_username['roleid']
                ];
                Session::encrypt_session('ojstat', $set_session_data);
                $page = '/' . $set_session_data['userrole'];
                header('location:' . Config::getBaseUrl() . $page);
            }
        }
    }

    public function isUsername($username)
    {
        $check_username = $this->con->query("SELECT * FROM stat_users WHERE username = ? LIMIT 1", $username);
        $count_check_username = $check_username->numRows();
        if ($count_check_username == 0) {
            go_to('/home', 'error', 'Login Failed', 'Username does not exist');
        } else {
            $user_data = $check_username->fetchArray();
            return $user_data;
        }
    }

    public function setLoginSession($user_data)
    {
        Session::encrypt_session('ojstat', $user_data);
        $page = '/' . strtolower($user_data['userrole']);
        header('location:' . base_url() . $page);
        exit;
    }

    public function countUsers()
    {
        $exclude_admin = 'Admin';
        $get_users = $this->con->query("SELECT * FROM stat_users WHERE userrole != ?", $exclude_admin);
        return $get_users->numRows();
    }

    public function editProfile($user_id, $profile_data, $role)
    {
        $return_page = '/' . $role . '/profile';
        $update_profile = $this->con->query(
            "UPDATE stat_users SET user_fullname = ?, user_email = ?, user_desc = ?, user_link = ? WHERE userid = ?",
            $profile_data['user_fullname'],
            $profile_data['user_email'],
            $profile_data['user_desc'],
            $profile_data['user_link'],
            $user_id
        );
        if ($update_profile) {
            go_to($return_page, 'success', 'Profile Updated', 'Your profile has been updated successfully. Login again to see the changes.');
        } else {
            go_to($return_page, 'error', 'Update Failed', 'There was an error updating your profile. Please try again later.');
        }
    }

    public function changePassword($user_id, $password_data, $role)
    {
        $return_page = '/' . $role . '/profile';
        $get_current_password = $this->con->query("SELECT userpass FROM stat_users WHERE userid = ? LIMIT 1", $user_id);
        $current_password_data = $get_current_password->fetchArray();
        if (!Hasher::dehashIt($current_password_data['userpass'], $password_data['current_password'])) {
            go_to($return_page, 'error', 'Change Password Failed', 'Current password is incorrect.');
        }
        if ($password_data['new_password'] !== $password_data['confirm_new_password']) {
            go_to($return_page, 'error', 'Change Password Failed', 'New password and confirm password do not match.');
        }
        $hashed_new_password = Hasher::hashIt($password_data['new_password']);
        $update_password = $this->con->query(
            "UPDATE stat_users SET userpass = ? WHERE userid = ?",
            $hashed_new_password,
            $user_id
        );
        if ($update_password) {
            Session::logout('ojstat', 'ojstat');
            go_to('/home', 'success', 'Password Changed', 'Your password has been changed successfully. Please log in again.');
        } else {
            go_to($return_page, 'error', 'Change Password Failed', 'There was an error changing your password. Please try again later.');
        }
    }

    public function uploadPhoto($user_id, $file_path_url, $role)
    {
        $return_page = '/' . $role . '/profile';
        $get_old_file_path = $this->con->query("SELECT user_img_url FROM stat_users WHERE userid = ? LIMIT 1", $user_id);
        $old_file_path_data = $get_old_file_path->fetchArray();
        $old_file_path = '../public/media/' . $old_file_path_data['user_img_url'];
        if (file_exists($old_file_path)) {
            unlink($old_file_path);
        }

        $update_photo = $this->con->query(
            "UPDATE stat_users SET user_img_url = ? WHERE userid = ?",
            $file_path_url,
            $user_id
        );

        if ($update_photo) {
            go_to($return_page, 'success', 'Photo Uploaded', 'Your profile photo has been uploaded successfully. Login again to see the changes.');
        } else {
            go_to($return_page, 'error', 'Upload Failed', 'There was an error updating your profile photo. Please try again later.');
        }
    }

    public function getRoleIds() {
        $get_role_ids = $this->con->query("SELECT roleid FROM stat_users");
        $role_ids = $get_role_ids->fetchAll();
        return $role_ids;
    }

    public function saveUser($user_data)
    {
        $check_email = $this->con->query("SELECT * FROM stat_users WHERE user_email = ? LIMIT 1", $user_data['user_email']);
        $count_check_email = $check_email->numRows();
        if ($count_check_email > 0) {
            go_to('/admin/add_user', 'error', 'Email Already Exists', 'Email already exists');
        } else {
            $hashed_password = Hasher::hashIt($user_data['userpass']);
            $userrole = 'user';
            $userstatus = 'active';
            $insert_user = $this->con->query(
                "INSERT INTO stat_users (user_fullname, username, userpass, user_email, user_link, user_desc, userrole, userstatus, user_img_url, roleid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                $user_data['user_fullname'],
                $user_data['username'],
                $hashed_password,
                $user_data['user_email'],
                $user_data['user_link'],
                $user_data['user_desc'],
                $userrole,
                $userstatus,
                $user_data['user_img_url'],
                $user_data['roleid']
            );
            if ($insert_user) {
                go_to('/admin/add_user', 'success', 'User Added', 'The new user has been added successfully.');
            } else {
                go_to('/admin/add_user', 'error', 'Add User Failed', 'There was an error adding the new user. Please try again later.');
            }
        }
    }

    public function listUsers()
    {
        $excluded = 'admin';
        $users = array();
        $get_user_lists = $this->con->query("SELECT * FROM stat_users WHERE userrole != ?", $excluded);
        $user_lists = $get_user_lists->fetchAll();
        foreach($user_lists as $u){
            $check_journal = $this->con->query("SELECT roleid FROM stat_webs WHERE roleid = ?", $u['roleid']);
            $res_cj = $check_journal->numRows();
            $users[]=array(
                'userid'=> $u['userid'],
                'roleid'=>$u['roleid'],
                'userrole' => $u['userrole'],
                'userstatus' => $u['userstatus'],
                'user_fullname'=>$u['user_fullname'],
                'user_img_url' => $u['user_img_url'],
                'user_email' => $u['user_email'],
                'user_link'=> $u['user_link'],
                'user_desc'=>$u['user_desc'],
                'user_journal'=>$res_cj
            );
        }
        return $users;
    }

    public function changeUserStatus($id, $status){
        $change_status = $this->con->query("UPDATE stat_users SET userstatus = ? WHERE userid = ?", $status, $id);
        if ($change_status) {
            echo "success";
        } else {
            echo "error";
        }
    }

    public function deleteUser($user_id) {
        $get_old_file_path = $this->con->query("SELECT user_img_url FROM stat_users WHERE userid = ? LIMIT 1", $user_id);
        $old_file_path_data = $get_old_file_path->fetchArray();
        $old_file_path = '../public/media/' . $old_file_path_data['user_img_url'];
        if (file_exists($old_file_path)) {
            unlink($old_file_path);
        }
        $delete_user = $this->con->query("DELETE FROM stat_users WHERE userid = ?", $user_id);
        if ($delete_user) {
            echo "success";
        } else {
            echo "error";
        }

    }
}
