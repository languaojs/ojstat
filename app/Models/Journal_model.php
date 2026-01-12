<?php

namespace App\Models;

if (basename($_SERVER['PHP_SELF']) == 'Journal_model.php') {
    exit("Direct access to this file is not allowed.");
}

use System\Database;
use App\Libraries\AcademicIndexValidator as Validator;

class Journal_model
{

    private $con;
    public function __construct()
    {
        $this->con = new Database();
    }

    public function countJournals()
    {
        $get_journals = $this->con->query("SELECT * FROM stat_webs");
        return $get_journals->numRows();
    }

    public function getJournalIds()
    {
        $get_journal_ids = $this->con->query("SELECT web_siteid FROM stat_webs");
        $journal_ids = $get_journal_ids->fetchAll();
        return $journal_ids;
    }

    public function checkSiteId($id)
    {
        $check = $this->con->query("SELECT * FROM stat_webs WHERE web_siteid = ? LIMIT 1", $id);
        $result = $check->numRows();
        return $result;
    }

    public function addJournal($web)
    {
        $web_siteid = $web['web_siteid'];
        $roleid = $web['roleid'];
        $web_name = $web['web_name'];
        $web_url = $web['web_url'];
        $web_img = $web['web_img'];
        $web_desc = $web['web_desc'];
        $web_pissn = $web['web_pissn'];
        $web_eissn = $web['web_eissn'];
        $web_ici = $web['web_ici'];
        $web_scimago = $web['web_scimago'];
        $web_gscholarid = $web['web_gscholarid'];

        $add_journal = $this->con->query("INSERT INTO stat_webs (web_siteid, roleid, web_name, web_url, web_img, web_desc, web_pissn, web_eissn, web_ici, web_scimago, web_gscholarid) VALUES (?,?,?,?,?,?,?,?,?,?,?)", $web_siteid, $roleid, $web_name, $web_url, $web_img, $web_desc, $web_pissn, $web_eissn, $web_ici, $web_scimago, $web_gscholarid);

        if ($add_journal) {
            $add_config = $this->addJournalConfig($web_siteid, $roleid);
            go_to('/admin/add_journal', 'success', 'Add Journal', "Journal is added successfully! {$add_config}");
        } else {
            go_to('/admin/add_journal', 'danger', 'Add Journal', 'An error has occured!');
        }
    }

    public function addJournalConfig($siteid, $roleid){
        $config_gs_type = 'user';
        $config_gs = 'hide';
        $config_ici = 'hide';
        $config_scimago = 'hide';
        $config_vistat = 'hide';
        $config_uniquevis = 'hide';
        $config_country = 'hide';
        $config_pageview = 'hide';
        $config_domain = 'hide';
        $config_system = 'hide';
        $config_api_key = 'xxx';

        $check_web_config = $this->con->query("SELECT siteid FROM stat_config WHERE siteid = ? LIMIT 1", $siteid);
        $web_config = $check_web_config->numRows();
        if($web_config == 0) {
            $add_config = $this->con->query("INSERT INTO stat_config (siteid, config_gs, config_gs_type, config_ici, config_scimago, config_vistat, config_uniquevis, config_country, config_pageview, config_domain, config_system, roleid, config_api_key) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)", $siteid, $config_gs, $config_gs_type, $config_ici, $config_scimago, $config_vistat, $config_uniquevis, $config_country, $config_pageview, $config_domain, $config_system, $roleid, $config_api_key);
            if($add_config){
                return "Journal config added";
            } else {
                return "Cannot add journal config";
            }
        } else {
            return "Journal config exists";
        }
    }

    public function listJournals()
    {
        $journals = array();
        $get_all_journals = $this->con->query("SELECT * FROM stat_webs");
        $all_journals = $get_all_journals->fetchAll();
        foreach ($all_journals as $web) {
            $roleid = $web['roleid'];
            $get_manager = $this->con->query("SELECT * FROM stat_users WHERE roleid = ? LIMIT 1", $roleid);
            $manager_data = $get_manager->fetchArray();
            $manager = $manager_data['user_fullname'];

            $journals[] = array(
                'web_name' => $web['web_name'],
                'web_pissn' => $web['web_pissn'],
                'web_eissn' => $web['web_eissn'],
                'web_id' => $web['web_id'],
                'roleid' => $web['roleid'],
                'web_siteid' => $web['web_siteid'],
                'web_manager' => $manager
            );
        }
        return $journals;
    }

