<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\Skill;
use App\Models\Degree;
use App\Models\ResumeEligibility;

class EligibilityController extends Controller
{
    public function check($resumeId)
    {
        // 1️⃣ Fetch resume
        $resume = Resume::findOrFail($resumeId);

        // 2️⃣ Normalize resume text (KEEP SPACES for word matching)
        $text = strtolower($resume->text);
        $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text);

        $totalPoints   = 0;
        $matchedSkills = [];
        $matchedDegrees = [];

        // 3️⃣ Match Skills Dynamically
        foreach (Skill::all() as $skill) {
            $skillName = strtolower($skill->name);

            if (preg_match('/\b' . preg_quote($skillName, '/') . '\b/', $text)) {
                $totalPoints += $skill->points;
                $matchedSkills[] = $skill->name;
            }
        }

        // 4️⃣ Match Degrees Dynamically
        foreach (Degree::all() as $degree) {
            $degreeName = strtolower($degree->name);

            if (preg_match('/\b' . preg_quote($degreeName, '/') . '\b/', $text)) {
                $totalPoints += $degree->points;
                $matchedDegrees[] = $degree->name;
            }
        }

        // 5️⃣ Remove duplicates (safety)
        $matchedSkills  = array_unique($matchedSkills);
        $matchedDegrees = array_unique($matchedDegrees);

        // 6️⃣ Eligibility rule
        $PASS_MARK = 10;
        $eligible  = $totalPoints >= $PASS_MARK;

        // 7️⃣ Save eligibility result (update or create)
        ResumeEligibility::updateOrCreate(
            ['resume_id' => $resumeId],
            [
                'total_points'    => $totalPoints,
                'pass_mark'       => $PASS_MARK,
                'eligible'        => $eligible,
                'matched_skills'  => $matchedSkills,
                'matched_degrees' => $matchedDegrees,
            ]
        );

        // 8️⃣ Return result view
        return view('result', [
            'eligible'        => $eligible,
            'totalPoints'     => $totalPoints,
            'passMark'        => $PASS_MARK,
            'matchedSkills'   => $matchedSkills,
            'matchedDegrees'  => $matchedDegrees,
        ]);
    }
}
