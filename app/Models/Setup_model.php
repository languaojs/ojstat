<?php

namespace App\Models;

use Config\Config;
use PDO;
use PDOException;
use System\Libraries\Hasher;

if (basename($_SERVER['PHP_SELF']) == 'Setup_model.php') {
    exit("Direct access to this file is not allowed.");
}

class Setup_model
{

    private $pdo_con;
    private $pdo_user;
    private $pdo_pass;
    private $pdo_host;
    private $pdo_db;
    private $pdo_dsn;
    private $con;

    public function __construct()
    {
        $this->pdo_host = Config::getDbConfig()['host'];
        $this->pdo_user = Config::getDbConfig()['user'];
        $this->pdo_pass = Config::getDbConfig()['password'];
        $this->pdo_db = Config::getDbConfig()['database'];
        $this->pdo_dsn = "mysql:host=$this->pdo_host;dbname=$this->pdo_db";
        $this->pdo_con = new PDO($this->pdo_dsn, $this->pdo_user, $this->pdo_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }

    public function createTable($tableName, $tableKey, $tableNick)
    {
        $table_log = [];
        $check_table = $this->pdo_con->query("SHOW TABLES LIKE '$tableName'");
        if ($check_table->rowCount() > 0) {
            $table_log['message'] = "<i class='bi bi-info text-info'></i> Table $tableNick already exists.";
            $table_log['error'] = 0;
        } else {
            $create_table_sql = "CREATE TABLE `$tableName` (
                `$tableKey` INT(11) NOT NULL AUTO_INCREMENT,
                PRIMARY KEY (`$tableKey`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            try {
                $this->pdo_con->exec($create_table_sql);
                $table_log['message'] = "<i class='bi bi-check text-success'></i> Table $tableNick created successfully.";
                $table_log['error'] = 0;
            } catch (PDOException $e) {
                $table_log['message'] = "<i class='bi bi-exclamation text-danger'></i> Error creating table $tableNick: " . $e->getMessage();
                $table_log['error'] = 1;
            }
        }
        echo json_encode($table_log);
    }

    public function createField($tableName, $fieldName, $fieldType)
    {
        $field_log = [];
        $check_field = $this->pdo_con->query("SHOW COLUMNS FROM `$tableName` LIKE '$fieldName'");
        if ($check_field->rowCount() > 0) {
            $field_log['message'] = "<i class='bi bi-info text-info'></i> Field $fieldName already exists in table $tableName.";
            $field_log['error'] = 0;
        } else {
            $create_field_sql = "ALTER TABLE `$tableName` ADD COLUMN `$fieldName` $fieldType";
            try {
                $this->pdo_con->exec($create_field_sql);
                $field_log['message'] = "<i class='bi bi-check text-success'></i> Field $fieldName created successfully in table $tableName.";
                $field_log['error'] = 0;
            } catch (PDOException $e) {
                $field_log['message'] = "<i class='bi bi-exclamation text-danger'></i> Error creating field $fieldName in table $tableName: " . $e->getMessage();
                $field_log['error'] = 1;
            }
        }
        echo json_encode($field_log);
    }

    public function createAdminAccount($fullname, $username, $password, $email)
    {
        $userrole = 'admin';
        $roleid = 1;
        $userstatus = 'active';
        $user_img_url = '';
        $user_link = '';
        $user_desc = 'Administrator OJStat';
        $username = trim($username);
        $userpass = Hasher::hashIt($password);
        $user_fullname = trim($fullname);
        $user_email = trim($email);

        $admin_log = [];
        $check_user = $this->pdo_con->prepare("SELECT * FROM `stat_users` WHERE `user_email` = :useremail AND `userrole` = :userrole");
        $check_user->execute([':useremail' => $user_email, ':userrole' => $userrole]);
        if ($check_user->rowCount() > 0) {
            $admin_log['message'] = "<i class='bi bi-info text-info'></i> User role $userrole or email already exists.";
            $admin_log['error'] = 1;
        } else {
            $insert_user_sql = "INSERT INTO `stat_users` (username, userpass, userrole, user_fullname, user_email, userstatus, roleid, user_img_url, user_link, user_desc) VALUES (:username, :userpass, :userrole, :user_fullname, :user_email, :userstatus, :roleid, :user_img_url, :user_link, :user_desc)";
            try {
                $stmt = $this->pdo_con->prepare($insert_user_sql);
                $stmt->execute([
                    ':username' => $username,
                    ':userpass' => $userpass,
                    ':userrole' => $userrole,
                    ':user_fullname' => $user_fullname,
                    ':user_email' => $user_email,
                    ':userstatus' => $userstatus,
                    ':roleid' => $roleid,
                    ':user_img_url' => $user_img_url,
                    ':user_link' => $user_link,
                    ':user_desc' => $user_desc
                ]);
                $admin_log['message'] = "<i class='bi bi-check text-success'></i> Administrator account created successfully.";
                $admin_log['error'] = 0;
            } catch (PDOException $e) {
                $admin_log['message'] = "<i class='bi bi-exclamation text-danger'></i> Error creating administrator account: " . $e->getMessage();
                $admin_log['error'] = 1;
            }
        }
        echo json_encode($admin_log);
    }

    public function removeOldTablesAndFields($tableName, $field)
    {
        $removal_log = [];

        $check_field = $this->pdo_con->query("SHOW COLUMNS FROM `$tableName` LIKE '$field'");
        if ($check_field->rowCount() > 0) {
            $drop_field_sql = "ALTER TABLE `$tableName` DROP COLUMN `$field`";
            try {
                $this->pdo_con->exec($drop_field_sql);
                $removal_log['message'] = "<i class='bi bi-check text-success'></i> Field $field removed successfully from table $tableName.";
                $removal_log['error'] = 0;
            } catch (PDOException $e) {
                $removal_log['error'] = 1;
                $removal_log['message'] = "<i class='bi bi-exclamation text-danger'></i> Error removing field $field from table $tableName: " . $e->getMessage();
            }
        } else {
            $removal_log['message'] = "<i class='bi bi-info text-info'></i> Field $field does not exist in table $tableName.";
            $removal_log['error'] = 0;
        }
        echo json_encode($removal_log);
    }

    public function countDataToSync()
    {
        $response = [];
        $get_data_size = $this->pdo_con->query("SELECT pv_ipkey FROM stat_pageviews WHERE pv_ipkey IS NULL");
        if ($get_data_size) {
            $response['error'] = 0;
            $data_size = $get_data_size->rowCount();
            $response['data_size'] = $data_size;
        } else {
            $response['error'] = 1;
            $response['data_size'] = 0;
        }
        echo json_encode($response);
    }

    public function getDataToSync($dataNum)
    {
        $response = [];
        $get_data_to_sync = $this->pdo_con->query("SELECT * FROM stat_pageviews WHERE pv_ipkey IS NULL LIMIT $dataNum");

        $count_data = $get_data_to_sync->rowCount();
        if ($count_data === 0) {
            $response['error'] = 0;
            $response['data'] = [];
            $response['message'] = '<i class="bi bi-info text-info"></i> No data to sync.';
        } else {
            $data_to_sync = $get_data_to_sync->fetchAll(PDO::FETCH_ASSOC);
            if ($data_to_sync) {
                $response['error'] = 0;
                $response['data'] = $data_to_sync;
                $response['message'] = 'The number of data items to sync: ' . $count_data;
            } else {
                $response['error'] = 1;
                $response['data'] = [];
                $response['message'] = '<i class="bi bi-exclamation text-danger"></i> Error fetching data to sync.';
            }
        }
        echo json_encode($response);
    }

    public function syncDataItem($sync_data)
    {
        $ref_name_array = array(
            'Facebook' => 'Facebook',
            'Twitter' => 'Twitter',
            'Instagram' => 'Instagram',
            'Youtube' => 'Youtube',
            'Blogspot' => 'Blogger',
            'Pinterest' => 'Pinterest',
            'Google' => 'Google',
            'Yahoo' => 'Yahoo',
            'Bing' => 'Bing',
            'Yandex' => 'Yandex',
            'OJStat' => 'OJStat',
            'Reddit' => 'Reddit',
            'GitHub' => 'GitHub',
            'Sinta' => 'Sinta',
            'PKP' => 'PKP',
            'Publons' => 'Publons',
            'Copernicus' => 'Index Copernicus',
            'Elsevier' => 'Elsevier',
            'Eric' => 'Eric Digest',
            'Scholar' => 'Google Scholar',
            'Localhost' => 'Localhost'
        );

        $pv_id = $sync_data['pv_id'];
        $pv_ref_name = $this->syncRefName($sync_data['pv_ref_name'], $ref_name_array);
        $pv_ipkey = Hasher::hashIp($sync_data['pv_ip']);
        $pv_duration = $this->randDur();

        $update_sql = "UPDATE stat_pageviews SET pv_ref_name = :pv_ref_name, pv_ipkey = :pv_ipkey, pv_duration = :pv_duration WHERE pv_id = :pv_id";
        $stmt = $this->pdo_con->prepare($update_sql);
        $stmt->execute([
            ':pv_ref_name' => $pv_ref_name,
            ':pv_ipkey' => $pv_ipkey,
            ':pv_duration' => $pv_duration,
            ':pv_id' => $pv_id
        ]);
        if ($stmt) {
            $response['error'] = 0;
            $response['message'] = '<i class="bi bi-check text-success"></i> Data synchronized successfully.';
        } else {
            $response['error'] = 1;
            $response['message'] = '<i class="bi bi-exclamation text-danger"></i> Error synchronizing data.';
        }
        echo json_encode($response);
    }

    public function syncRefName($ref_name, $ref_array)
    {
        foreach (array_keys($ref_array) as $ref) {
            if (stripos($ref_name, $ref) !== false) {
                return $ref_array[$ref];
            }
        }
        return 'Generic';
    }

    public function randDur()
    {
        $num = rand(1111, 9999);
        return $num;
    }

    public function fixCountryCode()
    {
        $response = [];
        $response['count'] = 0;
        $get_countrycode = $this->pdo_con->query("SELECT pv_id, pv_countrycode FROM stat_pageviews WHERE pv_countrycode LIKE '%2%'");
        $count_data = $get_countrycode->rowCount();
        if ($count_data === 0) {
            $response['error'] = 0;
            $response['count'] = 0;
            $response['message'] = '<i class="bi bi-info text-info"></i> No country code to fix.';
        } else {
            $data_to_fix = $get_countrycode->fetchAll(PDO::FETCH_ASSOC);
            foreach ($data_to_fix as $data) {
                $pv_id = $data['pv_id'];
                $pv_countrycode = str_replace('2', '', $data['pv_countrycode']);
                $update_sql = "UPDATE stat_pageviews SET pv_countrycode = :pv_countrycode WHERE pv_id = :pv_id";
                $stmt = $this->pdo_con->prepare($update_sql);
                $stmt->execute([
                    ':pv_countrycode' => $pv_countrycode,
                    ':pv_id' => $pv_id
                ]);
                if($stmt){
                    $response['count']++;
                }
            }
            $response['error'] = 0;
            $response['message'] = '<i class="bi bi-check text-success"></i> Country code fixed for ' . $response['count'] . ' records.';
        }
        echo json_encode($response);
    }

    public function reindexTables($table_name, $table_key, $table_nick)
    {
        $response = [];
        $reindex_start_drop = $this->pdo_con->query("ALTER TABLE $table_name DROP $table_key");
        $reindex_start_add = $this->pdo_con->query("ALTER TABLE $table_name ADD $table_key INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST");
        $reindex_start_reset = $this->pdo_con->query("ALTER TABLE $table_name AUTO_INCREMENT = 1");
        if ($reindex_start_drop && $reindex_start_add && $reindex_start_reset) {
            $response['error'] = 0;
            $response['message'] = "<i class='bi bi-check text-success'></i> Table $table_nick reindexed successfully.";
        } else {
            $response['error'] = 1;
            $response['message'] = "<i class='bi bi-exclamation text-danger'></i> Error reindexing table $table_nick.";
        }
        echo json_encode($response);
    }
}
