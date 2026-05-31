<?php
namespace MyRequests\Site\BlockLayout;

use Laminas\View\Renderer\PhpRenderer;
use Omeka\Api\Representation\AbstractResourceEntityRepresentation;
use Omeka\Site\ResourcePageBlockLayout\ResourcePageBlockLayoutInterface;

/**
 * Resource page block that renders the "+ Add to my requests" button.
 *
 * Registered via module.config.php under the 'resource_page_block_layouts' key,
 * which makes it available in the admin "Configure resource pages" UI as a
 * draggable block. Site admins can place it in any region (Main, Left sidebar,
 * Right sidebar) on item, media, and item-set pages.
 */
class MyRequestsButton implements ResourcePageBlockLayoutInterface
{
    public function getLabel() : string
    {
        return 'My Requests button'; // @translate
    }

    /**
     * The resource types this block can be placed on. We restrict to items
     * because consultations are about items, not about media or item sets.
     */
    public function getCompatibleResourceNames() : array
    {
        return ['items'];
    }

    public function render(PhpRenderer $view, AbstractResourceEntityRepresentation $resource) : string
    {
        // Render the existing partial, which already handles the "already added"
        // state and reads its labels from the configurable settings.
        return $view->partial('my-requests/index/add-button', [
            'item' => $resource,
        ]);
    }
}