    public function getJournal($web_id)
    {
        $get_journal = $this->con->query("SELECT * FROM stat_webs WHERE web_id = ? LIMIT 1", $web_id);
        $count = $get_journal->numRows();
        if ($count == 0) {
            go_to('/admin/list_journals', 'error', 'List Journals', 'Journal not found!');
        } else {
            $journal_data = $get_journal->fetchArray();
            $roleid = $journal_data['roleid'];
            $get_user = $this->con->query("SELECT user_fullname, userid, userstatus FROM stat_users WHERE roleid = ? LIMIT 1", $roleid);
            $user_data = $get_user->fetchArray();
            $journal = array_merge($journal_data, $user_data);
            return $journal;
        }
    }

    public function userGetJournal($web_id, $roleid)
    {
        $get_journal = $this->con->query("SELECT * FROM stat_webs WHERE web_id = ? LIMIT 1", $web_id);
        $count = $get_journal->numRows();
        if ($count == 0) {
            go_to('/user/journals', 'error', 'List Journals', 'Journal not found!');
        } else {
            $journal_data = $get_journal->fetchArray();
            if($roleid !== $journal_data['roleid']){
                go_to('/user/journals', 'error', 'Unauthorized', 'This is not your journal!');
            }else{
                return $journal_data;
            }
        }
    }

    public function userGetJournalConfig($siteid){
        $get_config = $this->con->query("SELECT * FROM stat_config WHERE siteid = ? LIMIT 1", $siteid);
        $num = $get_config->numRows();
        if($num == 1) {
            return $get_config->fetchArray();
        }else{
            return false;
        }
    }

    public function userUpdateJournalConfig($jcon){
        $return_url = '/user/view_journal/' . $jcon['web_id'];
        $update = $this->con->query("UPDATE stat_config SET config_gs = ?, config_ici = ?, config_scimago = ?, config_vistat = ?, config_uniquevis = ?, config_country = ?, config_pageview = ?, config_domain = ?, config_system = ?, config_gs_type = ? WHERE configid = ?", $jcon['config_gs'], $jcon['config_ici'], $jcon['config_scimago'], $jcon['config_vistat'], $jcon['config_uniquevis'], $jcon['config_country'], $jcon['config_pageview'], $jcon['config_domain'], $jcon['config_system'], $jcon['config_gs_type'], $jcon['configid']);

        if($update){
            go_to($return_url, 'success', '', 'Journal report configuration saved');
        }else{
            go_to($return_url, 'error', '', 'Journal report configuration not saved');
        }
    }

    public function userGetJournalBySiteId($web_id, $roleid){
        $get_journal = $this->con->query("SELECT * FROM stat_webs WHERE web_siteid = ? LIMIT 1", $web_id);
        $count = $get_journal->numRows();
        if ($count == 0) {
            go_to('/user/journals', 'error', 'List Journals', 'Journal not found!');
        } else {
            $journal_data = $get_journal->fetchArray();
            if($roleid !== $journal_data['roleid']){
                go_to('/user/journals', 'error', 'Unauthorized', 'This is not your journal!');
            }else{
                return $journal_data;
            }
        }
    }

    public function userUpdateJournalInfo($jd){
        $return_url = '/user/view_journal/' . $jd['web_id'];
        $update = $this->con->query("UPDATE stat_webs SET web_name = ?, web_pissn = ?, web_eissn = ?, web_desc = ?, web_url = ? WHERE web_id = ?", $jd['web_name'], $jd['web_pissn'], $jd['web_eissn'], $jd['web_desc'], $jd['web_url'], $jd['web_id']);
        if($update){
            go_to($return_url, 'success', '', 'Journal info updated');
        } else {
            go_to($return_url, 'error', '', 'Failed update journal info!');
        }
    }

