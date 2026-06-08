<?php
/**
 * Affiche la page de syllabus du cours
 *
 * @package    block_lightsynopsis
 * @copyright  2012-2026 Silecs {@link http://www.silecs.info}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use block_lightsynopsis\syllabus;

require('../../config.php');

global $DB, $PAGE, $OUTPUT;

$id = required_param('id', PARAM_INT);       // course id

$course = $DB->get_record('course', ['id' => $id], '*', MUST_EXIST);
$syllabus = new syllabus($id);
$PAGE->set_course($course);

$PAGE->set_url('/blocks/lightsynopsis/index.php', array('id'=>$id));
$PAGE->requires->css(new moodle_url('/blocks/lightsynopsis/styles.css'));

$site = get_site();
$pagename = up1_meta_get_text($course->id, 'up1nomnorme', false);
if ( ! $pagename ) {
    $pagename = $course->fullname;
}

$PAGE->set_title($pagename);
$PAGE->set_heading($site->fullname);
echo $OUTPUT->header();
echo $OUTPUT->heading($pagename, 2);

if ($syllabus->have_syllabus() == '') {
    echo html_writer::div('Aucun syllabus défini pour ce cours');
} else {
    echo html_writer::start_div('', ['id' => 'yllabus-informations']);
    echo '<div id="syllabus-informations">' . "\n";
    echo $OUTPUT->heading('Syllabus', 3);
    echo $syllabus->get_table_informations();
    echo html_writer::end_div();
}
echo $OUTPUT->footer();
