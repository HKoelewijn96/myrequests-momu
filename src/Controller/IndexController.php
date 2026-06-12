<?php
namespace MyRequests\Controller;

use MyRequests\Form\RequestForm;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class IndexController extends AbstractActionController
{
    /**
     * Collect every configurable text for the views.
     */
    protected function getTexts(): array
    {
        $settings = $this->settings();
        $keys = [
            'submission_method',
            'page_title', 'intro_text', 'max_notice', 'empty_heading', 'empty_body',
            'step1_heading', 'step2_heading', 'step3_heading',
            'step3_text', 'step3_text_mailto',
            'wait_notice_heading', 'wait_notice',
            'btn_add', 'btn_already_added', 'btn_view', 'btn_browse_add',
            'btn_remove', 'btn_submit', 'btn_submit_mailto', 'btn_copy', 'btn_clear',
            'label_name', 'placeholder_name',
            'label_email',
            'label_affiliation', 'placeholder_affiliation',
            'label_preferred_time', 'placeholder_preferred_time',
            'label_purpose', 'placeholder_purpose',
            'show_extra_checkbox', 'extra_checkbox_label',
            'confirm_heading', 'confirm_lead',
            'confirm_next_heading', 'confirm_next_body',
            'library_email',
            'heron_base_url',
        ];
        $texts = [];
        foreach ($keys as $key) {
            $texts[$key] = $settings->get('myrequests_' . $key, '');
        }
        return $texts;
    }

    public function indexAction()
    {
        $selection = $this->getSelection();
        $items = [];
        if (!empty($selection)) {
            $response = $this->api()->search('items', ['id' => array_keys($selection)]);
            $items = $response->getContent();
        }

        $settings = $this->settings();
        $maxItems = (int) $settings->get('myrequests_max_items', 5);
        $method   = $settings->get('myrequests_submission_method', 'smtp');
        $t = $this->getTexts();

        $form = new RequestForm();
        $form->init();
        $this->applyFormTexts($form, $t);

        if ($method === 'smtp' && $this->getRequest()->isPost()) {
            $form->setData($this->params()->fromPost());
            if (empty($items)) {
                $this->messenger()->addError('Please select at least one object before submitting.');
            } elseif ($form->isValid()) {
                $data = $form->getData();
                $reference = 'REQ-' . date('Ymd') . '-' . random_int(100, 999);
                $siteTitle = $this->currentSite()->title();
                $body      = $this->buildEmailBody($data, $items, $reference, $siteTitle, $t);

                $this->sendRequestEmails($data, $items, $reference, $body, $t);

                $this->stashConfirmation([
                    'reference'    => $reference,
                    'visitorEmail' => $data['email'],
                    'visitorName'  => $data['name'],
                    'itemCount'    => count($items),
                ]);
                $this->clearSelection();

                return $this->redirect()->toRoute('site/my-requests', [
                    'site-slug' => $this->params('site-slug'),
                    'action'    => 'confirmation',
                ]);
            }
        }

        $previewBody = $this->buildPreviewBody($items, $t);
        $heronLink = $this->buildHeronLink($items, $t['heron_base_url']);

        return new ViewModel([
            'items'        => $items,
            'form'         => $form,
            'maxItems'     => $maxItems,
            'method'       => $method,
            't'            => $t,
            'libraryEmail' => $this->getLibraryEmail(),
            'previewBody'  => $previewBody,
            'heronLink'    => $heronLink,
        ]);
    }

    protected function applyFormTexts(RequestForm $form, array $t): void
    {
        $map = [
            'name'           => ['label' => 'label_name',           'placeholder' => 'placeholder_name'],
            'email'          => ['label' => 'label_email'],
            'affiliation'    => ['label' => 'label_affiliation',    'placeholder' => 'placeholder_affiliation'],
            'preferred_time' => ['label' => 'label_preferred_time', 'placeholder' => 'placeholder_preferred_time'],
            'purpose'        => ['label' => 'label_purpose',        'placeholder' => 'placeholder_purpose'],
        ];
        foreach ($map as $field => $keys) {
            $element = $form->get($field);
            if (isset($keys['label']) && !empty($t[$keys['label']])) {
                $element->setLabel($t[$keys['label']]);
            }
            if (isset($keys['placeholder']) && !empty($t[$keys['placeholder']])) {
                $element->setAttribute('placeholder', $t[$keys['placeholder']]);
            }
        }
        if (!empty($t['extra_checkbox_label'])) {
            $form->get('extra_checkbox')->setLabel($t['extra_checkbox_label']);
        }
        $btnLabel = ($t['submission_method'] === 'mailto')
            ? ($t['btn_submit_mailto'] ?: 'Open in email')
            : ($t['btn_submit']        ?: 'Send request');
        $form->get('submit')->setValue($btnLabel);
    }

    public function confirmationAction()
    {
        $confirmation = $this->getConfirmation();
        if (empty($confirmation)) {
            return $this->redirect()->toRoute('site/my-requests', [
                'site-slug' => $this->params('site-slug'),
            ]);
        }

        $this->clearConfirmation();
        $t = $this->getTexts();

        return new ViewModel([
            'reference'    => $confirmation['reference'],
            'visitorEmail' => $confirmation['visitorEmail'],
            'visitorName'  => $confirmation['visitorName'],
            'itemCount'    => $confirmation['itemCount'],
            't'            => $t,
        ]);
    }

    public function addAction()
    {
        $itemId = (int) $this->params('item-id');
        $isAjax = $this->getRequest()->isXmlHttpRequest();

        try {
            $this->api()->read('items', $itemId);
        } catch (\Exception $e) {
            if ($isAjax) return $this->jsonResponse(['success' => false, 'error' => 'not_found']);
            $this->messenger()->addError('Item not found.');
            return $this->redirect()->toRoute('site', ['site-slug' => $this->params('site-slug')]);
        }

        $selection = $this->getSelection();
        $max = (int) $this->settings()->get('myrequests_max_items', 5);

        if (isset($selection[$itemId])) {
            if ($isAjax) return $this->jsonResponse(['success' => false, 'error' => 'already_added', 'count' => count($selection), 'max' => $max]);
            $this->messenger()->addWarning('This item is already in your requests.');
        } elseif (count($selection) >= $max) {
            if ($isAjax) return $this->jsonResponse(['success' => false, 'error' => 'max_reached', 'count' => count($selection), 'max' => $max]);
            $this->messenger()->addError(sprintf(
                'You have reached the maximum of %d objects. If you want to consult more, mention this in the purpose field of your request.',
                $max
            ));
        } else {
            $selection[$itemId] = true;
            $this->saveSelection($selection);
            if ($isAjax) return $this->jsonResponse(['success' => true, 'count' => count($selection), 'max' => $max]);
            $this->messenger()->addSuccess('Item added to My Requests.');
        }

        $referer = $this->getRequest()->getHeader('Referer');
        if ($referer) {
            return $this->redirect()->toUrl($referer->getUri());
        }
        return $this->redirect()->toRoute('site/my-requests', [
            'site-slug' => $this->params('site-slug'),
        ]);
    }

    protected function jsonResponse(array $data): \Laminas\Http\Response
    {
        $response = $this->getResponse();
        $response->getHeaders()->addHeaderLine('Content-Type', 'application/json');
        $response->setContent(json_encode($data));
        return $response;
    }

    public function removeAction()
    {
        $itemId = (int) $this->params('item-id');
        $selection = $this->getSelection();
        unset($selection[$itemId]);
        $this->saveSelection($selection);

        $this->messenger()->addSuccess('Item removed from My Requests.');
        return $this->redirect()->toRoute('site/my-requests', [
            'site-slug' => $this->params('site-slug'),
        ]);
    }

    public function clearAction()
    {
        $this->clearSelection();
        $this->messenger()->addSuccess('Your request has been cleared.');
        return $this->redirect()->toRoute('site/my-requests', [
            'site-slug' => $this->params('site-slug'),
        ]);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    protected function getSelection(): array
    {
        $session = new \Laminas\Session\Container('MyRequests');
        return $session->selection ?? [];
    }
    protected function saveSelection(array $selection): void
    {
        $session = new \Laminas\Session\Container('MyRequests');
        $session->selection = $selection;
    }
    protected function clearSelection(): void { $this->saveSelection([]); }

    protected function stashConfirmation(array $data): void
    {
        $session = new \Laminas\Session\Container('MyRequests');
        $session->confirmation = $data;
    }
    protected function getConfirmation(): array
    {
        $session = new \Laminas\Session\Container('MyRequests');
        return $session->confirmation ?? [];
    }
    protected function clearConfirmation(): void
    {
        $session = new \Laminas\Session\Container('MyRequests');
        unset($session->confirmation);
    }

    protected function getLibraryEmail(): string
    {
        $email = $this->settings()->get('myrequests_library_email');
        if (empty($email)) {
            $email = $this->settings()->get('administrator_email', '');
        }
        return (string) $email;
    }

    /**
     * Build the Heron staff link for a set of items. Returns an empty string
     * if no base URL is configured.
     *
     * Heron expects the Omeka item ID (the numeric ID at the end of an item's
     * URL), not the dcterms:identifier. So for an item at /item/123, the link
     * gets &id[]=123 appended.
     *
     * Example output:
     * https://heron.libis.be/momu/admin/item?id[]=123&id[]=124&id[]=125
     */
    protected function buildHeronLink(array $items, string $baseUrl): string
    {
        $baseUrl = trim($baseUrl);
        if ($baseUrl === '' || empty($items)) {
            return '';
        }

        $ids = [];
        foreach ($items as $item) {
            $ids[] = (int) $item->id();
        }

        // First ID is appended directly to the base URL (which already
        // ends in id[]=). Subsequent IDs each get &id[]= prefixed.
        $url = $baseUrl . $ids[0];
        for ($i = 1; $i < count($ids); $i++) {
            $url .= '&id[]=' . $ids[$i];
        }
        return $url;
    }

    protected function buildEmailBody(array $data, array $items, string $reference, string $siteTitle, array $t): string
    {
        $line = str_repeat('=', 55);
        $sep  = str_repeat('-', 55);

        $extraLine = '';
        if (!empty($t['show_extra_checkbox'])) {
            $extraLine = 'Wants complementary books : ' . (!empty($data['extra_checkbox']) ? 'yes' : 'no') . "\n";
        }

        $heronLink = $this->buildHeronLink($items, $t['heron_base_url'] ?? '');

        $itemList = '';
        foreach ($items as $i => $item) {
            $num  = $i + 1;
            $id   = $item->value('dcterms:identifier') ? (string) $item->value('dcterms:identifier') : ('#' . $item->id());
            $title = $item->displayTitle();
            $desc  = $item->value('dcterms:description') ? (string) $item->value('dcterms:description') : '';
            $url   = $item->siteUrl(null, true);

            $itemList .= $num . '. ' . $id . ' - ' . $title . "\n";
            if ($desc) {
                $short = mb_strlen($desc) > 240 ? (mb_substr($desc, 0, 239) . '...') : $desc;
                $itemList .= '   Description : ' . $short . "\n";
            }
            $itemList .= '   Permalink   : ' . $url . "\n\n";
        }

        $heronSection = '';
        if ($heronLink !== '') {
            $heronSection = "Heron locations link:\n" . $heronLink . "\n\n";
        }

        return $line . "\n"
            . "  CONSULTATION REQUEST - " . strtoupper($siteTitle) . "\n"
            . $line . "\n\n"
            . "Request date    : " . date('j F Y') . "\n"
            . "Reference       : " . $reference . "\n\n"
            . $sep . "\n" . "REQUESTER\n" . $sep . "\n"
            . "Name            : " . $data['name'] . "\n"
            . "Email           : " . $data['email'] . "\n"
            . "Affiliation     : " . (!empty($data['affiliation']) ? $data['affiliation'] : '-') . "\n\n"
            . $sep . "\n" . "PREFERRED TIME\n" . $sep . "\n"
            . $data['preferred_time'] . "\n\n"
            . $sep . "\n" . "PURPOSE OF CONSULTATION\n" . $sep . "\n"
            . $data['purpose'] . "\n\n"
            . ($extraLine ? $sep . "\n" . "ADDITIONAL\n" . $sep . "\n" . $extraLine . "\n" : '')
            . $sep . "\n" . "REQUESTED OBJECTS (" . count($items) . ")\n" . $sep . "\n\n"
            . $heronSection
            . $itemList
            . $line . "\n" . "Sent via the " . $siteTitle . " - My Requests\n" . $line . "\n";
    }

    /**
     * Build a preview body shown to the visitor (used by the clipboard-copy
     * button and the mailto submit). Pre-renders the items list and Heron link
     * server-side so the JS doesn't need to know about identifier lookups.
     */
    protected function buildPreviewBody(array $items, array $t): string
    {
        $heronLink = $this->buildHeronLink($items, $t['heron_base_url'] ?? '');
        $heronSection = $heronLink !== ''
            ? "Heron locations link:\n" . $heronLink . "\n\n"
            : '';

        $list = '';
        foreach ($items as $i => $item) {
            $num  = $i + 1;
            $id   = $item->value('dcterms:identifier') ? (string) $item->value('dcterms:identifier') : ('#' . $item->id());
            $title = $item->displayTitle();
            $desc  = $item->value('dcterms:description') ? (string) $item->value('dcterms:description') : '';
            $url   = $item->siteUrl(null, true);
            $list .= $num . '. ' . $id . ' - ' . $title . "\n";
            if ($desc) {
                $short = mb_strlen($desc) > 240 ? (mb_substr($desc, 0, 239) . '...') : $desc;
                $list .= '   Description : ' . $short . "\n";
            }
            $list .= '   Permalink   : ' . $url . "\n\n";
        }
        return $heronSection . $list;
    }

    protected function sendRequestEmails(array $data, array $items, string $reference, string $body, array $t): void
    {
        $settings    = $this->settings();
        $libraryEmail = $this->getLibraryEmail();
        $siteTitle = $this->currentSite()->title();
        $subject = sprintf('[%s] Consultation request - %d object(s) - %s',
            $siteTitle, count($items), $data['name']);

        $mailer = $this->mailer();
        try {
            $message = $mailer->createMessage();
            $message->setTo($libraryEmail)
                ->setSubject($subject)
                ->setBody($body);
            $message->addReplyTo($data['email'], $data['name']);
            $mailer->send($message);
        } catch (\Exception $e) {
            $this->messenger()->addError('Could not send the request email: ' . $e->getMessage());
            return;
        }

        if ($settings->get('myrequests_send_confirmation', true)) {
            try {
                $visitorBody = $this->buildEmailBody($data, $items, $reference, $siteTitle, array_merge($t, ['heron_base_url' => '']));
                $emailIntro = $settings->get('myrequests_confirm_email_body', '');
                $emailIntro = str_replace(['{name}', '{reference}'], [$data['name'], $reference], $emailIntro);
                $confirmBody = $emailIntro
                    . "\n\n-- A copy of your request is included below for reference --\n\n"
                    . $visitorBody;
                $confirmMessage = $mailer->createMessage();
                $confirmMessage->setTo($data['email'])
                    ->setSubject('Your consultation request has been received (' . $reference . ')')
                    ->setBody($confirmBody);
                $mailer->send($confirmMessage);
            } catch (\Exception $e) {
                error_log('[MyRequests] Confirmation email failed: ' . $e->getMessage());
            }
        }

        // Laminas\Mail\Transport\Smtp::__destruct() calls disconnect() which calls quit()
        // again internally — uncaught — causing a Fatal Error when the SMTP server has
        // already closed the socket. Null out the connection so the destructor exits early.
        try {
            $transport = $mailer->getTransport();
            if ($transport instanceof \Laminas\Mail\Transport\Smtp) {
                $ref = new \ReflectionProperty($transport, 'connection');
                $ref->setAccessible(true);
                $ref->setValue($transport, null);
            }
        } catch (\Throwable $ignored) {}
    }
}
