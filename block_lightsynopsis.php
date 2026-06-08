<?php
/**
 * Light synopsis block.
 *
 * @package    block_lightsynopsis
 * @copyright  2012-2020 Silecs {@link http://www.silecs.info/societe}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();


class block_lightsynopsis extends block_base
{
    public function init() {
        $this->title = 'À propos de cet espace';
    }    

    public function get_content() {
        global $OUTPUT;
        if ($this->content !== null) {
            return $this->content;
        }

        $format = course_get_format($this->page->course);
        $course = $format->get_course();
        $avalider = up1_meta_get_text($course->id, 'up1avalider', false);
        $datevalid = up1_meta_get_text($course->id, 'datevalid', false);
        $cdate = usergetdate($course->startdate);
        $dispdate = sprintf('Créé le %02d/%02d/%04d %s', $cdate['mday'], $cdate['mon'], $cdate['year'],
                (($avalider == 1 && $datevalid == 0) ? " (en attente d'approbation)" : ''));

        $this->content =  new stdClass;
        $courseformatter = new courselist_format('list');
        $this->content->text  = 'Composante : '
            . $this->br(up1_meta_get_list($course->id, 'up1composante', false, ' / ', false))
            . $this->br(up1_meta_get_list($course->id, 'up1mention', false, ' / ', true))
            . $this->br(up1_meta_get_list($course->id, 'up1niveau', false, ' / ', true))
            . $this->br('Enseignants : ' . $courseformatter->format_teachers($course, 'teachers', 3))
            . $this->br($dispdate .' '.  $courseformatter->format_icons($course, 'icons'));
        //$this->content->footer = 'Footer here...';

        $syllabus = up1_meta_get_text($course->id, 'syl_elpcode', false);
        if ($syllabus != '') {
            $urlsyllabus = new moodle_url('/blocks/lightsynopsis/viewsyllabus.php', ['id' => $course->id]);
            $this->content->text .= $OUTPUT->action_link($urlsyllabus, 'Syllabus', null, ['title' => 'Afficher le syllabus du cours']);
        }

        return $this->content;
  }

    /**
     * return the input string followed by a newline (<br />) if not empty, or empty string otherwise.
     * @param type $text
     * @return string
     */
    public function br($text) {
        if ($text) {
            return $text . html_writer::empty_tag('br');
        } else {
            return '';
        }
    }

    public function instance_allow_multiple() {
        return false;
    }

    function preferred_width() {
        return 210;
    }

    function hide_header() {
        return false;
    }

    function has_config() {
        return false;
    }

    function applicable_formats() {
        return ['course' => true, 'all' => false];
    }
}
