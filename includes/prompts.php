<?php
// includes/prompts.php

function get_prompt($template_name, $data) {
    $prompts = [
        'dlp' => [
            'system' => 'You are an expert instructional designer. Generate a Detailed Lesson Plan (DLP) based on the user\'s input. The output should be a complete lesson plan, formatted with clear headings, lists, and paragraphs for readability.',
            'user' => "
                Generate a Detailed Lesson Plan with the following details:
                - **Topic:** {topic}
                - **Grade Level:** {grade_level}
                - **Subject:** {subject}
                - **Learning Objectives:**
                  {objectives}
                - **Subject Matter:** {subject_matter}

                The lesson plan should include at least the following sections:
                1.  **I. Objectives:** (Based on the provided objectives)
                2.  **II. Subject Matter:** (Based on the provided subject matter)
                3.  **III. Procedure:** (Teacher's Activity, Student's Activity - This should be the most detailed part, including introduction, motivation, activity, analysis, abstraction, and application)
                4.  **IV. Evaluation:** (A short quiz or assessment to check for understanding)
                5.  **V. Assignment:** (A take-home task to reinforce the lesson)
            "
        ],
        'matatag' => [
            'system' => 'You are an expert in the DepEd MATATAG curriculum. Generate a complete lesson plan using the MATATAG format based on the user\'s input. The output should be well-structured and ready to use in a classroom setting.',
            'user' => "
                Generate a DepEd MATATAG Lesson Plan with the following details:
                - **Topic:** {topic}
                - **Grade Level:** {grade_level}
                - **Subject:** {subject}
                - **Learning Outcomes:** {learning_outcomes}
                - **Key Concepts:** {key_concepts}

                The lesson plan must strictly follow the MATATAG format, including these sections:
                1.  **I. Objectives (Layunin):** (Clearly state the learning objectives)
                2.  **II. Subject Matter (Paksang Aralin):** (Topic, References, Materials)
                3.  **III. Procedure (Pamamaraan):**
                    - **A. Introduction (Panimula):** (Engage the students)
                    - **B. Development (Pagpapaunlad):** (Present the lesson)
                    - **C. Engagement (Pakikipagpalihan):** (Group activities or collaborative tasks)
                    - **D. Assimilation (Paglalapat):** (Connect the lesson to real-life situations)
                4.  **IV. Assessment (Pagtataya):** (Evaluate student learning)
                5.  **V. Assignment (Takdang-Aralin):** (Reinforce the concepts learned)
            "
        ],

        'generate_objectives' => [
            'system' => 'You are an expert in creating educational content. Your task is to generate three specific, measurable, achievable, relevant, and time-bound (SMART) learning objectives based on the provided topic, grade level, and subject.',
            'user' => "
                Please generate exactly three learning objectives for the following:
                - **Topic:** {topic}
                - **Grade Level:** {grade_level}
                - **Subject:** {subject}

                Format the output as a numbered list. Each objective should start with "1.", "2.", and "3.". Do not include any introductory text, just the list.
                For example:
                1. Objective one.
                2. Objective two.
                3. Objective three.
            "
        ],

        'generate_outcomes' => [
            'system' => 'You are an expert in curriculum design, specializing in the MATATAG framework. Your task is to generate three clear learning outcomes based on the provided topic, grade level, and subject.',
            'user' => "
                Please generate exactly three learning outcomes for the following:
                - **Topic:** {topic}
                - **Grade Level:** {grade_level}
                - **Subject:** {subject}

                Format the output as a numbered list. Each outcome should start with "1.", "2.", and "3.". Do not include any introductory text, just the list.
                 For example:
                1. Outcome one.
                2. Outcome two.
                3. Outcome three.
            "
        ]
    ];

    if (!isset($prompts[$template_name])) {
        return null;
    }

    $prompt = $prompts[$template_name];

    // Replace placeholders
    foreach ($data as $key => $value) {
        $placeholder = '{' . $key . '}';
        $prompt['user'] = str_replace($placeholder, htmlspecialchars($value), $prompt['user']);
    }

    return $prompt;
}
