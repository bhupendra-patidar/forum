<?php
namespace local_forum\external;

defined('MOODLE_INTERNAL') || die();

require_once("$CFG->libdir/externallib.php");

use external_api;
use external_function_parameters;
use external_value;
use external_single_structure;
use external_multiple_structure;
use context_course;
use context_module;
use moodle_exception;

class externallib extends external_api {

    // Define expected parameters for validation
    public static function airesponse_parameters_validater() {
        return new external_function_parameters([
            'userid' => new external_value(PARAM_INT, 'User ID'),
            'courseid' => new external_value(PARAM_INT, 'Course ID'),
            'forumid' => new external_value(PARAM_INT, 'Quiz ID'),
            'attemptid' => new external_value(PARAM_INT, 'Attempt ID'),
            'status' => new external_value(PARAM_INT, 'Status (0 = not graded, 1 = graded)'),
            'grade' => new external_value(PARAM_INT, 'Grade', VALUE_OPTIONAL),
            'feedbackdesc' => new external_value(PARAM_RAW, 'Feedback description', VALUE_OPTIONAL),
            'errormessage' => new external_value(PARAM_RAW, 'Error Message', VALUE_OPTIONAL),
            'rubricbreakdown' => new external_multiple_structure(
                new external_single_structure([
                    'criterionid' => new external_value(PARAM_INT, 'Criterion ID'),
                    'selectedlevelid' => new external_value(PARAM_INT, 'Selected Level ID'),
                    'marksawarded' => new external_value(PARAM_FLOAT, 'Marks Awarded'),
                    'feedback' => new external_value(PARAM_TEXT, 'Criterion Feedback')
                ]),
                'Rubric Breakdown'
            ),
            'errormessage' => new external_value(PARAM_RAW, 'Error Message', VALUE_OPTIONAL),
        ]);
    }

    public static function airesponse_parameters() {
        return new external_function_parameters([]);
    }

    public static function airesponse() {
        global $DB, $CFG;

        // Get raw POST data
        $rawdata = file_get_contents('php://input');
        if (!$rawdata) {
            throw new \moodle_exception('No input data received');
        }

        // Decode JSON
        $data = json_decode($rawdata, true);
        if ($data === null) {
            throw new \moodle_exception('Invalid JSON data');
        }

        $fieldparams = self::airesponse_parameters_validater();
        try {

            $params = self::validate_parameters($fieldparams, $data);
            try {

                $transaction = $DB->start_delegated_transaction();
                
                // Insert or update graderesponse in DB if teacher approval is 1
                $record = new \stdClass();
                $record->userid = $params['userid'];
                $record->courseid = $params['courseid'];
                $record->forumid = $params['forumid'];
                $record->attemptid = $params['attemptid'];
                $record->status = $params['status'];
                $record->grade = $params['grade'];
                $record->feedbackdesc = $params['feedbackdesc'];
                $record->rubricbreakdown = isset($params['rubricbreakdown']) ? json_encode($params['rubricbreakdown']) : '';
                $record->errormessage = ($params['status']) ? NULL : $params['errormessage'];
                $record->timemodified = time();
                // $record->question = json_encode($params['questions']);

                $existing = $DB->get_record('forum_graderesponse', ['forumid' => $params['forumid'], 'userid' => $params['userid']]);
                if ($existing) {
                    $record->id = $existing->id;
                    $DB->update_record('forum_response', $record);
                    $message = 'Response has been successfully store.';
                    $status = true;
                } else {
                    $record->id = 0;
                    $message = 'Recored not exist in the LMS.';
                    $status = false;
                }

                $transaction->allow_commit();
                return ['status' => $status, 'message' => $message, 'graderesponseid' => $record->id];

            } catch (\Exception $e) {
                // Handle DB errors
                $transaction->rollback($e->getMessage());
                throw new \moodle_exception('Error saving grade: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
           throw new \moodle_exception('Validation failed: ' . $e->getMessage());
        }
    }

    public static function airesponse_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_BOOL, 'True if grading succeeded'),
            'message' => new external_value(PARAM_TEXT, 'Result or warning message'),
            'graderesponseid' => new external_value(PARAM_INT, 'Record ID'),
        ]);
    }

}
