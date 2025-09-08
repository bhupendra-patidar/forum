<?php

define('AJAX_SCRIPT', true);
require_once(__DIR__ . '/../../config.php');
require_login();

$action = required_param('action', PARAM_ALPHA);
$cmid = required_param('cmid', PARAM_INT);
$userid = required_param('userid', PARAM_INT);

global $DB;

$coursemoduledata = $DB->get_record('course_modules', ['id' => $cmid], 'instance');
$data = $DB->get_record('forum_graderesponse', ['forumid' => $coursemoduledata->instance, 'userid' => $userid]);

if (!empty($data) && $data->status && $data->isdeleted == 0) {
    $grade = 0;
    $feedbackdesc = '';
    $errormessage = ($data->errormessage == '') ? NULL : $data->errormessage;
    switch ($action) {
        case 'getgrades':
            $response = ['status' => 1, 'grade' => $grade, 'feedback' => $data->feedbackdesc, 'rubricbreakdown' => $data->rubricbreakdown, 'errormessage' => $errormessage];
            break;
        default:
            $response = ['status' => 0, 'errormessage' => 'Invalid action'];
            break;
    }

} else {
    $response = ['status' => 0, 'errormessage' => 'Record not available'];
}

echo json_encode($response);
die;
