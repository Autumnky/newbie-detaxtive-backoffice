<?php

namespace Database\Seeders;

use App\Models\CaseIncomeSource;
use App\Models\ChecklistGroup;
use App\Models\ChecklistItem;
use App\Models\Evidence;
use App\Models\GameSetting;
use App\Models\TaxCase;
use App\Services\TaxCalculationService;
use Illuminate\Database\Seeder;

class NewbieDetaxtiveSeeder extends Seeder
{
    public function run(TaxCalculationService $tax): void
    {
        // 1. Global Cheat Sheet Settings (singleton id = 1)
        GameSetting::updateOrCreate(
            ['id' => 1],
            [
                'cheat_sheet_image_url' => 'https://placehold.co/800x600/png?text=Cheat+Sheet+Placeholder',
            ],
        );

        // 2. Checklist Groups: 3 สายอาชีพ (สูงสุด 7 ข้อ/กลุ่ม)
        $checklistGroups = [
            [
                'name' => 'สายฟรีแลนซ์และพาร์ทไทม์',
                'title' => 'เช็คลิสต์การยื่นแบบภาษีสำหรับสายฟรีแลนซ์และพาร์ทไทม์',
                'items' => [
                    [1, 'ตามนโยบาย Negative Income Tax (ปี 2570) ทุกคนต้องยื่นแบบภาษี', 1],
                    [1, 'ถ้าเงินได้สุทธิเกิน 150,000 บาท/ปี จึงต้องเสียภาษี', 2],
                    [1, 'รู้ประเภทเงินได้ -> รายได้จากงานฟรีแลนซ์คือ เงินได้ประเภทที่ 2 (40(2))', 3],
                    [2, 'เก็บใบ 50 ทวิ ทุกใบที่โดนหัก ณ ที่จ่าย 3% ใช้เป็นเครดิตภาษีขอเงินคืน', 1],
                    [2, 'หักค่าใช้จ่ายเหมา 50% ได้สูงสุดไม่เกิน 100,000 บาท', 2],
                    [3, 'ยื่นภาษีประจำปีด้วยแบบ ภ.ง.ด.90 ช่วง ม.ค. - มี.ค. ของทุกปี', 1],
                    [3, 'ยื่นผ่านช่องทางออนไลน์ของกรมสรรพากร ได้ถึง 8 เม.ย.', 2],
                ],
            ],
            [
                'name' => 'สายมนุษย์เงินเดือน',
                'title' => 'เช็คลิสต์การยื่นแบบภาษีสำหรับสายมนุษย์เงินเดือน',
                'items' => [
                    [1, 'ตามนโยบาย Negative Income Tax (ปี 2570) ทุกคนต้องยื่นแบบภาษี', 1],
                    [1, 'ถ้าเงินได้สุทธิเกิน 150,000 บาท/ปี จึงต้องเสียภาษี', 2],
                    [1, 'รู้ประเภทเงินได้ -> เงินเดือนและโบนัสคือ เงินได้ประเภทที่ 1 (40(1))', 3],
                    [2, 'ขอใบ 50 ทวิ จากนายจ้าง เพื่อดูรายได้ทั้งปีและภาษีที่ถูกหักไว้แล้ว', 1],
                    [2, 'หักค่าใช้จ่ายเหมา 50% ได้สูงสุดไม่เกิน 100,000 บาท (ถ้ามีงานฟรีแลนซ์ด้วย ใช้เพดานนี้ร่วมกัน)', 2],
                    [3, 'ยื่นแบบ ภ.ง.ด.91 ช่วง ม.ค. - มี.ค. ของทุกปี (ถ้ามีรายได้ประเภทอื่นด้วย ใช้ ภ.ง.ด.90)', 1],
                    [3, 'ยื่นผ่านช่องทางออนไลน์ของกรมสรรพากร ได้ถึง 8 เม.ย.', 2],
                ],
            ],
            [
                'name' => 'สายวัยเรียนและทุนการศึกษา',
                'title' => 'เช็คลิสต์การยื่นแบบภาษีสำหรับสายวัยเรียนและทุนการศึกษา',
                'items' => [
                    [1, 'ตามนโยบาย Negative Income Tax (ปี 2570) ทุกคนต้องยื่นแบบภาษี', 1],
                    [1, 'ถ้าเงินได้สุทธิเกิน 150,000 บาท/ปี จึงต้องเสียภาษี', 2],
                    [1, 'รู้ประเภทเงินได้ -> ค่าจ้างพนักงานพาร์ทไทม์คือ 40(1) ส่วนงานรับจ้างอิสระคือ 40(2)', 3],
                    [2, 'เก็บใบ 50 ทวิ และหลักฐานรายได้จากงานพิเศษทุกงาน', 1],
                    [2, 'เก็บเอกสารทุนการศึกษา และตรวจสอบว่าทุนที่ได้รับเข้าเงื่อนไขยกเว้นภาษีหรือไม่', 2],
                    [3, 'ยื่นแบบ ภ.ง.ด.90 หรือ ภ.ง.ด.91 ตามประเภทเงินได้ ช่วง ม.ค. - มี.ค. ของทุกปี', 1],
                    [3, 'ยื่นผ่านช่องทางออนไลน์ของกรมสรรพากร ได้ถึง 8 เม.ย.', 2],
                ],
            ],
        ];

        foreach ($checklistGroups as $data) {
            $group = ChecklistGroup::updateOrCreate(
                ['name' => $data['name']],
                ['title' => $data['title']],
            );

            $group->items()->delete();
            foreach ($data['items'] as [$step, $content, $order]) {
                ChecklistItem::create([
                    'group_id' => $group->id,
                    'step_number' => $step,
                    'content' => $content,
                    'sort_order' => $order,
                ]);
            }
        }

        $freelance = ChecklistGroup::where('name', 'สายฟรีแลนซ์และพาร์ทไทม์')->firstOrFail();

        // 3. Five Pilot Cases (including Case 1 canonical + 1 multi-income case)
        $pilotCases = [
            [
                'case_code' => 'C01',
                'client_name' => 'ก้อง',
                'client_age' => 22,
                'client_occupation' => 'นักศึกษาปี 4 และรับสอนพิเศษออนไลน์',
                'question' => 'ปีนี้ทั้งปีสอนได้ 105,000 บาท ต้องเสียภาษีไหมครับ?',
                'tax_form_answer' => 'ภ.ง.ด.90',
                'tax_explanation' => 'ไม่ต้องเสียภาษี เพราะรายได้เริ่มต้น 105,000 บาท หลังหักค่าใช้จ่ายเหมา 50% (52,500) และลดหย่อนโสด 60,000 เหลือเงินได้สุทธิ 0 บาท ไม่เกิน 150,000 บาท',
                'filing_reason' => 'ในเคสนี้ต้องยื่นแบบ ภ.ง.ด.90 เพราะเป็นฟรีแลนซ์ เงินได้ประเภท 40(2)',
                'sources' => [
                    ['income_type' => '40(2)', 'gross_amount' => 105000, 'calc_mode' => 'percent', 'calc_rate' => 50, 'expense_cap_group' => '40_1_2'],
                ],
                'evidences' => [
                    [1, 'expense', 'ค่าใช้จ่ายเหมา 50%', 'เงินได้ 40(2) หักค่าใช้จ่ายเหมาได้ 50% สูงสุดไม่เกิน 100,000 บาท (52,500 บาท)', 0],
                    [2, 'personal_allowance', 'ค่าลดหย่อนส่วนตัว', 'สถานะโสด หักค่าลดหย่อนส่วนตัวได้ 60,000 บาท', 60000],
                    [3, 'other_deduction', 'เงื่อนไขและค่าลดหย่อนอื่น', 'ไม่มีค่าลดหย่อนเพิ่มเติม (0 บาท)', 0],
                ],
            ],
            [
                'case_code' => 'C02',
                'client_name' => 'พิมพ์',
                'client_age' => 27,
                'client_occupation' => 'กราฟิกดีไซเนอร์อิสระ',
                'question' => 'ปีนี้รับงานออกแบบทั้งปีได้ 420,000 บาท ต้องเสียภาษีไหมคะ?',
                'tax_form_answer' => 'ภ.ง.ด.90',
                'tax_explanation' => 'ต้องเสียภาษี เพราะ 420,000 − ค่าใช้จ่ายสูงสุด 100,000 − ลดหย่อนโสด 60,000 = เงินได้สุทธิ 260,000 บาท เกิน 150,000 บาท',
                'filing_reason' => 'ในเคสนี้ต้องยื่นแบบ ภ.ง.ด.90 เพราะเป็นรายได้ฟรีแลนซ์ 40(2)',
                'sources' => [
                    ['income_type' => '40(2)', 'gross_amount' => 420000, 'calc_mode' => 'percent', 'calc_rate' => 50, 'expense_cap_group' => '40_1_2'],
                ],
                'evidences' => [
                    [1, 'expense', 'ค่าใช้จ่ายเหมา 50% (เพดาน)', '50% ของ 420,000 = 210,000 แต่หักได้สูงสุดไม่เกิน 100,000 บาท', 0],
                    [2, 'personal_allowance', 'ค่าลดหย่อนส่วนตัว', 'สถานะโสด หักค่าลดหย่อนส่วนตัวได้ 60,000 บาท', 60000],
                    [3, 'other_deduction', 'เงื่อนไขและค่าลดหย่อนอื่น', 'ไม่มีค่าลดหย่อนเพิ่มเติม (0 บาท)', 0],
                ],
            ],
            [
                'case_code' => 'C03',
                'client_name' => 'นัท',
                'client_age' => 29,
                'client_occupation' => 'นักแปลเอกสารออนไลน์',
                'question' => 'ปีนี้มีรายได้ 330,000 บาท ต้องเสียภาษีไหมครับ?',
                'tax_form_answer' => 'ภ.ง.ด.90',
                'tax_explanation' => 'ไม่ต้องเสียภาษี เพราะ 330,000 − ค่าใช้จ่ายสูงสุด 100,000 − ลดหย่อนโสด 60,000 − ลดหย่อนอื่น 30,000 = เงินได้สุทธิ 140,000 บาท ไม่เกิน 150,000 บาท',
                'filing_reason' => 'ในเคสนี้ต้องยื่นแบบ ภ.ง.ด.90 เพราะเป็นรายได้ฟรีแลนซ์ 40(2)',
                'sources' => [
                    ['income_type' => '40(2)', 'gross_amount' => 330000, 'calc_mode' => 'percent', 'calc_rate' => 50, 'expense_cap_group' => '40_1_2'],
                ],
                'evidences' => [
                    [1, 'expense', 'ค่าใช้จ่ายเหมา 50% (เพดาน)', '50% ของ 330,000 = 165,000 แต่หักได้สูงสุดไม่เกิน 100,000 บาท', 0],
                    [2, 'personal_allowance', 'ค่าลดหย่อนส่วนตัว', 'สถานะโสด หักค่าลดหย่อนส่วนตัวได้ 60,000 บาท', 60000],
                    [3, 'other_deduction', 'ค่าลดหย่อนอื่นๆ', 'มีเบี้ยประกันชีวิตและลดหย่อนเพิ่มเติมรวม 30,000 บาท', 30000],
                ],
            ],
            [
                'case_code' => 'C04',
                'client_name' => 'ต้น',
                'client_age' => 26,
                'client_occupation' => 'พนักงานออฟฟิศและรับฟรีแลนซ์เขียนโค้ด',
                'question' => 'ปีนี้เงินเดือน 240,000 และรับงานฟรีแลนซ์อีก 120,000 บาท ต้องเสียภาษีไหมครับ?',
                'tax_form_answer' => 'ภ.ง.ด.90',
                'tax_explanation' => 'ต้องเสียภาษี รายได้รวม 360,000 บาท เงินได้ 40(1)+40(2) ใช้เพดานค่าใช้จ่ายร่วมกันไม่เกิน 100,000 บาท หักลดหย่อนโสด 60,000 เหลือเงินได้สุทธิ 200,000 บาท เกิน 150,000 บาท',
                'filing_reason' => 'ในเคสนี้ต้องยื่นแบบ ภ.ง.ด.90 เพราะมีเงินได้ทั้งประเภท 40(1) และ 40(2)',
                'sources' => [
                    ['income_type' => '40(1)', 'gross_amount' => 240000, 'calc_mode' => 'percent', 'calc_rate' => 50, 'expense_cap_group' => '40_1_2'],
                    ['income_type' => '40(2)', 'gross_amount' => 120000, 'calc_mode' => 'percent', 'calc_rate' => 50, 'expense_cap_group' => '40_1_2'],
                ],
                'evidences' => [
                    [1, 'expense', 'ค่าใช้จ่ายรวม (เพดานร่วม)', '40(1) และ 40(2) หักค่าใช้จ่ายเหมา 50% รวมกันได้สูงสุดไม่เกิน 100,000 บาท', 0],
                    [2, 'personal_allowance', 'ค่าลดหย่อนส่วนตัว', 'สถานะโสด หักค่าลดหย่อนส่วนตัวได้ 60,000 บาท', 60000],
                    [3, 'other_deduction', 'เงื่อนไขและค่าลดหย่อนอื่น', 'ไม่มีค่าลดหย่อนเพิ่มเติม (0 บาท)', 0],
                ],
            ],
            [
                'case_code' => 'C05',
                'client_name' => 'มายด์',
                'client_age' => 24,
                'client_occupation' => 'ครีเอเตอร์สายรีวิว',
                'question' => 'ปีนี้รับงานรีวิวทั้งปีได้ 240,000 บาท ต้องเสียภาษีไหมคะ?',
                'tax_form_answer' => 'ภ.ง.ด.90',
                'tax_explanation' => 'ไม่ต้องเสียภาษี เพราะ 240,000 − ค่าใช้จ่ายสูงสุด 100,000 − ลดหย่อนโสด 60,000 = เงินได้สุทธิ 80,000 บาท ไม่เกิน 150,000 บาท',
                'filing_reason' => 'ในเคสนี้ต้องยื่นแบบ ภ.ง.ด.90 เพราะเป็นรายได้ฟรีแลนซ์ 40(2)',
                'sources' => [
                    ['income_type' => '40(2)', 'gross_amount' => 240000, 'calc_mode' => 'percent', 'calc_rate' => 50, 'expense_cap_group' => '40_1_2'],
                ],
                'evidences' => [
                    [1, 'expense', 'ค่าใช้จ่ายเหมา 50% (เพดาน)', '50% ของ 240,000 = 120,000 แต่หักได้สูงสุดไม่เกิน 100,000 บาท', 0],
                    [2, 'personal_allowance', 'ค่าลดหย่อนส่วนตัว', 'สถานะโสด หักค่าลดหย่อนส่วนตัวได้ 60,000 บาท', 60000],
                    [3, 'other_deduction', 'เงื่อนไขและค่าลดหย่อนอื่น', 'ไม่มีค่าลดหย่อนเพิ่มเติม (0 บาท)', 0],
                ],
            ],
        ];

        foreach ($pilotCases as $data) {
            $case = TaxCase::updateOrCreate(
                ['case_code' => $data['case_code']],
                [
                    'client_name' => $data['client_name'],
                    'client_age' => $data['client_age'],
                    'client_occupation' => $data['client_occupation'],
                    'checklist_group_id' => $freelance->id,
                    'question' => $data['question'],
                    'tax_form_answer' => $data['tax_form_answer'],
                    'tax_explanation' => $data['tax_explanation'],
                    'filing_reason' => $data['filing_reason'],
                    'is_deleted' => false,
                ],
            );

            $case->incomeSources()->delete();
            foreach ($data['sources'] as $idx => $src) {
                CaseIncomeSource::create([
                    'case_id' => $case->id,
                    'income_type' => $src['income_type'],
                    'gross_amount' => $src['gross_amount'],
                    'calc_mode' => $src['calc_mode'],
                    'calc_rate' => $src['calc_rate'] ?? null,
                    'calc_cap' => $src['calc_cap'] ?? null,
                    'calc_amount' => $src['calc_amount'] ?? null,
                    'expense_cap_group' => $src['expense_cap_group'] ?? null,
                    'sort_order' => $idx + 1,
                ]);
            }

            $case->evidences()->delete();
            foreach ($data['evidences'] as [$slot, $category, $title, $desc, $amount]) {
                Evidence::create([
                    'case_id' => $case->id,
                    'slot_order' => $slot,
                    'category' => $category,
                    'title' => $title,
                    'description' => $desc,
                    'deduction_amount' => $amount,
                ]);
            }

            $tax->recompute($case);
        }
    }
}