    public function userUpdateJournalIndexIds($jd){
        $return_url = '/user/view_journal/' . $jd['web_id'];
        $update = $this->con->query("UPDATE stat_webs SET web_gscholarid = ?, web_ici = ?, web_scimago = ? WHERE web_id = ?", $jd['web_gscholarid'], $jd['web_ici'], $jd['web_scimago'], $jd['web_id']);
        if($update){
            go_to($return_url, 'success', '', 'Journal index IDs updated');
        } else {
            go_to($return_url, 'error', '', 'Failed update journal index IDs!');
        }
    }

    public function userUpdateJournalCover($web_id, $web_img){
        $return_url = '/user/view_journal/' . $web_id;
        $get_old_img = $this->con->query("SELECT web_img FROM stat_webs WHERE web_id = ? LIMIT 1", $web_id);
        $old_img_data = $get_old_img->fetchArray();
        $old_web_img = $old_img_data['web_img'];
        if(is_internal_url($old_web_img) == true){
            $file_path = '../public/media/' . $old_web_img;
            if(file_exists($file_path)){
                unlink($file_path);
            }
        }
        $update = $this->con->query("UPDATE stat_webs SET web_img = ? WHERE web_id = ?", $web_img, $web_id);
        if($update){
            go_to($return_url, 'success', '', 'Journal cover updated');
        } else {
            go_to($return_url, 'error', '', 'Failed update journal cover!');
        }
    }

    public function saveJournal($journal)
    {
        $save_journal = $this->con->query("UPDATE stat_webs SET web_name = ?, web_url = ?, web_img = ?, web_desc = ?, web_pissn = ?, web_eissn = ?, web_ici = ?, web_scimago = ?, web_gscholarid = ?, roleid = ? WHERE web_id = ?", $journal['web_name'], $journal['web_url'], $journal['web_img'], $journal['web_desc'], $journal['web_pissn'], $journal['web_eissn'], $journal['web_ici'], $journal['web_scimago'], $journal['web_gscholarid'], $journal['roleid'], $journal['web_id']);

        if ($save_journal) {
            go_to('/admin/list_journals', 'success', 'List Journals', 'Journal is updated successfully!');
        } else {
            go_to('/admin/list_journals', 'danger', 'List Journals', 'An error has occured!');
        }
    }

    public function deleteJournal($web_id)
    {
        $get_web_siteid = $this->con->query("SELECT * FROM stat_webs WHERE web_id = ? LIMIT 1", $web_id);
        $web_siteid_data = $get_web_siteid->fetchArray();
        $web_siteid = $web_siteid_data['web_siteid'];
        $cover_img = $web_siteid_data['web_img'];
        $cover_img_path = '../public/media/' . $cover_img;
        if(file_exists($cover_img_path)){
            unlink($cover_img_path);
        }

        $remove_pageviews = $this->con->query("DELETE FROM stat_pageviews WHERE pv_siteid = ?", $web_siteid);
        $remove_config = $this->con->query("DELETE FROM stat_config WHERE siteid = ?", $web_siteid);
        $remove_journal = $this->con->query("DELETE FROM stat_webs WHERE web_id = ?", $web_id);


        if ($remove_pageviews && $remove_journal && $remove_config) {
            echo "success";
        } else {
            echo "error";
        }
    }

    public function getUserJournals($roleid)
    {
        $get_user_journals = $this->con->query("SELECT * FROM stat_webs WHERE roleid = ?", $roleid);
        $count = $get_user_journals->numRows();
        $journals = $get_user_journals->fetchAll();
        $siteids = array();
        foreach ($journals as $journal) {
            $siteids[] = $journal['web_siteid'];
        }
        return [
            'count' => $count,
            'siteids' => $siteids,
            'journals' => $journals
        ];
    }

    public function verifyIds($siteId, $gs, $ici)
    {
        $results = [];
        $validator = new Validator;
        $gs = $validator->normalize($gs);
        $ici = $validator->normalize($ici);

        if ($validator->isValidGoogleScholarId($gs)) {
            $result['gs'] = true;
        } else {
            $result['gs'] = false;
        }

        if ($validator->isValidIndexCopernicusId($ici)) {
            $result['ici'] = true;
        } else {
            $result['ici'] = false;
        }

        return $result;
    }
}
