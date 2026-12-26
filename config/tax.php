<?php

return [
    'threshold' => (int) env('TAX_THRESHOLD', 150000),
    'shared_40_1_2_cap' => 100000,
    'max_checklist_items' => 7,
    'case_time_limit_sec' => 40,
    'nit_policy_text' => 'ตามนโยบาย Negative Income Tax ปี 2570 ประชาชนทุกคนต้องยื่นแบบแสดงรายได้',
    'reference_text' => '*อ้างอิงเนื้อหาจากข้อมูลของกรมสรรพากร (www.rd.go.th) จัดทำขึ้นเพื่อประโยชน์ในการศึกษาเท่านั้น*',
    'departments' => [
        'special' => ['min_credibility' => 100, 'label' => 'แผนกสืบสวนคดีพิเศษ', 'approved' => true],
        'field' => ['min_credibility' => 80, 'label' => 'แผนกปฏิบัติการภาคสนาม', 'approved' => true],
        'evidence' => ['min_credibility' => 60, 'label' => 'แผนกรวบรวมหลักฐาน', 'approved' => true],
        'intern' => ['min_credibility' => 0, 'label' => 'แผนกนักสืบภาษีฝึกงาน', 'approved' => false],
    ],
];
