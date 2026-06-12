<?php
namespace MyRequests;

use Laminas\EventManager\Event;
use Laminas\EventManager\SharedEventManagerInterface;
use Laminas\Mvc\Controller\AbstractController;
use Laminas\Mvc\MvcEvent;
use Laminas\View\Renderer\PhpRenderer;
use Omeka\Module\AbstractModule;

class Module extends AbstractModule
{
    public function getConfig()
    {
        return include __DIR__ . '/config/module.config.php';
    }

    public function install(\Laminas\ServiceManager\ServiceLocatorInterface $serviceLocator)
    {
        $this->ensureAllDefaults($serviceLocator);
    }

    public function upgrade($oldVersion, $newVersion, \Laminas\ServiceManager\ServiceLocatorInterface $serviceLocator)
    {
        $this->ensureAllDefaults($serviceLocator);
    }

    public function uninstall(\Laminas\ServiceManager\ServiceLocatorInterface $serviceLocator)
    {
        $settings = $serviceLocator->get('Omeka\Settings');
        $defaults = $this->getConfig()['myrequests']['config'];
        foreach (array_keys($defaults) as $key) {
            $settings->delete($key);
        }
    }

    protected function ensureAllDefaults($serviceLocator): void
    {
        $settings = $serviceLocator->get('Omeka\Settings');
        $defaults = $this->getConfig()['myrequests']['config'];
        foreach ($defaults as $key => $value) {
            if ($settings->get($key) === null) {
                $settings->set($key, $value);
            }
        }
    }

    /**
     * Allow anonymous (not logged in) visitors to use the MyRequests
     * controller actions. By default, Omeka S blocks all controller actions
     * for anonymous users.
     */
    public function onBootstrap(MvcEvent $event)
    {
        parent::onBootstrap($event);

        $services = $event->getApplication()->getServiceManager();
        $acl = $services->get('Omeka\Acl');
        $acl->allow(
            null,
            ['MyRequests\Controller\Index'],
            ['index', 'add', 'remove', 'clear', 'confirmation']
        );
    }

    public function attachListeners(SharedEventManagerInterface $sharedEventManager)
    {
        // Browse-page button injection is conditional on a setting now.
        $sharedEventManager->attach(
            'Omeka\Controller\Site\Item',
            'view.browse.after',
            [$this, 'addBrowseAssets']
        );

        // Navigation badge — loaded on every site page via the layout event
        $sharedEventManager->attach(
            '*',
            'view.layout',
            [$this, 'addNavBadge']
        );
    }

    public function addBrowseAssets(Event $event)
    {
        $settings = $this->getServiceLocator()->get('Omeka\Settings');

        // Respect the admin toggle: if browse-page button is disabled, do nothing.
        if (!$settings->get('myrequests_show_browse_button', true)) {
            return;
        }

        $view = $event->getTarget();
        $siteSlug = $view->params()->fromRoute('site-slug');
        if (!$siteSlug) {
            return;
        }

        $session = new \Laminas\Session\Container('MyRequests');
        $selection = $session->selection ?? [];
        $selectedIds = array_values(array_map('intval', array_keys($selection)));

        $browseLabel = $settings->get('myrequests_btn_browse_add', '+ Request');
        $addUrlTemplate = $view->url('site/my-requests-add', ['site-slug' => $siteSlug, 'item-id' => 'ITEMID']);

        $max = (int) $settings->get('myrequests_max_items', 5);

        echo '<script>window.MyRequestsConfig = '
            . json_encode([
                'selectedIds'    => $selectedIds,
                'addUrlTemplate' => $addUrlTemplate,
                'buttonLabel'    => $browseLabel,
                'max'            => $max,
            ])
            . ';</script>';
        echo '<script src="' . $view->assetUrl('js/browse-inject.js', 'MyRequests') . '" defer></script>';
    }

    public function addNavBadge(Event $event)
    {
        $view = $event->getTarget();

        // Skip on admin pages
        try {
            $routeMatch = $this->getServiceLocator()
                ->get('Application')
                ->getMvcEvent()
                ->getRouteMatch();
            if ($routeMatch) {
                $routeName = (string) $routeMatch->getMatchedRouteName();
                if (strpos($routeName, 'admin') === 0) {
                    return;
                }
            }
        } catch (\Throwable $e) {
            return;
        }

        $session = new \Laminas\Session\Container('MyRequests');
        $selection = $session->selection ?? [];
        $count = count($selection);
        $max = (int) $this->getServiceLocator()->get('Omeka\Settings')->get('myrequests_max_items', 5);

        $view->headScript()->appendScript(
            'window.MyRequestsBadge = ' . json_encode(['count' => $count, 'max' => $max]) . ';'
        );
        $view->headScript()->appendFile(
            $view->assetUrl('js/nav-badge.js', 'MyRequests')
        );
    }

    // ---------------- Admin configuration ----------------

    public function getConfigForm(PhpRenderer $renderer)
    {
        $services = $this->getServiceLocator();
        $settings = $services->get('Omeka\Settings');
        $form = $services->get('FormElementManager')->get(Form\ConfigForm::class);

        $defaults = $this->getConfig()['myrequests']['config'];
        $data = [];
        foreach (array_keys($defaults) as $key) {
            $data[$key] = $settings->get($key, $defaults[$key]);
        }
        $form->init();
        $form->setData($data);

        return $renderer->formCollection($form, false);
    }

    public function handleConfigForm(AbstractController $controller)
    {
        $services = $this->getServiceLocator();
        $settings = $services->get('Omeka\Settings');
        $form = $services->get('FormElementManager')->get(Form\ConfigForm::class);
        $form->init();

        $params = $controller->getRequest()->getPost()->toArray();
        $form->setData($params);
        if (!$form->isValid()) {
            $controller->messenger()->addFormErrors($form);
            return false;
        }

        $data = $form->getData();
        $defaults = $this->getConfig()['myrequests']['config'];
        foreach (array_keys($defaults) as $key) {
            if (array_key_exists($key, $data)) {
                $settings->set($key, $data[$key]);
            }
        }
        return true;
    }
}
