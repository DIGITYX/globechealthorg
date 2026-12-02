<?php

namespace App\Models;

/**
 * Admin-editable content for the public Online Examination Form page
 * (/exam-form). Same storage and merge behaviour as every other content
 * page: defaults live here, saved overrides go to `about_us_contents`
 * with page = self::PAGE, and the admin edits them with the generic form.
 */
class ExamFormContent extends AboutUsContent
{
    public const PAGE = 'exam-form';

    /**
     * The fee used by the form's automatic calculation, taken from the amounts
     * the admin types on the fee cards (Rs. 500 → 500). Card order is fixed:
     * theory, practical, processing. Changing a card's amount changes both what
     * the page advertises and what the form charges — there is no second copy
     * of these numbers.
     *
     * @param  array|null $content already-loaded page content, when available
     */
    public static function feeRates(?array $content = null): array
    {
        // Read through the parent: the rows live in about_us_contents, while
        // self:: would resolve the table from this class's name.
        $content = $content ?? AboutUsContent::map(self::PAGE);
        $cards = array_values($content['fee_cards']['items'] ?? []);

        $amount = function (int $index, float $fallback) use ($cards): float {
            $text = (string) ($cards[$index]['text'] ?? '');

            return preg_match('/(\d+(?:\.\d+)?)/', $text, $match) ? (float) $match[1] : $fallback;
        };

        return [
            'theory' => $amount(0, 500),
            'practical' => $amount(1, 300),
            'processing' => $amount(2, 0),
        ];
    }

    /**
     * The page's text blocks are editable: hero copy, the "before you start"
     * notice, the five steps, the fee cards (whose amounts also set the fee)
     * and the FAQ list.
     */
    public static function pageConfig(): array
    {
        $r = fn (array $rows, array $fields = ['title', 'text']) => [
            'items' => array_map(function ($row) use ($fields) {
                $item = [];
                foreach ($fields as $i => $field) {
                    $item[$field] = $row[$i] ?? '';
                }
                return $item;
            }, $rows),
        ];

        return [
            'nav' => 'exam form',
            'sections' => [
                'hero' => ['type' => 'single', 'label' => 'Hero banner', 'defaults' => [
                    'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
                    'title' => 'Online Examination Portal',
                    'body' => 'Fill up your examination form, pay the examination fee online or offline, and track your application status with full details, all in one place.',
                ]],
                'motto' => ['type' => 'items', 'label' => 'Hero — three journey words', 'fields' => ['title'], 'defaults' => $r([
                    ['Fill Form'], ['Pay Fee'], ['Track Status'],
                ])],
                'notice' => ['type' => 'single', 'label' => '"Before you start" notice', 'defaults' => [
                    'body' => 'keep your enrollment number, passport-size photograph, signature scan and photo ID ready (JPG/PNG/PDF, max 5 MB each). Save your application reference number after submission, you need it to check status.',
                ]],
                'steps' => ['type' => 'items', 'label' => 'How it works — five steps (title + text)', 'fields' => ['title', 'text'], 'defaults' => $r([
                    ['Fill Form', 'Enter exam, personal and paper details.'],
                    ['Upload Documents', 'Photo, signature and ID proof.'],
                    ['Pay Fee', 'Online or offline payment.'],
                    ['Verification', 'The Council verifies payment and form.'],
                    ['Track Status', 'Check progress with your reference number.'],
                ])],
                'fees' => ['type' => 'single', 'label' => 'Examination fee — heading', 'defaults' => [
                    'title' => 'Pay Online or Offline',
                    'body' => 'Fees are calculated automatically from the papers you add in the form.',
                ]],
                'fee_cards' => ['type' => 'items', 'label' => 'Fee cards (icon emoji + title + amount + note)', 'fields' => ['icon', 'title', 'text', 'note'], 'defaults' => $r([
                    ['📘', 'Theory Paper', 'Rs. 500', 'per paper'],
                    ['🧪', 'Practical Paper', 'Rs. 300', 'per paper'],
                    ['⚙️', 'Processing Fee', 'Rs. 0', 'per form'],
                    ['🧮', 'Total', 'Auto-calculated', 'shown before payment'],
                ], ['icon', 'title', 'text', 'note'])],
                'faqs' => ['type' => 'items', 'label' => 'FAQ questions (question + answer)', 'fields' => ['title', 'text'], 'defaults' => $r([
                    ['How do I check my application status?', 'Open the Check Status tab, enter your application reference number and the registered mobile number.'],
                    ['I did not get my reference number. What should I do?', 'The reference number is shown on the success screen after submission. If you have lost it, contact the Council with your enrollment number and mobile number.'],
                    ['Which payment modes are available?', 'Online payment (UPI / Card / Net Banking), bank transfer, DD / cheque and cash at centre.'],
                    ['My online payment failed. What now?', 'Do not submit the form until the payment shows as successful. If money was deducted, contact the Council with your transaction details.'],
                    ['How long does offline payment verification take?', 'Offline payments are verified by the Council. Your status shows the current stage. Contact the Council if it does not change.'],
                ])],
            ],
        ];
    }
}
