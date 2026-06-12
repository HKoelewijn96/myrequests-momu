<?php
return [
    'router' => [
        'routes' => [
            'site' => [
                'child_routes' => [
                    'my-requests' => [
                        'type' => \Laminas\Router\Http\Segment::class,
                        'options' => [
                            'route' => '/my-requests[/:action]',
                            'defaults' => [
                                '__NAMESPACE__' => 'MyRequests\Controller',
                                '__SITE__'      => true,
                                'controller'    => 'Index',
                                'action'        => 'index',
                            ],
                            'constraints' => [
                                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                            ],
                        ],
                    ],
                    'my-requests-add' => [
                        'type' => \Laminas\Router\Http\Segment::class,
                        'options' => [
                            'route' => '/my-requests/add/:item-id',
                            'defaults' => [
                                '__NAMESPACE__' => 'MyRequests\Controller',
                                '__SITE__'      => true,
                                'controller'    => 'Index',
                                'action'        => 'add',
                            ],
                            'constraints' => [
                                'item-id' => '\d+',
                            ],
                        ],
                    ],
                    'my-requests-remove' => [
                        'type' => \Laminas\Router\Http\Segment::class,
                        'options' => [
                            'route' => '/my-requests/remove/:item-id',
                            'defaults' => [
                                '__NAMESPACE__' => 'MyRequests\Controller',
                                '__SITE__'      => true,
                                'controller'    => 'Index',
                                'action'        => 'remove',
                            ],
                            'constraints' => [
                                'item-id' => '\d+',
                            ],
                        ],
                    ],
                    'my-requests-clear' => [
                        'type' => \Laminas\Router\Http\Segment::class,
                        'options' => [
                            'route' => '/my-requests/clear',
                            'defaults' => [
                                '__NAMESPACE__' => 'MyRequests\Controller',
                                '__SITE__'      => true,
                                'controller'    => 'Index',
                                'action'        => 'clear',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            'MyRequests\Controller\Index' => \MyRequests\Controller\IndexControllerFactory::class,
        ],
    ],
    'form_elements' => [
        'invokables' => [
            'MyRequests\Form\ConfigForm'  => \MyRequests\Form\ConfigForm::class,
            'MyRequests\Form\RequestForm' => \MyRequests\Form\RequestForm::class,
        ],
    ],
    'resource_page_block_layouts' => [
        'invokables' => [
            'myRequestsButton' => \MyRequests\Site\BlockLayout\MyRequestsButton::class,
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            dirname(__DIR__) . '/view',
        ],
    ],
    'myrequests' => [
        'config' => [
            // Submission method
            'myrequests_submission_method'   => 'smtp',

            // Email settings
            'myrequests_library_email'       => '',
            'myrequests_max_items'           => 5,
            'myrequests_send_confirmation'   => true,
            'myrequests_confirm_email_body'  => "Dear {name},\n\nThank you for your consultation request. A staff member will contact you within 3 working days to confirm the availability of the objects and your preferred time slot.\n\nPlease wait for this confirmation before planning your visit - your appointment is not yet final.\n\nYour reference: {reference}",

            // Heron staff link — base URL used to generate a clickable link
            // in the email that pre-loads the requested items in the staff
            // catalog. Each item identifier is appended as id[]=<identifier>.
            // Leave blank to disable the Heron link in the email.
            'myrequests_heron_base_url'      => 'https://opinionions.com/s/studycollection/item?id[]=',

            // Browse-page button visibility
            'myrequests_show_browse_button'  => true,

            // Page texts
            'myrequests_page_title'          => 'My Requests',
            'myrequests_intro_text'          => 'Collect objects for a physical consultation in MoMu\'s Library Reading Room. Fill in your details below and submit the request.',
            'myrequests_max_notice'          => 'You can select up to {max} objects per request. Would you like to consult more? Mention it in the purpose field below and we\'ll see what\'s possible.',
            'myrequests_empty_heading'       => 'You haven\'t selected any objects yet.',
            'myrequests_empty_body'          => 'Browse the collection and click "+ Add to my requests" on any item\'s page.',

            // Appearance
            'myrequests_uppercase_headings'  => false,

            // Step headings
            'myrequests_step1_heading'       => '1. Selected objects',
            'myrequests_step2_heading'       => '2. Your details and visit preferences',
            'myrequests_step3_heading'       => '3. Send to the library',
            'myrequests_step3_text'          => "When you click send, we turn your details and selection above into a <strong>structured email</strong> that goes straight to our library staff. The fixed format helps them process every request quickly and consistently.\n\nYour information is used only to send this request — <strong>nothing is stored on our side</strong>.",
            'myrequests_step3_text_mailto'   => "When you click send, your <strong>email program will open</strong> with a pre-filled message ready to send to the library. Please review and send it from your own email — your request is only delivered when you complete this step.",
            'myrequests_wait_notice_heading' => 'Important: wait for confirmation',
            'myrequests_wait_notice'         => 'Your request is only confirmed once a MoMu staff member replies by email. Please don\'t plan your visit in advance — the objects and time slot are not guaranteed to be available until you\'ve received a confirmation.',

            // Time field
            'myrequests_label_preferred_time'       => 'Preferred time',
            'myrequests_placeholder_preferred_time' => "Wednesday — Thursday — Friday: 13.00–17.00\nSaturday (1st of the month): 10.00–17.00\n\nWhich day and time would suit you?",

            // Optional checkbox at the end of the form
            'myrequests_show_extra_checkbox'  => true,
            'myrequests_extra_checkbox_label' => 'Would you like to expand this request with complementary books from the library?',

            // Button labels
            'myrequests_btn_add'             => '+ Add to my requests',
            'myrequests_btn_already_added'   => '✓ Already added to my requests',
            'myrequests_btn_view'            => 'View my requests',
            'myrequests_btn_browse_add'      => '+ Request',
            'myrequests_btn_remove'          => 'Remove',
            'myrequests_btn_submit'          => 'Send request',
            'myrequests_btn_submit_mailto'   => 'Open in email',
            'myrequests_btn_copy'            => '📋 Copy request to clipboard',
            'myrequests_btn_clear'           => 'Clear entire request',

            // Form labels & placeholders
            'myrequests_label_name'                => 'Your name',
            'myrequests_placeholder_name'          => 'First and last name',
            'myrequests_label_email'               => 'Your email',
            'myrequests_label_affiliation'         => 'Affiliation',
            'myrequests_placeholder_affiliation'   => 'e.g. KASK, University of Antwerp, freelance designer, hobbyist',
            'myrequests_label_purpose'             => 'Purpose of consultation',
            'myrequests_placeholder_purpose'       => "Briefly tell us why you'd like to view these pieces - all reasons are welcome.\n\nFor example:\n- Inspiration for a sewing project\n- Research for a master's thesis\n- Preparing a moodboard\n- Personal interest in vintage textiles",

            // Confirmation page (SMTP mode only)
            'myrequests_confirm_heading'      => 'Request sent',
            'myrequests_confirm_lead'         => 'Thank you, {name}. Your consultation request for {count} object(s) has been sent to MoMu\'s library. A copy has been emailed to {email}.',
            'myrequests_confirm_next_heading' => 'Need to prepare another request?',
            'myrequests_confirm_next_body'    => 'Just <strong>refresh this page</strong> — you\'ll be taken back to an empty My Requests page, ready to start a new selection.',
        ],
    ],
];
