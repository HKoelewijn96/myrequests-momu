<?php
namespace MyRequests\Form;

use Laminas\Form\Form;
use Laminas\Form\Element;

class ConfigForm extends Form
{
    public function init()
    {
        // ========== SECTION: Submission method ==========
        $this->add([
            'name' => 'myrequests_submission_method',
            'type' => Element\Radio::class,
            'options' => [
                'label' => '[Submission] How visitors send their request',
                'info'  => 'SMTP sends the email server-side and shows a confirmation page. Mailto opens the visitor\'s own email client with a pre-filled message — useful if SMTP is not configured or if stakeholders want the email to come from the visitor\'s own address.',
                'value_options' => [
                    'smtp'   => 'SMTP — server sends the email, with confirmation page',
                    'mailto' => 'Mailto — opens visitor\'s own email program with a pre-filled message',
                ],
            ],
        ]);

        // ========== SECTION: Email settings (SMTP) ==========
        $this->add([
            'name' => 'myrequests_library_email',
            'type' => Element\Email::class,
            'options' => [
                'label' => '[Email] Library email address',
                'info'  => 'Used in both SMTP and Mailto mode as the recipient. If left blank, the site administrator email will be used.',
            ],
            'attributes' => ['placeholder' => 'bibliotheek@momu.be'],
        ]);

        $this->add([
            'name' => 'myrequests_max_items',
            'type' => Element\Number::class,
            'options' => ['label' => '[Email] Maximum items per request'],
            'attributes' => ['min' => 1, 'max' => 50, 'step' => 1, 'required' => true],
        ]);

        $this->add([
            'name' => 'myrequests_send_confirmation',
            'type' => Element\Checkbox::class,
            'options' => [
                'label' => '[Email] Send confirmation email to the visitor',
                'info'  => 'Only applies in SMTP mode. In mailto mode the visitor sends the email themselves.',
            ],
        ]);

        $this->add([
            'name' => 'myrequests_heron_base_url',
            'type' => Element\Text::class,
            'options' => [
                'label' => '[Email] Heron staff link — base URL',
                'info'  => 'Generates a clickable link in the email that pre-loads the requested items in the Heron staff catalog. Each item identifier is appended as id[]=<identifier>. Leave blank to disable the Heron link.',
            ],
            'attributes' => ['placeholder' => 'https://heron.libis.be/momu/admin/item?id[]='],
        ]);

        // ========== SECTION: Browse page ==========
        $this->add([
            'name' => 'myrequests_show_browse_button',
            'type' => Element\Checkbox::class,
            'options' => [
                'label' => '[Browse] Show "+ Request" button on browse-page thumbnails',
                'info'  => 'When off, visitors only see the button on item show pages, not on browse grids.',
            ],
        ]);

        // ========== SECTION: Page texts ==========
        $this->add([
            'name' => 'myrequests_page_title',
            'type' => Element\Text::class,
            'options' => ['label' => '[Page] Page title (h1)'],
            'attributes' => ['placeholder' => 'My Requests'],
        ]);

        $this->add([
            'name' => 'myrequests_intro_text',
            'type' => Element\Textarea::class,
            'options' => ['label' => '[Page] Intro text'],
            'attributes' => ['rows' => 3],
        ]);

        $this->add([
            'name' => 'myrequests_max_notice',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Page] Max-items notice',
                'info'  => 'Use {max} as placeholder for the configured maximum.',
            ],
            'attributes' => ['rows' => 2],
        ]);

        $this->add([
            'name' => 'myrequests_empty_heading',
            'type' => Element\Text::class,
            'options' => ['label' => '[Page] Empty state — heading'],
        ]);

        $this->add([
            'name' => 'myrequests_empty_body',
            'type' => Element\Textarea::class,
            'options' => ['label' => '[Page] Empty state — instruction'],
            'attributes' => ['rows' => 2],
        ]);

        // ========== SECTION: Appearance ==========
        $this->add([
            'name' => 'myrequests_uppercase_headings',
            'type' => Element\Checkbox::class,
            'options' => [
                'label' => '[Appearance] Show step headings and field labels in FULL CAPS',
                'info'  => 'When enabled, step headings (1. Selected objects, etc.) and form field labels are displayed in uppercase.',
            ],
        ]);

        // ========== SECTION: Step headings ==========
        $this->add([
            'name' => 'myrequests_step1_heading',
            'type' => Element\Text::class,
            'options' => ['label' => '[Step headings] Step 1'],
        ]);

        $this->add([
            'name' => 'myrequests_step2_heading',
            'type' => Element\Text::class,
            'options' => ['label' => '[Step headings] Step 2'],
        ]);

        $this->add([
            'name' => 'myrequests_step3_heading',
            'type' => Element\Text::class,
            'options' => ['label' => '[Step headings] Step 3'],
        ]);

        $this->add([
            'name' => 'myrequests_step3_text',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Step headings] Step 3 — explanation (SMTP mode)',
                'info'  => 'Shown when submission method is SMTP. HTML allowed.',
            ],
            'attributes' => ['rows' => 5],
        ]);

        $this->add([
            'name' => 'myrequests_step3_text_mailto',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Step headings] Step 3 — explanation (Mailto mode)',
                'info'  => 'Shown when submission method is Mailto. HTML allowed.',
            ],
            'attributes' => ['rows' => 5],
        ]);

        $this->add([
            'name' => 'myrequests_wait_notice_heading',
            'type' => Element\Text::class,
            'options' => ['label' => '[Step headings] Wait-notice heading'],
        ]);

        $this->add([
            'name' => 'myrequests_wait_notice',
            'type' => Element\Textarea::class,
            'options' => ['label' => '[Step headings] Wait-notice body'],
            'attributes' => ['rows' => 3],
        ]);

        // ========== SECTION: Time field ==========
        $this->add([
            'name' => 'myrequests_label_preferred_time',
            'type' => Element\Text::class,
            'options' => ['label' => '[Time] "Preferred time" label'],
        ]);

        $this->add([
            'name' => 'myrequests_placeholder_preferred_time',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Time] "Preferred time" placeholder',
                'info'  => 'Multi-line placeholder shown inside the field. Use this to communicate library opening hours.',
            ],
            'attributes' => ['rows' => 4],
        ]);

        // ========== SECTION: Extra checkbox ==========
        $this->add([
            'name' => 'myrequests_show_extra_checkbox',
            'type' => Element\Checkbox::class,
            'options' => ['label' => '[Extra checkbox] Show the optional checkbox at the end of the form'],
        ]);

        $this->add([
            'name' => 'myrequests_extra_checkbox_label',
            'type' => Element\Text::class,
            'options' => [
                'label' => '[Extra checkbox] Checkbox label',
                'info'  => 'Wording shown next to the checkbox.',
            ],
        ]);

        // ========== SECTION: Button labels ==========
        $this->add([
            'name' => 'myrequests_btn_add',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] "Add to requests" (detail page)'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_already_added',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] "Already added" (detail page)'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_view',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] "View my requests" link'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_browse_add',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] Browse thumbnail button'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_remove',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] "Remove" link in the list'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_submit',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] Submit button (SMTP mode)'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_submit_mailto',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] Submit button (Mailto mode)'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_copy',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] "Copy to clipboard" button'],
        ]);
        $this->add([
            'name' => 'myrequests_btn_clear',
            'type' => Element\Text::class,
            'options' => ['label' => '[Buttons] "Clear entire request" link'],
        ]);

        // ========== SECTION: Form labels ==========
        $this->add([
            'name' => 'myrequests_label_name',
            'type' => Element\Text::class,
            'options' => ['label' => '[Form] "Name" label'],
        ]);
        $this->add([
            'name' => 'myrequests_placeholder_name',
            'type' => Element\Text::class,
            'options' => ['label' => '[Form] "Name" placeholder'],
        ]);
        $this->add([
            'name' => 'myrequests_label_email',
            'type' => Element\Text::class,
            'options' => ['label' => '[Form] "Email" label'],
        ]);
        $this->add([
            'name' => 'myrequests_label_affiliation',
            'type' => Element\Text::class,
            'options' => ['label' => '[Form] "Affiliation" label'],
        ]);
        $this->add([
            'name' => 'myrequests_placeholder_affiliation',
            'type' => Element\Text::class,
            'options' => ['label' => '[Form] "Affiliation" placeholder'],
        ]);
        $this->add([
            'name' => 'myrequests_label_purpose',
            'type' => Element\Text::class,
            'options' => ['label' => '[Form] "Purpose" label'],
        ]);
        $this->add([
            'name' => 'myrequests_placeholder_purpose',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Form] "Purpose" placeholder (examples)',
                'info'  => 'Multi-line placeholder shown inside the purpose textarea.',
            ],
            'attributes' => ['rows' => 8],
        ]);

        // ========== SECTION: Confirmation page (SMTP mode only) ==========
        $this->add([
            'name' => 'myrequests_confirm_heading',
            'type' => Element\Text::class,
            'options' => ['label' => '[Confirmation page] Heading (SMTP mode only)'],
        ]);

        $this->add([
            'name' => 'myrequests_confirm_lead',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Confirmation page] Thank-you message (SMTP mode only)',
                'info'  => 'Use {name}, {count} and {email} as placeholders.',
            ],
            'attributes' => ['rows' => 4],
        ]);

        $this->add([
            'name' => 'myrequests_confirm_email_body',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Confirmation email] Email body sent to the visitor',
                'info'  => 'Use {name} for the visitor\'s name and {reference} for the request reference. A copy of the request is always appended below this text.',
            ],
            'attributes' => ['rows' => 8],
        ]);

        $this->add([
            'name' => 'myrequests_confirm_next_heading',
            'type' => Element\Text::class,
            'options' => ['label' => '[Confirmation page] "Next steps" heading (SMTP mode only)'],
        ]);

        $this->add([
            'name' => 'myrequests_confirm_next_body',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => '[Confirmation page] "Next steps" text (SMTP mode only)',
                'info'  => 'HTML allowed.',
            ],
            'attributes' => ['rows' => 2],
        ]);
    }
}
