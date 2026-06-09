<?php
/**
 * @package    block_lightsynopsis
 * @copyright  2012-2026 Silecs {@link http://www.silecs.info}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_lightsynopsis;

defined('MOODLE_INTERNAL') || die;

require_once($CFG->dirroot . '/local/up1_metadata/lib.php');

class syllabus
{
    private $course;
    private $rofinfos = ['syl_elpcode' => 'Code Apogée', 'syl_elpintitule' => 'Intitulé matière', 'up1langue' => 'langue d\'enseignement',
        'syl_ects' => 'Nombre d\'ECTS', 'syl_volumecm' => 'Volume horaire CM (en heures)', 'syl_volumetd' => 
        'Volume horaire TD (en heures)', 'syl_obligatoire' => 'Obligatoire', 'syl_reference' => 'Syllabus de référence pour cette matière'
    ];
    private $champSyllabusEditor = ['syl_objectifs' => 'Objectifs pédagogique', 'syl_plan' => 'Plan du cours',
        'syl_prerequis' => 'Prérequis', 'syl_evaluation' => 'Modalités d\'évaluation',
        'syl_bibliographie' => 'Bibliographie', 'syl_contacts' => 'Contact(s) responsable(s) epi'
    ];

    /**
     * 
     * @param int $courseid
     * @global \moodle_database $DB
     */
    public function __construct($courseid)
    {
        global $DB;
        $this->course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
    }
    /**
     * Renvoie le code Apogée si le cours a un syllabus ou chaîne vide sinon
     * @return string
     */
    public function have_syllabus()
    {
        return up1_meta_get_text($this->course->id, 'syl_elpcode', false);
    }

    public function get_table_informations()
    {
        $table = new \html_table();
        $table->align = ['left', 'left'];
        $table->size = ['20%'];
        $data = [];
        foreach ($this->rofinfos as $nom => $label) {
            $ligne = $this->row_info($nom, $label);
            if ($ligne) {
                $data[] = $ligne;
            }
        }
        foreach ($this->champSyllabusEditor as $nom => $label) {
            $ligne = $this->row_info($nom, $label);
            if ($ligne) {
                $data[] = $ligne;
            }
        }
        $resp = $this->row_info_responsables();
        if ($resp) {
            $data[] = $resp;
        }
        $table->data  = $data;
        return \html_writer::table($table);
    }

    private function row_info($nom, $label)
    {
        $valeur = up1_meta_get_text($this->course->id, $nom, false);
        if ($valeur == '') {
            return null;
        }
        if (in_array($nom, ['syl_obligatoire', 'syl_reference'])) {
            $valeur = '';
        }
        if ($nom == 'syl_contacts') {
            $valeur =  \html_writer::tag('pre', htmlspecialchars($valeur));
        }
        return [$label, $valeur];
    }

    private function row_info_responsables()
    {
        global $DB;
        $valeur = up1_meta_get_text($this->course->id, 'syl_responsables', false);
        if ($valeur == '') {
            return null;
        }
        $resps = explode(';', $valeur);
        if (count($resps)) {
            $responsables = '';
            foreach ($resps as $id) {
                $user = $DB->get_record('user', ['id' => $id], '*');
                if ($user) {
                    $responsables .= fullname($user) . ' : ' . $user->email . '<br/>';
                }
            }
        }
        return ['Responsable(s) du ou des diplômes concernés', $responsables];
    }
}
